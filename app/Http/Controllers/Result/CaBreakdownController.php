<?php

namespace App\Http\Controllers\Result;

use App\Http\Controllers\Controller;
use App\Models\ClassSchool;
use App\Models\CourseRegistration;
use App\Models\Programme;
use App\Models\Registration;
use App\Models\ResultGrade;
use App\Models\ResultMarksConfiguration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CaBreakdownController extends Controller
{
    //  render cascores page
    public function view_cascores($id = null, $sessterm = null)
    {
        if (is_null($id)) {
            $id = Auth::user()->id;
        }

        $ses_term = getActiveSessionTerm();
        $ses_term_id = $ses_term->id;

        if (!is_null($sessterm)) {
            $ses_term_id = $sessterm;
        }

        // $schoolDetails = SubSchool::where('id', $subschid)->first();

        $student_class = Registration::without(['user', 'school', 'subjects'])->where(['user_id' => $id, 'session_term_id' =>  $ses_term_id])->first();
        $class_desc = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                                ->join('classes as c', 'c.id', 'cp.classes_id')
                                ->where('class_schools.id', $student_class->class_school_id)
                                ->first();
        $grades = ResultGrade::where(['division_id' => $class_desc->division_id, 'session_term_id' => $ses_term_id])->get();

        $user = DB::table('users as u')
            ->join('registrations as sr', 'sr.user_id', '=', 'u.id')
            ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('u.userid as user_id', 'u.fname', 'u.lname', 'u.mname', 'u.phone', 'u.image', 'u.id as u_id', 'c.name as class_name',
                    'cd.name as arm_name', 'cp.programme_id')
            ->where(['u.id' => $id, 'sr.session_term_id' => $ses_term_id])
            ->first();
        $prog = Programme::where('id', $user->programme_id)->first();
        $result_marks_config = ResultMarksConfiguration::where('session_term_id', $ses_term_id)
            ->where('division_id', $prog->division_id)->first();

        return Inertia::render('Result/CaScores/Index', [
            'user' => $user, 'grades' => $grades, 'resultConfig' => $result_marks_config,
            'sessTermId' => $ses_term_id
        ]);
    }

    //  fetch student registered courses
    public function fetch_registered_courses($id = null, $ses_term = null, $caTyp = null)
    {
        if (is_null($id)) {
            $id = Auth::user()->id;
        }
        if (is_null($ses_term)) {
            $ses_term = getActiveSessionTerm()->id;
        }

        $studentReg = Registration::without(['user', 'school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                                    ->where(['user_id' => $id, 'session_term_id' => $ses_term])->first();
        $marksConfigStructure = DB::table('result_marks_configurations as rm')
            ->join('divisions as d', 'rm.division_id', '=', 'd.id')
            ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
            ->where(['session_term_id' => $ses_term, 'prog.id' => $studentReg->programme_id])->first();
        $default_ca_content = json_decode($marksConfigStructure->ca_content, true);

        $courses = CourseRegistration::join('subjects as s', 's.id', '=', 'course_registrations.subject_id')
            ->leftjoin('results as r', 'r.course_reg_id', '=', 'course_registrations.id')
            ->select('r.*', 'course_registrations.id as id', 's.*')
            ->where(['r.user_id' => $id, 'course_registrations.session_term_id' => $ses_term])
            ->get();

        //loop each record to serialize ca
        // this is just to make the ca come out in an array format for easy manipulation
        foreach ($courses as $rep) {
            $rep->ca = json_decode($rep->ca, true);
        }


        $count = 0; //this variable will be used to count the number of courses a student offers out of all registered courses
        $allTotal = 0; //sum of all total score of the student
        $avg = 0; //this variable will be used to calculate the average score of the student. all total score divided by $count

        // loop through the number of registered courses of the student
        foreach ($courses as $key => $value) {
            $total = 0;
            if (!$value['ca']) {
                $value['ca'] = $default_ca_content[$caTyp];
            } else {
                $ca = $value['ca'][$caTyp];
                $status = false;
                foreach ($ca['entities'] as  $ent) {
                    if (isset($ent['score'])) {
                        $total += $ent['score'];
                        $status = true;
                    }
                }

                if ($status) {
                    $count++;
                }

                $ca['total'] = $total;
                $ca['percent'] = ($total / $ca['max_score']) * 100;
                $ca['grade'] = getGrade($ca['percent'], $marksConfigStructure->division_id, $ses_term);
                $allTotal += $ca['total'];
                $value['ca'] = $ca;
            }
        };

        $avg = ($count > 0) ? round($allTotal / $count, 2) : 0;

        return ['courses' => $courses, 'average' => $avg, 'total' => round($allTotal, 2), 'ca_content' => $default_ca_content[$caTyp]];
    }

    public function calculateAllCa($entities)
    {

        $calculated = 0;
        if(isset($entities['entities'])){
            foreach ($entities['entities'] as $key => $value) {
                if (isset($value['score']) && is_numeric($value['score'])) {
                    $calculated += $value['score'];
                }
            }
            return $calculated;
        }
        return 0;
    }
}
