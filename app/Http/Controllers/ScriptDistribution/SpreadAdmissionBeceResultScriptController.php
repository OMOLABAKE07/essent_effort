<?php

namespace App\Http\Controllers\ScriptDistribution;

use App\Http\Controllers\Controller;
use App\Models\AdmissionBeceResult;
use App\Models\Bece;
use App\Models\BeceExamResult;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\User;
use Mockery\Undefined;
use Illuminate\Support\Facades\DB;

class SpreadAdmissionBeceResultScriptController extends Controller
{
    public function spread_admission_bece_results()
    {
        // -----------------------------
        //   ***create new record to bece_exam_result_table
        //-------------------------------
        
        
        $subjects = [1,2,3,4,5,6,7,8,9,10,11,12,13,99];
        //  for the whole school
        // $admission_bece_results = DB::table('bece as bc')
        //                                 ->join('schools as sch', 'sch.id', 'bc.prev_sch_id')
        //                                 ->select('bc.*')
        //                                 ->whereIn('sch.school_code', ['C24088'])->get();
        
        //  for single student
        $admission_bece_results = DB::table('bece as bc')
                                        // ->join('schools as sch', 'sch.id', 'bc.prev_sch_id')
                                        ->select('bc.*')
                                        ->where('bc.applicant_number', 'BECE_2022_1_0100037')->get();
        foreach($admission_bece_results as $applicants) {
            for($i=0; $i < 14; $i++) {
                BeceExamResult::create([
                    'bece_id' => $applicants->id,
                    'admission_id'=> 1, 
                    'subject_id' => $subjects[$i] 
                ]);
            }
        }
        
        return 'completed';
        
        // -----------------------------
        //   *** Move students from admission_bece_table to bece_exam_result_table
        //-------------------------------
        
        
        // $admission_bece_results = AdmissionBeceResult::select('*')->get();
        // $admission_bece_results = AdmissionBeceResult::select('*')
        //         ->join('bece as bc', 'bc.id', 'admission_bece_results.bece_id')
        //         ->join('schools as sch', 'sch.id', 'bc.prev_sch_id')
        //         ->whereIn('sch.school_code', ['C24088'])
        //         ->chunk(1000,function($data){
        //     foreach ($data as $key => $value) {
        //         $subjects= json_decode($value["ca"], true);
        //         $to_save = [];
        //         foreach ($subjects as $key => $value1) {                    
        //             $to_save[] = ['bece_id' => $value["bece_id"], 
        //                             'admission_id'=> $value["admission_id"], 
        //                             'subject_id' => $value1["subject_id"], 
        //                             'CA1'=>(int)$value1["result"]["CA1"],
        //                             'CA2' => (int)$value1["result"]["CA2"],
        //                             'CA3' => (int)$value1["result"]["CA3"],
        //                             'ca_computed' => (int)$value1["result"]["CA1"] +  (int)$value1["result"]["CA2"] + (int)$value1["result"]["CA3"],
        //                             'Exam1' => (int) isset($value1["result"]["Exam1"]) ? $value1["result"]["Exam1"] : 0,
        //                             'Exam2' => (int) isset($value1["result"]["Exam2"]) ? $value1["result"]["Exam2"] : 0
        //                             ];
        //         }
                
        //         try{
        //             DB::table('bece_exam_results')->insert($to_save);
        //         }catch(\Exception $e){
                    
        //         }
                
        //     }
        // });
        // return response()->json(['status' => true, 'message'=>'Transfer completed. Thank you for banking with us!!!']);
    }
    public function sum_obj_and_theory()
    {
        $admission_bece_results = BeceExamResult::select('*')->chunk(1000,function($data){
            foreach ($data as $key => $value) {
                $exam_computed = (($value["Exam2"]+$value["Exam1"])/100)*70;
                $save = BeceExamResult::where(['bece_id'=> $value['bece_id'], 'subject_id'=>$value['subject_id']])
                ->update(['exam_computed' => $exam_computed]);
            }
        });
        return response()->json(['status' => true, 'message'=>'Exam score computed successfully. O po Seh!!!']);
        // $this->get_total_score();
    }
    public function get_total_score()
    {
        $admission_bece_results = BeceExamResult::select('*')->chunk(1000,function($data){
            foreach ($data as $key => $value) {
                $total_score = $value["exam_computed"]+$value["ca_computed"];
                $to_save = BeceExamResult::where(['bece_id'=> $value['bece_id'], 'subject_id'=>$value['subject_id']])
                ->update(['total_score'=>$total_score]);
            }
        });
        return response()->json(['status' => true, 'message'=>'Total Score computed successfully. Hasta la vista baby!!!']);
    }
    public function reconcile_learner(Request $request)
    {
        $lname = $request->details['lname'];
        $fname = $request->details['fname'];
        $mname = $request->details['mname'];
        $sex = $request->details['gender'];

        $getuser = User::where(function ($q) use ($lname, $fname, $mname, $sex) {
            $q->where('fname',  $fname )
                ->where('lname', $lname)
                ->where('mname', $mname)
                ->where('sex', strtolower($sex) );
        })->first();
        
        // if($getuser){
        //     return response()->json(['message'=>$getuser],200);
        // }

        if (blank($getuser))
        return response()->json(['message'=>'User not found!!!'],205);

        if ($getuser->userid == null) 
        return response()->json(['message'=>'User does not have learner_id!!!'],206);

        $update_bece = Bece::where([
            'fname' => $getuser->fname,
            'lname' => $getuser->lname,
            'mname' => $getuser->mname,
            'gender' => $getuser->sex,
        ])->update([
            'learner_id' => $getuser->userid
        ]);
        if ($update_bece > 0) {
            return response()->json(['message'=>'Learner Id Updated successfully!!!'],200);
        }
    }
}