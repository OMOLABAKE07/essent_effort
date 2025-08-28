<?php

namespace App\Http\Controllers\Result;

use App\Models\User;
use Inertia\Inertia;
use NumberFormatter;
use App\Models\Result;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Appointment;
use App\Models\ClassSchool;
use App\Models\ResultGrade;
use App\Models\SessionTerm;
use App\Models\ClassTeacher;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\ResultPublish;
use App\Models\ResultsPublish;
use App\Models\ResultTemplate;
use App\Models\SubjectTeacher;
use App\Models\ResultAffective;
use function PHPSTORM_META\map;
use App\Models\ClassDescription;
use App\Models\ProgrammeSubject;
use App\Models\BroadsheetPublish;
use App\Models\ResultPsychomotor;
use App\Models\CourseRegistration;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Attendance\Attendance;
use Illuminate\Support\Facades\Auth;

use App\Models\ResultMarksConfiguration;
use App\Models\AttendanceAffectivePsychomotor;
use App\Models\Classes;
use App\Models\NewTransaction;
use App\Models\PaymentGateway;
use App\Models\PaymentSchedule;
use App\Models\Programme;
use App\Models\ResultPayment;
use App\Models\SubjectGroupResult;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;


class ReportSheetController extends Controller
{


    // public function all_class_student_payed(Request $request)
    // {
    //     $reg_query = Registration::without(['school', 'session_term', 'subjects', 'user'])
    //         ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
    //         ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
    //         ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
    //         ->join('classes as cls', 'cls.id', 'cp.classes_id')
    //         ->join('programmes as p', 'cp.programme_id', 'p.id')
    //         ->leftJoin('result_templates as rt', function ($ljoin) {
    //             return $ljoin->on('p.division_id', 'rt.division_id')
    //                 ->on('registrations.session_term_id', 'rt.session_term_id');
    //         })
    //         ->leftJoin('results_publishes as rp', function ($leftJoin) {
    //             return $leftJoin->on('rp.school_id', 'registrations.school_id')
    //                 ->on('rp.session_term_id', 'registrations.session_term_id')
    //                 ->on('rp.class_programme_id', 'cp.id');
    //         })
    //         ->select(
    //             'registrations.*',
    //             'rt.result_sample',
    //             'cd.name as arm_name',
    //             'cls.name as class_name',
    //             "rp.spa_publish",
    //             "head_of_school_publish"
    //         )
    //         ->where([
    //             'cd.id' => $request->class_description_id,
    //             'registrations.session_term_id' => $request->session_term_id
    //         ])
    //         ->where('registrations.school_id',  $request->school_id);

    //     return $reg_query->get();
    // }
    //  Render score sheet page for admin
    public function view_score_sheet($subject_teacher_id)
    {
        return Inertia::render('Result/Scoresheet/View/Index', ['subject_teacher_id' => $subject_teacher_id]);
    }

    public function view_teachers_profile_score_sheet($subject_teacher_id)
    {
        return Inertia::render('Auth/Profile/ScoreSheet/Index', ['subject_teacher_id' => $subject_teacher_id]);
    }

    public function student_list_paidfor(Request $request, $school_id, $batch_id)
    {
        $history = NewTransaction::join('teachers as t', 't.user_id', 'new_transactions.user_id')
            ->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('users', 'users.id', 'new_transactions.paid_for')
            ->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
            ->where(['t.school_id' => $school_id, 'batch_id' => $batch_id])
            ->whereIn('pn.code', ['res_pay_fee_student', 'res_pay_fee_spa'])
            ->select(
                'users.fname as fname',
                'users.lname as lname',
                'users.mname as mname',
                'users.image as image',
                'users.sex as sex',
                'users.userid as userid',
                'new_transactions.*',
                'new_transactions.amount_paid as amount',
                DB::raw('SUM(amount_paid) as calculated_amount'),
                'expected_amount',
                DB::raw('COUNT(paid_for) as no_of_student'),
                'pn.name'
            )
            ->groupBy('users.id')->get();
        // $history = Transaction::where('transactionable_id', $user_id)->get();

        return $history;
    }


    /*
    |=========================================
    | Start of Sule-Odu Update of Report sheet
    |=========================================
    */

    public function dossier(Request $request, $user_id = null)
    {
        $user_id = is_null($user_id) ? $request->user()->id : $user_id;
        return Inertia::render('Result/Dossier/Index', ['user_id' => $user_id]);
    }

    public function all_class_student_dossier($class_description_id, $school_id, $session_term_id)
    {
        return Inertia::render(
            'Result/Dossier/AllClassStudentDossier/Index',
            ['class_description_id' => $class_description_id, 'school_id' => $school_id, 'session_term_id' => $session_term_id]
        );
    }


    public function getStudentEntireRegistration($user_id)
    {
        $reg = Registration::without(['user', 'school', 'subjects'])
            ->join('class_schools as cs', 'registrations.class_school_id', 'cs.id')
            ->join('class_descriptions as cd', 'cs.class_description_id', 'cd.id')
            ->join('class_programmes as cp', 'cd.class_programme_id', 'cp.id')
            ->join('programmes as p', 'cp.programme_id', 'p.id')
            ->leftJoin('result_templates as rt', function ($ljoin) {
                return $ljoin->on('p.division_id', 'rt.division_id')
                    ->on('registrations.session_term_id', 'rt.session_term_id');
            })
            ->where('registrations.user_id', $user_id)
            ->select('registrations.id', 'registrations.session_term_id', 'rt.result_sample', 'rt.enable_ca_report')
            ->orderBy('registrations.id', 'asc')->get();
        return response()->json(['status' => true, 'data' => $reg]);
    }

    public function getAllClassStudentRegistration(Request $request)
    {
        $reg_query = Registration::without(['school', 'session_term', 'subjects', 'user'])
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as cls', 'cls.id', 'cp.classes_id')
            ->join('programmes as p', 'cp.programme_id', 'p.id')
            ->leftJoin('result_templates as rt', function ($ljoin) {
                return $ljoin->on('p.division_id', 'rt.division_id')
                    ->on('registrations.session_term_id', 'rt.session_term_id');
            })
            ->leftJoin('results_publishes as rp', function ($leftJoin) {
                return $leftJoin->on('rp.school_id', 'registrations.school_id')
                    ->on('rp.session_term_id', 'registrations.session_term_id')
                    ->on('rp.class_programme_id', 'cp.id');
            })
            ->join('new_transactions as nt', function ($join) {
                return $join->on('nt.paid_for', 'registrations.user_id')
                    ->where('nt.status', 'approved');
            })->join('payment_schedules as ps', function ($join) use ($request) {
                return $join->on('ps.id', 'nt.payment_schedule_id')
                    ->where('nt.status', 'approved')
                    ->where('ps.session_term_id', $request->session_term_id);
            })
            // ->join('result_payments as rep', function ($join) {
            //     return $join->on('rep.payment_schedule_id', 'ps.id');
            // })
            ->select(
                'registrations.*',
                'rt.result_sample',
                'cd.name as arm_name',
                'cls.name as class_name',
                "rp.spa_publish",
                "head_of_school_publish"
            )
            ->distinct()
            ->where([
                'cd.id' => $request->class_description_id,
                'registrations.session_term_id' => $request->session_term_id
            ])
            ->where('registrations.school_id',  $request->school_id);
        return $reg_query->get();
    }

    public function getStudentResultForJs($registration_id)
    {
        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
        $registration = Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->join('divisions as dv', 'dv.id', 'p.division_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.*', 'p.*', 'cd.*', 'registrations.*', 'p.id as programme_id', 'registrations.id as reg_id')
            ->where('registrations.id', $registration_id)->first();

        $grp_subj = $this->grouped_subject_data($registration);
        $subject_id_group_array = $grp_subj['sub_id_grp_array'];

        $registrations = Registration::with(['subjects' => function ($query) use ($subject_id_group_array) {
            $query->whereNotIn('subject_id', $subject_id_group_array);
        }])->withCount('subjects')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->leftJoin('results_publishes as rp', function ($leftJoin) {
                return $leftJoin->on('rp.school_id', 'registrations.school_id')
                    ->on('rp.session_term_id', 'registrations.session_term_id')
                    ->on('rp.class_programme_id', 'cp.id');
            })
            ->where('registrations.id', $registration_id)
            ->select(
                "registrations.*",
                "c.name as class_name",
                "cp.id as class_prog_id",
                "c.division_id",
                "cp.programme_id",
                "rp.spa_publish",
                "head_of_school_publish"
            )
            ->first();
        $registrations->overall_class_position = $registrations->overall_class_position ? $numberFormatter->format($registrations->overall_class_position) : '-';
        $registrations->all_term_overall_class_position = $registrations->all_term_overall_class_position ? $numberFormatter->format($registrations->all_term_overall_class_position) : '-';
        $registrations->percentage = $registrations->total_score ? round(($registrations->total_score / ($registrations->subjects_taken * 100) * 100)) : '-';
        $registrations->all_term_percentage = $registrations->all_term_total_score ? round(($registrations->all_term_total_score / ($registrations->subjects_taken * 100) * 100)) : '-';
        $registrations->group_subject = $grp_subj['sample_array'];
        /***************************************** TOTAL NUMBER OF DAYS EACH STUDENT IS PRESENT*********************************************/
        $morning_present = Attendance::where('registration_id', $registration_id)->whereJsonContains('content->morning->is_present', true)->count();
        $afternoon_present = Attendance::where('registration_id', $registration_id)->whereJsonContains('content->afternoon->is_present', true)->count();
        $days_present = $morning_present + $afternoon_present;
        /***************************************** TOTAL NUMBER OF DAYS EACH STUDENT IS PRESENT*********************************************/

        //Todo: Get School head stamp and class teacher stamp
        $class_teacher = ClassTeacher::with('user')
            ->where('class_school_id', $registrations->class_school_id)
            ->where('session_term_id', $registrations->session_term_id)
            ->first();

        $school_head = Appointment::with('user')
            ->where('session_term_id', $registrations->session_term_id)
            ->where('school_id', $registrations->school_id)
            ->where('position_id', 1)
            ->first();

        $marks_config = DB::table('result_marks_configurations as rm')
            ->join('divisions as d', 'rm.division_id', '=', 'd.id')
            ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
            ->where(['rm.session_term_id' => $registrations->session_term_id, 'prog.id' => $registrations->programme_id])->first();

        //queries to get affective & psychomtor domain avaerage for the student
        $domain = AttendanceAffectivePsychomotor::join('registrations as sr', 'sr.id', 'attendance_affective_psychomotor.registration_id')
            ->join('session_term_weeks as wt', 'wt.id', 'attendance_affective_psychomotor.session_term_week_id')
            // ->where(['wt.session_term_id' => $registrations->session_term_id, 'sr.user_id' => $registrations->user_id])
            ->where('sr.id', $registrations->id)
            ->select('attendance_affective_psychomotor.*')
            ->get();

        $affective = [];
        $psychomotor = [];
        $aff = [];
        $psyc = [];

        //queries to get the list of the affective and psychomtor domain set under result
        $affectives = ResultAffective::where('session_term_id', $registrations->session_term_id)->get();
        $psychomotors = ResultPsychomotor::where('session_term_id', $registrations->session_term_id)->get();

        //loop through the student's record to geth the affective_and_psychomtor doamin scores
        foreach ($domain as $dom) {

            $aff[] = json_decode($dom->affective, true);
            $psyc[] = json_decode($dom->psychomotor, true);
        }
        $testArr = [];


        foreach ($aff as $k => $value) {
            foreach ($value as $key => $val) {
                $testArr[$k][$val['name']] = $val['value'];
            }
        }
        $testArr2 = [];
        foreach ($psyc as $k => $value) {
            foreach ($value as $key => $val) {
                $testArr2[$k][$val['name']] = $val['value'];
            }
        }


        $affective = [];
        $psychomotor = [];

        $affective_result = [];
        $psychomotor_result = [];
        //loop through the list and assign the average score for each key to it

        $arr = [];
        foreach ($affectives as $aff) {
            $affective_result[$aff->name] = (array_sum(array_column($testArr, $aff->name)) > 0) ? round(array_sum(array_column($testArr, $aff->name)) / count($testArr)) : 0;
        }

        foreach ($psychomotors as $psy) {
            $psychomotor_result[$psy->name] = (array_sum(array_column($testArr2, $psy->name)) > 0) ?  round(array_sum(array_column($testArr2, $psy->name)) / count($testArr2)) : 0;
        }

        $data = [
            'affective' => $affective_result,
            'psychomotor' => $psychomotor_result
        ];

        return response()->json([
            'status' => true,
            'data' => $registrations,
            'mark_config' => $marks_config,
            'domain' => $data,
            'grouped_subject_result' => $grp_subj['sample_array'],
            'days_present' => $days_present,
            'class_teacher_signature' => !is_null($class_teacher->user) ? $class_teacher->user->signature : "",
            'school_head_signature' => (!is_null($school_head) &&  !is_null($school_head->user)) ? $school_head->user->signature : ""
        ]);
    }

