<?php

namespace App\Http\Controllers\Core\Structure;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ClassDescription;
use App\Models\Classes;
use App\Models\ClassProgramme;
use App\Models\ClassSchool;
use App\Models\ClassTeacher;
use App\Models\Programme;
use App\Models\School;
use App\Models\SessionTerm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgrammeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getAllProgrammes()
    {
        $data =  Programme::all();
        return response()->json(['status' => true, 'data' => $data]);
    }
    public function getSchoolProgrammes($school_id)
    {
        $id = $school_id;

        $classDesc = ClassSchool::where('school_id', $id)
            ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->groupBy('p.id')->get();


        return response()->json(['status' => true, 'data' => $classDesc]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSchoolClasses($programme_id, $school_id = null)
    {
        if (Auth::user()->teacher) {
            $school_id = Auth::user()->teacher->school_id;
        }

        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'c.id as class_id')
            ->where(['cp.programme_id' => $programme_id, 'cp.status' => 'active', 'c.status' => 'active', 'school_id' => $school_id]);



        if (Auth::user()->teacher) {
            if (isCurrentClassTeacher(Auth::user()->id) && Auth::user()->teacher->is_school_admin != 'yes') {
                $session_term  = getActiveSessionTerm();
                $ct = ClassTeacher::where('user_id', Auth::user()->id)
                    ->where('session_term_id', $session_term->id ?? -1);
                // dd(array_column($ct->get()->toArray(), 'id'));
                if ($ct->count() > 0) {
                    $data->whereIn('class_schools.id', array_column($ct->get()->toArray(), 'class_school_id'));
                }
            } else {
                $data->where('class_schools.school_id', $school_id);
            }
        }

        // dd($data->get()->toArray());
        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function getHigherClass()
    {
        $data =  Classes::where('division_id', '>=', 3)->where('classes.id', '<>', 5)
            ->where(['classes.status' => 'active']);
        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function schoolClasses(Request $request, $school_id)
    {

        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes', 'cp.programme_id', 'programmes.id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'programmes.name as prog_name')
            ->where([
                'class_schools.school_id' => $school_id,
                'cp.programme_id' => $request->programme_id,
            ]);

        return response()->json(['status' => true, 'data' => $data->orderBy('c.name', 'asc')->orderBy('cd.name', 'asc')->get()]);
    }

    public function getAllSchoolClasses(Request $request, $school_id)
    {
        $sessTermId = getActiveSessionTerm()->id;
        if (isset($request->filters['session_term_id'])) {
            $sessTermId = $request->filters['session_term_id'];
        }
        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes', 'cp.programme_id', 'programmes.id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'programmes.name as prog_name')
            ->where('class_schools.school_id', $school_id);


        if (!$request->user()->ministry_staff) {
            $classTeacher = ClassTeacher::where(['user_id' => Auth::id(), 'session_term_id' => $sessTermId])
                ->pluck('class_school_id')->toArray();

            if ($classTeacher) {
                $data->whereIn('class_schools.id', $classTeacher);
            }
        }
        return response()->json(['status' => true, 'data' => $data->orderBy('c.name', 'asc')->orderBy('cd.name', 'asc')->get()]);
    }


    public function get_classes_only($programme_id)
    {

        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.*', 'cd.name as armname', 'cd.id as class_description_id')
            ->groupBy('c.id')
            ->where('cp.programme_id', '=', $programme_id);

        if (Auth::user()->teacher) {

            $data->where('class_schools.school_id', Auth::user()->teacher->school_id);
            $appointment = Appointment::where(['user_id' => Auth::user()->id, 'session_term_id' => request()->session_term_id])->exists();
            if (Auth::user()->teacher->is_school_admin == 'no' && !$appointment) {
                $class_school = ClassTeacher::join('class_schools as cs', 'cs.id', 'class_teachers.class_school_id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    ->select('c.id')
                    ->groupBy('c.id')
                    ->where('cp.programme_id', '=', $programme_id)
                    ->where(['user_id' => Auth::user()->id, 'session_term_id' => request()->session_term_id])
                    ->pluck('id')->toArray();
                if (empty($class_school)) {
                    return response()->json(['status' => true, 'data' => []]);
                }
                $data->whereIn('c.id', $class_school);
            }
        }
        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Programme  $programme
     * @return \Illuminate\Http\Response
     */
    public function show(Programme $programme)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Programme  $programme
     * @return \Illuminate\Http\Response
     */
    public function edit(Programme $programme)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Programme  $programme
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Programme $programme)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Programme  $programme
     * @return \Illuminate\Http\Response
     */
    public function destroy(Programme $programme)
    {
        //
    }

    public function getSchoolClass($programme_id, $classes_id)
    {
        $data = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'c.id as class_id')
            ->where('c.id', $classes_id)
            ->where(['cp.programme_id' => $programme_id, 'cp.status' => 'active', 'c.status' => 'active']);

        if (Auth::user()->teacher) {
            if (isCurrentClassTeacher(Auth::user()->id) && Auth::user()->teacher->is_school_admin != 'yes') {
                $session_term  = getActiveSessionTerm();
                $ct = ClassTeacher::where('user_id', Auth::user()->id)
                    ->where('session_term_id', $session_term->id ?? -1);
                // dd(array_column($ct->get()->toArray(), 'id'));
                if ($ct->count() > 0) {
                    $data->whereIn('class_schools.id', array_column($ct->get()->toArray(), 'class_school_id'));
                }
            } else {
                $data->where('class_schools.school_id', Auth::user()->teacher->school_id);
            }
        }

        // dd($data->get()->toArray());
        return response()->json(['status' => true, 'data' => $data->get()]);
    }
}
