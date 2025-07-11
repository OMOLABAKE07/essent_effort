<?php

namespace App\Http\Controllers;

use App\Jobs\QueJob;
use App\Mail\TransferMail;
use App\Models\ClassTeacher;
use App\Models\School;
use App\Models\StaffTransfer;
use App\Models\StaffTransferBatch;
use App\Models\Teacher;
use App\Models\TeacherSchool;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use PDF;

class StaffTransferController extends Controller
{
    public function index()
    {
        return Inertia::render('StaffTransfer/Index');
    }
    public function searchedTeacher($teacher_id=null)
    {
        $user = User::join('teachers as t', 't.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 't.school_id')
            ->where('users.userid', $teacher_id)
            ->select(
                'sch.address as school_address',
                'sch.*',
                'sch.id as schid',
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                't.*'
            )
            ->first();
        $user_id = User::where('userid', $teacher_id)->first()->id;
        $currentDate = Carbon::now()->format('Y-m-d');
        $trasfer_details = StaffTransfer::join('users', 'users.id', 'staff_transfers.user_id')
            ->leftjoin('teacher_qualifications as teacher_qualification', 'teacher_qualification.user_id', 'staff_transfers.user_id')
            ->leftjoin('qualifications as qualification', 'qualification.id', 'teacher_qualification.qualification_id')
            ->leftjoin('teachers as tch', 'tch.user_id', 'teacher_qualification.user_id')
            ->leftjoin('teachers_specializations as teachers_specialization', 'teachers_specialization.id', 'tch.specialization_id')
            ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
            ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
            ->join('state_lgas as lga', 'lga.id', 'old_school.state_lga_id')
            ->join('state_lgas as new_lga', 'new_lga.id', 'old_school.state_lga_id')
            ->join('school_types as new_sch_type', 'new_sch_type.id', 'new_school.school_type_id')
            ->join('school_types as old_sch_type', 'old_sch_type.id', 'old_school.school_type_id')
            ->join('sessions', 'sessions.id', 'staff_transfers.session_id')
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'tch.date_of_first_appointment',
                'old_school.id as prev_sch_id',
                'old_school.school_name as prev_sch_name',
                'old_school.school_code as prev_sch_code',
                'new_school.school_code as new_sch_code',
                'old_school.school_logo as prev_sch_logo',
                'new_school.school_logo as new_sch_logo',
                'lga.lganame as prev_sch_lga',
                'new_lga.lganame as new_sch_lga',
                'new_school.id as new_sch_id',
                'new_school.school_name as new_sch_name',
                'old_sch_type.type as old_sch_type',
                'new_sch_type.type as new_sch_type',
                'sessions.session_name',
                'staff_transfers.status',
                'staff_transfers.id as staff_transfers_id',
                'teachers_specialization.name as subject_expertise',
                'teacher_qualification.year as active_year',
                'teacher_qualification.institution_name as institution_name',
                DB::raw("FLOOR(DATEDIFF('$currentDate', tch.date_of_first_appointment) / 365) as years_of_activity"),
                'qualification.name as qualification_name'

            )
            ->where(['staff_transfers.user_id' => $user_id, 'staff_transfers.status' => 'approved'])
            ->get();
        // dd($trasfer_details);


        return response()->json([
            'status' => "true",
            "data" => $user,
            "tranfer_history" => $trasfer_details
        ], 200);
    }
    public function createTransfer(Request $request)
    {
        $sch_posted_to = $request["school_select"]["school_id"]["id"];
        $school_posted = School::where('id', $sch_posted_to)->firstOrFail();
        $session = getActiveSessionTerm()->session_id;
        $teacher_id = $request["teacher_data"]["id"];
        $prev_sch = $request["teacher_data"]["schid"];

        $staff_transfer_batch = StaffTransferBatch::where('status', 'active')->first();
        if(is_null($staff_transfer_batch)){
            return response()->json(['message' => 'No active transfer transfer batch'], 400);
        }

        $transfer_staff = StaffTransfer::create([
            'staff_transfer_batch_id' => $staff_transfer_batch->id,
            'user_id' => $teacher_id,
            'old_school' => $prev_sch,
            'new_school' => $sch_posted_to,
            'session_id' => $session,
        ]);

        if ($transfer_staff) {
            $teacher = User::where('id', $teacher_id)->first();
            $school = Teacher::where('teachers.user_id', $teacher_id)
                ->join('schools', 'schools.id', 'teachers.school_id')->first()->school_name;
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " initiated the transfer of " . $teacher->fname . ' ' . $teacher->mname . ' ' . $teacher->lname . ' ' .
                "from " . $school . ' to ' . $school_posted->school_name;
            activity()
                ->withProperties([
                    'teachersname' => $teacher->fname . ' ' . $teacher->mname . ' ' . $teacher->lname,
                    'transferred_from' => $school,
                    'transferred_to' => $school_posted->school_name
                ])
                ->log($messg);
        }

        return response()->json(['status' => "true", "message" => 'Transfer Successfull!!'], 200);
    }
    public function get_transfer_list_pend(Request $request)
    {

        $currentDate = Carbon::now()->format('Y-m-d');
        $trasfer_list = StaffTransfer::where('staff_transfers.status', 'pending')->join('users', 'users.id', 'staff_transfers.user_id')
            ->leftjoin('teacher_qualifications as teacher_qualification', 'teacher_qualification.user_id', 'staff_transfers.user_id')
            ->leftjoin('qualifications as qualification', 'qualification.id', 'teacher_qualification.qualification_id')
            ->leftjoin('teachers as tch', 'tch.user_id', 'teacher_qualification.user_id')
            ->leftjoin('teachers_specializations as teachers_specialization', 'teachers_specialization.id', 'tch.specialization_id')
            ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
            ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
            ->join('state_lgas as lga', 'lga.id', 'old_school.state_lga_id')
            ->join('state_lgas as new_lga', 'new_lga.id', 'new_school.state_lga_id')
            ->join('school_types as new_sch_type', 'new_sch_type.id', 'new_school.school_type_id')
            ->join('school_types as old_sch_type', 'old_sch_type.id', 'old_school.school_type_id')
            ->join('sessions', 'sessions.id', 'staff_transfers.session_id')
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.dob as user_dob',
                'users.image',
                'users.image as user_image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'users.id as uu_id',
                'old_school.id as prev_sch_id',
                'old_school.school_name as prev_sch_name',
                'old_school.school_code as prev_sch_code',
                'new_school.school_code as new_sch_code',
                'old_school.school_logo as prev_sch_logo',
                'new_school.school_logo as new_sch_logo',
                'lga.lganame as prev_sch_lga',
                'new_lga.lganame as new_sch_lga',
                'new_school.id as new_sch_id',
                'new_school.school_name as new_sch_name',
                'old_sch_type.type as old_sch_type',
                'new_sch_type.type as new_sch_type',
                'sessions.session_name',
                'sessions.id as session_id',
                'staff_transfers.status',
                'staff_transfers.id as staff_transfers_id',
                'teachers_specialization.name as subject_expertise',
                'teacher_qualification.year as active_year',
                'teacher_qualification.institution_name as institution_name',
                DB::raw("FLOOR(DATEDIFF('$currentDate', tch.date_of_first_appointment) / 365) as years_of_activity"),
                'qualification.name as qualification_name'
            );


