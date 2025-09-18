<?php

namespace App\Http\Controllers\DataCollectionExcels;

use App\Http\Controllers\Controller;
use App\Models\CourseRegistration;
use App\Models\GuardianWard;
use App\Models\PhysicalChallenge;
use App\Models\Registration;
use App\Models\School;
use App\Models\Session;
use App\Models\SessionTerm;
use App\Models\StateLga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class StudentExcelController extends Controller
{
    public function get_student_details(Request $request)
    {
        // dd($request->all());
        $session_term = SessionTerm::with('session')->where('id',$request->filters['session_term_id'])->first();
        $session_term=$session_term['session']['session_name'];
        $current = explode("/",$session_term);
        $current_year = $current[0];
        $date = $current_year.'-01-01 00:00:01';
        //SQL NOW format = 2022-10-20 04:56:38
        // dd($date);
        $registrations = Registration::without(['class_school', 'session_term'])
            ->with('studentGuardian.guardianInfo.guardian', 'user.student.lga_of_birth', 'subjects')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('schools as sch', 'sch.id', 'cs.school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->join('users as u', 'u.id', 'registrations.user_id')
            ->join('students as stu', 'stu.user_id', 'registrations.user_id')
            ->join('state_lgas as lga', 'lga.id', 'sch.state_lga_id')
            ->select(
                'registrations.user_id',
                'registrations.school_id',
                'registrations.class_school_id',
                'registrations.session_term_id',
                'registrations.id as reg_id',
                'p.name as progname',
                'c.name as class_name',
                'c.id as class_id',
                'cd.name as class_desc_name',
                'u.id',
                'u.userid',
                'u.user_type_id',
                'u.fname',
                'u.lname',
                'u.mname',
                'u.sex',
                'u.dob',
                'u.lga_id',
                'u.address',
                'u.religion',
                'stu.birth_cert_no',
                'stu.lga_of_birth_id',
                'stu.physically_challenged',
                'stu.challenges_value',
                'stu.entry_session_id',
                DB::raw(
                    "DATE_FORMAT(FROM_DAYS(DATEDIFF('$date',u.dob)), '%Y') + 0 as age"
                )
            )
            ->orderBy('u.lname', 'asc')
            
            ;
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.gender'))) {
                if ($request->input('filters.gender') !== 'total') {
                    $registrations->where('u.sex', $request->input('filters.gender'));
                }
            }
            if (!is_null($request->input('filters.session_term_id'))) {
                $registrations->where('registrations.session_term_id', $request->input('filters.session_term_id'));
            }

            if (!is_null($request->input('filters.class_id'))) {
                $registrations->where('c.id', $request->input('filters.class_id'));
            }
            if ($request->input('filters.lga_id') != "none") {
                $registrations->where('lga.id', $request->input('filters.lga_id'));
            }
            if (isset($request->filters["sch_category"])) {
                if (!is_null($request->filters["sch_category"])) {
                    $registrations->where('sch.school_category', $request->filters["sch_category"]);
                }
            }
            if (isset($request->filters["sch_type"])) {
                if (!is_null($request->filters["sch_type"])) {
                    $registrations->where('sch.school_type_id', $request->filters["sch_type"]);
                }
            }
            
        }
        $registrations->orderBy('registrations.created_at', 'desc');
        $student_details = $registrations->paginate(1000);
        
        return response()->json(['details' => $student_details]);
    }

    public function get_school_student_details(Request $request)
    {
        // dd($request->all());
        $session_term = SessionTerm::with('session')->where('id', $request->filters['session_term_id'])->first();
        $session_term = $session_term['session']['session_name'];
        $current = explode("/", $session_term);
        $current_year = $current[0];
        $date = $current_year . '-01-01 00:00:01';
        //SQL NOW format = 2022-10-20 04:56:38
        // dd($date);
        $registrations = Registration::without(['class_school', 'session_term'])
        ->with('studentGuardian.guardianInfo.guardian', 'user.student.lga_of_birth', 'subjects')
        ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
        ->join('schools as sch', 'sch.id', 'cs.school_id')
        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
        ->join('programmes as p', 'p.id', 'cp.programme_id')
        ->join('classes as c', 'c.id', 'cp.classes_id')
        ->join('users as u', 'u.id', 'registrations.user_id')
        ->join('students as stu', 'stu.user_id', 'registrations.user_id')
        ->join('state_lgas as lga', 'lga.id', 'sch.state_lga_id')
        ->select(
            'registrations.user_id',
            'registrations.school_id',
            'registrations.class_school_id',
            'registrations.session_term_id',
            'registrations.id as reg_id',
            'p.name as progname',
            'c.name as class_name',
            'c.id as class_id',
            'cd.name as class_desc_name',
            'u.id',
            'u.userid',
            'u.user_type_id',
            'u.fname',
            'u.lname',
            'u.mname',
            'u.sex',
            'u.dob',
            'u.lga_id',
            'u.address',
            'u.religion',
            'stu.birth_cert_no',
            'stu.lga_of_birth_id',
            'stu.physically_challenged',
            'stu.challenges_value',
            'stu.entry_session_id',
            DB::raw(
                "DATE_FORMAT(FROM_DAYS(DATEDIFF('$date',u.dob)), '%Y') + 0 as age"
            )
        )
            ->orderBy('u.lname', 'asc');
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.gender'))) {
                if ($request->input('filters.gender') !== 'total') {
                    $registrations->where('u.sex', $request->input('filters.gender'));
                }
            }
            if (!is_null($request->input('filters.session_term_id'))) {
                $registrations->where('registrations.session_term_id', $request->input('filters.session_term_id'));
            }

            if (!is_null($request->input('filters.school_id'))) {
                $registrations->where('registrations.school_id', $request->input('filters.school_id'));
            }

            if (!is_null($request->input('filters.class_id'))) {
                $registrations->where('c.id', $request->input('filters.class_id'));
            }
            if ($request->input('filters.lga_id') != "none") {
                $registrations->where('lga.id', $request->input('filters.lga_id'));
            }
            if (isset($request->filters["sch_category"])) {
                if (!is_null($request->filters["sch_category"])) {
                    $registrations->where('sch.school_category', $request->filters["sch_category"]);
                }
            }
            if (isset($request->filters["sch_type"])) {
                if (!is_null($request->filters["sch_type"])) {
                    $registrations->where('sch.school_type_id', $request->filters["sch_type"]);
                }
            }
        }
        $registrations->orderBy('registrations.created_at', 'desc');
        $student_details = $registrations->paginate(3);

        return response()->json(['details' => $student_details]);
    }

    public function download_student_details(Request $request)
    {
        $student_details = $request->filters["downloadData"];

        $session_id = SessionTerm::where('id', $request->filters["session_term_id"])->first()->session_id;
        $session_name = Session::where('id', $session_id)->first()->session_name;

        if (isset($request->filters["lga"])) {
            $lga_name = StateLga::where('id', $request->filters["lga"])->first()->lganame;
        }
        $spreadsheet = new Spreadsheet();

        $spreadsheet->getProperties()
            ->setCreator("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA")
            ->setLastModifiedBy("Admin")
            ->setTitle("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA")
            ->setSubject("school")
            //  ->setManager("8ukkjkii")
            ->setDescription("DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS")
            ->setKeywords("office 2007 openxml School List ")
            ->setCategory("Uploadable format");


        $sheet = $spreadsheet->getActiveSheet();

        // $sheet->protectCells('A1:A10', 'Olamideerdtfyghj');
        // $sheet->getProtection()->setSheet(true);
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
                    'argb' => '7daf7c',
                ],
            )

        );
        $styleNewColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFEC8B',
                ],
            )

        );
        $styleNewerColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'ADD8E6',
                ],
            )

        );

        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1:H1')->getFont()->setSize(14);
        $sheet->setCellValue('A1', strtoupper("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA"));
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A1:H2')->applyFromArray($styleColorArray);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', strtoupper("DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS"));
        $sheet->getStyle('A2:H2')->getFont()->setSize(12);

        $sheet->getStyle('A2:H2')->getFont()->setBold(true);

        $sheet->mergeCells('A3:H3');
        $sheet->getStyle('A3:H3')->getFont()->setSize(12);
        $sheet->setCellValue('A3', strtoupper("LEARNERS' DETAILS FOR " . $session_name . " ACADEMIC SESSION"));
        $sheet->getStyle('A3:H3')->getFont()->setBold(true);
        $sheet->getStyle('A3:H3')->applyFromArray($styleColorArray);

        if (isset($request->filters["school_id"])) {
            if (isset($request->filters["school_category"])) {
                $sheet->getStyle('B6:M6')->getFont()->setSize(12);
                $sheet->setCellValue('B6', strtoupper("SCHOOL CATEGORY:  " . $request->filters["school_category"]));
                $sheet->getStyle('B6')->getFont()->setBold(true);
                $sheet->mergeCells('B6:C6');
            } else {
                $sheet->getStyle('B6:M6')->getFont()->setSize(12);
                $sheet->setCellValue('B6', strtoupper("SCHOOL CATEGORY:  Not Selected"));
                $sheet->getStyle('B6')->getFont()->setBold(true);
                $sheet->mergeCells('B6:C6');
            }

            $sheet->setCellValue('B7', strtoupper("NAME OF SCHOOL:"));
            $sheet->getStyle('B7')->getFont()->setBold(true);

            $sheet->setCellValue('C7', strtoupper($request->filters["school_id"]["school_name"]));
            $sheet->getStyle('C7')->getFont()->setBold(true);
            $sheet->mergeCells('C7:D7');

            if (isset($request->filters["lga"])) {
                $sheet->setCellValue('B8', strtoupper("LGA:  " . $lga_name));
                $sheet->getStyle('B8')->getFont()->setBold(true);
                $sheet->mergeCells('B8:C8');
            }

            $sch_details = School::where('id', $request->filters["school_id"]["id"])->first();

            $sheet->setCellValue('D6', strtoupper("SCHOOL EMAIL: ") . $sch_details->school_email);
            $sheet->getStyle('D6')->getFont()->setBold(true);
            $sheet->mergeCells('D6:E6');

            $sheet->setCellValue('F6', strtoupper("SCHOOL ADDRESS: ") . $sch_details->address);
            $sheet->getStyle('F6')->getFont()->setBold(true);
            $sheet->mergeCells('F6:I6');

            $sheet->setCellValue('D8', strtoupper("SCHOOL COORDINATE:   Latitude:  " . $sch_details->latitude . '°' . "     Longitude:  " . $sch_details->longitude . '°'));
            $sheet->getStyle('D8')->getFont()->setBold(true);
            $sheet->mergeCells('D8:E8');

            $sheet->setCellValue('F8', strtoupper("SCHOOL TYPE: ") . $sch_details->school_category);
            $sheet->getStyle('F8')->getFont()->setBold(true);
            $sheet->mergeCells('F8:I8');
        }


        $sheet->setCellValue('A9', strtoupper("SECTION A: PERSONAL INFORMATION"));
        $sheet->getStyle('A9')->getFont()->setBold(true);
        $sheet->mergeCells('A9:M9');
        $sheet->getStyle('A9')->applyFromArray($styleColorArray);

        $sheet->setCellValue('N9', strtoupper("SECTION B: SCHOOL DETAILS"));
        $sheet->getStyle('N9')->getFont()->setBold(true);
        $sheet->mergeCells('N9:Y9');
        $sheet->getStyle('N9')->applyFromArray($styleNewColorArray);

        $sheet->setCellValue('Z9', strtoupper("SECTION B: PARENT/GUARDIAN INFORMATION"));
        $sheet->getStyle('Z9')->getFont()->setBold(true);
        $sheet->mergeCells('Z9:AF9');
        $sheet->getStyle('Z9')->applyFromArray($styleNewerColorArray);

        $sheet->setCellValue('A10', strtoupper("S/N"));
        $sheet->getStyle('A10')->getFont()->setBold(true);

        $sheet->setCellValue('B10', strtoupper("SURNAME"));
        $sheet->getStyle('B10')->getFont()->setBold(true);

        $sheet->setCellValue('C10', strtoupper("FIRST NAME"));
        $sheet->getStyle('C10')->getFont()->setBold(true);

        $sheet->setCellValue('D10', strtoupper("MIDDLE NAME"));
        $sheet->getStyle('D10')->getFont()->setBold(true);

        $sheet->setCellValue('E10', strtoupper("GENDER"));
        $sheet->getStyle('E10')->getFont()->setBold(true);

        $sheet->setCellValue('F10', strtoupper("DATE OF BIRTH (DD/MM/YYYY)"));
        $sheet->getStyle('F10')->getFont()->setBold(true);

        $sheet->setCellValue('G10', strtoupper("AGE"));
        $sheet->getStyle('G10')->getFont()->setBold(true);

        $sheet->setCellValue('H10', strtoupper("BIRTH IDENTIFICATION (NATIONAL POPULATION COMMISSION (NPC) BIRTH CERTIFICATE, AFFIDAVIT OR NONE"));
        $sheet->getStyle('H10')->getFont()->setBold(true);

        $sheet->setCellValue('I10', strtoupper("LGA OF BIRTH"));
        $sheet->getStyle('I10')->getFont()->setBold(true);

        $sheet->setCellValue('J10', strtoupper("NATIONALITY"));
        $sheet->getStyle('J10')->getFont()->setBold(true);

        $sheet->setCellValue('K10', strtoupper("STATE OF ORIGIN"));
        $sheet->getStyle('K10')->getFont()->setBold(true);

        $sheet->setCellValue('L10', strtoupper("LGA OF ORIGIN"));
        $sheet->getStyle('L10')->getFont()->setBold(true);

        $sheet->setCellValue('M10', strtoupper("Challenges"));
        $sheet->getStyle('M10')->getFont()->setBold(true);

        $sheet->setCellValue('N10', strtoupper("NAME OF SCHOOL"));
        $sheet->getStyle('N10')->getFont()->setBold(true);

        $sheet->setCellValue('O10', strtoupper("SCHOOL ADDRESS"));
        $sheet->getStyle('O10')->getFont()->setBold(true);

        $sheet->setCellValue('P10', strtoupper("LOCAL GOVERNMENT AREA / ZONE THAT THE SCHOOL IS LOCATED"));
        $sheet->getStyle('P10')->getFont()->setBold(true);

        $sheet->setCellValue('Q10', strtoupper("SCHOOL LOCATION"));
        $sheet->getStyle('Q10')->getFont()->setBold(true);

        $sheet->setCellValue('R10', strtoupper("SCHOOL CATEGORY"));
        $sheet->getStyle('R10')->getFont()->setBold(true);

        $sheet->setCellValue('S10', strtoupper("LEVEL OF EDUCATION OFFERED"));
        $sheet->getStyle('S10')->getFont()->setBold(true);

        $sheet->setCellValue('T10', strtoupper("LEARNER'S PRESENT CLASS"));
        $sheet->getStyle('T10')->getFont()->setBold(true);

        $sheet->setCellValue('U10', strtoupper("REASON FOR BEING IN PRESENT CLASS"));
        $sheet->getStyle('U10')->getFont()->setBold(true);

        $sheet->setCellValue('V10', strtoupper("CLASS ARM"));
        $sheet->getStyle('V10')->getFont()->setBold(true);

        $sheet->setCellValue('W10', strtoupper("YEAR OF ADMISSION"));
        $sheet->getStyle('W10')->getFont()->setBold(true);

        $sheet->setCellValue('X10', strtoupper("LEARNER ID"));
        $sheet->getStyle('X10')->getFont()->setBold(true);

        $sheet->setCellValue('Y10', strtoupper("SUBJECTS OFFERED"));
        $sheet->getStyle('Y10')->getFont()->setBold(true);

        $sheet->setCellValue('Z10', strtoupper("TITLE"));
        $sheet->getStyle('Z10')->getFont()->setBold(true);

        $sheet->setCellValue('AA10', strtoupper("NAME"));
        $sheet->getStyle('AA10')->getFont()->setBold(true);

        $sheet->setCellValue('AB10', strtoupper("RELATIONSHIP"));
        $sheet->getStyle('AB10')->getFont()->setBold(true);

        $sheet->setCellValue('AC10', strtoupper("HOME ADDRESS"));
        $sheet->getStyle('AC10')->getFont()->setBold(true);

        $sheet->setCellValue('AD10', strtoupper("OCCUPATION"));
        $sheet->getStyle('AD10')->getFont()->setBold(true);

        $sheet->setCellValue('AE10', strtoupper("EMAIL ADDRESS"));
        $sheet->getStyle('AE10')->getFont()->setBold(true);

        $sheet->setCellValue('AF10', strtoupper("PHONE NUMBER"));
        $sheet->getStyle('AF10')->getFont()->setBold(true);

        //SETTING WIDTH
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(24);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(30);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(10);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(30);
        $sheet->getColumnDimension('K')->setWidth(30);
        $sheet->getColumnDimension('L')->setWidth(30);
        $sheet->getColumnDimension('M')->setWidth(60);
        $sheet->getColumnDimension('N')->setWidth(70);
        $sheet->getColumnDimension('O')->setWidth(70);
        $sheet->getColumnDimension('P')->setWidth(30);
        $sheet->getColumnDimension('Q')->setWidth(30);
        $sheet->getColumnDimension('R')->setWidth(30);
        $sheet->getColumnDimension('S')->setWidth(30);
        $sheet->getColumnDimension('T')->setWidth(30);
        $sheet->getColumnDimension('U')->setWidth(30);
        $sheet->getColumnDimension('V')->setWidth(30);
        $sheet->getColumnDimension('W')->setWidth(30);
        $sheet->getColumnDimension('X')->setWidth(30);
        $sheet->getColumnDimension('Y')->setWidth(80);
        $sheet->getColumnDimension('Z')->setWidth(30);
        $sheet->getColumnDimension('AA')->setWidth(60);
        $sheet->getColumnDimension('AB')->setWidth(30);
        $sheet->getColumnDimension('AC')->setWidth(30);
        $sheet->getColumnDimension('AD')->setWidth(30);
        $sheet->getColumnDimension('AE')->setWidth(30);
        $sheet->getColumnDimension('AF')->setWidth(30);


        // TEXT CENTER
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A4')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('K6')->getAlignment()->setHorizontal('center');
        $sheet->getRowDimension('10')->setRowHeight(30);
        $sheet->getStyle('Y1:Z999')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('M1:N999')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('N9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('P')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('U')->getAlignment()->setHorizontal('center')->setWrapText(true);
        $sheet->getStyle('z')->getAlignment()->setHorizontal('center');

        // Setting Vertical Center
        $sheet->getStyle('A')->getAlignment()->setVertical('center');
        $sheet->getStyle('B')->getAlignment()->setVertical('center');
        $sheet->getStyle('C')->getAlignment()->setVertical('center');
        $sheet->getStyle('D')->getAlignment()->setVertical('center');
        $sheet->getStyle('E')->getAlignment()->setVertical('center');
        $sheet->getStyle('F')->getAlignment()->setVertical('center');
        $sheet->getStyle('G')->getAlignment()->setVertical('center');
        $sheet->getStyle('H')->getAlignment()->setVertical('center');
        $sheet->getStyle('I')->getAlignment()->setVertical('center');
        $sheet->getStyle('J')->getAlignment()->setVertical('center');
        $sheet->getStyle('K')->getAlignment()->setVertical('center');
        $sheet->getStyle('L')->getAlignment()->setVertical('center');
        $sheet->getStyle('M')->getAlignment()->setVertical('center');
        $sheet->getStyle('N')->getAlignment()->setVertical('center');
        $sheet->getStyle('O')->getAlignment()->setVertical('center');
        $sheet->getStyle('P')->getAlignment()->setVertical('center');
        $sheet->getStyle('Q')->getAlignment()->setVertical('center');
        $sheet->getStyle('R')->getAlignment()->setVertical('center');
        $sheet->getStyle('S')->getAlignment()->setVertical('center');
        $sheet->getStyle('T')->getAlignment()->setVertical('center');
        $sheet->getStyle('U')->getAlignment()->setVertical('center');
        $sheet->getStyle('V')->getAlignment()->setVertical('center');
        $sheet->getStyle('W')->getAlignment()->setVertical('center');
        $sheet->getStyle('X')->getAlignment()->setVertical('center');
        $sheet->getStyle('Y')->getAlignment()->setVertical('center');
        $sheet->getStyle('Z')->getAlignment()->setVertical('center');
        $sheet->getStyle('AA')->getAlignment()->setVertical('center');
        $sheet->getStyle('AB')->getAlignment()->setVertical('center');
        $sheet->getStyle('AC')->getAlignment()->setVertical('center');
        $sheet->getStyle('AD')->getAlignment()->setVertical('center');
        $sheet->getStyle('AE')->getAlignment()->setVertical('center');
        $sheet->getStyle('AF')->getAlignment()->setVertical('center');

        for ($i = 0; $i < count($student_details); $i++) {
            // $dob = $student_details[$i]["dob"];
            // $age =  calculateAge($dob);

            $registered_subjects = false;
            $student_subjects = false;
            $subjects = false;
            if (count($student_details[$i]['subjects'])) {
                $registered_subjects = $student_details[$i]['subjects'];
                $subjects = array_column(array_column($registered_subjects, 'subject'), 'subject_name');
                $student_subjects = implode(',', $subjects);
            }

            $parentDetails = false;
            $parentDetails = false;
            $parentInfo = false;
            if (count($student_details[$i]['student_guardian'])) {
                $parentInfo = $student_details[$i]['student_guardian'][0]['guardian_info'];
                $parentDetails = $student_details[$i]['student_guardian'][0]['guardian_info']['guardian'];
            }

            $lga_origin =false;
            if (!is_null($student_details[$i]["user"])) {
                $lga_origin = $student_details[$i]['user']['lga'];
            }
            $lga_birth = null;
            //  return $student_details[$i]["user"];
            if (!is_null($student_details[$i]["user"])) {
                if (!is_null($student_details[$i]['user']['student']['lga_of_birth'])) {
                    $lga_birth = $student_details[$i]['user']['student']['lga_of_birth']['lganame'];
                }
            }
                  
            $sheet->setCellValue('A' . $i + 11, $i + 1);
            $sheet->setCellValue('B' . $i + 11, strtoupper($student_details[$i]["lname"]));

            $sheet->setCellValue('C' . $i + 11, strtoupper($student_details[$i]["fname"]));
            $sheet->setCellValue('D' . $i + 11, strtoupper($student_details[$i]["mname"]));
            $sheet->setCellValue('E' . $i + 11, strtoupper($student_details[$i]["sex"]));
            $sheet->setCellValue('F' . $i + 11, strtoupper($student_details[$i]["dob"]));
            $sheet->setCellValue('G' . $i + 11, strtoupper($student_details[$i]["age"]));
            $sheet->getStyle('G' . $i + 11)->getAlignment()->setHorizontal('left');
            $sheet->setCellValue('H' . $i + 11, strtoupper($student_details[$i]["birth_cert_no"]));
            $sheet->setCellValue('I' . $i + 11, strtoupper($lga_birth));
            $sheet->setCellValue('J' . $i + 11, strtoupper("NIGERIAN"));
            $sheet->setCellValue('K' . $i + 11, $lga_origin ? strtoupper($lga_origin["state"]["stname"]) : '');
            $sheet->setCellValue('L' . $i + 11, $lga_origin ? strtoupper($lga_origin["lganame"]) : '');
            $student_challenge = $student_details[$i]["challenges_value"];
            // dd(gettype($student_challenge));
            if ($student_challenge != 'null' && $student_challenge != null) {
                $student_challenge = json_decode($student_challenge, true);
                $studentChallenge = [];
                foreach ($student_challenge as $key => $value) {
                    $challenges = PhysicalChallenge::where('id', $value)->first()->name;
                    $studentChallenge[] = $challenges;
                }
            }
            $sch_det=false;
            if (!is_null($student_details[$i]['school'])) {
                $sch_det = $student_details[$i]['school'];
            }

            $sheet->setCellValue('N' . $i + 11, strtoupper($sch_det['school_name']));
            $sheet->setCellValue('O' . $i + 11, strtoupper($sch_det['address']));
            $sheet->setCellValue('P' . $i + 11, strtoupper($sch_det['lga']["lganame"]));
            $sheet->setCellValue('Q' . $i + 11, strtoupper('LONG: ' . $sch_det['longitude'] . '°' . '  ' . 'LAT : ' . $sch_det['latitude'] . '°'));
            $sheet->setCellValue('R' . $i + 11, strtoupper($sch_det['school_category']));
            $sheet->setCellValue('S' . $i + 11, strtoupper($student_details[$i]["progname"]));
            $sheet->setCellValue('T' . $i + 11, strtoupper($student_details[$i]["class_name"]));
            $sheet->setCellValue('V' . $i + 11, strtoupper($student_details[$i]["class_desc_name"]));
            if ($student_details[$i]["entry_session_id"] != null) {
                $entry_session = Session::where('id', $student_details[$i]["entry_session_id"])->first()->session_name;
                $sheet->setCellValue('W' . $i + 11, strtoupper($entry_session));
            }
            $sheet->setCellValue('X' . $i + 11, strtoupper($student_details[$i]["userid"]));
            $sheet->setCellValue('Y' . $i + 11, strtoupper($student_subjects));

            if (isset($parentDetails['title'])) {
                $sheet->setCellValue('Z' . $i + 11, strtoupper($parentDetails['title']));
            }

            if (isset($parentInfo['lname'])) {
                $sheet->setCellValue('AA' . $i + 11, strtoupper($parentInfo['lname'] . ' ' . $parentInfo['fname'] . ' ' . $parentInfo['mname']));
            }
            if (isset($parentDetails['relationship'])) {
                $sheet->setCellValue('AB' . $i + 11, strtoupper($parentDetails['relationship']));
            }
            if (isset($parentInfo['address'])) {
                $sheet->setCellValue('AC' . $i + 11, strtoupper($parentInfo['address']));
            }
            if (isset($parentDetails['occupation'])) {
                $sheet->setCellValue('AD' . $i + 11, strtoupper($parentDetails['occupation']));
            }
            if (isset($parentInfo['email'])) {
                $sheet->setCellValue('AE' . $i + 11, $parentInfo['email']);
            }
            if (isset($parentInfo['phone'])) {
                $sheet->setCellValue('AF' . $i + 11, strtoupper($parentInfo['phone']));
            }
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //return spreadsheet to the client side for download
        $excel = $writer->save('php://output');
        return response()->json(['details' => $student_details, 'excel' => $excel]);
    }
}
