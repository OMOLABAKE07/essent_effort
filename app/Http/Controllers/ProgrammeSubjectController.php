<?php

namespace App\Http\Controllers;

use App\Models\CourseRegistration;
use App\Models\Programme;
use App\Models\ProgrammeSubject;
use App\Models\SchoolProgrammeSubject;
use App\Models\Subject;
use App\Models\SubjectTeacher;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ProgrammeSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getProgrammeSubject($programme_id)
    {
        $data = ProgrammeSubject::join('subjects', 'subjects.id', 'programme_subjects.subject_id')
            ->select('programme_subjects.*', 'subjects.*', 'programme_subjects.id as id', 'subjects.id as subject_id')
            ->where('programme_id', $programme_id)->get();
        return response()->json(['status' => true, 'data' => $data]);
    }


    public function getSchoolProgrammeSubject($programme_id)
    {
        $school_id = Teacher::with('user')->where('user_id', auth()->user()->id)->first()->school_id;
        $data = SchoolProgrammeSubject::join('subjects', 'subjects.id', 'school_programme_subjects.subject_id')->where([
            'programme_id' =>  $programme_id,
            'school_id' => $school_id
        ])->select("*", "school_programme_subjects.id as school_prog_subj_id", "school_programme_subjects.status as sps_status")->get();
        return response()->json(['status' => true, 'data' => $data]);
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
        $programe = Programme::find($request->progid);
        $programe->subjects()->detach();
        foreach ($request->qry as $value) {
            $subjectid = Subject::find($value['subject_id'])->id;
            $programe->subjects()->attach([$subjectid => ['status' => 'compulsory', 'unit' => $value['unit'], 'pass_mark' => $value['pass_mark']]]);
        }

        return response()->json(['status' => true, 'message' => "Operation Successful"]);
    }

    public function store_school_subject(Request $request)
    {
        foreach ($request->qry as $value) {
            $schoolProgSubj = SchoolProgrammeSubject::firstOrNew([
                'school_id' => $request->school_id,
                'subject_id' => $value['subject_id'],
                'programme_id' => $request->progid,
            ]);
            $schoolProgSubj->status = 'compulsory';
            $schoolProgSubj->unit = $value['unit'];
            $schoolProgSubj->pass_mark = $value['pass_mark'];
            $schoolProgSubj->save();
        }

        return response()->json(['status' => true, 'message' => "Operation Successful"]);
    }

    public function remove_school_subject(Request $request)
    {
        $schSubj = SchoolProgrammeSubject::where('id', $request->school_subject_id)->first();


        $teacher = SubjectTeacher::join('class_schools as cs', 'cs.id', 'subject_teachers.class_school_id')
            ->where(['school_id' => $schSubj->school_id, 'subject_id' => $schSubj->subject_id, 'programme_id' => $schSubj->programme_id])->count();

        $student = CourseRegistration::join('registrations as r', 'r.id', 'course_registrations.registration_id')
            ->join('class_schools as cs', 'cs.id', 'r.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->where(['r.school_id' => $schSubj->school_id, 'subject_id' => $schSubj->subject_id, 'cp.programme_id' => $schSubj->programme_id])->count();

        if ($student > 0) {
            return response()->json(['message' => "Student(s) has registration for this subject, kindly remove before delete"], 500);
        }
        if ($teacher > 0) {
            return response()->json(['message' => "There is a teacher allocation to this subject, kindly remove before delete"], 500);
        }
        SchoolProgrammeSubject::where('id', $request->school_subject_id)->delete();
        return true;
    }

    public function category(Request $request)
    {
        foreach ($request->data as $value) {
            Subject::where('id', $value['id'])->update([
                'category' => $value['category']
            ]);
        }

        return response()->json(['status' => true, 'message' => "Operation Successful"]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProgrammeSubject  $programmeSubject
     * @return \Illuminate\Http\Response
     */
    public function show(ProgrammeSubject $programmeSubject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProgrammeSubject  $programmeSubject
     * @return \Illuminate\Http\Response
     */
    public function edit(ProgrammeSubject $programmeSubject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ProgrammeSubject  $programmeSubject
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProgrammeSubject $programmeSubject)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProgrammeSubject  $programmeSubject
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProgrammeSubject $programmeSubject)
    {
        //
    }
}
