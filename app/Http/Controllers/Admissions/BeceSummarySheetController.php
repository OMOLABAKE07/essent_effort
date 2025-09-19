<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Bece;
use App\Models\BeceExamResult;
use App\Models\BeceResultGrade;
use App\Models\Classes;
use App\Models\ResultGrade;
use App\Models\School;
use App\Models\StateLga;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
class BeceSummarySheetController extends Controller
{
    // ----------------------------------------------------------
    ### BECE SumarySheet ##
// ----------------------------------------------------------
    public function summarysheet()
    {
        return Inertia::render('Admission/Applicants/BECE/SummarySheet/SummarySheet');
    }
    public function fetch_summarysheet_data(Request $request)
    {
        $lga = $request->lga;
        $school_id = $request->school_id;
        $subject=Subject::where('division_id',4)->select('subject_name','id as subject_id')
        ->get()->toArray();
        // return $subject;
      
        $grades = BeceResultGrade::join('admissions','admissions.id', 'bece_result_grades.admission_id')
        ->select('bece_result_grades.admission_id','bece_result_grades.grade','bece_result_grades.max_score','bece_result_grades.min_score')
        ->where('admissions.session_id',$request->session_id)->without('amdissions')->get();
        // return $grades;
        
        foreach ($subject as $key => $sub) {
            $results=['A'=>0,'B'=>0,'C'=>0,'D'=>0,'E'=>0,'F'=>0];
            // $beceExamResult = $this->fetch_result_for_subjects($school_id,$request->session_id,$sub['subject_id'],$lga);
            $total = 0;
            $beceExamResult = BeceExamResult::select(
                'bece_exam_results.total_score','bece_exam_results.subject_id',
                'bece_exam_results.admission_id'
            )
            ->join('bece','bece.id','bece_exam_results.bece_id')
            ->join('admissions','admissions.id', 'bece_exam_results.admission_id')
            ->join('schools as sch','sch.id', 'bece.prev_sch_id')
            ->where(
                [
                    'admissions.session_id'=>$request->session_id,
                    'bece_exam_results.subject_id'=>$sub['subject_id']
                ]);

                if(!is_null($request->school_id)) {
                    $beceExamResult->where('bece.prev_sch_id', $request->school_id);
                }
    
                if(!is_null($request->lga)) {
                    $beceExamResult->where('sch.state_lga_id', $request->lga);
                }
    
                if(!is_null($request->school_category)) {
                    $beceExamResult->where('sch.school_category', $request->school_category);
                }
    
                if(!is_null($request->school_type)) {
                    $beceExamResult->where('sch.school_type_id', $request->school_type);
                }
            foreach ($beceExamResult->get() as $key1 => $value) {
                $grade_subj =  getBeceGrade($value['total_score'], $value['admission_id'], 'grade');
                
                if($grade_subj !='-'){
                    $results[$grade_subj]+=1;
                    $total+=1;
                }
            }
            $subject[$key]['result']=$results;
            $subject[$key]['result']['total']=$total;
        }
        return response()->json(['status' => true, 'grades' => $grades, 'subject'=> $subject]);
    }

