<?php

namespace App\Http\Middleware;

use App\Models\Teacher;
use Closure;
use Illuminate\Http\Request;

class AuthenticateRouteVisit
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
        // if(auth()->user()->user_type->id ==3 &&  session()->has('previous_user')){
        //     return $next($request); 
        // }
        
        // $id = auth()->user()->user_type->id;
        // if($id != 3) return redirect('/dashboard');

        // $isPublicSchool = Teacher::where('user_id', auth()->user()->id)->first();
        // if($isPublicSchool->school->school_category == "private") return redirect('/dashboard');
        
        return $next($request);
    }
}
