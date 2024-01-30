<?php

namespace App\Http\Controllers\Result;

use App\Http\Controllers\Controller;
use App\Models\ClassSchool;
use App\Models\CourseRegistration;
use App\Models\ProgrammeSubject;
use App\Models\Registration;
use App\Models\Result;
use App\Models\ResultEdit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ResultEditController extends Controller
{
    //view result edit tiles
    public function result_editor_tiles()
    {
        return Inertia::render('Result/ResultEditor/Index');
    }

    //view edit result page
    public function ViewEditResult()
    {
        return Inertia::render('Result/ResultEditor/EditResult');
    }

    //  edited result page for admin
    public function edited_result_index()
    {
        return Inertia::render('Result/ResultEditor/EditedResult');
    }

    //  Treated result page for admin
    //view already treated result page
    public function view_treated_scores_index()
    {
        return Inertia::render('Result/ResultEditor/ViewTreated');
    }

    //  fetch subjects
    public function fetch_subjects(Request $request)
    {
        $sess_term_id = $request->sesterm_id;
        $prog_id = $request->progId;
        $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                        ->where('tch.user_id', Auth::user()->id)
                        ->first();

        if($user->is_school_admin == 'yes'){
            $data = ClassSchool::join('subject_teachers as stf_subj', 'class_schools.id', 'stf_subj.class_school_id')
                                    ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                                    ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                                    ->join('programme_subjects as ps', 'ps.subject_id', 'stf_subj.subject_id')
                                    ->join('subjects', 'subjects.id', 'ps.subject_id')
                                    ->where(['stf_subj.session_term_id' => $sess_term_id, 'ps.programme_id' => $prog_id])
                                    ->groupBy('subjects.id')
                                    ->get();
        }else if ($user->type == 'teaching' && $user->is_school_admin == 'no'){
            $data = ClassSchool::join('subject_teachers as stf_subj', 'class_schools.id', 'stf_subj.class_school_id')
                                ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                                ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                                ->join('programme_subjects as ps', 'ps.subject_id', 'stf_subj.subject_id')
                                ->join('subjects', 'subjects.id', 'ps.subject_id')
                                ->where(['stf_subj.user_id' => $user->user_id,
                                        'class_schools.school_id' => Auth::user()->teacher->school_id,
                                        'stf_subj.session_term_id' => $sess_term_id,
                                        'ps.programme_id' => $prog_id])
                                ->groupBy('subjects.id')
                                ->get();
        }
        return response()->json(['status' => true, 'data' => $data]);
    }

    // function to search user.......Returns 5 users at a time
    public function search_user(Request $request)
    {
        // dd($request->input('filters.subject_id'));
        // $user =[];

        if (!is_null($request->input('filters.query'))) {
            $searchData = $request->input('filters.query');

        $crs = DB::table('course_registrations as cr')
                    ->join('registrations as r', 'r.id', 'cr.registration_id')
                    ->join('users as u', 'u.id','r.user_id')
                    ->where(['cr.subject_id'=> $request->input('filters.subject_id'),
                    'cr.session_term_id'=> $request->input('filters.sessionTermID'),
                    ]);


        if ($searchData) {
            $crs->where(function ($query) use ($searchData) {
                $query->where('mname', 'like', "%$searchData%")
                ->orWhere('lname', 'like', "%$searchData%")
                ->orWhere('fname', 'like', "%$searchData%")
                    ;
            });
        }
        return ($crs->orderBy('lname', 'asc')
        ->limit(5)->get());
        }
    }

    // get student details
    public function fetch_student_details($id)
    {
        $students = User::where('id', $id)->first();
        return $students;
    }

    //  get result CA type
    public function getCaType(Request $request)
    {
        $class_description = Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                                        ->where(['registrations.session_term_id'=> $request->input('filter.sessionTermID'),
                                                'registrations.user_id'=> $request->input('filter.studentID') ])
                                        ->first()->class_description_id;

        $result_marks_config = DB::table('class_descriptions as cd')
                                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                                    ->join('programmes as p', 'p.id','=','cp.programme_id')
                                    ->join('divisions as d', 'p.division_id','=','d.id')
                                    ->join('result_marks_configurations as rmc', 'rmc.division_id','=','d.id')
                                    ->where(['cd.id'=>$class_description, 'rmc.session_term_id'=>$request->input('filter.sessionTermID')])
                                    ->get();

        return $result_marks_config;
    }

    //  get student result
    public function getStudentResult(Request $request)
    {
        $courseRegID = CourseRegistration::join('registrations as r', 'course_registrations.registration_id', 'r.id')
                                        ->select('course_registrations.*')
                                        ->where(['r.user_id'=> $request->input('filter.studentID'),
                                                'course_registrations.subject_id'=> $request->input('filter.subject_id'),
                                                'course_registrations.session_term_id'=> $request->input('filter.sessionTermID')])
                                        ->first();
        if ($courseRegID) {
            $result = DB::table('results as rs')
                        ->join('users as u','u.id','=','rs.user_id')
                        ->select('rs.*','u.userid','u.fname','u.lname','u.mname','u.phone','u.image','u.id as u_id')

                        ->where(['rs.user_id'=> $request->input('filter.studentID'),
                        'rs.course_reg_id'=> $courseRegID->id,
                        'rs.session_term_id'=> $request->input('filter.sessionTermID')])
                        ->get();
                // foreach($result as $rep){
                //     $rep->ca = json_decode($rep->ca,true);
                // }
        }else{
            $result = [];
        }

        return $result;
    }

    //  edit student scores
    public function editResult(Request $request)
    {
        $result = Result::where('id',$request->result['id'])->first();

        $old_ca = json_decode($result->ca, true);

        if ($request->category == 'ca') {
            $replace = array_replace($old_ca[$request->caType]['entities'] , $request->caBreakDown);
            $old_ca[$request->caType]['entities'] = $replace;

            $edit_result = ResultEdit::firstOrNew([
                'result_id' => $request->result['id'],
                'student_id' => $student_id,
                'course_reg_id' => $course_reg_id,
                'session_term_id' => $session_term_id,
                'edited_by' => Auth::user()->id,
                'old_ca' => $result->ca,
                'old_exam_score' => $result->exam_score,
            ]);

            $edit_result->new_exam_score = $request->result['exam_score'];
            $edit_result->status = 'pending';
            $edit_result->new_ca = json_encode($old_ca);
            $edit_result->save();
        }else{
            $edit_result = ResultEdit::firstOrNew([
                'result_id' => $request->result['id'],
                'student_id' => $student_id,
                'course_reg_id' => $course_reg_id,
                'session_term_id' => $session_term_id,
                'edited_by' => Auth::user()->id,
                'old_ca' => $result->ca,
                'old_exam_score' => $result->exam_score,
            ]);

            $edit_result->new_exam_score = $request->result['exam_score'];
            $edit_result->status = 'pending';
            if ($edit_result->new_ca == null) {
                $edit_result->new_ca = $result->ca;
            }
            $edit_result->save();

        }
        activity()
                ->log('Edited '.$request->result['fname'].' '.$request->result['fname'].' '. 'result');
    }

    //  create new score for student
    public function create_new_score(Request $request)
    {
        $student_id = $request->input('filter.studentID');
        $ses_term_id = $request->input('filter.sessionTermID');
        $courseRegID = CourseRegistration::join('registrations as r', 'r.id', 'course_registrations.registration_id')
                                            ->where(['r.user_id'=> $request->input('filter.studentID'),
                                            'course_registrations.subject_id'=> $request->input('filter.subject_id'),
                                            'course_registrations.session_term_id'=> $request->input('filter.sessionTermID')])
                                            ->first()->id;

        $old_ca = $request->input('result');

        if ($request->input('filtered.category') == 'ca') {
            $replace = array_replace($old_ca[$request->caType]['entities'] , $request->caBreakDown);

            $old_ca[$request->caType]['entities'] = $replace;

                $edit_result = ResultEdit::firstOrNew([
                    'edited_by' => Auth::user()->id,
                    'student_id'=> $student_id,
                    'session_term_id' => $ses_term_id,
                    'course_reg_id' => $courseRegID,
                ]);
                if ($edit_result->new_ca == null) {
                    $edit_result->new_ca = json_encode($old_ca);
                }else{
                    $old_ca = json_decode($edit_result->new_ca, true);

                    $replace = array_replace($old_ca[$request->caType]['entities'] , $request->caBreakDown);
                    $old_ca[$request->caType]['entities'] = $replace;
                    $edit_result->new_ca = json_encode($old_ca);

                }

                $edit_result->status = 'pending';
                $edit_result->type = 'new';
                $edit_result->save();
            }else{
            $edit_result = ResultEdit::firstOrNew([
                'edited_by' => Auth::user()->id,
                'student_id'=> $student_id,
                'session_term_id' => $ses_term_id,
                'course_reg_id' => $courseRegID,
            ]);

            $edit_result->new_exam_score = $request->input('filtered.exam_score');
            $edit_result->status = 'pending';
            $edit_result->type = 'new';
            $edit_result->save();

        }
    }

    //  fetch edited scores
    public function fetch_edited_scores(Request $request)
    {
        $results = DB::table('result_edits as rs')
                        ->join('users as us','us.id','=','rs.edited_by')
                        ->join('users as st','st.id','=','rs.student_id')
                        ->join('course_registrations as cr','cr.id','=','rs.course_reg_id')
                        ->join('registrations as sr','sr.id','=','cr.registration_id')
                        ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                        ->join('subject_teachers as stf_subj', function ($join){
                            $join->on('stf_subj.subject_id', 'cr.subject_id');
                        })
                        ->select('rs.*','st.userid as st_user_id','st.fname as st_fname','st.lname as st_lname','st.mname as st_mname','st.image as st_image',
                        'st.id as st_id', 'stf_subj.id as allocation_id','us.userid as us_user_id','us.fname','us.lname','us.mname','us.image','us.id as us_id')
                        ->where(['rs.session_term_id' => $request->input('filters.sessionTermID'),
                                    'cr.subject_id' => $request->input('filters.selectedSubj'),
                                    'cs.class_description_id' => $request->input('filters.classDescId'),
                                    'rs.status'=>'pending'
                                    ])
                        ->whereNotNull('rs.new_ca')
                        ->groupBy('rs.id')
                        ->get();

        return $results;
    }

    //  get number of times scores for a subject and student has been changed
    public function fetch_edited_scores_statistics(Request $request)
    {
        $stats = ResultEdit::where(['session_term_id' => $request->input('result.session_term_id'), 'course_reg_id'=> $request->input('result.course_reg_id'),
                                    'student_id'=> $request->input('result.student_id') ])->count();

        return $stats;
    }

    //  consider edited scores
    public function consider_edited_scores(Request $request)
    {
        $result = Result::where('id', $request->input('results.result_id'))->first();
        $editedResult = ResultEdit::where('id', $request->input('results.id'))->first();

        if ($request->input('results.type') == 'edit') {
            if ($request->input('status') == 'approved') {
                if ($request->input('results.new_ca') != null && $request->input('results.new_exam_score') != null) {
                    $result->update([
                        'ca' => $request->input('results.new_ca'),
                        'exam_score' => $request->input('results.new_exam_score'),
                    ]);

                }elseif ($request->input('results.new_ca') == null) {
                    $result->update([
                        'exam_score' => $request->input('results.new_exam_score'),
                    ]);
                }elseif ($request->input('results.new_exam_score') == null) {
                    $result->update([
                        'ca' => $request->input('results.new_ca'),
                    ]);
                }
                $editedResult->update([
                    'status' => $request->input('status'),
                ]);

                activity()
                ->log('Approved an edited result for '. ' '.$request->input('results.fname'). ' '.$request->input('results.lname') );


            }else{
                $editedResult->update([
                    'status' => $request->input('status'),
                ]);
            }

        }else {
            if ($request->input('status') == 'approved') {
                $addResult = Result::create([
                    'user_id' => $request->input('results.student_id'),
                    'session_term_id' => $request->input('results.session_term_id'),
                    'course_reg_id' => $request->input('results.course_reg_id'),
                    'ca' => $request->input('results.new_ca'),
                    'exam_score' => $request->input('results.new_exam_score'),
                    'status' => 'approved',
                ]);

                $editedResult->update([
                    'status' => $request->input('status'),
                ]);

                activity()
                ->log('Approved an edited result for '. ' '.$request->input('results.fname'). ' '.$request->input('results.lname') );

            }else {
                $editedResult->update([
                    'status' => $request->input('status'),
                ]);
            }

        }

        return true;
    }

    //  fetch treated scores
    public function fetch_treated_scores(Request $request)
    {
        $results = DB::table('result_edits as rs')
                        ->join('users as us','us.id','=','rs.edited_by')
                        ->join('users as st','st.id','=','rs.student_id')
                        ->join('course_registrations as cr','cr.id','=','rs.course_reg_id')
                        ->join('registrations as sr','sr.id','=','cr.registration_id')
                        ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                        ->join('subject_teachers as stf_subj', function ($join){
                            $join->on('stf_subj.subject_id', 'cr.subject_id');
                        })
                        ->select('rs.*','st.userid as st_user_id','st.fname as st_fname','st.lname as st_lname','st.mname as st_mname','st.image as st_image',
                        'st.id as st_id', 'stf_subj.id as allocation_id','us.userid as us_user_id','us.fname','us.lname','us.mname','us.image','us.id as us_id')
                        ->where(['rs.session_term_id' => $request->input('filters.sessionTermID'),
                                    'cr.subject_id' => $request->input('filters.selectedSubj'),
                                    'cs.class_description_id' => $request->input('filters.classDescId'),
                                    ['rs.status', '!=', 'pending']
                                    ])
                        ->whereNotNull('rs.new_ca')
                        ->groupBy('rs.id')
                        ->get();
        return $results;
    }
}
