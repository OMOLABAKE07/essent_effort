<?php

namespace App\Http\Controllers;

use App\Models\CourseRegistration;
use App\Models\PrivateTransfer;
use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PrivateTransferController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Transfer/Index');
    }

    public function AdminIndex()
    {
        return Inertia::render('Transfer/AdminIndex');
    }
    public function change_status(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();
        if (is_null($user)) return response()->json(['status' => true, 'message' => 'user not exist'], 500);

        $build_comment = [
            'released_by' => auth()->user()->lname . " " . auth()->user()->fname . " " . auth()->user()->mname,
            'date_time' => Carbon::now(),
            'user_id' => $user->id
        ];
        if ($request->status == 'released') {
            $transfer = PrivateTransfer::where(['user_id' => $request->user_id, 'prev_sch_id' => $request->school_id])->update([
                'from_status' => 'declined',
                'comment' => $build_comment,
            ]);
        }
        if ($request->status == 'declined' || $request->status == 'pending') {
            $transfer = PrivateTransfer::where(['user_id' => $request->user_id, 'prev_sch_id' => $request->school_id])->update([
                'from_status' => 'released',
                'comment' => $build_comment,
            ]);
        }
        $messg = auth()->user()->fname . " " . auth()->user()->lname . "Performed a relase request" . " for " .
            $user->lname . ' ' . $user->fname . ' ' . $user->mname;
        activity()->log($messg);
        return response()->json(['status' => true, 'message' => 'release status updated successfully'], 200);
    }
    public function analytic_admin(Request $request)
    {
        $transferSchools = PrivateTransfer::query();
        $sess_term_id = $request->input('filters.session_term_id') ?? getActiveSessionTerm()->id;

        if (!is_null($sess_term_id)) {
            $transferSchools->where('session_term_id', $sess_term_id);
        }
        $transferSchools->select(
            DB::raw("COUNT(*) as total_transfer"),
            DB::raw("COUNT(IF(from_status='released', 1, null)) as approved_transfer"),
            DB::raw("COUNT(IF(from_status='declined', 1, null)) as declined_transfer"),
            DB::raw("COUNT(IF(from_status='released' OR from_status='declined', 1, null)) as processed_transfer")
        );

        return response()->json(['data' => $transferSchools->first()]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createTransfer(Request $request, $school_id)
    {
        $active_session = getActiveSessionTerm()->id;
        $checkForDuplicate = PrivateTransfer::where([
            'user_id' => $request->user_id,
            'prev_sch_id' => $request->prev_sch_id,
            'sch_id' => $request->sch_id,
            'transfer_type' => $request->transfer_type,
            'session_term_id' => $active_session,
        ])->count();
        if ($checkForDuplicate) {
            return response()->json(['status' => "false", "message" => "Record Already exist"], 200);
        }
        $quick_transfer = PrivateTransfer::create([
            'user_id' => $request->user_id,
            'prev_sch_id' => $request->prev_sch_id,
            'sch_id' => $request->sch_id,
            'transfer_type' => $request->transfer_type,
            'session_term_id' => $active_session,
            'class_school_id' => $request->class_school_id,
            "from_status" => "released"
        ]);

        return response()->json(['status' => "true", "message" => "Operation Successful"], 200);
    }

    public function approveTransfer(Request $request)
    {

        $active_session = getActiveSessionTerm()->id;

        PrivateTransfer::where(['id' => $request->id])->update([
            'to_status' => 'accept'
        ]);
        Registration::updateOrCreate([
            'user_id' => $request->user_id,
            'session_term_id' => $active_session
        ], [
            'class_school_id' => $request->class_school_id,
            'school_id' => $request->sch_id
        ]);
        return response()->json(['status' => "true", "message" => "Operation Successful"], 200);
    }

    public function release_student(Request $request, $school_id)
    {
        $user = User::where('id', $request->user_id)->first();

        $build_comment = [
            'released_by' => $user->lname . " " . $user->fname . " " . $user->mname,
            'date_time' => Carbon::now(),
            'user_id' => $user->id
        ];

        $transfer = PrivateTransfer::where(['user_id' => $request->user_id, 'prev_sch_id' => $school_id])->update([
            'from_status' => 'released',
            'comment' => $build_comment,
        ]);

        return response()->json(['status' => true, 'transfer' => $transfer], 200);
    }

    public function decline_student(Request $request, $school_id)
    {
        $user = User::where('id', $request->user_id)->first();

        $build_comment = [
            'released_by' => $user->lname . " " . $user->fname . " " . $user->mname,
            'date_time' => Carbon::now(),
            'user_id' => $user->id
        ];

        $transfer = PrivateTransfer::where(['user_id' => $request->user_id, 'prev_sch_id' => $school_id])->update([
            'from_status' => 'declined',
            'comment' => $build_comment,
        ]);

        return response()->json(['status' => true, 'transfer' => $transfer], 200);
    }



    public function outwardHistory(Request $request, $school_id)
    {

        $transfer = PrivateTransfer::with(['previous_school', 'school', 'session_term', 'user', 'class_school'])
            ->join('schools', 'schools.id', 'private_transfers.prev_sch_id')
            ->join('users', 'users.id', 'private_transfers.user_id');
        if ($school_id) {
            $transfer->where('prev_sch_id', $school_id);
        }
        if ($request->session_term_id) {
            $transfer->where('session_term_id', $request->session_term_id);
        }

        if ($request->lga) {
            $transfer->where('schools.state_lga_id', $request->lga);
        }

        if ($request->school_type_id) {
            $transfer->where('schools.school_type_id', $request->school_type_id);
        }

        if ($request->search) {
            $transfer->where(function ($query) use ($request) {
                $query->where('schools.school_code', 'like', '%' . $request->search . '%')
                    ->orWhere('schools.school_name', 'like', '%' . $request->search . '%')
                    ->orWhere('schools.school_email', 'like', '%' . $request->search . '%')
                    ->orWhere('schools.school_phone', 'like', '%' . $request->search . '%')
                    ->orWhere('userid', 'like', '%' . $request->search . '%');
            });
        }
        $transfer =  $transfer->paginate(20);
        return response()->json(['data' => $transfer, 'status' => true], 200);
    }



    public function inWardHistory(Request $request, $school_id = null)
    {
        // Query to fetch transfer data
        $transfer = PrivateTransfer::with(['previous_school', 'school', 'session_term', 'user', 'class_school'])
            ->join('users', 'users.id', 'private_transfers.user_id');

        if ($school_id) {
            $transfer->where('sch_id', $school_id)->orWhere('sch_id', $request->input('filters.school_id'));
        }

        $sess_term_id = $request->input('filters.session_term_id') ?? getActiveSessionTerm()->id;

        if (!is_null($sess_term_id)) {
            $transfer->where('session_term_id', $sess_term_id);
        }

        if (!is_null($request->input('filters.lga'))) {
            $transfer->whereHas('school', function ($query) use ($request) {
                $query->where('state_lga_id', $request->input('filters.lga'));
            });
        }
        if (!is_null($request->input('filters.class_id'))) {
            $transfer->whereHas('class_school.classDescription.classProgramme.classess', function ($query) use ($request) {
                $query->where('id', $request->input('filters.class_id'));
            });
        }
        if (!is_null($request->input('filters.status'))) {
            $transfer->where('from_status', $request->input('filters.status'));
        }

        if (!is_null($request->input('filters.school_type_id'))) {
            $transfer->whereHas('school', function ($query) use ($request) {
                $query->where('school_type_id', $request->input('filters.school_type_id'));
            });
        }

        if (!is_null($request->input('filters.sch_cat'))) {
            $transfer->whereHas('school', function ($query) use ($request) {
                $query->where('school_category', $request->input('filters.sch_cat'));
            });
        }
        $searchTerm = $request->input('filters.search');
        $transfer->where(function ($query) use ($searchTerm) {
            $query->where('fname', 'like', '%' . $searchTerm . '%')
                ->orWhere('lname', 'like', '%' . $searchTerm . '%')
                ->orWhere('email', 'like', '%' . $searchTerm . '%')
                ->orWhere('users.userid', 'like', '%' . $searchTerm . '%')
                ->orWhere(function ($query) use ($searchTerm) {
                    $query->whereHas('school', function ($query) use ($searchTerm) {
                        $query->where('school_name', 'like', '%' . $searchTerm . '%')
                            ->where('school_code', 'like', '%' . $searchTerm . '%')
                            ->where('school_email', 'like', '%' . $searchTerm . '%');
                    })->orWhereHas('previous_school', function ($query) use ($searchTerm) {
                        $query->where('school_name', 'like', '%' . $searchTerm . '%')
                            ->where('school_code', 'like', '%' . $searchTerm . '%')
                            ->where('school_email', 'like', '%' . $searchTerm . '%');
                    });
                });
        });

        // Pagination
        $transfer = $transfer->paginate(20);

        foreach ($transfer as $key => $t) {
            $prevRegSubquery = Registration::without(['user', 'school', 'subjects', 'session_term'])
                ->where('user_id', $t->user_id)
                ->orderBy('session_term_id', 'DESC')->first();
            $transfer[$key]->previous_school->class = $prevRegSubquery;
        }

        // Return JSON response
        return response()->json(['data' => $transfer, 'status' => true], 200);
    }



    public function analytics(Request $request, $school_id)
    {
        // list of analytics data needed
        /**
         * total inward based on the active session
         * total outward
         * total inward Approved
         * total outward Approved
         */

        $transferSchools = PrivateTransfer::query();
        if ($request->session_term_id) {
            $transferSchools->where('session_term_id', $request->session_term_id);
        }
        if ($school_id) {
            $transferSchools->where(function ($query) use ($school_id) {
                $query->orWhere('prev_sch_id', $school_id)
                    ->orWhere('sch_id', $school_id);
            })->select(
                DB::raw("COUNT(IF(sch_id = $school_id, 1, null)) as inward"),
                DB::raw("COUNT(IF(sch_id = $school_id AND from_status='released', 1, null)) as released_outward"),
                DB::raw("COUNT(IF(prev_sch_id = $school_id, 1, null)) as outward"),
                DB::raw("COUNT(IF(prev_sch_id = $school_id AND to_status ='accept', 1, null)) as accepted_inward"),
            );
        } else {
            $transferSchools->where(function ($query) use ($school_id) {
                $query->orWhere('prev_sch_id', $school_id)
                    ->orWhere('sch_id', $school_id);
            })->select(
                DB::raw("COUNT(IF(sch_id = $school_id, 1, null)) as inward"),
                DB::raw("COUNT(IF(sch_id = $school_id AND from_status='released', 1, null)) as released_outward"),
                DB::raw("COUNT(IF(prev_sch_id = $school_id, 1, null)) as outward"),
                DB::raw("COUNT(IF(prev_sch_id = $school_id AND to_status ='accept', 1, null)) as accepted_inward"),
            );
        }



        return response()->json(['data' => $transferSchools->first()]);
    }
}
