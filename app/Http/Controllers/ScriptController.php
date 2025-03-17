<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Bece;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ClassSchool;
use App\Models\NewBece;
use App\Models\NewBeceExamResult;
use App\Models\Registration;
use App\Models\CourseRegistration;
use App\Models\Attendance\Attendance;
use App\Models\DataUpdaterequest;
use App\Models\Subject;
use App\Models\User;
use App\Models\School;
use App\Models\SchoolClassQuota;
use App\Models\ScreeningTestApplicantPlacement;
use App\Models\ScreeningTestApplicant;
use App\Models\StaffTransfer;
use App\Models\TeacherSchool;
use App\Models\TransferPlacement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Mpdf\Tag\Tr;
use Spatie\Permission\Models\Role;

class ScriptController extends Controller
{
    public function updateDataUpdateEmptyName(Request $request)
    {
        try {



            DataUpdaterequest::where('is_updated', 'no')
                ->where(function ($query) {
                    $query->where('fname', '')
                        ->orWhereNull('fname');
                })
                ->orWhere(function ($query) {
                    $query->where('lname', '')
                        ->orWhereNull('lname');
                })
                ->orWhere(function ($query) {
                    $query->where('mname', '')
                        ->orWhereNull('mname');
                })
                ->chunk(100, function ($script_qry) {
                    foreach ($script_qry as $value) {
                        $value->update([
                            'fname' => $value->initial_data['userRecords']['fname'],
                            'lname' => $value->initial_data['userRecords']['lname'],
                            'mname' => $value->initial_data['userRecords']['mname'],
                            'is_updated' => 'yes'
                        ]);
                        $user_to_update = User::where('userid', $value->userid)->first();
                        if ((is_null($user_to_update->mname) || empty($user_to_update->mname)) ||
                            (is_null($user_to_update->fname) || empty($user_to_update->fname)) ||
                            (is_null($user_to_update->fname) || empty($user_to_update->lname))
                        ) {
                            $user_to_update->update([
                                'fname' => $value->fname,
                                'lname' => $value->lname,
                                'mname' => $value->mname
                            ]);
                        }
                    }
                });

            return 'is_updated';
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }


    public function updateTeacherMigrationSchool()
    {
        try {
            $session_term_id = getActiveSessionTerm()->id;

            $session_term_session_id = getActiveSessionTerm()->session_id;

            TeacherSchool::without('user')->where(['session_term_id' => $session_term_id, 'is_updated' => 'no'])
                ->chunk(200, function (Collection $teacher_school) use ($session_term_session_id, $session_term_id) {
                    foreach ($teacher_school as $key => $value) {
                        $staff_transfer = StaffTransfer::where(['user_id' => $value->user_id, 'session_id' => $session_term_session_id])->first();
                        if ($staff_transfer) {
                            TeacherSchool::where(['session_term_id' => $session_term_id, 'user_id' => $value->user_id])->update([
                                'school_id' => $staff_transfer->new_school,
                                'is_updated' => 'yes'
                            ]);
                        }
                    }
                });
            dd("Update successful");
        } catch (\Exception $th) {
            return  $th->getMessage();
        }
    }
    public function update_applicant(Request $request)
    {

        $applicant = Applicant::where('id', $request->id)
            ->where('form_submit_status', 'completed')
            // ->where('space_deduction_done', 1)
            // ->whereNull('prev_sch_id')
            ->first();


        if (is_null($applicant)) {
            return response()->json(['message' => 'Applicant Not Exist'], 500);
        }
        $update_transfer_placement = TransferPlacement::where('applicant_id', $applicant->id)
            ->update(['new_learner_id' => null]);


        $user = User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'mname' => $request->mname,
            'password' => bcrypt(12345678),
            'user_type_id' => 4
        ]);



        if (!$user) {
            return response()->json(['message' => 'Failed to create User'], 200);
        }

        $applicant->fname = $user->fname;
        $applicant->lname = $user->lname;
        $applicant->mname = $user->mname;
        $applicant->user_id = $user->id;
        $applicant->learner_id = null;

        $applicant->save();

