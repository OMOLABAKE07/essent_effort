<?php

namespace App\Http\Middleware;

use App\Models\Teacher;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class EnsureTeacherStatusIsActive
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
        if ((($request->user()->user_type_id == 3) && ($request->user()->teacher->staff_status != 'active')) || (($request->user()->user_type_id == 1) && ($request->user()->ministry_staff->status != 'active'))) {

            return redirect('core/users/teachers/inactive_teacher');
        }
        return $next($request);
    }
}
