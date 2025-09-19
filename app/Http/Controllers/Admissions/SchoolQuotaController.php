<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;

use App\Models\School;
use App\Models\SchoolQuoter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SchoolQuotaController extends Controller
{
    public function index()
    {
        $school_ids = DB::table("schools")->select('id')->get()->map(function($item) {
            return  ["school_id" => $item->id];
        })->toArray();

        $insert = DB::table("school_quoters")->insertOrIgnore($school_ids);

        return Inertia::render("Core/Structure/School/SchoolQuota/index");
    }

    public function paginated()
    {
        $quotas = SchoolQuoter::join('schools', 'school_quoters.school_id', 'schools.id')
                ->join('school_types', 'school_types.id', 'schools.school_type_id')
                ->selectRaw("school_quoters.*, schools.school_name, schools.school_logo,schools.school_code, 
                schools.school_category, school_types.type");

        if (request()->has("filters")) {
            if (!is_null(request()->input("filters.lga"))) {
                $quotas->where('schools.state_lga_id', request()->input("filters.lga"));
            }
            if (!is_null(request()->input("filters.set"))) {
                if (request()->input("filters.set") =='yes') {
                    $quotas->where('total_students', '!=', '');

                } else {
                    $quotas->where('total_students','=', '');

                }
            }
        }
        return response()->json(['status' => true, 'data' => $quotas->paginate(40)],200);
    }

    public function update_total_student()
    {
        $update_quota = SchoolQuoter::where('id', request()->id)->update([
            'total_students' => request()->total_students
        ]);

        return response('Successfully updated');
    }
}
