<?php

namespace App\Http\Controllers\Admissions;

use PDF;
use Carbon\Carbon;
use App\Models\Bece;
use Inertia\Inertia;
use App\Models\Result;
use App\Models\School;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\StateLga;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\NewBece;
use App\Models\AdmissionBeceResult;
use App\Http\Controllers\Controller;
use App\Models\BeceExamResult;
use App\Models\BeceResultGrade;
use App\Models\NewBeceExamResult;
use App\Models\NewTransaction;
use App\Models\Session;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use App\Models\ScreeningTestApplicantPlacement;

class BECEController extends Controller
{
    public function index()
    {
        return Inertia::render('Admission/Applicants/BECE/Index');
    }

    public function all_applicants()
    {
        return Inertia::render('Admission/Admin/Bece/Index');
    }


    public function resultIndex()
    {
        // return Inertia::render('Result/Index');
        return Inertia::render('Admission/Applicants/BECE/BeceResults/Index');
    }


    public function history(Request $request, $id)
    {
        return Inertia::render('Admission/Applicants/BECE/History', ['applicant_id' => $id]);
    }

    public function school_history(Request $request)
    {
        return Inertia::render('Admission/Applicants/BECE/SchoolHistory');
    }

    public function update_lin()
    {
        return Inertia::render('Admission/Admin/Bece/LINUpdate/Index');
    }

    public function result_service_charge_index()
    {
        return Inertia::render('Admission/Admin/Bece/Payment/Index');
    }

