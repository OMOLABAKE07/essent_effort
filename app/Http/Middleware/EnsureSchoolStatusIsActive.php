<?php

namespace App\Http\Middleware;

use App\Models\School;
use App\Models\Student;
use Closure;
use Illuminate\Http\Request;

class EnsureSchoolStatusIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->user_type_id == 3) {

            $teacher_school = request()->user()->teacher->school->status;

            if ($teacher_school == 'inactive') {
                return redirect('not-active');
            }
        } elseif ($request->user()->user_type_id == 4) {

            $student = request()->user()->id;

            $student_school = Student::where('user_id', $student)->first();
            $school = School::where('id', $student_school->school_id)->first();

            if ($school->status == 'inactive') {
                return redirect('not-active');
            }
        }

        return $next($request);
    }
}
