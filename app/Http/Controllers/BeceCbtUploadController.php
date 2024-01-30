<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\AdmissionBeceResult;
use App\Models\Applicant;
use App\Models\Bece;
use App\Models\BeceExamResult;
use App\Models\NewBece;
use App\Models\NewBeceExamResult;
use App\Models\Subject;
use Illuminate\Http\Request;

class BeceCbtUploadController extends Controller
{

    /**
     * @OA\Get(
     * path="/api/ogsera/bece/subjects",
     * operationId="Bece Subjects",
     * tags={"BECE"},
     * summary="This returns all active bece subjects",
     * description="This returns all active bece subjects",

     *      @OA\Response(
     *          response=201,
     *          description="Success",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="data", type="array",
     *               @OA\Items(
     *                     type="object",
     *                     format="query",
     *                     @OA\Property(property="id", type="number", example="1"),
     *                     @OA\Property(property="subject_code", type="string", example="Eng"),
     *                     @OA\Property(property="subject_name", type="string",  example="ENGLISH STUDIES"),
     *                   ),
     *                 @OA\Items(
     *                      type="object",
     *                      format="query",
     *                      @OA\Property(property="id", type="number", example="1"),
     *                      @OA\Property(property="subject_code", type="string", example="Eng"),
     *                      @OA\Property(property="subject_name", type="string",  example="ENGLISH STUDIES"),
     *                 )
     *              ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function subjects(Request $request)
    {
        $subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
        return response()->json(['status' => true, 'data' => $subjects]);
    }

    /**
     * @OA\Get(
     * path="/api/ogsera/bece/activeAdmission",
     * operationId="Bece Active Admision",
     * tags={"BECE"},
     * summary="This return active admission for bece",
     * description="This return active admission  for bece",

     *      @OA\Response(
     *          response=201,
     *          description="Success",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Success",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="data", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="id", type="number", example="4"),
     *                               @OA\Property(property="admission_name", type="string", example="Test"),
     *                               @OA\Property(property="apptype_id", type="number",  example="2"),
     *                               @OA\Property(property="session_id", type="number",  example="7"),
     *                               @OA\Property(property="session",
     *                                  type="object",
     *                                  format="query",
     *                                  @OA\Property(property="id", type="number",  example="7"),
     *                                  @OA\Property(property="session_name", type="text",  example="2021/2022"),
     *                                  @OA\Property(property="status", type="text",  example="active"),
     *                                  @OA\Property(property="public_key", type="string", example="PUB_8976834IJDHSDSH09876"),
     *
     *                               ),
     *                   ),
     *                 ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function activeAdmission(Request $request)
    {
        $admissionType = Admission::select('id', 'admission_name', 'apptype_id', 'session_id')->where(['apptype_id' => 2, 'status' => 'active'])->get();
        return response()->json(['status' => true, 'data' => $admissionType]);
    }

    /**
     * @OA\Post(
     * path="/api/ogsera/bece/submitObjSCores",
     * operationId="submitObjSCores",
     * tags={"BECE"},
     * summary="Uploading Bece CBT Result",
     * description="This will upload bece cbt result for bece Applicants. Post all students with respective results",
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *        required={"data"},
     *
     *               @OA\Property(property="public_key", type="string", example="PUB_8976834IJDHSDSH09876"),
     *               @OA\Property(property="data", type="array",
     *                       @OA\Items(
     *                          type="object",
     *                          format="query",
     *                          @OA\Property(property="applicant_no", type="text", example="BECE_2022_4_2090006"),
     *                          @OA\Property(property="admission_id", type="number", example="4"),
     *                          @OA\Property(property="objective_result", type="array",
     *                              @OA\Items(
     *                                  type="object",
     *                                  format="query",
     *                                  @OA\Property(property="subject_id", type="number", example="1"),
     *                                  @OA\Property(property="score", type="number", example="20"),
     *                              ),
     *                              @OA\Items(
     *                                  type="object",
     *                                  format="query",
     *                                  @OA\Property(property="subject_id", type="number", example="2"),
     *                                  @OA\Property(property="score", type="number", example="18"),
     *                              ),
     *                          )
     *
     *                      )
     *                  )
     *          ),
     *    ),
     *      @OA\Response(
     *          response=201,
     *          description="Upload completed",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Upload completed.",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */

    public function submitBeceObjSCores(Request $request, $public_key = null)
    {
        $applicant_results = $request->data;
        $chunckedApplicantResult = array_chunk($applicant_results, 500);
        // return $chunckedApplicantResult;
        $unUploadedStudents = [];
        $unExistingRecord = [];
        try {
            foreach ($chunckedApplicantResult[0] as $key => $value) {
                $bece = NewBece::select('*', 'new_beces.id as id')
                    ->join('users', 'users.id', 'new_beces.user_id')
                    ->where('applicant_number', $value['applicant_no'])
                    ->without('lgas', 'prev_school')
                    ->first();
                foreach ($value['objective_result'] as $key => $value1) {
                    if ($bece != null) {
                        $beceExamResult = NewBeceExamResult::firstOrNew(['bece_id' => $bece->id, 'subject_id' => $value1["subject_id"]]);
                        $beceExamResult->bece_id = $bece->id;
                        $beceExamResult->admission_id = $value["admission_id"];
                        $beceExamResult->subject_id =  $value1["subject_id"];

                        $check_exam2_value = NewBeceExamResult::where(['bece_id' => $bece->id, 'subject_id' => $value1["subject_id"]])->first()->Exam2;
                        if (isset($value1["score"])) {
                            $beceExamResult->Exam1 = (int)$value1["score"];
                            $beceExamResult->exam_computed = (((int)$value1["score"] + (int)$check_exam2_value) / 100) * 70;
                        } else {
                            $unUploadedSubject = Subject::where('id', $value1["subject_id"])->first()->subject_name;

                            $fulldata = $bece->lname . ' ' . $bece->fname . ' ' . $bece->mname . ' (' . $bece->applicant_number . ')' .
                                ' - ' . $unUploadedSubject;
                            array_push($unUploadedStudents, $fulldata);
                        }
                        $beceExamResult->save();
                        $this->insert_total_bece_score($bece->id, $value1["subject_id"]);
                    } else {
                        $data = $value['applicant_no'] . ' ' . 'is not a valid applicant number';
                        array_push($unExistingRecord, $data);
                    }
                }
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
        return response()->json(['message' => 'Upload completed', 'unable to upload' => $unUploadedStudents, "invalid Application Number" => $unExistingRecord]);
    }

    public function submitObjSCores(Request $request, $public_key = null)
    {
        $applicant_results = $request->data;
        $chunckedApplicantResult = array_chunk($applicant_results, 500);
        // return $chunckedApplicantResult;
        $unUploadedStudents = [];
        $unExistingRecord = [];
        try {
            foreach ($chunckedApplicantResult[0] as $key => $value) {
                $bece = Bece::select('*')->where('applicant_number', $value['applicant_no'])->without('lgas', 'prev_school')->first();
                foreach ($value['objective_result'] as $key => $value1) {
                    if ($bece != null) {
                        $beceExamResult = BeceExamResult::firstOrNew(['bece_id' => $bece->id, 'subject_id' => $value1["subject_id"]]);
                        $beceExamResult->bece_id = $bece->id;
                        $beceExamResult->admission_id = $value["admission_id"];
                        $beceExamResult->subject_id =  $value1["subject_id"];
                        $check_exam2_value = BeceExamResult::where(['bece_id' => $bece->id, 'subject_id' => $value1["subject_id"]])->first()->Exam2;
                        if ($check_exam2_value != 0 || $check_exam2_value != null) {
                            $beceExamResult->exam_computed = (((int)$value1["score"] + (int)$check_exam2_value) / 100) * 70;
                        }

                        if (isset($value1["score"])) {
                            $beceExamResult->Exam1 = (int)$value1["score"];
                        } else {
                            $unUploadedSubject = Subject::where('id', $value1["subject_id"])->first()->subject_name;

                            $fulldata = $bece->lname . ' ' . $bece->fname . ' ' . $bece->mname . ' (' . $bece->applicant_number . ')' .
                                ' - ' . $unUploadedSubject;
                            array_push($unUploadedStudents, $fulldata);
                        }
                        $beceExamResult->save();
                        $this->insert_total_score($bece->id, $value1["subject_id"]);
                    } else {
                        $data = $value['applicant_no'] . ' ' . 'is not a valid applicant number';
                        array_push($unExistingRecord, $data);
                    }
                }
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
        return response()->json(['message' => 'Upload completed', 'unable to upload' => $unUploadedStudents, "invalid Application Number" => $unExistingRecord]);
    }
    public function insert_total_score($bece_id, $subject_id)
    {
        $get_ready_for_computation = BeceExamResult::where(['bece_id' => $bece_id, 'subject_id' => $subject_id])->first();
        if (
            ($get_ready_for_computation->ca_computed != 0 || $get_ready_for_computation->ca_computed != null)
            &&
            ($get_ready_for_computation->exam_computed != 0 || $get_ready_for_computation->exam_computed != null)
        ) {
            $total_score = (int)$get_ready_for_computation->ca_computed + (int)$get_ready_for_computation->exam_computed;

            $to_save = BeceExamResult::where(['bece_id' => $bece_id, 'subject_id' => $subject_id])
                ->update(['total_score' => $total_score]);
        }
    }

    public function insert_total_bece_score($bece_id, $subject_id)
    {
        $get_ready_for_computation = NewBeceExamResult::where(['bece_id' => $bece_id, 'subject_id' => $subject_id])->first();
        if (
            ($get_ready_for_computation->ca_computed != 0 || $get_ready_for_computation->ca_computed != null)
            &&
            ($get_ready_for_computation->exam_computed != 0 || $get_ready_for_computation->exam_computed != null)
        ) {
            $total_score = (int)$get_ready_for_computation->ca_computed + (int)$get_ready_for_computation->exam_computed;

            $to_save = NewBeceExamResult::where(['bece_id' => $bece_id, 'subject_id' => $subject_id])
                ->update(['total_score' => $total_score]);
        }
    }
    /**
     * @OA\Post(
     * path="/api/ogsera/ce/updateCE",
     * operationId="updateCE",
     * tags={"BECE"},
     * summary="Update Common Entrance Result",
     * description="This will update common entrance result. You are required to post CE form numbers and Scores",
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *        required={"data"},
     *
     *               @OA\Property(property="data", type="array",
     *                       @OA\Items(
     *                          type="object",
     *                          format="query",
     *                          @OA\Property(property="ce_form_number", type="text", example="OG-BECE-002"),
     *                          @OA\Property(property="score", type="number", example="30"),
     *                          @OA\Property(property="public_key", type="string", example="PUB_8976834IJDHSDSH09876"),
     *                      )
     *                  )
     *          ),
     *    ),
     *      @OA\Response(
     *          response=201,
     *          description="Update Successfull",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Update Successfull",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function updateCE(Request $request)
    {
        $ce_applicant = $request->data;
        $chuncked_ce_applicant = array_chunk($ce_applicant, 500);
        $unExistingRecord = [];
        foreach ($chuncked_ce_applicant[0] as $key => $value) {
            $bece = Applicant::select('*')->where('form_number', $value['ce_form_number'])->first();
            if ($bece != '') {
                $ceResultUpdate = Applicant::firstOrNew(['id' => $bece->id]);
                $ceResultUpdate->ce_score = $value["score"];
                $ceResultUpdate->save();
            } else {
                $data = $value['ce_form_number'] . ' ' . 'is not a valid form number';
                array_push($unExistingRecord, $data);
            }
        }
        return response()->json(['message' => 'Update successful', 'Non existing record' => $unExistingRecord]);
    }
}
