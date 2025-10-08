<?php

use Carbon\Carbon;
use App\Models\Bece;
use App\Models\User;
use App\Models\School;
use App\Models\Student;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\AwardType;
use App\Models\Appointment;
use App\Models\ClassSchool;
use App\Models\ResultGrade;
use App\Models\SessionTerm;
use Illuminate\Support\Str;
use App\Models\AwardSession;
use App\Models\ClassTeacher;
use App\Models\ClassProgramme;
use App\Models\SubjectTeacher;
use App\Models\BeceResultGrade;
use App\Models\OgsqCenterNumberManager;
use App\Models\OgsqStudentCerticationRegistration;
use App\Models\OgsqStudentNumberManager;
use App\Models\OgsqTrainingCenterOrganization;
use App\Models\Registration;
use App\Models\ResultMarksConfiguration;
use App\Models\SessionTermWeek;
use App\Models\SchoolCodeManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\Request;
use App\Models\StudentNumberManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\ResumptionClosingDate;
use App\Models\Session;
use App\Models\Teacher;
use App\Models\TeachQualification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;

function getActiveSessionTerm()
{
    $session_term = SessionTerm::where('status', 'active')->first();
    return $session_term;
}
function getTeachQualification($id)
{

    $teach_qualifications =  TeachQualification::where('user_id', $id)->first();
    return $teach_qualifications;
}

function check_base64_image($imageData)
{
    // Check if the string contains the appropriate header indicating an image
    if (preg_match('/^data:image\/(\w+);base64,/', $imageData)) {
        // Remove the header to get just the base64-encoded string
        $base64Data = substr($imageData, strpos($imageData, ',') + 1);

        // Decode the base64 data
        $decodedData = base64_decode($base64Data, true);

        // Check if the decoding was successful and if it's an image
        if ($decodedData !== false && @getimagesizefromstring($decodedData)) {
            return true; // It's a valid base64 encoded image
        }
    }

    return false; // Not a valid base64 encoded image
}

function verifyAutocreditPayment($data)
{
    $private_key = config('autocredit.keys.private');
    $transref = $data['transaction_reference_id'];
    $url = config('autocredit.url.creditpay') . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref";
    $response = Http::get($url);
    return $response->json();
}

function generateFormNumber($type, $admission_id)
{
    // generate random Number
    $adm = Admission::where('id', $admission_id)->first();
    $applicant = $adm->app_counter + 1; //Applicant::where('admission_id', $admission_id)->whereNull('applicant_number')->count()+1;
    return $type . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($applicant, 7, '0', STR_PAD_LEFT);
}

function awardTypeId($name, $session_id)
{
    // return AwardType::where('name','like','%'.$name.'%')->select('id')->first();
    return  AwardSession::select('award_sessions.award_type_id', 'award_sessions.id')->join('award_types as at', 'at.id', 'award_sessions.award_type_id')->where([
        'session_id' => $session_id,
        'award_sessions.status' => 'active'
    ])->where('at.name', 'like', '%' . $name . '%')->first();
    // dd($data);
}

function generateBeceFormNumber($type, $admission_id)
{

    // generate random Number
    $adm = Admission::where('id', $admission_id)->first();
    $applicant = $adm->app_counter + 1; //Bece::where(['admission_id'=> $admission_id, ])->whereNull('applicant_number')->count()+1;
    return $type . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($applicant, 7, '0', STR_PAD_LEFT);
}


/**
 * Get the week that the current day falls into and make it active week
 */
