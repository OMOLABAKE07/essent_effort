<?php

namespace App\Http\Controllers;


use App\Models\Admission;
use App\Models\Applicant;
use App\Models\Apptype;
use App\Models\School;
use App\Models\User;
use App\Models\Session;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function admin_index()
    {


        return Inertia::render('Admission/AdminApplicant');
    }

    public function paginated_applicants()
    {
        $analytics = Applicant::select(DB::raw(
            "count(id) as total, 
            count(IF(is_paid = 'yes', 1, NULL)) as total_paid,
            count(IF(is_completed = 'yes', 1, NULL)) as total_completed"
        ));

        $data = Applicant::select('*');

        if (request()->has('filter')) {
            if (!is_null(request()->input('filter.is_paid'))) {
                $data->where('is_paid', request()->input('filter.is_paid'));
                $analytics->where('is_paid', request()->input('filter.is_paid'));
            }

            if (!is_null(request()->input('filter.is_completed'))) {
                $data->where('is_completed', request()->input('filter.is_completed'));
                $analytics->where('is_completed', request()->input('filter.is_completed'));
            }


            if (!is_null(request()->input('filter.form_submit_status'))) {
                $data->where('form_submit_status', request()->input('filter.form_submit_status'));
                $analytics->where('form_submit_status', request()->input('filter.form_submit_status'));
            }
        }

        $applicants = $data->orderBy('created_at', 'DESC')->paginate(40);
        foreach ($applicants as  $value) {
            if (!is_null($value["physical_challeng"])) {
                $value["physical_challeng_details"] = json_decode($value["physical_challeng_details"], true);
            }
        }

        return [$applicants, $analytics->get()];
    }

    public function index(Request $request)
    {
        $admission = Applicant::join('admissions', 'admissions.id', 'applicants.admission_id')->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('applicants.id', $request->id)->first();

        return Inertia::render('Admission/Applicants/Form', ['data' => $admission, 'application_id' => $request->id]);
    }

    public function formtransfer(Request $request)
    {
        $admission = Transfer::join('admissions', 'admissions.id', 'transfers.admission_id')
            ->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('transfers.id', $request->id)->first();
        return Inertia::render('Admission/Applicants/FormTransfer', ['data' => $admission, 'application_id' => $request->id]);
    }

    public function printform()
    {
        return Inertia::render('Admission/Applicants/PrintForm', ['application_id' => request()['id']]);
    }

    public function printTransferForm()
    {
        return Inertia::render('Admission/Applicants/PrintTransferForm', ['application_id' => request()['id']]);
    }


    public function get_ce_form_applicant_details(Request $request)
    {
        if ($request->has("is_transfer") && $request->is_transfer == true) {

            return Transfer::join('admissions as a', 'a.id', 'transfers.admission_id')
                ->join('apptypes as apt', 'apt.id', 'a.apptype_id')
                ->join('sessions as s', 's.id', 'a.session_id')
                ->leftJoin('schools as prev_school', 'prev_school.id', 'transfers.prev_sch_id')
                ->leftJoin('schools as proposed_school', 'proposed_school.id', 'transfers.sch_choice_id')
                ->leftJoin('state_lgas', 'prev_school.state_lga_id', 'state_lgas.id')
                ->select(
                    'transfers.*',
                    'state_lgas.id as prev_lga_id',
                    'a.admission_name',
                    'apt.apptype_name',
                    'proposed_school.state_lga_id as proposed_lga_id',
                    's.session_name'
                )
                ->where('transfers.id', request()->id)->first();
        } else {
            $applicant = Applicant::with(['applicantFileUpload'])->join('admissions as a', 'a.id', 'applicants.admission_id')
                ->join('sessions as s', 's.id', 'a.session_id')
                ->join('apptypes as apt', 'apt.id', 'a.apptype_id')->where('applicants.id', $request->id)
                ->select('applicants.*', 'a.admission_name', 'apt.apptype_name', 's.session_name', 'a.exam_date_and_time')->first();

            if ($applicant['physical_challeng'] === 1) {
                $applicant['physical_challeng'] = true;
            } else {
                $applicant['physical_challeng'] = false;
            }
            //$applicant['physical_challeng'] === "true" ? true : false;
            $applicant['physical_challeng_details'] = explode(" , ", $applicant['physical_challeng_details']);
            return $applicant;
        }
    }

    public function get_ce_form_applicant_details2()
    {
        return Transfer::join('schools', 'transfers.sch_choice_id', 'schools.id')
            ->join('admissions as adm', 'transfers.admission_id', 'adm.id')
            ->join('apptypes', 'adm.apptype_id', 'apptypes.id')
            ->join('school_types as st', 'st.id', 'schools.school_type_id')
            ->join('state_lgas as slg', 'slg.id', 'schools.state_lga_id')
            ->join('states', 'states.id', 'slg.state_id')
            ->select(
                'transfers.*',
                'schools.school_name',
                'schools.school_email',
                'schools.school_phone',
                'schools.school_logo',
                'schools.school_category',
                'states.stname as state_name',
                'slg.lganame as lga_name',
                'st.type as s_type',
                'apptypes.apptype_name'
            )
            ->where('transfers.id', request()->id)->first();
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


    public function create_application(Request $request)
    {
        // dd(1222);
        if (request()->apptype_name == 'Intra Transfer') {
            if (request()->learners_id && request()->learners_id != '') {
                $users = User::where('userid', request()->learners_id)
                    ->join('registrations as r', 'users.id', 'r.user_id')
                    ->select('users.*', 'r.school_id')
                    ->orderBy('r.created_at', 'desc')->first();

                if ($users) {
                    $duplicate = Transfer::where([
                        'fname' => $users->fname,
                        'lname' => $users->lname,
                        'mname' => $request->mname,
                        'dob' => $request->dob,
                        'gender' => $users->sex,
                        'admission_id' => $request->admission['id']
                    ])->count();
                    if ($duplicate > 0) {
                        return response()->json(['status' => false, 'message' => 'An application with this information already exist. Please, check the information supplied or contact support']);
                    }
                    $intraTransfer = Transfer::create([
                        'fname' => $users->fname,
                        'lname' => $users->lname,
                        'mname' => $users->mname,
                        'gender' => $users->sex,
                        'dob' => $users->dob,
                        'image' => $users->image,
                        'agent_id' => auth()->user()->id,
                        'address' => $users->address,
                        'transfer_session' => getActiveSessionTerm()->id,
                        'prev_sch_id' => $users->school_id,
                        'admission_id' => $request->admission['id']
                    ]);
                    return response()->json(['status' => true, 'data' => $intraTransfer]);
                }

                return response()->json(['status' => false, 'message' => 'No student found with the given id. Please, check the information supplied or contact support']);
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid learner\'s Id. Please input a correct learner\'s id']);
            }
        } else if (request()->apptype_name == 'Inter Transfer') {
            $transfer = Transfer::where([
                'lname' => $request->lname,
                'fname' => $request->fname,
                'mname' => $request->mname,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'admission_id' => $request->admission['id'],
                'transfer_session' => getActiveSessionTerm()->id
            ])->count();

            if ($transfer > 0) {
                return response()->json(['status' => false, 'message' => 'An application with this information already exist. Please, check the information supplied or contact support']);
            }

            $transfer = Transfer::create([
                'lname' => $request->lname,
                'fname' => $request->fname,
                'agent_id' => $request->user()->id,
                'dob' => $request->dob,
                'mname' => $request->mname,
                'agent_id' => auth()->user()->id,
                'gender' => $request->gender,
                'admission_id' => $request->admission['id'],
                'transfer_session' => getActiveSessionTerm()->id,
                'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
            ]);
            return response()->json(['status' => true, 'data' => $transfer]);
        } else {
            $admission = Admission::where('id', $request->admission_id)->first();

            $applicant = Applicant::where([
                'lname' => $request->lname,
                'fname' => $request->fname,
                'mname' => $request->mname,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'admission_id' => $request->admission['id']
            ])->count();

            if ($applicant > 0) {
                return response()->json(['status' => false, 'message' => 'An application with this information already exist. Please, check the information supplied or contact support']);
            }

            $sess = explode('/', $request->admission['session_name']);
            $form_no = "OG-" . strtoupper(substr($request->admission['apptype_name'], 0, 3)) . "-" . substr($sess[0], 2, 4) . "/" . substr($sess[1], 2, 4) . "-" . mt_rand(100000000, 999999999);

            $applicant = Applicant::create([
                'form_number' => $form_no,
                'lname' => $request->lname,
                'fname' => $request->fname,
                'user_id' => $request->user()->id,
                'dob' => $request->dob,
                'lga_id' => $request->lga_id,
                'mname' => $request->mname,
                'gender' => $request->gender,
                'admission_id' => $request->admission['id'],
                'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
            ]);

            return response()->json(['status' => true, 'data' => $applicant]);
        }
    }


    public function complete()
    {
        $value = request()->physical_challeng == true ? 1 : 0;
        $path = 'applicant_passport/';
        $passport_name = 'passport_' . request()->user_id;
        $applicants_details = Applicant::where('id', request()->id)->update([
            'fname' => request()->fname,
            'lname' => request()->lname,
            'mname' => request()->mname,
            'gender' => request()->gender,
            'dob' => request()->dob,
            'lga_id' => request()->lga_id,
            'address' => request()->address,
            'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
            'p_full_name' => request()->p_full_name,
            'p_phone' => request()->p_phone,
            'p_address' => request()->p_address,
            'prev_sch_name' => request()->prev_sch_name,
            'prev_sch_category' => request()->prev_sch_category,
            'prev_sch_address' => request()->prev_sch_address,
            'prev_sch_lga_id' => request()->prev_sch_lga_id,
            'prev_sch_year_one' => request()->prev_sch_year_one,
            'prev_sch_cur_class' => request()->prev_sch_cur_class,
            'prev_sch_head_teacher' => request()->prev_sch_head_teacher,
            'sch_choice_one' => request()->sch_choice_one,
            'sch_choice_two' => request()->sch_choice_two,
            'sch_choice_three' => request()->sch_choice_three,
            'is_completed' => 'yes',
            'physical_challeng' => $value,
            'physical_challeng_details' => request()->physical_challeng == true ? request()->physical_challeng_details : null,
            'form_submit_status' => 'completed'
        ]);

        if ($applicants_details) {
            $update_passport = Applicant::where('id', request()->id)->update([
                'image' => uploadAvater(request()->image, $path, $passport_name)
            ]);
            if ($update_passport) {
                return response()->json('Form submit successfully', 200);
            }
            return response()->json('Unable to  upload passport', 500);
        } else {
            return response()->json('Unable to submit form', 406);
        }
    }

    public function intra()
    {
        $update = Transfer::where('id', request()->id)->update([
            'sch_choice_id' => request()->proposed_sch,
            'form_submit_status' => 'completed'
        ]);
        return request()->id;
    }

    public function inter()
    {

        $duplicate = Transfer::where('id', request()->id)->update([
            'fname' => request()->fname,
            'mname' => request()->mname,
            'lname' => request()->lname,
            'gender' => request()->gender,
            'dob' => request()->dob,
            'lga_id' => request()->lga_id,
            'address' => request()->address,
            'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
            'prev_sch_id' => request()->prev_sch,
            'sch_choice_id' => request()->proposed_sch,
            'form_submit_status' => 'completed'
        ]);

        return response()->json(request()->id, 200);
    }

    public function agent_applicants(Request $request, $app_type, $admission_id)
    {
        $app_type_name = Apptype::where('apptype_name', $app_type)->first();

        return Transfer::join('admissions', 'admissions.id', '=', 'transfers.admission_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->selectRaw('admissions.*,admissions.id as admId,apptypes.apptype_name,transfers.*')
            ->where(['admissions.apptype_id' => $app_type_name->id, 'agent_id' => auth()->user()->id])
            ->orderBy('transfers.created_at', 'desc')->get();
    }

    public function admission_session()
    {
        $active_session = getActiveSessionTerm();
        if (is_null($active_session)) {
            $active_session = Session::latest('created_at')->first();
        }

        $admission = Admission::where(['session_id' => $active_session->session_id, 'status' => 'active', 'apptype_id' => 1])->first();
        if (is_null($admission)) {
            $admission = Admission::where(['session_id' => $active_session->session_id, 'apptype_id' => 1])->first();
        }

        return response()->json(['status' => true, 'data' => $admission]);
    }
}
