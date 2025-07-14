<?php

namespace App\Http\Controllers;

use App\Mail\OgseraContactMail;
use App\Models\ClassDescription;
use App\Models\ClassProgramme;
use App\Models\ClassSchool;
use App\Models\Registration;
use App\Models\School;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\User;
use App\Rules\ReCaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class DocsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('docs/index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSchoolProgrammes($school_code, $public_key)
    {
        // , "public_key" => $public_key

        $school = School::where(['school_code' => $school_code])->first();

        $this->class_info_create($school->id);

        $code = [];
        if ($school->school_type_id == 1)
            $code = ['PRY'];
        if ($school->school_type_id == 2)
            $code = ['J_SEC'];
        if ($school->school_type_id == 3)
            $code = ['S_SEC'];
        if ($school->school_type_id == 4)
            $code = ['J_SEC', 'S_SEC'];

        $data =  ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
            ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
            ->select('*', 'p.name as prog_name', 'cl.name as class_name', 'class_programmes.id as class_programme_id')
            ->whereIn('school_type_code', $code)->orderBy('cl.id', 'asc')->get();

        foreach ($data as $key => $value) {
            $querySchoolClass = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('schools as s', 's.id', 'class_schools.school_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as p', 'p.id', 'cp.programme_id')
                ->select('p.name as progname', 'p.prog_code as p_code', 'cd.*', 'class_schools.id as class_school_id', 'class_schools.id', 'cd.name as class_desc_name', 'cd.id as class_desc_id')
                ->where(
                    [
                        'school_code' => $school_code,
                        'cp.classes_id' => $value->classes_id,
                        'programme_id' => $value->programme_id
                    ]
                )->get();

            $data[$key]['class_desc'] = $querySchoolClass;
        }

        return response()->json(['status' => true, 'data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getSchoolClasses($school_code, $programme_id)
    {

        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('schools as s', 's.id', 'class_schools.school_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id')
            ->where(['cp.programme_id' => $programme_id, 'school_code' => $school_code]);

        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function websiteForm(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'phone' => 'required|digits:10|numeric',
            'message' => 'required',
            'g-recaptcha-response' => ['required', new ReCaptcha]
        ]);

        Mail::to('enquiry@edutams.net')
            ->cc('sales@edutams.net')
            ->bcc('support@edutams.net')
            ->send(new OgseraContactMail($request->all()));
        return redirect('/');
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function allSessionTerm($id)
    {
        $data = SessionTerm::join('sessions as s', 's.id', 'session_terms.session_id')->without(['term', 'session'])
            ->join('terms as t', 't.id', 'session_terms.term_id')
            ->select('session_terms.id as session_term_id', 'session_name', 'term_name',  'session_terms.status as status')
            ->orderBy('s.id', 'desc')
            ->orderBy('t.id', 'asc')->get();

        return response()->json(['status' => true, 'data' => $data]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function synchronization(Request $request, $school_code, $public_key)
    {
        $school_details = School::where(['school_code' => $school_code])->firstOrFail();
        $registrations = $request->student;
        $class_school_id = $request->registration['class_id'];
        $session_term_id = $request->registration['session_term_id'];
        $session_term = SessionTerm::where('id', $session_term_id)->firstOrFail();
        try {
            // DB::transaction(function () use ($registrations, $school_details, $class_school_id, $session_term_id) {
            foreach ($registrations as $key => $reg) {
                // condition to check if school code is aqmongst the leaners generated in that school
                if (strpos($reg['learner_id'], $school_details->school_code)) {
                    $post_data = array(
                        'fname' => $reg['first_name'], 'mname' => $reg['middle_name'],
                        'lname' => $reg['Surname'], 'sex' => $reg['gender'],
                        'user_type_id' => 4,
                        'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
                        'dob' => $reg['dob'],
                    );

                    $check_data = array(
                        'userid' => $reg['learner_id'],
                    );

                    $user = User::firstOrCreate($check_data, $post_data);

                    Student::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'school_id' => $school_details->id,
                            'entry_session_id' => $session_term->session_id
                        ],
                        ['status' => 'active']
                    );

                    Registration::firstOrCreate(
                        [
                            'user_id' => $user->id,
                            'school_id' => $school_details->id,
                            'session_term_id' => $session_term_id,
                        ],
                        ['class_school_id' => $class_school_id]
                    );
                }
            }
            // });
            return response()->json(['status' => true, 'message' => "Registration synced successfully"], 200);
            //code...
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['status' => true, 'message' => $th->getMessage()], 500);
        }
    }

    //  function to create class info for moest schools
    public function class_info_create($school_id)
    {
        $school = School::where('id', $school_id)->first();
        $code = [];
        if ($school->school_type_id == 1)
            $code = ['PRY'];
        if ($school->school_type_id == 2)
            $code = ['J_SEC'];
        if ($school->school_type_id == 3)
            $code = ['S_SEC'];
        if ($school->school_type_id == 4)
            $code = ['J_SEC', 'S_SEC'];

        $data =  ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
            ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
            ->select('class_programmes.*')
            ->whereIn('school_type_code', $code)->orderBy('cl.id', 'asc')->get();

        foreach ($data as $key => $value) {
            $class_desc_id = ClassDescription::where(['class_programme_id' => $value['id'], 'name' => 'A'])->first();

            if ($class_desc_id) {
                $class_school = ClassSchool::firstOrNew([
                    'school_id' => $school_id,
                    'class_description_id' => $class_desc_id->id
                ]);
                $class_school->status = "active";
                $class_school->save();
            }
        }
        return true;
    }
}
