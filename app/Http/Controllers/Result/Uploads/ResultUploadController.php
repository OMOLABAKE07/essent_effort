<?php

namespace App\Http\Controllers\Result\Uploads;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Result\CaBreakdownController;
use App\Jobs\ResultEditJob;
use App\Models\BroadsheetPublish;
use App\Models\Classes;
use App\Models\ClassProgramme;
use App\Models\ClassSchool;
use App\Models\CourseRegistration;
use App\Models\ProgrammeSubject;
use App\Models\Registration;
use App\Models\Result;
use App\Models\ResultMarksConfiguration;
use App\Models\ResultPublish;
use App\Models\ResultsPublish;
use App\Models\School;
use App\Models\SessionTerm;
use App\Models\Subject;
use App\Models\SubjectGroupResult;
use App\Models\SubjectTeacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ResultUploadController extends Controller
{
    //  Render score upload page
    public function index()
    {
        return Inertia::render('Result/Uploads/Index');
    }

    //  get subject teacher allocation
    public function get_subject_teacher_allocation(Request $request)
    {
        $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
            ->where('tch.user_id', Auth::user()->id)
            ->first();
        $final_allocation = [];

        // check if filters are being selected
        if ($request->has('filters')) {

            $allocation = DB::table('subject_teachers as stf_subj')
                ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                ->join('class_schools as cs', 'cs.id', 'stf_subj.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as pc', 'pc.id', '=', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', '=', 'pc.classes_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->join('subjects as subj', 'subj.id', '=', 'stf_subj.subject_id')
                ->join('session_terms as st', 'st.id', '=', 'stf_subj.session_term_id')
                ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
                ->join('terms as tm', 'tm.id', '=', 'st.term_id')
                ->select(
                    'stf_subj.id as id',
                    'cs.class_description_id',
                    'c.name as class_name',
                    'cd.name as arm_name',
                    'stf_subj.teacher_submit',
                    'stf_subj.subject_id as subject_id',
                    'stf_subj.session_term_id',
                    'ss.session_name as sesname',
                    'tm.term_name',
                    'cs.id as class_school_id',
                    'subj.subject_name',
                    'stf_subj.programme_id as prog_id',
                    'prog.name as prog_name',
                    'prog.prog_code',
                    'c.id as class_id',
                    'pc.id as class_prog_id',
                    'st.enable_result_upload'
                )
                ->where([
                    'stf_subj.session_term_id' => $request->input('filters.sessTermId'),
                    'stf_subj.programme_id' => $request->input('filters.progId'),
                    'cs.school_id' => $request->input('filters.schoolId')
                ]);

            if ($user->type == 'non_teaching' && $user->is_school_admin == 'yes') {
            } else if ($user->type == 'teaching' && $user->is_school_admin == 'no') {
                $allocation->where(['stf_subj.user_id' => $user->user_id]);
            }
            // check if filter is by class description
            if (!is_null($request->input('filters.classDescId'))) {
                $allocation->where(['cs.class_description_id' => $request->input('filters.classDescId')]);
            }

            // check if filter is by subject
            if (!is_null($request->input('filters.subjectId'))) {
                $allocation->where(['stf_subj.subject_id' => $request->input('filters.subjectId')]);
            }
        }

        $allocation = $allocation->get();

        foreach ($allocation as $key => $al) {
            $class_desc_id = $al->class_description_id;
            $registered_count = DB::table('course_registrations as cr')
                ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
                ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                ->where([
                    'cr.subject_id' => $al->subject_id, 'cs.class_description_id' => $class_desc_id, 'cr.session_term_id' => $request->input('filters.sessTermId'),
                    'cs.school_id' => $request->input('filters.schoolId')
                ])->count();

            $registered_students = DB::table('course_registrations as cr')
                ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                ->leftJoin('results as res', function ($q) use ($request) {
                    $q->on('res.course_reg_id', 'cr.id')
                        ->where('res.session_term_id', $request->input('filters.sessTermId'));
                })
                ->select(
                    'cr.id as course_reg_id',
                    'u.id',
                    'u.fname',
                    'u.lname',
                    'u.mname',
                    'u.id',
                    'u.sex',
                    DB::raw('JSON_UNQUOTE(res.ca) as ca_details'),
                    'res.exam_score as examScores'
                )
                ->where([
                    'cr.subject_id' => $al->subject_id,
                    'cs.class_description_id' => $class_desc_id,
                    'cs.school_id' => $request->input('filters.schoolId'),
                    'sr.session_term_id' => $request->input('filters.sessTermId')
                ])
                ->orderBy('u.lname')->get();

            $result = Result::join('course_registrations as cr', 'results.course_reg_id', '=', 'cr.id')
                ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
                ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->select('results.*', 'sr.id as reg_id')
                ->where([
                    'cr.subject_id' => $al->subject_id, 'cs.class_description_id' => $class_desc_id, 'results.session_term_id' => $request->input('filters.sessTermId'),
                    'cs.school_id' => $request->input('filters.schoolId')
                ]);


            $exam_result = Result::join('course_registrations as cr', 'results.course_reg_id', '=', 'cr.id')
                ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
                ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->where([
                    'cr.subject_id' => $al->subject_id, 'cs.class_description_id' => $class_desc_id, 'results.session_term_id' => $request->input('filters.sessTermId'),
                    'cs.school_id' => $request->input('filters.schoolId')
                ]);

            $exam_upload_count = $exam_result->where('exam_score', '!=', null)->count();

            $spa_approval = ResultsPublish::where(['class_programme_id' => $al->class_prog_id, 'school_id' => $request->input('filters.schoolId'), 'session_term_id' => $request->input('filters.sessTermId')])->first();


            array_push(
                $final_allocation,
                [
                    'id' => $al->id, 'class_description_id' => $class_desc_id, 'class_name' => $al->class_name, 'class_id' => $al->class_id,
                    'arm_name' => $al->arm_name, 'subject_id' => $al->subject_id, 'session_term_id' => $al->session_term_id, 'class_school_id' => $al->class_school_id,
                    'sesname' => $al->sesname, 'enable_result_upload' => $al->enable_result_upload, 'term_name' => $al->term_name, 'subject_name' => $al->subject_name,
                    'prog_id' => $al->prog_id, 'prog_name' => $al->prog_name, 'prog_code' => $al->prog_code,
                    'total_reg' => $registered_count, 'teacher_submit' => $al->teacher_submit,
                    'students' => $registered_students,
                    'result' => json_decode($result->get()),
                    'exam_upload_count' =>  $exam_upload_count,
                    'spa_approval' => $spa_approval
                ]
            );
        }
        // dd($final_allocation);
        return $final_allocation;
    }

    // get Programme for allocation
    public function get_programme($school_id)
    {
        $id = $school_id;
        $sess_term_id = getActiveSessionTerm()->id;

        if (Auth::user()->user_type_id == 1) {
            $classDesc = ClassSchool::where('school_id', $id)
                ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as p', 'p.id', 'cp.programme_id')
                ->orderBy('p.name', 'ASC')
                ->get();
        } else {
            $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                ->where('tch.user_id', Auth::user()->id)
                ->first();

            if ($user->is_school_admin == 'yes' || isCurrentHeadOfSchool()) {
                $classDesc = ClassSchool::where('school_id', $id)
                    ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->orderBy('p.name', 'ASC')
                    ->get();
            } else if ($user->type == 'teaching' && $user->is_school_admin == 'no') {
                $classDesc = ClassSchool::join('subject_teachers as stf_subj', 'class_schools.id', 'stf_subj.class_school_id')
                    ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                    ->where(['class_schools.school_id' => $id, 'stf_subj.user_id' => $user->user_id, 'stf_subj.session_term_id' => $sess_term_id])
                    ->orderBy('prog.name', 'ASC')
                    ->get();
            }
        }

        $data = [];
        $arr = [];
        $key = 1;

        foreach ($classDesc as $desc) {

            if (!in_array($desc->programme_id, $arr)) {
                $data[$key]['id'] = $desc->programme_id;
                $data[$key]['name'] = $desc->name;
                $data[$key]['prog_code'] = $desc->programme_id;
                $arr[] = $desc->programme_id;
                $key++;
            }
        }
        return response()->json(['status' => true, 'data' => $data]);
    }

    // get programme for class teacher
    public function get_class_teacher_programme($school_id)
    {
        $id = $school_id;

        if (Auth::user()->user_type_id == 1) {
            $classDesc = ClassSchool::where('school_id', $id)
                ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as p', 'p.id', 'cp.programme_id')
                ->orderBy('p.name', 'ASC')
                ->get();
        } else {
            $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                ->where('tch.user_id', Auth::user()->id)
                ->first();

            if ($user->is_school_admin == 'yes' || isCurrentHeadOfSchool()) {
                $classDesc = ClassSchool::where('school_id', $id)
                    ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->orderBy('p.name', 'ASC')
                    ->get();
            } else if ($user->type == 'teaching' && $user->is_school_admin == 'no') {
                $classDesc = ClassSchool::join('class_teachers as class_tch', 'class_schools.id', 'class_tch.class_school_id')
                    ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as prog', 'prog.id', '=', 'cp.programme_id')
                    ->where(['class_schools.school_id' => $id, 'class_tch.user_id' => $user->user_id])
                    ->orderBy('prog.name', 'ASC')
                    ->get();
            }
        }

        $data = [];
        $arr = [];
        $key = 1;

        foreach ($classDesc as $desc) {

            if (!in_array($desc->programme_id, $arr)) {
                $data[$key]['id'] = $desc->programme_id;
                $data[$key]['name'] = $desc->name;
                $data[$key]['prog_code'] = $desc->programme_id;
                $arr[] = $desc->programme_id;
                $key++;
            }
        }
        return response()->json(['status' => true, 'data' => $data]);
    }

    //  get class description for allocation
    public function get_class_descriptions($programme_id, $session_term_id = null)
    {
        $session_term_id = $session_term_id ? $session_term_id : getActiveSessionTerm()->id;
        if (Auth::user()->user_type_id == 1) {
            $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->select('c.*', 'cd.name as armname', 'cd.id as class_description_id')
                ->where(['cp.programme_id' => $programme_id])
                ->orderBy('c.name', 'ASC')
                ->orderBy('cd.name', 'ASC')
                ->get();
        } else {
            $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                ->where('tch.user_id', Auth::user()->id)
                ->first();

            if ($user->is_school_admin == 'yes' || isCurrentHeadOfSchool()) {
                $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    ->select('c.*', 'cd.name as armname', 'cd.id as class_description_id')
                    ->where(['cp.programme_id' => $programme_id, 'class_schools.school_id' => Auth::user()->teacher->school_id])
                    ->orderBy('c.name', 'ASC')
                    ->orderBy('cd.name', 'ASC')
                    ->get();
            } else if ($user->type == 'teaching' && $user->is_school_admin == 'no') {
                $data = ClassSchool::join('subject_teachers as stf_subj', 'class_schools.id', 'stf_subj.class_school_id')
                    ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                    ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as pc', 'pc.id', '=', 'cd.class_programme_id')
                    ->join('classes as c', 'c.id', '=', 'pc.classes_id')
                    ->select('c.*', 'cd.name as armname', 'cd.id as class_description_id')
                    ->where([
                        'pc.programme_id' => $programme_id, 'stf_subj.user_id' => $user->user_id,
                        'class_schools.school_id' => Auth::user()->teacher->school_id,
                        'stf_subj.session_term_id' => $session_term_id
                    ])
                    ->orderBy('c.name', 'ASC')
                    ->orderBy('cd.name', 'ASC')
                    ->distinct()
                    ->get();
            }
        }
        return response()->json(['status' => true, 'data' => $data]);
    }

    //  get class description for class teacher get_class_teacher_class_descriptions
    public function get_class_teacher_class_descriptions($programme_id)
    {
        if (Auth::user()->user_type_id == 1) {
            $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->select('c.*', 'cd.name as armname', 'cd.id as class_description_id')
                ->where(['cp.programme_id' => $programme_id])
                ->orderBy('c.name', 'ASC')
                ->orderBy('cd.name', 'ASC')
                ->get();
        } else {
            $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                ->where('tch.user_id', Auth::user()->id)
                ->first();

            if ($user->is_school_admin == 'yes' || isCurrentHeadOfSchool()) {
                $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    ->select('c.*', 'cd.name as armname', 'cd.id as class_description_id')
                    ->where(['cp.programme_id' => $programme_id, 'class_schools.school_id' => Auth::user()->teacher->school_id])
                    ->orderBy('c.name', 'ASC')
                    ->orderBy('cd.name', 'ASC')
                    ->get();
            } else if ($user->type == 'teaching' && $user->is_school_admin == 'no') {
                $data = ClassSchool::join('class_teachers as class_tch', 'class_schools.id', 'class_tch.class_school_id')
                    ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as prog', 'prog.id', '=', 'cp.programme_id')
                    ->join('classes as c', 'c.id', '=', 'cp.classes_id')
                    ->select('c.*', 'cd.name as armname', 'cd.id as class_description_id')
                    ->where([
                        'cp.programme_id' => $programme_id, 'class_tch.user_id' => $user->user_id,
                        'class_schools.school_id' => Auth::user()->teacher->school_id
                    ])
                    ->orderBy('c.name', 'ASC')
                    ->orderBy('cd.name', 'ASC')
                    ->get();
            }
        }
        return response()->json(['status' => true, 'data' => $data]);
    }

    //  get classes without arms
    public function get_classes_without_arms($school_id = null)
    {
        $classes = ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
            ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
            ->select('*', 'p.name as prog_name', 'cl.name as class_name', 'class_programmes.id as class_programme_id')
            ->groupBy('cl.id');
        if ($school_id) {
            $school = School::where('id', $school_id)->first();
            $code = [];
            if ($school->school_type_id == 1)
                $code = ['PRY'];
            if ($school->school_type_id == 2)
                $code = ['J_SEC'];
            if ($school->school_type_id == 3)
                $code = ['S_SEC'];
            if ($school->school_type_id == 4)
                $code = ['J_SEC', 'S_SEC'];

            $classes->whereIn('school_type_code', $code);
        }

        return $classes->orderBy('cl.id', 'asc')->orderBy('p.name', 'asc')->get();
    }

    public function get_subjects(Request $request)
    {
        $programme_id = $request->progId;
        $classdesc_id = $request->classDescId;
        $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
            ->where('tch.user_id', Auth::user()->id)
            ->first();

        if ($user->is_school_admin == 'yes') {
            $data = ProgrammeSubject::join('subjects', 'subjects.id', 'programme_subjects.subject_id')
                ->where('programme_id', $programme_id)->get();
        } else if ($user->type == 'teaching' && $user->is_school_admin == 'no') {
            $data = ClassSchool::join('subject_teachers as stf_subj', 'class_schools.id', 'stf_subj.class_school_id')
                ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('programme_subjects as ps', 'ps.subject_id', 'stf_subj.subject_id')
                ->join('subjects', 'subjects.id', 'ps.subject_id')
                ->where([
                    'ps.programme_id' => $programme_id, 'stf_subj.user_id' => $user->user_id,
                    'class_schools.school_id' => Auth::user()->teacher->school_id,
                    'cd.id' => $classdesc_id
                ])
                ->get();
        }
        return response()->json(['status' => true, 'data' => $data]);
    }

    //  fetch school marks configuration
    public function fetch_school_marks_configuration(Request $request)
    {
        $ses_term_id = $request->sessTerm;
        if ($request->has('progId')) {
            $result_marks_config = DB::table('result_marks_configurations as rm')
                ->join('divisions as d', 'rm.division_id', '=', 'd.id')
                ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
                ->where(['rm.session_term_id' => $ses_term_id, 'prog.id' => $request->progId])->get();
        }

        return $result_marks_config;
    }

    //  function to download result sample with combined subjects in excel format
    public function download_combined_subject_result_sample(Request $request)
    {
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->session_name . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $school = School::with('lga')->where('id', $request->school_id)->first();
        $subschoolname = $school->school_name;          //  get subschool name
        $subschoolTitle = $school->id;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $student = Registration::without(['user', 'school', 'subjects'])->join('users as u', 'u.id', 'registrations.user_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('u.*', 'registrations.user_id as uuid')
            ->where([
                'cp.programme_id' => $prog_id, 'cs.class_description_id' => $class_desc_id, 'registrations.session_term_id' => $ses_term_id,
                'registrations.school_id' => $request->school_id
            ])
            ->orderBy('u.lname', 'ASC');                     //  get students from input data sent from the Vue end and hold in variable
        $student_count = $student->count();                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 10) - 1;            //  calculate the max row number for the selected class to be uploaded
        $category = $request->category;                  //  get display name from input data sent from the vue end and hold in variable
        $original_subjects = $request->data;
        $ca_data = $request->caData;
        $ca_count = count($ca_data);
        $subjects = [];

        foreach ($original_subjects as $key => $subj) {
            if ($category == 'ca') {
                if (count($subj['result']) == 0) {
                    array_push($subjects, $subj);
                }
            }
            if ($category == 'exam') {
                if ($subj['exam_upload_count'] == 0) {
                    array_push($subjects, $subj);
                }
            }
        }

        $subject_count = count($subjects);
        $no_of_count = $subject_count > 0 ? ($subject_count * $ca_count) - 1 : 0;

        // dd($subjects);

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ',
            'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ',
            'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI', 'CJ', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CQ', 'CR', 'CS', 'CT', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ',
            'DA', 'DB', 'DC', 'DD', 'DE', 'DF', 'DG', 'DH', 'DI', 'DJ', 'DK', 'DL', 'DM', 'DN', 'DO', 'DP', 'DQ', 'DR', 'DS', 'DT', 'DU', 'DV', 'DW', 'DX', 'DY', 'DZ',
            'EA', 'EB', 'EC', 'ED', 'EE', 'EF', 'EG', 'EH', 'EI', 'EJ', 'EK', 'EL', 'EM', 'EN', 'EO', 'EP', 'EQ', 'ER', 'ES', 'ET', 'EU', 'EV', 'EW', 'EX', 'EY', 'EZ',
            'FA', 'FB', 'FC', 'FD', 'FE', 'FF', 'FG', 'FH', 'FI', 'FJ', 'FK', 'FL', 'FM', 'FN', 'FO', 'FP', 'FQ', 'FR', 'FS', 'FT', 'FU', 'FV', 'FW', 'FX', 'FY', 'FZ',
            'GA', 'GB', 'GC', 'GD', 'GE', 'GF', 'GG', 'GH', 'GI', 'GJ', 'GK', 'GL', 'GM', 'GN', 'GO', 'GP', 'GQ', 'GR', 'GS', 'GT', 'GU', 'GV', 'GW', 'GX', 'GY', 'GZ',
            'HA', 'HB', 'HC', 'HD', 'HE', 'HF', 'HG', 'HH', 'HI', 'HJ', 'HK', 'HL', 'HM', 'HN', 'HO', 'HP', 'HQ', 'HR', 'HS', 'HT', 'HU', 'HV', 'HW', 'HX', 'HY', 'HZ',
            'IA', 'IB', 'IC', 'ID', 'IE', 'IF', 'IG', 'IH', 'II', 'IJ', 'IK', 'IL', 'IM', 'IN', 'IO', 'IP', 'IQ', 'IR', 'IS', 'IT', 'IU', 'IV', 'IW', 'IX', 'IY', 'IZ',
            'JA', 'JB', 'JC', 'JD', 'JE', 'JF', 'JG', 'JH', 'JI', 'JJ', 'JK', 'JL', 'JM', 'JN', 'JO', 'JP', 'JQ', 'JR', 'JS', 'JT', 'JU', 'JV', 'JW', 'JX', 'JY', 'JZ',
            'KA', 'KB', 'KC', 'KD', 'KE', 'KF', 'KG', 'KH', 'KI', 'KJ', 'KK', 'KL', 'KM', 'KN', 'KO', 'KP', 'KQ', 'KR', 'KS', 'KT', 'KU', 'KV', 'KW', 'KX', 'KY', 'KZ',
            'LA', 'LB', 'LC', 'LD', 'LE', 'LF', 'LG', 'LH', 'LI', 'LJ', 'LK', 'LL', 'LM', 'LN', 'LO', 'LP', 'LQ', 'LR', 'LS', 'LT', 'LU', 'LV', 'LW', 'LX', 'LY', 'LZ',
            'MA', 'MB', 'MC', 'MD', 'ME', 'MF', 'MG', 'MH', 'MI', 'MJ', 'MK', 'ML', 'MM', 'MN', 'MO', 'MP', 'MQ', 'MR', 'MS', 'MT', 'MU', 'MV', 'MW', 'MX', 'MY', 'MZ',
            'NA', 'NB', 'NC', 'ND', 'NE', 'NF', 'NG', 'NH', 'NI', 'NJ', 'NK', 'NL', 'NM', 'NN', 'NO', 'NP', 'NQ', 'NR', 'NS', 'NT', 'NU', 'NV', 'NW', 'NX', 'NY', 'NZ',
            'OA', 'OB', 'OC', 'OD', 'OE', 'OF', 'OG', 'OH', 'OI', 'OJ', 'OK', 'OL', 'OM', 'ON', 'OO', 'OP', 'OQ', 'OR', 'OS', 'OT', 'OU', 'OV', 'OW', 'OX', 'OY', 'OZ',
        );

        $ca_array = array(
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
        );

        $a = array_filter($ca_array, function ($el) use ($ca_count) {
            if ($ca_count == 1) {
                return $el == 'ca1';
            } elseif ($ca_count == 2) {
                return $el == 'ca1' || $el == 'ca2';
            }
            return $el;
        });
        $CAs = array_values($a);

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $subschoolname . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Result Upload')
            ->setLastModifiedBy($subschoolname . " Subject Teacher")
            ->setTitle($category . " result Upload for " . "$class_desc_name" . " - " . $ses_term_name)
            ->setSubject("result")
            ->setManager("8ukkjkii")
            ->setDescription("Generated " . $category . " result for " . $class_desc_name)
            ->setKeywords("office 2007 openxml " . $class_desc_name . " " . $category . " Result ")
            ->setCategory("Uploadable Result format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G10', 'Ogsera');     //  protect cell A1 to G10 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('E10:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell G11 to the max number of breakdown columns editable

        $sheet->getColumnDimension('XX')->setVisible(false);    // Hide column M (this holds the values of preogramme id, class Id, subschool title, file type, session term Id, category, type, subject id and user Id)

        $sheet->getColumnDimension('YY')->setVisible(false);    // Hide column YY (this holds the values of Student  UUID)

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THICK,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];

        $sheet->getStyle('A2:' . $alphabet[$no_of_count] . '9')->applyFromArray($styleArray);     // set cells A2 to G10 to be bold by picking formatting from the style array

        $sheet->getStyle('A8:D8')->applyFromArray($outlineArray);
        $sheet->getStyle('A9')->applyFromArray($outlineArray);
        $sheet->getStyle('B9')->applyFromArray($outlineArray);
        $sheet->getStyle('C9')->applyFromArray($outlineArray);
        $sheet->getStyle('D9')->applyFromArray($outlineArray);

        $sheet->mergeCells('A1:Z1');

        $sheet->getStyle('A1:Z1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:Z1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:Z1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:Z8')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G8

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
        $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
        $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3
        $sheet->getRowDimension('4')->setRowHeight(20);                                 //  set row height for row 4
        $sheet->getRowDimension('5')->setRowHeight(20);                                 //  set row height for row 5
        $sheet->getRowDimension('6')->setRowHeight(20);                                 //  set row height for row 6

        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Kindly upload the same sample of the excel sheet you download for the same class.');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Result Upload for ' . $subschoolname);          //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to G3
        $sheet->mergeCells('A8:D8');
        $sheet->setCellValue('A3', 'Session Term  :- ' . $ses_term_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to G4
        $sheet->setCellValue('A4', 'Programme:- ' . $prog_name);                     //  set non editable data to merged cells starting from cell A4
        $sheet->mergeCells('A5:G5');                                                //  merge cells A5 to G5
        $sheet->setCellValue('A5', 'Class:- ' . $class_desc_name);                  //  set non editable data to merged cells starting from cell A5
        $sheet->mergeCells('A6:G6');                                                //  merge cells A6 to G6
        $sheet->setCellValue('A6', 'Category:- ' . strtoupper($category));                      //  set non editable data to merged cells starting from cell A6
        $sheet->mergeCells('A7:G7');                                                //  merge cells A7 to G7
        $sheet->setCellValue('A7', '');
        //  set non editable data to  A10 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count - 1))] . '8');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count - 1))] . '8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '8', strtoupper($subjects[$cell]['subject_name']));             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count - 1))] . '8')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '9:' . $alphabet[($cell_count + ($ca_count - 1))] . '9')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            for ($i = 0; $i <= ($student_count - 1); $i++) {
                $sheet->getStyle($alphabet[$cell_count] . ($i + 10) . ':' . $alphabet[($cell_count + ($ca_count - 1))] . ($i + 10))->applyFromArray($outlineArray);
                $sheet->getStyle($alphabet[$cell_count] . ($i + 10) . ':' . $alphabet[($cell_count + ($ca_count - 1))] . ($i + 10))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
            $cell_count += $ca_count;
        }

        $sheet->getStyle('A9:' . 'A' . $row_number)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 10; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        $student = $student->get()->toArray();

        //  auto fill students Details to appropriate column
        for ($cell = 0; $cell <= ($student_count - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('B' . ($cell + 10), $student[$cell]['userid']);     //  auto fill applicant Form Number starting from column B
            $sheet->getStyle('B' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 10), $student[$cell]['lname'] . " " . $student[$cell]['fname'] . " " . $student[$cell]['mname']);               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->getStyle('D' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('D' . ($cell + 10), $student[$cell]['sex']);
            $sheet->setCellValue('YY' . ($cell + 10), $student[$cell]['uuid']);          //  auto fill student uuid starting from column M
        }

        //  fill CAs to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                $sheet->getColumnDimension($alphabet[$i])->setWidth(13);
                if ($category == 'ca') {
                    if ($ca_count > 1) {
                        if ($i < $ca_count) {
                            $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[$i]]['display_name']);
                        } else {
                            $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[($i - $ca_count)]]['display_name']);
                        }
                    } else {
                        $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[0]]['display_name']);
                    }
                } else {
                    $sheet->setCellValue($alphabet[$i] . '9', 'Exam');
                }
            }
            $cell_count += $ca_count;
        }

        $sheet->setCellValue('A9', '#');                      //  set cell A9 to non editable header (Serial Number)
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->setCellValue('B9', 'STUDENT ID');            //  set cell B9 to non editable header (Form Number)
        $sheet->getColumnDimension('B')->setWidth(20);       //  set column width for column B
        $sheet->setCellValue('C9', 'FULLNAME');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('C')->setWidth(37);       //  set column width for column C
        $sheet->setCellValue('D9', 'SEX');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('D')->setWidth(15);       //
        // $ca_data[$CAs[$i]]['display_name']

        $cell_count = 0;
        for ($cell = 0; $cell <= $no_of_count; $cell++) {
            for ($i = 0; $i <= ($student_count - 1); $i++) {
                $validation = $sheet->getCell($alphabet[($cell + $cell_count)] . ($i + 10))->getDataValidation();
                $validation->setType(DataValidation::TYPE_DECIMAL);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Input error');
                $validation->setError('Number is not allowed!');
                $validation->setPromptTitle('Allowed input');
                $validation->setPrompt('Only numbers between 0 and ' . $category == 'ca' ? $ca_data[$CAs[($cell + $cell_count)]]['max_score'] : $ca_data[$CAs[0]]['max_score'] . ' are allowed.');
                $validation->setFormula1(0);
                $validation->setFormula2($category == 'ca' ? $ca_data[$CAs[($cell + $cell_count)]]['max_score'] : $ca_data[$CAs[0]]['max_score']);
            }
            // // if ($cell_count > 2){
            // //     $cell_count = 0;
            // // }
            // $cell_count ++;
        }

        $sheet->setCellValue('XX1', 'result');               //  set hidden cell M1 to non editable value (result)
        $sheet->setCellValue('XX2', $subschoolTitle);        //  set hidden cell M2 to non editable value (Subschool ID)
        $sheet->setCellValue('XX3', $ses_term_id);           //  set hidden cell M3 to non editable value (session term Id)
        $sheet->setCellValue('XX4', $prog_id);               //  set hidden cell M4 to non editable value (Programme ID)
        $sheet->setCellValue('XX5', $class_desc_id);         //  set hidden cell M5 to non editable value (Class Description ID)
        $sheet->setCellValue('XX7', $category);              //  set hidden cell M7 to non editable value (Category)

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

    //  function to download result template for single subject
    public function download_single_subject_result_sample(Request $request)
    {

        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->session_name . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $school = School::with('lga')->where('id', $request->school_id)->first();
        $subschoolname = $school->school_name;          //  get subschool name
        $subschoolTitle = $school->id;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $subject_id = $request->subjectId;                  //  get subject Id from input data sent from the Vue end and hold in variable
        $subject_name = $request->subjectName;              //  get subject name from input data sent from the Vue end and hold in variable
        $student = $request->students;                      //  get students from input data sent from the Vue end and hold in variable
        $student_count = count($student);                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 11) - 1;            //  calculate the max row number for the selected class to be uploaded
        $ca_breakdown = $request->caBreakDown;              //  get CA/Exam breakdown from input data sent from the vue end and hold in variable
        $category = $request->displayName;                  //  get display name from input data sent from the vue end and hold in variable
        $cabreakdown_count = count($ca_breakdown);          //  get the total number of breakdowns available
        $no_of_count = $cabreakdown_count - 1;              //  subtract 1 from the number of break down to allow it start from 0

        //  array to convert each CA/Exam breakdown to appropriate excel header columns starting from G
        $alphabet = array('E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X ', 'Y', 'Z');


        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $subschoolname . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Result Upload')
            ->setLastModifiedBy($subschoolname . " Subject Teacher")
            ->setTitle($category . " result Upload for " . $subject_name . " - " . "$class_desc_name" . " - " . $ses_term_name)
            ->setSubject("result")
            ->setManager("8ukkjkii")
            ->setDescription("Generated" . $subject_name . " " . $category . " result for " . $class_desc_name)
            ->setKeywords("office 2007 openxml " . $class_desc_name . " " . $category . " Result ")
            ->setCategory("Uploadable Result format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G10', 'Ogsera');     //  protect cell A1 to G10 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('E11:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell G11 to the max number of breakdown columns editable

        $sheet->getColumnDimension('X')->setVisible(false);    // Hide column M (this holds the values of preogramme id, class Id, subschool title, file type, session term Id, category, type, subject id and user Id)
        $sheet->getColumnDimension('Y')->setVisible(false);    // Hide column N (this holds the values of Course registration id)


        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:' . $alphabet[$no_of_count] . '10')->applyFromArray($styleArray);     // set cells A2 to G10 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:G1');

        $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:G8')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G8

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Kindly upload the same sample of the excel sheet you download for the same subject and class.');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Result Upload for ' . $subschoolname);          //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to G3
        $sheet->setCellValue('A3', 'Session Term  :- ' . $ses_term_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to G4
        $sheet->setCellValue('A4', 'Programme:- ' . $prog_name);                     //  set non editable data to merged cells starting from cell A4
        $sheet->mergeCells('A5:G5');                                                //  merge cells A5 to G5
        $sheet->setCellValue('A5', 'Class:- ' . $class_desc_name);                  //  set non editable data to merged cells starting from cell A5
        $sheet->mergeCells('A6:G6');                                                //  merge cells A6 to G6
        $sheet->setCellValue('A6', 'Subject:- ' . $subject_name);                   //  set non editable data to merged cells starting from cell A6
        $sheet->mergeCells('A7:G7');                                                //  merge cells A7 to G7
        $sheet->setCellValue('A7', 'Category:- ' . $category);                      //  set non editable data to merged cells starting from cell A7
        $sheet->mergeCells('A8:G8');                                                //  merge cells A8 to G8
        // $sheet->setCellValue('A8', 'Type:- ' . $type);                           //  set non editable data to merged cells starting from cell A8
        // $sheet->mergeCells('A9:G9');                                             //  merge cells A9 to G9
        $sheet->setCellValue('A9', '');                                             //  set cell to be empty as a space starting from A9
        $sheet->setCellValue('A10', '#');                                           //  set cell A10 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 11; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        //  auto fill student Details to appropriate column
        for ($cell = 0; $cell <= ($student_count - 1); $cell++) {
            $sheet->setCellValue('B' . ($cell + 11), $student[$cell]['userid']);     //  auto fill student ID starting from column B
            $sheet->setCellValue('C' . ($cell + 11), $student[$cell]['lname'] . " " . $student[$cell]['fname'] . " " . $student[$cell]['mname']);       //  auto fill student Fullname starting from column C
            $sheet->setCellValue('D' . ($cell + 11), $student[$cell]['sex']);         //  auto fill student sex starting from column F
            $sheet->setCellValue('X' . ($cell + 11), $student[$cell]['id']);          //  auto fill student uuid starting from column M
            $sheet->setCellValue('Y' . ($cell + 11), $student[$cell]['course_reg_id']);          //  auto fill student uuid starting from column N
        }

        $sheet->setCellValue('B10', 'STUDENT ID');           //  set cell B11 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(20);       //  set column width for column B
        $sheet->setCellValue('C10', 'FULLNAME');           //  set cell C11 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(37);       //  set column width for column C
        $sheet->setCellValue('D10', 'SEX');            //  set cell D11 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(15);       //  set column width for column D
        /*
            Loop through the CA/Exam breakdown and set the appropriate headers on the excel file.
            Also the number of excel column headers will be based on the number of breakdowns specified
        */
        foreach ($ca_breakdown as $key => $value) {
            $column = array_search($key, array_keys($ca_breakdown));             //  get the numeric index of each CA/Exam breakdown key
            $sheet->setCellValue($alphabet[$column] . '10', $value['display_name'] . ' Score');     //  set cell to non editable header starting from G (Score)
            $sheet->getColumnDimension($alphabet[$column])->setWidth(15);       //  set column width for column starting from G

            // loop to set validation on Score input starting from cell G to the last column based on the number of breakdowns specified and make sure it only contains number specifications
            for ($cell = 11; $cell <= $row_number; $cell++) {
                $validation = $sheet->getCell($alphabet[$column] . $cell)->getDataValidation();
                $validation->setType(DataValidation::TYPE_DECIMAL);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Input error');
                $validation->setError('Number is not allowed!');
                $validation->setPromptTitle('Allowed input');
                $validation->setPrompt('Only numbers between 0 and ' . $value['max_score'] . ' are allowed.');
                $validation->setFormula1(0);
                $validation->setFormula2($value['max_score']);
            }
        }

        $sheet->setCellValue('X1', 'result');               //  set hidden cell M1 to non editable value (result)
        $sheet->setCellValue('X2', $subschoolTitle);        //  set hidden cell M2 to non editable value (Subschool ID)
        $sheet->setCellValue('X3', $ses_term_id);           //  set hidden cell M3 to non editable value (session term Id)
        $sheet->setCellValue('X4', $prog_id);               //  set hidden cell M4 to non editable value (Programme ID)
        $sheet->setCellValue('X5', $class_desc_id);         //  set hidden cell M5 to non editable value (Class Description ID)
        $sheet->setCellValue('X6', $subject_id);            //  set hidden cell M6 to non editable value (Subject ID)
        $sheet->setCellValue('X7', $category);              //  set hidden cell M7 to non editable value (Category)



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

    public function download_combined_ca_and_exam_result_sample(Request $request)
    {
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $school = School::with('lga')->where('id', $request->school_id)->first();
        $subschoolname = $school->school_name;          //  get subschool name
        $subschoolTitle = $school->id;

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable

        // $student = Registration::without(['user', 'school', 'subjects'])->join('users as u', 'u.id', 'registrations.user_id')
        //                 ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
        //                 ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
        //                 ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
        //                 ->select('u.*', 'registrations.user_id as uuid')
        //                 ->where([
        //                     'cp.programme_id' => $prog_id, 'cs.class_description_id' => $class_desc_id, 'registrations.session_term_id' => $ses_term_id,
        //                     'registrations.school_id' => $request->school_id
        //                 ])
        //                 ->orderBy('u.lname', 'ASC');  //  get students from input data sent from the Vue end and hold in variable

        $registered_students = DB::table('course_registrations as cr')
            ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
            ->join('users as u', 'u.id', '=', 'sr.user_id')
            ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
            ->leftJoin('results as res', function ($q) use ($ses_term_id) {
                $q->on('res.course_reg_id', 'cr.id')
                    ->where('res.session_term_id', $ses_term_id);
            })
            ->select('cr.id as course_reg_id', 'u.id', 'u.fname', 'u.lname', 'u.mname', 'u.userid', 'u.sex')
            ->where([
                'cr.subject_id' => $request->data['subject_id'],
                'cs.class_description_id' => $class_desc_id,
                'cs.school_id' => $request->school_id,
                'sr.session_term_id' => $ses_term_id
            ])
            ->orderBy('u.lname');

        $student = $registered_students->whereNotIn('cr.id', DB::table('results as res')
            ->join('course_registrations as crg', 'crg.id', 'res.course_reg_id')
            ->join('registrations as reg', 'reg.id', 'crg.registration_id')
            ->where(['res.session_term_id' => $ses_term_id, 'reg.school_id' => $request->school_id])
            ->pluck('res.course_reg_id')->toArray())
            ->orWhereIn('cr.id', DB::table('results as res')
                ->join('course_registrations as cr', 'cr.id', 'res.course_reg_id')
                ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
                ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->where([
                    'res.session_term_id' => $ses_term_id, 'exam_score' => null, 'ca' => null,
                    'cr.subject_id' => $request->data['subject_id'], 'cs.class_description_id' => $class_desc_id,
                    'cs.school_id' => $request->school_id
                ])
                ->pluck('res.course_reg_id')->toArray());

        $student_count = $student->count();                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 10) - 1;            //  calculate the max row number for the selected class to be uploaded
        $category = $request->category;                  //  get display name from input data sent from the vue end and hold in variable
        $original_subjects = $request->data;
        $ca_data = $request->caData;
        $ca_count = count($ca_data);
        $subjects = Subject::without('programme_subject')->where('id', $request->data['subject_id'])->get()->toArray();

        $subject_count = count($subjects);
        $no_of_count = $subject_count > 0 ? ($subject_count * $ca_count)  : 0;

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP',
            'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ', 'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH',
            'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ',
            'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI', 'CJ', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CQ', 'CR',
            'CS', 'CT', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ', 'DA', 'DB', 'DC', 'DD', 'DE', 'DF', 'DG'
        );

        $ca_array = array(
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
        );

        $a = array_filter($ca_array, function ($el) use ($ca_count) {
            if ($ca_count == 1) {
                return $el == 'ca1';
            } elseif ($ca_count == 2) {
                return $el == 'ca1' || $el == 'ca2';
            }
            return $el;
        });
        $CAs = array_values($a);

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $subschoolname . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Result Upload')
            ->setLastModifiedBy($subschoolname . " Subject Teacher")
            ->setTitle($category . " result Upload for " . "$class_desc_name" . " - " . $ses_term_name)
            ->setSubject("result")
            ->setManager("8ukkjkii")
            ->setDescription("Generated " . $category . " result for " . $class_desc_name)
            ->setKeywords("office 2007 openxml " . $class_desc_name . " " . $category . " Result ")
            ->setCategory("Uploadable Result format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G10', 'James');     //  protect cell A1 to G10 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('E10:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell G11 to the max number of breakdown columns editable

        $sheet->getColumnDimension('XX')->setVisible(false);    // Hide column M (this holds the values of preogramme id, class Id, subschool title, file type, session term Id, category, type, subject id and user Id)

        $sheet->getColumnDimension('YY')->setVisible(false);    // Hide column YY (this holds the values of Student  UUID)

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THICK,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];

        $sheet->getStyle('A2:' . $alphabet[$no_of_count] . '9')->applyFromArray($styleArray);     // set cells A2 to G10 to be bold by picking formatting from the style array

        $sheet->getStyle('A8:D8')->applyFromArray($outlineArray);
        $sheet->getStyle('A9')->applyFromArray($outlineArray);
        $sheet->getStyle('B9')->applyFromArray($outlineArray);
        $sheet->getStyle('C9')->applyFromArray($outlineArray);
        $sheet->getStyle('D9')->applyFromArray($outlineArray);

        $sheet->mergeCells('A1:Z1');

        $sheet->getStyle('A1:Z1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:Z1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:Z1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:Z8')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G8

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
        $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
        $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3
        $sheet->getRowDimension('4')->setRowHeight(20);                                 //  set row height for row 4
        $sheet->getRowDimension('5')->setRowHeight(20);                                 //  set row height for row 5
        $sheet->getRowDimension('6')->setRowHeight(20);                                 //  set row height for row 6

        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Kindly upload the same sample of the excel sheet you download for the same class.');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Result Upload for ' . $subschoolname);          //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to G3
        $sheet->mergeCells('A8:D8');
        $sheet->setCellValue('A3', 'Session Term  :- ' . $ses_term_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to G4
        $sheet->setCellValue('A4', 'Programme:- ' . $prog_name);                     //  set non editable data to merged cells starting from cell A4
        $sheet->mergeCells('A5:G5');                                                //  merge cells A5 to G5
        $sheet->setCellValue('A5', 'Class:- ' . $class_desc_name);                  //  set non editable data to merged cells starting from cell A5
        $sheet->mergeCells('A6:G6');                                                //  merge cells A6 to G6
        $sheet->setCellValue('A6', 'Category:- ' . strtoupper($category));                      //  set non editable data to merged cells starting from cell A6
        $sheet->mergeCells('A7:G7');                                                //  merge cells A7 to G7
        $sheet->setCellValue('A7', '');
        //  set non editable data to  A10 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count))] . '8');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count))] . '8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '8', strtoupper($subjects[$cell]['subject_name']));             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count))] . '8')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '9:' . $alphabet[($cell_count + ($ca_count))] . '9')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            for ($i = 0; $i <= ($student_count - 1); $i++) {
                $sheet->getStyle($alphabet[$cell_count] . ($i + 10) . ':' . $alphabet[($cell_count + ($ca_count))] . ($i + 10))->applyFromArray($outlineArray);
                $sheet->getStyle($alphabet[$cell_count] . ($i + 10) . ':' . $alphabet[($cell_count + ($ca_count))] . ($i + 10))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
            $cell_count += $ca_count;
        }

        $sheet->getStyle('A9:' . 'A' . $row_number)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 10; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        $student = $student->get()->toArray();

        //  auto fill students Details to appropriate column
        for ($cell = 0; $cell <= ($student_count - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('B' . ($cell + 10), $student[$cell]->userid);     //  auto fill applicant Form Number starting from column B
            $sheet->getStyle('B' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 10), $student[$cell]->lname . " " . $student[$cell]->fname . " " . $student[$cell]->mname);               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->getStyle('D' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('D' . ($cell + 10), $student[$cell]->sex);
            $sheet->setCellValue('YY' . ($cell + 10), $student[$cell]->id);          //  auto fill student uuid starting from column M
        }

        //  fill CAs to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                $sheet->getColumnDimension($alphabet[$i])->setWidth(13);
                // if($category == 'ca') {
                if ($ca_count > 1) {
                    if ($i < $ca_count) {
                        $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[$i]]['display_name']);
                    } else {
                        $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[($i - $ca_count)]]['display_name']);
                    }
                } else {
                    $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[0]]['display_name']);
                }
                // } else {
                //     $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[0]]['display_name']);
                // }

            }
            $cell_count += $ca_count;
            $sheet->setCellValue($alphabet[$ca_count] . '9', 'Exam');
        }

        $sheet->setCellValue('A9', '#');                      //  set cell A9 to non editable header (Serial Number)
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->setCellValue('B9', 'STUDENT ID');            //  set cell B9 to non editable header (Form Number)
        $sheet->getColumnDimension('B')->setWidth(20);       //  set column width for column B
        $sheet->setCellValue('C9', 'FULLNAME');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('C')->setWidth(37);       //  set column width for column C
        $sheet->setCellValue('D9', 'SEX');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('D')->setWidth(15);

        $cell_count = 0;
        for ($cell = 0; $cell <= $no_of_count; $cell++) {
            if ($cell < $ca_count) {
                for ($i = 0; $i <= ($student_count - 1); $i++) {
                    $validation = $sheet->getCell($alphabet[($cell + $cell_count)] . ($i + 10))->getDataValidation();
                    $validation->setType(DataValidation::TYPE_DECIMAL);
                    $validation->setErrorStyle(DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(false);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setErrorTitle('Input error');
                    $validation->setError('Number is not allowed!');
                    $validation->setPromptTitle('Allowed input');
                    $validation->setPrompt('Only numbers between 0 and ' . $ca_data[$CAs[($cell + $cell_count)]]['max_score'] . ' are allowed.');
                    $validation->setFormula1(0);
                    $validation->setFormula2($ca_data[$CAs[($cell + $cell_count)]]['max_score']);
                }
            } else {
                for ($i = 0; $i <= ($student_count - 1); $i++) {
                    $validation = $sheet->getCell($alphabet[($cell + $cell_count)] . ($i + 10))->getDataValidation();
                    $validation->setType(DataValidation::TYPE_DECIMAL);
                    $validation->setErrorStyle(DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(false);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setErrorTitle('Input error');
                    $validation->setError('Number is not allowed!');
                    $validation->setPromptTitle('Allowed input');
                    $validation->setPrompt('Only numbers between 0 and ' . $request->exam_max . ' are allowed.');
                    $validation->setFormula1(0);
                    $validation->setFormula2($request->exam_max);
                }
            }
        }

        $sheet->setCellValue('XX1', 'result');               //  set hidden cell M1 to non editable value (result)
        $sheet->setCellValue('XX2', $subschoolTitle);        //  set hidden cell M2 to non editable value (Subschool ID)
        $sheet->setCellValue('XX3', $ses_term_id);           //  set hidden cell M3 to non editable value (session term Id)
        $sheet->setCellValue('XX4', $prog_id);               //  set hidden cell M4 to non editable value (Programme ID)
        $sheet->setCellValue('XX5', $class_desc_id);         //  set hidden cell M5 to non editable value (Class Description ID)
        $sheet->setCellValue('XX7', $category);              //  set hidden cell M7 to non editable value (Category)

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

    //  function to upload single subject file
    public function upload_single_subject_result_file(Request $request)
    {
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->session_name . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $school = School::with('lga')->where('id', $request->school_id)->first();
        $subschoolname = $school->school_name;          //  get subschool name
        $subschoolTitle = $school->id;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $subject_id = $request->subjectId;                  //  get subject Id from input data sent from the Vue end and hold in variable
        $subject_name = $request->subjectName;              //  get subject name from input data sent from the Vue end and hold in variable
        // $student = $request->students;                      //  get students from input data sent from the Vue end and hold in variable
        // $student_count = count($student);                   //  get the count/ number of students that registered for the subject and selected class
        // $row_number = ($student_count + 11) - 1;            //  calculate the max row number for the selected class to be uploaded
        $ca_breakdown = json_decode($request->caBreakDown, true);              //  get CA/Exam breakdown from input data sent from the vue end and hold in variable
        $category = $request->displayName;                  //  get display name from input data sent from the vue end and hold in variable
        $cabreakdown_count = count($ca_breakdown);          //  get the total number of breakdowns available
        $no_of_count = $cabreakdown_count - 1;              //  subtract 1 from the number of break down to allow it start from 0
        $ca_type = json_decode($request->caType, true);
        $ca_type_count = count($ca_type);
        $format = $request->type;
        $allocation = SubjectTeacher::where('id', $request->subject_teacher_id)->first();
        $res_pub = ResultsPublish::join('class_programmes as cp', 'cp.id', 'results_publishes.class_programme_id')
            ->join('class_descriptions as cd', 'cd.class_programme_id', 'results_publishes.class_programme_id')
            ->where([
                'cd.id' => $request->class_description_id, 'results_publishes.school_id' => $request->school_id,
                'results_publishes.session_term_id' => $request->sessTerm
            ])->first();

        //  array to convert each CA/Exam breakdown to appropriate excel header columns starting from 7
        $columnNumber = array(5, 6, 7, 8, 9, 10, 11, 12);

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;

        $fileType = $sheet->getCell('X1')->getValue();               // read and get the hidden file type from the excel file (i.e result)
        $fileSubschoolTitle = $sheet->getCell('X2')->getValue();     // read and get the hidden subschool title from the excel file
        $fileSessTerm = $sheet->getCell('X3')->getValue();          // read and get the hidden session-term ID from the excel file
        $fileProgramme = $sheet->getCell('X4')->getValue();         // read and get the hidden programme ID from the excel file
        $fileClass = $sheet->getCell('X5')->getValue();             // read and get the hidden class description ID from the excel file
        $fileSubject = $sheet->getCell('X6')->getValue();           // read and get the hidden subject ID from the excel file
        $fileCategory = $sheet->getCell('X7')->getValue();          // read and get the hidden category from the excel file (i.e CA or Exam)

        if (
            $fileSubschoolTitle != '' && $fileSubschoolTitle == $subschoolTitle && $fileType == 'result' &&
            $fileSessTerm == $ses_term_id && $fileProgramme == $prog_id && $fileClass == $class_desc_id &&
            $fileSubject == $subject_id && $fileCategory == $category
        ) {
            $response = [];       //   Array to hold duplicate student name

            $count = 0;

            //$entity = [];

            foreach ($ca_breakdown as $key => $value) {
                //  dd($ca_type);
                $column = array_search($key, array_keys($ca_breakdown));             //  get the numeric index of each CA/Exam breakdown key

                for ($row = 11; $row <= $highestRow; $row++) {
                    $count++;
                    $id = (string)$sheet->getCellByColumnAndRow(24, $row)->getValue();
                    $course_reg_id = $sheet->getCellByColumnAndRow(25, $row)->getValue();
                    if ($count == 1) {
                        $name = $sheet->getCellByColumnAndRow($columnNumber[$column], ($row - 1))->getValue();
                        $display_name = explode(' ', $name)[0];
                    }
                    if ($display_name == 'Exam') {
                        $score = $sheet->getCellByColumnAndRow($columnNumber[$column], $row)->getValue();
                        $student_id = $sheet->getCellByColumnAndRow(2, $row)->getValue();
                        $student_fullname = $sheet->getCellByColumnAndRow(3, $row)->getValue();
                        // $student_lname = $sheet->getCellByColumnAndRow(4, $row)->getValue();
                        // $student_mname = $sheet->getCellByColumnAndRow(5, $row)->getValue();
                        $full_details = $student_fullname . ' (' . $student_id . ')';
                        $result = Result::where(['user_id' => $id, 'course_reg_id' => $course_reg_id])->first();
                        if ($result == null) {
                            array_push($response, ['duplicate' => $full_details]);
                        } else {
                            $result = Result::firstOrNew([
                                'user_id' => $id,
                                'session_term_id' => $ses_term_id,
                                'course_reg_id' => $course_reg_id
                            ]);
                            DB::transaction(function () use ($result, $score, $allocation, $res_pub) {
                                $result->exam_score = $score;
                                $result->save();

                                $allocation->teacher_submit = 'no';
                                $allocation->save();

                                if ($res_pub) {
                                    $res_pub->update([
                                        'spa_publish' => 'no',
                                        'head_of_school_publish' => 'no'
                                    ]);
                                }
                            });
                        }
                    } else {
                        $tt = 0;
                        $status = [];
                        foreach ($ca_breakdown as $ky => $val) {
                            $column = array_search($key, array_keys($ca_breakdown));
                            $score = $sheet->getCellByColumnAndRow($columnNumber[$tt], $row)->getValue();
                            if ($score === '') {
                                array_push($status, 'empty');
                            }
                            $ca_type[$format]['entities']["entity" . ($tt + 1)]['score'] = $score;
                            $tt++;
                        }
                        $result = Result::firstOrNew([
                            'user_id' => $id,
                            'session_term_id' => $ses_term_id,
                            'course_reg_id' => $course_reg_id
                        ]);

                        if ($result->ca == null) {
                            if (!in_array('empty', $status, true)) {
                                $allCa = 0;
                                foreach ($ca_type as $key => $val) {
                                    $allCa += calculateAllCa($val);
                                }
                                DB::transaction(function () use ($result, $ca_type, $allCa, $allocation, $res_pub) {
                                    $result->ca = json_encode($ca_type);
                                    $result->ca_total = $allCa;
                                    $result->save();

                                    $allocation->teacher_submit = 'no';
                                    $allocation->save();

                                    if ($res_pub) {
                                        $res_pub->update([
                                            'spa_publish' => 'no',
                                            'head_of_school_publish' => 'no'
                                        ]);
                                    }
                                });
                            }
                        } else {
                            $tt = 0;
                            $array = json_decode($result->ca, true);
                            $status = [];
                            foreach ($array[$format]['entities'] as $key => $val) {
                                $score = $sheet->getCellByColumnAndRow($columnNumber[$tt], $row)->getValue();
                                if ($score === '') {
                                    array_push($status, 'empty');
                                }
                                $array[$format]['entities']["entity" . ($tt + 1)]['score'] = $score;
                                $tt++;
                            }
                            if (!in_array('empty', $status, true)) {
                                $allCa = 0;
                                foreach ($array as $key => $val) {
                                    $allCa += calculateAllCa($val);
                                }
                                $result = Result::firstOrNew([
                                    'user_id' => $id,
                                    'session_term_id' => $ses_term_id,
                                    'course_reg_id' => $course_reg_id
                                ]);
                                DB::transaction(function () use ($result, $array, $allCa, $allocation, $res_pub) {
                                    $result->ca = json_encode($array);
                                    $result->ca_total = $allCa;
                                    $result->save();

                                    $allocation->teacher_submit = 'no';
                                    $allocation->save();

                                    if ($res_pub) {
                                        $res_pub->update([
                                            'spa_publish' => 'no',
                                            'head_of_school_publish' => 'no'
                                        ]);
                                    }
                                });
                            }
                        }
                    }
                }
            }
            activity()
                ->withProperties([
                    'Subject' => $subject_name,
                    'Class' => $class_desc_name,
                    'Type' => $category,
                    'Programme' => $prog_name
                ])
                ->log('Uploaded ' . $category . ' Scores for ' . $class_desc_name . ' at ' . $subschoolname . ' for ' . $ses_term_name);

            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSubschoolTitle != $subschoolTitle) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $subschoolname . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'result') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Scores file. Download the appropriate file to upload Scores']);
            }
            if ($fileSessTerm != $ses_term_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $ses_term_name . '. Try uploading the correct file']);
            }
            if ($fileProgramme != $prog_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $prog_name . '. Try downloading the appropriate file for ' . $prog_name . ' or upload the correct file']);
            }
            if ($fileClass != $class_desc_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $class_desc_name . '. Try downloading the appropriate file for ' . $class_desc_name . ' or upload the correct file']);
            }
            if ($fileSubject != $subject_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $subject_name . '. Try downloading the appropriate file for ' . $subject_name . ' or upload the correct file']);
            }
            if ($fileCategory != $category) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $category . '. Try downloading the appropriate file for ' . $category . ' or upload the correct file']);
            }
            return response()->json($file_error, 250);
        }
    }

    //  function to upload result sample for combined subjects
    public function upload_combined_subject_file(Request $request)
    {
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $school = School::with('lga')->where('id', $request->school_id)->first();
        $subschoolname = $school->school_name;          //  get subschool name
        $subschoolTitle = $school->id;        //  get subschool title


        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $student = Registration::without(['user', 'school', 'subjects'])->join('users as u', 'u.id', 'registrations.user_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('u.*', 'registrations.user_id as uuid')
            ->where([
                'cp.programme_id' => $prog_id, 'cs.class_description_id' => $class_desc_id, 'registrations.session_term_id' => $ses_term_id,
                'cs.school_id' => $request->school_id
            ]);
        $student_count = $student->count();                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 10) - 1;            //  calculate the max row number for the selected class to be uploaded
        $category = $request->category;                  //  get display name from input data sent from the vue end and hold in variable
        $original_subjects = json_decode($request->data, true);
        $ca_data = json_decode($request->caData, true);
        $ca_count = count($ca_data);
        $subjects = [];

        foreach ($original_subjects as $key => $subj) {
            if ($category == 'ca') {
                if (count($subj['result']) == 0) {
                    array_push($subjects, $subj);
                }
            }
            if ($category == 'exam') {
                if ($subj['exam_upload_count'] == 0) {
                    array_push($subjects, $subj);
                }
            }
        }

        $subject_count = count($subjects);
        $no_of_count = $subject_count > 0 ? ($subject_count * $ca_count) - 1 : 0;
        // dd($ca_count);

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $columnNumber = array(
            5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34,
            35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67
        );

        $ca_array = array(
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
        );

        $a = array_filter($ca_array, function ($el) use ($ca_count) {
            if ($ca_count == 1) {
                return $el == 'ca1';
            } elseif ($ca_count == 2) {
                return $el == 'ca1' || $el == 'ca2';
            }
            return $el;
        });
        $CAs = array_values($a);

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;

        $fileType = $sheet->getCell('XX1')->getValue();               // read and get the hidden file type from the excel file (i.e result)
        $fileSubschoolTitle = $sheet->getCell('XX2')->getValue();     // read and get the hidden subschool title from the excel file
        $fileSessTerm = $sheet->getCell('XX3')->getValue();          // read and get the hidden session-term ID from the excel file
        $fileProgramme = $sheet->getCell('XX4')->getValue();         // read and get the hidden programme ID from the excel file
        $fileClass = $sheet->getCell('XX5')->getValue();             // read and get the hidden class description ID from the excel file
        $fileCategory = $sheet->getCell('XX7')->getValue();          // read and get the hidden category from the excel file (i.e CA or Exam)

        if (
            $fileSubschoolTitle != '' && $fileSubschoolTitle == $subschoolTitle && $fileType == 'result' &&
            $fileSessTerm == $ses_term_id && $fileProgramme == $prog_id && $fileClass == $class_desc_id && $fileCategory == $category
        ) {
            $response = [];       //   Array to hold duplicate student name

            if ($category == 'exam') {
                for ($row = 10; $row <= $highestRow; $row++) {
                    $user_id = $sheet->getCellByColumnAndRow(675, $row)->getValue();   //  get applicant is from hidden column YY;
                    $student_name = $sheet->getCellByColumnAndRow(3, $row)->getValue();
                    $cell_count = 0;
                    $status = [];
                    for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
                        $course_reg = CourseRegistration::join('registrations as r', 'r.id', 'course_registrations.registration_id')
                            ->select('course_registrations.id')
                            ->where(['r.user_id' => $user_id, 'course_registrations.subject_id' => $subjects[$cell]['subject_id'], 'course_registrations.session_term_id' => $ses_term_id])->first();

                        if ($course_reg) {
                            $result = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg->id])->first();

                            if ($result == null) {
                                array_push($response, ['duplicate' => $student_name]);
                            } else {
                                // for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                $score = $sheet->getCellByColumnAndRow($columnNumber[$cell], $row)->getValue();

                                $result->exam_score = $score;
                                $result->save();
                                // }
                                // $cell_count += $ca_count;
                            }
                        }
                    }
                }
            } else {
                for ($row = 10; $row <= $highestRow; $row++) {
                    $user_id = $sheet->getCellByColumnAndRow(675, $row)->getValue();   //  get applicant is from hidden column YY;
                    $cell_count = 0;
                    for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
                        $course_reg = CourseRegistration::join('registrations as r', 'r.id', 'course_registrations.registration_id')
                            ->select('course_registrations.id')
                            ->where(['r.user_id' => $user_id, 'course_registrations.subject_id' => $subjects[$cell]['subject_id'], 'course_registrations.session_term_id' => $ses_term_id])->first();
                        if ($course_reg) {
                            $result = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg->id])->first();

                            if (!$result) {
                                $status = [];
                                for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                    $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                                    if ($score === null) {
                                        $status[] = 'empty';
                                    } else {
                                        $status[] = 'filled';
                                    }

                                    if ($score) {
                                        if ($ca_count > 1) {
                                            if ($i < $ca_count) {
                                                $ca_data[$CAs[$i]]['entities']["entity1"]['score'] = $score;
                                            } else {
                                                $ca_data[$CAs[($i - $ca_count)]]['entities']["entity1"]['score'] = $score;
                                            }
                                        } else {
                                            $ca_data[$CAs[0]]['entities']["entity1"]['score'] = $score;
                                        }
                                    }
                                }
                                $uploaded = Result::firstOrNew([
                                    'user_id' => $user_id,
                                    'session_term_id' => $ses_term_id,
                                    'course_reg_id' => $course_reg->id
                                ]);
                                if (in_array('filled', $status, true)) {
                                    $allCa = 0;
                                    foreach ($ca_data as $key => $val) {
                                        $allCa += calculateAllCa($val);
                                    }
                                    $uploaded->ca = json_encode($ca_data);
                                    $uploaded->ca_total = $allCa;
                                    $uploaded->save();
                                }
                            } else {
                                $array = json_decode($result->ca, true);
                                $status = [];

                                for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                    $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                                    if ($score === null) {
                                        array_push($status, 'empty');
                                    } else {
                                        array_push($status, 'filled');
                                    }

                                    if ($score) {
                                        if ($ca_count > 1) {
                                            if ($i < $ca_count) {
                                                $ca_data[$CAs[$i]]['entities']["entity1"]['score'] = $score;
                                            } else {
                                                $ca_data[$CAs[($i - $ca_count)]]['entities']["entity1"]['score'] = $score;
                                            }
                                        } else {
                                            $ca_data[$CAs[0]]['entities']["entity1"]['score'] = $score;
                                        }
                                    }
                                }
                                if (in_array('filled', $status, true)) {
                                    $allCa = 0;
                                    foreach ($array as $key => $val) {
                                        $allCa += calculateAllCa($val);
                                    }
                                    $result->ca = json_encode($array);
                                    $result->ca_total = $allCa;
                                    $result->save();
                                }
                            }
                        }
                        $cell_count += $ca_count;
                    }
                }
            }
            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSubschoolTitle != $subschoolTitle) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $subschoolname . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'result') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Scores file. Download the appropriate file to upload Scores']);
            }
            if ($fileSessTerm != $ses_term_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $ses_term_name . '. Try uploading the correct file']);
            }
            if ($fileProgramme != $prog_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $prog_name . '. Try downloading the appropriate file for ' . $prog_name . ' or upload the correct file']);
            }
            if ($fileClass != $class_desc_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $class_desc_name . '. Try downloading the appropriate file for ' . $class_desc_name . ' or upload the correct file']);
            }
            if ($fileCategory != $category) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $category . '. Try downloading the appropriate file for ' . $category . ' or upload the correct file']);
            }
        }
    }

    public function upload_ca_and_exam_file(Request $request)
    {
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $school = School::with('lga')->where('id', $request->school_id)->first();
        $subschoolname = $school->school_name;          //  get subschool name
        $subschoolTitle = $school->id;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        // $student = StudentRegistration::join('users as u', 'u.id', 'student_registrations.user_id')->select('u.*')
        // ->where(['programme_id' => $prog_id, 'class_description_id' => $class_desc_id, 'session_term_id' => $ses_term_id]);;                      //  get students from input data sent from the Vue end and hold in variable
        // $student_count = $student->count();                   //  get the count/ number of students that registered for the subject and selected class
        // $row_number = ($student_count + 10) - 1;            //  calculate the max row number for the selected class to be uploaded
        $category = $request->category;                  //  get display name from input data sent from the vue end and hold in variable
        $original_subjects = json_decode($request->data, true);
        $ca_data = json_decode($request->caData, true);
        $ca_count = count($ca_data);
        $subjects = Subject::where('id', $original_subjects['subject_id'])->get()->toArray();

        $subject_count = count($subjects);

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $columnNumber = array(
            5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34,
            35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67
        );

        $ca_array = array(
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
        );

        $a = array_filter($ca_array, function ($el) use ($ca_count) {
            if ($ca_count == 1) {
                return $el == 'ca1';
            } elseif ($ca_count == 2) {
                return $el == 'ca1' || $el == 'ca2';
            }
            return $el;
        });
        $CAs = array_values($a);

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;

        $fileType = $sheet->getCell('XX1')->getValue();               // read and get the hidden file type from the excel file (i.e result)
        $fileSubschoolTitle = $sheet->getCell('XX2')->getValue();     // read and get the hidden subschool title from the excel file
        $fileSessTerm = $sheet->getCell('XX3')->getValue();          // read and get the hidden session-term ID from the excel file
        $fileProgramme = $sheet->getCell('XX4')->getValue();         // read and get the hidden programme ID from the excel file
        $fileClass = $sheet->getCell('XX5')->getValue();             // read and get the hidden class description ID from the excel file
        $fileCategory = $sheet->getCell('XX7')->getValue();          // read and get the hidden category from the excel file (i.e CA or Exam)

        if (
            $fileSubschoolTitle != '' && $fileSubschoolTitle == $subschoolTitle && $fileType == 'result' &&
            $fileSessTerm == $ses_term_id && $fileProgramme == $prog_id && $fileClass == $class_desc_id && $fileCategory == $category
        ) {
            $response = [];       //   Array to hold duplicate student name

            for ($row = 10; $row <= $highestRow; $row++) {
                $user_id = $sheet->getCellByColumnAndRow(675, $row)->getValue(); //  get applicant ID from hidden column YY;
                $cell_count = 0;
                for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
                    $course_reg = CourseRegistration::join('registrations as r', 'r.id', 'course_registrations.registration_id')
                        ->select('course_registrations.id')
                        ->where(['r.user_id' => $user_id, 'course_registrations.subject_id' => $subjects[$cell]['id'], 'course_registrations.session_term_id' => $ses_term_id])->first();
                    if ($course_reg) {
                        $result = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg->id])->first();
                        if (!$result) {
                            $status = [];
                            for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                                if ($score === null) {
                                    $status[] = 'empty';
                                } else {
                                    $status[] = 'filled';
                                }

                                if ($score) {
                                    if ($ca_count > 1) {
                                        if ($i < $ca_count) {
                                            $ca_data[$CAs[$i]]['entities']["entity1"]['score'] = $score;
                                        } else {
                                            $ca_data[$CAs[($i - $ca_count)]]['entities']["entity1"]['score'] = $score;
                                        }
                                    } else {
                                        $ca_data[$CAs[0]]['entities']["entity1"]['score'] = $score;
                                    }
                                }
                            }
                            $exam_score = $sheet->getCellByColumnAndRow($columnNumber[$ca_count], $row)->getValue();
                            $uploaded = Result::firstOrNew([
                                'user_id' => $user_id,
                                'session_term_id' => $ses_term_id,
                                'course_reg_id' => $course_reg->id
                            ]);
                            if (in_array('filled', $status, true)) {
                                $allCa = 0;
                                foreach ($ca_data as $key => $val) {
                                    $allCa += calculateAllCa($val);
                                }
                                $uploaded->ca = json_encode($ca_data);
                                $uploaded->exam_score = $exam_score;
                                $uploaded->ca_total = $allCa;
                                $uploaded->save();
                            }
                        } else {
                            $array = json_decode($result->ca, true);
                            $status = [];

                            for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                                if ($score === null) {
                                    array_push($status, 'empty');
                                } else {
                                    array_push($status, 'filled');
                                }

                                if ($score) {
                                    if ($ca_count > 1) {
                                        if ($i < $ca_count) {
                                            $ca_data[$CAs[$i]]['entities']["entity1"]['score'] = $score;
                                        } else {
                                            $ca_data[$CAs[($i - $ca_count)]]['entities']["entity1"]['score'] = $score;
                                        }
                                    } else {
                                        $ca_data[$CAs[0]]['entities']["entity1"]['score'] = $score;
                                    }
                                }
                            }
                            $exam_score = $sheet->getCellByColumnAndRow($columnNumber[$ca_count], $row)->getValue();
                            if (in_array('filled', $status, true)) {
                                $allCa = 0;
                                foreach ($array as $key => $val) {
                                    $allCa += calculateAllCa($val);
                                }
                                $result->ca = json_encode($array);
                                $result->ca_total = $allCa;
                                $result->exam_score = $exam_score;
                                $result->save();
                            }
                        }
                    }
                    $cell_count += $ca_count;
                }
            }

            activity()
                ->withProperties([
                    'Class' => $class_desc_name,
                    'Type' => "CA and Exam",
                    'Programme' => $prog_name
                ])
                ->log('Uploaded CA and Exam scores for ' . $class_desc_name . ' at ' . $subschoolname . ' for ' . $ses_term_name);
            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSubschoolTitle != $subschoolTitle) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $subschoolname . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'result') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Scores file. Download the appropriate file to upload Scores']);
            }
            if ($fileSessTerm != $ses_term_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $ses_term_name . '. Try uploading the correct file']);
            }
            if ($fileProgramme != $prog_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $prog_name . '. Try downloading the appropriate file for ' . $prog_name . ' or upload the correct file']);
            }
            if ($fileClass != $class_desc_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $class_desc_name . '. Try downloading the appropriate file for ' . $class_desc_name . ' or upload the correct file']);
            }
            if ($fileCategory != $category) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $category . '. Try downloading the appropriate file for ' . $category . ' or upload the correct file']);
            }
            return response()->json($file_error, 250);
        }
    }

    //  function to view scoresheet
    public function fetch_uploaded_scores(Request $request, $subject_teacher_id)
    {
        // $request->user()->teacher->school_id
        $sub_tch = SubjectTeacher::join('class_schools as cs', 'cs.id', 'subject_teachers.class_school_id')
            ->select('cs.school_id')
            ->where('subject_teachers.id', $subject_teacher_id)->first();
        //fetch subject teacher left join with result publishes
        $subject_teacher_details = DB::table('subject_teachers as ss')
            ->join('session_terms as st', 'st.id', '=', 'ss.session_term_id')
            ->join('terms as t', 't.id', '=', 'st.term_id')
            ->join('sessions as s', 's.id', '=', 'st.session_id')
            ->join('subjects as sub', 'sub.id', '=', 'ss.subject_id')
            ->join('class_schools as cs', 'cs.id', 'ss.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as prog', 'prog.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', '=', 'cp.classes_id')
            // ->leftJoin('results_publishes as rp', 'rp.class_programme_id', 'cp.id')
            ->leftJoin('results_publishes as rp', function ($ljoin) {
                return $ljoin->on('rp.class_programme_id', 'cp.id')
                    ->on('rp.school_id', 'cs.school_id')
                    ->on('rp.session_term_id', 'st.id');
            })
            ->select(
                'c.name as class_name',
                'cd.id as class_desc_id',
                'cd.name as arm_name',
                'sub.subject_name',
                't.term_name',
                'c.id as class_id',
                'cs.id as class_school_id',
                'sub.id as subject_id',
                's.session_name as sesname',
                'prog.name as programme_name',
                'prog.id as programme_id',
                'ss.teacher_submit',
                'st.id as ses_term_id',
                'rp.spa_publish',
                'ss.user_id as subject_teacher_id',
                'rp.head_of_school_publish',
                'rp.id as result_publish_id'
            )
            ->where(['ss.id' => $subject_teacher_id, 'cs.school_id' => $sub_tch->school_id])
            ->first();

        $results = DB::table('results as rs')
            ->join('users as u', 'u.id', '=', 'rs.user_id')
            ->join('course_registrations as cr', 'cr.id', '=', 'rs.course_reg_id')
            ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
            ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('subject_teachers as ss', function ($join) use ($subject_teacher_id) {
                $join->on('ss.subject_id', '=', 'cr.subject_id');
                $join->on('rs.session_term_id', '=', 'ss.session_term_id');
                $join->on('ss.class_school_id', '=', 'sr.class_school_id');
            })
            ->select(
                'rs.*',
                'u.userid',
                'u.fname',
                'u.lname',
                'u.mname',
                'u.phone',
                'u.image',
                'u.id as u_id',
                'ss.id as ssid',
                'ss.programme_id as prog_id',
                'sr.id as sr_reg_id',
            )
            ->where(['ss.id' => $subject_teacher_id, 'cs.school_id' => $sub_tch->school_id])
            ->get();


        return response()->json(['results' => $results, 'subject_teacher_details' => $subject_teacher_details]);
    }

    //  delete uploaded scores
    public function delete_uploaded_scores(Request $request)
    {
        $auth = DB::select('select * from users where id = ?', [Auth::id()]);
        $hashedPassword = $auth[0]->password;
        if (Hash::check($request->password, $hashedPassword)) {
            $ses_term_name = $request->sessName . ' - ' . $request->term_name;            //  get the session-term name from session and term
            $subschoolname = School::where('id', $request->schoolId)->first()->school_name;          //  get subschool name
            $class_desc_name = $request->input('class');
            $subject_name = $request->input('subject');
            $prog_name = $request->input('progName');
            $allocation_id = $request->input('id');

            DB::transaction(function () use ($request, $allocation_id) {
                if (count($request->input('result')) > 0) {
                    foreach ($request->input('result') as $key => $value) {
                        Result::where(['course_reg_id' => $value['course_reg_id'], 'session_term_id' => $value['session_term_id']])->delete();
                    }
                    SubjectTeacher::where('id', $allocation_id)->update([
                        'teacher_submit' => 'no'
                    ]);
                    $res_pub = ResultsPublish::join('class_programmes as cp', 'cp.id', 'results_publishes.class_programme_id')
                        ->join('class_descriptions as cd', 'cd.class_programme_id', 'results_publishes.class_programme_id')
                        ->where([
                            'cd.id' => $request->class_description_id, 'results_publishes.school_id' => $request->schoolId,
                            'results_publishes.session_term_id' => $request->session_term_id
                        ])->first();
                    if ($res_pub) {
                        $res_pub->update([
                            'spa_publish' => 'no',
                            'head_of_school_publish' => 'no'
                        ]);
                    }
                }
            });
            activity()
                ->withProperties([
                    'subject' => $subject_name,
                    'class' => $class_desc_name
                ])
                ->log('Purged uploaded ' . $subject_name . ' scores for ' . $class_desc_name . ' at ' . $subschoolname . ' for ' . $ses_term_name . ' session.');
        } else {
            return response()->json(['status' => false, 'message' => "Incorrect Password Supplied"], 500);
        }
    }

    //  get registered students
    public function get_registered_students(Request $request)
    {
        $class_desc_id = $request->classId;
        $type = $request->data;
        $prog_id = $request->progId;
        $subject_id = $request->subjectId;
        $active_session_term_id = $request->sessTerm;
        $school_id = $request->schoolId;

        $registered_students = DB::table('course_registrations as cr')
            ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
            ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('session_terms as st', 'st.id', 'cr.session_term_id')
            ->join('users as u', 'u.id', '=', 'sr.user_id')
            ->select('cr.id as course_reg_id', 'u.id', 'u.fname', 'u.lname', 'u.mname', 'u.userid', 'u.sex')
            ->where([
                'cr.subject_id' => $subject_id, 'cs.class_description_id' => $class_desc_id,
                'cr.session_term_id' => $active_session_term_id, 'cs.school_id' => $school_id
            ])
            ->orderBy('u.lname', 'ASC');

        if ($type == 'exam') {
            return $registered_students->whereNotIn('cr.id', DB::table('results as res')
                ->join('course_registrations as crg', 'crg.id', 'res.course_reg_id')
                ->join('registrations as reg', 'reg.id', 'crg.registration_id')
                ->where(['res.session_term_id' => $active_session_term_id, 'reg.school_id' => $school_id])
                ->pluck('res.course_reg_id')->toArray())
                ->orWhereIn('cr.id', DB::table('results as res')
                    ->join('course_registrations as cr', 'cr.id', 'res.course_reg_id')
                    ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
                    ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->where([
                        'res.session_term_id' => $active_session_term_id, 'exam_score' => null,
                        'cr.subject_id' => $subject_id, 'cs.class_description_id' => $class_desc_id,
                        'cs.school_id' => $school_id
                    ])
                    ->pluck('res.course_reg_id')->toArray())
                ->get();
        } else {
            //$query = Result::whereJsonContains('ca->ca1->entities->entity1->score', 12)->get();DB::table('results as res')
            $query =    Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
                ->join('registrations as sr', 'sr.id', '=', 'cr.registration_id')
                ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->where([
                    'results.session_term_id' => $active_session_term_id, 'cr.subject_id' => $subject_id,
                    'cs.class_description_id' => $class_desc_id, 'cs.school_id' => $school_id
                ])->get();

            $student_without_ca = [];
            foreach ($query as $key => $value) {
                $ca = json_decode($value->ca, true);
                $status = [];
                foreach ($ca[$type]['entities'] as $key => $ent) {
                    if (isset($ent['score'])) {
                        array_push($status, true);
                    } else {
                        array_push($status, false);
                    }
                }
                if (in_array(false, $status)) {
                    array_push($student_without_ca, $value->course_reg_id);
                }
            }
            return $registered_students->whereNotIn('cr.id', DB::table('results as res')
                ->join('course_registrations as crg', 'crg.id', 'res.course_reg_id')
                ->join('registrations as reg', 'reg.id', 'crg.registration_id')
                ->where(['res.session_term_id' => $active_session_term_id, 'reg.school_id' => $school_id])
                ->pluck('res.course_reg_id')->toArray())
                ->orWhereIn('cr.id', $student_without_ca)
                ->get();
        }
    }

    public function subject_teacher_reverse_submitted_scores(Request $request)
    {
        $allocation_id = $request->allocationId;

        DB::transaction(function () use ($allocation_id, $request) {
            $allocation = SubjectTeacher::where('id', $allocation_id)->first();
            $allocation->teacher_submit = 'no';
            $allocation->save();

            ResultsPublish::where('id', $request->subject_teacher_details['result_publish_id'])->update([
                'spa_publish' => 'no',
                'head_of_school_publish' => 'no'
            ]);
        });

        activity()
            ->withProperties([
                'Subject' => $request->subject_teacher_details['subject_name'],
                'Class' => $request->subject_teacher_details['class_name'] . ' ' . $request->subject_teacher_details['arm_name'],
            ])
            ->log('Reversed submitted ' . $request->subject_teacher_details['subject_name'] . ' scores for ' . $request->subject_teacher_details['class_name'] . ' ' . $request->subject_teacher_details['arm_name'] .
                ' for ' . $request->subject_teacher_details['sesname'] . ' ' . $request->subject_teacher_details['term_name']);

        return true;
    }

    public function subject_teacher_submit_scores(Request $request)
    {
        $allocation_id = $request->allocationId;
        $check_term = SessionTerm::where(['id' => $request->subject_teacher_details['ses_term_id']])->first();
        $class = Classes::where('id', $request->subject_teacher_details['class_id'])->first();
        //get the value of the current marks configuration
        $marks = ResultMarksConfiguration::where(['division_id' => $class->division_id, 'session_term_id' => $request->subject_teacher_details['ses_term_id']])->first();

        $filled = [];
        foreach ($request->results as $key => $value) {
            $score = Result::where('id', $value['id'])->first();
            if ($value['exam_score'] != NULL) {
                $filled[] = 'filled';
            } else {
                $filled[] = 'empty';
            }
        }
        if (!in_array('filled', $filled)) {
            return response()->json(['message' => 'Scores cannot be submitted. Exam score not uploaded yet'], 400);
        } else {
            //  get result of students that registered for subject in a class arm for subject positioning
            $class_desc_registered =  Registration::without(['school', 'subjects', 'user'])
                ->join('course_registrations as cr', 'cr.registration_id', 'registrations.id')
                ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->join('results as res', 'res.course_reg_id', 'cr.id')
                ->select('res.*', 'cr.id as id')
                ->where([
                    'registrations.session_term_id' => $request->subject_teacher_details['ses_term_id'],
                    'cr.subject_id' => $request->subject_teacher_details['subject_id'],
                    'cd.id' => $request->subject_teacher_details['class_desc_id'],
                    'cs.id' => $request->subject_teacher_details['class_school_id']
                ])->get();

            //  get result of students that registered for subject in a class for subject positioning
            $class_registered =  Registration::without(['school', 'subjects', 'user'])
                ->join('course_registrations as cr', 'cr.registration_id', 'registrations.id')
                ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->join('results as res', 'res.course_reg_id', 'cr.id')
                ->select('res.*', 'cr.id as id')
                ->where([
                    'registrations.session_term_id' => $request->subject_teacher_details['ses_term_id'],
                    'cr.subject_id' => $request->subject_teacher_details['subject_id'],
                    'c.id' => $request->subject_teacher_details['class_id'],
                    'cs.id' => $request->subject_teacher_details['class_school_id']
                ])->get();

            $class_desc_array = [];
            $class_array = [];
            $class_desc_third_array = [];
            $class_third_array = [];
            $all_term_score_array = [];
            $third_class_desc_pos = null;
            $third_class_pos = null;
            foreach ($class_desc_registered as $key => $value) {
                $class_desc_total = $value->ca_total + $value->exam_score;
                $class_desc_array[$value->user_id] =  $class_desc_total;
                if ($check_term->term_id == 3) {
                    $third_term_average = $this->fetch_third_term_total($value->user_id, $request->subject_teacher_details['subject_id'], $check_term, $marks);
                    $class_desc_third_array[$value->user_id] = $third_term_average['all_term_average'];
                    $all_term_score_array[$value->user_id] = $third_term_average;
                }
            }
            //  position in arm for all students
            $class_desc_pos = position_calculator($class_desc_array);

            foreach ($class_registered as $key => $value) {
                $class_total = $value->ca_total + $value->exam_score;
                $class_array[$value->user_id] =  $class_total;
                if ($check_term->term_id == 3) {
                    $third_term_average = $this->fetch_third_term_total($value->user_id, $request->subject_teacher_details['subject_id'], $check_term, $marks);
                    $class_third_array[$value->user_id] = $third_term_average['all_term_average'];
                }
            }

            //  position in class for all students
            $class_pos = position_calculator($class_array);

            if ($check_term->term_id == 3) {
                //  position in arm for all students in third term
                $third_class_desc_pos = position_calculator($class_desc_third_array);
                //  position in class for all students in third term
                $third_class_pos = position_calculator($class_third_array);
            }

            DB::transaction(function () use ($class_registered, $marks, $class_desc_registered, $allocation_id, $request, $class_desc_pos, $class_pos, $third_class_desc_pos, $third_class_pos, $all_term_score_array, $check_term) {
                $allocations = SubjectTeacher::join('programmes as prog', 'prog.id', 'subject_teachers.programme_id')
                    ->join('divisions as div', 'div.id', 'prog.division_id')
                    ->select('div.id as division_id', 'subject_teachers.*')
                    ->where('subject_teachers.id', $allocation_id)
                    ->first();

                $allocation = SubjectTeacher::where('id', $allocation_id)->first();
                $allocation->teacher_submit = 'yes';
                $allocation->save();

                ResultsPublish::where('id', $request->subject_teacher_details['result_publish_id'])->update([
                    'spa_publish' => 'no',
                    'head_of_school_publish' => 'no'
                ]);
                foreach ($request->results as $key => $value) {
                    $score = Result::where('id', $value['id'])->first();
                    $total = $score->ca_total + $score->exam_score;
                    $ca_breakdown_total = getNumberOfCa($score->ca, $request->subject_teacher_details['ses_term_id'], $allocations->division_id);
                    $score->update([
                        'overall_total' => $total,
                        'arm_pos' => $class_desc_pos[$value['user_id']],
                        'class_pos' => $class_pos[$value['user_id']],
                        'ca_breakdown_total' => json_encode($ca_breakdown_total)
                    ]);

                    if ($check_term->term_id == 3) {
                        $score->update([
                            'first_term_score' => $all_term_score_array[$value['u_id']]['first_term'],
                            'second_term_score' => $all_term_score_array[$value['u_id']]['second_term'],
                            'third_term_score' => $all_term_score_array[$value['u_id']]['third_term'],
                            'overall_third_term_total' => $all_term_score_array[$value['u_id']]['all_term_average'],
                            'third_term_arm_pos' => $third_class_desc_pos[$value['u_id']],
                            'third_term_class_pos' => $third_class_pos[$value['u_id']]
                        ]);
                    }
                }
                $arr = [];
                //  check if allocation subject belongs to a subject group
                $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $request->subject_teacher_details['programme_id'])->get();
                if (count($subject_group) > 0) {
                    foreach ($subject_group as $sub) {
                        $subject_ids = json_decode($sub->subject_id, true);
                        $n = count($subject_ids);
                        if (in_array($request->subject_teacher_details['subject_id'], $subject_ids)) {
                            $group_subj_class_desc_array = [];
                            $group_subj_class_array = [];
                            $group_ca = [];
                            $group_exam = [];
                            $class_desc_third_group_array = [];
                            $class_third_group_array = [];
                            $all_term_group_score_array = [];
                            $third_class_desc_group_pos = null;
                            $third_class_group_pos = null;
                            foreach ($class_desc_registered as $key => $value) {
                                $result = CourseRegistration::leftjoin('results as r', function ($join) {
                                    $join->on('r.course_reg_id', '=', 'course_registrations.id');
                                })
                                    ->join('registrations as sr', 'sr.id', 'course_registrations.registration_id')
                                    ->join('programme_subjects as ps', function ($join) {
                                        // $join->on('ps.programme_id', 'sr.programme_id');
                                        $join->on('ps.subject_id', 'course_registrations.subject_id');
                                    })
                                    ->join('subjects as s', 's.id', 'ps.subject_id')
                                    ->where('course_registrations.session_term_id', $request->subject_teacher_details['ses_term_id'])
                                    ->where('sr.class_school_id', $request->subject_teacher_details['class_school_id'])
                                    ->where('sr.user_id', $value->user_id)
                                    ->select('r.*', 's.subject_name', 's.id as subject_id', 'ps.unit', 'ps.pass_mark', 'sr.*', 'sr.id as sr_reg_id')
                                    ->whereIn('course_registrations.subject_id', $subject_ids)
                                    ->groupBy('s.id')
                                    ->distinct()
                                    ->get();


                                if (count($result) > 0) {
                                    $allCa = 0;
                                    $allExam = 0;
                                    $allTotal = 0;
                                    // dd($result);
                                    foreach ($result as $repz) {
                                        // $allCa += round($repz->ca_total);
                                        $allExam += $repz->exam_score;
                                        // $allTotal += round($repz->ca_total) + round($repz->exam_score);
                                    }
                                    $ca_breakdown_total = getGroupNumberOfCa($result, $request->subject_teacher_details['ses_term_id'], $n, $allocations->division_id, 'breakdown');
                                    // dd($ca_breakdown_total);

                                    $ca_tot = getGroupNumberOfCa($result,  $request->subject_teacher_details['ses_term_id'], $n, $allocations->division_id, 'ca_total');

                                    $group_ca[$value->user_id] = $ca_tot;
                                    // dd(round(($allExam / $n), 2));

                                    $group_exam[$value->user_id] = round(($allExam / $n));
                                    // dd($group_exam[$value->user_id]);
                                    $group_ca_brk_total[$value->user_id] = $ca_breakdown_total;
                                    $group_class_desc_total = $ca_tot + (round(($allExam / $n)));

                                    $group_subj_class_desc_array[$value->user_id] = $group_class_desc_total;

                                    if ($check_term->term_id == 3) {
                                        $third_term_group_average = $this->fetch_third_term_group_total($value->user_id, $check_term, $sub->id, $marks);
                                        $class_desc_third_group_array[$value->user_id] = $third_term_group_average['all_term_average'];
                                        $all_term_group_score_array[$value->user_id] = $third_term_group_average;
                                    }
                                }
                            }
                            foreach ($class_registered as $key => $value) {
                                $result = CourseRegistration::leftjoin('results as r', function ($join) {
                                    $join->on('r.course_reg_id', '=', 'course_registrations.id');
                                })
                                    ->join('registrations as sr', 'sr.id', 'course_registrations.registration_id')
                                    ->join('programme_subjects as ps', function ($join) {
                                        // $join->on('ps.programme_id', 'sr.programme_id');
                                        $join->on('ps.subject_id', 'course_registrations.subject_id');
                                    })
                                    ->Leftjoin('subjects as s', 's.id', 'ps.subject_id')
                                    ->where('course_registrations.session_term_id', $request->subject_teacher_details['ses_term_id'])
                                    ->where('sr.class_school_id', $request->subject_teacher_details['class_school_id'])
                                    ->where('sr.user_id', $value->user_id)
                                    ->select('r.*', 's.subject_name', 's.id as subject_id', 'ps.unit', 'ps.pass_mark', 'sr.*', 'sr.id as sr_reg_id')
                                    ->whereIn('course_registrations.subject_id', $subject_ids)
                                    // ->distinct()
                                    ->get();

                                if (count($result) > 0) {
                                    $allCa = 0;
                                    $allExam = 0;
                                    $allTotal = 0;
                                    foreach ($result as $repz) {
                                        $allCa += $repz->ca_total;
                                        $allExam += $repz->exam_score;
                                        $allTotal += round($repz->ca_total) + round($repz->exam_score);
                                    }
                                    $group_class_total = round($allTotal / $n);
                                    $group_subj_class_array[$value->user_id] =  $group_class_total;

                                    if ($check_term->term_id == 3) {
                                        $third_term_group_average = $this->fetch_third_term_group_total($value->user_id, $check_term, $sub->id, $marks);
                                        $class_third_group_array[$value->user_id] = $third_term_group_average['all_term_average'];
                                    }
                                }
                                // dd($result);
                            }



                            //  position in arm for all students for group subjects
                            $group_class_desc_pos = position_calculator($group_subj_class_desc_array);
                            //  position in class for all students for group subjects
                            $group_class_pos = position_calculator($group_subj_class_array);

                            //  position in arm for all students for group subjects for all term
                            $third_class_desc_group_pos = position_calculator($class_desc_third_group_array);
                            //  position in class for all students for group subjects for all term
                            $third_class_group_pos = position_calculator($class_third_group_array);
                            foreach ($request->results as $key => $value) {
                                $group_result = SubjectGroupResult::firstOrNew([
                                    'subject_group_id' => $sub->id,
                                    'reg_id' => $value['sr_reg_id']
                                ]);
                                $group_result->ca_total    = $group_ca[$value['u_id']];
                                // dd($group_result->ca_total);
                                $group_result->exam_score  = $group_exam[$value['u_id']];
                                $group_result->overall_total = $group_subj_class_desc_array[$value['u_id']];
                                $group_result->arm_pos = $group_class_desc_pos[$value['u_id']];
                                $group_result->class_pos = $group_class_pos[$value['u_id']];
                                $group_result->ca_breakdown_total = json_encode($group_ca_brk_total[$value['u_id']]);
                                if ($check_term->term_id == 3) {
                                    $group_result->first_term_score = $all_term_group_score_array[$value['u_id']]['first_term'];
                                    $group_result->second_term_score = $all_term_group_score_array[$value['u_id']]['second_term'];
                                    $group_result->third_term_score = $all_term_group_score_array[$value['u_id']]['third_term'];
                                    $group_result->overall_third_term_total = $all_term_group_score_array[$value['u_id']]['all_term_average'];
                                    $group_result->third_term_arm_pos = $third_class_desc_group_pos[$value['u_id']];
                                    $group_result->third_term_class_pos = $third_class_group_pos[$value['u_id']];
                                }
                                $group_result->save();
                            }
                        }
                    }
                }
            });

            activity()
                ->withProperties([
                    'Subject' => $request->subject_teacher_details['subject_name'],
                    'Class' => $request->subject_teacher_details['class_name'] . ' ' . $request->subject_teacher_details['arm_name'],
                ])
                ->log('Submitted ' . $request->subject_teacher_details['subject_name'] . ' scores for ' . $request->subject_teacher_details['class_name'] . ' ' . $request->subject_teacher_details['arm_name'] .
                    ' for ' . $request->subject_teacher_details['sesname'] . ' ' . $request->subject_teacher_details['term_name']);
        }
    }

    public function subject_teacher_submit_all_scores(Request $request)
    {
        // dd($request->all());
        foreach ($request->all() as $allocation) {
            if ($allocation['total_reg'] > 0 && count($allocation['result']) > 0) {
                $allocation_id = $allocation['id'];
                $filled = [];
                $check_term = SessionTerm::where(['id' => $allocation['session_term_id']])->first();
                $class = Classes::where('id', $allocation['class_id'])->first();
                //get the value of the current marks configuration
                $marks = ResultMarksConfiguration::where(['division_id' => $class->division_id, 'session_term_id' => $allocation['session_term_id']])->first();

                foreach ($allocation['result'] as $key => $value) {
                    $score = Result::where('id', $value['id'])->first();
                    if ($value['exam_score'] != NULL) {
                        $filled[] = 'filled';
                    } else {
                        $filled[] = 'empty';
                    }
                }
                if (!in_array('filled', $filled)) {
                    // return response()->json(['message' => 'Scores cannot be submitted. Exam score not uploaded yet'], 400);
                } else {
                    //  get result of students that registered for subject in a class arm for subject positioning
                    $class_desc_registered =  Registration::without(['school', 'subjects', 'user'])
                        ->join('course_registrations as cr', 'cr.registration_id', 'registrations.id')
                        ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                        ->join('classes as c', 'c.id', 'cp.classes_id')
                        ->join('results as res', 'res.course_reg_id', 'cr.id')
                        ->select('res.*', 'cr.id as id')
                        ->where([
                            'registrations.session_term_id' => $allocation['session_term_id'],
                            'cr.subject_id' => $allocation['subject_id'],
                            'cd.id' => $allocation['class_description_id'],
                            'cs.id' => $allocation['class_school_id']
                        ])->get();

                    //  get result of students that registered for subject in a class for subject positioning
                    $class_registered =  Registration::without(['school', 'subjects', 'user'])
                        ->join('course_registrations as cr', 'cr.registration_id', 'registrations.id')
                        ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                        ->join('classes as c', 'c.id', 'cp.classes_id')
                        ->join('results as res', 'res.course_reg_id', 'cr.id')
                        ->select('res.*', 'cr.id as id')
                        ->where([
                            'registrations.session_term_id' => $allocation['session_term_id'],
                            'cr.subject_id' => $allocation['subject_id'],
                            'c.id' => $allocation['class_id'],
                            'cs.id' => $allocation['class_school_id']
                        ])->get();

                    $class_desc_array = [];
                    $class_array = [];
                    $class_desc_third_array = [];
                    $class_third_array = [];
                    $all_term_score_array = [];
                    $third_class_desc_pos = null;
                    $third_class_pos = null;

                    foreach ($class_desc_registered as $key => $value) {
                        $class_desc_total = $value->ca_total + $value->exam_score;
                        $class_desc_array[$value->user_id] = $class_desc_total;
                        if ($check_term->term_id == 3) {
                            $third_term_average = $this->fetch_third_term_total($value->user_id, $allocation['subject_id'], $check_term, $marks);
                            $class_desc_third_array[$value->user_id] = $third_term_average['all_term_average'];
                            $all_term_score_array[$value->user_id] = $third_term_average;
                        }
                    }
                    $class_desc_pos = position_calculator($class_desc_array);

                    foreach ($class_registered as $key => $value) {
                        $class_total = $value->ca_total + $value->exam_score;
                        $class_array[$value->user_id] =  $class_total;
                        if ($check_term->term_id == 3) {
                            $third_term_average = $this->fetch_third_term_total($value->user_id, $allocation['subject_id'], $check_term, $marks);
                            $class_third_array[$value->user_id] = $third_term_average['all_term_average'];
                        }
                    }

                    //  position in arm for all students
                    $class_desc_pos = position_calculator($class_desc_array);

                    //  position in class for all students
                    $class_pos = position_calculator($class_array);

                    if ($check_term->term_id == 3) {
                        //  position in arm for all students in third term
                        $third_class_desc_pos = position_calculator($class_desc_third_array);
                        //  position in class for all students in third term
                        $third_class_pos = position_calculator($class_third_array);
                    }

                    $single_allocation = $allocation;
                    $school_id = request()->user()->teacher->school_id;
                    DB::transaction(function () use (
                        $allocation_id,
                        $single_allocation,
                        $class_desc_pos,
                        $class_pos,
                        $check_term,
                        $third_class_desc_pos,
                        $third_class_pos,
                        $all_term_score_array,
                        $marks,
                        $class_registered,
                        $class_desc_registered,
                        $request,
                        $school_id,
                    ) {
                        // dd($single_allocation);
                        $allocations = SubjectTeacher::join('programmes as prog', 'prog.id', 'subject_teachers.programme_id')
                            ->join('divisions as div', 'div.id', 'prog.division_id')
                            ->select('div.id as division_id', 'subject_teachers.*')
                            ->where('subject_teachers.id', $allocation_id)
                            ->first();

                        $allocation = SubjectTeacher::where('id', $allocation_id)->first();
                        $allocation->teacher_submit = 'yes';
                        $allocation->save();

                        ResultsPublish::where('id', $allocation['result_publish_id'])->update([
                            'spa_publish' => 'no',
                            'head_of_school_publish' => 'no'
                        ]);
                        foreach ($single_allocation['result'] as $key => $value) {
                            $score = Result::where('id', $value['id'])->first();
                            $total = $score->ca_total + $score->exam_score;
                            $score->update([
                                'overall_total' => $total,
                                'arm_pos' => $class_desc_pos[$value['user_id']],
                                'class_pos' => $class_pos[$value['user_id']]
                            ]);
                            if ($check_term->term_id == 3) {
                                $score->update([
                                    'first_term_score' => $all_term_score_array[$value['user_id']]['first_term'],
                                    'second_term_score' => $all_term_score_array[$value['user_id']]['second_term'],
                                    'third_term_score' => $all_term_score_array[$value['user_id']]['third_term'],
                                    'overall_third_term_total' => $all_term_score_array[$value['user_id']]['all_term_average'],
                                    'third_term_arm_pos' => $third_class_desc_pos[$value['user_id']],
                                    'third_term_class_pos' => $third_class_pos[$value['user_id']]
                                ]);
                            }
                        }
                        //  check if allocation subject belongs to a subject group
                        $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $single_allocation['prog_id'])->get();
                        if (count($subject_group) > 0) {
                            foreach ($subject_group as $sub) {
                                $subject_ids = json_decode($sub->subject_id, true);
                                $n = count($subject_ids);
                                if (in_array($single_allocation['subject_id'], $subject_ids)) {
                                    $group_subj_class_desc_array = [];
                                    $group_subj_class_array = [];
                                    $group_ca = [];
                                    $group_exam = [];
                                    $class_desc_third_group_array = [];
                                    $class_third_group_array = [];
                                    $all_term_group_score_array = [];
                                    $third_class_desc_group_pos = null;
                                    $third_class_group_pos = null;
                                    foreach ($class_desc_registered as $key => $value) {
                                        $result = CourseRegistration::leftjoin('results as r', function ($join) {
                                            $join->on('r.course_reg_id', '=', 'course_registrations.id');
                                        })
                                            ->join('registrations as sr', 'sr.id', 'course_registrations.registration_id')
                                            ->join('programme_subjects as ps', function ($join) {
                                                // $join->on('ps.programme_id', 'sr.programme_id');
                                                $join->on('ps.subject_id', 'course_registrations.subject_id');
                                            })
                                            ->join('subjects as s', 's.id', 'ps.subject_id')
                                            ->where('course_registrations.session_term_id', $single_allocation['session_term_id'])
                                            ->where('sr.class_school_id', $allocation["class_school_id"])
                                            ->where('sr.user_id', $value->user_id)
                                            ->select('r.*', 's.subject_name', 's.id as subject_id', 'ps.unit', 'ps.pass_mark', 'sr.*', 'sr.id as sr_reg_id')
                                            ->whereIn('course_registrations.subject_id', $subject_ids)
                                            ->get();


                                        if (count($result) > 0) {
                                            $allCa = 0;
                                            $allExam = 0;
                                            $allTotal = 0;
                                            foreach ($result as $repz) {
                                                // $allCa += round($repz->ca_total);
                                                $allExam += $repz->exam_score;
                                                // $allTotal += round($repz->ca_total) + round($repz->exam_score);
                                            }
                                            $ca_breakdown_total = getGroupNumberOfCa($result,  $single_allocation['session_term_id'], $n, $allocations->division_id, 'breakdown');
                                            $ca_tot = getGroupNumberOfCa($result,  $single_allocation['session_term_id'], $n, $allocations->division_id, 'ca_total');
                                            $group_ca[$value->user_id] = $ca_tot;
                                            $group_exam[$value->user_id] = round($allExam / $n);
                                            $group_ca_brk_total[$value->user_id] = $ca_breakdown_total;
                                            $group_class_desc_total = $ca_tot + (round($allExam / $n));
                                            $group_subj_class_desc_array[$value->user_id] = $group_class_desc_total;

                                            if ($check_term->term_id == 3) {
                                                $third_term_group_average = $this->fetch_third_term_group_total($value->user_id, $check_term, $sub->id, $marks);
                                                $class_desc_third_group_array[$value->user_id] = $third_term_group_average['all_term_average'];
                                                $all_term_group_score_array[$value->user_id] = $third_term_group_average;
                                            }
                                        }
                                    }

                                    foreach ($class_registered as $key => $value) {
                                        $result = CourseRegistration::leftjoin('results as r', function ($join) {
                                            $join->on('r.course_reg_id', '=', 'course_registrations.id');
                                        })
                                            ->join('registrations as sr', 'sr.id', 'course_registrations.registration_id')
                                            ->join('programme_subjects as ps', function ($join) {
                                                // $join->on('ps.programme_id', 'sr.programme_id');
                                                $join->on('ps.subject_id', 'course_registrations.subject_id');
                                            })
                                            ->join('subjects as s', 's.id', 'ps.subject_id')
                                            ->where('course_registrations.session_term_id', $single_allocation['session_term_id'])
                                            ->where('sr.class_school_id', $allocation["class_school_id"])
                                            ->where('sr.user_id', $value->user_id)
                                            ->select('r.*', 's.subject_name', 's.id as subject_id', 'ps.unit', 'ps.pass_mark', 'sr.*', 'sr.id as sr_reg_id')
                                            ->whereIn('course_registrations.subject_id', $subject_ids)
                                            ->get();
                                        if (count($result) > 0) {
                                            $allCa = 0;
                                            $allExam = 0;
                                            $allTotal = 0;
                                            foreach ($result as $repz) {
                                                $allCa += $repz->ca_total;
                                                $allExam += $repz->exam_score;
                                                $allTotal += round($repz->ca_total) + round($repz->exam_score);
                                            }
                                            $group_class_total = round($allTotal / $n);
                                            $group_subj_class_array[$value->user_id] =  $group_class_total;

                                            if ($check_term->term_id == 3) {
                                                $third_term_group_average = $this->fetch_third_term_group_total($value->user_id, $check_term, $sub->id, $marks);
                                                $class_third_group_array[$value->user_id] = $third_term_group_average['all_term_average'];
                                            }
                                        }
                                    }

                                    //  position in arm for all students for group subjects
                                    $group_class_desc_pos = position_calculator($group_subj_class_desc_array);
                                    //  position in class for all students for group subjects
                                    $group_class_pos = position_calculator($group_subj_class_array);
                                    //  position in arm for all students for group subjects for all term
                                    $third_class_desc_group_pos = position_calculator($class_desc_third_group_array);
                                    //  position in class for all students for group subjects for all term
                                    $third_class_group_pos = position_calculator($class_third_group_array);

                                    foreach ($single_allocation['result'] as $key => $value) {
                                        $group_result = SubjectGroupResult::firstOrNew([
                                            'subject_group_id' => $sub->id,
                                            'reg_id' => $value['reg_id']
                                        ]);
                                        $group_result->ca_total    = $group_ca[$value['user_id']];
                                        $group_result->exam_score  = $group_exam[$value['user_id']];
                                        $group_result->overall_total = $group_subj_class_desc_array[$value['user_id']];
                                        $group_result->arm_pos = $group_class_desc_pos[$value['user_id']];
                                        $group_result->class_pos = $group_class_pos[$value['user_id']];
                                        $group_result->ca_breakdown_total = json_encode($group_ca_brk_total[$value['user_id']]);
                                        if ($check_term->term_id == 3) {
                                            $group_result->first_term_score = $all_term_group_score_array[$value['user_id']]['first_term'];
                                            $group_result->second_term_score = $all_term_group_score_array[$value['user_id']]['second_term'];
                                            $group_result->third_term_score = $all_term_group_score_array[$value['user_id']]['third_term'];
                                            $group_result->overall_third_term_total = $all_term_group_score_array[$value['user_id']]['all_term_average'];
                                            $group_result->third_term_arm_pos = $third_class_desc_group_pos[$value['user_id']];
                                            $group_result->third_term_class_pos = $third_class_group_pos[$value['user_id']];
                                        }
                                        $group_result->save();
                                    }
                                }
                            }
                        }
                    });

                    activity()
                        ->withProperties([
                            'Subject' =>  $single_allocation['subject_name'],
                            'Class' =>  $single_allocation['class_name'] . ' ' .  $single_allocation['arm_name'],
                        ])
                        ->log('Submitted ' .  $single_allocation['subject_name'] . ' scores for ' .  $single_allocation['class_name'] . ' ' .  $single_allocation['arm_name'] .
                            ' for ' .  $single_allocation['sesname'] . ' ' .  $single_allocation['term_name']);
                }
            }
        }
    }

    public function edit_uploaded_scores(Request $request)
    {
        $old_result = Result::where('id', $request->result['id'])->first();
        $result = Result::where('id', $request->result['id'])->first();

        $old_ca = json_decode($result->ca, true);
        if ($request->category == 'ca') {
            $replace = array_replace($old_ca[$request->caType]['entities'], $request->caBreakDown);
            $old_ca[$request->caType]['entities'] = $replace;
            $allCa = 0;
            foreach ($old_ca as $key => $val) {
                $allCa += calculateAllCa($val);
            }
            $result->ca = json_encode($old_ca);
            $result->ca_total = $allCa;
            $result->overall_total = $allCa + $result->exam_score;
            $result->save();
        } else {
            $result->exam_score = $request->result['exam_score'];
            $result->overall_total = $result->ca_total + $request->result['exam_score'];
            $result->save();
        }

        $mailData = [
            'old_CA_data' => json_decode($result->ca, true),
            'new_CA_data' => json_decode($request->caBreakDown, true),
            'old_exam_score' => $old_result->exam_score,
            'new_exam_score' =>  $request->result['exam_score'],
            'old_total' => $old_result->overall_total,
            'new_total' => $result->overall_total
        ];
        $message = 'Edited ' . $request->category . ' scores for ' . $request->result['lname'] . ' ' . $request->result['fname'] . ' ' . 'result';
        activity()
            ->withProperties($mailData)
            ->log($message);

        $mailData['message'] = Auth::user()->lname . " " . Auth::user()->lname . " " . $message;
        $mailData['subject'] = "Result Edit Notification";
        $mailData['spa_mail'] = getCurrentSPA(Auth::user()->teacher->school_id);
        $mailData['hos_mail'] = getCurrentHeadOfSchool(Auth::user()->teacher->school_id);
        $mailData['zeo_mail'] = getSchoolZEO(Auth::user()->teacher->school_id);
        $mailData['edutams_mail'] = config('services.mail.result_mail');

        // get SPA of the school
        dispatch(new ResultEditJob($mailData));
        return response()->json(['status' => true, 'message' => 'Broadsheet unpublish successfully']);
    }

    public function fetch_third_term_total($user_id, $subject_id, $check_term, $marks)
    {
        $data = [];
        $session_id = $check_term->session_id;
        $first_term_sess_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 1])->first()->id;
        $second_term_sess_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 2])->first()->id;
        $third_term_sess_id = $check_term->id;

        $first_term_result = $this->fetch_student_score_per_term($user_id, $subject_id, $first_term_sess_id);
        $second_term_result = $this->fetch_student_score_per_term($user_id, $subject_id, $second_term_sess_id);
        $third_term_result = $this->fetch_student_score_per_term($user_id, $subject_id, $third_term_sess_id);
        if (($marks->term_percentage) == null) {
            $totalTermsRegisteredFor = CourseRegistration::join('session_terms as st', 'course_registrations.session_term_id', 'st.id')
                ->join('registrations as reg', 'course_registrations.registration_id', 'reg.id')
                ->where(['subject_id' => $subject_id, 'reg.user_id' => $user_id, 'st.session_id' => $session_id])->count();

            $totalTermsRegisteredFor = $totalTermsRegisteredFor ?  $totalTermsRegisteredFor : 1;
            $total_score = ($first_term_result ? round($first_term_result->overall_total) : 0) +
                ($second_term_result ? round($second_term_result->overall_total) : 0) +
                (round($third_term_result->ca_total) + round($third_term_result->exam_score));
            $allterm_average = round(($total_score / $totalTermsRegisteredFor), 2);
            $data['first_term'] = $first_term_result ? $first_term_result->overall_total : 0;
            $data['second_term'] = $second_term_result ? $second_term_result->overall_total : 0;
            $data['third_term'] = round($third_term_result->ca_total) + round($third_term_result->exam_score);
            $data['all_term_average'] = $allterm_average;
        } else {
            $config = json_decode($marks->term_percentage, true);    // convert term percentage object to array

            $first_term_percentage = $first_term_result ? (round($config['first_term'] / 100 * $first_term_result->overall_total)) : 0;
            $second_term_percentage = $second_term_result ? (round($config['second_term'] / 100 * $second_term_result->overall_total)) : 0;
            $third_term_percentage = 0;
            if (!$first_term_result && $second_term_result) {
                $third_term_percentage = (($config['first_term'] + $config['third_term']) / 100) * (round($third_term_result->ca_total) + round($third_term_result->exam_score));
            } else if ($first_term_result && !$second_term_result) {
                $third_term_percentage = (($config['second_term'] + $config['third_term']) / 100) * (round($third_term_result->ca_total) + $third_term_result->exam_score);
            } else if (!$first_term_result && !$second_term_result) {
                $third_term_percentage = (($config['first_term'] + $config['second_term'] + $config['third_term']) / 100) * (round($third_term_result->ca_total) + $third_term_result->exam_score);
            } else if ($first_term_result && $second_term_result) {
                $third_term_percentage = ($config['third_term'] / 100) * (round($third_term_result->ca_total) + $third_term_result->exam_score);
            }

            $data['first_term'] = round($first_term_percentage, 2);
            $data['second_term'] = round($second_term_percentage, 2);
            $data['third_term'] = round($third_term_percentage, 2);
            $data['all_term_average'] = round((round($first_term_percentage) + round($second_term_percentage) + round($third_term_percentage)), 2);
        }

        return $data;
    }

    public function fetch_student_score_per_term($user_id, $subject_id, $sess_term_id)
    {
        $result = Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
            ->where([
                'cr.subject_id' => $subject_id, 'results.user_id' => $user_id,
                'results.session_term_id' => $sess_term_id
            ])->first();
        return $result;
    }
    public function result_manual_uploads(Request $request)
    {
        $requestData = $request->all();
        $studentData = $request->input('student');

        $examScoresFilled = !empty($studentData['examScores']);
        $caScoresEmpty = true;

        foreach ($studentData['ca_details'] as $caType) {
            foreach ($caType['entities'] as $entity) {
                if (!empty($entity['score'])) {
                    $caScoresEmpty = false;
                    break;
                }
            }
            if (!$caScoresEmpty) {
                break;
            }
        }

        if ($examScoresFilled && $caScoresEmpty) {
            return response()->json(['message' => 'You can only save the Exam score if at least one of the CA scores is filled.'], 400);
        }

        $ca_break = new CaBreakdownController();
        $result = Result::firstOrNew([
            'user_id' => $studentData['id'],
            'session_term_id' => $requestData['sessTerm'],
            'course_reg_id' => $studentData['course_reg_id'],
        ]);

        if ($examScoresFilled) {
            $result->exam_score = $studentData['examScores'];
        }

        $allCa = 0;
        foreach ($studentData['ca_details'] as $key => $val) {
            $allCa += $ca_break->calculateAllCa($val);
        }

        $result->ca = json_encode($studentData['ca_details']);
        $result->ca_total = $allCa;

        $result->save();

        return response()->json(['message' => 'Results saved successfully', 'data' => $result]);
    }
}