function getActiveWeek()
{
    $sesterm = getActiveSessionTerm();

    if ($sesterm) {
        $today = Carbon::now()->format('Y-m-d');

        // $active_weeks = SessionTermWeek::with(['week', 'session_term'])
        //                 ->where('session_term_id', $sesterm->id)
        //                 ->where(function ($query) use ($today) {
        //                     $query->where('start_date', '<=', $today);
        //                     $query->where('end_date', '>=', $today);
        //                 })->first();

        $active_weeks = SessionTermWeek::with(['week', 'session_term'])
            ->where('session_term_id', $sesterm->id)
            ->get();
        /**
         * Loop through the week term table
         */
        foreach ($active_weeks as $active_week) {

            $start_date = Carbon::parse($active_week['start_date']);
            $end_date =  Carbon::parse($active_week['end_date']);
            /*
             * Subtract a day from the start date and add a day to the end date to get sunday and friday
             */
            $sunday = $start_date->subDays(1)->format('Y-m-d');
            $saturday = $end_date->addDays(1)->format('Y-m-d');

            /**
             * Check if today falls in between the week
             */
            if (($sunday <= $today) && ($today <= $saturday)) {

                if (!is_null($active_week)) {
                    session(['active_week' => $active_week]);
                    return $active_week;
                }
            }
        }
        session(['active_week' => $active_weeks->last()]);
        return $active_weeks->last();
    }
    return [];
}




function uploadAvater($originalImage, $path, $name, $custum_resize = null)
{
    $destination = storage_path('app/public/' . $path);
    //  check if file storage path already exists. If No, create a new one
    if (!File::isDirectory($destination)) {
        File::makeDirectory($destination, 0777, true, true);
    }

    if ($custum_resize !== null) {
        $thumbnailImage = Image::make($originalImage)
            ->resize(100, 100)
            ->save($destination . $name . '.png');
    }

    $thumbnailImage = Image::make($originalImage)
        ->resize(150, 150)
        ->save($destination . $name . '.png');

    return  asset('storage/' . $path . $thumbnailImage->basename);
}

function fileConvertToUrl($file, $path)
{
    if (!$file->isValid()) {
        return null;
    }

    $allowedExtensions = ['docx', 'pdf'];
    $extension = $file->getClientOriginalExtension();

    if (!in_array(strtolower($extension), $allowedExtensions)) {
        return null;
    }

    $filePath = $file->store($path, 'public');
    return  asset($filePath);


    // return base_path() . Storage::url($filePath);
}

function getSchoolCode()
{
    $schools = School::where(['school_code' => null])
        ->orderBy('id')->limit(1000)->chunk(200, function ($mySchools) {

            foreach ($mySchools as $key => $school) {
                // dd($school->lga->lga_code);
                // things to determine the code
                $lgacode = $school->lga->lga_code;
                $sch_cat = ($school->school_category ==  'public') ? 1 : 2;
                $sch_type = $school->school_type_id;
                $getRecord = SchoolCodeManager::where([
                    'lga_code' => $lgacode,
                    'school_category' => $sch_cat,
                    'school_type' => $sch_type
                ])->first();

                if ($getRecord) {
                    $lastCode = sprintf('%03d', $getRecord->generated_code_count + 1);
                    $getRecord->generated_code_count = $lastCode;
                    $getRecord->save();
                } else {

                    $getRecord = SchoolCodeManager::create([
                        'lga_code' => $lgacode,
                        'school_category' => $sch_cat,
                        'school_type' => $sch_type,
                        'generated_code_count' => sprintf('%03d', 1)
                    ]);
                    $lastCode = $getRecord->generated_code_count;
                }

                $generatedCode = $school->lga->lga_code . $sch_cat . $sch_type . $lastCode;

                //    $sch = School::where('id',  $school->id)->first();

                $school->update(['school_code' => $generatedCode]);
            }
        });

    return true;
}

function calculateAge($dob)
{
    $today = date("Y-m-d");
    $diff = date_diff(date_create($dob), date_create($today));
    return $diff->format('%y');
}

