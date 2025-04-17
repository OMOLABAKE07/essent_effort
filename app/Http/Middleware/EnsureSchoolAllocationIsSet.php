<?php

namespace App\Http\Middleware;

use App\Models\Appointment;
use App\Models\Teacher;
use Closure;
use Illuminate\Http\Request;

class EnsureSchoolAllocationIsSet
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
        if ($request->user()->user_type_id !== 3) {
            return $next($request);
        }

        $school_id = $request->user()->teacher->school_id;

        $is_school_admin = Teacher::where('school_id', $school_id)
            ->where('is_school_admin', 'yes')
            ->exists();

        if (!$is_school_admin) {
            return $next($request);
        }

        $session_term_id = getActiveSessionTerm()->id;
        $has_active_appointment = Appointment::where('school_id', $school_id)
            ->where('session_term_id', $session_term_id)
            ->where('status', 'active')
            ->exists();

        if (!$has_active_appointment) {
            return redirect('/position');
        }

        return $next($request);
    }
}
