<?php

namespace App\Http\Controllers\AwardApi;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Core\UserController;
use App\Http\Controllers\StatesController;
use App\Models\Award;
use App\Models\AwardSession;
use App\Models\Classes;
use App\Models\School;
use App\Models\Session;
use App\Models\State;
use App\Models\StateLga;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EdutamsBestTeachersController extends Controller
{
    public function check_active_award($award_type_id)
    {
        $available_award_ids = [1,2,3];
        $getActiveSession = getActiveSessionTerm()->session_id;
        if (!(in_array($award_type_id, $available_award_ids))) {
            return response()->json("Invalid Award Type", 404);
        }
        $check_award_status = AwardSession::where(['session_id'=> $getActiveSession, 'award_type_id'=>$award_type_id])->first();
        if ($check_award_status) {
            return response()->json($check_award_status, 200);
        }
        return response()->json("Award is not active for current Session", 405);
    }
    public function get_all_states(){
        $stateController = new StatesController;
        $all_states = $stateController->states();
        if ($all_states) {
            return response()->json($all_states, 200);
        }
        return response()->json("Unable to Fetch States", 405);
    }
    public function get_all_subjects(){
        $all_subjects = Subject::all();
        if ($all_subjects) {
            return response()->json($all_subjects, 200);
        }
        return response()->json("Unable to Fetch Subjects", 405);

    }
    public function get_all_classes(){
        $all_classes = Classes::all();
        if ($all_classes) {
            return response()->json($all_classes, 200);
        }
        return response()->json("Unable to Fetch Classes", 405);
    }
    public function get_schools($lga_id)
    {
        $all_schools = School::select('*')->where('state_lga_id', $lga_id)->get();
        if ($all_schools) {
            return response()->json($all_schools, 200);
        return response()->json("Unable to Fetch Classes", 405);
        }
        return response()->json("Unable to Fetch Schools", 405);
    }

	public function get_ogun_lga($state_of_origin_id)
    {
        $all_states = StateLga::select('*')->where('state_id', 27)->get();
        if ($all_states) {
            return response()->json($all_states, 200);
        }
        return response()->json("Unable to Fetch State List", 405);
    }
    public function sych_teacher(Request $request){
        $request->validate([
            'fname' => 'required',
            'lname' =>'required',
            'mname' => 'required',
            'lga_id' => 'required',
            'phone' => ['required','unique:users'],
            'sex' => 'required',
            'userid' => 'required|unique:users',
        ]);
        $add_user =  User::create([
                    'fname' => $request->input('fname'),
                    'lname' => $request->input('lname'),
                    'mname' => $request->input('mname'),
                    'lga_id' => $request->input('lga_id'),
                    'phone' => $request->input('phone'),
                    'sex' => $request->input('sex'),
                    'userid' => $request->input('userid'),
                ]);
        if ($add_user) {
            return response()->json("Teacher Synchronised successfully", 200);
        }
        return response()->json("Unable to Sych User", 405);
    }
    public function check_teacher_sych_status($staff_id, $phone_no){
        $sych_status = User::select('*')->where(['userid'=>$staff_id, 'phone'=>$phone_no])->first();
        if ($sych_status) {
            return response()->json($sych_status, 200);
        }
        return response()->json("Your record is not sychchronized yet. Please, click the  Sych button", 405);
    }
    public function submit_section_a(Request $request){
        return $request->all();
        $staff_id = $request->staff_id;
        $auth_user = User::select('id')->where('userid',$staff_id)->first();
        if (!$auth_user) {
           return response()->json("User has not been sychronised",405);
        }
        $logged_in_user=$auth_user->id;
        $session = getActiveSessionTerm();
        $session_name=Session::select('session_name')->where('sessions.id',$session->session_id)->first();
        $active_session_name = $session_name->session_name;
        return [$active_session_name, $request->session_name];
        if($active_session_name == $request->session_name){
            $session_id= $session->session_id;
        }else {
            return response()->json("Award is not active for this session", 519);
        }
        $awardId=awardTypeId('Best Teacher', $session_id);
        if($awardId == null) {
            return response('Award not active', 519);
        }
        $apply_for_award = Award::firstOrNew(['user_id' => $logged_in_user, 'award_type_id' => 1, 'session'=> $session_id]);
        $apply_for_award->full_name = request('full_name');
        $apply_for_award->user_id = $logged_in_user ;
        $apply_for_award->session = $session_id;
        $apply_for_award->lga_origin_id = $request->lga_of_origin;
        $apply_for_award->lga_school_id = $request->lga_of_sch;
        $apply_for_award->lga_employment_id = $request->lga_of_employment;
        $apply_for_award->state_id = $request->state_of_origin;
        $apply_for_award->subject_taught = $request->subject_taught;
        $apply_for_award->school_id = $request->sch_name;
        $apply_for_award->phone_no = $request->phone_no;
        $apply_for_award->trcn_no = $request->trcn;
        $apply_for_award->years_of_experience = $request->years_of_exp;
        $apply_for_award->email = $request->email;
        $apply_for_award->date_posted_to_sch = $request->date_posted_to_sch;
        $apply_for_award->dob = $request->dob;
        $apply_for_award->qualifications = $request->edu_qualification;
        $apply_for_award->date_first_appointment = $request->date_of_first_appointment;
        $apply_for_award->contribution_to_community = $request->contribution_to_community;
        $apply_for_award->teaching_philosophy = $request->teaching_philosophy;
        $apply_for_award->res_address = $request->home_address;
        $apply_for_award->school_address = $request->school_address;
        $apply_for_award->why_consider_you = $request->why_you;
        $apply_for_award->state_division = $request->division;
        $apply_for_award->criminal_record = $request->criminal_rec;
        $apply_for_award->gender = $request->gender;
        $apply_for_award->philosophy_influence = $request->philosophy_effect;
        $apply_for_award->class_taught = $request->class_taught;
        $apply_for_award->award_type_id = $awardId->id;
        $apply_for_award->award_recognition = $request->awards;
        $apply_for_award->save();

        if ($apply_for_award) return response('Application Successfully Created', 200);
        return response('Unable to Apply', 500);
    }
    public function get_user_data(Request $request)
    {
        $ses_name = $request->session_name;
        $authId=$request->user_id;
        $get_session_id = Session::select('*')->where('session_name', $ses_name)->first();
        $active_session = $get_session_id->id;
        // return $active_session;

        $awardTypeId = 1; //BEST TEACHER ID
        // $active_session = getActiveSessionTerm()->session_id;
        // $active_session = getActiveSessionTerm()->session_id;
        // if ($request->input("filters.ses_id") != null) {
        //     $active_session = $request->input("filters.ses_id");
        // }

        $awardApplicants = Award::select('*')
        ->join('award_sessions', 'award_sessions.award_type_id', 'award.award_type_id')
        ->join('users', 'users.id', 'award.user_id')
        ->where(['users.userid'=> $authId,'award_sessions.award_type_id'=> $awardTypeId, 'session'=> $active_session]);
        // if ($request->has("filters")) {
        //     if (!is_null($request->input("filters.ses_id"))) {
                // $awardApplicants->where('award.session', 'LIKE', '%' . $request->input("filters.ses_id") . '%');
        //     }
        // }
        $data = $awardApplicants ->first();
        return response()->json(['status' => true, 'data' => $data]);
    }
    public function submit_section_b(Request $request){
        $authId=$request->user_id;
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
        $check = Award::where(['user_id'=> $authId, 'session'=>getActiveSessionTerm()->session_id])->update([
            'essay' => $url,
            'essay_file_name' => $file_name,
        ]);
        return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
    }
        // public function uploadCV(Request $request){
        //     $authId=auth()->user()->id;
        //     $awardTypeId=1;
        //     $awardApplicants = Award::select('*')
        //     ->join('award_sessions', 'award_sessions.id', 'award.award_type_id')
        //     ->where([
        //         'user_id'=> $authId,
        //         'award_sessions.award_type_id'=> $awardTypeId,
        //          'session'=> getActiveSessionTerm()->session_id,
        //          'award_sessions.status' => 'active'
        //     ])->first();
        //     if($awardApplicants == null) {
        //         return response('Award not active', 519);
        //     }
        //     $file = $request->file("file");
        //     $file_name = $request->file->getClientOriginalName();

        //     $validExt = ['pdf', 'docx'];
        //     if(!in_array($file->extension(), $validExt)){
        //         return response()->json('Invalid file format', 405);
        //     }
        //     $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        //     $destinationPath = 'storage';
        //     $file->move($destinationPath,$file->getClientOriginalName());

        //     $url =  url('/') . '/storage/' . $generated_new_name;
        //     $check = Award::where('user_id', $authId)->update([
        //         'cv' => $url,
        //         'cv_file_name' => $file_name,
        //     ]);
        //     return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
        // }
        // public function upload_trc_certificate(Request $request){
        //     $authId=auth()->user()->id;
        //     $awardTypeId=1;
        //     $awardApplicants = Award::select('*')
        //     ->join('award_sessions', 'award_sessions.id', 'award.award_type_id')
        //     ->where([
        //         'user_id'=> $authId,
        //         'award_sessions.award_type_id'=> $awardTypeId,
        //          'session'=> getActiveSessionTerm()->session_id,
        //          'award_sessions.status' => 'active'
        //     ])->first();
        //     if($awardApplicants == null) {
        //         return response('Award not active', 519);
        //     }
        //     $file = $request->file("file");
        //     $file_name = $request->file->getClientOriginalName();

        //     $validExt = ['pdf', 'jpeg', 'jpg', 'png'];
        //     if(!in_array($file->extension(), $validExt)){
        //         return response()->json('Invalid file format', 405);
        //     }
        //     $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        //     $destinationPath = 'storage';
        //     $file->move($destinationPath,$file->getClientOriginalName());

        //     $url =  url('/') . '/storage/' . $generated_new_name;

        //     $check = Award::where('user_id', $authId)->update([
        //         'trc_certificate' => $url,
        //         'trc__file_name' => $file_name,
        //     ]);
        //     return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
        // }
        // public function upload_credential(Request $request){
        //     $authId=auth()->user()->id;
        //     $awardTypeId=1;
        //     $awardApplicants = Award::select('*')
        //     ->join('award_sessions', 'award_sessions.id', 'award.award_type_id')
        //     ->where([
        //         'user_id'=> $authId,
        //         'award_sessions.award_type_id'=> $awardTypeId,
        //          'session'=> getActiveSessionTerm()->session_id,
        //          'award_sessions.status' => 'active'
        //     ])->first();
        //     if($awardApplicants == null) {
        //         return response('Award not active', 519);
        //     }
        //     $file = $request->file("file");
        //     $file_name = $request->file->getClientOriginalName();

        //     $validExt = ['pdf', 'docx'];
        //     if(!in_array($file->extension(), $validExt)){
        //         return response()->json('Invalid file format', 405);
        //     }
        //     $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        //     $destinationPath = 'storage';
        //     $file->move($destinationPath,$file->getClientOriginalName());

        //     $url =  url('/') . '/storage/' . $generated_new_name;

        //     $check = Award::where('user_id', $authId)->update([
        //         'credentials' => $url,
        //         'credentials_file_name' => $file_name,
        //     ]);
        //     return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
        // }
        // public function upload_awards(Request $request){
        //     $authId=auth()->user()->id;
        //     $awardTypeId=1;
        //     $awardApplicants = Award::select('*')
        //     ->join('award_sessions', 'award_sessions.id', 'award.award_type_id')
        //     ->where([
        //         'user_id'=> $authId,
        //         'award_sessions.award_type_id'=> $awardTypeId,
        //          'session'=> getActiveSessionTerm()->session_id,
        //          'award_sessions.status' => 'active'
        //     ])->first();
        //     if($awardApplicants == null) {
        //         return response('Award not active', 519);
        //     }
        //     $file = $request->file("file");
        //     $file_name = $request->file->getClientOriginalName();

        //     $validExt = ['pdf', 'jpg', 'jpeg', 'png', 'docx'];
        //     if(!in_array($file->extension(), $validExt)){
        //         return response()->json('Invalid file format. Upload in "jpg", "png", "pdf", "jpeg" format', 405);
        //     }
        //     $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        //     $destinationPath = 'storage';
        //     $file->move($destinationPath,$file->getClientOriginalName());

        //     $url =  url('/') . '/storage/' . $generated_new_name;

        //     $check = Award::where('user_id', $authId)->update([
        //         'awards_or_recommendation' => $url,
        //         'awards_file_name' => $file_name,
        //     ]);
        //     return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
        // }
        // public function upload_publication(Request $request){
        //     $authId=auth()->user()->id;
        //     $awardTypeId=1;
        //     $awardApplicants = Award::select('*')
        //     ->join('award_sessions', 'award_sessions.id', 'award.award_type_id')
        //     ->where([
        //         'user_id'=> $authId,
        //         'award_sessions.award_type_id'=> $awardTypeId,
        //          'session'=> getActiveSessionTerm()->session_id,
        //          'award_sessions.status' => 'active'
        //     ])->first();
        //     if($awardApplicants == null) {
        //         return response('Award not active', 519);
        //     }
        //     $file = $request->file("file");
        //     $file_name = $request->file->getClientOriginalName();

        //     $validExt = ['pdf', 'jpg', 'jpeg', 'png'];
        //     if(!in_array($file->extension(), $validExt)){
        //         return response()->json('Invalid file format. Upload in "jpg", "png", "pdf", "jpeg" format', 405);
        //     }
        //     $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        //     $destinationPath = 'storage';
        //     $file->move($destinationPath,$file->getClientOriginalName());

        //     $url =  url('/') . '/storage/' . $generated_new_name;
        //     $check = Award::where('user_id', $authId)->update([
        //         'publications' => $url,
        //         'publications_file_name' => $file_name,
        //     ]);
        //     return response()->json(['success' => 'You have successfully uploaded "' . $file_name . '"']);
        // }

        // public function submit_score(Request $request){
        //    $score = (int)$request->details;
        //    $user_id = $request->user_id;
        //    $Session = $request->Session;

        //    $update_score = Award::where(['user_id'=> $user_id, 'session' => $Session])->update([
        //         'scores' => $score
        //     ]);
        //     if ($update_score) {
        //         return response()->json(['success' => 'You have Scored the Applicant']);
        //     }


        // }
}
