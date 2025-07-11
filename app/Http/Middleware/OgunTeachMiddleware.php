<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OgunTeachMiddleware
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
		$user = Auth::user();
		$creationDate = Carbon::parse($user->created_at);
		$startDate = Carbon::create(2023, 12, 9);
		$currentDate = Carbon::now();

		if ($creationDate->between($startDate, $currentDate)) {
			return redirect('dashboard');
		}

        if($user->user_type_id == 7 && $user->is_profile_updated == 'no' && $user->is_email_verified == 'no') {
            return redirect('profile');
        }
        return $next($request);
    }
}
