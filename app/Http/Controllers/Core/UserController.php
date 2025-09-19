<?php

namespace App\Http\Controllers\Core;

use App\Models\User;
use Inertia\Inertia;
use App\Models\UserType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\School;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Core/Users/Index');
    }


    public function get_user(Request $request)
    {
        $users = User::with('lgas');

        // check if filters are being selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.user_type'))) {
                $users->where('user_type_id', $request->input('filters.user_type'));
            }

            if (!is_null($request->input('filters.search'))) {
                $users->where(function ($query) use ($request) {
                    $query->orwhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('user_id', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhereRaw("CONCAT(lname, ' ', fname, ' ', mname) LIKE '%{$request->input('filters.user')}%'");
                });
            }
        }

        return response()->json(['status' => true, 'data' => $users->paginate(50)]);
    }

    public function search_user(Request $request)
    {


        $users =  User::where('users.id', '!=', '');

        $ministry_staff = $request->user()->ministry_staff ?? false;
        if ($ministry_staff && $ministry_staff->staff_type == 'zonal' && $ministry_staff->zonal_lga_id) {
            $ministry_staff_category = 'all';
            if ($ministry_staff->ministry_staff_category == 'subeb') {
                $ministry_staff_category = [1];
            }
            if ($ministry_staff->ministry_staff_category == 'tescom') {
                $ministry_staff_category = [2, 3, 4];
            }
            $users->leftJoin('teachers as t', 't.user_id', 'users.id')
                ->leftJoin('students as s', 's.user_id', 'users.id')
                ->leftJoin('schools as s1', 's1.id', 't.school_id')
                ->leftJoin('schools as s2', 's2.id', 's.school_id')
                ->orWhere('s1.state_lga_id', $ministry_staff->zonal_lga_id)
                ->orWhere('s2.state_lga_id', $ministry_staff->zonal_lga_id)
                ->where(function ($query) use ($ministry_staff_category) {
                    $query->orWhereIn('s1.school_type_id', $ministry_staff_category);
                    $query->orWhereIn('s2.school_type_id', $ministry_staff_category);
                });
        }

        $teacher = $request->user()->teacher ?? false;
        if ($teacher) {
            $users->leftJoin('teachers as t', 't.user_id', 'users.id')
                ->leftJoin('students as s', 's.user_id', 'users.id')
                ->where(function ($query) use ($teacher) {
                    $query->orWhere('t.school_id', $teacher->school_id);
                    $query->orWhere('s.school_id', $teacher->school_id);
                });
        }
        // check if filters are being selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.user_type'))) {
                $users->where('user_type_id', $request->input('filters.user_type'));
            }

            if (!is_null($request->input('filters.user'))) {
                $users->where(function ($query) use ($request) {
                    $query->orWhere('lname', 'like', '%' . $request->input('filters.user') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.user') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.user') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.user') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.user') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.user') . '%')
                        ->orWhereRaw("CONCAT(lname, ' ', fname, ' ', mname) LIKE '%{$request->input('filters.user')}%'");
                });
            }
        }
        $users->select('users.*');
        return response()->json(['status' => true, 'data' => $users->limit(10)->get()]);
    }

    public function search_user_of_choice(Request $request)
    {
        // dd($request->all());
        $users =  User::where('users.id', '!=', '');

        // check if filters are being selected
        if ($request->has('filters')) {

            if (!is_null($request->usertype)) {
                if ($request->usertype == 4) {
                    $users->join('students', 'students.user_id', 'users.id')
                        ->join('schools', 'schools.id', 'students.school_id')
                        ->join('state_lgas', 'state_lgas.id', 'schools.state_lga_id')
                        ->join('states', 'states.id', 'state_lgas.state_id')
                        ->where('users.user_type_id', $request->usertype);

                    if ($request->user()->ministry_staff) {
                        switch ($request->user()->ministry_staff->ministry_staff_category) {
                            case 'subeb':
                                $users->where('schools.school_type_id',  1);
                                break;
                            case 'tescom':
                                $users->where('schools.school_type_id', '>', 1);
                                break;

                            default:
                                # code...
                                break;
                        }
                    }

                    // restric teacher record for zonal officer
                    if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
                        $users->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
                    }

                    if (!is_null($request->input('filters.user'))) {
                        $users->where(function ($query) use ($request) {
                            $query->orWhere('lname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('fname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('mname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('email', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('phone', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('userid', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhereRaw("CONCAT(lname, ' ', fname, ' ', mname) LIKE '%{$request->input('filters.user')}%'");
                        });

                        $users->select('users.*', 'schools.school_name', 'states.stname', 'state_lgas.lganame');
                        return response()->json(['status' => true, 'data' => $users->get()]);
                    }
                }
                if ($request->usertype == 3) {
                    $users->join('teachers', 'teachers.user_id', 'users.id')
                        ->join('schools', 'schools.id', 'teachers.school_id')
                        ->join('state_lgas', 'state_lgas.id', 'schools.state_lga_id')
                        ->join('states', 'states.id', 'state_lgas.state_id')
                        ->where('users.user_type_id', $request->usertype);


                    if ($request->user()->ministry_staff) {
                        switch ($request->user()->ministry_staff->ministry_staff_category) {
                            case 'subeb':
                                $users->where('schools.school_type_id',  1);
                                break;
                            case 'tescom':
                                $users->where('schools.school_type_id', '>', 1);
                                break;

                            default:
                                # code...
                                break;
                        }
                    }

                    // restric teacher record for zonal officer
                    if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
                        $users->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
                    }

                    if (!is_null($request->input('filters.user'))) {
                        $users->where(function ($query) use ($request) {
                            $query->orWhere('lname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('fname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('mname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('email', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('phone', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('userid', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhereRaw("CONCAT(lname, ' ', fname, ' ', mname) LIKE '%{$request->input('filters.user')}%'");
                        });

                        $users->select('users.*', 'schools.school_name', 'states.stname', 'state_lgas.lganame');
                        return response()->json(['status' => true, 'data' => $users->get()]);
                    }
                }
            }
        }
    }

    public function search_user_in_school(Request $request)
    {

        // dd($request->usertype);
        $users =  User::where('users.id', '!=', '');

        // check if filters are being selected
        if ($request->has('filters')) {

            if (!is_null($request->usertype)) {
                if ($request->usertype == 4) {
                    $users->join('students', 'students.user_id', 'users.id')
                        ->join('schools', 'schools.id', 'students.school_id')
                        ->join('state_lgas', 'state_lgas.id', 'schools.state_lga_id')
                        ->join('states', 'states.id', 'state_lgas.state_id')
                        ->where(['users.user_type_id' => $request->usertype, 'students.school_id' => $request->sch_id]);

                    if ($request->user()->ministry_staff) {
                        switch ($request->user()->ministry_staff->ministry_staff_category) {
                            case 'subeb':
                                $users->where('schools.school_type_id',  1);
                                break;
                            case 'tescom':
                                $users->where('schools.school_type_id', '>', 1);
                                break;

                            default:
                                # code...
                                break;
                        }
                    }

                    // restric teacher record for zonal officer
                    if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
                        $users->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
                    }

                    if (!is_null($request->input('filters.user'))) {
                        $users->where(function ($query) use ($request) {
                            $query->orWhere('lname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('fname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('mname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('email', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('phone', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('userid', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhereRaw("CONCAT(lname, ' ', fname, ' ', mname) LIKE '%{$request->input('filters.user')}%'");
                        });

                        $users->select('users.*', 'schools.school_name', 'states.stname', 'state_lgas.lganame');
                        return response()->json(['status' => true, 'data' => $users->get()]);
                    }
                }
                if ($request->usertype == 3) {
                    $users->join('teachers', 'teachers.user_id', 'users.id')
                        ->join('schools', 'schools.id', 'teachers.school_id')
                        ->join('state_lgas', 'state_lgas.id', 'schools.state_lga_id')
                        ->join('states', 'states.id', 'state_lgas.state_id')
                        ->where(['users.user_type_id' => $request->usertype, 'teachers.school_id' => $request->sch_id]);

                    if ($request->user()->ministry_staff) {
                        switch ($request->user()->ministry_staff->ministry_staff_category) {
                            case 'subeb':
                                $users->where('schools.school_type_id',  1);
                                break;
                            case 'tescom':
                                $users->where('schools.school_type_id', '>', 1);
                                break;

                            default:
                                # code...
                                break;
                        }
                    }

                    // restric teacher record for zonal officer
                    if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
                        $users->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
                    }

                    if (!is_null($request->input('filters.user'))) {
                        $users->where(function ($query) use ($request) {
                            $query->orWhere('lname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('fname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('mname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('email', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('phone', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('userid', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhereRaw("CONCAT(lname, ' ', fname, ' ', mname) LIKE '%{$request->input('filters.user')}%'");
                        });

                        $users->select('users.*', 'schools.school_name', 'states.stname', 'state_lgas.lganame');
                        return response()->json(['status' => true, 'data' => $users->get()]);
                    }
                }
            }
        }
    }

    public function search_school(Request $request)
    {

        dd($request->all());
        $users =  School::where('users.id', '!=', '');

        // check if filters are being selected
        if ($request->has('filters')) {

            if (!is_null($request->usertype)) {
                if ($request->usertype == 4) {
                    $users->join('students', 'students.user_id', 'users.id')
                        ->join('schools', 'schools.id', 'students.school_id')
                        ->join('state_lgas', 'state_lgas.id', 'schools.state_lga_id')
                        ->join('states', 'states.id', 'state_lgas.state_id')
                        ->where('users.user_type_id', $request->usertype);

                    if (!is_null($request->input('filters.user'))) {
                        $users->where(function ($query) use ($request) {
                            $query->orWhere('lname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('fname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('mname', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('email', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('phone', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhere('userid', 'like', '%' . $request->input('filters.user') . '%')
                                ->orWhereRaw("CONCAT(lname, ' ', fname, ' ', mname) LIKE '%{$request->input('filters.user')}%'");
                        });

                        $users->select('users.*', 'schools.school_name', 'states.stname', 'state_lgas.lganame');
                        return response()->json(['status' => true, 'data' => $users->get()]);
                    }
                }
            }
        }
    }

    public function get_user_type(Request $request)
    {
        $user_type = UserType::orderBy('id')->get();
        return response()->json(['status' => true, 'data' => $user_type]);
    }

    function doLoginAs(Request $request)
    {

        //Todo check if request is student the ensure user has permission login as student
        session(['previous_user' => Auth::user()]);
        $user = User::where('id', $request->id)->firstOrFail();


        if ($user->user_type_id == 4) {
            if ($request->user()->can('core.users.students.login_as')) {
                Auth::loginUsingId($request->id);
                activity()->log('You login As ' . $user->userid . '-' . $user->fname . '-' . $user->lname . '-' . $user->mname);
            }
        } else {
            if ($request->user()->can('core.users.teachers.login_as')) {
                Auth::loginUsingId($request->id);
                activity()->log('You login As ' . $user->userid . '-' . $user->fname . '-' . $user->lname . '-' . $user->mname);
            }
        }
        return redirect()->route('dashboard');
    }



    function dologinback(Request $request)
    {
        session(['previous_user' => null]);
        Auth::loginUsingId($request->id);
        return redirect()->route('dashboard');
    }

    function previousLoggedUser(Request $request)
    {
        return session('previous_user');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'lname' => 'required',
            'mname' => 'required',
            'fname' => 'required',
            'email' => 'required',
            'sex' => 'required',
        ]);

        $check_img = explode(':', $request->image);

        if ($check_img[0] == 'http' || $check_img[0] == 'https') {
            $image = $request->image;
        } else {
            //  get the uploaded file from the base64 encoded format and store in variable
            if (strpos($request->image, ',') !== false) {
                $data = explode(',', $request->image)[1];
            }

            $data = base64_decode($data);                                                   //   decode base64 encoded file and store in variable
            $path = storage_path('app/public/Users/images/');         //   define the file storage path to store the file
            $filename = time() . '.png';                                                      //   define a default file name

            //  check if file storage path already exists. If No, create a new one
            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            //  save file in file storage path
            file_put_contents($path . $filename, $data);
            $image = asset('storage/Relocation/images/' . $filename);
        }

        User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'mname' => $request->mname,
            'sex' => $request->sex,
            'email' => $request->email,
            'image' => $image,
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make(strtolower($request->lname)),
            'user_type_id' => $request->user_type_id,
        ]);
    }

    public function update(Request $request)
    {

        $request->validate([
            'lname' => 'required',
            'mname' => 'required',
            'fname' => 'required',
            'email' => 'required',
            'sex' => 'required',
        ]);

        $check_img = explode(':', $request->image);

        User::where('id', $request->id)->update([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'mname' => $request->mname,
            'sex' => $request->sex,
            'email' => $request->email,
            'user_type_id' => $request->user_type_id,
        ]);
    }

    public function resetPassword(Request $request)
    {
        User::where('id', $request->id)->update([
            'password' => Hash::make($request->lname),
        ]);
        return true;
    }


    // public function profile($user_id) {
    //    $user = User::with(['teacher', 'student', 'ministry_staff'])->where('id', $user_id)->first();
    //    return Inertia::render("Core/Users/Profile", [
    //        'data' => $user
    //    ]);
    // }

}
