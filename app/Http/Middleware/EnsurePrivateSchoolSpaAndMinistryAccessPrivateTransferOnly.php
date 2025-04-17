<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePrivateSchoolSpaAndMinistryAccessPrivateTransferOnly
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
        if (
            ($request->user()->user_type_id != 1 && $request->user()->user_type_id != 3) ||
            ($request->user()->teacher->school->school_category != 'aprivate' && $request->user()->teacher->school->school_category != 'uprivate') ||
            $request->user()->teacher->is_school_admin != 'yes'
        ) {
            if (!$request->expectsJson()) {
                return redirect('admission/transfer_placement/school_transfer/unauthorized');
            }
        }
        return $next($request);
    }
}
