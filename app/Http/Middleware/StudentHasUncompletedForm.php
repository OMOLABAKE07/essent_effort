<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\ClassTeacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentHasUncompletedForm
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        
        return $next($request);
        
        if(session()->has('previous_user')){
            return $next($request);
        }

        if ($request->user()->teacher && isCurrentClassTeacher($request->user()->id)) {
            
        
            $count = DB::table('students')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('schools', 'students.school_id', '=', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->join('state_lgas as sl', 'users.lga_id', '=', 'sl.id')
            ->join('registrations', 'users.id', 'registrations.user_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->join('class_teachers as ct', 'ct.class_school_id', 'cs.id')
            ->where('students.profile_completed', 'no')
            ->where('registrations.session_term_id', getActiveSessionTerm()->id)
            ->where('schools.id', $request->user()->teacher->school_id)
            ->where(function ($w) {
                return $w->whereNotIn('sex', ['male', 'female'])
                    ->orWhere('dob', '0000-00-00')
                    ->orWhereNull('dob')
                    //->orWhereNull('birth_cert_no')
                    ->orWhereNull('lga_id')
                    ->orWhereNull('lga_of_birth_id')
                    ->orWhereNull('physically_challenged');
            });
            
             // restric teacher record for school Admin
            // if ($request->user()->teacher && $request->user()->teacher->is_school_admin == 'yes') {
            //     $student->where('schools.id', $request->user()->teacher->school_id);
            // }
            
            
            // restric teacher record for class Teacher
            if ($request->user()->teacher && isCurrentClassTeacher($request->user()->id) && $request->user()->teacher->is_school_admin != 'yes') {

                $session_term  = getActiveSessionTerm();
                $ct = ClassTeacher::where('user_id', $request->user()->id)
                    ->where('session_term_id', $session_term->id ?? -1);
                // dd(array_column($ct->get()->toArray(), 'class_school_id'));
                // dd($ct->get()->toArray());
                if ($ct->count() > 0) {
                    $count->whereIn('registrations.class_school_id', array_column($ct->get()->toArray(), 'class_school_id'));
                }
            }
            
            // dd($count->count());

            if ($count->count() > 0) {
                return redirect('core/users/students/uncompleted');
            }
        }
        return $next($request);
    }
}
