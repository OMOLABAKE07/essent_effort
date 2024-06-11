<?php

namespace App\Http\Middleware;

use App\Models\Teacher;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        if (($request->user()->user_type_id == 3) && ($request->user()->teacher->staff_status != 'active')) {
            dd($request->user()->teacher->staff_status);
        }
        return $next($request);
    }
}
