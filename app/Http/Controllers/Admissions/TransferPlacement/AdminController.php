<?php

namespace App\Http\Controllers\Admissions\TransferPlacement;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\AdmissionPayment;
use App\Models\Applicant;
use App\Models\Appointment;
use App\Models\ClassSchool;
use App\Models\NewTransaction;
use App\Models\PaymentSlot;
use App\Models\Registration;
use App\Models\ScreeningTestApplicant;
use App\Models\Student;
use App\Models\Transaction;
use App\Models\TransferPlacement;
use App\Models\User;
use Carbon\Carbon;
use App\Models\SessionTerm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Illuminate\Support\Str;
use PDF;

class AdminController extends Controller
{

    public function show_admin_page()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/Admin/Index');
    }

    public function student_index()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/Client/Index');
    }

    public function show_spa_page()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/Admin/Index');
    }

    public function make_payment_transfer(Request $request)
    {
        try {
            #create a record in the transaction table
            $transaction_reference_id = Str::random(12) . time();
            $batch_id =  $batch_id = Str::random(12) . time();
            $app = Applicant::where('id', $request->id)->first();
            $getAdmType = Admission::with(['apptype', 'admission_payments'])->where('id', $request->admission_id)->orderBy('id', 'desc')->first();
            if (!isset($getAdmType->admission_payments[1])) {
                return response()->json(['message' => "Payment not set"], 500);
            }
            $amount = $getAdmType->admission_payments[1]->payment_schedule->amount;
            $userInfo = Auth::user();
            $adname = $getAdmType->session->session_name . "|" . $getAdmType->admission_name . "|" . $userInfo->fname . $userInfo->lname . "|" . $getAdmType->amount;

            $transaction = new NewTransaction([
                'transaction_reference_id' => $transaction_reference_id,
                'user_id' => $userInfo->id,
                'paid_for' => $app->user_id,
                'transaction_description' => $adname,
                'expected_amount' => $amount,
                'batch_id' => $batch_id,
                'payment_schedule_id' => $getAdmType->admission_payments[1]->payment_schedule->id,
                'transaction_date' => Carbon::now()
            ]);
            $transaction->save();

            $data = [];
            $data['application_id'] = $request->id;
            $data['request_id'] =  $transaction_reference_id;
            $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/admission/transfer_placement/transactions/callback_home";
            $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
            $data['customer_phone'] = Auth::user()->phone ?? "08102115556";
            $data['customer_id'] = $request->id;
            $data['amount'] = $amount;
            $data['customer_fname'] = $request->fname;
            $data['customer_lname'] = $request->lname;
            $data['pay_type'] = $adname;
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
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function make_payment_transfer_private(Request $request)
    {
        try {
            #create a record in the transaction table
            $transaction_reference_id = Str::random(12) . time();
            $batch_id =  $batch_id = Str::random(12) . time();
            $app = Applicant::where('id', $request->id)->first();
            $getAdmType = Admission::with(['apptype', 'admission_payments'])->where('id', $request->admission_id)->orderBy('id', 'desc')->first();
            if (!isset($getAdmType->admission_payments[0])) {
                return response()->json(['message' => "Payment not set"], 500);
            }
            $amount = $getAdmType->admission_payments[0]->payment_schedule->amount;
            $userInfo = Auth::user();
            $adname = $getAdmType->session->session_name . "|" . $getAdmType->admission_name . "|" . $userInfo->fname . $userInfo->lname . "|" . $getAdmType->amount;

            $transaction = new NewTransaction([
                'transaction_reference_id' => $transaction_reference_id,
                'user_id' => $userInfo->id,
                'paid_for' => $app->user_id,
                'transaction_description' => $adname,
                'expected_amount' => $amount,
                'batch_id' => $batch_id,
                'payment_schedule_id' => $getAdmType->admission_payments[0]->payment_schedule->id,
                'transaction_date' => Carbon::now()
            ]);
            $transaction->save();

            $data = [];
            $data['application_id'] = $request->id;
            $data['request_id'] =  $transaction_reference_id;
            $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/admission/transfer_placement/transactions/callback_home";
            $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
            $data['customer_phone'] = Auth::user()->phone ?? "08102115556";
            $data['customer_id'] = $request->id;
            $data['amount'] = $amount;
            $data['customer_fname'] = $request->fname;
            $data['customer_lname'] = $request->lname;
            $data['pay_type'] = $adname;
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
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function admit_student(Request $request)
    {
        // dd($request);
        $userRecords = "";

        if ($request->applicants["learner_id"] != null || !empty($request->applicants["learner_id"])) {
            $userRecords = User::where([
                'userid' => $request->applicants["learner_id"]
            ])->firstOrFail();

            $userRecords->image = $request->applicants['image'];

            $student = Student::updateOrCreate(
                ['user_id' => $userRecords->id],
                [
                    'school_id' => $request->school_id,
                    'entry_session_id' => getActiveSessionTerm()->session_id
                ]
            );

            $userRecords->save();
        } else {
            $user = User::where('id', $request->applicants["user_id"])->first();

            if (empty($user)) {
                $instantiateRequest = new Request([
                    "lname" => $request->applicants["lname"],
                    "fname" => $request->applicants["fname"],
                    "mname" => $request->applicants["mname"],
                    "sex" => $request->applicants["gender"],
                    "transfer_placement_id" => $request->id,
                    "school_id" => $request->school_id,
                    "class_id" => "notset",
                    "dob" => $request->applicants["dob"],
                    "lga_id" => $request->applicants["lga_id"],
                    "image" => $request->applicants['image'],
                    "school_transfer_id" => $request->school_id,
                ]);
                $result = $this->create_student($instantiateRequest);
                $user = $result;
            }
            $user->dob = $request->applicants["dob"];
            $user->lga_id = $request->applicants["lga_id"];
            $user->image = $request->applicants['image'];

            $student = Student::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'school_id' => $request->school_id,
                    'entry_session_id' => getActiveSessionTerm()->session_id
                ]
            );
            $generateLearnerId = generate_number(Student::join('sessions as ss', 'ss.id', 'students.entry_session_id')->where(['user_id' => $user->id, 'school_id' => $request->school_id])->first());
            // $user->userid = $generateLearnerId;
            $user->save();
            $student = Student::join('sessions as ss', 'ss.id', 'students.entry_session_id')->where(['user_id' => $user->id, 'school_id' => $request->school_id])->first();
            $transfer_placement = TransferPlacement::where('id', $request->transfer_placement_id)->update([
                'new_learner_id' => $student->user->userid
            ]);

            $userRecords = $student->user;
        }
        $approve_by = json_encode([
            'approver_id' => auth()->user()->id,
            'fname' => auth()->user()->fname,
            'lname' => auth()->user()->lname
        ]);

        if ($userRecords != "") {
            $setToActive = TransferPlacement::where('id', $request->id)->update([
                'status' => 'approved',
                'approved_by' => $approve_by
            ]);
            $admitted = Applicant::where('id', $request->applicants['id'])->update([
                'admitted_school_id' => $request->school_id,
                'learner_id' => $userRecords->userid
            ]);
            // $messg = auth()->user()->fname . " " . auth()->user()->lname . "approved" .
            //     $userRecords->lname . $userRecords->fname . 'school transfer initiation';
            // activity()->log($messg);

            return response('Action succesful');
        };
        return response('Action not  succesful', 405);
    }

    public function remove_entry(Request $request)
    {
        # code...
    }

    private static function create_student(Request $request)
    {

        $request->validate([
            // 'student_id' => 'required',
            'lname' => 'required',
            'fname' => 'required',
            // 'mname' => 'required',
            'sex' => 'required',
            'school_id' => 'required',
            // 'image' => 'required',
            'dob' => 'required'
        ]);

        $user = User::where([
            'lname' => $request->lname,
            'fname' => $request->fname,
            'mname' => $request->mname,
            'sex' => $request->sex,
            'dob' => $request->dob
        ])->first();

        if (empty($user)) {

            $path = 'avatars/students/'; //   define the file storage path to store the file

            // DB::transaction(function () use ($request, $path) {
            $user = User::updateOrCreate(
                [
                    'fname' => $request->fname,
                    // 'userid' => $request->student_id,
                    'lname' => $request->lname,
                    'mname' => $request->mname,
                    'sex' => $request->sex,
                    'dob' => $request->dob
                ],
                [
                    'lga_id' => $request->lga_id,
                    'password' => Hash::make('12345678'),
                    'user_type_id' => 4,
                    'email_verified_at' => now(),
                ]
            );

            // activity()
            // ->on($student)->log('Created a student');
            // });
        }

        return $user;
    }

    public function fetch_report(Request $request)
    {
        $data = TransferPlacement::with(['registration', 'applicants.main_user'])->select('*');
        $data->whereHas('applicants.main_user', function ($query) {
            $query->whereNotNull('id');
        });
        $data->whereHas('applicants.admission', function ($q) use ($request) {
            if ($request->has("school_transfer") && $request->school_transfer == true) {
                $q->whereIn('apptype_id', [6, 8]);
            }
            if ($request->has("special_placement") && $request->has("special_placement") == true) {
                $q->where('apptype_id', 3);
            }

            if ($request->has("relocation") && $request->relocation == true) {
                $q->where('apptype_id', 4);
            }

            if (!is_null($request->input('filters.from'))) {
                if ($request->input('filters.from') == 'outside')
                    $q->whereNull('prev_sch_id');
                else
                    $q->whereNotNull('prev_sch_id');
            }
        });

        if ($request->user()->ministry_staff) {

            $data->whereHas('school', function ($q) use ($request) {
                switch ($request->user()->ministry_staff->ministry_staff_category) {
                    case 'subeb':
                        // $school->where('schools.school_type_id',  1);
                        $q->where('school_type_id', '=', 1);
                        break;
                    case 'tescom':

                        $q->where('school_type_id', '>', 1);
                        // $school->where('schools.school_type_id', '>', 1);
                        break;

                    default:
                        # code...
                        break;
                }
            });
        }


        if ($request->has("filters")) {
            if (!is_null($request->input('filters.ses_id'))) {
                $data->where('admission_session_id', $request->input('filters.ses_id'));
            }

            $data->whereHas('applicants.admission', function ($q) use ($request) {
                $q->where('admission_id', $request->input('filters.admission_id'));
            });

            if (!is_null($request->input('filters.school_id'))) {
                $data->where('school_id', $request->input('filters.school_id')['id']);
            }
            if (!is_null($request->input('filters.status'))) {
                $data->where('status', $request->input('filters.status'));
            }
            $data->whereHas('school', function ($q) use ($request) {

                if ($request->user()->ministry_staff) {
                    if ($request->user()->ministry_staff->staff_type != null) {
                        if ($request->user()->ministry_staff->staff_type == 'zonal') {
                            // $where .= " AND s.state_lga_id = {$request->user()->ministry_staff->zonal_lga_id} ";
                            $q->where('state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
                        }
                    }
                }
                if (!is_null($request->input('filters.lga'))) {
                    $q->where('state_lga_id', $request->input('filters.lga'));
                }

                if (!is_null($request->input('filters.school_category'))) {
                    $q->where('school_category', $request->input('filters.school_category'));
                }

                if (!is_null($request->input('filters.school_type_id'))) {
                    $q->where('school_type_id', $request->input('filters.school_type_id'));
                }
            });


            if (!is_null($request->input("filters.search"))) {
                $data->whereHas('applicants', function ($q) use ($request) {
                    $q->where(function ($w) use ($request) {
                        $w->orWhere('fname', 'LIKE', "%" . $request->input('filters.search') . "%")
                            ->orWhere('lname', 'LIKE', "%" . $request->input('filters.search') . "%")
                            ->orWhere('mname', 'LIKE', "%" . $request->input('filters.search') . "%")
                            ->orWhere('learner_id', 'LIKE', "%" . $request->input('filters.search') . "%");
                    });
                });
            }



            if (!is_null($request->input('filters.class_id'))) {
                $class_id = $request->input('filters.class_id');

                $data->join('class_schools', 'class_schools.id', 'transfer_placements.proposed_class_id')
                    ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
                    ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
                    ->join('classes', 'classes.id', 'class_programmes.classes_id')
                    ->where('classes.id', $class_id);
            }
        }


        $data->orderBy('transfer_placements.created_at', 'desc');
        $data->orderBy('transfer_placements.status', 'asc');
        // dd($data->paginate(40));
        return response()->json($data->paginate(40), 200);
    }


    public function fetch_all_applicant_report(Request $request)
    {
        $data = Applicant::select('applicants.*')
            ->with([
                'transfer_placement.registration',
                'user',
                'admission'
            ])
            ->leftJoin('transfer_placements', 'transfer_placements.applicant_id', '=', 'applicants.id')
            ->leftJoin('registrations', 'registrations.id', '=', 'transfer_placements.admitted_registration_id')
            ->leftJoin('users', 'users.id', '=', 'applicants.user_id')
            ->leftJoin('admissions', 'admissions.id', '=', 'applicants.admission_id')
            ->where('applicants.is_completed', 'no');


        $data->whereHas('admission', function ($q) use ($request) {
            if ($request->has("school_transfer") && $request->school_transfer == true) {
                $q->where('apptype_id', 6);
            }
            if ($request->has("special_placement") && $request->has("special_placement") == true) {
                $q->where('apptype_id', 3);
            }

            if ($request->has("relocation") && $request->relocation == true) {
                $q->where('apptype_id', 4);
            }

            if (!is_null($request->input('filters.from'))) {
                if ($request->input('filters.from') == 'outside')
                    $q->whereNull('prev_sch_id');
                else
                    $q->whereNotNull('prev_sch_id');
            }
        });
        // Apply additional filters based on the request
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.ses_id'))) {
                $data->where('transfer_placements.admission_session_id', $request->input('filters.ses_id'));
            }

            if (!is_null($request->input('filters.school_id'))) {
                $data->where('transfer_placements.school_id', $request->input('filters.school_id')['id']);
            }

            if (!is_null($request->input('filters.status'))) {
                $data->where('transfer_placements.status', $request->input('filters.status'));
            }

            if (!is_null($request->input('filters.class_id'))) {
                $class_id = $request->input('filters.class_id');
                $data->join('class_schools', 'class_schools.id', '=', 'transfer_placements.proposed_class_id')
                    ->join('class_descriptions', 'class_schools.class_description_id', '=', 'class_descriptions.id')
                    ->join('class_programmes', 'class_programmes.id', '=', 'class_descriptions.class_programme_id')
                    ->join('classes', 'classes.id', '=', 'class_programmes.classes_id')
                    ->where('classes.id', $class_id);
            }
        }

        // Apply sorting
        $data->orderBy('transfer_placements.created_at', 'desc')
            ->orderBy('transfer_placements.status', 'asc');

        // Paginate and return the data
        return response()->json($data->paginate(40), 200);
    }

    // public function fetch_report_outside(Request $request)
    // {
    //     $data = TransferPlacement::with('registration')->select('*');

    //     $data->whereHas('applicants.admission', function ($q) use ($request) {
    //         if ($request->has("school_transfer") && $request->school_transfer == true) {
    //             $q->where('apptype_id', 6);
    //         }
    //         if ($request->has("special_placement") && $request->has("special_placement") == true) {
    //             $q->where('apptype_id', 3);
    //         }

    //         if ($request->has("relocation") && $request->relocation == true) {
    //             $q->where('apptype_id', 4);
    //         }
    //     });
    //     $data->whereHas('applicants', function ($q) use ($request) {
    //         $q->whereNull('learner_id');
    //     });

    //     if ($request->user()->ministry_staff) {

    //         $data->whereHas('school', function ($q) use ($request) {
    //             switch ($request->user()->ministry_staff->ministry_staff_category) {
    //                 case 'subeb':
    //                     // $school->where('schools.school_type_id',  1);
    //                     $q->where('school_type_id', '=', 1);
    //                     break;
    //                 case 'tescom':

    //                     $q->where('school_type_id', '>', 1);
    //                     // $school->where('schools.school_type_id', '>', 1);
    //                     break;

    //                 default:
    //                     # code...
    //                     break;
    //             }
    //         });
    //     }


    //     if ($request->has("filters")) {
    //         if (!is_null($request->input('filters.ses_id'))) {
    //             $data->where('admission_session_id', $request->input('filters.ses_id'));
    //         }
    //         if (!is_null($request->input('filters.school_id'))) {
    //             $data->where('school_id', $request->input('filters.school_id')['id']);
    //         }
    //         if (!is_null($request->input('filters.status'))) {
    //             $data->where('status', $request->input('filters.status'));
    //         }
    //         $data->whereHas('school', function ($q) use ($request) {

    //             if ($request->user()->ministry_staff) {
    //                 if ($request->user()->ministry_staff->staff_type != null) {
    //                     if ($request->user()->ministry_staff->staff_type == 'zonal') {
    //                         // $where .= " AND s.state_lga_id = {$request->user()->ministry_staff->zonal_lga_id} ";
    //                         $q->where('state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
    //                     }
    //                 }
    //             }
    //             if (!is_null($request->input('filters.lga'))) {
    //                 $q->where('state_lga_id', $request->input('filters.lga'));
    //             }

    //             if (!is_null($request->input('filters.school_category'))) {
    //                 $q->where('school_category', $request->input('filters.school_category'));
    //             }

    //             if (!is_null($request->input('filters.school_type_id'))) {
    //                 $q->where('school_type_id', $request->input('filters.school_type_id'));
    //             }
    //         });


    //         if (!is_null($request->input("filters.search"))) {
    //             $data->whereHas('applicants', function ($q) use ($request) {
    //                 $q->where(function ($w) use ($request) {
    //                     $w->orWhere('fname', 'LIKE', "%" . $request->input('filters.search') . "%")
    //                         ->orWhere('lname', 'LIKE', "%" . $request->input('filters.search') . "%")
    //                         ->orWhere('mname', 'LIKE', "%" . $request->input('filters.search') . "%")
    //                         ->orWhere('learner_id', 'LIKE', "%" . $request->input('filters.search') . "%");
    //                 });
    //             });
    //         }


    //         if (!is_null($request->input('filters.class_id'))) {
    //             $class_id = $request->input('filters.class_id');

    //             $data->join('class_schools', 'class_schools.id', 'transfer_placements.proposed_class_id')
    //                 ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
    //                 ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
    //                 ->join('classes', 'classes.id', 'class_programmes.classes_id')
    //                 ->where('classes.id', $class_id);
    //         }
    //     }
    //     $data->whereHas('applicants', function ($q) use ($request) {
    //         $q->orderBy('lname', 'asc');
    //     });
    //     $data->orderBy('transfer_placements.created_at', 'desc');
    //     $data->orderBy('transfer_placements.status', 'asc');
    //     // dd($data->paginate(40));
    //     return response()->json($data->paginate(40), 200);
    // }

    public function getNameResemblance(Request $request, $applicant_id)
    {
        $applicant = Applicant::with('main_user')->where('id', $applicant_id)->firstOrFail();
        $users = studentNameResemblance($applicant->main_user->fname, $applicant->main_user->lname, $applicant->main_user->mname);

        return response()->json(['status' => true, 'data' => $users]);
    }

    public function reverse_admission(Request $request)
    {
        $data = TransferPlacement::where('id', $request->id)->first();

        $applicant = Applicant::where('id', $data->applicant_id)->update([
            'form_submit_status' => 'pending',
            'is_completed' => 'no',
        ]);

        if ($data->delete()) return response('Action successful', 200);

        return response('Action not successful', 400);
    }

    public function admin_analytics(Request $request)
    {
        $where = "";
        if (!is_null($request->input('filters.ses_id'))) {
            $ses_id = $request->input('filters.ses_id');

            $where .= " AND sl.admission_session_id ='$ses_id'";
        }
        if (!is_null($request->input('filters.school_id'))) {


            $school_id = $request->input('filters.school_id')['id'];
            // dd($school_id);

            $where .= " AND sl.school_id ='$school_id'";
        }
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $where .= " AND s.state_lga_id = {$request->user()->ministry_staff->zonal_lga_id} ";
        }
        if (!is_null($request->input('filters.lga'))) {
            $lgaId = $request->input('filters.lga');

            $where .= " AND s.state_lga_id ='$lgaId'";
        }

        if (!is_null($request->input('filters.school_category'))) {
            $catId = $request->input('filters.school_category');
            $where .= " AND s.school_category = '$catId' ";
        }

        if (!is_null($request->input('filters.school_type_id'))) {
            $typeId = $request->input('filters.school_type_id');

            $where .= " AND s.school_type_id = '$typeId' ";
        }
        if (!is_null($request->input('filters.status'))) {
            $status = $request->input('filters.status');

            $where .= " AND sl.status = '$status' ";
        }


        if ($request->has("school_transfer") && $request->school_transfer == true) {

            $where .= " AND amd.apptype_id = '6'";
        }

        if ($request->has("special_placement") && $request->special_placement == true) {

            $where .= " AND amd.apptype_id = '3'";
        }

        if ($request->has("relocation") && $request->relocation == true) {

            $where .= " AND amd.apptype_id = '4'";
        }




        // if($school_type_id && $school_type_id > 0){
        //     $where .= " AND s.school_type_id = $school_type_id ";
        // }
        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    // $school->where('schools.school_type_id',  1);
                    $where .= " AND s.school_type_id = 1 ";
                    break;
                case 'tescom':
                    $where .= " AND s.school_type_id > 1 ";
                    // $school->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        $state_id = config('moest.state_id');
        $query = DB::select("SELECT COUNT(sl.id) AS total,
         COUNT(IF(LOWER(ap.gender) = 'male',1, NULL)) AS total_male,
         COUNT(IF(LOWER(ap.gender) = 'female',1,NULL)) AS total_female,

         COUNT(IF(ap.learner_id <> '', 1, NULL)) AS within_ogun_state,
         COUNT(IF(ap.learner_id <> '' AND LOWER(ap.gender) = 'male', 1, NULL)) AS within_ogun_state_male,
         COUNT(IF(ap.learner_id <> '' AND LOWER(ap.gender) = 'female', 1, NULL)) AS within_ogun_state_female,

         COUNT(IF(ap.learner_id is NULL, 1, NULL)) AS outside_ogun_state,
         COUNT(IF(ap.learner_id is NULL AND LOWER(ap.gender) = 'male', 1, NULL)) AS outside_ogun_state_male,
         COUNT(IF(ap.learner_id is NULL AND LOWER(ap.gender) = 'female', 1, NULL)) AS outside_ogun_state_female,

         COUNT(IF(sl.status = 'pending', 1, NULL)) AS pending,
         COUNT(IF(sl.status = 'approved', 1, NULL)) AS approved,
         COUNT(IF(sl.status = 'declined', 1, NULL)) AS declined



        FROM transfer_placements sl
        JOIN applicants ap ON sl.applicant_id = ap.id
        JOIN admissions amd ON ap.admission_id = amd.id
        JOIN schools s ON sl.school_id = s.id
        JOIN state_lgas stl ON s.state_lga_id = stl.id
        $where
        WHERE stl.state_id = $state_id
        ");
        return ($query);
    }

    public function change_status(Request $request)
    {
        $data = TransferPlacement::where('id', $request->id)->update([
            'status' => $request->status
        ]);

        return true;
    }

    public function mergeStudent(Request $request, $applicant_id)
    {
        $applicant = Applicant::with('user')->where('id', $applicant_id)->firstOrFail();
        $user = User::where('id', $request->user_id)->first();
        if (empty($user)) {
            return response()->json('Invalid User ID Sent');
        }
        NewTransaction::where('paid_for', $applicant->user_id)->update([
            'paid_for' => $request->user_id
        ]);

        $applicant->learner_id = $user->userid;
        $applicant->user_id = $request->user_id;
        $applicant->save();

        return response()->json(['status' => true, 'data' => $applicant]);
    }

    public function fetch_applicants(Request $request)
    {
        $data = TransferPlacement::with(['registration' => function ($q) {
            // $q->where('id', 'transfer_placements.admitted_registration_id');
        }])->where([
            'school_id' => $request->user()->teacher->school_id,
            'status' => 'approved'
        ])->select('*');

        if ($request->has("filters")) {
            if (!is_null($request->input("filters.search"))) {
                $data->whereHas('applicants', function ($q) use ($request) {
                    $q->where('fname', 'LIKE', "%" . $request->input('filters.search') . "%");
                    $q->orWhere('lname', 'LIKE', "%" . $request->input('filters.search') . "%");
                    $q->orWhere('mname', 'LIKE', "%" . $request->input('filters.search') . "%");
                });
            }
        }

        return response()->json($data->orderBy('created_at', 'desc')->paginate(40), 200);
    }

    private function verifyAutocreditPayment($data)
    {
        $transref = $data['transaction_reference_id'];
        $private_key = config('autocredit.keys.private');
        $url = config('autocredit.url.creditpay');
        $url =  $url . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref";
        $response = Http::get($url);
        return $response->json();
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

    public function add_to_class(Request $request)
    {
        // dd($request->all());

        $userRecords = "";
        if ($request->applicants["learner_id"] != null || $request->new_learner_id != null) {

            $learnerId = $request->applicants["learner_id"] != null ? $request->applicants["learner_id"] : $request->new_learner_id;
            $userRecords = User::where([
                'userid' => $learnerId
            ])->firstOrFail();

            // dd(getActiveSessionTerm()->id);

            // $userRecords->image = $request->result_uploaded;

            // $session_term_id = SessionTerm::where(['session_id' => $request->admission_session_id, 'term_id' => 1])->first()->id;
            $registration = Registration::updateOrCreate(
                [
                    'user_id' => $userRecords->id,
                    'session_term_id' => $request->applicants["session_term_id"] ?? getActiveSessionTerm()->id
                ],
                [
                    'school_id' => $request->user()->teacher->school_id,
                    'class_school_id' => $request->class_school_id,
                ]
            );
            // $registration = Registration::firstOrNew([
            //     'user_id' => $userRecords->id,
            //     'session_term_id' => getActiveSessionTerm()->id
            // ]);

            // $registration->school_id = $request->user()->teacher->school_id;
            // $registration->class_school_id = $request->class_school_id;
            // $registration->save();

            $student = Student::where('user_id', $userRecords->id)->update([
                'school_id' => $request->user()->teacher->school_id
            ]);

            // Update admitted registration id
            $school_transfer = TransferPlacement::where('id', $request->id)->update([
                'admitted_registration_id' => $registration->id
            ]);

            // $userRecords->save();
        }

        $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
            " added  " .  $userRecords['fname'] . ' ' . $userRecords['lname'] . $userRecords['mname'] . " to Class";

        // dd($messg);
        activity()->log($messg);

        if ($userRecords != "")  return response('Action succesful');
        return response('Action not  succesful', 405);
    }

    public function get_school_classes($school_id)
    {
        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->join('programmes as p', 'cp.programme_id', 'p.id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'p.name as p_name')

            ->where('class_schools.school_id', $school_id)->orderBy('cd.id');
        // dd($data);
        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function get_school_classes_transfer($school_id)
    {
        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->join('programmes as p', 'cp.programme_id', 'p.id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'p.name as p_name')

            ->where('class_schools.school_id', $school_id)
            ->whereNotIn('c.id', [1, 2, 3, 4, 5, 16])
            ->orderBy('cd.id');
        // dd($data);
        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function getNameResemblanceApplicant(Request $request, $applicant_id)
    {
        // check if the student has no learner ID;
        $users = null;
        $applicant = Applicant::with('user')->where('id', $applicant_id)->firstOrFail();
        if (empty($applicant->learner_id))
            $users = studentNameResemblance($applicant->fname, $applicant->lname, $applicant->mname);

        return response()->json(['status' => true, 'data' => $users]);
    }

    public function make_payment(Request $request)
    {
        $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);
        $userInfo = Auth::user();
        $batch_id =  $batch_id = Str::random(12) . time();

        #create a record in the transaction table
        $transaction_reference_id = Str::random(12) . time();
        $getAdmType = Admission::with(['apptype', 'admission_payments'])->where('id', $request->admission_id)->first();
        $amount = $getAdmType->admission_payments[0]->payment_schedule->amount;
        $adname = $getAdmType->session->session_name . "|" . $getAdmType->admission_name . "|" . $userInfo->fname . $userInfo->lname . "|" . $amount;
        $refId = "REF" . Str::random(5) . time();
        if ($getAdmType->admission_payments[0]->payment_schedule->status != 'inactive') {

            $transaction = new NewTransaction([
                'transaction_reference_id' => $transaction_reference_id,
                'user_id' => $userInfo->id,
                'paid_for' => $userInfo->id,
                'transaction_description' => $adname,
                'expected_amount' => $amount,
                'batch_id' => $batch_id,
                'payment_schedule_id' => $getAdmType->admission_payments[0]->payment_schedule->id,
                'transaction_date' => Carbon::now()
            ]);
            // $app_id='';

            if ($userInfo->user_type_id == 4) {

                // return $request->admission["id"];
                $adm = Admission::where('id', $request->admission_id)->first();
                $app_num = $adm->app_counter + 1;
                $adm->app_counter = $app_num;
                $adm->save();

                // dd($adm);
                $no = 'ST_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT);
                // dd($no);

                $getPrevSchHeadTeacher = Appointment::with('user')->where('school_id', $request->user()->student->school->id)->first();
                $getName = $getPrevSchHeadTeacher && $getPrevSchHeadTeacher->user != null ? $getPrevSchHeadTeacher->user->fname . ' ' .  $getPrevSchHeadTeacher->user->lname : '';
                // dd($getPrevSchHeadTeacher->user);

                $parentFullname = $userInfo->userGuardian != null ? $userInfo->userGuardian->guardianInfo->fname . ' ' . $userInfo->userGuardian->guardianInfo->lname   : null;
                $parentPhone = $userInfo->userGuardian != null ? $userInfo->userGuardian->guardianInfo->phone : null;
                $parentAddress = $userInfo->userGuardian != null ? $userInfo->userGuardian->guardianInfo->address : null;

                $createApplicant = new Applicant;

                $createApplicant->form_number = $no;
                $createApplicant->fname = $userInfo->fname;
                $createApplicant->lname = $userInfo->lname;
                $createApplicant->mname = $userInfo->mname;
                $createApplicant->gender = $userInfo->sex;
                $createApplicant->image = $userInfo->image;
                $createApplicant->agent_user_id = $userInfo->id;
                $createApplicant->learner_id = $userInfo->userid;
                $createApplicant->address = $userInfo->address;
                $createApplicant->p_full_name = $parentFullname;
                $createApplicant->p_phone = $parentPhone;
                $createApplicant->p_address = $parentAddress;
                $createApplicant->prev_sch_id = $request->user()->student->school->id;
                $createApplicant->prev_sch_lga_id = $request->user()->student->school->state_lga_id;
                $createApplicant->prev_sch_name = $request->user()->student->school->school_name;
                $createApplicant->prev_sch_address = $request->user()->student->school->address;
                $createApplicant->prev_sch_category = $request->user()->student->school->school_category;
                $createApplicant->prev_sch_email = $request->user()->student->school->school_email;
                $createApplicant->prev_sch_phone = $request->user()->student->school->school_phone;
                $createApplicant->prev_sch_head_teacher = $getName;
                $createApplicant->admission_id = $request->admission_id;
                $createApplicant->user_id = $userInfo->id;
                // $createApplicant->is_paid = 'yes';
                $createApplicant->save();





                $paymentSlot =  PaymentSlot::create([
                    'status' => 'pending',
                    'reference_id' => $transaction_reference_id,
                    'agent_user_id' => $userInfo->id,
                    'applicant_id' => $createApplicant->id,
                    'admission_id' => $request->admission_id

                ]);

                $paymentSlot = PaymentSlot::where(['status' => 'pending', 'reference_id' => $transaction_reference_id])->first();

                // global $app_id;
                // $app_id = $createApplicant->id;

            } else {

                $paymentSlot =  PaymentSlot::create([
                    'status' => 'pending',
                    'reference_id' => $transaction_reference_id,
                    'agent_user_id' => $userInfo->id,
                    'admission_id' => $request->admission_id

                ]);

                $paymentSlot = PaymentSlot::where(['status' => 'pending', 'reference_id' => $transaction_reference_id])->first();
            }
            $transaction->save();

            $data = [];
            // $data['application_id'] = $request['id'];
            $data['request_id'] =  $transaction_reference_id;
            $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
            $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
            $data['customer_id'] = $request['id'];
            $data['amount'] = $amount;
            $data['customer_fname'] = $userInfo->fname;
            $data['customer_lname'] = $userInfo->lname;
            $data['customer_mname'] = $userInfo->mname;
            $data['pay_type'] = $adname;
            $data['public_key'] = config('skoolPay.keys.public');
            $data['private_key'] = config('skoolPay.keys.private');
            $data['merchant_id'] = config('skoolPay.keys.merchant_id');
            $data['transaction_items'][] = [
                "item_description" => "Platform fee payment for " . $adname,
                "item_amount" => $amount,
                "item_revenue_code" => $transaction['payment_schedule']['payment_name']['revenue_code']
            ];

            return  $data;
        } else {
            return  response()->json(['status' => false, 'message' => "Payment Schedule is not set for this admission"], 500);
        }
    }

    public function make_payment_private(Request $request)
    {
        $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);
        $userInfo = Auth::user();
        $batch_id =  $batch_id = Str::random(12) . time();

        #create a record in the transaction table
        $transaction_reference_id = Str::random(12) . time();
        $getAdmType = Admission::with(['apptype', 'admission_payments'])->where('id', $request->admission_id)->first();
        $amount = $getAdmType->admission_payments[0]->payment_schedule->amount;
        $adname = $getAdmType->session->session_name . "|" . $getAdmType->admission_name . "|" . $userInfo->fname . $userInfo->lname . "|" . $amount;
        $refId = "REF" . Str::random(5) . time();
        if ($getAdmType->admission_payments[0]->payment_schedule->status != 'inactive') {

            $transaction = new NewTransaction([
                'transaction_reference_id' => $transaction_reference_id,
                'user_id' => $userInfo->id,
                'paid_for' => $userInfo->id,
                'transaction_description' => $adname,
                'expected_amount' => $amount,
                'batch_id' => $batch_id,
                'payment_schedule_id' => $getAdmType->admission_payments[0]->payment_schedule->id,
                'transaction_date' => Carbon::now()
            ]);
            // $app_id='';

            if ($userInfo->user_type_id == 4) {

                // return $request->admission["id"];
                $adm = Admission::where('id', $request->admission_id)->first();
                $app_num = $adm->app_counter + 1;
                $adm->app_counter = $app_num;
                $adm->save();

                // dd($adm);
                $no = 'ST_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT);
                // dd($no);

                $getPrevSchHeadTeacher = Appointment::with('user')->where('school_id', $request->user()->student->school->id)->first();
                $getName = $getPrevSchHeadTeacher && $getPrevSchHeadTeacher->user != null ? $getPrevSchHeadTeacher->user->fname . ' ' .  $getPrevSchHeadTeacher->user->lname : '';
                // dd($getPrevSchHeadTeacher->user);

                $parentFullname = $userInfo->userGuardian != null ? $userInfo->userGuardian->guardianInfo->fname . ' ' . $userInfo->userGuardian->guardianInfo->lname   : null;
                $parentPhone = $userInfo->userGuardian != null ? $userInfo->userGuardian->guardianInfo->phone : null;
                $parentAddress = $userInfo->userGuardian != null ? $userInfo->userGuardian->guardianInfo->address : null;

                $createApplicant = new Applicant;

                $createApplicant->form_number = $no;
                $createApplicant->fname = $userInfo->fname;
                $createApplicant->lname = $userInfo->lname;
                $createApplicant->mname = $userInfo->mname;
                $createApplicant->gender = $userInfo->sex;
                $createApplicant->image = $userInfo->image;
                $createApplicant->agent_user_id = $userInfo->id;
                $createApplicant->learner_id = $userInfo->userid;
                $createApplicant->address = $userInfo->address;
                $createApplicant->p_full_name = $parentFullname;
                $createApplicant->p_phone = $parentPhone;
                $createApplicant->p_address = $parentAddress;
                $createApplicant->prev_sch_id = $request->user()->student->school->id;
                $createApplicant->prev_sch_lga_id = $request->user()->student->school->state_lga_id;
                $createApplicant->prev_sch_name = $request->user()->student->school->school_name;
                $createApplicant->prev_sch_address = $request->user()->student->school->address;
                $createApplicant->prev_sch_category = $request->user()->student->school->school_category;
                $createApplicant->prev_sch_email = $request->user()->student->school->school_email;
                $createApplicant->prev_sch_phone = $request->user()->student->school->school_phone;
                $createApplicant->prev_sch_head_teacher = $getName;
                $createApplicant->admission_id = $request->admission_id;
                $createApplicant->user_id = $userInfo->id;
                $createApplicant->save();





                $paymentSlot =  PaymentSlot::create([
                    'status' => 'pending',
                    'reference_id' => $transaction_reference_id,
                    'agent_user_id' => $userInfo->id,
                    'applicant_id' => $createApplicant->id,
                    'admission_id' => $request->admission_id

                ]);

                $paymentSlot = PaymentSlot::where(['status' => 'pending', 'reference_id' => $transaction_reference_id])->first();

                // global $app_id;
                // $app_id = $createApplicant->id;

            } else {

                $paymentSlot =  PaymentSlot::create([
                    'status' => 'pending',
                    'reference_id' => $transaction_reference_id,
                    'agent_user_id' => $userInfo->id,
                    'admission_id' => $request->admission_id

                ]);

                $paymentSlot = PaymentSlot::where(['status' => 'pending', 'reference_id' => $transaction_reference_id])->first();
            }
            $transaction->save();

            $data = [];
            // $data['application_id'] = $request['id'];
            $data['request_id'] =  $transaction_reference_id;
            $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
            $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
            $data['customer_id'] = $request['id'];
            $data['amount'] = $amount;
            $data['customer_fname'] = $userInfo->fname;
            $data['customer_lname'] = $userInfo->lname;
            $data['customer_mname'] = $userInfo->mname;
            $data['pay_type'] = $adname;
            $data['public_key'] = config('skoolPay.keys.public');
            $data['private_key'] = config('skoolPay.keys.private');
            $data['merchant_id'] = config('skoolPay.keys.merchant_id');
            $data['transaction_items'][] = [
                "item_description" => "Platform fee payment for " . $adname,
                "item_amount" => $amount,
                "item_revenue_code" => $transaction['payment_schedule']['payment_name']['revenue_code']
            ];

            return  $data;
        } else {
            return  response()->json(['status' => false, 'message' => "Payment Schedule is not set for this admission"], 500);
        }
    }




    public function callback_autocredit(Request $request)
    {
        $record = "";
        if ($request->has("modal_histories")) {
            $record = NewTransaction::where('id', $request->request_id)->first();
        } else {

            $record = NewTransaction::where('transaction_reference_id', $request->request_id)->first();
        }

        $payment = verifySkoolPayment($record->transaction_reference_id, $record->user_id);
        $status = $payment['status'] ?? false;

        if ($status == 'approved') {
            $amount = $payment['amount'] ?? 0;
            if ($amount < $record->expected_amount) return response('Invalid amount', 400);
            $record->status = 'approved';

            $record->amount_paid = $payment['amount'];

            PaymentSlot::where('reference_id', $record->transaction_reference_id)->update([
                'status' =>  'approved'
            ]);
        } else {
            $record->status = "DECLINED";
            PaymentSlot::where('reference_id', $record->transaction_reference_id)->update([
                'status' => 'declined'
            ]);
            $record->amount_paid = 0.0;
        }
        $record->raw_response = $payment;
        $record->save();

        if ($payment['status'] == 'APPROVED') {
            PaymentSlot::where('reference_id', $record->transaction_reference_id)->update([
                'status' => 'approved'
            ]);
        }


        return $record;
    }

    public function fetch_payment_history(Request $request, $user_id)
    {
        $applicant = PaymentSlot::where('id', $user_id)->first();
        $history = Transaction::where('transactionable_id', $user_id)->get();

        foreach ($history as $value) {

            $value['raw_response'] = json_decode($value['raw_response'], true);
        }


        return  response()->json(['history' => $history, 'user' => $applicant]);
    }

    public function fetch_all_payment_history(Request $request)
    {
        $list_of_paymentSlots = array_column(PaymentSlot::where([
            'agent_user_id' => auth()->user()->id,
            'admission_id' => $request->admission_id
        ])->select('id')->get()->toArray(), "id");

        $list_of_applicants = array_column(Applicant::where([
            'agent_user_id' => auth()->user()->id,
            'admission_id' => $request->admission_id
        ])->select('id')->get()->toArray(), "id");

        $transactionablesId = array_merge($list_of_paymentSlots, $list_of_applicants);


        $getAdmType = Admission::with(['apptype', 'admission_payments'])->where('id', $request->admission_id)->first();

        if ($request->singleTransaction) {
            $history = NewTransaction::select('new_transactions.id');
            $history->join('payment_slots', function ($on) use ($request) {
                $on->on('payment_slots.reference_id', 'new_transactions.transaction_reference_id');
                $on->where('payment_slots.applicant_id', $request->transactionable_id);
            });
            $history = $history->pluck('id')->toArray();

            $history2 = [0];
            $userSlot = Applicant::where('id', $request->transactionable_id)->first();
            if (!empty($userSlot)) {
                $history2 = NewTransaction::select('new_transactions.id');
                $history2->where(function ($where) use ($userSlot, $getAdmType) {
                    $where->where('new_transactions.paid_for', $userSlot->user_id);
                    $where->where('new_transactions.payment_schedule_id', $getAdmType->admission_payments[1]->payment_schedule_id);
                });
                $history2 = $history2->pluck('id')->toArray() ?? [0];
            }

            $historyArray = [...$history, ...$history2];

            $allHistory = NewTransaction::whereIn('id', $historyArray);

            $history = $allHistory;
        } else {
            $history = NewTransaction::query();
            $history->where([
                'new_transactions.user_id' => auth()->user()->id
            ])->whereIn('payment_schedule_id', [$getAdmType->admission_payments[0]->payment_schedule_id, $getAdmType->admission_payments[1]->payment_schedule_id]);
        }

        if ($request->has("filters")) {
            // if (!is_null($request->input("filters.gateway_type"))) {
            //     $history->where('gateway_type', $request->input("filters.gateway_type"));
            // }
            if (!is_null($request->input("filters.status"))) {
                $history->where('status', $request->input("filters.status"));
            }
            if (!is_null($request->input("filters.transaction_reference_id"))) {
                $history->where('transaction_reference_id', $request->input("filters.transaction_reference_id"));
            }
        }

        $history = $history->orderBy('new_transactions.created_at', 'desc')->paginate(10);

        foreach ($history as $value) {

            $value['raw_response'] = json_decode($value['raw_response'], true);
        }

        return  response()->json(['history' => $history]);
    }
    public function fetch_all_payment_private_history(Request $request)
    {
        $list_of_paymentSlots = array_column(PaymentSlot::where([
            'agent_user_id' => auth()->user()->id,
            'admission_id' => $request->admission_id
        ])->select('id')->get()->toArray(), "id");

        $list_of_applicants = array_column(Applicant::where([
            'agent_user_id' => auth()->user()->id,
            'admission_id' => $request->admission_id
        ])->select('id')->get()->toArray(), "id");

        $transactionablesId = array_merge($list_of_paymentSlots, $list_of_applicants);


        $getAdmType = Admission::with(['apptype', 'admission_payments'])->where('id', $request->admission_id)->first();

        if ($request->singleTransaction) {
            $history = NewTransaction::select('new_transactions.id');
            $history->join('payment_slots', function ($on) use ($request) {
                $on->on('payment_slots.reference_id', 'new_transactions.transaction_reference_id');
                $on->where('payment_slots.applicant_id', $request->transactionable_id);
            });
            $history = $history->pluck('id')->toArray();

            $history2 = [0];
            $userSlot = Applicant::where('id', $request->transactionable_id)->first();
            if (!empty($userSlot)) {
                $history2 = NewTransaction::select('new_transactions.id');
                $history2->where(function ($where) use ($userSlot, $getAdmType) {
                    $where->where('new_transactions.paid_for', $userSlot->user_id);
                    $where->where('new_transactions.payment_schedule_id', $getAdmType->admission_payments[0]->payment_schedule_id);
                });
                $history2 = $history2->pluck('id')->toArray() ?? [0];
            }

            $historyArray = [...$history, ...$history2];

            $allHistory = NewTransaction::whereIn('id', $historyArray);

            $history = $allHistory;
        } else {
            $history = NewTransaction::query();
            $history->where([
                'new_transactions.user_id' => auth()->user()->id
            ])->whereIn('payment_schedule_id', [$getAdmType->admission_payments[0]->payment_schedule_id, $getAdmType->admission_payments[0]->payment_schedule_id]);
        }

        if ($request->has("filters")) {
            // if (!is_null($request->input("filters.gateway_type"))) {
            //     $history->where('gateway_type', $request->input("filters.gateway_type"));
            // }
            if (!is_null($request->input("filters.status"))) {
                $history->where('status', $request->input("filters.status"));
            }
            if (!is_null($request->input("filters.transaction_reference_id"))) {
                $history->where('transaction_reference_id', $request->input("filters.transaction_reference_id"));
            }
        }

        $history = $history->orderBy('new_transactions.created_at', 'desc')->paginate(10);

        foreach ($history as $value) {

            $value['raw_response'] = json_decode($value['raw_response'], true);
        }

        return  response()->json(['history' => $history]);
    }




    public function callback_home(Request $request)
    {

        $record = NewTransaction::where('transaction_reference_id', $request->request_id)->first();
        $payment = $this->verifyPayment($record) ?? null;


        if (isset($payment['amount'])) {
            if ($payment['amount'] < $record->expected_amount) {
                $record->status = "declined";
                $record->amount_paid = 0.0;
            } else {
                $record->status = $payment['status'];
                $record->amount_paid = $payment['amount'];
            }
        } else {
            $record->status = "declined";
            $record->amount_paid = 0.0;
        }
        $record->raw_response = $payment;
        $record->save();

        if (null != $payment && $payment['status'] == 'APPROVED') {
            Applicant::where('user_id', $record->paid_for)->update([
                'is_paid' => 'yes'
            ]);
        }

        return Inertia::render('Admission/Applicants/TransferPlacement/History');
    }

    public function paymentHistory($user_id)
    {
        $paymentSlot = PaymentSlot::where('id', $user_id)->with(['admission.apptype'])
            ->first();
        $url = '';
        // dd($paymentSlot->admission->apptype);
        if ($paymentSlot->admission->apptype->id == 6) $url = '/admission/transfer_placement/school_transfer';
        if ($paymentSlot->admission->apptype->id == 3) $url = '/admission/transfer_placement/special_placement';

        if ($paymentSlot->admission->apptype->id == 4) $url = '/admission/transfer_placement/relocation';


        return Inertia::render('Admission/Applicants/TransferPlacement/History', ['applicant_id' => $user_id, 'back_page' => $url]);
    }

    public function reconcile_learner($fname = null, $lname = null, $mname = null, $sex = null)
    {

        $getuser = User::where(function ($q) use ($fname, $lname, $mname, $sex) {
            $q->where('fname', $fname)
                ->where('lname', $lname)
                ->where('mname', $mname)
                ->where('sex', strtolower($sex));
        })->first();

        if (blank($getuser)) dd("User not found");

        if ($getuser->userid == null) dd("User doesnt have learner_id");

        $getApplicant = Applicant::where([
            'fname' => $getuser->fname,
            'lname' => $getuser->lname,
            'mname' => $getuser->mname,
            'gender' => $getuser->sex,
        ])->first();
        if (blank($getApplicant)) dd("Applicant not found");

        $transferPlacemnt = TransferPlacement::where('applicant_id', $getApplicant->id)->update([
            'new_learner_id' => $getuser->userid
        ]);
        if ($transferPlacemnt) {
            return 'Done';
        }
    }

    public function payment_receipt($transaction_id)
    {
        $data = Applicant::leftJoin('schools', 'schools.id', 'applicants.prev_sch_id')
            ->join('new_transactions', 'new_transactions.paid_for', 'applicants.user_id')
            ->join('users', 'users.id', 'new_transactions.paid_for')
            ->where('transaction_reference_id', $transaction_id)
            ->where('new_transactions.status', 'approved')
            ->first();

        $pdf = PDF::chunkLoadView('<html-separator/>', 'ce_payment_receipt', ['data' => $data]);
        return $pdf->stream('document.pdf');
    }

    public function get_addmission_current_session(Request $request)
    {
        $all_admission = Admission::where('session_id', $request->session_id)->whereIn('apptype_id', [3, 4, 6])->get();
        return response()->json(['data' => $all_admission], 200);
    }
    public function get_old_addmission(Request $request)
    {
        $old_addmission = Admission::where('session_id', $request->session_id)->where('id', $request->old_addmission_id)->first();
        return response()->json(['data' => $old_addmission], 200);
    }

    public function change_addmission(Request $request)
    {
        $applicant = Applicant::where('id', $request->student['applicant_id'])->first();
        if (!$applicant) return response()->json(['message' => 'Applicant Do Not Exist'], 500);
        $new_addmission_id = $request->new_addmission_id;
        $old_addmission_id = $request->student["applicants"]['admission_id'];

        $get_old_addmission_payment = AdmissionPayment::with('payment_schedule')->where('admission_id', $old_addmission_id)->get();
        $get_new_addmission_payment = AdmissionPayment::with('payment_schedule')->where('admission_id', $new_addmission_id)->get();

        $transaction = [];

        foreach ($get_old_addmission_payment as $k => $old_payment) {

            $trans = NewTransaction::where('payment_schedule_id', $old_payment->payment_schedule_id)
                ->where('status', 'approved')
                ->where('paid_for', $applicant->user_id)
                ->first();
            if (empty($trans)) {
                $trans = PaymentSlot::join('applicants', 'applicants.id', '=', 'payment_slots.applicant_id')
                    ->join('new_transactions', 'new_transactions.transaction_reference_id', '=', 'payment_slots.reference_id')
                    ->where('new_transactions.payment_schedule_id', $old_payment->payment_schedule_id)
                    ->where('new_transactions.status', 'approved')
                    ->where('payment_slots.applicant_id', $applicant->id)
                    ->first();
            }

            if (!empty($trans)) {
                $transaction[] = $trans;
            }
        }

        if (count($transaction) < count($get_old_addmission_payment)) {
            return response()->json(['message' => 'User has not completed his payment'], 500);
        }

        foreach ($get_new_addmission_payment as $i =>  $new_payment) {
            foreach ($transaction as  $t) {
                if ($t->amount_paid == $new_payment->payment_schedule->amount) {
                    if ($t->amount_paid == 500) {

                        PaymentSlot::join('applicants', 'applicants.id', '=', 'payment_slots.applicant_id')
                            ->join('new_transactions', 'new_transactions.transaction_reference_id', '=', 'payment_slots.reference_id')
                            // ->where('new_transactions.payment_schedule_id', $t->payment_schedule_id)
                            ->where('new_transactions.status', 'approved')
                            ->where('payment_slots.applicant_id', $applicant->id)
                            ->update([
                                'new_transactions.payment_schedule_id' => $new_payment->payment_schedule_id,
                                'payment_slots.admission_id' => $new_addmission_id
                            ]);
                    } else {
                        NewTransaction::where('transaction_reference_id', $t->transaction_reference_id)
                            ->where('status', 'approved')
                            ->where('paid_for', $applicant->user_id)
                            ->update([
                                'payment_schedule_id' => $new_payment->payment_schedule_id
                            ]);
                    }
                }
            }
        }

        $applicant->admission_id = $new_addmission_id;
        $changed = $applicant->save();
        if ($changed) return response()->json(['message' => 'Applicant Addmission Changed'], 200);
    }
}
