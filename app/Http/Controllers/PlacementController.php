<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Placement;
use App\Models\PlacementQuota;
use App\Models\Registration;
use App\Models\School;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PlacementController extends Controller
{


    public function quota_index()
    {
        return Inertia::render("Placement/SchoolQuota/index");
    }

    public function placement_index()
    {
        return Inertia::render("Placement/List/index");
    }

    public function get_active_placement_admission(Request $request)
    {
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
        ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
        ->where('apptype_id', 5)
        ->where('admissions.status', 'active')
        ->where('admissions.apply_status', 'active')
        ->select('*', 'admissions.id as admission_id')
        ->groupBy('admissions.id')
        ->first();

        return $admission;
    }

    public function get_paginated_schools(Request $request)
    {
        $sesid = ($request->has('filters.ses_id')) ? $request->input('filters.ses_id') : '-1';
        $school = School::with(['placementQuotas'=> function ($join) use ($sesid) {
            return $join->where('session_id', $sesid);
        }])
        ->where(['school_category' => 'public'])
        ->where('is_model', '!=', 'yes')
        ->whereIn('school_type_id', [2,4])
        ->orderBy('school_name', 'asc');

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $school->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $school->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $school->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $school->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%'.$request->input('filters.search').'%')
                    ->orWhere('school_email', 'like', '%'.$request->input('filters.search').'%')
                    ->orWhere('school_code', 'like', '%'.$request->input('filters.search').'%')
                    ->orWhere('school_phone', 'like', '%'.$request->input('filters.search').'%');
                });
            }
        }

        $data = $school->paginate(20);
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_placement_list_schools(Request $request)
    {
        $data = PlacementQuota::with('school')->orderBy('created_at', 'desc')->paginate(40);

        //    if(request()->has)
        return ($data);
    }

    public function store_quota(Request $request)
    {
        $quota = PlacementQuota::firstOrNew([
        'school_id' => $request->school_id,
        'session_id' => getActiveSessionTerm()->session_id
       ]);
        $quota->quota = $request->quota;
        $quota->session_id = $request->ses_id;
        $quota->school_id = $request->school_id;
        $quota->save();
        return true;
    }

  

    public function all_secondary(Request $request)
    {
        return response(School::whereIn('school_type_id', [2,4])->where('is_model', '!=', 'yes')->where('school_category', 'public')->get(), 200);
    }


    public function create(Request $request)
    {
        $data =  array_values(array_unique($request->sec_schools_ids));
        $checkDuplicate = $request->sec_schools_ids;
        $duplicateIDS=[];
        foreach ($data as $key => $value) {
            $duplicateCount=0;
            foreach ($checkDuplicate as $key => $value2) {
                if ($value2 == $value) {
                    $duplicateCount++;
                }
            }
            if ($duplicateCount > 1) {
                array_push($duplicateIDS, $value);
            }
        }
        if (count($duplicateIDS) > 0) {
            return response()->json($duplicateIDS, 400);
        }


        // Check for duplicate in db
        $checkDuplicate = Placement::where('pry_sch_id', $request->pry_id)
        ->join("schools", "schools.id", "placements.sec_sch_id")
        ->whereIn('sec_sch_id', $request->sec_schools_ids)->select("school_name")->get();
        if (count($checkDuplicate) > 0) {
            return response()->json($checkDuplicate, 405);
        }

        $dataToInsert = [];

        foreach ($request->sec_schools_ids as $key => $value) {
            $dataToInsert[]=["pry_sch_id" => $request->pry_id, "sec_sch_id" => $value, "created_at" => now(), "updated_at" => now()];
        }

        $insertData = DB::table("placements")->insert($dataToInsert);
        if ($insertData) {
            return response('Action successful', 200);
        }
        return response('Unable to compelete your request', 200);
    }



    public function show(Request $request)
    {
        $data = School::with('cachment_areas')->where('school_type_id', 1);
        if ($request->has("filters")) {
            if ($request->input("filters.search") != null) {
                $data->where('school_name', 'LIKE', '%'.$request->input("filters.search").'%');
            }
            if ($request->input("filters.lga") != null) {
                $data->where('state_lga_id', $request->input("filters.lga"));
            }
            if ($request->input("filters.school_category") != null) {
                $data->where('school_category', $request->input("filters.school_category"));
            }
        }
        $data = $data->orderBy('created_at', 'desc')->paginate(40);

        // dd($data1);

        // foreach ($data as $key => $value) {
        //     $value["secondary_schools"] = Placement::where('pry_sch_id', $value["id"])
        //     ->join('schools', 'schools.id', 'placements.sec_sch_id')->select('placements.id as placement_id', 'schools.*')->get();
        // }

        return response()->json(['status' => true, 'data' => $data]);
    }


    public function destroy(Request $request)
    {
        $data= Placement::where(['pry_sch_id' => $request->pryId, 'sec_sch_id' => $request->secId])->delete();
        if ($data) {
            return response('Action successful', 200);
        }
        return response('Unable to remove school ', 200);
    }
}
