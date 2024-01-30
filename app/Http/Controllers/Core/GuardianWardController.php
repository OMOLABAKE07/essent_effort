<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use App\Models\GuardianWard;


class GuardianWardController extends Controller
{
    public function index()
    {
        return Inertia::render('Core/Users/Ward/Index');
    }

    public function get_paginated_wards()
    {
        $parent_wards = GuardianWard::join('users', 'guardian_wards.student_ward_user_id', 'users.id')
        ->select('users.*', 'guardian_wards.guardian_ward_user_id as parent_id')->where('guardian_wards.guardian_ward_user_id', auth()->user()->id)
       ;

       if($parent_wards) 
       {
         return response()->json([ 'status' => true, 'data' => $parent_wards->orderBy('guardian_wards.created_at', 'DESC')->paginate(40)]);
       }
    }

    public function get_associated_students($id)
    {
      $all_students = GuardianWard::join('users', 'users.id', 'guardian_wards.student_ward_user_id')
      ->select('users.*')
      ->where('guardian_wards.guardian_ward_user_id', $id)->get();

        if ($all_students) {
           return response()->json($all_students);
        }

        return response()->json('No data found', 404);

    }

    public function manage_attached_students(Request $request)
    {
        $remove_student = GuardianWard::where('guardian_ward_user_id', $request->parent_id)
        ->whereIn('student_ward_user_id', $request->students_ids)->delete();

        if ($remove_student) {
            return response()->json([
                'mssg' => 'Students removed successfully'
            ], 200);
        }

        return response()->json([
            'mssg' => 'Unable to remove students, try again later'
        ], 404);
        
    }

    public function delete_attached_parent()
    {
       $remove_student = GuardianWard::where(['student_ward_user_id' => request()->st_id, 'guardian_ward_user_id' => request()->g_id])->delete();
       if ($remove_student) {
            return response()->json([
                'mssg' => 'Student removed successfully'
            ], 202);
       }
       return response()->json([
            'mssg' => 'Unable to remove student, try again later'
        ], 208);
    }

}
