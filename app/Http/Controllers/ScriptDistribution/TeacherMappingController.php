<?php

namespace App\Http\Controllers\ScriptDistribution;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\AdmissionBeceResult;
use App\Models\Bece;
use App\Models\BeceExamResult;
use App\Models\NewBece;
use App\Models\NewBeceExamResult;
use App\Models\School;
use App\Models\Session;
use App\Models\SpaScriptDistribution;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use function PHPUnit\Framework\isEmpty;

class TeacherMappingController extends Controller
{
    public function index()
    {
        return Inertia::render('ScriptDistribution/teacher_listing/Index');
    }
    public function get_allocated_subjects(Request $request)
    {
        $teacher = auth()->user()->id;
        $mappedSub = SpaScriptDistribution::select('*')->where(['session_id' => $request->input("filters.ses_id"), 'mapped_teacher_id' => $teacher, 'allocated_sch_id' => $request->input("filters.Allocated_sch_id")])->with('spaSubjects')->get();

        $fetchedMappedSub = [];
        if ($mappedSub != null) {
            foreach ($mappedSub as $key => $value) {
                if ($value['mapped_teacher_id'] == $teacher) {
                    $fetchedMappedSub[] = ['subject_id' => $value['subject_id'], 'sub_name' => $value['spaSubjects']['subject_name']];
                }
            }
        }
        return response()->json(['status' => true, 'data' => $fetchedMappedSub]);
    }
    public function get_allocated_schools(Request $request)
    {
        $teacher = auth()->user()->id;
        // $teacherSchool =auth()->user()->teacher->school_id;
        $mappedSchs = SpaScriptDistribution::select('*')
            ->where(['session_id' => $request->input("filters.ses_id"), 'mapped_teacher_id' => $teacher])
            ->groupBy('allocated_sch_id')
            ->with('zeoSchools')
            ->get();

        $fetchedMappedSch = [];
        if ($mappedSchs != null) {
            foreach ($mappedSchs as $key => $value) {
                if ($value['mapped_teacher_id'] == $teacher) {
                    $fetchedMappedSch[] = ['school_id' => $value['allocated_sch_id'], 'sch_name' => $value['zeoSchools']['school_name']];
                }
            }
        }
        return response()->json(['status' => true, 'data' => $fetchedMappedSch]);
    }


    public function get_reg_bece_sub_std(Request $request)
    {
        $subject_id = $request->filters['Allocated_sub_id'];
        $student_list = NewBece::join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->join('new_bece_exam_results as ber', 'ber.bece_id', 'new_beces.id')
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->where([
                'admissions.session_id' => $request->input("filters.ses_id"),
                'form_submit_status' => "completed",
                'subject_id' => $subject_id,
                'prev_sch_id' => $request->input("filters.Allocated_sch_id")
            ])
            ->select('u.fname', 'u.mname', 'u.lname', 'new_beces.applicant_number', 'ber.*')->orderBy('u.lname', 'ASC')
            ->paginate(20);

        //Student List without pagination for Result upload
        $student_list_for_download = NewBece::join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->join('new_bece_exam_results as ber', 'ber.bece_id', 'new_beces.id')
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->where([
                'admissions.session_id' => $request->input("filters.ses_id"),
                'form_submit_status' => "completed",
                'subject_id' => $subject_id,
                'prev_sch_id' => $request->input("filters.Allocated_sch_id")
            ])
            ->select('u.fname', 'u.mname', 'u.sex', 'u.lname', 'new_beces.applicant_number', 'ber.*')->orderBy('u.lname', 'ASC')
            ->get();
        return response()->json(['status' => true, 'data' => $student_list, 'for_download' => $student_list_for_download]);
    }

