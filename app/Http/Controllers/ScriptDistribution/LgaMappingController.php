<?php

namespace App\Http\Controllers\ScriptDistribution;

use App\Http\Controllers\Controller;
use App\Models\LgaScriptDistribution;
use App\Models\StateLga;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LgaMappingController extends Controller
{
    public function index()
    {
        $activeSession = getActiveSessionTerm()->session_id;
        $getLgas = StateLga::select('*')->where('state_id', 27)->get();
        $map_lga = LgaScriptDistribution::where(['session' => $activeSession])->get();
        if (count($map_lga) < 1) {
            foreach ($getLgas as $key => $value) {
                $state_lgas = LgaScriptDistribution::create([
                    'session' => $activeSession,
                    'lga_id' => $value['id']
                ]);
            }
        }
        return Inertia::render('ScriptDistribution/lga_listing/Index');
    }
    public function get_lgas_for_mapping(Request $request)
    {
        $lgas_for_mapping = StateLga::select('*')->where('state_id', 27)->get();
        return response()->json(['status' => true, 'data' => $lgas_for_mapping]);
    }
    public function get_lgas(Request $request)
    {
        $getLgas = LgaScriptDistribution::where('session', $request->input("filters.ses_id"))->with('stateLga')->get();
        if (count($getLgas) < 1) {
            $getLgas = StateLga::select('*')->where('state_id', 27)->get();
            foreach ($getLgas as $key => $value) {
                $state_lgas = LgaScriptDistribution::create([
                    'session' => $request->input("filters.ses_id"),
                    'lga_id' => $value['id']
                ]);
            }
        }
        return response()->json(['status' => true, 'data' => $getLgas]);
    }
    public function submit_lga_mapping(Request $request)
    {
        $session_id = $request->filters['ses_id'];
        $mapped_lgas = $request->mapped_lgas;
        foreach ($mapped_lgas as $key => $value) {
            $map_lga = LgaScriptDistribution::where(['session' => $session_id, 'id' => $value['id']])->update([
                'mapped_lga_id' => $value['mapped_lga_id']
            ]);
        }

        if ($map_lga) {
            foreach ($request['mapped_lgas'] as $key => $value) {
                $allocated_lga_name = StateLga::where('id', $value['mapped_lga_id'])->first()->lganame;
                $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname . " mapped " . $value['state_lga']['lganame'] . " Local Govt." . " to " . $allocated_lga_name . " Local Govt. for BECE script marking and upload.";
                activity()->log($messg);
            }
        }

        if ($map_lga) return response('Mapped Successfully', 200);
        return response('Unable to map LGA please try again later', 500);
    }
}
