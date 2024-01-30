<?php

namespace App\Http\Controllers\Result;

use App\Http\Controllers\Controller;
use App\Models\ClassDescription;
use App\Models\Result;
use App\Models\School;
use App\Models\SessionTerm;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ResultConsiderationController extends Controller
{
    // Render result consideration Page
    public function index()
    {
        return Inertia::render('Result/ConsiderResult/Index');
    }

    //  fetch uploaded score to consider
    public function fetch_uploaded_scores(Request $request)
    {
        // Auth::user()->teacher->school_id
        $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                        ->leftJoin('appointments as ap', function ($join) use ($request) {
                            $join->on('ap.user_id', 'users.id');
                            $join->on('ap.session_term_id', DB::raw($request->input('filters.sessionTermID')));
                        })
                        ->where('tch.user_id', Auth::user()->id)
                        ->first();


        $results = DB::table('results as rs')
                    ->join('users as u','u.id','=','rs.user_id')
                    ->join('course_registrations as cr','cr.id','=','rs.course_reg_id')
                    ->join('registrations as sr','sr.id','=','cr.registration_id')
                    ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('subject_teachers as ss', function ($join){
                        $join->on('ss.subject_id','=','cr.subject_id');
                        $join->on('ss.class_school_id','=','sr.class_school_id');
                        $join->on('ss.session_term_id', 'cr.session_term_id');
                    })
                    ->select('rs.*','u.userid','u.fname','u.lname','u.mname','u.phone','u.image','u.id as u_id',
                                'ss.id as ssid','ss.programme_id as prog_id')
                    ->where([
                                'cr.session_term_id' => $request->input('filters.sessionTermID'),
                                'cr.subject_id' => $request->input('filters.selectedSubj'),
                                'cs.class_description_id' => $request->input('filters.classDescId'),
                                'cs.school_id' => $request->input('filters.schoolId'),
                                'rs.submit_status' => 'submitted',
                    ]);
        if ($user->is_school_admin == 'yes') {
            if (count($results->get()) > 0) {
                // $results->where('rs.spa_approval', '!=', 'approved');
                return response()->json(['message' => '', 'results' => $results->get()]);
            } else {
                return response()->json(['message' => 'Scores not yet uploaded or submitted by subject teacher', 'results' => $results->get()]);
            }
        }

        if ($user->position_id == 1) {
            if (count($results->get()) > 0) {
                // $results->where('rs.principal_approval', '!=', 'approved');
                return response()->json(['message' => '', 'results' => $results->get()]);
            } else {
                return response()->json(['message' => 'Scores not yet approved by SPA', 'results' => $results->get()]);
            }
        }
    }

    // change scores status
    public function change_consideration_status(Request $request)
    {
        $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                        ->where('tch.user_id', Auth::user()->id)
                        ->first();

        $subject = Subject::where('id', $request->input('filter.selectedSubj'))->first()->subject_name;
        $class = ClassDescription::join('class_programmes as cp', 'class_descriptions.class_programme_id', 'cp.id')
                                    ->join('classes as cls', 'cls.id', 'cp.classes_id')
                                    ->join('programmes as prog', 'prog.id', 'cp.programme_id')
                                    ->select('cls.*', 'class_descriptions.name as armname', 'prog.name as programme_name')
                                    ->where('class_descriptions.id', $request->input('filter.classDescId'))
                                    ->first();
        $school = School::where('id', $request->input('filter.schoolId'))->first()->school_name;
        $sessterm = SessionTerm::join('sessions as ss', 'ss.id', 'session_terms.session_id')
                                ->join('terms as trm', 'trm.id', 'session_terms.term_id')
                                ->where('session_terms.id', $request->input('filter.sessionTermID'))
                                ->first();

        if ($user->is_school_admin == 'yes' && $user->position == NULL) {
            if ($request->input('status') == 'approved') {
                foreach ($request->input('results') as $key => $result) {
                    $result = Result::where('id', $result['id'])
                    ->update([
                        'spa_approval' => $request->input('status'),
                    ]);
                }
                activity()
                    ->withProperties([
                        'Subject' => $subject,
                        'Class' => $class->name. ' ' . $class->armname,
                        'Programme' => $class->programme_name
                    ])
                    ->log('Approved uploaded Scores for '. $class->name. ' ' . $class->armname. ' at ' .
                            $school . ' for ' . $sessterm->session_name.' - '. $sessterm->term_name);
            }

            if ($request->input('status') == 'dissapproved') {
                foreach ($request->input('results') as $key => $result) {
                    $result = Result::where('id', $result['id'])
                    ->update([
                        'spa_approval' => $request->input('status'),
                        'submit_status' => 'pending'
                    ]);
                }
                activity()
                    ->withProperties([
                        'Subject' => $subject,
                        'Class' => $class->name. ' ' . $class->armname,
                        'Programme' => $class->programme_name
                    ])
                    ->log('Dissapproved uploaded Scores for '. $class->name. ' ' . $class->armname. ' at ' .
                            $school . ' for ' . $sessterm->session_name.' - '. $sessterm->term_name);
            }
        }

        if (isCurrentHeadOfSchool()) {
            if ($request->input('status') == 'approved') {
                foreach ($request->input('results') as $key => $result) {
                    $result = Result::where('id', $result['id'])
                    ->update([
                        'principal_approval' => $request->input('status'),
                    ]);
                }
                activity()
                    ->withProperties([
                        'Subject' => $subject,
                        'Class' => $class->name. ' ' . $class->armname,
                        'Programme' => $class->programme_name
                    ])
                    ->log('Approved uploaded Scores for '. $class->name. ' ' . $class->armname. ' at ' .
                            $school . ' for ' . $sessterm->session_name.' - '. $sessterm->term_name);
            }

            if ($request->input('status') == 'dissapproved') {
                foreach ($request->input('results') as $key => $result) {
                    $result = Result::where('id', $result['id'])
                    ->update([
                        'principal_approval' => $request->input('status'),
                        'spa_approval' => $request->input('status'),
                        'submit_status' => 'pending'
                    ]);
                }
                activity()
                    ->withProperties([
                        'Subject' => $subject,
                        'Class' => $class->name. ' ' . $class->armname,
                        'Programme' => $class->programme_name
                    ])
                    ->log('Dissapproved uploaded Scores for '. $class->name. ' ' . $class->armname. ' at ' .
                            $school . ' for ' . $sessterm->session_name.' - '. $sessterm->term_name);
            }
        }

        return $result;
    }
}
