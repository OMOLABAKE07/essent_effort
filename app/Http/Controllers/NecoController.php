<?php

namespace App\Http\Controllers;

use App\Models\ClassDescription;
use App\Models\Classes;
use App\Models\ClassProgramme;
use App\Models\ClassSchool;
use App\Models\NecoRegisteredStudent;
use App\Models\Registration;
use App\Models\SessionTerm;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NecoController extends Controller
{
	public function index(Request $request)
    {
        return Inertia::render("LearnersEnrollment/Neco/Client/Index");
    }
	public function getAllSS3Students(Request $request)
{
    $request->validate([
        'school_id' => 'required|exists:schools,id',
        'sesterm_id' => 'required|exists:session_terms,id'
    ]);
	$activeSesterm = getActiveSessionTerm();
	$activeeSestermId = $activeSesterm ? $activeSesterm->id : null;
    $sss3Students = Registration::without('next_class', 'subjects')
        ->select('id', 'school_id')
        ->where('school_id', $request->school_id)
        ->where('session_term_id', $activeeSestermId)
        ->whereHas('class_school.classDescription.classProgramme.classess', function ($query) {
            $query->where('name', 'SSS 3');
        })
        ->with([
            'school:id,school_name',
            'user:id,lname,mname,fname,dob,sex',
            'class_school.classDescription.classProgramme.classess'
        ])
        ->get();

    foreach ($sss3Students as $student) {
        NecoRegisteredStudent::updateOrCreate(
            [
                'reg_id' => $student->id,
                'school_id' => $student->school_id
            ]
        );
    }

    return response()->json($sss3Students);
}


// public function getRegisteredNecoStudents(Request $request)
// {

//     $request->validate([
//         'school_id' => 'required|exists:schools,id',
//         'sesterm_id' => 'required|exists:session_terms,id',
//     ]);

//     $students = NecoRegisteredStudent::where('school_id', $request->school_id)
//         ->whereHas('registration', function ($query) use ($request) {
//             $query->where('session_term_id', $request->sesterm_id);
//         })
//         ->with([
//             'registration' => function ($query) {
//                 $query->select('id', 'user_id', 'school_id', 'class_school_id')
//                     ->without(['next_class', 'subjects'])
//                     ->with([
//                         'user:id,lname,mname,fname,dob,sex,image,userid',
//                         'class_school.classDescription.classProgramme.classess:id,name'
//                     ]);
//             },
//             'school:id,school_name'
//         ])
//         ->get();
// 		$count = $students->count();
// 		return response()->json([
// 			'data' => $students,
// 			'count' => $count
// 		]);
// }


public function getRegisteredNecoStudents(Request $request)
{
    $request->validate([
        'school_id' => 'required|exists:schools,id',
        'sesterm_id' => 'required|exists:session_terms,id',
    ]);
	$sessionTerm = SessionTerm::where('id', $request->sesterm_id)
	->with([
		'session:id,session_name',
		'term:id,term_name',
	])
	->first();
    $students = NecoRegisteredStudent::where('neco_registered_students.school_id', $request->school_id)
        ->whereHas('registration', function ($query) use ($request) {
            $query->where('session_term_id', $request->sesterm_id);
        })
		->select('neco_registered_students.reg_id', 'neco_registered_students.school_id', 'neco_registered_students.id')
		->join('registrations', 'neco_registered_students.reg_id', '=', 'registrations.id')
		->join('users', 'registrations.user_id', '=', 'users.id')
        ->with([
            'registration' => function ($query) {
                $query->select('id', 'user_id', 'school_id', 'class_school_id')
                    ->without(['next_class', 'subjects'])
                    ->with([
                        'user:id,lname,mname,fname,dob,sex,image,userid',
                        'class_school.classDescription.classProgramme' => function ($query) {
                            $query->with([
                                'classess:id,name',
                                'programme:id,name'
                            ]);
                        }
                    ]);
            },
            'school:id,school_name'
        ])
		->orderBy('users.lname', 'ASC')
		->orderBy('users.fname', 'ASC')
		->orderBy('users.mname', 'ASC')
        ->get();

		$count = $students->count();
				return response()->json([
					'data' => $students,
					'count' => $count,
					'session_name' => $sessionTerm->session->session_name ?? 'N/A',
        			'term_name' => $sessionTerm->term->term_name ?? 'N/A'

				]);
}
public function deleteStudent($id)
{
    $student = NecoRegisteredStudent::findOrFail($id);
    $student->delete();
    return response()->json(['message' => 'Student removed successfully']);
}

public function necoList(Request $request, $school_id, $session_term_id)
    {
        return Inertia::render('LearnersEnrollment/Neco/Client/NecoList', [
            'school_id' => $school_id,
            'sessTermId' => $session_term_id,
        ]);
    }

}