    public function get_reg_sub_std(Request $request)
    {
        $subject_id = $request->filters['Allocated_sub_id'];
        $student_list = Bece::join('admissions', 'admissions.id', 'bece.admission_id')
            ->join('bece_exam_results as ber', 'ber.bece_id', 'bece.id')
            ->where([
                'admissions.session_id' => $request->input("filters.ses_id"),
                'form_submit_status' => "completed",
                'subject_id' => $subject_id,
                'prev_sch_id' => $request->input("filters.Allocated_sch_id")
            ])
            ->select('bece.fname', 'bece.mname', 'bece.lname', 'bece.applicant_number', 'ber.*')->orderBy('bece.lname', 'ASC')
            ->paginate(20);

        //Student List without pagination for Result upload
        $student_list_for_download = Bece::join('admissions', 'admissions.id', 'bece.admission_id')
            ->join('bece_exam_results as ber', 'ber.bece_id', 'bece.id')
            ->where([
                'admissions.session_id' => $request->input("filters.ses_id"),
                'form_submit_status' => "completed",
                'subject_id' => $subject_id,
                'prev_sch_id' => $request->input("filters.Allocated_sch_id")
            ])
            ->select('bece.fname', 'bece.mname', 'bece.gender', 'bece.lname', 'bece.applicant_number', 'ber.*')->orderBy('bece.lname', 'ASC')
            ->get();
        return response()->json(['status' => true, 'data' => $student_list, 'for_download' => $student_list_for_download]);
    }


    public function delete_bece_score(Request $request)
    {
        $subjectId = $request->filters['Allocated_sub_id'];
        $delete_scores = NewBeceExamResult::firstOrNew(['bece_id' => $request->id, 'subject_id' => $subjectId]);
        $delete_scores->Exam2 = null;
        $delete_scores->save();
        if ($delete_scores) {
            $subjects = Subject::where('id', $subjectId)->first()->subject_name;
            $student = NewBece::where('id', $request->id)->first();
            $student_name = $student->fname . " " . $student->mname . " " . $student->lname;
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname . " removed " . $subjects . " score for " . $student_name;
            activity()->log($messg);
        }
        return response('Score deleted Successfully', 200);
    }
    public function delete_score(Request $request)
    {
        $subjectId = $request->filters['Allocated_sub_id'];
        $delete_scores = BeceExamResult::firstOrNew(['bece_id' => $request->id, 'subject_id' => $subjectId]);
        $delete_scores->Exam2 = null;
        $delete_scores->save();
        if ($delete_scores) {
            $subjects = Subject::where('id', $subjectId)->first()->subject_name;
            $student = Bece::where('id', $request->id)->first();
            $student_name = $student->fname . " " . $student->mname . " " . $student->lname;
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname . " removed " . $subjects . " score for " . $student_name;
            activity()->log($messg);
        }
        return response('Score deleted Successfully', 200);
    }
    public function add_bece_score(Request $request)
    {
        $subjectId = $request->filters['Allocated_sub_id'];
        $session_id = $request->filters['ses_id'];

        if ($request->details != '') {
            $upload_scores = NewBeceExamResult::firstOrNew(['bece_id' => $request->user_id, 'subject_id' => $subjectId]);
            $upload_scores->Exam2 = (int)$request->details;
            $check_exam2_value = NewBeceExamResult::join('admissions', 'admissions.id', 'admission_id')
                ->where([
                    'bece_id' => $request->user_id,
                    'subject_id' => $subjectId,
                    'admissions.session_id' => $session_id
                ])->first()->Exam1;
            if ($check_exam2_value != 0 || $check_exam2_value != null) {
                $upload_scores->exam_computed = (((int)$request->details + (int)$check_exam2_value) / 100) * 70;
            }
            $upload_scores->save();
            $this->insert_total_bece_score($request->user_id, $subjectId);
        }
        if ($upload_scores) {
            $subjects = Subject::where('id', $subjectId)->first()->subject_name;
            $student = NewBece::join('users', 'users.id', 'new_beces.user_id')->where('new_beces.id', $request->user_id)->first();
            $student_name = $student->fname . " " . $student->mname . " " . $student->lname;
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " updated " . $subjects . " score for " . $student_name . " to " . (int)$request->details;
            activity()->log($messg);
        }
        return response('Score Added Successfully', 200);
    }

