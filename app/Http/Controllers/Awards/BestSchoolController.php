<?php

namespace App\Http\Controllers\Awards;

use App\Http\Controllers\Controller;
use App\Models\BestSchool;
use App\Models\BestSchoolAward;
use App\Models\Award;
use App\Models\School;
use App\Models\StateLga;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BestSchoolController extends Controller
{
    public function index()
    {
       return Inertia::render('Awards/ManageAwardsAndApplicants/BestSchool/Index');
    }
    public function get_origin_state_lgas(Request $request)
    {
        return response()->json(['status' => true, 'data' =>  StateLga::select('*')->where('state_id', $request->state_of_origin)->get()]);
    }
    public function get_paginated_schools(Request $request)
    {
        return response()->json(['status' => true, 'data' =>  School::select('*')->where('state_lga_id', $request->lga)->get()]);
    }
    public function submit_section_a(Request $request){
        $logged_in_sch = request('sch_id');
        $session = getActiveSessionTerm();
        $session_id = $session->session_id;
        $awardId=awardTypeId('Best School', $session_id);
        // $awardId=3;
        if($awardId == null) {
            return response('Award not active', 519);
        }
        $students = Student::select(DB::raw("count(IF(users.sex ='male',1,NULL))as total_male, count(IF(users.sex ='female',1,NULL))as total_female"))
        ->join('users', 'users.id', 'students.user_id')
        ->where(['students.school_id'=> $logged_in_sch])
        ->first();
        $teachers = Teacher::select(DB::raw("count(IF(users.sex ='male',1,NULL))as total_male, count(IF(users.sex ='female',1,NULL))as total_female"))
        ->join('users', 'users.id', 'teachers.user_id')
        ->where(['teachers.school_id'=> $logged_in_sch, 'teachers.type'=>'teaching'])
        ->first();

        $non_teaching = Teacher::select(DB::raw("count(IF(users.sex ='male',1,NULL))as total_male, count(IF(users.sex ='female',1,NULL))as total_female"))
        ->join('users', 'users.id', 'teachers.user_id')
        ->where(['teachers.school_id'=> $logged_in_sch, 'teachers.type'=>'non_teaching'])
        ->first();
        // dd($non_teaching->total_male, $non_teaching->total_female);

        try{
            
            $apply_for_award = BestSchoolAward::firstOrNew(['sch_id' => $logged_in_sch, 'session' => $session_id]);
            $apply_for_award->award_type_id = $awardId->award_type_id;
            $apply_for_award->sch_id = request('sch_id');
            $apply_for_award->session = $session_id;
            $apply_for_award->sch_name = request('sch_name');
            $apply_for_award->sch_address = request('sch_address');
            $apply_for_award->longitude = request('longitude');
            $apply_for_award->latitude = request('latitude');
            $apply_for_award->sch_lga_id = request('sch_lga_id');
            $apply_for_award->years_of_experience = request('years_of_exp');
            $apply_for_award->sch_type = request('sch_type');
            $apply_for_award->state_division = request('state_division');
            $apply_for_award->phone_no = request('phone_no');
            $apply_for_award->email = request('email');
            $apply_for_award->total_male_student = $students->total_male;
            $apply_for_award->total_female_student = $students->total_female;
            $apply_for_award->total_male_teaching = $teachers->total_male;
            $apply_for_award->total_female_teaching = $teachers->total_female;
            $apply_for_award->total_male_non_teaching = $non_teaching->total_male;
            $apply_for_award->total_female_non_teaching = $non_teaching->total_female;
            $apply_for_award->exposed_teacher = request('exposed_teacher');
            $apply_for_award->award_recognition = request('award_recognition');
            $apply_for_award->contribution_to_community = request('contribution_to_community');
            $apply_for_award->sch_philosophy = request('sch_philosophy');
            $apply_for_award->philosophy_influence = request('philosophy_influence');
            $apply_for_award->why_consider_you = request('why_consider_you');
            $apply_for_award->save();
        }catch(\Exception $e){
            return $e->getMessage();
        }
        if ($apply_for_award) return response('Application Successfully Created', 200);
        return response('Unable to Apply', 500);

    }
    public function submit_section_b(Request $request){
        //getting School Id
        $sch_id = $request->user()->teacher->school_id;
        $awardTypeId = 3;
        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'best_school_awards.award_type_id')
        ->where([
            'school_id'=> $sch_id,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }

        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'docx'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format', 405);
        }

        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;
        $check = BestSchoolAward::where(['sch_id'=> $sch_id, 'session'=> getActiveSessionTerm()->session_id])->update([
            'essay' => $url,
            'essay_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function get_user_data(Request $request){
        // $awardTypeId = $request->awardTypeId;
        $authId=auth()->user()->id;
        // dd($authId);
        $teacher = Teacher::select('*')->where('user_id', $authId)->first();

        $active_session = getActiveSessionTerm()->session_id;
        if ($request->input("filters.ses_id") != null) {
            $active_session = $request->input("filters.ses_id");
        }
        $awardApplicants = BestSchoolAward::select('*')
        ->where(['sch_id'=> $teacher->school_id, 'session'=> $active_session]);
        if ($request->has("filters")) {
            if (!is_null($request->input("filters.ses_id"))) {
                $awardApplicants->where('best_school_awards.session', 'LIKE', '%' . $request->input("filters.ses_id") . '%');
            }
        }
        $data = $awardApplicants ->first();
        return response()->json(['status' => true, 'data' => $data]);




        // $authId=auth()->user()->id;
        // $active_session = getActiveSessionTerm();
        // dd($teacher->school_id);
        return response()->json(['status' => true, 'data' =>  BestSchoolAward::select('*')->where(['sch_id'=> $teacher->school_id, 'session'=> $active_session->session_id])->first()]);
    }
    public function historyUpload(Request $request){
        $authId=auth()->user()->id;
        $teacher = Teacher::select('*')->where('user_id', $authId)->first();
        $sch_id = $teacher->school_id;

        $awardTypeId = 3;
        $awardApplicants = BestSchoolAward::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'best_school_awards.award_type_id')
        ->where([
            'sch_id'=> $sch_id,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }

        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'docx'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format', 405);
        }
        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;
        $check = BestSchoolAward::where(['sch_id'=> $sch_id, 'session'=> getActiveSessionTerm()->session_id])->update([
            'history' => $url,
            'history_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function uploadAward(Request $request){
        $authId=auth()->user()->id;
        $teacher = Teacher::select('*')->where('user_id', $authId)->first();
        $sch_id = $teacher->school_id;

        $awardTypeId = 3;
        $awardApplicants = BestSchoolAward::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'best_school_awards.award_type_id')
        ->where([
            'sch_id'=> $sch_id,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }

        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'jpeg', 'jpg', 'png', 'docx'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format', 405);
        }
        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;
        $check = BestSchoolAward::where(['sch_id'=> $sch_id, 'session'=> getActiveSessionTerm()->session_id])->update([
            'awards_or_recommendation' => $url,
            'awards_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function uploadProspectus(Request $request){
        $authId=auth()->user()->id;
        $teacher = Teacher::select('*')->where('user_id', $authId)->first();
        $sch_id = $teacher->school_id;

        $awardTypeId = 3;
        $awardApplicants = BestSchoolAward::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'best_school_awards.award_type_id')
        ->where([
            'sch_id'=> $sch_id,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }

        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'jpg', 'jpeg', 'png'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format', 405);
        }
        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;
        $check = BestSchoolAward::where(['sch_id'=>$sch_id, 'session'=> getActiveSessionTerm()->session_id])->update([
            'prospectus' => $url,
            'prospectus_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function uploadInfrastructure(Request $request){
        $authId=auth()->user()->id;
        $teacher = Teacher::select('*')->where('user_id', $authId)->first();
        $sch_id = $teacher->school_id;

        $awardTypeId = 3;
        $awardApplicants = BestSchoolAward::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'best_school_awards.award_type_id')
        ->where([
            'sch_id'=> $sch_id,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }

        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'jpg', 'jpeg', 'png'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format. Upload in "jpg", "png", "pdf", "jpeg" format', 405);
        }
        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;
        $check = BestSchoolAward::where(['sch_id'=> $sch_id, 'session'=> getActiveSessionTerm()->session_id])->update([
            'infrastructure' => $url,
            'infrastructure_file_name' => $file_name
        ]);
        // dd($check);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function uploadStaffList(Request $request){
        $authId=auth()->user()->id;
        $teacher = Teacher::select('*')->where('user_id', $authId)->first();
        $sch_id = $teacher->school_id;

        $awardTypeId = 3;
        $awardApplicants = BestSchoolAward::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'best_school_awards.award_type_id')
        ->where([
            'sch_id'=> $sch_id,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }

        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'docx'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format. Upload in "pdf" or "docx" format', 405);
        }
        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;
        $check = BestSchoolAward::where(['sch_id'=>$sch_id, 'session'=> getActiveSessionTerm()->session_id])->update([
            'staff_list' => $url,
            'staff_list_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function uploadTimeTable(Request $request){
        $authId=auth()->user()->id;
        $teacher = Teacher::select('*')->where('user_id', $authId)->first();
        $sch_id = $teacher->school_id;

        $awardTypeId = 3;
        $awardApplicants = BestSchoolAward::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'best_school_awards.award_type_id')
        ->where([
            'sch_id'=> $sch_id,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }

        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'docx'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format. Upload in "pdf" or "docx" format', 405);
        }
        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;
        $check = BestSchoolAward::where(['sch_id'=> $sch_id, 'session'=> getActiveSessionTerm()->session_id])->update([
            'time_table' => $url,
            'time_table_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function submit_score(Request $request){
        $score = (int)$request->details;
        $sch_id = $request->sch_id;
        $Session = getActiveSessionTerm()->session_id;
        // $Session = $request->session;
        // dd($score, $sch_id, $Session);
        $update_score = BestSchoolAward::where(['sch_id'=> $sch_id, 'session' => $Session])->update([
            'scores' => $score
        ]);
         if ($update_score) {
             return response()->json(['success' => 'You have Scored the Applicant']);
         }
     }
     public function get_sch_analytics(Request $request){
        $total_bestSchool_applicants = BestSchoolAward::select('*')->where('best_school_awards.award_type_id', 3)->get();
        $total_applicants = count($total_bestSchool_applicants);
        $total_untreated_applicants = BestSchoolAward::select('*')->where(['best_school_awards.award_type_id'=> 3, 'best_school_awards.scores' => null])->get();
        $total_untreated = count($total_untreated_applicants);
        $total_treated_applicants = BestSchoolAward::select('*')->where(['best_school_awards.award_type_id'=> 3])->where('best_school_awards.scores', '!=', null)->get();
        $total_treated = count($total_treated_applicants);
        $primary = BestSchoolAward::select('school_type_id')->join('schools', 'schools.id', 'best_school_awards.sch_id')->where('schools.school_type_id', 1)->count();
        $junior = BestSchoolAward::select('school_type_id')->join('schools', 'schools.id', 'best_school_awards.sch_id')->where('schools.school_type_id', 2)->count();
        $senior = BestSchoolAward::select('school_type_id')->join('schools', 'schools.id', 'best_school_awards.sch_id')->where('schools.school_type_id', 3)->count();
        $combined = BestSchoolAward::select('school_type_id')->join('schools', 'schools.id', 'best_school_awards.sch_id')->where('schools.school_type_id', 4)->count();
        // dd($combined);
        return response()->json([
            'total_applicants' => $total_applicants,
            'total_untreated' => $total_untreated ,
            'total_treated' => $total_treated,
            'primary' => $primary,
            'junior' => $junior,
            'senior' => $senior,
            'combined' => $combined,
        ], 200);

    }
    public function check_upload_status(){
        $awardType = 3;
        $authId=auth()->user()->id;
        $teacher = Teacher::select('*')->where('user_id', $authId)->first();
        $sch_id = $teacher->school_id;
        // $auth_user = auth()->user()->id;
        $active_session = getActiveSessionTerm()->session_id;
        

        $check_status=BestSchoolAward::select('*')->join('award_sessions', 'award_sessions.award_type_id', 'best_school_awards.award_type_id')
        ->where(['sch_id'=> $sch_id,'award_sessions.award_type_id'=> $awardType, 'session'=> $active_session])
        ->first();
        // dd($check_status->essay, $check_status->essay_file_name);
        if ($check_status) {
            return response()->json(['data' => $check_status],200);
        }
    }
}
