<?php

namespace App\Http\Controllers\Core;

use Carbon\Carbon;
use App\Models\User;
use Inertia\Inertia;
use App\Models\School;
use App\Models\Teacher;
use App\Models\ClassSchool;
use App\Models\ClassTeacher;
use Illuminate\Http\Request;
use App\Models\SubjectTeacher;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Jobs\MigrateSubjectTeachersJob;
use App\Jobs\MigrateTeachersJob;
use App\Models\EmploymentStatus;
use App\Models\Qualification;
use App\Models\Session;
use App\Models\Subject;
use App\Models\TeacherGrade;
use App\Models\TeacherQualification;
use App\Models\TeacherSchool;
use App\Models\TeachersHeighestQualification;
use App\Models\TeachersSpecialization;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use App\Models\DigitalContentTeacher;
use App\Models\StaffTransfer;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Core/Users/Teacher/Index');
    }

    public function inactiveTeacher()
    {
        return Inertia::render('Core/Users/Teacher/InactiveTeacher');
    }


    public function check_school_class(Request $request)
    {
        $class_sch = ClassSchool::where('school_id', $request->input("id"))->count();
        $status_code = ($class_sch < 1) ? 405 : 200;
        return response([
            'result' => 'School have been checked'
        ], $status_code);
    }


    public function add_teacher(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'staff_id' => 'required|unique:users,userid',
            'lname' => 'required',
            'fname' => 'required',
            'mname' => 'required',
            'date_of_birth' => 'required',
            'email' => 'required|unique:users',
            'phone' => 'required|unique:users',
            'sex' => 'required',
            'type' => 'required',
            'school_id' => 'required',
            'current_position' => 'required',
            // 'image' => 'required',
        ]);


        //Get School Details
        $school = School::where('id', $request->school_id)->firstOrFail();

        $checkCreds = User::where('userid', $request->staff_id)
            ->orWhere('email', $request->email)
            ->orWhere('phone', $request->phone)->count();

        if ($checkCreds > 0) {
            return response()->json(['message' => "StaffId or Email or Phone number already exist"], 209);
        }

        $path = 'avatars/teachers/';         //   define the file storage path to store the file


        DB::transaction(function () use ($request, $path, $school) {
            $user_post_data = [
                'fname' => $request->fname,
                'userid' => str_replace(' ', '', $request->staff_id),
                'lname' => $request->lname,
                'mname' => $request->mname,
                'dob' => $request->date_of_birth,
                'phone' => $request->phone,
                'sex' => $request->sex,
                'email' => $request->email,
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('12345678'),
                'user_type_id' => 3,
            ];

            if ($school->school_category == 'private') {
                unset($user_post_data['userid']);
                $user_post_data['userid'] = 'STF-' . $school->school_code . '-' . sprintf('%04d', $school->staff_counter + 1);
            }

            $user = User::create($user_post_data);
            $teacher = Teacher::create([
                'user_id' => $user->id,
                'type' => $request->type,
                'school_id' => $request->school_id,
                'date_of_first_appointment' => $request->date_of_first_appointment,
                'employment_status_id' => $request->employment_status_id,
                'specialization_id' => $request->specialization_id,
                'grade_id' => $request->grade_id,
                'major_subject_id' => $request->major_subject,
                'minor_subject_id' => $request->minor_subject,
                'date_posted_to_school' => $request->date_posted_to_school,
                'current_position' => $request->current_position,
                'profile_completed' => 'yes'
            ]);
            $teacher_school = TeacherSchool::create([
                'user_id' => $user->id,
                'session_term_id' => getActiveSessionTerm()->id,
                'school_id' => $request->school_id
            ]);
            $user->image = ($request->image == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($request->image, $path, $user->id);
            $user->save();

            $last_entry = User::latest()->first();
            $last_entry_id = $last_entry->id;

            TeacherQualification::where('user_id', $last_entry_id)->delete();
            $qualifications = json_decode($request->qualifications);
            foreach ($qualifications as $qualification) {
                TeacherQualification::create([
                    'user_id' => $last_entry_id,
                    'qualification_id' => $qualification->qualification,
                    'institution_name' => $qualification->institution_name,
                    'year' => $qualification->qualification_date,
                    'is_highest' => $qualification->is_highest ? 'yes' : 'no'
                ]);
            }

            if ($school->school_category == 'private') {
                $school->staff_counter = $school->staff_counter + 1;
                $school->save();
            }
        });
        return response()->json(['message' => "Teacher Created Successfully"], 200);
    }


    public function uploadMultipleTeacher(Request $request)
    {
        try {


            $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
            $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
            $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

            $spreadsheet = IOFactory::load($request->file('file'));
            //  get active sheed from the uploaded and read spreadsheet
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestRow();      //get the highest row earlier defined during upload (i.e. 100);
            $schName = $sheet->getCell('L1')->getValue();     // read and get the hidden subschool title from the excel file
            $user_type = $sheet->getCell('L2')->getValue();              //  read the hidden file type (i.e student)
            $school_id = $sheet->getCell('M3')->getValue();              //  read the hidden file type (i.e student)
            if ($schName != '' && $user_type == 'teacher' && $school_id != null) {
                $response = [];
                $status_code = 0;
                for ($row = 5; $row <= $highestRow; $row++) {
                    $staff_id = (string) $sheet->getCellByColumnAndRow(2, $row)->getValue();
                    $lname = (string) $sheet->getCellByColumnAndRow(3, $row)->getValue();
                    $fname = (string) $sheet->getCellByColumnAndRow(4, $row)->getValue();
                    $mname = (string) $sheet->getCellByColumnAndRow(5, $row)->getValue();
                    $phone = (string) $sheet->getCellByColumnAndRow(6, $row)->getValue();
                    $email = (string) $sheet->getCellByColumnAndRow(7, $row)->getValue();
                    $sex = (string) $sheet->getCellByColumnAndRow(8, $row)->getValue();
                    $staff_type = (string) $sheet->getCellByColumnAndRow(9, $row)->getValue();

                    if ($staff_id != null && $fname != null && $lname != null && $email != null && $sex != null  && $phone != null && $staff_type != null) {
                        $fulldetails = 'Staff  ' . $staff_id . ' ' . $lname . ' ' . $fname . ' ' . $email . ' ' . $phone . ' already exist';
                        $checkForDuplicate = User::where('userid', $staff_id)->orWhere('email', $email)
                            ->orWhere('phone', $phone)->count();
                        if ($checkForDuplicate > 0) {

                            array_push($response, ['error' => $fulldetails]);
                            $status_code = 202;
                        } else {


                            DB::transaction(function () use ($staff_id, $fname, $lname, $mname, $email, $phone, $sex, $school_id, $staff_type, &$status_code, $response) {

                                $school = School::where('id', $school_id)->firstOrFail();

                                $post_user_data = [
                                    'userid' => str_replace(' ', '', $staff_id),
                                    'user_type_id' => 3,
                                    'fname' => $fname,
                                    'lname' => $lname,
                                    'mname' => $mname,
                                    'email' => $email,
                                    'phone' => $phone,
                                    'sex' => $sex,
                                    'email_verified_at' => now(),
                                    'password' => Hash::make('12345678'),
                                ];
                                if ($school->school_category == 'private') {
                                    unset($post_user_data['userid']);
                                    $post_user_data['userid'] = 'STF-' . $school->school_code . '-' . sprintf('%04d', $school->staff_counter + 1);
                                }

                                $user = User::create($post_user_data);
                                Teacher::create([
                                    'user_id' => $user->id,
                                    'type' => $staff_type,
                                    'school_id' => $school_id,
                                    'staff_status' => 'active'
                                ]);

                                $teacher_school = TeacherSchool::create([
                                    'user_id' => $user->id,
                                    'session_term_id' => getActiveSessionTerm()->id,
                                    'school_id' => $school_id
                                ]);

                                if ($school->school_category == 'private') {
                                    $school->staff_counter = $school->staff_counter + 1;
                                    $school->save();
                                }

                                array_push($response, ['student' => $user]);
                                $status_code = 203;
                            });
                        }
                    }
                }
                return response()->json($response, $status_code);
            } else {
                return response([
                    'error' => 'Wrong file uploaded for teacher, please check  the data and try again'
                ], 205);
            }
        } catch (\Exception $e) {
            return $e;
        }
    }


    public function TeacherAnalytics(Request $request)
    {
        $activeTeachersCounts = Teacher::join('users', 'teachers.user_id', '=', 'users.id')
            ->join('schools', 'teachers.school_id', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->select(
                DB::raw('COUNT(CASE WHEN school_types.id = 1 THEN 1 END) as primary_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 2 THEN 1 END) as junior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 3 THEN 1 END) as senior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 4 THEN 1 END) as combined_school_teachers'),
                DB::raw('COUNT(*) as total_active_teachers')
            )
            ->where('teachers.status', '=', 'active')
            ->first();

        $primarySchoolTeachers = $activeTeachersCounts->primary_school_teachers;
        $combinedSchoolTeachers = $activeTeachersCounts->combined_school_teachers;
        $SeniorSchoolTeachers = $activeTeachersCounts->senior_school_teachers;
        $JuniorSchoolTeachers = $activeTeachersCounts->junior_school_teachers;
        $totalActiveTeachers = $activeTeachersCounts->total_active_teachers;



        $TeachersIniatedCounts = StaffTransfer::join('users', 'staff_transfers.user_id', '=', 'users.id')
            ->join('schools', 'staff_transfers.new_school', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->select(
                DB::raw('COUNT(CASE WHEN school_types.id = 1 THEN 1 END) as primary_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 2 THEN 1 END) as junior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 3 THEN 1 END) as senior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 4 THEN 1 END) as combined_school_teachers'),
                DB::raw('COUNT(*) as total_active_teachers')
            )
            // ->where('teachers.status', '=', 'active')
            ->first();

        $primaryInitiated = $TeachersIniatedCounts->primary_school_teachers;
        $combinedInitiated = $TeachersIniatedCounts->combined_school_teachers;
        $SeniorInitiated = $TeachersIniatedCounts->senior_school_teachers;
        $JuniorInitiated = $TeachersIniatedCounts->junior_school_teachers;
        $totalInitiated = $TeachersIniatedCounts->total_active_teachers;


        return response()->json([
            'pry' => $primarySchoolTeachers,
            'comb' => $combinedSchoolTeachers,
            'senior' => $SeniorSchoolTeachers,
            'junior' => $JuniorSchoolTeachers,
            'total' => $totalActiveTeachers,

            'primaryInitiated' => $primaryInitiated,
            'combinedInitiated' => $combinedInitiated,
            'SeniorInitiated' => $SeniorInitiated,
            'JuniorInitiated' => $JuniorInitiated,
            'totalInitiated' => $totalInitiated,

        ]);
    }

    public function TreatTeacherAnalytics(Request $request)
    {
        // query to fetch all the total trasnfer initiated Teacher transfer
        $TeachersIniatedCounts = StaffTransfer::join('users', 'staff_transfers.user_id', '=', 'users.id')
            ->join('schools', 'staff_transfers.new_school', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->select(
                DB::raw('COUNT(CASE WHEN school_types.id = 1 THEN 1 END) as primary_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 2 THEN 1 END) as junior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 3 THEN 1 END) as senior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 4 THEN 1 END) as combined_school_teachers'),
                DB::raw('COUNT(*) as total_active_teachers')
            )
            // ->where('teachers.status', '=', 'active')
            ->first();

        $primaryInitiated = $TeachersIniatedCounts->primary_school_teachers;
        $combinedInitiated = $TeachersIniatedCounts->combined_school_teachers;
        $SeniorInitiated = $TeachersIniatedCounts->senior_school_teachers;
        $JuniorInitiated = $TeachersIniatedCounts->junior_school_teachers;
        $totalInitiated = $TeachersIniatedCounts->total_active_teachers;

        // query to fetch all the approved Teacher transfer
        $approvedTeacher = StaffTransfer::join('users', 'staff_transfers.user_id', '=', 'users.id')
            ->join('schools', 'staff_transfers.new_school', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->where('staff_transfers.status', 'approved')
            ->select(
                DB::raw('COUNT(CASE WHEN school_types.id = 1 THEN 1 END) as primary_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 2 THEN 1 END) as junior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 3 THEN 1 END) as senior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 4 THEN 1 END) as combined_school_teachers'),
                DB::raw('COUNT(*) as total_active_teachers')
            )
            ->first();

        $approvedPrimary = $approvedTeacher->primary_school_teachers;
        $approvedCombined = $approvedTeacher->combined_school_teachers;
        $approvedSenior = $approvedTeacher->senior_school_teachers;
        $approvedJunior = $approvedTeacher->junior_school_teachers;
        $approvedTotal = $approvedTeacher->total_active_teachers;

        // query to fetch all the pending Teacher transfer
        $pendingTeacher = StaffTransfer::join('users', 'staff_transfers.user_id', '=', 'users.id')
            ->join('schools', 'staff_transfers.new_school', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->where('staff_transfers.status', 'pending')
            ->select(
                DB::raw('COUNT(CASE WHEN school_types.id = 1 THEN 1 END) as primary_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 2 THEN 1 END) as junior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 3 THEN 1 END) as senior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 4 THEN 1 END) as combined_school_teachers'),
                DB::raw('COUNT(*) as total_active_teachers')
            )
            ->first();

        $pendingPrimary = $pendingTeacher->primary_school_teachers;
        $pendingCombined = $pendingTeacher->combined_school_teachers;
        $pendingSenior = $pendingTeacher->senior_school_teachers;
        $pendingJunior = $pendingTeacher->junior_school_teachers;
        $pendingTotal = $pendingTeacher->total_active_teachers;


        // query to fetch all the pending Teacher transfer
        $declinedTeacher = StaffTransfer::join('users', 'staff_transfers.user_id', '=', 'users.id')
            ->join('schools', 'staff_transfers.new_school', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->where('staff_transfers.status', 'declined')
            ->select(
                DB::raw('COUNT(CASE WHEN school_types.id = 1 THEN 1 END) as primary_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 2 THEN 1 END) as junior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 3 THEN 1 END) as senior_school_teachers'),
                DB::raw('COUNT(CASE WHEN school_types.id = 4 THEN 1 END) as combined_school_teachers'),
                DB::raw('COUNT(*) as total_active_teachers')
            )
            ->first();

        $declinedPrimary = $declinedTeacher->primary_school_teachers;
        $declinedCombined = $declinedTeacher->combined_school_teachers;
        $declinedSenior = $declinedTeacher->senior_school_teachers;
        $declinedJunior = $declinedTeacher->junior_school_teachers;
        $declinedTotal = $declinedTeacher->total_active_teachers;


        return response()->json([
            'primaryInitiated' => $primaryInitiated,
            'combinedInitiated' => $combinedInitiated,
            'SeniorInitiated' => $SeniorInitiated,
            'JuniorInitiated' => $JuniorInitiated,
            'totalInitiated' => $totalInitiated,

            'approvedPrimary' => $approvedPrimary,
            'approvedCombined' => $approvedCombined,
            'approvedSenior' => $approvedSenior,
            'approvedJunior' => $approvedJunior,
            'approvedTotal' => $approvedTotal,

            'pendingPrimary' => $pendingPrimary,
            'pendingCombined' => $pendingCombined,
            'pendingSenior' => $pendingSenior,
            'pendingJunior' => $pendingJunior,
            'pendingTotal' => $pendingTotal,

            'declinedPrimary' => $declinedPrimary,
            'declinedCombined' => $declinedCombined,
            'declinedSenior' => $declinedSenior,
            'declinedJunior' => $declinedJunior,
            'declinedTotal' => $declinedTotal
        ]);
    }

    public function getPaginatedTeachers(Request $request)
    {
        $teachers = Teacher::without(['school', 'user'])->with('teachers_qualification')
            ->select('teachers.*', 'users.*', 'schools.school_name', 'schools.school_logo', 'state_lgas.lganame', 'stlg.state_id', 'school_types.type AS school_type', 'schools.school_code')
            ->join('users', 'teachers.user_id', '=', 'users.id')
            ->leftJoin('state_lgas as stlg', 'stlg.id', 'users.lga_id')
            ->join('schools', 'teachers.school_id', '=', 'schools.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id');
        // ->join('teacher_qualifications as tq', 'tq.user_id', '=', 'teachers.user_id');

        if ($request->user()->ministry_staff) {
            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $teachers->where('schools.school_type_id',  1)->where('schools.school_category', 'public');
                    break;
                case 'tescom':
                    $teachers->where('schools.school_type_id', '>', 1)->where('schools.school_category', 'public');
                    break;

                default:
                    # code...
                    break;
            }
        }

        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $teachers->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }



        // restric teacher record for school Admin
        if ($request->user()->teacher /*&& $request->user()->teacher->is_school_admin == 'yes'*/) {
            $teachers->where('schools.id', $request->user()->teacher->school_id);
        }


        if ($request->has('filters')) {
            if (!is_null($request->input('filters.user_type'))) {
                $teachers->where('teachers.type', $request->input('filters.user_type'));
            }
            if (!is_null($request->input('filters.lga'))) {
                $teachers->where('state_lgas.id', $request->input('filters.lga'));
            }
            if (!is_null($request->input('filters.school_category'))) {
                $teachers->where('schools.school_category', $request->input('filters.school_category'));
            }
            if (!is_null($request->input('filters.school_type')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
                $teachers->where('schools.school_type_id', $request->input('filters.school_type'));
            }
            if (!is_null($request->input('filters.school_id'))) {
                $teachers->where('teachers.school_id', $request->input('filters.school_id'));
            }

            if (!is_null($request->input('filters.search'))) {
                $teachers->where(function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }


        return response()->json(['status' => true, 'data' => $teachers->orderBy('lname', 'asc')->paginate(20)]);
    }


    public function downloadCsv(Request $request)
    {
        $school_name = School::where('id', $request->input("school_id"))->first()->school_name;
        //  $school_class = School::join()->where('id', $request->input("school_id"));

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $school_name . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($school_name . ' Teachers Upload')
            ->setLastModifiedBy($school_name . " Admin")
            ->setTitle("Teachers List for " . $school_name)
            ->setSubject("teacher")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Registered teachers for " . $school_name)
            ->setKeywords("office 2007 openxml '.$school_name. ' Teachers List ")
            ->setCategory("Uploadable Teachers format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:I4', 'Dipo');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('B5:I104')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell B5 to F107 (100) editable
        $sheet->getColumnDimension('L')->setVisible(false);    // Hide column L (this holds the values of School title, file type)
        $sheet->getColumnDimension('M')->setVisible(false);    // Hide column M (this holds the values of School title and file type)
        //  $data = ['male', 'female', 'other','male', 'female', 'other','male', 'female', 'other','male', 'female', 'other','male', ];
        // $strings = implode(",",$data);
        // loop to set validation on sex input in cells F8 to F107 and make sure it only contains male or female sex specifications
        for ($cell = 5; $cell <= 104; $cell++) {
            $validation = $sheet->getCell('H' . $cell)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Sex Input error');
            $validation->setError('Value is not in list.');
            $validation->setPromptTitle('Pick from list');
            $validation->setPrompt('Please pick a value from the drop-down list.');
            $validation->setFormula1('"male, female"');
            $staff_type_validation = $sheet->getCell('I' . $cell)->getDataValidation();
            $staff_type_validation->setType(DataValidation::TYPE_LIST);
            $staff_type_validation->setErrorStyle(DataValidation::STYLE_STOP);
            $staff_type_validation->setAllowBlank(false);
            $staff_type_validation->setShowInputMessage(true);
            $staff_type_validation->setShowErrorMessage(true);
            $staff_type_validation->setShowDropDown(true);
            $staff_type_validation->setErrorTitle('Staff type Input error');
            $staff_type_validation->setError('Value is not in list.');
            $staff_type_validation->setPromptTitle('Pick from list');
            $staff_type_validation->setPrompt('Please pick a value from the drop-down list.');
            $staff_type_validation->setFormula1('"teaching, non_teaching"');
        }

        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:I4')->applyFromArray($styleArray);     // set cells A2 to F7 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:I1');

        $sheet->getStyle('A1:I1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A1:I1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A1:I1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'This excel sheet can only accomodate 100 teachers at a time. Download another worksheet to add more students');
        $sheet->mergeCells('A2:I2');                                                //  merge cells A2 to F2
        $sheet->setCellValue('A2', 'Teachers Registration for ' . $school_name);   //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:I3');
        $sheet->setCellValue('A3', '');
        $sheet->setCellValue('A4', '#');                                            //  set cell A4 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A8
        $number = 0;
        for ($cell = 5; $cell <= 104; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }


        $sheet->setCellValue('B4', 'Teachers ID');           //  set cell B4 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(13);      //  set column width for column B
        $sheet->setCellValue('C4', 'Surname');           //  set cell C4 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(20);      //  set column width for column C
        $sheet->setCellValue('D4', 'First Name');            //  set cell D4 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(20);      //  set column width for column D
        $sheet->setCellValue('E4', 'Middle Name');          //  set cell E4 to non editable header (Middle Name)
        $sheet->getColumnDimension('E')->setWidth(20);      //  set column width for column E
        $sheet->setCellValue('F4', 'Phone');
        $sheet->setCellValue('G4', 'Email');
        $sheet->setCellValue('H4', 'Sex');                  //  set cell J4 to non editable header (Sex)
        $sheet->setCellValue('I4', 'Staff type');
        $sheet->getColumnDimension('I')->setWidth(10);       //  set column width for column F

        $sheet->setCellValue('L1', $school_name);      //  set hidden cell H1 to non editable value (Subschool )
        $sheet->setCellValue('L2', 'teacher');              //  set hidden cell H2 to non editable value (student)
        $sheet->setCellValue('M3', $request->input("school_id"));               //  set hidden cell G3 to non editable value (school ID)


        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');
        if (ob_get_contents())
            ob_end_clean();
        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Teacher  $teacher
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::with('teacher')->where('id', $request->id)->first();
            // dd($user->teacher->school->school_category);
            $user->userid = str_replace(' ', '', $request->staff_id);
            $user->address = $request->address;

            $user->fname = $request->fname;
            $user->lname = $request->lname;
            $user->mname = $request->mname;
            $user->lga_id = $request->lga_id;
            $user->sex = $request->sex;
            $user->dob = $request->dob;
            $user->religion = $request->religion;
            $user->email = $request->email;
            $user->phone = $request->phone;
            if ($request->lga_id != 0) {

                $user->lga_id = $request->lga_id;
            }

            $user->update();

            $teacher = Teacher::where('user_id', $request->id)->first();

            $teacher->type = $request->type;
            $teacher->date_of_first_appointment = $request->date_of_first_appointment;
            $teacher->current_position = $request->current_position;
            $teacher->profile_completed = 'yes';
            if ($request->employment_status_id != "null") {
                // dd($request->employment_status_id);
                $teacher->employment_status_id = $request->employment_status_id;
            }
            if ($request->specialization_id != "null") {

                $teacher->specialization_id = $request->specialization_id;
            }
            if ($request->grade_id != "null") {

                $teacher->grade_id = $request->grade_id;
            }
            if ($request->major_subject != "null") {

                $teacher->major_subject_id = $request->major_subject;
            }
            if ($request->staff_status != "null") {

                $teacher->staff_status = $request->staff_status;
            }
            $teacher->date_posted_to_school = $request->date_posted_to_school;
            $teacher->save();

            TeacherQualification::where('user_id', $request->id)->delete();
            $qualifications = json_decode($request->qualifications);
            foreach ($qualifications as $qualification) {
                TeacherQualification::create([
                    'user_id' => $request->id,
                    'qualification_id' => $qualification->qualification,
                    'institution_name' => $qualification->institution_name,
                    'year' => $qualification->qualification_date,
                    'is_highest' => $qualification->is_highest ? 'yes' : 'no'
                ]);
            }


            if ($user->teacher->school->school_category == 'private' && $user->wasChanged('email')) {
                $response = Http::withHeaders([
                    "access-control-allow-credentials" => "false",
                    "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                    "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                    "access-control-allow-origin" => "*",
                ])
                    ->post('https://edutams.net/api/edutams/update_admin_email', [
                        'adminEmail' => $request->email,
                        'schoolAbbreviation' => $user->teacher->school->school_abbreviation,
                    ]);
            }
        });


        return response()->json(['message' => "teacher updated Successfully"], 200);
    }
    public function verify_profile(Request $request)
    {
        // dd($request->all());

        $teacher = Teacher::where('user_id', $request->id)->first();
        $teacher->is_verified = $request->status;
        $verfied = $teacher->save();

        return response()->json(['message' => "teacher Details Verfied Successfully"], 200);
    }


    public function employement()
    {
        $employement_status = EmploymentStatus::all();
        return $employement_status;
    }

    public function specializations()
    {

        $employement_status = TeachersSpecialization::all();
        return $employement_status;
    }

    public function teachers_grades()
    {
        // dd(112233);
        $teachers_grades = TeacherGrade::all();
        return $teachers_grades;
    }

    public function qualification()
    {
        $teachers_qualifications = Qualification::all();
        return $teachers_qualifications;
    }

    public function teachers_subjects()
    {
        $teachers_subjects = Subject::all();
        return $teachers_subjects;
    }


    public function change_school(Request $request)
    {
        Teacher::where('user_id', $request->teacher_id)->update([
            'school_id' => $request->school_id['id'],
            'is_school_admin' => "no",
        ]);
        return response()->json(['status' => true, 'message' => "Teacher School Changed Successfully !!!"]);
    }


    public function school_teachers($school_id, $session_term_id = null)
    {
        if (is_null($session_term_id)) {
            $session_term_id = getActiveSessionTerm()->id;
        }
        $teachers = TeacherSchool::join('users', 'teacher_schools.user_id', '=', 'users.id')
            ->join('teachers', 'teachers.user_id', 'teacher_schools.user_id')
            ->where([
                'teacher_schools.school_id' => $school_id,
                'teacher_schools.session_term_id' => $session_term_id,
                'teachers.retirement_status' => 'active',
            ])->get();


        // $sch_data = School::where('id', $school_id)->first();
        return response()->json(['status' => true, 'data' => $teachers]);
    }


    public function get_teacher_analytics(Request $request)
    {

        $analytics = Teacher::join('users', 'teachers.user_id', '=', 'users.id')
            ->join('schools', 'teachers.school_id', '=', 'schools.id')
            ->select(DB::raw("COUNT(teachers.user_id) AS total,
                            SUM(users.sex = 'male') AS total_male,
                            SUM(users.sex = 'female') AS total_female,
                            SUM(schools.school_type_id = 1) AS total_primary,
                            SUM(schools.school_type_id = 1 AND users.sex = 'male') AS total_primary_male,
                            SUM(schools.school_type_id = 1 AND users.sex = 'female') AS total_primary_female,
                            SUM(schools.school_type_id = 2) AS total_junior,
                            SUM(schools.school_type_id = 2  AND users.sex = 'male') AS total_junior_male,
                            SUM(schools.school_type_id = 2 AND users.sex = 'female') AS total_junior_female,
                            SUM(schools.school_type_id = 3) AS total_senior,
                            SUM(schools.school_type_id = 3  AND users.sex = 'male') AS total_senior_male,
                            SUM(schools.school_type_id = 3 AND users.sex = 'female') AS total_senior_female,
                            SUM(schools.school_type_id = 4 ) AS total_combine,
                            SUM(schools.school_type_id = 4 AND users.sex = 'male') AS total_combine_male,
                            SUM(schools.school_type_id = 4 AND users.sex = 'female') AS total_combine_female"));

        $profile_analytics = DB::table('schools')
            ->join('school_types as st', 'schools.school_type_id', 'st.id')
            ->leftJoin('teachers as tch', 'tch.school_id', 'schools.id')
            ->leftJoin('users', 'tch.user_id', '=', 'users.id')
            ->select(DB::raw("st.*, COUNT(tch.user_id) AS 'TOTAL_TEACHERS',
                            SUM(tch.is_verified = 'yes') AS 'TOTAL_COMPL'"));
        // SUM(tch.profile_completed = 'yes') AS 'TOTAL_COMPL'"));

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $analytics->where('schools.school_type_id',  1);
                    $profile_analytics->where('schools.school_type_id',  1);
                    // $where .= " AND s.school_type_id = 1 ";
                    break;
                case 'tescom':
                    // $where .= " AND s.school_type_id > 1 ";
                    $analytics->where('schools.school_type_id', '>', 1);
                    $profile_analytics->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $analytics->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
            $profile_analytics->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        // restric teacher record for school Admin
        if ($request->user()->teacher /*&& $request->user()->teacher->is_school_admin == 'yes'*/) {
            $analytics->where('schools.id', $request->user()->teacher->school_id);
            $profile_analytics->where('schools.id', $request->user()->teacher->school_id);
        }
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $analytics->where('schools.state_lga_id', $request->input('filters.lga'));
                $profile_analytics->where('schools.state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
                $analytics->where('schools.school_type_id', $request->input('filters.school_type'));
                $profile_analytics->where('schools.school_type_id', $request->input('filters.school_type'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $analytics->where('schools.school_category', $request->input('filters.school_category'));
                $profile_analytics->where('schools.school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.user_type'))) {
                $analytics->where('teachers.type', $request->input('filters.user_type'));
                $profile_analytics->where('tch.type', $request->input('filters.user_type'));
            }
        }
        $profile_analytics->groupBy('st.id');
        return response()->json(['status' => true, 'data' => $analytics->first(), 'profile' => $profile_analytics->get()]);
    }


    public function purge_teacher_data(Request $request)
    {
        try {


            // DB::transaction(function () use ($request) {
            $user = User::where('id', $request->user_id)->first();
            $user->syncRoles([]);
            SubjectTeacher::where('user_id', $request->user_id)->delete();
            ClassTeacher::where('user_id', $request->user_id)->delete();
            Teacher::where('user_id', $request->user_id)->delete();
            TeacherSchool::where('user_id', $request->user_id)->delete();
            TeacherQualification::where('user_id', $request->user_id)->delete();
            $user->delete();
            // });
        } catch (\Exception $e) {
            return $e->getMessage();
        }
        return response()->json(['status' => false, 'message' => "Teachers deleted Successfully"]);
    }

    public function purge_teacher_data_all(Request $request, $school_id)
    {
        $auth = DB::select('select * from users where id = ?', [Auth::id()]);
        $hashedPassword = $auth[0]->password;

        if (Hash::check($request->password, $hashedPassword)) {
            $teacher = Teacher::where(['school_id' => $school_id, 'is_school_admin' => 'no'])->get();
            foreach ($teacher as $key => $value) {
                DB::transaction(function () use ($value) {
                    $user = User::where('id', $value->user_id)->first();
                    SubjectTeacher::where('user_id', $value->user_id)->delete();
                    ClassTeacher::where('user_id', $value->user_id)->delete();
                    Teacher::where('user_id', $value->user_id)->delete();
                    TeacherSchool::where('user_id', $value->user_id)->delete();
                    TeacherQualification::where('user_id', $value->user_id)->delete();
                    $user->syncRoles([]);
                    $user->delete();
                });
            }

            return response()->json(['status' => false, 'message' => "Student deleted Successfully"]);
        } else {
            return response()->json(['status' => false, 'message' => "Incorrect Password Supplied"], 500);
        }
    }

    public function exportToExcel(Request $request)
    {

        // $teachers = Teacher::without(['school', 'user'])
        $teachers = Teacher::query()
            // ->select('teachers.*', 'users.*', 'schools.school_name', 'schools.school_logo', 'state_lgas.lganame', 'school_types.type AS school_type', 'schools.school_code')
            ->select('teachers.*')
            ->join('users', 'teachers.user_id', '=', 'users.id')
            ->join('schools', 'teachers.school_id', '=', 'schools.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id');

        if ($request->user()->ministry_staff) {
            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $teachers->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $teachers->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $teachers->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        // restric teacher record for school Admin
        if ($request->user()->teacher /*&& $request->user()->teacher->is_school_admin == 'yes'*/) {
            $teachers->where('schools.id', $request->user()->teacher->school_id);
        }


        if ($request->has('filters')) {
            if (!is_null($request->input('filters.user_type'))) {
                $teachers->where('teachers.type', $request->input('filters.user_type'));
            }
            if (!is_null($request->input('filters.lga'))) {
                $teachers->where('state_lgas.id', $request->input('filters.lga'));
            }
            if (!is_null($request->input('filters.school_category'))) {
                $teachers->where('schools.school_category', $request->input('filters.school_category'));
            }
            if (!is_null($request->input('filters.school_type')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
                $teachers->where('schools.school_type_id', $request->input('filters.school_type'));
            }
            if (!is_null($request->input('filters.school_id'))) {
                $teachers->where('teachers.school_id', $request->input('filters.school_id'));
            }

            if (!is_null($request->input('filters.search'))) {
                $teachers->where(function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $teachers_data = $teachers->get()->toArray();
        // dd($teachers_data);
        $spreadsheet = new Spreadsheet();

        $security = $spreadsheet->getSecurity();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getProtection()->setSheet(true);

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OpenToMe2#");

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(40);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(30);
        $sheet->getColumnDimension('H')->setWidth(30);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(30);
        $sheet->getColumnDimension('K')->setWidth(30);
        $sheet->getColumnDimension('L')->setWidth(30);
        $sheet->getColumnDimension('M')->setWidth(30);
        $sheet->getColumnDimension('N')->setWidth(30);
        $sheet->getColumnDimension('O')->setWidth(30);
        $sheet->getColumnDimension('P')->setWidth(30);

        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A1:P1')->applyFromArray($styleArray);

        // Set table header
        $sheet->setCellValue('A1', strtoupper('#'));
        $sheet->setCellValue('B1', strtoupper('Teachers ID'));
        $sheet->setCellValue('C1', strtoupper('Surname'));
        $sheet->setCellValue('D1', strtoupper('First Name'));
        $sheet->setCellValue('E1', strtoupper('Other Name'));
        $sheet->setCellValue('F1', strtoupper('Sex'));
        $sheet->setCellValue('G1', strtoupper('Email'));
        $sheet->setCellValue('H1', strtoupper('Phone'));
        $sheet->setCellValue('I1', strtoupper('Contact Address'));
        $sheet->setCellValue('J1', strtoupper('State of Origin'));
        $sheet->setCellValue('K1', strtoupper('School Code'));
        $sheet->setCellValue('L1', strtoupper('School Name'));
        $sheet->setCellValue('M1', strtoupper('School Address'));
        $sheet->setCellValue('N1', strtoupper('School LGA'));
        $sheet->setCellValue('O1', strtoupper('School Type'));
        $sheet->setCellValue('P1', strtoupper('School Category'));

        // Set table data
        foreach ($teachers_data as $key => $value) {
            // dd($value['user']['lga']);
            $sheet->setCellValue('A' . ($key + 2), ($key + 1));
            $sheet->setCellValue('B' . ($key + 2), $value['user']['userid']);
            $sheet->setCellValue('C' . ($key + 2), $value['user']['lname']);
            $sheet->setCellValue('D' . ($key + 2), $value['user']['fname'] ?? '');
            $sheet->setCellValue('E' . ($key + 2), $value['user']['mname'] ?? '');
            $sheet->setCellValue('F' . ($key + 2), $value['user']['sex'] ?? '');
            $sheet->setCellValue('G' . ($key + 2), $value['user']['email']);
            $sheet->setCellValue('H' . ($key + 2), $value['user']['phone']);
            $sheet->setCellValue('I' . ($key + 2), $value['user']['address']);
            $sheet->setCellValue('J' . ($key + 2), (!is_null($value['user']['lga'])) ?  $value['user']['lga']['state']['stname'] . $value['user']['lga']['lganame'] : '');
            $sheet->setCellValue('K' . ($key + 2), $value['school']['school_code']);
            $sheet->setCellValue('L' . ($key + 2), $value['school']['school_name']);
            $sheet->setCellValue('M' . ($key + 2), $value['school']['address'] ?? '');
            $sheet->setCellValue('N' . ($key + 2), $value['school']['lga']['lganame'] ?? '');
            $sheet->setCellValue('O' . ($key + 2), $value['school']['school_type']['type'] ?? '');
            $sheet->setCellValue('P' . ($key + 2), $value['school']['school_admission_category']['school_category'] ?? '');
        }

        $writer = new Xlsx($spreadsheet);

        // set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=Transaction_report.xlsx');
        header('Cache-Control: max-age=0');

        return $writer->save('php://output');
    }



    public function getSubjectTeachingHistory(Request $request, $user_id)
    {

        // dd($request->all());
        $history = SubjectTeacher::with(['user', 'subject', 'programme', 'sessionTerm', 'classSchool'])->where('user_id', $user_id);
        if ($request->has('filters') && !is_null($request->filters)) {
            $history->whereHas('sessionTerm', function ($query) use ($request) {
                $query->where('session_id', $request->input('filters.session'));
            });
        }
        return response()->json(['status' => true, 'data' => $history->paginate(20)]);
    }

    public function getClassTeachingHistory(Request $request, $user_id)
    {

        $history = ClassTeacher::with(['user', 'class_school', 'sessionTerm'])->where('user_id', $user_id);
        if ($request->has('filters') && !is_null($request->filters)) {
            $history->whereHas('sessionTerm', function ($query) use ($request) {
                $query->where('session_id', $request->input('filters.session'));
            });
        }
        return response()->json(['status' => true, 'data' => $history->paginate(20)]);
    }

    public function add_teachers_for_content(Request $request)
    {
        $teacher = DigitalContentTeacher::firstOrNew([
            'user_id' => $request->user_id
        ]);
        $teacher->save();

        return true;
    }

    public function remove_teachers_for_content($user_id)
    {
        $teacher = DigitalContentTeacher::where('user_id', $user_id)->delete();

        return true;
    }

    public function migrate_teacher(Request $request)
    {
        $newSessionTermId = $request->session_term_id;

        $newSessionTerm = DB::table('session_terms')->where('id', $newSessionTermId)->first();
        if (!$newSessionTerm) {
            return response()->json(['message' => 'New Session Term not found.'], 404);
        }

        if ($newSessionTerm->term_id == 1) {
            return response()->json(['message' => 'Cannot migrate into First Term'], 400);
        }
        $old_term_id = $newSessionTerm->term_id - 1;
        $oldSessionTerm = DB::table('session_terms')
            ->select('id', 'session_id', 'term_id')
            ->where('session_id', $newSessionTerm->session_id)
            ->where('term_id', $old_term_id)
            ->first();
        if (!$oldSessionTerm) {
            return response()->json(['message' => 'Previous Session Term not found.'], 404);
        }

        if (!isset($oldSessionTerm->id)) {
            \Log::error('Old session term missing id', (array)$oldSessionTerm);
            return response()->json(['message' => 'Invalid session term data.'], 500);
        }

        $oldSessionTermId = $oldSessionTerm->id;
        \Log::info("Old Session Term ID: $oldSessionTermId");

        // Check if teachers exist
        $teacherCount = DB::table('teacher_schools')
            ->where('session_term_id', $oldSessionTermId)
            ->count();
        if ($teacherCount === 0) {
            return response()->json(['message' => 'No teachers to migrate.'], 404);
        }

        try {
            dispatch(new MigrateTeachersJob($oldSessionTermId, $newSessionTermId));

            return response()->json(['message' => 'Migration queued successfully. You will be notified upon completion.']);
        } catch (\Exception $e) {
            \Log::error("Failed to queue migration: " . $e->getMessage());
            return response()->json(['message' => 'Failed to queue migration: ' . $e->getMessage()], 500);
        }
    }

    public function migrate_subject_teacher(Request $request)
    {
        $newSessionTermId = $request->session_term_id;

        $newSessionTerm = DB::table('session_terms')->where('id', $newSessionTermId)->first();
        if (!$newSessionTerm) {
            return response()->json(['message' => 'New Session Term not found.'], 404);
        }

        if ($newSessionTerm->term_id == 1) {
            return response()->json(['message' => 'Cannot migrate into First Term'], 400);
        }
        $old_term_id = $newSessionTerm->term_id - 1;
        $oldSessionTerm = DB::table('session_terms')
            ->select('id', 'session_id', 'term_id')
            ->where('session_id', $newSessionTerm->session_id)
            ->where('term_id', $old_term_id)
            ->first();
        if (!$oldSessionTerm) {
            return response()->json(['message' => 'Previous Session Term not found.'], 404);
        }

        if (!isset($oldSessionTerm->id)) {
            \Log::error('Old session term missing id', (array)$oldSessionTerm);
            return response()->json(['message' => 'Invalid session term data.'], 500);
        }

        $oldSessionTermId = $oldSessionTerm->id;
        \Log::info("Old Session Term ID: $oldSessionTermId");
// dd($oldSessionTermId);
        // Check if subject teachers exist
        $teacherCount = DB::table('subject_teachers')
            ->where('session_term_id', $oldSessionTermId)
            ->count();
        if ($teacherCount === 0) {
            return response()->json(['message' => 'No subject teachers to migrate.'], 404);
        }

        try {
            dispatch(new MigrateSubjectTeachersJob($oldSessionTermId, $newSessionTermId));

            return response()->json(['message' => 'Migration queued successfully. You will be notified upon completion.']);
        } catch (\Exception $e) {
            \Log::error("Failed to queue migration: " . $e->getMessage());
            return response()->json(['message' => 'Failed to queue migration: ' . $e->getMessage()], 500);
        }
    }
}
