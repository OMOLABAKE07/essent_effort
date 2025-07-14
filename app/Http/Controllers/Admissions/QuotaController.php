<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;

use App\Models\Quota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class QuotaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render("Core/Structure/School/SchoolQuota/Index");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       $quota = Quota::firstOrNew([
        'school_id' => $request->school_id,
        'session_term_id' => $request->session_term_id
       ]);
       $quota->quota = $request->quota;
       $quota->cut_off_mark = $request->cut_off_mark;
       $quota->save();
       return true;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Quota  $quota
     * @return \Illuminate\Http\Response
     */
    public function show(Quota $quota)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Quota  $quota
     * @return \Illuminate\Http\Response
     */
    public function edit(Quota $quota)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Quota  $quota
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Quota $quota)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Quota  $quota
     * @return \Illuminate\Http\Response
     */
    public function destroy(Quota $quota)
    {
        //
    }


    public function get_paginated_schools(Request $request)
    {

        
        $school = DB::table('schools')
                    ->select('schools.*', 'schools.address as sch_addr','schools.id AS schid', 'school_types.type', 'state_lgas.lganame', 'quota')
                    ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
                    ->join('school_admission_categories', 'schools.school_admission_category_id', '=','school_admission_categories.id')
                    ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
                    ->leftJoin('quotas', function($join){
                        $join->on( 'quotas.school_id', '=', 'schools.id')
                            ->where('quotas.session_term_id', '=', getActiveSessionTerm()->id);
                    })
                    ->orderBy('school_name', 'asc');

                                

        // Restric query if auth user is zonal officer

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $school->where('state_lgas.id' , $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $school->where('school_type_id' , $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $school->where('schools.school_category' , $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $school->where(function($query) use ($request) {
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

}
