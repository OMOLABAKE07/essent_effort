<?php

namespace App\Http\Controllers\ScriptDistribution;

use Inertia\Inertia;
use App\Models\StateLga;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LgaScriptDistribution;

class AdminController extends Controller
{
    public function index(Request $request)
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
        return Inertia::render('ScriptDistribution/Index');
    }
}
