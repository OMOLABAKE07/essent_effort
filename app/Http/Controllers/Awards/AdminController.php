<?php

namespace App\Http\Controllers\Awards;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\AwardSession;
use App\Models\AwardType;
use App\Models\AwardWinners;
use App\Models\BestSchoolAward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
       return Inertia::render('Awards/ManageAwardsAndApplicants/Index');
    }
    public function create_award(Request $request){
            $createAward = AwardType::create([
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ]);
    
            return response()->json(['status' => true, 'data' => "Award created"]);
    
    }
    public function get_award(Request $request)
    {
        $awards = AwardType::select('*');
        if ($request->has("clientRequest") && $request->has("clientRequest")) return $awards->where('award_types.status', 'active')->orderBy('award_types.created_at', 'desc')->get();

        if ($request->has("filters")) {
            if (!is_null($request->input("filters.search"))) {
                $awards->where('name', 'LIKE', '%' . $request->input("filters.search") . '%');
            }
        }
        return $awards->orderBy('award_types.created_at', 'desc')->paginate(10);
    }

    public function get_award_by_session(Request $request)
    {
        $awardSession=AwardSession::where('session_id', $request->input("filters.ses_id"));

        $awardSession->whereHas("AwardType", function($q)use($request) {
            if (!is_null($request->input("filters.search"))) {
                $q->where('name', 'LIKE', '%' . $q->input("filters.search") . '%');
            }
        });

        return $awardSession->orderBy('award_sessions.created_at', 'desc')->paginate(10);


    }

    public function toggle_status(Request $request)
    {
        $chanegStatus = AwardSession::where('id', $request->input("data.id"))->update([
            'status' => $request->input("data.statuss")
        ]);

        if($chanegStatus > 0) return response('Action successful', 200);
        return response('Action not successful', 400);
    }

    public function activate_award_for_session(Request $request)
    {
        $request->validate([
            'awardTypeIds' => 'required|array'
        ]);

       foreach ($request->awardTypeIds as $key => $value) {
           $data= AwardSession::updateOrCreate([
               'session_id' => getActiveSessionTerm()->session_id,
               'award_type_id' => $value,
           ], [
            'session_id' => getActiveSessionTerm()->session_id,
            'award_type_id' => $value,
           ]);
           
       }

       return true;
    }
    public function delete_award_type(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        try {
            $deletePhetSubject = AwardType::where('id', $request->id)->delete();
            return response('Award deleted Successfully', 200);
        } catch (\Throwable $th) {
            return response($th, 405);
        }
    }
    public function edit_award(Request $request)
    {
        $editAward = AwardType::where('id', $request->id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status 
        ]);

        if ($editAward) return response('Award updated Successfully', 200);
        return response('Unable to update Award please try again later', 500);
    }
    public function get_applicants(Request $request)
    {
        if ($request->awardId == 3) {
            $awardApplicants = BestSchoolAward::select('*')
            ->join("award_types", "best_school_awards.award_type_id", "award_types.id")
            ->join("sessions", "best_school_awards.session", "sessions.id");
            $awardApplicants->where('best_school_awards.award_type_id', $request->awardId)->orderBy('best_school_awards.created_at', 'desc')->get();
            
            if ($request->has("filters")) {
                if (!is_null($request->input("filters.ses_id"))) {
                    $awardApplicants->where('best_school_awards.session', 'LIKE', '%' . $request->input("filters.ses_id") . '%');
                }
            }

            return $awardApplicants->orderBy('best_school_awards.created_at', 'desc')->paginate(10);
            
        }else {
            $awardApplicants = Award::select('*')
            ->join("award_types", "award.award_type_id", "award_types.id")
            ->join("sessions", "award.session", "sessions.id");
            // dd($awardApplicants);
            $awardApplicants->where('award.award_type_id', $request->awardId)->orderBy('award.created_at', 'desc')->get();

            if ($request->has("filters")) {
                if (!is_null($request->input("filters.ses_id"))) {
                    $awardApplicants->where('award.session', 'LIKE', '%' . $request->input("filters.ses_id") . '%');
                }
            }
            return $awardApplicants->orderBy('award.created_at', 'desc')->paginate(10);
        }
    }
    public function view_applicants($id, $award_type_id){
        $applicant_id = $id;
        $award_type_id = $award_type_id;

            // $applicant_data = Award::select('*')->where(['user_id'=> $applicant_id,'award_type_id'=> $award_type_id])
            // -> leftJoin("states", "states.id", 'award.state_id')
            // -> leftJoin("state_lgas as origin_lga", "origin_lga.id", 'award.lga_origin_id')
            // -> leftJoin("state_lgas as emp_lga", "emp_lga.id", 'award.lga_employment_id')
            // -> leftJoin("schools", "schools.id", 'award.school_id')
            // -> leftJoin("state_lgas as sch_lga", "sch_lga.id", 'award.lga_school_id')
            // -> leftJoin("classes", "classes.id", 'award.class_taught')
            // -> leftJoin("subjects", "subjects.id", 'award.subject_taught')->first();
            // dd($applicant_data);
            return Inertia::render('Awards/ManageAwardsAndApplicants/ManageAwardApplicants/view-applicants', [
                'applicant_id' => $applicant_id,
                'award_type' => $award_type_id,
            ]);
        
    }
    
    public function view_school($sch_id, $award_type_id){
        $sch_id = $sch_id;
        $award_type_id = $award_type_id;
        //     $sch_data = BestSchoolAward::select('*')->where(['sch_id'=> $sch_id,'award_type_id'=> $award_type_id])
        //     -> leftJoin("state_lgas", "state_lgas.id", 'best_school_awards.sch_lga_id')->first();

        return Inertia::render('Awards/ManageAwardsAndApplicants/ManageAwardApplicants/view-applicants', [
            'sch_id' => $sch_id,
            'award_type_id' => $award_type_id,
        ]); 

  
    }
    
    public function pass_applicants(Request $request)
    {
        // dd($request->input("filters.ses_id"));
        if ($request->awardId == 3) {
            $awardApplicants = DB::table('best_school_awards')->where(['award_type_id'=> $request->awardId])->max('scores');
            $winnerList = BestSchoolAward::where(['award_type_id'=> $request->awardId, 'scores' =>$awardApplicants])
            ->join("award_types", "best_school_awards.award_type_id", "award_types.id")
            ->join("sessions", "best_school_awards.session", "sessions.id");
            
            if ($request->has("filters")) {
                if (!is_null($request->input("filters.ses_id"))) {
                    $winnerList->where('best_school_awards.session', 'LIKE', '%' . $request->input("filters.ses_id") . '%');
                }
            }
            // dd($winnerList);
            return $winnerList->get();
        }
        else { 
            $awardApplicants = DB::table('award')->where('award_type_id', $request->awardId)->max('scores');
            $winnerList = Award::where(['award_type_id'=> $request->awardId, 'scores' =>$awardApplicants])
            ->join("award_types", "award.award_type_id", "award_types.id")
            ->join("sessions", "award.session", "sessions.id");
            
            if ($request->has("filters")) {
                if (!is_null($request->input("filters.ses_id"))) {
                    $winnerList->where('award.session', 'LIKE', '%' . $request->input("filters.ses_id") . '%');
                }
            }
            return $winnerList->get();
        }
    }
    public function set_as_winner(Request $request){
        $date = date("Y-m-d");
        $user_id = $request->user_id;
        $award_type = $request->award_type_id;
        $sch_id = $request->sch_id;
        $session = $request->session;
        // dd($date, $user_id, $award_type, $session);

        $createAward = AwardWinners::create([
            'user_id' => $user_id,
            'sch_id' => $sch_id,
            'award_type_id' => $award_type,
            'session' => $session,
            'date'=>$date
        ]);


        return response()->json(['status' => true, 'data' => "Winner for session selected"]);
    }
    public function get_winner_availability(Request $request){
        $award_type = $request->award_type;
        $active_session = getActiveSessionTerm()->session_id;

        $availability = AwardWinners::where(['session'=>$active_session, 'award_type_id'=>$award_type])->first();
        // dd($availability);
        if ($availability == null) {
            return response()->json(['status' => false, 'data' => "empty"], 201);
        }else{
            return response()->json(['status' => true, 'data' => "filled"], 200);
        }
    }
    public function get_school_data_to_view($sch_id, $award_type_id){
        // $award_type_id = $award_type_id;
        $sch_data = BestSchoolAward::select('*')->where(['sch_id'=> $sch_id,'award_type_id'=> $award_type_id])
        -> leftJoin("state_lgas", "state_lgas.id", 'best_school_awards.sch_lga_id')->first();
        if ($sch_data) {
            return response()->json(['data' => $sch_data], 200);
        }else{
            return response()->json(['status' => 405, 'err' => "Unable to fetch data"]);
        }
    }
    public function get_applicants_data_to_view($applicant_id, $award_type){
        // dd($applicant_id, $award_type);
        $applicant_data = Award::select('*')->where(['user_id'=> $applicant_id,'award_type_id'=> $award_type])
            -> leftJoin("states", "states.id", 'award.state_id')
            -> leftJoin("state_lgas as origin_lga", "origin_lga.id", 'award.lga_origin_id')
            -> leftJoin("state_lgas as emp_lga", "emp_lga.id", 'award.lga_employment_id')
            -> leftJoin("schools", "schools.id", 'award.school_id')
            -> leftJoin("state_lgas as sch_lga", "sch_lga.id", 'award.lga_school_id')
            -> leftJoin("classes", "classes.id", 'award.class_taught')
            -> leftJoin("subjects", "subjects.id", 'award.subject_taught')->first();
            // dd($applicant_data);
            if ($applicant_data) {
                return response()->json(['data' => $applicant_data], 200);
            }else{
                return response()->json(['status' => 405, 'err' => "Unable to fetch data"]);
            }
    }
    // public function get_award_analytics(Request $request){

    // }
    
}
