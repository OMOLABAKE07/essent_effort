<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserIs
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next, String $utype)
    {
        if ($request->user()->user_type != $utype) {
            return redirect('/dashboard');
        }
        return $next($request);
    }
}
