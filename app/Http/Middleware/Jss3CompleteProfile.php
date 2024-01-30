<?php

namespace App\Http\Middleware;

use App\Models\Registration;
use App\Models\School;
use Closure;
use Illuminate\Http\Request;

class Jss3CompleteProfile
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
        if ($request->user()->teacher || isCurrentClassTeacher($request->user()->id)) {

            $session_term_id = getActiveSessionTerm()->id;
            $school = School::where('id', $request->user()->teacher->school_id)->first();
            $registrations = Registration::join('users as u', 'u.id', 'registrations.user_id')
                ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->select('u.*', 'registrations.id as id', 'registrations.user_id')
                ->where([
                    'registrations.school_id' => $request->user()->teacher->school_id,
                    'session_term_id' => $session_term_id,
                    'cp.classes_id' => 13
                ])->where(function ($w) {
                    return $w->whereNotIn('sex', ['male', 'female'])
                        ->orWhere('dob', '0000-00-00')
                        ->orWhere('image', 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png')
                        ->orWhereNull('dob')
                        //->orWhereNull('birth_cert_no')
                        ->orWhereNull('lga_id')
                        // ->orWhereNull('lga_of_birth_id')
                        // ->orWhereNull('physically_challenged')
                        ;
                })->count();

                if ($registrations > 0) {
                    return redirect('core/users/students/uncompleted/jss3');
                }
                return $next($request);

        }else{
            return $next($request);
        }
    }
}
