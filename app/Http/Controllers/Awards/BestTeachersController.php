<?php

namespace App\Http\Controllers\Awards;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\Classes;
use App\Models\School;
use App\Models\Session;
use App\Models\StateLga;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BestTeachersController extends Controller
{
    public function index()
    {
       return Inertia::render('Awards/ManageAwardsAndApplicants/BestTeachers/Index');
    }
    public function get_all_subjects(){
        $all_subjects = Subject::all();
        return response([
            'all_subjects' => $all_subjects,
        ], 200);
    }

    public function get_paginated_schools(Request $request)
    {
        return response()->json(['status' => true, 'data' =>  School::select('*')->where('state_lga_id', $request->lga)->get()]);
    }
    public function get_origin_state_lgas(Request $request)
    {
        return response()->json(['status' => true, 'data' =>  StateLga::select('*')->where('state_id', $request->state_of_origin)->get()]);
    }
    public function get_all_classes(){
        return response([
            'all_classes' => Classes::all()
        ], 200);
    }
    public function submit_section_a(Request $request){
        $logged_in_user = auth()->user()->id;
        $session = getActiveSessionTerm();
        $active_session = getActiveSessionTerm();
        $session_id= $session->session_id;
        // $session_name=Session::select('session_name')->where('sessions.id',$session->session_id)->first();
        // $active_session_name = $session_name->session_name;
        // dd($active_session_name);
        $awardId=awardTypeId('Best Teacher', $session_id);
        if($awardId == null) {
            return response('Award not active', 519);
        }
        
        try{
            
            $apply_for_award = Award::firstOrNew(['user_id' => $logged_in_user, 'award_type_id' => 1, 'session'=> $session_id]);
            $apply_for_award->full_name = request('full_name');
            $apply_for_award->user_id = $logged_in_user ;
            $apply_for_award->session = $session_id;
            $apply_for_award->lga_origin_id = request('lga_of_origin');
            $apply_for_award->lga_school_id = request('lga_of_sch');
            $apply_for_award->lga_employment_id = request('lga_of_employment');
            $apply_for_award->state_id = request('state_of_origin');
            $apply_for_award->subject_taught = request('subject_taught');
            $apply_for_award->school_id = request('sch_name');
            $apply_for_award->phone_no = request('phone_no');
            $apply_for_award->trcn_no = request('trcn');
            $apply_for_award->years_of_experience = request('years_of_exp');
            $apply_for_award->email = request('email');
            $apply_for_award->date_posted_to_sch = request('date_posted_to_sch');
            $apply_for_award->dob = request('dob');
            $apply_for_award->qualifications = request('edu_qualification');
            $apply_for_award->date_first_appointment = request('date_of_first_appointment');
            $apply_for_award->contribution_to_community = request('contribution_to_community');
            $apply_for_award->teaching_philosophy = request('teaching_philosophy');
            $apply_for_award->res_address = request('home_address');
            $apply_for_award->school_address = request('school_address');
            $apply_for_award->why_consider_you = request('why_you');
            $apply_for_award->state_division = request('division');
            $apply_for_award->criminal_record = request('criminal_rec');
            $apply_for_award->gender = request('gender');
            $apply_for_award->philosophy_influence = request('philosophy_effect');
            $apply_for_award->class_taught = request('class_taught');
            $apply_for_award->award_type_id = $awardId->award_type_id;
            $apply_for_award->award_recognition = request('awards');
            $apply_for_award->save();
        }catch(\Exception $e){
            return response('Error While creating record', 500);
        }

        if ($apply_for_award) 
        return response('Application Successfully Created', 200);
        return response('Unable to Apply', 500);
    }
    public function submit_section_b(Request $request){
        $authId=auth()->user()->id;
        $awardTypeId=1;
        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->where([
            'user_id'=> $authId,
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
        $check = Award::where(['user_id'=> $authId, 'session'=> getActiveSessionTerm()->session_id])->update([
            'essay' => $url,
            'essay_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function check_upload_status(){
        $awardType = 1;
        $auth_user = auth()->user()->id;
        $active_session = getActiveSessionTerm()->session_id;
        
        $check_status=Award::select('*')->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->where(['user_id'=> $auth_user,'award_sessions.award_type_id'=> $awardType, 'session'=> $active_session])
        ->first();

        if ($check_status) {
            return response()->json(['data' => $check_status],200);
        }else {
            return response()->json(['message' => "Not uploaded"],201);
        }
    }
    public function uploadCV(Request $request){
        $authId=auth()->user()->id;
        $awardTypeId=1;
        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->where([
            'user_id'=> $authId,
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
        $check = Award::where(['user_id'=> $authId, 'session'=> getActiveSessionTerm()->session_id])->update([
            'cv' => $url,
            'cv_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function upload_trc_certificate(Request $request){
        $authId=auth()->user()->id;
        $awardTypeId=1;
        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->where([
            'user_id'=> $authId,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }
        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'jpeg', 'jpg', 'png'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format', 405);
        }
        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;

        $check = Award::where(['user_id'=> $authId, 'session'=> getActiveSessionTerm()->session_id])->update([
            'trc_certificate' => $url,
            'trc__file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function upload_credential(Request $request){
        $authId=auth()->user()->id;
        $awardTypeId=1;
        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->where([
            'user_id'=> $authId,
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

        $check = Award::where(['user_id'=> $authId, 'session'=> getActiveSessionTerm()->session_id])->update([
            'credentials' => $url,
            'credentials_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function upload_awards(Request $request){
        $authId=auth()->user()->id;
        $awardTypeId=1;
        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->where([
            'user_id'=> $authId,
            'award_sessions.award_type_id'=> $awardTypeId,
             'session'=> getActiveSessionTerm()->session_id,
             'award_sessions.status' => 'active'
        ])->first();
        if($awardApplicants == null) {
            return response('Award not active', 519);
        }
        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf', 'jpg', 'jpeg', 'png', 'docx'];
        if(!in_array($file->extension(), $validExt)){
            return response()->json('Invalid file format. Upload in "jpg", "png", "pdf", "jpeg" format', 405);
        }
        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath,$file->getClientOriginalName());

        $url =  url('/') . '/storage/' . $generated_new_name;

        $check = Award::where(['user_id'=> $authId, 'session'=> getActiveSessionTerm()->session_id])->update([
            'awards_or_recommendation' => $url,
            'awards_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function upload_publication(Request $request){
        $authId=auth()->user()->id;
        $awardTypeId=1;
        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->where([
            'user_id'=> $authId,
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
        $check = Award::where(['user_id'=> $authId, 'session'=> getActiveSessionTerm()->session_id])->update([
            'publications' => $url,
            'publications_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
    public function get_user_data(Request $request)
    {
        $awardTypeId = 1; //BEST TEACHER ID
        $authId=auth()->user()->id;
        $active_session = getActiveSessionTerm()->session_id;
        if ($request->input("filters.ses_id") != null) {
            $active_session = $request->input("filters.ses_id");
        }
        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->where(['user_id'=> $authId,'award_sessions.award_type_id'=> $awardTypeId, 'session'=> $active_session]);
        if ($request->has("filters")) {
            if (!is_null($request->input("filters.ses_id"))) {
                $awardApplicants->where('award.session', 'LIKE', '%' . $request->input("filters.ses_id") . '%');
            }
        }
        $data = $awardApplicants ->first();
        return response()->json(['status' => true, 'data' => $data]);
    }
    public function submit_score(Request $request){
       $score = (int)$request->details;
       $user_id = $request->user_id;
       $Session = getActiveSessionTerm()->session_id;
        // dd($score, $user_id, $Session);
       $update_score = Award::where(['user_id'=> $user_id, 'session' => $Session, 'award_type_id'=>1])->update([
            'scores' => $score
        ]);
        if ($update_score) {
            return response()->json(['success' => 'You have Scored the Applicant']);
        }


    }
    public function get_teachers_analytics(Request $request){
        $total_bestTeacher_applicants = Award::select('*')->where('award.award_type_id', 1)->get();
        $total_applicants = count($total_bestTeacher_applicants);
        $total_untreated_applicants = Award::select('*')->where(['award.award_type_id'=> 1, 'award.scores' => null])->get();
        $total_untreated = count($total_untreated_applicants);
        $total_treated_applicants = Award::select('*')->where(['award.award_type_id'=> 1])->where('award.scores', '!=', null)->get();
        $total_treated = count($total_treated_applicants);

        $primary = Award::select('school_type_id')->join('teachers','teachers.user_id','award.user_id')
        ->join('schools', 'schools.id', 'teachers.school_id')->where(['schools.school_type_id'=> 1, 'award.award_type_id'=> 1])->count();
        $junior = Award::select('school_type_id')->join('teachers','teachers.user_id','award.user_id')
        ->join('schools', 'schools.id', 'teachers.school_id')->where(['schools.school_type_id'=> 2, 'award.award_type_id'=> 1])->count();
        $senior = Award::select('school_type_id')->join('teachers','teachers.user_id','award.user_id')
        ->join('schools', 'schools.id', 'teachers.school_id')->where(['schools.school_type_id'=> 3, 'award.award_type_id'=> 1])->count();
        $combined = Award::select('school_type_id')->join('teachers','teachers.user_id','award.user_id')
        ->join('schools', 'schools.id', 'teachers.school_id')->where(['schools.school_type_id'=> 4, 'award.award_type_id'=> 1])->count();
        // dd($total_applicants, $total_treated,$total_untreated,$primary,$junior,$senior, $combined);
        
        return response()->json([
            'total_applicants' => $total_applicants,
            'total_untreated' => $total_untreated ,
            'total_treated' => $total_treated,
            'primary' => $primary,
            'junior' => $junior,
            'senior' => $senior,
            'combined' => $combined,
        ], 200);
        // dd($total_untreated);

    }
}