    public function summary_excel(Request $request)
    {
        $lga = $request->filters['lga'];
        $session_id = $request->filters['session_id'];
        $school_id = $request->filters['school_id'];
        $category = $request->filters['school_category'];
        $schType = $request->filters['school_type'];
        $subject = $request->backend_data["subject"];
        $grades = $request->backend_data["grades"];

        $checkLGA =['lganame'=>'Not Seclected'];
        $checkSch =['school_name'=>'Not Seclected'];
        $checkCat =['school_category'=>'Not Seclected'];

        if($request->filters['lga']!=null){
            $checkLGA = StateLga::where('id', $lga)
            ->select('lganame')
            ->first();
        }
        if($request->filters['school_category']!=null){
            $checkCat = School::where('school_category', $category)
            ->select('school_category')
            ->first();
        }
        if($request->filters['school_id']!=null){
            $checkSch = School::where('id', $school_id)
            ->select('school_name')
            ->first();
        }

        if($request->filters['school_type']!=null){
            $checkType = School::where('school_type_id', $schType)
            ->join('school_types', 'school_types.id', 'schools.school_type_id')
            ->select('type')
            ->first();
        }
        // school_type_id

         $spreadsheet = new Spreadsheet();
         $security = $spreadsheet->getSecurity();

         $security->setLockWindows(false);
         $security->setLockStructure(false);
         $security->setWorkbookPassword("!222#");

         $spreadsheet->getProperties()
         ->setCreator(" Bece Result Summary Sheet")
         ->setLastModifiedBy("Admin")
         ->setTitle("OGSERA Bece Result Summary Sheet")
         ->setSubject("school")
         ->setManager("8ukkjkii")
         ->setDescription("Summary of Bece result")
         ->setKeywords("office 2007 openxml School List ")
         ->setCategory("Uploadable formart");


        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:h4', 'Olamide');
        $sheet->getProtection()->setSheet(false);

        $sheet->mergeCells('B1:I2');
        $sheet->mergeCells('A1:A4');

        $sheet->getRowDimension('9')->setRowHeight(30);
        $sheet->getRowDimension('10')->setRowHeight(30);
        $sheet->getRowDimension('11')->setRowHeight(30);
        $sheet->getRowDimension('12')->setRowHeight(30);
        $sheet->getRowDimension('13')->setRowHeight(30);
        $sheet->getRowDimension('14')->setRowHeight(30);
        $sheet->getRowDimension('15')->setRowHeight(30);
        $sheet->getRowDimension('16')->setRowHeight(30);
        $sheet->getRowDimension('17')->setRowHeight(30);
        $sheet->getRowDimension('18')->setRowHeight(30);
        $sheet->getRowDimension('19')->setRowHeight(30);
        $sheet->getRowDimension('20')->setRowHeight(30);
        $sheet->getRowDimension('21')->setRowHeight(30);
        $sheet->getRowDimension('22')->setRowHeight(30);
        $sheet->getRowDimension('23')->setRowHeight(30);
        $sheet->getStyle('A7')->getAlignment()->setHorizontal('center');

        $sheet->getStyle('B5')->getFont()->setBold(true);
        $sheet->getStyle('A6')->getFont()->setBold(true);
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('B1', "OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA");
        $sheet->getStyle('B1:B3')->getFont()->setBold(true);
        $sheet->getStyle('B1:B3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B1:B3')->getAlignment()->setVertical('center');
        $sheet->getRowDimension('1')->setRowHeight(20);
        $sheet->getColumnDimension('B')->setAutoSize(true);

        $drawing = new Drawing;
        $drawing->setName('Ogunstate Logo');
        $drawing->setDescription('Ogunstate, Ministry of science and Technology Logo');
        $drawing->setPath('images/Ogun-State-logox80.png'); /* put your path and image here */
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(65);
        $drawing->setRotation(0);
        $drawing->getShadow()->setVisible(true);
        $drawing->getShadow()->setDirection(53);
        $drawing->setWorksheet($spreadsheet->getActiveSheet());

        $sheet->getStyle('B1:B2')->getFont()->setSize(14);
        $sheet->setCellValue('B4', strtoupper(" LG:  ".$checkLGA['lganame']));
        $sheet->getStyle('B4:I4')->getFont()->setBold(true);
        $sheet->getStyle('B3')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('C6', strtoupper(" SCH NAME:  ".$checkSch['school_name']));
        $sheet->getStyle('C6')->getFont()->setBold(true);
        $sheet->getStyle('C6')->getAlignment()->setHorizontal('center');


        $sheet->mergeCells('C7:F7') ;
        $sheet->setCellValue('C7', "BECE RESULT SUMMARY");
        $sheet->getStyle('C7:F7')->getFont()->setSize(14);
        $sheet->getStyle('C7:F7')->getFont()->setBold(true);
        $sheet->getStyle('C7')->getAlignment()->setHorizontal('center');

        $sheet->mergeCells('F6:I6') ;
        $sheet->setCellValue('F6', strtoupper(" School Type:  ".$checkType['type']));
        $sheet->getStyle('F6')->getFont()->setBold(true);
        $sheet->getStyle('F6')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('G4', strtoupper(" School Category:  ".$checkCat["school_category"]));
        $sheet->getStyle('G4')->getFont()->setBold(true);
        $sheet->getStyle('G4')->getAlignment()->setHorizontal('center');
        
        $sheet->getColumnDimension('d')->setWidth(14);


        $sheet->setCellValue('A9', 'SUBJECTS');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A9')->getFont()->setBold(true);
        $sheet->getStyle('A9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A9')->getAlignment()->setVertical('center');


        // $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(14);
        $sheet->getStyle('B9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B9')->getAlignment()->setVertical('center');
        $sheet->getStyle('B9')->getFont()->setBold(true);
        $sheet->getColumnDimension('C')->setWidth(14);
        $sheet->getStyle('C9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C9')->getAlignment()->setVertical('center');
        $sheet->getStyle('C9')->getFont()->setBold(true);
        $sheet->getColumnDimension('d')->setWidth(14);
        $sheet->getStyle('D9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D9')->getAlignment()->setVertical('center');
        $sheet->getStyle('D9')->getFont()->setBold(true);
        $sheet->getColumnDimension('E')->setWidth(14);
        $sheet->getStyle('E9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E9')->getAlignment()->setVertical('center');
        $sheet->getStyle('E9')->getFont()->setBold(true);
        $sheet->getColumnDimension('F')->setWidth(14);
        $sheet->getStyle('F9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F9')->getAlignment()->setVertical('center');
        $sheet->getStyle('F9')->getFont()->setBold(true);
        $sheet->getColumnDimension('G')->setWidth(14);
        $sheet->getStyle('G9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G9')->getAlignment()->setVertical('center');
        $sheet->getStyle('G9')->getFont()->setBold(true);
        $cellAphabet = ['B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP','AQ','AR','AS','AT','AU','AV','AW','AX','AY','AZ'];

        //Presenting Grades and Range
        for ($i=0; $i < 6; $i++) {
            foreach ($grades as $key => $value) {
                $subjectScores= $value['grade'].' ( '.$value['min_score'].' - '.$value['max_score'].' )';
                $sheet->getStyle($cellAphabet[$key].'9')->getAlignment()->setHorizontal('center');
                $sheet->getStyle($cellAphabet[$key].'9')->getAlignment()->setHorizontal('center');
                $sheet->getStyle($cellAphabet[$key].'9')->getAlignment()->setVertical('center');
                $sheet->setCellValue($cellAphabet[$key].'9',$subjectScores);
            }
        }
        $sheet->setCellValue('H9', 'TOTAL');
        $sheet->getColumnDimension('H')->setWidth(14);
        $sheet->getStyle('H9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H9')->getAlignment()->setVertical('center');
        $sheet->getStyle('H9')->getFont()->setBold(true);

        $sheet->getColumnDimension('A')->setWidth(34);

          
            foreach ($subject as $key => $value) {
                $sheet->getStyle('A'.($key + 10))->getAlignment()->setVertical('center');
                $sheet->setCellValue('A'.($key + 10),$value['subject_name']);  
                $results= array_values($value['result']);
                for ($i=0; $i < count($results); $i++) { 
                    $sheet->getStyle($cellAphabet[$i].($key + 10))->getAlignment()->setHorizontal('center');
                    $sheet->getStyle($cellAphabet[$i].($key + 10))->getAlignment()->setHorizontal('center');
                    $sheet->getStyle($cellAphabet[$i].($key + 10))->getAlignment()->setVertical('center');
                    $sheet->setCellValue($cellAphabet[$i].($key + 10),$results[$i]);
                }
            }
        
           
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if(ob_get_contents())
        ob_end_clean();

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }
}
