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
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PDF;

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




    public function getRegisteredNecoStudents(Request $request)
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'sesterm_id' => 'required|exists:session_terms,id',
        ]);
        $sessionTerm = SessionTerm::where('id', $request->sesterm_id)
            ->with([
                'session:id,session_name',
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
                        ->without(['next_class', 'subjects', 'school'])
                        ->with([
                            'user' => function ($query) {
                                $query->select('id', 'lname', 'mname', 'sex', 'dob', 'image', 'userid', 'fname')
                                    ->without(['ogun_teaches', 'teach_qualification', 'centre', 'user_type', 'lga', 'teacher']);
                            },
                            'class_school' => function ($query) {
                                $query->select('id', 'class_description_id')
                                    ->without(['school'])
                                    ->with([
                                        'classDescription' => function ($query) {
                                            $query->select('id', 'class_programme_id', 'name')
                                                ->with([
                                                    'classProgramme' => function ($query) {
                                                        $query->select('id', 'classes_id', 'programme_id')
                                                            ->with([
                                                                'classess:id,name',
                                                                'programme:id,name'
                                                            ]);
                                                    }
                                                ]);
                                        }
                                    ]);
                            }
                        ]);
                },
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


    public function neco_list_cert(Request $request, $school_id, $session_term_id)
    {
        $sessionTerm = SessionTerm::where('id', $session_term_id)
            ->with('session:id,session_name', 'term:id,term_name')
            ->first();

        if (!$sessionTerm) {
            dd('No session term found for the given session_term_id');
        }

        $school = DB::table('schools')->join('state_lgas as lga', 'lga.id', 'schools.state_lga_id')
            ->where('schools.id', $request->school_id)
            ->select('schools.school_name', 'schools.school_code', 'lga.lganame', 'schools.address')
            ->first();

        $students = DB::table('neco_registered_students')
            ->join('registrations', 'neco_registered_students.reg_id', '=', 'registrations.id')
            ->join('users', 'registrations.user_id', '=', 'users.id')
            ->join('schools', 'registrations.school_id', '=', 'schools.id')
            ->join('class_schools', 'registrations.class_school_id', '=', 'class_schools.id')
            ->join('class_descriptions', 'class_schools.class_description_id', '=', 'class_descriptions.id')
            ->join('class_programmes', 'class_descriptions.class_programme_id', '=', 'class_programmes.id')
            ->join('classes', 'class_programmes.classes_id', '=', 'classes.id')
            ->join('state_lgas', 'state_lgas.id', '=', 'schools.state_lga_id')
            ->join('programmes', 'class_programmes.programme_id', '=', 'programmes.id')
            ->where('neco_registered_students.school_id', $school_id)
            ->where('registrations.session_term_id', $session_term_id)
            ->select(
                'neco_registered_students.id as neco_id',
                'neco_registered_students.school_id',
                'neco_registered_students.reg_id',
                'users.id as user_id',
                'users.lname',
                'users.fname',
                'users.mname',
                'users.sex',
                'users.dob',
                'users.image',
                'users.userid',
                'classes.name as class_name',
                'programmes.name as programme_name',
                'schools.id as school_id',
                'schools.school_name as school_name',
                'schools.address as school_address',
                'schools.school_code as school_code',
                'state_lgas.lganame as school_lga'
            )
            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC')
            ->orderBy('users.mname', 'ASC')
            ->get();

        $count = $students->count();
        if ($count === 0) {
            dd('No Registered Student for the selected Session and Term');
        }

        foreach ($students as $student) {
            $student->session_term = $sessionTerm;
            $session = $student->session_term->session->session_name;
            $student->session_term->session->session_name = explode('/', $session)[1] ?? $session;
        }

        $data = [
            'students' => $students,
            'count' => $count,
            'school' => $school
        ];

        // return response()->json([
        //     'data' => $data,
        //     'count' => $count,
        //     'session_name' => explode('/', $session_name)[1] ?? $session_name,
        //     'term_name' => $term_name
        // ]);

        return PDF::chunkLoadView('<html-separator/>', 'certificate.neco_pdf', ['data' => $data])
            ->stream('document.pdf');
    }
}
