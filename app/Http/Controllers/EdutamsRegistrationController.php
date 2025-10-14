<?php

namespace App\Http\Controllers;

use App\Http\Requests\MakeTeacherShoolHeadRequest;
use App\Models\Bece;
use App\Models\Classes;
use App\Models\ClassSchool;
use App\Models\Registration;
use App\Models\School;
use App\Models\SchoolCertificate;
use App\Models\SchoolProgrammeSubject;
use App\Models\SessionTerm;
use App\Models\StateLga;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSchool;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Http\Requests\SynTeacherRequest;
use App\Models\Appointment;
use App\Models\TeacherQualification;
use App\Models\TeachersSpecialization;
use Exception;
use Spatie\Permission\Models\Role;

class EdutamsRegistrationController extends Controller
{
    public function get_private_schools(Request $request)
    {

        $lga = $request->lgaId;
        $school_type = $request->schoolType;
        $search_data = $request->search;

        $private_schools = School::with(['teachers' => function ($with) {
            $with->where('is_school_admin', 'yes');
        }])
        ->where(['school_type_id' => $school_type, 'state_lga_id' => $lga, 'approval_status' => 'eligible'])
        ->whereIn('school_category', ['private', 'uprivate']);

        if ($search_data != '') {
            $private_schools->where('school_name', 'LIKE', "%${search_data}%")
                ->orWhere('school_code', 'LIKE', "%${search_data}%");
        }

        $private_schools = $private_schools->get();

        return response()->json([
            'data' => $private_schools,
            'status' => true
        ], 200);
    }

    public function fetch_subject(Request $request)
    {

        $ogsera_subjects = Subject::join('divisions as div', 'div.id', 'subjects.division_id')
            ->select('subjects.*', 'subjects.id as subj_id', 'div.id as div_id', 'div.name', 'div.div_code')
            ->get();

        return response()->json(['status' => true, 'data' => $ogsera_subjects], 200);
    }

    public function bece_registered_student_for_school(Request $request)
    {

        $students = Bece::join('schools', 'schools.id', 'bece.prev_sch_id')
            ->where(['school_code' => $request->school_code])->get();

        return response()->json([
            'data' => $students,
            'status' => true
        ], 200);
    }

    public function get_classes(Request $request)
    {
        $reg = $request->regData;
        $string = $reg['class_name'];
        $string2 = $reg['prog_code'];
        if ($string == 'CRECHE1') {
            $new_class_name = 'CRECHE 1';
        } else if ($string == 'CRECHE2') {
            $new_class_name = 'CRECHE 2';
        } else if ($string == 'KG1') {
            $new_class_name = 'KG 1';
        } else if ($string == 'KG2') {
            $new_class_name = 'KG 2';
        } else {
            $new_class_name = substr($string, 0, 3) . " " . substr($string, -1);
        }

        if ($string2 == 'JSS') {
            $new_code = 'JS';
        } else if ($string2 == 'SSS_SCIENCE') {
            $new_code = 'SS_SCIENCE';
        } else if ($string2 == 'SSS_HUMANITIES') {
            $new_code = 'SS_HUMANITIES';
        } else if ($string2 == 'SSS_BUSINESS') {
            $new_code = 'SS_BUSINESS';
        } else if ($string2 == 'SSS_TECHNOLOGY') {
            $new_code = 'SS_TECHNOLOGY';
        } else if ($string2 == 'NUR') {
            $new_code = 'KG';
        } else if ($string2 == 'KG') {
            $new_code = 'CRE';
        } else {
            $new_code = $string2;
        }

        $class = DB::table('class_programmes as cp')
            ->join('classes as cls', 'cls.id', 'cp.classes_id')
            ->join('programmes as prog', 'prog.id', 'cp.programme_id')
            ->select('prog.name as programme_name', 'cls.name as class_name', 'cp.id as class_programme_id')
            ->where(['prog.prog_code' => $new_code, 'cls.status' => 'active'])->get();
        return response()->json(['status' => true, 'data' => $class], 200);
    }

