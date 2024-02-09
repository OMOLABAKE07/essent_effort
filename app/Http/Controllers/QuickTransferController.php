<?php

namespace App\Http\Controllers;

use App\Models\Attendance\Attendance;
use App\Models\QuickTransfer;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CourseRegistration;
use App\Models\SessionTermWeek;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class QuickTransferController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('QuickTransfer/Index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createTransfer(Request $request, $school_id)
    {
        $active_session = getActiveSessionTerm()->id;
        $checkForDuplicate = QuickTransfer::where([
            'user_id' => $request->user_id,
            'from' => $request->from,
            'to' => $request->to,
            'session_term_id' => $active_session,
            ])->count();
            if($checkForDuplicate){
                return response()->json(['status' => "false", "message" => "Record Already exist"], 200);
            }
            $quick_transfer = QuickTransfer::create([
                'user_id' => $request->user_id,
                'from' => $request->from,
                'to' => $request->to,
                'session_term_id' => $active_session,
                'class_school_id' => $request->class_school_id,
            ]);

            $this->approveTransfer($quick_transfer->id);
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function fromTransfers(Request $request)
    {
       $quickTransfer = QuickTransfer::where('to', $request->school_id)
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
        // dd($leaners_id);
        // $user = User::join('students as s', 's.user_id', 'users.id')
        //     ->join('schools as sch', 'sch.id', 's.school_id')
        //     ->where('users.userid', $leaners_id)
        //     // ->where('s.school_id', $school_id)
        //     ->select('sch.address as school_address','sch.*','sch.id as schid', 'users.*',  's.*')
        //     ->first();   
        //     dd($user); 
            
            // $user_class = Registration::join('users', 'users.id', 'registrations.user_id')
            // ->join('class_schools as cs', 'cs.id', 'registrations.class')
            // ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            // ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            // ->join('classes as cl', 'cl.id', 'cp.classes_id')
            // ->where('users.userid', $leaners_id)
            // ->select('sch.address as school_address','users.*', 'cl.name as class_name', 'cd.name as class_desc_name')
            // ->get(); 
            // dd($user_class); 
        $user = Registration::whereHas('user', function ($q) use ($leaners_id) {
            $q->where('userid', $leaners_id);
        })->orderBy('session_term_id', 'desc')->first();

        // dd($user->user->fname);
        return $user;
        
    }

   
    private function approveTransfer($quick_transfer_id)
    {
        DB::transaction(function () use($quick_transfer_id) {
          
            $activeSesTerm = getActiveSessionTerm()->id;
            $quickTransfer= QuickTransfer::where('id', $quick_transfer_id)->first();
           
            // first remove old record from the registrations table for the active session term
            $registration = Registration::where([
                'user_id'=>  $quickTransfer->user_id,
                'session_term_id' => $activeSesTerm
            ])->first();
           
            if($registration) {
                 // as well as all the courses the student has registered for this active session term 
                 // as well as the attendance of the student should be deleted as well
                
                $delete_reg_course = CourseRegistration::where([
                    'registration_id' => $registration->id,
                    'session_term_id' => $activeSesTerm
                ])->delete();

                $registration->school_id = $quickTransfer->to;
                $registration->class_school_id = $quickTransfer->class_school_id;
                $registration->save(); 
            }else{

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
    
            $quickTransfer->status = "pending";
            $quickTransfer->save();
            
        });
        return response()->json(['status' => "true", "message" => "Transfer Updated"], 200);
    }
   
    public function declineTransfer(Request $request)
    {
        QuickTransfer::where('id', $request->id)->update([
            'status'=> "declined"
        ]);
        return response()->json(['status' => "true", "message" => "Transfer Updated"], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\QuickTransfer  $quickTransfer
     * @return \Illuminate\Http\Response
     */
    public function destroy(QuickTransfer $quickTransfer)
    {
        //
    }
}
