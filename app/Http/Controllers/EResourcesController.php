<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class EResourcesController extends Controller
{
    public function index()
    {

        return Inertia::render('EResources/index');
    }

    public function fetch_e_resources(Request $request)
    {

        // dd($request);
        // dd($request->input('filters.progId'));

        $e_resources = DB::table('weeks')
            ->leftJoin('scheme_of_works', function ($join) use ($request) {
                $join->on('scheme_of_works.week_id', '=', 'weeks.id')
                ->where('scheme_of_works.class_programme_id', '=', $request->classSchId)
                ->where('scheme_of_works.session_term_id', '=', $request->sessTermId)
                ->where('scheme_of_works.subject_id', '=', $request->subjectId);
                // ->where('scheme_of_works.sub_school_id', '=', $this->subschool_id);
            })
            ->select('weeks.id as wk_id', 'weeks.week_name', 'scheme_of_works.*');

        return $e_resources->get();
    }
    
}
