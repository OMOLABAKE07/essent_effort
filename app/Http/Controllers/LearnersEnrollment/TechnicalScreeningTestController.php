<?php

namespace App\Http\Controllers\LearnersEnrollment;

use PDF;
use Carbon\Carbon;
use App\Models\User;
use Inertia\Inertia;
use App\Models\School;
use App\Models\Student;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\NewTransaction;
use App\Models\PlacementQuota;
use Illuminate\Validation\Rule;
use App\Models\AdmissionPayment;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AdmissionSchoolCutOff;
use App\Models\PaymentSchedule;
use Illuminate\Support\Facades\Route;
use App\Models\ScreeningTestApplicant;
use App\Models\ScreeningTestApplicantPlacement;
use App\Models\SessionTerm;
use App\Models\Subject;
use App\Models\TechnicalSchoolSubjectMapping;
use App\Models\TechnicalScreeningAdmissionScholarship;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;



class TechnicalScreeningTestController extends Controller
{

    /**
     * Render the setup page
     *
     * @param Request $request
     * @return void
     */
    public function setup(Request $request)
    {
        return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Admin/Setup/Index");
    }


    public function download_ce_score_upload(Request $request)
    {
        try {

            $admission_id = $request->admission_id;
            $school_id = $request->school_id;

            $cs_student_score_list = DB::select("SELECT u.fname AS 'First Name', u.mname AS 'Middle Name', u.lname AS 'Last Name',
                                                sc.form_number AS 'Form Number', sc.ce_score AS 'CE Score'
                                                FROM screening_test_applicants sc
                                                JOIN users u ON u.id = sc.user_id
                                                JOIN schools sch ON sch.id = sc.admitted_school_id
                                                WHERE sc.admission_id = ? AND  sc.admitted_school_id  = ? AND sc.ce_score IS NULL", [$admission_id, $school_id]);



            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Setting metadata
            $spreadsheet->getProperties()
                ->setCreator('OGUNMOEST Ce Score Upload')
                ->setLastModifiedBy("Administrator")
                ->setTitle("CE Score Upload List")
                ->setDescription("This sheet allows uploading CE Scores for students.")
                ->setKeywords("ce score upload")
                ->setCategory("Uploadable CE Score format");

            // Setting column headers
            $sheet->setCellValue('A1', 'S/N');
            $sheet->setCellValue('B1', 'First Name');
            $sheet->setCellValue('C1', 'Middle Name');
            $sheet->setCellValue('D1', 'Last Name');
            $sheet->setCellValue('E1', 'Form Number');
            $sheet->setCellValue('F1', 'CE Score');

            // Adjusting column widths
            $sheet->getColumnDimension('A')->setWidth(5);
            $sheet->getColumnDimension('B')->setWidth(20);
            $sheet->getColumnDimension('C')->setWidth(20);
            $sheet->getColumnDimension('D')->setWidth(20);
            $sheet->getColumnDimension('E')->setWidth(20);
            $sheet->getColumnDimension('F')->setWidth(15);

            // Adding data from the query
            $row = 2;  // Start from row 2 to leave space for the headers
            $serialNumber = 1;
            foreach ($cs_student_score_list as $student) {
                $sheet->setCellValue('A' . $row, $serialNumber);
                $sheet->setCellValue('B' . $row, $student->{"First Name"});
                $sheet->setCellValue('C' . $row, $student->{"Middle Name"});
                $sheet->setCellValue('D' . $row, $student->{"Last Name"});
                $sheet->setCellValue('E' . $row, $student->{"Form Number"});
                $sheet->setCellValue('F' . $row, $student->{"CE Score"} ?? '');
                $row++;
                $serialNumber++;
            }

            // Data validation for CE Score column (F)
            $validation = $spreadsheet->getActiveSheet()->getCell('F2')->getDataValidation();
            $validation->setType(DataValidation::TYPE_WHOLE);
            $validation->setOperator(DataValidation::OPERATOR_BETWEEN);
            $validation->setFormula1(0);
            $validation->setFormula2(100);
            $validation->setShowErrorMessage(true);
            $validation->setErrorTitle('Invalid input');
            $validation->setError('Please enter a number between 0 and 100.');
            $validation->setShowInputMessage(true);
            $validation->setPromptTitle('CE Score');
            $validation->setPrompt('Please enter a numeric score.');

            // Apply validation to the CE Score column
            for ($i = 2; $i <= $row - 1; $i++) {
                $sheet->getCell('F' . $i)->setDataValidation(clone $validation);
            }

            // Protecting the sheet
            $sheet->getProtection()->setSheet(true);
            $sheet->getProtection()->setPassword('your_password'); // Set a password for protection
            $sheet->getProtection()->setSheet(true);

            // Unlock the CE Score column for editing
            for ($i = 2; $i <= $row - 1; $i++) {
                $sheet->getCell('F' . $i)->getStyle()->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
            }

            $writer = new Xlsx($spreadsheet);

            // Setting headers for file download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="ce_score_upload.xlsx"');
            header('Cache-Control: max-age=0');

            if (ob_get_contents()) {
                ob_end_clean();
            }

            // Returning the file to the browser for download
            return $writer->save('php://output');
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }


    public function upload_ce_score(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            $filePath = $request->file('file')->getPathName();
            $inputFileType = \PhpOffice\PhpSpreadsheet\IOFactory::identify($filePath);
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
            $reader->setReadDataOnly(true);

            $spreadsheet = $reader->load($filePath);
            $sheet = $spreadsheet->getActiveSheet();

            $highestRow = $sheet->getHighestRow();

            for ($row = 2; $row <= $highestRow; $row++) {
                $form_number = (string) $sheet->getCellByColumnAndRow(5, $row)->getValue();

                $ce_score = (float) $sheet->getCellByColumnAndRow(6, $row)->getValue();

                if (!empty($form_number) && is_numeric($ce_score)) {

                    DB::table('screening_test_applicants')
                        ->join('users', 'users.id', '=', 'screening_test_applicants.user_id')
                        ->join('schools', 'schools.id', '=', 'screening_test_applicants.admitted_school_id')
                        ->where('screening_test_applicants.form_number', $form_number)
                        ->where('screening_test_applicants.admission_id', $request->admission_id)
                        ->where('schools.id', $request->school_id)
                        ->update(['screening_test_applicants.ce_score' => $ce_score]);
                }
            }

            return response()->json(['success' => 'CE Scores uploaded successfully!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error uploading CE scores: ' . $e->getMessage()], 500);
        }
    }








    /**
     * Render the setup page
     *
     * @param Request $request
     * @return void
     */
    public function processApplication(Request $request)
    {
        return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Admin/Process/Index");
    }


    public function get_all_subject(Request $request)
    {
        $school_id = $request->school_id;
        $subjects = Subject::leftJoin('technical_school_subject_mappings', function ($join) use ($school_id) {
            $join->on('subjects.id', '=', 'technical_school_subject_mappings.subject_id')
                ->where('technical_school_subject_mappings.school_id', '=', $school_id);
        })->where('subjects.category', 'Elective')
            ->select('subjects.*', 'technical_school_subject_mappings.id as mapping_id')
            ->get();
        $subjects = $subjects->map(function ($subject) {
            $subject->is_mapped = !is_null($subject->mapping_id);
            return $subject;
        });

        return response()->json(['data' => $subjects]);
    }

    public function map_tech_school_to_subject(Request $request)
    {

        $school_id =  $request->school_id;
        TechnicalSchoolSubjectMapping::where('school_id', $school_id)->delete();

        if (is_array($request->subjectIds)) {

            foreach ($request->subjectIds as $subject_id) {
                TechnicalSchoolSubjectMapping::create([
                    'school_id' => $school_id,
                    'subject_id' => $subject_id,
                ]);
            }
            return true;
        } else {
            return response()->json(['error' => 'Invalid Subject Id Required'], 400);
        }
    }

    public function school_subject(Request $request)
    {
        $school_id =  $request->school_id;
        $technical_subject = TechnicalSchoolSubjectMapping::join('subjects', 'subjects.id', 'technical_school_subject_mappings.subject_id')->where('school_id', $school_id)
            ->select('technical_school_subject_mappings.subject_id as tech_sch_map_sub_id', 'subjects.*', 'subjects.id as subject_id')
            ->get();
        return response()->json(['data' => $technical_subject]);
    }


    public function applicableSchools(Request $request, $admission_id)
    {
        $admission = Admission::without(['admissionSchoolCutoff'])->where('id', $admission_id)->first();

        $applicabel_schools = AdmissionSchoolCutOff::join('admissions as a', 'admission_school_cut_offs.admission_id', 'a.id')
            ->join('schools as s', 's.id', '=', 'admission_school_cut_offs.school_id')
            ->join('placement_quotas as pq', function ($join) {
                $join->on('pq.school_id', '=', 'admission_school_cut_offs.school_id')
                    ->on('pq.session_id', '=', 'a.session_id');
            })

            ->leftJoin('screening_test_applicants as sta', function ($join) {
                $join->on('sta.admission_id', '=', 'admission_school_cut_offs.admission_id')
                    ->on('sta.sch_choice_one', '=', 'admission_school_cut_offs.school_id')
                    ->orOn('sta.admitted_school_id', '=', 'admission_school_cut_offs.school_id');
            })
            ->select(DB::raw("s.state_lga_id, s.school_name, s.school_code, admission_school_cut_offs.admission_id, a.status, a.apply_status,a.is_result_uploaded, admission_school_cut_offs.cutoff, pq.quota, admission_school_cut_offs.id, admission_school_cut_offs.school_id,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.sch_choice_one = admission_school_cut_offs.school_id THEN 1 ELSE 0 END) AS tot_apply,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff AND sta.sch_choice_one = admission_school_cut_offs.school_id THEN 1 ELSE 0 END) AS tot_passed,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one = sta.admitted_school_id   THEN 1 ELSE 0 END) AS tot_admitted_without_change,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id AND sta.sch_choice_one != sta.admitted_school_id   THEN 1 ELSE 0 END) AS tot_admitted_by_change,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) tot_admitted,
                        SUM(CASE WHEN sta.id > 0 AND sta.admission_id = admission_school_cut_offs.admission_id AND sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id IS NULL  AND sta.sch_choice_one = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) yet_to_admit"))
            ->where('admission_school_cut_offs.admission_id', $admission_id)
            ->groupBy('admission_school_cut_offs.school_id');

        if ($request->user()->user_type_id != 1) {
            $applicabel_schools->where('s.id', $request->user()->teacher->school_id);
        }
        $applicabel_schools = $applicabel_schools->orderBy('s.school_name', 'asc')->get();
        return response()->json(['status' => true, 'data' => ['admission' => $admission, 'applicable_schools' => $applicabel_schools]]);
    }


    public function getStudent(Request $request)
    {
        $student = ScreeningTestApplicant::join('users', 'users.id', 'screening_test_applicants.user_id');

        if ($request->type == 'tot_passed') {
            $student->join('admission_school_cut_offs', function ($join) use ($request) {
                $join->on('screening_test_applicants.admission_id', 'admission_school_cut_offs.admission_id')
                    ->on('screening_test_applicants.sch_choice_one', 'admission_school_cut_offs.school_id')
                    ->on('screening_test_applicants.ce_score', '>=', 'admission_school_cut_offs.cutoff');
                // ->on('admission_school_cut_offs.school_id', $request->school_id)
                // ->on('screening_test_applicants.admission_id',  $request->admission_id);
            });
        }
        if ($request->type == 'yet_to_admit') {
            $student->join('admission_school_cut_offs', function ($join) use ($request) {
                $join->on('screening_test_applicants.admission_id', 'admission_school_cut_offs.admission_id')
                    ->on('screening_test_applicants.sch_choice_one', 'admission_school_cut_offs.school_id')
                    ->on('screening_test_applicants.ce_score', '>=', 'admission_school_cut_offs.cutoff')
                    ->whereNull('screening_test_applicants.admitted_school_id');
            });
        }
        if ($request->type == 'admitted_by_change') {
            // return 1234;
            $student->join('admission_school_cut_offs', function ($join) use ($request) {
                $join->on('screening_test_applicants.admission_id', 'admission_school_cut_offs.admission_id')
                    ->on('screening_test_applicants.sch_choice_one', 'admission_school_cut_offs.school_id')
                    ->on('screening_test_applicants.ce_score', '>=', 'admission_school_cut_offs.cutoff')
                    ->where('screening_test_applicants.admitted_school_id', '!=', 'screening_test_applicants.sch_choice_one');
            });
        }
        $student->where(['screening_test_applicants.admission_id' => $request->admission_id, 'sch_choice_one' => $request->school_id]);

        return $student->orderBy('users.lname', 'asc')->get();
    }

    public function getStudentByChange(Request $request)
    {
        $student =  DB::select("
			select * from `screening_test_applicants` inner join `users` on `users`.`id` = `screening_test_applicants`.`user_id` inner join `admission_school_cut_offs` on `admission_school_cut_offs`.`admission_id` = `screening_test_applicants`.`admission_id` where `screening_test_applicants`.`admitted_school_id` = admission_school_cut_offs.school_id and `screening_test_applicants`.`ce_score` >= admission_school_cut_offs.cutoff and `screening_test_applicants`.`admitted_school_id` != screening_test_applicants.sch_choice_one and (`screening_test_applicants`.`admission_id` = $request->admission_id and `screening_test_applicants`.`admitted_school_id` = $request->school_id) order by `users`.`lname` asc
		");
        return $student;
    }

    public function printStudent(Request $request)
    {
        $data = $request->all();

        $pdf = PDF::loadView('st_student_attendance', ['data' => $data]);
        return $pdf->stream("screening_test_student.pdf");
    }

    public function downloadCSV(Request $request)
    {
        $student = ScreeningTestApplicant::leftJoin('users', 'users.id', 'screening_test_applicants.user_id')
            ->where(['screening_test_applicants.admission_id' => $request->admission_id, 'sch_choice_one' => $request->school_id]);

        if ($request->type == 'tot_passed') {
            $student->join('admission_school_cut_offs', function ($query) use ($request) {
                $query->on('screening_test_applicants.admission_id', 'admission_school_cut_offs.admission_id')
                    ->on('screening_test_applicants.sch_choice_one', 'admission_school_cut_offs.school_id')
                    ->on('screening_test_applicants.ce_score', '>=', 'admission_school_cut_offs.cutoff');
                // $query->on('screening_test_applicants.admission_id', 'admission_school_cut_offs.admission_id');
                // $query->on('screening_test_applicants.prev_sch_id', 'admission_school_cut_offs.school_id');
                // $query->where('admission_school_cut_offs.school_id', $request->school_id);
                // $query->where('screening_test_applicants.admission_id',  $request->admission_id);
                // $query->where('admission_school_cut_offs.cutoff', '<=', 'screening_test_applicants.ce_score');
            });
        }
        if ($request->type == 'yet_to_admit') {
            $student->join('admission_school_cut_offs', function ($join) use ($request) {
                $join->on('screening_test_applicants.admission_id', 'admission_school_cut_offs.admission_id')
                    ->on('screening_test_applicants.sch_choice_one', 'admission_school_cut_offs.school_id')
                    ->on('screening_test_applicants.ce_score', '>=', 'admission_school_cut_offs.cutoff')
                    ->whereNull('screening_test_applicants.admitted_school_id');
            });
        }
        if ($request->type == 'admitted_by_change') {
            $student =  DB::select("
				select * from `screening_test_applicants` inner join `users` on `users`.`id` = `screening_test_applicants`.`user_id` inner join `admission_school_cut_offs` on `admission_school_cut_offs`.`admission_id` = `screening_test_applicants`.`admission_id` where `screening_test_applicants`.`admitted_school_id` = admission_school_cut_offs.school_id and `screening_test_applicants`.`ce_score` >= admission_school_cut_offs.cutoff and `screening_test_applicants`.`admitted_school_id` != screening_test_applicants.sch_choice_one and (`screening_test_applicants`.`admission_id` = $request->admission_id and `screening_test_applicants`.`admitted_school_id` = $request->school_id) order by `users`.`lname` asc
			");
        }
        // return $student->toSql();

        // Create the CSV file
        $school = School::where('id', $request->school_id)->first();
        $csvData = $this->generateCSV($student->orderBy('users.lname', 'asc')->get(), $school);

        // Set the file name and headers
        $filename = 'data.csv';
        $headers = array(
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        // Generate the response with the file and headers
        return Response::make($csvData, 200, $headers);
    }
    public function downloadCSVOfChage(Request $request)
    {
        $student =  DB::select("
			select * from `screening_test_applicants` inner join `users` on `users`.`id` = `screening_test_applicants`.`user_id` inner join `admission_school_cut_offs` on `admission_school_cut_offs`.`admission_id` = `screening_test_applicants`.`admission_id` where `screening_test_applicants`.`admitted_school_id` = admission_school_cut_offs.school_id and `screening_test_applicants`.`ce_score` >= admission_school_cut_offs.cutoff and `screening_test_applicants`.`admitted_school_id` != screening_test_applicants.sch_choice_one and (`screening_test_applicants`.`admission_id` = $request->admission_id and `screening_test_applicants`.`admitted_school_id` = $request->school_id) order by `users`.`lname` asc
		");
        // return $student->toSql();

        // Create the CSV file
        $school = School::where('id', $request->school_id)->first();
        $csvData = $this->generateCSV($student, $school);

        // Set the file name and headers
        $filename = 'data.csv';
        $headers = array(
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        // Generate the response with the file and headers
        return Response::make($csvData, 200, $headers);
    }

    private function generateCSV($data, $school)
    {
        $output = fopen('php://temp', 'w');
        // Write the header row
        fputcsv($output, [
            $school->school_name . ' (' . $school->school_code . ') '
        ]);
        fputcsv($output, ['Form Number', 'Fullname', 'Gender', 'Signature', 'Score', 'Status']); // Replace with your column names

        // Write the data rows
        foreach ($data as $item) {
            fputcsv($output, [
                // stu.lname + " " + stu.fname + " " + stu.mname
                $item->form_number,
                $item->lname . " " . $item->fname . " " . $item->mname, // Replace with your actual column values
                $item->sex,
                "",
                $item->ce_score,
                $item->form_submit_status,
            ]);
        }

        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        return $csvData;
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $admission_school_cut_off_id
     * @return void
     */
    public function admitApplicant(Request $request, $admission_school_cut_off_id)
    {
        $ascof = AdmissionSchoolCutOff::join('admissions as a', 'admission_school_cut_offs.admission_id', 'a.id')
            ->join('placement_quotas as pq', function ($join) {
                $join->on('pq.school_id', '=', 'admission_school_cut_offs.school_id')->on('pq.session_id', '=', 'a.session_id');
            })
            ->join('schools as s', 's.id', '=', 'admission_school_cut_offs.school_id')
            ->where('admission_school_cut_offs.id', $admission_school_cut_off_id)->firstOrFail();

        $screening_test_applicants = ScreeningTestApplicant::with('user')
            ->where('sch_choice_one', $ascof->school_id)
            ->where('admission_id', $ascof->admission_id)
            ->where('form_submit_status', 'submitted')
            ->where('form_approve_status', 'approved')
            ->where('ce_score', '>=', $ascof->cutoff)
            ->whereNull('admitted_school_id')
            ->get();

        $count = 0;
        foreach ($screening_test_applicants as $screening_applicant) {

            $screening_app_count = ScreeningTestApplicantPlacement::where([
                'school_placed' => $ascof->school_id,
                'admission_id' => $ascof->admission_id
            ])->count();

            if ($ascof->quota < 1) {
                return response()->json(['status' => false, 'message' => "School admitable quota is yet to be set."]);
            }

            if ($screening_app_count < $ascof->quota) {
                if (empty($screening_applicant->user->userid)) {
                    Student::updateOrCreate(
                        ['user_id' => $screening_applicant->user->id],
                        [
                            'entry_session_id' => $ascof->session_id,
                            'status' => 'active',
                            'school_id' => $ascof->school_id
                        ]
                    );
                    $screening_applicant->prev_sch_lga_id = $ascof->state_lga_id;
                    $screening_applicant->prev_sch_id = $ascof->school_id;
                } else {
                    Student::updateOrCreate(
                        ['user_id' => $screening_applicant->user->id],
                        [
                            'status' => 'active',
                            'school_id' => $ascof->school_id
                        ]
                    );
                }
                $screening_applicant->admitted_school_id = $ascof->school_id;
                $screening_applicant->save();

                ScreeningTestApplicantPlacement::updateOrCreate(
                    [
                        'user_id' => $screening_applicant->user->id,
                    ],
                    [
                        'admission_id' => $ascof->admission_id,
                        'prev_school_id' => $ascof->school_id,
                        'school_placed' => $ascof->school_id,
                    ]
                );
                $count++;
            } else {
                return response()->json(['status' => false, 'message' => "Maximum admitable quota reached "]);
            }
        }
        return response()->json(['status' => true, 'message' => "$count applicant(s) admitted successfully"]);
    }




    /**
     * get All paginated admission
     *
     * @param Request $request
     * @return void
     */
    public function getAllPaginatedAdmissions(Request $request, $fetch_type = 'paginated')
    {
        $sessionTerm = SessionTerm::find($request->sessionTermId);
        $session_id = $sessionTerm ? $sessionTerm->session_id : null;
        $admission = Admission::with([
            'payment_schedule',
            'admission_payments.payment_schedule.payment_name',
            'admission_payments.payment_schedule.payment_revenue',
            'admission_payments.payment_schedule.payment_gateway'
        ])
            ->without(['admissionSchoolCutoff'])->withCount('admissionSchoolCutoff')->where('apptype_id', 7);

        if ($request->has('filters.session_id') && $request->filters['session_id'] > 0) {
            $admission->where('session_id', $request->filters['session_id']);
        }
        // if (!is_null($session_id)) {
        //     $admission->where('session_id', $session_id);
        // }

        return response()->json(['status' => true, 'data' => ($fetch_type == 'paginated') ? $admission->paginate(20) : $admission->get()]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getActiveAdmission(Request $request, $status_type)
    {
        $admission = Admission::without(['admissionSchoolCutoff'])->where('apptype_id', 7);

        if ($status_type == 'apply_status') {
            $admission->where('apply_status', 'active');

            return response()->json(['status' => true, 'data' => $admission->first()]);
        }

        return response()->json(['status' => true, 'data' => $admission->where('status', 'active')->first()]);
    }



    /**
     * Create new Admission
     *
     * @param Request $request
     * @return void
     */
    public function createAdmission(Request $request)
    {
        try {


            $this->validate($request, [
                'admission_name' => 'required',
                'session_id' => 'required ',
                'status' => 'required',
                'apply_status' => 'required',
                'amount' => 'required',
                'exam_date_and_time' => 'required',
                'resumption_date_and_time' => 'sometimes',
                // 'admission_payments' => 'required:array'
            ]);

            $admission = Admission::updateOrCreate([
                'admission_name' => $request->input('admission_name'),
                'session_id' => $request->input('session_id'),
                'apptype_id' => 7,
                'status' => $request->input('status'),
                'apply_status' => $request->input('apply_status'),
                'amount' => $request->input('amount'),
                'cut_off' => $request->input('cut_off'),
                'exam_date_and_time' => $request->input('exam_date_and_time'),
                'resumption_date_and_time' => $request->input('resumption_date_and_time')
            ]);

            if ($admission) {
                foreach ($request->input('admission_payments') as $key => $value) {
                    AdmissionPayment::create([
                        'payment_schedule_id' => $value['id'],
                        'admission_id' => $admission->id,
                        'order' => $key + 1,
                        'status' => 'active'
                    ]);
                }

                return response()->json(['message' => 'Admission Created successfully']);
            }

            return response()->json(['error' => 'Error Creating Session']);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }



    /**
     * Edit Admission
     *
     * @param Request $request
     * @return void
     */
    public function editAdmission(Request $request, $admission_id)
    {
        try {


            $request->validate([
                'admission_name' => 'required',
                'session_id' => 'required',
                'status' => 'required',
                'apply_status' => 'required',
                'amount' => 'required',
                'exam_date_and_time' => 'required',
                'resumption_date_and_time' => 'sometimes',
            ]);
            $admission  = Admission::where('id', $admission_id);
            $admission->update([
                'admission_name' => $request->admission_name,
                'session_id' => $request->session_id,
                'status' => $request->status,
                'apply_status' => $request->apply_status,
                'amount' => $request->amount,
                'cut_off' => $request->cut_off,
                'exam_date_and_time' => $request->exam_date_and_time,
                'resumption_date_and_time' => $request->input('resumption_date_and_time')
            ]);
            return response()->json(['message' => "Admission Successfully Updated!!!"], 200);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }



    /**
     * Delete Admission
     *
     * @param Request $request
     * @return void
     */
    public function deleteAdmission(Request $request, $admission_id)
    {
        # code...
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $admission_id
     * @return void
     */
    public function  getAllApplicableSchools(Request $request, $admission_id)
    {
        $schools = School::leftJoin('admission_school_cut_offs', function ($join) use ($admission_id) {
            $join->on('schools.id', '=', 'admission_school_cut_offs.school_id')
                ->where('admission_school_cut_offs.admission_id', '=', $admission_id);
        })
            ->leftJoin('admissions', 'admissions.id', 'admission_school_cut_offs.admission_id')
            ->leftJoin('placement_quotas', function ($join) {
                $join->on('placement_quotas.school_id', '=', 'schools.id')
                    ->on('placement_quotas.session_id', '=', 'admissions.session_id');
            })
            // ->where('is_model', 'yes')
            ->where('school_type_id', 5)
            // ->whereIn('school_type_id', [5])
            ->where('school_category', 'public')
            ->select('schools.*', 'admission_school_cut_offs.id as asco_id', 'admission_school_cut_offs.cutoff', 'placement_quotas.quota', 'placement_quotas.available_quota', 'placement_quotas.id as pq_id')
            ->orderBy('schools.school_name', 'asc')->get();

        return response()->json(['status' => true, 'data' => $schools]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function enableSchool(Request $request)
    {
        // DB::transaction(function () use ($request) {
        AdmissionSchoolCutOff::updateOrCreate(['school_id' => $request->school_id, 'admission_id' => $request->admission_id]);
        PlacementQuota::updateOrCreate(['school_id' => $request->school_id, 'session_id' => $request->session_id]);
        // }, 3);

        return response()->json(['status' => true, 'message' => "Operation Succesful"]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function disableSchool(Request $request)
    {
        $applicant = Applicant::where('admission_id', $request->admission_id)
            ->where(function ($where) use ($request) {
                $where->orWhere('sch_choice_one', $request->school_id)
                    ->orWhere('sch_choice_two', $request->school_id)
                    ->orWhere('sch_choice_three', $request->school_id);
            })->count();

        if ($applicant > 0) {
            return response()->json(['status' => false, 'message' => "Unable to deactivate. There are $applicant applicant that have choosen this school for the application session"]);
        }
        AdmissionSchoolCutOff::where(['school_id' => $request->school_id, 'admission_id' => $request->admission_id])->delete();

        return response()->json(['status' => true, 'message' => "Operation Succesful"]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function toggleResultResultEnablement(Request $request)
    {
        $admission = Admission::where(['id' => $request->admission['id']])->update([
            "is_result_uploaded" => $request->is_result_uploaded
        ]);
        return response()->json(['status' => true, 'Message' => "Admission Updated Successfully"]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function setCutoffAndQuota(Request $request)
    {
        // dd($request->all());

        $adsc = AdmissionSchoolCutOff::where('id', $request->asco_id)->firstOrFail();
        $adsc->cutoff = $request->cutoff;
        $adsc->save();


        $pq = PlacementQuota::where('id', $request->pq_id)->firstOrFail();
        $pq->quota = $request->quota;
        $pq->save();


        return response()->json(['status' => true, 'message' => "Cut Off  and Quota Set Successfully"]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function clientIndex(Request $request)
    {
        return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Client/Index");
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getMyApplication(Request $request)
    {
        // dd($request->input('filters.admission_id'));
        $user_type = $request->user()->user_type_id;

        $applicants = ScreeningTestApplicant::with(['user', 'school_choice_one', 'admitted_school', 'admission'])
            ->where('screening_test_sch_type', 'technical')
            ->leftJoin('admission_school_cut_offs as ascof', function ($join) {
                $join->on('ascof.school_id', '=', 'screening_test_applicants.sch_choice_one')
                    ->on('ascof.admission_id', '=', 'screening_test_applicants.admission_id');
            });
        if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
            $applicants->whereHas('user', function ($query) use ($request) {
                $query->where('userid',  'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('lname',  'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('fname',  'like', '%' . $request->input('filters.search') . '%');
            });
        }

        $applicants->select('screening_test_applicants.*', 'ascof.cutoff');

        if ($request->has('filters.admission_id') && $request->input('filters.admission_id') > 0) {
            $applicants->where('screening_test_applicants.admission_id', $request->input('filters.admission_id'));
        }

        if ($user_type != 4) {
            $applicants->where('agent_user_id', $request->user()->id);
        } else {
            $applicants->where('user_id', $request->user()->id);
        }

        if ($request->has('filters.search') &&  !empty($request->input('filters.search'))) {
            $applicants->orWhere('form_number', 'like', '%' . $request->input('filters.search') . '%');
        }


        return response()->json(['status' => true, 'data' => $applicants->paginate(20)]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $learner_id
     * @return void
     */
    public function getTechnicalLearner(Request $request, $learner_id)
    {
        $active_session =  getActiveSessionTerm();

        $student = Registration::without(['class_school', 'subjects', 'session_term'])
            ->join('users', 'registrations.user_id', 'users.id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->select('registrations.*', 'classes.*', 'class_programmes.classes_id')
            // ->where('session_term_id', $active_session->id - 1)->where('users.userid', $learner_id)->first();
            ->where('session_term_id', $active_session->id)
            ->where('users.userid', $learner_id)->first();

        if (($student && $student->classes_id != 13) && ($student && $student->classes_id != 14) &&  ($student && $student->classes_id != 15) && ($student && $student->classes_id != 16)) {
            return response()->json(['status' => false, 'message' => " Learner {$student->userid} not in JSS3/SSS3 (Active term)"]);
            // return response()->json(['status' => false, 'message' => "The Learner {$student->userid} is not curretly in Primary 6 "]);
        }

        if ($student && $student->id == '13' || $student && $student->id == '14' || $student && $student->id == '15' || $student && $student->id == '16') {
            return response()->json(['status' => true, 'data' => $student]);
        }

        return response()->json(['status' => false, 'message' => "No record found."]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function createApplication(Request $request)
    {
        try {

            $admission = Admission::without(['admissionSchoolCutoff'])
                ->where('apptype_id', 7)
                ->where('id', $request->admission_id)
                ->where('apply_status', 'active')->count();

            if ($admission < 1) {
                return response()->json(['status' => false, 'message' => "The application is either not exist or closed"], 500);
            } else {
                $check_already_applied_within_state = ScreeningTestApplicant::where('user_id', $request->user_id)->first();
                $check_already_applied_outside_state = User::where(['lname' => $request->lname, 'fname' => $request->fname, 'mname' => $request->mname, 'sex' => $request->gender, 'dob' => $request->dob, 'user_type_id' => 4])->first();

                if (is_null($check_already_applied_within_state) && is_null($check_already_applied_outside_state)) {
                    if ($request->has('user_id')) {
                        $student_school = Student::where('user_id', $request->user_id)->first();

                        $applicant = ScreeningTestApplicant::updateOrCreate(['user_id' => $request->user_id, 'admission_id' => $request->admission_id], ['prev_sch_id' => $student_school->school_id]);

                        // $applicant->prev_sch_id = $student_school->school_id;
                        if ($request->user()->user_type_id != 4) {
                            $applicant->agent_user_id = $request->user()->id;
                        }
                        $applicant->screening_test_sch_type = 'technical';

                        $applicant->save();
                        $tvet_admission_scholarship = TechnicalScreeningAdmissionScholarship::create([
                            'tvet_applicant_id' => $applicant->id
                        ]);



                        return response()->json(['status' => true, 'message' => "Application Created"]);
                    } else {
                        $user = User::where(['lname' => $request->lname, 'fname' => $request->fname, 'mname' => $request->mname, 'sex' => $request->gender, 'dob' => $request->dob, 'user_type_id' => 4])->first();
                        if ($user) {
                            $active_session =  getActiveSessionTerm();

                            $registration = Registration::without(['class_school', 'subjects', 'session_term'])
                                ->join('users', 'registrations.user_id', 'users.id')
                                ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
                                ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
                                ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
                                ->join('classes', 'classes.id', 'class_programmes.classes_id')
                                ->whereIn('classes.id', [13, 16])
                                ->where([
                                    'session_term_id' => $active_session->id,
                                    'users.id' => $user->id
                                ])->count();

                            if ($registration > 0) {
                                return response()->json(['status' => false, 'message' => "This Learner information you provided already exist.", 'additional_data' => $user->toArray(), 'allow_apply' => true]);
                            } else {
                                return response()->json(['status' => false, 'message' => "This Learner information you provided already exist. However the learner is currently not in Primary 6", 'additional_data' => $user->toArray(), 'allow_apply' => false]);
                            }
                        } else {
                            // dd('to be created ', $request->all());
                            DB::transaction(function () use ($request) {
                                $user = new User();
                                $user->lname = $request->input('lname');
                                $user->user_type_id = 4;
                                $user->fname = $request->input('fname');
                                $user->mname = $request->input('mname');
                                $user->sex = $request->input('gender');
                                $user->dob = $request->input('dob');
                                $user->lga_id = $request->input('lga_id');
                                $user->email_verified_at = now();
                                $user->password = bcrypt('12345678');


                                $user->save();

                                $applicant = ScreeningTestApplicant::updateOrCreate(['user_id' => $user->id, 'admission_id' => $request->input('admission_id')]);

                                $applicant->screening_test_sch_type = 'technical';
                                if ($request->user()->user_type_id != 4) {
                                    $applicant->agent_user_id = $request->user()->id;
                                }
                                $tvet_admission_scholarship = TechnicalScreeningAdmissionScholarship::create([
                                    'tvet_applicant_id' => $applicant->id
                                ]);
                                $applicant->save();
                                return response()->json(['status' => true, 'message' => "Application Created"]);
                            });
                        }
                    }
                } else {
                    return response()->json(['status' => false, 'message' => "Applicant Already Exist"], 500);
                }
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
        // dd($applicant);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $applicant_id
     * @return void
     */
    public function determinMyPayable(Request $request, $applicant_id)
    {
        $pending_payables = [];
        $applicant = ScreeningTestApplicant::with(['user', 'admission.admission_payments'])->where('id', $applicant_id)->first();
        // return $applicant;
        foreach ($applicant->admission->admission_payments as $payable) {

            $my_transaction_count = NewTransaction::where(['paid_for' => $applicant->user->id, 'payment_schedule_id' =>  $payable->payment_schedule_id])->where('amount_paid', '>=',  DB::raw($payable->payment_schedule->amount))->where('status', 'approved')->count();
            if ($my_transaction_count < 1) {
                $pending_payables[] = $payable->toArray();
            }
        }
        $transaction = NewTransaction::Join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')->Join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
            ->where([
                'paid_for' => $applicant->user->id,
                'ps.revenue_id' => 1,
                'ps.session_id' => $applicant->admission->session_id,
                'new_transactions.status' => 'approved'
            ])->first();
        // $transaction = is_null($transaction) ? null : $transaction;
        return response()->json(['status' => true, 'data' => $pending_payables, "check_platform_paid" => $transaction]);
    }



    public function myPaymentHistory(Request $request, $applicant_id)
    {
        $session_id = $request->applicant['admission']['session']['id'];

        $applicant = ScreeningTestApplicant::with(['user', 'admission.admission_payments'])->where('id', $applicant_id)->first();

        $my_transaction_count = NewTransaction::join('payment_schedules', 'payment_schedules.id', 'new_transactions.payment_schedule_id')
            ->join('admissions', 'admissions.session_id', 'payment_schedules.session_id')
            ->where(['paid_for' => $applicant->user->id, 'admissions.apptype_id' => 1, 'payment_schedules.session_id' =>  $session_id]);

        // Filter by status
        if ($request->has('filters') && isset($request->filters['status'])) {
            $my_transaction_count->where('new_transactions.status', $request->filters['status']);
        }

        // Filter by search
        if ($request->has('filters') && isset($request->filters['search'])) {
            $searchData = $request->filters['search'];
            $my_transaction_count->where(function ($query) use ($searchData) {
                $query->where('new_transactions.transaction_description', 'LIKE', "%$searchData%")
                    ->orWhere('new_transactions.batch_id', 'LIKE', "%$searchData%");
            });
        }

        // Filter by date range
        if ($request->has('filters') && (isset($request->filters['from']) || isset($request->filters['to']))) {
            $to = $request->filters['to'] ?? null;
            $from = $request->filters['from'] ?? null;

            $my_transaction_count->where(function ($query) use ($to, $from) {
                if ($from) {
                    $query->where('new_transactions.transaction_date', '>=', $from);
                }
                if ($to) {
                    $query->where('new_transactions.transaction_date', '<=', $to);
                }
            });
        }
        $my_transaction_count = $my_transaction_count->select('new_transactions.*')
            ->get();

        return response()->json(['status' => true, 'data' => $my_transaction_count]);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $applicant_id
     * @return void
     */
    public function applicantionForm(Request $request, $applicant_id)
    {
        $applicant = ScreeningTestApplicant::with(['user', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'admitted_school', 'prev_school', 'admission', 'prev_school_lga', 'tvet'])->where('id', $applicant_id)->firstOrFail();
        // dd($applicant);
        //if Authenticated user is a student ensure that the application belong to the user
        if ($request->user()->user_type_id == 4 && $applicant->user_id != $request->user()->id) {
            return abort(403, 'You are not autorize to access this resource');
        }

        session(['payment_initiated_from' => $request->getRequestUri()]);
        return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Client/Form", ['applicant' => $applicant]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $admission_id
     * @return void
     */
    public function getFlagshipSchools(Request $request, $admission_id)
    {
        // dd($request->all());

        $admssion_schools = AdmissionSchoolCutOff::join('admissions', 'admissions.id', 'admission_school_cut_offs.admission_id')
            ->join('placement_quotas as pq', function ($join) {
                $join->on('pq.school_id', '=', 'admission_school_cut_offs.school_id')
                    ->on('pq.session_id', '=', 'admissions.session_id');
            })
            ->join('schools', 'admission_school_cut_offs.school_id', 'schools.id')
            ->leftJoin('screening_test_applicants as stp', function ($leftJoin) {
                $leftJoin->on('admission_school_cut_offs.school_id', '=', 'stp.admitted_school_id')->on('stp.admission_id', '=', 'admission_school_cut_offs.admission_id');
            })
            ->selectRaw('schools.*, pq.quota, COUNT(stp.user_id IS NOT NULL) as tot_admitted') //SUM(CASE WHEN stp.user_id IS NOT NULL THEN 1 ELSE 0 END )
            ->where('admission_school_cut_offs.admission_id', $admission_id);


        if ($request->has('lga_id') && $request->lga_id > 0) {
            $admssion_schools->where('schools.state_lga_id', $request->lga_id);
        }

        if ($request->has('sex') && $request->sex == "male") {
            $admssion_schools->whereIn('schools.gender_specification', ['male', 'both']);
        }

        if ($request->has('sex') && $request->sex == "female") {
            $admssion_schools->whereIn('schools.gender_specification', ['female', 'both']);
        }

        if ($request->has('ce_score') && $request->ce_score > 0) {
            $admssion_schools->where('cutoff', '<=', $request->ce_score)
                ->havingRaw("COUNT(stp.user_id IS NOT NULL) < pq.quota");
        }



        return response()->json(['status' => true, 'data' => $admssion_schools->orderBy('schools.school_name', 'asc')->groupBy('admission_school_cut_offs.school_id')->get()]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function submitApplicationForm(Request $request)
    {
        try {


            $user = User::where('id', $request->user['user_id'])->first();

            $pending_payables = [];
            $applicant = ScreeningTestApplicant::with(['user', 'admission.admission_payments'])->where('id', $request->applicant_id)->first();

            foreach ($applicant->admission->admission_payments as $payable) {

                $my_transaction_count = NewTransaction::where(['paid_for' => $applicant->user->id, 'payment_schedule_id' =>  $payable->payment_schedule_id])->where('amount_paid', '>=', DB::raw($payable->payment_schedule->amount))->where('status', 'approved')->count();
                if ($my_transaction_count < 1) {
                    $pending_payables[] = $payable->toArray();
                }
            }

            // if (count($pending_payables) > 0) {
            //     return response()->json(['status' => false, 'message' => "Request Require payment. please complete the schedule payment"], 403);
            // }


            if (!empty($request->user['image'])) {
                if (!$request['learner_id']) {
                    $user->fname = $request->user['fname'];
                    $user->lname = $request->user['lname'];
                    $user->mname = $request->user['mname'];
                    $user->dob = $request->user['dob'];
                    $user->sex = $request->user['sex'];
                }

                $user->address = $request->user['address'];

                $user->lga_id = $request->user['lga_id'];

                $path = 'avaters/students/';

                if (!empty($request->user['image'])) {
                    $url = $user->image;
                    $path = parse_url($url, PHP_URL_PATH);
                    $relativePath = str_replace('/storage/', '', $path);

                    if (Storage::exists('public/' . $relativePath)) {
                        Storage::delete('public/' . $relativePath);
                    }
                    $user->image = uploadAvater($request->user['image'], 'avatars/students/', $user->id . uniqid());
                }
                // $user->profile_completed = 'yes';
                $user->save();
            }

            $screening_applicant = ScreeningTestApplicant::where('id', $request->applicant_id)->first();

            $screening_applicant->p_full_name = $request->screening['p_full_name'];
            $screening_applicant->p_phone = $request->screening['p_phone'];
            $screening_applicant->sch_choice_one = $request->school_choice1['school_id'];
            $screening_applicant->sch_choice_two = $request->school_choice2['school_id'];
            $screening_applicant->sch_choice_three = $request->school_choice3['school_id'];


            //subject map sect
            $screening_applicant->subject_id1 = $request->school_choice1['technical_subject_map_id'];
            $screening_applicant->subject_id2 = $request->school_choice2['technical_subject_map_id2'];
            $screening_applicant->subject_id3 = $request->school_choice3['technical_subject_map_id3'];


            $screening_applicant->p_address = $request->screening['p_address'];

            if ($request->prev_sch['id']  && $request->prev_sch['id'] > 0) {
                $screening_applicant->prev_sch_id = $request->prev_sch['id'];
                $screening_applicant->form_approve_status = 'approved';
            } else {
                $screening_applicant->prev_sch_name = $request->prev_sch['name'];
                $screening_applicant->prev_sch_category = $request->prev_sch['category'];
                $screening_applicant->prev_sch_address = $request->prev_sch['address'];
                $screening_applicant->prev_sch_lga_id = $request->prev_sch['lga_id'];
                $screening_applicant->prev_sch_year_one = $request->prev_sch['year_one'];
                $screening_applicant->prev_sch_cur_class = $request->prev_sch['cur_class'];
                $screening_applicant->prev_sch_head_teacher = $request->prev_sch['head_teacher_name'];


                $s_t_path = "screening_test/prev_scool_results/";
                // if ($request->prev_sch['image'] != "") {
                //     $screening_applicant->prev_sch_report_card = uploadAvater($request->prev_sch['image'], $s_t_path, $screening_applicant->form_number .  uniqid());
                // }

                if (!empty($request->prev_sch['image']) && !Str::contains($request->prev_sch['image'], 'http')) {
                    $url = $request->prev_sch['image'] != "";
                    $path = parse_url($url, PHP_URL_PATH);
                    $relativePath = str_replace('/storage/', '', $path);

                    if (Storage::exists('public/' . $relativePath)) {
                        Storage::delete('public/' . $relativePath);
                    }
                    $screening_applicant->prev_sch_report_card = uploadAvater($request->prev_sch['image'], $s_t_path, $screening_applicant->form_number .  uniqid());
                    $screening_applicant->save();
                }
            }


            // tvet scholarship method



            $screening_applicant->save();
            return    $this->tvet_scholarship($screening_applicant, $request);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function tvet_scholarship($tvet_applicant, $data)
    {
        // dd($tvet_applicant->id);
        try {
            $tvet_scholarship = TechnicalScreeningAdmissionScholarship::where('tvet_applicant_id', $tvet_applicant->id)->first();

            if (!is_null($tvet_scholarship)) {
                $updateData = [];

                $fields = [
                    'org_kind',
                    'transport_mean',
                    'commute_time_not_boarding',
                    'had_scholarship',
                    'repeated_class',
                    'marital_status',
                    'has_children',
                    'religion',
                    'speaking_difficulty',
                    'seeing_difficulty',
                    'hearing_difficulty',
                    'walking_difficulty',
                    'remembering_difficulty',
                    'other_physical_difficulty',
                    'after_school_activity',
                    'party_with_peers',
                    'meet_friends',
                    'community_center',
                    'religious_center',
                    'visit_opposite_sex',
                    'short_term_goal',
                    'long_term_goal',
                    'plan_for_goal',
                    'proud_of_goal',
                    'prioritize_goal',
                    'goal_good_for_success',
                    'goal_good_for_family',
                    'job_at_25',
                    'expect_job',
                    'desired_education',
                    'expect_education',
                    'men_work_for_pay',
                    'girls_as_smart_as_boys',
                    'mother_tolerate_violence',
                    'encourage_boys_university',
                    'girl_sports',
                    'boys_school_performance',
                    'women_disagree_with_husband',
                    'boys_better_leaders',
                    'father_share_housework',
                    'solve_problems_immediately',
                    'get_involved',
                    'take_action',
                    'reach_goal_quickly',
                    'make_ideas_reality',
                    'seek_learning',
                    'improve_skills',
                    'improve_personal_professional',
                    'respond_to_feedback',
                    'learn_from_successful',
                    'manage_anger',
                    'compromise_disagreements',
                    'listen_views',
                    'think_consequences',
                    'solve_disagreements',
                    'find_solutions',
                    'problem_solving',
                    'relationship_improvement',
                    'live_with_biological_parent',
                    'biological_father_live_in_household',
                    'biological_father_alive',
                    'educational_level_biological_father',
                    'industry_of_occupation_father',
                    'biological_mother_live_in_household',
                    'biological_mother_alive',
                    'educational_level_biological_mother',
                    'industry_of_occupation_mother',
                    'access_to_a_mobile_phone',
                    'access_to_internet',
                    'bank_account_in_your_name',
                    'hear_about_ogstep_tvet_scholarship',
                    'support_first_name',
                    'support_last_name',
                    'support_phone_number',
                    'support_address',
                    'guardian_name',
                    'applicant_name',
                    'gurdian_relationship',
                    'gurdian_phone_no',
                    'age_at_last_birthday',
                    'child_count',
                    'sister_count',
                    'brother_count',
                    'ethnic',
                    'attestation',
                    'support_attestation',
                    'scholarship_year',
                    'how_access_to_internet',
                    'phone_to_use'
                ];

                foreach ($fields as $field) {
                    if (isset($data['tvet'][$field])) {
                        $updateData[$field] = $data['tvet'][$field];
                    }
                }

                $tvet_scholarship->update($updateData);

                // Handle file uploads for guardian_signature and signature
                $path = 'tvet/signature/';


                if (!empty($data['tvet']['guardian_signature']) && !Str::contains($data['tvet']['guardian_signature'], 'http')) {
                    $url = $data['tvet']['guardian_signature'];
                    $path = parse_url($url, PHP_URL_PATH);
                    $relativePath = str_replace('/storage/', '', $path);

                    if (Storage::exists('public/' . $relativePath)) {
                        Storage::delete('public/' . $relativePath);
                    }
                    $tvet_scholarship->signature = uploadAvater($data['tvet']['guardian_signature'], 'tvet/signature/', $tvet_scholarship->tvet_applicant_id . uniqid());
                    $tvet_scholarship->save();
                }

                if (!empty($data['tvet']['signature']) && !Str::contains($data['tvet']['signature'], 'http')) {
                    $url = $data['tvet']['signature'];
                    $path = parse_url($url, PHP_URL_PATH);
                    $relativePath = str_replace('/storage/', '', $path);

                    if (Storage::exists('public/' . $relativePath)) {
                        Storage::delete('public/' . $relativePath);
                    }
                    $tvet_scholarship->guardian_signature = uploadAvater($data['tvet']['guardian_signature'], 'tvet/signature/', $tvet_scholarship->tvet_applicant_id . uniqid());
                    $tvet_scholarship->save();
                }

                // Check for null values in the updated model
                $isCompleted = true;
                foreach ($tvet_scholarship->getAttributes() as $key => $value) {
                    if (is_null($value)) {
                        $isCompleted = false;
                        break;
                    }
                }

                if ($isCompleted) {
                    TechnicalScreeningAdmissionScholarship::where('tvet_applicant_id', $tvet_applicant->id)->update(['is_completed' => 'yes']);
                    $tvet_applicant->form_submit_status = 'submitted';
                    $tvet_applicant->save();

                    return response()->json(['message' => "completed", "status" => true], 200);

                    // return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Client/Index");
                    // redirect(route('learners_enrollment.technical_screening_test.client.index'));
                }

                return response()->json(['message' => "Saved Successfully", "status" => true], 200);
            } else {
                return response()->json(['message' => "Scholarship Form Id Not Found", "status" => false], 404);
            }
        } catch (\Exception $th) {
            return response()->json(['message' => $th->getMessage(), "status" => false], 500);
        }
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $applicant_id
     * @return void
     */
    public function printScreeningFrom(Request $request, $applicant_id)
    {
        $applicant = ScreeningTestApplicant::with(['user', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'admitted_school', 'prev_school', 'admission', 'prev_school_lga'])->where('id', $applicant_id)->firstOrFail();
        //if Authenticated user is a student ensure that the application belong to the user
        if ($request->user()->user_type_id == 4 && $applicant->user_id != $request->user()->id) {
            return abort(403, 'You are not autorize to access this resource');
        }

        return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Client/PrintFrom", ['applicant' => $applicant]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $applicant_id
     * @return void
     */
    public function reverseFormSubmission(Request $request, $applicant_id)
    {
        $applicant = ScreeningTestApplicant::where('id', $applicant_id)->firstOrFail();
        //if Authenticated user is a student ensure that the application belong to the user
        if ($request->user()->user_type_id == 4 && $applicant->user_id != $request->user()->id) {
            return abort(403, 'You are not autorize to access this resource');
        }
        $applicant->form_submit_status = 'pending';
        $applicant->save();

        return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Client/PrintFrom", ['applicant' => $applicant]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $applicant_id
     * @return void
     */
    public function printAdmissionLetter(Request $request, $applicant_id)
    {

        $applicant = ScreeningTestApplicant::with(['user', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'admitted_school', 'prev_school', 'admission', 'prev_school_lga', 'trade','subject'])
            ->where('id', $applicant_id)->firstOrFail();
        //if Authenticated user is a student ensure that the application belong to the user
        // if ($request->user()->user_type_id == 4 && $applicant->user_id != $request->user()->id) {
        //     return abort(403, 'You are not autorize to access this resource');
        // }

        // if ($applicant->form_approve_status != 'approved') {
        //     // return response()->json(['status' => false, 'message' => '']);
        //     return abort(403, 'Sorry action can not be completed. Your application is yet to be approved by the ministry. Kindly contact the ministry with the copy of your application from and last school result');
        // }

        // if ($applicant->admitted_school_id < 1) {
        //     return abort(403, ' You are not admitted');
        // }

        // $admission_payment = AdmissionPayment::where('admission_id', $applicant->admission_id)
        //     ->join('payment_schedules', 'payment_schedules.id', 'admission_payments.payment_schedule_id')
        //     ->join('payment_names', 'payment_names.id', 'payment_schedules.payment_name_id')
        //     ->where('payment_names.code', 'scr_tech_fee')
        //     ->first();

        // if (empty($admission_payment)) {
        //     return response()->json(['message' => "Admssion Payment Tech Fee not set"], 500);
        // }




        // $transaction = NewTransaction::where([
        //     'status' => 'approved',
        //     'payment_schedule_id' => $admission_payment->payment_schedule_id,
        //     'paid_for' => $applicant->user_id
        // ])->first();

        // if (empty($transaction)) {

        //     #create a record in the transaction table
        //     $batch_id = Str::random(12) . time();
        //     $payment_schedule = PaymentSchedule::with(['payment_name', 'payment_gateway', 'payment_revenue'])->where('id', $admission_payment->payment_schedule_id)->first()->toArray();


        //     $transaction_reference_id = Str::random(12) . time();

        //     NewTransaction::create([
        //         'transaction_reference_id' => $transaction_reference_id,
        //         'user_id' => Auth::id(),
        //         'paid_for' => Auth::id(),
        //         'expected_amount' => $payment_schedule['amount'],
        //         'transaction_date' => Carbon::now(),
        //         'batch_id' => $batch_id,
        //         'payment_schedule_id' => $admission_payment->payment_schedule_id
        //     ]);
        //     $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);

        //     $data = [];
        //     $data['request_id'] =  $batch_id;
        //     $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
        //     $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
        //     $data['customer_id'] = Auth::user()->id;
        //     $data['amount'] = $payment_schedule['amount'];
        //     $data['customer_fname'] = Auth::user()->fname;
        //     $data['customer_lname'] = Auth::user()->lname;
        //     $data['pay_type'] = $payment_schedule['payment_name']['name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'];
        //     $data['public_key'] = $payment_schedule['payment_gateway']['public_key'];
        //     $data['private_key'] = $payment_schedule['payment_gateway']['private_key'];
        //     $data['schedule'] = $payment_schedule;
        //     $data['merchant_id'] = $payment_schedule['payment_gateway']['merchant_id'];
        //     $data['fee_bearer'] = 'merchant';
        //     $data['school_rev_code'] = $payment_schedule['payment_revenue']['revenue_code'];
        //     $data['school_key'] = $payment_schedule['payment_gateway']['merchant_id'];
        //     $data['application_id'] = $request->id;
        //     $data['callback_url'] = config('bpms.url.ogmoest_callback') . "leaners_enrollment/bece/payment/callback";
        //     $data['hash_type'] = 'sha256';
        //     $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";


        //     $data['hash_string'] = "request_id={$data['request_id']}"
        //         . "&callback_url={$data['callback_url']}"
        //         . "&customer_email={$data['customer_email']}"
        //         . "&customer_phone={$data['customer_email']}"
        //         . "&customer_first_name={$data['customer_fname']}"
        //         . "&customer_first_name={$data['customer_lname']}"
        //         . "&public-key={$data['public_key']}";
        //     $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);
        //     return Inertia::render('LearnersEnrollment/Pay', ['data' => $data]);
        //     dd('Student is yet to pay for result!!!');
        // }




        $applicant->formatted_date = Carbon::parse($applicant->exam_date_and_time)->format('l, jS F, Y');
        // dd()
        $data = ['applicant' => $applicant];
        $pdf = PDF::loadView('tvet_admission_letter', $data);
        return $pdf->stream("{$applicant->form_number} tvet_admission_letter.pdf");
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $applicant_id
     * @return void
     */
    public function changeSchool(Request $request, $applicant_id)
    {

        $applicant = ScreeningTestApplicant::with([
            'user',
            'school_choice_one',
            'school_choice_two',
            'school_choice_three',
            'admitted_school',
            'prev_school',
            'admission',
            'prev_school_lga'
        ])->where('id', $applicant_id)->firstOrFail();


        //if Authenticated user is a student ensure that the application belong to the user
        if ($request->user()->user_type_id == 4 && $applicant->user_id != $request->user()->id) {
            return abort(403, 'You are not autorize to access this resource');
        }


        if ($applicant->form_approve_status != 'approved') {
            return response()->json(['status' => false, 'message' => 'Sorry action can not be completed. Your application is yet to be approved by the ministry. Kindly contact the ministry with the copy of your application from and last school result']);
        }
        try {

            $ascof = AdmissionSchoolCutOff::join('admissions as a', 'admission_school_cut_offs.admission_id', 'a.id')
                ->join('placement_quotas as pq', function ($join) {
                    $join->on('pq.school_id', '=', 'admission_school_cut_offs.school_id')->on('pq.session_id', '=', 'a.session_id');
                })
                ->join('schools as s', 's.id', '=', 'admission_school_cut_offs.school_id')
                ->leftJoin('screening_test_applicants as sta', function ($join) use ($request) {
                    $join->on('sta.admission_id', '=', 'a.id')
                        ->where(function ($query) use ($request) {
                            $query->where('sta.sch_choice_one', $request->new_school_id)
                                ->orWhere('sta.admitted_school_id', $request->new_school_id);
                        });

                    // ->on('sta.sch_choice_one', '=', 'admission_school_cut_offs.school_id')
                    // ->orOn('sta.admitted_school_id', '=', 'admission_school_cut_offs.school_id');
                })
                ->select(DB::raw('admission_school_cut_offs.admission_id, admission_school_cut_offs.cutoff, admission_school_cut_offs.school_id, state_lga_id,pq.quota, SUM(CASE WHEN sta.ce_score >= admission_school_cut_offs.cutoff  AND sta.admitted_school_id = admission_school_cut_offs.school_id   THEN 1 ELSE 0 END) tot_admitted'))
                ->where('admission_school_cut_offs.admission_id', $applicant->admission_id)
                ->where('admission_school_cut_offs.school_id', $request->new_school_id)
                ->groupBy('admission_school_cut_offs.school_id')
                ->first();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
        if ($applicant->ce_score >= $ascof->cutoff &&  $ascof->tot_admitted <= $ascof->quota) {

            if (empty($applicant->user->userid)) {
                Student::updateOrCreate(
                    ['user_id' => $applicant->user_id],
                    [
                        'entry_session_id' => $applicant->admission->session_id,
                        'status' => 'active',
                        'school_id' => $request->new_school_id
                    ]
                );
                // $applicant->prev_sch_lga_id = $ascof->state_lga_id;
                // $applicant->prev_sch_id = $ascof->school_id;

                ScreeningTestApplicantPlacement::updateOrCreate(
                    [
                        'user_id' => $applicant->user_id,
                        'admission_id' => $ascof->admission_id
                    ],
                    [
                        'prev_school_id' => $ascof->school_id,
                        'school_placed' => $ascof->school_id,
                    ]
                );
            } else {
                Student::updateOrCreate(
                    ['user_id' => $applicant->user_id],
                    [
                        'status' => 'active',
                        'school_id' => $request->new_school_id
                    ]
                );

                ScreeningTestApplicantPlacement::updateOrCreate(
                    [
                        'user_id' => $applicant->user_id,
                        'admission_id' => $ascof->admission_id
                    ],
                    [
                        'prev_school_id' => $applicant->prev_sch_id,
                        'school_placed' => $ascof->school_id,
                    ]
                );
            }
            // $applicant->sch_choice_one = $request->new_school_id;
            $applicant->admitted_school_id = $request->new_school_id;
            $applicant->save();
        } else {
            return response()->json(['status' => false, 'message' => 'Sorry action can not be completed. Either the selected school has reach her quota or you did not meet the school cutoff mark']);
        }

        return response()->json(['status' => true, 'message' => 'school change successfull']);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function reportPage(Request $request)
    {
        return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Admin/Report/Index");
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function manageApplicantPage(Request $request)
    {

        return Inertia::render("LearnersEnrollment/TechnicalScreeningTest/Admin/Manage/Index");
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function reverseApplication(Request $request)
    {
        ScreeningTestApplicant::where('id', $request->id)->update([
            'form_submit_status' => 'pending'
        ]);
        return response()->json(['message' => 'Operation Successful'], 200);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getAllApplicants(Request $request)
    {

        $applicants = ScreeningTestApplicant::with(['user', 'school_choice_one',  'admitted_school', 'admission', 'prev_school']);
        if ($request->has('filters')) {
            if ($request->input('filters.admission_id') > 0) {
                $applicants->where('admission_id', $request->input('filters.admission_id'));
            } else {
                $applicants->where('admission_id', -1);
            }

            if ($request->has('filters.form_number') && !empty($request->input('filters.form_number'))) {
                $applicants->whereHas('user', function ($query) use ($request) {
                    $query->where('userid',  'like', '%' . $request->input('filters.form_number') . '%')
                        ->orWhere('lname',  'like', '%' . $request->input('filters.form_number') . '%')
                        ->orWhere('mname',  'like', '%' . $request->input('filters.form_number') . '%')
                        ->orWhere('fname',  'like', '%' . $request->input('filters.form_number') . '%');
                });
                $applicants->orWhere('form_number', $request->input('filters.form_number'));
            }
        }

        // $applicants->where('form_submit_status', 'submitted');

        return response()->json(['status' => true, 'data' => $applicants->orderBy('form_number')->paginate(20)]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getAllApplicantsOutsideState(Request $request)
    {
        // dd($request->input('filters.form_number'));
        $applicants = ScreeningTestApplicant::with(['user', 'school_choice_one',  'admitted_school', 'admission', 'prev_school'])
            ->whereNull('prev_sch_id')
            ->where('form_submit_status', 'submitted');

        if ($request->has('filters')) {
            if ($request->input('filters.admission_id') > 0) {
                $applicants->where('admission_id', $request->input('filters.admission_id'));
            } else {
                $applicants->where('admission_id', -1);
            }

            if ($request->has('filters.form_number') && !empty($request->input('filters.form_number'))) {
                $applicants->whereHas('user', function ($query) use ($request) {
                    $query->where('userid',  'like', '%' . $request->input('filters.form_number') . '%')
                        ->orWhere('lname',  'like', '%' . $request->input('filters.form_number') . '%')
                        ->orWhere('mname',  'like', '%' . $request->input('filters.form_number') . '%')
                        ->orWhere('fname',  'like', '%' . $request->input('filters.form_number') . '%');
                });
                $applicants->orWhere('form_number', $request->input('filters.form_number'));
            }
            if ($request->has('filters.status') && !empty($request->input('filters.status'))) {
                $applicants->where('form_approve_status', $request->input('filters.status'));
            }
        }

        $applicants->orderBy('form_approve_status', 'desc');


        return response()->json(['status' => true, 'data' => $applicants->paginate(20)]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function approveApplicant(Request $request, $applicant_id)
    {
        $applicant = ScreeningTestApplicant::where('id', $applicant_id)->firstOrFail();
        $applicant->form_approve_status = 'approved';
        $applicant->save();

        $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
            " approved the application for " . $applicant->fname . ' ' . $applicant->mname . ' ' . $applicant->lname;

        activity()->log($messg);


        return response()->json(['status' => true, 'data' => $applicant]);
    }


    public function getNameResemblance(Request $request, $applicant_id)
    {
        $applicant = ScreeningTestApplicant::with('user')->where('id', $applicant_id)->firstOrFail();
        $users = studentNameResemblance($applicant->user->fname, $applicant->user->lname, $applicant->user->mname);

        return response()->json(['status' => true, 'data' => $users]);
    }

    public function mergeStudent(Request $request, $applicant_id)
    {
        $applicant = ScreeningTestApplicant::with('user')->where('id', $applicant_id)->firstOrFail();

        NewTransaction::where('user_id', $applicant->user_id)->update([
            'user_id' => $request->user_id
        ]);

        $applicant->user_id = $request->user_id;
        $applicant->save();

        $old_user = $applicant->user;
        $new_user = User::find($request->user_id);

        $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
            " merged the student from " . $old_user->fname . ' ' . $old_user->mname . ' ' . $old_user->lname .
            " to " . $new_user->fname . ' ' . $new_user->mname . ' ' . $new_user->lname;

        activity()->log($messg);

        return response()->json(['status' => true, 'data' => $applicant]);
    }


    public function getAnalytics(Request $request, $admission_id)
    {
        $data = DB::select("SELECT
        COUNT(stap.id) AS tot,
        SUM(CASE WHEN u.sex = 'male' THEN 1 ELSE 0 END) AS tot_male,
        SUM(CASE WHEN u.sex = 'female' THEN 1 ELSE 0 END) AS tot_female,
        SUM(CASE WHEN u.sex = 'female' OR u.sex = 'male' THEN 1 ELSE 0 END) AS f_tot,

        SUM(CASE WHEN s.school_category = 'public' AND (u.sex = 'male' OR u.sex = 'female') THEN 1 ELSE 0 END) AS tot_pub,
        SUM(CASE WHEN u.sex = 'male' AND s.school_category = 'public' THEN 1 ELSE 0 END) AS tot_pub_male,
        SUM(CASE WHEN u.sex = 'female' AND s.school_category = 'public' THEN 1 ELSE 0 END) AS tot_pub_female,

        SUM(CASE WHEN s.school_category = 'private' AND (u.sex = 'male' OR u.sex = 'female') THEN 1 ELSE 0 END) AS tot_priv,
        SUM(CASE WHEN u.sex = 'male' AND s.school_category = 'private' THEN 1 ELSE 0 END) AS tot_priv_male,
        SUM(CASE WHEN u.sex = 'female' AND s.school_category = 'private' THEN 1 ELSE 0 END) AS tot_priv_female,

        SUM(CASE WHEN stap.prev_sch_id IS NULL AND (u.sex = 'male' OR u.sex = 'female') THEN 1 ELSE 0 END) AS tot_out,
        SUM(CASE WHEN u.sex = 'male' AND stap.prev_sch_id IS NULL THEN 1 ELSE 0 END) AS tot_out_male,
        SUM(CASE WHEN u.sex = 'female' AND stap.prev_sch_id IS NULL THEN 1 ELSE 0 END) AS tot_out_female

        FROM screening_test_applicants stap
        JOIN users u ON stap.user_id = u.id
        LEFT JOIN schools s ON s.id = stap.prev_sch_id
        WHERE stap.admission_id = $admission_id GROUP BY stap.admission_id");
        // WHERE stap.form_submit_status = 'submitted' AND


        return response()->json(['status' => true, 'data' => $data[0]]);
    }

    public function getDuplicateApplicantsforScreeningTest(Request $request)
    {
        $subQuery = DB::table('screening_test_applicants')
            ->select('form_number')
            ->groupBy('form_number')
            ->havingRaw('COUNT(*) > 1');

        $uniqueApplicants = ScreeningTestApplicant::select('id', 'form_number')
            ->whereIn('form_number', $subQuery)
            ->where('admission_id', 31)
            ->groupBy('form_number')
            ->get();


        DB::beginTransaction();
        try {
            foreach ($uniqueApplicants as $value) {
                $adm = Admission::where('id', 31)->first();
                $app_num = $adm->app_counter + 1;
                $newApplicantNumber = 'ST_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT);
                $existedApplicant = ScreeningTestApplicant::where('form_number',  $newApplicantNumber)->first();

                if (is_null($existedApplicant)) {
                    ScreeningTestApplicant::where('id', $value->id)->update([
                        'old_form_number' => $value->form_number,
                        'form_number' => $newApplicantNumber,
                        'form_submit_status' => 'submitted',
                    ]);
                }


                $adm->app_counter = $app_num;
                $adm->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        return $uniqueApplicants;
    }
}
