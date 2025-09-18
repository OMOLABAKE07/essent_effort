<?php

namespace App\Http\Controllers\AwardApi;

use App\Http\Controllers\Controller;
use App\Models\BestSchoolAward;
use App\Models\School;
use App\Models\StateLga;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EdutamsBestSchoolController extends Controller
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
        if($awardId == null) {
            return response('Award not active', 519);
        }

        $apply_for_award = BestSchoolAward::firstOrNew(['sch_id' => $logged_in_sch, 'session' => $session_id]);
        $apply_for_award->award_type_id = $awardId->id;
        $apply_for_award->sch_id = request('sch_id');
        $apply_for_award->session = $session_id;
        $apply_for_award->sch_name = request('sch_name');
        $apply_for_award->sch_address = request('sch_address');
        $apply_for_award->longitude = request('longitude');
        $apply_for_award->latitude = request('latitude');
        $apply_for_award->sch_lga_id = request('sch_lga_id');
        $apply_for_award->yoe = request('yoe');
        $apply_for_award->sch_type = request('sch_type');
        $apply_for_award->state_division = request('state_division');
        $apply_for_award->phone_no = request('phone_no');
        $apply_for_award->email = request('email');
        $apply_for_award->total_male_student = request('total_male_student');
        $apply_for_award->total_female_student = request('total_female_student');
        $apply_for_award->total_male_teaching = request('total_male_teaching');
        $apply_for_award->total_female_teaching = request('total_female_teaching');
        $apply_for_award->total_male_non_teaching = request('total_male_non_teaching');
        $apply_for_award->total_female_non_teaching = request('total_female_non_teaching');
        $apply_for_award->exposed_teacher = request('exposed_teacher');
        $apply_for_award->award_recognition = request('award_recognition');
        $apply_for_award->contribution_to_community = request('contribution_to_community');
        $apply_for_award->sch_philosophy = request('sch_philosophy');
        $apply_for_award->philosophy_influence = request('philosophy_influence');
        $apply_for_award->why_consider_you = request('why_consider_you');
        $apply_for_award->save();

        if ($apply_for_award) return response('Application Successfully Created', 200);
        return response('Unable to Apply', 500);

    }
    public function submit_section_b(Request $request){
        //getting School Id
        $sch_id = $request->user()->teacher->school_id;
        $awardTypeId = 3;
        $awardApplicants = BestSchoolAward::select('*')
        ->join('award_sessions', 'award_sessions.id', 'best_school_awards.award_type_id')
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
        $check = BestSchoolAward::where('sch_id', $sch_id)->update([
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
        ->join('award_sessions', 'award_sessions.id', 'best_school_awards.award_type_id')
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
        $check = BestSchoolAward::where('sch_id', $sch_id)->update([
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
        ->join('award_sessions', 'award_sessions.id', 'best_school_awards.award_type_id')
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
        $check = BestSchoolAward::where('sch_id', $sch_id)->update([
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
        ->join('award_sessions', 'award_sessions.id', 'best_school_awards.award_type_id')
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
        $check = BestSchoolAward::where('sch_id', $sch_id)->update([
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
        ->join('award_sessions', 'award_sessions.id', 'best_school_awards.award_type_id')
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
        $check = BestSchoolAward::where('sch_id', $sch_id)->update([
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
        ->join('award_sessions', 'award_sessions.id', 'best_school_awards.award_type_id')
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
        $check = BestSchoolAward::where('sch_id', $sch_id)->update([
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
        ->join('award_sessions', 'award_sessions.id', 'best_school_awards.award_type_id')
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
        $check = BestSchoolAward::where('sch_id', $sch_id)->update([
            'time_table' => $url,
            'time_table_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function submit_score(Request $request){
        $score = (int)$request->details;
        $sch_id = $request->sch_id;
        $Session = $request->Session;
        // dd($score, $sch_id, $Session);
        $update_score = BestSchoolAward::where(['sch_id'=> $sch_id, 'session' => $Session])->update([
            'scores' => $score
        ]);
         if ($update_score) {
             return response()->json(['success' => 'You have Scored the Applicant']);
         }


     }
}