    public function add_score(Request $request)
    {
        $subjectId = $request->filters['Allocated_sub_id'];
        $session_id = $request->filters['ses_id'];

        if ($request->details != '') {
            $upload_scores = BeceExamResult::firstOrNew(['bece_id' => $request->user_id, 'subject_id' => $subjectId]);
            $upload_scores->Exam2 = (int)$request->details;
            $check_exam2_value = BeceExamResult::join('admissions', 'admissions.id', 'admission_id')
                ->where([
                    'bece_id' => $request->user_id,
                    'subject_id' => $subjectId,
                    'admissions.session_id' => $session_id
                ])->first()->Exam1;
            if ($check_exam2_value != 0 || $check_exam2_value != null) {
                $upload_scores->exam_computed = (((int)$request->details + (int)$check_exam2_value) / 100) * 70;
            }
            $upload_scores->save();
            $this->insert_total_score($request->user_id, $subjectId);
        }
        if ($upload_scores) {
            $subjects = Subject::where('id', $subjectId)->first()->subject_name;
            $student = Bece::where('id', $request->user_id)->first();
            $student_name = $student->fname . " " . $student->mname . " " . $student->lname;
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " updated " . $subjects . " score for " . $student_name . " to " . (int)$request->details;
            activity()->log($messg);
        }
        return response('Score Added Successfully', 200);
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


    public function download_bece_result_sample(Request $request)
    {
        $allocatedSchool = $request->filters['Allocated_sch_id'];
        $allocatedSubject = $request->filters['Allocated_sub_id'];
        $session = $request->filters['ses_id'];
        $student_array = $request->backend_data;
        // return ($student_array);

        $schoolName = School::select('school_name')->where('id', $allocatedSchool)->first();
        $subjectName = Subject::select('subject_name')->where('id', $allocatedSubject)->first();
        $session = Session::select('session_name')->where('id', $session)->first();
        $session_name = $session->session_name;

        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();


        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!222#");

        $spreadsheet->getProperties()
            ->setCreator("Ogsera Bece Download Sheet")
            ->setLastModifiedBy("Admin")
            ->setTitle("Ogsera Bece Download Sheet")
            ->setSubject("school")
            ->setManager("8ukkjkii")
            ->setDescription("Download School result")
            ->setKeywords("office 2007 openxml School List ")
            ->setCategory("Uploadable format");


        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:A10', 'Olamideerdtfyghj');
        $sheet->getProtection()->setSheet(true);
        //unlocking Cells
        $spreadsheet->getActiveSheet()->getStyle('E11:E212')
            ->getProtection()
            ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


        $stylefontColorArray = array(
            'font'  => array(
                'bold'  => true,
                'color' => array('rgb' => 'FFFFFF'),
            )
        );

        $styleColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'f70000',
                ],
            )

        );
        $sheet->mergeCells('B1:M2');
        //Setting hidden data in Y and Z
        $sheet->getColumnDimension('Y')->setVisible(false);
        $sheet->getColumnDimension('Z')->setVisible(false);
        $sheet->setCellValue('Y1', $allocatedSchool);
        $sheet->setCellValue('Z1', $allocatedSubject);
        $sheet->setCellValue('Z2', $session_name);
        $sheet->getColumnDimension('AA')->setVisible(false);



        $sheet->setCellValue('B1', "OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA");
        $sheet->getStyle('B1:B3')->getFont()->setBold(true);
        $sheet->getRowDimension('1')->setRowHeight(20);


        $sheet->mergeCells('A1:M1');
        $sheet->getStyle('A1:M1')->getFont()->setSize(14);
        $sheet->setCellValue('A1', strtoupper(" Kindly Upload the same sample of the Excel sheet you downloaded for the same class.  "));
        $sheet->getStyle('A1:M1')->getFont()->setBold(true);
        $sheet->getStyle('A1:M1')->applyFromArray($styleColorArray);
        $sheet->getStyle('A1:M1')->applyFromArray($stylefontColorArray);

        $sheet->mergeCells('A8:M8');
        $sheet->setCellValue('A8', strtoupper("Please note that you have only downloaded for 200 students, redownload if there are more students that you are yet to upload for"));
        $sheet->getStyle('A8:M8')->getFont()->setBold(true);
        $sheet->getStyle('A8:M8')->applyFromArray($styleColorArray);
        $sheet->getStyle('A8:M8')->applyFromArray($stylefontColorArray);


        // $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

        $sheet->mergeCells('A2:M2');
        $sheet->getStyle('A2:M2')->getFont()->setSize(14);
        $sheet->setCellValue('A2', strtoupper(" Result Upload for  " . $schoolName['school_name']));
        $sheet->getStyle('A2:M2')->getFont()->setBold(true);
        // $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

        $sheet->mergeCells('A3:M3');
        $sheet->getStyle('A3:M3')->getFont()->setSize(12);
        $sheet->setCellValue('A3', strtoupper(" Subject:  " . $subjectName['subject_name']));
        $sheet->getStyle('A3')->getFont()->setBold(true);

        $sheet->mergeCells('A4:M4');
        $sheet->getStyle('A4:M4')->getFont()->setSize(12);
        $sheet->setCellValue('A4', strtoupper(" Session:  " . $session['session_name']));
        $sheet->getStyle('A4')->getFont()->setBold(true);

        $sheet->mergeCells('A5:M5');
        $sheet->getStyle('A5:M5')->getFont()->setSize(12);
        $sheet->setCellValue('A5', strtoupper(" Programme: Junior Secondary"));
        $sheet->getStyle('A5')->getFont()->setBold(true);

        $sheet->mergeCells('A6:M6');
        $sheet->getStyle('A6:M6')->getFont()->setSize(12);
        $sheet->setCellValue('A6', strtoupper(" Class: JSS 3"));
        $sheet->getStyle('A6')->getFont()->setBold(true);

        $sheet->mergeCells('A7:M7');
        $sheet->getStyle('A7:M7')->getFont()->setSize(12);
        $sheet->setCellValue('A7', strtoupper(" Category: Bece Exam"));
        $sheet->getStyle('A7')->getFont()->setBold(true);

        $sheet->getStyle('A10:M10')->getFont()->setSize(12);
        $sheet->setCellValue('A10', strtoupper("#"));
        $sheet->getStyle('A10')->getFont()->setBold(true);

        $sheet->setCellValue('B10', strtoupper("Student ID"));
        $sheet->getStyle('B10')->getFont()->setBold(true);

        $sheet->setCellValue('C10', strtoupper("FULL NAME"));
        $sheet->getStyle('C10')->getFont()->setBold(true);

        $sheet->setCellValue('D10', strtoupper("Gender"));
        $sheet->getStyle('D10')->getFont()->setBold(true);

        $sheet->setCellValue('E10', strtoupper("Score"));
        $sheet->getStyle('E10')->getFont()->setBold(true);

        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(20);
        $sheet->getColumnDimension('C')->setWidth(40);
        $sheet->getColumnDimension('D')->setWidth(12);



        $studentDetail = [];
        foreach ($student_array as $key => $value) {
            if ($value["Exam2"] == null) {
                $fullname = $value['lname'] . ' ' . $value['fname'] . ' ' . $value['mname'];
                $studentDetail[] = ['fullname' => $fullname, 'gender' => $value['sex'], 'applicant_id' => $value['applicant_number'], 'id' => $value['bece_id']];
            }
        }

        $row = 11;
        foreach ($studentDetail as $key => $value) {
            //restricting the students download to 200
            if ($key <= 1000) {
                $sheet->setCellValue('A' . $row, $key + 1);
                $sheet->setCellValue('B' . $row, $value['applicant_id']);
                $sheet->setCellValue('C' . $row, $value['fullname']);
                $sheet->setCellValue('D' . $row, $value['gender']);
                $sheet->getStyle('B11')->getAlignment()->setVertical('center');
                $sheet->getColumnDimension('Z')->setVisible(false);
                $sheet->setCellValue('AA' . $row, $value['id']);

                // ************************************************************************
                //RESTRICTING sCORE TO BETWEEN 0 AND 40
                $validation = $sheet->getCell('E' . $row)->getDataValidation();

                // $validation = $sheet->getCellByColumnAndRow(5, $row)->getDataValidation();
                $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_WHOLE);
                $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
                $validation->setAllowBlank(true);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Input error');
                $validation->setError('Number is not allowed!');
                $validation->setPromptTitle('Allowed input');
                $validation->setPrompt('Only numbers between 0 and 40 are allowed.');
                $validation->setFormula1(0);
                $validation->setFormula2(40);
                // ************************************************************************
                $row++;
            }
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }
    
    public function upload_bece_result(Request $request)
    {
        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

        $spreadsheet = IOFactory::load($request->file('file'));
        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $session = $sheet->getCell('Z2')->getValue();
        $session_id = Session::where('session_name', $session)->first()->id;
        // $session = json_decode($session, true);
        $allocatedSubject = $sheet->getCell('Z1')->getValue();
        $allocatedSchool = $sheet->getCell('Y1')->getValue();

        $response = [];
        $status_code = 200;
        for ($row = 11; $row <= $highestRow; $row++) {
            $beceId = (string) $sheet->getCellByColumnAndRow(27, $row)->getValue();
            $score = (string) $sheet->getCellByColumnAndRow(5, $row)->getValue();
            
            if ($score != '') {
                // $admission_id = Admission::select('id')->where('apptype_id',2)->orderBy('id','desc')->first();
                // $admission_id = $admission_id->id;
                $upload_scores = NewBeceExamResult::firstOrNew(['new_bece_exam_results.bece_id' => $beceId, 'new_bece_exam_results.subject_id' => $allocatedSubject]);
                // $upload_scores = NewBeceExamResult::join('admissions', 'admissions.id','bece_exam_results.admission_id')
                // ->firstOrNew(['bece_exam_results.bece_id'=> $beceId, 'bece_exam_results.subject_id' => $allocatedSubject,'admissions.session_id'=>$session_id]);
                // dd($score);
                $upload_scores->Exam2 = $score;
                $check_exam2_value = NewBeceExamResult::where(['bece_id' => $beceId, 'subject_id' => $allocatedSubject])->first()->Exam1;
                if ($check_exam2_value != 0 || $check_exam2_value != null) {
                    $upload_scores->exam_computed = (((int)$score + (int)$check_exam2_value) / 100) * 70;
                }
                $upload_scores->save();
                $this->insert_total_bece_score($beceId, $allocatedSubject);
                if ($upload_scores) {
                    $subjects = Subject::where('id', $allocatedSubject)->first()->subject_name;
                    $student = NewBece::with('user')->where('id', $beceId)->first();
                    $student_name = $student->user->fname . " " . $student->user->mname . " " . $student->user->lname;


                    $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                        " uploaded " . $score . " as " . $subjects . " bece score for " . $student_name;
                    activity()->log($messg);
                }
            }
        }
        return response()->json($response, $status_code);
    }

    public function upload_result(Request $request)
    {
        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

        $spreadsheet = IOFactory::load($request->file('file'));
        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $session = $sheet->getCell('Z2')->getValue();
        $session_id = Session::where('session_name', $session)->first()->id;
        // $session = json_decode($session, true);
        $allocatedSubject = $sheet->getCell('Z1')->getValue();
        $allocatedSchool = $sheet->getCell('Y1')->getValue();

        $response = [];
        $status_code = 200;
        for ($row = 11; $row <= $highestRow; $row++) {
            $beceId = (string) $sheet->getCellByColumnAndRow(27, $row)->getValue();
            $score = (string) $sheet->getCellByColumnAndRow(5, $row)->getValue();
            if ($score != '') {
                // $admission_id = Admission::select('id')->where('apptype_id',2)->orderBy('id','desc')->first();
                // $admission_id = $admission_id->id;
                $upload_scores = BeceExamResult::firstOrNew(['bece_exam_results.bece_id' => $beceId, 'bece_exam_results.subject_id' => $allocatedSubject]);
                // $upload_scores = BeceExamResult::join('admissions', 'admissions.id','bece_exam_results.admission_id')
                // ->firstOrNew(['bece_exam_results.bece_id'=> $beceId, 'bece_exam_results.subject_id' => $allocatedSubject,'admissions.session_id'=>$session_id]);
                // dd($score);
                $upload_scores->Exam2 = $score;
                $check_exam2_value = BeceExamResult::where(['bece_id' => $beceId, 'subject_id' => $allocatedSubject])->first()->Exam1;
                if ($check_exam2_value != 0 || $check_exam2_value != null) {
                    $upload_scores->exam_computed = (((int)$score + (int)$check_exam2_value) / 100) * 70;
                }
                $upload_scores->save();
                $this->insert_total_score($beceId, $allocatedSubject);
                if ($upload_scores) {
                    $subjects = Subject::where('id', $allocatedSubject)->first()->subject_name;
                    $student = Bece::where('id', $beceId)->first();
                    $student_name = $student->fname . " " . $student->mname . " " . $student->lname;
                    $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                        " uploaded " . $score . " as " . $subjects . " bece score for " . $student_name;
                    activity()->log($messg);
                }
            }
        }
        return response()->json($response, $status_code);
    }
}