function getStudentSchoolCode()
{
    $schools = School::join('state_lgas', 'state_lgas.id', 'schools.state_lga_id')
        ->select('state_lgas.*', 'schools.*')->where(['school_code' => null])
        ->orderBy('schools.id')->chunk(200, function ($mySchools) {
            foreach ($mySchools as $key => $school) {
                // things to determine the code

                $lgacode = $school->lga_code;
                $sch_cat = ($school->school_category ==  'public') ? 1 : 2;
                $sch_type = $school->school_type_id;
                $getRecord = SchoolCodeManager::where([
                    'lga_code' => $lgacode,
                    'school_category' => $sch_cat,
                    'school_type' => $sch_type
                ])->first();

                if ($getRecord) {
                    $lastCode = sprintf('%03d', $getRecord->generated_code_count + 1);
                    $getRecord->generated_code_count = $lastCode;
                    $getRecord->save();
                } else {
                    $getRecord = SchoolCodeManager::create([
                        'lga_code' => $lgacode,
                        'school_category' => $sch_cat,
                        'school_type' => $sch_type,
                        'generated_code_count' => sprintf('%03d', 1)
                    ]);
                    $lastCode = $getRecord->generated_code_count;
                }

                $generatedCode = $school->lga_code . $sch_cat . $sch_type . $lastCode;

                //    $sch = School::where('id',  $school->id)->first();

                $school->update(['school_code' => $generatedCode]);
            }
        });

    return true;
}

//  function to generate student number
function generate_student_number($school_id)
{
    $app = Student::join('sessions as ss', 'ss.id', 'students.entry_session_id')
        ->where('school_id', $school_id)
        ->whereHas('user', function ($where) {
            $where->whereNull('userid')->orWhere('userid', '');
        });
    $students = $app->get();

    foreach ($students as $student) {
        generate_number($student);
    }


    return true;
}

