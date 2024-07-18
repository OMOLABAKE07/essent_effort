<?php

namespace App\Http\Controllers\Core\Structure;

use App\Http\Controllers\Controller;
use App\Models\ClassDescription;
use App\Models\Classes;
use App\Models\ClassProgramme;
use App\Models\ClassSchool;
use App\Models\DigitalContentUploadMapping;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClassesController extends Controller
{   

    public function get_all_classes(Request $request)
    {
       
        $school = School::where('id', $request->school_id)->first();
        $code = [];
        if($school->school_type_id == 1)
            $code = ['PRY'];
        if($school->school_type_id == 2)
            $code = ['J_SEC'];
        if($school->school_type_id == 3)
            $code = ['S_SEC'];
        if($school->school_type_id == 4)
            $code = ['J_SEC', 'S_SEC'];
        if($school->school_type_id == 5)
            $code = ['J_SEC', 'S_SEC', 'TECH'];

        $data =  Classes::whereIn('school_type_code', $code)->get();

        foreach ($data as $key => $value) {
           
            $querySchoolClass = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as p', 'p.id', 'cp.programme_id')
                ->select('p.name as progname','p.prog_code as p_code', 'cd.*', 'class_schools.id as class_school_id','class_schools.id')
                ->where(
                ['school_id' => $request->school_id,
                 'cp.classes_id' => $value->id])->get();
                
            $data[$key]['class_desc'] = $querySchoolClass;
           
        }
        return $data;
    }

    public function get_classes_division_id($division_id){
        $user = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->first();
        $class_array = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->select('class_id')->get()->pluck('class_id')->toArray();

        $data = DB::table('classes')
        ->join('divisions', 'classes.division_id', '=', 'divisions.id')
        ->select('classes.*', 'divisions.name as division_name')
        ->where('divisions.id', $division_id);

        if($user && $user->user_type == 'content_creator') {
            $data->whereIn('classes.id', $class_array);
        }

        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function get_all_classes_with_description(Request $request)
    {
        $school = School::where('id', $request->school_id)->first();
        $code = [];
        if($school->school_type_id == 1)
            $code = ['PRY'];
        if($school->school_type_id == 2)
            $code = ['J_SEC'];
        if($school->school_type_id == 3)
            $code = ['S_SEC'];
        if($school->school_type_id == 4)
            $code = ['J_SEC', 'S_SEC'];
        if($school->school_type_id == 5)
            $code = ['J_SEC', 'S_SEC', 'TECH'];
            
            $data =  ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
                    ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
                    ->select('*', 'p.name as prog_name', 'cl.name as class_name', 'class_programmes.id as class_programme_id')
                    ->whereIn('school_type_code', $code)->orderBy('cl.id', 'asc')->get();
        
        foreach ($data as $key => $value) {
            $querySchoolClass = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as p', 'p.id', 'cp.programme_id')
                ->select('p.name as progname','p.prog_code as p_code', 'cd.*', 'class_schools.id as class_school_id','class_schools.id', 'cd.name as class_desc_name', 'cd.id as class_desc_id')
                ->where(
                ['school_id' => $request->school_id,
                 'cp.classes_id' => $value->classes_id,
                 'programme_id' => $value->programme_id])->get();
               
            $data[$key]['class_desc'] = $querySchoolClass;
        }
        
        return $data;
    }

    public function get_all_class_desc(Request $request, $class_programme_id, $school_id)
    {
        $data = ClassDescription::join('class_programmes as cp', 'cp.id', 'class_descriptions.class_programme_id')
                                ->join('programmes as p', 'p.id', 'cp.programme_id')
                                ->leftjoin('class_schools as cs', function($join) use($school_id){
                                    $join->where('cs.class_description_id', 'class_descriptions.id');
                                    $join->where('cs.school_id', $school_id);
                                })
                                ->where('cp.id', $class_programme_id)
                                ->select('p.name as progname', 'class_descriptions.*','cs.id as high', DB::raw('IF(cs.id, true,false) as avail_status'))
                                ->get();    
        return response()->json(['status' => true, 'data' => $data]);
    }


    public function save_class(Request $request)
    {
        $filteredId = array_filter($request->class_desc_id, function($element){
           if($element['avail_status'])
            return $element;
        });
      
        $data = [];
        $i = 1;
        foreach ($filteredId as $key => $value) {
        #check
        $check = ClassSchool::where(['school_id'=>$request->school_id, 'class_description_id'=>$value['id']])->exists();
            if(!$check){
                $data[$i]['school_id'] = $request->school_id;
                $data[$i]['class_description_id'] = $value['id'];
                $data[$i]['status'] = 'active';
                $i++;
            }
       }
       DB::table('class_schools')->insert($data);
    }


    public function remove_class(Request $request)
    {
      
      ClassSchool::where(['id' => $request->class_school_id])->delete();
      return true;
    }

    
    public function getSchoolClasses($school_id)
    {
        $data = getSchoolClases($school_id);
        return response()->json(['status' => true, 'data' => $data]);
    }


    public function getSchoolClassArm($class_school_id)
    {
        // $data = getSchoolClassArms($class_school_id);
        // return response()->json(['status' => true, 'data' => $data]);
    }
}