        if (!is_null($request->input('filters.lga'))) {
            $trasfer_list->where('old_school.state_lga_id', $request->input('filters.lga'))
                ->orWhere('new_school.state_lga_id', $request->input('filters.lga'));
        }

        if (!is_null($request->input('filters.session_id'))) {

            $trasfer_list->where('sessions.id', '=', $request->input('filters.session_id'));
        }
        if (!is_null($request->input('filters.user_type'))) {
            $trasfer_list->where('tch.type', $request->input('filters.user_type'));
        }

        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $trasfer_list->where('new_school.school_category', '=', $request->input('filters.school_category'))->orWhere('new_school.school_category', '=', $request->input('filters.school_category'));
        }

        if (!is_null($request->input('filters.search'))) {
            $trasfer_list->where(function ($query) use ($request) {
                $query->orWhere('old_school.school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('old_school.school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $trasfer_list = $trasfer_list->orderBy('staff_transfers.status', 'ASC')->orderBy('users.lname', 'ASC')
            ->paginate(40);

        return response()->json(['status' => "true", "data" => $trasfer_list], 200);
    }
    public function get_transfer_list_declined(Request $request)
    {

        $currentDate = Carbon::now()->format('Y-m-d');
        $trasfer_list = StaffTransfer::where('staff_transfers.status', 'declined')->join('users', 'users.id', 'staff_transfers.user_id')
            ->leftjoin('teacher_qualifications as teacher_qualification', 'teacher_qualification.user_id', 'staff_transfers.user_id')
            ->leftjoin('qualifications as qualification', 'qualification.id', 'teacher_qualification.qualification_id')
            ->leftjoin('teachers as tch', 'tch.user_id', 'teacher_qualification.user_id')
            ->leftjoin('teachers_specializations as teachers_specialization', 'teachers_specialization.id', 'tch.specialization_id')
            ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
            ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
            ->join('state_lgas as lga', 'lga.id', 'old_school.state_lga_id')
            ->join('state_lgas as new_lga', 'new_lga.id', 'new_school.state_lga_id')
            ->join('school_types as new_sch_type', 'new_sch_type.id', 'new_school.school_type_id')
            ->join('school_types as old_sch_type', 'old_sch_type.id', 'old_school.school_type_id')
            ->join('sessions', 'sessions.id', 'staff_transfers.session_id')
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.dob as user_dob',
                'users.image',
                'users.image as user_image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'users.id as uu_id',
                'old_school.id as prev_sch_id',
                'old_school.school_name as prev_sch_name',
                'old_school.school_code as prev_sch_code',
                'new_school.school_code as new_sch_code',
                'old_school.school_logo as prev_sch_logo',
                'new_school.school_logo as new_sch_logo',
                'lga.lganame as prev_sch_lga',
                'new_lga.lganame as new_sch_lga',
                'new_school.id as new_sch_id',
                'new_school.school_name as new_sch_name',
                'old_sch_type.type as old_sch_type',
                'new_sch_type.type as new_sch_type',
                'sessions.session_name',
                'sessions.id as session_id',
                'staff_transfers.status',
                'staff_transfers.id as staff_transfers_id',
                'teachers_specialization.name as subject_expertise',
                'teacher_qualification.year as active_year',
                'teacher_qualification.institution_name as institution_name',
                DB::raw("FLOOR(DATEDIFF('$currentDate', tch.date_of_first_appointment) / 365) as years_of_activity"),
                'qualification.name as qualification_name'
            );


        if (!is_null($request->input('filters.lga'))) {
            $trasfer_list->where('old_school.state_lga_id', $request->input('filters.lga'))
                ->orWhere('new_school.state_lga_id', $request->input('filters.lga'));
        }

        if (!is_null($request->input('filters.session_id'))) {

            $trasfer_list->where('sessions.id', '=', $request->input('filters.session_id'));
        }
        if (!is_null($request->input('filters.user_type'))) {
            $trasfer_list->where('tch.type', $request->input('filters.user_type'));
        }

        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $trasfer_list->where('new_school.school_category', '=', $request->input('filters.school_category'))->orWhere('new_school.school_category', '=', $request->input('filters.school_category'));
        }

        if (!is_null($request->input('filters.search'))) {
            $trasfer_list->where(function ($query) use ($request) {
                $query->orWhere('old_school.school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('old_school.school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $trasfer_list = $trasfer_list->orderBy('staff_transfers.status', 'ASC')->orderBy('users.lname', 'ASC')
            ->paginate(40);

        return response()->json(['status' => "true", "data" => $trasfer_list], 200);
    }

    public function get_transfer_list_approved(Request $request)
    {

        $currentDate = Carbon::now()->format('Y-m-d');
        $trasfer_list = StaffTransfer::where('staff_transfers.status', 'approved')->join('users', 'users.id', 'staff_transfers.user_id')
            ->leftjoin('teacher_qualifications as teacher_qualification', 'teacher_qualification.user_id', 'staff_transfers.user_id')
            ->leftjoin('qualifications as qualification', 'qualification.id', 'teacher_qualification.qualification_id')
            ->leftjoin('teachers as tch', 'tch.user_id', 'teacher_qualification.user_id')
            ->leftjoin('teachers_specializations as teachers_specialization', 'teachers_specialization.id', 'tch.specialization_id')
            ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
            ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
            ->join('state_lgas as lga', 'lga.id', 'old_school.state_lga_id')
            ->join('state_lgas as new_lga', 'new_lga.id', 'new_school.state_lga_id')
            ->join('school_types as new_sch_type', 'new_sch_type.id', 'new_school.school_type_id')
            ->join('school_types as old_sch_type', 'old_sch_type.id', 'old_school.school_type_id')
            ->join('sessions', 'sessions.id', 'staff_transfers.session_id')
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.dob as user_dob',
                'users.image',
                'users.image as user_image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'users.id as uu_id',
                'old_school.id as prev_sch_id',
                'old_school.school_name as prev_sch_name',
                'old_school.school_code as prev_sch_code',
                'new_school.school_code as new_sch_code',
                'old_school.school_logo as prev_sch_logo',
                'new_school.school_logo as new_sch_logo',
                'lga.lganame as prev_sch_lga',
                'new_lga.lganame as new_sch_lga',
                'new_school.id as new_sch_id',
                'new_school.school_name as new_sch_name',
                'old_sch_type.type as old_sch_type',
                'new_sch_type.type as new_sch_type',
                'sessions.session_name',
                'sessions.id as session_id',
                'staff_transfers.status',
                'staff_transfers.id as staff_transfers_id',
                'teachers_specialization.name as subject_expertise',
                'teacher_qualification.year as active_year',
                'teacher_qualification.institution_name as institution_name',
                DB::raw("FLOOR(DATEDIFF('$currentDate', tch.date_of_first_appointment) / 365) as years_of_activity"),
                'qualification.name as qualification_name'
            );


        if (!is_null($request->input('filters.lga'))) {
            $trasfer_list->where('old_school.state_lga_id', $request->input('filters.lga'))
                ->orWhere('new_school.state_lga_id', $request->input('filters.lga'));
        }

        if (!is_null($request->input('filters.session_id'))) {

            $trasfer_list->where('sessions.id', '=', $request->input('filters.session_id'));
        }
        if (!is_null($request->input('filters.user_type'))) {
            $trasfer_list->where('tch.type', $request->input('filters.user_type'));
        }


        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $trasfer_list->where('new_school.school_category', '=', $request->input('filters.school_category'))->orWhere('new_school.school_category', '=', $request->input('filters.school_category'));
        }

        if (!is_null($request->input('filters.search'))) {
            $trasfer_list->where(function ($query) use ($request) {
                $query->orWhere('old_school.school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('old_school.school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $trasfer_list = $trasfer_list->orderBy('staff_transfers.status', 'ASC')->orderBy('users.lname', 'ASC')
            ->paginate(40);

        return response()->json(['status' => "true", "data" => $trasfer_list], 200);
    }
    public function declineTransfer(Request $request)
    {
        $user_id = User::where('userid', $request->id)->first();
        $teacher_old_sch = StaffTransfer::where([
            'user_id' => $user_id->id,
            'id' => $request->staff_transfers_id
        ])
            ->first()->old_school;

        $update_teacher_table = Teacher::where('user_id', $user_id->id)
            ->update([
                'school_id' => $teacher_old_sch
            ]);

        $decline_staff_transfer = StaffTransfer::where([
            'user_id' => $user_id->id,
            'id' => $request->staff_transfers_id
        ])->update([
            'status' => "declined"
        ]);

        //Activity Log
        if ($decline_staff_transfer) {
            $transfer_details = StaffTransfer::where([
                'staff_transfers.user_id' => $user_id->id,
                'staff_transfers.id' => $request->staff_transfers_id
            ])
                ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
                ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
                ->select('old_school.school_name as old_sch_name', 'new_school.school_name as new_sch_name')
                ->first();
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " declined the transfer of " . $user_id->fname . ' ' . $user_id->mname . ' ' . $user_id->lname . ' ' .
                "from " . $transfer_details->old_sch_name . ' to ' . $transfer_details->new_sch_name;
            activity()->log($messg);
        }
        return response()->json(['status' => "true", "message" => "Transfer Declined"], 200);
    }
    public function get_schools(Request $request)
    {

        $schools = School::select('id', 'school_name');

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

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $schools->where(['state_lga_id' => $request->input('filters.lga'), 'school_category' => 'public']);
            }

            if (!is_null($request->input('filters.school_type'))) {
                $schools->where('school_type_id', $request->input('filters.school_type'));
            }
        }
        if (request()->input("filters.sch_choice")) {
            $schools->where('is_model', 'yes');
        }
        $schools->where('school_category', 'public');
        return response()->json(['status' => true, 'data' => $schools->get()]);
    }
    public function approveTransfer(Request $request)
    {
        $teacher_id = User::where('userid', $request->id)->first();
        $teacher_new_sch = StaffTransfer::where([
            'user_id' => $teacher_id->id,
            'id' => $request->staff_transfers_id
        ])
            ->first()->new_school;
        // dd($teacher_new_sch, $teacher_id);

        $update_teacher_table = Teacher::where('user_id', $teacher_id->id)
            ->update([
                'school_id' => $teacher_new_sch
            ]);

        $update_transfer_status = StaffTransfer::where([
            'user_id' => $teacher_id->id,
            'id' => $request->staff_transfers_id
        ])->update([
            'status' => "approved"
        ]);

        //removing all roles assigned to teacher aside user and teacher's role
        $remove_roles = DB::table('model_has_roles')
            ->whereNotIn('role_id', [1, 8])
            ->where('model_id', $teacher_id->id)->delete();

        //replacing teacher's school in the teacher schools table
        $update_teacher_in_teacher_school = TeacherSchool::firstOrNew(['user_id' => $teacher_id->id, 'session_term_id' => getActiveSessionTerm()->id]);
        $update_teacher_in_teacher_school->school_id = $teacher_new_sch;
        $update_teacher_in_teacher_school->save();


        //Activity Log
        if ($update_teacher_table && $update_transfer_status) {
            $transfer_details = StaffTransfer::where([
                'staff_transfers.user_id' => $teacher_id->id,
                'staff_transfers.id' => $request->staff_transfers_id
            ])

                ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
                ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
                ->select('old_school.school_name as old_sch_name', 'new_school.school_name as new_sch_name')
                ->first();
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " approved the transfer of " . $teacher_id->fname . ' ' . $teacher_id->mname . ' ' . $teacher_id->lname . ' ' .
                "from " . $transfer_details->old_sch_name . ' to ' . $transfer_details->new_sch_name;
            activity()->log($messg);

            //Preparing mail for transferred teacher
            $data = [
                "teacher_name" => $teacher_id->fname . ' ' . $teacher_id->mname . ' ' . $teacher_id->lname,
                "previous_school_name" => $transfer_details->old_sch_name,
                "new_school_name" => $transfer_details->new_sch_name,
            ];
            $this->sendNotificationToTeacher($data, $teacher_id->email);
        }

        if ($update_teacher_table && $update_transfer_status)
            return response()->json(['status' => "true", "message" => "Transfer Approved"], 200);
    }
    private function sendNotificationToTeacher($data, $reciever)
    {
        Mail::to($reciever)->send(new TransferMail($data));
    }

    public function checkStaffTransfer()
    {
        $user = Auth::user()->id;

        $staff_transfer = StaffTransfer::whereHas('session', function ($q) {
            $q->where('status', 'active');
        })
            ->where(['user_id' => $user, 'status' => 'approved'])
            ->whereNotNull('staff_transfer_batch_id')->first();

        return response()->json(['data' => $staff_transfer]);
    }

    public function printPostingLetter()
    {
        $user = Auth::user()->id;

        $staff_transfer = StaffTransfer::whereHas('session', function ($q) {
            $q->where('status', 'active');
        })
        ->with('old_school', 'new_school', 'transfer_batch', 'user')
            ->where(['user_id' => $user, 'status' => 'approved'])
            ->whereNotNull('staff_transfer_batch_id')->first()->toArray();

        $pdf = PDF::chunkLoadView('<html-separator/>', 'teaching_staff_posting_letter', $staff_transfer);
        return $pdf->stream('document.pdf');
    }

	public function printNonTeachingPostingLetter()
    {
        $user = Auth::user()->id;

        $staff_transfer = StaffTransfer::whereHas('session', function ($q) {
            $q->where('status', 'active');
        })
        ->with('old_school', 'new_school', 'transfer_batch', 'user', 'teacher')
            ->where(['user_id' => $user, 'status' => 'approved'])
            ->whereNotNull('staff_transfer_batch_id')->first()->toArray();

        $pdf = PDF::chunkLoadView('<html-separator/>', 'non_teaching_staff_posting_letter', $staff_transfer);
        return $pdf->stream('document.pdf');
    }
}
