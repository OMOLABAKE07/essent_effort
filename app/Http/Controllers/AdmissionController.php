<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\AdmissionSchoolCutOff;
use App\Models\Applicant;
use App\Models\Appointment;
use App\Models\Apptype;
use App\Models\Bece;
use App\Models\Classes;
use App\Models\Placement;
use App\Models\Registration;
use App\Models\School;
use App\Models\SchoolClassQuota;
use App\Models\SchoolType;
use App\Models\Session;
use App\Models\StateLga;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Student;
use App\Models\StudentPlacement;
use Illuminate\Support\Facades\Hash;
use App\Models\ScreeningTestApplicantPlacement;
use App\Models\Teacher;
use App\Models\ScreeningTestApplicant;
use Illuminate\Support\Facades\Http;

class AdmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $admission = Admission::without(['admissionSchoolCutoff'])
            ->with([
                'payment_schedule',
                'admission_payments.Payment_schedule.Payment_name',
                'admission_payments.Payment_schedule.Payment_revenue',
                'admission_payments.Payment_schedule.Payment_gateway'
            ])
            ->withCount('admissionSchoolCutoff')
            ->whereIn('apptype_id', [3, 4, 6, 8])
            ->orderBy('admissions.created_at', 'desc');
        // return $admission->paginate(20)
        return Inertia::render('Admission/Admin/Index', ['data' => $admission->get()]);
    }

    public function setQuota()
    {
        return Inertia::render('Admission/Admin/SetSchoolQuota');
    }

    public function getAllPaginatedAdmissions(Request $request, $fetch_type = 'paginated')
    {
        $admission = Admission::with([
            'payment_schedule',
            'admission_payments.payment_schedule.payment_name',
            'admission_payments.payment_schedule.payment_revenue',
            'admission_payments.payment_schedule.payment_gateway'
        ])
            ->without(['admissionSchoolCutoff'])->withCount('admissionSchoolCutoff')->where('apptype_id', 6);

        if ($request->has('filters.session_id') && $request->filters['session_id'] > 0) {
            $admission->where('session_id', $request->filters['session_id']);
        }

        return response()->json(['status' => true, 'data' => ($fetch_type == 'paginated') ? $admission->paginate(20) : $admission->get()]);
    }


    public function admission_bursary()
    {
        return Inertia::render('Admission/Admin/AdmissionReport');
    }

    public function admission_payment_bursary()
    {
        return Inertia::render('Admission/Admin/PaymentReport');
    }

    public function admission_ce_payment_bursary()
    {
        return Inertia::render('Admission/Admin/Ce/PaymentReport');
    }


    public function paymentHistory($user_id)
    {
        return Inertia::render('Admission/Applicants/History', ['applicant_id' => $user_id]);
    }


    public function applicants($admission_id)
    {
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('admissions.id', $admission_id)
            ->first();

        return Inertia::render('Admission/Applicants/Index', ['data' => $admission]);
    }




    public function admissions()
    {
        $state = StateLga::where('state_id', '27')->get();
        if (Auth::user()->user_type == 'school_admin') {
            $stateLga = User::join('schools', 'schools.id', 'users.school_id')
                ->where('users.id', Auth::user()->id)
                ->first()->state_lga_id;

            $state = StateLga::where('id', $stateLga)->get();
        }

        return Inertia::render('Admission/Admissions', ['lgas' => $state]);
    }


    public function admission_session()
    {
        $active_session = getActiveSessionTerm();

        if (is_null($active_session)) {
            $active_session = Session::latest('created_at')->first();
        }

        $admission = Admission::where(['session_id' => $active_session->session_id, 'status' => 'active', 'apptype_id' => 3])->first();
        if (is_null($admission)) {
            $admission = Admission::where(['session_id' => $active_session->session_id, 'apptype_id' => 1])->first();
        }

        return response()->json(['status' => true, 'data' => $admission]);
    }

    public function toggleResult(Request $request)
    {
        $admission = Admission::where(['id' => $request->admission['id']])->update([
            "is_result_uploaded" => $request->is_result_uploaded
        ]);
        return response()->json(['status' => true, 'Message' => "Admission Updated Successfully"]);
    }

    public function getSchoolInfo($lga_id)
    {
        $school = School::whereIn('school_admission_category_id', [1, 3])
            ->where('state_lga_id', $lga_id)
            ->where('status', 'active')
            ->orderBy('school_name', 'asc')->get();
        if (Auth::user()->user_type == 'school_admin') {
            $school = School::where('id', Auth::user()->school_id)
                ->get();
        }
        return $school;
    }

    public function getApplicants($school_id)
    {
        $session = Session::where('status', 'active')->first();
        $applicants = DB::table('applicants')->join('admissions', 'applicants.admission_id', '=', 'admissions.id')
            ->select('admissions.*', 'applicants.*')
            ->where('admissions.apptype_id', 1)
            ->where('admissions.session_id', $session->id)
            ->where('applicants.sch_choice_one', $school_id)
            ->orderBy('lname', 'asc')
            ->get();

        return $applicants;
    }

    public function getOpenedAdmissions($id = null)
    {

        $sesid = getActiveSessionTerm()->session_id;
        $admission = Admission::with('admission_payments')
            ->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptype_id', $id)
            // ->where('session_id', $sesid)
            ->where('admissions.status', 'active')
            // ->where('admissions.apply_status', 'active')
            ->select('sessions.*', 'admissions.*')
            ->orderBy('admissions.id', 'desc')
            ->groupBy('admissions.id')
            ->first();

        return  $admission;
    }

    public function getAdmissionClasses(Request $request, $school_type_id)
    {
        // return $school_type_id;
        // $classes = SchoolType::where('id', $request->school_type_id)->get()

        $classes = Classes::query();
        switch ($school_type_id) {
            case '1':
                $classes->where('school_type_code', 'PRY');
                break;
            case '2':
                $classes->where('school_type_code', 'J_SEC');
                break;
            case '3':
                $classes->where('school_type_code', 'S_SEC');
                break;
            default:
                $classes->whereIn('school_type_code', ['J_SEC', 'S_SEC']);
                break;
        }
        return $classes->get();
    }

    public function getBeceOpenedAdmissions($id = null)
    {
        $school_id = request()->user()->teacher->school_id;
        $admission = Admission::with('admission_payments')
            ->with('admissionSchoolCutoff', function ($query) use ($school_id) {
                $query->where('school_id', $school_id);
            })
            ->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptype_id', $id)
            ->where('admissions.status', 'active')
            ->select('sessions.*', 'admissions.*')
            ->orderBy('admissions.id', 'desc')
            ->groupBy('admissions.id')
            ->first();

        return  $admission;
    }


    public function accept_offer_bulk(Request $request)
    {

        DB::table("applicants")
            ->join("admission_school_cut_offs", function ($join) {
                $join->on('applicants.admission_id', '=', 'admission_school_cut_offs.admission_id')
                    ->on('applicants.sch_choice_one', '=',  'admission_school_cut_offs.school_id');
            })
            ->join('admissions', 'admission_school_cut_offs.admission_id', 'admissions.id')
            ->where('applicants.admission_id', '=', 3)
            ->where('applicants.ce_score', '>=', 30)
            ->where('applicants.ce_score', '>=', 'admission_school_cut_offs.cutoff')->orderBy('applicants.created_at')
            ->chunk(500, function ($applicants) {
                foreach ($applicants as $applicant) {
                    DB::transaction(function () use ($applicant) {
                        // check if student exist
                        // dd($request->all());
                        $user = null;
                        if (!empty($applicant->learner_id)) {
                            $user = User::where('userid', $applicant->learner_id)->first();
                        }

                        if (!$user) {
                            $user = User::create([
                                'fname' => $applicant->fname,
                                'lname' => $applicant->lname,
                                'mname' => $applicant->mname,
                                'sex' => $applicant->gender,
                                // 'userid' => ($request->learner_id) ,
                                'image' =>   $applicant->image,
                                'dob' => $applicant->dob,
                                'lga_id' => $applicant->lga_id,
                                'address' => $applicant->address,
                                'email_verified_at' => Carbon::now(),
                                'password' => Hash::make('12345678'),
                                'user_type_id' => 4
                            ]);

                            $student = Student::firstOrNew([
                                'user_id' => $user->id,
                                'entry_session_id' => $applicant->session_id
                            ]);
                        } else {
                            $student = Student::firstOrNew([
                                'user_id' => $user->id,
                                'entry_session_id' => $applicant->session_id
                            ]);
                        }

                        $student->school_id = $applicant->sch_choice_one;
                        $student->status = 'active';
                        $student->save();

                        generate_student_number($applicant->sch_choice_one);

                        // accept
                        Applicant::where('form_number',  $applicant->form_number)->update([
                            'admitted_school_id' => $applicant->sch_choice_one,
                            'is_accepted' => 'yes',
                        ]);

                        // add record to placement
                        $studentPlacement = StudentPlacement::firstOrNew([
                            'session_id' => $applicant->session_id,
                            'user_id' => $user->id
                        ]);
                        // Insert user records to db using first or new

                        $studentPlacement->user_id = $user->id;
                        $studentPlacement->primary_school_id = $applicant->prev_sch_id ? $applicant->prev_sch_id : $applicant->sch_choice_one;
                        $studentPlacement->school_placed = $applicant->sch_choice_one;
                        $studentPlacement->save();

                        Applicant::where('form_number', $applicant->form_number)->update([
                            'admitted_school_id' => $applicant->sch_choice_one,
                            // 'sch_choice_one' => $request->new_school_id,
                            'is_accepted' => 'yes',
                        ]);
                    });
                }
            });




        return true;
    }

    public function accept_offer(Request $request)
    {
        DB::transaction(function () use ($request) {
            // check if student exist

            $user = null;
            if (!empty($request->learner_id)) {
                $user = User::where('userid', $request->learner_id)->first();
            }
            if (!$user) {
                $user = User::create([
                    'fname' => $request->fname,
                    'lname' => $request->lname,
                    'mname' => $request->mname,
                    'sex' => $request->gender,
                    // 'userid' => ($request->learner_id) ,
                    'image' =>   $request->image,
                    'dob' => $request->dob,
                    'lga_id' => $request->lga_id,
                    'address' => $request->address,
                    'email_verified_at' => Carbon::now(),
                    'password' => Hash::make('12345678'),
                    'user_type_id' => 4
                ]);

                $student = Student::firstOrNew([
                    'user_id' => $user->id,
                    'entry_session_id' => $request->admission['session_id']
                ]);
            } else {
                $student = Student::firstOrNew([
                    'user_id' => $user->id
                ]);
            }

            $student->school_id = $request->sch_choice_one;
            $student->status = 'active';
            $student->save();
            generate_student_number($request->sch_choice_one);

            // accept
            Applicant::where('form_number',  $request->form_number)->update([
                'admitted_school_id' => $request->sch_choice_one,
                'is_accepted' => 'yes',
            ]);

            // add record to placement
            $studentPlacement = ScreeningTestApplicantPlacement::firstOrNew([
                'user_id' => $user->id,
                'admission_id' => $request->admission['id']
            ]);
            // Insert user records to db using first or new

            $studentPlacement->user_id = $user->id;
            $studentPlacement->prev_school_id = $request->prev_sch_id ? $request->prev_sch_id : $request->sch_choice_one;
            $studentPlacement->school_placed = $request->sch_choice_one;
            $studentPlacement->save();

            Applicant::where('form_number', $request->form_number)->update([
                'admitted_school_id' => $request->sch_choice_one,
                // 'sch_choice_one' => $request->new_school_id,
                'is_accepted' => 'yes',
            ]);
        });

        return true;
    }

    public function check_if_paid(Request $request)
    {
        $data = Transaction::where([
            'transactionable_type' => Applicant::class,
            'transactionable_id' => $request->id,
            'status' => 'approved',
            'gateway_type' => 'creditpay',
            'amount' => 500
        ])->first();

        if ($data) {
            return response()->json(['status' => true, 'data' => $data]);
        }


        return response()->json(['status' => false, 'message' => "Please Make Payment to Proceed with your action", 'data' => $this->make_payment_ce($request->all())], 500);
    }

    public function check_status(Request $request)
    {
        $applicant = Applicant::where('form_number', $request->form_number)->first();

        $data = Transaction::where([
            'transactionable_type' => Applicant::class,
            'transactionable_id' => $applicant->id,
            'gateway_type' => 'creditpay',
            'amount' => 500
        ])->where('status', '!=', 'approved')->get();
        if (count($data)) {
            foreach ($data as $key => $value) {
                $record = Transaction::where('transaction_reference_id', $value->transaction_reference_id)->first();
                $payment = $this->verifyAutocreditPayment($record);
                $status = $payment['status'] ?? false;

                if ($status == 'success') {
                    $record->status = 'approved';
                    $record->amount = $payment["data"]['amount'] ?? 500;
                } else {
                    $record->status = "DECLINED";
                    $record->amount = 0.0;
                }
                $record->raw_response = $payment;
                $record->save();
            }

            return response()->json(['status' => false, 'message' => "Payment Updated"], 200);
        } else {
            return response()->json(['status' => false, 'message' => "No Payment made yet"], 500);
        }
    }

    private function verifyAutocreditPayment($data)
    {
        $transref = $data['transaction_reference_id'];
        $private_key = config('autocredit.keys.private');
        $url = config('autocredit.url.creditpay') . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref";
        $response = Http::get($url);
        return $response->json();
    }


    public function make_payment_ce($request)
    {
        #create a record in the transaction table
        $transaction_reference_id = Str::random(12) . time();

        $transaction = new Transaction([
            'transaction_reference_id' => $transaction_reference_id,
            'user_id' => Auth::id(),
            'amount' => config('autocredit.amount'),
            'gateway_type' => 'creditpay',
            'transaction_date' => Carbon::now()
        ]);

        $app = Applicant::where('id', $request['id'])->first();

        $app->transactions()->save($transaction);

        $data = [];
        $data['application_id'] = $request['id'];
        $data['request_id'] =  $transaction_reference_id;
        $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/payment/pay/callback_home";
        $data['customer_email'] = $request['form_number'] . '@edutams.net';
        $data['customer_phone'] = Auth::user()->phone;
        $data['customer_id'] = $request['id'];
        $data['amount'] = config('autocredit.amount');
        $data['customer_fname'] = $app->fname;
        $data['customer_lname'] = $app->lname;
        $data['pay_type'] = "Screening Test|" . $app->lname . "|" . $app->fname . "|" . $app->amount;
        $data['public_key'] = config('autocredit.keys.public');
        $data['private_key'] = config('autocredit.keys.private');
        $data['school_key'] = config('autocredit.keys.merchant_id');
        $data['school_rev_code'] = config('autocredit.keys.school_rev_code');
        $data['reserve_rev_code'] = config('autocredit.keys.reserve_rev_code');
        $data['ministry_rev_code'] = config('autocredit.keys.ministry_rev_code');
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
        // return view('test',['data'=> $data]);

    }

    private function get_payment_status($transref, $private_key)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => env('AUTO_CREDIT_URL2', 'http://autocredit.cc') . "/payments/$transref?token=$private_key",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));

        $response = curl_exec($curl);
        $result = json_decode($response, true);

        //$transid = $result['data']['transid'];
        $status = $result['status'] ?? false;
        // $previous_units = SmsSubscription::where('sub_school_id', $this->subschool_id)->first()->sms_units;
        if ($status == 'success') {


            $data = PaymentTransaction::where([
                'bulk_transaction_id' => $transref,
                'tenant_id' => tenant('id'),
                'payment_revenue_head_id' => 1
            ])
                ->update([
                    'trans_status' => 'approved',
                    'trans_response' => $response
                ]);
            $data = PaymentTransaction::where([
                'bulk_transaction_id' => $transref,
                'tenant_id' => tenant('id'),
                'payment_revenue_head_id' => 1
            ])->select('user_id')->get()->toArray();
            $studentIds = array_column($data, "user_id");

            $dataUpdate = DataUpdate::whereIn('id', $studentIds)->update([
                'has_paid' => 'yes'
            ]);
        } else if ($status == false) {
            return PaymentTransaction::where([
                'bulk_transaction_id' => $transref,
                'tenant_id' => tenant('id'),
                'payment_revenue_head_id' => 1
            ])
                ->update([
                    'trans_status' => 'failed',
                    'trans_response' => $response
                ]);

            return response('Action not successful', 500);
        } else {

            return DataUpdateTransaction::where('bulk_transaction_id', $transref)
                ->update([
                    'trans_status' => 'pending',
                    'trans_response' => $response
                ]);
        }
        curl_close($curl);

        return true;
    }

    public function getOpenedTransferAdmissions()
    {
        $ses = getActiveSessionTerm()->session_id;
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptype_name', 'Transfer')
            ->where('admissions.status', 'active')
            // ->where('admissions.apply_status', 'active')
            ->select('sessions.*', 'admissions.*')
            ->groupBy('admissions.id')
            ->get();

        return  $admission;
    }

    public function getActiveAdmissions()
    {
        $activeSes = getActiveSessionTerm();
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('sessions.id', $activeSes->session_id)

            ->where('admissions.status', 'active')
            // ->where('admissions.apply_status', 'active')
            ->select('sessions.*', 'admissions.*', 'admissions.id as id')
            ->groupBy('admissions.id')
            ->get();
        return  $admission;
    }

    public function getBeceAdmissions()
    {
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptypes.apptype_name', 'BECE')
            ->select('sessions.*', 'admissions.*', 'admissions.id as id')
            ->groupBy('admissions.id')
            ->orderBy('sessions.id', 'DESC')
            ->orderBy('admissions.status', 'asc')
            ->get();
        return  $admission;
    }

    public function getActiveCeAdmissions()
    {
        $activeSes = getActiveSessionTerm();
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('sessions.id', '>=', $activeSes->session_id)
            ->where('apptypes.apptype_name', '>=', "Screening Test")

            ->where('admissions.status', 'active')
            // ->where('admissions.apply_status', 'active')
            ->select('sessions.*', 'admissions.*')
            ->groupBy('admissions.id')
            ->get();
        return  $admission;
    }

    public function getAdmissionAnalytics(Request $request, $admission_id)
    {
        $active =  getActiveSessionTerm()->session_id;
        $where = "";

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
            if (!is_null($request->input('filters.school_id'))) {
                $where .= " AND s.id = '" . $request->input('filters.school_id') . "'";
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

        $adm = Admission::join('apptypes as ap', 'ap.id', 'admissions.apptype_id')
            ->where('admissions.id', $admission_id)->first();

        if ($adm->apptype_name == 'BECE') {
            $schools_count = DB::select(
                "SELECT s.school_category, count(DISTINCT(s.id)) as school_count,
                count(b.id) as tot_std FROM bece b
                JOIN schools s on s.id = b.prev_sch_id
                JOIN admissions a on a.id = b.admission_id
                where a.session_id = $active $where GROUP BY s.school_category"
            );

            $transaction = DB::select("
                        SELECT SUM(t.amount) as transaction_amount FROM `bece` b
                        JOIN schools s on s.id = b.prev_sch_id
                        JOIN `transactions` t on b.id = t.transactionable_id
                        JOIN admissions a on a.id = b.admission_id
                        WHERE t.status = 'approved' AND a.session_id = $active $where;
            ");
        }

        if ($adm->apptype_name == 'Screening Test') {
            $schools_count = DB::select(
                "SELECT s.school_category, count(DISTINCT(s.id)) as school_count,
                count(ap.id) as tot_std FROM applicants ap
                JOIN schools s on s.id = ap.prev_sch_id
                JOIN admissions a on a.id = ap.admission_id
                where a.session_id = $active $where GROUP BY s.school_category"
            );

            $transaction = DB::select("
                        SELECT SUM(t.amount) as transaction_amount FROM `applicants` b
                        JOIN schools s on s.id = b.prev_sch_id
                        JOIN `transactions` t on b.id = t.transactionable_id
                        JOIN admissions a on a.id = b.admission_id
                        WHERE t.status = 'approved' AND a.session_id = $active $where;
            ");
        }
        $tot_school = 0;
        $tot_student = 0;
        $private_school = 0;
        $public_school = 0;
        $public_student = 0;
        $private_student = 0;

        // serialize data
        if (isset($schools_count)) {
            foreach ($schools_count as $key => $value) {
                if ($value->school_category == 'private') {
                    $private_school = $value->school_count;
                    $private_student = $value->tot_std;
                }
                if ($value->school_category == 'public') {
                    $public_school = $value->school_count;
                    $public_student = $value->tot_std;
                }
                $tot_school  += $value->school_count;
                $tot_student  += $value->tot_std;
            }
        }

        $data = [
            'total_school' =>  $tot_school,
            'total_student' =>  $tot_student,
            'private_school' =>  $private_school,
            'private_student' =>  $private_student,
            'public_school' =>  $public_school,
            'public_student' =>  $public_student,
            'amount' =>  $transaction[0]->transaction_amount ?? 0,
        ];
        return response()->json(['status' => true, 'data' =>  $data]);
    }

    public function getCeAdmissionAnalytics(Request $request, $admission_id)
    {
        $active =  getActiveSessionTerm()->session_id;
        $where = "";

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
            if (!is_null($request->input('filters.school_id'))) {
                $where .= " AND s.id = '" . $request->input('filters.school_id') . "'";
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

        $adm = Admission::join('apptypes as ap', 'ap.id', 'admissions.apptype_id')
            ->where('admissions.id', $admission_id)
            ->where('admissions.status', 'active')
            ->first();
        $schools_count = DB::select(
            "SELECT s.school_category, count(DISTINCT(s.id)) as school_count,
                count(ap.id) as tot_std FROM applicants ap
                JOIN schools s on s.id = ap.prev_sch_id
                JOIN admissions a on a.id = ap.admission_id
                where a.session_id = $adm->session_id $where GROUP BY s.school_category"
        );

        $transaction = DB::select("
                        SELECT SUM(t.amount) as transaction_amount FROM applicants ap
                        JOIN admissions a on a.id = ap.admission_id
                        JOIN transactions t on ap.id = t.transactionable_id
                        WHERE t.status = 'approved' AND a.id = $admission_id;
            ");
        $tot_school = 0;
        $tot_student = 0;
        $private_school = 0;
        $public_school = 0;
        $public_student = 0;
        $private_student = 0;

        // serialize data
        if (isset($schools_count)) {
            foreach ($schools_count as $key => $value) {
                if ($value->school_category == 'private') {
                    $private_school = $value->school_count;
                    $private_student = $value->tot_std;
                }
                if ($value->school_category == 'public') {
                    $public_school = $value->school_count;
                    $public_student = $value->tot_std;
                }
                $tot_school  += $value->school_count;
                $tot_student  += $value->tot_std;
            }
        }

        $data = [
            'total_school' =>  $tot_school,
            'total_student' =>  $tot_student,
            'private_school' =>  $private_school,
            'private_student' =>  $private_student,
            'public_school' =>  $public_school,
            'public_student' =>  $public_student,
            'amount' =>  $transaction[0]->transaction_amount ?? 0,
        ];
        return response()->json(['status' => true, 'data' =>  $data]);
    }

    // select COUNT(schools.id) as total_schools,
    // COUNT(bece.id) as total_student_reg,
    // SUM(IF(schools.school_category = 'private', 1, null)) as total_private,
    // SUM(IF(schools.school_category = 'public', 1, null)) as total_public,
    // SUM(IF(bece.is_paid = 'yes', 1, null)) as total_student_paid,
    // SUM(IF(bece.is_paid = 'no', 1, null)) as total_student_not_paid,
    // SUM(t.amount) as total_amount_paid from `bece` inner join `admissions` on `admissions`.`id` = `bece`.`admission_id` inner join `schools` on `schools`.`id` = `bece`.`prev_sch_id` inner join `transactions` as `t` on `t`.`transactionable_id` = `bece`.`id`
    // where (`t`.`status` = 'approved' and `bece`.`admission_id` = 4 and `admissions`.`session_id` = 7);

    public function getTransferAdmissions($app_type)
    {
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptype_name', $app_type)
            ->where('admissions.status', 'active')
            ->select('sessions.*', 'admissions.*', 'apptypes.*', 'admissions.id as id')
            ->groupBy('admissions.id')
            ->first();
        return  $admission;
    }


    public function getApplicantDetails($leaners_id)
    {
        $user = User::with('userGuardian')->join('students as s', 's.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 's.school_id')
            ->where('users.userid', $leaners_id)
            ->select('sch.address as school_address', 'sch.*', 'users.*', 's.*')
            ->first();
        if (blank($user)) return response()->json('User not found', 405);
        $appointMent = Appointment::with('user')->where(['school_id' => $user->school_id])->latest()->first();
        $user->prev_sch_head_teacher = ($appointMent) ? $appointMent->user->lname . ' ' . $appointMent->user->fname . ' ' . $appointMent->user->mname : '';

        return $user;
    }

    public function getApplicantDetailScreening($leaners_id)
    {
        $active_session =  getActiveSessionTerm();
        $u = User::where('userid', $leaners_id)->first();
        if (empty($u)) {
            return response()->json('User does not exist on OGSERA platform', 405);
        }
        $user = Registration::without(['class_school', 'subjects', 'session_term'])
            ->join('schools', 'schools.id', 'registrations.school_id')
            ->join('users', 'registrations.user_id', 'users.id')
            ->join('students as s', 's.user_id', 'users.id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->where('session_term_id', $active_session->id)
            ->where('users.userid', $leaners_id)
            ->whereIn('classes.id', [5, 6, 7, 8, 9, 10, 12, 13, 14, 15])
            ->first();
        if (blank($user)) return response()->json(
            "User with the id $leaners_id provided already exist. However the learner is currently not in PRY1 - 6, JSS2 or JSS3, SS1 or SS2",
            405
        );
        $appointMent = Appointment::with('user')->where(['school_id' => $user->school_id])->latest()->first();
        $user->prev_sch_head_teacher = ($appointMent) ? $appointMent->user->lname . ' ' . $appointMent->user->fname . ' ' . $appointMent->user->mname : '';

        return $user;
    }
    public function getApplicantDetailTransfer($leaners_id)
    {
        $active_session =  getActiveSessionTerm();
        $u = User::where('userid', $leaners_id)->first();
        if (empty($u)) {
            return response()->json('User does not exist on OGSERA platform', 405);
        }
        $user = Registration::without(['class_school', 'subjects', 'session_term'])
            ->join('schools', 'schools.id', 'registrations.school_id')
            ->join('users', 'registrations.user_id', 'users.id')
            ->join('students as s', 's.user_id', 'users.id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->where('session_term_id', $active_session->id)
            ->where('users.userid', $leaners_id)
            ->where('users.userid', $leaners_id)
            ->whereIn('classes.id', [5, 6, 7, 8, 9, 11, 12, 13, 14, 15])
            ->first();
        if (blank($user)) return response()->json(
            "User with the id $leaners_id provided already exist. However the learner is currently not in PRY1 - 5, JSS2 - JSS3, SS1 or SS2",
            500
        );
        $appointMent = Appointment::with('user')->where(['school_id' => $user->school_id])->latest()->first();
        $user->prev_sch_head_teacher = ($appointMent) ? $appointMent->user->lname . ' ' . $appointMent->user->fname . ' ' . $appointMent->user->mname : '';

        return $user;
    }

    public function getApplicantDetailsForPublic($leaners_id, $session_id)
    {
        $adm = Admission::without(['admissionSchoolCutoff'])
            ->where('session_id', $session_id)
            ->where('apptype_id', 5)
            ->first();
        if (empty($adm)) {
            return response()->json(['message' => 'ERROR GETTING PLACEMENT ADMISSION'], 207);
        }
        $in_placement = ScreeningTestApplicantPlacement::join('users as u', 'u.id', 'screening_test_applicant_placements.user_id')
            ->where(['u.userid' => $leaners_id, 'screening_test_applicant_placements.admission_id' => $adm->id])
            ->exists();
        if (!$in_placement) {
            return response()->json(['message' => 'You do not have an active school placement. Check with your school head'], 207);
        }
        $user = User::with(['userGuardian'])->join('students as s', 's.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 's.school_id')
            ->where('users.userid', $leaners_id)
            // ->where('sch.school_category', 'public')
            ->select('sch.address as school_address', 'sch.*', 'users.*', 's.*')
            ->first();
        if (blank($user)) return response()->json('User not found', 405);
        $appointMent = Appointment::with('user')->where(['school_id' => $user->school_id])->latest()->first();
        $user->prev_sch_head_teacher = ($appointMent) ? $appointMent->user->lname . ' ' . $appointMent->user->fname . ' ' . $appointMent->user->mname : '';

        return $user;
    }
    //

    public function getAppType()
    {
        $apptype = Apptype::select('id', 'apptype_name', 'status')->get();
        return  $apptype;
    }

    public function getCeAdmissions()
    {
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('apptype_id', 1)->get();
        return  $admission;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $this->validate($request, [
            'admission_name' => 'required',
            'session_id' => 'required ',
            'app_types_id' => 'required ',
            'status' => 'required',
            'apply_status' => 'required',
            'amount' => 'required',
            'exam_date_and_time' => 'required',
            'resumption_date_and_time' => 'sometimes',
            'school_type' => 'required'
        ]);

        $admission = Admission::create([
            'admission_name' => $request->input('admission_name'),
            'session_id' => $request->input('session_id'),
            'apptype_id' => $request->input('app_types_id'),
            'status' => $request->input('status'),
            'apply_status' => $request->input('apply_status'),
            'amount' => $request->input('amount'),
            'cut_off' => $request->input('cut_off'),
            'exam_date_and_time' => $request->input('exam_date_and_time'),
            'resumption_date_and_time' => $request->input('resumption_date_and_time'),
            'school_type' => $request->input('school_type')
        ]);
        if ($admission) {
            return response()->json(['message' => 'Admission Created successfully']);
        }

        return response()->json(['error' => 'Error Creating Session']);
    }


    public function update(Request $request)
    {
        $request->validate([
            'admission_name' => 'required',
            'session_id' => 'required',
            'apptype_id' => 'required',
            'status' => 'required',
            'apply_status' => 'required',
            'amount' => 'required',
            'exam_date_and_time' => 'required',
            'resumption_date_and_time' => 'sometimes'
        ]);
        $batch  = Admission::where('id', $request->id);
        $batch->update([
            'admission_name' => $request->admission_name,
            'session_id' => $request->session_id,
            'apptype_id' => $request->apptype_id,
            'status' => $request->status,
            'apply_status' => $request->apply_status,
            'amount' => $request->amount,
            'cut_off' => $request->cut_off,
            'exam_date_and_time' => $request->exam_date_and_time,
            'resumption_date_and_time' => $request->resumption_date_and_time

        ]);
        return response()->json(['message' => "Admission Successfully Updated!!!"], 200);
    }



    public function apply()
    {
        return Inertia::render('Admission/Apply/Apply');
    }
    public function technical_application()
    {
        return Inertia::render('Admission/Apply/TechnicalScreeningTestApply');
    }

    public function transfer()
    {
        return Inertia::render('Admission/Applications/Transfer');
    }

    public function placement()
    {
        return Inertia::render('Admission/Applications/Placement');
    }

    public function admission_info(Request $request)
    {
        return Admission::join('apptypes as ap', 'ap.id', 'admissions.apptype_id')
            ->join('sessions as s', 's.id', 'admissions.session_id')
            ->select('admissions.*')
            ->where('apptype_name', $request->adm_type)
            ->where('apply_status', 'active')
            ->orderBy('id', 'desc')->first();
    }

    public function admission_cutt_off_info($admission_id)
    {

        $admission = Admission::without(['admissionSchoolCutoff'])->where('id', $admission_id)->first();
        $applicabel_schools = AdmissionSchoolCutOff::join('admissions as a', 'admission_school_cut_offs.admission_id', 'a.id')
            ->join('schools as s', 's.id', '=', 'admission_school_cut_offs.school_id')
            ->join('sessions', 'sessions.id', 'a.session_id')
            ->join('placement_quotas as pq', function ($join) {
                $join->on('pq.school_id', '=', 'admission_school_cut_offs.school_id')
                    ->on('pq.session_id', '=', 'a.session_id');
            })

            ->leftJoin('screening_test_applicants as sta', function ($join) {
                $join->on('sta.admission_id', '=', 'admission_school_cut_offs.admission_id')
                    ->on('sta.sch_choice_one', '=', 'admission_school_cut_offs.school_id')
                    ->orOn('sta.admitted_school_id', '=', 'admission_school_cut_offs.school_id');
            })
            ->select('session_name', DB::raw("s.state_lga_id, s.school_name, s.school_code, admission_school_cut_offs.admission_id, a.status, a.apply_status,a.is_result_uploaded, admission_school_cut_offs.cutoff, pq.quota, admission_school_cut_offs.id, admission_school_cut_offs.school_id,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.sch_choice_one = admission_school_cut_offs.school_id THEN 1 ELSE 0 END) AS tot_apply,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff AND sta.sch_choice_one = admission_school_cut_offs.school_id THEN 1 ELSE 0 END) AS tot_passed,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one = sta.admitted_school_id   THEN 1 ELSE 0 END) AS tot_admitted_without_change,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one != sta.admitted_school_id   THEN 1 ELSE 0 END) AS tot_admitted_by_change,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) tot_admitted,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id IS NULL  AND sta.sch_choice_one = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) yet_to_admit"))
            ->where('admission_school_cut_offs.admission_id', $admission_id)
            ->groupBy('admission_school_cut_offs.school_id')->orderBy('s.school_name', 'asc')->get();

        $tot_quota = 0;

        foreach ($applicabel_schools as $appSch) {
            $tot_quota += $appSch->quota;
        }


        $analytics = AdmissionSchoolCutOff::join('admissions as a', 'admission_school_cut_offs.admission_id', 'a.id')
            ->join('schools as s', 's.id', '=', 'admission_school_cut_offs.school_id')
            ->join('sessions', 'sessions.id', 'a.session_id')
            ->join('placement_quotas as pq', function ($join) {
                $join->on('pq.school_id', '=', 'admission_school_cut_offs.school_id')
                    ->on('pq.session_id', '=', 'a.session_id');
            })

            ->leftJoin('screening_test_applicants as sta', function ($join) {
                $join->on('sta.admission_id', '=', 'admission_school_cut_offs.admission_id')
                    ->on('sta.sch_choice_one', '=', 'admission_school_cut_offs.school_id')
                    ->orOn('sta.admitted_school_id', '=', 'admission_school_cut_offs.school_id');
            })->leftJoin('users as u', 'u.id', 'sta.user_id')
            ->select(DB::raw("s.state_lga_id, s.school_name, s.school_code, admission_school_cut_offs.admission_id, a.status, a.apply_status,a.is_result_uploaded, admission_school_cut_offs.cutoff, pq.quota as tot_quota, admission_school_cut_offs.id, admission_school_cut_offs.school_id,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.sch_choice_one = admission_school_cut_offs.school_id THEN 1 ELSE 0 END) AS tot_apply,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.sch_choice_one = admission_school_cut_offs.school_id AND u.sex ='male' THEN 1 ELSE 0 END) AS tot_apply_male,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.sch_choice_one = admission_school_cut_offs.school_id AND u.sex ='female' THEN 1 ELSE 0 END) AS tot_apply_female,

                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff AND sta.sch_choice_one = admission_school_cut_offs.school_id THEN 1 ELSE 0 END) AS tot_passed,

                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one = sta.admitted_school_id   THEN 1 ELSE 0 END) AS tot_admitted_without_change,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one = sta.admitted_school_id AND u.sex ='male'   THEN 1 ELSE 0 END) AS tot_admitted_without_change_male,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one = sta.admitted_school_id AND u.sex ='female'  THEN 1 ELSE 0 END) AS tot_admitted_without_change_female,


                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one != sta.admitted_school_id   THEN 1 ELSE 0 END) AS tot_admitted_by_change,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one != sta.admitted_school_id  AND u.sex ='male'   THEN 1 ELSE 0 END) AS tot_admitted_by_change_male,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one != sta.admitted_school_id  AND u.sex ='female'   THEN 1 ELSE 0 END) AS tot_admitted_by_change_female,

                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) tot_admitted,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id IS NULL  AND sta.sch_choice_one = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) yet_to_admit"))
            ->where('admission_school_cut_offs.admission_id', $admission_id)
            ->orderBy('s.school_name', 'asc')->groupBy('admission_school_cut_offs.admission_id')->first();



        return Inertia::render('Admission/Apply/SchoolCutOff', ['data' => $applicabel_schools, 'analytics' => $analytics, 'tot_quota' => $tot_quota]);
    }

    public function admission_result($admission_id, $school_id)
    {

        $school_info = School::join('admission_school_cut_offs', 'admission_school_cut_offs.school_id', 'schools.id')
            ->join('admissions as a', 'admission_school_cut_offs.admission_id', 'a.id')
            ->join('sessions', 'sessions.id', 'a.session_id')
            ->where(['schools.id' => $school_id, 'admission_id' => $admission_id])->first();

        $student = ScreeningTestApplicant::with("admission")->join('users', 'users.id', 'screening_test_applicants.user_id');
        if (request()->type == 'tot_passed') {
            $student->join('admission_school_cut_offs', function ($join) use ($request) {
                $join->on('screening_test_applicants.admission_id', 'admission_school_cut_offs.admission_id')
                    ->on('screening_test_applicants.sch_choice_one', 'admission_school_cut_offs.school_id')
                    ->on('screening_test_applicants.ce_score', '>=', 'admission_school_cut_offs.cutoff');
            });
        }

        $student->where(['screening_test_applicants.admission_id' => $admission_id, 'sch_choice_one' => $school_id]);

        //  if(isset(request()->check) && request()->check != ""){
        //      try{


        //      }catch(\Exception $e){
        //          return $e->getMessage();
        //      }

        // }

        $analytics = AdmissionSchoolCutOff::join('admissions as a', 'admission_school_cut_offs.admission_id', 'a.id')
            ->join('schools as s', 's.id', '=', 'admission_school_cut_offs.school_id')
            ->join('sessions', 'sessions.id', 'a.session_id')
            ->join('placement_quotas as pq', function ($join) {
                $join->on('pq.school_id', '=', 'admission_school_cut_offs.school_id')
                    ->on('pq.session_id', '=', 'a.session_id');
            })

            ->leftJoin('screening_test_applicants as sta', function ($join) {
                $join->on('sta.admission_id', '=', 'admission_school_cut_offs.admission_id')
                    ->on('sta.sch_choice_one', '=', 'admission_school_cut_offs.school_id')
                    ->orOn('sta.admitted_school_id', '=', 'admission_school_cut_offs.school_id');
            })->leftJoin('users as u', 'u.id', 'sta.user_id')
            ->select(DB::raw("s.state_lga_id, s.school_name, s.school_code, admission_school_cut_offs.admission_id, a.status, a.apply_status,a.is_result_uploaded, admission_school_cut_offs.cutoff, pq.quota as tot_quota, admission_school_cut_offs.id, admission_school_cut_offs.school_id,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.sch_choice_one = admission_school_cut_offs.school_id THEN 1 ELSE 0 END) AS tot_apply,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.sch_choice_one = admission_school_cut_offs.school_id AND u.sex ='male' THEN 1 ELSE 0 END) AS tot_apply_male,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.sch_choice_one = admission_school_cut_offs.school_id AND u.sex ='female' THEN 1 ELSE 0 END) AS tot_apply_female,

                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff AND sta.sch_choice_one = admission_school_cut_offs.school_id THEN 1 ELSE 0 END) AS tot_passed,

                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one = sta.admitted_school_id   THEN 1 ELSE 0 END) AS tot_admitted_without_change,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one = sta.admitted_school_id AND u.sex ='male'   THEN 1 ELSE 0 END) AS tot_admitted_without_change_male,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one = sta.admitted_school_id AND u.sex ='female'  THEN 1 ELSE 0 END) AS tot_admitted_without_change_female,


                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one != sta.admitted_school_id   THEN 1 ELSE 0 END) AS tot_admitted_by_change,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one != sta.admitted_school_id  AND u.sex ='male'   THEN 1 ELSE 0 END) AS tot_admitted_by_change_male,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one != sta.admitted_school_id  AND u.sex ='female'   THEN 1 ELSE 0 END) AS tot_admitted_by_change_female,

                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) tot_admitted,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id IS NULL  AND sta.sch_choice_one = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) yet_to_admit"))
            ->where(['admission_school_cut_offs.admission_id' => $admission_id, 'admission_school_cut_offs.school_id' => $school_id])
            ->orderBy('s.school_name', 'asc')->groupBy('admission_school_cut_offs.school_id')->first();


        return Inertia::render('Admission/Apply/ScreeningTestResult', ['data' => $student->orderBy('users.lname', 'asc')->get(), 'analytics' => $analytics, 'school' => $school_info]);
    }

    public function getAdmissions($session_id = null)
    {
        if ($session_id > 0) {
            $adm_session_id = $session_id;
        } else {
            $adm_session_id = getActiveSessionTerm()->session_id;
        }
        $admission = Admission::join('apptypes as ap', 'ap.id', 'admissions.apptype_id')
            ->join('sessions as s', 's.id', 'admissions.session_id')
            ->where('apptype_name', '!=', "BECE")
            ->where('ap.id', '!=', 5)
            ->where('admissions.status', "active")

            ->select('admissions.*', 'ap.apptype_name')
            ->where('session_id', $adm_session_id)
            ->orderBy('apptype_name', 'asc')->get();
        $countStd = [];
        foreach ($admission as $key => $adm) {
            $countStudent = 0;
            // if(Auth::user()->user_type_id)
            // dd(Auth::user()->userid);
            $user_user = Auth::user();
            if ($user_user->user_type_id == 4) {
                if ($user_user->userid != null) {
                    $countStudent = Applicant::where([
                        'admission_id' => $adm->id,
                        'learner_id' => $user_user->userid
                    ])->count();
                }
            }

            if (5 || 6 == $user_user->user_type_id) {
                $countStudent = Applicant::where([
                    'admission_id' => $adm->id,
                    'agent_user_id' => Auth()->user()->id
                ])->count();
            }

            $countStd[$adm->admission_name] = $countStudent;
        }
        return  response()->json(['admissions' => $admission, 'stdCount' => $countStd], 200);
    }
    public function getParticularAdmission($session_id = null, Request $request)
    {
        if ($session_id > 0) {
            $adm_session_id = $session_id;
        } else {
            $adm_session_id = getActiveSessionTerm()->session_id;
        }
        $admission = Admission::join('apptypes as ap', 'ap.id', 'admissions.apptype_id')
            ->join('sessions as s', 's.id', 'admissions.session_id')
            ->where('apptype_name', '!=', "BECE")
            ->where('ap.id', '!=', 5)
            ->where('admissions.status', "active")

            ->select('admissions.*', 'ap.apptype_name')
            ->where(['session_id' => $adm_session_id])
            ->whereIn('apptype_id', $request->apptype_id)
            ->orderBy('apptype_name', 'asc')->get();
        $countStd = [];
        foreach ($admission as $key => $adm) {
            $countStudent = 0;
            // if(Auth::user()->user_type_id)
            // dd(Auth::user()->userid);
            $user_user = Auth::user();
            if ($user_user->user_type_id == 4) {
                if ($user_user->userid != null) {
                    $countStudent = Applicant::where([
                        'admission_id' => $adm->id,
                        'learner_id' => $user_user->userid
                    ])->count();
                }
            }

            if (5 || 6 == $user_user->user_type_id) {
                $countStudent = Applicant::where([
                    'admission_id' => $adm->id,
                    'agent_user_id' => Auth()->user()->id
                ])->count();
            }

            $countStd[$adm->admission_name] = $countStudent;
        }
        return  response()->json(['admissions' => $admission, 'stdCount' => $countStd], 200);
    }



    function getApplicableSchools(Request $request, $admission_id)
    {
        $schools = School::leftjoin('admission_school_cut_offs', function ($join) use ($admission_id) {
            $join->on('schools.id', '=', 'admission_school_cut_offs.school_id')
                ->where('admission_id', '=', $admission_id);
        })
            ->select('schools.*', 'admission_school_cut_offs.id as asco_id', 'admission_school_cut_offs.cutoff')
            ->orderBy('schools.school_name', 'asc');

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $schools->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $schools->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }
        if (request()->has('filter')) {
            if (!is_null(request()->input('filter.school_type'))) {
                $schools->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.lga'))) {
                $schools->where('schools.state_lga_id', request()->input('filter.lga'));
            }
            if (!is_null(request()->input('filter.schools'))) {
                $schools->where('schools.id', request()->input('filter.schools'));
            }
            if (!is_null(request()->input('filter.school_type'))) {
                $schools->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.categories'))) {
                $schools->where('schools.school_category', strtolower(request()->input('filter.categories')));
            }
            if (!is_null($request->input('filter.search'))) {
                $search = $request->input('filter.search');
                $schools->where(function ($where) use ($search) {
                    $where->where('school_name', 'LIKE', "%$search%")
                        ->orWhere('school_email', 'LIKE', "%$search%")
                        ->orWhere('school_code', 'LIKE', "%$search%")
                        ->orWhere('school_phone', 'LIKE', "%$search%");
                });
            }
        }

        return response()->json(['status' => true, 'data' => $schools->paginate(200)]);
    }

    function getAllApplicableSchools(Request $request, $session_id)
    {

        // $admission = Admission::where('id', $session_id)->first();
        //  $session_id = $admission->session_id;
        $schools = School::query()
            ->distinct()
            ->select('*')
            ->orderBy('schools.school_name', 'asc')->where('school_category', 'public');

        if ($request->user()->user_type_id != 1) {
            $teacher = Teacher::where('user_id', $request->user()->id)->first();
            $schools->where('schools.id', $teacher->school_id);
        }
        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $schools->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $schools->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }
        if (request()->has('filter')) {
            if (!is_null(request()->input('filter.school_type'))) {
                $schools->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.lga'))) {
                $schools->where('schools.state_lga_id', request()->input('filter.lga'));
            }
            if (!is_null(request()->input('filter.schools'))) {
                $schools->where('schools.id', request()->input('filter.schools'));
            }
            if (!is_null(request()->input('filter.school_type'))) {
                $schools->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.categories'))) {
                $schools->where('schools.school_category', strtolower(request()->input('filter.categories')));
            }
            if (!is_null($request->input('filter.search'))) {
                $search = $request->input('filter.search');
                $schools->where(function ($where) use ($search) {
                    $where->where('school_name', 'LIKE', "%$search%")
                        ->orWhere('school_email', 'LIKE', "%$search%")
                        ->orWhere('school_code', 'LIKE', "%$search%")
                        ->orWhere('school_phone', 'LIKE', "%$search%");
                });
            }
        }
        $schools = $schools->get();

        $classesWhere = [];
        switch (request()->input('filter.school_type')) {
            case '1':
                $classesWhere = ['PRY'];
                break;
            case '2':
                $classesWhere = ['J_SEC'];
                break;
            case '3':
                $classesWhere = ['S_SEC'];
                break;
            default:
                $classesWhere = ['J_SEC', 'S_SEC'];
                break;
        }

        foreach ($schools as $key => $sch) {
            $sch->classes = Classes::leftJoin('school_class_quotas', function ($join) use ($session_id, $sch) {
                $join->on('school_class_quotas.class_id', 'classes.id');
                $join->where('school_class_quotas.session_id', $session_id);
                $join->where('school_id', $sch->id);
            })
                ->whereIn('school_type_code', $classesWhere)
                ->pluck('school_class_quotas.quota', 'classes.id');
        }

        return response()->json(['status' => true, 'data' => $schools]);
    }


    public function getAdmissionsStudent()
    {
        $session_id = getActiveSessionTerm()->session_id;
        $admission = Admission::join('apptypes as ap', 'ap.id', 'admissions.apptype_id')
            ->join('sessions as s', 's.id', 'admissions.session_id')
            ->where('apptype_name', '!=', "BECE")
            ->where('admissions.status', "active")

            ->select('admissions.*', 'ap.apptype_name')
            ->whereNotIn('ap.id', [1, 2, 5])
            ->orderBy('apptype_name', 'asc')->get();
        $countStd = [];
        foreach ($admission as $key => $adm) {
            $countStudent = 0;
            // if(Auth::user()->user_type_id)
            // dd(Auth::user()->userid);
            $user_user = Auth::user();
            if ($user_user->user_type_id == 4) {
                if ($user_user->userid != null) {
                    $countStudent = Applicant::join('payment_slots as ps', 'ps.applicant_id', 'applicants.id')
                        ->where([
                            'ps.admission_id' => $adm->id,
                            'applicants.admission_id' => $adm->id,
                            'learner_id' => $user_user->userid,
                            'status' => 'approved',
                        ])->count();
                }
            }


            $countStd[$adm->admission_name] = $countStudent;
        }
        return  response()->json(['admissions' => $admission, 'stdCount' => $countStd], 200);
    }

    public function getAdmissionsStudentTransfer()
    {
        $session_id = getActiveSessionTerm()->session_id;
        $admission = Admission::join('apptypes as ap', 'ap.id', 'admissions.apptype_id')
            ->join('sessions as s', 's.id', 'admissions.session_id')
            ->where('apptype_name', '!=', "BECE")
            ->where('admissions.status', "active")

            ->select('admissions.*', 'ap.apptype_name')
            ->whereNotIn('ap.id', [1, 2, 5])
            ->orderBy('apptype_name', 'asc')->get();
        $countStd = [];
        foreach ($admission as $key => $adm) {
            $countStudent = 0;
            // if(Auth::user()->user_type_id)
            // dd(Auth::user()->userid);
            $user_user = Auth::user();
            if ($user_user->user_type_id == 4) {
                if ($user_user->userid != null) {
                    $countStudent = Applicant::join('payment_slots as ps', 'ps.applicant_id', 'applicants.id')
                        ->where([
                            'ps.admission_id' => $adm->id,
                            'applicants.admission_id' => $adm->id,
                            'learner_id' => $user_user->userid,
                            'status' => 'approved',
                        ])->count();
                }
            }


            $countStd[$adm->admission_name] = $countStudent;
        }
        return  response()->json(['admissions' => $admission, 'stdCount' => $countStd], 200);
    }
}
