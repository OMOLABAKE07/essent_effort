<?php

namespace App\Http\Controllers\ScriptDistribution;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\AdmissionPayment;
use App\Models\Bece;
use App\Models\NewBece;
use App\Models\NewTransaction;
use App\Models\School;
use App\Models\Session;
use App\Models\SessionTerm;
use App\Models\Subject;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PDF;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Http;


class BeceDossierController extends Controller
{
    public function index()
    {
        return Inertia::render('Admission/Admin/Bece/Dossier/Index');
    }
    public function my_bece_result($applicant_number = null)
    {
        $learner_id = null;
        if ($applicant_number) {
            // check if the school of admin is private and if the student is in his school
            if (request()->user()->teacher->school->school_category == 'aprivate' || request()->user()->teacher->school->school_category == 'uprivate') {
                $newBece = NewBece::where('applicant_number', $applicant_number)
                    ->where('new_beces.prev_sch_id', request()->user()->teacher->school->id)
                    ->join('users', 'new_beces.user_id', 'users.id')->first();
                $learner_id = $newBece->userid;
            }
        }

        return Inertia::render('Admission/Admin/Bece/Dossier/MyBeceResult', ['learner_id' => $learner_id]);
    }
    public function admin_bece_result($applicant_number = null)
    {
        $learner_id = null;
        if ($applicant_number) {
            // check if the school of admin is private and if the student is in his school
            if (request()->user()->teacher->school->school_category == 'aprivate' || request()->user()->teacher->school->school_category == 'uprivate') {
                $newBece = NewBece::where('applicant_number', $applicant_number)
                    ->where('new_beces.prev_sch_id', request()->user()->teacher->school->id)
                    ->join('users', 'new_beces.user_id', 'users.id')->first();
                if (empty($newBece)) {
                    dd('Wrong BECE ID Passed');
                }
                $learner_id = $newBece->userid;
            }
        }

        return Inertia::render('Admission/Admin/Bece/Dossier/AdminBeceResult', ['learner_id' => $learner_id]);
    }
    public function verify_dossier($applicant_no)
    {
        // check for payment
        $payment_status =  NewBece::where('applicant_number', $applicant_no)->first();
        if (empty($payment_status)) {
            return response()->json(['message' => "Invalid Id Provided"], 500);
        }

        // $admission_payment = AdmissionPayment::where('admission_id', $payment_status->admission_id)
        //     ->join('payment_schedules', 'payment_schedules.id', 'admission_payments.payment_schedule_id')
        //     ->join('payment_names', 'payment_names.id', 'payment_schedules.payment_name_id')
        //     ->where('payment_names.code', 'tech_fee')
        //     ->first();

        // if (empty($admission_payment)) {
        //     return response()->json(['message' => "Admssion Payment Tech Fee not set"], 500);
        // }

        // $transaction = NewTransaction::where([
        //     'status' => 'approved',
        //     'payment_schedule_id' => $admission_payment->payment_schedule_id,
        //     'paid_for' => $payment_status->user_id
        // ])->first();

        // if (empty($transaction)) {
        //     dd('Student is yet to pay for result!!!');
        // }

        $student_details = NewBece::where('applicant_number', $applicant_no)->first();
        $student_id = $student_details->id;
        // return $student_id;
        $school_id = $student_details->prev_sch_id;
        $admission_id = $student_details->admission_id;
        $studentSession = Admission::where('id', $admission_id)->first()->session_id;

        $session_id = $studentSession ? $studentSession : getActiveSessionTerm()->session->id;
        $session_term_id = SessionTerm::where('session_id', $session_id)->first();
        $school_info = School::where('id', $school_id)->without(['schoolType'])->first();
        // //Get BECE Subjects
        $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
        // //Get session name
        $session = Session::where('id', $session_id)->first();
        $session = explode('/', $session->session_name)[1];
        // //Get All registration for the selected class in the school
        $reg_query = NewBece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission', function ($query) use ($session_id, $student_id) {
            return $query->where(['session_id' => $session_id, 'new_beces.id' => $student_id]);
        })
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->join('schools as sch', 'sch.id', 'new_beces.prev_sch_id')
            ->orderBy('u.lname', 'asc')
            ->select('u.*', 'new_beces.*');
        if ($school_id && $school_id > 0) {
            $reg_query->where('new_beces.prev_sch_id',  $school_id);
        }
        $bece_registrations = $reg_query->get();
        // return $bece_registrations;
        $reg = [];
        // //Loop through the BECE registration to get student details
        foreach ($bece_registrations as $reg_key => $registration) {
            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['fname'] = $registration->fname;
            $reg[$reg_key]['lname'] = $registration->lname;
            $reg[$reg_key]['mname'] = $registration->mname;
            $reg[$reg_key]['gender'] = $registration->sex;
            $reg[$reg_key]['subjects_taken'] = $registration->results_count;
            $reg[$reg_key]['image'] = $registration->image;
            $reg[$reg_key]['learner_id'] = $registration->userid;
            $reg[$reg_key]['dob'] = $registration->dob;
            $reg[$reg_key]['remarks'] = $registration->remarks;

            $result = [];

            foreach ($bece_subjects as $sub_key => $bece_subj) {
                $result[$sub_key] = array(
                    'subject_id' => $bece_subj->id,
                    'subject_code' => $bece_subj->subject_code,
                    'subject_name' => $bece_subj->subject_name,
                    'score' => array(
                        'bece_result_id' =>  '-',
                        'ca_computed' =>  '-',
                        'ca1' => '-',
                        'ca2' =>  '-',
                        'ca3' =>  '-',
                        'exam1' =>  '-',
                        'exam2' =>  '-',
                        'exam_computed' =>  '-',
                        'total_score' =>  '-',
                        'grade' =>  '-'
                    )

                );

                $score = [];

                foreach ($registration->results as $bece_subj_reg) {
                    if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                        $score = array(
                            'bece_result_id' =>  $bece_subj_reg->id,
                            'ca_computed' =>  $bece_subj_reg->ca_computed,
                            'ca1' => $bece_subj_reg->CA1,
                            'ca2' =>  $bece_subj_reg->CA2,
                            'ca3' =>  $bece_subj_reg->CA3,
                            'exam1' =>  $bece_subj_reg->Exam1,
                            'exam2' =>  $bece_subj_reg->Exam2,
                            'exam_computed' =>  $bece_subj_reg->exam_computed,
                            'total_score' =>  $bece_subj_reg->total_score,
                            'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
                            'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
                        );
                        $result[$sub_key]['score'] = $score;

                        break;
                    }
                }
            }
            $reg[$reg_key]['results'] = $result;
        }

        $data = array(
            'registrations' => $reg,
            'subjects' => $bece_subjects,
            'school' => $school_info,
            'session' => $session
        );

        $pdf = PDF::chunkLoadView('<html-separator/>', 'bece.dossier', ['data' => $data]);
        return $pdf->stream('document.pdf');
    }
    public function verify_certificate($applicant_no)
    {
        $student_details = Bece::where('applicant_number', $applicant_no)->first();
        $student_id = $student_details->id;

        $school_id = $student_details->prev_sch_id;
        $admission_id = $student_details->admission_id;
        $studentSession = Admission::where('id', $admission_id)->first()->session_id;

        $session_id = $studentSession ? $studentSession : getActiveSessionTerm()->session->id;
        $session_term_id = SessionTerm::where('session_id', $session_id)->first();
        $school_info = School::where('id', $school_id)->without(['schoolType'])->first();
        // //Get BECE Subjects
        $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
        // //Get session name
        $session = Session::where('id', $session_id)->first();
        $session = explode('/', $session->session_name)[1];
        // //Get All registration for the selected class in the school
        $reg_query = Bece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission', function ($query) use ($session_id, $student_id) {
            return $query->where(['session_id' => $session_id, 'bece.id' => $student_id]);
        })
            ->join('schools as sch', 'sch.id', 'bece.prev_sch_id')
            ->orderBy('bece.lname', 'asc');
        if ($school_id && $school_id > 0) {
            $reg_query->where('bece.prev_sch_id',  $school_id);
        }
        $bece_registrations = $reg_query->get();
        // return $bece_registrations;
        $reg = [];
        // //Loop through the BECE registration to get student details
        foreach ($bece_registrations as $reg_key => $registration) {
            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['fname'] = $registration->fname;
            $reg[$reg_key]['lname'] = $registration->lname;
            $reg[$reg_key]['mname'] = $registration->mname;
            $reg[$reg_key]['gender'] = $registration->gender;
            $reg[$reg_key]['subjects_taken'] = $registration->results_count;
            $reg[$reg_key]['image'] = $registration->image;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['dob'] = $registration->dob;
            $reg[$reg_key]['remarks'] = $registration->remarks;

            $result = [];

            foreach ($bece_subjects as $sub_key => $bece_subj) {
                $result[$sub_key] = array(
                    'subject_id' => $bece_subj->id,
                    'subject_code' => $bece_subj->subject_code,
                    'subject_name' => $bece_subj->subject_name,
                    'score' => array(
                        'bece_result_id' =>  '-',
                        'ca_computed' =>  '-',
                        'ca1' => '-',
                        'ca2' =>  '-',
                        'ca3' =>  '-',
                        'exam1' =>  '-',
                        'exam2' =>  '-',
                        'exam_computed' =>  '-',
                        'total_score' =>  '-',
                        'grade' =>  '-'
                    )

                );

                $score = [];

                foreach ($registration->results as $bece_subj_reg) {
                    if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                        $score = array(
                            'bece_result_id' =>  $bece_subj_reg->id,
                            'ca_computed' =>  $bece_subj_reg->ca_computed,
                            'ca1' => $bece_subj_reg->CA1,
                            'ca2' =>  $bece_subj_reg->CA2,
                            'ca3' =>  $bece_subj_reg->CA3,
                            'exam1' =>  $bece_subj_reg->Exam1,
                            'exam2' =>  $bece_subj_reg->Exam2,
                            'exam_computed' =>  $bece_subj_reg->exam_computed,
                            'total_score' =>  $bece_subj_reg->total_score,
                            'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
                            'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
                        );
                        $result[$sub_key]['score'] = $score;

                        break;
                    }
                }
            }
            $reg[$reg_key]['results'] = $result;
        }

        $data = array(
            'registrations' => $reg,
            'subjects' => $bece_subjects,
            'school' => $school_info,
            'session' => $session
        );

        $pdf = PDF::chunkLoadView('<html-separator/>', 'bece.certificate', ['data' => $data]);
        return $pdf->stream('document.pdf');

        return response()->json($data);
    }
    public function edutams_bece_dossier(Request $request)
    {
        $session_name = $request->session_name;
        $applicant_no = $request->applicant_no;
        $session_ = Session::where('session_name', $session_name)->first()->id ?? null;

        $session_id = $session_ ? $session_ : getActiveSessionTerm()->session->id;

        $student_details = Bece::where('applicant_number', $applicant_no)->first();
        // return $student_details;
        $student_id = $student_details->id;
        $school_id = $student_details->prev_sch_id;
        $admission_id = $student_details->admission_id;
        $studentSession = Admission::where('id', $admission_id)->first()->session_id;

        $session_id = $studentSession ? $studentSession : getActiveSessionTerm()->session->id;
        $session_term_id = SessionTerm::where('session_id', $session_id)->first();
        $school_info = School::where('id', $school_id)->without(['schoolType'])->first();
        // //Get BECE Subjects
        $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
        // //Get session name
        $session = Session::where('id', $session_id)->first();
        $session = explode('/', $session->session_name)[1];
        // //Get All registration for the selected class in the school
        $reg_query = Bece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission', function ($query) use ($session_id, $student_id) {
            return $query->where(['session_id' => $session_id, 'bece.id' => $student_id]);
        })
            ->join('schools as sch', 'sch.id', 'bece.prev_sch_id')
            ->orderBy('bece.lname', 'asc');
        if ($school_id && $school_id > 0) {
            $reg_query->where('bece.prev_sch_id',  $school_id);
        }
        $bece_registrations = $reg_query->get();
        // return $bece_registrations;
        $reg = [];
        // //Loop through the BECE registration to get student details
        foreach ($bece_registrations as $reg_key => $registration) {
            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['fname'] = $registration->fname;
            $reg[$reg_key]['lname'] = $registration->lname;
            $reg[$reg_key]['mname'] = $registration->mname;
            $reg[$reg_key]['gender'] = $registration->gender;
            $reg[$reg_key]['subjects_taken'] = $registration->results_count;
            $reg[$reg_key]['image'] = $registration->image;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['dob'] = $registration->dob;

            $result = [];

            foreach ($bece_subjects as $sub_key => $bece_subj) {
                $result[$sub_key] = array(
                    'subject_id' => $bece_subj->id,
                    'subject_code' => $bece_subj->subject_code,
                    'subject_name' => $bece_subj->subject_name,
                    'score' => array(
                        'bece_result_id' =>  '-',
                        'ca_computed' =>  '-',
                        'ca1' => '-',
                        'ca2' =>  '-',
                        'ca3' =>  '-',
                        'exam1' =>  '-',
                        'exam2' =>  '-',
                        'exam_computed' =>  '-',
                        'total_score' =>  '-',
                        'grade' =>  '-'
                    )

                );

                $score = [];

                foreach ($registration->results as $bece_subj_reg) {
                    if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                        $score = array(
                            'bece_result_id' =>  $bece_subj_reg->id,
                            'ca_computed' =>  $bece_subj_reg->ca_computed,
                            'ca1' => $bece_subj_reg->CA1,
                            'ca2' =>  $bece_subj_reg->CA2,
                            'ca3' =>  $bece_subj_reg->CA3,
                            'exam1' =>  $bece_subj_reg->Exam1,
                            'exam2' =>  $bece_subj_reg->Exam2,
                            'exam_computed' =>  $bece_subj_reg->exam_computed,
                            'total_score' =>  $bece_subj_reg->total_score,
                            'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
                            'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
                        );
                        $result[$sub_key]['score'] = $score;

                        break;
                    }
                }
            }
            $reg[$reg_key]['results'] = $result;
        }

        $data = array(
            'registrations' => $reg,
            'subjects' => $bece_subjects,
            'school' => $school_info,
            'session' => $session
        );

        return response()->json($data);











        // $school_id =  $school->id;
        // $session_term_id = SessionTerm::where('session_id', $session_id)->first();

        // $school_info = School::where('id', $school_id)->without(['schoolType'])->first();

        // //Get BECE Subjects
        // $bece_subjects = Subject::select('id','subject_code','subject_name')->where('division_id',4)->get();

        // //Get session name
        // $session = Session::where('id', $session_id)->first();
        // $session = explode('/',$session->session_name)[1];

        // //Get All registration for the selected class in the school
        // $reg_query = Bece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission' , function($query) use ($session_id){
        //                     return $query->where('session_id', $session_id);
        //                 })
        //                 ->join('schools as sch', 'sch.id', 'bece.prev_sch_id')
        //                 ->orderBy('bece.lname', 'asc');
        // if($school_id && $school_id > 0 ){
        //     $reg_query->where('bece.prev_sch_id',  $school_id);
        // }
        // $bece_registrations = $reg_query->get();

        // $reg = [];
        // //Loop through the BECE registration to get student details
        // foreach($bece_registrations as $reg_key => $registration){
        //     $reg[$reg_key]['id'] =  $registration->id;
        //     $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
        //     $reg[$reg_key]['learner_id'] = $registration->learner_id;
        //     $reg[$reg_key]['fname'] = $registration->fname;
        //     $reg[$reg_key]['lname'] = $registration->lname;
        //     $reg[$reg_key]['mname'] = $registration->mname;
        //     $reg[$reg_key]['gender'] = $registration->gender;
        //     $reg[$reg_key]['subjects_taken'] = $registration->results_count;
        //     $reg[$reg_key]['image'] = $registration->image;
        //     $reg[$reg_key]['learner_id'] = $registration->learner_id;
        //     $reg[$reg_key]['dob'] = $registration->dob;

        //     $result = [];

        //     foreach($bece_subjects as $sub_key => $bece_subj){
        //         $result[$sub_key] = array(
        //             'subject_id' => $bece_subj->id,
        //             'subject_code' => $bece_subj->subject_code,
        //             'subject_name' => $bece_subj->subject_name,
        //             'score' => array(
        //                 'bece_result_id' =>  '-',
        //                 'ca_computed' =>  '-',
        //                 'ca1' => '-',
        //                 'ca2' =>  '-',
        //                 'ca3' =>  '-',
        //                 'exam1' =>  '-',
        //                 'exam2' =>  '-',
        //                 'exam_computed' =>  '-',
        //                 'total_score' =>  '-',
        //                 'grade' =>  '-',
        //                 'remark' =>  '-'
        //             )

        //         );

        //         $score = [];

        //         foreach($registration->results as $bece_subj_reg){
        //             if(count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id){
        //                 $score = array(
        //                     'bece_result_id' =>  $bece_subj_reg->id,
        //                     'ca_computed' =>  $bece_subj_reg->ca_computed,
        //                     'ca1' => $bece_subj_reg->CA1,
        //                     'ca2' =>  $bece_subj_reg->CA2,
        //                     'ca3' =>  $bece_subj_reg->CA3,
        //                     'exam1' =>  $bece_subj_reg->Exam1,
        //                     'exam2' =>  $bece_subj_reg->Exam2,
        //                     'exam_computed' =>  $bece_subj_reg->exam_computed,
        //                     'total_score' =>  $bece_subj_reg->total_score,
        //                     'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
        //                     'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
        //                 );
        //                 $result[$sub_key]['score'] = $score;

        //                 break;
        //             }
        //         }
        //     }
        //     $reg[$reg_key]['results'] = $result;
        // }

        // $data = array('registrations' => $reg,
        //                 'subjects' => $bece_subjects,
        //                 'school' => $school_info,
        //                 'session' => $session);


        // return response()->json($data);
    }


    public function edutams_beceDossier($applicant_no, $freeSub, $show)
    {
        dd("Module under review. check back later.");
        // dd($applicant_no);
        // if ($freeSub == false || ($freeSub == true && $show == 1) ){
        /* ---------------------------------------- for basic -------------------------------*/
        $student_details = Bece::join('schools', 'bece.prev_sch_id', 'schools.id')->where('applicant_number', $applicant_no)->select('bece.*', 'schools.school_code')->first();
        $student_id = $student_details->id;
        $school_id = $student_details->prev_sch_id;
        $admission_id = $student_details->admission_id;
        $studentSession = Admission::where('id', $admission_id)->first()->session_id;

        $session_id = $studentSession ? $studentSession : getActiveSessionTerm()->session->id;
        $session_term_id = SessionTerm::where('session_id', $session_id)->first();
        $school_info = School::where('id', $school_id)->without(['schoolType'])->first();

        // //Get BECE Subjects
        $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();

        // //Get session name
        $session = Session::where('id', $session_id)->first();
        $session = explode('/', $session->session_name)[1];

        // //Get All registration for the selected class in the school
        $reg_query = Bece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission', function ($query) use ($session_id, $student_id) {
            return $query->where(['session_id' => $session_id, 'bece.id' => $student_id]);
        })
            ->join('schools as sch', 'sch.id', 'bece.prev_sch_id')
            ->orderBy('bece.lname', 'asc');

        if ($school_id && $school_id > 0) {
            $reg_query->where('bece.prev_sch_id',  $school_id);
        }

        $bece_registrations = $reg_query->get();
        // return $bece_registrations;
        $reg = [];
        // //Loop through the BECE registration to get student details
        foreach ($bece_registrations as $reg_key => $registration) {
            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['fname'] = $registration->fname;
            $reg[$reg_key]['lname'] = $registration->lname;
            $reg[$reg_key]['mname'] = $registration->mname;
            $reg[$reg_key]['gender'] = $registration->gender;
            $reg[$reg_key]['subjects_taken'] = $registration->results_count;
            $reg[$reg_key]['image'] = $registration->image;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['dob'] = $registration->dob;

            $result = [];

            foreach ($bece_subjects as $sub_key => $bece_subj) {
                $result[$sub_key] = array(
                    'subject_id' => $bece_subj->id,
                    'subject_code' => $bece_subj->subject_code,
                    'subject_name' => $bece_subj->subject_name,
                    'score' => array(
                        'bece_result_id' =>  '-',
                        'ca_computed' =>  '-',
                        'ca1' => '-',
                        'ca2' =>  '-',
                        'ca3' =>  '-',
                        'exam1' =>  '-',
                        'exam2' =>  '-',
                        'exam_computed' =>  '-',
                        'total_score' =>  '-',
                        'grade' =>  '-'
                    )

                );

                $score = [];

                foreach ($registration->results as $bece_subj_reg) {
                    if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                        $score = array(
                            'bece_result_id' =>  $bece_subj_reg->id,
                            'ca_computed' =>  $bece_subj_reg->ca_computed,
                            'ca1' => $bece_subj_reg->CA1,
                            'ca2' =>  $bece_subj_reg->CA2,
                            'ca3' =>  $bece_subj_reg->CA3,
                            'exam1' =>  $bece_subj_reg->Exam1,
                            'exam2' =>  $bece_subj_reg->Exam2,
                            'exam_computed' =>  $bece_subj_reg->exam_computed,
                            'total_score' =>  $bece_subj_reg->total_score,
                            'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
                            'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
                        );
                        $result[$sub_key]['score'] = $score;

                        break;
                    }
                }
            }
            $reg[$reg_key]['results'] = $result;
        }



        // dd("Abi Ori n ta yin ?");
        if ($freeSub == 'true') {
            // dd("here");
            $response = Http::post('https://edutams.net/api/edutams/bece/payment/verify', [
                'bece_id' => $student_id,
            ]);

            //  dd($response->json());
            if ($response->json()['paid_status'] == 'no') {
                dd("Common");
            }
        }

        // dd($reg);

        $data = array(
            'registrations' => $reg,
            'subjects' => $bece_subjects,
            'school' => $school_info,
            'session' => $session
        );

        $pdf = PDF::chunkLoadView('<html-separator/>', 'bece.dossier', ['data' => $data]);
        return $pdf->stream('document.pdf');

        return response()->json($data);
        // }
    }

    //Functions handling printing of Certificate by Ministry Staff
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
                $schools->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $schools->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.school_type'))) {
                $schools->where('school_type_id', $request->input('filters.school_type'));
            }
        }
        if (request()->input("filters.sch_choice")) {
            $schools->where('is_model', 'yes');
        }
        return response()->json(['status' => true, 'data' => $schools->get()]);
    }
    // Displaying student lists
    public function show(Request $request)
    {
        $student = DB::table('bece')
            ->select('bece.*', 'schools.school_name', 'schools.school_logo', 'state_lgas.lganame', 'school_types.type AS school_type', 'schools.school_code')
            ->join('schools', 'bece.prev_sch_id', '=', 'schools.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id');

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $student->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $student->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        // restric teacher record for zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $student->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        // restric teacher record for school Admin
        if ($request->user()->teacher /*&& $request->user()->teacher->is_school_admin == 'yes'*/) {
            $student->where('schools.id', $request->user()->teacher->school_id);
        }

        // check if filters are being selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.sex'))) {
                $student->where('gender', $request->input('filters.sex'));
            }

            if (!is_null($request->input('filters.school_id'))) {
                $student->where('school_id', $request->input('filters.school_id.id'));
            }

            if (!is_null($request->input('filters.school_type')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
                $student->where('schools.school_type_id', $request->input('filters.school_type'));
            }
            if (!is_null($request->input('filters.categories')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
                $student->where('schools.school_category', $request->input('filters.categories'));
            }

            if (!is_null($request->input('filters.lga'))) {
                $student->where('schools.state_lga_id', $request->input('filters.lga'));
            }


            if (!is_null($request->input('filters.search'))) {
                $student->where(function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        // ->orWhere('email', 'like', '%'.$request->input('filters.search').'%')
                        // ->orWhere('phone', 'like', '%'.$request->input('filters.search').'%')
                        ->orWhere('applicant_number', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('schools.school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        return response()->json(['status' => true, 'data' => $student->orderBy('lname', 'asc')->orderBy('applicant_number', 'asc')->paginate(40)], 200);
    }
    //displaying preview result for OGSERA students
    public function student_preview_bece_result($learner_id)
    {
        // dd($learner_id);

        $applicant_no = $learner_id;
        $student_details = NewBece::join('users', 'users.id', 'new_beces.user_id')->where('userid', $applicant_no)->select('users.*', 'new_beces.*')->first();

        if (!$student_details) {
            return response()->json(['error' => 'Student not found'], 404);
        }
        $student_id = $student_details->id;

        $school_category = '';
        // dd(auth()->user()->student);
        if (auth()->user()->student !== null) {
            $school_category = auth()->user()->student->school->school_category;
        }
        if (auth()->user()->student == null) {
            $school_category = auth()->user()->teacher->school->school_category;
        }
        if ((in_array($school_category, ['public', 'aprivate', 'uprivate']))) {
            // dd($student_id);
            $school_id = $student_details->prev_sch_id;
            $admission_id = $student_details->admission_id;
            $studentSession = Admission::where('id', $admission_id)->first()->session_id;

            $session_id = $studentSession ? $studentSession : getActiveSessionTerm()->session->id;
            $session_term_id = SessionTerm::where('session_id', $session_id)->first();
            $school_info = School::where('id', $school_id)->without(['schoolType'])->first();
            // //Get BECE Subjects
            $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
            // //Get session name
            $session = Session::where('id', $session_id)->first();
            $session = explode('/', $session->session_name)[1];
            // //Get All registration for the selected class in the school
            $reg_query = NewBece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission', function ($query) use ($session_id, $student_id) {
                return $query->where(['session_id' => $session_id, 'new_beces.id' => $student_id]);
            })
                ->join('schools as sch', 'sch.id', 'new_beces.prev_sch_id')
                ->join('users as u', 'u.id', 'new_beces.user_id')
                ->orderBy('u.lname', 'asc');
            if ($school_id && $school_id > 0) {
                $reg_query->where('new_beces.prev_sch_id',  $school_id);
            }
            $bece_registrations = $reg_query->get();
            // return $bece_registrations;
            $reg = [];
            // //Loop through the BECE registration to get student details
            foreach ($bece_registrations as $reg_key => $registration) {
                $reg[$reg_key]['id'] =  $registration->id;
                $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
                $reg[$reg_key]['learner_id'] = $registration->learner_id;
                $reg[$reg_key]['fname'] = $registration->fname;
                $reg[$reg_key]['lname'] = $registration->lname;
                $reg[$reg_key]['mname'] = $registration->mname;
                $reg[$reg_key]['gender'] = $registration->gender;
                $reg[$reg_key]['subjects_taken'] = $registration->results_count;
                $reg[$reg_key]['image'] = $registration->image;
                $reg[$reg_key]['learner_id'] = $registration->learner_id;
                $reg[$reg_key]['dob'] = $registration->dob;

                $result = [];

                foreach ($bece_subjects as $sub_key => $bece_subj) {
                    $result[$sub_key] = array(
                        'subject_id' => $bece_subj->id,
                        'subject_code' => $bece_subj->subject_code,
                        'subject_name' => $bece_subj->subject_name,
                        'score' => array(
                            'bece_result_id' =>  '-',
                            'ca_computed' =>  '-',
                            'ca1' => '-',
                            'ca2' =>  '-',
                            'ca3' =>  '-',
                            'exam1' =>  '-',
                            'exam2' =>  '-',
                            'exam_computed' =>  '-',
                            'total_score' =>  '-',
                            'grade' =>  '-'
                        )

                    );

                    $score = [];

                    foreach ($registration->results as $bece_subj_reg) {
                        if (count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id) {
                            $score = array(
                                'bece_result_id' =>  $bece_subj_reg->id,
                                'ca_computed' =>  $bece_subj_reg->ca_computed,
                                'ca1' => $bece_subj_reg->CA1,
                                'ca2' =>  $bece_subj_reg->CA2,
                                'ca3' =>  $bece_subj_reg->CA3,
                                'exam1' =>  $bece_subj_reg->Exam1,
                                'exam2' =>  $bece_subj_reg->Exam2,
                                'exam_computed' =>  $bece_subj_reg->exam_computed,
                                'total_score' =>  $bece_subj_reg->total_score,
                                'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
                                'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
                            );
                            $result[$sub_key]['score'] = $score;

                            break;
                        }
                    }
                }
                $reg[$reg_key]['results'] = $result;
            }

            $data = array(
                'registrations' => $reg,
                'subjects' => $bece_subjects,
                'school' => $school_info,
                'session' => $session,
                'admission' =>  Admission::with('admission_payments')->where('id', $admission_id)->first()
            );
            return response()->json($data);
        } else {
            dd('No record found');
        }
    }
    //Checking if student has paid becfore allowing print action
    public function check_payment_status($applicant_no)
    {
        // get the admission payment and check it he has paid for platform fee
        $payment_status =  NewBece::where('applicant_number', $applicant_no)->first();
        if (empty($payment_status)) {
            return response()->json(['message' => "Invalid Id Provided"], 500);
        }

        $admission_payment = AdmissionPayment::where('admission_id', $payment_status->admission_id)
            ->join('payment_schedules', 'payment_schedules.id', 'admission_payments.payment_schedule_id')
            ->join('payment_names', 'payment_names.id', 'payment_schedules.payment_name_id')
            ->where('payment_names.code', 'tech_fee')
            ->first();

        if (empty($admission_payment)) {
            return response()->json(['message' => "Admssion Payment Tech Fee not set"], 500);
        }

        $transaction = NewTransaction::where([
            'status' => 'approved',
            'payment_schedule_id' => $admission_payment->payment_schedule_id,
            'paid_for' => $payment_status->user_id
        ])->first();

        if (empty($transaction)) {
            return response()->json(['data' => 'pending']);
        }
        return response()->json(['data' => 'approved']);
    }
    //Toggle transaction button function
    public function display_transaction_btn($applicant_no)
    {
        $applicant =  NewBece::where('applicant_number', $applicant_no)->first();
        if (empty($applicant)) {
            return response()->json(['message' => "Invalid Applicant Number supplied"], 500);
        }
        $payment_status =  NewTransaction::where('paid_for', $applicant->user_id)->count();
        if ($payment_status > 0) {
            return response()->json(['data' => 'pending']);
        }
        return response()->json(['data' => null]);
    }
    //Inserting transaction record into transaction Table
    public function create_transaction(Request $request)
    {
        $bece_id = NewBece::where('applicant_number', $request->bece_id)->first();
        if (empty($bece_id)) {
            return response()->json(['message' => "Invalid Applicant Number supplied"], 500);
        }

        $admission_payment = AdmissionPayment::where('admission_id', $bece_id->admission_id)
            ->join('payment_schedules', 'payment_schedules.id', 'admission_payments.payment_schedule_id')
            ->join('payment_names', 'payment_names.id', 'payment_schedules.payment_name_id')
            ->where('payment_names.code', 'tech_fee')
            ->first();

        if (empty($admission_payment)) {
            return response()->json(['message' => "Admssion Payment Tech Fee not set"], 500);
        }

        $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);
        $amount = $admission_payment->amount;
        $userInfo = Auth::user();

        #create a record in the transaction table
        $transaction_reference_id = Str::random(12) . time();
        $batch_id = Str::random(12) . time();

        $transaction = NewTransaction::create(
            [
                'transaction_reference_id' => $transaction_reference_id,
                'user_id' => $userInfo->id,
                'paid_for' => $bece_id->user_id,
                'expected_amount' => $amount,
                'transaction_date' => Carbon::now(),
                'batch_id' => $batch_id,
                'payment_schedule_id' => $admission_payment->payment_schedule_id
            ]
        );

        $data['request_id'] =  $batch_id;
        $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
        $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
        $data['customer_id'] = $bece_id->applicant_number;
        $data['amount'] = $amount;
        $data['customer_fname'] = preg_replace('/[^A-Za-z]+/u', '', $userInfo->fname);
        $data['customer_lname'] = preg_replace('/[^A-Za-z]+/u', '', $userInfo->lname);
        $data['customer_mname'] = preg_replace('/[^A-Za-z]+/u', '', $userInfo->mname);
        $data['pay_type'] = 'bece_dossier_fee' . preg_replace('/[^A-Za-z]+/u', '', $userInfo->lname) . "|" . preg_replace('/[^A-Za-z]+/', '', $userInfo->fname) . "|" . $amount;
        $data['public_key'] = config('skoolPay.keys.public');
        $data['private_key'] = config('skoolPay.keys.private');
        $data['merchant_id'] = config('skoolPay.keys.merchant_id');
        $data['transaction_items'][] = [
            "item_description" => $transaction['payment_schedule']['payment_name']['name'] . " for " . $transaction['payment_schedule']['session']['session_name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'],
            "item_amount" => $amount,
            "item_revenue_code" => $transaction['payment_schedule']['payment_name']['revenue_code']
        ];

        return  $data;
    }
    public function callback_autocredit(Request $request)
    {
        $record = NewTransaction::where('transaction_reference_id', $request->request_id)->first();
        $payment = $this->verifyAutocreditPayment($record);
        $status = $payment['status'] ?? false;
        if (isset($payment["data"]) && $payment["data"]["amount"] < $record->amount) {
            dd("You are trying to process a wrong payment. Watch your back!!!");
        }
        if ($status && $payment['data']['amount'] >= $record->expected_amount) {
            $record->status = 'approved';
            $record->amount_paid = $payment["data"]['amount'] ?? 500;
        } else {
            $record->status = "DECLINED";
            $record->amount_paid = 0.0;
        }
        $record->raw_response = $payment;
        $record->save();
        return $record;
    }
    private function verifyAutocreditPayment($data)
    {
        $private_key = config('autocredit.keys.private');
        $transref = $data['transaction_reference_id'];
        $url = config('autocredit.url.creditpay') . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref";
        $response = Http::get($url);
        return $response->json();
    }
    public function fetch_transaction_history(Request $request)
    {

        $applicant_id = NewBece::where('applicant_number', $request->beceId)->first();
        if (empty($applicant_id)) {
            return response()->json(['message' => "Invalid Applicant Number supplied"], 500);
        };
        $history = NewTransaction::where('paid_for', $applicant_id->user_id);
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

		$history =$history->orderBy('created_at', 'desc')
            ->get()->toArray();
        return response()->json(['data' => $history]);
    }


    //Bece Bulk Printing
    // public function dossier_fillter( $school_id,$session_id) {
    //     // dd(12);
    //     $session_id = $session_id? $session_id : getActiveSessionTerm()->session->id;
    //     $school_id =  $school_id;
    //     $session_term_id = SessionTerm::where('session_id', $session_id)->first();

    //     $school_info = School::where('id', $school_id)->without(['schoolType'])->first();
    //     // $stamp = $school_info->stamp;
    //     // $last_3_letters_in_stamp = substr($stamp, -4);
    //     // if ($last_3_letters_in_stamp = ".png") {
    //     //     $directory = "school_stamp/";
    //     //     dd(chdir($directory));
    //     //     $images = glob($directory . "*");
    //     //     foreach($images as $image) {
    //     //         $newname = preg_replace('@\..*$@', '.jpg', $image);
    //     //         `convert $image $newname`;
    //     //     }
    //     //     $stamp = str_replace('png', 'jpg', $stamp);

    //     // }


    //     //Get BECE Subjects
    //     $bece_subjects = Subject::select('id','subject_code','subject_name')->where('division_id',4)->get();

    //     //Get session name
    //     $session = Session::where('id', $session_id)->first();
    //     $session = explode('/',$session->session_name)[1];

    //     //Get All registration for the selected class in the school
    //     $reg_query = Bece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission' , function($query) use ($session_id){
    //                         return $query->where('session_id', $session_id);
    //                     })
    //                     ->join('schools as sch', 'sch.id', 'bece.prev_sch_id')
    //                     ->orderBy('bece.lname', 'asc');
    //     if($school_id && $school_id > 0 ){
    //         $reg_query->where('bece.prev_sch_id',  $school_id);
    //     }
    //     $bece_registrations = $reg_query->get();

    //     $reg = [];
    //     //Loop through the BECE registration to get student details
    //     foreach($bece_registrations as $reg_key => $registration){
    //         $reg[$reg_key]['id'] =  $registration->id;
    //         $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
    //         $reg[$reg_key]['learner_id'] = $registration->learner_id;
    //         $reg[$reg_key]['fname'] = $registration->fname;
    //         $reg[$reg_key]['lname'] = $registration->lname;
    //         $reg[$reg_key]['mname'] = $registration->mname;
    //         $reg[$reg_key]['gender'] = $registration->gender;
    //         $reg[$reg_key]['subjects_taken'] = $registration->results_count;
    //         $reg[$reg_key]['image'] = $registration->image;
    //         $reg[$reg_key]['learner_id'] = $registration->learner_id;
    //         $reg[$reg_key]['dob'] = $registration->dob;

    //         $result = [];

    //         foreach($bece_subjects as $sub_key => $bece_subj){
    //             $result[$sub_key] = array(
    //                 'subject_id' => $bece_subj->id,
    //                 'subject_code' => $bece_subj->subject_code,
    //                 'subject_name' => $bece_subj->subject_name,
    //                 'score' => array(
    //                     'bece_result_id' =>  '-',
    //                     'ca_computed' =>  '-',
    //                     'ca1' => '-',
    //                     'ca2' =>  '-',
    //                     'ca3' =>  '-',
    //                     'exam1' =>  '-',
    //                     'exam2' =>  '-',
    //                     'exam_computed' =>  '-',
    //                     'total_score' =>  '-',
    //                     'grade' =>  '-',
    //                     'remark' =>  '-'
    //                 )

    //             );

    //             $score = [];

    //             foreach($registration->results as $bece_subj_reg){
    //                 if(count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id){
    //                     $score = array(
    //                         'bece_result_id' =>  $bece_subj_reg->id,
    //                         'ca_computed' =>  $bece_subj_reg->ca_computed,
    //                         'ca1' => $bece_subj_reg->CA1,
    //                         'ca2' =>  $bece_subj_reg->CA2,
    //                         'ca3' =>  $bece_subj_reg->CA3,
    //                         'exam1' =>  $bece_subj_reg->Exam1,
    //                         'exam2' =>  $bece_subj_reg->Exam2,
    //                         'exam_computed' =>  $bece_subj_reg->exam_computed,
    //                         'total_score' =>  $bece_subj_reg->total_score,
    //                         'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
    //                         'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
    //                     );
    //                     $result[$sub_key]['score'] = $score;

    //                     break;
    //                 }
    //             }
    //         }
    //         $reg[$reg_key]['results'] = $result;
    //     }

    //     $data = array('registrations' => $reg,
    //                     'subjects' => $bece_subjects,
    //                     'school' => $school_info,
    //                     'session' => $session);
    //     $pdf = PDF::chunkLoadView('<html-separator/>','bece.dossier', ['data' =>$data]);
    //     return $pdf->stream('document.pdf');
    //     return response()->json($data);
    // }
    // public function certificate_fillter( $school_id,$session_id) {
    //     // dd(12);
    //     $session_id = $session_id? $session_id : getActiveSessionTerm()->session->id;
    //     $school_id =  $school_id;
    //     $session_term_id = SessionTerm::where('session_id', $session_id)->first();

    //     $school_info = School::where('id', $school_id)->without(['schoolType'])->first();

    //     //Get BECE Subjects
    //     $bece_subjects = Subject::select('id','subject_code','subject_name')->where('division_id',4)->get();

    //     //Get session name
    //     $session = Session::where('id', $session_id)->first();
    //     $session = explode('/',$session->session_name)[1];
    //     // dd($session);
    //     //Get All registration for the selected class in the school
    //     $reg_query = Bece::without(['lgas', 'prev_school'])->with(['admission', 'results'])->withCount('results')->whereHas('admission' , function($query) use ($session_id){
    //                         return $query->where('session_id', $session_id);
    //                     })
    //                     ->join('schools as sch', 'sch.id', 'bece.prev_sch_id')
    //                     ->orderBy('bece.lname', 'asc');
    //     if($school_id && $school_id > 0 ){
    //         $reg_query->where('bece.prev_sch_id',  $school_id);
    //     }
    //     $bece_registrations = $reg_query->get();

    //     $reg = [];
    //     //Loop through the BECE registration to get student details
    //     foreach($bece_registrations as $reg_key => $registration){
    //         $reg[$reg_key]['id'] =  $registration->id;
    //         $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
    //         $reg[$reg_key]['learner_id'] = $registration->learner_id;
    //         $reg[$reg_key]['fname'] = $registration->fname;
    //         $reg[$reg_key]['lname'] = $registration->lname;
    //         $reg[$reg_key]['mname'] = $registration->mname;
    //         $reg[$reg_key]['gender'] = $registration->gender;
    //         $reg[$reg_key]['subjects_taken'] = $registration->results_count;
    //         $reg[$reg_key]['image'] = $registration->image;
    //         $reg[$reg_key]['learner_id'] = $registration->learner_id;
    //         $reg[$reg_key]['dob'] = $registration->dob;

    //         $result = [];

    //         foreach($bece_subjects as $sub_key => $bece_subj){
    //             $result[$sub_key] = array(
    //                 'subject_id' => $bece_subj->id,
    //                 'subject_code' => $bece_subj->subject_code,
    //                 'subject_name' => $bece_subj->subject_name,
    //                 'score' => array(
    //                     'bece_result_id' =>  '-',
    //                     'ca_computed' =>  '-',
    //                     'ca1' => '-',
    //                     'ca2' =>  '-',
    //                     'ca3' =>  '-',
    //                     'exam1' =>  '-',
    //                     'exam2' =>  '-',
    //                     'exam_computed' =>  '-',
    //                     'total_score' =>  '-',
    //                     'grade' =>  '-',
    //                     'remark' =>  '-'
    //                 )

    //             );

    //             $score = [];

    //             foreach($registration->results as $bece_subj_reg){
    //                 if(count($registration->results) > 0 && $bece_subj->id == $bece_subj_reg->subject_id){
    //                     $score = array(
    //                         'bece_result_id' =>  $bece_subj_reg->id,
    //                         'ca_computed' =>  $bece_subj_reg->ca_computed,
    //                         'ca1' => $bece_subj_reg->CA1,
    //                         'ca2' =>  $bece_subj_reg->CA2,
    //                         'ca3' =>  $bece_subj_reg->CA3,
    //                         'exam1' =>  $bece_subj_reg->Exam1,
    //                         'exam2' =>  $bece_subj_reg->Exam2,
    //                         'exam_computed' =>  $bece_subj_reg->exam_computed,
    //                         'total_score' =>  $bece_subj_reg->total_score,
    //                         'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-',
    //                         'remark' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'remark') : '-'
    //                     );
    //                     $result[$sub_key]['score'] = $score;

    //                     break;
    //                 }
    //             }
    //         }
    //         $reg[$reg_key]['results'] = $result;
    //     }

    //     $data = array('registrations' => $reg,
    //                     'subjects' => $bece_subjects,
    //                     'school' => $school_info,
    //                     'session' => $session);
    //     $pdf = PDF::chunkLoadView('<html-separator/>','bece.certificate', ['data' =>$data]);
    //     return $pdf->stream('document.pdf');
    //     return response()->json($data);
    // }
}
