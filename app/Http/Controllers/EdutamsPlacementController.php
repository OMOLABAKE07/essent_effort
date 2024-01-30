<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Placements\ClientController;
use App\Models\Admission;
use App\Models\Registration;
use App\Models\School;
use App\Models\Session;
use App\Models\StudentPlacement;
use App\Models\User;
use Illuminate\Http\Request;

class EdutamsPlacementController extends Controller
{
    public function get_quota($code=null)
    {
        $request = new Request([]);
        $placementSession=  $this->check_placement_admission($request);
        $sessionId= $placementSession->session->id;
        
        if($code == null) return response()->json('Invalid schoolcode', 405);
        $schoolInfo = School::with([
            'placementQuotas','studentPlacement.secondarySchool','studentPlacement.secondarySchool' => function($query){
                $query->withCount(['studentPlacementSecondary' => function($q) {
                    $q->where('session_id', getActiveSessionTerm()->session_id + 1);
                }]);
            },
            'cachment_areas.school',
            'cachment_areas.school' => function($q) {
                $q->withCount('studentPlacementSecondary');
            }
        ])->where('school_code', $code)->first();

        $primarySixStudents= Registration::where([
            'st.session_id' =>$sessionId -1,
            'registrations.school_id' => $schoolInfo->id,
        ])->without(['class_school', 'user', 'school', 'subjects', 'session_term'])
        ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
        ->join('session_terms as st', 'st.id', 'registrations.session_term_id')
        ->join('users as u', 'u.id', 'registrations.user_id')
        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
        ->join('classes as c', 'c.id', 'cp.classes_id')
        ->where('c.id', 10)
        ->whereNotNull('u.userid')
        ->select('u.userid')
        ->get()->toArray();
        $primarySixStudents=array_column($primarySixStudents, 'userid');
        if(blank($schoolInfo)) return response()->json(['message' => 'School not found', 'status' => 405], 405);
        return response()->json(["pry_six"=>$primarySixStudents, "school_info"=>$schoolInfo], 200);
    }

    public function create_student_placement(Request $request, $code)
    {
        
        if($code == null) return response()->json('Invalid school code or not recognized', 405);
        $request->validate([
            'learnerid' => 'required',
            'primary_school_id' => 'required',
            'session_name' => 'required|string',
            'school_placed' => 'required'
        ]);
        $session = Session::where('session_name', $request->session_name)->firstOrFail();
        
        $getActiveAdmission= Admission::where(['apptype_id' => 5, 'status' => 'active', 'apply_status' => 'active', 'session_id' =>  $session->id])->first();
        
        if(blank($getActiveAdmission)) return response()->json("{$request->session_name} Placement Admission is not open on the OGSERA Platform ", 405);
        
        // if($getActiveAdmission->session->session_name != $request->session_name)  return response()->json('You can only place student for admission  session only  ', 405);
        
        $validateSchoolWithCode=School::where('school_code', $code)->select('id')->first()->id ?? null;
        
        if($validateSchoolWithCode == null) return response()->json('Invalid school code or not recognized', 405);

        $checkIfStudentRecordIsSynced = User::where('userid', $request->learnerid)->first();
        
        
        if(blank($checkIfStudentRecordIsSynced)) return response()->json('Student record has  not been synchronized', 405);
        
        $instantiateRequestForPlacementController = new Request([
            'user_id' => $checkIfStudentRecordIsSynced->id,
            'registration_b4_placement' => null,
            'primary_school_id' => $request->primary_school_id,
            'school_placed' => $request->school_placed,
            'admission_session' => $getActiveAdmission->session_id
        ]);

        $clientController = new ClientController;
        $placeStudent = $clientController->create($instantiateRequestForPlacementController);
        // $controllerResponse = $placeStudent->getData();

        return $placeStudent;
    }

    public function check_placement_admission(Request $request)
    {
       $data=new PlacementController;
       $admision_info=$data->get_active_placement_admission(new Request());
       return $admision_info;
    }

    public function remove_student_placement(Request $request, $code)
    {
        $request->validate([
            'learnerid' => 'required',
            'pry_sch_id' => 'required',
            'session_name' => 'required|string',
            'placement_sch_id' => 'required'
        ]);

        $getActiveAdmission= Admission::where(['apptype_id' => 5, 'status' => 'active', 'apply_status' => 'active'])->first();
        if(blank($getActiveAdmission)) return response()->json('Placement admission is not open  ', 405);
        if($getActiveAdmission->session->session_name != $request->session_name)  return response()->json('You can only place student for admission  session only  ', 405);

        // if(getActiveSessionTerm()->session->session_name != $request->session_name)  return response()->json('You can only remove student for active session', 405);

        $validateSchoolWithCode=School::where('school_code', $code)->select('id')->first()->id ?? null;
        if($validateSchoolWithCode == null) return response()->json('Invalid school code or not recognized', 405);

        $checkIfStudentRecordIsSynced = User::where('userid', $request->learnerid)->first();
        if(blank($checkIfStudentRecordIsSynced)) return response()->json('Student record has  not been synchronized', 405);

        $instantiateRequestForPlacementController = new Request([
            'user_id' => $checkIfStudentRecordIsSynced->id,
            'pry_sch_id' => $request->pry_sch_id,
            'placement_sch_id' => $request->placement_sch_id,
            'admission_session' => $getActiveAdmission->session_id
        ]);
        
        $clientController = new ClientController;
        $placeStudentData = $clientController->remove_student_placement($instantiateRequestForPlacementController);

        
        return $placeStudentData;
    }
    public function eligible_for_placement(Request $request, $code)
    {
        $validateSchoolWithCode=School::where('school_code', $code)->first() ?? null;
        if($validateSchoolWithCode == null) return response()->json('Invalid school code or not recognized', 405);

        return response($validateSchoolWithCode, 200);
    }
}
