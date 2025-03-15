<?php

namespace App\Http\Controllers\Core\Structure;

use App\Http\Controllers\Controller;
use App\Models\ClassSchool;
use App\Models\ProgrammeSubject;
use App\Models\SchoolProgrammeSubject;
use App\Models\Subject;
use App\Models\SubjectTeacher;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubjectTeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Core/Registration/SubjectTeacher/Index');
    }

    public function get_subject_teacher(Request $request, $class_school,)
    {

        $data = SchoolProgrammeSubject::join('subjects as s', 's.id', 'school_programme_subjects.subject_id')
            ->leftJoin('subject_teachers as st', function ($join) use ($request) {
                $join->on('st.subject_id', '=', 's.id')
                    ->where('st.class_school_id', '=', $request->classSchId)
                    ->where('st.session_term_id', $request->ses_term_id);
            })
            ->where('school_programme_subjects.programme_id', $request->prog_id)
            ->where('school_programme_subjects.school_id', $request->school_id)
            ->select('*', 's.id as id')
            ->get();

        return $data;
    }

    public function save_subject_teacher(Request $request)
    {


        foreach ($request->data as $key => $value) {
            if ($value['user_id']) {

                $classSch = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->where('class_schools.id', $request->filter['classSchId'])->first();

                $teacher = SubjectTeacher::firstOrNew([
                    'subject_id' => $value['id'],
                    'status' => 'active',
                    'programme_id' => $classSch->programme_id,
                    'class_school_id' => $request->filter['classSchId'],
                    'session_term_id' => $request->filter['ses_term_id'],
                ]);
                $teacher->user_id = $value['user_id'];
                $teacher->save();
            }
        }
        return true;
    }
    public function remove_subject_teacher(Request $request)
    {

        SubjectTeacher::where([
            'user_id' => $request->data['user_id'],
            'class_school_id' => $request->class_school_id,
            'subject_id' => $request->data['subject_id'],
            'programme_id' => $request->programme_id,
            'session_term_id' => $request->session_term_id,
        ])->delete();
        return true;
    }

    public function get_subjects(Request $request, $programme_id, $school_id = null)
    {
        $subjects = SchoolProgrammeSubject::join('subjects', 'subjects.id', 'school_programme_subjects.subject_id')
            ->select('subjects.*')
            ->where('programme_id', $programme_id)
            ->where('subjects.category', '!=', 'Elective')
            ->where('school_programme_subjects.school_id', $school_id)
            ->get();
        return $subjects;
    }

    public function get_subjects_religion(Request $request, $school_id = null)
    {
        $subjects = SchoolProgrammeSubject::join('subjects', 'subjects.id', 'school_programme_subjects.subject_id')
            ->select('subjects.*')
            ->where('school_programme_subjects.programme_id', 3)
            ->whereIn('subjects.subject_code', ['PIRK', 'PCRS'])
            ->where('school_programme_subjects.school_id', $school_id)
            ->get();
        return $subjects;
    }




    public function get_elective_subject(Request $request, $programme_id, $school_id = null)
    {
        $subjects = SchoolProgrammeSubject::join('subjects', 'subjects.id', 'school_programme_subjects.subject_id')
            ->select('subjects.*')
            ->where('programme_id', $programme_id)
            ->where('subjects.category', 'Elective')
            ->where('school_programme_subjects.school_id', $school_id)
            ->get();
        return $subjects;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SubjectTeacher  $subjectTeacher
     * @return \Illuminate\Http\Response
     */
    public function show(SubjectTeacher $subjectTeacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SubjectTeacher  $subjectTeacher
     * @return \Illuminate\Http\Response
     */
    public function edit(SubjectTeacher $subjectTeacher)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SubjectTeacher  $subjectTeacher
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SubjectTeacher $subjectTeacher)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SubjectTeacher  $subjectTeacher
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubjectTeacher $subjectTeacher)
    {
        //
    }
}
