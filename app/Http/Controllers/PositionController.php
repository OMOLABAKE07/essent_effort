<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Position/Index');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function ManagePosition()
    {
        return Inertia::render('Position/ManagePosition');
    }

    public function getPositions()
    {
       $position = Position::all();
       return response()->json(['data' => $position], 200);
    }

    public function deletePosition($position_id)
    {
       $position = Position::where('id', $position_id)->delete();
       return response()->json(['message' => "Successfully Deleted Position"], 200);
    }



    public function addPosition(Request $request)
    {
        $position = Position::create([
            'position_name' => $request->position_name,
            'status' => 'active',
        ]);
        
       return response()->json(['message' => "Successfully Created Position"], 200);
    }


    public function updatePosition(Request $request)
    {
       $position = Position::where('id', $request->id)->update([
            'position_name' => $request->position_name,
            'status' => 'active',
       ]);

       return response()->json(['message' => "Successfully Updated Position"], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getTeacherAndPosition(Request $request, $school_id)
    {
        $data = Position::leftJoin('appointments as ap', function ($join) use($request, $school_id) {
                    $join->on('ap.position_id', '=', 'positions.id')
                        ->where('ap.school_id', '=', $school_id)
                        ->where('ap.session_term_id', $request->ses_term_id);
                })
                ->select('positions.*', 'ap.user_id', 'ap.display_name')
                ->get();

        return $data;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function saveTeacherAndPosition(Request $request, $school_id)
    {
        
        foreach ($request->data as $key => $value) {
            if($value['user_id']){

                $InitialPrincipal = User::join('appointments as ap', 'ap.user_id', 'users.id')
                                ->where([
                                'ap.school_id' => $school_id,
                                'position_id' => 1
                                ])->get();
                foreach ($InitialPrincipal as $key => $user) {
                    Appointment::where([
                            'school_id' => $school_id,
                            'position_id' => 1,
                            'user_id' => $user->user_id
                            ])->update(['status' => 'inactive']);

                            $user = User::where('id', $user->user_id)->first();
                            $user->removeRole('principal');
                    }
                    

                $teacher = Appointment::firstOrNew([
                    'position_id' => $value['id'], 
                    'school_id' => $school_id, 
                    'session_term_id' => $request->filter['ses_term_id'] 
                ]);
                $teacher->display_name = $value['display_name'];
                $teacher->user_id = $value['user_id'];
                $teacher->status = 'active';
                $teacher->save();

                $user = User::where('id', $value['user_id'])->first();
                $roles = Role::where('name', 'principal')->first();
                $user->roles()->attach($roles);

            }
        }
       return true;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Http\Response
     */
    public function removeTeacher(Request $request, $school_id)
    {
        $user = User::where('id', $request->data['user_id'])->first();
        $user->removeRole('principal');
        
        $app = Appointment::where(['user_id' => $request->data['user_id'],
        'school_id' => $school_id,
        'position_id' => $request->data['id'],
        'session_term_id' => $request->session_term_id,
        ])->delete();

        return true;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Http\Response
     */
    public function edit(Position $position)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Position $position)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Http\Response
     */
    public function destroy(Position $position)
    {
        //
    }
}
