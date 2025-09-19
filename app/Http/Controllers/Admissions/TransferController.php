<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TransferController extends Controller
{
    
    public function index()
    {
        return Inertia::render('Admission/Applicants/Transfer/Index');
    }
    
    public function applicants($apptype_name)
    {
        return Inertia::render('Admission/Applicants/Transfer/Index', ['app_type' => $apptype_name]);
    }
    

    public function form($id)
    {
        return Inertia::render('Admission/Applicants/Transfer/Form', ['application_id' => $id]);
    }

    public function create_application(Request $request)
    {
            
        if ($request) {
            $duplicate = Transfer::where([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'admission_id' => $request->admission['id'],
                'approval_status' => 'pending',

            ])->count();
            if ($duplicate > 0) {
                return response()->json(['status' => false, 'message' => 'An application with this information already exist. Please, check the information supplied or contact support'], 500);
            }
            $createApplicant = Transfer::create([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'image' => $request->image,
                'agent_id' => auth()->user()->id,
                'learner_id' => $request->learners_id,
                'address' => $request->address,
                'prev_sch_id' => $request->prev_sch_id,
                'transfer_session' => getActiveSessionTerm()->session_id,
                'prev_sch_lga_id' => $request->prev_sch_lga_id,
                'prev_sch_name' => $request->prev_sch_name,
                'prev_sch_address' => $request->prev_sch_address,
                'prev_sch_category' => $request->prev_sch_category,
                'admission_id' => $request->admission['id'],
                'transfer_type' => $request->app_type
            ]);
            return response()->json(['status' => true, 'data' => $createApplicant]);
        }
        
        return response()->json(['status' => false, 'message' => 'No student found with the given id. Please, check the information supplied or contact support']);
        
    } 

    public function get_applicant($admission_id)
    {
        $ses = getActiveSessionTerm()->session_id;
       $applicant = Transfer::where('session_id', $ses)
                ->join('admissions', 'admissions.id', 'transfers.admission_id')
                ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
                ->where('agent_id', Auth::user()->id)
                ->select('*', 'transfers.id as id')
                ->get();
                
        return $applicant;
    }


} 



// namespace App\Http\Controllers\Admissions;

// use App\Models\QuickTransfer;
// use App\Models\Registration;
// use Illuminate\Http\Request;
// use App\Models\User;
// use App\Models\CourseRegistration;
// use App\Models\Student;
// use Inertia\Inertia;
// class QuickTransferController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      *
//      * @return \Illuminate\Http\Response
//      */
//     public function index()
//     {
//         return Inertia::render('QuickTransfer/Index');
//     }

//     /**
//      * Show the form for creating a new resource.
//      *
//      * @return \Illuminate\Http\Response
//      */
//     public function createTransfer(Request $request, $school_id)
//     {
//         $active_session = getActiveSessionTerm()->id;

//         $checkForDuplicate = QuickTransfer::where([
//             'user_id' => $request->user_id,
//             'from' => $school_id,
//             'to' => $request->to,
//             'session_term_id' => $active_session,
//             ])->count();
//             if($checkForDuplicate){
//                 return response()->json(['status' => "false", "message" => "Record Already exist"], 200);
//             }
//             QuickTransfer::create([
//                 'user_id' => $request->user_id,
//                 'from' => $school_id,
//                 'to' => $request->to,
//                 'session_term_id' => $active_session,
//                 'class_school_id' => $request->class_school_id,
//         ]);
//         return response()->json(['status' => "true", "message" => "Operation Successful"], 200);
//     }

//     /**
//      * Store a newly created resource in storage.
//      *
//      * @param  \Illuminate\Http\Request  $request
//      * @return \Illuminate\Http\Response
//      */
//     public function getTransferRecord(Request $request)
//     {
//        $quickTransfer = QuickTransfer::where('from', $request->school_id)
//                     ->join('class_schools as cs', 'cs.id', 'quick_transfers.class_school_id')
//                     ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
//                     ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
//                     ->join('programmes as p', 'p.id', 'cp.programme_id')
//                     ->join('classes as c', 'c.id', 'cp.classes_id')
//                     ->orderBy('quick_transfers.status', 'desc')
//                     ->select('*', 'cd.name as class_desc_name', 'quick_transfers.status as status')->paginate(50);
//        return response()->json(['status' => "true", "data" => $quickTransfer], 200);
//     }

