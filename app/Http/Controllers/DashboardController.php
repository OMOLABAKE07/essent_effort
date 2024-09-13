<?php

namespace App\Http\Controllers;

use App\Models\ClassTeacher;
use App\Models\StaffTransfer;
use App\Models\SubjectTeacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function classTeacher(Request  $request)
    {
        $user = Auth::user();
        return  ClassTeacher::join('class_schools as cs', 'class_teachers.class_school_id', 'cs.id')
        ->join('class_descriptions as cd', 'cs.class_description_id', 'cd.id')
        ->join('class_programmes as cp', 'cd.class_programme_id', 'cp.id')
        ->join('classes', 'cp.classes_id', 'classes.id')->where([
            'user_id'=> $user->id, 
            'session_term_id' => getActiveSessionTerm()->id
        ])->selectRaw('class_teachers.*, cd.name as class_desc, classes.name as class_name')
        ->get();

    }


    public function subjectTeacher(Request $request, $user_id = null)
    {
        $user = (!is_null($user_id)) ? $user_id :  $request->user()->id;

        $active_term = getActiveSessionTerm()->id;
        
        return  DB::select("SELECT s.*, c.name AS class_name, cd.name AS arm_name, p.name AS prog_name, COUNT(cr.id) AS no_of_reg FROM course_registrations cr 
                            JOIN registrations r on cr.registration_id = r.id 
                            JOIN subject_teachers st ON st.subject_id = cr.subject_id  AND r.session_term_id = st.session_term_id
                            JOIN teachers t ON st.user_id = t.user_id
                            AND st.session_term_id = r.session_term_id 
                            AND st.class_school_id = r.class_school_id
                            JOIN subjects s ON s.id = st.subject_id
                            JOIN class_schools cs ON cs.id = r.class_school_id AND cs.school_id = t.school_id
                            JOIN class_descriptions cd ON cd.id = cs.class_description_id
                            JOIN class_programmes cp ON cp.id = cd.class_programme_id
                            JOIN classes c ON c.id = cp.classes_id
                            JOIN programmes p ON cp.programme_id = p.id
                            WHERE st.user_id = '$user'
                            AND st.session_term_id = $active_term
                            GROUP BY st.class_school_id");
        
    }

}
