<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Session;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\Appointment;
use App\Models\BeceResultGrade;
use App\Models\ClassSchool;
use App\Models\ClassTeacher;
use App\Models\Registration;
use App\Models\SchoolType;
use App\Models\SessionTerm;
use App\Models\StateLga;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Protection;

class HomeController extends Controller
{
    // method to render DownloadList page
    function DownloadList(Request $request)
    {
        return inertia('DownloadList/Index');
    }

    public function inactiveSchool(Request $request)
    {
        return inertia('InactiveSchool');
    }


    public function excelDownloadSpa(Request $request)
    {
        try {


            $spa_list = DB::select("SELECT sch.school_code, sch.school_name, lga.lganame as school_LGA, CONCAT(u.lname, ' ', u.fname, ' ', u.mname) AS SPA_name, u.email as SPA_email, u.phone as SPA_phone, u.sex as SPA_gender , u.userid as SPA_OGNUMBER
                            FROM schools sch LEFT JOIN teachers tch ON tch.school_id = sch.id AND tch.is_school_admin = 'yes'
                            LEFT JOIN users u on u.id = tch.user_id
                            LEFT JOIN state_lgas lga ON lga.id = sch.state_lga_id
                            WHERE sch.school_category = 'private'");


            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();


            $no_of_spa_lists =  count($spa_list);
            $row_number = ($no_of_spa_lists + 5) - 1;
            // auto generate serial numbers and fill into column A, starting from cell A11



            //  set workbook metadata
            $spreadsheet->getProperties()
                ->setCreator('OGUNMOEST BECE Attendance Upload')
                ->setLastModifiedBy("Administrator")
                ->setTitle("Result upload for OGUNMOEST Basic Examination")
                ->setSubject("result")
                ->setManager("8ukkjkii")
                ->setDescription("Generated result template for OGUNMOEST BECE Result upload")
                ->setKeywords("office 2007 openxml Result ")
                ->setCategory("Uploadable Result format ");


            //  get active sheet from the spreadsheet class
            $sheet = $spreadsheet->getActiveSheet();
            // Array containing Bold fomatting for defined cells
            $styleArray = [
                'font' => [
                    'bold' => true,
                ]
            ];

            //  Array containing border outline for defined cells
            $outlineArray = [
                'borders' => [
                    'outline' => [
                        'borderStyle' => Border::BORDER_THICK,
                        // 'color' => ['argb' => '000']
                    ],
                ],
            ];


            $sheet->getStyle('A1')->applyFromArray($styleArray);
            $sheet->getStyle('A2')->applyFromArray($styleArray);
            $sheet->getStyle('A3')->applyFromArray($styleArray);
            $sheet->getStyle('A4')->applyFromArray($styleArray);
            $sheet->getStyle('A5')->applyFromArray($styleArray);


            $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
            $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
            $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
            $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to D4

            $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
            $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
            $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3
            $sheet->getRowDimension('4')->setRowHeight(20);                                 //  set row height for row 3
            $sheet->getRowDimension('5')->setRowHeight(20);                                 //  set row height for row 3



            $sheet->mergeCells('A1:D1');
            $sheet->setCellValue('A1', 'SCHOOL SPA DOWNLOAD LIST SHEET');
            $sheet->mergeCells('A2:D2');
            $sheet->getStyle('A2:z2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);                                                    //  merge cells A2 to I2
            $sheet->setCellValue('A2', 'Ogun State Ministry of Education Science and Technology');              //  set non editable data to merged cells starting from cell A2
            $sheet->mergeCells('A3:D3');
            $sheet->getStyle('A3:z3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);                                                    //  merge cells A2 to I2
            $sheet->setCellValue('A3', 'SCHOOL SPA DOWNLOAD LIST SHEET');


            $sheet->setCellValue('A4', '#');
            $sheet->getColumnDimension('A')->setWidth(4);
            $sheet->setCellValue('B4', 'FULLNAME');


            $sheet->getColumnDimension('B')->setWidth(40);
            $sheet->setCellValue('C4', 'OG NUMBER');
            $sheet->getColumnDimension('C')->setWidth(20);


            $sheet->setCellValue('D4', 'GENDER');
            $sheet->getColumnDimension('D')->setWidth(41);


            $sheet->setCellValue('E4', 'EMAIL');
            $sheet->getColumnDimension('E')->setWidth(25);

            $sheet->setCellValue('F4', 'PHONE NUMBER');
            $sheet->getColumnDimension('F')->setWidth(60);

            $sheet->setCellValue('G4', 'SCHOOL NAME');
            $sheet->getColumnDimension('G')->setWidth(25);

            $sheet->setCellValue('H4', 'SCHOOL LGA');
            $sheet->getColumnDimension('H')->setWidth(25);

            $sheet->setCellValue('I4', 'SCHOOL CODE');
            $sheet->getColumnDimension('I')->setWidth(25);
            //


            $number = 0;
            for ($cell = 7; $cell <= $row_number; $cell++) {
                $sheet->setCellValue('A' . $cell, $number += 1);
            }


            for ($cell = 0; $cell <= ($no_of_spa_lists - 1); $cell++) {
                $sheet->getStyle('A' . ($cell + 5));
                $sheet->setCellValue('B' . ($cell + 5), $spa_list[$cell]->SPA_name);
                $sheet->setCellValue('C' . ($cell + 5), $spa_list[$cell]->SPA_OGNUMBER); //
                $sheet->setCellValue('D' . ($cell + 5), $spa_list[$cell]->SPA_gender);
                $sheet->setCellValue('E' . ($cell + 5), $spa_list[$cell]->SPA_email);
                $sheet->setCellValue('F' . ($cell + 5), $spa_list[$cell]->SPA_phone);
                $sheet->setCellValue('G' . ($cell + 5), $spa_list[$cell]->school_name);
                $sheet->setCellValue('H' . ($cell + 5), $spa_list[$cell]->school_LGA);
                $sheet->setCellValue('I' . ($cell + 5), $spa_list[$cell]->school_code);
            }



            $writer = new Xlsx($spreadsheet);
            $sheet = $spreadsheet->getActiveSheet();




            //     set header info
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-disposition: attachment; filename=hello world.xlsx');
            header('Cache-Control: max-age=0');

            if (ob_get_contents())
                ob_end_clean();

            //  return spreadsheet to the client side for download
            return $writer->save('php://output');
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
    public function exceldownloadhoslist(Request $request)
    {

        try {

            $session_term_id = $request->filters['session_term_id'];
            $session_term = SessionTerm::join('sessions as s', 's.id', 'session_terms.session_id')
                ->join('terms as t', 't.id', 'session_terms.term_id')->select('*', 'session_terms.id as id', 'session_terms.status as status')
                ->where('session_terms.id', $session_term_id)
                ->first();
            $session_term_name =  ' ' . $session_term->session_name . ' ' . $session_term->term_name;

            $hos_list = DB::select("SELECT sch.school_code, sch.school_name, sch.school_category, lga.lganame as school_LGA, CONCAT(u.lname, ' ', u.fname, ' ', u.mname) AS HOS_name, u.email as HOS_email, u.phone as HOS_phone , u.sex as HOS_gender , u.userid as HOS_OGNUMBER
                                    FROM appointments ap
                                    JOIN schools sch ON sch.id = ap.school_id
                                    JOIN users u on u.id = ap.user_id
                                    JOIN state_lgas lga ON lga.id = sch.state_lga_id
                                    WHERE session_term_id = $session_term_id AND position_id = 1");


            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();


            $no_of_hos_lists =  count($hos_list);
            $row_number = ($no_of_hos_lists + 5) - 1;
            // auto generate serial numbers and fill into column A, starting from cell A11



            //  set workbook metadata
            $spreadsheet->getProperties()
                ->setCreator('OGUNMOEST HOS LIST')
                ->setLastModifiedBy("Administrator")
                ->setTitle("School HOS LIST")
                ->setSubject("result")
                ->setManager("8ukkjkii")
                ->setDescription("GENERATED SCHOOL HOS LIST")
                ->setKeywords("office 2007 openxml Result ")
                ->setCategory("Uploadable Result format ");


            //  get active sheet from the spreadsheet class
            $sheet = $spreadsheet->getActiveSheet();
            // Array containing Bold fomatting for defined cells
            $styleArray = [
                'font' => [
                    'bold' => true,
                ]
            ];

            //  Array containing border outline for defined cells
            $outlineArray = [
                'borders' => [
                    'outline' => [
                        'borderStyle' => Border::BORDER_THICK,
                        // 'color' => ['argb' => '000']
                    ],
                ],
            ];


            $sheet->getStyle('A1')->applyFromArray($styleArray);
            $sheet->getStyle('A2')->applyFromArray($styleArray);
            $sheet->getStyle('A3')->applyFromArray($styleArray);
            $sheet->getStyle('A4')->applyFromArray($styleArray);
            $sheet->getStyle('A5')->applyFromArray($styleArray);


            $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
            $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
            $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
            $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to D4

            $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
            $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
            $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3
            $sheet->getRowDimension('4')->setRowHeight(20);                                 //  set row height for row 3
            $sheet->getRowDimension('5')->setRowHeight(20);                                 //  set row height for row 3



            $sheet->mergeCells('A1:D1');
            $sheet->setCellValue('A1', 'SCHOOL HOS DOWNLOAD LIST SHEET');
            $sheet->mergeCells('A2:D2');
            $sheet->getStyle('A2:z2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);                                                    //  merge cells A2 to I2
            $sheet->setCellValue('A2', 'Ogun State Ministry of Education Science and Technology');              //  set non editable data to merged cells starting from cell A2
            $sheet->mergeCells('A3:D3');
            $sheet->getStyle('A3:z3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);                                                    //  merge cells A2 to I2
            $sheet->setCellValue('A3', 'SCHOOL HOS DOWNLOAD LIST SHEET FOR ' . $session_term_name);


            $sheet->setCellValue('A4', '#');
            $sheet->getColumnDimension('A')->setWidth(4);
            $sheet->setCellValue('B4', 'FULLNAME');


            $sheet->getColumnDimension('B')->setWidth(40);
            $sheet->setCellValue('C4', 'OG NUMBER');
            $sheet->getColumnDimension('C')->setWidth(20);


            $sheet->setCellValue('D4', 'GENDER');
            $sheet->getColumnDimension('D')->setWidth(41);


            $sheet->setCellValue('E4', 'EMAIL');
            $sheet->getColumnDimension('E')->setWidth(25);

            $sheet->setCellValue('F4', 'PHONE NUMBER');
            $sheet->getColumnDimension('F')->setWidth(60);

            $sheet->setCellValue('G4', 'SCHOOL NAME');
            $sheet->getColumnDimension('G')->setWidth(25);

            $sheet->setCellValue('H4', 'SCHOOL LGA');
            $sheet->getColumnDimension('H')->setWidth(25);

            $sheet->setCellValue('I4', 'SCHOOL CODE');
            $sheet->getColumnDimension('I')->setWidth(25);
            //

            $number = 0;
            for ($cell = 7; $cell <= $row_number; $cell++) {
                $sheet->setCellValue('A' . $cell, $number += 1);
            }


            for ($cell = 0; $cell <= ($no_of_hos_lists - 1); $cell++) {
                $sheet->getStyle('A' . ($cell + 5));
                $sheet->setCellValue('B' . ($cell + 5), $hos_list[$cell]->HOS_name);
                $sheet->setCellValue('C' . ($cell + 5), $hos_list[$cell]->HOS_OGNUMBER); //
                $sheet->setCellValue('D' . ($cell + 5), $hos_list[$cell]->HOS_gender);
                $sheet->setCellValue('E' . ($cell + 5), $hos_list[$cell]->HOS_email);
                $sheet->setCellValue('F' . ($cell + 5), $hos_list[$cell]->HOS_phone);
                $sheet->setCellValue('G' . ($cell + 5), $hos_list[$cell]->school_name);
                $sheet->setCellValue('H' . ($cell + 5), $hos_list[$cell]->school_LGA);
                $sheet->setCellValue('I' . ($cell + 5), $hos_list[$cell]->school_code);
            }



            $writer = new Xlsx($spreadsheet);
            $sheet = $spreadsheet->getActiveSheet();




            //     set header info
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-disposition: attachment; filename=hello world.xlsx');
            header('Cache-Control: max-age=0');

            if (ob_get_contents())
                ob_end_clean();

            //  return spreadsheet to the client side for download
            return $writer->save('php://output');
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function downloadExcelEnrollmentList(Request $request)
    {

        try {

            $session_term_id = $request->filters['session_term_id'];
            $session_term = SessionTerm::join('sessions as s', 's.id', 'session_terms.session_id')
                ->join('terms as t', 't.id', 'session_terms.term_id')->select('*', 'session_terms.id as id', 'session_terms.status as status')
                ->where('session_terms.id', $session_term_id)
                ->first();
            $session_term_name =  ' ' . $session_term->session_name . ' ' . $session_term->term_name;
            // dd($session_term_name);

            $enrollment_list = DB::select("SELECT  s.id,
                s.school_name,
                s.school_code,
                sl.lganame,
                st.type AS school_type,
                s.school_category,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 1 THEN 1 ELSE 0 END) AS tot_kg1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 1 THEN 1 ELSE 0 END) AS tot_male_kg1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 1 THEN 1 ELSE 0 END) AS tot_female_kg1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 3 THEN 1 ELSE 0 END) AS tot_nur1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 3 THEN 1 ELSE 0 END) AS tot_male_nur1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 3 THEN 1 ELSE 0 END) AS tot_female_nur1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 4 THEN 1 ELSE 0 END) AS tot_nur2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 4 THEN 1 ELSE 0 END) AS tot_male_nur2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 4 THEN 1 ELSE 0 END) AS tot_female_nur2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 5 THEN 1 ELSE 0 END) AS tot_pry1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 5 THEN 1 ELSE 0 END) AS tot_male_pry1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 5 THEN 1 ELSE 0 END) AS tot_female_pry1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 6 THEN 1 ELSE 0 END) AS tot_pry2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 6 THEN 1 ELSE 0 END) AS tot_male_pry2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 6 THEN 1 ELSE 0 END) AS tot_female_pry2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 7 THEN 1 ELSE 0 END) AS tot_pry3,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 7 THEN 1 ELSE 0 END) AS tot_male_pry3,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 7 THEN 1 ELSE 0 END) AS tot_female_pry3,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 8 THEN 1 ELSE 0 END) AS tot_pry4,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 8 THEN 1 ELSE 0 END) AS tot_male_pry4,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 8 THEN 1 ELSE 0 END) AS tot_female_pry4,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 9 THEN 1 ELSE 0 END) AS tot_pry5,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 9 THEN 1 ELSE 0 END) AS tot_male_pry5,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 9 THEN 1 ELSE 0 END) AS tot_female_pry5,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 10 THEN 1 ELSE 0 END) AS tot_pry6,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 10 THEN 1 ELSE 0 END) AS tot_male_pry6,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 10 THEN 1 ELSE 0 END) AS tot_female_pry6,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 11 THEN 1 ELSE 0 END) AS tot_jss1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 11 THEN 1 ELSE 0 END) AS tot_male_jss1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 11 THEN 1 ELSE 0 END) AS tot_female_jss1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 12 THEN 1 ELSE 0 END) AS tot_jss2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 12 THEN 1 ELSE 0 END) AS tot_male_jss2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 12 THEN 1 ELSE 0 END) AS tot_female_jss2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 13 THEN 1 ELSE 0 END) AS tot_jss3,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 13 THEN 1 ELSE 0 END) AS tot_male_jss3,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 13 THEN 1 ELSE 0 END) AS tot_female_jss3,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 14 THEN 1 ELSE 0 END) AS tot_sss1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 14 THEN 1 ELSE 0 END) AS tot_male_sss1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 14 THEN 1 ELSE 0 END) AS tot_female_sss1,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 15 THEN 1 ELSE 0 END) AS tot_sss2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 15 THEN 1 ELSE 0 END) AS tot_male_sss2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 15 THEN 1 ELSE 0 END) AS tot_female_sss2,
                SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 16 THEN 1 ELSE 0 END) AS tot_sss3,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'male' AND c.id = 16 THEN 1 ELSE 0 END) AS tot_male_sss3,
                SUM(CASE WHEN r.user_id IS NOT NULL AND u.sex = 'female' AND c.id = 16 THEN 1 ELSE 0 END) AS tot_female_sss3
            FROM
                schools s
                JOIN state_lgas sl ON s.state_lga_id = sl.id
                JOIN registrations r ON r.school_id = s.id
                JOIN users u ON r.user_id = u.id
                JOIN class_schools cs ON r.class_school_id = cs.id
                JOIN class_descriptions cd ON cs.class_description_id = cd.id
                JOIN class_programmes cp ON cd.class_programme_id = cp.id
                JOIN classes c ON cp.classes_id = c.id
                JOIN school_types st ON st.id = s.school_type_id
            WHERE
                s.school_type_id > 1
                AND r.session_term_id = $session_term_id
            GROUP BY
                s.id
            ORDER BY
                s.school_name;
        ");



            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();


            $no_of_enrollment_lists =  count($enrollment_list);
            $row_number = ($no_of_enrollment_lists + 5) - 1;
            // auto generate serial numbers and fill into column A, starting from cell A11



            //  set workbook metadata
            $spreadsheet->getProperties()
                ->setCreator('OGUNMOEST ENROLLMENT LIST')
                ->setLastModifiedBy("Administrator")
                ->setTitle("School ENROLLMENT LIST")
                ->setSubject("result")
                ->setManager("8ukkjkii")
                ->setDescription("GENERATED SCHOOL HOS LIST")
                ->setKeywords("office 2007 openxml Result ")
                ->setCategory("Uploadable Result format ");


            //  get active sheet from the spreadsheet class
            $sheet = $spreadsheet->getActiveSheet();
            // Array containing Bold fomatting for defined cells
            $styleArray = [
                'font' => [
                    'bold' => true,
                ]
            ];

            //  Array containing border outline for defined cells
            $outlineArray = [
                'borders' => [
                    'outline' => [
                        'borderStyle' => Border::BORDER_THICK,
                        // 'color' => ['argb' => '000']
                    ],
                ],
            ];


            $sheet->getStyle('A1')->applyFromArray($styleArray);
            $sheet->getStyle('A2')->applyFromArray($styleArray);
            $sheet->getStyle('A3')->applyFromArray($styleArray);
            $sheet->getStyle('A4')->applyFromArray($styleArray);
            $sheet->getStyle('A5')->applyFromArray($styleArray);


            $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
            $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
            $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
            $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to D4

            $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
            $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
            $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3
            $sheet->getRowDimension('4')->setRowHeight(20);                                 //  set row height for row 3
            $sheet->getRowDimension('5')->setRowHeight(20);                                 //  set row height for row 3



            $sheet->mergeCells('A1:D1');
            $sheet->setCellValue('A1', 'SCHOOL ENROLLMENT DOWNLOAD LIST SHEET');
            $sheet->mergeCells('A2:D2');
            $sheet->getStyle('A2:z2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);                                                    //  merge cells A2 to I2
            $sheet->setCellValue('A2', 'Ogun State Ministry of Education Science and Technology');              //  set non editable data to merged cells starting from cell A2
            $sheet->mergeCells('A3:D3');
            $sheet->getStyle('A3:z3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true)->applyFromArray($styleArray);                                                    //  merge cells A2 to I2
            $sheet->setCellValue('A3', 'SCHOOL ENROLLMENT DOWNLOAD LIST SHEET FOR' . $session_term_name);


            $sheet->setCellValue('A4', '#');
            $sheet->getColumnDimension('A')->setWidth(4);

            $sheet->setCellValue('B4', 'SCHOOL NAME');
            $sheet->getColumnDimension('B')->setWidth(40);

            $sheet->setCellValue('C4', 'SCHOOL CODE');
            $sheet->getColumnDimension('C')->setWidth(20);

            $sheet->setCellValue('D4', 'LGA NAME');
            $sheet->getColumnDimension('D')->setWidth(41);

            $sheet->setCellValue('E4', 'SCHOOL TYPE');
            $sheet->getColumnDimension('E')->setWidth(25);

            $sheet->setCellValue('F4', 'SCHOOL CATEGORY');
            $sheet->getColumnDimension('F')->setWidth(60);

            $sheet->setCellValue('G4', 'TOTAL KG 1');
            $sheet->getColumnDimension('G')->setWidth(25);

            $sheet->setCellValue('H4', 'TOTAL MALE KG 1');
            $sheet->getColumnDimension('H')->setWidth(25);

            $sheet->setCellValue('I4', 'TOTAL FEMALE KG 1');
            $sheet->getColumnDimension('I')->setWidth(25);

            $sheet->setCellValue('J4', 'TOTAL NUR 1');
            $sheet->getColumnDimension('J')->setWidth(25);

            $sheet->setCellValue('K4', 'TOTAL MALE NUR 1');
            $sheet->getColumnDimension('K')->setWidth(25);

            $sheet->setCellValue('L4', 'TOTAL FEMALE NUR 1');
            $sheet->getColumnDimension('L')->setWidth(25);

            $sheet->setCellValue('M4', 'TOTAL NUR 2');
            $sheet->getColumnDimension('M')->setWidth(25);

            $sheet->setCellValue('N4', 'TOTAL MALE NUR 2');
            $sheet->getColumnDimension('N')->setWidth(25);

            $sheet->setCellValue('O4', 'TOTAL FEMALE NUR 2');
            $sheet->getColumnDimension('O')->setWidth(25);

            $sheet->setCellValue('P4', 'TOTAL PRY 1');
            $sheet->getColumnDimension('P')->setWidth(25);

            $sheet->setCellValue('Q4', 'TOTAL MALE PRY 1');
            $sheet->getColumnDimension('Q')->setWidth(25);

            $sheet->setCellValue('R4', 'TOTAL FEMALE PRY 1');
            $sheet->getColumnDimension('R')->setWidth(25);

            $sheet->setCellValue('S4', 'TOTAL PRY 2');
            $sheet->getColumnDimension('S')->setWidth(25);

            $sheet->setCellValue('T4', 'TOTAL MALE PRY 2');
            $sheet->getColumnDimension('T')->setWidth(25);

            $sheet->setCellValue('U4', 'TOTAL FEMALE PRY 2');
            $sheet->getColumnDimension('U')->setWidth(25);

            $sheet->setCellValue('V4', 'TOTAL PRY 3');
            $sheet->getColumnDimension('V')->setWidth(25);

            $sheet->setCellValue('W4', 'TOTAL MALE PRY 3');
            $sheet->getColumnDimension('W')->setWidth(25);

            $sheet->setCellValue('X4', 'TOTAL FEMALE PRY 3');
            $sheet->getColumnDimension('X')->setWidth(25);

            $sheet->setCellValue('Y4', 'TOTAL PRY 4');
            $sheet->getColumnDimension('Y')->setWidth(25);

            $sheet->setCellValue('Z4', 'TOTAL MALE PRY 4');
            $sheet->getColumnDimension('Z')->setWidth(25);

            $sheet->setCellValue('AA4', 'TOTAL FEMALE PRY 4');
            $sheet->getColumnDimension('AA')->setWidth(25);

            $sheet->setCellValue('AB4', 'TOTAL PRY 5');
            $sheet->getColumnDimension('AB')->setWidth(25);

            $sheet->setCellValue('AC4', 'TOTAL MALE PRY 5');
            $sheet->getColumnDimension('AC')->setWidth(25);

            $sheet->setCellValue('AD4', 'TOTAL FEMALE PRY 5');
            $sheet->getColumnDimension('AD')->setWidth(25);

            $sheet->setCellValue('AE4', 'TOTAL PRY 6');
            $sheet->getColumnDimension('AE')->setWidth(25);

            $sheet->setCellValue('AF4', 'TOTAL MALE PRY 6');
            $sheet->getColumnDimension('AF')->setWidth(25);

            $sheet->setCellValue('AG4', 'TOTAL FEMALE PRY 6');
            $sheet->getColumnDimension('AG')->setWidth(25);

            $sheet->setCellValue('AH4', 'TOTAL JSS 1');
            $sheet->getColumnDimension('AH')->setWidth(25);

            $sheet->setCellValue('AI4', 'TOTAL MALE JSS 1');
            $sheet->getColumnDimension('AI')->setWidth(25);

            $sheet->setCellValue('AJ4', 'TOTAL FEMALE JSS 1');
            $sheet->getColumnDimension('AJ')->setWidth(25);

            $sheet->setCellValue('AK4', 'TOTAL JSS 2');
            $sheet->getColumnDimension('AK')->setWidth(25);

            $sheet->setCellValue('AL4', 'TOTAL MALE JSS 2');
            $sheet->getColumnDimension('AL')->setWidth(25);

            $sheet->setCellValue('AM4', 'TOTAL FEMALE JSS 2');
            $sheet->getColumnDimension('AM')->setWidth(25);

            $sheet->setCellValue('AN4', 'TOTAL JSS 3');
            $sheet->getColumnDimension('AN')->setWidth(25);

            $sheet->setCellValue('AO4', 'TOTAL MALE JSS 3');
            $sheet->getColumnDimension('AO')->setWidth(25);

            $sheet->setCellValue('AP4', 'TOTAL FEMALE JSS 3');
            $sheet->getColumnDimension('AP')->setWidth(25);

            $sheet->setCellValue('AQ4', 'TOTAL SSS 1');
            $sheet->getColumnDimension('AQ')->setWidth(25);

            $sheet->setCellValue('AR4', 'TOTAL MALE SSS 1');
            $sheet->getColumnDimension('AR')->setWidth(25);

            $sheet->setCellValue('AS4', 'TOTAL FEMALE SSS 1');
            $sheet->getColumnDimension('AS')->setWidth(25);

            $sheet->setCellValue('AT4', 'TOTAL SSS 2');
            $sheet->getColumnDimension('AT')->setWidth(25);

            $sheet->setCellValue('AU4', 'TOTAL MALE SSS 2');
            $sheet->getColumnDimension('AU')->setWidth(25);

            $sheet->setCellValue('AV4', 'TOTAL FEMALE SSS 2');
            $sheet->getColumnDimension('AV')->setWidth(25);

            $sheet->setCellValue('AW4', 'TOTAL SSS 3');
            $sheet->getColumnDimension('AW')->setWidth(25);

            $sheet->setCellValue('AX4', 'TOTAL MALE SSS 3');
            $sheet->getColumnDimension('AX')->setWidth(25);

            $sheet->setCellValue('AY4', 'TOTAL FEMALE SSS 3');
            $sheet->getColumnDimension('AY')->setWidth(25);


            $columns = [
                'B',
                'C',
                'D',
                'E',
                'F',
                'G',
                'H',
                'I',
                'J',
                'K',
                'L',
                'M',
                'N',
                'O',
                'P',
                'Q',
                'R',
                'S',
                'T',
                'U',
                'V',
                'W',
                'X',
                'Y',
                'Z',
                'AA',
                'AB',
                'AC',
                'AD',
                'AE',
                'AF',
                'AG',
                'AH',
                'AI',
                'AJ',
                'AK',
                'AL',
                'AM',
                'AN',
                'AO',
                'AP',
                'AQ',
                'AR',
                'AS',
                'AT',
                'AU',
                'AV',
                'AW',
                'AX',
                'AY'
            ];

            $fields = [
                'school_name',
                'school_code',
                'lganame',
                'school_type',
                'school_category',
                'tot_kg1',
                'tot_male_kg1',
                'tot_female_kg1',
                'tot_nur1',
                'tot_male_nur1',
                'tot_female_nur1',
                'tot_nur2',
                'tot_male_nur2',
                'tot_female_nur2',
                'tot_pry1',
                'tot_male_pry1',
                'tot_female_pry1',
                'tot_pry2',
                'tot_male_pry2',
                'tot_female_pry2',
                'tot_pry3',
                'tot_male_pry3',
                'tot_female_pry3',
                'tot_pry4',
                'tot_male_pry4',
                'tot_female_pry4',
                'tot_pry5',
                'tot_male_pry5',
                'tot_female_pry5',
                'tot_pry6',
                'tot_male_pry6',
                'tot_female_pry6',
                'tot_jss1',
                'tot_male_jss1',
                'tot_female_jss1',
                'tot_jss2',
                'tot_male_jss2',
                'tot_female_jss2',
                'tot_jss3',
                'tot_male_jss3',
                'tot_female_jss3',
                'tot_sss1',
                'tot_male_sss1',
                'tot_female_sss1',
                'tot_sss2',
                'tot_male_sss2',
                'tot_female_sss2',
                'tot_sss3',
                'tot_male_sss3',
                'tot_female_sss3'
            ];

            for ($cell = 0; $cell <= ($no_of_enrollment_lists - 1); $cell++) {
                $row = $cell + 5;

                // Set the index in the 'A' column
                $sheet->getStyle('A' . $row)->applyFromArray($styleArray);
                $sheet->setCellValue('A' . $row, $cell + 1);

                // Fill in the rest of the data
                foreach ($fields as $index => $field) {
                    $column = $columns[$index];
                    $sheet->getStyle($column . $row);
                    $sheet->setCellValue($column . $row, $enrollment_list[$cell]->$field);
                }
            }




            $writer = new Xlsx($spreadsheet);
            $sheet = $spreadsheet->getActiveSheet();




            //     set header info
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-disposition: attachment; filename=hello world.xlsx');
            header('Cache-Control: max-age=0');

            if (ob_get_contents())
                ob_end_clean();

            //  return spreadsheet to the client side for download
            return $writer->save('php://output');
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
    public function downloadExcelMoestList(Request $request)
    {
        try {
            // Fetch data from database
            $moest_list = DB::select("
                SELECT
                    ms.staff_type AS STAFF_TYPE,
                    ms.status AS `STATUS`,
                    ms.ministry_staff_category AS CATEGORY,
                    lga.lganame AS LGANAME,
                    CONCAT(u.lname, ' ', u.fname, ' ', u.mname) AS FULLNAME,
                    u.email AS EMAIL,
                    u.phone AS PHONE,
                    u.sex AS GENDER,
                    u.userid AS OGNUMBER
                FROM
                    ministry_staff ms
                JOIN
                    users u ON u.id = ms.user_id
                LEFT JOIN
                    state_lgas lga ON lga.id = ms.zonal_lga_id
                WHERE
                    ms.staff_type = 'administrative' OR ms.staff_type = 'zonal'
            ");

            // Create a new Spreadsheet object
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set metadata for the workbook
            $spreadsheet->getProperties()
                ->setCreator('OGUNMOEST MINISTRY STAFF LIST')
                ->setLastModifiedBy("Administrator")
                ->setTitle("MINISTRY STAFF LIST")
                ->setSubject("Generated Result")
                ->setDescription("Generated Ministry Staff List")
                ->setKeywords("office 2007 openxml Result ")
                ->setCategory("Uploadable Result format ");

            // Apply styles and formatting
            $styleArray = [
                'font' => ['bold' => true],
                // 'borders' => ['outline' => ['borderStyle' => Border::BORDER_THICK]],
            ];

            // Apply styles to specific cells
            $sheet->getStyle('A1:A5')->applyFromArray($styleArray);
            $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
            $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF0000');
            $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);
            $sheet->getRowDimension('1')->setRowHeight(20);
            $sheet->getRowDimension('2')->setRowHeight(20);
            $sheet->getRowDimension('3')->setRowHeight(20);
            $sheet->getRowDimension('4')->setRowHeight(20);
            $sheet->getRowDimension('5')->setRowHeight(20);

            // Merge cells and set values
            $sheet->mergeCells('A1:D1')->setCellValue('A1', 'MINISTRY STAFF LIST SHEET');
            $sheet->mergeCells('A2:D2')->setCellValue('A2', 'Ogun State Ministry of Education Science and Technology');
            $sheet->mergeCells('A3:D3')->setCellValue('A3', 'MINISTRY STAFF LIST SHEET');
            $sheet->setCellValue('A4', '#');
            $sheet->getColumnDimension('A')->setWidth(4);
            $sheet->setCellValue('B4', 'FULLNAME');
            $sheet->getColumnDimension('B')->setWidth(40);
            $sheet->setCellValue('C4', 'OG NUMBER');
            $sheet->getColumnDimension('C')->setWidth(20);
            $sheet->setCellValue('D4', 'GENDER');
            $sheet->getColumnDimension('D')->setWidth(41);
            $sheet->setCellValue('E4', 'EMAIL');
            $sheet->getColumnDimension('E')->setWidth(25);
            $sheet->setCellValue('F4', 'PHONE NUMBER');
            $sheet->getColumnDimension('F')->setWidth(60);
            $sheet->setCellValue('G4', 'LGA NAME');
            $sheet->getColumnDimension('G')->setWidth(60);
            $sheet->setCellValue('H4', 'CATEGORY');
            $sheet->getColumnDimension('H')->setWidth(60);
            $sheet->setCellValue('I4', 'STAFF TYPE');
            $sheet->getColumnDimension('I')->setWidth(60);
            $sheet->setCellValue('J4', 'STATUS');
            $sheet->getColumnDimension('J')->setWidth(60);

            // Define columns and corresponding fields
            $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
            $fields = ['FULLNAME', 'OGNUMBER', 'GENDER', 'EMAIL', 'PHONE', 'LGANAME', 'CATEGORY', 'STAFF_TYPE', 'STATUS'];

            // Populate data into the spreadsheet
            $no_of_moest_lists = count($moest_list);
            for ($cell = 0; $cell < $no_of_moest_lists; $cell++) {
                $row = $cell + 5;
                $sheet->getStyle('A' . $row)->applyFromArray($styleArray);
                $sheet->setCellValue('A' . $row, $cell + 1); // Serial number

                foreach ($fields as $index => $field) {
                    $column = $columns[$index];
                    $sheet->getStyle($column . $row);
                    $sheet->setCellValue($column . $row, $moest_list[$cell]->$field);
                }
            }

            // Create and save the Excel file
            $writer = new Xlsx($spreadsheet);
            $fileName = "ministry_staff_list.xlsx";

            // Set HTTP headers for file download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');

            // Clear output buffer before sending spreadsheet
            if (ob_get_contents()) ob_end_clean();

            // Send spreadsheet file to client
            $writer->save('php://output');
            exit;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
    public function getBeceDownloadAdmission()
    {
        $admission = Admission::where('apptype_id', 2)->get();
        return  $admission;
    }

    public function becedownloadExcelList(Request $request)
    {
        try {
            $admission_id = $request->filters['admission_id'];
            $lga_id = $request->filters['lga_id'];

            // Get the admission by session id
            $admission = Admission::where('id', $admission_id)->where('apptype_id', 2)->first();

            if (is_null($admission)) {
                return response()->json(['message' => 'No admission found for the selected session'], 500);
            }

            $grades = BeceResultGrade::where('admission_id', $admission->id)->get();

            if ($grades->isEmpty()) {
                return response()->json(['message' => 'No grade range found for the selected admission'], 500);
            }

            // Prepare SELECT clause for score ranges
            $selects = [];
            foreach ($grades as $grade) {
                $upperBound = $grade->max_score == 100 ? '100' : $grade->max_score . '.99'; // Handle exact 100
                $selects[] = DB::raw("SUM(CASE WHEN ber.total_score BETWEEN {$grade->min_score} AND $upperBound THEN 1 ELSE 0 END) AS `score_{$grade->grade}`");
            }

            $query = DB::table('new_bece_exam_results as ber')
                ->join('new_beces as nb', 'nb.id', '=', 'ber.bece_id')
                ->join('subjects as s', 's.id', '=', 'ber.subject_id')
                ->join('schools as sch', 'sch.id', '=', 'nb.prev_sch_id')
                ->select('s.id', 's.subject_name', ...$selects)
                ->where('nb.admission_id', $admission->id)
                ->where('sch.state_lga_id', $lga_id);

            if (!empty($request->filters['school_cat_type'])) {
                $query->where('sch.school_category', $request->filters['school_cat_type']);
            }

            // Fetch results and calculate totals
            $results = $query->groupBy('s.id')->get()->map(function ($result) {
                $resultArray = (array)$result;
                $resultArray['total'] = array_sum(array_values(array_filter($resultArray, fn($key) => strpos($key, 'score_') === 0, ARRAY_FILTER_USE_KEY)));
                return $resultArray;
            });
            // Calculate the total number of learners
            $totalLearnersQuery = DB::table('new_beces as nb')
                ->join('new_bece_exam_results as ber', 'ber.bece_id', '=', 'nb.id')
                ->join('schools as sch', 'sch.id', '=', 'nb.prev_sch_id')
                ->where('nb.admission_id', $admission->id)
                ->where('sch.state_lga_id', $lga_id)
                ->distinct('nb.user_id');

            if (!empty($request->filters['school_cat_type'])) {
                $totalLearnersQuery->where('sch.school_category', $request->filters['school_cat_type']);
            }

            // Get the count of distinct learners
            $totalLearners = $totalLearnersQuery->count('nb.user_id');


            $lga_name = StateLga::where('id', $lga_id)->first();
            $session = Session::where('id', $admission->session_id)->first();

            // Create a new Spreadsheet object

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $styleArray = [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THICK, 'color' => ['argb' => '00000000']]
                ],
            ];



            // Apply styles and set static values
            $sheet->getStyle('A1:F1')->applyFromArray($styleArray)
                ->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
            $sheet->getStyle('A1:F1')->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF0000');
            $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);

            foreach (range(1, 5) as $row) {
                $sheet->getRowDimension($row)->setRowHeight(20);
            }

            $sheet->mergeCells('A1:F1')->setCellValue('A1', 'SCHOOL BECE DOWNLOAD LIST SHEET FOR ' . $session->session_name . ' ' . 'session');
            $sheet->mergeCells('A2:F2')->setCellValue('A2', 'OGUN STATE MINISTRY OF EDUCATION SCIENCE AND TECHNOLOGY')
                ->getStyle('A2:F2')->applyFromArray($styleArray)->getAlignment()->setWrapText(true);
            $sheet->mergeCells('A3:F3')->setCellValue('A3', 'DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS')
                ->getStyle('A3:F3')->applyFromArray($styleArray)->getAlignment()->setWrapText(true);

            $sheet->mergeCells('A4:F4')->setCellValue('A4', 'ZONE : ' . ' ' .  $lga_name->lganame)
                ->getStyle('A4:F4')->applyFromArray($styleArray)->getAlignment()->setWrapText(true);

            // Header row
            $headerRow = ['GRADE'];
            foreach ($grades as $grade) {
                $headerRow[] = "{$grade->grade} ({$grade->min_score} - {$grade->max_score})";
            }
            $headerRow[] = 'Total';
            $headerRow[] = 'Total Learners who sat for the exam';

            foreach ($headerRow as $colIndex => $header) {
                $columnLetter = chr(65 + $colIndex);
                $sheet->setCellValue("$columnLetter" . '5', $header)->getStyle("$columnLetter" . '5')->applyFromArray($styleArray);
                $sheet->getColumnDimension($columnLetter)->setWidth(20);
            }
            $sheet->getRowDimension(5)->setRowHeight(30);

            // Alignment style for the subject column
            $leftAlignStyle = [
                'alignment' => ['horizontal' => 'left'],
            ];

            // Populate data
            $rowIndex = 6;
            foreach ($results as $result) {
                $sheet->setCellValue('A' . $rowIndex, $result['subject_name']);
                $sheet->getStyle('A' . $rowIndex)->applyFromArray($leftAlignStyle); // Ensure left alignment for subject column
                $sheet->getColumnDimension('A')->setWidth(30); // Set the width of the subject column

                foreach ($grades as $grade) {
                    $columnLetter = chr(66 + $grades->pluck('grade')->search($grade->grade));
                    $scoreColumn = "score_{$grade->grade}";
                    $sheet->setCellValue("$columnLetter" . $rowIndex, $result[$scoreColumn] ?? 0);
                }
                $totalColumn = chr(66 + count($grades));
                $sheet->setCellValue("$totalColumn" . $rowIndex, $result['total']);
                $sheet->getRowDimension($rowIndex)->setRowHeight(20);
                $rowIndex++;
            }

            // Merge cells for the "Total Learners who sat for the exam" header
            $mergeRange = chr(65 + count($headerRow) - 1) . '5:' . chr(65 + count($headerRow) - 1) . '5';
            $sheet->mergeCells($mergeRange)
                ->setCellValue(chr(65 + count($headerRow) - 1) . '5', 'Total Learners who sat for the exam')
                ->getStyle($mergeRange)->applyFromArray($styleArray);

            // Increase the width of the cell
            $sheet->getColumnDimension(chr(65 + count($headerRow) - 1))->setWidth(30);

            // Merge the cell to display the total learners count at the end of the header row
            $sheet->mergeCells(chr(65 + count($headerRow) - 1) . '6:' . chr(65 + count($headerRow) - 1) . ($rowIndex - 1))
                ->setCellValue(chr(65 + count($headerRow) - 1) . '6', $totalLearners)
                ->getStyle(chr(65 + count($headerRow) - 1) . '6')->applyFromArray($styleArray)
                ->getAlignment()->setHorizontal('center');

            // Apply border style to the entire data range
            $dataRange = 'A1:' . chr(65 + count($headerRow) - 1) . ($rowIndex - 1);
            $sheet->getStyle($dataRange)->applyFromArray($styleArray);

            // Create and save the Excel file
            $writer = new Xlsx($spreadsheet);
            $fileName = $session->session_name . ' session.xlsx';

            // Set HTTP headers for file download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');

            // Clear output buffer before sending spreadsheet
            if (ob_get_contents()) ob_end_clean();

            // Send spreadsheet file to client
            $writer->save('php://output');
            exit;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }


    public function downloadSenSecStudents(Request $request)
    {

        try {
            $activeSesTerm = getActiveSessionTerm()->id;
            $students = DB::table('registrations')
                ->join('users as u', 'u.id', 'registrations.user_id')
                ->join('schools as s', 's.id', 'registrations.school_id')
                ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
                ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as p', 'p.id', 'cp.programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->join('students as stu', 'stu.user_id', 'u.id')
                // ->leftJoin('lin_requests as lin', 'lin.user_id', 'u.id')
                ->whereIn('p.id', [6, 7, 8, 9])
                ->where('registrations.session_term_id', $activeSesTerm)
                ->select(
                    DB::raw("CONCAT(u.lname, ' ', u.fname, ' ', COALESCE(u.mname, '')) as full_name"),
                    's.school_name as school_name',
                    's.school_category',
                    's.state_lga_id',
                    'u.userid as lin',
                    'u.sex as gender',
                    'u.dob as dob',
                    DB::raw("CONCAT(c.name, ' ', p.name) as current_class"),
                )
                ->orderBy('s.school_name')
                ->orderBy('full_name');
            // ->get();

            if ($request->has('school_category') && !is_null($request->school_category)) {
                $students->where('school_category', $request->school_category);
            }
            if ($request->has('lga_id') && !is_null($request->lga_id)) {
                $students->where('state_lga_id', $request->lga_id);
            }

            $students = $students->get();


            $fileName = 'senior_secondary_students_' . date('Ymd_His') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            ];

            $callback = function () use ($students) {
                $file = fopen('php://output', 'w');
                fputcsv($file, [
                    'Full Name',
                    'School Name',
                    'School Category',
                    'LIN',
                    'Gender',
                    'Date of Birth',
                    'Current Class',
                ]);

                foreach ($students as $row) {
                    fputcsv($file, [
                        $row->full_name,
                        $row->school_name,
                        $row->school_category,
                        $row->lin,
                        $row->gender,
                        $row->dob,
                        $row->current_class,
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }




    function dashboard(Request $request)
    {
        // if ($request->user()->user_type == 'parent') {
        //     return redirect()->route('ce.index');
        // }
        if ($request->user()->hasRole('ogsq_admin')) {
            return redirect()->route('ogsq.training_center.admin.dashboard.index');
        }

        if ($request->user()->hasRole('ame_center_admin')) {
            return redirect()->route('ame.dashboard.index');
        }
        return inertia('Dashboard/Index');
    }


    function test(Request $request)
    {
        return inertia('Test');
    }

    function main(Request $request)
    {
        return inertia('Main');
    }

    public function eduAnaytics(Request $request)
    {
        return Inertia::render('DashboardOuter/Index');
        // return Inertia::render('ApprovedSchools/EducationalAnalytics');
    }

    function web(Request $request)
    {

        return redirect('/login');
        // $data = array(
        //     'session' =>[],
        //     'ce_adm' => [],
        //     'bece_adm' => [],
        //     'ce_schools'=> []
        // );
        // return view('web', $data);


    }

    function list_result(Request $request, $school_id)
    {


        $data = array(
            'session' => [],
            'ce_applicants' => [],
            'school' => []
        );

        return view('ce_result_list', $data);
    }

    public function process_repeaters(Request $request)
    {
        School::where('school_category', 'public')->whereIn('school_type_id', [1])->chunk(5, function ($schools) {
            foreach ($schools as $school) {
                $promotables =  Registration::without(['class_school', 'user', 'school', 'subjects', 'session_term'])
                    ->join('class_schools as cs', 'registrations.class_school_id', 'cs.id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    // ->join('schools as s', 's.id', 'registrations.school_id')
                    ->where('c.id', 8)
                    ->where('registrations.session_term_id', 21)
                    ->where('registrations.promotion_recommendation', '=', 'not promoted')
                    ->where('registrations.school_id',  $school->id)
                    ->select('registrations.id as reg_id', 'registrations.*', 'cs.*', 'cd.id as cd_id', 'cp.*', 'c.name as c_name', 'cd.name as cd_name', 'cp.programme_id');

                foreach ($promotables->lazy() as $promotable) {
                    try {
                        // dd($promotable);
                        Registration::updateOrCreate(
                            ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                            ['class_school_id' => $promotable->class_school_id, 'school_id' => $promotable->school_id]
                        );
                        // dd($promotable);
                    } catch (\Throwable $th) {
                        dump($th);
                    }
                }
            }
        });
        return "completed";
    }



    public function process_promotion(Request $request)
    {
        School::where('school_category', 'public')->whereIn('school_type_id', [2, 4])->chunk(5, function ($schools) {

            foreach ($schools as $school) {
                $promotables =  Registration::without(['class_school', 'user', 'school', 'subjects', 'session_term'])
                    ->join('class_schools as cs', 'registrations.class_school_id', 'cs.id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    // ->join('schools as s', 's.id', 'registrations.school_id')
                    ->where('c.id', 11)
                    // ->where('s.school_category', 'public')
                    ->where('registrations.session_term_id', 21)
                    ->where('registrations.promotion_recommendation', 'promoted')
                    ->where('registrations.school_id',  $school->id)
                    // ->whereNotIn('registrations.user_id', function($query) use($school){
                    //     $query->select('user_id')->from('registrations')->where('school_id', $school->id)->where('session_term_id', 22);
                    // })
                    ->select('registrations.id as reg_id', 'registrations.*', 'cs.*', 'cd.id as cd_id', 'cp.*', 'c.name as c_name', 'cd.name as cd_name', 'cp.programme_id');

                foreach ($promotables->lazy() as $promotable) {
                    // dump($promotable->toArray());
                    try {
                        $class_schools = ClassSchool::without(['classDescription', 'school'])->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                            ->join('classes as c', 'c.id', 'cp.classes_id')
                            ->where('c.id', 12)
                            ->where('cp.programme_id', $promotable->programme_id)
                            ->where('cd.name', $promotable->cd_name)
                            ->where('class_schools.school_id', $promotable->school_id)
                            ->select('class_schools.*')->first();

                        // dd($class_schools->toArray());

                        if ($class_schools) {

                            Registration::updateOrCreate(
                                ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                                ['class_school_id' => $class_schools->id, 'school_id' => $class_schools->school_id]
                            );
                        } else {
                            $class_schools = ClassSchool::without(['classDescription', 'school'])->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                                ->join('classes as c', 'c.id', 'cp.classes_id')
                                ->where('c.id', 12)
                                ->where('cp.programme_id', $promotable->programme_id)
                                // ->where('cd.name', 'A')
                                ->where('class_schools.school_id', $promotable->school_id)
                                ->select('class_schools.*')->OrderBy('cd.name', 'asc')->first();
                            // dd($promotable->school_id);
                            if ($class_schools) {
                                Registration::updateOrCreate(
                                    ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                                    ['class_school_id' => $class_schools->id, 'school_id' => $class_schools->school_id]
                                );
                            }
                        }
                    } catch (\Throwable $th) {
                        //throw $th;
                        dump($th);
                    }
                }
            }
        });

        return "completed";
    }



    public function process_graduated(Request $request)
    {
        School::where('school_category', 'public')->whereIn('school_type_id', [2, 4])->chunk(5, function ($schools) {

            foreach ($schools as $school) {
                $promotables =  Registration::without(['class_school', 'user', 'school', 'subjects', 'session_term'])
                    ->join('class_schools as cs', 'registrations.class_school_id', 'cs.id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    // ->join('schools as s', 's.id', 'registrations.school_id')
                    ->where('c.id', 11)
                    // ->where('s.school_category', 'public')
                    ->where('registrations.session_term_id', 21)
                    ->where('registrations.promotion_recommendation', 'promoted')
                    ->where('registrations.school_id',  $school->id)
                    // ->whereNotIn('registrations.user_id', function($query) use($school){
                    //     $query->select('user_id')->from('registrations')->where('school_id', $school->id)->where('session_term_id', 22);
                    // })
                    ->select('registrations.id as reg_id', 'registrations.*', 'cs.*', 'cd.id as cd_id', 'cp.*', 'c.name as c_name', 'cd.name as cd_name', 'cp.programme_id');

                foreach ($promotables->lazy() as $promotable) {
                    // dump($promotable->toArray());
                    try {
                        $class_schools = ClassSchool::without(['classDescription', 'school'])->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                            ->join('classes as c', 'c.id', 'cp.classes_id')
                            ->where('c.id', 12)
                            ->where('cp.programme_id', $promotable->programme_id)
                            ->where('cd.name', $promotable->cd_name)
                            ->where('class_schools.school_id', $promotable->school_id)
                            ->select('class_schools.*')->first();

                        // dd($class_schools->toArray());

                        if ($class_schools) {

                            Registration::updateOrCreate(
                                ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                                ['class_school_id' => $class_schools->id, 'school_id' => $class_schools->school_id]
                            );
                        } else {
                            $class_schools = ClassSchool::without(['classDescription', 'school'])->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                                ->join('classes as c', 'c.id', 'cp.classes_id')
                                ->where('c.id', 13)
                                ->where('cp.programme_id', $promotable->programme_id)
                                // ->where('cd.name', 'A')
                                ->where('class_schools.school_id', $promotable->school_id)
                                ->select('class_schools.*')->OrderBy('cd.name', 'asc')->first();
                            // dd($promotable->school_id);
                            if ($class_schools) {
                                Registration::updateOrCreate(
                                    ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                                    ['class_school_id' => $class_schools->id, 'school_id' => $class_schools->school_id]
                                );
                            }
                        }
                    } catch (\Throwable $th) {
                        //throw $th;
                        dump($th);
                    }
                }
            }
        });

        return "completed";
    }


    public function fetch_neco_test(Request $request)
    {
        $url = "https://www.necoproductions.com:8095/api/results/check?exam_year=$request->emam_year&exam_type=$request->exam_type&reg_no=$request->reg_no&token=$request->token";
        $response = Http::get($url);
        return $response->json();
    }

    public function getApprovedSchools()
    {
        return Inertia::render('ApprovedSchools/Index');
    }

    public function getApplicantDetails($leaners_id)
    {
        $user = User::with('userGuardian')->join('students as s', 's.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 's.school_id')
            ->leftJoin('registrations as r', function ($join) {
                $join->on('r.user_id', '=', 's.user_id')
                    ->orderBy('r.id', 'desc')->limit(1);
            })->leftJoin('class_schools', 'class_schools.id', 'r.class_school_id')
            ->leftJoin('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->leftJoin('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->leftJoin('classes', 'classes.id', 'class_programmes.classes_id')
            ->where('users.userid', $leaners_id)
            ->select('sch.address as school_address', 'sch.*', 'users.*', 's.*', 'classes.name as class_name', 'r.class_school_id')
            ->first();
        if (blank($user)) return response()->json('User not found', 405);
        $appointMent = Appointment::with('user')->where(['school_id' => $user->school_id])->latest()->first();
        $user->prev_sch_head_teacher = ($appointMent) ? $appointMent->user->lname . ' ' . $appointMent->user->fname . ' ' . $appointMent->user->mname : '';

        return $user;
    }

    public function get_school_analytics(Request $request)
    {
        $analytics = School::select(DB::raw(
            "COUNT(id) AS total_school,
                        SUM(school_category = 'public') AS total_public,
                        SUM(school_category = 'private') AS total_private,
                        SUM(school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_active_private,
                        SUM(school_type_id = 1) AS total_primary,
                        SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
                        SUM(school_type_id = 1 AND school_category = 'private') AS total_primary_private,
                        SUM(school_type_id = 1 AND school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_primary_private_active,
                        SUM(school_type_id = 2) AS total_junior,
                        SUM(school_type_id = 2 AND school_category = 'public') AS total_junior_public,
                        SUM(school_type_id = 2 AND school_category = 'private') AS total_junior_private,
                        SUM(school_type_id = 2 AND school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_junior_private_active,
                        SUM(school_type_id = 3) AS total_senior,
                        SUM(school_type_id = 3 AND school_category = 'public') AS total_senior_public,
                        SUM(school_type_id = 3 AND school_category = 'private') AS total_senior_private,
                        SUM(school_type_id = 3 AND school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_senior_private_active,
                        SUM(school_type_id = 4) AS total_combine,
                        SUM(school_type_id = 4 AND school_category = 'public') AS total_combine_public,
                        SUM(school_type_id = 4 AND school_category = 'private') AS total_combine_private,
                        SUM(school_type_id = 4 AND school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_combine_private_active,


                        SUM(is_model = 'yes') AS total_model,
                        SUM(is_model = 'no') AS total_non_model,

						ROUND((SUM(CASE WHEN school_type_id = 1 AND school_category = 'public' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_primary_public,
						ROUND((SUM(CASE WHEN school_type_id = 2 AND school_category = 'public' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_junior_public,
						ROUND((SUM(CASE WHEN school_type_id = 3 AND school_category = 'public' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_senior_public,
						ROUND((SUM(CASE WHEN school_type_id = 4 AND school_category = 'public' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_combine_public,
						ROUND((SUM(CASE WHEN is_model = 'yes' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_technical
						"

        ));
        $analytics->where('schools.status', 'active');

        $teachers_analytics = User::join('teachers as t', 't.user_id', 'users.id')
            ->join('schools as s', 's.id', 't.school_id')
            ->where('user_type_id', 3);

        $learners_analytics = User::join('students as s', 's.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 's.school_id')
            ->where('user_type_id', 4);

        // DB::table('students')
        // ->join('schools as s', 's.id', 'students.school_id');

        $teachers_analytics
            ->select(DB::raw("COUNT(user_id) AS total_teachers,
			SUM(sex = 'male') AS total_male,
			SUM(sex = 'female') AS total_female,
			SUM(school_category = 'public') AS total_public,
			SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
			SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
			SUM(school_type_id = 2 AND school_category = 'public') AS total_junior_public,
			SUM(school_type_id = 3 AND school_category = 'public') AS total_senior_public,
			SUM(school_type_id = 4 AND school_category = 'public') AS total_combine_public,
			SUM(is_model = 'yes') AS total_technical,

			ROUND((SUM(CASE WHEN school_type_id = 1 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_primary_public,
			ROUND((SUM(CASE WHEN school_type_id = 2 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_junior_public,
			ROUND((SUM(CASE WHEN school_type_id = 3 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_senior_public,
			ROUND((SUM(CASE WHEN school_type_id = 4 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_combine_public,
			ROUND((SUM(CASE WHEN is_model = 'yes' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_technical
		"));

        $learners_analytics
            ->select(DB::raw("COUNT(users.id) AS total_learners,
			SUM(school_category = 'public') AS total_public,
			SUM(sex = 'male') AS total_male,
			SUM(sex = 'female') AS total_female,
			SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
			SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
			SUM(school_type_id = 2 AND school_category = 'public') AS total_junior_public,
			SUM(school_type_id = 3 AND school_category = 'public') AS total_senior_public,
			SUM(school_type_id = 4 AND school_category = 'public') AS total_combine_public,
			SUM(is_model = 'yes') AS total_technical,
			ROUND((SUM(CASE WHEN school_type_id = 1 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_primary_public,
			ROUND((SUM(CASE WHEN school_type_id = 2 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_junior_public,
			ROUND((SUM(CASE WHEN school_type_id = 3 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_senior_public,
			ROUND((SUM(CASE WHEN school_type_id = 4 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_combine_public,
			ROUND((SUM(CASE WHEN is_model = 'yes' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_technical
		"));

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $analytics->where('state_lga_id', $request->input('filters.lga'));
            }
        }
        $data = $analytics->first();
        $teacher = $teachers_analytics->first();
        $learners = $learners_analytics->first();
        return response()->json(['status' => true, 'data' => $data, 'teacher_analytics' => $teacher, 'learners_analytics' => $learners]);
    }
    public function get_school_type(Request $request)
    {
        $data = SchoolType::query();
        return response()->json(['status' => true, 'data' => $data->get()]);
    }


    public function get_school_lga_analytics(Request $request)
    {
        $where = "";
        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
        COUNT(s.id) AS TOTAL,
        IF((SUM(s.school_type_id = 4) IS NULL), 0, SUM(s.school_type_id = 4)) AS COMBINE_TOTAL,
        IF((SUM(s.school_type_id = 4 AND school_category = 'public') IS NULL), 0, SUM(s.school_type_id = 4 AND school_category = 'public')) AS COMBINE_PUBLIC,
        IF((SUM(s.school_type_id = 4 AND school_category = 'private') IS NULL), 0, SUM(s.school_type_id = 4 AND school_category = 'private')) AS COMBINE_PRIVATE,

        IF((SUM(s.school_type_id = 1) IS NULL), 0, SUM(s.school_type_id = 1)) AS PRIMARY_TOTAL,
        IF((SUM(s.school_type_id = 1 AND school_category = 'public') IS NULL), 0, SUM(s.school_type_id = 1 AND school_category = 'public')) AS PRIMARY_PUBLIC,
        IF((SUM(s.school_type_id = 1 AND school_category = 'private') IS NULL), 0, SUM(s.school_type_id = 1 AND school_category = 'private')) AS PRIMARY_PRIVATE,

        IF((SUM(s.school_type_id = 2) IS NULL), 0, SUM(s.school_type_id = 2)) AS JUNIOR_TOTAL,
        IF((SUM(s.school_type_id = 2 AND school_category = 'public') IS NULL), 0, SUM(s.school_type_id = 2 AND school_category = 'public')) AS JUNIOR_PUBLIC,
        IF((SUM(s.school_type_id = 2 AND school_category = 'private') IS NULL), 0, SUM(s.school_type_id = 2 AND school_category = 'private')) AS JUNIOR_PRIVATE,

        IF((SUM(s.school_type_id = 3) IS NULL), 0, SUM(s.school_type_id = 3)) AS SENIOR_TOTAL,
        IF((SUM(s.school_type_id = 3 AND school_category = 'public') IS NULL), 0, SUM(s.school_type_id = 3 AND school_category = 'public')) AS SENIOR_PUBLIC,
        IF((SUM(s.school_type_id = 3 AND school_category = 'private') IS NULL), 0, SUM(s.school_type_id = 3 AND school_category = 'private')) AS SENIOR_PRIVATE

        FROM state_lgas sl
        LEFT JOIN schools s ON sl.id = s.state_lga_id $where
        WHERE sl.state_id = $state_id
        GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['COMBINE_TOTAL'] = array_map('intval', array_column($lgas, 'COMBINE_TOTAL'));
        $data['COMBINE_PUBLIC'] = array_map('intval', array_column($lgas, 'COMBINE_PUBLIC'));
        $data['COMBINE_PRIVATE'] = array_map('intval', array_column($lgas, 'COMBINE_PRIVATE'));

        $data['PRIMARY_TOTAL'] = array_map('intval', array_column($lgas, 'PRIMARY_TOTAL'));
        $data['PRIMARY_PUBLIC'] = array_map('intval', array_column($lgas, 'PRIMARY_PUBLIC'));
        $data['PRIMARY_PRIVATE'] = array_map('intval', array_column($lgas, 'PRIMARY_PRIVATE'));

        $data['JUNIOR_TOTAL'] = array_map('intval', array_column($lgas, 'JUNIOR_TOTAL'));
        $data['JUNIOR_PUBLIC'] = array_map('intval', array_column($lgas, 'JUNIOR_PUBLIC'));
        $data['JUNIOR_PRIVATE'] = array_map('intval', array_column($lgas, 'JUNIOR_PRIVATE'));

        $data['SENIOR_TOTAL'] = array_map('intval', array_column($lgas, 'SENIOR_TOTAL'));
        $data['SENIOR_PUBLIC'] = array_map('intval', array_column($lgas, 'SENIOR_PUBLIC'));
        $data['SENIOR_PRIVATE'] = array_map('intval', array_column($lgas, 'SENIOR_PRIVATE'));

        $data['LGA'] = array_column($lgas, 'lganame');
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_analytics(Request $request, $school_type_id = false)
    {
        $where = "";
        if ($school_type_id && $school_type_id > 0) {
            $where .= " AND s.school_type_id = $school_type_id ";
        }

        if ($request->school_category) {
            $where .= " AND s.school_category = '$request->school_category' ";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                    IF((SUM(u.user_type_id = 4) IS NULL), 0, SUM(u.user_type_id = 4)) AS TOTAL,
                    IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                    IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id $where
                    LEFT JOIN students stu ON stu.school_id = s.id
                    LEFT JOIN users u ON u.id = stu.user_id
                    WHERE sl.state_id = $state_id
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['LGA'] = array_column($lgas, 'lganame');

        return response()->json(['status' => true, 'data' => $data]);
    }


    public function get_teacher_analytics(Request $request, $school_type_id = false)
    {
        $where = "";
        if ($school_type_id && $school_type_id > 0) {
            $where .= " AND s.school_type_id = $school_type_id ";
        }
        if ($request->school_category) {
            $where .= " AND s.school_category = '$request->school_category' ";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                    IF((SUM(u.user_type_id = 3) IS NULL), 0, SUM(u.user_type_id = 3)) AS TOTAL,
                    IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                    IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id $where

                    LEFT JOIN teachers t ON t.school_id = s.id
                    LEFT JOIN users u ON u.id = t.user_id
                    WHERE sl.state_id = $state_id
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['LGA'] = array_column($lgas, 'lganame');
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_other_analytics(Request $request, $school_type_id = false)
    {
        $where = "";
        if ($school_type_id && $school_type_id > 0) {
            $where .= " AND s.school_type_id = $school_type_id ";
        }

        if ($request->school_category) {
            $where .= " AND s.school_category = '$request->school_category' ";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                    IF((SUM(u.user_type_id = 4) IS NULL), 0, SUM(u.user_type_id = 4)) AS TOTAL,
                    IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                    IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id $where
                    LEFT JOIN students stu ON stu.school_id = s.id
                    LEFT JOIN users u ON u.id = stu.user_id
                    WHERE sl.state_id = $state_id
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['LGA'] = array_column($lgas, 'lganame');

        return response()->json(['status' => true, 'data' => $data]);
    }
    public function student_class_registration(Request $request, $session_term = null)
    {
        $active_term = is_null($session_term) ? getActiveSessionTerm()->id : $session_term;
        $where = "";
        if ($request->has('lga') && $request->input('lga') > 0) {
            return $where .= " AND schools.state_lga_id = " . $request->input('lga');
            // dd($request->input('lga'));
        }

        if ($request->has('school_category') && $request->input('school_category') != '') {
            $where .= " AND schools.school_category = '$request->school_category'";
        }

        $data = DB::select("SELECT c.name, concat('#',SUBSTRING((lpad(hex(round(rand() * 10000000)),6,0)),-6)) AS bg_color, concat('#',SUBSTRING((lpad(hex(round(rand() * 10000000)),6,0)),-6)) AS hv_color, COUNT(r.id) AS total
                FROM registrations r
                JOIN users ON r.user_id = users.id
                JOIN students ON users.id = students.user_id
                JOIN schools ON students.school_id = schools.id
                JOIN class_schools cs ON cs.id = r.class_school_id
                JOIN class_descriptions cd ON cd.id = cs.class_description_id
                JOIN class_programmes cp ON cp.id = cd.class_programme_id
                JOIN classes c ON cp.classes_id = c.id
                WHERE r.session_term_id = $active_term  $where
                GROUP BY c.id ");

        $datas['label'] = array_column($data, 'name');
        $datas['bg_color'] = array_column($data, 'bg_color');
        $datas['hv_color'] = array_column($data, 'hv_color');
        $datas['total'] = array_column($data, 'total');

        return $datas;
    }
    public function moest_lgas(Request $request)
    {
        $state_lga = StateLga::where('state_id', config('moest.state_id'))->with('state');

        $ministry_staff = $request->user()->ministry_staff ?? false;

        if ($ministry_staff && $ministry_staff->staff_type == 'zonal' && $ministry_staff->zonal_lga_id) {
            $state_lga->where('id', $ministry_staff->zonal_lga_id);
        }

        return $state_lga->get();
    }
}
