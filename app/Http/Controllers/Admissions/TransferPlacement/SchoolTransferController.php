<?php

namespace App\Http\Controllers\Admissions\TransferPlacement;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Core\StudentsController;
use App\Models\Admission;
use App\Models\AdmissionSchoolCutOff;
use App\Models\Applicant;
use App\Models\ClassSchool;
use App\Models\PaymentSlot;
use App\Models\Registration;
use App\Models\School;
use App\Models\TransferPlacement;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Reader\Xls\RC4;
use Ramsey\Uuid\Uuid;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class SchoolTransferController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/SchoolTransfer/Index');
    }

    public function unauthorized()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/SchoolTransfer/Unauthorized');
    }
    public function privateIndex()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/SchoolTransfer/PrivateIndex');
    }



    private function verifyPayment($data)
    {

        $post_data = [
            'public_key' => config('bpms.keys.public'),
            'school_code' => config('bpms.keys.school_key'),
            'request_id' => $data['transaction_reference_id'],
        ];
        $response = Http::withBody(json_encode($post_data), 'application/json')
            ->post(config('bpms.url.edutams_bpms') . '/checkout/re-query');

        return $response->json();
    }

    public function get_applicant(Request $request)
    {

        try {

            $user = auth()->user();
            $applicant = '';
            if (empty($request->filters["admission_transfer"])) {
                return [];
            }

            if ($user->user_type_id != 4) {

                $applicant = PaymentSlot::with(['applicants' => function ($q) use ($request) {
                    $q->with(['admission', 'transfer_placement']);
                    $q->where('admission_id', $request->filters["admission_transfer"]);
                }])->where([
                    'agent_user_id' => Auth::user()->id,
                    'admission_id' => $request->filters["admission_transfer"],
                    'status' => 'approved'
                ]);
            }

            if ($user->user_type_id == 4) {
                $applicant = PaymentSlot::with(['applicants' => function ($q) use ($request) {

                    $q->with(['admission', 'transfer_placement']);
                    $q->where('admission_id', $request->filters["admission_transfer"]);
                    // $q->where('admission_id', $admission_id);
                }])->where([
                    'admission_id' => $request->filters["admission_transfer"],
                    'status' => 'approved'
                ]);

                $applicant->whereHas('applicants', function ($q) use ($user) {
                    $q->whereNotNull('learner_id');
                    $q->where('learner_id', $user->userid);
                });
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }



        // $applicant->whereHas('applicants', function($q) use($admission_id) {

        //     if($user->user_type_id == 6) {
        //         $q->where(['agent_user_id'=> Auth::user()->id, 'admission_id' => $admission_id]);

        //     }

        // });


        if ($request->has("filters")) {
            if (!is_null($request->input("filters.slot"))) {
                if ($request->input("filters.slot") == "used")
                    $applicant->whereNotNull('applicant_id');

                if ($request->input("filters.slot") == "not_used")
                    $applicant->whereNull('applicant_id');
            }
        }

        return $applicant->with('user')->orderBy('payment_slots.created_at', 'desc')->get();
    }





    public function get_flagship_schools_for_ce(Request $request)
    {
        $schools =  AdmissionSchoolCutOff::join('schools', 'schools.id', 'admission_school_cut_offs.school_id')
            ->where('admission_id', $request->input('filters.admission_id'));
        //    School::where(['status' => 'active', 'is_model' => 'no']);
        // ->whereIn('school_admission_category_id', [1, 3]);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $schools->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $schools->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $schools->where('school_type_id', $request->input('filters.school_type_id'));
            }
        }

        return $schools->get();
    }

    public function printform()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/SchoolTransfer/PrintForm', ['application_id' => request()['id']]);
    }
    public function printPrivateform()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/SchoolTransfer/PrivatePrintForm', ['application_id' => request()['id']]);
    }


    public function complete(Request $request)
    {
        try {


            $adm = Admission::where('id', $request->admission_id)->first();
            if ($request->is_paid != 'yes') return response('Could not verify paymanet', 405);
            // if($request->is_completed == 'yes') return response('Form already submited', 405);
            if ($adm->status == 'inactive') return response('Admission is not open', 419);

            DB::transaction(function () use ($request) {

                $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->select('cp.classes_id as class_id')
                    ->where('class_schools.id', $request->proposed_class)
                    ->first();



                $adm = Admission::where('id', $request->admission_id)->first();

                //  $admissionQuota = SchoolClassQuota::where([
                //         'session_id' => $adm->session_id,
                //         'school_id' => $request->sch_choice_one,
                //         'class_id' => $data->class_id
                //     ])->first();

                //     if ($admissionQuota->space < 1) {
                //         return response()->json('Quota filled', 406);
                //     }

                $app_num = $adm->app_counter + 1;
                $adm->app_counter = $app_num;
                $adm->save();
                $applicants_details = Applicant::where('id', $request->id)->first();

                $applicants_details->form_number =  'ST_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT);
                // $applicants_details->fname = $request->fname;
                // $applicants_details->lname = $request->lname;
                // $applicants_details->mname = $request->mname;
                // $applicants_details->gender = $request->gender;
                $applicants_details->dob = $request->dob;
                $applicants_details->lga_id = $request->lga_id;
                $applicants_details->address = $request->address;
                $applicants_details->image = $applicants_details->image ?? 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848';
                $applicants_details->p_full_name = $request->p_full_name;
                $applicants_details->p_phone = $request->p_phone;
                $applicants_details->p_address = $request->p_address;
                $applicants_details->prev_sch_name = $request->prev_sch_name;
                $applicants_details->prev_sch_category = $request->prev_sch_category;
                $applicants_details->prev_sch_address = $request->prev_sch_address;
                $applicants_details->prev_sch_lga_id = $request->prev_sch_lga_id;
                $applicants_details->prev_sch_year_one = $request->prev_sch_year_one;
                $applicants_details->prev_sch_cur_class = $data->class_id;
                $applicants_details->p_full_name = $request->p_full_name;
                $applicants_details->p_phone = $request->p_phone;
                $applicants_details->p_address = $request->p_address;
                $applicants_details->prev_sch_head_teacher = $request->prev_sch_head_teacher;
                $applicants_details->sch_choice_one = $request->sch_choice_one;
                $applicants_details->sch_choice_two = $request->sch_choice_two;
                $applicants_details->sch_choice_three = $request->sch_choice_three;
                $applicants_details->is_completed = 'yes';
                $applicants_details->form_submit_status = 'completed';

                $adm->save();
                if ($applicants_details->save()) {
                    if ($request->newImage) {
                        $path = 'applicant_passport/';
                        $passport_name = 'passport_' . Uuid::uuid4() . $adm->app_counter;
                        $update_passport = Applicant::where('id', $request->id)->update([
                            'image' => uploadAvater($request->image, $path, $passport_name)
                        ]);
                    }
                    // Create school transfer entry



                    $school_transfer = TransferPlacement::firstOrNew(
                        [
                            'applicant_id' => $applicants_details->id,
                            // 'school_id' => $request->sch_choice_one,
                            'admission_session_id' => $adm->session_id,

                        ]
                    );
                    $school_transfer->applicant_id = $applicants_details->id;
                    $school_transfer->classes_id = $request->prev_sch_cur_class;
                    $school_transfer->school_id = $request->sch_choice_one;
                    $school_transfer->admission_session_id = $adm->session_id;
                    $school_transfer->status = "pending";
                    if ($applicants_details->learner_id) {
                        $school_transfer->status = "approved";
                    }
                    $school_transfer->proposed_class_id = $request->proposed_class;
                    if ($request->fileUpload != "") {
                        if (strpos($request->fileUpload, ',') !== false) {
                            $imageName = "";
                            $data = explode(',', $request->fileUpload)[1];
                            $data = base64_decode($data);
                            $path = storage_path('app/public/images/');
                            $extension = explode('/', explode(':', substr($request->fileUpload, 0, strpos($request->fileUpload, ';')))[1])[1];
                            $filename = $request->id . '.' . $extension;

                            //  check if file storage path already exists. If No, create a new one
                            if (!File::isDirectory($path)) {
                                File::makeDirectory($path, 0777, true, true);
                            }
                            //  save file in file storage path
                            file_put_contents($path . $filename, $data);
                            $school_transfer->result_uploaded = url('/') . '/storage/images/' . $filename;
                            // $value->imgdat = $filename;
                        }
                    }
                    $school_transfer->save();

                    // if ($update_passport) {

                    return response()->json('Form submit successfully', 200);
                    // }
                    // return response()->json('Unable to  upload passport', 500);
                } else {
                    return response()->json('Unable to submit form', 406);
                }
            });
        } catch (\Exception $th) {
            return $th->getMessage();
        }
    }


    private static function is_base64_encoded($string)
    {
        //this will check if $string is base64 encoded and return true, if it is.
        if (base64_decode($string, true) !== false) {
            return true;
        } else {
            return false;
        }
    }

    public function get_form_applicant_details(Request $request)
    {
        $applicant = Applicant::with(['transfer_placement', 'paymentSlot'])
            ->join('admissions as a', 'a.id', 'applicants.admission_id')
            ->join('apptypes as apt', 'apt.id', 'a.apptype_id')->where([
                'apt.id' => 6,
            ])
            ->where(['applicants.id' => $request->id, 'is_paid' => 'yes'])
            ->select('applicants.*', 'a.admission_name', 'apt.apptype_name')
            ->whereHas('paymentSlot', function ($q) {
                $q->where('status', 'approved');
            })->first();
        if (blank($applicant))   return response()->json([
            'redirect' => url('/admission/transfer_placement/school_transfer')
        ], 219);

        if ($applicant['physical_challeng'] === 1) {
            $applicant['physical_challeng'] = true;
        } else {
            $applicant['physical_challeng'] = false;
        }

        $applicant['physical_challeng_details'] = explode(" , ", $applicant['physical_challeng_details']);

        return $applicant;
    }

    public function get_form_applicant_private_details(Request $request)
    {
        $applicant = Applicant::with(['transfer_placement', 'paymentSlot'])
            ->join('admissions as a', 'a.id', 'applicants.admission_id')
            ->join('apptypes as apt', 'apt.id', 'a.apptype_id')->where([
                'apt.id' => 8,
            ])
            ->where(['applicants.id' => $request->id, 'is_paid' => 'yes'])
            ->select('applicants.*', 'a.admission_name', 'apt.apptype_name')
            ->whereHas('paymentSlot', function ($q) {
                $q->where('status', 'approved');
            })->first();
        if (blank($applicant))   return response()->json([
            'redirect' => url('/admission/transfer_placement/school_transfer/private')
        ], 219);

        if ($applicant['physical_challeng'] === 1) {
            $applicant['physical_challeng'] = true;
        } else {
            $applicant['physical_challeng'] = false;
        }

        $applicant['physical_challeng_details'] = explode(" , ", $applicant['physical_challeng_details']);

        return $applicant;
    }



    public function form(Request $request, $applicant_id)
    {
        $admission = Applicant::join('admissions', 'admissions.id', 'applicants.admission_id')->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('applicants.id', $applicant_id)->first();
        return Inertia::render('Admission/Applicants/TransferPlacement/SchoolTransfer/Form', ['data' => $admission, 'application_id' => $applicant_id]);
    }

    public function formPrivate(Request $request, $applicant_id)
    {
        $admission = Applicant::join('admissions', 'admissions.id', 'applicants.admission_id')->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('applicants.id', $applicant_id)->first();
        return Inertia::render('Admission/Applicants/TransferPlacement/SchoolTransfer/FormPrivate', ['data' => $admission, 'application_id' => $applicant_id]);
    }



    public function create_application(Request $request)
    {
        try {

            if ($request) {

                if ($request->learners_id) {
                    $user = User::where('userid', $request->learners_id)->firstOrFail();
                    $duplicate = Applicant::where([
                        'is_paid' => 'yes',
                        'learner_id' => $request->learners_id,
                        'admission_id' => $request->admission['id']
                    ])->count();
                } else {
                    $duplicate = Applicant::where([
                        'fname' => $request->fname,
                        'lname' => $request->lname,
                        'mname' => $request->mname,
                        'admission_id' => $request->admission['id']
                    ])->count();
                }

                if ($duplicate > 0) {
                    return response()->json(['status' => false, 'message' => 'An application with this information already exist. Please, check the information supplied or contact support'], 500);
                } else {
                    if (!$request->learners_id) {
                        $user = User::create([
                            'fname' => $request->fname,
                            'lname' => $request->lname,
                            'mname' => $request->mname,
                            'sex' => $request->gender,
                            'email_verified_at' => Carbon::now(),
                            'password' => Hash::make('12345678'),
                            'user_type_id' => 4,
                        ]);
                    }
                }

                $adm = Admission::where('id', $request->admission["id"])->first();
                $app_num = $adm->app_counter + 1;
                $adm->app_counter = $app_num;
                $adm->save();

                // dd($adm);
                $no = 'ST_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT);
                // dd($no);
                $createApplicant = Applicant::where([
                    'user_id' => $user->id,
                    'admission_id' => $request->admission['id']
                ])->first();

                if (empty($duplicateApplicant)) {
                    $createApplicant = new Applicant;
                }

                $createApplicant->form_number = $no;
                $createApplicant->fname = $request->fname;
                $createApplicant->lname = $request->lname;
                $createApplicant->mname = $request->mname;
                $createApplicant->gender = $request->gender;
                $createApplicant->image = $request->image;
                $createApplicant->agent_user_id = auth()->user()->id;
                $createApplicant->learner_id = $request->learners_id;
                $createApplicant->address = $request->address;
                $createApplicant->prev_sch_id = $request->prev_sch_id;
                $createApplicant->prev_sch_lga_id = $request->prev_sch_lga_id;
                $createApplicant->prev_sch_name = $request->prev_sch_name;
                $createApplicant->p_full_name = $request->p_full_name;
                $createApplicant->p_phone = $request->p_phone;
                $createApplicant->p_address = $request->p_address;
                $createApplicant->prev_sch_address = $request->prev_sch_address;
                $createApplicant->prev_sch_category = $request->prev_sch_category;
                $createApplicant->prev_sch_email = $request->prev_sch_email;
                $createApplicant->prev_sch_phone = $request->prev_sch_phone;
                $createApplicant->prev_sch_head_teacher = $request->prev_sch_head_teacher;
                $createApplicant->admission_id = $request->admission['id'];
                $createApplicant->user_id = $user->id;
                $createApplicant->session_term_id = $request->admSession;
                // $createApplicant->is_paid = 'yes';
                $createApplicant->save();

                // Add ID to paymentSlot table
                $paymentSlot = PaymentSlot::where('id', $request->paymentSlotId)->update([
                    'applicant_id' => $createApplicant->id
                ]);

                // dd($createApplicant->fresh());

                return response()->json(['status' => true, 'data' => $createApplicant->fresh()]);
            }

            return response()->json(['status' => false, 'message' => 'No student found with the given id. Please, check the information supplied or contact support']);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    public function create_application_private(Request $request)
    {
        try {

            if ($request) {

                if ($request->learners_id) {
                    $user = User::where('userid', $request->learners_id)->firstOrFail();
                    $duplicate = Applicant::where([
                        'is_paid' => 'yes',
                        'learner_id' => $request->learners_id,
                        'admission_id' => $request->admission['id']
                    ])->count();
                } else {
                    $duplicate = Applicant::where([
                        'fname' => $request->fname,
                        'lname' => $request->lname,
                        'mname' => $request->mname,
                        'admission_id' => $request->admission['id']
                    ])->count();
                }

                if ($duplicate > 0) {
                    return response()->json(['status' => false, 'message' => 'An application with this information already exist. Please, check the information supplied or contact support'], 500);
                } else {
                    if (!$request->learners_id) {
                        $user = User::create([
                            'fname' => $request->fname,
                            'lname' => $request->lname,
                            'mname' => $request->mname,
                            'sex' => $request->gender,
                            'email_verified_at' => Carbon::now(),
                            'password' => Hash::make('12345678'),
                            'user_type_id' => 4,
                        ]);
                    }
                }

                $adm = Admission::where('id', $request->admission["id"])->first();
                $app_num = $adm->app_counter + 1;
                $adm->app_counter = $app_num;
                $adm->save();

                // dd($adm);
                $no = 'ST_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT);
                // dd($no);
                $createApplicant = Applicant::where([
                    'user_id' => $user->id,
                    'admission_id' => $request->admission['id']
                ])->first();

                if (empty($duplicateApplicant)) {
                    $createApplicant = new Applicant;
                }

                $createApplicant->form_number = $no;
                $createApplicant->fname = $request->fname;
                $createApplicant->lname = $request->lname;
                $createApplicant->mname = $request->mname;
                $createApplicant->gender = $request->gender;
                $createApplicant->image = $request->image;
                $createApplicant->agent_user_id = auth()->user()->id;
                $createApplicant->learner_id = $request->learners_id;
                $createApplicant->address = $request->address;
                $createApplicant->prev_sch_id = $request->prev_sch_id;
                $createApplicant->prev_sch_lga_id = $request->prev_sch_lga_id;
                $createApplicant->prev_sch_name = $request->prev_sch_name;
                $createApplicant->p_full_name = $request->p_full_name;
                $createApplicant->p_phone = $request->p_phone;
                $createApplicant->p_address = $request->p_address;
                $createApplicant->prev_sch_address = $request->prev_sch_address;
                $createApplicant->prev_sch_category = $request->prev_sch_category;
                $createApplicant->prev_sch_email = $request->prev_sch_email;
                $createApplicant->prev_sch_phone = $request->prev_sch_phone;
                $createApplicant->prev_sch_head_teacher = $request->prev_sch_head_teacher;
                $createApplicant->admission_id = $request->admission['id'];
                $createApplicant->user_id = $user->id;
                $createApplicant->session_term_id = $request->admSession;
                $createApplicant->is_paid = 'yes';
                $createApplicant->save();

                // Add ID to paymentSlot table
                $paymentSlot = PaymentSlot::where('id', $request->paymentSlotId)->update([
                    'applicant_id' => $createApplicant->id
                ]);

                // dd($createApplicant->fresh());

                return response()->json(['status' => true, 'data' => $createApplicant->fresh()]);
            }

            return response()->json(['status' => false, 'message' => 'No student found with the given id. Please, check the information supplied or contact support']);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }



    public function make_payment_bpms(Request $request)
    {
        $amount = 500;
        $userInfo = Auth::user();

        #create a record in the transaction table
        $transaction_reference_id = Str::random(12) . time();

        $transaction = new Transaction([
            'transaction_reference_id' => $transaction_reference_id,
            'user_id' => $userInfo->id,
            'amount' => $amount,
            'transaction_date' => Carbon::now()
        ]);

        $refId = "REF" . Str::random(5) . time();

        $paymentSlot =  PaymentSlot::create(['status' => 'pending', 'reference_id' => $refId, 'agent_user_id' => $userInfo->id]);

        $paymentSlot = PaymentSlot::where(['status' => 'pending', 'reference_id' => $refId])->first();
        // dd($paymentSlot);
        $paymentSlot->transactions()->save($transaction);
        $data = [];
        // $data['application_id'] = $request->id;
        $data['request_id'] =  $transaction_reference_id;
        $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/admission/transactions/pay/callback_home";
        $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
        $data['customer_phone'] = Auth::user()->phone;
        $data['customer_id'] = $userInfo->id;
        $data['amount'] = $amount;
        $data['customer_fname'] = $userInfo->fname;
        $data['customer_lname'] = $userInfo->lname;
        $data['pay_type'] = "School trnasfer |" . $userInfo->lname . "|" . $userInfo->fname . "|" . $amount;
        $data['public_key'] = config('bpms.keys.public');
        $data['private_key'] = config('bpms.keys.private');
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

        return Inertia::render('Admission/Applicants/Pay', ['data' => $data]);
        // return view('test',['data'=> $data]);

    }

    public function allTransfer(Request $request)
    {
        $all = Admission::where('apptype_id', 6)->where('school_type', 'public')->orderBy('status')->orderBy('id')
            ->get();
        return response()->json(["status" => true, "data" => $all]);
    }
    public function privateAllTransfer(Request $request)
    {
        $all = Admission::where('apptype_id', 8)->where('school_type', 'private')->orderBy('status')->orderBy('id')
            ->get();
        return response()->json(["status" => true, "data" => $all]);
    }

    public function allTransferredStudent($transfer_id)
    {
        $allstudent_sch_trans = applicant::where('admission_id', 6)
            ->get();
        return response()->json(["status" => true, "data" => $allstudent_sch_trans]);
    }
}
