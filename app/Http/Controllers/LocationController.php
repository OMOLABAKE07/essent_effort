<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('GoogleMap/Index');
    }


    public function details(Request $request, $school_id = null)
    {
        $school = School::query();

        if ($request->user()->teacher /*&& $request->user()->teacher->is_school_admin == 'yes'*/) {
            $school->where('id', $request->user()->teacher->school_id);
        } else {
            $school->where('id', $school_id);
        }
        return Inertia::render('GoogleMap/Details', ['school' => $school->first()]);
    }


    public function update(Request $request, $school_id)
    {

        $school = School::where('id', $school_id)->first();
        $school->longitude = $request->lng;
        $school->latitude = $request->lat;
        $school->save();

        return response()->json(['status' => true, 'data' => $school]);
    }


    public function uploadSchoolPicture(Request $request)
    {
        // dd($request->school_id);
        $image_url = [];
        $files = $request->file('imagesArray');

        $count = 0;
        foreach ($files as $file) {
            $image_url[] = uploadAvater($file, "school_picture/{$request->school_code}/", "picture_" . ++$count, true);
            if ($count == 4) break;
        }
        $school = School::where('id', $request->school_id)->first();
        $school->school_pictures = $image_url;
        $school->save();

        return response()->json(['status' => true, 'data' => $school->fresh()]);
    }

    public function get_paginated_schools(Request $request)
    {
        $school = School::select('schools.*', 'schools.address as sch_addr', 'schools.id AS schid', 'school_types.type',  'state_lgas.lganame')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('school_admission_categories', 'schools.school_admission_category_id', '=', 'school_admission_categories.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->leftJoin('teachers', function ($join) {
                $join->on('teachers.school_id', '=', 'schools.id')
                    ->where('teachers.is_school_admin', '=', 'yes')->limit(1);
            })
            ->leftJoin('users', 'teachers.user_id', '=', 'users.id')
            ->whereNotNull('latitude')->whereNotNull('longitude')
            ->orderBy('school_name', 'asc');

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $school->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $school->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        // Restric query if auth user is zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $school->where('state_lgas.id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $school->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $school->where('schools.school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $school->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = $school->paginate(20);
        return response()->json(['status' => true, 'data' => $data]);
    }


    public function getSchoolAnalytics(Request $request)
    {
        $school = School::without(['lga', 'schoolType', 'schoolAdmissionCategory'])->select(
            'school_types.type',
            DB::raw("SUM(CASE WHEN(schools.school_category = 'public') THEN 1 ELSE 0  END) AS tot_public"),
            DB::raw("SUM(CASE WHEN(schools.school_category = 'private') THEN 1 ELSE 0  END) AS tot_private")
        )
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('school_admission_categories', 'schools.school_admission_category_id', '=', 'school_admission_categories.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id');


        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $school->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $school->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        // Restric query if auth user is zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $school->where('state_lgas.id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $school->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $school->where('schools.school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $school->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = $school->groupBy('school_types.type')->orderBy('school_types.id', 'asc')->get();
        return response()->json(['status' => true, 'data' => $data]);
    }
}
