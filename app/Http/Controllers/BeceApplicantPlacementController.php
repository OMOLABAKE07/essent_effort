<?php

namespace App\Http\Controllers;

use App\Models\BeceApplicantPlacement;
use App\Models\ClassSchool;
use App\Models\ClassTeacher;
use App\Models\Registration;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BeceApplicantPlacementController extends Controller
{


    public function index()
    {
        return Inertia::render("LearnersEnrollment/Bece/Admin/Placement/Index");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function placed_to(Request $request)
    {
        // prev_sch_id

        $placement = BeceApplicantPlacement::where('school_placed', $request->school_id)
            ->leftJoin('class_schools as cs', 'cs.id', 'bece_applicant_placements.class_school_id')
            ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('programmes as p', 'p.id', 'cp.programme_id')
            ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
            ->orderBy('bece_applicant_placements.status', 'desc');

        $countBece = BeceApplicantPlacement::select(DB::raw('COUNT()'));

        if (isset($request->admission_id) && $request->admission_id) {
            $placement->where('admission_id', $request->admission_id);
            $$countBece->where('admission_id', $request->admission_id);
        }
        if (isset($request->is_placed) && $request->is_placed) {
            $placement->where('bece_applicant_placements.status', $request->is_placed);
        }

        if (isset($request->search) && $request->search) {
            $placement->whereHas('bece.user', function ($q) use ($request) {
                $q->where(function ($w) use ($request) {
                    $w->orWhere('fname', 'LIKE', "%" . $request->search . "%")
                        ->orWhere('lname', 'LIKE', "%" . $request->search . "%")
                        ->orWhere('mname', 'LIKE', "%" . $request->search . "%")
                        ->orWhere('userid', 'LIKE', "%" . $request->search . "%");
                });
            });
        }
        $placement = $placement->select('*', 'cd.name as class_desc_name', 'bece_applicant_placements.status as status', 'bece_applicant_placements.id as id')->paginate(50);


        return response()->json(['status' => "true", "data" => $placement], 200);
    }

    public function from_placed(Request $request)
    {
        $placement = BeceApplicantPlacement::where('prev_sch_id', $request->school_id)
            ->leftJoin('class_schools as cs', 'cs.id', 'bece_applicant_placements.class_school_id')
            ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('programmes as p', 'p.id', 'cp.programme_id')
            ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
            ->orderBy('bece_applicant_placements.status', 'desc')
            ->select('*', 'cd.name as class_desc_name', 'bece_applicant_placements.status as status', 'bece_applicant_placements.id as id')
            ->paginate(50);
        return response()->json(['status' => "true", "data" => $placement], 200);
    }

    public function placeStudent(Request $request, $school_id)
    {

        $placement = BeceApplicantPlacement::updateOrCreate(
            ['bece_id' => $request->bece_id],
            [
                'bece_id' => $request->bece_id,
                'prev_sch_id' => $school_id,
                'school_placed' => $request->placed_school_id,
                'admission_id' => $request->admission['id'],
            ]
        );

        return response()->json(['status' => "true", "message" => "Operation Successful"], 200);
    }

    public function placeStudentToClass(Request $request, $school_id)
    {
        // return $school_id;
        $activeSessionTerm = getActiveSessionTerm();
        $userInfo = User::where('userid', $request->userid)->select("fname", "lname", "mname", "id")->first();
        // return $userInfo;
        $getPrevSchoolname = BeceApplicantPlacement::join('schools', 'schools.id', 'bece_applicant_placements.prev_sch_id')
            ->where(['bece_id' => $request->bece_id, 'admission_id' => $request->admission['id']])
            ->select("school_name", "school_code")->latest('bece_applicant_placements.created_at')->first();

        $ChangedPrevSchoolname = School::where("id", $school_id)->select("school_name", "school_code")->first();

        // Registration::where(['user_id' => $userInfo->id, 'session_term_id' => $activeSessionTerm->id])->delete();
        Student::where('user_id', $userInfo->id)->update([
            'school_id' =>  $school_id
        ]);
        $placement = BeceApplicantPlacement::updateOrCreate(
            [
                'bece_id' => $request->bece_id,
                'admission_id' => $request->admission['id']
            ],
            [
                'class_school_id' => $request->class_school_id,
                'status' => 'approved',
            ]
        );



        $action = auth()->user()->fname . ' ' . auth()->user()->lname . ' ' . auth()->user()->mname . " changed " .
            $userInfo->fname . ' ' . $userInfo->lname . ' ' . $userInfo->mname . ' school from ' . $getPrevSchoolname->school_name .
            "(" . $getPrevSchoolname->school_code . ")" . " to "  . $ChangedPrevSchoolname->school_name . "(" . $ChangedPrevSchoolname->school_code . ")";

        return response()->json(['status' => "true", "message" => "Operation Successful"], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getTransferRecord(Request $request)
    {
        $quickTransfer = QuickTransfer::where('from', $request->school_id)
            ->join('class_schools as cs', 'cs.id', 'quick_transfers.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->orderBy('quick_transfers.status', 'desc')
            ->select('*', 'cd.name as class_desc_name', 'quick_transfers.status as status', 'quick_transfers.id as id')->paginate(50);
        return response()->json(['status' => "true", "data" => $quickTransfer], 200);
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\QuickTransfer  $quickTransfer
     * @return \Illuminate\Http\Response
     */
    public function deleteTransfer(QuickTransfer $quickTransfer)
    {
        $quickTransfer->first()->delete();
        return response()->json(['status' => "true", "message" => "Transfer record deleted Successfully"], 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\QuickTransfer  $quickTransfer
     * @return \Illuminate\Http\Response
     */
    public function edit(QuickTransfer $quickTransfer)
    {
        //
    }

    public function getApplicantDetails($leaners_id, $school_id)
    {
        $user = User::join('students as s', 's.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 's.school_id')
            ->where('users.userid', $leaners_id)
            // ->where('s.school_id', $school_id)
            ->select('sch.address as school_address', 'sch.*', 'sch.id as schid', 'users.*',  's.*')
            ->first();
        return $user;
    }


    private function approveTransfer1($quick_transfer_id)
    {
        DB::transaction(function () use ($quick_transfer_id) {

            $activeSesTerm = getActiveSessionTerm()->id;
            $quickTransfer = QuickTransfer::where('id', $quick_transfer_id)->first();

            // first remove old record from the registrations table for the active session term
            $registration = Registration::where([
                'user_id' =>  $quickTransfer->user_id,
                'session_term_id' => $activeSesTerm
            ])->first();

            if ($registration) {
                // as well as all the courses the student has registered for this active session term 
                // as well as the attendance of the student should be deleted as well

                $delete_reg_course = CourseRegistration::where([
                    'registration_id' => $registration->id,
                    'session_term_id' => $activeSesTerm
                ])->delete();

                $registration->school_id = $quickTransfer->to;
                $registration->class_school_id = $quickTransfer->class_school_id;
                $registration->save();
            } else {

                // with the to school from the quick_transfer table
                $registration = Registration::create([
                    'user_id' => $quickTransfer->user_id,
                    'school_id' => $quickTransfer->to,
                    'class_school_id' => $quickTransfer->class_school_id,
                    'session_term_id' => $activeSesTerm

                ]);
            }

            // as well as update the student school_id from the student table as well
            $student = Student::where('user_id', $quickTransfer->user_id)->update([
                'school_id' => $quickTransfer->to
            ]);

            $quickTransfer->status = "approved";
            $quickTransfer->save();
        });
        return response()->json(['status' => "true", "message" => "Transfer Updated"], 200);
    }

    public function declineTransfer(Request $request)
    {
        QuickTransfer::where('id', $request->id)->update([
            'status' => "declined"
        ]);
        return response()->json(['status' => "true", "message" => "Transfer Updated"], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSchoolClasses($programme_id)
    {

        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id')
            ->where(['cp.programme_id' => $programme_id, 'cp.status' => 'active', 'c.status' => 'active', 'c.id' => 14]);

        if (Auth::user()->teacher) {
            if (isCurrentClassTeacher(Auth::user()->id) && Auth::user()->teacher->is_school_admin != 'yes') {
                $session_term  = getActiveSessionTerm();
                $ct = ClassTeacher::where('user_id', Auth::user()->id)
                    ->where('session_term_id', $session_term->id ?? -1);

                if ($ct->count() > 0) {
                    $data->whereIn('class_schools.id', array_column($ct->get()->toArray(), 'class_school_id'));
                }
            } else {
                $data->where('class_schools.school_id', Auth::user()->teacher->school_id);
            }
        }

        return response()->json(['status' => true, 'data' => $data->get()]);
    }
}
