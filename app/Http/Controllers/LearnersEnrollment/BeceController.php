<?php

namespace App\Http\Controllers\LearnersEnrollment;

use App\Models\Session;
use App\Models\SessionTerm;
use Inertia\Inertia;
use App\Models\Admission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\AdmissionPayment;
use App\Models\Bece;
use App\Models\BeceExamResult;
use App\Models\NewBece;
use App\Models\NewBeceExamResult;
use App\Models\NewTransaction;
use App\Models\PaymentGateway;
use App\Models\PaymentSchedule;
use App\Models\Registration;
use App\Models\School;
use App\Models\StateLga;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

class BeceController extends Controller
{

    /**
     * Render the setup page
     *
     * @param Request $request
     * @return void
     */
    public function resultSetup(Request $request)
    {
        return Inertia::render("LearnersEnrollment/Bece/Admin/Setup/Result/Index");
    }

    public function setup(Request $request)
    {
        return Inertia::render("LearnersEnrollment/Bece/Admin/Setup/Index");
    }


    public function analytics(Request $request)
    {
        return Inertia::render("LearnersEnrollment/Bece/Admin/Analytics");
    }


    public function index()
    {
        return Inertia::render('LearnersEnrollment/Bece/Client/Index');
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
        return Inertia::render('LearnersEnrollment/Bece/Client/SchoolHistory');
    }

    public function update_lin()
    {
        return Inertia::render('Admission/Admin/Bece/LINUpdate/Index');
    }

    public function result_service_charge_index()
    {
        return Inertia::render('Admission/Admin/Bece/Payment/Index');
    }



    /**
     * get All paginated admission
     *
     * @param Request $request
     * @return void
     */
    public function getAllPaginatedAdmissions(Request $request)
    {

        $admission = Admission::without(['admissionSchoolCutoff'])
            ->with([
                'payment_schedule',
                'admission_payments.Payment_schedule.Payment_name',
                'admission_payments.Payment_schedule.Payment_revenue',
                'admission_payments.Payment_schedule.Payment_gateway'
            ])
            ->withCount('admissionSchoolCutoff')
            ->where('apptype_id', 2);

        if ($request->has('filters.session_id') && $request->filters['session_id'] > 0) {
            $admission->where('session_id', $request->filters['session_id']);
        }

        return response()->json(['status' => true, 'data' => $admission->paginate(20)]);
    }



