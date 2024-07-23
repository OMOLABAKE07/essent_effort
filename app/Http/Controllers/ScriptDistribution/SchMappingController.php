<?php

namespace App\Http\Controllers\ScriptDistribution;

use App\Http\Controllers\Controller;
use App\Models\LgaScriptDistribution;
use App\Models\SchScriptDistribution;
use App\Models\MinistryStaff;
use App\Models\School;
use Illuminate\Http\Request;
use Inertia\Inertia;


class SchMappingController extends Controller
{
    public function index()
    {
       return Inertia::render('ScriptDistribution/school_listing/Index');
    }
    public function get_mapped_lgas(Request $request)
    {
        $mappedLgas= LgaScriptDistribution::select('*')->where('session', $request->input("filters.ses_id"))->with('stateLga')->get();
        $authMinStaff = auth()->user()->id;
        $getZeoLga = MinistryStaff::select('zonal_lga_id')->where('user_id', $authMinStaff)->first();
        $loggedInZeoLga = $getZeoLga->zonal_lga_id;
        $fetchedMappedLgas=[];
        if ($mappedLgas != null) {
            foreach ($mappedLgas as $key => $value) {
                if ($value['mapped_lga_id'] == $loggedInZeoLga) {
                    $fetchedMappedLgas[]= ['lga_id'=> $value['lga_id'],'lga_name'=> $value['stateLga']['lganame']]  ;
                }
            }
        }
        
        return response()->json(['status' => true, 'data' => $fetchedMappedLgas]);
    }
    public function get_auth_zeo_schs(Request $request)
    {
        $authMinStaff = auth()->user()->id;
        $getZeoLga = MinistryStaff::select('zonal_lga_id')->where('user_id', $authMinStaff)->first();
        $loggedInZeoLga = $getZeoLga->zonal_lga_id;
        $getSchUnderZEO = School::select('*')->where(['state_lga_id'=> $loggedInZeoLga, 'school_category'=>'public'])->whereIn( "school_type_id", [2, 4, 5])->get();
        
        return response()->json(['status' => true, 'data' => $getSchUnderZEO ]);

    }
    public function insert_schs(Request $request)
    {   
        $attached_lga = $request->filters['local_govt_id'];
        $session_id = $request->filters['ses_id'];
        $getSchFromAttachedLga = School::select('id')->where(['state_lga_id'=> $attached_lga])->whereIn( "school_type_id", [2, 4])->get();

        $map_sch = SchScriptDistribution::where(['session' => $session_id, 'allocated_lga_id'=>$attached_lga])->get();
            foreach ($getSchFromAttachedLga as $key => $value) {
                $insertAllocatedSchools = SchScriptDistribution::firstOrNew(['mapped_sch_id' =>$value['id'], 'session' => $session_id, 'allocated_lga_id'=>$attached_lga]);
                $insertAllocatedSchools->save();
            }
    }
    public function get_schs(Request $request)
    {   
        $getSchools = SchScriptDistribution::where(['allocated_lga_id'=> $request->input("filters.local_govt_id"), 
        'session'=> $request->input("filters.ses_id")])->with('allocatedSchools')->get();
       
        return response()->json(['status' => true, 'data' => $getSchools]);
    }
    public function submit_sch_mapping(Request $request){
        $attached_lga = $request->filters['local_govt_id'];
        $session_id = $request->filters['ses_id'];
        $mapped_schs = $request->mapped_schs;
        foreach ($mapped_schs as $key => $value) {
            if (isset($value['mapped_sch_id'])) {
                $map_sch = SchScriptDistribution::where(['session' => $session_id, 'mapped_sch_id'=>$value['id'], 'allocated_lga_id'=>$attached_lga])->update([
                    'school_id' => $value['mapped_sch_id'],
                ]);
            }
        }
        if($map_sch) {
            foreach ($mapped_schs as $key => $value) {
                if ($value['mapped_sch_id']) {
                    $allocated_sch_name = School::where('id',$value['id'])->first()->school_name;
                    $loggedInZeoSchName = School::where('id',$value['mapped_sch_id'])->first()->school_name;
                    $messg= auth()->user()->fname . " " .auth()->user()->mname . " " . auth()->user()->lname . " mapped " . $loggedInZeoSchName . " to ". $allocated_sch_name." for BECE script marking and upload.";
                    activity()->log($messg);
                }
                
            }
        }
        if ($map_sch) return response('Mapped Successfully', 200);
        return response('Unable to map School please try again later', 500);         
    }

}