function generate_number($student)
{
    try {

        $year = $student->session_name;
        $school_code = $student->school->school_code;

        if (strlen($school_code) > 0) {
            $last_code = StudentNumberManager::where(['school_id' => $student->school_id, 'entry_session_id' => $student->entry_session_id])->first();
            if (!$last_code) {
                $last_code =  StudentNumberManager::create([
                    'school_id' => $student->school_id,
                    'entry_session_id' => $student->entry_session_id,
                    'last_generated_code' => 0,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
            }

            $new_code = intVal($last_code->last_generated_code) + 1;
            $new_code = sprintf('%04d', $new_code);
            $year = explode('/', $year)[0];


            if ($student->user->userid == null) {
                if ($student->school->school_category == 'uprivate') {
                    $student->user->userid = $year . $school_code . $new_code . 'U';
                } else {
                    $student->user->userid = $year . $school_code . $new_code;
                }

                $student->user->save();

                $last_code->last_generated_code = $new_code;
                $last_code->save();
            }
        }
    } catch (\Throwable $th) {
        return $th->getMessage();
    }
}

// function to generate ogsq organization center number
function generate_ogsq_center_number($center_id)
{
    try {

        $rejectedCenter = OgsqTrainingCenterOrganization::where('id', $center_id)
            ->where(function ($q) {
                $q->where('status', 'rejected')
                    ->orWhere('status', 'pending');
            })
            ->first();

        if (!is_null($rejectedCenter)) {
            $rejectedCenter->center_number = NULL;
            $rejectedCenter->save();
        }

        $approvedCenter = OgsqTrainingCenterOrganization::where('id', $center_id)
            ->where('status', 'approved')
            ->first();

        if (!is_null($approvedCenter)) {

            $approval_year_last_2_digit = $approvedCenter->updated_at->format('y');

            $center_number_format = 'OGSQ.' . $approval_year_last_2_digit . '/TC/' . sprintf('%04d', $approvedCenter->id);

            if ($approvedCenter->center_number === null) {
                $approvedCenter->center_number = $center_number_format;
                $approvedCenter->save();
            }



            $year = $approvedCenter->updated_at->year;

            $last_code = OgsqCenterNumberManager::where([
                'center_id' => $center_id,
                'treated_year' => $year
            ])->first();

            if (!$last_code) {
                $last_code = OgsqCenterNumberManager::create([
                    'center_id' => $center_id,
                    'treated_year' => $year,
                    'last_generated_code' => 0,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
            }

            $new_code = intval($last_code->last_generated_code) + 1;
            // $new_code_formatted = sprintf('%04d', $new_code);

            $last_code->last_generated_code = $new_code;
            $last_code->save();
        }

        return true;
    } catch (\Throwable $th) {
        throw $th;
    }
}

function update_v2_student_table($instance)
{
    // Log::info('update_v2_student_table called', ['student_id' => $instance->user_id]);

    try {
        $school = School::where('id', $instance->school_id)->first();

        $data = $instance->toArray();
        $data['new_school_code'] =  $school->school_code;


        $response = Http::acceptJson()->post(config('services.V2_BASE_URL') . 'ogsera/update_v2_student', [
            'data' => $data
        ]);
    } catch (\Throwable $th) {
        // Log::error('Error in update_v2_student_table', [
        //     'error' => $th->getMessage(),
        //     'trace' => $th->getTraceAsString(),
        //     'student_id' => $instance->user_id ?? 'null'
        // ]);
        return $th->getMessage();
    }
}

function update_v2_registration_table($instance)
{
    // Log::info('function called', [
    //     'class_school_id' =>  $instance->class_school_id,
    //     'user_id' => $instance->user_id,
    //     'school_id' => $instance->school_id
    // ]);

    try {
        // Add a small delay to ensure database consistency
        usleep(500000); // 0.5 seconds

        $instance->session_term_id = $instance->session_term_id ?? 32; // default to 2024/2025 term 1

        $user_id =  $instance->user_id;

        $data = DB::table('users as u')
            ->join('registrations', 'registrations.user_id', 'u.id')
            ->join('schools as sch', 'sch.id', 'registrations.school_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->join('students as std', 'std.user_id', '=', 'u.id')
            ->join('session_terms as sess_term', 'sess_term.id', 'registrations.session_term_id')
            ->join('sessions as sess', 'sess.id', 'sess_term.session_id')
            ->join('terms as term', 'term.id', 'sess_term.term_id')
            ->where('u.id', $user_id)
            ->where('cs.id', $instance->class_school_id)
            ->where('sess_term.id', $instance->session_term_id)
            ->where(
                'sch.id',
                $instance->school_id
            )
            ->selectRaw("
                        u.userid, u.id AS std_uuid, u.fname, u.lname, u.mname, u.email, u.phone, u.sex, u.dob, u.image, u.address,
                        u.lga_id, u.password, u.religion, u.created_at, sch.school_code, std.created_at AS std_created_at,
                        std.status AS std_status, std.birth_cert_no, std.lga_of_birth_id, std.physically_challenged, std.challenges_value,
                        c.v2_class_id AS v2_class_id, p.v2_programme_id AS v2_programme_id, sess.v2_session_id, sess.session_name,
                        term.term_name, sess_term.v2_session_term_id, cd.name AS cd_name,
                        registrations.user_id AS reg_user_id, registrations.id AS reg_id,
                        sch.school_code,
                        p.name as p_name,
                        c.name as c_name
					")
            ->first();

        // Log::info('registration,student called', ['data' => $data]);

        // Check if data exists before making the HTTP request
        if (!$data) {
            // Log::warning('No data found for registration update', [
            //     'user_id' => $user_id,
            //     'class_school_id' => $instance->class_school_id,
            //     'school_id' => $instance->school_id,
            //     'session_term_id' => $instance->session_term_id
            // ]);
            return;
        }

        // dispatch(function() use ($data) {
            $response = Http::acceptJson()->post(config('services.V2_BASE_URL') . 'ogsera/update_v2_registration', [
                'data' => $data
            ]);
        // });

        // Log::info('V2 registration update response', ['status' => $response->status(), 'body' => $response->body()]);
    } catch (\Throwable $th) {
        // Log::error('Error in update_v2_student_table', [
        //     'error' => $th->getMessage(),
        //     'trace' => $th->getTraceAsString(),
        //     'student_id' => $instance->user_id ?? 'null'
        // ]);
        return $th->getMessage();
    }
}
function ogsqStdNumber($user_id, $organization_id, $skill_area, $skill_qualification)
{
    try {
        $ogsq_student = OgsqStudentCerticationRegistration::with(['qualification', 'skill_area'])->where([
            'organization_id' => $organization_id,
            'ogsq_student_id' => $user_id,
            'skill_area_id' => $skill_area,
            'qualification_id' => $skill_qualification,
        ])->first();

        if (!$ogsq_student) {
            // Log::error("Student not found for number generation.");
            return;
        }

        $approval_year_last_2_digit = $ogsq_student->updated_at->format('y');
        $ogsq_student_id = $ogsq_student->id;
        $trade =  $ogsq_student->skill_area->sector_name;

        $student_number = 'OGSQ.' . $approval_year_last_2_digit . '/TN/' . sprintf('%04d', $ogsq_student_id) . '/' . $trade;
        // Log::info($student_number);



        $ogsq_student->update([
            'student_number' => $student_number
        ]);

        $year = $ogsq_student->updated_at->year;

        $last_code = OgsqStudentNumberManager::where([
            'center_id' => $organization_id,
            'treated_year' => $year
        ])->first();

        if (!$last_code) {
            $last_code = OgsqStudentNumberManager::create([
                'center_id' => $organization_id,
                'treated_year' => $year,
                'last_generated_code' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }

        $new_code = intval($last_code->last_generated_code) + 1;

        $last_code->last_generated_code = $new_code;
        $last_code->save();
        return true;
    } catch (\Throwable $th) {
        return $th->getMessage();
    }
}



//  get grade based on score and term
function getGrade($score, $division_id, $ses_term_id, $type)
{
    $round_score = round($score, 2);
    $resultGrade = ResultGrade::where('session_term_id', $ses_term_id)
        ->where('division_id', $division_id)
        ->whereRaw("$round_score between min_score and max_score")->first();
    if (is_null($resultGrade)) {
        return '-';
    }
    if ($type == 'grade') {
        return $resultGrade->grade;
    }
    if ($type == 'remark') {
        return $resultGrade->remark;
    }
    if ($type == 'point') {
        return $resultGrade->point;
    }
}

//  get bece grade based on score and term
function getBeceGrade($score, $admission_id, $type)
{
    $resultGrade = BeceResultGrade::where('admission_id', $admission_id)
        ->where('status', 'active')
        ->whereRaw("$score between min_score and max_score")->first();
    if (is_null($resultGrade)) {
        return '-';
    }
    if ($type == 'grade') {
        return $resultGrade->grade;
    }
    if ($type == 'remark') {
        return $resultGrade->remark;
    }
}

// function to check if auth user is the head of school or not
function isCurrentHeadOfSchool()
{
    $activeSesTerm = getActiveSessionTerm()->id;
    $app = Appointment::join('positions as p', 'p.id', 'appointments.position_id')
        ->where([
            'user_id' => Auth::id(),
            'session_term_id' => $activeSesTerm,
            'position_name' => 'School Head',
            'appointments.status' => 'active'
        ])->exists();
    if ($app)
        return true;

    return false;
}

// function to check if auth user is the head of school or not
function getCurrentHeadOfSchool($school_id)
{
    $activeSesTerm = getActiveSessionTerm()->id;
    $app = Appointment::join('positions as p', 'p.id', 'appointments.position_id')
        ->join('schools', 'schools.id', 'appointments.school_id')
        ->join('users', 'users.id', 'appointments.user_id')
        ->where([
            'school_id' => $school_id,
            'session_term_id' => $activeSesTerm,
            'position_name' => 'School Head',
            'appointments.status' => 'active'
        ])->select('')
        ->first();

    return $app;
}

// function to check if auth user is the head of school or not
function getCurrentSPA($school_id)
{
    $app = Teacher::join('users', 'users.id', 'teachers.user_id')
        ->where([
            'school_id' => $school_id,
            'is_school_admin' => 'yes',
        ])->select('*')
        ->first();

    return $app;
}

// function to check if auth user is the head of school or not
function getSchoolZEO($school_id)
{
    $app = School::join('ministry_staff as ms', 'ms.zonal_lga_id', 'schools.state_lga_id')
        ->join('users', 'users.id', 'ms.user_id')
        ->where([
            'schools.id' => $school_id
        ])->select('*')
        ->first();

    return $app;
}

//  function to set closing and resumption dates
function set_school_date($ses_term_id)
{
    //Set resumption and closing date
    $set = ResumptionClosingDate::where('session_term_id', $ses_term_id)->first();

    if ($set == null) {
        $set = [
            'resumption_date' => '',
            'closing_date' => ''
        ];
    }
    return $set;
}

//  function to calculate total CA score
function calculateAllCa($entities)
{

    $calculated = 0;
    if (isset($entities['entities'])) {
        foreach ($entities['entities'] as $key => $value) {
            if (isset($value['score']) && is_numeric($value['score'])) {
                $calculated += $value['score'];
            }
        }
        return $calculated;
    }
    return 0;
}



function getSchoolClases($school_id)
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
    if ($school->school_type_id == 5)
        $code = ['TECH'];


    return ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
        ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
        ->select('*', 'p.name as prog_name', 'cl.name as class_name', 'class_programmes.id as class_programme_id')
        // ->groupBy('cl.id')
        ->where('cl.status', 'active')
        ->whereIn('school_type_code', $code)->orderBy('cl.id', 'asc')->orderBy('p.name', 'asc')->get();
}


function getSchoolClassArms($class_id, $school_id, $programme_id)
{
    return ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
        ->join('programmes as p', 'p.id', 'cp.programme_id')
        ->join('classes as cl', 'cp.classes_id', 'cl.id')
        ->select('p.name as progname', 'p.prog_code as p_code', 'class_schools.id as class_school_id', 'class_schools.id', 'cd.name as class_desc_name', 'cd.id as class_desc_id', 'cl.name')
        ->where(
            [
                'school_id' => $school_id,
                'cp.id' => $class_id,
                'programme_id' => $programme_id
            ]
        )->get();
}


function getTeacherClassAlocation($user_id)
{
    $session_term  = getActiveSessionTerm();
    return ClassTeacher::join('class_schools', 'class_teachers.class_school_id', 'class_schools.id')
        ->where('class_teachers.session_term_id', $session_term->id ?? -1)
        ->where('class_teachers.user_id', $user_id)
        ->select('class_description_id')
        ->get();
}

function isCurrentClassTeacher($user_id)
{
    $session_term  = getActiveSessionTerm();
    $app = ClassTeacher::where('user_id', $user_id)
        ->where('session_term_id', $session_term->id ?? -1)->exists();
    if ($app) {
        return true;
    }
    return false;
}

function position_calculator($array)
{
    arsort($array);

    //re-sort position
    $position_count = 0;
    $pos = 0;
    $previous_score = 0;
    $new_position = [];

    foreach ($array as $key => $score) {
        $position_count++;
        if ($previous_score == $score) {
            $new_position[$key] = $pos == 0 ? 1 : $pos;
            $previous_score = $score;
        } else {
            $new_position[$key] = $position_count;
            $previous_score = $score;
            $pos = $position_count;
        }
    }
    return $new_position;
}
function getNumberOfCa($ca, $sesion_term, $div_id)
{
    if (!is_null($sesion_term)) {
        $ses_term_id = $sesion_term;
    }

    if (gettype($ca) == 'array') {
        $myCaRec = $ca ?? [];
    } else {
        $myCaRec = json_decode($ca, true) ?? [];
    }
    $newArr = [];
    $ResConf = ResultMarksConfiguration::where(['session_term_id' => $ses_term_id, 'division_id' => $div_id])->first();
    $noOfCa = array_keys(json_decode($ResConf->ca_content, true));


    $count = 0;
    foreach ($myCaRec as $entities) {
        $calculated = 0;
        foreach ($entities['entities'] as $key => $value) {
            if (isset($value['score']) && is_numeric($value['score'])) {
                $calculated += $value['score'];
            }
        }
        $newArr[] = round($calculated);
    }
    $anotherArr = [];
    foreach ($noOfCa as $key => $val) {
        if (!empty($newArr[$key])) {
            $anotherArr[$val] = ($newArr) ? $newArr[$key] : '-';
        } else {
            $anotherArr[$val] = 0;
        }
    }
    return $anotherArr;
}
function getGroupNumberOfCa($report, $sesion_term, $group_no, $div_id, $type,)
{

    // $subschid = Cookie::get('current_sub_school');

    if (!is_null($sesion_term)) {
        $ses_term_id = $sesion_term;
    }

    $newArr = [];
    $ResConf = ResultMarksConfiguration::where(['session_term_id' => $ses_term_id, 'division_id' => $div_id])->first();
    $noOfCa = array_keys(json_decode($ResConf->ca_content, true));

    foreach ($report as $key => $val) {
        $myCaRec = ($val->ca) ? json_decode($val->ca, true) : [];
        if (gettype($myCaRec) == 'string') {
            $myCaRec = json_decode($myCaRec, true);
        }
        $count = 0;
        foreach ($myCaRec as $keyz => $entities) {
            $calculated = 0;

            foreach ($entities['entities'] as $key => $value) {
                if (isset($value['score']) && is_numeric($value['score'])) {
                    $calculated += $value['score'];
                }
            }

            if (array_key_exists($keyz, $newArr)) {
                $old_score = $newArr[$keyz];
                $newArr[$keyz] = $old_score + ($calculated / $group_no);
            } else {
                $newArr[$keyz] = $calculated / $group_no;
            }
        }
    }

    $anotherArr = [];
    foreach ($noOfCa as $key => $val) {
        $anotherArr[$val] = ($newArr) ? round($newArr[$val]) : '-';
    }
    if ($type == 'breakdown') {
        return $anotherArr;
    }
    if ($type == 'ca_total') {
        return array_sum($newArr);
    }
}

function isCurrentSubjectTeacher($user_id)
{
    $session_term  = getActiveSessionTerm();
    $app = SubjectTeacher::where('user_id', $user_id)
        ->where('session_term_id', $session_term->id ?? -1)->exists();
    if ($app) {
        return true;
    }
    return false;
}


function generateUniqString()
{
    return Str::of(Str::random(10) . time())->upper()->__toString();
}

// function getTeacherClassAlocation($user_id)
// {
//     return $session_term  = getActiveSessionTerm();
//     $class = ClassTeacher::join('class_schools', 'class_teachers.class_school_id', 'class_schools.id')
//     ->where('class_teachers.session_term_id', $session_term->id ?? -1)
//     ->where('class_teachers.user_id', $user_id)
//     ->get();
// }


function studentNameResemblance($last_name, $first_name, $middle_name)
{
    return  User::with(['student.school'])
        ->leftJoin('registrations', function ($join) {
            $join->on('users.id', '=', 'registrations.user_id')
                ->where('registrations.id', function ($query) {
                    $query->select('registrations.id')
                        ->from('registrations')
                        ->whereColumn('registrations.user_id', '=', 'users.id')
                        ->orderByDesc('id')
                        ->limit(1);
                });
        })->leftJoin('class_schools', 'class_schools.id', 'registrations.class_school_id')
        ->leftJoin('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
        ->leftJoin('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
        ->leftJoin('classes', 'classes.id', 'class_programmes.classes_id')

        ->where('user_type_id', 4)
        ->where(function ($where) use ($last_name, $first_name, $middle_name) {
            $where->where('lname', $last_name)
                ->where('mname', $first_name)
                ->where('fname', $middle_name);
        })/*->orWhere(function ($where) use ($last_name, $first_name, $middle_name) {
            $where->where('lname', $last_name)
                ->where('fname', $first_name)
                ->where('mname', $middle_name);
        })*/->orWhere(function ($where) use ($last_name, $first_name, $middle_name) {
            $where->where('mname', $last_name)
                ->where('lname', $first_name)
                ->where('fname', $middle_name);
        })->orWhere(function ($where) use ($last_name, $first_name, $middle_name) {
            $where->where('mname', $last_name)
                ->where('fname', $first_name)
                ->where('lname', $middle_name);
        })->orWhere(function ($where) use ($last_name, $first_name, $middle_name) {
            $where->where('fname', $last_name)
                ->where('lname', $first_name)
                ->where('mname', $middle_name);
        })->orWhere(function ($where) use ($last_name, $first_name, $middle_name) {
            $where->where('fname', $last_name)
                ->where('mname', $first_name)
                ->where('lname', $middle_name);
        })->select('users.*', 'classes.name')->get();
}

function getSentences($gender, $text)
{
    $pronouns = [
        'he' => 'she',
        'him' => 'her',
        'his' => 'her',
        'himself' => 'herself',
        'she' => 'he',
        'her' => 'his',
        'herself' => 'himself',
    ];

    $hasPronoun = false;
    foreach ($pronouns as $pronoun => $replacement) {
        if (stripos($text, $pronoun) !== false) {
            $hasPronoun = true;
            break;
        }
    }

    if (!$hasPronoun) {
        return $text;
    }

    if ($gender === 'male') {
        foreach ($pronouns as $masculine => $feminine) {
            $text = preg_replace('/\b' . preg_quote($masculine, '/') . '\b/i', $feminine, $text);
        }
    } else if ($gender === 'female') {
        foreach ($pronouns as $masculine => $feminine) {
            $text = preg_replace('/\b' . preg_quote($feminine, '/') . '\b/i', $masculine, $text);
        }
    }

    return $text;
}

function getSubjectCode($bece_subjects, $ubject_id)
{
    foreach ($bece_subjects as $sub_key => $bece_subj) {
        if ($ubject_id == $bece_subj->id)
            return $bece_subj->subject_code;
    }
}

function getBeceRemarks($results)
{
    $compulsory = [];
    $otherSubjects = [];
    $passStatus = "fail";

    if ($results['score'])
        foreach ($results['score'] as $key => $element) {
            if ($element['subject_code'] === "ENG" || $element['subject_code'] == "MTH") {
                $compulsory[] = $element;
            } else {
                $otherSubjects[] = $element;
            }
        }

    $comp = checkPassSubject($compulsory);
    $others = checkPassSubject($otherSubjects);

    if ($comp >= 0 && $others > 3) {

        $passStatus = "resit";
    }

    if ($comp == 2 && $others > 3) {
        $passStatus = "pass";
    }

    return $passStatus;
}

function checkPassSubject($result)
{
    $countPass = 0;
    foreach ($result as $key => $ele) {
        if ($ele['grade'] !== "-") {
            if ($ele['grade'] !== "F") {
                $countPass++;
            }
        }
    }

    return $countPass;
}

function generateOgunTeachNumber($maxRegenerateCount = 10)
{
    $cuid = $randomNumber = random_int(10000000, 99999999);
    $newCode = 'OGT' . $randomNumber . 'N';
    $existingKey = User::where('userid', $newCode)->first();

    if ($existingKey != null) {
        $maxRegenerateCount -= 1;
        if ($maxRegenerateCount >= 0) {
            // this will recall the function as a recurring function
            return generateOgunTeachNumber($maxRegenerateCount); // call the function again.
        }

        return null;
    }

    return $newCode;
}

function generateOgsqNumber($maxRegenerateCount = 8)
{
    $cuid = $randomNumber = random_int(10000000, 99999999);
    $newCode = 'OGSQ' . $randomNumber . 'N';
    $existingKey = OgsqStudentCerticationRegistration::where('cert_reg_no', $newCode)->first();

    if ($existingKey != null) {
        $maxRegenerateCount -= 1;
        if ($maxRegenerateCount >= 0) {
            return generateOgunTeachNumber($maxRegenerateCount);
        }

        return null;
    }

    return $newCode;
}

if (!function_exists('generateBatchId')) {
    function generateBatchId(): string
    {
        $year = date('Y');
        $randomNumber = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        return $year . $randomNumber;
    }
}
