<?php

namespace App\Http\Controllers\Admissions\TransferPlacement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\Appointment;
use App\Models\PaymentSlot;
use App\Models\Registration;
use App\Models\School;
use App\Models\TransferPlacement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Ramsey\Uuid\Uuid;

class SpecialPlacementController extends Controller
{
    public function index()
    {
        if (auth()->user()->user_type_id == 4) {
            // dd(auth()->user()->userid);
            $reg = Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->where(['c.id' => 10, 'user_id' => auth()->user()->id, 'session_term_id' => getActiveSessionTerm()->id])->first();
            $requirePrySix = blank($reg);
            // dd($requirePrySix);

            return Inertia::render('Admission/Applicants/TransferPlacement/SpecialPlacement/Index', ['require_primary_six' => $requirePrySix]);
        }

        return Inertia::render('Admission/Applicants/TransferPlacement/SpecialPlacement/Index', ['require_primary_six' => false]);
    }


    public function get_applicant(Request $request, $admission_id)
    {
        $user = auth()->user();
        $applicant = '';

        if (5 || 6 == $user->user_type_id) {
            $applicant = PaymentSlot::with(['applicants' => function ($q) use ($admission_id) {

                $q->with(['admission', 'transfer_placement']);
                $q->where('admission_id', $admission_id);
            }])->where([
                'agent_user_id' => Auth::user()->id, 'admission_id' => $admission_id,
                'status' => 'approved'
            ]);
        }

        if ($user->user_type_id == 4) {

            $applicant = PaymentSlot::with(['applicants' => function ($q) use ($admission_id) {

                $q->with(['admission', 'transfer_placement']);
                $q->where('admission_id', $admission_id);
            }])->where([
                'admission_id' => $admission_id,
                'status' => 'approved'
            ]);

            $applicant->whereHas('applicants', function ($q) use ($user) {
                $q->whereNotNull('learner_id');
                $q->where('learner_id', $user->userid);
            });
        }

        if ($request->has("filters")) {
            if (!is_null($request->input("filters.slot"))) {
                if ($request->input("filters.slot") == "used")
                    $applicant->whereNotNull('applicant_id');

                if ($request->input("filters.slot") == "not_used")
                    $applicant->whereNull('applicant_id');
            }
        }
        return $applicant->orderBy('created_at', 'desc')->get();
    }

    public function get_pry_six_applicant($leaners_id)
    {
        $user = User::with(['registration', 'userGuardian'])->join('students as s', 's.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 's.school_id')
            ->where('users.userid', $leaners_id)
            // ->where('sch.school_category', 'public')
            ->select('sch.address as school_address', 'sch.*', 'users.*', 's.*');

        $user->whereHas('registration', function ($q) {
            $q->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->where('c.id', 10);
        });
        $user = $user->first();
        // return response($user->toSql());
        if (blank($user)) return response()->json('User not found', 404);

        // dd($user);
        $appointMent = Appointment::with('user')->where(['school_id' => $user->school_id])->latest()->first();
        $user->prev_sch_head_teacher = ($appointMent) ? $appointMent->user->lname . ' ' . $appointMent->user->fname . ' ' . $appointMent->user->mname : '';



        return $user;
    }


    public function form(Request $request, $applicant_id)
    {
        $admission = Applicant::with('user')->join('admissions', 'admissions.id', 'applicants.admission_id')->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('applicants.id', $applicant_id)->first();
        return Inertia::render('Admission/Applicants/TransferPlacement/SpecialPlacement/Form', ['data' => $admission, 'application_id' => $applicant_id]);
    }

    public function printform()
    {
        return Inertia::render('Admission/Applicants/TransferPlacement/SpecialPlacement/PrintForm', ['application_id' => request()['id']]);
    }

    public function create_application(Request $request)
    {

        if ($request) {

            if ($request->learners_id) {
                $user = User::where('userid', $request->learners_id)->firstOrFail();
                $duplicate = Applicant::where([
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
            $no = 'SP_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT);
            // dd($no);
            $createApplicant = new Applicant;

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
            $createApplicant->prev_sch_address = $request->prev_sch_address;
            $createApplicant->p_full_name = $request->p_full_name;
            $createApplicant->p_phone = $request->p_phone;
            $createApplicant->p_address = $request->p_address;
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
    }

    public function get_form_applicant_details(Request $request)
    {
        $applicant = Applicant::with(['transfer_placement', 'paymentSlot'])
            ->join('admissions as a', 'a.id', 'applicants.admission_id')
			->join('sessions as ss', 'ss.id', 'a.session_id')
            ->join('apptypes as apt', 'apt.id', 'a.apptype_id')->where([
                'apt.id' => 3,
            ])
            ->where(['applicants.id' => $request->id, 'is_paid' => 'yes'])
            ->select('applicants.*', 'a.admission_name', 'apt.apptype_name', 'ss.session_name')->whereHas('paymentSlot', function ($q) {
                $q->where('status', 'approved');
            })->first();
        if (blank($applicant))   return response()->json([
            'redirect' => url('/admission/transfer_placement/special_placement')
        ], 219);

        if ($applicant['physical_challeng'] === 1) {
            $applicant['physical_challeng'] = true;
        } else {
            $applicant['physical_challeng'] = false;
        }

        $applicant['physical_challeng_details'] = explode(" , ", $applicant['physical_challeng_details']);

        return $applicant;
    }

    public function get_flagship_schools_for_ce(Request $request)
    {
        $schools =  School::where(['status' => 'active'])->where('is_model', '!=', 'yes')
            ->where('school_type_id', '!=', 1);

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

    public function complete(Request $request)
    {
        $adm = Admission::where('id', $request->admission_id)->first();

        if ($request->is_paid != 'yes') return response('Could not verify paymanet', 405);
        if ($adm->apply_status == 'inactive') return response('Admission is not open', 419);
        DB::transaction(function () use ($request) {



            $adm = Admission::where('id', $request->admission_id)->first();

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
            $applicants_details->p_full_name = $request->p_full_name;
            $applicants_details->p_phone = $request->p_phone;
            $applicants_details->p_address = $request->p_address;
            $applicants_details->prev_sch_year_one = $request->prev_sch_year_one;
            $applicants_details->prev_sch_cur_class = $request->prev_sch_cur_class;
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

                    ],
                );
                $school_transfer->applicant_id = $applicants_details->id;
                $school_transfer->classes_id = $request->prev_sch_cur_class;
                $school_transfer->school_id = $request->sch_choice_one;
                $school_transfer->admission_session_id = $adm->session_id;
                $school_transfer->status = "pending";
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
    }
}
