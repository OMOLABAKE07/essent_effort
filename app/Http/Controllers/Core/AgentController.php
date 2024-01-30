<?php

namespace App\Http\Controllers\Core;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GuardianWard;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       
        return Inertia::render('Core/Users/Agent/Index');

    }

    public function create(Request $request)
    {

        $guardian = '';
        $request->validate([
            'lname' => 'required',
            'fname' => 'required',
            'mname' => 'required',
            'address' => 'required',
            'sex' => 'required',               
        ]);

            $path = 'avatars/parents/';  
        
        $agent = DB::transaction(function() use($request, $path, $guardian) {
            $user = User::create([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'sex' => $request->sex,
                'phone' => $request->phone,
                'address' => $request->address,
                'email' => $request->email,
                'password' => Hash::make($request->lname),
                'user_type_id' => 6,
            ]);
            // $guardian = Guardian::create([
            //     'user_id' => $user->id,
            // ]);
            $user->image =  ($request->image == "undefined")? "https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png" : uploadAvater($request->image, $path, $user->id);
            $user->save();   
        });
        return response()->json(['status' =>true, 'data' => $agent]);
    }


    public function getPaginatedAgent(Request $request)
    {

       
        $guardians = User::where('users.user_type_id', '6');
    
        if ($request->has('filters')) {
            
            if (!is_null($request->input('filters.sex'))) {
                $guardians->where('sex', $request->input('filters.sex'));
            }

            if (!is_null($request->input('filters.search'))) {
                $guardians->where(function($query) use($request){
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
       
        if (auth()->user()->user_type_id == 3) {
            $teachers_school_id = Teacher::where('user_id', auth()->user()->id)->select('school_id')->first();
        } else {
            $teachers_school_id = "";
        }
        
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
    
        return response()->json([ 'status' => true, 'data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $guardian = '';
        DB::transaction(function() use($request, $guardian) {
            $user = User::where('id', $request->id)->update([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'email' => $request->email ,
                'phone' => $request->phone,
                'address' => $request->address,
                'sex' => $request->sex,
            ]);
        });
        return response()->json(['status' => true, "data" => $guardian], 200);
        
    }


    public function get_agent_analytics(Request $request)
    {
        $analytics = User::where('user_type_id', '=', 6)
                         ->select(DB::raw("COUNT(users.user_type_id) AS total, 
                            SUM(users.sex = 'male') AS male,
                            SUM(users.sex = 'female') AS female"))
                         ->get();
                            
        // $totalAnalytics =

        // dd($analytics);
        return response()->json(['status' => true, 'data' =>  $analytics]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
