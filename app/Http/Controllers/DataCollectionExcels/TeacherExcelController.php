<?php

namespace App\Http\Controllers\DataCollectionExcels;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeachersExcelDataresource;
use App\Models\SessionTerm;
use App\Models\StateLga;
use App\Models\TeacherSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TeacherExcelController extends Controller
{

    public function get_teachers_excel_data(Request $request)
    {
        $school_type_id = $request->school_type_id;

        $type = $request->type;

        $qualification_id = $request->data_id;
        $sess_term = $request->session_term_id;
        $session_name = SessionTerm::where('id', $sess_term)->first();
        $lga_id = $request->lga_id;
        $join = "";
        $where = "";

        switch ($type) {
            case 'teaching_male':
                $where = " and (u.sex = 'male' and teachers.type ='teaching')";


                break;
            case 'teaching_female':
                $where = " and (u.sex = 'female' and teachers.type ='teaching')";



                break;
            case 'total_teaching':
                $where = " and  teachers.type ='teaching'";



                break;
            case 'non_teaching_male':
                $where = " and (u.sex ='male' and teachers.type ='non_teaching')";


                break;
            case 'non_teaching_female':
                $where = " and (u.sex ='female' and teachers.type ='non_teaching')";


                break;
            case 'total_non_teaching':
                $where = " and  teachers.type ='non_teaching'";



                break;
            case 'retired_teaching_male':
                $where = " and u.sex ='male'  and teachers.type='teaching' and retirement_status='retired'";


                break;
            case 'retired_teaching_female':
                $where = " and u.sex ='female'  and teachers.type='teaching' and retirement_status='retired'";


                break;
            case 'retired_non_teaching_male':
                $where = " and u.sex ='male'  and teachers.type='non_teaching' and retirement_status='retired'";


                break;
            case 'retired_non_teaching_female':
                $where = " and u.sex ='female'  and teachers.type='non_teaching' and retirement_status='retired'";


                break;
            case 'total_retired':
                $where = " and  retirement_status='retired'";


                break;
            case 'subject_taught':
                $where = " and (st.session_term_id=$sess_term
                    and st.subject_id=$request->subject_id)";

                break;
        }

        if ($qualification_id !== null) {


            if ($qualification_id == 18) {
                $where = " and  (tq.qualification_id ='18' or tq.qualification_id ='19')";
            } else {
                $where = " and  tq.qualification_id ='$qualification_id'";
            }
            $where .= " and tq.is_highest='yes'";
        }
        if ($school_type_id != "") {
            $where .= " and s.school_type_id=$school_type_id";
        }
        $data = DB::select("
            select `u`.*, teachers.type, s.school_name, s.school_category, q.name as qualification_name,tq.year,
            teachers.date_of_first_appointment, teachers.date_posted_to_school, tg.name as grade_name,
            emp.name as emp_name, tspecial.name as tspecial_name,   lgas.lganame as lga_name,
            states.stname

            from `teacher_schools` as `ts`

            left join `teachers`  on `ts`.`user_id` = `teachers`.`user_id` 
            left join `schools` as `s` on `s`.`id` = `ts`.`school_id` 
            left join `users` as `u` on `u`.`id` = `teachers`.`user_id` 
            left join `state_lgas` as `lgas` on `lgas`.`id` = `u`.`lga_id` 
            left join `states`  on `states`.`id` = `lgas`.`state_id` 
            
            left join teacher_qualifications as tq on  tq.user_id = ts.user_id
            left join qualifications as q on  q.id = tq.qualification_id
            left join employment_statuses as emp on  emp.id = teachers.employment_status_id
            left join teachers_specializations as tspecial on  tspecial.id = teachers.specialization_id
            left join teachers_grades as tg on  tg.id = teachers.grade_id
            left join subject_teachers st on  st.user_id=ts.user_id 
            left join subjects sbj on  sbj.id=st.subject_id 

            
            
            where ts.session_term_id= ?

            and s.state_lga_id = ?
            $where


            
            
            group by `teachers`.`user_id` order by `u`.`lname` asc
        
        ", [$sess_term, $lga_id]);



        foreach ($data as $key => $value) {

            $getClassTaught = DB::select("
                select c.name,sj.subject_name,sj.id as subject_id, cd.name as desc_name from subject_teachers as st 
                join class_schools cs on cs.id = st.class_school_id
                join subjects sj on sj.id = st.subject_id
                join class_descriptions cd on cd.id = cs.class_description_id
                join class_programmes cp on cp.id = cd.class_programme_id
                join classes c on c.id = cp.classes_id
                join schools s on s.id = cs.school_id
                where c.status = 'active' and user_id= ? 
                and session_term_id= ? 
                and s.state_lga_id= ?
            ", [$value->id, $request->session_term_id, $lga_id]);

            $className = [];
            $subjectName = [];
            $subjectIds = [];

            for ($i = 0; $i < count($getClassTaught); $i++) {

                array_push($className, $getClassTaught[$i]->name . " (" . $getClassTaught[$i]->desc_name . ")");
                array_push($subjectName, $getClassTaught[$i]->subject_name);
                array_push($subjectIds, $getClassTaught[$i]->subject_id);
            }
            $className = implode(",", $className);
            $subjectName = implode(",", $subjectName);
            $getSubjectAnalytics = false;
            // dd($className, $subjectName, $subjectIds);
            if (count($subjectIds) > 0) {
                $subjectIds = implode(",", $subjectIds);

                $subjectIds = str_replace('"', "'", $subjectIds);
                $getSubjectAnalytics = DB::select("
                    select 
                        count(IF(u.sex ='male', 1, NULL)) as total_male,
    
                        count(IF(u.sex ='female', 1, NULL)) as total_female,
    
                        count(IF(u.sex ='male', 1, NULL))  + count(IF(u.sex ='female', 1, NULL)) as total
    
                    from course_registrations cr 
    
                    join registrations r on r.id = cr.registration_id
    
                    join users u on u.id = r.user_id
    
                    where cr.session_term_id= ? and cr.subject_id in ($subjectIds)
                    
                ", [$request->session_term_id]);
                if (count($getSubjectAnalytics)) $getSubjectAnalytics = $getSubjectAnalytics[0];
            }

            $data[$key]->className = $className;
            $data[$key]->subjectName = $subjectName;
            $data[$key]->subjectAnalytics = $getSubjectAnalytics;
        }

        return response($data, 200);
    }




    public function build_teachers_excel(Request $request)
    {
        $data = $request->allData['data'];
        $lga_name = StateLga::where('id', $request->lga_id)->first()->lganame;

        $sess_term = $request->session_term_id;
        $session_name = SessionTerm::where('id', $sess_term)->first();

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

        $spreadsheet->getActiveSheet()->getStyle('E11:E212')
            ->getProtection()
            ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


        $styleColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'f3ebbd',
                ],
            )

        );



        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1:H1')->getFont()->setSize(14);
        $sheet->setCellValue('A1', strtoupper("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA"));
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A10:y10')->applyFromArray($styleColorArray);
        $sheet->getStyle('w11:y11')->applyFromArray($styleColorArray);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', strtoupper("DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS"));
        $sheet->getStyle('A2:H2')->getFont()->setSize(12);

        $sheet->getStyle('A2:H2')->getFont()->setBold(true);

        $sheet->mergeCells('A3:H3');
        $sheet->getStyle('A3:H3')->getFont()->setSize(12);
        $sheet->setCellValue('A3', strtoupper("TEACHER'S DETAILS FOR " . $session_name->session->session_name . ' ' . $session_name->term->term_name . " ACADEMIC SESSION"));
        $sheet->getStyle('A3:H3')->getFont()->setBold(true);


        $sheet->setCellValue('b6', strtoupper("Total " . $request->downloadtype . " (" . number_format(count($data)) . ")" . " " .  "FOR " . $lga_name . " LOCAL GOVT."));

        $sheet->setCellValue('A10', strtoupper("S/N"));
        $sheet->getStyle('A10')->getFont()->setBold(true);

        $sheet->setCellValue('B10', strtoupper("NAME OF SCHOOL"));
        $sheet->getStyle('B10')->getFont()->setBold(true);

        $sheet->setCellValue('C10', strtoupper("TEACHER'S FULLNAME"));
        $sheet->getStyle('C10')->getFont()->setBold(true);

        $sheet->setCellValue('D10', strtoupper("GENDER"));
        $sheet->getStyle('D10')->getFont()->setBold(true);

        $sheet->setCellValue('E10', strtoupper("DATE OF BIRTH (DD/MM/YYYY)"));
        $sheet->getStyle('E10')->getFont()->setBold(true);

        $sheet->setCellValue('F10', strtoupper("AGE"));
        $sheet->getStyle('F10')->getFont()->setBold(true);

        $sheet->setCellValue('G10', strtoupper("TEACHER'S LOCAL GOVERNMENT OF ORIGIN "));
        $sheet->getStyle('G10')->getFont()->setBold(true);

        $sheet->setCellValue('H10', strtoupper("TEACHER'S PHONE NUMBER "));
        $sheet->getStyle('H10')->getFont()->setBold(true);

        $sheet->setCellValue('I10', strtoupper("TEACHER'S EMAIL"));
        $sheet->getStyle('I10')->getFont()->setBold(true);

        $sheet->setCellValue('J10', strtoupper("DATE OF FIRST APPOINTMENT"));
        $sheet->getStyle('J10')->getFont()->setBold(true);

        $sheet->setCellValue('K10', strtoupper("DATE POSTED TO SCHOOL"));
        $sheet->getStyle('K10')->getFont()->setBold(true);

        $sheet->setCellValue('L10', strtoupper("GRADE LEVEL "));
        $sheet->getStyle('L10')->getFont()->setBold(true);

        $sheet->setCellValue('M10', strtoupper("TYPE OF APPOINTMENT  (PERMANENT/N-POWER)"));
        $sheet->getStyle('M10')->getFont()->setBold(true);

        $sheet->setCellValue('N10', strtoupper("SCHOOL TYPE"));
        $sheet->getStyle('N10')->getFont()->setBold(true);

        $sheet->setCellValue('O10', strtoupper("OWNERSHIP (STATE GOVT./PRIVATE/OTHER)"));
        $sheet->getStyle('O10')->getFont()->setBold(true);

        $sheet->setCellValue('P10', strtoupper("LOCAL GOVERNMENT AREA / ZONE THAT THE SCHOOL IS LOCATED"));
        $sheet->getStyle('P10')->getFont()->setBold(true);

        $sheet->setCellValue('Q10', strtoupper("NUMBER OF PERIOD TAUGHT"));
        $sheet->getStyle('Q10')->getFont()->setBold(true);

        $sheet->setCellValue('R10', strtoupper("CLASS TAUGHT"));
        $sheet->getStyle('R10')->getFont()->setBold(true);

        $sheet->setCellValue('S10', strtoupper("HEIGHEST QUALIFICATION"));
        $sheet->getStyle('S10')->getFont()->setBold(true);

        $sheet->setCellValue('T10', strtoupper("HEIGHEST QUALIFICATION DATE"));
        $sheet->getStyle('T10')->getFont()->setBold(true);

        $sheet->setCellValue('U10', strtoupper("AREA OF SPECIALIZATION"));
        $sheet->getStyle('U10')->getFont()->setBold(true);

        $sheet->setCellValue('V10', strtoupper("SUBJECT TAUGHT"));
        $sheet->getStyle('V10')->getFont()->setBold(true);

        $sheet->setCellValue('W10', strtoupper("ENROLMENT OF LEARNERS TAUGHT"));
        $sheet->getStyle('W10')->getFont()->setBold(true);
        $sheet->mergeCells('W10:Y10');

        $sheet->setCellValue('W11', strtoupper("MALE"));
        $sheet->setCellValue('X11', strtoupper("female"));
        $sheet->setCellValue('Y11', strtoupper("total"));
        // $sheet->getStyle('W10')->getFont()->setBold(true); 





        //SETTING WIDTH
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(60);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(30);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(30);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(30);
        $sheet->getColumnDimension('K')->setWidth(30);
        $sheet->getColumnDimension('L')->setWidth(30);
        $sheet->getColumnDimension('M')->setWidth(20);
        $sheet->getColumnDimension('N')->setWidth(20);
        $sheet->getColumnDimension('O')->setWidth(20);
        $sheet->getColumnDimension('P')->setWidth(30);
        $sheet->getColumnDimension('Q')->setWidth(30);
        $sheet->getColumnDimension('R')->setWidth(30);
        $sheet->getColumnDimension('S')->setWidth(30);
        $sheet->getColumnDimension('T')->setWidth(30);
        $sheet->getColumnDimension('U')->setWidth(30);
        $sheet->getColumnDimension('V')->setWidth(50);
        // $sheet->getColumnDimension('W')->setWidth(30);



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
        $sheet->getStyle('W10')->getAlignment()->setHorizontal('center');
        $sheet->getRowDimension('10')->setRowHeight(30);
        $sheet->getStyle('Y1:Z999')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('M1:N999')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('N9')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('P')->getAlignment()->setHorizontal('left')->setWrapText(true);
        $sheet->getStyle('U')->getAlignment()->setHorizontal('center')->setWrapText(true);
        $sheet->getStyle('A1:Y10')->getAlignment()->setHorizontal('center')->setWrapText(true);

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
        $sheet->getStyle('R')->getAlignment()->setWrapText(true);

        $sheet->getStyle('S')->getAlignment()->setVertical('center');
        $sheet->getStyle('T')->getAlignment()->setVertical('center');
        $sheet->getStyle('U')->getAlignment()->setVertical('center');
        $sheet->getStyle('W')->getAlignment()->setVertical('center')->setHorizontal('center')->setWrapText(true);
        $sheet->getStyle('X')->getAlignment()->setVertical('center');
        $sheet->getStyle('Y')->getAlignment()->setVertical('center');
        $sheet->getStyle('Z')->getAlignment()->setVertical('center');


        // Wrap text
        $sheet->getStyle('R')->getAlignment()->setWrapText(true);
        $sheet->getStyle('V')->getAlignment()->setWrapText(true);
        $sheet->getStyle('B')->getAlignment()->setWrapText(true);

        $sheet->getStyle('B6')->getAlignment()->setHorizontal('left')->setWrapText(true);

        for ($i = 0; $i < count($data); $i++) {

            $classRecord = $data[$i]['subject_teachers'];
            $allClassess = [];
            $allSubjects = [];
            $analytics_data = [];

            foreach ($classRecord as $key => $value) {
                $class_name = '';

                // GET CLASSES
                if (count($value['class_school'])) {
                    $class_desc = $value['class_school']['class_description'][0];

                    $class = $class_desc['class_programme'][0]['classess'][0]['name'];

                    $class_name .= $class . ' (' . $class_desc['name'] . ')';
                }

                if ($class_name != "") array_push($allClassess, $class_name);

                // GET SUBJECTS
                array_push($allSubjects, $value['subject']['subject_name']);

                // GET SUBJECT ANALYTICS BY GENDER COUNT

                // $subject_by_gender_analytics = array_column(array_column($value['course_registration'], 'registration'), 'user');

                // $analytics_data['total'] = count($subject_by_gender_analytics);

                // $analytics_data['male'] = count(
                //     array_filter($subject_by_gender_analytics, function ($item) {
                //         return $item['sex'] == 'male';
                //     })
                // );

                // $analytics_data['female'] = count(
                //     array_filter($subject_by_gender_analytics, function ($item) {
                //         return $item['sex'] == 'female';
                //     })
                // );
            }

            // TURN DATA INTO STRING SEPARATED BY COMMA FOR EXCEL
            $allSubjects = implode(",", array_unique($allSubjects));
            $allClassess = implode(",", array_unique($allClassess));

            $newIndex = $i + 12;
            $sheet->setCellValue('A' . $newIndex,  $i + 1);
            $sheet->setCellValue('B' . $newIndex, strtoupper($data[$i]['school_name']));
            $sheet->setCellValue('C' . $newIndex, strtoupper($data[$i]['fname'] . ' ' . $data[$i]['lname'] . ' ' . $data[$i]['mname']));
            $sheet->setCellValue('D' . $newIndex, strtoupper($data[$i]['sex']));
            $sheet->setCellValue('E' . $newIndex, strtoupper($data[$i]['dob']));
            $sheet->setCellValue('F' . $newIndex, calculateAge($data[$i]['dob']));
            $sheet->setCellValue('G' . $newIndex, $data[$i]['lga_name'] . " " . $data[$i]['stname']);
            $sheet->setCellValue('H' . $newIndex, $data[$i]['phone']);
            $sheet->setCellValue('I' . $newIndex, $data[$i]['email']);
            $sheet->setCellValue('J' . $newIndex, $data[$i]['date_of_first_appointment']);
            $sheet->setCellValue('K' . $newIndex, $data[$i]['date_posted_to_school']);
            $sheet->setCellValue('L' . $newIndex, $data[$i]['grade_name']);
            $sheet->setCellValue('M' . $newIndex, $data[$i]['emp_name']);
            $sheet->setCellValue('N' . $newIndex, $data[$i]['school_category']);
            $sheet->setCellValue('R' . $newIndex, $allClassess);
            $sheet->setCellValue('S' . $newIndex, $data[$i]['qualification_name']);
            $sheet->setCellValue('T' . $newIndex, $data[$i]['year']);
            $sheet->setCellValue('U' . $newIndex, $data[$i]['tspecial_name']);
            $sheet->setCellValue('V' . $newIndex, $allSubjects);

            // if (count($analytics_data)) {
            //     $sheet->setCellValue('W' . $newIndex, $analytics_data['male']);
            //     $sheet->setCellValue('X' . $newIndex, $analytics_data['female']);
            //     $sheet->setCellValue('Y' . $newIndex, $analytics_data['total']);
            // }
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



    // Table 2

    public function get_subject_teachers_excel_data(Request $request)
    {
        $lga_id = $request->lga_id;

        $type = $request->type;

        $qualification_id = $request->data_id;
        $sess_term = $request->session_term_id;

        $join = "";
        $where = "";

        switch ($type) {
            case '_male':
                $where = " and u.sex = 'male'";


                break;
            case '_female':
                $where = " and u.sex = 'female'";


                break;
            case '_total_gender':
                $where = " and (u.sex ='male' or u.sex='female')";


                break;
            case '_retired_male':
                $where = " and u.sex ='male'  and teachers.retirement_status='retired'";


                break;
            case '_retired_female':
                $where = " and u.sex ='female'  and teachers.retirement_status='retired'";


                break;
            case '_total_retired':
                $where = " and teachers.retirement_status='retired'";


                break;
        }

        if ($qualification_id !== null) {


            if ($qualification_id == 18) {
                $where = " and (tq.qualification_id ='18' or tq.qualification_id ='19')";
            } else {
                $where = " and tq.qualification_id ='$qualification_id'";
            }
        }

        //  dd($where, $join);
        $dt = DB::select("
            select st.subject_id , `u`.*, teachers.type, s.school_name, s.school_category, q.name as qualification_name,tq.year,
            teachers.date_of_first_appointment, teachers.date_posted_to_school, tg.name as grade_name,
            emp.name as emp_name, tspecial.name as tspecial_name,   lgas.lganame as lga_name,
            states.stname, s.state_lga_id

            from `teacher_schools`  as `ts`


            left join `teachers`  on `ts`.`user_id` = `teachers`.`user_id` 
            left join `schools` as `s` on `s`.`id` = `ts`.`school_id` 
            left join `users` as `u` on `u`.`id` = `teachers`.`user_id` 
            left join `state_lgas` as `lgas` on `lgas`.`id` = `u`.`lga_id` 
            left join `states`  on `states`.`id` = `lgas`.`state_id` 
            
            left join teacher_qualifications as tq on  tq.user_id = ts.user_id
            left join qualifications as q on  q.id = tq.qualification_id
            left join employment_statuses as emp on  emp.id = teachers.employment_status_id
            left join teachers_specializations as tspecial on  tspecial.id = teachers.specialization_id
            left join teachers_grades as tg on  tg.id = teachers.grade_id
            left join subject_teachers st on  st.user_id=ts.user_id 
            left join subjects sbj on  sbj.id=st.subject_id 
            

            where `st`.`subject_id` = ?
            
            $where

            and `st`.`session_term_id` = ? 

            and s.state_lga_id = ?
            
            order by `u`.`lname` asc
        
        ", [$request->subject_id, $sess_term, $lga_id]);
        dd($dt);
        return $dt;
    }


    public function testing_eloquent(Request $request)
    {
        $school_type_id = $request->school_type_id;
        $type = $request->type;
        // dd($request->lga_id);
        $qualification_id = $request->data_id;
        $sess_term = $request->session_term_id;
        $session_name = SessionTerm::where('id', $sess_term)->first();
        $lga_id = $request->lga_id;
        $data = TeacherSchool::join('teachers', 'teachers.user_id', 'teacher_schools.user_id')
            ->with(['subject_teachers' => function ($q) use ($sess_term) {
                $q->with('subject');
                $q->with('classSchool');
                $q->where('session_term_id', $sess_term);
                // $q->with(['course_registration' => function ($q2) use ($sess_term) {
                //     $q2->where('session_term_id', $sess_term);
                //     $q2->without(['result', 'subject']);
                //     $q2->with(['registration' => function ($q3) use ($sess_term) {
                //         // $q3->select('id', 'user_id');
                //         $q3->without(['class_school', 'school', 'session_term', 'subjects']);
                //         $q3->where('session_term_id', $sess_term);
                //         $q3->with(['user' => function ($q4) {
                //             // $q4->select('id', 'sex');
                //             $q4->without(['lga', 'teacher', 'user_type']);
                //         }]);
                //     }]);
                // }])
                // }])->join('teachers', 'teachers.user_id', 'teacher_schools.user_id')
            }])->join('schools as s', 's.id', 'teachers.school_id')
            ->join('users as u', 'u.id', 'teachers.user_id')
            ->leftJoin('state_lgas as lgas', 'lgas.id', 'u.lga_id')
            ->leftJoin('states', 'states.id', 'lgas.state_id')
            ->leftJoin('teacher_qualifications as tq', 'tq.user_id', 'teacher_schools.user_id')
            ->leftJoin('qualifications as q', 'q.id', 'tq.qualification_id')
            ->leftJoin('employment_statuses as emp', 'emp.id', 'teachers.employment_status_id')
            ->leftJoin('teachers_specializations as tspecial', 'tspecial.id', 'teachers.specialization_id')
            ->leftJoin('teachers_grades as tg', 'tg.id', 'teachers.grade_id')
            ->leftJoin('subject_teachers as st', 'st.user_id', 'teacher_schools.user_id')
            ->leftJoin('subjects as sbj', 'sbj.id', 'st.subject_id')
            ->where([
                's.state_lga_id' => $lga_id
            ])->select(DB::raw("
            
                st.subject_id ,st.session_term_id,s.state_lga_id, `u`.fname,
                u.lname,u.mname, u.sex,u.dob,u.phone, u.email, 
                 teachers.type, s.school_name, s.school_category, q.name as qualification_name,tq.year,
                teacher_schools.user_id,
                teachers.date_of_first_appointment, teachers.date_posted_to_school, tg.name as grade_name,
                emp.name as emp_name, tspecial.name as tspecial_name,   lgas.lganame as lga_name,
                states.stname
            "));


        switch ($type) {
            case 'teaching_male':
                $data->where("u.sex",  "male")->where([
                    'teachers.type' => 'teaching',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case 'teaching_female':


                $data->where("u.sex",  "female")->where([
                    'teachers.type' => 'teaching',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case 'total_teaching':

                $data->where([
                    'teachers.type' => 'teaching',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);


                break;
            case 'non_teaching_male':

                $data->where("u.sex",  "male")->where([
                    'teachers.type' => 'non_teaching',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case 'non_teaching_female':
                $data->where("u.sex",  "female")->where([
                    'teachers.type' => 'non_teaching',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case 'total_non_teaching':

                $data->where([
                    'teachers.type' => 'non_teaching',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);


                break;
            case 'retired_teaching_male':

                $data->where("u.sex",  "male")->where([
                    'teachers.type' => 'teaching',
                    'teachers.retirement_status' => 'retired',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case 'retired_teaching_female':

                $data->where("u.sex",  "female")->where([
                    'teachers.type' => 'teaching',
                    'teachers.retirement_status' => 'retired',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);


                break;
            case 'retired_non_teaching_male':

                $data->where("u.sex",  "male")->where([
                    'teachers.type' => 'non_teaching',
                    'teachers.retirement_status' => 'retired',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case 'retired_non_teaching_female':


                $data->where("u.sex",  "female")->where([
                    'teachers.type' => 'non_teaching',
                    'teachers.retirement_status' => 'retired',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);
                break;
            case 'total_retired':

                $data->where([

                    'teachers.retirement_status' => 'retired',
                    'teacher_schools.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case 'subject_taught':

                $data->where([
                    'st.session_term_id' => $sess_term,
                    'st.subject_id' => $request->subject_id,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case '_male':
                $data->where("u.sex",  "male")->where([
                    'st.subject_id' => $request->subject_id,
                    'st.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);


                break;
            case '_female':
                $data->where("u.sex",  "female")->where([
                    'st.subject_id' => $request->subject_id,
                    'st.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);


                break;
            case '_total_gender':
                $data->where([
                    'st.subject_id' => $request->subject_id,
                    'st.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);



                break;
            case '_retired_male':

                $data->where([
                    "u.sex" =>  "male",
                    "teachers.retirement_status" =>  "retired",
                ])->where([
                    'st.subject_id' => $request->subject_id,
                    'st.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);


                break;
            case '_retired_female':

                $data->where([
                    "u.sex" =>  "female",
                    "teachers.retirement_status" =>  "retired",
                ])->where([
                    'st.subject_id' => $request->subject_id,
                    'st.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
            case '_total_retired':
                $data->where([
                    "teachers.retirement_status" =>  "retired",
                ])->where([
                    'st.subject_id' => $request->subject_id,
                    'st.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);

                break;
        }

        if ($qualification_id !== null) {


            if ($qualification_id == 18) {
                $data->where([
                    "tq.qualification_id" =>  18,
                ])->orWhere('tq.qualification_id', 19);
                $data->where([
                    'st.subject_id' => $request->subject_id,
                    'st.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);
            } else {
                $data->where([
                    "tq.qualification_id" =>  $qualification_id,
                ])->where([
                    'st.session_term_id' => $sess_term,
                    's.state_lga_id' => $lga_id
                ]);
                if ($request->subject_id != null) $data->where('st.subject_id', $request->subject_id);
            }
        }
        // $data = cache()->remember('table_one_analytics', 60, function () use ($data) {
        //     return $data->groupBy('teachers.user_id')->get();
        // });
        return $data->groupBy('teachers.user_id')->paginate(600);
        // return (TeachersExcelDataresource::collection($data->groupBy('teachers.user_id')->paginate(1000)));
    }
}
