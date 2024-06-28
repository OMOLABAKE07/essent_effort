<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\GuardianWard;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class GuardiansController extends Controller
{
    function index()
    {
        return Inertia::render('Core/Users/Guardian/Index');
    }

    public function create(Request $request)
    {
        try {
            $guardian = '';
            $request->validate([
                'lname' => 'required',
                'fname' => 'required',
                'mname' => 'required',
                'address' => 'required',
                'sex' => 'required',
                'title' => 'required',
                'relationship' => 'required'
            ]);

            $path = 'avatars/parents/';

            DB::transaction(function () use ($request, $path, $guardian) {
                $user = User::create([
                    'fname' => $request->fname,
                    'lname' => $request->lname,
                    'mname' => $request->mname,
                    'sex' => $request->sex,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'email' => $request->email,
                    'password' => Hash::make($request->lname),
                    'user_type_id' => 5,
                    'email_verified_at' => Carbon::now()
                ]);
                $guardian = Guardian::create([
                    'user_id' => $user->id,
                    'title' => $request->title,
                    'occupation' => $request->occupation,
                    'relationship' => $request->relationship
                ]);
                $user->image =  ($request->image == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($request->image, $path, $user->id);
                $user->save();
            });
            return response()->json(['status' => true, 'data' => $guardian]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function attach_student(Request $request)
    {
        $students_id  = array_map(
            fn ($item) =>  $item['user_id'],
            $request->input("filters.students")
        );
        $g_wards = GuardianWard::where('guardian_ward_user_id', $request->input("filters.guardian_id"))
            ->whereIn('student_ward_user_id', $students_id)->join("users as student", "guardian_wards.student_ward_user_id", "student.id")
            ->get();

        if (count($g_wards) < 1) {
            foreach ($request->input("filters.students") as $key => $value) {
                $g_wards = GuardianWard::create([
                    'guardian_ward_user_id' => $request->input("filters.guardian_id"),
                    'student_ward_user_id' => $value['user_id']
                ]);
            }

            return response()->json(['status' => true, 'data' => 'Students added successfully']);
        }

        return response()->json($g_wards, 207);
    }

    public function getPaginatedGuardian(Request $request)
    {

        try {

            $guardians =  Guardian::join('users', 'guardians.user_id', '=', 'users.id')
                ->select(
                    'guardians.*',
                    'users.*',
                    'stlg.lganame',
                    'stlg.id as lga_id',
                    'users.id as id'
                )
                ->leftJoin('state_lgas as stlg', function ($join) {
                    $join->on('stlg.id', '=', 'users.lga_id');
                });

            // ->leftJoin('guardian_wards', 'users.id', 'guardian_wards.student_ward_user_id')
            // ->where('guardian_wards.guardian_ward_user_id', 'guardians.user_id');


            // restric teacher record for zonal officer
            if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
                $guardians->where('users.lga_id', $request->user()->ministry_staff->zonal_lga_id);
            }

            if (auth()->user()->user_type_id == 3) {
                $teachers_school_id = Teacher::where('user_id', auth()->user()->id)->select('school_id')->first();
            } else {
                $teachers_school_id = "";
            }



            // Restrict teacher records for school Admin
            if ($request->user()->teacher && $request->user()->teacher->is_school_admin == 'yes') {
                $guardians = $guardians
                    ->leftJoin('guardian_wards', 'guardian_wards.guardian_ward_user_id', '=', 'guardians.user_id')
                    ->leftJoin('students', function ($join) use ($request) {
                        $join->on('guardian_wards.student_ward_user_id', '=', 'students.user_id')
                            ->where('students.school_id', '=', $request->user()->teacher->school_id);
                    })
                    ->leftJoin('schools', 'students.school_id', '=', 'schools.id')
                    ->where('students.school_id', $request->user()->teacher->school_id);
            }

            if (!is_null($request->input('filters.lga'))) {
                $guardians->where('users.lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters')) {

                if (!is_null($request->input('filters.sex'))) {
                    $guardians->where('sex', $request->input('filters.sex'));
                }

                if (!is_null($request->input('filters.search'))) {
                    $guardians->where(function ($query) use ($request) {
                        $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            }

            $data = $guardians->orderBy('users.created_at', 'DESC')->paginate(20);


            foreach ($data as $key => $value) {

                if ($teachers_school_id) {

                    $value->total_count = GuardianWard::join('users', 'guardian_wards.student_ward_user_id', 'users.id')
                        ->join('students', 'users.id', 'students.user_id')
                        ->where([
                            'guardian_wards.guardian_ward_user_id' =>  $value->id,
                            'students.school_id' => $teachers_school_id->school_id
                        ])
                        ->count();

                    $value->student = User::join('guardian_wards', 'users.id', 'guardian_wards.student_ward_user_id')
                        ->where([
                            'guardian_wards.guardian_ward_user_id' => $value->user_id,
                            'students.school_id' => $teachers_school_id->school_id
                        ])
                        ->select('users.userid', 'users.fname', 'users.lname', 'users.mname', 'users.id as student_id', 'users.image')
                        ->join('students', 'guardian_wards.student_ward_user_id', 'students.user_id')
                        ->get();
                } else {
                    $value->total_count = GuardianWard::where('guardian_ward_user_id', $value->user_id)->count();

                    $value->student = User::join('guardian_wards', 'users.id', 'guardian_wards.student_ward_user_id')
                        ->where('guardian_wards.guardian_ward_user_id', $value->user_id)
                        ->select('users.userid', 'users.fname', 'users.lname', 'users.mname', 'users.id as student_id', 'users.image')->get();
                }
            }

            return response()->json(['status' => true, 'data' => $data]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function edit(Request $request)
    {
        // dd(Hash::make($request->lname));
        try {
            $guardian = '';
            DB::transaction(function () use ($request, $guardian) {
                $user = User::where('id', $request->id)->update([
                    'fname' => $request->fname,
                    'lname' => $request->lname,
                    'mname' => $request->mname,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'sex' => $request->sex,
                    'email_verified_at' => Carbon::now()
                ]);
                $guardian = Guardian::where('user_id', $request->user_id)->update([
                    'user_id' => $request->id,
                    'title' => $request->title,
                    'occupation' => $request->occupation,
                    'relationship' => $request->relationship
                ]);
            });
            return response()->json(['status' => true, "data" => $guardian], 200);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function get_parent_analytics(Request $request)
    {
        $analytics = Guardian::join('users', 'guardians.user_id', '=', 'users.id')
            ->select(DB::raw("COUNT(guardians.user_id) AS total,
                            SUM(users.sex = 'male') AS male,
                            SUM(users.sex = 'female') AS female"));

        // dd($analytics->first());
        return response()->json(['status' => true, 'data' => $analytics->first()]);
    }
}