    public function getStudentResultForSs($registration_id)
    {
        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
        $registration = Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->join('divisions as dv', 'dv.id', 'p.division_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.*', 'p.*', 'cd.*', 'registrations.*', 'p.id as programme_id', 'registrations.id as reg_id')
            ->where('registrations.id', $registration_id)->first();


        $grp_subj = $this->grouped_subject_data($registration);
        $subject_id_group_array = $grp_subj['sub_id_grp_array'];

        $registrations = Registration::with(['subjects' => function ($query) use ($subject_id_group_array) {
            $query->whereNotIn('subject_id', $subject_id_group_array);
        }])->withCount('subjects')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->leftJoin('results_publishes as rp', function ($leftJoin) {
                return $leftJoin->on('rp.school_id', 'registrations.school_id')
                    ->on('rp.session_term_id', 'registrations.session_term_id')
                    ->on('rp.class_programme_id', 'cp.id');
            })
            ->where('registrations.id', $registration_id)
            ->select(
                "registrations.*",
                "c.name as class_name",
                "c.division_id",
                "cp.id as class_prog_id",
                "cp.programme_id",
                "rp.spa_publish",
                "head_of_school_publish"
            )
            ->first();


        $registrations->overall_class_position = $registrations->overall_class_position ? $numberFormatter->format($registrations->overall_class_position) : '-';
        $registrations->all_term_overall_class_position = $registrations->all_term_overall_class_position ? $numberFormatter->format($registrations->all_term_overall_class_position) : '-';
        $registrations->percentage = $registrations->total_score ? round(($registrations->total_score / ($registrations->subjects_taken * 100) * 100)) : '-';
        $registrations->all_term_percentage = $registrations->all_term_total_score ? round(($registrations->all_term_total_score / ($registrations->subjects_taken * 100) * 100)) : '-';
        $registrations->group_subject = $grp_subj['sample_array'];
        /***************************************** TOTAL NUMBER OF DAYS EACH STUDENT IS PRESENT*********************************************/
        // $morning_present = Attendance::where('registration_id', $registration_id)->whereJsonContains('content->morning->is_present', true)->count();
        // $afternoon_present = Attendance::where('registration_id', $registration_id)->whereJsonContains('content->afternoon->is_present', true)->count();
        // $days_present = $morning_present + $afternoon_present;
        $days_present = Registration::where('id', $registration_id)->first()->total_attendance ?? 0;
        /***************************************** TOTAL NUMBER OF DAYS EACH STUDENT IS PRESENT*********************************************/

        //Todo: Get School head stamp and class teacher stamp
        $class_teacher = ClassTeacher::with('user')
            ->where('class_school_id', $registrations->class_school_id)
            ->where('session_term_id', $registrations->session_term_id)
            ->first();

        $school_head = Appointment::with('user')
            ->where('session_term_id', $registrations->session_term_id)
            ->where('school_id', $registrations->school_id)
            ->where('position_id', 1)
            ->first();



        $marks_config = DB::table('result_marks_configurations as rm')
            ->join('divisions as d', 'rm.division_id', '=', 'd.id')
            ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
            ->where(['rm.session_term_id' => $registrations->session_term_id, 'prog.id' => $registrations->programme_id])->first();

        //queries to get affective & psychomtor domain avaerage for the student
        $domain = AttendanceAffectivePsychomotor::join('registrations as sr', 'sr.id', 'attendance_affective_psychomotor.registration_id')
            ->join('session_term_weeks as wt', 'wt.id', 'attendance_affective_psychomotor.session_term_week_id')
            // ->where(['wt.session_term_id' => $registrations->session_term_id, 'sr.user_id' => $registrations->user_id])
            ->where('sr.id', $registrations->id)
            ->select('attendance_affective_psychomotor.*')
            ->get();

        $affective = [];
        $psychomotor = [];
        $aff = [];
        $psyc = [];

        //queries to get the list of the affective and psychomtor domain set under result
        $affectives = ResultAffective::where('session_term_id', $registrations->session_term_id)->get();
        $psychomotors = ResultPsychomotor::where('session_term_id', $registrations->session_term_id)->get();

        //loop through the student's record to geth the affective_and_psychomtor doamin scores
        foreach ($domain as $dom) {

            $aff[] = json_decode($dom->affective, true);
            $psyc[] = json_decode($dom->psychomotor, true);
        }
        $testArr = [];


        foreach ($aff as $k => $value) {
            foreach ($value as $key => $val) {
                $testArr[$k][$val['name']] = $val['value'];
            }
        }
        $testArr2 = [];
        foreach ($psyc as $k => $value) {
            foreach ($value as $key => $val) {
                $testArr2[$k][$val['name']] = $val['value'];
            }
        }


        $affective = [];
        $psychomotor = [];

        $affective_result = [];
        $psychomotor_result = [];
        //loop through the list and assign the average score for each key to it

        $arr = [];
        foreach ($affectives as $aff) {
            $affective_result[$aff->name] = (array_sum(array_column($testArr, $aff->name)) > 0) ? round(array_sum(array_column($testArr, $aff->name)) / count($testArr)) : 0;
        }

        foreach ($psychomotors as $psy) {
            $psychomotor_result[$psy->name] = (array_sum(array_column($testArr2, $psy->name)) > 0) ?  round(array_sum(array_column($testArr2, $psy->name)) / count($testArr2)) : 0;
        }

        $data = [
            'affective' => $affective_result,
            'psychomotor' => $psychomotor_result
        ];
        $result_data = $registrations->toArray();

        $subject_group['General'] = [];
        $subject_group['Business'] = [];
        $subject_group['Technology'] = [];
        $subject_group['Humanities'] = [];
        $subject_group['Science'] = [];
        $subject_group['Elective'] = [];

        $subject_group_array['General'] = [];
        $subject_group_array['Business'] = [];
        $subject_group_array['Technology'] = [];
        $subject_group_array['Humanities'] = [];
        $subject_group_array['Science'] = [];
        $subject_group_array['Elective'] = [];

        // $result = array_map(function ($item1, $item2) {
        //     return [$item1, $item2];
        //     // if ($item1['subject']['category'] == 'General') {
        //     //     $subject_group['General'][] = $item1;
        //     //     // continue;
        //     // }
        //     // if ($item1['subject']['category'] == 'Business') {
        //     //     $subject_group['Business'][] = $item1;
        //     //     // continue;
        //     // }
        //     // if ($item1['subject']['category'] == 'Technology') {
        //     //     $subject_group['Technology'][] = $item1;
        //     //     // continue;
        //     // }
        //     // if ($item1['subject']['category'] == 'Humanities') {
        //     //     $subject_group['Humanities'][] = $item1;
        //     //     // continue;
        //     // }
        //     // if ($item1['subject']['category'] == 'Science') {
        //     //     $subject_group['Science'][] = $item1;
        //     //     // continue;
        //     // }
        //     // if ($item1['subject']['category'] == 'Elective') {
        //     //     $subject_group['Elective'][] = $item1;
        //     //     // continue;
        //     // }
        //     // dd($item2['subject_category']);
        //     //             if ($item2['subject_category'] == 'General') {
        //     //                 $subject_group_array['General'][] = $item2;
        //     //                 // continue;
        //     //             }
        //     // if ($item2['subject_category'] == 'Business') {
        //     //     $subject_group_array['Business'][] = $item2;
        //     //     // continue;
        //     // }
        //     // if ($item2['subject_category'] == 'Technology') {
        //     //     $subject_group_array['Technology'][] = $item2;
        //     //     // continue;
        //     // }
        //     // if ($item2['subject_category'] == 'Humanities') {
        //     //     $subject_group_array['Humanities'][] = $item2;
        //     //     // continue;
        //     // }
        //     // if ($item2['subject_category'] == 'Science') {
        //     //     $subject_group_array['Science'][] = $item2;
        //     //     // continue;
        //     // }
        //     // if ($item2['subject_category'] == 'Elective') {
        //     //     $subject_group_array['Elective'][] = $item2;
        //     //     // continue;
        //     // }
        // }, $result_data['subjects'], $grp_subj['sample_array']);
        // dd($result);

        foreach ($result_data['subjects'] as $k => $res) {

            if ($res['subject']['category'] == 'General') {
                $subject_group['General'][] = $res;
                continue;
            }
            if ($res['subject']['category'] == 'Business') {
                $subject_group['Business'][] = $res;
                continue;
            }
            if ($res['subject']['category'] == 'Technology') {
                $subject_group['Technology'][] = $res;
                continue;
            }
            if ($res['subject']['category'] == 'Humanities') {
                $subject_group['Humanities'][] = $res;
                continue;
            }
            if ($res['subject']['category'] == 'Science') {
                $subject_group['Science'][] = $res;
                continue;
            }
            if ($res['subject']['category'] == 'Elective') {
                $subject_group['Elective'][] = $res;
                continue;
            }
        }
        foreach ($grp_subj['sample_array'] as $res) {
            if ($res['subject_category'] == 'General') {
                $subject_group_array['General'][] = $res;
                continue;
            }
            if ($res['subject_category'] == 'Business') {
                $subject_group_array['Business'][] = $res;
                continue;
            }
            if ($res['subject_category'] == 'Technology') {
                $subject_group_array['Technology'][] = $res;
                continue;
            }
            if ($res['subject_category'] == 'Humanities') {
                $subject_group_array['Humanities'][] = $res;
                continue;
            }
            if ($res['subject_category'] == 'Science') {
                $subject_group_array['Science'][] = $res;
                continue;
            }
            if ($res['subject_category'] == 'Elective') {
                $subject_group_array['Elective'][] = $res;
                continue;
            }
        }

        $result_data['final_result'] = $subject_group;
        $result_data['final_group_result'] = $subject_group_array;

        return response()->json([
            'status' => true,
            'data' => $result_data,
            'mark_config' => $marks_config,
            'domain' => $data,
            'days_present' => $days_present,
            'grouped_subject_result' => $grp_subj['sample_array'],
            'class_teacher_signature' => (!is_null($class_teacher) && !is_null($class_teacher->user)) ? $class_teacher->user->signature : "",
            'school_head_signature' => (!is_null($school_head) &&  !is_null($school_head->user)) ? $school_head->user->signature : ""
        ]);
    }
    public function grouped_subject_data($registration)
    {
        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
        //  check if allocation subject belongs to a subject group
        $sample_array = [];
        $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $registration->programme_id)->get();
        $division_id = Programme::where('id', $registration->programme_id)->first()->division_id;

