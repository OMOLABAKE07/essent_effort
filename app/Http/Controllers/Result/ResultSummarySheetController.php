<?php

namespace App\Http\Controllers\Result;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\ClassSchool;
use App\Models\ResultGrade;
use App\Models\School;
use App\Models\StateLga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ResultSummarySheetController extends Controller
{
    // Render summary sheet page
    public function index()
    {
        return Inertia::render('Result/SummarySheet/SummarySheet');
    }

    //  Render Class Scoresheet Page
    public function view_class_scoresheet()
    {
        return Inertia::render('Result/ClassScoreSheet/Index');
    }

    //  fetch class subjects
    public function fetch_class_subjects(Request $request)
    {
        $school_id = $request->school_id;

        $subjects = DB::table('subject_teachers as ss')
                        ->join('class_schools as cs', 'cs.id', 'ss.class_school_id')
                        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as pc', 'pc.id', '=', 'cd.class_programme_id')
                        ->join('subjects as subj', 'subj.id', '=', 'ss.subject_id')
                        ->select('subj.*')
                        ->where(['ss.session_term_id'=>$request->session_term_id,
                                    'pc.classes_id'=> $request->classID,
                                    'cs.school_id' => $school_id])
                        ->get();

        return $subjects;
    }

    //  fetch result grades
    public function fetch_grades(Request $request)
    {
        $division = DB::table('class_programmes as pc')
                        ->join('programmes as p', 'p.id','pc.programme_id')
                        ->select('p.division_id')
                        ->where('pc.classes_id', $request->classID)
                        ->first();

        $grades = ResultGrade::where(['session_term_id'=> $request->session_term_id,'division_id'=> $division->division_id])->get();

        return $grades;
    }

    //  fetch summarysheet data
    public function fetch_summarysheet_data(Request $request)
    {
        $school_id = $request->school_id;
        // this is used to get divisions
        $division = DB::table('class_programmes as pc')
                        ->join('programmes as p', 'p.id','pc.programme_id')
                        ->select('p.division_id')
                        ->where('pc.classes_id', $request->classID)
                        ->first();

        $grades = ResultGrade::where(['session_term_id'=> $request->session_term_id,'division_id'=> $division->division_id])->get();

        //get subjects for each class
        $subjects = DB::table('subject_teachers as ss')
                        ->join('class_schools as cs', 'cs.id', 'ss.class_school_id')
                        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as pc', 'pc.id', '=', 'cd.class_programme_id')
                        ->join('subjects as subj', 'subj.id', '=', 'ss.subject_id')
                        ->join('schools as sch', 'sch.id', 'cs.school_id')
                        ->where(['ss.session_term_id'=>$request->session_term_id,
                                    'pc.classes_id'=> $request->classID]);

        if(!is_null($request->school_id)) {
            $subjects->where('cs.school_id', $request->school_id);
        }

        if(!is_null($request->lga)) {
            $subjects->where('sch.state_lga_id', $request->lga);
        }

        if(!is_null($request->school_category)) {
            $subjects->where('sch.school_category', $request->school_category);
        }

        if(!is_null($request->school_type)) {
            $subjects->where('sch.school_type_id', $request->school_type);
        }

        $resultSubject = [];
        foreach ($subjects->get() as $key => $sub) {
            $results = DB::table('results as r')
                            ->join('course_registrations as cr','cr.id','r.course_reg_id')
                            ->join('registrations as sr','sr.id','=','cr.registration_id')
                            ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                            ->join('class_programmes as pc', 'pc.id', '=', 'cd.class_programme_id')
                            ->join('schools as sch', 'sch.id', 'cs.school_id')
                            ->select('r.*')
                            ->where(['r.session_term_id' => $request->session_term_id,
                                        'cr.subject_id' => $sub->subject_id,
                                        'pc.classes_id' => $request->classID
                                    ]);

            if(!is_null($request->school_id)) {
                $results->where('cs.school_id', $request->school_id);
            }

            if(!is_null($request->lga)) {
                $results->where('sch.state_lga_id', $request->lga);
            }

            if(!is_null($request->school_category)) {
                $results->where('sch.school_category', $request->school_category);
            }

            if(!is_null($request->school_type)) {
                $results->where('sch.school_type_id', $request->school_type);
            }

            $resultSubject[$sub->subject_name] = $results->get();
         }

        $allGrade = [];
        $resTotal= [];
        foreach ($resultSubject as $key => $result) {
                $resTotal[]=$result->count();
            foreach ($grades as $keys => $grad) {
                    $allGrade [$key][$grad->grade] = 0;
            }
            if(!empty($result)){

                foreach ($result->toArray() as $keyz => $value) {

                    $grade_subj =  getGrade($value->overall_total, $division->division_id, $request->session_term_id, 'grade');
                    $value->grade = $grade_subj;
                    $cont = 0;
                    if(array_key_exists($grade_subj, $allGrade[$key])){
                        $allGrade[$key][$grade_subj] += 1;
                    }
                }

            }else {
                $allGrade[][] = 0;
            }
        }

        return response()->json(['allGrade'=>$allGrade, 'resTotal'=> $resTotal]);
    }

    public function fetch_summarysheet_breakdown(Request $request)
    {
        $school_id = $request->input('filter.school_id');

        // this is used to get divisions
        $division = DB::table('class_programmes as pc')
                        ->join('programmes as p', 'p.id','pc.programme_id')
                        ->select('p.division_id')
                        ->where('pc.classes_id', $request->input('filter.classID'))
                        ->first();

        $grade = ResultGrade::where(['session_term_id'=> $request->input('filter.session_term_id'),'division_id'=> $division->division_id,
                                        'grade'=> $request->input('gradeIndex')])->first();

        $results = DB::table('results as r')
                        ->join('course_registrations as cr','cr.id','r.course_reg_id')
                        ->join('users as u','u.id','=','r.user_id')
                        ->join('subjects as s','s.id','cr.subject_id')
                        ->join('registrations as sr','sr.id','=','cr.registration_id')
                        ->join('class_schools as cs', 'cs.id', 'sr.class_school_id')
                        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as pc', 'pc.id', '=', 'cd.class_programme_id')
                        ->select('u.lname', 'u.userid as participant_id','u.mname', 'u.fname', 'u.image', 'u.sex', 'r.*')
                        ->where(['r.session_term_id' => $request->input('filter.session_term_id'),
                                    's.subject_name' => $request->input('subjName'),
                                    'pc.classes_id' => $request->input('filter.classID'),
                                    'cs.school_id' => $school_id
                                    ])
                        ->get();

        $breakdown = [];
        foreach ($results as $key => $res) {
            $res->ca = ($res->ca)?json_decode($res->ca, true):null;


                $allca = 0;
                $total_score = 0;

                    foreach ($res->ca as $key => $val) {
                        $allca += calculateAllCa($val);
                        $total_score = $allca + $res->exam_score;

                    }
                    $res->all_ca = $allca;
                    $res->totalcore = $total_score;

                    if ( ($res->totalcore >= $grade->min_score) && ($res->totalcore <= $grade->max_score)) {
                        array_push($breakdown, $res);
                    }

        }
        return($breakdown);
    }

    public function result_publication_report(Request $request)
    {
        return Inertia::render('Result/Analysis');
    }


    public function get_publication_report_data(Request $request)
    {
        $active_ses_term =  getActiveSessionTerm()->id;
        if($request->has('filters.session_term')){
            $active_ses_term = $request->input('filters.session_term');
        }

        $publish_analytics = DB::table('schools')
                        ->select(DB::raw("st.*, COUNT(c.id) AS 'TOTAL_ARMS',
                        SUM(rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_COMPL',
                        SUM(rp.spa_publish = 'yes') AS 'TOTAL_SPA_COMPL',
                        SUM(rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_COMPL'"))
                        ->join('school_types as st', 'schools.school_type_id', 'st.id')
                        ->join('class_schools as cs', 'cs.school_id', 'schools.id')
                        ->join('class_descriptions  as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                        ->join('classes as c',  'c.id',  'cp.classes_id')
                        ->join('programmes  as p', 'cp.programme_id', 'p.id')
                        ->join('divisions as d', 'p.division_id', 'd.id')
                        ->leftJoin('results_publishes as rp', function($leftJoin) use($active_ses_term){
                            return $leftJoin->on('rp.school_id', 'schools.id')
                            ->on('rp.class_programme_id', 'cd.class_programme_id')
                            ->on('rp.session_term_id', DB::raw($active_ses_term));
                        });

                        if($request->user()->ministry_staff){
                            switch ($request->user()->ministry_staff->ministry_staff_category) {
                                case 'subeb':
                                    $publish_analytics->where('schools.school_type_id',  1);
                                    break;
                                case 'tescom':
                                    $publish_analytics->where('schools.school_type_id', '>', 1);
                                    break;

                                default:
                                    # code...
                                    break;
                            }
                        }

                        // restric teacher record for zonal officer
                        if($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal'){
                            $publish_analytics->where('schools.state_lga_id' , $request->user()->ministry_staff->zonal_lga_id);
                        }

                        if($request->has('filters')){
                            if($request->input('filters.lga') > 0){
                                $publish_analytics->where('schools.state_lga_id', $request->input('filters.lga'));
                            }

                            if($request->input('filters.school_type_id') > 0){
                                $publish_analytics->where('schools.school_type_id', $request->input('filters.school_type_id'));
                            }

                            if($request->input('filters.school_type_id') > 0){
                                $publish_analytics->where('schools.school_type_id', $request->input('filters.school_type_id'));
                            }

                            if(!is_null($request->input('filters.school_category'))){
                                $publish_analytics->where('schools.school_category', $request->input('filters.school_category'));
                            }
                        }

                        $publish_analytics->groupBy('st.id');



        $publish_data = School::with(['teachers' => function($query){
                            $query->where('is_school_admin', 'yes');
                        }])
                        ->select(DB::raw("schools.*, sl.lganame, COUNT(c.id) AS 'TOTAL_CLASS',
                        SUM(rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_COMPL',
                        SUM(rp.spa_publish = 'yes') AS 'TOTAL_SPA_COMPL',
                        SUM(rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_COMPL',

                        SUM(c.id = 1) AS 'TOTAL_KG1',
                        SUM(c.id = 1 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_KG1',
                        SUM(c.id = 1 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_KG1',
                        SUM(c.id = 1 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_KG1_COMPL',

                        SUM(c.id = 2) AS 'TOTAL_KG2',
                        SUM(c.id = 2 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_KG2',
                        SUM(c.id = 2 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_KG2',
                        SUM(c.id = 2 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_KG2_COMPL',

                        SUM(c.id = 3) AS 'TOTAL_NUR1',
                        SUM(c.id = 3 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_NUR1',
                        SUM(c.id = 3 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_NUR1',
                        SUM(c.id = 3 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_NUR1_COMPL',

                        SUM(c.id = 4) AS 'TOTAL_NUR2',
                        SUM(c.id = 4 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_NUR2',
                        SUM(c.id = 4 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_NUR2',
                        SUM(c.id = 4 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_NUR2_COMPL',

                        SUM(c.id = 5) AS 'TOTAL_PRY1',
                        SUM(c.id = 5 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_PRY1',
                        SUM(c.id = 5 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_PRY1',
                        SUM(c.id = 5 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_PRY1_COMPL',

                        SUM(c.id = 6) AS 'TOTAL_PRY2',
                        SUM(c.id = 6 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_PRY2',
                        SUM(c.id = 6 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_PRY2',
                        SUM(c.id = 6 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_PRY2_COMPL',

                        SUM(c.id = 7) AS 'TOTAL_PRY3',
                        SUM(c.id = 7 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_PRY3',
                        SUM(c.id = 7 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_PRY3',
                        SUM(c.id = 7 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_PRY3_COMPL',

                        SUM(c.id = 8) AS 'TOTAL_PRY4',
                        SUM(c.id = 8 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_PRY4',
                        SUM(c.id = 8 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_PRY4',
                        SUM(c.id = 8 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_PRY4_COMPL',

                        SUM(c.id = 9) AS 'TOTAL_PRY5',
                        SUM(c.id = 9 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_PRY5',
                        SUM(c.id = 9 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_PRY5',
                        SUM(c.id = 9 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_PRY5_COMPL',

                        SUM(c.id = 10) AS 'TOTAL_PRY6',
                        SUM(c.id = 10 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_PRY6',
                        SUM(c.id = 10 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_PRY6',
                        SUM(c.id = 10 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_PRY6_COMPL',


                        SUM(c.id = 11) AS 'TOTAL_JS1',
                        SUM(c.id = 11 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_JS1',
                        SUM(c.id = 11 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_JS1',
                        SUM(c.id = 11 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_JS1_COMPL',


                        SUM(c.id = 12) AS 'TOTAL_JS2',
                        SUM(c.id = 12 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_JS2',
                        SUM(c.id = 12 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_JS2',
                        SUM(c.id = 12 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_JS2_COMPL',


                        SUM(c.id = 13) AS 'TOTAL_JS3',
                        SUM(c.id = 13 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_JS3',
                        SUM(c.id = 13 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_JS3',
                        SUM(c.id = 13 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_JS3_COMPL',

                        SUM(c.id = 14) AS 'TOTAL_SS1',
                        SUM(c.id = 14 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_SS1',
                        SUM(c.id = 14 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_SS1',
                        SUM(c.id = 14 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_SS1_COMPL',

                        SUM(c.id = 15) AS 'TOTAL_SS2',
                        SUM(c.id = 15 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_SS2',
                        SUM(c.id = 15 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_SS2',
                        SUM(c.id = 15 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_SS2_COMPL',

                        SUM(c.id = 16) AS 'TOTAL_SS3',
                        SUM(c.id = 16 AND rp.spa_publish = 'yes') AS 'TOTAL_SPA_SS3',
                        SUM(c.id = 16 AND rp.head_of_school_publish = 'yes') AS 'TOTAL_HOS_SS3',
                        SUM(c.id = 16 AND rp.spa_publish = 'yes' AND rp.head_of_school_publish = 'yes') AS 'TOTAL_SS3_COMPL'
                        "))
                        ->join('class_schools as cs', 'cs.school_id', 'schools.id')
                        ->join('state_lgas as sl', 'schools.state_lga_id', 'sl.id')
                        ->join('class_descriptions  as cd', 'cd.id', 'cs.class_description_id')
                        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                        ->join('classes as c',  'c.id',  'cp.classes_id')
                        ->join('programmes  as p', 'cp.programme_id', 'p.id')
                        ->leftJoin('results_publishes as rp', function($leftJoin) use($active_ses_term){
                            return $leftJoin->on('rp.school_id', 'schools.id')
                            ->on('rp.class_programme_id', 'cd.class_programme_id')
                            ->on('rp.session_term_id', DB::raw($active_ses_term));

                        });

                        if($request->user()->ministry_staff){
                            switch ($request->user()->ministry_staff->ministry_staff_category) {
                                case 'subeb':
                                    $publish_data->where('schools.school_type_id',  1);
                                    break;
                                case 'tescom':
                                    $publish_data->where('schools.school_type_id', '>', 1);
                                    break;

                                default:
                                    # code...
                                    break;
                            }
                        }

                        // restric teacher record for zonal officer
                        if($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal'){
                            $publish_data->where('schools.state_lga_id' , $request->user()->ministry_staff->zonal_lga_id);
                        }

                        if($request->has('filters')){
                            if($request->input('filters.lga') > 0){
                                $publish_data->where('schools.state_lga_id', $request->input('filters.lga'));
                            }

                            if($request->input('filters.school_type_id') > 0){
                                $publish_data->where('schools.school_type_id', $request->input('filters.school_type_id'));
                            }

                            if($request->input('filters.school_type_id') > 0){
                                $publish_data->where('schools.school_type_id', $request->input('filters.school_type_id'));
                            }

                            if(!is_null($request->input('filters.school_category'))){
                                $publish_data->where('schools.school_category', $request->input('filters.school_category'));
                            }
                        }
                        $publish_data->groupBy('schools.id');
        return response()->json(['status' => true, 'data' => array('publish_data' => $publish_data->paginate(30), 'publish_analytics' => $publish_analytics->get())]);
    }
    public function summary_excel(Request $request)
    {
        // dd($request->filters);
        // dd($request->filters['classID']);
        $lga = $request->filters['lga'];
        $class = $request->filters['classID'];
        $school_id = $request->filters['school_id'];
        $category = $request->filters['school_category'];
        $schType = $request->filters['school_type'];
        $backend_data = $request->backend_data;
        $summaryTotal = $request->backend_data["resTotal"];

        $checkLGA =['lganame'=>'Not Seclected'];
        $checkSch =['school_name'=>'Not Seclected'];
        $checkCat =['school_category'=>'Not Seclected'];
        // $checkCat =['school_name'=>'School Not Seclected'];
        $checkType =['school_type_id'=>'Not Seclected'];
            $checkClass = Classes::where('id', $class)
            ->select('name')
            ->first();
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
         ->setCreator("Result Summary Sheet")
         ->setLastModifiedBy("Admin")
         ->setTitle("OGSERA Result Summary Sheet")
         ->setSubject("school")
         ->setManager("8ukkjkii")
         ->setDescription("Summary of School result")
         ->setKeywords("office 2007 openxml School List ")
         ->setCategory("Uploadable formart");


        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:h4', 'Olamide');
        $sheet->getProtection()->setSheet(false);

        $styleArray = array(
            // 'borders' => array(
            //     'allBorders' => array(
            //         'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            //         'color' => array('argb' => '000000'),
            //     ),
            // ),
        );

        $styleColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'f70000',
                ],
            )

        );
        $styleColorArray2 = array(
            // 'fill' => array(
            //     'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            //     'startColor' => [
            //         'argb' => 'FFFF00',
            //     ],
            // )

        );

        $sheet->mergeCells('B1:M2');
        $sheet->mergeCells('A1:A4');

        $sheet->getRowDimension('17')->setRowHeight(30);
        $sheet->getRowDimension('18')->setRowHeight(30);
        $sheet->getRowDimension('19')->setRowHeight(30);
        $sheet->getRowDimension('20')->setRowHeight(30);
        $sheet->getRowDimension('21')->setRowHeight(30);
        $sheet->getRowDimension('22')->setRowHeight(30);
        $sheet->getRowDimension('23')->setRowHeight(30);
        $sheet->getRowDimension('24')->setRowHeight(30);
        $sheet->getRowDimension('25')->setRowHeight(30);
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
        $drawing->setOffsetX(10);
        $drawing->setRotation(0);
        $drawing->getShadow()->setVisible(true);
        $drawing->getShadow()->setDirection(45);
        $drawing->setWorksheet($spreadsheet->getActiveSheet());

        $sheet->getStyle('B1:B2')->getFont()->setSize(14);
        $sheet->setCellValue('B4', strtoupper(" LG:  ".$checkLGA['lganame']));
        $sheet->getStyle('B4:I4')->getFont()->setBold(true);
        $sheet->getStyle('B3')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('C6', strtoupper(" SCH NAME:  ".$checkSch['school_name']));
        $sheet->getStyle('C6')->getFont()->setBold(true);
        $sheet->getStyle('C6')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('E4', strtoupper(" Class:  ".$checkClass['name']));
        $sheet->getStyle('E4')->getFont()->setBold(true);
        $sheet->getStyle('E4')->getAlignment()->setHorizontal('center');

        $sheet->mergeCells('E7:H7') ;
        $sheet->setCellValue('E7', "RESULT SUMMARY");
        $sheet->getStyle('E7:H7')->getFont()->setSize(14);
        $sheet->getStyle('E7:H7')->getFont()->setBold(true);
        $sheet->getStyle('E7')->getAlignment()->setHorizontal('center');

        $sheet->mergeCells('I6:M6') ;
        $sheet->setCellValue('I6', strtoupper(" School Type:  ".$checkType['type']));
        $sheet->getStyle('I6')->getFont()->setBold(true);
        $sheet->getStyle('I6')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('K4', strtoupper(" School Category:  ".$checkCat["school_category"]));
        $sheet->getStyle('K4')->getFont()->setBold(true);
        $sheet->getStyle('K4')->getAlignment()->setHorizontal('center');




        $sheet->getStyle('A23:AL23')->applyFromArray($styleColorArray);

        $sheet->mergeCells('A8:A16');
        $sheet->setCellValue('A8', 'GRADE');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A8')->getFont()->setBold(true);
        $sheet->getStyle('A8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A8')->getAlignment()->setVertical('center');

        // setting dgrades to summary sheet
        $sheet->setCellValue('A17', 'A (70-100)');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A17')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A17')->getAlignment()->setVertical('center');
        $sheet->getStyle('A17')->getFont()->setBold(true);


        $sheet->setCellValue('A18', 'B (60-69)');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A18')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A18')->getAlignment()->setVertical('center');
        $sheet->getStyle('A18')->getFont()->setBold(true);


        $sheet->setCellValue('A19', 'C (50-59)');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A19')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A19')->getAlignment()->setVertical('center');
        $sheet->getStyle('A19')->getFont()->setBold(true);


        $sheet->setCellValue('A20', 'D (45-49)');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A20')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A20')->getAlignment()->setVertical('center');
        $sheet->getStyle('A20')->getFont()->setBold(true);


        $sheet->setCellValue('A21', 'E (40-45)');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A21')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A21')->getAlignment()->setVertical('center');
        $sheet->getStyle('A21')->getFont()->setBold(true);


        $sheet->setCellValue('A22', 'F (0-39)');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A22')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A22')->getAlignment()->setVertical('center');
        $sheet->getStyle('A22')->getFont()->setBold(true);

        $sheet->setCellValue('A23', 'OUTLIER');
        // $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A23')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A23')->getAlignment()->setVertical('center');
        $sheet->getStyle('A23')->getFont()->setBold(true);

        $sheet->setCellValue('A24', 'TOTAL');
        $sheet->getColumnDimension('A')->setWidth(14);
        $sheet->getStyle('A24')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A24')->getAlignment()->setVertical('center');
        $sheet->getStyle('A24')->getFont()->setBold(true);

        $sheet->getColumnDimension('B')->setWidth(40);

        // $sheet->getColumnDimension('A')->setAutoSize(true);
        //$cellAphabet  is the array storing the possible excelc ell alphabets
        //$subject_grade is the array storing all subjects
        $cellAphabet = ['B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP','AQ','AR','AS','AT','AU','AV','AW','AX','AY','AZ'];
        $subject_grade = [];
        foreach ($backend_data["allGrade"] as $key => $value) {
            $subject_grade[]=$key;
        }
        //looping through the array containing the subjects to present them on the excel row 5
            foreach ($subject_grade as $key => $value) {
                $sheet->setCellValue($cellAphabet[$key].'8', $value);
                $cellMergeVal = $cellAphabet[$key].'8'.':'.$cellAphabet[$key].'16';
                $sheet->mergeCells($cellMergeVal);

                // $sheet->getColumnDimension('A')->setWidth(14);
                $sheet->getStyle($cellAphabet[$key].'8')->getFont()->setBold(true);
                $sheet->getStyle($cellAphabet[$key].'8')->getAlignment()->setHorizontal('center');
                $sheet->getStyle($cellAphabet[$key].'8')->getAlignment()->setVertical('center');
                $sheet->getStyle($cellAphabet[$key].'8')->getAlignment()->setTextRotation(90);
                $sheet->getRowDimension('8')->setRowHeight(80);

            }
            // looping through summary total
            for ($i=0; $i < 6; $i++) {
                foreach ($subject_grade as $key => $value) {
                    $subjectScores=array_values($backend_data["allGrade"][$value]);
                    $sheet->getStyle($cellAphabet[$key].($i + 17))->getAlignment()->setHorizontal('center');
                    $sheet->getStyle($cellAphabet[$key].($i + 17))->getAlignment()->setHorizontal('center');
                    $sheet->getStyle($cellAphabet[$key].($i + 17))->getAlignment()->setVertical('center');
                    $sheet->setCellValue($cellAphabet[$key].($i + 17),$subjectScores[$i]);
                }
            }
            //looping through total
            foreach ($summaryTotal as $key => $value) {
                $sheet->setCellValue($cellAphabet[$key].'23', '0');
                $sheet->getStyle($cellAphabet[$key].'23')->getAlignment()->setHorizontal('center');
                $sheet->getStyle($cellAphabet[$key].'23')->getAlignment()->setHorizontal('center');
                $sheet->getStyle($cellAphabet[$key].'23')->getAlignment()->setVertical('center');

                $sheet->setCellValue($cellAphabet[$key].'24', $value);
                $sheet->getStyle($cellAphabet[$key].'24')->getAlignment()->setHorizontal('center');
                $sheet->getStyle($cellAphabet[$key].'24')->getAlignment()->setHorizontal('center');
                $sheet->getStyle($cellAphabet[$key].'24')->getAlignment()->setVertical('center');

                $sheet->getStyle($cellAphabet[$key].'24')->getFont()->setBold(true);
            }

        // dd($subject_grade);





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
