<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use App\Models\DataUpdaterequest;
use App\Models\School;
use App\Models\Session;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class EdutamsDataUpdateController extends Controller
{
    public function student_information(Request $request, $code)
    {
        if($code == null) return response()->json('Invalid school code or not recognized', 405);
        $request->validate([
            'learnerid' => 'required',
            'session_name' => 'required|string',
        ]);
        $getSessionId= Session::where('session_name', $request->session_name)->first();

        if($getSessionId ==null)  return response()->json('Invalid session name', 405);
        
        $validateSchoolWithCode=School::where('school_code', $code)->select('id')->first()->id ?? null;
        // return $validateSchoolWithCode;
        if($validateSchoolWithCode == null) return response()->json('Invalid school code or not recognized', 405);
        // $data = User::with(['student' => function($query) use($validateSchoolWithCode) {
        //     $query->without('user')->where([
        //         'school_id'=> $validateSchoolWithCode
        //     ]);
        // },'registration'=> function($query) use($validateSchoolWithCode){
        //     $query->without(['user', 'school', 'session_term', 'subjects'])->where([
        //         'session_term_id'=> getActiveSessionTerm()->id,
        //         'school_id'=> $validateSchoolWithCode
        //     ])->first();
        // }])->where('userid', $request->learnerid)->first();
        
         $data = User::with(['student','registration'=> function($query) use($validateSchoolWithCode, $getSessionId){
            $query->without(['user', 'school', 'session_term', 'subjects'])
            ->join('session_terms as at', 'at.id', 'registrations.session_term_id')
            ->where([
                'session_id'=> $getSessionId->id,
                'school_id'=> $validateSchoolWithCode
            ])->first();
        }])
        ->where('userid', $request->learnerid)->first();
        // Check if student belongs to school
        // return $data;
        if(!blank($data)) {
            
            if($data->student ==null) return response()->json('This user is  not a student', 405);
            if($data->student->school_id ==null) return response()->json('This user does not belongs to a school', 405);
            if($data->student->school_id != $validateSchoolWithCode) return response()->json('The applicant you\'re looking for does not belongs to your school', 405);
            if(count($data->registration) > 0) {
                $classSchool= $data->registration[0]->class_school;
                $className= json_decode($classSchool, true);
                $progClass= $className["class_description"][0]["class_programme"][0]["programme"][0]["prog_code"];

                $instantiateRequest = new Request([
                    "regData" => ["prog_code" => $progClass, "class_name" => '']
                ]);

                $edutamsRegistrationController= new EdutamsRegistrationController;
                $getClasses = $edutamsRegistrationController->getClassesForApi($validateSchoolWithCode);
                $allClasses= $getClasses->getData()->data;


                return response()->json(['status'=> true, 'data'=>$data, 'classes' => $allClasses]);
            } else {
                return response()->json('Could not find registration record for this student', 405);
            }
        }
        return response()->json(['status'=> false, 'data'=>[], 'classes' => []]);
    }
    

    public function create_request(Request $request, $code)
    {
        if($code == null) return response()->json('Invalid school code or not recognized', 405);
        
        $request->validate([
            'userid' => 'required|string',
            'session_name' => 'required|string',
            'fname' => 'required|string',
            'lname' => 'required|string',
            'mname' => 'required|string',
            'sex' => 'required|string',
            'dob' => 'required|string',
            'image' => 'required|string',
            'address' => 'required|string',
            'lga_id' => 'required|integer',
            'religion' => 'required|string',
            'class_name' => 'required|string',
            'user_class_programme_id' => 'required',
            'initial_data' => 'required',
            'change_of_data_prove' => 'required',
            'reference_id' => 'required',
            'webhook_url' => 'required|string',
        ]);
        
        $validateSchoolWithCode=School::where('school_code', $code)->first() ?? null;
        $getSessionId= Session::where('session_name', $request->session_name)->first();
        if($getSessionId ==null)  return response()->json('Invalid session name', 405);

        if($validateSchoolWithCode == null) return response()->json('Invalid school code or not recognized', 405);

        $validatelUser=User::with('student')->where('userid', $request->userid)->first() ?? null;
        if($validatelUser == null) return response()->json('Could not find reference for the given user', 405);

        if($validatelUser->student->school_id != $validateSchoolWithCode->id) return response()->json('This user does not belongs to this school', 405);

      
        if (strpos($request->change_of_data_prove, ',') !== false) {
            $data = explode(',', $request->change_of_data_prove)[1];
            $data = base64_decode($data);
            $path = storage_path('app/public/images/');
            $extension = explode('/', explode(':', substr($request->change_of_data_prove, 0, strpos($request->change_of_data_prove, ';')))[1])[1];
            $filename = $request->reference_id.'.'.$extension;

            //  check if file storage path already exists. If No, create a new one
            if(!File::isDirectory($path)){
                File::makeDirectory($path, 0777, true, true);
            }
            //  save file in file storage path
            file_put_contents($path.$filename, $data);
            $imageName= url('/').'/storage/images/'. $filename;
            // $value->imgdat = $filename;
        }
        $insertData= DataUpdaterequest::create([
            'userid' => $request->userid,
            'fname' => $request->fname,
            'lname' => $request->lname,
            'mname' => $request->mname,
            'sex' => $request->sex,
            'dob' => $request->dob,
            'image' => $request->image,
            'address' => $request->address,
            'session_id' => $getSessionId->id,
            'lga_id' => $request->new_lga_id,
            'religion' => $request->religion,
            'reference_id' => $request->reference_id,
            'class_name' => $request->new_class_name,
            'class_programme_id' => $request->user_class_programme_id,
            'initial_data' => $request->initial_data,
            'change_of_data_prove' => $imageName,
            'school_id' => $validateSchoolWithCode->id,
            'webhook_url' => 'https://'.$request->webhook_url,
        ]);

        if($insertData) return response('Record uploaded successfully', 200);
        return response('Something went wrong', 500);
    }

    public function check_status($code, $reference_id)
    {
        $validateSchoolWithCode=School::where('school_code', $code)->first() ?? null;
        if($validateSchoolWithCode == null) return response()->json('Invalid school code or not recognized', 405);


        $dataUpdateRequest=DataUpdaterequest::where('reference_id', $reference_id)->first() ?? null;

        if($dataUpdateRequest ==null) return response()->json('Could not find reference for the given request', 405);
        return response()->json($dataUpdateRequest, 200);
    }
}
