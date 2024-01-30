<?php

namespace App\Http\Controllers\ScriptDistribution;

use App\Http\Controllers\Controller;
use App\Models\AdmissionBeceResult;
use App\Models\Applicant;
use App\Models\Bece;
use App\Models\BeceExamResult;
use App\Models\MinistryStaff;
use App\Models\NewBece;
use App\Models\NewBeceExamResult;
use App\Models\School;
use App\Models\SchScriptDistribution;
use App\Models\Session;
use App\Models\SpaScriptDistribution;
use App\Models\StateLga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('ScriptDistribution/Report/Index');
    }

    public function get_school_data(Request $request)
    {
        $lga = $request->filters["local_govt_id"];
        $category = $request->filters["category"];
        $session = $request->filters["ses_id"];
        $result_type = $request->filters["type"];

        $schools = SchScriptDistribution::select('*', 'schools.school_category')
            ->join('schools', 'schools.id', 'sch_script_distributions.mapped_sch_id')
            ->where(['session' => $session, 'allocated_lga_id' => $lga, 'schools.school_category' => $category]);
        if ($request->has("filters")) {
            if (!is_null($request->input("filters.search"))) {
                $schools = SchScriptDistribution::select('*', 'schools.school_category')
                    ->join('schools', 'schools.id', 'sch_script_distributions.mapped_sch_id')
                    ->where(['session' => $session]);
                $schools->where('schools.school_name', 'LIKE', '%' . $request->filters["search"] . '%')
                    ->orWhere('schools.school_code', 'LIKE', '%' . $request->filters["search"] . '%');
            }
        }
        if ($request->has("filters")) {
            if (!is_null($request->input("filters.clicked_search"))) {
                $schools = SchScriptDistribution::select('*', 'schools.school_category')
                    ->join('schools', 'schools.id', 'sch_script_distributions.mapped_sch_id')
                    ->where(['session' => $session]);
                $schools->where('schools.school_name', 'LIKE', '%' . $request->filters["clicked_search"] . '%');
            }
        }
        $schools = $schools->orderBy('schools.school_name', 'ASC')->paginate(200)->toArray();
        $my_school = [];
        $count_uploaded = '';
        if ($result_type == 'cas') {
            $count_uploaded = "count(if(ber.ca_computed != 0, 1, NULL)) as total_sub_uploaded";
        }
        if ($result_type == 'cbt') {
            $count_uploaded = "count(if(ber.Exam1 != 0, 1, NULL)) as total_sub_uploaded";
        }
        if ($result_type == 'theory') {
            $count_uploaded = "count(if(ber.Exam2 != 0, 1, NULL)) as total_sub_uploaded";
        }

        if ($result_type == 'all') {
            $count_uploaded = "count(if(Exam1 != 0, 1, NULL) && if(ber.Exam2 !=0,1,NULL) && if(ber.ca_computed != 0,1, NULL)) as total_sub_uploaded";
        }

        foreach ($schools["data"] as $key => $value1) {
            $getSchoolBece = NewBece::where(['prev_sch_id' => $value1['mapped_sch_id'], 'admissions.session_id' => $session])
                ->join('users as u', 'u.id', 'new_beces.user_id')
                ->join('new_bece_exam_results as ber', 'ber.bece_id', 'new_beces.id')
                ->join('admissions', 'admissions.id', 'new_beces.admission_id')
                ->join('subjects as sub', 'sub.id', 'ber.subject_id')
                ->select(
                    'sub.subject_code',
                    'sub.subject_name',
                    'sub.id as subject_id', //'ssd.mapped_teacher_id as teacher_id',
                    DB::raw($count_uploaded),
                    DB::raw("COUNT(DISTINCT(bece_id)) as total_applicants")
                )
                ->groupBy('ber.subject_id')
                ->get();
            
            // dd($getSchoolBece);
            $schoolSubjectAndApplicantData = [];
            $my_subject = [];
            
            foreach ($getSchoolBece as $key => $value2) {
                $schoolSubjectAndApplicantData['subject_id'] = $value2['subject_id'];
                $schoolSubjectAndApplicantData['subject_name'] = $value2['subject_name'];
                $schoolSubjectAndApplicantData['subject_code'] = $value2['subject_code'];
                $schoolSubjectAndApplicantData['total_sub_uploaded'] = $value2['total_sub_uploaded'];
                $schoolSubjectAndApplicantData['total_applicants'] = $value2['total_applicants'];
                $schoolSubjectAndApplicantData['allocated_school'] = $value1["id"];

                $teacher = SpaScriptDistribution::where([
                    'session_id' => $session,
                    'allocated_sch_id' => $value1['id'],
                    'subject_id' => $value2['subject_id']
                ])
                    ->select('spa_script_distributions.mapped_teacher_id', 'spa_script_distributions.subject_id')->first();
                $schoolSubjectAndApplicantData['teacher_id'] = $teacher['mapped_teacher_id'] ?? false;
                $my_subject[] = $schoolSubjectAndApplicantData;
            }
            $value1['subjectApplicantAnalytics'] = $my_subject;

            $my_school[] = $value1;
        }
        return response()->json(['status' => true, 'schools' => $my_school]);
    }
    public function get_total_uploaded_std(Request $request)
    {
        // dd($request->all());
        $session = $request->filters["ses_id"];
        $staff_type = $request->filters["staff_type"];
        $result_type = $request->filters["type"];
        $category = $request->filters["category"];
        // dd($category);
        $lg_place_holder = '';

        $zonal_lga_id = $request->filters["zonal_lga_id"];

        $count_uploaded = 'count(IF(new_bece_exam_results.CA1 AND new_bece_exam_results.CA2 AND new_bece_exam_results.CA3 AND new_bece_exam_results.Exam1 and new_bece_exam_results.Exam2, 1, null)) as uploadedPerStudent';
        if ($result_type == 'cas') {
            $count_uploaded = "count(IF(new_bece_exam_results.CA1 AND new_bece_exam_results.CA2 AND new_bece_exam_results.CA3, 1, null)) as uploadedPerStudent";
        }
        if ($result_type == 'cbt') {
            $count_uploaded = "count(IF(new_bece_exam_results.Exam1, 1, null)) as uploadedPerStudent";
        }
        if ($result_type == 'theory') {
            $count_uploaded = "count(IF(new_bece_exam_results.Exam2, 1, null)) as uploadedPerStudent";
        }

        if ($result_type == 'all') {
            $count_uploaded = "count(IF(new_bece_exam_results.CA1 AND new_bece_exam_results.CA2 AND new_bece_exam_results.CA3 AND new_bece_exam_results.Exam1 and new_bece_exam_results.Exam2, 1, null)) as uploadedPerStudent";
        }
        $junior_co = '';
        $combined_co = '';
        if ($staff_type == 'zonal') {
            $junior_co = 'and schools.state_lga_id =' . $zonal_lga_id;
            $combined_co = 'and schools.state_lga_id =' . $zonal_lga_id;
            $lg_place_holder = ' and schools.school_category = ' . "'" . $category . "'";
        }


        if ($staff_type == 'administrative') {
            // $continuation = null;
            if (isset($request->filters["local_govt_id"])) {
                $lga = $request->filters["local_govt_id"];
                $lg_place_holder = ' and schools.state_lga_id =' . $lga . ' and schools.school_category = ' . "'" . $category . "'";
            }
        }

        //Getting for junior schools
        $junior_count = DB::select("
                select $count_uploaded
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session and schools.school_type_id = 2 $junior_co $lg_place_holder) 
                group by bece_id having uploadedPerStudent > 8;
            ");
        $totalUploadedResultJunior = count($junior_count);


        //Getting for Combined schools
        $count_combined = DB::select("
                select $count_uploaded
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session and schools.school_type_id = 4 $combined_co $lg_place_holder) 
                group by bece_id having uploadedPerStudent > 8;
            ");
        $totalUploadedResultCombined = count($count_combined);

        return response()->json([
            'totalUploadedResultJunior' => $totalUploadedResultJunior ? $totalUploadedResultJunior : 0,
            'totalUploadedResultCombined' => $totalUploadedResultCombined ? $totalUploadedResultCombined : 0
        ]);
    }
    public function get_total_applicants(Request $request)
    {
        $session = $request->filters["ses_id"];
        $staff_type = $request->filters["staff_type"];
        $category = $request->filters["category"];
        $zonal_lga_id = $request->filters["zonal_lga_id"];
        $continuation = '';
        $combinedContinue = '';
        $lg_place_holder = '';

        if ($staff_type == 'zonal') {
            $continuation = 'AND ssd.allocated_lga_id=' . $zonal_lga_id;
            $lg_place_holder = ' and schools.school_category = ' . "'" . $category . "'";
        }
        if ($staff_type == 'administrative') {
            $continuation = null;
            if (isset($request->filters["local_govt_id"])) {
                $lga = $request->filters["local_govt_id"];
                $lg_place_holder = ' and schools.state_lga_id =' . $lga . ' and schools.school_category = ' . "'" . $category . "'";
            }
        }
        // dd($lg_place_holder);
        $schools = DB::select("
            select SUM((select count(id) FROM new_beces where new_beces.prev_sch_id=ssd.mapped_sch_id))
            as total_junior_applicant,(
                select SUM((select count(id) FROM new_beces where new_beces.prev_sch_id=ssd.mapped_sch_id))
                from sch_script_distributions as ssd
                join schools on schools.id = ssd.mapped_sch_id where ssd.session=$session  $continuation AND school_type_id=4 $lg_place_holder
            ) as total_combined_applicant from sch_script_distributions as ssd
            join schools on schools.id = ssd.mapped_sch_id where ssd.session = $session  $continuation AND school_type_id=2 $lg_place_holder ;
        ");
        $totalApplicants_junior = (int)$schools[0]->total_junior_applicant;
        $totalApplicants_combined = (int)$schools[0]->total_combined_applicant;
        return response()->json([
            'totalApplicants_combined' => $totalApplicants_combined ? $totalApplicants_combined : 0,
            'totalApplicants_junior' => $totalApplicants_junior ? $totalApplicants_junior : 0
        ]);
    }
    public function get_student_list(Request $request)
    {
        $subjectId = $request->filters["sub_id"];
        $schoolId = $request->filters["sch_id"];
        $session = $request->filters["session"];
        $result_type = $request->filters["exam_type"];
        
        $studentsInSelectedSchool = NewBece::where(['prev_sch_id' => $schoolId, "ad.session_id" => $session, "abr.subject_id" => $subjectId])
            ->join('new_bece_exam_results as abr', 'abr.bece_id', 'new_beces.id')
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->join('admissions as ad', 'ad.id', 'new_beces.admission_id')
            ->select('new_beces.applicant_number', 'u.fname', 'u.mname', 'u.lname', 'u.sex as gender', 'u.image', 'abr.*')
            ->orderBy('u.lname', 'ASC')
            ->get();
        $uploadedStudents = [];
        $unUploadedStudents = [];
        if ($result_type == "theory") {
            foreach ($studentsInSelectedSchool as $key => $value1) {
                if ($value1["subject_id"] == $subjectId) {
                    if ($value1["Exam2"] != null || $value1["Exam2"] != 0) {
                        $ar = [
                            "student_fullname" => $value1["lname"] . ' ' . $value1["fname"] . ' ' . $value1["mname"],
                            "application_number" => $value1["applicant_number"],
                            "gender" => $value1["gender"],
                            "image" => $value1["image"],
                            "score" => (int)$value1['Exam2'],
                        ];
                        array_push($uploadedStudents, $ar);
                    }
                }
            }
            foreach ($studentsInSelectedSchool as $key => $value1) {
                if ($value1["subject_id"] == $subjectId) {
                    if ($value1["Exam2"] == null || $value1["Exam2"] == 0) {
                        $ar = [
                            "student_fullname" => $value1["fname"] . ' ' . $value1["mname"] . ' ' . $value1["lname"],
                            "application_number" => $value1["applicant_number"],
                            "gender" => $value1["gender"],
                            "image" => $value1["image"],
                            "score" => 0,
                        ];
                        array_push($unUploadedStudents, $ar);
                    }
                }
            }
        }
        if ($result_type == "cas") {
            foreach ($studentsInSelectedSchool as $key => $value1) {
                if ($value1["subject_id"] == $subjectId) {
                    if ($value1["ca_computed"] != null || $value1["ca_computed"] != 0) {
                        $ar = [
                            "student_fullname" => $value1["lname"] . ' ' . $value1["fname"] . ' ' . $value1["mname"],
                            "application_number" => $value1["applicant_number"],
                            "gender" => $value1["gender"],
                            "image" => $value1["image"],
                            "ca" => (int)$value1['ca_computed'],
                        ];
                        array_push($uploadedStudents, $ar);
                    }
                }
            }
            foreach ($studentsInSelectedSchool as $key => $value1) {
                if ($value1["subject_id"] == $subjectId) {
                    if ($value1["ca_computed"] == null || $value1["ca_computed"] == 0) {
                        $ar = [
                            "student_fullname" => $value1["fname"] . ' ' . $value1["mname"] . ' ' . $value1["lname"],
                            "application_number" => $value1["applicant_number"],
                            "gender" => $value1["gender"],
                            "image" => $value1["image"],
                            "cas" => 0,
                        ];
                        array_push($unUploadedStudents, $ar);
                    }
                }
            }
        }
        if ($result_type == "cbt") {
            foreach ($studentsInSelectedSchool as $key => $value1) {
                if ($value1["subject_id"] == $subjectId) {
                    if ($value1["Exam1"] != null || $value1["Exam1"] != 0) {
                        $ar = [
                            "student_fullname" => $value1["lname"] . ' ' . $value1["fname"] . ' ' . $value1["mname"],
                            "application_number" => $value1["applicant_number"],
                            "gender" => $value1["gender"],
                            "image" => $value1["image"],
                            "cbt" => (int)$value1['Exam1'],
                        ];
                        array_push($uploadedStudents, $ar);
                    }
                }
            }
            foreach ($studentsInSelectedSchool as $key => $value1) {
                if ($value1["subject_id"] == $subjectId) {
                    if ($value1["Exam1"] == null || $value1["Exam1"] == 0) {
                        $ar = [
                            "student_fullname" => $value1["fname"] . ' ' . $value1["mname"] . ' ' . $value1["lname"],
                            "application_number" => $value1["applicant_number"],
                            "gender" => $value1["gender"],
                            "image" => $value1["image"],
                            "cbt" => 0,
                        ];
                        array_push($unUploadedStudents, $ar);
                    }
                }
            }
        }
        if ($result_type == "all") {
            foreach ($studentsInSelectedSchool as $key => $value1) {
                if ($value1["subject_id"] == $subjectId) {
                    if (
                        ($value1["Exam1"] != null || $value1["Exam1"] != 0) &&
                        ($value1["Exam2"] != null || $value1["Exam2"] != 0) &&
                        ($value1["ca_computed"] != 0)
                    ) {
                        $ar = [
                            "student_fullname" => $value1["lname"] . ' ' . $value1["fname"] . ' ' . $value1["mname"],
                            "application_number" => $value1["applicant_number"],
                            "gender" => $value1["gender"],
                            "image" => $value1["image"],
                            "ca" => (int)$value1['ca_computed'],
                            "score" => (int)$value1['Exam2'],
                            "cbt" => (int)$value1['Exam1'],
                        ];
                        array_push($uploadedStudents, $ar);
                    }
                }
            }
            foreach ($studentsInSelectedSchool as $key => $value1) {
                if ($value1["subject_id"] == $subjectId) {
                    if (
                        (($value1["Exam1"] == null || $value1["Exam1"] == 0) ||
                            ($value1["Exam2"] == null || $value1["Exam2"] == 0) ||
                            ($value1["ca_computed"] == 0) || ($value1["ca_computed"] != 0)) &&
                        !(($value1["Exam1"] != null || $value1["Exam1"] != 0) &&
                            ($value1["Exam2"] != null || $value1["Exam2"] != 0) &&
                            ($value1["ca_computed"] != 0))
                    ) {
                        $ar = [
                            "student_fullname" => $value1["fname"] . ' ' . $value1["mname"] . ' ' . $value1["lname"],
                            "application_number" => $value1["applicant_number"],
                            "gender" => $value1["gender"],
                            "image" => $value1["image"],
                            "ca" => (int)$value1['ca_computed'],
                            "score" => (int)$value1['Exam2'],
                            "cbt" => (int)$value1['Exam1'],
                        ];
                        array_push($unUploadedStudents, $ar);
                    }
                }
            }
        }

        return response()->json([
            'unUploadedStudents' => $unUploadedStudents,
            'uploadedStudents' => $uploadedStudents
        ], 200);
    }
    public function download_report_analysis(Request $request)
    {
        $session_id = $request->filters['ses_id'];
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();


        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!222#");

        $spreadsheet->getProperties()
            ->setCreator("Ogsera Bece Upload Report Sheet")
            ->setLastModifiedBy("Admin")
            ->setTitle("Ogsera Bece Upload Report Sheet")
            ->setSubject("school")
            ->setManager("8ukkjkii")
            ->setDescription("Download BECE  Report Sheet")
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
                    'argb' => '7daf7c',
                ],
            )

        );

        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1:H1')->getFont()->setSize(14);
        $sheet->setCellValue('A1', strtoupper("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA"));
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A1:H2')->applyFromArray($styleColorArray);
        // $sheet->getStyle('A1:M1')->applyFromArray($stylefontColorArray);

        $sheet->mergeCells('A4:H4');
        $sheet->setCellValue('A4', strtoupper("BECE upload report"));
        $sheet->getStyle('A4:H4')->getFont()->setSize(12);

        $sheet->getStyle('A4:H4')->getFont()->setBold(true);

        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2:H2')->getFont()->setSize(12);
        $sheet->setCellValue('A2', strtoupper("Bece Result Upload Report"));
        $sheet->getStyle('A2:H2')->getFont()->setBold(true);

        $sheet->getStyle('A5:M5')->getFont()->setSize(12);
        $sheet->setCellValue('A5', strtoupper("#"));
        $sheet->getStyle('A5')->getFont()->setBold(true);

        // Public
        $sheet->setCellValue('B5', strtoupper("Local Government"));
        $sheet->getStyle('B5')->getFont()->setBold(true);

        $sheet->mergeCells('C5:F5');
        $sheet->setCellValue('C5', strtoupper("PUBLIC"));
        $sheet->getStyle('C5')->getFont()->setBold(true);

        $sheet->setCellValue('C6', strtoupper("CASS"));
        $sheet->getStyle('C6')->getFont()->setBold(true);
        $sheet->setCellValue('D6', strtoupper("Objective"));
        $sheet->getStyle('D6')->getFont()->setBold(true);
        $sheet->setCellValue('E6', strtoupper("Theory"));
        $sheet->getStyle('E6')->getFont()->setBold(true);
        $sheet->setCellValue('F6', strtoupper("Total"));
        $sheet->getStyle('F6')->getFont()->setBold(true);

        // // Private
        $sheet->mergeCells('G5:J5');
        $sheet->setCellValue('G5', strtoupper("PRIVATE"));
        $sheet->getStyle('G5')->getFont()->setBold(true);

        $sheet->setCellValue('G6', strtoupper("CASS"));
        $sheet->getStyle('G6')->getFont()->setBold(true);
        $sheet->setCellValue('H6', strtoupper("Objective"));
        $sheet->getStyle('H6')->getFont()->setBold(true);
        $sheet->setCellValue('I6', strtoupper("Theory"));
        $sheet->getStyle('I6')->getFont()->setBold(true);
        $sheet->setCellValue('J6', strtoupper("Total"));
        $sheet->getStyle('J6')->getFont()->setBold(true);


        //SETTING WIDTH
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(24);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(30);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(30);
        $sheet->getColumnDimension('H')->setWidth(30);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(30);


        //COICES TEXT CENTER
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A4')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('K6')->getAlignment()->setHorizontal('center');
        // $sheet->getStyle('G6')->getAlignment()->setHorizontal('center');

        $lgas = StateLga::withOut('state')->where('state_id', 27)->select('id as lga_id', 'lganame')->get()->toArray();

        $ready_report = [];

        foreach ($lgas as $key => $value) {
            $lga_id = $value['lga_id'];
            $continue = " ssd.session = $session_id AND schools.state_lga_id = $lga_id";
            $total_applicants_per_lga = DB::select("
                select SUM((select count(id) FROM new_beces where new_beces.prev_sch_id=ssd.mapped_sch_id))
                as total_private_applicants,(
                    select SUM((select count(id) FROM new_beces where new_beces.prev_sch_id=ssd.mapped_sch_id))
                    from sch_script_distributions as ssd
                    join schools on schools.id = ssd.mapped_sch_id 
                    where schools.school_category= 'public' AND $continue
                ) as total_applicant_public from sch_script_distributions as ssd
                join schools on schools.id = ssd.mapped_sch_id 
                where schools.school_category= 'private' AND $continue;
            ");
            // dd($total_applicants_per_lga[0]->total_applicant_public, $total_applicants_per_lga[0]->total_private_applicants);
            //CAS
            $total_cass_uploaded_public_per_lga = DB::select("
                select count(IF(new_bece_exam_results.ca_computed, 1, null)) as uploadedCassPublic
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session_id and schools.state_lga_id = $lga_id and schools.school_category ='public') 
                group by bece_id having uploadedCassPublic > 8;
            ");
            $total_cass_uploaded_public = count($total_cass_uploaded_public_per_lga);

            $total_cass_uploaded_private_per_lga = DB::select("
                select count(IF(new_bece_exam_results.ca_computed, 1, null)) as uploadedCassPrivate
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session_id and schools.state_lga_id = $lga_id and schools.school_category ='private') 
                group by bece_id having uploadedCassPrivate > 8;
            ");
            $total_cass_uploaded_private = count($total_cass_uploaded_private_per_lga);
            // dd($total_cass_uploaded_public, $total_cass_uploaded_private);
            //CBT
            $total_cbt_uploaded_public_per_lga = DB::select("
                select count(IF(new_bece_exam_results.Exam1, 1, null)) as uploadedCbt
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session_id and schools.state_lga_id = $lga_id and schools.school_category ='public') 
                group by bece_id having uploadedCbt > 8;
            ");
            $total_cbt_uploaded_public = count($total_cbt_uploaded_public_per_lga);
            $total_cbt_uploaded_private_per_lga = DB::select("
                select count(IF(new_bece_exam_results.Exam1, 1, null)) as uploadedCbt
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session_id and schools.state_lga_id = $lga_id and schools.school_category ='private') 
                group by bece_id having uploadedCbt > 8;
            ");
            $total_cbt_uploaded_private = count($total_cbt_uploaded_private_per_lga);
            // dd($total_cbt_uploaded_private, $total_cbt_uploaded_public);

            //THEORY
            $total_theory_uploaded_public_per_lga = DB::select("
                select count(IF(new_bece_exam_results.Exam2, 1, null)) as uploadedTheory
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session_id and schools.state_lga_id = $lga_id and schools.school_category ='public') 
                group by bece_id having uploadedTheory > 8;
            ");
            $total_theory_uploaded_public = count($total_theory_uploaded_public_per_lga);

            $total_theory_uploaded_private_per_lga = DB::select("
                select count(IF(new_bece_exam_results.Exam2, 1, null)) as uploadedTheory
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session_id and schools.state_lga_id = $lga_id and schools.school_category ='private') 
                group by bece_id having uploadedTheory > 8;
            ");
            $total_theory_uploaded_private = count($total_theory_uploaded_private_per_lga);
            //TOTAL  select count(IF(bece_exam_results.total_score, 1, null)) as uploadedTotal
            $all_category_uploaded_public_per_lga = DB::select("
                select count(IF(new_bece_exam_results.CA1 AND new_bece_exam_results.CA2 AND new_bece_exam_results.CA3 AND new_bece_exam_results.Exam1 and new_bece_exam_results.Exam2, 1, null)) as uploadedTotal
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session_id and schools.state_lga_id = $lga_id and schools.school_category ='public') 
                group by bece_id having uploadedTotal > 8;
            ");
            $all_category_uploaded_public = count($all_category_uploaded_public_per_lga);

            $all_category_uploaded_private_per_lga = DB::select("
                select count(IF(new_bece_exam_results.CA1 AND new_bece_exam_results.CA2 AND new_bece_exam_results.CA3 AND new_bece_exam_results.Exam1 and new_bece_exam_results.Exam2, 1, null)) as uploadedTotal
                from new_bece_exam_results 
                inner join new_beces on new_beces.id = new_bece_exam_results.bece_id 
                inner join schools on schools.id = new_beces.prev_sch_id 
                inner join admissions on admissions.id = new_beces.admission_id 
                where (admissions.session_id = $session_id and schools.state_lga_id = $lga_id and schools.school_category ='private') 
                group by bece_id having uploadedTotal > 8;
            ");
            $all_category_uploaded_private = count($all_category_uploaded_private_per_lga);
            // dd($all_category_uploaded_private, $all_category_uploaded_public);
            $report = [];
            $report = [
                "lga_name" => $value["lganame"],
                "public" => [
                    "total_public" => $total_applicants_per_lga[0]->total_applicant_public,
                    "total_cass_uploaded_public" => $total_cass_uploaded_public,
                    "total_cbt_uploaded_public" => $total_cbt_uploaded_public,
                    "total_theory_uploaded_public" => $total_theory_uploaded_public,
                    "all_category_uploaded_public" => $all_category_uploaded_public

                ],
                "private" => [
                    "total_private" => $total_applicants_per_lga[0]->total_private_applicants,
                    "total_cass_uploaded_private" => $total_cass_uploaded_private,
                    "total_cbt_uploaded_private" => $total_cbt_uploaded_private,
                    "total_theory_uploaded_private" => $total_theory_uploaded_private,
                    "all_category_uploaded_private" => $all_category_uploaded_private
                ]
            ];
            array_push($ready_report, $report);
        }
        // dd($ready_report);
        $heighestCount = 20;
        for ($i = 0; $i < $heighestCount; $i++) {
            $sheet->setCellValue('A' . $i + 7, $i + 1);
            $cellNo = 'B' . $i + 7;
            $sheet->getStyle($cellNo)->getAlignment()->setHorizontal('left');

            $cellNo2 = 'D' . $i + 7;
            $sheet->getStyle($cellNo2)->getAlignment()->setHorizontal('left');
            $cellNo3 = 'F' . $i + 7;
            $sheet->getStyle($cellNo3)->getAlignment()->setHorizontal('left');

            //CASS
            $public_cass_percentage = round(($ready_report[$i]["public"]["total_cass_uploaded_public"] / $ready_report[$i]["public"]["total_public"]) * 100) . " %";
            $sheet->setCellValue('B' . $i + 7, $ready_report[$i]["lga_name"]);
            $sheet->setCellValue('C' . $i + 7, $public_cass_percentage . ": " . $ready_report[$i]["public"]["total_cass_uploaded_public"] . " out of " . $ready_report[$i]["public"]["total_public"]);

            $private_cass_percentage = round(($ready_report[$i]["private"]["total_cass_uploaded_private"] / $ready_report[$i]["private"]["total_private"]) * 100) . " %";
            $sheet->setCellValue('G' . $i + 7, $private_cass_percentage . ": " . $ready_report[$i]["private"]["total_cass_uploaded_private"] . " out of " . $ready_report[$i]["private"]["total_private"]);

            //CBT
            $public_cbt_percentage = round(($ready_report[$i]["public"]["total_cbt_uploaded_public"] / $ready_report[$i]["public"]["total_public"]) * 100) . " %";
            $sheet->setCellValue('D' . $i + 7, $public_cbt_percentage . ": " . $ready_report[$i]["public"]["total_cbt_uploaded_public"] . " out of " . $ready_report[$i]["public"]["total_public"]);

            $private_cbt_percentage = round(($ready_report[$i]["private"]["total_cbt_uploaded_private"] / $ready_report[$i]["private"]["total_private"]) * 100) . " %";
            $sheet->setCellValue('H' . $i + 7, $private_cbt_percentage . ": " . $ready_report[$i]["private"]["total_cbt_uploaded_private"] . " out of " . $ready_report[$i]["private"]["total_private"]);

            //Theory
            $public_theory_percentage = round(($ready_report[$i]["public"]["total_cbt_uploaded_public"] / $ready_report[$i]["public"]["total_public"]) * 100) . " %";
            $sheet->setCellValue('E' . $i + 7, $public_theory_percentage . ": " . $ready_report[$i]["public"]["total_theory_uploaded_public"] . " out of " . $ready_report[$i]["public"]["total_public"]);

            $private_theory_percentage = round(($ready_report[$i]["private"]["total_theory_uploaded_private"] / $ready_report[$i]["private"]["total_private"]) * 100) . " %";
            $sheet->setCellValue('I' . $i + 7, $private_theory_percentage . ": " . $ready_report[$i]["private"]["total_theory_uploaded_private"] . " out of " . $ready_report[$i]["private"]["total_private"]);

            //Total
            $public_all_category_percentage = round(($ready_report[$i]["public"]["all_category_uploaded_public"] / $ready_report[$i]["public"]["total_public"]) * 100) . " %";
            $sheet->setCellValue('F' . $i + 7, $public_all_category_percentage . ": " . $ready_report[$i]["public"]["all_category_uploaded_public"] . " out of " . $ready_report[$i]["public"]["total_public"]);

            $private_all_category_percentage = round(($ready_report[$i]["private"]["all_category_uploaded_private"] / $ready_report[$i]["private"]["total_private"]) * 100) . " %";
            $sheet->setCellValue('J' . $i + 7, $private_all_category_percentage . ": " . $ready_report[$i]["private"]["all_category_uploaded_private"] . " out of " . $ready_report[$i]["private"]["total_private"]);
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

    public function clear_scores(Request $request, $session_id, $exam_type, $sch_id)
    {
        // dd($session_id, $exam_type, $sch_id);
        $session = Session::where('id', $session_id)->first()->session_name;
        $school = School::where('id', $sch_id)->first()->school_name;

        if ($exam_type == 'cas') {
            try {
                $clear_scores = NewBeceExamResult::join('new_beces as bc', 'bc.id', 'new_bece_exam_results.bece_id')
                    ->join('admissions as adm', 'adm.id', 'bc.admission_id')
                    ->where([
                        'adm.session_id' => $session_id,
                        'bc.prev_sch_id' => $sch_id
                    ])->update([
                        'CA1' => NULL,
                        'CA2' => NULL,
                        'CA3' => NULL,
                        'ca_computed' => NULL,
                        'total_score' => NULL
                    ]);
                $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                    " cleared " . $session . " Bece CAS score for " . $school;
                activity()->log($messg);
                return true;
            } catch (\Throwable $th) {
                return $th->getMessage();
            }
        }
        if ($exam_type == 'cbt') {
            try {
                $clear_scores = NewBeceExamResult::join('new_beces as bc', 'bc.id', 'new_bece_exam_results.bece_id')
                    ->join('admissions as adm', 'adm.id', 'bc.admission_id')
                    ->where([
                        'adm.session_id' => $session_id,
                        'bc.prev_sch_id' => $sch_id
                    ])->update([
                        'Exam1' => NULL,
                        'exam_computed' => NULL,
                        'total_score' => NULL
                    ]);
                $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                    " cleared " . $session . " Bece OBJECTIVE score for " . $school;
                activity()->log($messg);
                return true;
            } catch (\Throwable $th) {
                return $th->getMessage();
            }
        }
        if ($exam_type == 'theory') {
            try {
                $clear_scores = NewBeceExamResult::join('new_beces as bc', 'bc.id', 'new_bece_exam_results.bece_id')
                    ->join('admissions as adm', 'adm.id', 'bc.admission_id')
                    ->where([
                        'adm.session_id' => $session_id,
                        'bc.prev_sch_id' => $sch_id
                    ])->update([
                        'Exam2' => NULL,
                        'exam_computed' => NULL,
                        'total_score' => NULL
                    ]);
                $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                    " cleared " . $session . " Bece THEORY score for " . $school;
                activity()->log($messg);
                return true;
            } catch (\Throwable $th) {
                return $th->getMessage();
            }
        }
    }
}
