<?php

namespace App\Http\Controllers\Core;

use Carbon\Carbon;
use App\Models\Bece;
use App\Models\User;
use Inertia\Inertia;
use App\Models\Result;
use App\Models\School;
use App\Models\Session;
use App\Models\Student;
use App\Models\StateLga;
use App\Models\ClassSchool;
use App\Models\SessionTerm;
use Illuminate\Support\Arr;
use App\Models\ClassTeacher;
use App\Models\GuardianWard;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\PhysicalChallenge;
use App\Models\CourseRegistration;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Jobs\MigrateStudentsJob;
use App\Models\Admission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\Models\Attendance\Attendance;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use App\Models\Attendance\AttendanceAffectivePsychomotor;
use App\Models\NewBece;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return Inertia::render('Core/Users/Student/Index');
    }

    public function get_duplicate(Request $request)
    {
        $student = $request->data;
        $duplicateed = User::where([
            'lname' => $student['lname'],
            'mname' => $student['mname'],
            'fname' => $student['fname'],
            'sex' => $student['sex'],
            'dob' => $student['dob']
        ])->get();

        return response()->json([
            'data' => $duplicateed
        ], 200);
    }
    public function SaveStudentOriginalRecord(Request $request)
    {
        $students = $request->data;
        foreach ($students as $item) {
            $user = User::where('userid', $item['userid'])->first();

            if ($user) {
                $user->duplicate_status = $item['status'] == 'yes' ? 'active' : 'inactive';
                $user->save();
            }
        }
        return response()->json(['message' => 'Updated duplicated student status'], 200);
    }


    public function downloadCsv(Request $request)
    {
        // dd($request->all());
        $school_name = School::where('id', $request->input("data.school_id"))->first();
        $class_details = getSchoolClassArms($request->input("data.class_programme.class_programme_id"), $request->input("data.school_id"), $request->input("data.class_programme.programme_id"));

        // dd($class_details->toArray());
        if (empty($class_details->toArray())) {
            return response()->json([
                'error' => 'Selected class doesnt have a class arm'
            ], 260);
        }

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(false);
        $security->setLockStructure(false);
        $security->setWorkbookPassword("!" . $school_name->school_name . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($school_name->school_name . 'Student Upload')
            ->setLastModifiedBy($school_name->school_name . " Admin")
            ->setTitle("OGSERA Student Record Upload Template " . $school_name->school_name)
            ->setSubject("student")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Registered student for " . $school_name->school_name)
            ->setKeywords("office 2007 openxml $school_name->school_name Student List ")
            ->setCategory("Uploadable Student format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:f4', 'Dipo');
        $sheet->getProtection()->setSheet(true);

        $sheet->getStyle('B5:H204')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell B5 to F107 (100) editable
        $sheet->getColumnDimension('P')->setVisible(false);
        $sheet->getColumnDimension('Q')->setVisible(false);
        for ($cell = 5; $cell <= 204; $cell++) {
            $validation = $sheet->getCell('E' . $cell)->getDataValidation();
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
            $validation->setFormula1('"male,female"');
            $class_d = $sheet->getCell('F' . $cell)->getDataValidation();
            $class_d->setType(DataValidation::TYPE_LIST);
            $class_d->setErrorStyle(DataValidation::STYLE_STOP);
            $class_d->setAllowBlank(false);
            $class_d->setShowInputMessage(true);
            $class_d->setShowErrorMessage(true);
            $class_d->setShowDropDown(true);
            $class_d->setErrorTitle('Class Input error');
            $class_d->setError('Value is not in list.');
            $class_d->setPromptTitle('Pick from list');
            $class_d->setPrompt('Please pick a value from the drop-down list.');
            $class_d->setFormula1('"' . join(",", array_column($class_details->toArray(), 'class_desc_name')) . '"');
            $spreadsheet->getActiveSheet()->getStyle('G' . $cell)->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_DATE_YYYYMMDDSLASH);
        }

        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:G4')->applyFromArray($styleArray);     // set cells A2 to F7 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:G1');

        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'This excel sheet can only accomodate 200 students at a time. Download another worksheet to add more students. Ensure to fill the Date of Birth in the right format');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to F2
        $sheet->setCellValue('A2', 'Student Registration Template for ' . $school_name->school_name);   //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');
        $sheet->setCellValue('A3', 'Class programme :- ' . $request->input("data.class_programme.class_name") . ' (' . $request->input("data.class_programme.name") . ')');
        $sheet->setCellValue('A4', '#');                                            //  set cell A4 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A8
        $number = 0;
        for ($cell = 5; $cell <= 204; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
            // $sheet->mergeCells('G'.$cell . ':H'.$cell);
        }




        $sheet->setCellValue('B4', 'Surname');
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->setCellValue('C4', 'First Name');
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->setCellValue('D4', 'Middle Name');
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->setCellValue('E4', 'Sex');
        $sheet->getColumnDimension('E')->setWidth(8);
        $sheet->setCellValue('F4', 'Class description');
        $sheet->getColumnDimension('F')->setWidth(17);
        $sheet->setCellValue('G4', 'D.O.B  (YYYY-MM-DD)');
        $sheet->getColumnDimension('G')->setWidth(14);
        $sheet->setCellValue('H4', 'Birth Certificate No');
        $sheet->getColumnDimension('H')->setWidth(18);
        $sheet->setCellValue('P1', $school_name);
        $sheet->setCellValue('P2', 'student');
        $sheet->setCellValue('Q3', $request->input("data.school_id"));
        $sheet->setCellValue('Q4', $request->input("data.class_programme.class_programme_id"));
        $sheet->setCellValue('Q5', $request->input("data.class_programme.programme_id"));


        $writer = new Xlsx($spreadsheet);

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');
        if (ob_get_contents())
            ob_end_clean();
        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }


    public function upload_multiple_student(Request $request)
    {
        $ses_term = getActiveSessionTerm();

        $messg = auth()->user()->fname . " " . auth()->user()->lname . " uploaded multiple students" . $ses_term;

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

        $spreadsheet = IOFactory::load($request->file('file'));
        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $schName = $sheet->getCell('P1')->getValue();
        $name = $sheet->getCell('P2')->getValue();
        $school_id = $sheet->getCell('Q3')->getValue();
        $class_programme_id = $sheet->getCell('Q4')->getValue();
        $programme_id = $sheet->getCell('Q5')->getValue();

        $school_class_arms = getSchoolClassArms($class_programme_id, $school_id, $programme_id);

        if (empty($school_class_arms->toArray())) {
            return response()->json([
                'error' => 'Class Arm Could not be resolved. got to Central IS >> School & Class Info. to update.'
            ], 260);
        }
        if (!is_null($schName)  && $name == 'student' && !is_null($school_id) &&  !is_null($class_programme_id) && !is_null($programme_id)) {
            $response = [];
            $status_code = 0;
            for ($row = 5; $row <= $highestRow; $row++) {
                $lname = (string) $sheet->getCellByColumnAndRow(2, $row)->getValue();
                $fname = (string) $sheet->getCellByColumnAndRow(3, $row)->getValue();
                $mname = (string) $sheet->getCellByColumnAndRow(4, $row)->getValue();
                $sex = "";
                if (strtolower(substr((string) $sheet->getCellByColumnAndRow(5, $row)->getValue(), 0, 1)) == 'f') {
                    $sex = 'female';
                }

                if (strtolower(substr((string) $sheet->getCellByColumnAndRow(5, $row)->getValue(), 0, 1)) == 'm') {
                    $sex = 'male';
                }


                $class_d = (string) $sheet->getCellByColumnAndRow(6, $row)->getValue();
                $birth_cert_no = (string) $sheet->getCellByColumnAndRow(8, $row)->getValue();
                $dob = (string) $sheet->getCellByColumnAndRow(7, $row)->getFormattedValue();
                $dob  = str_replace('/', '-', $dob);
                $class_id = '';
                if ($fname != null && $lname != null && $sex != null && in_array($sex, ['male', 'female']) && $class_d != null && $dob != null && $dob != '0000-00-00') {

                    foreach ($school_class_arms as $key => $value) {
                        if ($value->class_desc_name == $class_d) {
                            $class_id = $value->class_school_id;
                            break;
                        }
                    }

                    $fulldetails = 'Student ' . $lname . ' ' . $fname . ' ' . $sex . ' ' . $dob . ' already exist ';
                    $checkForDuplicate = User::where([
                        'lname' => $lname,
                        'fname' => $fname,
                        'sex' => $sex,
                        'dob' => $dob
                    ])->count();
                    if ($checkForDuplicate > 0) {
                        array_push($response, ['error' => $fulldetails]);
                        $status_code = 202;
                    } else {
                        //beging Transaction
                        DB::transaction(function () use ($fname, $lname, $mname, $dob, $sex, $school_id, $class_id, $ses_term, &$status_code, $response, $birth_cert_no) {
                            $user = User::create([
                                'user_type_id' => 4,
                                'fname' => $fname,
                                'lname' => $lname,
                                'mname' => $mname,
                                'dob' => $dob,
                                'email_verified_at' => Carbon::now(),
                                'password' => Hash::make('12345678'),
                                'sex' => $sex,
                                'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
                            ]);

                            Student::create([
                                'user_id' => $user->id,
                                'school_id' => $school_id,
                                'birth_cert_no' => $birth_cert_no
                            ]);

                            Registration::create([
                                'user_id' => $user->id,
                                'school_id' => $school_id,
                                'class_school_id' => $class_id,
                                'session_term_id' => $ses_term->id
                            ]);
                            array_push($response, ['student' => $user]);
                            $status_code = 203;
                        });
                    }
                }
                // else {
                //     array_push($response, ['error' => 'Incomplete data']);
                //     $status_code = 202;
                // }
            }
            activity()->log($messg);

            return response()->json($response, $status_code);
        } else {
            return response([
                'error' => 'Wrong file uploaded for student, please check  the data and try again'
            ], 205);
        }
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $request->validate([
            'lname' => 'required',
            'fname' => 'required',
            'mname' => 'required',
            'sex' => 'required',
            'school_id' => 'required',
            'dob' => 'required',
            'lga_id' => 'required',
            'lga_of_birth_id' => 'required',
            'physically_challenged' => 'required',
            'lga_of_birth_id' => 'required',
        ]);

        $checkCreds = User::where([
            'lname' => $request->lname,
            'fname' => $request->fname,
            'mname' => $request->fname,
            'sex' => $request->sex,
            'dob' => $request->dob
        ])->count();

        if ($checkCreds > 0) {
            return response()->json(['message' => "(Surname)  (Firstname) (Sex) (dob) already exist"], 209);
        }

        $path = 'avatars/students/'; //   define the file storage path to store the file

        DB::transaction(function () use ($request, $path, &$_student) {
            $user = User::create([
                'fname' => $request->fname,
                // 'userid' => $request->student_id,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'sex' => $request->sex,
                'dob' => $request->dob,
                'password' => Hash::make(strtolower($request->lname)),
                'user_type_id' => 4,
                'lga_id' => $request->lga_id,
                'physically_challenged' => $request->physically_challenged,
                'lga_of_birth_id' => $request->lga_of_birth_id,
                'email_verified_at' => now(),
            ]);

            $session_term =  getActiveSessionTerm();

            $student = Student::create([
                'user_id' => $user->id,
                'school_id' => $request->school_id,
                'entry_session_id' =>  $session_term->session_id,
                'birth_cert_no' => $request->birth_cert_no,
                'profile_completed' => 'yes'
            ]);
            if ($request->class_id !== "notset") {

                $registration = Registration::create([
                    'user_id' => $user->id,
                    'school_id' => $request->school_id,
                    'class_school_id' => $request->class_id,
                    'session_term_id' => $session_term->id
                ]);
            }
            $_student = $student;
            $user->image = ($request->image == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($request->image, $path, $user->id);
            $user->save();

            activity()
                ->on($student)->log('Created a student');
        });


        return response()->json(['status' => true, 'data' => "Student created"]);
    }


    public function get_student_analytics(Request $request)
    {
        $sesterm = getActiveSessionTerm();

        $analytics = Student::join('users', 'students.user_id', '=', 'users.id')
            ->join('registrations as reg', 'reg.user_id', 'users.id')
            ->join('schools', 'students.school_id', '=', 'schools.id')
            ->select(DB::raw("COUNT(students.user_id) AS total,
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
                            SUM(schools.school_type_id = 4 AND users.sex = 'female') AS total_combine_female
                    "))
            ->where('reg.session_term_id', $sesterm->id);

        $profile_analytics = DB::table('schools')
            ->join('school_types as st', 'schools.school_type_id', 'st.id')
            ->leftJoin('students as stu', 'stu.school_id', 'schools.id')
            ->leftJoin('users', 'stu.user_id', '=', 'users.id')
            ->select(DB::raw("st.*, COUNT(stu.user_id) AS 'TOTAL_STUDENTS',
                                SUM(stu.profile_completed = 'yes') AS 'TOTAL_COMPL'"));

        $total_lin = Student::join('users', 'students.user_id', '=', 'users.id')
            ->join('schools', 'schools.id', 'students.school_id')
            ->whereNotNull('users.userid');


        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $analytics->where('schools.school_type_id',  1);
                    $profile_analytics->where('schools.school_type_id',  1);
                    $total_lin->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $analytics->where('schools.school_type_id', '>', 1);
                    $profile_analytics->where('schools.school_type_id', '>', 1);
                    $total_lin->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $analytics->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
            $profile_analytics->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
            $total_lin->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        // restric teacher record for school Admin
        if ($request->user()->teacher /*&& $request->user()->teacher->is_school_admin == 'yes'*/) {
            $analytics->where('schools.id', $request->user()->teacher->school_id);
            $profile_analytics->where('schools.id', $request->user()->teacher->school_id);
            $total_lin->where('schools.id', $request->user()->teacher->school_id);
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $analytics->where('schools.state_lga_id', $request->input('filters.lga'));
                $profile_analytics->where('schools.state_lga_id', $request->input('filters.lga'));
                $total_lin->where('schools.state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
                $analytics->where('schools.school_type_id', $request->input('filters.school_type'));
                $profile_analytics->where('schools.school_type_id', $request->input('filters.school_type'));
                $total_lin->where('schools.school_type_id', $request->input('filters.school_type'));
            }

            if (!is_null($request->input('filters.sex'))) {
                $analytics->where('users.sex', $request->input('filters.sex'));
                $profile_analytics->where('users.sex', $request->input('filters.sex'));
                $total_lin->where('users.sex', $request->input('filters.sex'));
            }

            if (!is_null($request->input('filters.categories'))) {
                $analytics->where('schools.school_category', $request->input('filters.categories'));
                $profile_analytics->where('schools.school_category', $request->input('filters.categories'));
                $total_lin->where('schools.school_category', $request->input('filters.categories'));
            }

            if (!is_null($request->input('filters.school_id.id'))) {
                $analytics->where('schools.id', $request->input('filters.school_id.id'));
                $profile_analytics->where('schools.id', $request->input('filters.school_id.id'));
                $total_lin->where('schools.id', $request->input('filters.school_id.id'));
            }
        }

        $profile_analytics->groupBy('st.id');

        return response()->json([
            'status' => true,
            'data' => $analytics->first(),
            'profile' => $profile_analytics->get(),
            'total_lin' => $total_lin->count()
        ]);
    }



    public function get_student_class_analytics($school_id)
    {
        $data['MALE'] = [];
        $data['FEMALE'] = [];
        $data['CLASS'] = [];

        $sesterm = getActiveSessionTerm();
        $school = School::where('id', $school_id)->first();

        if ($school) {
            $code = "";
            if ($school->school_type_id == 1)
                $code = "('PRY')";
            if ($school->school_type_id == 2)
                $code = "('J_SEC')";
            if ($school->school_type_id == 3)
                $code = "('S_SEC')";
            if ($school->school_type_id == 4)
                $code = "('J_SEC', 'S_SEC')";


            $class = DB::select("SELECT
                                c.name,
                                IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                                IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                                FROM registrations r
                                JOIN users u ON r.user_id = u.id
                                JOIN class_schools cs ON r.class_school_id = cs.id
                                JOIN class_descriptions cd ON cs.class_description_id = cd.id
                                JOIN class_programmes cp ON cd.class_programme_id = cp.id
                                RIGHT JOIN classes c ON cp.classes_id = c.id AND r.school_id = $school->id AND r.session_term_id = $sesterm->id
                                WHERE c.school_type_code IN $code
                                GROUP BY  c.name ORDER BY c.id ASC");


            $data['MALE'] = array_map('intval', array_column($class, 'MALE'));
            $data['FEMALE'] = array_map('intval', array_column($class, 'FEMALE'));
            $data['CLASS'] = array_column($class, 'name');
        }

        return response()->json(['status' => true, 'data' => $data]);
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Student  $students
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $student = DB::table('students')
            ->select('students.*', 'users.*', 'schools.school_name', 'schools.school_logo', 'state_lgas.lganame', 'school_types.type AS school_type', 'schools.school_code')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('schools', 'students.school_id', '=', 'schools.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id');

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $student->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $student->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $student->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        // restric teacher record for school Admin
        if ($request->user()->teacher /*&& $request->user()->teacher->is_school_admin == 'yes'*/) {
            $student->where('schools.id', $request->user()->teacher->school_id);
        }

        // check if filters are being selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.sex'))) {
                $student->where('sex', $request->input('filters.sex'));
            }

            if (!is_null($request->input('filters.school_id'))) {
                $school_id = $request->input('filters.school_id.id') ? $request->input('filters.school_id.id') : $request->input('filters.school_id');
                $student->where('school_id', $school_id);
            }

            if (!is_null($request->input('filters.school_type')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
                $student->where('schools.school_type_id', $request->input('filters.school_type'));
            }
            if (!is_null($request->input('filters.categories')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
                $student->where('schools.school_category', $request->input('filters.categories'));
            }

            if (!is_null($request->input('filters.lga'))) {
                $student->where('schools.state_lga_id', $request->input('filters.lga'));
            }


            if (!is_null($request->input('filters.search'))) {
                $student->where(function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('schools.school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        return response()->json(['status' => true, 'data' => $student->orderBy('lname', 'asc')->limit(2)->orderBy('userid', 'asc')->paginate(20)], 200);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Students  $students
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::where('id', $request->id)->first();
            $user->religion = $request->religion;
            $user->fname = $request->fname;
            $user->lname = $request->lname;
            $user->mname = $request->mname;
            $user->sex = $request->sex;
            $user->dob = $request->dob;
            $user->address = $request->address;

            if ($request->lga_id != 0) {
                $user->lga_id = $request->lga_id;
            }

            $user->save();

            if ($request->physically_challenged == 'no') {
                $request->challenge_values = [];
            }

            $student = Student::where('user_id', $request->id)->first();

            if ($student) {
                $student->user_id = $request->id;
                $student->physically_challenged = $request->physically_challenged;
                $student->challenges_value = count($request->challenge_values) > 0 ? json_encode($request->challenge_values) : null;
                $student->lga_of_birth_id = $request->lga_of_birth_id;
                $student->profile_completed = 'yes';

                $student->save(); // <-- This triggers model events
            }
        });
        return response()->json(['message' => "Student updated Successfully"], 200);
    }


    public function purge_student_data(Request $request)
    {
        try {
            //code...
            DB::transaction(function () use ($request) {
                $user = User::where('id', $request->user_id)->first();
                $user->syncRoles([]);
                Result::where('user_id', $request->user_id)->delete();
                AttendanceAffectivePsychomotor::join('registrations', 'attendance_affective_psychomotor.registration_id', 'registrations.id')
                    ->where('user_id', $request->user_id)->delete();
                $reg = Registration::where('user_id', $request->user_id)->get();
                Attendance::whereIn('registration_id', array_column($reg->toArray(), 'id'))->delete();
                CourseRegistration::whereIn('registration_id', array_column($reg->toArray(), 'id'))->delete();
                $registration = Registration::where('user_id', $request->user_id)->first();

                if ($registration) {
                    DB::table("result_comments")->where('registration_id', $registration->id)->delete();
                    $registration->delete();
                }

                Student::where('user_id', $request->user_id)->delete();

                $user->delete();
            });

            return response()->json(['status' => true, 'message' => "Student deleted Successfully"]);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }

    public function remove_from_class(Request $request)
    {
        // DB::transaction(function () use ($request) {
        try {

            $acticveSesTerm = getActiveSessionTerm();
            $reg = Registration::where(['user_id' => $request->user_id, 'session_term_id' => $acticveSesTerm->id])->first();
            AttendanceAffectivePsychomotor::where('registration_id', $reg->id)->delete();
            Attendance::where('registration_id', $reg->id)->delete();
            CourseRegistration::where('registration_id', $reg->id)->delete();
            Result::where('user_id', $request->user_id)->delete();
            DB::table("result_comments")->where('registration_id', $reg->id)->delete();
            $reg->delete();
            return response()->json(['status' => true, 'message' => "Student Successfully removed from class Successfully"]);
        } catch (\Exception $e) {
            return response()->json(['status' => true, 'message' => $e->getMessage()]);
        }




        // });
    }



    public function purge_student_data_all(Request $request, $school_id)
    {
        $auth = DB::select('select * from users where id = ?', [Auth::id()]);
        $hashedPassword = $auth[0]->password;

        if (Hash::check($request->password, $hashedPassword)) {
            $student = Student::where('school_id', $school_id)->get();
            foreach ($student as $key => $value) {

                DB::transaction(function () use ($value) {
                    $user = User::where('id', $value->user_id)->first();
                    $user->syncRoles([]);
                    Result::where('user_id', $value->user_id)->delete();
                    $reg = Registration::where('user_id', $value->user_id)->get();
                    Attendance::whereIn('registration_id', array_column($reg->toArray(), 'id'))->delete();
                    CourseRegistration::whereIn('registration_id', array_column($reg->toArray(), 'id'))->delete();
                    Registration::where('user_id', $value->user_id)->delete();
                    Student::where('user_id', $value->user_id)->delete();
                    $user->delete();
                });
            }

            return response()->json(['status' => false, 'message' => "Student deleted Successfully"]);
        } else {
            return response()->json(['status' => false, 'message' => "Incorrect Password Supplied"], 500);
        }
        // }
    }

    public function generate_number($school_id)
    {
        DB::select(
            "UPDATE  registrations r
            JOIN students s ON r.user_id = s.user_id
            JOIN class_schools cs ON r.class_school_id = cs.id
            JOIN class_descriptions cd ON cs.class_description_id = cd.id
            JOIN class_programmes cp ON cd.class_programme_id = cp.id
            JOIN classes c ON cp.classes_id = c.id

            SET s.entry_session_id = CASE
                WHEN c.id =1  THEN 7
                WHEN c.id =2  THEN 6
                WHEN c.id =3  THEN 7
                WHEN c.id =4  THEN 6
                WHEN c.id =5  THEN 7
                WHEN c.id =6  THEN 6
                WHEN c.id =7  THEN 5
                WHEN c.id =8  THEN 4
                WHEN c.id =9  THEN 3
                WHEN c.id =10  THEN 2
                WHEN c.id =11  THEN 7
                WHEN c.id =12  THEN 6
                WHEN c.id =13  THEN 5
                WHEN c.id =14  THEN 4
                WHEN c.id =15  THEN 3
                WHEN c.id =16  THEN 2

                ELSE NULL
                END

            WHERE
            s.entry_session_id IS NULL"
        );
        $gen = generate_student_number($school_id);
        if ($gen) {
            return response()->json(['message' => "Operation Successful"], 200);
        }
        return response()->json(['message' => "Error Generating Student Number"], 500);
    }


    public function uncompleted_student_data(Request $request)
    {
        $student = DB::table('students')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('schools', 'students.school_id', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->leftJoin('state_lgas as sl', 'users.lga_id', '=', 'sl.id')
            ->leftJoin('registrations', 'users.id', 'registrations.user_id')
            ->leftJoin('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('programmes as p', 'p.id', 'cp.programme_id')
            ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
            ->leftJoin('class_teachers as ct', 'ct.class_school_id', 'cs.id')
            ->select(
                'users.*',
                'sl.state_id',
                'students.user_id',
                'p.name as progname',
                'students.birth_cert_no',
                'students.physically_challenged',
                'students.challenges_value',
                'c.name as class_name',
                'cd.name as class_desc_name'
            )
            ->where('students.profile_completed', 'no')
            ->where('registrations.session_term_id', getActiveSessionTerm()->id)
            ->where(function ($w) {
                return $w->whereNotIn('sex', ['male', 'female'])
                    ->orWhere('dob', '0000-00-00')
                    ->orWhereNull('dob')
                    //->orWhereNull('birth_cert_no')
                    ->orWhereNull('lga_id')
                    ->orWhereNull('lga_of_birth_id')
                    ->orWhereNull('physically_challenged');
            });


        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $student->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        // restric teacher record for school Admin
        if ($request->user()->teacher && $request->user()->teacher->is_school_admin == 'yes') {
            $student->where('schools.id', $request->user()->teacher->school_id);
        }

        // restric teacher record for class Teacher
        if ($request->user()->teacher && isCurrentClassTeacher($request->user()->id) && $request->user()->teacher->is_school_admin != 'yes') {

            $session_term  = getActiveSessionTerm();
            $ct = ClassTeacher::where('user_id', Auth::user()->id)
                ->where('session_term_id', $session_term->id ?? -1);

            if ($ct->count() > 0) {
                $student->whereIn('registrations.class_school_id', array_column($ct->get()->toArray(), 'class_school_id'));
            }
        }

        // check if filters are being selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.sex'))) {
                $student->where('sex', $request->input('filters.sex'));
            }

            if (!is_null($request->input('filters.school_id'))) {
                $student->where('school_id', $request->input('filters.school_id'));
            }

            if (!is_null($request->input('filters.class_school_id'))) {
                $student->where('registrations.class_school_id', $request->input('filters.class_school_id'));
            }

            if (!is_null($request->input('filters.programme_id'))) {
                $student->where('p.id', $request->input('filters.programme_id'));
            }

            if (!is_null($request->input('filters.search'))) {
                $student->where(function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        // $student->toSql();
        return response()->json(['status' => true, 'data' => $student->orderBy('lname', 'asc')->orderBy('userid', 'asc')->groupBy('id')->paginate(40)]);
    }
    public function uncompleted_jss3_student_data(Request $request)
    {
        $student = DB::table('students')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('schools', 'students.school_id', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->leftJoin('state_lgas as sl', 'users.lga_id', '=', 'sl.id')
            ->leftJoin('registrations', 'users.id', 'registrations.user_id')
            ->leftJoin('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('programmes as p', 'p.id', 'cp.programme_id')
            ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
            ->leftJoin('class_teachers as ct', 'ct.class_school_id', 'cs.id')
            ->select(
                'users.*',
                'sl.state_id',
                'students.user_id',
                'p.name as progname',
                'students.birth_cert_no',
                'students.physically_challenged',
                'students.challenges_value',
                'c.name as class_name',
                'cd.name as class_desc_name'
            )
            ->where('students.profile_completed', 'no')
            ->where('registrations.session_term_id', getActiveSessionTerm()->id)
            ->where('cp.classes_id', 13)
            ->where(function ($w) {
                return $w->whereNotIn('sex', ['male', 'female'])
                    ->orWhere('dob', '0000-00-00')
                    ->orWhereNull('dob')
                    ->orWhere('image', 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848')
                    //->orWhereNull('birth_cert_no')
                    ->orWhereNull('lga_id')
                    ->orWhereNull('lga_of_birth_id')
                    ->orWhereNull('physically_challenged');
            });


        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $student->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        // restric teacher record for school Admin
        if ($request->user()->teacher && $request->user()->teacher->is_school_admin == 'yes') {
            $student->where('schools.id', $request->user()->teacher->school_id);
        }

        // restric teacher record for class Teacher
        if ($request->user()->teacher && isCurrentClassTeacher($request->user()->id) && $request->user()->teacher->is_school_admin != 'yes') {

            $session_term  = getActiveSessionTerm();
            $ct = ClassTeacher::where('user_id', Auth::user()->id)
                ->where('session_term_id', $session_term->id ?? -1);

            if ($ct->count() > 0) {
                $student->whereIn('registrations.class_school_id', array_column($ct->get()->toArray(), 'class_school_id'));
            }
        }

        // check if filters are being selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.sex'))) {
                $student->where('sex', $request->input('filters.sex'));
            }

            if (!is_null($request->input('filters.school_id'))) {
                $student->where('school_id', $request->input('filters.school_id'));
            }

            if (!is_null($request->input('filters.class_school_id'))) {
                $student->where('registrations.class_school_id', $request->input('filters.class_school_id'));
            }

            if (!is_null($request->input('filters.programme_id'))) {
                $student->where('p.id', $request->input('filters.programme_id'));
            }

            if (!is_null($request->input('filters.search'))) {
                $student->where(function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('user_id', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        // $student->toSql();
        return response()->json(['status' => true, 'data' => $student->orderBy('lname', 'asc')->orderBy('userid', 'asc')->groupBy('id')->paginate(40)]);
    }

    public function physical_challenges_data()
    {
        $challenges = PhysicalChallenge::where('status', 'active')->get();
        return $challenges;
    }


    public function uncompleted_student_count(Request $request)
    {
        $student = DB::table('students')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('schools', 'students.school_id', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->join('registrations', 'users.id', 'registrations.user_id')
            ->where('registrations.session_term_id', getActiveSessionTerm()->id)
            ->where('schools.id', $request->user()->teacher->school_id)
            ->where('students.profile_completed', 'no')
            ->where(function ($w) {
                return $w->whereNotIn('sex', ['male', 'female'])
                    ->orWhere('dob', '0000-00-00')
                    ->orWhereNull('dob')
                    //->orWhereNull('birth_cert_no')
                    ->orWhereNull('lga_id')
                    ->orWhereNull('lga_of_birth_id')
                    ->orWhereNull('physically_challenged');
            });

        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $student->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        // restric teacher record for school Admin
        if ($request->user()->teacher && $request->user()->teacher->is_school_admin == 'yes') {
            $student->where('schools.id', $request->user()->teacher->school_id);
        }

        // restric teacher record for class Teacher
        if ($request->user()->teacher && isCurrentClassTeacher($request->user()->id) && $request->user()->teacher->is_school_admin != 'yes') {

            $session_term  = getActiveSessionTerm();
            $ct = ClassTeacher::where('user_id', Auth::user()->id)
                ->where('session_term_id', $session_term->id ?? -1);

            if ($ct->count() > 0) {
                $student->whereIn('registrations.class_school_id', array_column($ct->get()->toArray(), 'class_school_id'));
            }
        }

        return response()->json(['status' => true, 'data' => $student->count()]);
    }

    public function uncompleted_student_page(Request $request)
    {
        return Inertia::render('Core/Users/Student/IncompleteStudent');
    }

    public function uncompleted_jss3_student_page(Request $request)
    {
        return Inertia::render('Core/Users/Student/IncompleteStudentJss3');
    }

    public function download_student_details(Request $request)
    {
        $session_id = SessionTerm::where('id', $request->filters["session_term_id"])->first()->session_id;
        $session_name = Session::where('id', $session_id)->first()->session_name;

        $lga_name = StateLga::where('id', $request->filters["lga"])->first()->lganame;
        $spreadsheet = new Spreadsheet();

        $spreadsheet->getProperties()
            ->setCreator("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA")
            ->setLastModifiedBy("Admin")
            ->setTitle("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA")
            ->setSubject("school")
            //  ->setManager("8ukkjkii")
            ->setDescription("DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS")
            ->setKeywords("office 2007 openxml School List ")
            ->setCategory("Uploadable format");


        $sheet = $spreadsheet->getActiveSheet();

        // $sheet->protectCells('A1:A10', 'Olamideerdtfyghj');
        // $sheet->getProtection()->setSheet(true);
        //unlocking Cells
        $spreadsheet->getActiveSheet()->getStyle('E11:E212')
            ->getProtection()
            ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


        $stylefontColorArray = array(
            'font'  => array(
                'bold'  => true,
                'color' => array('rgb' => 'FFFFFF'),
            )
        );

        $styleColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => '7daf7c',
                ],
            )

        );
        $styleNewColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFEC8B',
                ],
            )

        );
        $styleNewerColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'ADD8E6',
                ],
            )

        );

        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1:H1')->getFont()->setSize(14);
        $sheet->setCellValue('A1', strtoupper("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA"));
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A1:H2')->applyFromArray($styleColorArray);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', strtoupper("DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS"));
        $sheet->getStyle('A2:H2')->getFont()->setSize(12);

        $sheet->getStyle('A2:H2')->getFont()->setBold(true);

        $sheet->mergeCells('A3:H3');
        $sheet->getStyle('A3:H3')->getFont()->setSize(12);
        $sheet->setCellValue('A3', strtoupper("LEARNERS' DETAILS FOR " . $session_name . " ACADEMIC SESSION"));
        $sheet->getStyle('A3:H3')->getFont()->setBold(true);
        $sheet->getStyle('A3:H3')->applyFromArray($styleColorArray);

        if (isset($request->filters["school_id"])) {
            if (isset($request->filters["school_category"])) {
                $sheet->getStyle('B6:M6')->getFont()->setSize(12);
                $sheet->setCellValue('B6', strtoupper("SCHOOL CATEGORY:  " . $request->filters["school_category"]));
                $sheet->getStyle('B6')->getFont()->setBold(true);
                $sheet->mergeCells('B6:C6');
            } else {
                $sheet->getStyle('B6:M6')->getFont()->setSize(12);
                $sheet->setCellValue('B6', strtoupper("SCHOOL CATEGORY:  Not Selected"));
                $sheet->getStyle('B6')->getFont()->setBold(true);
                $sheet->mergeCells('B6:C6');
            }

            $sheet->setCellValue('B7', strtoupper("NAME OF SCHOOL:"));
            $sheet->getStyle('B7')->getFont()->setBold(true);

            $sheet->setCellValue('C7', strtoupper($request->filters["school_id"]["school_name"]));
            $sheet->getStyle('C7')->getFont()->setBold(true);
            $sheet->mergeCells('C7:D7');

            $sheet->setCellValue('B8', strtoupper("LGA:  " . $lga_name));
            $sheet->getStyle('B8')->getFont()->setBold(true);
            $sheet->mergeCells('B8:C8');

            $sch_details = School::where('id', $request->filters["school_id"]["id"])->first();

            $sheet->setCellValue('D6', strtoupper("SCHOOL EMAIL: ") . $sch_details->school_email);
            $sheet->getStyle('D6')->getFont()->setBold(true);
            $sheet->mergeCells('D6:E6');

            $sheet->setCellValue('F6', strtoupper("SCHOOL ADDRESS: ") . $sch_details->address);
            $sheet->getStyle('F6')->getFont()->setBold(true);
            $sheet->mergeCells('F6:I6');

            $sheet->setCellValue('D8', strtoupper("SCHOOL COORDINATE:   Latitude:  " . $sch_details->latitude . '°' . "     Longitude:  " . $sch_details->longitude . '°'));
            $sheet->getStyle('D8')->getFont()->setBold(true);
            $sheet->mergeCells('D8:E8');

            $sheet->setCellValue('F8', strtoupper("SCHOOL TYPE: ") . $sch_details->school_category);
            $sheet->getStyle('F8')->getFont()->setBold(true);
            $sheet->mergeCells('F8:I8');
        }


        $sheet->setCellValue('A9', strtoupper("SECTION A: PERSONAL INFORMATION"));
        $sheet->getStyle('A9')->getFont()->setBold(true);
        $sheet->mergeCells('A9:M9');
        $sheet->getStyle('A9')->applyFromArray($styleColorArray);

        $sheet->setCellValue('N9', strtoupper("SECTION B: SCHOOL DETAILS"));
        $sheet->getStyle('N9')->getFont()->setBold(true);
        $sheet->mergeCells('N9:Y9');
        $sheet->getStyle('N9')->applyFromArray($styleNewColorArray);

        $sheet->setCellValue('Z9', strtoupper("SECTION B: PARENT/GUARDIAN INFORMATION"));
        $sheet->getStyle('Z9')->getFont()->setBold(true);
        $sheet->mergeCells('Z9:AF9');
        $sheet->getStyle('Z9')->applyFromArray($styleNewerColorArray);

        $sheet->setCellValue('A10', strtoupper("S/N"));
        $sheet->getStyle('A10')->getFont()->setBold(true);

        $sheet->setCellValue('B10', strtoupper("SURNAME"));
        $sheet->getStyle('B10')->getFont()->setBold(true);

        $sheet->setCellValue('C10', strtoupper("FIRST NAME"));
        $sheet->getStyle('C10')->getFont()->setBold(true);

        $sheet->setCellValue('D10', strtoupper("MIDDLE NAME"));
        $sheet->getStyle('D10')->getFont()->setBold(true);

        $sheet->setCellValue('E10', strtoupper("GENDER"));
        $sheet->getStyle('E10')->getFont()->setBold(true);

        $sheet->setCellValue('F10', strtoupper("DATE OF BIRTH (DD/MM/YYYY)"));
        $sheet->getStyle('F10')->getFont()->setBold(true);

        $sheet->setCellValue('G10', strtoupper("AGE"));
        $sheet->getStyle('G10')->getFont()->setBold(true);

        $sheet->setCellValue('H10', strtoupper("BIRTH IDENTIFICATION (NATIONAL POPULATION COMMISSION (NPC) BIRTH CERTIFICATE, AFFIDAVIT OR NONE"));
        $sheet->getStyle('H10')->getFont()->setBold(true);

        $sheet->setCellValue('I10', strtoupper("LGA OF BIRTH"));
        $sheet->getStyle('I10')->getFont()->setBold(true);

        $sheet->setCellValue('J10', strtoupper("NATIONALITY"));
        $sheet->getStyle('J10')->getFont()->setBold(true);

        $sheet->setCellValue('K10', strtoupper("STATE OF ORIGIN"));
        $sheet->getStyle('K10')->getFont()->setBold(true);

        $sheet->setCellValue('L10', strtoupper("LGA OF ORIGIN"));
        $sheet->getStyle('L10')->getFont()->setBold(true);

        $sheet->setCellValue('M10', strtoupper("Challenges"));
        $sheet->getStyle('M10')->getFont()->setBold(true);

        $sheet->setCellValue('N10', strtoupper("NAME OF SCHOOL"));
        $sheet->getStyle('N10')->getFont()->setBold(true);

        $sheet->setCellValue('O10', strtoupper("SCHOOL ADDRESS"));
        $sheet->getStyle('O10')->getFont()->setBold(true);

        $sheet->setCellValue('P10', strtoupper("LOCAL GOVERNMENT AREA / ZONE THAT THE SCHOOL IS LOCATED"));
        $sheet->getStyle('P10')->getFont()->setBold(true);

        $sheet->setCellValue('Q10', strtoupper("SCHOOL LOCATION"));
        $sheet->getStyle('Q10')->getFont()->setBold(true);

        $sheet->setCellValue('R10', strtoupper("SCHOOL CATEGORY"));
        $sheet->getStyle('R10')->getFont()->setBold(true);

        $sheet->setCellValue('S10', strtoupper("LEVEL OF EDUCATION OFFERED"));
        $sheet->getStyle('S10')->getFont()->setBold(true);

        $sheet->setCellValue('T10', strtoupper("LEARNER'S PRESENT CLASS"));
        $sheet->getStyle('T10')->getFont()->setBold(true);

        $sheet->setCellValue('U10', strtoupper("REASON FOR BEING IN PRESENT CLASS"));
        $sheet->getStyle('U10')->getFont()->setBold(true);

        $sheet->setCellValue('V10', strtoupper("CLASS ARM"));
        $sheet->getStyle('V10')->getFont()->setBold(true);

        $sheet->setCellValue('W10', strtoupper("YEAR OF ADMISSION"));
        $sheet->getStyle('W10')->getFont()->setBold(true);

        $sheet->setCellValue('X10', strtoupper("LEARNER ID"));
        $sheet->getStyle('X10')->getFont()->setBold(true);

        $sheet->setCellValue('Y10', strtoupper("SUBJECTS OFFERED"));
        $sheet->getStyle('Y10')->getFont()->setBold(true);

        $sheet->setCellValue('Z10', strtoupper("TITLE"));
        $sheet->getStyle('Z10')->getFont()->setBold(true);

        $sheet->setCellValue('AA10', strtoupper("NAME"));
        $sheet->getStyle('AA10')->getFont()->setBold(true);

        $sheet->setCellValue('AB10', strtoupper("RELATIONSHIP"));
        $sheet->getStyle('AB10')->getFont()->setBold(true);

        $sheet->setCellValue('AC10', strtoupper("HOME ADDRESS"));
        $sheet->getStyle('AC10')->getFont()->setBold(true);

        $sheet->setCellValue('AD10', strtoupper("OCCUPATION"));
        $sheet->getStyle('AD10')->getFont()->setBold(true);

        $sheet->setCellValue('AE10', strtoupper("EMAIL ADDRESS"));
        $sheet->getStyle('AE10')->getFont()->setBold(true);

        $sheet->setCellValue('AF10', strtoupper("PHONE NUMBER"));
        $sheet->getStyle('AF10')->getFont()->setBold(true);

        //SETTING WIDTH
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(24);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(30);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(10);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(30);
        $sheet->getColumnDimension('K')->setWidth(30);
        $sheet->getColumnDimension('L')->setWidth(30);
        $sheet->getColumnDimension('M')->setWidth(60);
        $sheet->getColumnDimension('N')->setWidth(70);
        $sheet->getColumnDimension('O')->setWidth(70);
        $sheet->getColumnDimension('P')->setWidth(30);
        $sheet->getColumnDimension('Q')->setWidth(30);
        $sheet->getColumnDimension('R')->setWidth(30);
        $sheet->getColumnDimension('S')->setWidth(30);
        $sheet->getColumnDimension('T')->setWidth(30);
        $sheet->getColumnDimension('U')->setWidth(30);
        $sheet->getColumnDimension('V')->setWidth(30);
        $sheet->getColumnDimension('W')->setWidth(30);
        $sheet->getColumnDimension('X')->setWidth(30);
        $sheet->getColumnDimension('Y')->setWidth(80);
        $sheet->getColumnDimension('Z')->setWidth(30);
        $sheet->getColumnDimension('AA')->setWidth(60);
        $sheet->getColumnDimension('AB')->setWidth(30);
        $sheet->getColumnDimension('AC')->setWidth(30);
        $sheet->getColumnDimension('AD')->setWidth(30);
        $sheet->getColumnDimension('AE')->setWidth(30);
        $sheet->getColumnDimension('AF')->setWidth(30);


        // TEXT CENTER
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A4')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('K6')->getAlignment()->setHorizontal('center');
        $sheet->getRowDimension('10')->setRowHeight(30);
        $sheet->getStyle('Y1:Z999')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('M1:N999')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('N9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('P')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('U')->getAlignment()->setHorizontal('center')->setWrapText(true);
        $sheet->getStyle('z')->getAlignment()->setHorizontal('center');

        // Setting Vertical Center
        $sheet->getStyle('A')->getAlignment()->setVertical('center');
        $sheet->getStyle('B')->getAlignment()->setVertical('center');
        $sheet->getStyle('C')->getAlignment()->setVertical('center');
        $sheet->getStyle('D')->getAlignment()->setVertical('center');
        $sheet->getStyle('E')->getAlignment()->setVertical('center');
        $sheet->getStyle('F')->getAlignment()->setVertical('center');
        $sheet->getStyle('G')->getAlignment()->setVertical('center');
        $sheet->getStyle('H')->getAlignment()->setVertical('center');
        $sheet->getStyle('I')->getAlignment()->setVertical('center');
        $sheet->getStyle('J')->getAlignment()->setVertical('center');
        $sheet->getStyle('K')->getAlignment()->setVertical('center');
        $sheet->getStyle('L')->getAlignment()->setVertical('center');
        $sheet->getStyle('M')->getAlignment()->setVertical('center');
        $sheet->getStyle('N')->getAlignment()->setVertical('center');
        $sheet->getStyle('O')->getAlignment()->setVertical('center');
        $sheet->getStyle('P')->getAlignment()->setVertical('center');
        $sheet->getStyle('Q')->getAlignment()->setVertical('center');
        $sheet->getStyle('R')->getAlignment()->setVertical('center');
        $sheet->getStyle('S')->getAlignment()->setVertical('center');
        $sheet->getStyle('T')->getAlignment()->setVertical('center');
        $sheet->getStyle('U')->getAlignment()->setVertical('center');
        $sheet->getStyle('V')->getAlignment()->setVertical('center');
        $sheet->getStyle('W')->getAlignment()->setVertical('center');
        $sheet->getStyle('X')->getAlignment()->setVertical('center');
        $sheet->getStyle('Y')->getAlignment()->setVertical('center');
        $sheet->getStyle('Z')->getAlignment()->setVertical('center');
        $sheet->getStyle('AA')->getAlignment()->setVertical('center');
        $sheet->getStyle('AB')->getAlignment()->setVertical('center');
        $sheet->getStyle('AC')->getAlignment()->setVertical('center');
        $sheet->getStyle('AD')->getAlignment()->setVertical('center');
        $sheet->getStyle('AE')->getAlignment()->setVertical('center');
        $sheet->getStyle('AF')->getAlignment()->setVertical('center');


        $student_details = $request->backend_data;

        for ($i = 0; $i < count($student_details); $i++) {
            $dob = $student_details[$i]["dob"];
            $today = date("Y-m-d");
            $diff = date_diff(date_create($dob), date_create($today));
            $age =  $diff->format('%y');


            $registered_subjects = CourseRegistration::without('result', 'subject')
                ->join('registrations', 'registrations.id', 'course_registrations.registration_id')
                ->join('subjects', 'subjects.id', 'course_registrations.subject_id')
                ->select('subjects.subject_name')
                ->where(['registrations.user_id' => $student_details[$i]["user_id"], 'course_registrations.session_term_id' => $request->filters["session_term_id"]])
                ->get()->toArray();

            $parentDetails = GuardianWard::join('users', 'users.id', 'guardian_wards.guardian_ward_user_id')
                ->join('guardians', 'guardians.user_id', 'guardian_wards.guardian_ward_user_id')
                ->select('users.*', 'guardians.occupation', 'guardians.title', 'guardians.relationship')
                ->where('student_ward_user_id', $student_details[$i]["user_id"])->first();


            $student_subjects = [];
            foreach ($registered_subjects as $key => $value) {
                $student_subjects[] = $value['subject_name'];
            }
            $student_subjects = implode(", ", $student_subjects);

            if (isset($student_details[$i]["lga_id"])) {
                $lga_origin = StateLga::where('id', $student_details[$i]["lga_id"])->first()->toArray();
            }
            if (isset($student_details[$i]["lga_of_birth_id"])) {
                $lga_birth = StateLga::where('id', $student_details[$i]["lga_of_birth_id"])->first()->lganame;
            }

            $sheet->setCellValue('A' . $i + 11, $i + 1);
            $sheet->setCellValue('B' . $i + 11, strtoupper($student_details[$i]["lname"]));
            $sheet->setCellValue('C' . $i + 11, strtoupper($student_details[$i]["fname"]));
            $sheet->setCellValue('D' . $i + 11, strtoupper($student_details[$i]["mname"]));
            $sheet->setCellValue('E' . $i + 11, strtoupper($student_details[$i]["sex"]));
            $sheet->setCellValue('F' . $i + 11, strtoupper($student_details[$i]["dob"]));
            $sheet->setCellValue('G' . $i + 11, $age);
            $sheet->getStyle('G' . $i + 11)->getAlignment()->setHorizontal('left');
            $sheet->setCellValue('H' . $i + 11, strtoupper($student_details[$i]["birth_cert_no"]));
            $sheet->setCellValue('I' . $i + 11, strtoupper($lga_birth));
            $sheet->setCellValue('J' . $i + 11, strtoupper("NIGERIA"));
            $sheet->setCellValue('K' . $i + 11, strtoupper($lga_origin["state"]["stname"]));
            $sheet->setCellValue('L' . $i + 11, strtoupper($lga_origin["lganame"]));
            $student_challenge = $student_details[$i]["challenges_value"];
            if ($student_challenge != null) {
                $student_challenge = json_decode($student_challenge, true);
                $studentChallenge = [];
                foreach ($student_challenge as $key => $value) {
                    $challenges = PhysicalChallenge::where('id', $value)->first()->name;
                    $studentChallenge[] = $challenges;
                }
                $studentChallenge = implode(", ", $studentChallenge);
                $sheet->setCellValue('M' . $i + 11, $studentChallenge);
            }
            $sch_det = School::where('id', $student_details[$i]["sch_id"])->first();

            $sheet->setCellValue('N' . $i + 11, strtoupper($sch_det->school_name));
            $sheet->setCellValue('O' . $i + 11, strtoupper($sch_det->address));
            $sheet->setCellValue('P' . $i + 11, strtoupper($sch_det->lga["lganame"]));
            $sheet->setCellValue('Q' . $i + 11, strtoupper('LONG: ' . $sch_det->longitude . '°' . '  ' . 'LAT : ' . $sch_det->latitude . '°'));
            $sheet->setCellValue('R' . $i + 11, strtoupper($sch_det->school_category));
            $sheet->setCellValue('S' . $i + 11, strtoupper($student_details[$i]["progname"]));
            $sheet->setCellValue('T' . $i + 11, strtoupper($student_details[$i]["class_name"]));
            $sheet->setCellValue('V' . $i + 11, strtoupper($student_details[$i]["class_desc_name"]));
            if ($student_details[$i]["entry_session_id"] != null) {
                $entry_session = Session::where('id', $student_details[$i]["entry_session_id"])->first()->session_name;
                $sheet->setCellValue('W' . $i + 11, strtoupper($entry_session));
            }
            $sheet->setCellValue('X' . $i + 11, strtoupper($student_details[$i]["userid"]));
            $sheet->setCellValue('Y' . $i + 11, strtoupper($student_subjects));
            if (isset($parentDetails->title)) {
                $sheet->setCellValue('Z' . $i + 11, strtoupper($parentDetails->title));
            }
            if (isset($parentDetails->lname)) {
                $sheet->setCellValue('AA' . $i + 11, strtoupper($parentDetails->lname . ' ' . $parentDetails->fname . ' ' . $parentDetails->mname));
            }
            if (isset($parentDetails->relationship)) {
                $sheet->setCellValue('AB' . $i + 11, strtoupper($parentDetails->relationship));
            }
            if (isset($parentDetails->address)) {
                $sheet->setCellValue('AC' . $i + 11, strtoupper($parentDetails->address));
            }
            if (isset($parentDetails->occupation)) {
                $sheet->setCellValue('AD' . $i + 11, strtoupper($parentDetails->occupation));
            }
            if (isset($parentDetails->email)) {
                $sheet->setCellValue('AE' . $i + 11, $parentDetails->email);
            }
            if (isset($parentDetails->phone)) {
                $sheet->setCellValue('AF' . $i + 11, strtoupper($parentDetails->phone));
            }
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function profile_uncompleted(Request $request)
    {
        // $incomplete = Student::where(['school_id' => $request->school_id, 'profile_completed' => 'no'])->get();
        // $incomplete = DB::table('students')
        //     ->join('users', 'students.user_id', '=', 'users.id')
        //     ->join('schools', 'students.school_id', '=', 'schools.id')
        //     ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
        //     ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
        //     ->join('registrations', 'users.id', 'registrations.user_id')
        //     ->where('registrations.session_term_id', getActiveSessionTerm()->id)
        //     ->where('school_id', $request->school_id)
        //     ->where(function ($w) {
        //         return $w->whereNotIn('sex', ['male', 'female'])
        //             ->orWhere('dob', '0000-00-00')
        //             ->orWhereNull('dob')
        //             //->orWhereNull('birth_cert_no')
        //             ->orWhereNull('lga_id')
        //             ->orWhereNull('lga_of_birth_id')
        //             ->orWhereNull('physically_challenged');
        //     });
        // return $incomplete;


        if (
            ($request->user()->teacher && isCurrentClassTeacher($request->user()->id))
            || ($request->user()->teacher && $request->user()->teacher->is_school_admin == 'yes')
        ) {

            $count = DB::table('students')
                ->join('users', 'students.user_id', '=', 'users.id')
                ->join('schools', 'students.school_id', '=', 'schools.id')
                ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
                ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
                ->join('state_lgas as sl', 'users.lga_id', '=', 'sl.id')
                ->join('registrations', 'users.id', 'registrations.user_id')
                ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as p', 'p.id', 'cp.programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->join('class_teachers as ct', 'ct.class_school_id', 'cs.id')
                ->where('students.profile_completed', 'no')
                ->where('registrations.session_term_id', getActiveSessionTerm()->id)
                ->where('schools.id', optional($request->user()->teacher)->school_id)
                ->where(function ($w) {
                    return $w->whereNotIn('sex', ['male', 'female'])
                        ->orWhere('dob', '0000-00-00')
                        ->orWhereNull('dob')
                        //->orWhereNull('birth_cert_no')
                        ->orWhereNull('lga_id')
                        ->orWhereNull('lga_of_birth_id')
                        ->orWhereNull('physically_challenged');
                });

            // Restrict teacher record for class Teacher
            if ($request->user()->teacher && isCurrentClassTeacher($request->user()->id) && optional($request->user()->teacher)->is_school_admin != 'yes') {

                $session_term  = getActiveSessionTerm();
                $ct = ClassTeacher::where('user_id', $request->user()->id)
                    ->where('session_term_id', $session_term->id ?? -1);

                if ($ct->count() > 0) {
                    $count->whereIn('registrations.class_school_id', array_column($ct->get()->toArray(), 'class_school_id'));
                }
            }

            return $count->count();
        }

        return 0;
    }



    public function change_school(Request $request)
    {

        DB::transaction(function () use ($request) {

            $acticveSesTerm = getActiveSessionTerm();
            Result::where('user_id', $request->user_id)->delete();
            AttendanceAffectivePsychomotor::join('registrations', 'attendance_affective_psychomotor.registration_id', 'registrations.id')
                ->join('session_term_weeks', 'session_term_weeks.id', 'attendance_affective_psychomotor.session_term_week_id')
                ->where('user_id', $request->user_id)
                ->where('session_term_weeks.session_term_id', $acticveSesTerm->id)
                ->delete();
            $reg = Registration::where(['user_id' => $request->user_id, 'session_term_id' => $acticveSesTerm->id])->get();
            Attendance::whereIn('registration_id', array_column($reg->toArray(), 'id'))->delete();
            CourseRegistration::whereIn('registration_id', array_column($reg->toArray(), 'id'))->delete();

            $registration = Registration::where('user_id', $request->user_id)->first();
            DB::table("result_comments")->where('registration_id', $registration->id)->delete();


            $registration->delete();
            Student::where('user_id', $request->user_id)->update([
                'school_id' => $request->school_id
            ]);
        });

        return response()->json(['status' => true, 'message' => "Student Successfully removed from class Successfully"]);
    }


    public function update_bece_school(Request $request)
    {

        // get active bece admission
        $admission = Admission::with('admission_payments')->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptype_id', 2)
            // ->where('session_id', $sesid)
            // ->where('admissions.status', 'active')
            ->where('admissions.apply_status', 'active')
            ->select('sessions.*', 'admissions.*')
            ->groupBy('admissions.id')
            ->first();
        if (empty($admission)) {
            return response()->json(['status' => false, 'message' => "No active bece admission"], 500);
        }
        $bece = NewBece::where([
            'user_id' => $request->user_id,
            'admission_id' => $admission->id,
        ])->first();
        if (empty($bece)) {
            return response()->json(['status' => false, 'message' => "No Bece Registration for this Student"], 500);
        }
        $bece->prev_sch_id = $request->school_id;
        $bece->save();
        return response()->json(['status' => true, 'message' => "Student Bece School Successfully Updated   "]);
    }

    public function get_lin_student(Request $request)
    {

        $student = User::with('userGuardian')
            ->join('students as s', 's.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 's.school_id')
            ->leftJoin('registrations as r', function ($join) {
                $join->on('r.user_id', '=', 's.user_id')
                    ->orderBy('r.registration_date', 'desc')->limit(1);
            })
            ->leftJoin('class_schools', 'class_schools.id', 'r.class_school_id')
            ->leftJoin('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->leftJoin('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->leftJoin('classes', 'classes.id', 'class_programmes.classes_id')
            ->where('users.userid', $request->lin)
            ->select('sch.address as school_address', 'sch.*', 'users.*', 's.*', 'r.*', 'classes.name as class_name', 'class_descriptions.name as class_desc')
            ->first();
        // $student =  User::join('students as stu', 'stu.user_id', 'u.id')
        //     ->join('schools as s', 's.id', 'stu.school_id')
        //     ->select(
        //         's.school_code',
        //         's.school_name',
        //         's.school_logo',
        //         's.id as sch_id',
        //         'u.id',
        //         'u.image',
        //         'u.userid',
        //         'u.fname',
        //         'u.lname',
        //         'u.mname',
        //         'u.sex',
        //         'u.dob',
        //         'u.lga_id',
        //         'p.name as progname',
        //         'c.name as class_name',
        //         'cd.name as class_desc_name',
        //         'lganame',
        //         'stu.birth_cert_no',
        //         'stu.lga_of_birth_id',
        //         'stu.challenges_value',
        //         'stu.entry_session_id'
        //     )->where('u.userid', $request->lin);
        // $student = $student->first();

        if (is_null($student)) {
            return response()->json(['status' => false, 'message' => "Student with  $request->lin LIN Does not Exist"], 500);
        } else {
            return response()->json(['status' => true, 'data' => $student], 200);
        }
    }
    public function get_sch_class_to_add_student(Request $request)
    {

        //    dd($request->all());
        $sch_id = School::where('school_code', $request->sch_code)->first()->id;
        if (!is_null($sch_id)) {
            $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->join('programmes as p', 'cp.programme_id', 'p.id')
                ->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'p.name as p_name')
                ->where('class_schools.school_id', $sch_id)->where('c.status', 'active')->orderBy('cd.id');
            if ((request()->user()->teacher->school->school_category == 'uprivate' || request()->user()->teacher->school->school_category == 'aprivate' || request()->user()->teacher->school->school_category == 'public')) {
                $data->whereIn('c.id', [1, 2, 3, 4, 5]);
            }

            $data =  $data->get();
            return response()->json(['data' => $data], 200);
        }
        return response()->json(['message' => 'School Not Exist'], 400);
    }

    public function add_class(Request $request)
    {
        try {
            // DB::transaction(function ()  use ($request) {
            $user = User::where('userid', $request->lin)->first();
            if (empty($user)) {
                return response()->json(['message' => "User does not exist"], 500);
            }
            if (!is_null($request->user()->teacher->school->id)) {
                $session_term =  getActiveSessionTerm();
                $registration = Registration::updateOrCreate([
                    'user_id' => $user->id,
                    'session_term_id' => $session_term->id
                ], [
                    'school_id' => $request->user()->teacher->school->id,
                    'class_school_id' => $request->class_school_id,
                ]);
                $update_student = Student::where('user_id', $user->id)->update([
                    'school_id' => $request->user()->teacher->school->id
                ]);
                if ($registration) {
                    return response()->json(['message' => 'Added To Class Successfully'], 200);
                } else {
                    return response()->json(['message' => 'Unable Add To Class Successfully'], 500);
                }
            } else {
                return response()->json(['message' => 'School Not Exist'], 400);
            }
            // });
            return response()->json(['message' => 'Added To Class Successfully'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Error Adding Learner to the Class', 'message' => $th->getMessage()], 400);
        }
    }
    // public function migrate_students(Request $request)
    // {
    //     $newSessionTermId = $request->session_term_id;

    //     $newSessionTerm = DB::table('session_terms')->where('id', $newSessionTermId)->first();

    //     if (!$newSessionTerm) {
    //         return response()->json(['message' => 'New Session Term not found.'], 404);
    //     }

    //     if ($newSessionTerm->term_id == 1) {
    //         return response()->json(['message' => 'Cannot migrate into First Term'], 400);
    //     }

    //     $oldSessionTerm = DB::table('session_terms')
    //         ->where('session_id', $newSessionTerm->session_id)
    //         ->where('term_id', $newSessionTerm->term_id - 1)
    //         ->first();


    //     if (!$oldSessionTerm) {
    //         return response()->json(['message' => 'Previous Session Term not found.'], 404);
    //     }

    //     $oldSessionTermId = $oldSessionTerm->id;

    //     $students = DB::table('registrations')
    //         ->where('session_term_id', $oldSessionTermId)
    //         ->get();

    //     if ($students->isEmpty()) {
    //         return response()->json(['message' => 'No students to migrate.'], 404);
    //     }
    //     foreach ($students as $student) {
    //         $insertData[] = [
    //             'user_id' => $student->user_id,
    //             'school_id' => $student->school_id,
    //             'class_school_id' => $student->class_school_id,
    //             'session_term_id' => $newSessionTermId,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //             'status' => 'no',
    //         ];
    //     }

    //     DB::table('registrations')->insertOrIgnore($insertData);


    //     return response()->json(['message' => 'Students migrated successfully.']);
    // }

    // public function migrate_students(Request $request)
    // {
    //     $newSessionTermId = $request->session_term_id;

    //     // Validate new session term
    //     $newSessionTerm = DB::table('session_terms')->where('id', $newSessionTermId)->first();
    //     if (!$newSessionTerm) {
    //         return response()->json(['message' => 'New Session Term not found.'], 404);
    //     }

    //     // Prevent migration into first term
    //     if ($newSessionTerm->term_id == 1) {
    //         return response()->json(['message' => 'Cannot migrate into First Term'], 400);
    //     }

    //     // Find previous session term
    //     $oldSessionTerm = DB::table('session_terms')
    //         ->where('session_id', $newSessionTerm->session_id)
    //         ->where('term_id', $newSessionTerm->term_id - 1)
    //         ->first();
    //     // dd($oldSessionTerm);
    //     if (!$oldSessionTerm) {
    //         return response()->json(['message' => 'Previous Session Term not found.'], 404);
    //     }

    //     $oldSessionTermId = $oldSessionTerm->id;

    //     // Check if students exist
    //     $studentCount = DB::table('registrations')
    //         ->where('session_term_id', $oldSessionTermId)
    //         ->count();
    //     if ($studentCount === 0) {
    //         return response()->json(['message' => 'No students to migrate.'], 404);
    //     }

    //     // Process students in chunks
    //     $batchSize = 1000; 
    //     $migratedCount = 0;
    //     $skippedCount = 0;

    //     try {
    //         DB::beginTransaction();

    //         DB::table('registrations')
    //             ->where('session_term_id', $oldSessionTermId)
    //             ->select('user_id', 'school_id', 'class_school_id')
    //             ->chunkById($batchSize, function ($students) use ($newSessionTermId, &$migratedCount, &$skippedCount) {

    //             $insertData = [];

    //                 foreach ($students as $student) {
    //                     // Check for duplicates
    //                     $exists = DB::table('registrations')
    //                         ->where('user_id', $student->user_id)
    //                         ->where('session_term_id', $newSessionTermId)
    //                         ->exists();
    //                     if ($exists) {
    //                         \Log::warning("Skipping duplicate registration for user_id: {$student->user_id}");
    //                         $skippedCount++;
    //                         continue;
    //                     }

    //                     $insertData[] = [
    //                         'user_id' => $student->user_id,
    //                         'school_id' => $student->school_id,
    //                         'class_school_id' => $student->class_school_id,
    //                         'session_term_id' => $newSessionTermId,
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                         'is_calculated' => 'no',
    //                     ];
    //                 }

    //                 if (!empty($insertData)) {
    //                     // Insert batch
    //                     DB::table('registrations')->insertOrIgnore($insertData);
    //                     $migratedCount += count($insertData);
    //                     \Log::info("Migrated batch of " . count($insertData) . " students.");
    //                 }
    //             });

    //         DB::commit();
    //         return response()->json([
    //             'message' => "Successfully migrated $migratedCount students. Skipped $skippedCount duplicates.",
    //             'migrated' => $migratedCount,
    //             'skipped' => $skippedCount
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         \Log::error("Migration failed: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString());
    //         return response()->json(['message' => 'Migration failed: ' . $e->getMessage()], 500);
    //     }
    // }

    // public function migrate_students(Request $request)
    // {
    //     $newSessionTermId = $request->session_term_id;

    //     $newSessionTerm = DB::table('session_terms')->where('id', $newSessionTermId)->first();
    //     if (!$newSessionTerm) {
    //         return response()->json(['message' => 'New Session Term not found.'], 404);
    //     }

    //     // Prevent migration into first term
    //     if ($newSessionTerm->term_id == 1) {
    //         return response()->json(['message' => 'Cannot migrate into First Term'], 400);
    //     }

    //     // Find previous session term
    //     $oldSessionTerm = DB::table('session_terms')
    //         ->select('id', 'session_id', 'term_id')
    //         ->where('session_id', $newSessionTerm->session_id)
    //         ->where('term_id', $newSessionTerm->term_id - 1)
    //         ->first();
    //     if (!$oldSessionTerm) {
    //         return response()->json(['message' => 'Previous Session Term not found.'], 404);
    //     }

    //     if (!isset($oldSessionTerm->id)) {
    //         return response()->json(['message' => 'Invalid session term data.'], 500);
    //     }

    //     $oldSessionTermId = $oldSessionTerm->id;

    //     $studentCount = DB::table('registrations')
    //         ->where('session_term_id', $oldSessionTermId)
    //         ->count();
    //     if ($studentCount === 0) {
    //         return response()->json(['message' => 'No students to migrate.'], 404);
    //     }

    //     $batchSize = 1000;
    //     $migratedCount = 0;
    //     $skippedCount = 0;

    //     try {
    //         DB::table('registrations')
    //             ->where('session_term_id', $oldSessionTermId)
    //             ->select('user_id', 'school_id', 'class_school_id')
    //             ->orderBy('user_id')
    //             ->chunk($batchSize, function ($students) use ($newSessionTermId, &$migratedCount, &$skippedCount) {
    //                 if ($migratedCount === 0) {
    //                     \Log::info('First student structure', (array)$students->first());
    //                 }

    //                 $insertData = [];

    //                 foreach ($students as $student) {
    //                     // Check for duplicates
    //                     $exists = DB::table('registrations')
    //                         ->where('user_id', $student->user_id)
    //                         ->where('session_term_id', $newSessionTermId)
    //                         ->exists();
    //                     \Log::info("Duplicate check for user_id {$student->user_id}: " . ($exists ? 'Found' : 'Not found'));

    //                     if ($exists) {
    //                         \Log::warning("Skipping duplicate registration for user_id: {$student->user_id}");
    //                         $skippedCount++;
    //                         continue;
    //                     }

    //                     $insertData[] = [
    //                         'user_id' => $student->user_id,
    //                         'school_id' => $student->school_id,
    //                         'class_school_id' => $student->class_school_id,
    //                         'session_term_id' => $newSessionTermId,
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                         'is_calculated' => 'no',
    //                     ];
    //                 }

    //                 if (!empty($insertData)) {
    //                     \Log::info('Inserting batch of ' . count($insertData) . ' records', $insertData[0]);
    //                     DB::table('registrations')->insertOrIgnore($insertData);
    //                     $migratedCount += count($insertData);
    //                     \Log::info("Migrated batch of " . count($insertData) . " students.");
    //                 }
    //             });

    //         // DB::commit();
    //         return response()->json([
    //             'message' => "Successfully migrated $migratedCount students. Skipped $skippedCount duplicates.",
    //             'migrated' => $migratedCount,
    //             'skipped' => $skippedCount
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json(['message' => 'Migration failed: ' . $e->getMessage()], 500);
    //     }
    // }

    public function migrate_students(Request $request)
    {
        $newSessionTermId = $request->session_term_id;

        // Validate new session term
        $newSessionTerm = DB::table('session_terms')->where('id', $newSessionTermId)->first();
        if (!$newSessionTerm) {
            return response()->json(['message' => 'New Session Term not found.'], 404);
        }

        // Prevent migration into first term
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
            // \Log::error('Old session term missing id', (array)$oldSessionTerm);
            return response()->json(['message' => 'Invalid session term data.'], 500);
        }

        $oldSessionTermId = $oldSessionTerm->id;
        // \Log::info("Old Session Term ID: $oldSessionTermId");

        // Check if students exist
        $studentCount = DB::table('registrations')
            ->where('session_term_id', $oldSessionTermId)
            ->count();
        if ($studentCount === 0) {
            return response()->json(['message' => 'No students to migrate.'], 404);
        }

        try {
            dispatch(new MigrateStudentsJob($oldSessionTermId, $newSessionTermId));

            return response()->json(['message' => 'Migration queued successfully. You will be notified upon completion.']);
        } catch (\Exception $e) {
            // \Log::error("Failed to queue migration: " . $e->getMessage());
            return response()->json(['message' => 'Failed to queue migration: ' . $e->getMessage()], 500);
        }
    }
}