    public function import(Request $request, $school_id)
    {
        $session_term_id = getActiveSessionTerm()->id;
        $school = School::where('id', $school_id)->first();
        $registrations = Registration::join('users as u', 'u.id', 'registrations.user_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('u.*', 'registrations.id as id')
            ->where([
                'registrations.school_id' => $school_id,
                'session_term_id' => $session_term_id,
                'cp.classes_id' => 13
            ])->whereNotIn('userid', NewBece::select('learner_id')->get()->toArray())->get();

        return response()->json(['status' => true, 'student' => $registrations, 'message' => "Student Record"]);
        $junior_subjects = Subject::where('division_id', 4)->get()->toArray();
        $duplicate_records = [];
        foreach ($registrations as $key => $reg) {
            $duplicate = NewBece::where([
                'fname' => $reg->fname,
                'lname' => $reg->lname,
                'mname' => $reg->mname,
                'gender' => $reg->sex,
                'dob' => $reg->dob,
                'prev_sch_id' => $school_id,
                'admission_id' => $request->admission['id']
            ])->first();
            if (!$duplicate) {
                $user = new Bece;
                $user->fname = $reg->fname;
                $user->mname = $reg->mname;
                $user->lname = $reg->lname;
                $user->dob = $reg->dob;
                $user->gender = $reg->sex;
                $user->admission_id = $request->admission['id'];
                $user->prev_sch_id = $school_id;
                $user->is_paid = ($school->school_category == 'public') ? 'yes' : 'no';
                $user->image = $reg->image;
                $user->learner_id = $reg->userid;
                $user->address = $reg->address;
                $user->save();

                $student_id = $user->id;
                foreach ($junior_subjects as $key => $value) {
                    $insert_into_bece_exam_result = BeceExamResult::create([
                        'bece_id' => $student_id,
                        'admission_id' => $request->admission['id'],
                        'subject_id' => $value["id"]
                    ]);
                }
            } else {
                $duplicate_records[] = $duplicate;
            }
        }
        return response()->json(['status' => true, 'duplicate' => $duplicate_records, 'message' => "Student Imported"]);
        // return $reg;
    }

    public function registerStudentForBece()
    {
        $session_term_id = getActiveSessionTerm()->id;
        foreach ($registrations as $key => $reg) {
            $duplicate = NewBece::where([
                'fname' => $reg->fname,
                'lname' => $reg->lname,
                'mname' => $reg->mname,
                'gender' => $reg->sex,
                'dob' => $reg->dob,
                'prev_sch_id' => $school_id,
                'admission_id' => $request->admission['id']
            ])->first();
            if (!$duplicate) {
                $user = new Bece;
                $user->fname = $reg->fname;
                $user->mname = $reg->mname;
                $user->lname = $reg->lname;
                $user->dob = $reg->dob;
                $user->gender = $reg->sex;
                $user->admission_id = $request->admission['id'];
                $user->prev_sch_id = $school_id;
                $user->is_paid = ($school->school_category == 'public') ? 'yes' : 'no';
                $user->image = $reg->image;
                $user->learner_id = $reg->userid;
                $user->address = $reg->address;
                $user->save();

                $student_id = $user->id;
                foreach ($junior_subjects as $key => $value) {
                    $insert_into_bece_exam_result = BeceExamResult::create([
                        'bece_id' => $student_id,
                        'admission_id' => $request->admission['id'],
                        'subject_id' => $value["id"]
                    ]);
                }
            } else {
                $duplicate_records[] = $duplicate;
            }
        }
    }

    public function remove(Request $request, $bece_id)
    {
        $session_term_id = getActiveSessionTerm()->id;
        // check if the student has record in the transaction table
        $trac = Transaction::where('transactionable_id', $bece_id)->count();
        if ($trac > 0) {
            return response()->json(['status' => true, 'message' => "Student Already attempted to make payment"], 500);
        }

        $adm = BeceExamResult::where(['bece_id' => $bece_id, 'admission_id' => $request->admission['id']])->first();
        if ($adm) {
            BeceExamResult::where(['bece_id' => $bece_id, 'admission_id' => $request->admission['id']])->delete();
        }
        NewBece::where(['id' => $bece_id, 'admission_id' => $request->admission['id']])->delete();

        return response()->json(['status' => true, 'message' => "Student Deleted"]);
    }

    /**
     * @OA\Post(
     * path="/api/import_student_from_edutams",
     * operationId="importStudent",
     * tags={"EDUTAMS"},
     * summary="Import Student From Edutams",
     * description="this will import all jss3 student from edutams",
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *        required={"school_code","public_key", "student_data"},
     *               @OA\Property(property="school_code", type="text", example="KI00432P"),
     *               @OA\Property(property="public_key", type="text", example="PUB_9934UIDNDFG_NSJHDHJBSJCHBSBJHCS89756BHSJXXB"),
     *               @OA\Property(property="student_data", type="array",
     *                           @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="lname", type="string", example="kodaolu"),
     *                               @OA\Property(property="fname", type="string", example="idris"),
     *                               @OA\Property(property="mname", type="string",  example="Olamilekan"),
     *                               @OA\Property(property="dob", type="string",  example="1960-03-12"),
     *                               @OA\Property(property="sex", type="string", example="male"),
     *                               @OA\Property(property="image", type="string", example="https://edutams.tasued.edu.ng/images/tams.jpeg"),
     *                               @OA\Property(property="address", type="string", example="Ijebu-Ode Ogun State"),
     *                   ),
     *                           @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="lname", type="string", example="Tiamiyu"),
     *                               @OA\Property(property="fname", type="string", example="Adetayo"),
     *                               @OA\Property(property="mname", type="string",  example="Olu"),
     *                               @OA\Property(property="dob", type="string",  example="1960-03-12"),
     *                               @OA\Property(property="sex", type="string", example="male"),
     *                               @OA\Property(property="image", type="string", example="https://edutams.tasued.edu.ng/images/tams.jpeg"),
     *                               @OA\Property(property="address", type="string", example="Ijebu-Ode Ogun State"),
     *                   ),
     *               )
     *       ),
     *    ),
     *      @OA\Response(
     *          response=201,
     *          description="Student Imported",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="No Active Bece Admission"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function import_student_from_edutams(Request $request)
    {
        $session_term_id = getActiveSessionTerm();

        $activeBeceAdmission = Admission::where(['apptype_id' => 2, 'session_id' => $session_term_id->session->id])->first();

        $request->validate([
            'student_data' => 'required',
            'school_code' => 'required',
            'public_key' => 'required'
        ]);

        if ($activeBeceAdmission) {
            $school = School::where([
                'school_code' => $request->school_code,
                // 'public_key'=> $request->public_key
            ])->first();

            if (!$school) {
                return response()->json(['status' => false, 'message' => "Invalid Credentials Provided"]);
            }

            foreach ($request->student_data as $key => $reg) {
                $duplicate = NewBece::where([
                    'fname' => $reg['fname'],
                    'lname' => $reg['lname'],
                    'mname' => $reg['mname'],
                    'gender' => $reg['sex'],
                    'dob' => $reg['dob'],
                    'prev_sch_id' => $school->id,
                    'admission_id' => $activeBeceAdmission->id
                ])->count();
                if ($duplicate == 0) {
                    $createApplicant = NewBece::create([
                        'fname' => $reg['fname'],
                        'lname' => $reg['lname'],
                        'mname' => $reg['mname'],
                        'gender' => $reg['sex'],
                        'dob' => $reg['dob'],
                        'is_paid' => ($school->school_category == 'public') ? 'yes' : 'no',
                        'image' => $reg['image'],
                        'learner_id' => $reg['user_id'],
                        'address' => $reg['address'],
                        'prev_sch_id' => $school->id,
                        'admission_id' => $activeBeceAdmission->id
                    ]);
                }
            }
            return response()->json(['status' => true, 'message' => "Student Imported"]);
            // return $reg;
        }
        return response()->json(['status' => false, 'message' => "No Active Bece Admission"], 500);
    }

    /**
     * @OA\Post(
     * path="/api/login_from_edutams",
     * operationId="loginFromEdutamsPortal",
     * tags={"EDUTAMS"},
     * summary="This will Log SPA in from Edutams Portal",
     * description="this will login SPA from edutams",
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *        required={"school_code","public_key", "student_data"},
     *               @OA\Property(property="school_code", type="text", example="KI00432P"),
     *               @OA\Property(property="public_key", type="text", example="PUB_9934UIDNDFG_NSJHDHJBSJCHBSBJHCS89756BHSJXXB"),
     *       ),
     *    ),
     *      @OA\Response(
     *          response=201,
     *          description="Login Successfully",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function edit_bece()
    {
        $bece = NewBece::where('id', request()->id)->update([
            'fname' => request()->fname,
            'lname' => request()->lname,
            'mname' => request()->mname,
            'dob' => request()->dob,
            'gender' => request()->gender,
            'address' => request()->address,
        ]);

        return true;
    }

    public function login_from_edutams(Request $request)
    {
        $request->validate([
            'school_code' => 'required',
            // 'public_key' => 'required'
        ]);

        $school = School::join('teachers as t', 't.school_id', 'schools.id')->where([
            'school_code' => $request->school_code,
            // 'public_key'=> $request->public_key,
            'is_school_admin' => 'yes'
        ])->first();

        if (!$school) {
            return response()->json(['status' => false, 'message' => "SPA Account has not been created, Contact your zonal cordinator"], 500);
        }

        Auth::loginUsingId($school->user_id);
        return redirect('/admission/client/bece');
        // return response()->json(['status' => true, 'data' => Auth::user()], 200);
    }


    /**
     * @OA\Post(
     * path="/api/verify_school",
     * operationId="verifySchoolFromEdutamsPortal",
     * tags={"EDUTAMS"},
     * summary="This will verify school from Edutams Portal",
     * description="this will verify_school school from edutams",
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *        required={"school_code"},
     *               @OA\Property(property="school_code", type="text", example="KI00432P"),
     *       ),
     *    ),
     *      @OA\Response(
     *          response=201,
     *          description="School Data",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="School Data",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Incorrect School Code Supplied",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="Incorrect School Code Supplied"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function verify_school(Request $request)
    {
        $school = School::where('school_code', $request->school_state_code)->first();
        if ($school) {
            return response()->json(['data' => $school], 200);
        }
        return response()->json(['message' => "Incorrect School Code Supplied"], 500);
    }


    /**
     * @OA\Post(
     * path="/api/bece_reg_schools",
     * operationId="registered school for bece",
     * tags={"BECE"},
     * summary="This return all registered school for bece",
     * description="This return all registered school for bece",

     *      @OA\Response(
     *          response=201,
     *          description="Login Successfully",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="data", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="prev_sch_id", type="string", example="1893"),
     *                               @OA\Property(property="id", type="string", example="1893"),
     *                               @OA\Property(property="school_name", type="string",  example="AJUWON HIGH SCHOOL (JUNIOR), IJU AJUWON"),
     *                               @OA\Property(property="school_email", type="string",  example="ajuwonhighschjnr05@ogunstate.gov.ng"),
     *                               @OA\Property(property="school_phone", type="string",  example="08034824449"),
     *                               @OA\Property(property="school_logo", type="string",  example="https://ogsera.ogunstate.gov.ng/storage/school_logo/logo_1843.png"),
     *                               @OA\Property(property="school_code", type="string", example="K12009OH"),
     *                               @OA\Property(property="school_category", type="string", example="public"),
     *                               @OA\Property(property="school_type_id", type="string", example="2"),
     *                               @OA\Property(property="school_admission_category_id", type="string", example="3"),
     *                               @OA\Property(property="state_lga_id", type="string", example="570"),
     *                               @OA\Property(property="is_model", type="string", example="no"),
     *                               @OA\Property(property="address", type="string", example="Ajuwon Akute Road, Iju Ajuwon"),
     *                               @OA\Property(property="school_location", type="string", example="rural"),
     *                               @OA\Property(property="public_key", type="string", example="PUB_8976834IJDHSDSH09876"),
     *                   ),
     *                 ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function registered_schools_for_bece(Request $request)
    {

        $activeBeceAdmission = Admission::where(['apptype_id' => 2, 'status' => 'active'])->orderBy('id', 'desc')->first();

        $where = '';
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $where .= " AND s.state_lga_id = " . $request->filters['lga'];
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $where .= " AND s.school_type_id =" . $request->input('filters.school_type_id');
            }

            if (!is_null($request->input('filters.school_category'))) {
                $where .= " AND s.school_category = '" . $request->input('filters.school_category') . "'";
            }

            if (!is_null($request->input('filters.search'))) {
                $search = $request->input('filters.search');
                $where .= " AND (school_name LIKE '%$search%'
                            OR school_email LIKE '%$search%'
                            OR school_code LIKE '%$search%'
                            OR school_phone LIKE '%$search%'
                            )";
            }
        }

        $schools = DB::select("SELECT DISTINCT(prev_sch_id), s.* FROM `new_beces`
                            JOIN schools s on s.id = new_beces.prev_sch_id where new_beces.admission_id =? $where
                            ORDER BY `school_name` ASC ", [$activeBeceAdmission->id]);
        if ($schools) {
            return response()->json(['status' => true, 'data' => $schools], 200);
        }
        return response()->json(['status' => false, 'message' => "No Active BECE admission"], 200);
    }


    /**
     * @OA\Post(
     * path="/api/bece_registered_student",
     * operationId="registered students for bece",
     * tags={"BECE"},
     * summary="This return all registered students for bece",
     * description="This return all registered students for bece",
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *        required={"school_code","public_key"},
     *               @OA\Property(property="school_code", type="text", example="KI00432P"),
     *               @OA\Property(property="public_key", type="text", example="PUB_9934UIDNDFG_NSJHDHJBSJCHBSBJHCS89756BHSJXXB"),
     *       ),
     *    ),
     *      @OA\Response(
     *          response=201,
     *          description="Login Successfully",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="school", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="prev_sch_id", type="string", example="1893"),
     *                               @OA\Property(property="id", type="string", example="1893"),
     *                               @OA\Property(property="school_name", type="string",  example="AJUWON HIGH SCHOOL (JUNIOR), IJU AJUWON"),
     *                               @OA\Property(property="school_email", type="string",  example="ajuwonhighschjnr05@ogunstate.gov.ng"),
     *                               @OA\Property(property="school_phone", type="string",  example="08034824449"),
     *                               @OA\Property(property="school_logo", type="string",  example="https://ogsera.ogunstate.gov.ng/storage/school_logo/logo_1843.png"),
     *                               @OA\Property(property="school_code", type="string", example="K12009OH"),
     *                               @OA\Property(property="school_category", type="string", example="public"),
     *                               @OA\Property(property="school_type_id", type="string", example="2"),
     *                               @OA\Property(property="school_admission_category_id", type="string", example="3"),
     *                               @OA\Property(property="state_lga_id", type="string", example="570"),
     *                               @OA\Property(property="is_model", type="string", example="no"),
     *                               @OA\Property(property="address", type="string", example="Ajuwon Akute Road, Iju Ajuwon"),
     *                               @OA\Property(property="school_location", type="string", example="rural"),
     *                               @OA\Property(property="public_key", type="string", example="PUB_8976834IJDHSDSH09876"),
     *                   ),
     *                 ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function registered_student_for_bece(Request $request)
    {
        // return $request->all(); die;
        $activeBeceAdmission = Admission::where(['apptype_id' => 2, 'status' => 'active'])->latest()->first();

        $request->validate([
            'school_code' => 'required',
            'public_key' => 'required'
        ]);

        if ($activeBeceAdmission && $request->public_key == "PUB_9934U&I0KS_NSJHDHJB@*N_K!SBJH2=21HS+XXB") {
            $school = School::where([
                'school_code' => $request->school_code
            ])->first();


            if (!$school) {
                return response()->json(['status' => false, 'message' => "Invalid Credentials Provided"]);
            }
            $beceStudent = NewBece::join('users', 'users.id', 'new_beces.user_id')
                ->where(['prev_sch_id' => $school->id, 'admission_id' => $activeBeceAdmission->id])
                ->select('new_beces.*', 'users.lname', 'users.mname', 'users.fname', 'users.sex as gender')
                ->paginate(100);

            return response()->json(['status' => true, 'data' => $beceStudent]);
            // return $reg;
        }
        return response()->json(['status' => false, 'message' => "No Active Bece Admission"]);
    }

    public function registered_student_for_bece_web(Request $request)
    {

        $activeBeceAdmission = Admission::where(['apptype_id' => 2, 'status' => 'active'])->first();
        $adm = Admission::join('apptypes as ap', 'ap.id', 'admissions.apptype_id')
            ->where('admissions.id', $request->admission_id)->first();

        if ($adm) {

            $request->validate([
                "admission_id" => "required"
            ]);

            if ($adm->apptype_name == 'BECE') {
                $student = NewBece::join('admissions', 'admissions.id', 'new_beces.admission_id')
                    ->join('schools', 'schools.id', 'new_beces.prev_sch_id')
                    ->join('transactions as t', 't.transactionable_id', 'new_beces.id')
                    ->where([
                        't.status' => 'approved',
                        'new_beces.admission_id' => $request->input("filters.admission_id")
                    ])->select("new_beces.*", "t.amount");
            }

            if ($adm->apptype_name == 'Screening Test') {
                $student = Applicant::join('admissions', 'admissions.id', 'applicants.admission_id')
                    ->join('schools', 'schools.id', 'applicants.prev_sch_id')
                    ->join('transactions as t', 't.transactionable_id', 'applicants.id')
                    ->where([
                        't.status' => 'approved',
                        'applicants.admission_id' => $request->input("filters.admission_id")
                    ])->select("applicants.*", "t.amount");
            }

            if ($request->has('filters')) {
                if (!is_null($request->input('filters.lga'))) {
                    // $where .= " AND sch.state_lga_id = ".$request->filters['lga'];
                    $student->where("schools.state_lga_id", $request->filters['lga']);
                }


                if (!is_null($request->input('filters.school_category'))) {
                    // $where .= " AND sch.school_category = '".$request->input('filters.school_category')."'";
                    $student->where("schools.school_category", $request->input('filters.school_category'));
                }
                if (!is_null($request->input('filters.school_id'))) {
                    // $where .= " AND sch.school_category = '".$request->input('filters.school_category')."'";
                    $student->where("schools.id", $request->input('filters.school_id'));
                }

                if (!is_null($request->input('filters.search'))) {
                    $search = $request->input('filters.search');
                    $student->where("new_beces.learner_id", "LIKE", "%{$search}%")
                        ->orWhere("new_beces.fname", "LIKE", "%{$search}%")
                        ->orWhere("new_beces.lname", "LIKE", "%{$search}%")
                        ->orWhere("new_beces.mname", "LIKE", "%{$search}%");
                }
            }

            return response()->json(['status' => true, 'data' => $student->orderBy('new_beces.created_at', 'desc')->paginate(100)]);
            // return $reg;
        }
        return response()->json(['status' => false, 'message' => "No Active Bece Admission"]);
    }

    public function bece_registered_school_web(Request $request)
    {
        $activeBeceAdmission = Admission::where(['apptype_id' => 2, 'status' => 'active'])->first();


        if ($activeBeceAdmission) {

            $request->validate([
                "admission_id" => "required"
            ]);

            $history = Transaction::join("bece", function ($join) {
                $join->on('new_beces.id', 'transactions.transactionable_id');
                $join->where('transactions.transactionable_type', NewBece::class);
            })->join('schools as schools', 'schools.id', 'new_beces.prev_sch_id')
                ->select('schools.*', 'transactions.*', ('SUM(amount) as calculated_amount'), DB::raw('COUNT(transactionable_id) as no_of_student'))
                ->groupBy('transactions.batch_id');

            if ($request->has('filters')) {
                if (!is_null($request->input('filters.lga'))) {
                    // $where .= " AND sch.state_lga_id = ".$request->filters['lga'];
                    $history->where("schools.state_lga_id", $request->filters['lga']);
                }


                if (!is_null($request->input('filters.school_category'))) {
                    // $where .= " AND sch.school_category = '".$request->input('filters.school_category')."'";
                    $history->where("schools.school_category", $request->input('filters.school_category'));
                }
                if (!is_null($request->input('filters.school_id'))) {
                    // $where .= " AND sch.school_category = '".$request->input('filters.school_category')."'";
                    $history->where("schools.id", $request->input('filters.school_id'));
                }

                if (!is_null($request->input('filters.search'))) {
                    $search = $request->input('filters.search');
                    $history->where("schools.school_name", "LIKE", "%{$search}%")
                        ->orWhere("schools.school_code", "LIKE", "%{$search}%")
                        ->orWhere("schools.school_category", "LIKE", "%{$search}%")
                        ->orWhere("schools.school_email", "LIKE", "%{$search}%");
                }
            }
            $history->where("transactions.status", 'approved');

            return response()->json(['status' => true, 'data' => $history->get()]);
            // return $reg;
        }
        return response()->json(['status' => false, 'message' => "No Active Bece Admission"]);
    }

    /**
     * @OA\Get(
     * path="/api/student-result/{bece_id}",
     * operationId="resultStudents",
     * tags={"BECE"},
     * summary="This return all registered students for bece",
     * description="This return all registered students for bece",
     *      @OA\Parameter(
     *          name="bece_id",
     *		   required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string",
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Login Successfully",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="school", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="prev_sch_id", type="string", example="1893"),
     *                               @OA\Property(property="id", type="string", example="1893"),
     *                               @OA\Property(property="school_name", type="string",  example="AJUWON HIGH SCHOOL (JUNIOR), IJU AJUWON"),
     *                               @OA\Property(property="school_email", type="string",  example="ajuwonhighschjnr05@ogunstate.gov.ng"),
     *                               @OA\Property(property="school_phone", type="string",  example="08034824449"),
     *                               @OA\Property(property="school_logo", type="string",  example="https://ogsera.ogunstate.gov.ng/storage/school_logo/logo_1843.png"),
     *                               @OA\Property(property="school_code", type="string", example="K12009OH"),
     *                               @OA\Property(property="school_category", type="string", example="public"),
     *                               @OA\Property(property="school_type_id", type="string", example="2"),
     *                               @OA\Property(property="school_admission_category_id", type="string", example="3"),
     *                               @OA\Property(property="state_lga_id", type="string", example="570"),
     *                               @OA\Property(property="is_model", type="string", example="no"),
     *                               @OA\Property(property="address", type="string", example="Ajuwon Akute Road, Iju Ajuwon"),
     *                               @OA\Property(property="school_location", type="string", example="rural"),
     *                               @OA\Property(property="public_key", type="string", example="PUB_8976834IJDHSDSH09876"),
     *                   ),
     *                 ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function student_bece_result(Request $request, $bece_id)
    {
        try {
            $bece = NewBece::where('applicant_number', $bece_id)->first();
            if ($bece) {
                $beceStudent = NewBeceExamResult::join('new_beces', 'new_beces.id', 'new_bece_exam_results.bece_id')
                    ->join('subjects', 'subjects.id', 'new_bece_exam_results.subject_id')
                    ->where('bece_id', $bece->id)->get();
                $data = [];
                $data['studentNumber'] = $bece['applicant_number'];
                $data['exam'] = "Continuous Assessment";
                $countStdResult = 0;
                $skipped = 0;
                foreach ($beceStudent as $key => $value) {
                    $data['score'][$key][strtolower($value['subject_code'])] = $value['subject_code'];
                    $data['score'][$key]['scoresection'] = [
                        'CA1' => $value['CA1'],
                        'CA2' => $value['CA2'],
                        'CA3' => $value['CA3'],
                        'total' => $value['ca_computed'],
                    ];
                    if ($value['ca_computed']) {
                        $countStdResult++;
                    } else {
                        $skipped++;
                    }
                }

                return response()->json([
                    'status' => true,
                    'message' => "scores retrieved",
                    'data' => $data,
                    'summary' => [
                        'total' => count($beceStudent),
                        'uploaded' => $countStdResult,
                        'skipped' => $skipped
                    ],
                ], 200);
            }
            return response()->json([
                'status' => false,
                'message' => "Invalid Student",
                'data' => []
            ], 500);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * @OA\Get(
     * path="/api/students/{school_code}",
     * operationId="allResultStudents",
     * tags={"BECE"},
     * summary="This return all students results",
     * description="This return all students results",
     *      @OA\Parameter(
     *          name="school_code",
     *		   required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string",
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="school", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="prev_sch_id", type="string", example="1893"),
     *                               @OA\Property(property="id", type="string", example="1893"),
     *                               @OA\Property(property="school_name", type="string",  example="AJUWON HIGH SCHOOL (JUNIOR), IJU AJUWON"),
     *                               @OA\Property(property="school_email", type="string",  example="ajuwonhighschjnr05@ogunstate.gov.ng"),
     *                               @OA\Property(property="school_phone", type="string",  example="08034824449"),
     *                               @OA\Property(property="school_logo", type="string",  example="https://ogsera.ogunstate.gov.ng/storage/school_logo/logo_1843.png"),
     *                               @OA\Property(property="school_code", type="string", example="HKOIDW"),
     *                               @OA\Property(property="school_category", type="string", example="public"),
     *                               @OA\Property(property="school_type_id", type="string", example="2"),
     *                               @OA\Property(property="school_admission_category_id", type="string", example="3"),
     *                               @OA\Property(property="state_lga_id", type="string", example="570"),
     *                               @OA\Property(property="is_model", type="string", example="no"),
     *                               @OA\Property(property="address", type="string", example="Ajuwon Akute Road, Iju Ajuwon"),
     *                               @OA\Property(property="school_location", type="string", example="rural"),
     *                               @OA\Property(property="public_key", type="string", example="PUB_8976834IJDHSDSH09876"),
     *                   ),
     *                 ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function bece_students(Request $request, $school_code)
    {
        $beceStudent = NewBeceExamResult::join('new_beces', 'new_beces.id', 'new_bece_exam_results.bece_id')
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->join('schools as s', 's.id', 'new_beces.prev_sch_id')
            ->leftJoin('state_lgas as slg', 'slg.id', 'u.lga_id')
            ->where('school_code', $school_code)
            ->select(
                'u.fname as firstname',
                'u.lname as lastname',
                'new_beces.applicant_number as studentnumber',
                'school_code as schoolnumber',
                'sex',
                'lganame as lga'
            )
            ->groupBy('new_bece_exam_results.bece_id')->get();

        if (count($beceStudent)) {
            return response()->json([
                'status' => true,
                'message' => "Details retrieved",
                'data' => $beceStudent,
                'summary' => [
                    'total' => count($beceStudent),
                    'skipped' => 0
                ],
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => "No Record Found",
            'data' => [],
            'summary' => []
        ], 500);
    }

    /**
     * @OA\Get(
     * path="/api/student/{bece_code}",
     * operationId="allResultStudent",
     * tags={"BECE"},
     * summary="This return all students results",
     * description="This return all students results",
     *      @OA\Parameter(
     *          name="bece_code",
     *		   required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string",
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="message", type="text", example="Data Retrieved"),
     *               @OA\Property(property="data", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="firstname", type="string", example="Idris"),
     *                               @OA\Property(property="lastname", type="string", example="Kodaolu"),
     *                               @OA\Property(property="studentnumber", type="string",  example="BECE_2022_0000201"),
     *                               @OA\Property(property="schoolnumber", type="string",  example="HKOIDW"),
     *                               @OA\Property(property="gebder", type="string",  example="male"),
     *                               @OA\Property(property="lga", type="string",  example="ogun state"),
     *                   ),
     *                 ),
     *               @OA\Property(property="summary", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="firstname", type="string", example="Idris"),
     *                               @OA\Property(property="lastname", type="string", example="Kodaolu"),
     *                               @OA\Property(property="studentnumber", type="string",  example="BECE_2022_0000201"),
     *                               @OA\Property(property="schoolnumber", type="string",  example="HKOIDW"),
     *                               @OA\Property(property="gebder", type="string",  example="male"),
     *                               @OA\Property(property="lga", type="string",  example="ogun state"),
     *                   ),
     *               ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function bece_student(Request $request, $bece_code)
    {
        $beceStudent = BeceExamResult::join('bece', 'new_beces.id', 'bece_exam_results.bece_id')
            ->join('schools as s', 's.id', 'new_beces.prev_sch_id')
            ->leftJoin('state_lgas as slg', 'slg.id', 'new_beces.lga_id')
            ->where('applicant_number', $bece_code)
            ->select(
                'new_beces.fname as firstname',
                'new_beces.lname as lastname',
                'new_beces.applicant_number as studentnumber',
                'school_code as schoolnumber',
                'gender',
                'lganame as lga'
            )
            ->first();

        if ($beceStudent) {
            return response()->json([
                'status' => true,
                'message' => "Details retrieved",
                'data' => $beceStudent,
                'summary' => [
                    'total' => 1,
                    'skipped' => 0
                ],
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => "No Record Found",
            'data' => [],
            'summary' => []
        ], 500);
    }

    /**
     * @OA\Get(
     * path="/api/schools/{lga}",
     * operationId="allBeceSchool",
     * tags={"BECE"},
     * summary="This return all bece schools",
     * description="This return all bece schools",
     *      @OA\Parameter(
     *          name="lga",
     *		   required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string",
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="message", type="text", example="Data Retrieved"),
     *               @OA\Property(property="data", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="firstname", type="string", example="Idris"),
     *                               @OA\Property(property="lastname", type="string", example="Kodaolu"),
     *                               @OA\Property(property="studentnumber", type="string",  example="BECE_2022_0000201"),
     *                               @OA\Property(property="schoolnumber", type="string",  example="HKOIDW"),
     *                               @OA\Property(property="gebder", type="string",  example="male"),
     *                               @OA\Property(property="lga", type="string",  example="ogun state"),
     *                   ),
     *                 ),
     *               @OA\Property(property="summary", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="firstname", type="string", example="Idris"),
     *                               @OA\Property(property="lastname", type="string", example="Kodaolu"),
     *                               @OA\Property(property="studentnumber", type="string",  example="BECE_2022_0000201"),
     *                               @OA\Property(property="schoolnumber", type="string",  example="HKOIDW"),
     *                               @OA\Property(property="gebder", type="string",  example="male"),
     *                               @OA\Property(property="lga", type="string",  example="ogun state"),
     *                   ),
     *               ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function bece_schools(Request $request, $lga)
    {
        $beceSchool = NewBece::without(['prev_school', 'lgas'])->join('schools as s', 's.id', 'prev_sch_id')
            ->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
            ->where('state_lga_id', $lga)
            ->select('school_code as schoolNumber', 'school_name as schoolName', 'lganame as lga')
            ->groupBy('prev_sch_id')->get();

        if (count($beceSchool)) {
            return response()->json([
                'status' => true,
                'message' => "Details retrieved",
                'data' => $beceSchool,
                'summary' => [
                    'total' => count($beceSchool),
                    'skipped' => 0
                ],
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => "No Record Found",
            'data' => []
        ], 500);
    }

    /**
     * @OA\Get(
     * path="/api/school/{school_code}",
     * operationId="beceSchool",
     * tags={"BECE"},
     * summary="This return all bece school",
     * description="This return all bece school",
     *      @OA\Parameter(
     *          name="school_code",
     *		   required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="string",
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="message", type="text", example="Data Retrieved"),
     *               @OA\Property(property="data", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="firstname", type="string", example="Idris"),
     *                               @OA\Property(property="lastname", type="string", example="Kodaolu"),
     *                               @OA\Property(property="studentnumber", type="string",  example="BECE_2022_0000201"),
     *                               @OA\Property(property="schoolnumber", type="string",  example="HKOIDW"),
     *                               @OA\Property(property="gebder", type="string",  example="male"),
     *                               @OA\Property(property="lga", type="string",  example="ogun state"),
     *                   ),
     *                 ),
     *               @OA\Property(property="summary", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="firstname", type="string", example="Idris"),
     *                               @OA\Property(property="lastname", type="string", example="Kodaolu"),
     *                               @OA\Property(property="studentnumber", type="string",  example="BECE_2022_0000201"),
     *                               @OA\Property(property="schoolnumber", type="string",  example="HKOIDW"),
     *                               @OA\Property(property="gebder", type="string",  example="male"),
     *                               @OA\Property(property="lga", type="string",  example="ogun state"),
     *                   ),
     *               ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function bece_school(Request $request, $school_code)
    {
        $beceSchool = NewBece::without(['prev_school', 'lgas'])->join('schools as s', 's.id', 'prev_sch_id')
            ->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
            ->where('school_code', $school_code)
            ->select('school_code as schoolNumber', 'school_name as schoolName', 'lganame as lga')
            ->groupBy('prev_sch_id')->first();

        if ($beceSchool) {
            return response()->json([
                'status' => true,
                'message' => "Details retrieved",
                'data' => $beceSchool,
                'summary' => [
                    'total' => 1,
                    'skipped' => 0
                ],
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => "No Record Found",
            'data' => []
        ], 500);
    }

    public function getOpenedBeceAdmission(Request $request)
    {
        $sesid = getActiveSessionTerm()->session_id;
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptype_name', 'BECE')
            // ->where('session_id', $sesid)
            ->where('admissions.status', 'active')
            // ->where('admissions.apply_status', 'active')
            ->select('sessions.*', 'admissions.*')
            ->groupBy('admissions.id')
            ->first();

        return  $admission;
    }

    public function make_payment_bece(Request $request)
    {
        try {


            #create a record in the transaction table
            $batch_id = Str::random(12) . time();
            $data = [];
            foreach ($request->selectedApplicant as $key => $value) {
                $transaction_reference_id = Str::random(12) . time();
                $data[] = [
                    'transaction_reference_id' => $transaction_reference_id,
                    'user_id' => Auth::id(),
                    'amount' => $request->admission['amount'],
                    'transaction_date' => Carbon::now(),
                    'batch_id' => $batch_id,
                    'transactionable_id' => $value,
                    'transactionable_type' => NewBece::class
                ];
            }

            Transaction::insert($data);

            $data = [];
            $data['application_id'] = $request->id;
            $data['request_id'] =  $batch_id;
            $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/bece/payment/callback";
            $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
            $data['customer_phone'] = Auth::user()->phone;
            $data['customer_id'] = Auth::user()->id;
            $data['amount'] = $request->admission['amount'] * count($request->selectedApplicant);
            $data['pay_type'] = "Bece Application Fee";
            $data['customer_fname'] = Auth::user()->fname;
            $data['customer_lname'] = Auth::user()->lname;
            $data['public_key'] = config('skoolPay.keys.public');
            $data['private_key'] = config('skoolPay.keys.private');
            $data['merchant_id'] = config('skoolPay.keys.merchant_id');
            $data['school_key'] = config('bpms.keys.school_key');
            $data['school_rev_code'] = config('bpms.keys.school_rev_code');
            $data['hash_type'] = 'sha256';
            $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";

            $data['hash_string'] = "request_id={$data['request_id']}"
                . "&callback_url={$data['callback_url']}"
                . "&customer_email={$data['customer_email']}"
                . "&customer_phone={$data['customer_email']}"
                . "&customer_first_name={$data['customer_email']}"
                . "&customer_first_name={$data['customer_email']}"
                . "&public-key={$data['public_key']}";
            $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);
            return  $data;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }

        // return Inertia::render('Admission/Applicants/Pay', ['data' => $data]);
        // return view('test',['data'=> $data]);
    }

    public function get_applicant($admission_id, $school_id)
    {
        // $applicant = NewBece::where('new_beces.admission_id', $admission_id)
        //     ->join('admissions', 'admissions.id', 'new_beces.admission_id')
        //     ->leftJoin('admission_bece_results as ad', 'ad.bece_id', 'new_beces.id')
        //     ->where('prev_sch_id', $school_id)
        //     ->orderBy('lname', 'asc')
        //     ->orderBy('is_paid', 'asc')
        //     ->select('*', 'new_beces.id as id', DB::raw("IF(ad.ca IS NULL, false, true) as is_uploaded"))
        //     ->toSql();
        $applicant = NewBece::where('new_beces.admission_id', $admission_id)
            ->join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->leftJoin('bece_exam_results as ber', 'ber.bece_id', 'new_beces.id')
            ->where('prev_sch_id', $school_id)
            ->orderBy('lname', 'asc')
            ->groupBy('ber.bece_id')
            ->orderBy('is_paid', 'asc')
            ->select('*', 'new_beces.id as id', DB::raw("IF(ber.ca_computed IS NULL, false, true) as is_uploaded"))
            ->get();
        // dd($applicant);
        return $applicant;
    }

    public function get_applicant_for_admin()
    {
        $applicant = NewBece::where('new_beces.admission_id', request()->admission_id)
            ->join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->join('schools', 'prev_sch_id', 'schools.id')
            ->leftJoin('bece_exam_results as ad', 'ad.bece_id', 'new_beces.id');

        if (request()->has('filter')) {
            if (!is_null(request()->input('filter.school_type'))) {
                $applicant->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.is_paid'))) {
                $applicant->where('is_paid', request()->input('filter.is_paid'));
            }
            if (!is_null(request()->input('filter.lga'))) {
                $applicant->where('schools.state_lga_id', request()->input('filter.lga'));
            }
            if (!is_null(request()->input('filter.schools'))) {
                $applicant->where('schools.id', request()->input('filter.schools'));
            }
            if (!is_null(request()->input('filter.school_type'))) {
                $applicant->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.school_type'))) {
                $applicant->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.categories'))) {
                $applicant->where('schools.school_category', strtolower(request()->input('filter.categories')));
            }
        }


        return $applicant->orderBy('is_paid', 'asc')->orderBy('lname', 'asc')->select('*', 'new_beces.id as id', DB::raw("IF(ad.ca IS NULL, false, true) as is_uploaded"))->paginate(50);
    }

    public function get_applicant_analytics_for_admin()
    {
        $select = array("COUNT(new_beces.id) AS total,
        SUM(gender ='Male') AS total_male,
        SUM(gender ='Female') AS total_female,
        SUM(is_paid ='yes') AS total_paid,
        SUM(is_paid ='yes' AND gender='Male') AS total_paid_male,
        SUM(form_submit_status ='completed') AS total_form_submit,
        SUM(form_submit_status ='completed' AND gender='Male') AS total_form_submit_male,
        SUM(form_submit_status ='completed' AND gender='Female') AS total_form_submit_female,
        SUM(is_completed ='yes') AS total_completed,
        SUM(is_completed ='yes' AND gender='Male') AS total_completed_male,
        SUM(is_completed ='yes' AND gender='Female') AS total_completed_female");
        try {
            $analytics = NewBece::join('schools', 'prev_sch_id', 'schools.id')
                ->selectRaw(implode(',', $select));

            if (request()->has('filter')) {
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.is_paid'))) {
                    $analytics->where('is_paid', request()->input('filter.is_paid'));
                }
                if (!is_null(request()->input('filter.lga'))) {
                    $analytics->where('schools.state_lga_id', request()->input('filter.lga'));
                }
                if (!is_null(request()->input('filter.schools'))) {
                    $analytics->where('schools.id', request()->input('filter.schools'));
                }
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.categories'))) {
                    $analytics->where('schools.school_category', strtolower(request()->input('filter.categories')));
                }
            }
            return $analytics->first();
        } catch (\Throwable $th) {
            return response($th, 401);
        }
    }


    public function form(Request $request, $applicant_id)
    {
        $admission = NewBece::join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('new_beces.id', $applicant_id)->first();
        return Inertia::render('Admission/Applicants/BECE/Form', ['data' => $admission, 'application_id' => $applicant_id]);
    }

    public function fetch_bece_payment_history(Request $request, $user_id)
    {
        $history = Transaction::where([
            'transactionable_id' => $user_id,
            'transactionable_type' => NewBece::class,
            'gateway_type' => 'bpms'
        ])->get();

        return $history;
    }

    public function fetch_bece_school_payment_history(Request $request, $school_id)
    {
        $history = Transaction::join('teachers as t', 't.user_id', 'transactions.user_id')
            ->where(['t.school_id' => $school_id])
            ->select('transactions.*', DB::raw('SUM(amount) as calculated_amount'), DB::raw('COUNT(transactionable_id) as no_of_student'),)
            ->groupBy('transactions.batch_id')->get();
        // $history = Transaction::where('transactionable_id', $user_id)->get();

        return $history;
    }


    public function get_bece_form_applicant_details(Request $request)
    {
        $applicant = NewBece::join('admissions as a', 'a.id', 'new_beces.admission_id')
            ->join('apptypes as apt', 'apt.id', 'a.apptype_id')->where('new_beces.id', $request->id)
            ->select('new_beces.*', 'a.admission_name', 'apt.apptype_name')->first();

        $applicant['physical_challeng_details'] = explode(" , ", $applicant['physical_challeng_details']);

        return $applicant;
    }


    public function generateBeceCode(Request $request, $admission_id, $school_id)
    {
        DB::transaction(function () use ($admission_id, $school_id) {
            $applicant = NewBece::where('admission_id', $admission_id)
                ->join('admissions', 'admissions.id', 'new_beces.admission_id')
                ->where('prev_sch_id', $school_id)
                ->where('is_paid', 'yes')
                ->whereNull('applicant_number')
                ->orderBy('lname', 'asc')
                ->select('*', 'new_beces.id as id')
                ->get();

            foreach ($applicant as $key => $reg) {
                // generate random Number
                $adm = Admission::where('id', $admission_id)->first();
                $app_num = $adm->app_counter + 1;

                NewBece::where('id', $reg->id)->update([
                    'applicant_number' => 'BECE_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT),
                    'form_submit_status' => 'completed'
                ]);

                $adm->app_counter = $app_num;
                $adm->save();
            }
        });

        return true;
    }

    public function printform()
    {
        return Inertia::render('Admission/Applicants/BECE/PrintForm', ['application_id' => request()['id']]);
    }

    public function callback(Request $request)
    {
        $payment = $this->verifyPayment($request->request_id);

        // dd($payment['raw_response']['data']['amount_paid']);

        // $raw = json_decode($payment['raw_response'], true);
        if (isset($payment['raw_response']['data']['amount_paid']) && $payment['raw_response']['data']['amount_paid'] > 0) {



            DB::table('transactions')
                ->join('bece', 'transactions.transactionable_id', 'new_beces.id')
                ->where('transactions.batch_id', $request->request_id)
                ->where('transactions.gateway_type', 'bpms')
                ->update([
                    'transactions.status' => $payment['status'],
                    'transactions.raw_response' => $payment,
                    'new_beces.is_paid' => 'yes'
                ]);
        } else {
            if (!is_null($request->request_id)) {
                $record = Transaction::where(['batch_id' => $request->request_id, 'gateway_type' => 'bpms'])->update([
                    'status' => "DECLINED",
                    'raw_response' => $payment
                ]);
            }
        }


        $record = Transaction::where(['batch_id' => $request->request_id])->get();
        return $record;
    }

    private function verifyPayment($data)
    {
        $post_data = [
            'public_key' => config('bpms.keys.public'),
            'school_code' => config('bpms.keys.school_key'),
            'request_id' => $data,
        ];
        $response = Http::withBody(json_encode($post_data), 'application/json')
            ->post(config('bpms.url.edutams_bpms') . '/checkout/re-query');
        return $response->json();
    }


    public function bece_lga_applicants(Request $request)
    {
        $lgas = StateLga::where('state_id', 27)->first();
        $final_array = [];

        $applicant_without_exam = [];
        $subjects = Subject::all();
        $applicants = DB::table('applicants as app')
            ->where(['app.admission_id' => 2, 'app.prev_sch_lga_id' => $lgas->id]);

        $test = DB::table('results as res')->join('bece as b', 'b.id', 'res.bece_id')
            ->where('res.ca', '!=', null)->where('b.prev_sch_lga_id', $lgas->id)->pluck('res.applicant_id')->toArray();

        $b = [];
        $count = 0;
        $i = 0;

        $i = 0;
        foreach ($test as $element) {
            if ($count <= 500) {
                $b[$i][] = $element;
            } else {
                $b[$i][] = $element;
                $i++;
                $count = 0;
            }
            $count++;
        }

        $ca_upload = $applicants->Where(function ($query) use ($b) {
            foreach ($b as $key => $value) {
                $query->orWhereIn('id', $value);
            }
        })->count();

        $applicant_without_exam = [];
        $applicant_with_exam = [];

        $result = DB::table('results as res')->join('bece as b', 'b.id', 'res.applicant_id')
            ->where('res.ca', '!=', null)->where('b.prev_sch_lga_id', $lgas->id)->get();

        $status = [];
        foreach ($result as $res) {
            $exam = json_decode($res->ca, true);
            foreach ($subjects as $key => $subj) {
                if (!isset($exam[$key]['result']['exam'])) {
                    if (!in_array($res->applicant_id, $applicant_without_exam)) {
                        array_push($applicant_without_exam, $res->applicant_id);
                    }
                } else {
                    if (!in_array($res->applicant_id, $applicant_with_exam)) {
                        array_push($applicant_with_exam, $res->applicant_id);
                    }
                }
            }
        }

        $c = [];
        $count = 0;
        $i = 0;

        $i = 0;
        foreach ($applicant_without_exam as $element) {
            if ($count <= 500) {
                $c[$i][] = $element;
            } else {
                $c[$i][] = $element;
                $i++;
                $count = 0;
            }
            $count++;
        }

        $applicant_count = $applicants = DB::table('applicants as app')
            ->where(['app.admission_id' => 2, 'app.prev_sch_lga_id' => $lgas->id])->count();

        $list_of_applicants_without_exam_score = DB::table('applicants')->where(function ($query) use ($c) {
            foreach ($c as $key => $value) {
                $query->orWhereIn('id', $value);
            }
        })->get();
        array_push($final_array, [
            'lgaName' => $lgas->lganame,
            'lgaId' => $lgas->id,
            'totalApplicants' => $applicant_count,
            'totalCAUpload' => $ca_upload,
            'applicantWithoutExam' => $list_of_applicants_without_exam_score,
            'totalExamUploaded' => count($applicant_with_exam)
        ]);

        return $final_array;
    }

    public function bece_lga_exam_result_download(Request $request)
    {
        $applicantsData = $request->applicantData;
        $no_of_applicants =  count($applicantsData);
        $row_number = ($no_of_applicants + 7) - 1;
        $subjects = Subject::all();
        $subject_count = count($subjects);
        $no_of_count = $subject_count - 1;
        $lga_name = $request->lgaName;
        $lga_id = $request->lgaId;

        $alphabet = array('D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z');

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OgunMoest2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator('OGUNMOEST BECE Exam Scores Upload')
            ->setLastModifiedBy("Administrator")
            ->setTitle("Exam Scores upload for OGUNMOEST Basic Examination")
            ->setSubject("exam_scores")
            ->setManager("8ukkjkii")
            ->setDescription("Generated exam scores template for OGUNMOEST BECE exam scores upload")
            ->setKeywords("office 2007 openxml Result ")
            ->setCategory("Uploadable Result format ");

        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:M6', 'James');     //  protect cell A1 to M8 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell D6 to the max number of subjects multiplied by number of CAs columns editable
        $sheet->getColumnDimension('Y')->setVisible(false);    // Hide column Y (this holds the values of LGA ID)
        $sheet->getColumnDimension('Z')->setVisible(false);    // Hide column Z (this holds value of applicant ID)

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);     // set cells A1 to D(max subject count) to be bold by picking formatting from the style array

        $sheet->getStyle('A1:M1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to M1
        $sheet->getStyle('A1:M1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to M1
        $sheet->getStyle('A1:M1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to M1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to D4

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
        $sheet->getRowDimension('2')->setRowHeight(25);                                 //  set row height for row 2
        $sheet->getRowDimension('3')->setRowHeight(25);                                 //  set row height for row 3
        $sheet->getRowDimension('4')->setRowHeight(25);                                 //  set row height for row 4

        $sheet->mergeCells('A1:M1');                                                    //  merge cells A1 to I1
        $sheet->setCellValue('A1', 'Kindly upload the same sample of the excel sheet you download.');           //  set non editable data to merged cells starting from cell A1
        $sheet->mergeCells('A2:M2');
        $sheet->getStyle('A2:M2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);                                                    //  merge cells A2 to I2
        $sheet->setCellValue('A2', 'Ogun State Ministry of Education Science and Technology');              //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:M3');                                                    //  merge cells A3 to I3
        $sheet->getStyle('A3:M3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('A3', 'Exam Result Upload for Basic Education Certification Examination');              //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:M4');
        $sheet->getStyle('A4:M4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('A4', 'L.G.A: ' . $lga_name);
        $sheet->mergeCells('A5:M5');

        $sheet->setCellValue('Y4', $lga_id);

        $sheet->setCellValue('A6', '#');                      //  set cell A6 to non editable header (Serial Number)
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->setCellValue('B6', 'Form Number');            //  set cell B6 to non editable header (Form Number)
        $sheet->getColumnDimension('B')->setWidth(20);       //  set column width for column B
        $sheet->setCellValue('C6', 'Fullname');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('C')->setWidth(37);       //  set column width for column C

        // auto generate serial numbers and fill into column A, starting from cell A7
        $number = 0;
        for ($cell = 7; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
            $sheet->getStyle('A' . $cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        }

        //  auto fill applicants Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_applicants - 1); $cell++) {
            $sheet->setCellValue('B' . ($cell + 7), $applicantsData[$cell]['form_number']);     //  auto fill applicant Form Number starting from column B
            $sheet->setCellValue('C' . ($cell + 7), $applicantsData[$cell]['lname'] . " " . $applicantsData[$cell]['fname'] . " " . $applicantsData[$cell]['mname']);               //  auto fill applicant fullname starting from column C
            $sheet->setCellValue('z' . ($cell + 7), $applicantsData[$cell]['id']);          //  auto fill student uuid starting from column z
        }

        //  fill subject names/codes to appropriate column
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->getStyle($alphabet[$cell] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell] . '6', $subjects[$cell]['subject_code']);             //  Autofill subject names into appropriate columns starting from D
            for ($i = 0; $i <= ($no_of_applicants - 1); $i++) {
                $sheet->getStyle($alphabet[$cell] . ($i + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
        }

        //  Add data validation to avoid letters
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($cellz = 7; $cellz <= $row_number; $cellz++) {
                $validation = $sheet->getCell($alphabet[$cell] . $cellz)->getDataValidation();
                $validation->setType(DataValidation::TYPE_DECIMAL);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Input error');
                $validation->setError('Number is not allowed!');
                $validation->setPromptTitle('Allowed input');
                $validation->setPrompt('Only numbers between 0 and 70 are allowed.');
                $validation->setFormula1(0);
                $validation->setFormula2(70);
            }
        }

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function bece_lga_exam_result_upload(Request $request)
    {
        $applicantsData = $request->applicantData;
        $no_of_applicants =  count($applicantsData);
        $row_number = ($no_of_applicants + 7) - 1;
        $subjects = Subject::all();
        $subject_count = count($subjects);
        $no_of_count = $subject_count - 1;
        $lga_name = $request->lgaName;
        $lgaId = $request->lgaId;

        $result_array = [];

        //  array to convert each Subject to appropriate excel header columns starting from D
        $columnNumber = array(
            4,
            5,
            6,
            7,
            8,
            9,
            10,
            11,
            12,
            13,
            14,
            15,
            16,
            17,
            18,
            19,
            20,
            21,
            22,
            23,
            24,
            25,
            26,
            27,
            28,
            29,
            30,
            31,
            32,
            33,
            34,
            35,
            36,
            37,
            38,
            39,
            40,
            41,
            42,
            43,
            44,
            45,
            46,
            47,
            48,
            49,
            50
        );

        //  get the file type from the base64 encoded format and store in a variable
        $pos  = strpos($request->input('fileData'), ';');
        $type = explode(':', substr($request->input('fileData'), 0, $pos))[1];

        $typeExt = explode('/', $type)[1];
        $typeExt = explode('/', $type)[1];          //  get the file extension and store in variable


        //  create array of supported file types
        $allowedTypes = ['vnd.openxmlformats-officedocument.spreadsheetml.sheet'];

        //  check if the uploaded filr extension corresponds to any. If No, return an error
        if (!in_array($typeExt, $allowedTypes)) {
            array_push($response, ['wrongFile' => 'file type not supported']);
        }

        //  get the uploaded file from the base64 encoded format and store in variable
        if (strpos($request->input('fileData'), ',') !== false) {
            $data = explode(',', $request->input('fileData'))[1];
        }

        $data = base64_decode($data);                                  //   decode base64 encoded file and store in variable
        $path = storage_path('app/public/application/basic_exam/admin/files/');      //   define the file storage path to store the file
        $filename = time() . '.xls';                                     //   define a default file name

        //  check if file storage path already exists. If No, create a new one
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        //  save file in file storage path
        file_put_contents($path . $filename, $data);

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

        //  read and decode uploaded file
        $spreadsheet = IOFactory::load('./storage/application/basic_exam/admin/files/' . $filename);

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;
        $lga_id = $sheet->getCell('Y4')->getValue();

        if ($lga_id == $lgaId) {
            for ($row = 7; $row <= $highestRow; $row++) {
                $applicant_id = $sheet->getCellByColumnAndRow(26, $row)->getValue();   //  get applicant is from hidden column z;
                $status = [];
                $result = Result::firstOrNew([
                    'applicant_id' => $applicant_id,
                    'admission_id' => 2
                ]);
                $array = json_decode($result->ca, true);
                foreach ($subjects as $key => $value) {
                    $score = $sheet->getCellByColumnAndRow($columnNumber[$key], $row)->getValue();
                    if ($score === null) {
                        array_push($status, 'empty');
                    } else {
                        array_push($status, 'filled');
                    }
                    if ($value->id == $array[$key]['subject_id']) {
                        $array[$key]['result']['exam'] = $score;
                    }
                }
                if (in_array('filled', $status, true)) {
                    $result->ca = json_encode($array);
                    $result->save();
                }
            }
            // Storage::delete('app/public/application/basic_exam/admin/files/' . $filename);
            unlink(storage_path('app/public/application/basic_exam/admin/files/' . $filename));
            return response()->json(['response' => 'success'], 280);
        } else {
            $file_error = ['error' => 'This is not the same Excel file that was downloaded for ' . $lga_name . ' L.G.A. Try downloading the correct file for upload'];
            // Storage::delete('app/public/application/basic_exam/admin/files/' . $filename);
            unlink(storage_path('app/public/application/basic_exam/admin/files/' . $filename));

            return response()->json($file_error, 250);
        }
    }

    public function ca_score_index()
    {
        return Inertia::render('Result/CaScores');
    }

    public function fetch_ca_score(Request $request)
    {
        $lgas = StateLga::where(['state_id' => 27, 'id' => $request->input('filters.lgaId')])->first();
        $schools = School::where('state_lga_id', $request->input('filters.lgaId'))->whereIn('school_admission_category_id', [2, 3]);
        $final_array = [];

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.schoolId'))) {
                $schools->where('id', $request->input('filters.schoolId'));
            }
        }


        foreach ($schools->get() as $key => $sch) {
            $applicants = DB::table('applicants')->where(['admission_id' => 2, 'prev_sch_id' => $sch->id]);
            $applicant_with_ca = DB::table('applicants as app')->join('results as res', 'app.id', 'res.applicant_id')
                ->where([['app.admission_id', 2], ['app.prev_sch_id', $sch->id], ['res.ca', '!=', null]])->count();
            array_push($final_array, [
                'schoolName' => $sch->school_name,
                'lgaName' => $lgas->lganame,
                'schoolId' => $sch->id,
                'totalApplicants' => $applicants->count(),
                'totalCAUpload' => $applicant_with_ca
            ]);
        }

        return $final_array;
    }

    public function bece_school_ca_result_download(Request $request)
    {
        $school_name = $request->schoolName;
        $session = $request->session;
        //$applicant = $request->applicantData;                            //  get applicants from input data sent from the Vue end and hold in variable
        $applicant = DB::table('applicants')->join('schools', 'schools.id', 'applicants.prev_sch_id')
            ->leftJoin('results', 'applicants.id', '=', 'results.applicant_id')
            ->select('applicants.*', 'results.ca')
            ->where('applicants.prev_sch_id', $request->schoolId)
            ->whereNotNull('results.ca');

        $no_of_applicants =  $applicant->count();                          //  get the count/ number of applicants
        $row_number = ($no_of_applicants + 7) - 1;                       //  calculate the max row number for the selected class to be uploaded
        $subjects = Subject::all();
        $subject_count = count($subjects);                               //  Get the total number of subjects
        $no_of_count = ($subject_count * 3) - 1;                               //  multiply total no of subjects by available CAs (i.e 3) to get editable columns

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'D',
            'E',
            'F',
            'G',
            'H',
            'I',
            'J',
            'K',
            'L',
            'M',
            'N',
            'O',
            'P',
            'Q',
            'R',
            'S',
            'T',
            'U',
            'V',
            'W',
            'X',
            'Y',
            'Z',
            'AA',
            'AB',
            'AC',
            'AD',
            'AE',
            'AF',
            'AG',
            'AH',
            'AI',
            'AJ',
            'AK',
            'AL',
            'AM',
            'AN',
            'AO',
            'AP',
            'AQ',
            'AR',
            'AS',
            'AT',
            'AU',
            'AV',
            'AW',
            'AX',
            'AY',
            'AZ',
            'BA',
            'BB',
            'BC',
            'BD',
            'BE',
            'BF'
        );

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $CAs = array(
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
        );

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OgunMoest2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator('OGUNMOEST BECE Result Upload')
            ->setLastModifiedBy("Administrator")
            ->setTitle("CA score download OGUNMOEST Basic Examination")
            ->setSubject("result")
            ->setManager("8ukkjkii")
            ->setDescription("Generated result template for OGUNMOEST BECE Result upload")
            ->setKeywords("office 2007 openxml Result ")
            ->setCategory("Uploadable Result format ");

        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:CC6', 'James');     //  protect cell A1 to D6 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THICK,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];

        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);     // set cells A1 to D(max subject count) to be bold by picking formatting from the style array
        $sheet->getStyle('A5:C5')->applyFromArray($outlineArray);
        $sheet->getStyle('A6')->applyFromArray($outlineArray);
        $sheet->getStyle('B6')->applyFromArray($outlineArray);
        $sheet->getStyle('C6')->applyFromArray($outlineArray);

        $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to D4

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
        $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
        $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3

        $sheet->mergeCells('A1:z1');                                                    //  merge cells A1 to I1
        $sheet->getStyle('A1:z1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('A1', $session . ' Downloaded CA Scores for. ' . $school_name);           //  set non editable data to merged cells starting from cell A1
        $sheet->mergeCells('A2:z2');
        $sheet->getStyle('A2:z2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);                                                    //  merge cells A2 to I2
        $sheet->setCellValue('A2', 'Ogun State Ministry of Education Science and Technology');              //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:z3');                                                    //  merge cells A3 to I3
        $sheet->getStyle('A3:z3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('A3', 'Result Upload for Basic Education Certification Examination');              //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:z4');

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '5:' . $alphabet[($cell_count + 2)] . '5');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '5:' . $alphabet[($cell_count + 2)] . '5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '5', $subjects[$cell]['subject_code']);             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '5:' . $alphabet[($cell_count + 2)] . '5')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 2)] . '6')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            for ($i = 0; $i <= ($no_of_applicants - 1); $i++) {
                $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->applyFromArray($outlineArray);
                $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
            $cell_count += 3;
        }

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 7; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        $applicant = $applicant->get()->toArray();

        //  auto fill applicants Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_applicants - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 7))->applyFromArray($outlineArray);
            $sheet->setCellValue('B' . ($cell + 7), $applicant[$cell]->applicant_number);     //  auto fill applicant Form Number starting from column B
            $sheet->getStyle('B' . ($cell + 7))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 7), $applicant[$cell]->lname . " " . $applicant[$cell]->fname . " " . $applicant[$cell]->mname);               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 7))->applyFromArray($outlineArray);
            $sheet->setCellValue('FF' . ($cell + 7), $applicant[$cell]->id);          //  auto fill student uuid starting from column M
            $ca = json_decode($applicant[$cell]->ca, true);
            $cell_count = 0;
            for ($cell2 = 0; $cell2 <= ($subject_count - 1); $cell2++) {
                for ($i = $cell_count; $i < ($cell_count + 3); $i++) {
                    $sheet->setCellValue($alphabet[$i] . ($cell + 7), $ca[$cell2]['result']['CA' . $CAs[$i]]);
                }
                $cell_count += 3;
            }
        }

        //  fill CAs to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + 3); $i++) {
                $sheet->setCellValue($alphabet[$i] . '6', 'CA' . $CAs[$i]);
            }
            $cell_count += 3;
        }

        $sheet->setCellValue('A6', '#');                      //  set cell A6 to non editable header (Serial Number)
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->setCellValue('B6', 'Student Number');            //  set cell B6 to non editable header (Form Number)
        $sheet->getColumnDimension('B')->setWidth(20);       //  set column width for column B
        $sheet->setCellValue('C6', 'Fullname');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('C')->setWidth(37);       //  set column width for column C

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function show_bece_results()
    {
        return Inertia::render('BECE/BeceResults/Index');
    }

    public function downloadCsv(Request $request)
    {
        $school_name = School::where('id', $request->data['id'])->first();

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(false);
        $security->setLockStructure(false);
        $security->setWorkbookPassword("!" . $school_name->school_name . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($school_name->school_name . 'Student Upload')
            ->setLastModifiedBy($school_name->school_name . " Admin")
            ->setTitle("OGSERA BECE Student Record Upload Template " . $school_name->school_name)
            ->setSubject("student")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Registered student for " . $school_name->school_name)
            ->setKeywords("office 2007 openxml $school_name->school_name Student List ")
            ->setCategory("Uploadable Student format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        // $sheet->protectCells('A1:f4', 'Idrizzy');
        // $sheet->getProtection()->setSheet(true);

        $sheet->getStyle('B5:G204')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell B5 to F107 (100) editable
        $sheet->getColumnDimension('P')->setVisible(false);
        $sheet->getColumnDimension('Q')->setVisible(false);
        for ($cell = 5; $cell <= 204; $cell++) {
            $validation = $sheet->getCell('E' . $cell)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Sex Input error');
            $validation->setError('Value is not in list.');
            $validation->setPromptTitle('Pick from list');
            $validation->setPrompt('Please pick a value from the drop-down list.');
            $validation->setFormula1('"male,female"');
            // $class_d = $sheet->getCell('F'.$cell)->getDataValidation();
            // $class_d->setType(DataValidation::TYPE_LIST );
            // $class_d->setErrorStyle(DataValidation::STYLE_STOP );
            // $class_d->setAllowBlank(false);
            // $class_d->setShowInputMessage(true);
            // $class_d->setShowErrorMessage(true);
            // $class_d->setShowDropDown(true);
            // $class_d->setErrorTitle('Class Input error');
            // $class_d->setError('Value is not in list.');
            // $class_d->setPromptTitle('Pick from list');
            // $class_d->setPrompt('Please pick a value from the drop-down list.');
            // $class_d->setFormula1('"'.join(",",array_column($class_details->toArray(), 'class_desc_name')).'"');
            $spreadsheet->getActiveSheet()->getStyle('F' . $cell)->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_DATE_YYYYMMDDSLASH);
        }

        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:G4')->applyFromArray($styleArray);     // set cells A2 to F7 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:G1');

        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'This excel sheet can only accomodate 200 students at a time. Download another worksheet to add more students. Ensure to fill the Date of Birth in the right format');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to F2
        $sheet->setCellValue('A2', 'Student Registration Template for ' . $school_name->school_name);   //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');
        $sheet->setCellValue('A3', 'Please Upload All JSS3 Student(s)');
        $sheet->setCellValue('A4', '#');                                            //  set cell A4 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A8
        $number = 0;
        for ($cell = 5; $cell <= 204; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
            // $sheet->mergeCells('G'.$cell . ':H'.$cell);
        }




        $sheet->setCellValue('B4', 'Surname');
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->setCellValue('C4', 'First Name');
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->setCellValue('D4', 'Middle Name');
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->setCellValue('E4', 'Sex');
        $sheet->getColumnDimension('E')->setWidth(8);
        // $sheet->setCellValue('F4', 'Class description');
        $sheet->getColumnDimension('F')->setWidth(17);
        $sheet->setCellValue('F4', 'D.O.B  (YYYY-MM-DD)');
        $sheet->getColumnDimension('G')->setWidth(14);
        $sheet->setCellValue('P1', $school_name);
        $sheet->setCellValue('P2', 'student');
        $sheet->setCellValue('Q3', $request->input("data.school_id"));
        $sheet->setCellValue('Q4', $request->input("data.class_programme.class_programme_id"));
        $sheet->setCellValue('Q5', $request->input("data.class_programme.programme_id"));


        $writer = new Xlsx($spreadsheet);

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function download_bece_result_template(Request $request)
    {
        //$applicant = $request->applicantData;
        // dd($request->admId, $request->school_id);
        //  get applicants from input data sent from the Vue end and hold in variable
        // dd($request->admId);

        $admission_id = $request->admId;
        $applicant = DB::select("
            SELECT b.*, ber.bece_id, ber.ca_computed, COUNT(IF(ber.ca_computed IS NULL, 1, 0)) as unUploaded
            FROM bece_exam_results ber
            JOIN bece b ON b.id = ber.bece_id AND b.admission_id = ber.admission_id
            WHERE b.admission_id = $admission_id
            AND ber.ca_computed IS NULL
            AND b.prev_sch_id = $request->school_id
            AND b.form_submit_status = 'completed'
            AND b.applicant_number IS NOT NULL
            AND b.is_paid = 'yes'
            GROUP BY bece_id HAVING unUploaded >= 4  ORDER BY b.lname ASC;
        ");





        // $admission_id = $request->admId;
        // $applicant = DB::select("
        // SELECT b.*, ber.bece_id, ber.ca_computed, COUNT(IF(ber.ca_computed = 0, 1, 0)) as unUploaded
        // FROM bece_exam_results ber
        // JOIN bece b ON b.id = ber.bece_id AND b.admission_id = ber.admission_id
        // WHERE b.admission_id = $admission_id AND b.is_paid = 'yes' AND b.applicant_number IS NOT NULL
        // AND b.prev_sch_id = $request->school_id AND ber.ca_computed = NULL AND b.form_submit_status = 'completed'
        // GROUP BY bece_id HAVING unUploaded >= 12 ORDER BY b.lname ASC
        // ");
        // dd($applicant);

        // $applicant = DB::table('bece')
        // ->leftJoin('bece_exam_results as results', function ($join) use ($admission_id) {
        //     $join->on('new_beces.id', '=', 'results.bece_id');
        //     $join->on('new_beces.admission_id', '=', 'results.admission_id');
        // })->select('new_beces.*', 'results.CA1','results.CA2','results.CA3','results.subject_id')
        // ->where('new_beces.admission_id', '=', $admission_id)
        // ->where('new_beces.is_paid', '=', 'yes')
        // ->whereNotNull('new_beces.applicant_number')
        // ->where('new_beces.prev_sch_id', '=', $request->school_id)
        // ->where('results.ca_computed','=',0)
        // ->where('new_beces.form_submit_status','=','completed')
        // // ->groupBy('results.bece_id')
        // ->orderBy('new_beces.lname', 'asc')->get();
        // dd($applicant);

        $no_of_applicants =  count($applicant);
        // dd($no_of_applicants);
        $row_number = ($no_of_applicants + 7) - 1;                       //  calculate the max row number for the selected class to be uploaded
        $subjects = Subject::where('division_id', 4)->get();
        $subject_count = count($subjects);                               //  Get the total number of subjects
        $no_of_count = ($subject_count * 3) - 1;                               //  multiply total no of subjects by available CAs (i.e 3) to get editable columns

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'D',
            'E',
            'F',
            'G',
            'H',
            'I',
            'J',
            'K',
            'L',
            'M',
            'N',
            'O',
            'P',
            'Q',
            'R',
            'S',
            'T',
            'U',
            'V',
            'W',
            'X',
            'Y',
            'Z',
            'AA',
            'AB',
            'AC',
            'AD',
            'AE',
            'AF',
            'AG',
            'AH',
            'AI',
            'AJ',
            'AK',
            'AL',
            'AM',
            'AN',
            'AO',
            'AP',
            'AQ',
            'AR',
            'AS',
            'AT',
            'AU',
            'AV',
            'AW',
            'AX',
            'AY',
            'AZ',
            'BA',
            'BB',
            'BC',
            'BD',
            'BE',
            'BF'
        );

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $CAs = array(
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
        );

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OgunMoest2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator('OGUNMOEST BECE Result Upload')
            ->setLastModifiedBy("Administrator")
            ->setTitle("Result upload for OGUNMOEST Basic Examination")
            ->setSubject("result")
            ->setManager("8ukkjkii")
            ->setDescription("Generated result template for OGUNMOEST BECE Result upload")
            ->setKeywords("office 2007 openxml Result ")
            ->setCategory("Uploadable Result format ");

        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:CC6', 'James');     //  protect cell A1 to D6 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell D6 to the max number of subjects multiplied by number of CAs columns editable
        $sheet->getColumnDimension('EE')->setVisible(false);    // Hide column EE (this holds the values of exam type Id (BECE))
        $sheet->getColumnDimension('FF')->setVisible(false);    // Hide column FF (this holds the values of applicant ID)

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THICK,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];

        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);     // set cells A1 to D(max subject count) to be bold by picking formatting from the style array
        $sheet->getStyle('A5:C5')->applyFromArray($outlineArray);
        $sheet->getStyle('A6')->applyFromArray($outlineArray);
        $sheet->getStyle('B6')->applyFromArray($outlineArray);
        $sheet->getStyle('C6')->applyFromArray($outlineArray);

        $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to D4

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
        $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
        $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3

        $sheet->mergeCells('A1:z1');                                                    //  merge cells A1 to I1
        $sheet->setCellValue('A1', 'Kindly upload the same sample of the excel sheet you download.');           //  set non editable data to merged cells starting from cell A1
        $sheet->mergeCells('A2:z2');
        $sheet->getStyle('A2:z2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);                                                    //  merge cells A2 to I2
        $sheet->setCellValue('A2', 'Ogun State Ministry of Education Science and Technology');              //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:z3');                                                    //  merge cells A3 to I3
        $sheet->getStyle('A3:z3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('A3', 'Result Upload for Basic Education Certification Examination');              //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:z4');

        $sheet->setCellValue('EE1', 'bece');

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '5:' . $alphabet[($cell_count + 2)] . '5');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '5:' . $alphabet[($cell_count + 2)] . '5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '5', $subjects[$cell]['subject_code']);             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '5:' . $alphabet[($cell_count + 2)] . '5')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 2)] . '6')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            for ($i = 0; $i <= ($no_of_applicants - 1); $i++) {
                $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->applyFromArray($outlineArray);
                $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
            $cell_count += 3;
        }

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 7; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        // $applicant = $applicant->get()->toArray();
        // dd($applicant);

        //  auto fill applicants Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_applicants - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 7))->applyFromArray($outlineArray);
            $sheet->setCellValue('B' . ($cell + 7), $applicant[$cell]->applicant_number);     //  auto fill applicant Form Number starting from column B
            $sheet->getStyle('B' . ($cell + 7))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 7), $applicant[$cell]->lname . " " . $applicant[$cell]->fname . " " . $applicant[$cell]->mname);               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 7))->applyFromArray($outlineArray);
            $sheet->setCellValue('FF' . ($cell + 7), $applicant[$cell]->id);          //  auto fill student uuid starting from column M
        }

        //  fill CAs to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + 3); $i++) {
                $sheet->setCellValue($alphabet[$i] . '6', 'CA' . $CAs[$i]);
            }
            $cell_count += 3;
        }
        $sheet->setCellValue('A6', '#');                      //  set cell A6 to non editable header (Serial Number)
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->setCellValue('B6', 'Form Number');            //  set cell B6 to non editable header (Form Number)
        $sheet->getColumnDimension('B')->setWidth(20);       //  set column width for column B
        $sheet->setCellValue('C6', 'Fullname');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('C')->setWidth(37);       //  set column width for column C
        $c = 0;
        for ($cell = 0; $cell <= (($subject_count * 3) - 1); $cell++) {
            for ($cellz = 7; $cellz <= $row_number; $cellz++) {
                $validation = $sheet->getCell($alphabet[$cell] . $cellz)->getDataValidation();
                $validation->setType(DataValidation::TYPE_DECIMAL);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Input error');
                $validation->setError('Number is not allowed!');
                $validation->setPromptTitle('Allowed input');
                $validation->setFormula1(0);
                if ($cell % 3 == 0) {
                    $validation->setPrompt('Only numbers between 0 and 5 are allowed.');
                    $validation->setFormula2(5);
                } else {
                    $validation->setPrompt('Only numbers between 0 and 12.5 are allowed.');
                    $validation->setFormula2(12.5);
                }
            }
        }


        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function upload_multiple_student(Request $request)
    {
        $ses_term = getActiveSessionTerm();
        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $schName = $sheet->getCell('P1')->getValue();
        $name = $sheet->getCell('P2')->getValue();
        $school_id = $request->school_id;
        // $class_programme_id = $sheet->getCell('Q4')->getValue();
        // $programme_id = $sheet->getCell('Q5')->getValue();
        $junior_subjects = Subject::where('division_id', 4)->get()->toArray();
        // dd($junior_subjects);
        if (!is_null($schName)  && $name == 'student' && !is_null($school_id)) {
            $response = [];
            $status_code = 0;
            for ($row = 5; $row <= $highestRow; $row++) {
                $lname = (string) $sheet->getCellByColumnAndRow(2, $row)->getValue();
                $fname = (string) $sheet->getCellByColumnAndRow(3, $row)->getValue();
                $mname = (string) $sheet->getCellByColumnAndRow(4, $row)->getValue();
                $sex = "";
                if (strtolower(substr((string) $sheet->getCellByColumnAndRow(5, $row)->getValue(), 0, 1)) == 'f') {
                    $sex = 'female';
                }

                if (strtolower(substr((string) $sheet->getCellByColumnAndRow(5, $row)->getValue(), 0, 1)) == 'm') {
                    $sex = 'male';
                }
                $dob = (string) $sheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
                $dob  = str_replace('/', '-', $dob);
                $class_id = '';
                if ($fname != null && $lname != null && $sex != null && in_array($sex, ['male', 'female']) && $dob != null && $dob != '0000-00-00') {
                    $fulldetails = 'Bece Student ' . $lname . ' ' . $fname . ' ' . $sex . ' ' . $dob . ' already exist ';
                    $checkForDuplicate = NewBece::where([
                        'lname' => $lname,
                        'fname' => $fname,
                        'gender' => $sex,
                        'dob' => $dob
                    ])->count();

                    if ($checkForDuplicate > 0) {
                        array_push($response, ['error' => $fulldetails]);
                        $status_code = 202;
                    } else {
                        //beging Transaction
                        $student = DB::transaction(function () use ($fname, $lname, $mname, $dob, $sex, $school_id, $class_id, $ses_term, &$status_code, $response, $junior_subjects) {
                            $user = new NewBece;
                            $user->fname = $fname;
                            $user->mname = $mname;
                            $user->lname = $lname;
                            $user->dob = $dob;
                            $user->gender = $sex;
                            $user->admission_id = request()->admission_id;
                            $user->prev_sch_id = $school_id;
                            $user->image = 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848';
                            $user->save();
                            // $user = NewBece::create([
                            // 'fname' => $fname,
                            // 'lname' => $lname,
                            // 'mname' => $mname,
                            // 'dob' => $dob,
                            // 'gender' => $sex,
                            // 'admission_id' => request()->admission_id,
                            // 'prev_sch_id' => $school_id,
                            // 'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
                            // ]);
                            $student_id = $user->id;
                            foreach ($junior_subjects as $key => $value) {
                                $insert_into_bece_exam_result = NewBeceExamResult::create([
                                    'bece_id' => $student_id,
                                    'admission_id' => request()->admission_id,
                                    'subject_id' => $value["id"]
                                ]);
                            }

                            array_push($response, ['student' => $user]);
                            $status_code = 203;
                        });
                    }
                }
            }
            return response()->json($response, $status_code);
        } else {
            return response([
                'error' => 'Wrong file uploaded for student, please check  the data and try again'
            ], 205);
        }
    }

    public function upload_old_multiple_student(Request $request)
    {
        $ses_term = getActiveSessionTerm();
        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $schName = $sheet->getCell('P1')->getValue();
        $name = $sheet->getCell('P2')->getValue();
        $school_id = $request->school_id;
        // $class_programme_id = $sheet->getCell('Q4')->getValue();
        // $programme_id = $sheet->getCell('Q5')->getValue();
        $junior_subjects = Subject::where('division_id', 4)->get()->toArray();
        // dd($junior_subjects);
        if (!is_null($schName)  && $name == 'student' && !is_null($school_id)) {
            $response = [];
            $status_code = 0;
            for ($row = 5; $row <= $highestRow; $row++) {
                $lname = (string) $sheet->getCellByColumnAndRow(2, $row)->getValue();
                $fname = (string) $sheet->getCellByColumnAndRow(3, $row)->getValue();
                $mname = (string) $sheet->getCellByColumnAndRow(4, $row)->getValue();
                $sex = "";
                if (strtolower(substr((string) $sheet->getCellByColumnAndRow(5, $row)->getValue(), 0, 1)) == 'f') {
                    $sex = 'female';
                }

                if (strtolower(substr((string) $sheet->getCellByColumnAndRow(5, $row)->getValue(), 0, 1)) == 'm') {
                    $sex = 'male';
                }
                $dob = (string) $sheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
                $dob  = str_replace('/', '-', $dob);
                $class_id = '';
                if ($fname != null && $lname != null && $sex != null && in_array($sex, ['male', 'female']) && $dob != null && $dob != '0000-00-00') {
                    $fulldetails = 'Bece Student ' . $lname . ' ' . $fname . ' ' . $sex . ' ' . $dob . ' already exist ';
                    $checkForDuplicate = NewBece::where([
                        'lname' => $lname,
                        'fname' => $fname,
                        'gender' => $sex,
                        'dob' => $dob
                    ])->count();

                    if ($checkForDuplicate > 0) {
                        array_push($response, ['error' => $fulldetails]);
                        $status_code = 202;
                    } else {
                        //beging Transaction
                        $student = DB::transaction(function () use ($fname, $lname, $mname, $dob, $sex, $school_id, $class_id, $ses_term, &$status_code, $response, $junior_subjects) {
                            $user = new Bece;
                            $user->fname = $fname;
                            $user->mname = $mname;
                            $user->lname = $lname;
                            $user->dob = $dob;
                            $user->gender = $sex;
                            $user->admission_id = request()->admission_id;
                            $user->prev_sch_id = $school_id;
                            $user->image = 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848';
                            $user->save();
                            // $user = NewBece::create([
                            // 'fname' => $fname,
                            // 'lname' => $lname,
                            // 'mname' => $mname,
                            // 'dob' => $dob,
                            // 'gender' => $sex,
                            // 'admission_id' => request()->admission_id,
                            // 'prev_sch_id' => $school_id,
                            // 'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
                            // ]);
                            $student_id = $user->id;
                            foreach ($junior_subjects as $key => $value) {
                                $insert_into_bece_exam_result = BeceExamResult::create([
                                    'bece_id' => $student_id,
                                    'admission_id' => request()->admission_id,
                                    'subject_id' => $value["id"]
                                ]);
                            }

                            array_push($response, ['student' => $user]);
                            $status_code = 203;
                        });
                    }
                }
            }
            return response()->json($response, $status_code);
        } else {
            return response([
                'error' => 'Wrong file uploaded for student, please check  the data and try again'
            ], 205);
        }
    }



    public function upload_bece_result(Request $request)
    {
        $admission_id = $request->input('admissionId');
        // $applicants = Applicant::where(['admission_id' => $admission_id, 'parent_id' => Auth::user()->id])->get();
        // $applicant_count = count($applicants);
        // $row_number = ($applicant_count + 7) - 1;
        $subjects = Subject::where('division_id', 4)->get();
        $subject_count = count($subjects);

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $columnNumber = array(
            4,
            5,
            6,
            7,
            8,
            9,
            10,
            11,
            12,
            13,
            14,
            15,
            16,
            17,
            18,
            19,
            20,
            21,
            22,
            23,
            24,
            25,
            26,
            27,
            28,
            29,
            30,
            31,
            32,
            33,
            34,
            35,
            36,
            37,
            38,
            39,
            40,
            41,
            42,
            43,
            44,
            45,
            46,
            47,
            48,
            49,
            50
        );

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $CAs = array(
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3',
            '1',
            '2',
            '3'
        );

        $result_array = [];
        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;
        $admission = $sheet->getCell('EE1')->getValue();
        if ($admission == 'bece') {
            // return $highestRow;
            for ($row = 7; $row <= $highestRow; $row++) {
                $applicant_id = $sheet->getCellByColumnAndRow(162, $row)->getValue();   //  get applicant is from hidden column FF;

                $cell_count = 0;
                $status = [];
                for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
                    $ca_array = [];
                    for ($i = $cell_count; $i < ($cell_count + 3); $i++) {
                        $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                        $ca_array['CA' . $CAs[$i]] = $score;
                        if ($score === null) {
                            array_push($status, 'empty');
                        } else {
                            array_push($status, 'filled');
                        }
                    }
                    array_push($result_array, [
                        'subject_id' => $subjects[$cell]['id'],
                        'subject_name' => $subjects[$cell]['subject_name'],
                        'subject_code' => $subjects[$cell]['subject_code'],
                        'result' => $ca_array
                    ]);
                    $cell_count += 3;
                }
                if (in_array('filled', $status, true)) {
                    foreach ($result_array as $key => $value) {
                        // dd($applicant_id,$admission_id,$value['subject_id'],$value['result']["CA1"],$value['result']["CA2"],$value['result']["CA3"]);
                        $result = NewBeceExamResult::firstOrNew([
                            'bece_id' => $applicant_id,
                            'admission_id' => $admission_id,
                            'subject_id' => $value['subject_id'],
                        ]);
                        $result->CA1 = $value['result']["CA1"];
                        $result->CA2 = $value['result']["CA2"];
                        $result->CA3 = $value['result']["CA3"];
                        $result->ca_computed = $value['result']["CA1"] + $value['result']["CA2"] + $value['result']["CA3"];
                        $result->save();
                        $this->insert_old_total_score($applicant_id, $value['subject_id']);
                    }
                }

                // if (in_array('filled', $status, true)) {
                //     $result->ca = json_encode($result_array);
                //     $result->save();
                // }
                $result_array = [];
            }
            return response()->json(['response' => 'success'], 280);
        } else {
            $file_error = ['error' => 'This is not the same Excel file that was downloaded. Try downloading the correct file for upload'];
            return response()->json($file_error, 250);
        }
    }

    public function upload_old_bece_result(Request $request)
    {
        try {


            $admission_id = $request->input('admissionId');
            // $applicants = Applicant::where(['admission_id' => $admission_id, 'parent_id' => Auth::user()->id])->get();
            // $applicant_count = count($applicants);
            // $row_number = ($applicant_count + 7) - 1;
            $subjects = Subject::where('division_id', 4)->get();


            //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
            $columnNumber = array(
                4,
                5,
                6,
                7,
                8,
                9,
                10,
                11,
                12,
                13,
                14,
                15,
                16,
                17,
                18,
                19,
                20,
                21,
                22,
                23,
                24,
                25,
                26,
                27,
                28,
                29,
                30,
                31,
                32,
                33,
                34,
                35,
                36,
                37,
                38,
                39,
                40,
                41,
                42,
                43,
                44,
                45,
                46,
                47,
                48,
                49,
                50
            );

            //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
            $CAs = array(
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3',
                '1',
                '2',
                '3'
            );

            $result_array = [];
            $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
            $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
            $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

            //  read and decode uploaded file
            $spreadsheet = IOFactory::load($request->file('file'));

            //  get active sheed from the uploaded and read spreadsheet
            $sheet = $spreadsheet->getActiveSheet();

            $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;
            $admission = $sheet->getCell('EE1')->getValue();
            if ($admission == 'bece') {
                // return $highestRow;
                for ($row = 7; $row <= $highestRow; $row++) {
                    $applicant_id = $sheet->getCellByColumnAndRow(162, $row)->getValue();   //  get applicant is from hidden column FF;

                    $cell_count = 0;
                    $status = [];
                    for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
                        $ca_array = [];
                        for ($i = $cell_count; $i < ($cell_count + 3); $i++) {
                            $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                            $ca_array['CA' . $CAs[$i]] = $score;
                            if ($score === null) {
                                array_push($status, 'empty');
                            } else {
                                array_push($status, 'filled');
                            }
                        }
                        array_push($result_array, [
                            'subject_id' => $subjects[$cell]['id'],
                            'subject_name' => $subjects[$cell]['subject_name'],
                            'subject_code' => $subjects[$cell]['subject_code'],
                            'result' => $ca_array
                        ]);
                        $cell_count += 3;
                    }
                    if (in_array('filled', $status, true)) {
                        foreach ($result_array as $key => $value) {
                            // dd($applicant_id,$admission_id,$value['subject_id'],$value['result']["CA1"],$value['result']["CA2"],$value['result']["CA3"]);
                            $result = BeceExamResult::firstOrNew([
                                'bece_id' => $applicant_id,
                                'admission_id' => $admission_id,
                                'subject_id' => $value['subject_id'],
                            ]);
                            $result->CA1 = $value['result']["CA1"];
                            $result->CA2 = $value['result']["CA2"];
                            $result->CA3 = $value['result']["CA3"];
                            $result->ca_computed = $value['result']["CA1"] + $value['result']["CA2"] + $value['result']["CA3"];
                            $result->save();
                            $this->insert_old_total_score($applicant_id, $value['subject_id']);
                        }
                    }

                    // if (in_array('filled', $status, true)) {
                    //     $result->ca = json_encode($result_array);
                    //     $result->save();
                    // }
                    $result_array = [];
                }
                return response()->json(['response' => 'success'], 280);
            } else {
                $file_error = ['error' => 'This is not the same Excel file that was downloaded. Try downloading the correct file for upload'];
                return response()->json($file_error, 250);
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function insert_total_score($bece_id, $subject_id)
    {
        $get_ready_for_computation = NewBeceExamResult::where(['bece_id' => $bece_id, 'subject_id' => $subject_id])->first();
        if (
            ($get_ready_for_computation->ca_computed != 0 || $get_ready_for_computation->ca_computed != null)
            &&
            ($get_ready_for_computation->exam_computed != 0 || $get_ready_for_computation->exam_computed != null)
        ) {
            $total_score = (int)$get_ready_for_computation->ca_computed + (int)$get_ready_for_computation->exam_computed;

            $to_save = NewBeceExamResult::where(['bece_id' => $bece_id, 'subject_id' => $subject_id])
                ->update(['total_score' => $total_score]);
        }
    }

    public function insert_old_total_score($bece_id, $subject_id)
    {
        $get_ready_for_computation = BeceExamResult::where(['bece_id' => $bece_id, 'subject_id' => $subject_id])->first();
        if (
            ($get_ready_for_computation->ca_computed != 0 || $get_ready_for_computation->ca_computed != null)
            &&
            ($get_ready_for_computation->exam_computed != 0 || $get_ready_for_computation->exam_computed != null)
        ) {
            $total_score = (int)$get_ready_for_computation->ca_computed + (int)$get_ready_for_computation->exam_computed;

            $to_save = BeceExamResult::where(['bece_id' => $bece_id, 'subject_id' => $subject_id])
                ->update(['total_score' => $total_score]);
        }
    }

    public function bece_applicants_statistics(Request $request)
    {
        $admission_id = $request->get('admId');
        $all_applicants = Applicant::where(['parent_id' => Auth::user()->id, 'admission_id' => $request->get('admId')])->count();

        // $total_result = Applicant::where(['admission_id' => $admission_id, 'parent_id' => Auth::user()->id])
        //     ->whereIn('id', DB::table('results as res')->where('res.admission_id', $admission_id)
        //         ->pluck('res.applicant_id')->toArray())
        //     ->count();

        $total_result = Result::Join('applicants', function ($join) use ($admission_id) {
            $join->on('applicants.id', '=', 'results.applicant_id');
            $join->on('applicants.admission_id', '=', 'results.admission_id');
        })->where('results.admission_id', $admission_id)
            ->where('applicants.parent_id', Auth::user()->id)->count();


        $data = [
            'totalApplicant' => $all_applicants,
            'totalUploaded' => $total_result,
            'totalQuota' => getQuotaInfo(Auth::user()->school_id, $admission_id)
        ];
        return response()->json($data, 280);
    }

    //  fetch all  BECE applicants for super admin by local government
    public function fetch_all_bece_applicants(Request $request)
    {
        $applicants = Applicant::join('schools as sch', 'sch.id', 'applicants.prev_sch_id')
            ->join('state_lgas as st', 'st.id', 'sch.state_lga_id')
            ->join('users as u', 'u.school_id', 'applicants.prev_sch_id')
            ->select(
                'sch.id as school_id',
                'applicants.id as app_id',
                'applicants.fname as app_fname',
                'applicants.lname as app_lname',
                'applicants.mname as app_mname',
                'applicants.gender as app_gender',
                'applicants.form_number',
                'u.id',
                'applicants.form_submit_status',
                'applicants.applicant_number',
                'sch.school_name',
                'st.lganame',
                'u.lname',
                'u.fname',
                'u.mname'
            )
            ->where('admission_id', 2);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lgaId'))) {
                $applicants->where('sch.state_lga_id', $request->input('filters.lgaId'));
            }

            if (!is_null($request->input('filters.schId'))) {
                $applicants->where('sch.id', $request->input('filters.schId'));
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $applicants->where('applicants.lname', 'like', "%{$searchData}%")
                    ->orWhere('applicants.fname', 'like', "%{$searchData}%")
                    ->orWhere('applicants.mname', 'like', "%{$searchData}%")
                    ->orWhere('applicants.form_number', 'like', "%{$searchData}%");
            }
        }

        return $applicants->orderBy('st.lganame', 'asc')
            ->orderBy('sch.school_name', 'asc')
            ->orderBy('applicants.lname', 'asc')->paginate(50);
    }

    //  fetch all  BECE applicants for super admin by local government to print
    public function fetch_all_bece_applicants_to_print(Request $request)
    {
        $applicants = Applicant::join('schools as sch', 'sch.id', 'applicants.prev_sch_id')
            ->join('state_lgas as st', 'st.id', 'sch.state_lga_id')
            ->join('users as u', 'u.school_id', 'applicants.prev_sch_id')
            ->select(
                'sch.id as school_id',
                'applicants.id as app_id',
                'applicants.fname as app_fname',
                'applicants.lname as app_lname',
                'applicants.mname as app_mname',
                'applicants.gender as app_gender',
                'applicants.form_number',
                'u.id',
                'applicants.form_submit_status',
                'applicants.applicant_number',
                'sch.school_name',
                'st.lganame',
                'u.lname',
                'u.fname',
                'u.mname'
            )
            ->where('admission_id', 2);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lgaId'))) {
                $applicants->where('sch.state_lga_id', $request->input('filters.lgaId'));
            }

            if (!is_null($request->input('filters.schId'))) {
                $applicants->where('sch.id', $request->input('filters.schId'));
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $applicants->where('applicants.lname', 'like', "%{$searchData}%")
                    ->orWhere('applicants.fname', 'like', "%{$searchData}%")
                    ->orWhere('applicants.mname', 'like', "%{$searchData}%")
                    ->orWhere('applicants.form_number', 'like', "%{$searchData}%");
            }
        }

        return $applicants->orderBy('st.lganame', 'asc')
            ->orderBy('sch.school_name', 'asc')
            ->orderBy('applicants.lname', 'asc')
            ->get();
    }

    public function beceReceipt(Request $request, $batch_id)
    {
        $teacher = Teacher::with('user')->join('users', 'users.id', 'teachers.user_id')
            ->join('schools', 'schools.id', 'teachers.school_id')
            ->where('user_id', auth()->user()->id)->first();
        // dd($teacher);
        $data = Transaction::join('bece', 'new_beces.id', 'transactions.transactionable_id')
            ->where('batch_id', $batch_id)
            ->where('new_beces.is_paid', 'yes')->get();
        // dd($data);
        $pdf = PDF::chunkLoadView('<html-separator/>', 'bece_payment_receipt', ['data' => $data, 'infos' => $teacher]);
        return $pdf->stream('document.pdf');
    }

    public function beceReceiptNew(Request $request, $batch_id)
    {
        $teacher = Teacher::with('user')->join('users', 'users.id', 'teachers.user_id')
            ->join('schools', 'schools.id', 'teachers.school_id')
            ->where('user_id', auth()->user()->id)->first();
        // dd($teacher);
        $data = NewTransaction::join('new_beces', 'new_beces.user_id', 'new_transactions.paid_for')
            ->join('users', 'users.id', 'new_transactions.paid_for')
            ->where('new_transactions.batch_id', $batch_id)
            ->where('new_transactions.status', 'approved')->get();
        // dd($data);
        $pdf = PDF::chunkLoadView('<html-separator/>', 'new_bece_payment_receipt', ['data' => $data, 'infos' => $teacher]);
        return $pdf->stream('document.pdf');
    }

    // ----------------------------------------------------------
    ### BECE Broadsheet ##
    // ----------------------------------------------------------
    public function broadsheet()
    {
        return Inertia::render('Admission/Admin/Bece/Broadsheet/Index');
    }

    public function fetch_bece_broad_sheet_data(Request $request)
    {
        $session_id = $request->has('session_id') ? $request->session_id : getActiveSessionTerm()->session->id;
        $school_id =  $request->school_id;

        // if ($session_id != getActiveSessionTerm()->session->id - 1) {

        //     $data = array(
        //         'registrations' => [],
        //         'subjects' => [],
        //         'school' => [],
        //         'session' => [],
        //     );
        //     return response()->json($data);
        // }

        $reg = [];


        if (
            $request->user()->teacher && $request->user()->teacher->is_school_admin == 'yes'
            && ($request->user()->teacher->school->school_category == 'aprivate' || $request->user()->teacher->school->school_category == 'uprivate')
        ) {
            // $no_lin =  NewBece::without(['lgas', 'prev_school'])
            //     ->join('users', 'users.id', 'new_beces.user_id')
            //     ->whereHas('admission', function ($query) use ($session_id) {
            //         return $query->where('session_id', $session_id);
            //     })->where('prev_sch_id', $school_id)
            //     ->whereNull('learner_id')->first();

            $bece_applicants = NewBece::without(['lgas', 'prev_school'])
                ->join('users', 'users.id', 'new_beces.user_id')
                ->with(['admission'])
                ->whereHas('admission', function ($query) use ($session_id) {
                    return $query->where('session_id', $session_id);
                })
                ->where('prev_sch_id', $school_id)
                ->pluck('new_beces.id')->toArray();

            // $data = NewTransaction::select('paid_for')
            //     ->whereIn('paid_for', $bece_applicants)
            //     ->where('status', 'approved')->get();

            // if ($no_lin) {
            //     return response()->json('incomplete_lin');
            // }

            // if (count($data) == 0) {
            //     return response()->json('incomplete_payment');
            // }
        }

        $school_info = School::where('id', $school_id)->without(['schoolType'])->first();

        //Get BECE Subjects
        $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();

        //Get session name
        $session = Session::where('id', $session_id)->first();

        //Get All registration for the selected class in the school
        $reg_query = NewBece::without(['lgas', 'prev_school'])
            ->with(['admission', 'results'])
            ->whereHas('admission', function ($query) use ($session_id) {
                return $query->where('session_id', $session_id);
            })
            ->join('users', 'users.id', 'new_beces.user_id')
            ->join('schools as sch', 'sch.id', 'new_beces.prev_sch_id')
            ->orderBy('users.lname', 'asc')
            ->select('new_beces.*', 'users.sex as gender', 'users.fname', 'users.lname', 'users.mname', 'users.userid as learner_id');

        if ($request->has('school_id') && $request->school_id > 0) {
            $reg_query->where('new_beces.prev_sch_id',  $school_id);
        }

        if ($request->has('lga') && $request->lga > 0) {
            $reg_query->where('sch.state_lga_id', $request->lga);
        }

        if (!is_null($request->school_category)) {
            $reg_query->where('sch.school_category', $request->school_category);
        }

        if ($request->has('school_type') && $request->school_type > 0) {
            $reg_query->where('sch.school_type_id', $request->school_type);
        }

        $bece_registrations = $reg_query->get();


        //Loop through the BECE registration to get student details
        foreach ($bece_registrations as $reg_key => $registration) {
            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['fname'] = $registration->fname;
            $reg[$reg_key]['lname'] = $registration->lname;
            $reg[$reg_key]['mname'] = $registration->mname;
            $reg[$reg_key]['gender'] = $registration->gender;
            $reg[$reg_key]['bece_remarks'] = $registration->remarks;
            $reg[$reg_key]['subjects_taken'] = $registration->results_count;

            $result = [];

            foreach ($bece_subjects as $sub_key => $bece_subj) {
                $result[$sub_key] = array(
                    'subject_id' => $bece_subj->id,
                    'subject_code' => $bece_subj->subject_code,
                    'subject_name' => $bece_subj->subject_name,
                    'score' => array(
                        'bece_result_id' =>  '-',
                        'ca_computed' =>  '-',
                        'ca1' => '-',
                        'ca2' =>  '-',
                        'ca3' =>  '-',
                        'exam1' =>  '-',
                        'exam2' =>  '-',
                        'exam_computed' =>  '-',
                        'total_score' =>  '-',
                        'grade' =>  '-'
                    )

                );

                $score = [];

                foreach ($registration->results as $bece_subj_reg) {
                    if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                        $score = array(
                            'bece_result_id' =>  $bece_subj_reg->id,
                            'ca_computed' =>  $bece_subj_reg->ca_computed,
                            'ca1' => $bece_subj_reg->CA1,
                            'ca2' =>  $bece_subj_reg->CA2,
                            'ca3' =>  $bece_subj_reg->CA3,
                            'exam1' =>  $bece_subj_reg->Exam1,
                            'exam2' =>  $bece_subj_reg->Exam2,
                            'exam_computed' =>  $bece_subj_reg->exam_computed,
                            'total_score' =>  $bece_subj_reg->total_score,
                            'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-'
                        );
                        $result[$sub_key]['score'] = $score;

                        break;
                    }
                }
            }
            $reg[$reg_key]['results'] = $result;
        }

        // foreach ($reg as $key => $value) {
        //     $reg[$key]['bece_remarks'] = $this->getBeceRemarks($value['results']);
        // }

        $data = array(
            'registrations' => $reg,
            'subjects' => $bece_subjects,
            'school' => $school_info,
            'session' => $session,
        );
        return response()->json($data);
    }

    function getBeceRemarks($results)
    {

        $compulsory = [];
        $otherSubjects = [];
        $passStatus = "Fail";

        foreach ($results as $key => $element) {
            if ($element['subject_code'] === "ENG" || $element['subject_code'] == "MTH") {
                $compulsory[] = $element;
            } else {
                $otherSubjects[] = $element;
            }
        }

        $comp = $this->checkPassSubject($compulsory);
        $others = $this->checkPassSubject($otherSubjects);

        if ($comp >= 0 && $others > 3) {
            $passStatus = "Resit";
        }

        if ($comp == 2 && $others > 3) {
            $passStatus = "Pass";
        }

        return $passStatus;
    }

    function checkPassSubject($result)
    {
        $countPass = 0;
        foreach ($result as $key => $ele) {
            if ($ele['score']['grade'] !== "-") {
                if ($ele['score']['grade'] !== "F") {
                    $countPass++;
                }
            }
        }

        return $countPass;
    }

    public function export_broad_sheet_data(Request $request)
    {
        if ($request->session[0] && $request->session[0]['id'] != getActiveSessionTerm()->session->id - 1) {
            return response()->json(["message" => 'You can only export for the current session'], 500);
        }
        $user_type = Auth::user()->user_type_id;
        $subjects = $request->input('reg.subjects');
        $counter = $user_type == 1 ? 4 : 1;

        $score = $user_type == 1 ? ["C.A (30)", "Exam (70)", "Total (100)", "grade"] : ["grade"];
        $registration = $request->input('reg.registrations');                                     //  get current subschool Id
        $school = $request->input('reg.school');
        $session = $request->session;
        $subschoolname = $school ? School::where('id', $school['id'])->first()->school_name : '';          //  get subschool name
        $subject_count = count($subjects);
        $no_of_count = ($subject_count * 4) - 1;
        $no_of_students =  count($registration);                          //  get the count/ number of applicants
        $row_number = ($no_of_students + 8) - 1;                       //  calculate the max row number for the selected class to be uploaded

        $cas = [];

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'D',
            'E',
            'F',
            'G',
            'H',
            'I',
            'J',
            'K',
            'L',
            'M',
            'N',
            'O',
            'P',
            'Q',
            'R',
            'S',
            'T',
            'U',
            'V',
            'W',
            'X',
            'Y',
            'Z',
            'AA',
            'AB',
            'AC',
            'AD',
            'AE',
            'AF',
            'AG',
            'AH',
            'AI',
            'AJ',
            'AK',
            'AL',
            'AM',
            'AN',
            'AO',
            'AP',
            'AQ',
            'AR',
            'AS',
            'AT',
            'AU',
            'AV',
            'AW',
            'AX',
            'AY',
            'AZ',
            'BA',
            'BB',
            'BC',
            'BD',
            'BE',
            'BF',
            'BG',
            'BH',
            'BI',
            'BJ',
            'BK',
            'BL',
            'BM',
            'BN',
            'BO',
            'BP',
            'BQ',
            'BR',
            'BS',
            'BT',
            'BU',
            'BV',
            'BW',
            'BX',
            'BY',
            'BZ',
            'CA',
            'CB',
            'CC',
            'CD',
            'CE',
            'CF',
            'CG',
            'CH',
            'CI',
            'CJ',
            'CK',
            'CL',
            'CM',
            'CN',
            'CO',
            'CP',
            'CQ',
            'CR',
            'CS',
            'CT',
            'CU',
            'CV',
            'CW',
            'CX',
            'CY',
            'CZ',
            'DA',
            'DB',
            'DC',
            'DD',
            'DE',
            'DF',
            'DG',
            'DH',
            'DI',
            'DJ',
            'DK',
            'DL',
            'DM',
            'DN',
            'DO',
            'DP',
            'DQ',
            'DR',
            'DS',
            'DT',
            'DU',
            'DV',
            'DW',
            'DX',
            'DY',
            'DZ',
            'EA',
            'EB',
            'EC',
            'ED',
            'EE',
            'EF',
            'EG',
            'EH',
            'EI',
            'EJ',
            'EK',
            'EL',
            'EM',
            'EN',
            'EO',
            'EP',
            'EQ',
            'ER',
            'ES',
            'ET',
            'EU',
            'EV',
            'EW',
            'EX',
            'EY',
            'EZ',
            'FA',
            'FB',
            'FC',
            'FD',
            'FE',
            'FF',
            'FG',
            'FH',
            'FI',
            'FJ',
            'FK',
            'FL',
            'FM',
            'FN',
            'FO',
            'FP',
            'FQ',
            'FR',
            'FS',
            'FT',
            'FU',
            'FV',
            'FW',
            'FX',
            'FY',
            'FZ',
            'GA',
            'GB',
            'GC',
            'GD',
            'GE',
            'GF',
            'GG',
            'GH',
            'GI',
            'GJ',
            'GK',
            'GL',
            'GM',
            'GN',
            'GO',
            'GP',
            'GQ',
            'GR',
            'GS',
            'GT',
            'GU',
            'GV',
            'GW',
            'GX',
            'GY',
            'GZ',
            'HA',
            'HB',
            'HC',
            'HD',
            'HE',
            'HF',
            'HG',
            'HH',
            'HI',
            'HJ',
            'HK',
            'HL',
            'HM',
            'HN',
            'HO',
            'HP',
            'HQ',
            'HR',
            'HS',
            'HT',
            'HU',
            'HV',
            'HW',
            'HX',
            'HY',
            'HZ'
        );

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OgunMoest2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Broadsheet')
            ->setLastModifiedBy($subschoolname . " Admin")
            ->setTitle("Broadsheet for " . $session[0]['session_name'])
            ->setSubject("broadsheet")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Broadsheet for " . $subschoolname)
            ->setKeywords("office 2007 openxml '.$subschoolname. ' Result Broadsheet ")
            ->setCategory("Broadsheet format ");

        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->protectCells('A1:GZ150', 'crownbirth');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sizeArray = [
            'font' => [
                'bold' => true,
                'size' => 18
            ]
        ];
        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THIN,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];
        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);
        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('4')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('5')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('6')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('7')->setRowHeight(90);            //  set row height for row

        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getRowDimension($cell + 8)->setRowHeight(20);            //  set row height for row
        }

        $sheet->mergeCells('A1:' . $alphabet[$no_of_count] . '3');
        $sheet->getStyle('A1:AA3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A1:AA3')->applyFromArray($sizeArray);
        $sheet->getCell('A1')->setValue("MINISTRY OF EDUCATION,\nSCIENCE AND TECHNOLOGY, ABEOKUTA.\n Year " . $session[0]['session_name'] .
            " Basic Education Certification Broadsheet");

        //  Add Ogunstate Logo to cell A1
        $drawing = new Drawing;
        $drawing->setName('Ogunstate Logo');
        $drawing->setDescription('Ogunstate, Ministry of science and Technology Logo');
        $drawing->setPath('images/Ogun-State-logox80.png'); /* put your path and image here */
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(110);
        $drawing->setRotation(0);
        $drawing->getShadow()->setVisible(true);
        $drawing->getShadow()->setDirection(45);
        $drawing->setWorksheet($spreadsheet->getActiveSheet());



        $sheet->setCellValue('A4', '');
        $sheet->mergeCells('B4:c4');
        $sheet->setCellValue('B4', 'NAME OF SCHOOL');
        $sheet->getStyle('B4:C4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->mergeCells('B5:C5');
        $sheet->getStyle('B5:C5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('B5', 'SESSION');
        $sheet->mergeCells('D4:AP4');
        $sheet->getStyle('D4:AP4')->applyFromArray($styleArray);
        // $sheet->getStyle('D4:AP4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('D4', strtoupper($subschoolname));
        $sheet->mergeCells('D5:N5');
        $sheet->getStyle('D5:N5')->applyFromArray($styleArray);
        $sheet->getStyle('D5:N5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('D5', $session[0]['session_name']);
        $sheet->mergeCells('O5:R5');
        $sheet->getStyle('O5:R5')->applyFromArray($styleArray);
        $sheet->getStyle('O5:R5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('O5', '');
        $sheet->mergeCells('S5:AP5');
        $sheet->getStyle('S5:AP5')->applyFromArray($styleArray);
        $sheet->getStyle('S5:AP5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('S5', '');
        $sheet->mergeCells('AQ5:AR5');
        $sheet->getStyle('A1:GZ150')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        // $sheet->getStyle('AQ5:AR5')->applyFromArray($styleArray);
        $sheet->getStyle('AQ5:AR5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('AQ5', '');
        $sheet->mergeCells('AS5:AU5');
        $sheet->getStyle('AS5:AU5')->applyFromArray($styleArray);
        $sheet->getStyle('AS5:AU5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('AS5', '');
        $sheet->mergeCells('A6:C6');
        $sheet->setCellValue('A6', '');
        $sheet->getStyle('A7:C7')->applyFromArray($styleArray);
        $sheet->getStyle('A7:C7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7:C7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7:C7')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A7:C7')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A7:C7')->getFill()->getStartColor()->setARGB('FF9152');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A7')->applyFromArray($outlineArray);
        $sheet->getStyle('B7')->applyFromArray($outlineArray);
        $sheet->getStyle('C7')->applyFromArray($outlineArray);
        $sheet->setCellValue('A7', 'S/N');
        $sheet->setCellValue('B7', 'APPLICANT DETAILS');
        $sheet->setCellValue('C7', 'GENDER (M/F)');

        // $sheet->getStyle('A1:F1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->getStartColor()->setARGB('FFC003');       //  set red background color for cell A1 to F1

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '6', $subjects[$cell]['subject_name']);             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            // for ($i = 0; $i <= ($no_of_applicants - 1); $i++) {
            //     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->applyFromArray($outlineArray);
            //     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            // }
            $cell_count += 4;
        }

        $sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6');
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($outlineArray);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($styleArray);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->getStartColor()->setARGB('FFC003');

        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($outlineArray);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($styleArray);

        for ($cell = $cell_count; $cell < ($cell_count + 4); $cell++) {
            $sheet->getStyle($alphabet[$cell] . '7')->getAlignment()->setTextRotation(90);
            $sheet->getColumnDimension($alphabet[$cell])->setWidth(8);
        }

        // $sheet->setCellValue($alphabet[$cell_count] . '6', 'SUMMARY');
        // $sheet->setCellValue($alphabet[$cell_count] . '7', 'CUMM. WEIGHTED
        // AVERAGE');
        // $sheet->setCellValue($alphabet[$cell_count + 1] . '7', 'POSITION');
        $sheet->setCellValue($alphabet[$cell_count] . '7', 'NUMBER
        OF SUBJECT TAKEN');
        $sheet->setCellValue($alphabet[$cell_count + 1] . '7', 'REMARKS');

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 8; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        //   push marks config into array
        foreach ($subjects as $subj) {
            foreach ($score as $sc) {
                array_push($cas, $sc);
            }
        }

        //  auto fill applicants Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 8))->applyFromArray($outlineArray);

            $sheet->getRowDimension($cell + 8)->setRowHeight(35);
            $sheet->setCellValue('B' . ($cell + 8), $registration[$cell]['lname'] . " " . $registration[$cell]['fname'] . " " . $registration[$cell]['mname'] .
                ($registration[$cell]['applicant_no'] ? " - (" . $registration[$cell]['applicant_no'] . ") \n" . "(LIN: " . $registration[$cell]['learner_id'] . ")" : ""));     //  auto fill student name starting from column B

            $sheet->getStyle('B' . ($cell + 8))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 8), $registration[$cell]['gender'] == 'female' ? 'F' : 'M');               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 8))->applyFromArray($outlineArray);

            $cell_count = 0;
            foreach ($registration[$cell]['results'] as $regs) {
                $temp_array = [];
                for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
                    array_push($temp_array, $alphabet[$i]);
                }
                if ($user_type == 1) {
                    $sheet->getStyle($temp_array[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle($temp_array[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle($temp_array[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle($temp_array[3] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                } else {
                    $sheet->getStyle($temp_array[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                if ($regs['score'] == null) {
                    //  $no_of_subject_taken += 1;
                    if ($user_type == 1) {
                        $sheet->setCellValue($temp_array[0] . ($cell + 8), '');
                        $sheet->setCellValue($temp_array[1] . ($cell + 8), '');
                        $sheet->setCellValue($temp_array[2] . ($cell + 8), '');
                        $sheet->setCellValue($temp_array[3] . ($cell + 8), '');
                    } else {
                        $sheet->setCellValue($temp_array[0] . ($cell + 8), '');
                    }
                } else {
                    if ($user_type == 1) {
                        $sheet->setCellValue($temp_array[0] . ($cell + 8), $regs['score'] ? $regs['score']['ca_computed'] : '');
                        $sheet->setCellValue($temp_array[1] . ($cell + 8), $regs['score'] ? round((int)$regs['score']['exam_computed']) : '');
                        $sheet->setCellValue($temp_array[2] . ($cell + 8), round((int)$regs['score']['total_score']));
                        $sheet->setCellValue($temp_array[3] . ($cell + 8), $regs['score'] ? $regs['score']['grade'] : '');
                    } else {
                        $sheet->mergeCells($temp_array[0] . ($cell + 8) . ':' . $temp_array[3] . ($cell + 8));
                        $sheet->setCellValue($temp_array[0] . ($cell + 8), $regs['score'] ? $regs['score']['grade'] : '');
                    }
                }
                $cell_count += 4;
            }
            $last_column = array_search($temp_array[3], $alphabet);
            $unused_column = array_slice($alphabet, $last_column + 1);

            $sheet->getStyle($unused_column[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            // $sheet->getStyle($unused_column[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            // $sheet->getStyle($unused_column[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->setCellValue($unused_column[0] . ($cell + 8), $registration[$cell]['subjects_taken']);
            $sheet->setCellValue($unused_column[1] . ($cell + 8), $registration[$cell]['bece_remarks']);
            // $sheet->setCellValue($unused_column[2] . ($cell + 8), $registration[$cell]['total_subjects']);
        }

        //  fill CA anxd Exam to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + 4); $i++) {

                $sheet->getStyle($alphabet[$i] . '7')->getAlignment()->setTextRotation(90);
                $sheet->getColumnDimension($alphabet[$i])->setWidth(5);

                if ($user_type > 1) {
                    $sheet->setCellValue($alphabet[$i] . '7', strtoupper($cas[0]));
                    $sheet->mergeCells($alphabet[$i] . '7:' . $alphabet[($cell_count + 3)] . '7');
                } else {
                    $sheet->setCellValue($alphabet[$i] . '7', strtoupper($cas[$i]));
                }
            }
            $cell_count += 4;
        }

        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->getStyle('A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getColumnDimension('B')->setWidth(55);
        $sheet->getColumnDimension('C')->setWidth(8);
        $sheet->getStyle('C')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->applyFromArray($styleArray);
        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');
        if (ob_get_contents())
            ob_end_clean();
        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }
    public function beceGrade()
    {
        return Inertia::render('Admission/Admin/Bece/Grade/GradeSetup');
    }

    public function allGradeResult(Request $request)
    {
        $beceresult = BeceResultGrade::select('*');
        if ($request->has("filters")) {
            if (!is_null($request->input('filters.admission_id'))) {
                $beceresult->where('admission_id', $request->input('filters.admission_id'));
            }
        }
        return response()->json($beceresult->paginate(40), 200);
    }

    public function createGrade(Request $request)
    {
        // dd($request->admission_id);
        $create = BeceResultGrade::create([
            'min_score' => $request->min_score,
            'max_score' => $request->max_score,
            'remark' => $request->remark,
            'grade' => $request->grade,
            'admission_id' => $request->admission_id,
        ]);

        //Activity Log
        if ($create) {
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " set added max score - " . $request->max . ", min score - " . $request->min . "and grade - " . $request->grade . " for bece";
            activity()
                ->withProperties([
                    'name' => auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname,
                    'maxscore' => $request->max,
                    'min_score' => $request->min,
                    'grade' => $request->grade
                ])
                ->log($messg);
        }

        if ($create) return response('Action successful', 200);
        return response('Action successful', 200);
    }
    public function activeAdmission()
    {
        $admission =  Admission::select('*')->where(['status' => 'active', 'apptype_id' => 2])->get();
        return response()->json($admission, 200);
    }

    public function updateGrade(Request $request)
    {
        $grade = BeceResultGrade::where('id', $request->id)->update([
            'min_score' => $request->min_score,
            'max_score' => $request->max_score,
            'remark' => $request->remark,
            'grade' => $request->grade,
            'admission_id' => $request->admission_id,
        ]);
        //Activity Log
        if ($grade) {
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " set edited max score - " . $request->max . ", min score - " . $request->max . "and grade - " . $request->grade . " for bece";
            activity()
                ->withProperties([
                    'name' => auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname,
                    'maxscore' => $request->max,
                    'min_score' => $request->min,
                    'grade' => $request->grade
                ])
                ->log($messg);
        }
        if ($grade) return response('Action successful', 200);
        return response('Action successful', 200);
    }

    public function deleteGradeResult(Request $request)
    {
        $grade_removal = BeceResultGrade::where('id', $request->id)->delete();
        //Activity Log
        if ($grade_removal) {
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " deleted bece grade for the current session.";
            activity()
                ->withProperties([
                    'name' => auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname,
                    'maxscore' => $request->max,
                    'min_score' => $request->min,
                    'grade' => $request->grade
                ])
                ->log($messg);
        }
        if ($grade_removal) return response('Action successful');
    }

    public function chageStatus(Request $request)
    {
        $status = BeceResultGrade::where('id', $request->d)->update([
            'status' => $request->status,
        ]);
        if ($status) return response('Action successful', 200);
        return response('Action successful', 200);
    }

    public function fetch_edutams_applicants(Request $request, $school_code)
    {
        if ($school_code) {
            $session = $request->session;
            $school_id = School::where('school_code', $school_code)->first()->id;
            if ($session) {
                $session_id = Session::where('session_name', $session)->first()->id;
                $bece_applicants = NewBece::without(['lgas', 'prev_school'])->with(['admission'])->join('users', 'users.id', 'new_beces.user_id')->whereHas('admission', function ($query) use ($session_id) {
                    return $query->where('session_id', $session_id);
                })
                    ->where('prev_sch_id', $school_id)
                    ->orderBy('users.lname', 'asc')
                    ->get();
                return response()->json(['data' => $bece_applicants, 'status' => true]);
            } else {
                return response()->json(['error' => 'No Applicants for selected session', 'status' => false]);
            }
        } else {
            return response()->json(['error' => 'School code not found', 'status' => false]);
        }
    }

    public function verify_applicant_lin(Request $request)
    {
        $learner = User::with('student')->where('userid', $request->learnerId)->first();
        return response()->json(['status' => true, 'data' => $learner]);
    }

    public function update_applicant_lin(Request $request)
    {
        $bece_id = $request->applicant_no;

        try {
            $update_lin = NewBece::where('applicant_number', $bece_id)->update([
                'learner_id' => $request->learnerId
            ]);

            $res = NewBece::where('applicant_number', $bece_id)->with(['admission'])->first();

            return response()->json(['status' => 'success', 'data' => $res], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage(), 400]);
        }
    }

    public function fetch_broadsheet_for_basic(Request $request)
    {
        try {
            $session_id = $request->session_id;
            $school_info = School::where('school_code', $request->school_code)->without(['schoolType'])->first();
            $school_id =  $school_info->id;


            //Get BECE Subjects
            $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();

            //Get session name
            $session = Session::where('session_name', $session_id)->first();

            //Get All registration for the selected class in the school
            $reg_query = NewBece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission', function ($query) use ($session) {
                return $query->where('session_id', $session->id);
            })
                ->join('schools as sch', 'sch.id', 'new_beces.prev_sch_id')
                ->where('new_beces.prev_sch_id',  $school_id)
                ->orderBy('new_beces.lname', 'asc');

            $bece_registrations = $reg_query->get();

            $reg = [];
            //Loop through the BECE registration to get student details
            foreach ($bece_registrations as $reg_key => $registration) {
                $reg[$reg_key]['id'] =  $registration->id;
                $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
                $reg[$reg_key]['learner_id'] = $registration->learner_id;
                $reg[$reg_key]['fname'] = $registration->fname;
                $reg[$reg_key]['lname'] = $registration->lname;
                $reg[$reg_key]['mname'] = $registration->mname;
                $reg[$reg_key]['gender'] = $registration->gender;
                $reg[$reg_key]['subjects_taken'] = $registration->results_count;

                $result = [];

                foreach ($bece_subjects as $sub_key => $bece_subj) {
                    $result[$sub_key] = array(
                        'subject_id' => $bece_subj->id,
                        'subject_code' => $bece_subj->subject_code,
                        'subject_name' => $bece_subj->subject_name,
                        'score' => array(
                            'bece_result_id' =>  '-',
                            'ca_computed' =>  '-',
                            'ca1' => '-',
                            'ca2' =>  '-',
                            'ca3' =>  '-',
                            'exam1' =>  '-',
                            'exam2' =>  '-',
                            'exam_computed' =>  '-',
                            'total_score' =>  '-',
                            'grade' =>  '-'
                        )

                    );

                    $score = [];

                    foreach ($registration->results as $bece_subj_reg) {
                        if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                            $score = array(
                                'bece_result_id' =>  $bece_subj_reg->id,
                                'ca_computed' =>  $bece_subj_reg->ca_computed,
                                'ca1' => $bece_subj_reg->CA1,
                                'ca2' =>  $bece_subj_reg->CA2,
                                'ca3' =>  $bece_subj_reg->CA3,
                                'exam1' =>  $bece_subj_reg->Exam1,
                                'exam2' =>  $bece_subj_reg->Exam2,
                                'exam_computed' =>  $bece_subj_reg->exam_computed,
                                'total_score' =>  $bece_subj_reg->total_score,
                                'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-'
                            );
                            $result[$sub_key]['score'] = $score;

                            break;
                        }
                    }
                }
                $reg[$reg_key]['results'] = $result;
            }

            $data = array(
                'registrations' => $reg,
                'subjects' => $bece_subjects,
                'school' => $school_info,
                'session' => $session,
            );
            return response()->json($data);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage(), 400]);
        }
    }

    //  fetch applicants for private school
    public function fetch_private_applicant(Request $request)
    {
        $session_id = $request->session;
        $school_id = $request->schoolId;
        if ($session_id) {
            $bece_applicants = NewBece::without(['lgas', 'prev_school'])->with(['admission'])->whereHas('admission', function ($query) use ($session_id) {
                return $query->where('session_id', $session_id);
            })
                ->leftJoin('users as u', 'u.userid', 'new_beces.learner_id')
                ->select('new_beces.*', 'u.id as uuid')
                ->where('new_beces.prev_sch_id', $school_id)
                ->orderBy('new_beces.lname', 'asc')
                ->get();
            return response()->json(['data' => $bece_applicants, 'status' => true]);
        } else {
            return response()->json(['error' => 'No Applicants for selected session', 'status' => false]);
        }
    }

    //  create transactions for private school payment
    public function result_service_charge_payment(Request $request)
    {
        // return $request->all();
        $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);
        $batch_id = Str::random(12) . time();
        $amount = env("BECE_RESULT_PAY_AMOUNT");
        $userInfo = Auth::user();

        foreach ($request->all() as $key => $value) {
            $transaction_reference_id = Str::random(12) . time();
            $data[] = [
                'transaction_reference_id' => $transaction_reference_id,
                'user_id' => $value['uuid'],
                'amount' => $amount,
                'transaction_date' => Carbon::now(),
                'batch_id' => $batch_id,
                'transactionable_id' => $value['id'],
                'transactionable_type' => NewBece::class,
                'gateway_type' => 'creditpay',
                'transaction_description' => 'bece_result_service_fee',
            ];
        }

        Transaction::insert($data);

        $data = [];
        // $data['application_id'] = $request['id'];
        $data['request_id'] =  $batch_id;
        $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
        $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
        $data['customer_id'] = Auth::user()->id;
        $data['amount'] = $amount * count($request->all());
        $data['customer_fname'] = $userInfo->fname;
        $data['customer_lname'] = $userInfo->lname;
        $data['pay_type'] = 'bece_dossier_fee' . $userInfo->lname . "|" . $userInfo->fname . "|" . $amount;
        $data['public_key'] = config('autocredit.keys.public');
        $data['private_key'] = config('autocredit.keys.private');

        return  $data;
    }
    public function result_payment_history(Request $request)
    {
        $session_id = $request->input('filters.session_id');
        $school_id =  $request->input('filters.schoolId');
        $bece_applicants = NewBece::without(['lgas', 'prev_school'])->with(['admission'])->whereHas('admission', function ($query) use ($session_id) {
            return $query->where('session_id', $session_id);
        })
            ->where('prev_sch_id', $school_id)
            ->pluck('id')->toArray();

        $data = Transaction::select(DB::raw("
            COUNT(transaction_reference_id) as total_users,
            SUM(amount) as total_amount

        "), 'batch_id', 'status', 'transaction_description', 'raw_response')
            ->whereIn('transactionable_id', $bece_applicants)
            ->groupBy('batch_id');

        if ($request->has("filters")) {
            if (!is_null($request->input("filters.search"))) {
                $data->where('batch_id', 'LIKE',  "%{$request->input('filters.search')}%");
            }
            if (!is_null($request->input("filters.status"))) {
                $data->where('status', $request->input("filters.status"));
            }
        }
        $data = $data->where('transactionable_type', 'LIKE', '%Bece%')->orderBy('created_at', 'desc')->paginate(20);
        return response($data, 200);
    }

    public function callback_autocredit(Request $request)
    {
        $record = Transaction::where('batch_id', $request->request_id)->get();
        $payment = $this->verifyAutocreditPayment($request->request_id);
        $status = $payment['status'] ?? false;
        //  if ($payment["data"]["amount"] < $record->amount) {
        //     dd("You are trying to process a wrong payment. Watch your back!!!");
        //  }
        if ($status && $status['data']['amount'] > 0) {
            Transaction::where('batch_id', $request->request_id)->update([
                'status' => 'approved',
                'raw_response' => $payment
            ]);
            NewBece::join('transactions', 'transactions.transactionable_id', 'new_beces.id')
                ->where('batch_id', $request->request_id)->update([
                    'allow_view_result' =>  'approved'
                ]);
        } else if ($status == 'pending') {
            Transaction::where('batch_id', $request->request_id)->update([
                'status' => 'pending',
                'raw_response' => $payment
            ]);
            NewBece::join('transactions', 'transactions.transactionable_id', 'new_beces.id')
                ->where('batch_id', $request->request_id)->update([
                    'allow_view_result' =>  'pending'
                ]);
        } else {
            Transaction::where('batch_id', $request->request_id)->update([
                'status' => 'declined',
                'raw_response' => $payment
            ]);
            NewBece::join('transactions', 'transactions.transactionable_id', 'new_beces.id')
                ->where('batch_id', $request->request_id)->update([
                    'allow_view_result' =>  'declined'
                ]);
        }

        return $payment['status'];
    }
    private function verifyAutocreditPayment($transref)
    {
        // $transref = $data['transaction_reference_id'];
        $private_key = config('autocredit.keys.private');

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => config('autocredit.url.creditpay') . "/payments/$transref?token=$private_key",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));


        $response = curl_exec($curl);
        $result = json_decode($response, true);

        curl_close($curl);

        return $result;
    }


    public function fixBeceExam($school_code)
    {

        $schools = ['B24002'];

        $sch = School::where('school_code', $school_code)->first();
        if (!$sch) {
            return response()->json(['message' => "School Does Not Exist"], 200);
        }
        $beceStd = NewBece::where('prev_sch_id', $sch->id)->get();

        foreach ($beceStd as $beceSt) {

            DB::select("
                INSERT IGNORE INTO bece_exam_results (bece_id, admission_id, ca_computed,subject_id, CA1, CA2,CA3, Exam1, Exam2, exam_computed, total_score)
                SELECT '$beceSt->id', admission_id, NULL, subject_id, NULL,NULL, NULL, NULL, NULL, NULL, NULL
                FROM `bece_exam_results` where bece_id = '8eecf367-4edb-4dc1-a332-f52b17cec9ca'
            ");
        }
        return response()->json(['message' => "Operation Successful"], 200);
    }


    public function fixBeceApplicantNotInUsersTable()
    {
        $applicants = User::join('applicants', 'applicants.learner_id', '=', 'users.userid')
            ->leftJoin('students', 'students.user_id', '=', 'users.id')
            ->select('users.*', 'applicants.prev_sch_id', 'applicants.admission_id', 'applicants.prev_sch_id', 'applicants.admitted_school_id')
            ->whereNull('students.user_id')
            ->where('user_type_id', 4)
            ->whereNotNull('applicants.admitted_school_id')
            ->get();

        foreach ($applicants as $key => $applicant) {
            $user = ScreeningTestApplicantPlacement::create([
                'user_id' => $applicant->id,
                'admission_id' => $applicant->admission_id,
                'prev_school_id' => $applicant->prev_sch_id,
                'school_placed' => $applicant->admitted_school_id,
            ]);

            // $student = Student::firstOrNew([
            //     'user_id' => $user->id,
            //     'school_id' => $applicant->admitted_school_id,
            //     'entry_session_id' => $applicant->session_id
            // ]);
        }
    }


    public function my_bece_result()
    {
        return Inertia::render('LearnersEnrollment/Bece/Client/MyBeceResult');
    }

    //displaying preview result for OGSERA students
    public function student_preview_bece_result($learner_id)
    {
        // dd($learner_id);
        $applicant_no = $learner_id;
        $student_details = NewBece::join('users', 'users.id', 'new_beces.user_id')->where('userid', $applicant_no)->select('new_beces.*')->first();

        $student_id = $student_details->id;
        $school_category = '';

        if (auth()->user()->student !== null) {
            $school_category = auth()->user()->student->school->school_category;
        }
        if (auth()->user()->student == null) {
            $school_category = auth()->user()->teacher->school->school_category;
        }

        if ((in_array($school_category, ['public', 'aprivate', 'uprivate']))) {
            // dd($student_id);
            $school_id = $student_details->prev_sch_id;
            $admission_id = $student_details->admission_id;
            $studentSession = Admission::where('id', $admission_id)->first()->session_id;

            $session_id = $studentSession ? $studentSession : getActiveSessionTerm()->session->id;
            $session_term_id = SessionTerm::where('session_id', $session_id)->first();
            $school_info = School::where('id', $school_id)->without(['schoolType'])->first();
            // //Get BECE Subjects
            $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
            // //Get session name
            $session = Session::where('id', $session_id)->first();
            $session = explode('/', $session->session_name)[1];
            // //Get All registration for the selected class in the school
            $reg_query = NewBece::without(['lgas', 'prev_school'])->with(['admission', 'results'])
                ->join('users', 'users.id', 'new_beces.user_id')
                ->withCount('results')->whereHas('admission', function ($query) use ($session_id, $student_id) {
                    return $query->where(['session_id' => $session_id, 'new_beces.id' => $student_id]);
                })
                ->join('schools as sch', 'sch.id', 'new_beces.prev_sch_id')
                ->orderBy('users.lname', 'asc');
            if ($school_id && $school_id > 0) {
                $reg_query->where('new_beces.prev_sch_id',  $school_id);
            }
            $bece_registrations = $reg_query->get();
            // return $bece_registrations;
            $reg = [];
            // //Loop through the BECE registration to get student details
            foreach ($bece_registrations as $reg_key => $registration) {
                $reg[$reg_key]['id'] =  $registration->id;
                $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
                $reg[$reg_key]['learner_id'] = $registration->learner_id;
                $reg[$reg_key]['fname'] = $registration->fname;
                $reg[$reg_key]['lname'] = $registration->lname;
                $reg[$reg_key]['mname'] = $registration->mname;
                $reg[$reg_key]['gender'] = $registration->gender;
                $reg[$reg_key]['subjects_taken'] = $registration->results_count;
                $reg[$reg_key]['image'] = $registration->image;
                $reg[$reg_key]['learner_id'] = $registration->learner_id;
                $reg[$reg_key]['dob'] = $registration->dob;

                $result = [];

                foreach ($bece_subjects as $sub_key => $bece_subj) {
                    $result[$sub_key] = array(
                        'subject_id' => $bece_subj->id,
                        'subject_code' => $bece_subj->subject_code,
                        'subject_name' => $bece_subj->subject_name,
                        'score' => array(
                            'bece_result_id' =>  '-',
                            'ca_computed' =>  '-',
                            'ca1' => '-',
                            'ca2' =>  '-',
                            'ca3' =>  '-',
                            'exam1' =>  '-',
                            'exam2' =>  '-',
                            'exam_computed' =>  '-',
                            'total_score' =>  '-',
                            'grade' =>  '-'
                        )

                    );

                    $score = [];
                    foreach ($registration->results as $bece_subj_reg) {
                        if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                            $score = array(
                                'bece_result_id' =>  $bece_subj_reg->id,
                                'ca_computed' =>  $bece_subj_reg->ca_computed,
                                'ca1' => $bece_subj_reg->CA1,
                                'ca2' =>  $bece_subj_reg->CA2,
                                'ca3' =>  $bece_subj_reg->CA3,
                                'exam1' =>  $bece_subj_reg->Exam1,
                                'exam2' =>  $bece_subj_reg->Exam2,
                                'exam_computed' =>  $bece_subj_reg->exam_computed,
                                'total_score' =>  $bece_subj_reg->total_score,
                                'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
                                'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
                            );
                            $result[$sub_key]['score'] = $score;

                            break;
                        }
                    }
                }
                $reg[$reg_key]['results'] = $result;
            }

            $data = array(
                'registrations' => $reg,
                'subjects' => $bece_subjects,
                'school' => $school_info,
                'session' => $session
            );
            return response()->json($data);
        } else {
            dd('No record found');
        }
    }

    public function verify_dossier($applicant_no)
    {
        $payment_status_publics =  NewBece::join('schools', 'schools.id', 'new_beces.prev_sch_id')
            ->select('schools.school_category')
            ->where('applicant_number', $applicant_no)->get();
        // dd($payment_status_publics);
        if (in_array($payment_status_publics[0]['school_category'], ['public', 'aprivate', 'uprivate'])) {
            $student_details = NewBece::where('applicant_number', $applicant_no)->first();
            $student_id = $student_details->id;
            // return $student_id;
            $school_id = $student_details->prev_sch_id;
            $admission_id = $student_details->admission_id;
            $studentSession = Admission::where('id', $admission_id)->first()->session_id;

            $session_id = $studentSession ? $studentSession : getActiveSessionTerm()->session->id;
            $session_term_id = SessionTerm::where('session_id', $session_id)->first();
            $school_info = School::where('id', $school_id)->without(['schoolType'])->first();
            // //Get BECE Subjects
            $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
            // //Get session name
            $session = Session::where('id', $session_id)->first();
            $session = explode('/', $session->session_name)[1];
            // //Get All registration for the selected class in the school
            $reg_query = NewBece::join('users', 'users.id', 'new_beces.user_id')
                ->without(['lgas', 'prev_school'])->with(['admission', 'results'])
                ->withCount('results')->whereHas(
                    'admission',
                    function ($query) use ($session_id, $student_id) {
                        return $query->where(['session_id' => $session_id, 'new_beces.id' => $student_id]);
                    }
                )
                ->join('schools as sch', 'sch.id', 'new_beces.prev_sch_id')
                ->orderBy('users.lname', 'asc')
                ->select('users.*', 'new_beces.*');
            if ($school_id && $school_id > 0) {
                $reg_query->where('new_beces.prev_sch_id',  $school_id);
            }
            $bece_registrations = $reg_query->get();
            //  return $bece_registrations;
            $reg = [];
            // //Loop through the BECE registration to get student details
            foreach ($bece_registrations as $reg_key => $registration) {
                $reg[$reg_key]['id'] =  $registration->id;
                $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
                $reg[$reg_key]['learner_id'] = $registration->userid;
                $reg[$reg_key]['fname'] = $registration->fname;
                $reg[$reg_key]['lname'] = $registration->lname;
                $reg[$reg_key]['mname'] = $registration->mname;
                $reg[$reg_key]['gender'] = ucfirst($registration->sex);
                $reg[$reg_key]['subjects_taken'] = $registration->results_count;
                $reg[$reg_key]['image'] = $registration->image;
                $reg[$reg_key]['learner_id'] = $registration->userid;
                $reg[$reg_key]['dob'] = $registration->dob;

                $result = [];

                foreach ($bece_subjects as $sub_key => $bece_subj) {
                    $result[$sub_key] = array(
                        'subject_id' => $bece_subj->id,
                        'subject_code' => $bece_subj->subject_code,
                        'subject_name' => $bece_subj->subject_name,
                        'score' => array(
                            'bece_result_id' =>  '-',
                            'ca_computed' =>  '-',
                            'ca1' => '-',
                            'ca2' =>  '-',
                            'ca3' =>  '-',
                            'exam1' =>  '-',
                            'exam2' =>  '-',
                            'exam_computed' =>  '-',
                            'total_score' =>  '-',
                            'grade' =>  '-'
                        )

                    );

                    $score = [];

                    foreach ($registration->results as $bece_subj_reg) {
                        if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                            $score = array(
                                'bece_result_id' =>  $bece_subj_reg->id,
                                'ca_computed' =>  $bece_subj_reg->ca_computed,
                                'ca1' => $bece_subj_reg->CA1,
                                'ca2' =>  $bece_subj_reg->CA2,
                                'ca3' =>  $bece_subj_reg->CA3,
                                'exam1' =>  $bece_subj_reg->Exam1,
                                'exam2' =>  $bece_subj_reg->Exam2,
                                'exam_computed' =>  $bece_subj_reg->exam_computed,
                                'total_score' =>  $bece_subj_reg->total_score,
                                'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
                                'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
                            );
                            $result[$sub_key]['score'] = $score;

                            break;
                        }
                    }
                }
                $reg[$reg_key]['results'] = $result;
            }
            $data = array(
                'registrations' => $reg,
                'subjects' => $bece_subjects,
                'school' => $school_info,
                'session' => $session
            );

            $pdf = PDF::chunkLoadView('<html-separator/>', 'new_beces.dossier', ['data' => $data]);
            return $pdf->stream('document.pdf');

            return response()->json($data);
        } else {
            dd('Student is yet to pay for result!!!');
        }
    }
    public function verify_certificate($admission_id, $school_id, $applicant_no = null)
    {
        $studentSession = Admission::where('id', $admission_id)->first()->session_id;

        $session_id = $studentSession ? $studentSession : getActiveSessionTerm()->session->id;
        $school_info = School::where('id', $school_id)->without(['schoolType'])->first();
        // //Get BECE Subjects
        $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
        // //Get session name
        $session = Session::where('id', $session_id)->first();
        $session = explode('/', $session->session_name)[1];

        // //Get All registration for the selected class in the school
        $reg_query = NewBece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')
            ->whereHas('admission', function ($query) use ($session_id) {
                return $query->where(['session_id' => $session_id]);
            })
            ->join('schools as sch', 'sch.id', 'new_beces.prev_sch_id')
            ->join('users', 'users.id', 'new_beces.user_id')
            ->orderBy('users.lname', 'asc')
            ->select('users.*', 'new_beces.*')
            ->where('new_beces.admission_id',  $admission_id)
            ->where('new_beces.is_recommended', '!=',  'pending');
        //  return ($reg_query->get());
        if ($school_id && $school_id > 0) {
            $reg_query->where('new_beces.prev_sch_id',  $school_id);
        }

        //  check if student ID is passed so to limit the student
        if ($applicant_no && !is_null($applicant_no)) {
            $reg_query->where('new_beces.applicant_number',  $applicant_no);
        }
        $bece_registrations = $reg_query->get();
        // return $bece_registrations;
        $reg = [];
        // //Loop through the BECE registration to get student details
        foreach ($bece_registrations as $reg_key => $registration) {
            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['fname'] = $registration->fname;
            $reg[$reg_key]['lname'] = $registration->lname;
            $reg[$reg_key]['mname'] = $registration->mname;
            $reg[$reg_key]['gender'] = $registration->gender;
            $reg[$reg_key]['subjects_taken'] = $registration->results_count;
            $reg[$reg_key]['image'] = $registration->image;
            $reg[$reg_key]['learner_id'] = $registration->userid;
            $reg[$reg_key]['dob'] = $registration->dob;

            $result = [];

            foreach ($bece_subjects as $sub_key => $bece_subj) {
                $result[$sub_key] = array(
                    'subject_id' => $bece_subj->id,
                    'subject_code' => $bece_subj->subject_code,
                    'subject_name' => $bece_subj->subject_name,
                    'score' => array(
                        'bece_result_id' =>  '-',
                        'ca_computed' =>  '-',
                        'ca1' => '-',
                        'ca2' =>  '-',
                        'ca3' =>  '-',
                        'exam1' =>  '-',
                        'exam2' =>  '-',
                        'exam_computed' =>  '-',
                        'total_score' =>  '-',
                        'grade' =>  '-'
                    )

                );

                $score = [];

                foreach ($registration->results as $bece_subj_reg) {
                    if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                        $score = array(
                            'bece_result_id' =>  $bece_subj_reg->id,
                            'ca_computed' =>  $bece_subj_reg->ca_computed,
                            'ca1' => $bece_subj_reg->CA1,
                            'ca2' =>  $bece_subj_reg->CA2,
                            'ca3' =>  $bece_subj_reg->CA3,
                            'exam1' =>  $bece_subj_reg->Exam1,
                            'exam2' =>  $bece_subj_reg->Exam2,
                            'exam_computed' =>  $bece_subj_reg->exam_computed,
                            'total_score' =>  $bece_subj_reg->total_score,
                            'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
                            'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
                        );
                        $result[$sub_key]['score'] = $score;

                        break;
                    }
                }
            }
            $reg[$reg_key]['results'] = $result;
        }

        $data = array(
            'registrations' => $reg,
            'subjects' => $bece_subjects,
            'school' => $school_info,
            'session' => $session
        );

        $pdf = PDF::chunkLoadView('<html-separator/>', 'new_beces.certificate', ['data' => $data]);
        return $pdf->stream('document.pdf');

        return response()->json($data);
    }
    public function update_student_bece_remark(Request $request)
    {
        $admission_id = Admission::where('session_id', $request->filters["session_id"])->where('apptype_id', 2)->first()->id;
        $beces = NewBece::where(['schools.id' => $request->filters["school_id"], 'admission_id' => $admission_id])->where('remarks', '!=', 'pass')
            ->join('users', 'users.id', 'new_beces.user_id')
            ->join('schools', 'schools.id', 'new_beces.prev_sch_id')
            ->with('results')
            ->without('prev_school')
            ->select('new_beces.*', 'users.sex as gender', 'users.fname', 'users.lname', 'users.mname', 'users.userid as learner_id')
            ->limit(1000)->get();
        // dd($beces);

        if (!$beces) {
            return response()->json(['message' => 'Not Found']);
        }

        //Get BECE Subjects
        $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
        $reg = [];
        $status = "";
        foreach ($beces as $reg_key => $registration) {

            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['fname'] = $registration->fname;
            $reg[$reg_key]['lname'] = $registration->lname;
            $reg[$reg_key]['mname'] = $registration->mname;
            $reg[$reg_key]['gender'] = $registration->gender;
            $reg[$reg_key]['subjects_taken'] = $registration->results_count;

            $result = [];
            foreach ($registration->results as $bece_subj_reg) {

                if (count($registration->results) > 0 && $bece_subj_reg->total_score) {
                    $result['score'][] = array(
                        'subject_code' => getSubjectCode($bece_subjects, $bece_subj_reg->subject_id),
                        'bece_result_id' =>  $bece_subj_reg->id,
                        'ca_computed' =>  $bece_subj_reg->ca_computed,
                        'ca1' => $bece_subj_reg->CA1,
                        'ca2' =>  $bece_subj_reg->CA2,
                        'ca3' =>  $bece_subj_reg->CA3,
                        'exam1' =>  $bece_subj_reg->Exam1,
                        'exam2' =>  $bece_subj_reg->Exam2,
                        'exam_computed' =>  $bece_subj_reg->exam_computed,
                        'total_score' =>  $bece_subj_reg->total_score,
                        'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-'
                    );
                }
            }

            if (count($result)) {
                $remark = getBeceRemarks($result);
                $status =  NewBece::where('applicant_number', $registration->applicant_number)->update([
                    'remarks' => $remark
                ]);
            }
        }

        return response()->json(['message' => 'Remark generated successfully'], 200);
    }
}
