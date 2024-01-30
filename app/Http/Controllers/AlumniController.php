<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AlumniController extends Controller
{
    public function index(Request $request)
    {

        return Inertia::render('Alumni/Index');
    }

    public function admin_index()
    {
        return Inertia::render('Alumni/Admin');
    }

    public function paginated_alumni()
    {
        $data = Alumni::select('*');

        $result = $data->orderBy('alumni.created_at')->paginate(40);
        return response()->json(['status' => true, 'data' => $result]);
    }

    public function form(Request $request, $id)
    {
        return Inertia::render('Alumni/PrintAlumniForm', ['application_id' => $id]);
    }


    public function details(Request $request, $id)
    {
        $data = Alumni::where('id', $id)->first();

        if ($data) return response()->json(['status' => true, 'data' => $data], 200);
        return response()->json(['status' => true, 'data' => []], 405);
    }

    public function create()
    {
        $check = Alumni::orWhere('email', request()->email)
            ->orWhere('phone', request()->phone)
            ->first();

        if (!is_null($check)) {
            return response()->json(['data' => $check->id], 500);
        }

        $value = request()->physical_challeng == true ? 1 : 0;
        $path = 'applicant_passport/';
        $passport_name = 'passport_' . request()->user_id;
        $applicants_details = Alumni::create([
            'title' => request()->title,
            'fname' => request()->fname,
            'lname' => request()->lname,
            'mname' => request()->mname,
            'email' => request()->email,
            'phone' => request()->phone,
            'gender' => request()->gender,
            'lga_id' => request()->lga_id,
            'pry_sch_id' => request()->pry_sch_id,
            'pry_sch_category' => request()->pry_sch_category,
            'pry_sch_lga_id' => request()->pry_sch_lga_id,
            'pry_sch_from' => request()->pry_sch_from,
            'pry_sch_to' => request()->pry_sch_to,
            'sec_sch_id' => request()->sec_sch_id,
            'sec_sch_category' => request()->sec_sch_category,
            'sec_sch_lga_id' => request()->sec_sch_lga_id,
            'sec_sch_from' => request()->sec_sch_from,
            'sec_sch_to' => request()->sec_sch_to,
            'company_name' => request()->company_name,
            'industry_area' => request()->industry_area,
            'role' => request()->role,
            'association_name' => request()->association_name,
            'association_position' => request()->association_position,
            'tenure_of_office_from' => request()->tenure_of_office_from,
            'tenure_of_office_to' => request()->tenure_of_office_to,
        ]);
        return $applicants_details;
    }

    public function osf(Request $request,)
    {
        return Inertia::render('Osf/Index');
    }
}