        if ($applicant) {
            return response()->json(['message' => 'updated successfully'], 200);
        }
    }
    public function changeClassScript(Request $request)
    {
        // this query gets all school that has students in KG1
        $schools = DB::select("
            SELECT  DISTINCT(s.id), s.school_code FROM registrations r JOIN schools s  ON r.school_id = s.id  
            WHERE  class_school_id  IN (SELECT id FROM `class_schools` WHERE class_description_id IN 
            (SELECT id FROM `class_descriptions` WHERE class_programme_id = 2))
            ");
        // return count($schools);

        $data = [];
        foreach ($schools as $key => $value) {
            $class_school = DB::select("
                    SELECT * FROM `class_schools` WHERE class_description_id IN 
                    (SELECT id FROM `class_descriptions` 
                    WHERE class_programme_id IN (1, 2)) and school_id = $value->id
                    ");
            if (count($class_school) == 2) {
                $data[] = ["school" => $class_school, "count" => count($class_school)];
            }

            // meaning if this school only has kg2 A and does not have KG1
            // if(count($class_school) == 1 and $class_school[0]->class_description_id == 2){

            //     $kg1Sch = null;
            //     $kg2Sch = null;

            //     // we are going to create kg 1 with class Arm of A for the school
            //     $class_desc = ClassSchool::create([
            //         'school_id' => $value->id,
            //         'class_description_id' => 1,
            //         "status"=> "active"
            //     ]);

            //     $kg1Sch = $class_desc;
            //     $kg2Sch = $class_school[0];

            //      DB::select("
            //         UPDATE IGNORE `registrations`  SET class_school_id = $kg1Sch->id where school_id = $value->id and class_school_id = $kg2Sch->id
            //     ");
            //      DB::select("
            //          UPDATE IGNORE `subject_teachers` SET  class_school_id = $kg1Sch->id where class_school_id = $kg2Sch->id
            //     ");
            //     DB::select("
            //          UPDATE IGNORE `class_teachers` SET  class_school_id = $kg1Sch->id where class_school_id = $kg2Sch->id
            //     ");
            //     DB::select("
            //          UPDATE IGNORE `results_publishes` SET  class_programme_id = 1 where class_programme_id = 2 and school_id = $value->id
            //     ");

            //     DB::select("
            //          DELETE FROM `class_schools` where id = $kg2Sch->id and school_id = $value->id
            //     ");
            //     // return [$kg1Sch, $kg2Sch];

            // }
            if (count($class_school) == 3) {

                $kg2ASch = null;
                $kg2BSch = null;
                $kg2CSch = null;

                foreach ($class_school as $csch) {
                    if ($csch->class_description_id == 2)
                        $kg2ASch = $csch;
                    if ($csch->class_description_id == 24)
                        $kg2BSch = $csch;
                    if ($csch->class_description_id == 46)
                        $kg2CSch = $csch;
                }
                return [$kg2ASch, $kg2BSch, $kg2CSch];
                if ($kg2ASch && $kg2BSch && $kg2CSch) {

                    // we are going to create kg 1A with class Arm of A for the school
                    $kg1A = ClassSchool::create([
                        'school_id' => $value->id,
                        'class_description_id' => 1,
                        "status" => "active"
                    ]);

                    $kg1B = ClassSchool::create([
                        'school_id' => $value->id,
                        'class_description_id' => 23,
                        "status" => "active"
                    ]);
                    $kg1C = ClassSchool::create([
                        'school_id' => $value->id,
                        'class_description_id' => 45,
                        "status" => "active"
                    ]);

                    //  
                    DB::select("
                                UPDATE IGNORE `registrations`  SET class_school_id = $kg1A->id where school_id = $value->id and class_school_id = $kg2ASch->id
                            ");
                    DB::select("
                                UPDATE IGNORE `registrations`  SET class_school_id = $kg1B->id where school_id = $value->id and class_school_id = $kg2BSch->id
                            ");
                    DB::select("
                                UPDATE IGNORE `registrations`  SET class_school_id = $kg1C->id where school_id = $value->id and class_school_id = $kg2CSch->id
                            ");
                    // 

                    // 
                    DB::select("
                                 UPDATE IGNORE `subject_teachers` SET  class_school_id = $kg1A->id where class_school_id = $kg2ASch->id
                            ");
                    DB::select("
                                 UPDATE IGNORE `subject_teachers` SET  class_school_id = $kg1B->id where class_school_id = $kg2BSch->id
                            ");
                    DB::select("
                                 UPDATE IGNORE `subject_teachers` SET  class_school_id = $kg1C->id where class_school_id = $kg2CSch->id
                            ");
                    // 

                    DB::select("
                                 UPDATE IGNORE `class_teachers` SET  class_school_id = $kg1A->id where class_school_id = $kg2ASch->id
                            ");
                    DB::select("
                                 UPDATE IGNORE `class_teachers` SET  class_school_id = $kg1B->id where class_school_id = $kg2BSch->id
                            ");
                    DB::select("
                                 UPDATE IGNORE `class_teachers` SET  class_school_id = $kg1C->id where class_school_id = $kg2CSch->id
                            ");

                    // 
                    DB::select("
                                 UPDATE IGNORE `results_publishes` SET  class_programme_id = 1 where class_programme_id = 2 and school_id = $value->id
                            ");
                    DB::select("
                                 UPDATE IGNORE `results_publishes` SET  class_programme_id = 23 where class_programme_id = 24 and school_id = $value->id
                            ");
                    DB::select("
                                 UPDATE IGNORE `results_publishes` SET  class_programme_id = 45 where class_programme_id = 46 and school_id = $value->id
                            ");
                    // 
                    DB::select("
                                 DELETE FROM `subject_teachers` where class_school_id = $kg2ASch->id
                            ");
                    DB::select("
                                 DELETE FROM `subject_teachers` where class_school_id = $kg2BSch->id
                            ");
                    DB::select("
                                 DELETE FROM `subject_teachers` where class_school_id = $kg2CSch->id
                            ");
                    // 

                    DB::select("
                                 DELETE FROM `class_teachers` where class_school_id = $kg2ASch->id
                            ");
                    DB::select("
                                 DELETE FROM `class_teachers` where class_school_id = $kg2BSch->id
                            ");
                    DB::select("
                                 DELETE FROM `class_teachers` where class_school_id = $kg2CSch->id
                            ");
                    // 


                    DB::select("
                                 DELETE FROM `class_schools` where id = $kg2ASch->id and school_id = $value->id
                            ");
                    DB::select("
                                 DELETE FROM `class_schools` where id = $kg2BSch->id and school_id = $value->id
                            ");
                    DB::select("
                                 DELETE FROM `class_schools` where id = $kg2CSch->id and school_id = $value->id
                            ");

                    //   return [$kg2ASch, $kg2BSch];
                }
            }
        }

        return $data;
    }


    public function mapOldBeceToNow()
    {
        $bece = Bece::select('*', 'u.id as user_id', 'bece.id as id')->join('users as u', 'u.userid', 'bece.learner_id')->where('learner_id', 'LIKE', '%______________%')->where('migrated', 'no')->take(10000)->get();
        // return count($bece);
        foreach ($bece as $key => $bec) {
            $bece = new NewBece;
            $bece->id = $bec->id;
            $bece->user_id = $bec->user_id;
            $bece->admission_id = $bec->admission_id;
            $bece->prev_sch_id = $bec->prev_sch_id;
            $bece->applicant_number = $bec->applicant_number;
            $bece->form_submit_status = $bec->form_submit_status;
            $bece->is_paid = $bec->is_paid;
            $bece->is_completed = $bec->is_completed;
            $bece->is_recommended = "recommended";
            $bece->class_school_id = $bec->class_school_id;
            $bece->save();

            DB::statement("INSERT IGNORE INTO new_bece_exam_results 
                        (`bece_id`, `admission_id`, `ca_computed`, `subject_id`, `CA1`, `CA2`, `CA3`, `Exam1`, `Exam2`, `created_at`, `updated_at`, `exam_computed`, `total_score`) 
                        SELECT  
                        '$bece->id', `admission_id`, `ca_computed`, `subject_id`, `CA1`, `CA2`, `CA3`, `Exam1`, `Exam2`, `created_at`, `updated_at`, `exam_computed`, `total_score` 
                        FROM bece_exam_results WHERE  bece_id ='$bec->id' ");

            Bece::where('id', $bec->id)->update([
                'migrated' => "yes"
            ]);


            // return $bece;
        }
        // return 45678;
        // $bece = Bece::where('learner_id', '!=', "")->chunk(500, function ($beceRecords) {
        //     foreach ($beceRecords as $key => $bec) {
        //         $user = User::where('userid', $bec->learner_id)->first();

        //         $bece = new NewBece;
        //         $bece->id = $bec->id;
        //         $bece->user_id = $user->id;
        //         $bece->admission_id = $bec->admission_id;
        //         $bece->prev_sch_id = $bec->prev_sch_id;
        //         $bece->applicant_number = $bec->applicant_number;
        //         $bece->form_submit_status = $bec->form_submit_status;
        //         $bece->is_paid = $bec->is_paid;
        //         $bece->is_completed = $bec->is_completed;
        //         $bece->is_recommended = "recommended";
        //         $bece->class_school_id = $bec->class_school_id;
        //         $bece->save();

        //         DB::statement("INSERT INTO new_bece_exam_results 
        //                     (`bece_id`, `admission_id`, `ca_computed`, `subject_id`, `CA1`, `CA2`, `CA3`, `Exam1`, `Exam2`, `created_at`, `updated_at`, `exam_computed`, `total_score`) 
        //                     SELECT  
        //                     '{$bece->id}', `admission_id`, `ca_computed`, `subject_id`, `CA1`, `CA2`, `CA3`, `Exam1`, `Exam2`, `created_at`, `updated_at`, `exam_computed`, `total_score` 
        //                     FROM bece_exam_results WHERE  bece_id ='$bec->id' ");
        //     }
        // });
        return "Cool";
    }


    public function uploadCsv(Request $request)
    {

        // Update passwords for students
        // User::where('user_type_id', 4) // Assuming 'user_type_id' is the column name
        //     ->update(['password' => bcrypt('12345678')]);

        // // Output a message
        // return  "Passwords updated successfully for students.";
        $data = DB::select("
        SELECT * FROM  students s
        JOIN screening_test_applicants sa ON sa.user_id = s.user_id
        WHERE sa.sch_choice_one = 1889
        AND sa.admission_id = 11
        AND sa.form_submit_status = 'submitted'
        AND sa.form_approve_status = 'approved'
        AND sa.prev_sch_id = 1889
        AND sa.ce_score < 57
        AND sa.user_id IN (SELECT user_id FROM students as st WHERE school_id = 1889)");

        foreach ($data as $d) {

            Student::where('user_id', $d->user_id)
                ->delete();
        }
        return view('upload_quota');
    }

    public function uploadCsvFile(Request $request)
    {


        // $validator = Validator::make($request->all(), [
        //     'csv_file' => 'required|mimes:csv,txt|max:2048'
        // ]);

        // if ($validator->fails()) {
        //     return redirect()->route('upload.csv')->withErrors($validator);
        // }

        // $csvFilePath = $request->file('csv_file')->getRealPath();
        //  $csvData = array_map('str_getcsv', file($csvFilePath));
        // foreach($csvData as $data){
        //     $school_id = $this->getSchoolId($data[1]);
        //     try{
        //     if($school_id){
        //         $pry_1 = $data[2];
        //         $pry_2 = $data[3];
        //         $pry_3 = $data[4];
        //         $pry_4 = $data[5];
        //         $pry_5 = $data[6];
        //         $pry_6 = $data[7];

        //         if($request->division == 'pry'){
        //             $class_1 = 5;
        //             $class_2 = 6;
        //             $class_3 = 7;
        //             $class_4 = 8;
        //             $class_5 = 9;
        //             $class_6 = 10;
        //         }else{
        //             $class_1 = 11;
        //             $class_2 = 12;
        //             $class_3 = 13;
        //             $class_4 = 14;
        //             $class_5 = 15;
        //             $class_6 = 16;
        //         }

        //      $data = [
        //             [
        //             'school_id' => $school_id,
        //             'session_id' =>  9,
        //             'class_id' => $class_1,
        //             'quota' => $pry_1,
        //             'space' => $pry_1
        //             ],
        //             [
        //             'school_id' => $school_id,
        //             'session_id' =>  9,
        //             'class_id' => $class_2,
        //             'quota' => $pry_2,
        //             'space' => $pry_2
        //             ],
        //             [
        //             'school_id' => $school_id,
        //             'session_id' =>  9,
        //             'class_id' => $class_3,
        //             'quota' => $pry_3,
        //             'space' => $pry_3
        //             ],
        //             [
        //             'school_id' => $school_id,
        //             'session_id' =>  9,
        //             'class_id' => $class_4,
        //             'quota' => $pry_4,
        //             'space' => $pry_4
        //             ],
        //             [
        //             'school_id' => $school_id,
        //             'session_id' =>  9,
        //             'class_id' => $class_5,
        //             'quota' => $pry_5,
        //             'space' => $pry_5
        //             ],
        //             [
        //             'school_id' => $school_id,
        //             'session_id' =>  9,
        //             'class_id' => $class_6,
        //             'quota' => $pry_6,
        //             'space' => $pry_6
        //             ],

        //         ];
        //   DB::table('school_class_quotas')->insertOrIgnore($data);



        //     }
        //     }catch(\Exception $e){
        //         return $e->getMessage();
        //     }


        // }
        // Process the CSV data as needed
        // For example, you can loop through the rows and perform actions

        return redirect()->route('upload.csv')->with('success', 'CSV file uploaded and processed successfully.');
    }

    function getSchoolId($code)
    {
        $school = School::where('school_code', $code)->first();

        if ($school) {
            return $school->id;
        }
    }

    public function updateStudentBeceRemark(Request $request, $school_code, $admission_id)
    {
        // $school = School::where('school_code', $school_code)->first();
        // if (!$school) {
        //     return response()->json(['message' => 'School Does Not Exist']);
        // }
        $beces = NewBece::where(['schools.state_lga_id' => $school_code, 'admission_id' => $admission_id, 'remarks' => 'pending'])
            ->join('users', 'users.id', 'new_beces.user_id')
            ->join('schools', 'schools.id', 'new_beces.prev_sch_id')
            ->with('results')
            ->without('prev_school')
            ->select('new_beces.*', 'users.sex as gender', 'users.fname', 'users.lname', 'users.mname', 'users.userid as learner_id')
            ->inRandomOrder()->limit(1000)->get();

        if (!$beces) {
            return response()->json(['message' => 'Not Found']);
        }

        //Get BECE Subjects
        $bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
        $reg = [];

        foreach ($beces as $reg_key => $registration) {

            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['applicant_no'] = $registration->applicant_number;
            $reg[$reg_key]['learner_id'] = $registration->learner_id;
            $reg[$reg_key]['fname'] = $registration->fname;
            $reg[$reg_key]['lname'] = $registration->lname;
            $reg[$reg_key]['mname'] = $registration->mname;
            $reg[$reg_key]['gender'] = $registration->gender;
            $reg[$reg_key]['subjects_taken'] = $registration->results_count;

            $result = [];
            foreach ($registration->results as $bece_subj_reg) {

                if (count($registration->results) > 0 && $bece_subj_reg->total_score) {
                    $result['score'][] = array(
                        'subject_code' => getSubjectCode($bece_subjects, $bece_subj_reg->subject_id),
                        'bece_result_id' =>  $bece_subj_reg->id,
                        'ca_computed' =>  $bece_subj_reg->ca_computed,
                        'ca1' => $bece_subj_reg->CA1,
                        'ca2' =>  $bece_subj_reg->CA2,
                        'ca3' =>  $bece_subj_reg->CA3,
                        'exam1' =>  $bece_subj_reg->Exam1,
                        'exam2' =>  $bece_subj_reg->Exam2,
                        'exam_computed' =>  $bece_subj_reg->exam_computed,
                        'total_score' =>  $bece_subj_reg->total_score,
                        'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-'
                    );
                }
            }

            if (count($result)) {
                $remark = getBeceRemarks($result);
                NewBece::where('applicant_number', $registration->applicant_number)->update([
                    'remarks' => $remark
                ]);
            }
        }

        return 'done';
    }


    public function reverseStudentToInitialClass(Request $request, $school_code)
    {
        $school = School::where('school_code', $school_code)->first();
        if (!$school) {
            return response()->json(['message' => 'School Does Not Exist']);
        }

        $registration = Registration::where([
            'school_id' => $school->id,
            'session_term_id' => 24,
            'promotion_recommendation' => 'not promoted'
        ])->get();

        foreach ($registration as $key => $value) {
            // check if the person have registration for the new term
            $newReg = Registration::where([
                'user_id' => $value->user_id,
                'school_id' => $school->id,
                'session_term_id' => 25
            ])->first();

            if (!empty($newReg)) {
                $newReg->class_school_id = $value->class_school_id;
                $newReg->save();
            }
        }

        return "done";
    }


    public function updateNormalPlacementAdmission($lin)
    {
        $user = User::where('userid', $lin)->first();
        if (empty($user)) {
            return response()->json(['message' => "Student does not exist"], 500);
        }

        $std = ScreeningTestApplicantPlacement::where('user_id', $user->id)->first();

        if (empty($std)) {
            return response()->json(['message' => "Student does not have applicants record"], 500);
        }

        $std->admission_id = 12;

        $std->save();

        return  response()->json(['status' => "Operation Successful"], 200);
    }

    public function updateSchoolPlacedAndAdmittedSchoolId($school_code, $lin)
    {
        $school = School::where('school_code', $school_code)->first();
        if (!$school) {
            return response()->json(['message' => 'School Does Not Exist']);
        }
        $user = User::where('userid', $lin)->where('user_type_id', 4)->first();
        if (!$user) {
            return response()->json(['message' => 'Student Does Not Exist']);
        }
        $screeningTest = ScreeningTestApplicant::leftJoin('screening_test_applicant_placements', function ($query) {
            $query->on('screening_test_applicants.user_id', 'screening_test_applicant_placements.user_id')
                ->on('screening_test_applicants.admission_id', 'screening_test_applicant_placements.admission_id');
        })->where([
            'screening_test_applicants.admission_id' => 20,
            'screening_test_applicants.user_id' => $user->id
        ])->select('screening_test_applicants.*', 'screening_test_applicant_placements.id as stap_id', 'screening_test_applicant_placements.class_school_id')->first();
        if (empty($screeningTest)) {
            return response()->json(['message' => 'Student Does Not take Screening test']);
        }

        if (is_null($screeningTest->stap_id)) {
            ScreeningTestApplicantPlacement::updateOrCreate([
                'user_id' => $user->id,
                'admission_id' => 20,
                'prev_school_id' => $screeningTest->prev_sch_id,
                'school_placed' => $school->id,
            ]);
        }


        if (!is_null($screeningTest->class_school_id)) {

            $reg = Registration::where(['session_term_id' => getActiveSessionTerm()->id, "user_id" =>  $user->id])->first();
            if (!empty($reg)) {
                try {
                    CourseRegistration::where('registration_id', $reg->id)->delete();
                    Attendance::where('registration_id', $reg->id)->delete();
                    $reg->delete();
                } catch (\Exception $e) {
                    return $e->getMessage();
                }
            }


            // return response()->json(['message' => 'Student Already Placed to a school Contact your school manager 🤣']);
        }



        $screeningTest = ScreeningTestApplicant::join('screening_test_applicant_placements', function ($query) {
            $query->on('screening_test_applicants.user_id', 'screening_test_applicant_placements.user_id')
                ->on('screening_test_applicants.admission_id', 'screening_test_applicant_placements.admission_id');
        })->where([
            'screening_test_applicants.admission_id' => 20,
            'screening_test_applicants.user_id' => $user->id
        ])->update([
            'screening_test_applicant_placements.school_placed' => $school->id,
            'screening_test_applicant_placements.class_school_id' => null,
            'screening_test_applicants.admitted_school_id' => $school->id
        ]);

        return "done";
    }

    public function viewScrooltest()
    {
        return Inertia::render('TestScroll/Index');
    }

    public function getDataFromBack()
    {
        return NewBece::where(['admission_id' => 1, 'prev_sch_id' => 632])->paginate(50);
    }
    public function moveTeachUsersToUsersTable()
    {

        $error_data = [];
        $teachUsers = DB::table('employed_subeb_teach')->whereNull('converted_dob')->inRandomOrder()->get();
        foreach ($teachUsers as $teachUser) {
            // Update the 'users' table based on 'teach_previous_data'
            $user = User::where('userid', $teachUser->userid)->first();

            if (empty($user)) {
                if (!User::where('phone', $teachUser->userid)->first()) {
                    $user = User::create([
                        'fname' => $teachUser->fname,
                        'userid' => $teachUser->userid,
                        'lname' => $teachUser->lname,
                        'mname' => $teachUser->mname,
                        'phone' => '0' . $teachUser->phone,
                        'lga_id' => $teachUser->state_lga_id ?? null,
                        'password' => Hash::make(12345678),
                        'user_type_id' => 7,
                        'email_verified_at' => Carbon::now()
                    ]);
                }
            }
            $roles = Role::where('name', 'ogun_teach')->first();
            $record = DB::select("SELECT * FROM `model_has_roles` where model_id = '$user->id' and role_id = $roles->id");
            if (empty($record))
                $user->roles()->attach($roles);

            DB::table('employed_subeb_teach')->where('id', $teachUser->id)->update([
                'converted_dob' => ($user->user_type_id != 7) ? 2 : 1
            ]);
        }

        return $error_data;
    }

    public function downloadTeachApplicants()
    {
        $users = User::without('teacher')->with('teach_qualification')
            ->join('model_has_roles', 'model_has_roles.model_id', 'users.id')
            ->where('model_has_roles.role_id', '28')
            ->whereNotNull('userid')
            ->whereNotNull('sex')
            ->whereNull('updated_teach')
            ->whereHas('teach_qualification', function ($q) {
                $q->where('profile_complete', 'true')->where('is_enrolled', 'false');
            })
            ->whereHas('ogun_teaches')
            ->limit(10000)->get();

        $csvFileName = 'users_data.csv';
        $csvHeaders = [
            'OG Number',
            'Fullname',
            'Email',
            'Gender',
            'Category Choice',
            'lga',
            'Minor Subject',
            'Major Subject',
            'Years of Experience',
            'Sch_attended_1',
            'Qualification_1',
            'Subject_1',
            'Sch_attended_2',
            'Qualification_2',
            'Subject_2',
            'Sch_attended_3',
            'Qualification_3',
            'Subject_3'
        ];

        $subjects = Subject::select('id', 'subject_code', 'subject_name')->get();
        // Open a file stream for writing
        $file = fopen(storage_path("app/$csvFileName"), 'w');

        // Write the headers to the CSV file
        fputcsv($file, $csvHeaders);

        // Write each user's data to the CSV file
        foreach ($users as $user) {
            $temp_arr = [];
            foreach ($user->ogun_teaches as $key => $value) {
                if ($value->education_level == 'Tetiary Institution') {
                    $temp_arr[] = $value->school_name;
                    $temp_arr[] = $value->qualification;
                    $temp_arr[] = $value->specialization;
                }
            }
            fputcsv($file, [
                $user->userid,
                $user->lname . ' ' . $user->fname . ' ' . $user->mname,
                $user->email,
                $user->sex,
                $user->teach_qualification->category_choice ?? null,
                $user->lga->lganame ?? null,
                getSubjectName($subjects, $user->teach_qualification->major_subject_id),
                getSubjectName($subjects, $user->teach_qualification->minor_subject_id),
                $user->teach_qualification->years_of_experience ?? null,
                ...$temp_arr
            ]);

            DB::table('users')
                ->where('userid', $user->userid)
                ->update(['updated_teach' => 1]);
        }
        // Close the file stream
        fclose($file);

        // Return the CSV file as a downloadable response
        return response()->download(storage_path("app/$csvFileName"))
            ->deleteFileAfterSend(true);
    }
}

function getSubjectCode($bece_subjects, $ubject_id)
{
    foreach ($bece_subjects as $sub_key => $bece_subj) {
        if ($ubject_id == $bece_subj->id)
            return $bece_subj->subject_code;
    }
}

function getSubjectName($subjects, $ubject_id)
{
    foreach ($subjects as $sub_key => $bece_subj) {
        if ($ubject_id == $bece_subj->id)
            return $bece_subj->subject_name;
    }
}
