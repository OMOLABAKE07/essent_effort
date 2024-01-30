<?php

namespace App\Http\Controllers\ScriptDistribution;

use App\Http\Controllers\Controller;
use App\Models\SchoolProgrammeSubject;
use App\Models\SchScriptDistribution;
use App\Models\SpaScriptDistribution;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SpaMappingController extends Controller
{
    public function index()
    {
       return Inertia::render('ScriptDistribution/spa_listing/Index');
    }
    public function insert_subjects(Request $request)
    {   
        $attached_sch = $request->filters['sch_id'];
        $session_id = $request->filters['ses_id'];
        // $loggedInSchool =auth()->user()->teacher->school_id;
        // dd($session_id,$attached_sch);

        $getBeceSubjects = Subject::select('*')->where(['division_id'=> 4])->get();
        $spa_subjects = SpaScriptDistribution::where(['session_id' => $session_id, 'allocated_sch_id'=>$attached_sch])->get();
        // dd($spa_subjects);
        if (count($spa_subjects) < 1) {
            // $spa_subjects = new SpaScriptDistribution;
            foreach ($getBeceSubjects as $key => $value) {
                // dd($value['id']);
                $zeo_schools = SpaScriptDistribution::create([
                    'session_id'=>$session_id,
                    'subject_id'=>$value['id'],
                    'allocated_sch_id' => $attached_sch
                ]);
            }
        }
    }
    public function get_mapped_schs(Request $request)
    {
        // dd($request->input("filters.ses_id"));
        $mappedSchs= SchScriptDistribution::select('*')->where('session', $request->input("filters.ses_id"))->with('zeoSchools')->get();
        $loggedInSchool =auth()->user()->teacher->school_id;
        // dd($loggedInSchool);

        $fetchedMappedSch=[];
        if ($mappedSchs != null) {
            foreach ($mappedSchs as $key => $value) {
                // dd($value);
                if ($value['school_id'] == $loggedInSchool) {
                    $fetchedMappedSch[]= ['school_id'=> $value['mapped_sch_id'],'sch_name'=> $value['allocatedSchools']['school_name']]  ;
                }
            }
        }
        // dd($fetchedMappedSch);
        return response()->json(['status' => true, 'data' => $fetchedMappedSch]);
    }
    public function get_auth_spa_sub(Request $request)
    {
        $list_of_subjects = SpaScriptDistribution::where(['session_id' => $request->input("filters.ses_id"), 'allocated_sch_id' =>$request->input("filters.sch_id")])->with('spaSubjects')->paginate(20);
        return response()->json(['status' => true, 'data' => $list_of_subjects]);

    }
    
    public function get_teachers(Request $request)
    {
        $loggedInSchool =auth()->user()->teacher->school_id;
        $getSchools = Teacher::where('school_id', $loggedInSchool)
        ->join('users', 'users.id', 'teachers.user_id')->get();
        return response()->json(['status' => true, 'data' => $getSchools]);
    }
    public function submit_spa_mapping(Request $request){
        // dd($request->all());
        $session_id = $request->filters['ses_id'];
        $allocated_sch_id = $request->filters['sch_id'];
        $mapped_teachers = $request->mapped_teachers['data'];
        // dd($mapped_teachers);

        foreach ($mapped_teachers as $key => $value) {
            if (isset($value['mapped_teacher_id'])) {
                $map_sch = SpaScriptDistribution::where(['session_id' => $session_id, 'allocated_sch_id'=>$allocated_sch_id, 'subject_id'=>$value['spa_subjects']['id']])->update([
                    'mapped_teacher_id' => $value['mapped_teacher_id']
                ]);
            }
        }
        if($mapped_teachers) {
            foreach ($mapped_teachers as $key => $value) {
                if (isset($value['mapped_teacher_id'])) {
                    $allocated_subject = Subject::where('id',$value['subject_id'])->first()->subject_name;
                    $teacher = User::where('id',$value['mapped_teacher_id'])->first();
                    $mapped_teacher= $teacher->fname.' '.$teacher->mname.' '.$teacher->lname;
                    $messg= auth()->user()->fname . " " .auth()->user()->mname . " " . auth()->user()->lname . " allocated " . $allocated_subject . " to ". $mapped_teacher." for BECE script marking and upload.";
                    activity()
                    ->withProperties([
                        'allocated_subject' => $allocated_subject,
                        'mapped_teacher' => $mapped_teacher
                    ])
                    ->log($messg);
                }
                
            }
            return response("Operation successful", 201);
        }

        if ($map_sch) return response('Mapped Successfully', 200);
        return response('Unable to map School please try again later', 500);         
    }
}