    public function getClassesForApi($school_id)
    {
        $class = DB::table('class_schools')
            ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as cls', 'cls.id', 'cp.classes_id')
            ->join('programmes as prog', 'prog.id', 'cp.programme_id')
            ->select('prog.name as programme_name', 'cls.name as class_name', 'cp.id as class_programme_id')
            ->where(['cls.status' => 'active', 'school_id' => $school_id])->groupBy('cp.id')->get();
        return response()->json(['status' => true, 'data' => $class], 200);
    }

    public function sync_student_registration_from_moest(Request $request)
    {
        $school_code = $request->schoolCode;
        $school_details = School::where('school_code', $school_code)->first();
        $registrations = $request->registrationData;
        $class_prog_id = $request->ogseraClassId;


        try {
            $created_user = [];
            // DB::transaction(function () use ($registrations, $school_details, $class_prog_id) {
            foreach ($registrations as $key => $reg) {
                $session_term = SessionTerm::join('sessions as ss', 'ss.id', 'session_terms.session_id')
                    ->join('terms as tm', 'tm.id', 'session_terms.term_id')
                    ->select('session_terms.*')
                    ->where(['ss.session_name' => $reg['sesname'], 'tm.term_name' => $reg['term_name']])
                    ->first();

                $class_school = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->select('class_schools.*')
                    ->where(['cp.id' => $class_prog_id, 'class_schools.school_id' => $school_details->id])->first();

                $post_data = array(
                    'user_type_id' => 4,
                    'image' => $reg['image'], 'dob' => $reg['dob'],
                    'address' => $reg['address'], 'lga_id' => $reg['lga_id'],
                    'fname' => $reg['fname'], 'mname' => $reg['mname'],
                    'lname' => $reg['lname'], 'sex' => $reg['sex']
                );

                if ($reg['physically_challenged'] == 'no') {
                    $reg['challenges_value'] = [];
                } else {
                    $reg['challenges_value'] = json_decode($reg['challenges_value']);
                }


                $check_data = array(
                    'userid' => $reg['learner_id']
                );
                // if ($reg['email']) {
                //     $post_data['email'] = '';
                // }

                // if ($reg['phone']) {
                //     $post_data['phone'] = $reg['phone'];
                // }

                $user = User::firstOrCreate($check_data, $post_data);

                $student = Student::where('user_id', $user->id)->first();

                if (is_null($student)) {
                    Student::create([
                        'user_id' => $user->id,
                        'status' => 'active',
                        'school_id' => $school_details->id,
                        'birth_cert_no' => $reg['birth_cert_no'],
                        'physically_challenged' => $reg['physically_challenged'],
                        'challenges_value' => count($reg['challenges_value']) > 0 ? json_encode($reg['challenges_value']) : NULL,
                        'lga_of_birth_id' => $reg['lga_of_birth_id'],
                        'profile_completed' => 'yes'
                    ]);
                }

                $registration = Registration::where(['user_id' => $user->id, 'session_term_id' => $session_term->id])->first();

                if (is_null($registration)) {
                    Registration::create([
                        'user_id' => $user->id,
                        'session_term_id' => $session_term->id,
                        'school_id' => $school_details->id,
                        'class_school_id' => $class_school->id
                    ]);
                }

                if ($user) {
                    $created_user[] = $user->userid;
                }
            }
            return response()->json(['status' => true, 'student' => $created_user,  'message' => "Registration synced successfully"], 200);

            // });
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['status' => false, 'error' => $th->getMessage()], 400);
        }
    }


    public function sync_teacher_from_moest(SynTeacherRequest $request)
    {

        $school_code = $request->school_code;
        $school_details = School::where('school_code', $school_code)->where('school_category', 'private')->first();

        if (!$school_details) {
            return response()->json(['message' => "Inavlid School code sent"], 500);
        }
        $teacherData = $request->teacherData;

        try {
            $created_user = [];
            $duplicated_user = [];
            $error = [];
            // DB::transaction(function () use ($registrations, $school_details, $class_prog_id) {
            foreach ($teacherData as $key => $teaccher) {

                // user data
                $post_data = array(
                    'user_type_id' => 3,
                    'image' => $teaccher['image'],
                    'dob' => $teaccher['dob'],
                    'address' => $teaccher['address'],
                    'lga_id' => $teaccher['lga_id'],
                    'fname' => $teaccher['fname'],
                    'mname' => $teaccher['mname'],
                    'lname' => $teaccher['lname'],
                    'sex' => $teaccher['sex'],
                    'phone' => $teaccher['phone'],
                    'userid' => $teaccher['staff_id']
                );

                $check_data = array(

                    'email' => $teaccher['email'],
                    'dob' => $teaccher['dob'],
                );
                try {
                    $user = User::updateOrCreate($check_data, $post_data);
                    $teacher = Teacher::updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'type' => ($teaccher['staff_type'] == 'teaching') ? 'teaching' : 'non_teaching',
                            'status' => 'active',
                            'is_school_admin' => 'no',
                            'school_id' => $school_details->id,
                            'retirement_status' => 'active',
                            'employment_status_id' => 1,
                            'date_posted_to_school' => $teaccher['date_posted_to_school'],
                            'date_of_first_appointment' => $teaccher['date_of_first_appointment'],
                            //'major_subject_id' => $teaccher['major_subject_id'],
                            'specialization_id' => $teaccher['specialization_id']
                        ]
                    );

                    $teacher_qualification = TeacherQualification::create(
                        ['user_id' => $user->id],
                        [
                            'qualification_id' => $teaccher['qualification_id'],
                            'is_highest' => 'yes',
                            'year' => $teaccher['year']
                        ]
                    );
                    $session_term_id = getActiveSessionTerm()->id;
                    TeacherSchool::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'session_term_id' => $session_term_id
                        ],
                        [
                            'user_id' => $user->id,
                            'session_term_id' => $session_term_id,
                            'school_id' => $request->school_id
                        ]
                    );

                    // $created_user[] = $teaccher;
                } catch (\Exception $e) {
                    $error[] = $e->getMessage();
                }
                $created_user[] = $teaccher;
            }
            return response()->json(['status' => true, 'teacher' => ['duplicate' => $duplicated_user, 'created_user' => $created_user, 'error' => $error],  'message' => "Registration synced successfully"], 200);

            // });
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['status' => false, 'error' => $th->getMessage()], 400);
        }
    }

    public function make_school_head(MakeTeacherShoolHeadRequest $request)
    {


        $school_code = $request->school_code;
        $school_details = School::where('school_code', $school_code)->where('school_category', 'private')->first();
        if (!$school_details) {
            return response()->json(['message' => "Inavlid School code sent"], 500);
        }

        $user = User::where([
            'userid' => strtoupper($request->staff_id)
        ])->first();

        $activeSessionTerm = getActiveSessionTerm();

        if ($user) {
            $InitialPrincipal = User::join('appointments as ap', 'ap.user_id', 'users.id')
                ->where([
                    'ap.school_id' => $school_details->id,
                    'position_id' => 1
                ])->get();

            foreach ($InitialPrincipal as $key => $u) {

                Appointment::where([
                    'school_id' => $school_details->id,
                    'position_id' => 1,
                    'user_id' => $u->user_id
                ])->update(['status' => 'inactive']);

                $us = User::where('id', $u->user_id)->first();
                $us->removeRole('principal');
            }


            $teacher = Appointment::firstOrNew([
                'position_id' => 1,
                'school_id' => $school_details->id,
                'session_term_id' => $activeSessionTerm->id,
            ]);
            $teacher->display_name = 'Principal';
            $teacher->user_id = $user->id;
            $teacher->status = 'active';
            $teacher->save();

            $user = User::where('id', $user->id)->first();
            $roles = Role::where('name', 'principal')->first();
            $user->roles()->attach($roles);
            return response()->json(['message' => "Operation Successful"], 200);
        }
        return response()->json(['message' => "user does not exist"], 500);
    }

    public function moest_registration_sync_report()
    {
        return Inertia::render('MoestRegistration/Analysis');
    }

    public function get_moest_registration_sync_report(Request $request)
    {
        $active_ses_term =  getActiveSessionTerm()->id;
        if ($request->has('filters.session_term')) {
            $active_ses_term = $request->input('filters.session_term');
        }

        $publish_analytics = DB::table('schools')
            ->select(DB::raw("st.*, COUNT(c.id) AS 'TOTAL_ARMS'"))
            ->join('school_types as st', 'schools.school_type_id', 'st.id')
            ->join('class_schools as cs', 'cs.school_id', 'schools.id')
            ->join('class_descriptions  as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c',  'c.id',  'cp.classes_id');

        if ($request->user()->ministry_staff) {
            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $publish_analytics->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $publish_analytics->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $publish_analytics->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters')) {
            if ($request->input('filters.lga') > 0) {
                $publish_analytics->where('schools.state_lga_id', $request->input('filters.lga'));
            }

            if ($request->input('filters.school_type_id') > 0) {
                $publish_analytics->where('schools.school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $publish_analytics->where('schools.school_category', $request->input('filters.school_category'));
            }
        }

        $publish_analytics_data = $publish_analytics->groupBy('st.id')->get();

        foreach ($publish_analytics_data as $key => $value) {
            $regCount = Registration::without(['subjects', 'user', 'session_term'])
                ->join('schools as sch', 'sch.id', 'registrations.school_id')
                ->join('school_types as sch_typ', 'sch_typ.id', 'sch.school_type_id')
                ->select('registrations.user_id')
                ->where(['sch_typ.id' => $value->id, 'registrations.session_term_id' => $active_ses_term])
                ->groupBy('registrations.class_school_id');
            if ($request->has('filters')) {
                if ($request->input('filters.lga') > 0) {
                    $regCount->where('sch.state_lga_id', $request->input('filters.lga'));
                }

                if ($request->input('filters.school_type_id') > 0) {
                    $regCount->where('sch.school_type_id', $request->input('filters.school_type_id'));
                }

                if (!is_null($request->input('filters.school_category'))) {
                    $regCount->where('sch.school_category', $request->input('filters.school_category'));
                }
            }
            $value->TOTAL_SYNC = count($regCount->get());
        }

        $publish_data = DB::table('schools')
            ->select(
                DB::raw("schools.*, sl.lganame, COUNT(c.id) AS 'TOTAL_CLASS'")
            )
            ->join('class_schools as cs', 'cs.school_id', 'schools.id')
            ->join('state_lgas as sl', 'schools.state_lga_id', 'sl.id')
            ->join('class_descriptions  as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c',  'c.id',  'cp.classes_id')
            ->join('programmes  as p', 'cp.programme_id', 'p.id');

        if ($request->user()->ministry_staff) {
            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $publish_data->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $publish_data->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $publish_data->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters')) {
            if ($request->input('filters.lga') > 0) {
                $publish_data->where('schools.state_lga_id', $request->input('filters.lga'));
            }

            if ($request->input('filters.school_type_id') > 0) {
                $publish_data->where('schools.school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $publish_data->where('schools.school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $publish_data->where(function ($query) use ($request) {
                    $query->orWhere('schools.school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('schools.school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('schools.school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('schools.school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        $publish_data_record = $publish_data->groupBy('schools.id')->paginate(30);

        foreach ($publish_data_record as $key => $value) {
            $publishCount = Registration::without(['subjects', 'user', 'session_term'])
                ->join('schools as sch', 'sch.id', 'registrations.school_id')
                ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions  as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c',  'c.id',  'cp.classes_id')
                ->select('registrations.user_id', 'c.id as class_id', 'registrations.class_school_id')
                ->where(['sch.id' => $value->id, 'registrations.session_term_id' => $active_ses_term]);

            $value->publish_array = $publishCount->get()->toArray();
            $value->TOTAL_TEACHERS = Teacher::where('school_id', $value->id)->count();
            $value->TOTAL_SYNC = count($publishCount->groupBy('registrations.class_school_id')->get());
        }
        // return $publish_data_record;
        return response()->json(['status' => true, 'data' => array('publish_data' => $publish_data_record, 'publish_analytics' => $publish_analytics_data)]);
    }

    public function fetch_synced_students(Request $request)
    {
        // $school = School::where(['school_code' => $request->schoolCode, 'school_abbreviation' => $request->schoolUrl])->first();
        $school = School::where('school_code', $request->schoolCode)->first();

        $registrations = Registration::without(['school', 'subjects'])->where('school_id', $school->id)->get();

        return response()->json(['status' => true, 'data' => $registrations]);
    }

    public function checkCertificateStatus(Request $request)
    {
        $school = School::where('school_code', $request->schoolCode)->first();
        if (blank($school)) return response('School not found', 404);
        return response()->json($school, 201);
    }

    public function certificate(Request $request)
    {
        $activeTerm = getActiveSessionTerm();
        $schoolCode = School::where('school_code', $request->schoolCode)->first();

        if (blank($schoolCode)) return response('School not found', 404);

        $class_ids =  [];
        $classes = Classes::where('status', 'active');
        if ($schoolCode->school_type_id == 1) {
            $class_ids = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
        } else if ($schoolCode->school_type_id == 2) {
            $class_ids = [11, 12, 13];
        } else if ($schoolCode->school_type_id == 3) {
            $class_ids = [14, 15, 16];
        } else {
            $class_ids = [11, 12, 13, 14, 15, 16];
        }
        $classes->whereIn('id', $class_ids);
        $classes = $classes->get();
        $newArr = [];
        $total_per_class = DB::select("
            SELECT c.id as class_id, c.name,
            count(r.user_id) as total_students
            FROM `class_schools` cs left join registrations r on cs.id = r.class_school_id
            left join class_descriptions cd on cd.id = cs.class_description_id
            left join class_programmes cp on cp.id = cd.class_programme_id
            left join classes c on c.id = cp.classes_id
            where c.status = 'active' AND
            cs.school_id = $schoolCode->id AND
            r.session_term_id = $activeTerm->id
            GROUP BY c.id
        ");

        foreach ($classes as $key => $value) {
            $count_key = array_search($value->id, array_column($total_per_class, 'class_id'));
            $newArr[] = [
                "name" => $value->name,
                "count" => is_int($count_key) ? $total_per_class[$count_key]->total_students : 0
            ];
        }


        $schoolCert = SchoolCertificate::where('school_id', $schoolCode->id)->first();

        if (
            $schoolCert && (is_null($schoolCert->student_count_per_class) ||
                is_null($schoolCert->no_of_teachers))
        ) {
            SchoolCertificate::where('school_id', $schoolCode->id)->delete();
        }

        $schoolCertz = SchoolCertificate::where('school_id', $schoolCode->id)->first();

        if (blank($schoolCertz)) {
            $noOfStudents = Registration::where(['session_term_id' => $activeTerm->id, 'school_id' => $schoolCode->id])->count('user_id');
            $no_of_teachers = Teacher::where(['school_id' => $schoolCode->id, 'type' => 'teaching'])->count();

            $schoolCertificate = SchoolCertificate::create([
                'school_id' => $schoolCode->id,
                'no_of_students' => $noOfStudents,
                'no_of_teachers' => $no_of_teachers,
                'student_count_per_class' => json_encode($newArr)
            ]);

            $schoolCert = $schoolCertificate->fresh();
        }

        return response()->json($schoolCert, 200);
    }

    public function verify_school_certificate($schoolCode = null)
    {
        if ($schoolCode == null) return Inertia::render('Auth/certificateNotFound');

        $activeTerm = getActiveSessionTerm();
        $school = School::where('school_code', $schoolCode)->with('schoolCertificate')->first();
        if (blank($school))  return Inertia::render('Auth/certificateNotFound');

        if ($school->schoolCertificate == null) return Inertia::render('Auth/certificateNotFound');
        $createdAt = Carbon::parse($school->created_at);

        if ($school->schoolCertificate->student_count_per_class) {
            $studentCount = json_decode($school->schoolCertificate->student_count_per_class);
            $ct = (array)($studentCount);
        } else {
            $ct = null;
        }

        $total_std = Registration::where(['session_term_id' => $activeTerm->id, 'school_id' => $school->id])->count('user_id');

        $schoolcategory = "";
        if ($school->school_type_id == 1) {
            $schoolcategory = "primary";
        } else {
            $schoolcategory = "secondary";
        }
        $data = [
            "school_name" => $school->school_name,
            "school_address" => $school->address,
            "school_lga" => $school->lga->lganame,
            "school_code" => $schoolCode,
            "date" => $createdAt->format('M d, Y'),
            "schoolcategory" => $schoolcategory,
            "studentcount" => $ct,
            "total_students" => $total_std,
            "teacher_count" => $school->schoolCertificate->no_of_teachers
        ];
        // dd($data);

        $pdf = PDF::chunkLoadView('<html-separator/>', 'certificate.onboarding', $data);
        return $pdf->stream('document.pdf');
    }

    public function registration_per_lga_report(Request $request)
    {
        $active_ses_term =  getActiveSessionTerm()->id;
        if ($request->has('filters.session_term')) {
            $active_ses_term = $request->input('filters.session_term');
        }

        $lgas = StateLga::without('state')
            ->select('id', 'lganame')
            ->where('state_id', 27)->get();

        foreach ($lgas as $key => $value) {
            $selects = array(
                "COUNT(reg.user_id) as TOTAL_STUDENTS",
                "SUM(sch.school_type_id = 1 AND sch.school_category = 'private') as TOTAL_PRY_PRI",
                "SUM(sch.school_type_id = 1 AND sch.school_category = 'public') as TOTAL_PRY_PUB",
                "SUM(sch.school_type_id = 2 AND sch.school_category = 'private') as TOTAL_JSS_PRI",
                "SUM(sch.school_type_id = 2 AND sch.school_category = 'public') as TOTAL_JSS_PUB",
                "SUM(sch.school_type_id = 3 AND sch.school_category = 'private') as TOTAL_SSS_PRI",
                "SUM(sch.school_type_id = 3 AND sch.school_category = 'public') as TOTAL_SSS_PUB",
                "SUM(sch.school_type_id = 4 AND sch.school_category = 'private') as TOTAL_COMB_PRI",
                "SUM(sch.school_type_id = 4 AND sch.school_category = 'public') as TOTAL_COMB_PUB",
            );
            $lga_analytics = DB::table('registrations as reg')
                ->join('schools as sch', 'reg.school_id', 'sch.id')
                ->join('school_types as sch_typ', 'sch_typ.id', 'sch.school_type_id')
                ->selectRaw(implode(',', $selects))
                ->where(['reg.session_term_id' => $active_ses_term, 'sch.state_lga_id' => $value->id]);
            $value->lgaAnalytics = $lga_analytics->get();
        }

        return $lgas;
    }
    public function update_school_type(Request $request)
    {
        $school_code = $request->schoolCode;

        $school = School::where('school_code', $school_code)->first();

        return $school->school_type_id;
    }

    public function private_school_onboarding_index()
    {
        return Inertia::render('Analytics/PrivateSchoolOnboarding');
    }
    public function download_excel(Request $request)
    {
        $session_name = $request->filters[0]['session']['session_name'];
        $data_for_download = $request->backend_data['data'];
        $spreadsheet = new Spreadsheet();

        $spreadsheet->getProperties()
            ->setCreator("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA")
            ->setLastModifiedBy("Admin")
            ->setTitle("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA")
            ->setSubject("school")
            ->setManager("8ukkjkii")
            ->setDescription("")
            ->setKeywords("office 2007 openxml School List ")
            ->setCategory("Uploadable format");


        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:A10', 'Olamideerdtfyghj');
        $sheet->getProtection()->setSheet(true);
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
        $sheet->setCellValue('A1', strtoupper("OGUN STATE MINISTRY OF EDUCATION,"));
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A1:H2')->applyFromArray($styleColorArray);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', strtoupper(" SCIENCE AND TECHNOLOGY, ABEOKUTA"));
        $sheet->getStyle('A2:H2')->getFont()->setSize(12);

        $sheet->getStyle('A2:H2')->getFont()->setBold(true);

        $sheet->mergeCells('A3:H3');
        $sheet->getStyle('A3:H3')->getFont()->setSize(12);
        $sheet->setCellValue('A3', strtoupper("STUDENT ENROLMENT ANALYSIS FOR " . $session_name));
        $sheet->getStyle('A3:H3')->getFont()->setBold(true);
        $sheet->getStyle('A3:H3')->applyFromArray($styleColorArray);

        $sheet->mergeCells('A4:H4');
        $sheet->getStyle('A4:H4')->getFont()->setSize(12);
        $sheet->setCellValue('A4', strtoupper("Local Government: " . $data_for_download[0]['lganame']));
        $sheet->getStyle('A4:H4')->getFont()->setBold(true);
        $sheet->getStyle('A4:H4')->applyFromArray($styleColorArray);

        $sheet->setCellValue('A6', strtoupper("#"));
        $sheet->getStyle('A6')->getFont()->setBold(true);
        $sheet->setCellValue('B6', strtoupper("School Details"));
        $sheet->getStyle('B6')->getFont()->setBold(true);

        $sheet->setCellValue('C6', strtoupper("School Category"));
        $sheet->getStyle('C6')->getFont()->setBold(true);

        $sheet->setCellValue('D6', strtoupper("Class Arms (Registered/Total)"));
        $sheet->getStyle('D6')->getFont()->setBold(true);

        $sheet->setCellValue('E6', strtoupper("KG 1"));
        $sheet->getStyle('E6')->getFont()->setBold(true);
        $sheet->setCellValue('F6', strtoupper("NUR 1"));
        $sheet->getStyle('F6')->getFont()->setBold(true);
        $sheet->setCellValue('G6', strtoupper("NUR 2"));
        $sheet->getStyle('G6')->getFont()->setBold(true);
        $sheet->setCellValue('H6', strtoupper("PRY 1"));
        $sheet->getStyle('H6')->getFont()->setBold(true);
        $sheet->setCellValue('I6', strtoupper("PRY 2"));
        $sheet->getStyle('I6')->getFont()->setBold(true);

        $sheet->setCellValue('J6', strtoupper("PRY 3"));
        $sheet->getStyle('J6')->getFont()->setBold(true);

        $sheet->setCellValue('K6', strtoupper("PRY 4"));
        $sheet->getStyle('K6')->getFont()->setBold(true);
        $sheet->setCellValue('L6', strtoupper("PRY 5"));
        $sheet->getStyle('L6')->getFont()->setBold(true);
        $sheet->setCellValue('M6', strtoupper("PRY 6"));
        $sheet->getStyle('M6')->getFont()->setBold(true);
        $sheet->setCellValue('N6', strtoupper("JSS 1"));
        $sheet->getStyle('N6')->getFont()->setBold(true);
        $sheet->setCellValue('O6', strtoupper("JSS 2"));
        $sheet->getStyle('O6')->getFont()->setBold(true);
        $sheet->setCellValue('P6', strtoupper("JSS 3"));
        $sheet->getStyle('P6')->getFont()->setBold(true);
        $sheet->setCellValue('Q6', strtoupper("SS 1"));
        $sheet->getStyle('Q6')->getFont()->setBold(true);
        $sheet->setCellValue('R6', strtoupper("SS 2"));
        $sheet->getStyle('R6')->getFont()->setBold(true);
        $sheet->setCellValue('S6', strtoupper("SS 3"));
        $sheet->getStyle('S6')->getFont()->setBold(true);
        $sheet->setCellValue('T6', strtoupper("Total Students"));
        $sheet->getStyle('T6')->getFont()->setBold(true);
        $sheet->setCellValue('U6', strtoupper("Total Teachers"));
        $sheet->getStyle('U6')->getFont()->setBold(true);


        //SETTING WRAP TEXT
        $sheet->getStyle('B')->getAlignment()->setWrapText(true);
        $sheet->getStyle('C')->getAlignment()->setHorizontal('center')->setWrapText(true);
        $sheet->getStyle('D')->getAlignment()->setHorizontal('center')->setWrapText(true);

        //SETTING WIDTH
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(45);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('G')->setWidth(20);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(20);
        $sheet->getColumnDimension('K')->setWidth(20);
        $sheet->getColumnDimension('L')->setWidth(20);
        $sheet->getColumnDimension('M')->setWidth(20);
        $sheet->getColumnDimension('N')->setWidth(20);
        $sheet->getColumnDimension('O')->setWidth(20);
        $sheet->getColumnDimension('P')->setWidth(20);
        $sheet->getColumnDimension('Q')->setWidth(20);
        $sheet->getColumnDimension('R')->setWidth(20);
        $sheet->getColumnDimension('S')->setWidth(20);
        $sheet->getColumnDimension('T')->setWidth(20);
        $sheet->getColumnDimension('U')->setWidth(20);
        $sheet->getColumnDimension('V')->setWidth(20);
        $sheet->getColumnDimension('W')->setWidth(20);
        $sheet->getColumnDimension('X')->setWidth(20);
        $sheet->getColumnDimension('Y')->setWidth(20);
        $sheet->getColumnDimension('Z')->setWidth(20);
        $sheet->getColumnDimension('AA')->setWidth(20);
        $sheet->getColumnDimension('AB')->setWidth(20);
        $sheet->getColumnDimension('AC')->setWidth(20);
        $sheet->getColumnDimension('AD')->setWidth(20);
        $sheet->getColumnDimension('AE')->setWidth(20);
        $sheet->getColumnDimension('AF')->setWidth(20);


        // TEXT CENTER
        // $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        // $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        // $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A')->getAlignment()->setHorizontal('center');
        // $sheet->getStyle('B')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('K')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('L')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('M')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('N')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('O')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('P')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('Q')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('R')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('S')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('T')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('U')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('V')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('W')->getAlignment()->setHorizontal('center');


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

        // $break = ' \r\n ' ;
        for ($i = 0; $i < count($data_for_download); $i++) {
            $sheet->setCellValue('A' . $i + 7, $i + 1);
            $sheet->setCellValue('B' . $i + 7, strtoupper($data_for_download[$i]["school_name"] . ' ( ' . $data_for_download[$i]["school_code"] . ' )'));
            $sheet->setCellValue('C' . $i + 7, strtoupper($data_for_download[$i]["school_category"]));
            $sheet->setCellValue('D' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC"] . ' / ' . $data_for_download[$i]["TOTAL_CLASS"]));
            $sheet->setCellValue('E' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_KG1"]));
            $sheet->setCellValue('F' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_NUR1"]));
            $sheet->setCellValue('G' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_NUR2"]));
            $sheet->setCellValue('H' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_PRY1"]));
            $sheet->setCellValue('I' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_PRY2"]));
            $sheet->setCellValue('J' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_PRY3"]));
            $sheet->setCellValue('K' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_PRY4"]));
            $sheet->setCellValue('L' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_PRY5"]));
            $sheet->setCellValue('M' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_PRY6"]));
            $sheet->setCellValue('N' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_JS1"]));
            $sheet->setCellValue('O' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_JS2"]));
            $sheet->setCellValue('P' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_JS3"]));
            $sheet->setCellValue('Q' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_SS1"]));
            $sheet->setCellValue('R' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_SS2"]));
            $sheet->setCellValue('S' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNC_SS3"]));
            $sheet->setCellValue('T' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_SYNCED_CLASSES"]));
            $sheet->getStyle('T')->getFont()->setBold(true);
            $sheet->setCellValue('U' . $i + 7, strtoupper($data_for_download[$i]["TOTAL_TEACHERS"]));
            $sheet->getStyle('U')->getFont()->setBold(true);
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //return spreadsheet to the client side for download
        $excel = $writer->save('php://output');
        return response()->json($data_for_download);
    }
}
