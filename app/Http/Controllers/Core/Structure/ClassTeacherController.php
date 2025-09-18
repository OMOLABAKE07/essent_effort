<?php

namespace App\Http\Controllers\Core\Structure;

use App\Http\Controllers\Controller;
use App\Models\ClassSchool;
use App\Models\ClassTeacher;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClassTeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Core/Registration/ClassTeacher/Index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function save_class_teacher(Request $request)
    {
        foreach ($request->data as $key => $value) {
            if(isset($value['user_id'])){
                $classTeacher = ClassTeacher::firstOrNew([
                    'class_school_id' => $value['id'], 
                    'session_term_id' => $request->filter['ses_term_id'], 
                    'status' => 'active'
                ]);
                $classTeacher->user_id = $value['user_id'];
                $classTeacher->save();
            }
        }
       return true;
    }

    public function remove_class_teacher(Request $request)
    {
        ClassTeacher::where([
                    'class_school_id' => $request->data['class_school_id'],
                    'session_term_id' => $request->session_term_id,
                    ])->delete();
        return true;
    }

    public function get_my_school_classes(Request $request)
    {
         $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->leftJoin('class_teachers as ct', function ($join) use($request) {
                    $join->on('ct.class_school_id', '=', 'class_schools.id')
                        ->where('ct.session_term_id', $request->ses_term_id);
                })
                ->select('*', 'cd.name as armname', 'class_schools.id as id')
                ->where('cp.programme_id', '=', $request->programme_id)
                ->where('class_schools.school_id', '=', $request->school_id)
                ->get();

       return response()->json(['status' => true, 'data' => $data]);
    }

}
