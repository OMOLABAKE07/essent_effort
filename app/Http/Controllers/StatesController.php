<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\SchoolType;
use App\Models\State;
use App\Models\StateLga;
use Illuminate\Http\Request;

class StatesController extends Controller
{
    /**
     * Get State Data
     */
    public function states()
    {
        return State::all();
    }
    /**
     * Get State Data
     */
    public function states_without_ogun()
    {
        return State::Where('id', '!=', '27')->get();
    }

    public function getState(Request $request)
    {

        return StateLga::where('id', $request->id)->first();
    }

    public function state(Request $request)
    {
        return State::where('id', 2);
    }


    public function technical_lgas(Request $request, $id)
    {
        if (!$id) {
            return StateLga::all();
        }


        return StateLga::select('state_lgas.*')->join('schools', 'schools.state_lga_id', 'state_lgas.id')->where('state_lgas.state_id', $id)->where('schools.school_type_id', 5)->with('state')->get();
    }


    public function lgas(Request $request, $id)
    {
        if (!$id) {
            return StateLga::all();
        }
        return StateLga::where('state_id', $id)->with('state')->get();
    }

    public function state_lgas(Request $request, $id)
    {
        if (!$id) {
            return StateLga::all();
        }
        return StateLga::where('state_id', $id)->with('state')->get();
    }

    


    public function fetchPrimarySchool(Request $request, $lgaid)
    {
        $school = School::where(['school_category' => 'public', 'school_type_id' => 1, 'state_lga_id' => $lgaid])->orderBy('school_name', 'asc')->get();
        return $school;
    }

    public function fetchSecondarySchool(Request $request, $lgaid, $sch_type)
    {
        $school = School::where(['school_category' => 'public', 'state_lga_id' => $lgaid, 'school_type_id' => $sch_type])->orderBy('school_name', 'asc')->get();
        return $school;
    }

    public function school_type()
    {
        $schType = SchoolType::where('id', '!=', 1)->get();
        return $schType;
    }


    public function getMyLga(Request $request)
    {
        $state_id = config('keys.my_state_id');
        return StateLga::where('state_id', $state_id)->with('state')->get();
    }


    public function moest_lgas(Request $request)
    {
        $state_lga = StateLga::where('state_id', config('moest.state_id'))->with('state');

        $ministry_staff = $request->user()->ministry_staff ?? false;

        if ($ministry_staff && $ministry_staff->staff_type == 'zonal' && $ministry_staff->zonal_lga_id) {
            $state_lga->where('id', $ministry_staff->zonal_lga_id);
        }

        // dd($ministry_staff);

        return $state_lga->get();
    }

    public function getLgaForEdutams($state_id)
    {
        return StateLga::where('state_id', $state_id)->with('state')->get();
    }
}