    // this method is to remigrate all jss3 learners that doenst participate/or resit for the bece exam
    public function remigrate(Request $request)
    {
        try {
            $session_term = getActiveSessionTerm();
            $active_session = $session_term['session']['session_name'];

            $previousSession = Session::where('session_name', '<', $active_session)
                ->orderBy('session_name', 'desc')
                ->select('id', 'session_name')
                ->first();

            if (!$previousSession) {
                return response()->json(['message' => 'No previous session found'], 404);
            }

            // Get SS1 user_ids for the current session
            // $ss1_user_ids = Registration::join('session_terms as st', 'st.id', 'registrations.session_term_id')
            // 	->join('sessions as ss', 'ss.id', 'st.session_id')
            // 	->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            // 	->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            // 	->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            // 	->join('classes as c', 'c.id', 'cp.classes_id')
            // 	->where('registrations.school_id', $request->school_id)
            // 	->where('ss.id', $session_term['session']['id'])
            // 	->where('c.name', $request->currentClass)
            // 	->distinct()
            // 	->pluck('registrations.user_id')
            // 	->toArray();

            // Create a lookup set for fast checking
            // $ss1_user_set = array_flip($ss1_user_ids);

            $migrated_users = [];

            // Chunk JSS3 users to avoid memory overload
            DB::table('registrations')->join('session_terms as st', 'st.id', 'registrations.session_term_id')
                ->join('sessions as ss', 'ss.id', 'st.session_id')
                ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->where('registrations.school_id', $request->school_id)
                ->where('ss.id', $previousSession->id)
                ->where('c.name', $request->previousClass)
                ->where('registrations.is_calculated', 'no')
                ->distinct()
                ->select('registrations.user_id', 'cs.id as class_school_id')
                ->orderBy('registrations.user_id')
                ->chunk(20, function ($records) use ($request, $session_term, &$migrated_users, $previousSession) {
                    foreach ($records as $record) {
                        // if (!isset($ss1_user_set[$record->user_id])) {
                        $check = DB::table('registrations')->join('session_terms as st', 'st.id', 'registrations.session_term_id')
                            ->join('sessions as ss', 'ss.id', 'st.session_id')
                            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                            ->join('classes as c', 'c.id', 'cp.classes_id')
                            ->where('ss.id', $session_term['session']['id'])
                            ->where('registrations.user_id', $record->user_id)
                            ->where('c.name', $request->currentClass)->first();


                        if (is_null($check)) {
                            Registration::updateOrCreate([
                                'user_id' => $record->user_id,
                                'school_id' => $request->school_id,
                                'session_term_id' => $session_term->id,
                            ], [
                                'class_school_id' => $record->class_school_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                            $migrated_users[] = $record->user_id;
                        }
                        DB::table('registrations')->join('session_terms as st', 'st.id', 'registrations.session_term_id')
                            ->join('sessions as ss', 'ss.id', 'st.session_id')
                            ->where('ss.id', $previousSession->id)
                            ->update(['is_calculated' => 'yes']);
                    }
                    // }
                });

            return response()->json([
                'message' => 'migration completed successfully.',
                'migrated_users' => $migrated_users,
                'count' => count($migrated_users),
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }



    /**
     * Create new Admission
     *
     * @param Request $request
     * @return void
     */
    public function createAdmission(Request $request)
    {
        $this->validate($request, [
            'admission_name' => 'required',
            'session_id' => 'required ',
            'status' => 'required',
            'apply_status' => 'required',
            'exam_date_and_time' => 'required',
            'resumption_date_and_time' => 'sometimes',
            'admission_payments' => 'required:array'
        ]);

        $admission = Admission::create([
            'admission_name' => $request->input('admission_name'),
            'session_id' => $request->input('session_id'),
            'apptype_id' => 2,
            'status' => $request->input('status'),
            'apply_status' => $request->input('apply_status'),
            'cut_off' => $request->input('cut_off'),
            'exam_date_and_time' => $request->input('exam_date_and_time'),
            'resumption_date_and_time' => $request->input('resumption_date_and_time'),
        ]);

        if ($admission) {
            foreach ($request->input('admission_payments') as $key => $value) {
                AdmissionPayment::create([
                    'payment_schedule_id' => $value['id'],
                    'admission_id' => $admission->id,
                    'order' => $key + 1,
                    'status' => 'active'
                ]);
            }

            return response()->json(['message' => 'Admission Created successfully']);
        }

        return response()->json(['error' => 'Error Creating Session']);
    }



    /**
     * Edit Admission
     *
     * @param Request $request
     * @return void
     */
    public function editAdmission(Request $request, $admission_id)
    {
        $request->validate([
            'admission_name' => 'required',
            'session_id' => 'required',
            'status' => 'required',
            'apply_status' => 'required',
            'amount' => 'required',
            'exam_date_and_time' => 'required',
            'resumption_date_and_time' => 'required'
        ]);
        $admission  = Admission::where('id', $admission_id);
        $admission->update([
            'admission_name' => $request->admission_name,
            'session_id' => $request->session_id,
            'status' => $request->status,
            'apply_status' => $request->apply_status,
            'amount' => $request->amount,
            'cut_off' => $request->cut_off,
            'exam_date_and_time' => $request->exam_date_and_time,
            'resumption_date_and_time' => $request->resumption_date_and_time
        ]);
        return response()->json(['message' => "Admission Successfully Updated!!!"], 200);
    }
    /**
     * Edit Admission
     *
     * @param Request $request
     * @return void
     */
    public function updateAdmissionPayment(Request $request, $admission_id)
    {
        if ($admission_id) {
            AdmissionPayment::where('admission_id', $admission_id)->delete();
            foreach ($request->input('admission_payments') as $key => $value) {
                AdmissionPayment::create([
                    'payment_schedule_id' => $value['id'],
                    'admission_id' => $admission_id,
                    'order' => $key + 1,
                    'status' => 'active'
                ]);
            }

            return response()->json(['message' => 'Admission updated successfully']);
        }

        return response()->json(['error' => 'Error Creating Session']);
    }



    /**
     * Delete Admission
     *
     * @param Request $request
     * @return void
     */
    public function deleteAdmission(Request $request, $admission_id)
    {
        # code...
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $admission_id
     * @return void
     */
    public function getAllApplicableSchools(Request $request, $admission_id)
    {

        $schools = School::leftjoin('admission_school_cut_offs', function ($join) use ($admission_id) {
            $join->on('schools.id', '=', 'admission_school_cut_offs.school_id')
                ->where('admission_id', '=', $admission_id);
        })
            ->whereIn('school_type_id', [2, 4, 5])
            ->select('schools.*', 'admission_school_cut_offs.id as asco_id', 'admission_school_cut_offs.cutoff')
            ->orderBy('schools.school_name', 'asc');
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

    public function add_all_schools(Request $request, $admission_id)
    {

        $values = [];
        foreach ($request->selectedSchool as $item) {
            $values[] = ['admission_id' => $admission_id, 'school_id' => $item, 'cutoff' => 1];
        }

        DB::table('admission_school_cut_offs')->insertOrIgnore($values);
        $messg = auth()->user()->fname . auth()->user()->lname . " Performed Enabled applicable school for placement action";

        activity()->log($messg);
        return response()->json(['status' => true, 'message' => 'Operation successful']);
    }

    public function remove_all_schools(Request $request, $admission_id)
    {

        DB::table('admission_school_cut_offs')
            ->where('admission_id', $admission_id)
            ->whereIn('school_id', $request->selectedSchool)
            ->delete();
        $messg = auth()->user()->fname . auth()->user()->lname . "Perfomred disabled applicable school for placement action";

        activity()->log($messg);
        return response()->json(['status' => true, 'message' => 'Operation successful']);
    }

    public function get_approved_student_payment_bece(Request $request, $payment_schedule_id)
    {
        $existing_paid_student_data = [];

        foreach ($request->selectedApplicant as $key => $value) {
            $check_existing_paid_for_student = NewTransaction::where(['status' => 'approved', 'paid_for' => $value, 'payment_schedule_id' => $payment_schedule_id])->first();

            if (!is_null($check_existing_paid_for_student)) {
                array_push($existing_paid_student_data, $check_existing_paid_for_student);
            }
        }

        return response()->json(['status' => true, 'check_existing_paid_for_student' => $existing_paid_student_data]);
    }





    public function make_payment_bece(Request $request, $payment_schedule_id)
    {
        try {
            if ($request->status == false) {
                #create a record in the transaction table
                $batch_id = Str::random(12) . time();
                $payment_schedule = PaymentSchedule::with(['payment_name', 'payment_gateway', 'payment_revenue'])->where('id', $payment_schedule_id)->first()->toArray();
                $private_key = PaymentGateway::where('id', $payment_schedule['payment_gateway']['id'])->first()->private_key;

                $data = [];

                foreach ($request->selectedApplicant as $key => $value) {

                    $transaction_reference_id = Str::random(12) . time();
                    $data[] = [
                        'transaction_reference_id' => $transaction_reference_id,
                        'user_id' => Auth::id(),
                        'paid_for' => $value,
                        'expected_amount' => $payment_schedule['amount'] * count($request->selectedApplicant),
                        'transaction_date' => Carbon::now(),
                        'batch_id' => $batch_id,
                        'payment_schedule_id' => $payment_schedule_id
                    ];
                }

                NewTransaction::insert($data);
                $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);

                $data = [];
                $data['request_id'] =  $batch_id;
                $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
                $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
                $data['customer_id'] = Auth::user()->id;
                $data['amount'] = $payment_schedule['amount'] * count($request->selectedApplicant);
                $data['customer_fname'] = Auth::user()->fname;
                $data['customer_lname'] = Auth::user()->lname;
                $data['pay_type'] = $payment_schedule['payment_name']['name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'];
                // $data['public_key'] = $payment_schedule['payment_gateway']['public_key'];
                // $data['private_key'] = $private_key;
                $data['public_key'] = config('skoolPay.keys.public');
                $data['private_key'] = config('skoolPay.keys.private');
                $data['merchant_id'] = config('skoolPay.keys.merchant_id');
                $data['schedule'] = $payment_schedule;
                // $data['merchant_id'] = $payment_schedule['payment_gateway']['merchant_id'];
                $data['fee_bearer'] = 'client';
                $data['school_rev_code'] = $payment_schedule['payment_revenue']['revenue_code'];
                $data['school_key'] = config('skoolPay.keys.merchant_id');
                $data['status'] = $request->status;

                // dd($payment_schedule['payment_revenue']['revenue_code']);

                $data['transaction_items'][] = [
                    "item_description" => $payment_schedule['payment_name']['name'] . " for " . $payment_schedule['session']['session_name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'],
                    "item_amount" => $payment_schedule['amount'] * count($request->selectedApplicant),
                    "item_revenue_code" => $payment_schedule['payment_name']['revenue_code']
                ];
                // $data['school_key'] = $payment_schedule['payment_gateway']['merchant_id'];
                $data['application_id'] = $request->id;
                $data['callback_url'] = config('bpms.url.ogmoest_callback') . "leaners_enrollment/bece/payment/callback";
                $data['hash_type'] = 'sha256';
                $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";


                // ksort($data);
                // // dd($data);
                // $hash_string = http_build_query($data);
                // // dd($hash_string);
                // $data['hash'] = hash_hmac($data['hash_type'], $hash_string, $private_key);

                $data['hash_string'] = "request_id={$data['request_id']}"
                    . "&callback_url={$data['callback_url']}"
                    . "&customer_email={$data['customer_email']}"
                    . "&customer_phone={$data['customer_email']}"
                    . "&customer_first_name={$data['customer_fname']}"
                    . "&customer_first_name={$data['customer_lname']}"
                    . "&public-key={$data['public_key']}";
                $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);

                return $data;
            } else {
                #create a record in the transaction table
                $batch_id = Str::random(12) . time();
                $payment_schedule = PaymentSchedule::with(['payment_name', 'payment_gateway', 'payment_revenue'])->where('id', $payment_schedule_id)->first()->toArray();
                $private_key = PaymentGateway::where('id', $payment_schedule['payment_gateway']['id'])->first()->private_key;

                $data = [];

                foreach ($request->selectedApplicant as $key => $value) {

                    $transaction_reference_id = Str::random(12) . time();
                    $data[] = [
                        'transaction_reference_id' => $transaction_reference_id,
                        'user_id' => Auth::id(),
                        'paid_for' => $value,
                        'expected_amount' => $payment_schedule['amount'] * count($request->selectedApplicant),
                        'transaction_date' => Carbon::now(),
                        'batch_id' => $batch_id,
                        'payment_schedule_id' => $payment_schedule_id
                    ];
                }

                NewTransaction::insert($data);
                $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);

                $data = [];
                $data['request_id'] =  $batch_id;
                $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
                $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
                $data['customer_id'] = Auth::user()->id;
                $data['amount'] = $payment_schedule['amount'] * count($request->selectedApplicant);
                $data['customer_fname'] = Auth::user()->fname;
                $data['customer_lname'] = Auth::user()->lname;
                $data['pay_type'] = $payment_schedule['payment_name']['name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'];

                $data['public_key'] = config('bpms.keys.public');
                $data['private_key'] = config('bpms.keys.private');
                $data['school_rev_code'] = config('bpms.keys.school_rev_code');
                $data['hash_type'] = 'sha256';
                $data['school_key'] = config('bpms.keys.school_key');

                $data['schedule'] = $payment_schedule;
                $data['merchant_id'] = $payment_schedule['payment_gateway']['merchant_id'];
                $data['fee_bearer'] = 'client';
                $data['status'] = $request->status;


                $data['transaction_items'][] = [
                    "item_description" => $payment_schedule['payment_name']['name'] . " for " . $payment_schedule['session']['session_name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'],
                    "item_amount" => $payment_schedule['amount'] * count($request->selectedApplicant),
                    "item_revenue_code" => $payment_schedule['payment_name']['revenue_code']
                ];
                // $data['school_key'] = $payment_schedule['payment_gateway']['merchant_id'];
                $data['application_id'] = $request->id;
                $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/learners_enrollment/bece/payment/callback";
                $data['hash_type'] = 'sha256';
                $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";


                // ksort($data);
                // // dd($data);
                // $hash_string = http_build_query($data);
                // // dd($hash_string);
                // $data['hash'] = hash_hmac($data['hash_type'], $hash_string, $private_key);

                $data['hash_string'] = "request_id={$data['request_id']}"
                    . "&callback_url={$data['callback_url']}"
                    . "&customer_email={$data['customer_email']}"
                    . "&customer_phone={$data['customer_email']}"
                    . "&customer_first_name={$data['customer_fname']}"
                    . "&customer_first_name={$data['customer_lname']}"
                    . "&public-key={$data['public_key']}";
                $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);

                return ['data' => $data];

                return Inertia::render('LearnersEnrollment/Pay', ['data' => $data['data']]);
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function import(Request $request, $school_id)
    {
        $session_term_id = getActiveSessionTerm()->id;
        $school = School::where('id', $school_id)->first();

        try {
            $registrations = Registration::join('users as u', 'u.id', '=', 'registrations.user_id')
                ->join('class_schools as cs', 'cs.id', '=', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', '=', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
                ->select('u.*', 'registrations.id as id', 'registrations.user_id')
                ->where('registrations.school_id', $school_id)
                ->where('session_term_id', $session_term_id)
                ->where('cp.classes_id', 13)
                ->leftJoin('new_beces', function ($join) use ($request) {
                    $join->on('registrations.user_id', '=', 'new_beces.user_id')
                        ->where('admission_id', $request->admission['id']);
                })
                ->whereNull('new_beces.user_id')
                ->get();



            // $junior_subjects = Subject::where('division_id', 4)->get()->toArray();
            $junior_subjects = Subject::join('programme_subjects as spc', 'spc.subject_id', 'subjects.id')->where([
                'subjects.division_id' => 4,
                'spc.is_bece_subject' => 'yes',
            ])
                ->select(
                    'subjects.id as id',
                    'subjects.subject_code',
                    'subjects.subject_name',
                    'subjects.status',
                    'subjects.division_id',
                    'subjects.updated_at',
                    'subjects.created_at',
                    'subjects.category',
                    'subjects.is_core'
                )->get()->toArray();
            // dd($junior_subjects);
            $duplicate_records = [];
            foreach ($registrations as $key => $reg) {
                $duplicate = NewBece::where([
                    'user_id' => $reg->user_id,
                    'admission_id' => $request->admission['id']
                ])->first();
                if (!$duplicate) {
                    $user = new NewBece;
                    $user->user_id = $reg->user_id;
                    $user->admission_id = $request->admission['id'];
                    $user->prev_sch_id = $school_id;
                    $user->is_paid = ($school->school_category == 'public') ? 'yes' : 'no';

                    $user->save();

                    $student_id = $user->id;
                    foreach ($junior_subjects as $key => $value) {
                        $insert_into_bece_exam_result = NewBeceExamResult::create([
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
        } catch (\Exception $e) {
            // Handle the exception
            return "Error: " . $e->getMessage();
        }

        // return $reg;

    }

    public function get_applicant($admission_id, $school_id)
    {
        $admission_payment = AdmissionPayment::where('admission_id', $admission_id)->get();
        $last_admission_payment = $admission_payment[count($admission_payment) - 1];
        $first_admission_payment = $admission_payment[0];
        $applicant = NewBece::where('prev_sch_id', $school_id)->where('new_beces.admission_id', $admission_id)->with('bece_result.subject')->with('bece_result', function ($query) {
            $query->where('ca_computed', '!=', 0);
        })
            ->join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->join('users', 'users.id', 'new_beces.user_id')
            ->leftJoin('new_bece_exam_results as ber', function ($query) use ($admission_id) {
                $query->on('ber.bece_id', '=', 'new_beces.id')
                    ->where('ber.admission_id', $admission_id);
            })
            ->leftJoin('new_transactions', function ($query) use ($last_admission_payment) {
                $query->on('new_beces.user_id', 'new_transactions.paid_for');
                $query->where('new_transactions.payment_schedule_id', $last_admission_payment->payment_schedule_id);
                $query->where('new_transactions.status', 'approved');
            })
            ->leftJoin('new_transactions as t1', function ($query) use ($first_admission_payment) {
                $query->on('new_beces.user_id', 't1.paid_for');
                $query->where('t1.payment_schedule_id', $first_admission_payment->payment_schedule_id);
                $query->where('t1.status', 'approved');
            })

            ->orderBy('lname', 'asc')
            ->groupBy('new_beces.id')
            ->orderBy('is_paid', 'asc')
            ->select(
                'new_beces.*',
                'users.*',
                'new_beces.id as id',
                'new_transactions.transaction_reference_id',
                DB::raw("IF(ber.ca_computed IS NULL, false, true) as is_uploaded"),
                DB::raw("IF(new_transactions.status = 'approved', true, false) as is_paid"),
                DB::raw("IF(t1.status = 'approved', true, false) as platform_fee_paid")
            )
            ->get();

        return $applicant;
    }

    public function get_qualified_applicant($admission_id, $school_id)
    {
        $admission_payment = AdmissionPayment::where('admission_id', $admission_id)->get();
        $last_admission_payment = $admission_payment[count($admission_payment) - 1];
        $applicant = NewBece::join('bece_applicant_placements', 'bece_applicant_placements.bece_id', 'new_beces.id')
            ->with('bece_result.subject')->with('bece_result', function ($query) {
                $query->where('ca_computed', '!=', 0);
            })->where('new_beces.admission_id', $admission_id)
            ->join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->join('users', 'users.id', 'new_beces.user_id')
            ->leftJoin('new_bece_exam_results as ber', 'ber.bece_id', 'new_beces.id')
            ->leftJoin('new_transactions', function ($query) use ($last_admission_payment) {
                $query->on('new_beces.user_id', 'new_transactions.paid_for');
                $query->where('new_transactions.payment_schedule_id', $last_admission_payment->payment_schedule_id);
                $query->where('new_transactions.status', 'approved');
            })
            ->where('new_beces.prev_sch_id', $school_id)
            ->orderBy('lname', 'asc')
            ->groupBy('new_beces.id')
            ->orderBy('is_paid', 'asc')
            ->select(
                'new_beces.*',
                'users.*',
                'new_beces.id as id',
                'new_transactions.transaction_reference_id',
                DB::raw("IF(ber.ca_computed IS NULL, false, true) as is_uploaded"),
                DB::raw("IF(new_transactions.status = 'approved', true, false) as is_paid")
            )
            ->get();
        // dd($applicant);
        return $applicant;
    }
    public function get_approved_payment($admission_id, $school_id)
    {
        // get Admission Payments for this admission
        $admission_payment = AdmissionPayment::with('payment_schedule.payment_name')->where('admission_id', $admission_id)->get();

        $data = [];
        foreach ($admission_payment as $key => $value) {
            $data[] = NewTransaction::join('new_beces', 'new_beces.user_id', 'new_transactions.paid_for')
                ->where([
                    'admission_id' => $admission_id,
                    'prev_sch_id' => $school_id,
                    'new_transactions.status' => 'approved',
                    'payment_schedule_id' => $value->payment_schedule_id
                ])
                ->count();
        }

        return $data;
    }

    public function get_Jss3_student_count($school_id)
    {
        $session_term_id = getActiveSessionTerm()->id;
        $school = School::where('id', $school_id)->first();
        $registrations = Registration::join('users as u', 'u.id', 'registrations.user_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('u.*', 'registrations.id as id', 'registrations.user_id')
            ->where([
                'registrations.school_id' => $school_id,
                'session_term_id' => $session_term_id,
                'cp.classes_id' => 13
            ])->count();
        return $registrations;
    }


    public function fetch_bece_school_payment_history(Request $request, $school_id)
    {
        $history = NewTransaction::join('teachers as t', 't.user_id', 'new_transactions.user_id')
            ->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
            ->where('t.school_id', $school_id)
            ->whereIn('pn.id', [1, 3]);

        // Filter by status
        if ($request->has('filters') && isset($request->filters['status'])) {
            $history->where('new_transactions.status', $request->filters['status']);
        }

        // Filter by search
        if ($request->has('filters') && isset($request->filters['search'])) {
            $searchData = $request->filters['search'];
            $history->where(function ($query) use ($searchData) {
                $query->where('pn.name', 'LIKE', "%$searchData%")
                    ->orWhere('new_transactions.batch_id', 'LIKE', "%$searchData%");
            });
        }

        // Filter by date range
        if ($request->has('filters') && (isset($request->filters['from']) || isset($request->filters['to']))) {
            $to = $request->filters['to'] ?? null;
            $from = $request->filters['from'] ?? null;

            $history->where(function ($query) use ($to, $from) {
                if ($from) {
                    $query->where('new_transactions.transaction_date', '>=', $from);
                }
                if ($to) {
                    $query->where('new_transactions.transaction_date', '<=', $to);
                }
            });
        }

        // Final select and group
        $history = $history
            ->select(
                'new_transactions.*',
                'new_transactions.amount_paid as amount',
                DB::raw('SUM(amount_paid) as calculated_amount'),
                'expected_amount',
                DB::raw('COUNT(paid_for) as no_of_student'),
                'pn.name'
            )
            ->groupBy('new_transactions.batch_id')->get();

        return $history;
    }

    public function fetch_bece_school_payment_history_students(Request $request, $school_id, $batch_id)
    {
        $history = NewTransaction::join('teachers as t', 't.user_id', 'new_transactions.user_id')
            ->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('users', 'users.id', 'new_transactions.paid_for')
            ->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
            ->where(['t.school_id' => $school_id, 'batch_id' => $batch_id])
            ->whereIn('pn.id', [1, 3, 13, 14])
            ->select(
                'users.fname as fname',
                'users.lname as lname',
                'users.mname as mname',
                'users.image as image',
                'users.sex as sex',
                'users.userid as userid',
                'new_transactions.*',
                'ps.amount as schedule_amount',
                'new_transactions.amount_paid as amount',
                DB::raw('SUM(amount_paid) as calculated_amount'),
                'expected_amount',
                DB::raw('COUNT(paid_for) as no_of_student'),
                'pn.name'
            )
            ->groupBy('users.id')->get();
        // $history = Transaction::where('transactionable_id', $user_id)->get();

        return $history;
    }

    private function verifyBulkPayment($batch_id)
    {
        $paymentInfo =  NewTransaction::join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('payment_gateways as pg', 'pg.id', 'ps.payment_gateway_id')
            ->where('batch_id', $batch_id);
        $countStudent =    $paymentInfo->count();
        $paymentInfo = $paymentInfo->first()->toArray();
        $public_key = config('skoolPay.keys.public');

        $url = config('skoolPay.keys.url') . "/api/verify_transaction/" . $batch_id;

        // $res = Http::get($url);
        $res = Http::withHeaders(['publicKey' => $public_key])->get($url);
        $response = $res->json();


        if (($response['status'] == 'success' && $response['data']['transaction_status'] == 'approved') && $response['data']['original_amount'] >= $paymentInfo['expected_amount']) {
            DB::table('new_transactions')
                ->where('new_transactions.batch_id', $batch_id)
                ->update([
                    'new_transactions.status' => 'approved',
                    'new_transactions.raw_response' => $response,
                    'new_transactions.amount_paid' => $response['data']['original_amount'] / $countStudent
                ]);
        } else {
            if (!is_null($batch_id)) {
                $record = NewTransaction::where(['batch_id' => $batch_id])->update([
                    'status' => "DECLINED",
                    'raw_response' => $response
                ]);
            }
        }

        return $response;
    }

    public function callback(Request $request)
    {
        try {
            // this will get everybody in that batch
            $record = NewTransaction::where(['batch_id' => $request->request_id])->first();
            if (is_null($record)) {
                return response()->json(['status' => true, 'message' => "Incorrect batch id provided"], 500);
            }
            // $userIds = collect($record)->pluck('paid_for')->toArray();
            // // query the transaction to get the gateway
            // $paymentInfo =  NewTransaction::join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            //     ->join('payment_gateways as pg', 'pg.id', 'ps.payment_gateway_id')
            //     ->where('batch_id', $request->request_id)->first()->toArray();

            // test the gateway
            // if ($paymentInfo['payment_schedule']['payment_gateway']['gateway_slug'] == 'creditpay') {


            //     return $this->verifyPayment($request->request_id);
            // }

            if ($record['payment_schedule']['payment_gateway']['gateway_slug'] == 'skoolpay') {
                return $this->verifyBulkPayment($request->request_id);
            }

            if ($record['payment_schedule']['payment_gateway']['gateway_slug'] == 'ticrms') {
                return $this->verifyPaymentTicrms($request->request_id);
            }


            // $record = NewTransaction::where(['batch_id' => $request->request_id])->get();
            return $record;
        } catch (\Exception $e) {
            // Handle the exception
            return "Error: " . $e->getMessage();
        }
    }



    private function verifyPayment($batch_id)
    {
        $paymentInfo =  NewTransaction::join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('payment_gateways as pg', 'pg.id', 'ps.payment_gateway_id')
            ->where('batch_id', $batch_id);
        $countStudent =    $paymentInfo->count();
        $paymentInfo = $paymentInfo->first()->toArray();
        $private_key = PaymentGateway::where('id', $paymentInfo['payment_schedule']['payment_gateway']['id'])->first()->private_key;
        $url = config('autocredit.url.creditpay');

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url . "/api/v1/payment/new/transactions/verify-transaction?transaction_id=$batch_id&private_key=$private_key",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));

        $response = curl_exec($curl);
        $payment = json_decode($response, true);
        curl_close($curl);

        $status = $payment['status'] ?? false;

        if (($status == 'success' || $status == 'APPROVED') && $payment['data']['amount'] >= $paymentInfo['expected_amount']) {
            DB::table('new_transactions')
                ->where('new_transactions.batch_id', $batch_id)
                ->update([
                    'new_transactions.status' => 'approved',
                    'new_transactions.raw_response' => $payment,
                    'new_transactions.amount_paid' => $payment['data']['amount'] / $countStudent
                ]);
        } else {
            if (!is_null($batch_id)) {
                $record = NewTransaction::where(['batch_id' => $batch_id])->update([
                    'status' => "DECLINED",
                    'raw_response' => $payment
                ]);
            }
        }

        return $payment;
    }

    private function verifyPaymentTicrms($batch_id)
    {

        $paymentInfo =  NewTransaction::where('batch_id', $batch_id)
            ->first()->toArray();


        $post_data = [
            'public_key' => $paymentInfo['payment_schedule']['payment_gateway']['public_key'],
            'school_code' => $paymentInfo['payment_schedule']['payment_gateway']['merchant_id'],
            'request_id' => $batch_id,
        ];

        // $response = Http::withBody(json_encode($post_data), 'application/json')
        //     ->post(config('bpms.url.edutams_bpms') . '/checkout/re-query');

        $response = Http::withBody(json_encode($post_data), 'application/json')
            ->post('https://ticrms.edutams.net/checkout/re-query');

        $payment =  $response->json();

        if (
            isset($payment['amount'])
            && $payment['amount'] >= $paymentInfo['expected_amount']
        ) {

            DB::table('new_transactions')
                // ->join('new_beces', 'new_transactions.paid_for', 'bece.id')
                ->where('new_transactions.batch_id', $batch_id)
                ->update([
                    'new_transactions.status' => $payment['status'],
                    'new_transactions.raw_response' => $payment,
                    'new_transactions.amount_paid' =>  $paymentInfo['payment_schedule']['amount'],
                    'new_transactions.ogun_pay_code' => $payment['payment_code'],
                    'new_transactions.ogun_pay_url' => $payment['payment_url'],
                    'new_transactions.transaction_reference_number' => $payment['transaction_reference_number'],
                ]);
        } else {
            if (!is_null($batch_id)) {
                $record = NewTransaction::where(['batch_id' => $batch_id])->update([
                    'status' => "DECLINED",
                    'raw_response' => $payment
                ]);
            }
        }

        return $payment;
    }

    public function get_applicant_analytics_for_admin()
    {
        $select = array("COUNT(bece.id) AS total,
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
            $analytics = Bece::join('schools', 'prev_sch_id', 'schools.id')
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
                if (!is_null(request()->input('filter.categories'))) {
                    $analytics->where('schools.school_category', strtolower(request()->input('filter.categories')));
                }
            }
            return $analytics->first();
        } catch (\Throwable $th) {
            return response($th, 401);
        }
    }


    public function get_applicant_for_admin()
    {
        $applicant = Bece::where('bece.admission_id', request()->admission_id)
            ->join('admissions', 'admissions.id', 'bece.admission_id')
            ->join('schools', 'prev_sch_id', 'schools.id')
            ->leftJoin('bece_exam_results as ad', 'ad.bece_id', 'bece.id');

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


        return $applicant->orderBy('is_paid', 'asc')->orderBy('lname', 'asc')->select('*', 'bece.id as id', DB::raw("IF(ad.ca IS NULL, false, true) as is_uploaded"))->paginate(50);
    }


    public function remove(Request $request, $bece_id)
    {
        $session_term_id = getActiveSessionTerm()->id;
        // check if the student has record in the transaction table
        // DB::transaction(function(){
        $trac = NewTransaction::join('new_beces', 'new_beces.user_id', 'new_transactions.paid_for')
            ->join('payment_schedules', 'payment_schedules.id', 'new_transactions.payment_schedule_id')
            ->join('admissions', 'admissions.session_id', 'payment_schedules.session_id')
            ->where(['new_beces.id' => $bece_id, 'new_transactions.status' => 'approved', 'admissions.id' => $request->admission['id'], 'payment_schedules.payment_name_id' => 1])->count();


        if ($trac > 0) {
            return response()->json(['status' => true, 'message' => "Student Already attempted to make payment"], 500);
        }


        NewBeceExamResult::where(['bece_id' => $bece_id, 'admission_id' => $request->admission['id']])->delete();
        NewBece::where(['id' => $bece_id, 'admission_id' => $request->admission['id']])->delete();
        // });


        return response()->json(['status' => true, 'message' => "Student Deleted"]);
    }

    public function generateBeceCode(Request $request, $admission_id, $school_id)
    {
        $admission_payment = AdmissionPayment::where('admission_id', $admission_id)->get();
        $last_admission_payment = $admission_payment[count($admission_payment) - 1];
        DB::transaction(function () use ($admission_id, $school_id, $last_admission_payment) {

            $sch = School::where('id', $school_id)->first();
            if ($sch->school_category == 'aprivate' || $sch->school_category == 'uprivate') {
                $applicant = NewBece::where('admission_id', $admission_id)
                    ->join('admissions', 'admissions.id', 'new_beces.admission_id')
                    ->join('users', 'users.id', 'new_beces.user_id')
                    ->join('new_transactions', function ($query) use ($last_admission_payment) {
                        $query->on('new_beces.user_id', 'new_transactions.paid_for');
                        $query->where('new_transactions.payment_schedule_id', $last_admission_payment->payment_schedule_id);
                        $query->where('new_transactions.status', 'approved');
                    })
                    ->where('prev_sch_id', $school_id)
                    ->whereNull('applicant_number')
                    ->orderBy('lname', 'asc')
                    ->select('*', 'new_beces.id as id')
                    ->get();
            } else {
                $applicant = NewBece::where('admission_id', $admission_id)
                    ->join('admissions', 'admissions.id', 'new_beces.admission_id')
                    ->join('users', 'users.id', 'new_beces.user_id')
                    ->where('prev_sch_id', $school_id)
                    ->whereNull('applicant_number')
                    ->orderBy('lname', 'asc')
                    ->select('*', 'new_beces.id as id')
                    ->get();
            }

            foreach ($applicant as $key => $reg) {
                // generate random Number
                $adm = Admission::where('id', $admission_id)->lockForUpdate()->first();
                $app_num = $adm->app_counter + 1;


                DB::beginTransaction();
                NewBece::where('id', $reg->id)->update([
                    'applicant_number' => 'BECE_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT),
                    'form_submit_status' => 'completed'
                ]);

                $adm->app_counter = $app_num;
                $adm->save();
                DB::commit();
            }
        });

        return true;
    }

    public function getDuplicateApplicants(Request $request)
    {
        $subQuery = DB::table('new_beces')
            ->select('applicant_number')
            ->groupBy('applicant_number')
            ->havingRaw('COUNT(*) > 1');

        $uniqueApplicants = NewBece::select('id', 'applicant_number')
            ->whereIn('applicant_number', $subQuery)
            ->where('admission_id', 18)
            ->groupBy('applicant_number')
            ->get();


        DB::beginTransaction();
        try {
            foreach ($uniqueApplicants as $value) {
                $adm = Admission::where('id', 18)->first();
                $app_num = $adm->app_counter + 1;
                $newApplicantNumber = 'BECE_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT);
                $existedApplicant = NewBece::where('applicant_number',  $newApplicantNumber)->first();

                if (is_null($existedApplicant)) {
                    NewBece::where('id', $value->id)->update([
                        'old_applicant_number' => $value->applicant_number,
                        'applicant_number' => $newApplicantNumber,
                        'form_submit_status' => 'completed',
                    ]);
                }
                $adm->app_counter = $app_num;
                $adm->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        return $uniqueApplicants;
    }

    public function download_bece_result_template(Request $request)
    {
        // $applicant = $request->applicantData;
        // dd($request->admId, $request->school_id);
        //  get applicants from input data sent from the Vue end and hold in variable
        // AND b.form_submit_status = 'completed'
        // AND b.form_submit_status = 'completed'


        // dd($request->admId);
        try {



            $admission_id = $request->admId;
            $admission_payment = AdmissionPayment::where('admission_id', $admission_id)->get();
            $last_admission_payment = $admission_payment[count($admission_payment) - 1]->payment_schedule_id;
            $sch = School::where('id', $request->user()->teacher->school_id)->first();

            if ($sch->school_category == 'aprivate' || $sch->school_category == 'uprivate') {

                // JOIN new_transactions nt ON b.user_id = nt.paid_for and nt.status ='approved'
                // AND payment_schedule_id = $last_admission_payment
                // AND b.applicant_number IS NOT NULL
                // AND b.applicant_number IS NOT NULL


                $applicant = DB::select("
                SELECT b.*,users.lname, users.fname, users.mname, users.sex, users.dob, ber.bece_id, ber.ca_computed,users.userid, COUNT(IF(ber.ca_computed IS NULL, 1, 0)) as unUploaded
                FROM new_bece_exam_results ber
                JOIN new_beces b ON b.id = ber.bece_id AND b.admission_id = ber.admission_id
                JOIN users ON users.id = b.user_id
                WHERE b.admission_id = $admission_id
                AND (ber.ca_computed IS NULL OR ber.ca_computed = 0)
                AND b.prev_sch_id = $request->school_id
                GROUP BY bece_id HAVING unUploaded > 4  ORDER BY users.lname ASC;
            ");
                // $applicant = DB::select("
                //     SELECT b.*,users.lname, users.fname, users.mname, users.sex, users.dob, ber.bece_id, ber.ca_computed,
                //     COUNT(IF(ber.ca_computed IS NULL, 1, 0)) as unUploaded
                //     FROM bece_exam_results ber
                //     JOIN bece b ON b.id = ber.bece_id AND b.admission_id = ber.admission_id
                //     JOIN users ON users.userid = b.learner_id
                //     WHERE b.admission_id = $admission_id
                //     AND b.prev_sch_id = $request->school_id
                //     AND b.form_submit_status = 'completed'
                //     GROUP BY bece_id HAVING unUploaded > 4  ORDER BY users.lname ASC;
                // ");
            } else {
                $applicant = DB::select("
                SELECT b.*,users.lname, users.fname, users.mname, users.sex, users.dob, ber.bece_id, ber.ca_computed, users.userid,
                COUNT(IF(ber.ca_computed IS NULL, 1, 0)) as unUploaded
                FROM new_bece_exam_results ber
                JOIN new_beces b ON b.id = ber.bece_id AND b.admission_id = ber.admission_id
                JOIN users ON users.id = b.user_id
                WHERE b.admission_id = $admission_id
                AND ber.ca_computed IS NULL
                AND b.prev_sch_id = $request->school_id
                GROUP BY bece_id HAVING unUploaded > 4  ORDER BY users.lname ASC;
            ");


                // $applicant = DB::select("
                //     SELECT b.*,users.lname, users.fname, users.mname, users.sex, users.dob, ber.bece_id, ber.ca_computed,
                //     COUNT(IF(ber.ca_computed IS NULL, 1, 0)) as unUploaded
                //     FROM bece_exam_results ber
                //     JOIN bece b ON b.id = ber.bece_id AND b.admission_id = ber.admission_id
                //     JOIN users ON users.userid = b.learner_id
                //     WHERE b.admission_id = $admission_id
                //     AND b.prev_sch_id = $request->school_id
                //     AND b.form_submit_status = 'completed'
                //     GROUP BY bece_id HAVING unUploaded > 4  ORDER BY users.lname ASC;
                // ");
            }
            // dd($applicant);
            $no_of_applicants =  count($applicant);
            $row_number = ($no_of_applicants + 7) - 1;                       //  calculate the max row number for the selected class to be uploaded
            // $subjects = Subject::where('division_id', 4)->get();
            // subject by curriculum
            $subjects = Subject::join('programme_subjects as spc', 'spc.subject_id', 'subjects.id')->where([
                'subjects.division_id' => 4,
                'spc.is_bece_subject' => 'yes',
            ])
                ->select(
                    'subjects.id as id',
                    'subjects.subject_code',
                    'subjects.subject_name',
                    'subjects.status',
                    'subjects.division_id',
                    'subjects.updated_at',
                    'subjects.created_at',
                    'subjects.category',
                    'subjects.is_core'
                )->get();
            // dd($subjects);
            $subject_count = count($subjects);
            if ($subject_count == 0) {
                dd('No bece subject set yet!!!');
            }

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
                'HZ',
            );
            // return count($alphabet);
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
                $sheet->setCellValue('B' . ($cell + 7), $applicant[$cell]->userid);     //  auto fill applicant Form Number starting from column B
                // $sheet->setCellValue('B' . ($cell + 7), $applicant[$cell]->applicant_number);     //  auto fill applicant Form Number starting from column B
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
            // $sheet->setCellValue('B6', 'Form Number');            //  set cell B6 to non editable header (Form Number)
            $sheet->setCellValue('B6', 'LIN');            //  set cell B6 to non editable header (Form Number)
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
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
    public function download_bece_attendance_template(Request $request)
    {

        try {


            // $applicant = $request->applicantData;
            // dd($request->admId, $request->school_id);
            //  get applicants from input data sent from the Vue end and hold in variable
            // dd($request->admId);

            $admission_id = $request->admId;
            $admission_payment = AdmissionPayment::where('admission_id', $admission_id)->get();
            $last_admission_payment = $admission_payment[count($admission_payment) - 1]->payment_schedule_id;
            $sch = School::where('id', $request->user()->teacher->school_id)->first();

            if ($sch->school_category == 'private') {
                $applicant =  NewBece::join('users as u', 'u.id', 'new_beces.user_id')
                    ->join('new_transactions as nt', function ($trans) {
                        $trans->on('new_beces.user_id', 'nt.paid_for')
                            ->where('nt.status', 'approved');
                    })
                    ->where([
                        'nt.payment_schedule_id' => $last_admission_payment,
                        'new_beces.admission_id' => $admission_id,
                        'new_beces.prev_sch_id' => $request->school_id,
                        'new_beces.form_submit_status' => 'completed'
                    ])
                    ->whereNotNull('new_beces.applicant_number')
                    ->orderBy('u.lname')
                    ->orderBy('u.fname')
                    ->orderBy('u.mname')
                    ->select('u.lname', 'u.fname', 'u.mname', 'new_beces.*')
                    ->get();
                // $applicant = DB::select("
                // SELECT b.*,users.lname, users.fname, users.mname, users.sex, users.dob, ber.bece_id, ber.ca_computed, COUNT(IF(ber.ca_computed IS NULL, 1, 0)) as unUploaded
                // FROM new_bece_exam_results ber
                // JOIN new_beces b ON b.id = ber.bece_id AND b.admission_id = ber.admission_id
                // JOIN new_transactions nt ON b.user_id = nt.paid_for and nt.status ='approved'
                // JOIN users ON users.id = b.user_id
                // AND payment_schedule_id = $last_admission_payment
                // WHERE b.admission_id = $admission_id
                // AND (ber.ca_computed IS NULL OR ber.ca_computed = 0)
                // AND b.prev_sch_id = $request->school_id
                // AND b.form_submit_status = 'completed'
                // AND b.applicant_number IS NOT NULL
                // GROUP BY bece_id HAVING unUploaded > 4  ORDER BY users.lname ASC;
                // ");
            } else {
                $applicant =  NewBece::join('users as u', 'u.id', 'new_beces.user_id')
                    ->where([
                        'new_beces.admission_id' => $admission_id,
                        'new_beces.prev_sch_id' => $request->school_id,
                        'new_beces.form_submit_status' => 'completed'
                    ])
                    ->whereNotNull('new_beces.applicant_number')
                    ->orderBy('u.lname')
                    ->orderBy('u.fname')
                    ->orderBy('u.mname')
                    ->select('u.lname', 'u.fname', 'u.mname', 'new_beces.*')
                    ->get();
                // dd($applicant);
                // $applicant = DB::select("
                // SELECT b.*,users.lname, users.fname, users.mname, users.sex, users.dob, ber.bece_id, ber.ca_computed,
                // COUNT(IF(ber.ca_computed IS NULL, 1, 0)) as unUploaded
                // FROM new_bece_exam_results ber
                // JOIN new_beces b ON b.id = ber.bece_id AND b.admission_id = ber.admission_id
                // JOIN users ON users.id = b.user_id
                // WHERE b.admission_id = $admission_id
                // AND (ber.ca_computed IS NULL OR ber.ca_computed >= 0)
                // AND b.prev_sch_id = $request->school_id
                // AND b.form_submit_status = 'completed'
                // AND b.applicant_number IS NOT NULL
                // GROUP BY bece_id HAVING unUploaded > 4  ORDER BY users.lname ASC;
                // ");
            }

            $no_of_applicants =  count($applicant);
            $row_number = ($no_of_applicants + 5) - 1;                       //  calculate the max row number for the selected class to be uploaded

            //  declare a new spreadsheet class
            $spreadsheet = new Spreadsheet();
            $security = $spreadsheet->getSecurity();

            $security->setLockWindows(true);
            $security->setLockStructure(true);
            $security->setWorkbookPassword("!OgunMoest2#");

            //  set workbook metadata
            $spreadsheet->getProperties()
                ->setCreator('OGUNMOEST BECE Attendance Upload')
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

            // $sheet->getStyle('D7:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell D6 to the max number of subjects multiplied by number of CAs columns editable
            // $sheet->getColumnDimension('EE')->setVisible(false);    // Hide column EE (this holds the values of exam type Id (BECE))
            // $sheet->getColumnDimension('FF')->setVisible(false);    // Hide column FF (this holds the values of applicant ID)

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

            // $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);     // set cells A1 to D(max subject count) to be bold by picking formatting from the style array
            // $sheet->getStyle('A5:C5')->applyFromArray($outlineArray);
            $sheet->getStyle('A6')->applyFromArray($outlineArray);
            $sheet->getStyle('B6')->applyFromArray($outlineArray);
            $sheet->getStyle('C6')->applyFromArray($outlineArray);

            $sheet->getStyle('A1')->applyFromArray($styleArray);
            $sheet->getStyle('A2')->applyFromArray($styleArray);
            $sheet->getStyle('A3')->applyFromArray($styleArray);
            $sheet->getStyle('A4')->applyFromArray($styleArray);
            $sheet->getStyle('A5')->applyFromArray($styleArray);


            $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
            $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
            $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
            $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to D4

            $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
            $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
            $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3
            $sheet->getRowDimension('4')->setRowHeight(20);                                 //  set row height for row 3
            $sheet->getRowDimension('5')->setRowHeight(20);                                 //  set row height for row 3

            $sheet->mergeCells('A1:D1');                                                    //  merge cells A1 to I1
            $sheet->setCellValue('A1', 'Attendance Sheet for BECE');           //  set non editable data to merged cells starting from cell A1
            $sheet->mergeCells('A2:D2');
            $sheet->getStyle('A2:z2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);                                                    //  merge cells A2 to I2
            $sheet->setCellValue('A2', 'Ogun State Ministry of Education Science and Technology');              //  set non editable data to merged cells starting from cell A2
            $sheet->mergeCells('A3:D3');                                                    //  merge cells A3 to I3
            $sheet->getStyle('A3:d3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);
            $sheet->setCellValue('A3', 'Attendance Download for Basic Education Certification Examination');              //  set non editable data to merged cells starting from cell A3
            $sheet->mergeCells('A4:D4');
            $sheet->getStyle('A4:D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);

            $sheet->setCellValue('A4', 'SCHOOL NAME :' . ' ' . $sch->school_name . '(' .  $sch->school_code . ')');
            //  set non editable data to merged cells starting from cell A3
            $sheet->getStyle('A5:D5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);
            $sheet->setCellValue('A5', '');

            // $sheet->setCellValue('EE1', 'bece');

            $sheet->setCellValue('A6', '#');
            $sheet->getColumnDimension('A')->setWidth(4);
            $sheet->setCellValue('B6', 'Fullname');            //  set cell B6 to non editable header (Form Number)
            $sheet->getColumnDimension('B')->setWidth(40);       //  set column width for column B
            $sheet->setCellValue('C6', 'Form Number');              //  set cell C11 to non editable header (Fullname)
            $sheet->getColumnDimension('C')->setWidth(41);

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
                $sheet->setCellValue('B' . ($cell + 7), $applicant[$cell]->lname . " " . $applicant[$cell]->fname . " " . $applicant[$cell]->mname);               //  auto fill applicant fullname starting from column C
                $sheet->setCellValue('C' . ($cell + 7), $applicant[$cell]->applicant_number);     //  auto fill applicant Form Number starting from column B
                $sheet->getStyle('B' . ($cell + 7))->applyFromArray($outlineArray);
                $sheet->getStyle('C' . ($cell + 7))->applyFromArray($outlineArray);
                $sheet->setCellValue('FF' . ($cell + 7), $applicant[$cell]->id);          //  auto fill student uuid starting from column M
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
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }


    public function school_curriculum_subject(Request $request, $school_id)
    {
        $subjects = Subject::join('programme_subjects as spc', 'spc.subject_id', 'subjects.id')->where([
            'subjects.division_id' => 4,
            'spc.is_bece_subject' => 'yes',
        ])
            ->select(
                'subjects.id as id',
                'subjects.subject_code',
                'subjects.subject_name',
                'subjects.status',
                'subjects.division_id',
                'subjects.updated_at',
                'subjects.created_at',
                'subjects.category',
                'subjects.is_core'
            )->get();
        // dd($subjects);
        $subject_count = count($subjects);
        if ($subject_count == 0) {
            dd('No bece subject set yet!!!');
        }
        return response()->json(['status' => true, 'data' => $subjects], 200);
    }
    public function upload_bece_result(Request $request)
    {
        try {

            $admission_id = $request->input('admissionId');
            // $applicants = Applicant::where(['admission_id' => $admission_id, 'parent_id' => Auth::user()->id])->get();
            // $applicant_count = count($applicants);
            // $row_number = ($applicant_count + 7) - 1;

            // $subjects = Subject::where('division_id', 4)->get();
            $subjects = Subject::join('programme_subjects as spc', 'spc.subject_id', 'subjects.id')->where([
                'subjects.division_id' => 4,
                'spc.is_bece_subject' => 'yes',
            ])
                ->select(
                    'subjects.id as id',
                    'subjects.subject_code',
                    'subjects.subject_name',
                    'subjects.status',
                    'subjects.division_id',
                    'subjects.updated_at',
                    'subjects.created_at',
                    'subjects.category',
                    'subjects.is_core'
                )->get();
            // dd($subjects);
            $subject_count = count($subjects);
            if ($subject_count == 0) {
                dd('No bece subject set yet!!!');
            }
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
                50,
                51,
                52,
                54,
                55,
                56,
                57,
                58,
                59,
                60,
                61,
                62,
                63,
                64,
                65,
                66,
                67,
                68,
                69,
                70,
                71,
                72,
                73,
                74,
                75,
                76,
                77,
                78,
                79,
                80,
                81,
                82,
                83,
                84,
                85,
                86,
                87,
                88,
                89,
                90,
                91,
                92,
                93,
                94,
                95,
                96,
                97,
                98,
                99,
                100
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
                    // dd($applicant_id);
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
                            $this->insert_total_score($applicant_id, $value['subject_id']);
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
        } catch (\Exception $e) {
            return $e;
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


    public function uploadPassport(Request $request)
    {
        $newBeceData = NewBece::where('new_beces.id', $request->id)
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->first();

        $url = $newBeceData->image;


        $path = parse_url($url, PHP_URL_PATH);
        $relativePath = str_replace('/storage/', '', $path);
        // $destination = storage_path($relativePath);

        if (Storage::exists('public/' . $relativePath)) {
            Storage::delete('public/' . $relativePath);
        }

        $bece = NewBece::where('new_beces.id', $request->id)
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->update([
                'u.image' => uploadAvater($request->image, 'avatars/students/', $request->id . uniqid())
            ]);
        return response()->json(['message' => "Passport updated Successfully"], 200);
    }


    public function clearResult(Request $request, $id)
    {
        NewBeceExamResult::where('bece_id', $id)->update([
            'ca_computed' => NULL,
            'CA1' => NULL,
            'CA2' => NULL,
            'CA3' => NULL,
        ]);
        return true;
    }


    public function get_distribution(Request $request)
    {
        $beceSchools =  StateLga::join('schools', 'schools.state_lga_id', 'state_lgas.id');
        if ($request->bece_admissions) {
            $admid = $request->bece_admissions;
            $beceSchools->leftjoin('new_beces', function ($join) use ($admid) {
                $join->on('new_beces.prev_sch_id', 'schools.id');
                $join->where('new_beces.admission_id', $admid);
            });
        }
        if ($request->school_category != 'All') {
            $beceSchools->where('schools.school_category', strtolower($request->school_category));
        }
        $beceSchools->leftjoin('users', 'users.id', 'new_beces.user_id')
            ->select(
                'lganame',
                'sex',
                DB::raw("COUNT(new_beces.user_id) as previous_school_count"),
                DB::raw("COUNT(if(new_beces.user_id AND sex is not null, 1, NULL)) as total"),
                DB::raw("COUNT(if(new_beces.user_id AND sex is not null and sex = 'male', 1, NULL)) as male"),
                DB::raw("COUNT(if(new_beces.user_id AND sex is not null and sex = 'female', 1, NULL)) as female")
            )
            ->orderby('lganame', 'ASC')
            ->groupBy('schools.state_lga_id');



        $beceSchools = $beceSchools->get();
        // build the data
        $data = [];
        foreach ($beceSchools as $key => $value) {
            $data['lga'][] = strtoupper($value->lganame);
            $data['male'][] = $value->male;
            $data['female'][] = $value->female;
            $data['total'][] = $value->total;
            $data['previous_school_count'][] = $value->previous_school_count;
        }
        return response()->json($data, 200);
    }

    public function get_school_distribution(Request $request)
    {
        // get bece school information

        // total school for bece
        // total public school for bece
        // total private school for bece

        // total student for bece
        // total public student for bece
        // total private student for bece

        // total public jss3 student
        // total public male jss3 student
        // total public female jss3 student

        // total private jss3 student
        // total private male jss3 student
        // total private female jss3 student

        $beceSchools =  NewBece::join('schools', 'schools.id', 'new_beces.prev_sch_id');
        if ($request->bece_admissions) {
            $admid = $request->bece_admissions;
            $beceSchools->where('new_beces.admission_id', $admid);
        }
        if ($request->school_category != 'All') {
            $beceSchools->where('schools.school_category', strtolower($request->school_category));
        }
        $beceSchools->select(
            DB::raw("COUNT(new_beces.prev_sch_id) as total_school"),
            DB::raw("COUNT(if(schools.school_category = 'private', 1, NULL)) as private_total_school"),
            DB::raw("COUNT(if(schools.school_category = 'public', 1, NULL)) as public_total_school")
        )
            ->groupBy('schools.id');
        $beceSchools->groupBy('schools.id');


        $beceSchools = $beceSchools->get();

        $beceStudents =  NewBece::join('schools', 'schools.id', 'new_beces.prev_sch_id');
        if ($request->bece_admissions) {
            $admid = $request->bece_admissions;
            $beceStudents->where('new_beces.admission_id', $admid);
        }
        if ($request->school_category != 'All') {
            $beceStudents->where('schools.school_category', strtolower($request->school_category));
        }
        $beceStudents->select(
            DB::raw("COUNT(new_beces.user_id) as total_student"),
            DB::raw("COUNT(if(schools.school_category = 'private', 1, NULL)) as private_total_student"),
            DB::raw("COUNT(if(schools.school_category = 'public', 1, NULL)) as public_total_student")
        );

        $beceStudents = $beceStudents->get();


        $session_term_id = getActiveSessionTerm()->id;
        // $school = School::where('id', $school_id)->first();
        $registrations = Registration::join('users as u', 'u.id', 'registrations.user_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select(
                'u.*',
                'registrations.id as id',
                'registrations.user_id',
                DB::raw("COUNT(users.id) as total_reg_student"),
                DB::raw("COUNT(if(users.sex = 'male', 1, NULL)) as total_reg_male_student"),
                DB::raw("COUNT(if(users.sex = 'female', 1, NULL)) as total_reg_female_student"),

                DB::raw("COUNT(if(users.id AND school.school_category = 'public', 1, NULL) ) as total_pub_reg_student"),
                DB::raw("COUNT(if(users.sex = 'male' AND school.school_category = 'public', 1, NULL)) as total_pub_reg_male_student"),
                DB::raw("COUNT(if(users.sex = 'female' AND school.school_category = 'public', 1, NULL)) as total_pub_reg_female_student"),

                DB::raw("COUNT(if(users.id AND school.school_category = 'private', 1, NULL) ) as total_priv_reg_student"),
                DB::raw("COUNT(if(users.sex = 'male' AND school.school_category = 'private', 1, NULL)) as total_priv_reg_male_student"),
                DB::raw("COUNT(if(users.sex = 'female' AND school.school_category = 'private', 1, NULL)) as total_priv_reg_female_student")
            )
            ->where([
                'session_term_id' => $session_term_id,
                'cp.classes_id' => 13
            ])->count();
        return $registrations;
    }
}