        $check_term = SessionTerm::where(['id' => $registration->session_term_id])->first();

        $student_class = Registration::without(['user', 'school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->where(['registrations.user_id' => $registration->user_id, 'registrations.session_term_id' =>  $check_term->id])->first();

        $class_desc = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->where('class_schools.id', $student_class->class_school_id)
            ->first();

        $subject_id_group_array = [];
        if (count($subject_group) > 0) {
            foreach ($subject_group as $sub) {
                $subject_ids = json_decode($sub->subject_id, true);
                $n = count($subject_ids);
                foreach ($subject_ids as $key) {
                    array_push($subject_id_group_array, $key);
                }
                $subject_group_result = SubjectGroupResult::where([
                    'reg_id' => $registration->id,
                    'subject_group_id' => $sub->id
                ])->first();

                $grouped_subj = CourseRegistration::without('subject')->leftjoin('results as r', 'r.course_reg_id', '=', 'course_registrations.id')
                    ->join('registrations as sr', 'sr.id', 'course_registrations.registration_id')
                    ->join('school_programme_subjects as ps', function ($join) {
                        $join->on('ps.subject_id', 'course_registrations.subject_id');
                    })
                    ->join('subjects as s', 's.id', 'ps.subject_id')
                    ->select('r.*', 's.subject_name', 's.id as subject_id', 'ps.unit', 'ps.pass_mark', 's.category as subject_category')
                    ->where('course_registrations.registration_id', $registration->id)
                    ->whereIn('s.id', $subject_ids)
                    ->get();

                if ($check_term->term_id == 3) {
                    $subject_group_result->highest = $this->getGroupScore('highest', 'arm', $sub->id, $registration, $check_term);
                    $subject_group_result->lowest = $this->getGroupScore('lowest', 'arm', $sub->id, $registration, $check_term);
                    $subject_group_result->highestInDiv = $this->getGroupScore('highest', 'class', $sub->id, $registration, $check_term);
                    $subject_group_result->lowestInDiv = $this->getGroupScore('lowest', 'class', $sub->id, $registration, $check_term);
                    $subject_group_result->classAverage = round($this->getGroupScore('class_average', 'arm', $sub->id, $registration, $check_term));
                    $subject_group_result->classAverageInDiv = round($this->getGroupScore('class_average', 'class', $sub->id, $registration, $check_term));
                    $subject_group_result->grade = $subject_group_result->overall_third_term_total ? getGrade(round($subject_group_result->overall_third_term_total, 2), $division_id, $registration->session_term_id, 'grade') : '-';
                    $subject_group_result->remark = $subject_group_result->overall_third_term_total ? getGrade(round($subject_group_result->overall_third_term_total, 2), $division_id, $registration->session_term_id, 'remark') : '-';
                    $subject_group_result->color = $subject_group_result->overall_third_term_total < $sub->pass_mark ? true : false;
                } else {
                    $subject_group_result->highest = $this->getGroupScore('highest', 'arm', $sub->id, $registration, $check_term);
                    $subject_group_result->lowest = $this->getGroupScore('lowest', 'arm', $sub->id, $registration, $check_term);
                    $subject_group_result->highestInDiv = $this->getGroupScore('highest', 'class', $sub->id, $registration, $check_term);
                    $subject_group_result->lowestInDiv = $this->getGroupScore('lowest', 'class', $sub->id, $registration, $check_term);
                    $subject_group_result->classAverage = round($this->getGroupScore('class_average', 'arm', $sub->id, $registration, $check_term));
                    $subject_group_result->classAverageInDiv = round($this->getGroupScore('class_average', 'class', $sub->id, $registration, $check_term));
                    $subject_group_result->grade = $subject_group_result->overall_total ? getGrade(round($subject_group_result->overall_total, 2), $division_id, $registration->session_term_id, 'grade') : '-';
                    $subject_group_result->remark = $subject_group_result->overall_total ? getGrade(round($subject_group_result->overall_total, 2), $division_id, $registration->session_term_id, 'remark') : '-';
                    $subject_group_result->color = $subject_group_result->overall_total < $sub->pass_mark ? true : false;
                }

                $subject_group_result->class_pos = $subject_group_result->class_pos ? $numberFormatter->format($subject_group_result->class_pos) : '-';
                $subject_group_result->arm_pos = $subject_group_result->arm_pos ? $numberFormatter->format($subject_group_result->arm_pos) : '-';
                $subject_group_result->third_term_class_pos = $subject_group_result->third_term_class_pos ? $numberFormatter->format($subject_group_result->third_term_class_pos) : '-';
                $subject_group_result->third_term_arm_pos = $subject_group_result->third_term_arm_pos ? $numberFormatter->format($subject_group_result->third_term_arm_pos) : '-';
                $subject_group_result->ca = json_decode($subject_group_result->ca_breakdown_total, true);
                $subject_group_result->ca_total = round($subject_group_result->ca_total);
                $subject_group_result->subject_name = $sub->name;
                $subject_group_result->subject_category = $grouped_subj[0]->subject_category;
                array_push($sample_array, $subject_group_result);
            }
        }
        $data = ['sample_array' => $sample_array, 'sub_id_grp_array' => $subject_id_group_array];
        return $data;
    }


    //func to get next class a student is promoted to
    public function next_class(Request $request)
    {
        $currentclass = Classes::where(['division_id' => $request->div_id, 'name' => $request->classname])->first();

        if ($currentclass) {
            $nextclassorder = $currentclass->id + 1;

            $nextclass = DB::table('classes as c')
                ->where([['id', '>', $currentclass->id], 'status' => 'active'])
                ->orderBy('id', 'ASC')
                ->first();

            if ($nextclass) {
                $classname = $nextclass->name;

                return $classname;
            } else {
                $classname = 'graduated';
                return $classname;
            }
        }
    }

    /*
    |=========================================
    | END of Sule-Odu Update
    |=========================================
    */

    //  function to get registered students
    public function view_registered_students(Request $request)
    {
        // // dd($request->filters['session_term_id']);
        // $payment_schedule = ResultPayment::with('payment_schedule')
        //     ->whereHas('payment_schedule.payment_name', function ($q) {
        //         $q->where('code', 'res_pay_fee_spa');
        //     })
        //     ->where('result_payments.session_term_id', $request->filters['session_term_id'])->first();
        // // dd($request->all());

        $paymentCode = null;
        if ($request->filters['user_type_id'] === 3) {
            $paymentCode = 'res_pay_fee_spa';
        } elseif ($request->filters['user_type_id'] === 4) {
            $paymentCode = 'res_pay_fee_student';
        }

        $payment_schedule = null;
        if ($paymentCode) {
            $payment_schedule = PaymentSchedule::join('payment_names as pn', 'pn.id', 'payment_schedules.payment_name_id')
                ->where('session_term_id', $request->filters['session_term_id'])
                ->where('pn.code', $paymentCode)
                ->select('payment_schedules.*')
                ->first();
        }

        $payment_schedule_ids = PaymentSchedule::join('payment_names as pn', 'pn.id', 'payment_schedules.payment_name_id')
            ->where('session_term_id', $request->filters['session_term_id'])
            ->whereIn('pn.code', ['res_pay_fee_spa', 'res_pay_fee_student'])
            ->pluck('payment_schedules.id');

        // dd($payment_schedule_ids);

        $data = Registration::without(['subjects', 'session_term'])->join('schools as s', 's.id', 'registrations.school_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->leftJoin('new_transactions as nt', function ($query) use ($payment_schedule_ids) {
                $query->on('registrations.user_id', 'nt.paid_for');
                $query->where('nt.status', 'approved')
                    ->whereIn('nt.payment_schedule_id', $payment_schedule_ids);
            })
            ->leftJoin('payment_schedules as ps', function ($query) {
                $query->on('nt.payment_schedule_id', 'ps.id')
                    ->where('nt.status', 'approved');
            })

            ->leftJoin('result_payments as rp', function ($query) {
                $query->on('rp.payment_schedule_id', 'nt.payment_schedule_id')
                    ->on('rp.session_term_id', 'registrations.session_term_id');
            })

            ->select(
                'registrations.user_id',
                'registrations.school_id',
                'registrations.session_term_id',
                'registrations.id as reg_id',
                'c.name as class_name',
                'cd.name as class_desc_name',
                'sl.lganame',
                DB::raw("IF(nt.status = 'approved', true, false) as is_paid"),
                'ps.amount as amount'
            )->distinct();

        // return $data;

        $totalPaidCount = NewTransaction::join('payment_schedules as ps', 'new_transactions.payment_schedule_id', 'ps.id')
            // ->join('result_payments as rp', 'new_transactions.payment_schedule_id', 'rp.payment_schedule_id')
            ->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
            ->select('new_transactions.paid_for', 'pn.*')
            ->where('new_transactions.status', '=', 'approved')
            ->where('pn.code', '=', 'res_pay_fee_spa')
            ->where('ps.session_term_id', $request->input('filters.session_term_id'))
            ->count();


        $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
            ->where('tch.user_id', Auth::user()->id)
            ->first();

        if ($user != null && $user->type == 'teaching' && $user->is_school_admin == 'no' && !isCurrentHeadOfSchool()) {
            $data->join('class_teachers as class_tch', 'class_tch.class_school_id', 'cs.id')
                ->where(['class_tch.user_id' => $user->user_id]);
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.school_id'))) {
                $data->where('registrations.school_id', $request->input('filters.school_id'));
            }

            if (!is_null($request->input('filters.class_description_id'))) {
                $data->where('cs.class_description_id', $request->input('filters.class_description_id'));
            }

            if (!is_null($request->input('filters.session_term_id'))) {
                $data->where('registrations.session_term_id', $request->input('filters.session_term_id'));
            }


            if (!is_null($request->input('filters.search'))) {
                $search = $request->input('filters.search');
                $data->whereHas('user', function ($query) use ($search) {
                    $query->where('fname', 'LIKE', '%' . $search . '%');
                    $query->orWhere('mname', 'LIKE', '%' . $search . '%');
                    $query->orWhere('lname', 'LIKE', '%' . $search . '%');
                    $query->orWhere('email', 'LIKE', '%' . $search . '%');
                    $query->orWhere('userid', 'LIKE', '%' . $search . '%');
                    $query->orWhere('phone', 'LIKE', '%' . $search . '%');
                });
            }
        }
        // $payment = ResultPayment::with('payment_schedule')->where('session_term_id', $request->input('filters.session_term_id'))->first();
        $student_count = $data->count();
        return response()->json(['status' => true, 'data' => $data->paginate(100), 'payment' => $payment_schedule, 'student_count' =>   $student_count, 'totalPaidCount' => $totalPaidCount]);
    }
    public function myPaymentHistory(Request $request, $user_id, $session_term_id)
    {
        // $session_id = $request->applicant['admission']['session']['id'];


        $my_transaction_count = NewTransaction::join('payment_schedules', 'payment_schedules.id', 'new_transactions.payment_schedule_id')
            ->join('admissions', 'admissions.session_id', 'payment_schedules.session_id')
            // ->join('result_payments as rp', 'new_transactions.payment_schedule_id', 'rp.payment_schedule_id')
            ->join('payment_names as pn', 'pn.id', 'payment_schedules.payment_name_id')
            ->where([
                'paid_for' => $user_id,
                'payment_schedules.session_term_id' =>  $session_term_id,
            ])
            ->whereIn('pn.code', ['res_pay_fee_student', 'res_pay_fee_spa']);
        // Filter by status
        if ($request->has('filters') && isset($request->filters['status'])) {
            $my_transaction_count->where('new_transactions.status', $request->filters['status']);
        }

        // Filter by search
        if ($request->has('filters') && isset($request->filters['search'])) {
            $searchData = $request->filters['search'];
            $my_transaction_count->where(function ($query) use ($searchData) {
                $query->where('pn.name', 'LIKE', "%$searchData%")
                    ->orWhere('new_transactions.batch_id', 'LIKE', "%$searchData%");
            });
        }

        // Filter by date range
        if ($request->has('filters') && (isset($request->filters['from']) || isset($request->filters['to']))) {
            $to = $request->filters['to'] ?? null;
            $from = $request->filters['from'] ?? null;

            $my_transaction_count->where(function ($query) use ($to, $from) {
                if ($from) {
                    $query->where('new_transactions.transaction_date', '>=', $from);
                }
                if ($to) {
                    $query->where('new_transactions.transaction_date', '<=', $to);
                }
            });
        }
        $my_transaction_count = $my_transaction_count->distinct()
            ->select('new_transactions.*')
            ->get();

        return response()->json(['status' => true, 'data' => $my_transaction_count]);
    }

    public function allListPaymentHistory(Request $request, $session_term_id)
    {
        try {


            $school_id = request()->user()->teacher->school_id;

            $history = NewTransaction::join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
                // ->join('result_payments as rp', 'new_transactions.payment_schedule_id', 'rp.payment_schedule_id')
                ->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
                ->leftJoin('students as std', 'std.user_id', 'new_transactions.paid_for')
                ->where([
                    'ps.session_term_id' => $session_term_id,
                    'pn.code' => 'res_pay_fee_spa',
                    'std.school_id' => $school_id
                ]);
            // Filter by status
            if ($request->has('filters') && isset($request->filters['status'])) {
                $history->where('new_transactions.status', $request->filters['status']);
            }

            // Filter by search
            if ($request->has('filters') && isset($request->filters['search'])) {
                $searchData = $request->filters['search'];
                $history->where(function ($query) use ($searchData) {
                    $query->where('pn.name', 'LIKE', "%$searchData%")
                        ->orWhere('new_transactions.batch_id', 'LIKE', "%$searchData%");
                });
            }

            // Filter by date range
            if ($request->has('filters') && (isset($request->filters['from']) || isset($request->filters['to']))) {
                $to = $request->filters['to'] ?? null;
                $from = $request->filters['from'] ?? null;

                $history->where(function ($query) use ($to, $from) {
                    if ($from) {
                        $query->where('new_transactions.transaction_date', '>=', $from);
                    }
                    if ($to) {
                        $query->where('new_transactions.transaction_date', '<=', $to);
                    }
                });
            }
            $history = $history->select(
                'new_transactions.*',
                'new_transactions.amount_paid as amount',
                DB::raw('SUM(new_transactions.amount_paid) as calculated_amount'),
                'new_transactions.expected_amount',
                DB::raw('COUNT(new_transactions.paid_for) as no_of_student')
            )
                ->groupBy(
                    // 'new_transactions.id',
                    // 'new_transactions.amount_paid',
                    // 'new_transactions.expected_amount',
                    'new_transactions.batch_id'
                )
                ->get();
            return response()->json(['status' => true, 'data' => $history]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
    //  fetch students for comments
    public function view_registered_students_for_comments()
    {
        $data =  Registration::without(['school', 'subjects'])->join('schools as s', 's.id', 'registrations.school_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->leftJoin('result_comments as rc', 'rc.registration_id', 'registrations.id')
            ->select(
                'registrations.*',
                'registrations.id as reg_id',
                'c.name as class_name',
                'cd.name as class_desc_name',
                'rc.teacher_comment',
                'rc.admin_comment'
            );

        $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
            ->where('tch.user_id', Auth::user()->id)
            ->first();

        if ($user != null && $user->type == 'teaching' && $user->is_school_admin == 'no' && !isCurrentHeadOfSchool()) {
            $data->join('class_teachers as class_tch', 'class_tch.class_school_id', 'cs.id')
                ->where(['class_tch.user_id' => $user->user_id]);
        }
        return $data->get();
    }

    //  check ig Head of school has approves result
    public function check_head_of_school_publish(Request $request)
    {
        $id = $request->userID;
        $ses_term_id = $request->sessTermID;
        $school_id = $request->schoolID;

        $student_class = Registration::without(['school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->where([
                'registrations.user_id' => $id,
                'registrations.session_term_id' =>  $ses_term_id,
                'cs.school_id' => $school_id
            ])->first();

        $result_publish = ResultsPublish::where([
            'class_programme_id' => $student_class->class_programme_id,
            'session_term_id' => $ses_term_id,
            'school_id' => $school_id
        ])->first();
        return $result_publish;
    }

    //  render reportsheet page
    public function reportsheet_index($id = null, $sess_term = null, $school = null)
    {
        if (is_null($id)) {
            $id = Auth::user()->id;
        }

        $sesterm = getActiveSessionTerm();
        $ses_term_id = $sesterm->id;

        if (!is_null($sess_term)) {
            $ses_term_id = $sess_term;
        }

        $user = User::leftJoin('teachers as tch', 'tch.user_id', 'users.id')
            ->where('users.id', $id)
            ->first();

        $school_id = null;
        $reg = Registration::without(['school', 'subjects'])->where(['user_id' => Auth::user()->id, 'session_term_id' => $ses_term_id])->first();

        if (Auth::user()->user_type_id == 3) {
            $school_id = Teacher::where('user_id', Auth::user()->id)->first()->school_id;
        } else if (Auth::user()->user_type_id == 4) {
            $school_id = $reg->school_id;
        } else {
            $school_id =  $school;
        }

        if ($reg == null) {
            if ($user->user_type_id == 1 || $user->is_school_admin == 'yes' || $user->type == 'teaching') {
                return Inertia::render('Result/Reportsheet/ReportCard/Admin/Index');
            }
        }

        return Inertia::render('Result/Reportsheet/ReportCard/Index', [
            'id' => $id,
            'sessTermId' => $ses_term_id,
            'schoolId' => $school_id
        ]);
    }

    //  fetch result template
    public function fetch_template(Request $request)
    {
        $id = $request->userID;
        $ses_term_id = $request->sessTermID;
        $school_id = $request->schoolID;

        $student_class = Registration::without(['school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as prog', 'prog.id', 'cp.programme_id')
            ->where([
                'registrations.user_id' => $id,
                'registrations.session_term_id' =>  $ses_term_id,
                'cs.school_id' => $school_id
            ])->first();

        $template = ResultTemplate::where(['session_term_id' => $ses_term_id, 'division_id' => $student_class->division_id])->first();

        return $template;
    }

    //  fetch report card data
    public function fetch_reportcard_data(Request $request)
    {
        try {
            $id = $request->userID;
            $ses_term_id = $request->sessTermID;
            $school_id = $request->schoolID;

            $school = School::where('id', $school_id)->first();
            //get total population of students in the class
            $student_class = Registration::without(['school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->where([
                    'registrations.user_id' => $id,
                    'registrations.session_term_id' =>  $ses_term_id,
                    'cs.school_id' => $school_id
                ])->first();

            $result_array = [];
            $temporary_array = [];
            $category_array['Humanities'] = [];
            $category_array['Science'] = [];
            $category_array['General'] = [];
            $category_array['Technology'] = [];
            $category_array['Elective'] = [];
            $category_array['Business'] = [];

            $set = set_school_date($ses_term_id);
            $affectives = $this->get_affective_domain($id, $ses_term_id);

            $affective_result = $affectives['affective'];
            $psychomotor_result = $affectives['psychomotor'];

            // **** Fetch all students in same class with current student *****//
            $allStudent = Registration::without(['school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->where([
                    'class_description_id' => $student_class->class_description_id,
                    'session_term_id' =>  $ses_term_id,
                    'programme_id' => $student_class->programme_id,
                    'cs.school_id' => $school_id
                ])->get();


            // **** Fetch all students in same division with current student *****//
            $allStudentInDivision = Registration::without(['school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->where([
                    'cp.classes_id' => $student_class->classes_id,
                    'session_term_id' =>  $ses_term_id,
                    'programme_id' => $student_class->programme_id,
                    'cs.school_id' => $school_id
                ])->get();

            //*** Fetch class description details for student class */
            $class_desc = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->where('class_schools.id', $student_class->class_school_id)
                ->first();

            $class_population = count($allStudent);
            $class_populations = count($allStudentInDivision);


            $grades = ResultGrade::where(['division_id' => $class_desc->division_id, 'session_term_id' => $ses_term_id])->get();

            $head_of_school = $this->get_head_of_school($ses_term_id, $school_id);

            $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $student_class->programme_id)->get();

            $temp_data = $this->grouped_subjects($id, $ses_term_id, $subject_group, $school_id);

            $subject_id_group_array = $temp_data['sub_id_grp_array'];

            $class_teacher = $this->get_class_teacher($ses_term_id, $student_class->class_school_id);

            $school_stamp = $school->stamp;


            $sample_array = $temp_data['sample_array'];
            /**** ****/

            $check_term = SessionTerm::where(['id' => $ses_term_id])->first();
            //get the value of the current marks configuration
            $marks = ResultMarksConfiguration::where(['division_id' => $class_desc->division_id, 'session_term_id' => $ses_term_id])->first();


            // $overall_score = BroadsheetPublish::where(['user_id' => $id, 'session_term_id' => $ses_term_id, 'school_id' => $school_id])->first();

            $studentScore = null;
            $position = null;
            $studentScores = null;
            $positions = null;
            $student_result = null;

            //get student user details
            $user = DB::table('users as u')
                ->join('registrations as sr', 'sr.user_id', '=', 'u.id')
                ->leftjoin('result_comments as rc', 'sr.id', '=', 'rc.registration_id')
                ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as cl', 'cl.id', 'cp.classes_id')
                ->select(
                    'u.fname',
                    'u.mname',
                    'u.lname',
                    'u.dob',
                    'u.userid as user_id',
                    'u.image',
                    'u.sex',
                    'cd.name as arm_name',
                    'u.id',
                    'cd.id as class_desc_id',
                    'cl.name as class_name',
                    'cl.division_id',
                    'sr.id as st_reg_id',
                    'rc.teacher_comment',
                    'rc.admin_comment',
                    'sr.promotion_recommendation'
                )
                ->where(['u.id' => $id, 'sr.session_term_id' => $ses_term_id, 'cs.school_id' => $school_id])
                ->get();

            if ($check_term->term_id != 3) {
                $report = $this->report_one($id, $ses_term_id, $subject_id_group_array, $class_desc, $student_class, $school_id);


                $studentScoreandPosition = $this->get_student_score_and_position($id, $allStudent, $ses_term_id, $subject_group, $subject_id_group_array);

                $position = $studentScoreandPosition['position'];
                $studentScore = $studentScoreandPosition['score'];

                $sesterm = SessionTerm::with('session', 'term')->where(['id' => $ses_term_id])->get();

                // loop through each student, get all the subject offered and calculate the overall mark
                $array_to_get_overall_scores = [];

                foreach ($allStudentInDivision as $key => $allStuds) {
                    $sumScores = 0;
                    $sumScores_two = 0;
                    $avgScores = 0;
                    $subjects_count = 0;
                    $grouped_subjects_count = 0;

                    $progSubjs = CourseRegistration::join('registrations as st', 'st.id', 'course_registrations.registration_id')
                        ->join('class_schools as cs', 'cs.id', 'st.class_school_id')
                        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                        ->where([
                            'cp.programme_id' => $allStuds->programme_id,
                            'st.user_id' => $allStuds->user_id,
                            'st.session_term_id' => $ses_term_id
                        ])->get();
                    foreach ($progSubjs as $key => $value) {
                        if (count($subject_group) > 0) {
                            $avg_scores = 0;
                            $grouped_subjects_count = 100;
                            foreach ($subject_group as $sub) {
                                $subjects_id = json_decode($sub->subject_id, true);
                                $n = count($subjects_id);

                                $regs = CourseRegistration::join('registrations as rs', 'rs.id', 'course_registrations.registration_id')
                                    ->select('course_registrations.*')
                                    ->where(['rs.user_id' => $allStuds->user_id, 'course_registrations.session_term_id' =>  $ses_term_id])
                                    ->whereIn('course_registrations.subject_id', $subjects_id)->get();

                                $sum_scores = 0;

                                if (!is_null($regs)) {
                                    foreach ($regs as $rs) {
                                        $result = Result::where(['course_reg_id' => $rs->id])->first();
                                        if ($result) {
                                            $sum_scores += array_sum(array_values($this->getNumberOfCa($result->ca, 1))) + $result->exam_score;
                                        }
                                    }
                                    $avg_scores += round(($sum_scores / $n), 2);
                                    $avgScores = $avg_scores;
                                }
                            }
                        }

                        $regs = CourseRegistration::join('registrations as rs', 'rs.id', 'course_registrations.registration_id')
                            ->select('course_registrations.*')
                            ->where([
                                'rs.user_id' => $allStuds->user_id,
                                'course_registrations.session_term_id' =>  $ses_term_id,
                                'course_registrations.subject_id' =>  $value->subject_id
                            ])->first();
                        if (!in_array($regs->subject_id, $subject_id_group_array)) {
                            $subjects_count++;
                            if (!is_null($regs)) {
                                $result = Result::where(['course_reg_id' => $regs->id])->first();
                                if ($result) {
                                    $sumScores_two += array_sum(array_values($this->getNumberOfCa($result->ca, $ses_term_id))) + $result->exam_score;
                                }
                            }
                        }
                        $sumScores = $avgScores + $sumScores_two;
                    }
                    $total_subjects_count = $subjects_count * 100;
                    $final_counts = $grouped_subjects_count + $total_subjects_count;

                    if ($final_counts > 0) {
                        $array_to_get_overall_scores[$allStuds->user_id] = round(($sumScores / $final_counts), 3);
                    } else {
                        $array_to_get_overall_scores[$allStuds->user_id] = 0.0;
                    }
                }
                $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
                arsort($array_to_get_overall_scores);

                $studentScores = $array_to_get_overall_scores[$id];
                $positions = $numberFormatter->format(array_search($id, array_keys($array_to_get_overall_scores)) + 1);

                // $ps = 0;
                foreach ($report as  $rep) {

                    $rep->highestInDiv = $this->getScoreInDivision('highest', $rep->subject_id, $rep->user_id, $student_class->class_id, $student_class->programme_id, $ses_term_id, $school_id);
                    $rep->lowestInDiv = $this->getScoreInDivision('lowest', $rep->subject_id, $rep->user_id, $student_class->class_id, $student_class->programme_id, $ses_term_id, $school_id);
                    $rep->positionInDiv = $this->getScoreInDivision('position', $rep->subject_id, $rep->user_id, $student_class->class_id, $student_class->programme_id, $ses_term_id, $school_id);
                }

                $temporary_array = $this->merge_array($report, $sample_array);
                foreach ($temporary_array as $temp) {
                    $category_array[$temp->category][] = $temp;
                }
            }

            $cumm_position = null;
            $cumm_div_position =  null;

            if ($check_term->term_id == 3) {
                $student_result = ResultPublish::where(['user_id' => $id, 'programme_id' => $student_class->programme_id, 'class_description_id' => $class_desc->id, 'session_term_id' => $ses_term_id])->first();

                if (is_null($student_result)) {
                    return Inertia::render('Result/Reportsheet/ReportCard/Index', ['result' => 'none']);
                }

                $sesterm = SessionTerm::with('session', 'term')->where('id', $ses_term_id)->get();
                // $temporary_array = $this->report_one_third_term($id, $check_term->id, $subject_id_group_array, $check_term->session_id);
                $result_array = $this->getAllTermResult($id, $check_term, $subject_id_group_array, $subject_group, $marks);
                $temporary_array = $result_array['third_term'];
                $total_term_score = $this->getAllTermSubjectTotal($result_array);
                foreach ($temporary_array as $temp) {
                    $category_array[$temp->category][] = $temp;
                }

                $cumm_position = $this->getAnnualScore($id, $class_desc->id, null, $student_class->programme_id, $check_term, $subject_id_group_array, $subject_group, $marks);

                // if($marks->student_position_method == 'arm'){
                //   $cumm_position = $this->getAnnualScore($id, $class_desc->id, null, $student_class->programme_id, $check_term, $subject_id_group_array, $subject_group, $marks);
                // }
                // if($marks->student_position_method == 'class'){
                //   $cumm_div_position = $this->getAnnualScore($id, null, $student_class->class_id, $student_class->programme_id, $check_term, $subject_id_group_array, $subject_group, $marks);
                // }
            }


            return  [
                'reportsheet' => $category_array,
                'configuration' => $marks,
                'user' => $user,
                'sesterm' => $sesterm,
                'grade' => $grades,
                'class_population' => $class_population,
                'studentScore' => $studentScore,
                'studentPosition' => $position,
                'affectives' => $affective_result,
                'psychomotors' => $psychomotor_result,
                'set_resumption' => $set,
                'div_id' => $class_desc->division_id,
                'class_populationInDivision' => $class_populations,
                'studentScoreInDivision' => $studentScores,
                'studentPositionInDivision' => $positions,
                'weighted_average' => $result_array,
                'cummulativePosition' => $cumm_position,
                'cummulativeDivPosition' => $cumm_div_position,
                'student_result' => $student_result,
                'schoolDetails' => $school,
                'head_of_school' => $head_of_school,
                'class_teacher' => $class_teacher,
                'school_stamp' => $school_stamp,
                'overall_score' => $overall_score
            ];
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    //  render broadsheet page
    public function view_broad_sheet()
    {
        return Inertia::render('Result/Broadsheet/Index');
    }


    //  function to get attendance affective psychomotor domain
    public function get_affective_domain($user_id, $ses_term_id)
    {
        //get student user details
        $user = DB::table('users as u')
            ->join('registrations as sr', 'sr.user_id', '=', 'u.id')
            ->leftjoin('result_comments as rc', 'sr.id', '=', 'rc.registration_id')
            ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as cl', 'cl.id', 'cp.classes_id')
            ->select(
                'u.fname',
                'u.mname',
                'u.lname',
                'u.userid as user_id',
                'u.image',
                'u.sex',
                'cd.name as arm_name',
                'u.id',
                'cl.name as class_name',
                'cl.division_id',
                'sr.id as st_reg_id',
                'rc.teacher_comment',
                'rc.admin_comment',
                'sr.promotion_recommendation'
            )
            ->where(['u.id' => $user_id, 'sr.session_term_id' => $ses_term_id])
            ->get();

        //queries to get affective & psychomtor domain avaerage for the student
        $domain = AttendanceAffectivePsychomotor::join('registrations as sr', 'sr.id', '=', 'attendance_affective_psychomotor.registration_id')
            ->join('session_term_weeks as wt', 'wt.id', '=', 'attendance_affective_psychomotor.session_term_week_id')
            ->where(['wt.session_term_id' => $ses_term_id, 'sr.user_id' => $user_id])
            ->select('attendance_affective_psychomotor.*')
            ->get();

        $affective = [];
        $psychomotor = [];
        $aff = [];
        $psyc = [];

        //queries to get the list of the affective and psychomtor domain set under result
        $affectives = ResultAffective::where('session_term_id', $ses_term_id)->get();
        $psychomotors = ResultPsychomotor::where('session_term_id', $ses_term_id)->get();

        //loop through the student's record to geth the affective_and_psychomtor doamin scores
        foreach ($domain as $dom) {

            $aff[] = json_decode($dom->affective, true);
            $psyc[] = json_decode($dom->psychomotor, true);
        }
        $testArr = [];
        $records = array(
            array(
                'id' => 2135,
                'first_name' => 'John',
                'last_name' => 'Doe',
            ),
            array(
                'id' => 3245,
                'first_name' => 'Sally',
                'last_name' => 'Smith',
            ),
            array(
                'id' => 5342,
                'first_name' => 'Jane',
                'last_name' => 'Jones',
            ),
            array(
                'id' => 5623,
                'first_name' => 'Peter',
                'last_name' => 'Doe',
            )
        );

        foreach ($aff as $k => $value) {
            foreach ($value as $key => $val) {
                $testArr[$k][$val['name']] = $val['value'];
            }
        }
        $testArr2 = [];
        foreach ($psyc as $k => $value) {
            foreach ($value as $key => $val) {
                $testArr2[$k][$val['name']] = $val['value'];
            }
        }


        $affective = [];
        $psychomotor = [];

        $affective_result = [];
        $psychomotor_result = [];
        //loop through the list and assign the average score for each key to it

        $arr = [];
        foreach ($affectives as $aff) {
            $affective_result[$aff->name] = (array_sum(array_column($testArr, $aff->name)) > 0) ? round(array_sum(array_column($testArr, $aff->name)) / count($testArr)) : 0;
        }

        foreach ($psychomotors as $psy) {
            $psychomotor_result[$psy->name] = (array_sum(array_column($testArr2, $psy->name)) > 0) ?  round(array_sum(array_column($testArr2, $psy->name)) / count($testArr2)) : 0;
        }

        $data = [
            'affective' => $affective_result,
            'psychomotor' => $psychomotor_result
        ];

        return $data;
    }

    //  function to get head of school
    private function get_head_of_school($ses_term_id, $school_id)
    {
        return Appointment::join('positions as p', 'p.id', 'appointments.position_id')
            ->join('users as u', 'u.id', 'appointments.user_id')
            ->select('appointments.*', 'p.position_name', 'u.signature')
            ->where([
                'appointments.session_term_id' => $ses_term_id,
                'position_name' => 'School Head',
                'appointments.status' => 'active',
                'appointments.school_id' => $school_id
            ])->first();
    }

    //  function to get class teacher
    private function get_class_teacher($ses_term_id, $class_school_id)
    {
        return ClassTeacher::join('users as u', 'u.id', 'class_teachers.user_id')
            ->select('class_teachers.*', 'u.signature')
            ->where([
                'class_teachers.session_term_id' => $ses_term_id,
                'class_teachers.class_school_id' => $class_school_id,
                'class_teachers.status' => 'active'
            ])->first();
    }

    /////// new report function for grouped subjects
    private function grouped_subjects($user_id, $sess_term_id, $subject_group, $school_id)
    {
        $subject_id_group_array = [];
        $sample_array = [];
        $report_two = null;

        if (count($subject_group) > 0) {
            foreach ($subject_group as $sub) {
                $subject_ids = json_decode($sub->subject_id, true);
                //$subject_group_array[$sub->name] = $subject_ids;
                foreach ($subject_ids as $key) {
                    array_push($subject_id_group_array, $key);
                }

                $n = count($subject_ids);
                $allCaTotal = 0;
                $allExamTotal = 0;

                $report_two = CourseRegistration::leftjoin('results as r', function ($join) {
                    $join->on('r.course_reg_id', '=', 'course_registrations.id');
                    $join->where('r.status', '=', 'approved');
                })
                    ->join('registrations as sr', 'sr.id', 'course_registrations.registration_id')
                    ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('school_programme_subjects as sps', function ($join) use ($school_id) {
                        $join->on('sps.programme_id', 'cp.programme_id');
                        $join->on('sps.subject_id', 'course_registrations.subject_id');
                        $join->on('sps.school_id', DB::raw($school_id));
                    })
                    ->join('subjects as s', 's.id', 'sps.subject_id')
                    ->select('r.*', 's.subject_name', 's.id as subject_id', 'cp.programme_id', 'sps.unit', 'sps.pass_mark')
                    // ->where(['sr.user_id' => $user_id, 'course_registrations.session_term_id' => $sess_term_id, 's.category'])
                    ->where(['sr.user_id' => $user_id, 'course_registrations.session_term_id' => $sess_term_id])
                    ->whereIn('s.id', $subject_ids)
                    ->get();


                if (count($report_two) > 0) {
                    $student_class = Registration::without(['user', 'school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                        ->where(['registrations.user_id' => $user_id, 'registrations.session_term_id' =>  $sess_term_id])->first();

                    $class_desc = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                        ->join('classes as c', 'c.id', 'cp.classes_id')
                        ->where('class_schools.id', $student_class->class_school_id)
                        ->first();


                    //loop each record to serialize ca
                    foreach ($report_two as $repz) {
                        $repz->ca = json_decode($repz->ca, true);
                        //$repz->color = false;

                        if ($repz->ca != null) {
                            //get total score
                            $allca = 0;
                            $total_score = 0;
                            $exam_score = $repz->exam_score == null ? 0 : $repz->exam_score;

                            foreach (json_decode($repz->ca, true) as $key => $val) {
                                $allca += calculateAllCa($val);
                                $total_score = $allca + $exam_score;
                            }


                            $allCaTotal += $allca;
                            $allExamTotal += $exam_score;

                            if ($allca != 0) {
                                $repz->totalcore = $total_score;
                                //color code based on pass mark
                                ($repz->totalcore < $repz->pass_mark) ?  $repz->color = true : $repz->color = false;
                            }
                        }
                    }

                    $ca = $this->getGroupNumberOfCa($report_two, $sess_term_id, $n);
                    $highest = $this->getGroupScore('highest', $report_two, $report_two[0]->user_id, $class_desc->id, null, $student_class->programme_id, $sess_term_id, $n, $school_id);
                    $lowest = $this->getGroupScore('lowest', $report_two, $report_two[0]->user_id, $class_desc->id, null,  $student_class->programme_id, $sess_term_id, $n, $school_id);
                    $positionz = $this->getGroupScore('position', $report_two, $report_two[0]->user_id, $class_desc->id, null, $student_class->programme_id, $sess_term_id, $n, $school_id);
                    $highestInDiv = $this->getGroupScore('highest', $report_two, $report_two[0]->user_id, null, $student_class->class_id, $student_class->programme_id, $sess_term_id, $n, $school_id);
                    $lowestInDiv = $this->getGroupScore('lowest', $report_two, $report_two[0]->user_id, null,  $student_class->class_id, $student_class->programme_id, $sess_term_id, $n, $school_id);
                    $positionInDiv = $this->getGroupScore('position', $report_two, $report_two[0]->user_id, null, $student_class->class_id, $student_class->programme_id, $sess_term_id, $n, $school_id);

                    $avgExamScore = round(($allExamTotal / $n), 2);
                    $avgScore = round((($allCaTotal + $allExamTotal) / $n), 2);
                    //$sample_array[$keyz] = $avgScore;

                    array_push($sample_array, [
                        'ca' => $ca,
                        'color' => ($avgScore < $sub->pass_mark) ? true : false,
                        'exam_score' => $avgExamScore,
                        'id' => $sub->id,
                        'pass_mark' => $sub->pass_mark,
                        'programme_id' => $sub->programme_id,
                        'session_term_id' => $report_two[0]->session_term_id,
                        'status' => $report_two[0]->status,
                        'subject_id' => $subject_ids[0],
                        'subject_name' => strtoupper($sub->name),
                        'totalcore' => $avgScore,
                        'category' => $sub->category,
                        'unit' => $sub->unit,
                        'user_id' => $report_two[0]->user_id,
                        'position' => $positionz,
                        'positionInDiv' => $positionInDiv,
                        'highest' => $highest,
                        'highestInDiv' => $highestInDiv,
                        'lowest' => $lowest,
                        'lowestInDiv' => $lowestInDiv
                    ]);
                } else {
                    $ResConf = ResultMarksConfiguration::where('session_term_id', $sess_term_id)->first();
                    $noOfCa = json_decode($ResConf->ca_content, true);
                    array_push($sample_array, [
                        'ca' => $noOfCa,
                        'color' => false,
                        'exam_score' => '-',
                        'id' => $sub->id,
                        'pass_mark' => $sub->pass_mark,
                        'programme_id' => $sub->programme_id,
                        'session_term_id' => $sess_term_id,
                        'status' => 'Approved',
                        'subject_id' => $subject_ids[0],
                        'subject_name' => strtoupper($sub->name),
                        //'totalcore' => $avgScore,
                        'unit' => $sub->unit,
                        'user_id' => $user_id,
                        'position' => '-',
                        'positionInDiv' => '-',
                        'highest' => '-',
                        'highestInDiv' => '-',
                        'lowest' => '-',
                        'lowestInDiv' => '-'
                    ]);
                }
            }
        }

        $data = ['sample_array' => $sample_array, 'sub_id_grp_array' => $subject_id_group_array];

        return $data;
    }

    /////////// function to get report for ungrouped subjects
    private function report_one($user_id, $sess_term_id, $subject_group_id_array, $class_desc, $student_class, $school_id)
    {
        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
        $report = CourseRegistration::leftjoin('results as r', function ($join) use ($sess_term_id) {
            $join->on('r.course_reg_id', '=', 'course_registrations.id');
            $join->where('course_registrations.session_term_id', $sess_term_id);
        })
            ->join('registrations as sr', function ($join) use ($user_id) {
                $join->on('sr.id', 'course_registrations.registration_id');
                $join->where('sr.user_id', $user_id);
            })
            ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('school_programme_subjects as sps', function ($join) use ($school_id) {
                $join->on('sps.programme_id', 'cp.programme_id');
                $join->on('sps.subject_id', 'course_registrations.subject_id');
                $join->on('sps.school_id', DB::raw($school_id));
            })
            ->join('subjects as s', 's.id', 'sps.subject_id')
            ->select('r.*', 's.subject_name', 's.id as subject_id', 'cp.programme_id', 'sps.unit', 'sps.pass_mark', 's.category')
            // ->where(['sr.user_id'=>$user_id, 'course_registrations.session_term_id'=>$sess_term_id])
            ->get();

        //loop each record to serialize ca
        foreach ($report as $key => $rep) {
            /***Modifications ***/
            if (!in_array($rep->subject_id, $subject_group_id_array)) {
                /**** */
                $rep->color = false;
                $rep->totalcore = $rep->overall_total;
                //color code based on pass mark
                ($rep->totalcore < $rep->pass_mark) ?  $rep->color = true : $rep->color = false;

                $rep->ca = json_decode($rep->ca, true);
                $rep->highest = $this->getScore('highest', $rep->subject_id, $rep->user_id, $class_desc->id, $student_class->programme_id, $sess_term_id, $school_id);
                $rep->lowest = $this->getScore('lowest', $rep->subject_id, $rep->user_id, $class_desc->id, $student_class->programme_id, $sess_term_id, $school_id);
                $rep->position = $numberFormatter->format($rep->arm_pos);
            }
            /** modifications **/
            else {
                unset($report[$key]);
            }
        }
        return $report;
    }

    //function to get highest score , lowest score and position
    public function getScore($type, $id, $user_id = null, $class_desc = null, $prog = null, $sesion_term = null, $school_id)
    {
        $ses_term = getActiveSessionTerm();
        $ses_term_id = $ses_term->id;

        if (!is_null($sesion_term)) {
            $ses_term_id = $sesion_term;
        }

        // Get the totalscore of all the student that takes that course for that active session term
        $registeredStudentForACourse = Registration::join('course_registrations as cr', 'cr.registration_id', '=', 'registrations.id')
            ->join('results as r', 'r.course_reg_id', '=', 'cr.id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('r.*', 'cr.id as id')
            ->where([
                'registrations.session_term_id' => $ses_term_id,
                'cr.subject_id' => $id,
                'cs.class_description_id' => $class_desc,
                'cp.programme_id' =>  $prog,
                'cs.school_id' => $school_id
            ])
            ->get();

        foreach ($registeredStudentForACourse as $rep) {
            $rep->ca = json_decode($rep->ca, true);
        }

        $allca = 0;
        $array = [];
        foreach ($registeredStudentForACourse as $key => $value) {
            $array[$value->user_id] =  $value->overall_total;
        }

        if ($type == 'highest') {
            return (!empty($array)) ? round(max($array), 2) : 0;
        }
        if ($type == 'lowest') {
            return (!empty($array)) ? round(min($array), 2) : 0;
        }
    }
    //function to get highest score , lowest score and position for grouped subject
    public function getGroupScore($type, $class_type, $id, $registration, $check_term)
    {
        $ses_term_id = $registration->session_term_id;
        if ($check_term->term_id == 3) {
            $total = "r.overall_third_term_total";
        } else {
            $total =  "r.overall_total";
        }
        $program_class = Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->where('registrations.id', $registration->id)
            ->select("cp.id as prog_class_id")->first();


        // Get the totalscore of all the student that takes that course for that active session term in a class arm
        $registeredStudentForACourse = Registration::join('subject_group_results as r', 'r.reg_id', '=', 'registrations.id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->selectRaw('max(' . $total . ') as highest, min(' . $total . ') as lowest, avg(' . $total . ') as class_average')
            ->where([
                'registrations.session_term_id' => $ses_term_id,
                'r.subject_group_id' => $id,
                'registrations.class_school_id' => $registration->class_school_id,
                'cp.programme_id' =>  $registration->programme_id
            ])
            ->get();

        // Get the totalscore of all the student that takes that course for that active session term in a class
        $registeredInDivStudentForACourse = Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('subject_group_results as r', 'r.reg_id', '=', 'registrations.id')
            ->selectRaw('max(' . $total . ') as highest, min(' . $total . ') as lowest, avg(' . $total . ') as class_average')
            ->where([
                'registrations.session_term_id' => $ses_term_id,
                'r.subject_group_id' => $id,
                'cd.class_programme_id' => $program_class->prog_class_id
            ])
            ->get();

        if ($type == 'highest' && $class_type == 'arm') {
            return $registeredStudentForACourse[0]['highest'];
        }
        if ($type == 'lowest' && $class_type == 'arm') {
            return $registeredStudentForACourse[0]['lowest'];
        }
        if ($type == 'highest' && $class_type == 'class') {
            return $registeredInDivStudentForACourse[0]['highest'];
        }
        if ($type == 'lowest' && $class_type == 'class') {
            return $registeredInDivStudentForACourse[0]['lowest'];
        }
        if ($type == 'class_average' && $class_type == 'arm') {
            return $registeredStudentForACourse[0]['class_average'];
        }
        if ($type == 'class_average' && $class_type == 'class') {
            return $registeredInDivStudentForACourse[0]['class_average'];
        }
    }


    // //function to get highest score , lowest score and position in Grouped Subjects
    // public function getGroupScore($type, $report, $user_id = null, $class_desc = null, $class = null, $prog = null, $sesion_term = null, $group_no = null, $school_id)
    // {
    //     // $ses_term = getActiveTerm($subschid);
    //     // $ses_term_id = $ses_term->id;

    //     if (!is_null($sesion_term)) {
    //         $ses_term_id = $sesion_term;
    //     }

    //     $array = [];
    //     foreach ($report as $repz) {
    //         // Get the totalscore of all the student that takes that course for that active session term
    //         if ($class_desc != null) {
    //             $registeredStudentForACourse = Registration::without(['user', 'school', 'subjects'])->join('course_registrations as cr', 'cr.registration_id', '=', 'registrations.id')
    //                 ->join('results as r', 'r.course_reg_id', '=', 'cr.id')
    //                 ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
    //                 ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
    //                 ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
    //                 ->select('r.*', 'cr.id as id')
    //                 ->where([
    //                     'registrations.session_term_id' => $ses_term_id,
    //                     'cr.subject_id' => $repz->subject_id, 'cs.class_description_id' => $class_desc,  'cp.programme_id' =>  $prog, 'cs.school_id' => $school_id
    //                 ])
    //                 ->get();
    //         }
    //         if ($class != null) {
    //             $registeredStudentForACourse = Registration::without(['user', 'school', 'subjects'])->join('course_registrations as cr', 'cr.registration_id', '=', 'registrations.id')
    //                 ->join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
    //                 ->join('results as r', 'r.course_reg_id', '=', 'cr.id')
    //                 ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
    //                 ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
    //                 ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
    //                 ->select('r.*', 'cr.id as id')
    //                 ->where([
    //                     'registrations.session_term_id' => $ses_term_id,
    //                     'cr.subject_id' => $repz->subject_id, 'cp.classes_id' => $class,  'cp.programme_id' =>  $prog, 'cs.school_id' => $school_id
    //                 ])
    //                 ->get();
    //         }

    //         foreach ($registeredStudentForACourse as $rep) {

    //             $rep->ca = json_decode($rep->ca, true);
    //         }

    //         foreach ($registeredStudentForACourse as $key => $value) {
    //             $allca = 0;
    //             // dd($value->ca);
    //             // dd(json_decode($value->ca), true);

    //             $ca = $value->ca;

    //             // return $ca;
    //             foreach ($ca as $key => $val) {
    //                 $allca += calculateAllCa($val);
    //             }
    //             $allca += $value->exam_score;
    //             //$temp_array[$repz->subject_name][$value->user_id] =  $allca;
    //             if (array_key_exists($value->user_id, $array)) {
    //                 $old_total = $array[$value->user_id];
    //                 $array[$value->user_id] =  round(($old_total + ($allca / $group_no)), 2);
    //             } else {
    //                 $array[$value->user_id] =  round(($allca / $group_no), 2);
    //             }
    //         }
    //     }

    //     if ($type == 'highest') {
    //         return (!empty($array)) ? round(max($array), 2) : 0;
    //     }
    //     if ($type == 'lowest') {
    //         return (!empty($array)) ? round(min($array), 2) : 0;
    //     }
    //     if ($type == 'position') {
    //         if (empty($array)) {
    //             return null;
    //         }
    //         $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
    //         arsort($array);

    //         return $numberFormatter->format(array_search($user_id, array_keys($array)) + 1);
    //     }
    // }

    public function getNumberOfCa($ca, $sesion_term = null)
    {

        if (!is_null($sesion_term)) {
            $ses_term_id = $sesion_term;
        }

        if (gettype($ca) == 'array') {
            $myCaRec = $ca ?? [];
        } else {
            $myCaRec = json_decode($ca, true) ?? [];
        }
        $newArr = [];
        $ResConf = ResultMarksConfiguration::where('session_term_id', $ses_term_id)->first();
        $noOfCa = array_keys(json_decode($ResConf->ca_content, true));


        $count = 0;
        foreach ($myCaRec as $entities) {
            $calculated = 0;
            foreach ($entities['entities'] as $key => $value) {
                if (isset($value['score']) && is_numeric($value['score'])) {
                    $calculated += $value['score'];
                }
            }
            $newArr[] = round($calculated, 2);
        }
        $anotherArr = [];
        foreach ($noOfCa as $key => $val) {
            $anotherArr[$val] = ($newArr) ? $newArr[$key] : '-';
        }
        return $anotherArr;
    }

    public function getGroupNumberOfCa($report, $sesion_term = null, $group_no = null)
    {

        if (!is_null($sesion_term)) {
            $ses_term_id = $sesion_term;
        }

        $newArr = [];
        $ResConf = ResultMarksConfiguration::where('session_term_id', $ses_term_id)->first();
        $noOfCa = array_keys(json_decode($ResConf->ca_content, true));

        foreach ($report as $key => $val) {
            $myCaRec = ($val->ca) ? json_decode($val->ca, true) : [];
            $count = 0;
            foreach ($myCaRec as $keyz => $entities) {
                $calculated = 0;

                foreach ($entities['entities'] as $key => $value) {
                    if (isset($value['score']) && is_numeric($value['score'])) {
                        $calculated += $value['score'];
                    }
                }

                if (array_key_exists($keyz, $newArr)) {
                    $old_score = $newArr[$keyz];
                    $newArr[$keyz] = round(($old_score + ($calculated / $group_no)), 2);
                } else {
                    $newArr[$keyz] = round(($calculated / $group_no), 2);
                }
            }
        }
        $anotherArr = [];
        foreach ($noOfCa as $key => $val) {
            $anotherArr[$val] = ($newArr) ? $newArr[$val] : '-';
        }
        return $anotherArr;
    }

    //  function to calculate total student score and overall position
    public function get_student_score_and_position($user_id, $allStudent, $ses_term_id, $subject_group, $subject_id_group_array)
    {
        // loop through each student, get all the subject offered and calculate the overall mark
        $array_to_get_overall_score = [];

        foreach ($allStudent as $key => $allStud) {
            $sumScore = 0;
            $sumScore_two = 0;
            $avg_scorez = 0;
            $subject_count = 0;
            $grouped_subject_count = 0;
            // $result = false;
            // $progSubj = ProgrammeSubject::where('programme_id', $allStud->programme_id)->get();
            $progSubj = CourseRegistration::join('registrations as st', 'st.id', 'course_registrations.registration_id')
                ->join('class_schools as cs', 'cs.id', 'st.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->where([
                    'cp.programme_id' => $allStud->programme_id,
                    'st.user_id' => $allStud->user_id,
                    'st.session_term_id' => $ses_term_id
                ])->get();
            foreach ($progSubj as $key => $value) {
                if (count($subject_group) > 0) {
                    $avg_score = 0;
                    $grouped_subject_count = 100;
                    foreach ($subject_group as $sub) {
                        $subject_ids = json_decode($sub->subject_id, true);
                        $n = count($subject_ids);

                        $reg = CourseRegistration::join('registrations as rs', 'rs.id', 'course_registrations.registration_id')
                            ->select('course_registrations.*')
                            ->where(['rs.user_id' => $allStud->user_id, 'course_registrations.session_term_id' =>  $ses_term_id])
                            ->whereIn('course_registrations.subject_id', $subject_ids)->get();

                        $sum_score = 0;

                        if (!is_null($reg)) {
                            foreach ($reg as $r) {
                                $result = Result::where(['course_reg_id' => $r->id])->first();
                                if ($result) {
                                    $sum_score += array_sum(array_values($this->getNumberOfCa($result->ca, $ses_term_id))) + $result->exam_score;
                                }
                            }
                            $avg_score += round(($sum_score / $n), 2);
                            $avg_scorez = $avg_score;
                        }
                    }
                }

                $reg = CourseRegistration::join('registrations as rs', 'rs.id', 'course_registrations.registration_id')
                    ->select('course_registrations.*')
                    ->where([
                        'rs.user_id' => $allStud->user_id,
                        'course_registrations.session_term_id' =>  $ses_term_id,
                        'course_registrations.subject_id' =>  $value->subject_id
                    ])->first();

                if (!in_array($reg->subject_id, $subject_id_group_array)) {
                    $subject_count++;
                    if (!is_null($reg)) {
                        $result = Result::where(['course_reg_id' => $reg->id])->first();
                        if ($result) {
                            $sumScore_two += array_sum(array_values($this->getNumberOfCa($result->ca, $ses_term_id))) + $result->exam_score;
                        }
                    }
                }
                $sumScore = $avg_scorez + $sumScore_two;
            }

            $total_subject_count = $subject_count * 100;
            $final_count = $grouped_subject_count + $total_subject_count;

            if ($final_count > 0) {

                $array_to_get_overall_score[$allStud->user_id] = round(($sumScore / $final_count), 3);
            } else {
                $array_to_get_overall_score[$allStud->user_id] = 0.0;
            }
        }

        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
        arsort($array_to_get_overall_score);

        $studentScore = $array_to_get_overall_score[$user_id];
        $position = $numberFormatter->format(array_search($user_id, array_keys($array_to_get_overall_score)) + 1);

        $data = [
            'score' => $studentScore,
            'position' =>  $position
        ];
        return $data;
    }

    // function to get highest score , lowest score and position in the whole class and not based o class description
    public function getScoreInDivision($type, $id, $user_id = null, $class_desc = null, $prog = null, $sesion_term = null, $school_id)
    {
        $ses_term = getActiveSessionTerm();
        $ses_term_id = $ses_term->id;

        if (!is_null($sesion_term)) {
            $ses_term_id = $sesion_term;
        }

        // Get the totalscore of all the student that takes that course for that active session term
        $registeredStudentForACourse = Registration::without(['user', 'school', 'subjects'])->join('course_registrations as cr', 'cr.registration_id', '=', 'registrations.id')
            ->join('results as r', 'r.course_reg_id', '=', 'cr.id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('r.*', 'cr.id as id')
            ->where([
                'registrations.session_term_id' => $ses_term_id,
                'cr.subject_id' => $id,
                'cp.classes_id' => $class_desc,
                'cp.programme_id' =>  $prog,
                'cs.school_id' => $school_id
            ])
            ->get();

        foreach ($registeredStudentForACourse as $rep) {
            $rep->ca = json_decode($rep->ca, true);
        }

        $allca = 0;
        $array = [];
        foreach ($registeredStudentForACourse as $key => $value) {

            $ca = json_decode($value->ca, true);
            // return $ca;
            foreach ($ca as $key => $val) {
                $allca += calculateAllCa($val);
            }
            $allca += $value->exam_score;
            $array[$value->user_id] =  $allca;
            $allca = 0;
        }

        if ($type == 'highest') {
            return (!empty($array)) ? round(max($array), 2) : 0;
        }
        if ($type == 'lowest') {
            return (!empty($array)) ? round(min($array), 2) : 0;
        }
        if ($type == 'position') {
            if (empty($array)) {
                return null;
            }
            $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
            arsort($array);

            return $numberFormatter->format(array_search($user_id, array_keys($array)) + 1);
        }
    }

    //////  function to merge grouped subject array and ungrouped subject array into one single array
    public function merge_array($array1, $array2)
    {
        $temporary_array = [];
        foreach ($array1 as $rep) {
            array_push($temporary_array, $rep);
        }

        foreach ($array2 as $rep2) {
            array_push($temporary_array, $rep2);
        }

        return $temporary_array;
    }

    //////  fetch user allocation
    public function fetch_user_allocation($id)
    {
        $allocation = SubjectTeacher::where('id', $id)->first();

        return $allocation;
    }

    //  fetch student registered session_term for report card
    public function fetch_student_registered_session_term($user_id)
    {
        $data = SessionTerm::join('sessions as s', 's.id', 'session_terms.session_id')
            ->join('terms as t', 't.id', 'session_terms.term_id')
            ->join('registrations as reg', 'reg.session_term_id', 'session_terms.id')
            ->select('*', 'session_terms.id as id', 'session_terms.status as status')
            ->where('reg.user_id', $user_id)
            ->orderBy('s.id', 'desc')->orderBy('t.id', 'asc')->get();

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function calculate_existing_ca_total()
    {
        // DB::transaction(function () {
        DB::table('results as rs')
            ->chunkById(2000, function ($results) {
                foreach ($results as $res) {
                    if (!is_null($res->ca) && is_null($res->ca_total)) {
                        $allCa = 0;
                        foreach (json_decode($res->ca, true) as $key => $val) {
                            $allCa += calculateAllCa($val);
                        }
                        // $total = is_null($res->exam_score) ? NULL : ($allCa + $res->exam_score);
                        // dd($total);

                        DB::table('results')
                            ->where('id', $res->id)
                            ->update(['ca_total' => $allCa]);

                        // $result = Result::where('id', $res->id)->first();
                        // $result->ca_total = $allCa;
                        // $result->overall_total = $total;
                        // $result->save();
                    }
                }
            });
        // });
    }


    //Checking if student has paid becfore allowing print action
    public function check_result_payment_status_bulk($sess_term_id, $class_school_id)
    {
        $school_id = request()->user()->teacher->school_id;
        $multiple_result_payment = ResultPayment::where('result_payments.session_term_id', $sess_term_id)
            ->join('payment_schedules', 'payment_schedules.id', 'result_payments.payment_schedule_id')
            ->join('new_transactions as nt', 'nt.payment_schedule_id', 'payment_schedules.id')
            ->join('payment_names', 'payment_names.id', 'payment_schedules.payment_name_id')
            ->join('registrations as reg', function ($q) use ($sess_term_id, $class_school_id) {
                $q->on('reg.user_id', 'nt.paid_for')
                    ->where(['reg.class_school_id' => $class_school_id, 'reg.session_term_id' => $sess_term_id]);
            })
            ->where(function ($query) {
                $query->where('payment_names.code', 'res_pay_fee_spa')
                    ->orWhere('payment_names.code', 'res_pay_fee_student');
            })
            // ->whereIn('payment_names.code', ['res_pay_fee_spa', 'res_pay_fee_student'])
            ->where('nt.status', 'approved')
            ->where('reg.school_id', $school_id)
            ->distinct()
            ->pluck('nt.paid_for')
            ->toArray();

        return response()->json(['multiple_result_payment' => $multiple_result_payment]);
    }

    public function check_result_payment_status($user_id, $sess_term_id)
    {
        $result_payment = PaymentSchedule::join('new_transactions as nt', 'nt.payment_schedule_id', 'payment_schedules.id')
            ->join('payment_names', 'payment_names.id', 'payment_schedules.payment_name_id')
            ->where(function ($query) {
                $query->where('payment_names.code', 'res_pay_fee_spa')
                    ->orWhere('payment_names.code', 'res_pay_fee_student');
            })
            ->where('payment_schedules.session_term_id', $sess_term_id)
            ->where('nt.paid_for', $user_id)
            ->where('nt.status', 'approved')
            ->first();

        $get_amount = PaymentSchedule::where('payment_schedules.session_term_id', $sess_term_id)
            ->join('payment_names', 'payment_names.id', 'payment_schedules.payment_name_id')
            ->select('payment_schedules.*')
            ->first();

        return response()->json(['data' => $result_payment, 'get_amount' => $get_amount]);
    }


    //Inserting transaction record into transaction Table
    public function create_transaction(Request $request)
    {
        $user_id = User::where('id', $request->user_id)->first();
        if (empty($user_id)) {
            return response()->json(['message' => "Invalid User Number supplied"], 500);
        }

        $result_payment = PaymentSchedule::where('payment_schedules.session_term_id', $request->session_term_id)
            ->join('payment_revenues as pv', 'pv.id', 'payment_schedules.revenue_id')
            ->join('payment_names as pn', 'pn.id', 'payment_schedules.payment_name_id')
            ->join('sessions as ses', 'ses.id', 'payment_schedules.session_id')
            ->select('payment_schedules.amount as amount', 'pn.name', 'payment_schedules.session_term_id', 'ses.session_name', 'payment_schedules.id as payment_schedule_id', 'pn.revenue_code')
            ->where('pn.code', 'res_pay_fee_student')
            ->first();
        // dd($result_payment);


        if (empty($result_payment)) {
            return response()->json(['message' => "Result Payment Tech Fee not set"], 500);
        }

        $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);
        $amount = $result_payment->amount;
        $userInfo = Auth::user();

        #create a record in the transaction table
        $transaction_reference_id = Str::random(12) . time();
        $batch_id = Str::random(12) . time();

        $transaction = NewTransaction::create(
            [
                'transaction_reference_id' => $transaction_reference_id,
                'user_id' => $userInfo->id,
                'paid_for' => $user_id->id,
                'expected_amount' => $amount,
                'transaction_date' => Carbon::now(),
                'batch_id' => $batch_id,
                'payment_schedule_id' => $result_payment->payment_schedule_id
            ]
        );

        $data['request_id'] =  $batch_id;
        $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
        $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
        $data['customer_id'] = $user_id->id;
        $data['amount'] = $amount;
        $data['school_rev_code'] = $result_payment->revenue_code;
        $data['customer_fname'] = preg_replace('/[^A-Za-z]+/u', '', $userInfo->fname);
        $data['customer_lname'] = preg_replace('/[^A-Za-z]+/u', '', $userInfo->lname);
        $data['pay_type'] = 'bece_dossier_fee' . ' ' . preg_replace('/[^A-Za-z]+/u', '', $userInfo->lname) . "|" . preg_replace('/[^A-Za-z]+/', '', $userInfo->fname) . "|" . $amount;
        $data['public_key'] = config('skoolPay.keys.public');
        $data['private_key'] = config('skoolPay.keys.private');
        $data['merchant_id'] = config('skoolPay.keys.merchant_id');
        $data['transaction_items'][] = [
            "item_description" => $result_payment->name . " for " . $result_payment->sesion_name . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'],
            "item_amount" => $result_payment->amount,
            "item_revenue_code" => $result_payment->revenue_code
        ];

        return  $data;
    }
    public function callback_autocredit(Request $request)
    {
        $record = NewTransaction::where('transaction_reference_id', $request->request_id)->first();
        $payment = $this->verifyAutocreditPayment($record);
        $status = $payment['status'] ?? false;
        if (isset($payment["data"]) && $payment["data"]["amount"] < $record->amount) {
            dd("You are trying to process a wrong payment. Watch your back!!!");
        }
        if ($status && $payment['data']['amount'] >= $record->expected_amount) {
            $record->status = 'approved';
            $record->amount_paid = $payment["data"]['amount'] ?? 500;
        } else {
            $record->status = "DECLINED";
            $record->amount_paid = 0.0;
        }
        $record->raw_response = $payment;
        $record->save();
        return $record;
    }
    private function verifyAutocreditPayment($data)
    {
        $private_key = config('autocredit.keys.private');
        $transref = $data['transaction_reference_id'];
        $url = config('autocredit.url.creditpay') . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref";
        $response = Http::get($url);
        return $response->json();
    }



    public function make_report_payment_bulk(Request $request)
    {
        try {

            // dd(config('bpms.url.edutams_bpms'));
            // dd ($request->payment['payment_schedule']['session']['session_name']);
            #create a record in the transaction table
            $private_key = PaymentGateway::where('id', $request->payment['payment_gateway']['id'])->first()->private_key;

            $batch_id = Str::random(12) . time();

            $data = [];

            foreach ($request->selectedApplicant as $key => $value) {

                $transaction_reference_id = Str::random(12) . time();
                $data[] = [
                    'transaction_reference_id' => $transaction_reference_id,
                    'user_id' => Auth::id(),
                    'paid_for' => $value,
                    'amount_paid' => $request->payment['amount'],
                    'expected_amount' => $request->payment['amount'] * count($request->selectedApplicant),
                    'transaction_date' => Carbon::now(),
                    'batch_id' => $batch_id,
                    'payment_schedule_id' => $request->payment['id']
                ];
            }

            NewTransaction::insert($data);
            $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);

            $data = [];
            $data['request_id'] =  $batch_id;
            $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
            $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
            $data['customer_id'] = Auth::user()->id;
            $data['amount'] =  $request->payment['amount'] * count($request->selectedApplicant);
            $data['customer_fname'] = Auth::user()->fname;
            $data['customer_lname'] = Auth::user()->lname;
            $data['pay_type'] = $request->payment['payment_name']['name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'];
            $data['schedule'] = $request->payment;
            $data['public_key'] = config('skoolPay.keys.public');
            $data['private_key'] = config('skoolPay.keys.private');
            $data['merchant_id'] = config('skoolPay.keys.merchant_id');
            $data['transaction_items'][] = [
                "item_description" => $request->payment['payment_name']['name'] . " for " . $request->payment['session']['session_name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'],
                "item_amount" => $request->payment['amount'] * count($request->selectedApplicant),
                "item_revenue_code" => $request->payment['payment_name']['revenue_code']
            ];
            $data['callback_url'] = config('bpms.url.ogmoest_callback') . "leaners_enrollment/bece/payment/callback";
            $data['hash_type'] = 'sha256';
            $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";

            $data['hash_string'] = "request_id={$data['request_id']}"
                . "&callback_url={$data['callback_url']}"
                . "&customer_email={$data['customer_email']}"
                . "&customer_phone={$data['customer_email']}"
                . "&customer_first_name={$data['customer_fname']}"
                . "&customer_first_name={$data['customer_lname']}"
                . "&public-key={$data['public_key']}";
            $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);

            // return Inertia::render('LearnersEnrollment/ResultPay', ['data' => $data]);
            return  $data;
            // }
            // else {
            //     return  response()->json(['status' => false, 'message' => "Payment Schedule is not set for this admission"], 500);
            // }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}
