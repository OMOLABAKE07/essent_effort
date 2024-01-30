<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictPrivateSchoolStudent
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
        // if (session()->has('previous_user')) {
        //     return $next($request);
        // }

        if ($request->user()->user_type_id == 4 && $request->user()->student->school->school_category == 'private') {
            if (!$request->expectsJson()) {
                return redirect('/dashboard');
            }
        }
        return $next($request);
    }
}