//     /**
//      * Store a newly created resource in storage.
//      *
//      * @param  \Illuminate\Http\Request  $request
//      * @return \Illuminate\Http\Response
//      */
//     public function fromTransfers(Request $request)
//     {
//        $quickTransfer = QuickTransfer::where('to', $request->school_id)
//                     ->join('class_schools as cs', 'cs.id', 'quick_transfers.class_school_id')
//                     ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
//                     ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
//                     ->join('programmes as p', 'p.id', 'cp.programme_id')
//                     ->join('classes as c', 'c.id', 'cp.classes_id')
//                     ->orderBy('quick_transfers.status', 'desc')
//                     ->select('*', 'cd.name as class_desc_name', 'quick_transfers.status as status')->paginate(50);
//        return response()->json(['status' => "true", "data" => $quickTransfer], 200);
//     }

//     /**
//      * Display the specified resource.
//      *
//      * @param  \App\Models\QuickTransfer  $quickTransfer
//      * @return \Illuminate\Http\Response
//      */
//     public function deleteTransfer(QuickTransfer $quickTransfer)
//     {
//         $quickTransfer->first()->delete();
//         return response()->json(['status' => "true", "message" => "Transfer record deleted Successfully"], 200);
//     }

//     /**
//      * Show the form for editing the specified resource.
//      *
//      * @param  \App\Models\QuickTransfer  $quickTransfer
//      * @return \Illuminate\Http\Response
//      */
//     public function edit(QuickTransfer $quickTransfer)
//     {
//         //
//     }

//     public function getApplicantDetails($leaners_id, $school_id)
//     {
//         $user = User::join('students as s', 's.user_id', 'users.id')
//             ->join('schools as sch', 'sch.id', 's.school_id')
//             ->where('users.userid', $leaners_id)
//             ->where('s.school_id', $school_id)
//             ->select('sch.address as school_address','sch.*', 'users.*',  's.*')
//             ->first();        
//         return $user;
        
//     }

   
//     public function approveTransfer(Request $request, QuickTransfer $quickTransfer)
//     {
//         $activeSesTerm = getActiveSessionTerm()->id;
//         $quickTransfer= QuickTransfer::where('id', $request->id)->first();
       
//         // first remove old record from the registrations table for the active session term
//         $registration = Registration::where([
//             'user_id'=>  $quickTransfer->user_id,
//             'session_term_id' => $activeSesTerm
//         ])->first();
//         if($registration) {
//              // as well as all the courses the student has registered for this active session term 
//             $delete_reg_course = CourseRegistration::where([
//                 'registration_id' => $registration->id,
//                 'session_term_id' => $activeSesTerm
//             ])->delete();
//             $registration->delete();
//         }
//         // with the to school from the quick_transfer table
//         $registration = Registration::create([
//             'user_id' => $quickTransfer->user_id,
//             'school_id' => $quickTransfer->to,
//             'class_school_id' => $quickTransfer->class_school_id,
//             'session_term_id' => $activeSesTerm

//         ]);
        
//         // as well as update the student school_id from the student table as well
//         $student = Student::where('user_id', $quickTransfer->user_id)->update([
//             'school_id' => $quickTransfer->to
//         ]);

//             $quickTransfer->status = "approved";
//             $quickTransfer->save();
//         return response()->json(['status' => "true", "message" => "Transfer Updated"], 200);
//     }
   
//     public function declineTransfer(Request $request, QuickTransfer $quickTransfer)
//     {
//         QuickTransfer::where('id', $request->id)->update([
//             'status'=> "declined"
//         ]);
//         return response()->json(['status' => "true", "message" => "Transfer Updated"], 200);
//     }

//     /**
//      * Remove the specified resource from storage.
//      *
//      * @param  \App\Models\QuickTransfer  $quickTransfer
//      * @return \Illuminate\Http\Response
//      */
//     public function destroy(QuickTransfer $quickTransfer)
//     {
//         //
//     }
// }