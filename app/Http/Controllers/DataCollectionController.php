<?php

namespace App\Http\Controllers;

use App\Models\AdmissionSchoolCutOff;
use App\Models\Appointment;
use App\Models\Bece;
use App\Models\BeceExamResult;
use App\Models\BeceResultGrade;
use App\Models\Classes;
use App\Models\ClassSchool;
use App\Models\ClassTeacher;
use App\Models\NewBece;
use App\Models\PlacementQuota;
use App\Models\Quota;
use App\Models\ResultGrade;
use App\Models\School;
use App\Models\SchoolOwner;
use App\Models\SessionTerm;
use App\Models\StateLga;
use App\Models\Student;
use App\Models\StudentPlacement;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherQualification;
use App\Models\TeacherSchool;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DataCollectionController extends Controller
{
    public function bece_result_index()
    {
        return Inertia::render('Analytics/DataCollection/BeceResult/Index');
    }

    public function index()
    {
        return Inertia::render('Analytics/DataCollection/Teachers/Index');
    }

    public function general_result_index()
    {
        return Inertia::render('Analytics/DataCollection/GeneralResult/Index');
    }



    public function get_teacher_analytics(Request $request)
    {
        $where = "";
        $where2 = "";
        $where3 = "";
        if ($request->school_type_id && $request->school_type_id > 0) {
            $where .= " AND s.school_type_id = $request->school_type_id ";
        }
        if ($request->session_term_id) {
            $where2 .= " AND t.session_term_id = '$request->session_term_id' ";
        }

        if ($request->school_category && $request->school_category > 0) {
            $where3 .= " AND s.school_category = '$request->school_category' ";
        }

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    // $school->where('schools.school_type_id',  1);
                    $where .= " AND s.school_type_id = 1 ";
                    break;
                case 'tescom':
                    $where .= " AND s.school_type_id > 1 ";
                    // $school->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
            if ($request->user()->ministry_staff->staff_type == 'zonal') {
                $where .= " AND s.state_lga_id = {$request->user()->ministry_staff->zonal_lga_id} ";
            }
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                  --  IF((SUM(u.user_type_id = 3) IS NULL), 0, SUM(u.user_type_id = 3)) AS TOTAL,
                   IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                   IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                   FROM state_lgas sl
                   LEFT JOIN schools s ON sl.id = s.state_lga_id $where $where3

                   LEFT JOIN teacher_schools t ON t.school_id = s.id
                   LEFT JOIN teachers tch ON tch.user_id = t.user_id
                   LEFT JOIN users u ON u.id = t.user_id
                   WHERE sl.state_id = $state_id AND tch.type='teaching' $where2 
                   GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        //  $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['LGA'] = array_column($lgas, 'lganame');
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_qualification_analytics(Request $request)
    {
        $schoolTypeFilter = "";
        $where2 = "";

        if ($request->school_category && $request->school_category > 0) {
            $where2 .= " AND s.school_category = '$request->school_category' ";
        }

        if (!is_null($request->school_type_id)) {
            $schoolTypeFilter = "where s.school_type_id='$request->school_type_id'";
        }
        if (!is_null($request->session_term_id)) {
            $start = $schoolTypeFilter == "" ? "where" : "and";
            $schoolTypeFilter = $start . " ts.session_term_id='$request->session_term_id'";
        }

        $getQualifications = DB::select("

            select 
            SUM(t.employment_status_id=1) as permanent, 
            SUM(t.employment_status_id=2) as npower_teach, 
            SUM(t.employment_status_id=4) as fts, 
            SUM(t.employment_status_id=5) as pta
            from teacher_schools ts 
            
            join teachers t on ts.user_id=t.user_id

            join schools s on s.id = t.school_id

            join users u on u.id = t.user_id

            left join teacher_qualifications tq on tq.user_id = t.user_id

            $schoolTypeFilter $where2
        
        ");
        return $getQualifications;
    }
    public function get_qualification_analytics2(Request $request)
    {
        $schoolTypeFilter = "";
        $where2 = "";

        if ($request->school_category && $request->school_category > 0) {
            $where2 .= " AND s.school_category = '$request->school_category' ";
        }

        if (!is_null($request->school_type_id)) {
            $schoolTypeFilter = "where s.school_type_id='$request->school_type_id'";
        }
        if (!is_null($request->session_term_id)) {
            $start = $schoolTypeFilter == "" ? "where" : "and";
            $schoolTypeFilter = $start . " ts.session_term_id='$request->session_term_id'";
        }

        $getQualifications = DB::select("

            select 
            
                SUM(t.type='teaching' AND u.sex='male') as teaching_male, 
                SUM(t.type='teaching' AND u.sex='female') as teaching_female, 
                SUM(t.type='non_teaching' AND u.sex='male') as non_teaching_male,
                SUM(t.type='non_teaching' AND u.sex='female') as non_teaching_female 
                
                
            from teacher_schools ts 
            
            join teachers t on ts.user_id=t.user_id

            join schools s on s.id = t.school_id

            join users u on u.id = t.user_id

            left join teacher_qualifications tq on tq.user_id = t.user_id

            $schoolTypeFilter $where2
        
        ");
        return $getQualifications;
    }
    public function get_qualification_analytics3(Request $request)
    {
        $schoolTypeFilter = "";
        $where2 = "";

        if ($request->school_category && $request->school_category > 0) {
            $where2 .= " AND s.school_category = '$request->school_category' ";
        }

        if (!is_null($request->school_type_id)) {
            $schoolTypeFilter = "where s.school_type_id='$request->school_type_id'";
        }
        if (!is_null($request->session_term_id)) {
            $start = $schoolTypeFilter == "" ? "where" : "and";
            $schoolTypeFilter = $start . " ts.session_term_id='$request->session_term_id'";
        }

        $getQualifications = DB::select("

            select 
            
                SUM(t.retirement_status='retired' AND t.type='teaching' AND sex='male') as retired_teaching_male ,
                SUM(t.retirement_status='retired' AND t.type='teaching' AND sex='female') as retired_teaching_female ,
                SUM(t.retirement_status='retired' AND t.type='non_teaching' AND sex='male') as retired_non_teaching_male ,
                SUM(t.retirement_status='retired' AND t.type='non_teaching' AND sex='female') as retired_non_teaching_female 
                
                
            from teacher_schools ts 
            
            join teachers t on ts.user_id=t.user_id

            join schools s on s.id = t.school_id

            join users u on u.id = t.user_id

            left join teacher_qualifications tq on tq.user_id = t.user_id

            $schoolTypeFilter $where2
        
        ");
        return $getQualifications;
    }
    public function get_qualification_analytics4(Request $request)
    {
        $schoolTypeFilter = "";
        $where2 = "";

        if ($request->school_category && $request->school_category > 0) {
            $where2 .= " AND s.school_category = '$request->school_category' ";
        }

        if (!is_null($request->school_type_id)) {
            $schoolTypeFilter = "where s.school_type_id='$request->school_type_id'";
        }
        if (!is_null($request->session_term_id)) {
            $start = $schoolTypeFilter == "" ? "where" : "and";
            $schoolTypeFilter = $start . " ts.session_term_id='$request->session_term_id'";
        }

        $getQualifications = DB::select("

            select 
                count(IF(tq.qualification_id=5, 1, NULL)) as nce, 
                count(IF(tq.qualification_id=20, 1, NULL)) as hnd_with_teaching, 
                count(IF(tq.qualification_id=21, 1, NULL)) as bsc_pgd_back, 
                count(IF(tq.qualification_id=22, 1, NULL)) as bed_stem, 
                count(IF(tq.qualification_id=23, 1, NULL)) as bed_without_stem, 
                count(IF(tq.qualification_id=17, 1, NULL)) as med_stem,
                count(IF(tq.qualification_id=18 OR tq.qualification_id=19, 1, NULL)) as phd_with_teaching
                
            from teacher_schools ts 
            
            join teachers t on t.user_id=t.user_id

            join schools s on s.id = t.school_id

            join users u on u.id = t.user_id

            left join teacher_qualifications tq on tq.user_id = t.user_id

            $schoolTypeFilter $where2
        
        ");
        return $getQualifications;
    }

    public function get_table_analytics(Request $request)
    {
        $getLgas = StateLga::where('state_id', config('moest.state_id'))->get()->toArray();
        $programmeCondition = '';
        if ($request->has('school_type_id')) {
            if (!is_null($request->school_type_id)) {
                $id = $request->school_type_id;
                $programmeCondition = "and s.school_type_id = $id";
            }
        }
        $sesTerm = '';
        if ($request->has('session_term_id')) {
            if (!is_null($request->session_term_id)) {
                $id = $request->session_term_id;
                $sesTerm .= "and ts.session_term_id = $id";
            }
        }

        foreach ($getLgas as $key => $value) {

            $query1 = DB::select("

                    select 
                    
                    count(IF(t.type='teaching' AND u.sex='male', 1, NULL)) as teaching_male, 
                    count(IF(t.type='teaching' AND u.sex='female', 1, NULL)) as teaching_female, 
                    count(IF(t.type='teaching' AND u.sex='male', 1, NULL)) +  count(IF(t.type='teaching' AND u.sex='female', 1, NULL)) as total_teaching,
                    count(IF(t.type='non_teaching' AND u.sex='male', 1, NULL)) as non_teaching_male,
                    count(IF(t.type='non_teaching' AND u.sex='female', 1, NULL)) as non_teaching_female ,
                    count(IF(t.type='non_teaching' AND u.sex='male', 1, NULL)) +  count(IF(t.type='non_teaching' AND u.sex='female', 1, NULL))  as total_non_teaching,
                    count(IF(t.retirement_status='retired' AND t.type='teaching', 1, NULL)) as retired_teaching ,
                    count(IF(t.retirement_status='retired' AND t.type='non_teaching', 1, NULL)) as retired_non_teaching ,
                    count(IF(t.retirement_status='retired' AND t.type='non_teaching', 1, NULL)) +  count(IF(t.retirement_status='retired' AND t.type='teaching', 1, NULL)) as total_retired,
                    count(IF(tq.qualification_id=5, 1, NULL)) as nce, 
                    count(IF(tq.qualification_id=20, 1, NULL)) as hnd_with_teaching, 
                    count(IF(tq.qualification_id=21, 1, NULL)) as bsc_pgd_back, 
                    count(IF(tq.qualification_id=22, 1, NULL)) as bed_stem, 
                    count(IF(tq.qualification_id=23, 1, NULL)) as bed_without_stem, 
                    count(IF(tq.qualification_id=17, 1, NULL)) as med_stem,
                    count(IF(tq.qualification_id=18 OR tq.qualification_id=19, 1, NULL)) as phd_with_teaching
                    
                from (
                     select distinct user_id, session_term_id from teacher_schools
                ) ts

                join teachers t on t.user_id = ts.user_id

                join schools s on s.id = t.school_id

                join users u on u.id = t.user_id

                left join teacher_qualifications tq on tq.user_id = t.user_id
                where s.state_lga_id = ?
                $programmeCondition $sesTerm
                
                
            ", [$value['id']]);
            $newArr = [];
            $qualificationId = [5, 20, 21, 22, 23, 17, 18];

            $convertStdToArray = json_decode(json_encode($query1[0]), true);
            $count = 0;
            $count2 = 0;
            foreach ($convertStdToArray as $key1 => $value1) {
                $count++;
                $analytics_count = ["type" => $key1,  "count" => $value1, 'id' => null];
                if ($count >= 10) {
                    $analytics_count['id'] = $qualificationId[$count2];
                    $count2++;
                }
                array_push($newArr,   $analytics_count);
            }



            $core_subjects_analytics = [];

            foreach ($request->core_subjects as $key2 => $value2) {
                $getAnalytics = DB::select("
                    select 

                        count(sbj.id) as total   FROM teachers t 
                        
                    join schools s on s.id =t.school_id join subject_teachers st on st.user_id =t.user_id 

                    join subjects sbj on sbj.id =st.subject_id 

                    join school_types stype on stype.id = s.school_type_id
                    
                    where state_lga_id=? $programmeCondition  and session_term_id=?  and sbj.id=?;
                ", [$value['id'], $request->session_term_id, $value2['id']]);

                $core_subjects_analytics[] = ['subject_id' => $value2['id'], 'count' => $getAnalytics[0]->total, 'type' => 'subject_taught'];
            }

            // Push analytics to Lga Array
            $getLgas[$key]["analytics"] = $newArr;
            $getLgas[$key]["subject_analytics"] = $core_subjects_analytics;
            // Get subject analytics


        }

        return response()->json(['success' => true, 'data' => $getLgas], 200);
    }

    public function get_table_analytics2(Request $request)
    {
        $getLgas = StateLga::where('state_id', config('moest.state_id'))->get()->toArray();
        $programmeCondition = '';

        if ($request->has('school_type_id')) {
            if (!is_null($request->school_type_id)) {
                $id = $request->school_type_id;
                $programmeCondition = "and s.school_type_id = $id";
            }
        }

        $sess_term = '';
        if ($request->has('session_term_id')) {
            if (!is_null($request->session_term_id)) {
                $id = $request->session_term_id;
                $sess_term = "and st.session_term_id = $id";
            }
        }

        foreach ($getLgas as $key => $value) {
            $query1 = DB::select("

                select 
                
                    
                    count( IF(u.sex='male', 1, NULL)) as _male, 
                    count(IF(u.sex='female', 1, NULL)) as _female, 
                    count(IF(u.sex='female', 1, NULL)) +   count(IF(u.sex='male', 1, NULL)) _total_gender, 
                    count(IF(tq.qualification_id=5, 1, NULL)) as nce, 
                    count(IF(tq.qualification_id=20, 1, NULL)) as hnd_with_teaching, 
                    count(IF(tq.qualification_id=21, 1, NULL)) as bsc_pgd_back, 
                    count(IF(tq.qualification_id=22, 1, NULL)) as bed_stem, 
                    count(IF(tq.qualification_id=23, 1, NULL)) as bed_without_stem, 
                    count(IF(tq.qualification_id=17, 1, NULL)) as med_stem,
                    count(IF(tq.qualification_id=18 OR tq.qualification_id=19, 1, NULL)) as phd_with_teaching,
                    count(IF(t.retirement_status='retired' AND u.sex='male', 1, NULL)) as _retired_male ,
                    count(IF(t.retirement_status='retired' AND u.sex='female', 1, NULL)) as _retired_female ,
                    count(IF(t.retirement_status='retired' AND u.sex='male', 1, NULL))+ 
                    count(IF(t.retirement_status='retired' AND u.sex='female', 1, NULL)) as _total_retired 
                    
                from   teachers as t
                join schools s on s.id = t.school_id

                join (
                    select distinct user_id, session_term_id, subject_id from subject_teachers where subject_id=$request->subject_id
                ) st on st.user_id =t.user_id 

                join subjects sbj on sbj.id =st.subject_id 

                join users u on u.id = t.user_id

                left join teacher_qualifications tq on tq.user_id = t.user_id
                where s.state_lga_id = ? and sbj.id=?
                $programmeCondition $sess_term
                
            ", [$value['id'], $request->subject_id]);
            $newArr = [];
            $convertStdToArray = json_decode(json_encode($query1[0] ?? []), true);
            $qualificationId = [5, 20, 21, 22, 23, 17, 18];

            $count = 0;
            $count2 = 0;

            foreach ($convertStdToArray as $key1 => $value1) {
                $count++;
                $analytics_count = ["type" => $key1,  "count" => $value1, 'id' => null];
                if ($count >= 4 && $count <= 10) {
                    $analytics_count['id'] = $qualificationId[$count2];
                    $count2++;
                }
                array_push($newArr,   $analytics_count);
            }





            // Push analytics to Lga Array
            $getLgas[$key]["analytics"] = $newArr;

            // Get subject analytics


        }

        return response()->json(['success' => true, 'data' => $getLgas], 200);
    }

    public function get_teacher_school_breakdown(Request $request)
    {
        $lga_id = $request->lga_id;

        $type = $request->type;
        $stype = $request->stype;
        $qualification_id = $request->data_id;
        $sess_term = $request->session_term_id;

        $school = TeacherSchool::join("teachers", "teachers.user_id", "teacher_schools.user_id")
            ->join('users as u', 'u.id', 'teacher_schools.user_id')
            ->join('schools as s', 's.id', 'teachers.school_id')
            ->leftJoin('teacher_qualifications as tq', 'tq.user_id', 'teacher_schools.user_id')
            ->leftJoin('subject_teachers', 'subject_teachers.user_id', 'teacher_schools.user_id')
            ->select('s.*', 'teachers.type as teaching_type', DB::raw("count( distinct teachers.user_id) as total"));

        if ($stype != "") {
            $school->where('s.school_type_id', $stype);
            $school->where('s.state_lga_id', 's.state_lga_id', $lga_id);
        }

        if ($request->has("only_subject") && $request->only_subject != null) {
            $school->where([
                'subject_teachers.session_term_id' => $sess_term,
                'subject_teachers.subject_id' => $request->subject_id,
            ]);
            $school->where('s.state_lga_id',  $lga_id);
        } else {
            $school->where([
                'teacher_schools.session_term_id' => $sess_term
            ]);
            $school->where('s.state_lga_id',  $lga_id);
        }



        switch ($type) {
            case 'teaching_male':

                $school->where('u.sex', 'male');
                $school->where('teachers.type', 'teaching')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case 'teaching_female':

                $school->where('u.sex', 'female');
                $school->where('teachers.type', 'teaching')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('s.state_lga_id', $lga_id);


                break;
            case 'total_teaching':

                $school->where('teachers.type', 'teaching')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case 'total_non_teaching':

                $school->where('teachers.type', 'non_teaching')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case 'total_retired':

                $school->where('teachers.retirement_status', 'retired')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case 'non_teaching_male':

                $school->where('u.sex', 'male');
                $school->where('teachers.type', 'non_teaching')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case 'non_teaching_female':

                $school->where('u.sex', 'female');
                $school->where('teachers.type', 'non_teaching')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('s.state_lga_id', $lga_id);


                break;
            case 'retired_non_teaching':

                $school->where('teachers.retirement_status', 'retired')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('teachers.type', 'non_teaching');
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case 'retired_teaching':

                $school->where('teachers.retirement_status', 'retired')->where([
                    'teacher_schools.session_term_id' => $sess_term
                ]);
                $school->where('teachers.type', 'teaching');
                $school->where('s.state_lga_id', $lga_id);


                break;

                // SUBJECT TAUGHT
            case 'retired_teaching':

                $school->where('teachers.retirement_status', 'retired');
                $school->where('teachers.type', 'teaching');
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case '_male':

                $school->where('u.sex', 'male')
                    ->where([
                        'subject_teachers.session_term_id' => $sess_term,
                        'subject_teachers.subject_id' => $request->subject_id,
                    ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case '_female':

                $school->where('u.sex', 'female')
                    ->where([
                        'subject_teachers.session_term_id' => $sess_term,
                        'subject_teachers.subject_id' => $request->subject_id,
                    ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case '_total_gender':

                $school->where('u.sex', 'female')
                    ->orWhere('u.sex', 'male')->where([
                        'subject_teachers.session_term_id' => $sess_term,
                        'subject_teachers.subject_id' => $request->subject_id,
                    ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case '_retired_male':

                $school->where([
                    'u.sex' => 'male',
                    'teachers.retirement_status' => 'retired'
                ])->where([
                    'subject_teachers.session_term_id' => $sess_term,
                    'subject_teachers.subject_id' => $request->subject_id,
                ]);
                $school->where('s.state_lga_id',  $lga_id);


                break;
            case '_retired_female':

                $school->where([
                    'u.sex' => 'female',
                    'teachers.retirement_status' => 'retired'
                ])->where([
                    'subject_teachers.session_term_id' => $sess_term,
                    'subject_teachers.subject_id' => $request->subject_id,
                ]);
                $school->where('s.state_lga_id', $lga_id);


                break;
            case '_total_retired':

                $school->where([
                    'teachers.retirement_status' => 'retired'
                ])->where([
                    'subject_teachers.session_term_id' => $sess_term,
                    'subject_teachers.subject_id' => $request->subject_id,
                ]);

                $school->where('s.state_lga_id', $lga_id);

                break;

                // default:
                //     # code...
                //     break;
        }


        if ($qualification_id !== null) {

            if ($qualification_id == 18) {
                $school->where('tq.qualification_id', 18)->orWhere('tq.qualification_id', 19);
                $school->where('s.state_lga_id',   $lga_id);
            } else {
                $school->where('tq.qualification_id', $qualification_id);
                $school->where('s.state_lga_id', $lga_id);
            }
        }
        $school->where([
            's.state_lga_id' => $lga_id,
            // 's.school_type_id' => $stype,
        ]);
        return $school->orderBy('s.school_name')->groupBy(['s.id'])->paginate(40);
    }

    public function get_teacher_breakdown(Request $request)
    {
        $schid = $request->schid;

        $type = $request->type;

        $qualification_id = $request->data_id;
        $sess_term = $request->session_term_id;

        $school = Teacher::join('users as u', 'u.id', 'teachers.user_id')
            ->join('schools as s', 's.id', 'teachers.school_id')
            ->where([
                's.id' => $schid,
                // 's.school_type_id' => $stype,
            ])->select('u.*');


        // if($request->has("only_subject") && $request->only_subject !=null)  
        // $school->join('subject_teachers', 'subject_teachers.user_id', 'teachers.user_id')
        // ->where([
        //     'subject_teachers.session_term_id' => $sess_term,
        //     'subject_teachers.subject_id' => $request->subject_id,
        // ]);

        switch ($type) {
            case 'teaching_male':

                $school->where('u.sex', 'male');
                $school->where('teachers.type', 'teaching')->where('s.id', $schid);

                break;
            case 'teaching_female':

                $school->where('u.sex', 'female');
                $school->where('teachers.type', 'teaching')->where('s.id', $schid);

                break;
            case 'total_teaching':

                $school->where('teachers.type', 'teaching');
                $school->where('s.id', $schid);

                break;
            case 'total_non_teaching':

                $school->where('teachers.type', 'non_teaching');
                $school->where('s.id', $schid);


                break;
            case 'total_retired':

                $school->where('teachers.retirement_status', 'retired');
                $school->where('s.id', $schid);


                break;
            case 'non_teaching_male':

                $school->where('u.sex', 'male');
                $school->where('teachers.type', 'non_teaching');
                $school->where('s.id', $schid);


                break;
            case 'non_teaching_female':

                $school->where('u.sex', 'female');
                $school->where('teachers.type', 'non_teaching');
                $school->where('s.id', $schid);


                break;
            case 'retired_non_teaching':

                $school->where('teachers.retirement_status', 'retired');
                $school->where('teachers.type', 'non_teaching');
                $school->where('s.id', $schid);


                break;
            case 'retired_teaching':

                $school->where('teachers.retirement_status', 'retired');
                $school->where('teachers.type', 'teaching');
                $school->where('s.id', $schid);


                break;
            case 'subject_taught':
                // dd(2);
                $school->join('subject_teachers', 'subject_teachers.user_id', 'teachers.user_id')
                    ->where([
                        'subject_teachers.session_term_id' => $sess_term,
                        'subject_teachers.subject_id' => $request->subject_id,
                    ]);
                $school->where('s.id', $schid);


                break;
                // SUBJECT TAUGHT
            case 'retired_teaching':

                $school->where('teachers.retirement_status', 'retired');
                $school->where('teachers.type', 'teaching');
                $school->where('s.id', $schid);


                break;
            case '_male':

                $school->where('u.sex', 'male')->join('subject_teachers', 'subject_teachers.user_id', 'teachers.user_id')->where([
                    'subject_teachers.session_term_id' => $sess_term,
                    'subject_teachers.subject_id' => $request->subject_id,
                ]);
                $school->where('s.id', $schid);


                break;
            case '_female':

                $school->where('u.sex', 'female')->join('subject_teachers', 'subject_teachers.user_id', 'teachers.user_id')->where([
                    'subject_teachers.session_term_id' => $sess_term,
                    'subject_teachers.subject_id' => $request->subject_id,
                ]);
                $school->where('s.id', $schid);


                break;
            case '_total_gender':

                $school->where('u.sex', 'female')
                    ->orWhere('u.sex', 'male')
                    ->join('subject_teachers', 'subject_teachers.user_id', 'teachers.user_id')->where([
                        'subject_teachers.session_term_id' => $sess_term,
                        'subject_teachers.subject_id' => $request->subject_id,
                    ])->where([
                        's.id' => $schid,
                        // 's.school_type_id' => $stype,
                    ]);
                $school->where('s.id', $schid);


                break;
            case '_retired_male':

                $school->where([
                    'u.sex' => 'male',
                    'teachers.retirement_status' => 'retired'
                ])->join('subject_teachers', 'subject_teachers.user_id', 'teachers.user_id')->where([
                    'subject_teachers.session_term_id' => $sess_term,
                    'subject_teachers.subject_id' => $request->subject_id,
                ]);
                $school->where('s.id', $schid);


                break;
            case '_retired_female':

                $school->where([
                    'u.sex' => 'female',
                    'teachers.retirement_status' => 'retired'
                ])->join('subject_teachers', 'subject_teachers.user_id', 'teachers.user_id')->where([
                    'subject_teachers.session_term_id' => $sess_term,
                    'subject_teachers.subject_id' => $request->subject_id,
                ]);
                $school->where('s.id', $schid);


                break;
            case '_total_retired':

                $school->where([
                    'teachers.retirement_status' => 'retired'
                ])->join('subject_teachers', 'subject_teachers.user_id', 'teachers.user_id')->where([
                    'subject_teachers.session_term_id' => $sess_term,
                    'subject_teachers.subject_id' => $request->subject_id,
                ]);
                $school->where('s.id', $schid);


                break;
        }


        if ($qualification_id !== null) {

            $school->join('teacher_qualifications as tq', 'tq.user_id', 'teachers.user_id');


            if ($qualification_id == 18) {
                $school->where('tq.qualification_id', 18)->orWhere('tq.qualification_id', 19);
                $school->where('s.id', $schid);
            } else {
                $school->where('tq.qualification_id', $qualification_id);
                $school->where('s.id', $schid);
            }
        }

        return $school->orderBy('u.lname', 'asc')->groupBy('teachers.user_id')->paginate(40);
    }

    public function get_teacher_breakdown2(Request $request)
    {
        $schid = $request->schid;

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

            $join = " inner join teacher_qualifications as tq on  tq.user_id = teachers.user_id";
            if ($qualification_id == 18) {
                $where = " and (tq.qualification_id ='18' or tq.qualification_id ='19')";
            } else {
                $where = " and tq.qualification_id ='$qualification_id'";
            }
        }

        //  dd($where, $join);
        $dt = DB::select("
            select `u`.* 

            from `teachers` 

            inner join `users` as `u` on `u`.`id` = `teachers`.`user_id` 
            
            inner join `schools` as `s` on `s`.`id` = `teachers`.`school_id` 
            
            inner join `subject_teachers` on `subject_teachers`.`user_id` = `teachers`.`user_id` 

            $join
            
            where (`s`.`id` = ?) 
            
            $where

            and (`subject_teachers`.`session_term_id` = ? 
            
            and `subject_teachers`.`subject_id` = ?) 

            
            
            group by `teachers`.`user_id` order by `u`.`lname` asc
        
        ", [$schid, $sess_term, $request->subject_id]);
        return $dt;
    }

    public function get_subjects(Request $request)
    {
        $data = DB::select("
        
            SELECT 
                sb.*  FROM school_programme_subjects 
                
            join schools on schools.id = school_programme_subjects.school_id 
            join subjects sb on sb.id =subject_id
             where school_type_id =? group by sb.id;
        
        ", [$request->school_type_id]);

        return $data;
    }
    public function student_index()
    {
        return Inertia::render('Analytics/DataCollection/Student/Index');
    }

    public function school_index($id)
    {
        // dd($id,2222);
        return Inertia::render('Analytics/DataCollection/School/Index', ['user_data' => $id]);
    }

    public function general_result()
    {
        return Inertia::render('Analytics/DataCollection/GeneralResult/Index');
    }
    //Chart Analytics
    public function get_analytics(Request $request)
    {
        $sessionCondition = '';
        if (isset($request->session)) {
            $sessionCondition = " AND reg.session_term_id = $request->session";
        }
        $school_type_id = $request->school_type_id;
        $where = "";
        if ($school_type_id && $school_type_id > 0) {
            $where .= " AND s.school_type_id = $school_type_id ";
        }

        if ($request->school_category) {
            $where .= " AND s.school_category = '$request->school_category' ";
        }


        // if ($request->user()->ministry_staff) {

        //     switch ($request->user()->ministry_staff->ministry_staff_category) {
        //         case 'subeb':
        //             // $school->where('schools.school_type_id',  1);
        //             $where .= " AND s.school_type_id = 1 ";
        //             break;
        //         case 'tescom':
        //             $where .= " AND s.school_type_id > 1 ";
        //             // $school->where('schools.school_type_id', '>', 1);
        //             break;

        //         default:
        //             # code...
        //             break;
        //     }
        //     if ($request->user()->ministry_staff->staff_type == 'zonal') {
        //         $where .= " AND s.state_lga_id = {$request->user()->ministry_staff->zonal_lga_id} ";
        //     }
        // }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                    IF((SUM(u.user_type_id = 4) IS NULL), 0, SUM(u.user_type_id = 4)) AS TOTAL,
                    IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                    IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id $where
                    LEFT JOIN students stu ON stu.school_id = s.id
                    LEFT JOIN users u ON u.id = stu.user_id
                    LEFT JOIN registrations reg ON reg.user_id = stu.user_id
                    WHERE sl.state_id = $state_id $sessionCondition
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['LGA'] = array_column($lgas, 'lganame');
        // dd($data);
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function studentPerClassAnalytics(Request $request)
    {
        $session_term = SessionTerm::with('session')->where('id', $request->session)->first();
        $session_term = $session_term['session']['session_name'];
        $current = explode("/", $session_term);
        $current_year = $current[0];
        $date = $current_year . '-01-01 00:00:01';
        $sessionCondition = '';
        if (isset($request->session)) {
            $sessionCondition = " AND r.session_term_id = $request->session";
        }

        $schTypeCondition = '';
        if (isset($request->school_type_id)) {
            $schTypeCondition = " AND s.school_type_id = '$request->school_type_id'";
        }

        $schCategoryCondition = '';
        if (isset($request->school_category)) {
            $schCategoryCondition = " AND s.school_category = '$request->school_category'";
        }
        $class_ids =  [];
        $classes = Classes::where('status', 'active');
        if (isset($request->school_type_id)) {
            if ($request->school_type_id == 1) {
                $class_ids = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
            } else if ($request->school_type_id == 2) {
                $class_ids = [11, 12, 13];
            } else if ($request->school_type_id == 3) {
                $class_ids = [14, 15, 16];
            } else {
                $class_ids = [11, 12, 13, 14, 15, 16];
            }
            $classes->whereIn('id', $class_ids);
        }
        $classes = $classes->get()->toArray();
        // dd($classes);
        $total_per_class = DB::select("
         SELECT c.id as class_id, c.name,
         count(IF(users.sex='male', 1, NULL)) as total_male,
         count(IF(users.sex='female', 1, NULL)) as total_female,
         count(users.id) as total,
         FLOOR(avg(DATE_FORMAT(FROM_DAYS(DATEDIFF('$date',users.dob)), '%Y') 
         + 0)) AS av_age
         FROM `users` join registrations r on r.user_id = users.id
         left join class_schools cs on cs.id = r.class_school_id
         left join class_descriptions cd on cd.id = cs.class_description_id
         left join class_programmes cp on cp.id = cd.class_programme_id
         left join classes c on c.id = cp.classes_id
         left join schools s on s.id = cs.school_id
         where c.status = 'active'
         $sessionCondition $schTypeCondition $schCategoryCondition 
         GROUP BY c.id 
      ");

        foreach ($classes as $key => $value) {
            $count_key = array_search($value['id'], array_column($total_per_class, 'class_id'));
            $classes[$key]['details'] = is_int($count_key) ? $total_per_class[$count_key] : false;
        }

        return response()->json(['status' => true, 'data' => $classes]);
    }

    public function studentLgaClassDistribution(Request $request)
    {
        $session_term = SessionTerm::with('session')->where('id', $request->session)->first();
        $session_term = $session_term['session']['session_name'];
        $current = explode("/", $session_term);
        $current_year = $current[0];
        $date = $current_year . '-01-01 00:00:01';

        $sessionCondition = '';
        if (isset($request->session)) {
            $sessionCondition = " AND r.session_term_id = $request->session";
        }

        $schTypeCondition = '';
        if (isset($request->school_type_id)) {
            $schTypeCondition = " AND s.school_type_id = '$request->school_type_id'";
        }

        $schCategoryCondition = '';
        if (isset($request->school_category)) {
            $schCategoryCondition = " AND s.school_category = '$request->school_category'";
        }

        $state_id = config('moest.state_id');
        $OgunLgas = StateLga::without('state')->where('state_id', $state_id)->select('id', 'lganame')->get()->toArray();
        $lgDetails = [];
        foreach ($OgunLgas as $key => $stateId) {
            $state_id = $stateId['id'];
            // $classes = Classes::where('status','active')->get()->toArray();
            $class_ids =  [];
            $classes = Classes::where('status', 'active');
            if (isset($request->school_type_id)) {
                if ($request->school_type_id == 1) {
                    $class_ids = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
                } else if ($request->school_type_id == 2) {
                    $class_ids = [11, 12, 13];
                } else if ($request->school_type_id == 3) {
                    $class_ids = [14, 15, 16];
                } else {
                    $class_ids = [11, 12, 13, 14, 15, 16];
                }
                $classes->whereIn('id', $class_ids);
            }
            $classes = $classes->get()->toArray();

            $total_per_class = DB::select("
               SELECT c.id as class_id, c.name,
               count(IF(users.sex='male', 1, NULL)) as total_male,
               count(IF(users.sex='female', 1, NULL)) as total_female,
               count(users.id) as total,
               FLOOR(avg(DATE_FORMAT(FROM_DAYS(DATEDIFF('$date',users.dob)), '%Y') 
               + 0)) AS av_age
               FROM `users` join registrations r on r.user_id = users.id
               join class_schools cs on cs.id = r.class_school_id
               join class_descriptions cd on cd.id = cs.class_description_id
               join class_programmes cp on cp.id = cd.class_programme_id
               join classes c on c.id = cp.classes_id
               join schools s on s.id = cs.school_id
               where s.state_lga_id=$state_id and c.status = 'active'
               $sessionCondition $schTypeCondition $schCategoryCondition 
                GROUP BY c.id 
            ");
            // dd($total_per_class);
            // foreach ($classes as $key => $value) {
            //    $count_key = array_search($value["id"], array_column($total_per_class, 'class_id'));
            //    $classes[$key]['details'] = $count_key != false ?$total_per_class[$count_key]:'-';
            // }
            foreach ($classes as $key => $value) {
                // $count_key = array_search($value["id"], array_column($total_per_class, 'class_id'));
                // $classes[$key]['details'] = $count_key != false ?$total_per_class[$count_key]:false;

                $count_key = array_search($value['id'], array_column($total_per_class, 'class_id'));
                $classes[$key]['details'] = is_int($count_key) ? $total_per_class[$count_key] : false;
            }
            $ar = [
                "lg_name" => $stateId['lganame'],
                "lga_id" => $stateId['id'],
                "class_details" => $classes
            ];

            array_push($lgDetails, $ar);
        }
        $total_per_class = DB::select("
                SELECT c.id as class_id, c.name,
                count(IF(users.sex='male', 1, NULL)) as total_male,
                count(IF(users.sex='female', 1, NULL)) as total_female,
                count(users.id) as total,
                FLOOR(avg(DATE_FORMAT(FROM_DAYS(DATEDIFF('$date',users.dob)), '%Y') 
                + 0)) AS av_age
                FROM `users` join registrations r on r.user_id = users.id
                left join class_schools cs on cs.id = r.class_school_id
                left join class_descriptions cd on cd.id = cs.class_description_id
                left join class_programmes cp on cp.id = cd.class_programme_id
                left join classes c on c.id = cp.classes_id
                left join schools s on s.id = cs.school_id
                where c.status = 'active'
                $sessionCondition $schTypeCondition $schCategoryCondition 
                GROUP BY c.id 
            ");
        return response()->json([
            'status' => true,
            'data' => $lgDetails,
            'total_per_class' => $total_per_class
        ]);
    }

    public function get_school_breakdown(Request $request)
    {
        $lga_id = $request->input('data.lga_id');
        $class_id = $request->input('classDetails.id');
        $type = $request->type;
        $sess_term = $request->sessTerm;

        $school = DB::table('schools')
            ->join('registrations as reg', 'reg.school_id', 'schools.id')
            ->join('users as u', 'u.id', 'reg.user_id')
            ->join('class_schools as cs', 'reg.class_school_id', 'cs.id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->select(
                'schools.*',
                'schools.address as sch_addr',
                'schools.id as schid',
                'school_types.type',
                'state_lgas.lganame',
                DB::raw("COUNT(reg.user_id) as TOTAL, FLOOR(avg(DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(),u.dob)), '%Y') 
                        + 0)) as av_age")
            )
            ->where(['schools.state_lga_id' => $lga_id, 'cp.classes_id' => $class_id, 'reg.session_term_id' => $sess_term])
            ->groupBy('schools.id');

        if ($type == 'male') {
            $school->where('u.sex', 'male');
        }
        if ($type == 'female') {
            $school->where('u.sex', 'female');
        }

        return $school->paginate(20);
    }

    public function get_learners_breakdown(Request $request)
    {
        $lga_id = $request->input('data.lga_id');
        $class_id = $request->input('classDetails.id');
        $type = $request->type;
        $sess_term = $request->sessTerm;
        $school_id = $request->schoolId;

        $session_term = SessionTerm::with('session')->where('id', $sess_term)->first();
        $session_term = $session_term['session']['session_name'];
        $current = explode("/", $session_term);
        $current_year = $current[0];
        $date = $current_year . '-01-01 00:00:01';

        $student = DB::table('registrations as reg')
            ->join('schools', 'reg.school_id', '=', 'schools.id')
            ->join('users', 'reg.user_id', '=', 'users.id')
            ->join('class_schools as cs', 'reg.class_school_id', 'cs.id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->where(['schools.id' => $school_id, 'cp.classes_id' => $class_id, 'reg.session_term_id' => $sess_term])
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'reg.user_id',
                DB::raw("DATE_FORMAT(FROM_DAYS(DATEDIFF('$date',users.dob)), '%Y') + 0 as age")
            );

        if ($type == 'male') {
            $student->where('users.sex', 'male');
        }
        if ($type == 'female') {
            $student->where('users.sex', 'female');
        }

        return $student->orderBy('users.lname', 'ASC')->paginate(20);
    }

    public function get_sch_analytics($sch_id, $sess_term_id)
    {
        $sessionCondition = '';
        if (isset($sess_term_id)) {
            if (!is_null($sess_term_id)) {
                $sessionCondition = " AND r.session_term_id = $sess_term_id";
            }
        }

        $sch = DB::select("
                        SELECT c.name, IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE, 
                        IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE 
                        FROM registrations r LEFT JOIN class_schools cs ON cs.id = r.class_school_id 
                        LEFT JOIN class_descriptions cd ON cd.id = cs.class_description_id 
                        LEFT JOIN class_programmes cp ON cp.id = cd.class_programme_id 
                        LEFT JOIN classes c ON c.id = cp.classes_id 
                        LEFT JOIN users u ON u.id = r.user_id 
                        WHERE r.school_id = $sch_id $sessionCondition 
                        GROUP BY c.name ORDER BY c.name ASC
                    ");

        $data['MALE'] = array_map('intval', array_column($sch, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($sch, 'FEMALE'));
        $data['CLASS'] = array_column($sch, 'name');
        // dd($data);
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function studentClassSchAnalytics(Request $request, $sch_id, $sess_term_id)
    {
        // dd(getActiveSessionTerm());
        if ($sess_term_id != null) {
            $session_term = $sess_term_id;
        } else {
            $session_term = getActiveSessionTerm()->id;
        }

        // dd($session_term);


        $sessionCondition = '';
        if (isset($request->session)) {
            $sessionCondition = " AND r.session_term_id = $request->session";
        }

        $sch_id = $sch_id;
        $class_ids =  [];
        // $classes = Classes::where('status','active')->get()->toArray();

        $total_per_class = DB::select("
            SELECT c.id as class_id, c.name, s.school_name, s.school_logo, s.school_code, st.type, s.school_category, lga.lganame,
            count(users.id) as total,
            FLOOR(avg(DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(),users.dob)), '%Y') 
            + 0)) AS av_age
            FROM `users` join registrations r on r.user_id = users.id
            join class_schools cs on cs.id = r.class_school_id
            join class_descriptions cd on cd.id = cs.class_description_id
            join class_programmes cp on cp.id = cd.class_programme_id
            join classes c on c.id = cp.classes_id
            join schools s on s.id = cs.school_id
            join school_types as st on st.id = s.school_type_id
            join state_lgas  as lga on lga.id = s.state_lga_id
            where c.status = 'active' and s.id = $sch_id 
            AND r.session_term_id = $session_term 
            GROUP BY c.id;
        ");
        //   dd($total_per_class);
        // $sessionCondition $schTypeCondition $schCategoryCondition
        //   foreach ($classes as $key => $value) {
        //       $count_key = array_search($value["id"], array_column($total_per_class, 'class_id'));
        //      $classes[$key]['details'] = $count_key != false ?$total_per_class[$count_key]:[];
        //   }
        //   dd($total_per_class);
        return response()->json(['status' => true, 'data' => $total_per_class]);
    }

    public function getAppointment($sch_id)
    {
        $session_term  = getActiveSessionTerm();
        $appointment = Appointment::with(['user'])->where(['school_id' => $sch_id, 'session_term_id' => $session_term->id])->first();
        return response()->json(['status' => true, 'data' => $appointment]);
    }
    public function getSchoolOwner($sch_id)
    {
        $session_term  = getActiveSessionTerm();
        $owner = SchoolOwner::with(['user'])->where(['school_id' => $sch_id])->first();
        return response()->json(['status' => true, 'data' => $owner]);
    }


    public function getSchoolDetails($sch_id)
    {
        $sch_details = School::with(['lga', 'schoolType'])->where('id', $sch_id)->first();

        return response()->json(['status' => true, 'data' => $sch_details]);
    }

    public function getTeachingStaffsCount($sch_id)
    {
        $teaching = DB::select("
                        SELECT 
                        IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE, 
                        IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                        FROM teachers t
                        join users u on u.id = t.user_id
                        where t.type = 'teaching' and t.school_id = $sch_id
                    ");

        return response()->json(['status' => true, 'data' => $teaching]);
    }

    public function getTeachingStaffs(Request $request)
    {
        // dd($request->all());
        $sch_id = $request->input('filters.school_id');


        $viewTeaching = User::join('teachers', 'users.id', 'teachers.user_id')
            ->select('users.fname', 'users.lname', 'users.mname', 'users.email', 'users.phone', 'users.sex', 'teachers.user_id')
            ->where(['teachers.type' => 'teaching', 'teachers.school_id' => $sch_id])
            ->orderBy('users.lname', 'asc')
            ->paginate(20);
        return response()->json(['status' => true, 'viewTeaching' => $viewTeaching]);
    }

    public function getNonTeachingStaffsCount($sch_id)
    {
        $non_teaching = DB::select("
                        SELECT 
                        IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE, 
                        IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                        FROM teachers t
                        join users u on u.id = t.user_id
                        where t.type = 'non_teaching' and t.school_id = $sch_id
                    ");

        return response()->json(['status' => true, 'data' => $non_teaching]);
    }

    public function getNonTeachingStaffs(Request $request)
    {
        $sch_id = $request->input('filters.school_id');
        // $non_teaching = DB::select("
        //                 SELECT
        //                 IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE, 
        //                 IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE 
        //                 FROM teachers t 
        //                 join users u on u.id = t.user_id
        //                 where t.type = 'non_teaching' and t.school_id = $sch_id
        //             ");
        $view_non_teaching = User::join('teachers', 'users.id', 'teachers.user_id')
            ->select('users.fname', 'users.lname', 'users.mname', 'users.email', 'users.phone', 'users.sex', 'teachers.user_id')
            ->where(['teachers.type' => 'non_teaching', 'teachers.school_id' => $sch_id])->paginate(20);
        return response()->json(['status' => true, 'view_non_teaching' => $view_non_teaching]);
    }

    public function getTeacherQualificationCount($sch_id)
    {

        // dd($sch_id);
        // $QualificationCount = Teacher::with(['teachers_qualification', 'user'])->where('school_id',$sch_id)->get();
        // // dd($QualificationCount);

        // $count=[];

        // foreach ($QualificationCount as $key => $value){
        //         $qualification = TeacherQualification::with('user')->where('user_id', $QualificationCount->user_id);

        // };
        // array_push($qualification);

        // return response()->json(['status' => true, 'data' => $QualificationCount]);

        $getQualifications = DB::select("

            select
                
                count(IF(tq.qualification_id=1, 1, NULL)) as below_ssce,
                count(IF(tq.qualification_id=2, 1, NULL)) as ssce_wassce,
                count(IF(tq.qualification_id=3, 1, NULL)) as grade_two,
                count(IF(tq.qualification_id=4, 1, NULL)) as ond_diploma,
                count(IF(tq.qualification_id=5, 1, NULL)) as nce, 
                count(IF(tq.qualification_id=6, 1, NULL)) as hnd,
                count(IF(tq.qualification_id=7, 1, NULL)) as bsc,
                count(IF(tq.qualification_id=8, 1, NULL)) as ba,
                count(IF(tq.qualification_id=9, 1, NULL)) as bsc_with_teaching_qualification,
                count(IF(tq.qualification_id=10, 1, NULL)) as ba_with_teaching_qualification,
                count(IF(tq.qualification_id=11, 1, NULL)) as btech_bsc_engineering,
                count(IF(tq.qualification_id=12, 1, NULL)) as bed_bsc_ed,
                count(IF(tq.qualification_id=13, 1, NULL)) as msc,
                count(IF(tq.qualification_id=14, 1, NULL)) as ma,
                count(IF(tq.qualification_id=15, 1, NULL)) as msc_with_teaching_qualification,
                count(IF(tq.qualification_id=16, 1, NULL)) as ma_with_teaching_qualification,
                count(IF(tq.qualification_id=17, 1, NULL)) as med,
                count(IF(tq.qualification_id=18, 1, NULL)) as phd_with_teaching_qualification,
                count(IF(tq.qualification_id=19, 1, NULL)) as phd_without_teaching_qualification,
                count(IF(tq.qualification_id=20, 1, NULL)) as hnd_with_teaching, 
                count(IF(tq.qualification_id=21, 1, NULL)) as bsc_with_pgde_or_ncs_background,
                count(IF(tq.qualification_id=22, 1, NULL)) as bed_bsc_ed_stem,
                count(IF(tq.qualification_id=23, 1, NULL)) as bed_bsc_ed_without_stem
                
                
            from teachers t 

            join schools s on s.id = t.school_id

            join users u on u.id = t.user_id

            left join teacher_qualifications tq on tq.user_id = t.user_id

            where t.school_id = ?
        
        ", [$sch_id]);
        $convertStdToArray = json_decode(json_encode($getQualifications[0]), true);

        $newArr = [];
        $count = 0;
        foreach ($convertStdToArray as $key => $value) {
            $count++;
            $newArr[] = ['id' => $count, 'count' => $value];
        }

        return $newArr;
        // return response()->json(['status' => true, 'count'=> $getQualifications, 'details'=> $getQualificationDetails ]);
    }

    public function getQualificationDetails(Request $request)
    {
        // dd($request->all());
        $getQualificationDetails = TeacherQualification::join('teachers', 'teachers.user_id', 'teacher_qualifications.user_id')
            ->join('users as u', 'u.id', 'teachers.user_id')
            ->where(['teachers.school_id' => $request->input('filters.school_id'), 'teacher_qualifications.qualification_id' => $request->input('filters.qualification_id')])
            //   ->select('u.*', 'teachers.user_id')
            ->select('u.fname', 'u.lname', 'u.mname', 'u.email', 'u.phone', 'u.sex', 'teachers.user_id')
            ->paginate(20);


        return response()->json(['status' => true, 'data' => $getQualificationDetails]);
    }

    public function get_sch_classes(Request $request, $school_id)
    {
        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('programmes as p', 'p.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'c.id as class_id', 'cd.name as armname', 'class_schools.id as id', 'p.name as dept_name')
            ->where('class_schools.school_id', $school_id);

        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function getClassTeacher($class_id, $school_id)
    {
        // dd($class_id);
        $class_teacher = ClassTeacher::join('class_schools as cs', 'cs.id', 'class_teachers.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->join('users as u', 'u.id', 'class_teachers.user_id')
            ->select('u.lname', 'u.mname', 'u.fname', 'u.id as user_id')
            ->where(['cs.school_id' => $school_id, 'c.id' => $class_id, 'class_teachers.session_term_id' => getActiveSessionTerm()->id])->first();

        $full_name =  $class_teacher == null ? '' : $class_teacher->lname . ' ';
        $full_name .= $class_teacher == null ? '' : $class_teacher->fname . ' ';
        $full_name .= $class_teacher == null ? '' : $class_teacher->mname;
        $id = $class_teacher->user_id;

        return response()->json(['fullname' => $full_name, 'id' => $id]);
    }
    public function getRatio($school_id)
    {
        //Teacher Student Ratio
        $school_teachers =  Teacher::where('school_id', $school_id)->count();
        $school_students = Student::where('school_id', $school_id)->count();
        $ratio = $school_students / $school_teachers;
        $student_teacher_ratio = '1 : ' . round($ratio);
        //Classroom Student Ratio
        $classrooms = ClassSchool::where('school_id', $school_id)->count();
        $classRatio = $school_students / $classrooms;
        $class_student_ratio = '1 : ' . round($classRatio);

        return response()->json(['class_student_ratio' => $class_student_ratio, 'student_teacher_ratio' => $student_teacher_ratio]);
    }
    public function getQuota($school_id, $sess_term_id = null, $admission_id = null)
    {
        $cut_off_mark = AdmissionSchoolCutOff::where(['school_id' => $school_id, 'admission_id' => $admission_id])
            ->select('admission_school_cut_offs.cutoff as cut_off_mark')
            ->get();

        $schoolQuota = PlacementQuota::where(['school_id' => $school_id, 'session_id' => getActiveSessionTerm()->session_id])->first()->quota;
        $school_type_id = School::where('id', $school_id)->first()->school_type_id;
        $quota_used = 0;
        if ($school_type_id == 1) {
            $quota_used = StudentPlacement::where(['primary_school_id' => $school_id, 'session_id' => getActiveSessionTerm()->session_id])->count();
        }
        if ($school_type_id != 1) {
            $quota_used = StudentPlacement::where(['school_placed' => $school_id, 'session_id' => getActiveSessionTerm()->session_id])->count();
        }
        return response()->json(['schoolQuota' => $schoolQuota, 'cut_off' => $cut_off_mark, 'quota_used' => $quota_used]);
    }

    public function quotaPlaced($school_id)
    {

        $quotaPlaced = StudentPlacement::with(['primarySchool', 'secondarySchool', 'session'])
            ->with('user', function ($q) {
                $q->orderBy('lname', 'ASC');
            })
            ->where(['school_placed' => $school_id, 'session_id' => getActiveSessionTerm()->session_id])
            ->paginate(10);

        return response()->json(['quota_placed' => $quotaPlaced]);

        // return $student->orderBy('users.lname', 'ASC')->paginate(20);

    }

    public function getClassPerformance($class_id, $school_id, $sess_term_id)
    {

        $sessionCondition = '';
        if (isset($sess_term_id)) {
            if (!is_null($sess_term_id)) {
                $sessionCondition = $sess_term_id;
            }
        }

        $session_term = SessionTerm::where('id', $sessionCondition)->first();

        $select_var =  $session_term->term_id == 3 ? 'res.overall_third_term_total' : 'res.overall_total';

        // $sch_id = (int)$school_id;
        // $cls_id = (int)$class_id;

        // dd($school_id, $class_id, $sessionCondition, $select_var );


        // $active_sess_term = 21;
        // $sch_id = 1641;
        // $cls_id = 13;
        $performance = DB::select("
                    SELECT ROUND(SUM(res.overall_total >= sps.pass_mark) * 100 / COUNT(res.user_id)) AS 'perc_pass_count', 
                    ROUND(SUM(res.overall_total < sps.pass_mark) * 100 / COUNT(res.user_id)) AS 'perc_fail_count',
                    subj.subject_name, subj.subject_code, sps.pass_mark, sps.school_id, sps.subject_id
                    FROM subjects subj 
                    JOIN school_programme_subjects sps ON sps.subject_id = subj.id
                    JOIN registrations reg ON reg.school_id = sps.school_id
                    JOIN classes cls ON cls.division_id = subj.division_id
                    JOIN course_registrations cr ON cr.registration_id = reg.id AND cr.session_term_id = $sessionCondition AND cr.subject_id = sps.subject_id
                    JOIN results res ON res.course_reg_id = cr.id AND res.session_term_id = $sessionCondition
                    WHERE sps.school_id = $school_id AND cls.id = $class_id AND reg.session_term_id =  $sessionCondition

                    GROUP BY sps.subject_id ");
        // dd($performance);
        // $teacher_name = $performance->lname .' '.$performance->fname.' '.$performance->mname;
        $data['FAIL_PERC'] = array_map('intval', array_column($performance, 'perc_fail_count'));
        $data['PASS_PERC'] = array_map('intval', array_column($performance, 'perc_pass_count'));
        $data['SUBJECTS'] = array_column($performance, 'subject_name');

        return $data;
    }

    public function getSubjectTeacherPerf($school_id, $class_id)
    {
        // dd($class_id);
        $active_session_term = getActiveSessionTerm();

        $session_term = SessionTerm::where('id', $active_session_term->id)->first();

        $select_var =  $session_term->term_id == 3 ? 'res.overall_third_term_total' : 'res.overall_total';

        $teacher_performance = DB::select("
                    SELECT ROUND(SUM(res.overall_total >= sps.pass_mark) * 100 / COUNT(res.user_id)) AS 'perc_pass_count', 
                    ROUND(SUM(res.overall_total < sps.pass_mark) * 100 / COUNT(res.user_id)) AS 'perc_fail_count',
                    subj.subject_name, subj.subject_code, sps.pass_mark, sps.school_id, sps.subject_id, u.fname, u.lname, u.mname, st.id as alloc_id
                    FROM subjects subj 
                    JOIN school_programme_subjects sps ON sps.subject_id = subj.id
                    JOIN registrations reg ON reg.school_id = sps.school_id
                    JOIN classes cls ON cls.division_id = subj.division_id
                    JOIN course_registrations cr ON cr.registration_id = reg.id AND cr.session_term_id = $active_session_term->id AND cr.subject_id = sps.subject_id
                    JOIN results res ON res.course_reg_id = cr.id AND res.session_term_id = $active_session_term->id
                    JOIN subject_teachers st ON st.subject_id = subj.id
                    JOIN users u ON u.id = st.user_id
                    WHERE sps.school_id = $school_id AND cls.id = $class_id AND reg.session_term_id =  $active_session_term->id

                    GROUP BY sps.subject_id ");

        // dd($teacher_performance);

        return $teacher_performance;
    }
    // return response()->json(['status' => true, 'data' => $total_per_class]);
    public function get_total_school_breakdown(Request $request)
    {
        // dd($request->all());
        $lga_id = $request->lga_id;
        $gender = $request->gender;
        $sess_term = $request->session;
        $sch_category = $request->sch_category;

        $school = DB::table('schools')
            ->join('registrations as reg', 'reg.school_id', 'schools.id')
            ->join('users as u', 'u.id', 'reg.user_id')
            ->join('class_schools as cs', 'reg.class_school_id', 'cs.id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->select(
                'schools.*',
                'schools.address as sch_addr',
                'schools.id as schid',
                'school_types.type',
                'state_lgas.lganame',
                DB::raw("COUNT(reg.user_id) as TOTAL, FLOOR(avg(DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(),u.dob)), '%Y') 
                        + 0)) as av_age")
            )
            ->where(['schools.state_lga_id' => $lga_id, 'reg.session_term_id' => $sess_term])
            ->groupBy('schools.id');

        if ($gender == 'total_male') {
            $school->where('u.sex', 'male');
        }
        if ($gender == 'total_female') {
            $school->where('u.sex', 'female');
        }

        // return $school->toSql();
        return $school->paginate(20);
    }
    public function get_total_class_breakdown(Request $request)
    {
        $lga_id = $request->lga_id;
        $sex = $request->gender;

        if ($sex == 'total_male') {
            $gender = "and users.sex = 'male'";
        }
        if ($sex == 'total_female') {
            $gender = "and users.sex = 'female'";
        }
        if ($sex == 'total') {
            $gender = "";
        }
        $lga_condition = "and s.state_lga_id = $lga_id";
        // dd($gender);

        $session_term = SessionTerm::with('session')->where('id', $request->session)->first();
        $session_term = $session_term['session']['session_name'];
        $current = explode("/", $session_term);
        $current_year = $current[0];
        $date = $current_year . '-01-01 00:00:01';
        $sessionCondition = '';
        if (isset($request->session)) {
            $sessionCondition = " AND r.session_term_id = $request->session";
        }

        $schTypeCondition = '';
        if (isset($request->school_type_id)) {
            $schTypeCondition = " AND s.school_type_id = '$request->school_type_id'";
        }

        $schCategoryCondition = '';
        if (isset($request->sch_category)) {
            $schCategoryCondition = " AND s.school_category = '$request->sch_category'";
        }
        $schCondition = '';
        if (isset($request->school_id)) {
            $schCondition = " AND s.id = '$request->school_id'";
        }
        $class_ids =  [];
        $classes = Classes::where('status', 'active');
        if (isset($request->school_type_id)) {
            if ($request->school_type_id == 1) {
                $class_ids = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
            } else if ($request->school_type_id == 2) {
                $class_ids = [11, 12, 13];
            } else if ($request->school_type_id == 3) {
                $class_ids = [14, 15, 16];
            } else {
                $class_ids = [11, 12, 13, 14, 15, 16];
            }
            $classes->whereIn('id', $class_ids);
        }
        $classes = $classes->get()->toArray();
        // dd($gender);
        // count(IF(users.sex='male', 1, NULL)) as total_male,
        // count(IF(users.sex='female', 1, NULL)) as total_female,
        $total_per_class = DB::select("
         SELECT c.id as class_id, c.name,
         count(users.id) as total,
         FLOOR(avg(DATE_FORMAT(FROM_DAYS(DATEDIFF('$date',users.dob)), '%Y') 
         + 0)) AS av_age
         FROM `users` join registrations r on r.user_id = users.id
         left join class_schools cs on cs.id = r.class_school_id
         left join class_descriptions cd on cd.id = cs.class_description_id
         left join class_programmes cp on cp.id = cd.class_programme_id
         left join classes c on c.id = cp.classes_id
         left join schools s on s.id = cs.school_id
         where c.status = 'active' $lga_condition  $gender
         $sessionCondition $schTypeCondition $schCategoryCondition $schCondition
         GROUP BY c.id 
      ");

        foreach ($classes as $key => $value) {
            $count_key = array_search($value['id'], array_column($total_per_class, 'class_id'));
            $classes[$key]['details'] = is_int($count_key) ? $total_per_class[$count_key] : false;
        }
        // dd($classes);
        return response()->json(['status' => true, 'data' => $classes]);
    }
    public function get_student_total_breakdown(Request $request)
    {
        // dd($request->all());
        // $lga_id = $request->lga_id;
        $class_id = $request->class_id;
        $gender = $request->gender;
        $sess_term = $request->session;
        $school_id = $request->school_id;

        $session_term = SessionTerm::with('session')->where('id', $sess_term)->first();
        $session_term = $session_term['session']['session_name'];
        $current = explode("/", $session_term);
        $current_year = $current[0];
        $date = $current_year . '-01-01 00:00:01';

        $student = DB::table('registrations as reg')
            ->join('schools', 'reg.school_id', '=', 'schools.id')
            ->join('users', 'reg.user_id', '=', 'users.id')
            ->join('class_schools as cs', 'reg.class_school_id', 'cs.id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->where(['schools.id' => $school_id, 'cp.classes_id' => $class_id, 'reg.session_term_id' => $sess_term])
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'reg.user_id',
                DB::raw("DATE_FORMAT(FROM_DAYS(DATEDIFF('$date',users.dob)), '%Y') + 0 as age")
            );

        if ($gender == 'total_male') {
            $student->where('users.sex', 'male');
        }
        if ($gender == 'total_female') {
            $student->where('users.sex', 'female');
        }

        return $student->orderBy('users.lname', 'ASC')->paginate(20);
    }


    public function get_bece_result_analytics($sess_id)
    {

        // dd($sess_id);
        $sessionCondition = '';
        if (isset($sess_id)) {
            $sessionCondition = " AND ad.session_id = $sess_id";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT
                                sl.lganame,
                                COUNT(b.id) AS TOTAL_REGISTERED,
                                IFNULL(SUM(sex = 'male'), 0) AS MALE,
                                IFNULL(SUM(sex = 'female'), 0) AS FEMALE
                            FROM state_lgas sl
                            LEFT JOIN schools s ON sl.id = s.state_lga_id
                            LEFT JOIN (
                                SELECT admission_id, prev_sch_id, be.id, sex
                                FROM new_beces be
                                JOIN users u ON u.id = be.user_id
                                JOIN admissions ad ON ad.id = be.admission_id $sessionCondition
                            ) b ON b.prev_sch_id = s.id
                            WHERE sl.state_id = $state_id
                            GROUP BY sl.lganame
                            ORDER BY sl.lganame ASC
                            ");
        $data = [];
        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL_REGISTERED'));
        $data['LGA'] = array_column($lgas, 'lganame');


        $total_registered = NewBece::join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->where('admissions.session_id', $sess_id)->count();

        $total_male = NewBece::join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->where(['admissions.session_id' => $sess_id, 'u.sex' => 'male'])->count();

        $total_female = NewBece::join('admissions', 'admissions.id', 'new_beces.admission_id')
            ->join('users as u', 'u.id', 'new_beces.user_id')
            ->where(['admissions.session_id' => $sess_id, 'u.sex' => 'female'])->count();

        return response()->json([
            'status' => true,
            'data' => $data,
            'total_reg' => $total_registered,
            'total_reg_male' => $total_male,
            'total_reg_female' => $total_female
        ]);
    }

    public function get_bece_result_breakdown($sess_id)
    {

        $subjects = Subject::leftJoin(DB::raw("
                    (SELECT DISTINCT subjects.id AS subject_id, be.admission_id, be.prev_sch_id, be.id, ber.subject_id AS ber_subject_id, total_score
                    FROM subjects
                    LEFT JOIN new_bece_exam_results AS ber ON subjects.id = ber.subject_id
                    LEFT JOIN new_beces AS be ON be.id = ber.bece_id
                    LEFT JOIN users AS u ON u.id = be.user_id
                    LEFT JOIN admissions AS ad ON ad.id = be.admission_id AND ad.session_id = $sess_id) AS b
                    "), function ($join) {
            $join->on('subjects.id', '=', 'b.subject_id');
        })
            ->select(
                DB::raw('COUNT(IF(total_score > 0, 1, NULL)) AS TOTAL_REGISTERED'),
                'subjects.id',
                'subjects.subject_name'
            )->where([
                'subjects.division_id' => 4,
                'subjects.status' => 'active',
            ])
            ->orderBy('subjects.subject_name', 'ASC')
            ->groupBy('b.subject_id')
            ->get();


        $bece_grades = BeceResultGrade::without('amdissions')->get();
        foreach ($subjects as $keyz => $subject) {
            $bece_grd = [];
            foreach ($bece_grades as $key => $grade) {
                $bece_breakdown = DB::select(
                    "SELECT
                        count(CASE WHEN ber.total_score BETWEEN $grade->min_score AND $grade->max_score THEN 1 END) as TOTAL,
                        count(CASE WHEN u.sex = 'male' AND ber.total_score BETWEEN $grade->min_score AND $grade->max_score THEN 1 END) as TOTAL_MALE,
                        count(CASE WHEN u.sex = 'female' AND ber.total_score BETWEEN $grade->min_score AND $grade->max_score THEN 1 END) as TOTAL_FEMALE
                        FROM new_bece_exam_results ber LEFT JOIN new_beces b ON b.id = ber.bece_id
                        LEFT JOIN users u ON b.user_id = u.id
                        LEFT JOIN admissions ad ON ad.id = b.admission_id
                        WHERE ad.session_id = $sess_id AND ber.subject_id = $subject->id"
                );
                $bece_grd[$key]['remark'] = $grade->remark;
                $bece_grd[$key]['details'] = $bece_breakdown;
                // $bece_grades[$key]->details = $bece_breakdown;
            }
            $subjects[$keyz]->subject_info = $bece_grd;
        }
        return response()->json(['message' => 'success', 'data' => $subjects]);
    }

    public function general_result_chart_data(Request $request)
    {
        $sess_term_id = $request->session_term_id ? $request->session_term_id : getActiveSessionTerm()->id;
        $prog_id = $request->programme_id;
        $sch_category = $request->sch_category_id;

        $fail_point = ResultGrade::where('session_term_id', $sess_term_id)
            ->orderBy('grade', 'ASC')
            ->min('max_score');

        $sessionCondition = '';
        if (isset($sess_term_id)) {
            if (!is_null($sess_term_id)) {
                $sessionCondition .= " AND reg.session_term_id = $sess_term_id";
            }
        }

        $schCondition = '';
        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $schCondition = " AND s.school_category = '$sch_category'";
            }
        }

        $query_param = 'reg.student_average';
        $sess_term_details = SessionTerm::where('id', $sess_term_id)->first();
        if ($sess_term_details->term_id == 3) {
            $query_param = 'reg.all_term_average';
        }

        $where = "";
        if ($prog_id && $prog_id > 0) {
            $where .= " AND cp.programme_id = $prog_id ";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                    ROUND((COUNT(IF($query_param > $fail_point, 1, NULL))*100)/COUNT(reg.user_id))  AS TOTAL_PASS,
                    ROUND((COUNT(IF($query_param <= $fail_point, 1, NULL))*100)/COUNT(reg.user_id)) AS TOTAL_FAIL,
                    COUNT(reg.user_id) as TOTAL_STUDENTS
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id 
                    LEFT JOIN registrations reg ON reg.school_id = s.id $sessionCondition
                    LEFT JOIN class_schools cs ON cs.id = reg.class_school_id
                    LEFT JOIN class_descriptions cd ON cs.class_description_id = cd.id
                    LEFT JOIN class_programmes cp ON cp.id = cd.class_programme_id 
                    WHERE sl.state_id = $state_id $schCondition $where
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");


        $data['PASS'] = array_map('intval', array_column($lgas, 'TOTAL_PASS'));
        $data['FAIL'] = array_map('intval', array_column($lgas, 'TOTAL_FAIL'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL_STUDENTS'));
        $data['LGA'] = array_column($lgas, 'lganame');
        // dd($data);
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function general_result_performance_table_data(Request $request)
    {
        $sess_term_id = $request->session_term_id ? $request->session_term_id : getActiveSessionTerm()->id;
        $prog_id = $request->programme_id;
        $sch_category = $request->sch_category_id;

        $fail_point = ResultGrade::where('session_term_id', $sess_term_id)
            ->orderBy('grade', 'ASC')
            ->min('max_score');

        $sessionCondition = '';
        if (isset($sess_term_id)) {
            if (!is_null($sess_term_id)) {
                $sessionCondition = " AND reg.session_term_id = $sess_term_id";
            }
        }

        $schCondition = '';
        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $schCondition = " AND s.school_category = '$sch_category'";
            }
        }

        $where = "";
        if ($prog_id && $prog_id > 0) {
            $where .= " AND cp.programme_id = $prog_id ";
        }

        $query_param = 'reg.student_average';
        $sess_term_details = SessionTerm::where('id', $sess_term_id)->first();
        if ($sess_term_details->term_id == 3) {
            $query_param = 'reg.all_term_average';
        }

        $classes = DB::select("SELECT c.name, c.id, COUNT(reg.user_id) AS TOT,
                    COUNT(IF($query_param > $fail_point, 1, NULL)) AS PASS_TTT,
                    COUNT(IF($query_param <= $fail_point AND $query_param > 0, 1, NULL))  AS FAIL_TTT,
                    ROUND((COUNT(IF($query_param > $fail_point, 1, NULL))*100)/COUNT(reg.user_id))  AS TOTAL_PASS,
                    ROUND((COUNT(IF($query_param <= $fail_point, 1, NULL))*100)/COUNT(reg.user_id)) AS TOTAL_FAIL,
                    ROUND((COUNT(IF($query_param > $fail_point AND u.sex = 'male', 1, NULL))*100)/COUNT(reg.user_id))  AS TOTAL_MALE_PASS,
                    ROUND((COUNT(IF($query_param > $fail_point AND u.sex = 'female', 1, NULL))*100)/COUNT(reg.user_id))  AS TOTAL_FEMALE_PASS,
                    ROUND((COUNT(IF($query_param <= $fail_point AND u.sex = 'male', 1, NULL))*100)/COUNT(reg.user_id)) AS TOTAL_MALE_FAIL,
                    ROUND((COUNT(IF($query_param <= $fail_point AND u.sex = 'female', 1, NULL))*100)/COUNT(reg.user_id)) AS TOTAL_FEMALE_FAIL,
                    MAX($query_param) AS HIGHEST_AVG,
                    MIN($query_param) AND  $query_param > 0 AS LOWEST_AVG
                    FROM classes c
                    JOIN class_programmes cp ON c.id = cp.classes_id 
                    JOIN class_descriptions cd ON cd.class_programme_id = cp.id
                    JOIN class_schools cs ON cs.class_description_id = cd.id
                    LEFT JOIN registrations reg ON reg.class_school_id = cs.id $sessionCondition 
                    LEFT JOIN users u ON u.id = reg.user_id
                    LEFT JOIN schools s ON s.id = cs.school_id
                    WHERE c.status = 'active'  $where $schCondition
                    GROUP BY  c.id");

        // FROM classes c
        // JOIN class_programmes cp ON c.id = cp.classes_id 
        // JOIN class_descriptions cd ON cd.class_programme_id = cp.id
        // JOIN class_schools cs ON cs.class_description_id = cd.id
        // LEFT JOIN registrations reg ON reg.class_school_id = cs.id $sessionCondition 
        // LEFT JOIN users u ON u.id = reg.user_id
        // WHERE c.status = 'active'  $where
        // GROUP BY  c.id");

        // $data['PASS'] = array_map('intval', array_column($lgas, 'TOTAL_PASS'));
        // $data['FAIL'] = array_map('intval', array_column($lgas, 'TOTAL_FAIL'));
        // $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL_STUDENTS'));
        // $data['LGA'] = array_column($lgas, 'lganame');
        // dd($data);
        return response()->json(['status' => true, 'data' => $classes]);
    }

    public function general_result_performance_per_lga(Request $request)
    {
        $sess_term_id = $request->session_term_id ? $request->session_term_id : getActiveSessionTerm()->id;
        $prog_id = $request->programme_id;
        $class_id = $request->class_id ? $request->class_id : Classes::select('id')->first()->id;
        $sch_category = $request->sch_category_id;
        $trade_subj_id = $request->trade_subject_id;

        $fail_point = ResultGrade::where('session_term_id', $sess_term_id)
            ->orderBy('grade', 'ASC')
            ->min('max_score');
        $schCondition = '';
        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $schCondition = " AND sch.school_category = '$sch_category'";
            }
        }

        $sessionCondition = '';
        if (isset($sess_term_id)) {
            if (!is_null($sess_term_id)) {
                $sessionCondition = " AND res.session_term_id = $sess_term_id";
            }
        }

        $where = " GROUP BY subj.category";
        if (!is_null($trade_subj_id)) {
            $where = " AND subj.id = $trade_subj_id";
        }

        $query_param = 'res.overall_total';
        $sess_term_details = SessionTerm::where('id', $sess_term_id)->first();
        if ($sess_term_details->term_id == 3) {
            $query_param = 'res.overall_third_term_total';
        }

        $state_id = config('moest.state_id');
        $ogun_lgas = StateLga::without('state')->where('state_id', $state_id)->select('id', 'lganame')->get();

        $lgaDetails = [];
        $subjects = Subject::join('classes as cls', 'cls.division_id', 'subjects.division_id')
            ->select('subjects.id', 'subjects.subject_name')
            ->where(['subjects.status' => 'active', 'cls.id' =>  $class_id])
            ->where('subjects.category', '!=', 'Elective')->get();
        foreach ($ogun_lgas as $keyz => $lga) {
            // $subjects_data = DB::select("SELECT subj.subject_name,  subj.id as subject_id,
            //     SUM(CASE WHEN $query_param > 39.9 THEN 1 ELSE 0 END) AS PASS_COUNT,
            //     SUM(CASE WHEN $query_param <= 39.9 THEN 1 ELSE 0 END) AS FAIL_COUNT,
            //     COUNT('cr.registration_id') AS TOTAL_REG
            //     FROM subjects subj INNER JOIN classes cls ON subj.division_id = cls.division_id
            //     AND subj.category != 'Elective'  AND cls.id = $class_id
            //     INNER JOIN course_registrations cr ON cr.subject_id = subj.id
            //     INNER JOIN results res ON res.course_reg_id = cr.id $sessionCondition
            //     INNER JOIN registrations reg ON reg.id = cr.registration_id 
            //     INNER JOIN schools sch ON sch.id = reg.school_id
            //     where sch.state_lga_id = $lga->id $schCondition
            //     GROUP BY cr.subject_id
            // ");
            // return $subjects_data;

            $trade_subjects = DB::select("SELECT subj.subject_name, subj.id,
                SUM(CASE WHEN $query_param > 39.9 THEN 1 ELSE 0 END) AS PASS_COUNT,
                SUM(CASE WHEN $query_param <= 39.9 THEN 1 ELSE 0 END) AS FAIL_COUNT,
                COUNT('cr.registration_id') AS TOTAL_REG
                FROM subjects subj INNER JOIN classes cls ON subj.division_id = cls.division_id
                AND subj.category = 'Elective'
                INNER JOIN course_registrations cr ON cr.subject_id = subj.id
                INNER JOIN results res ON res.course_reg_id = cr.id $sessionCondition
                INNER JOIN registrations reg ON reg.id = cr.registration_id 
                INNER JOIN schools sch ON sch.id = reg.school_id 
                where cls.id = $class_id AND sch.state_lga_id = $lga->id $schCondition
                $where 
            ");

            $subj_arr = [];
            foreach ($subjects as $key => $value) {
                // $count_key = array_search($value->id, array_column($subjects_data, 'subject_id'));
                // $test[] = $count_key;
                $subjects_data = DB::select("SELECT 
                    SUM(CASE WHEN $query_param > 39.9 THEN 1 ELSE 0 END) AS PASS_COUNT,
                    SUM(CASE WHEN $query_param <= 39.9 THEN 1 ELSE 0 END) AS FAIL_COUNT,
                    COUNT('cr.registration_id') AS TOTAL_REG
                    FROM  course_registrations cr 
                    INNER JOIN results res ON res.course_reg_id = cr.id 
                    INNER JOIN registrations reg ON reg.id = cr.registration_id 
                    INNER JOIN schools sch ON sch.id = reg.school_id
                    where sch.state_lga_id = $lga->id $schCondition $sessionCondition AND cr.subject_id = $value->id
                ");
                $subj_arr[]['details'] = count($subjects_data) > 0 ?
                    [
                        // 'PASS_RATE' => $subjects_data[$count_key]->PASS_RATE,
                        // 'FAIL_RATE' => $subjects_data[$count_key]->FAIL_RATE,
                        'PASS_COUNT' => $subjects_data[0]->PASS_COUNT,
                        'FAIL_COUNT' => $subjects_data[0]->FAIL_COUNT,
                        'TOTAL_REG' => $subjects_data[0]->TOTAL_REG,
                    ] :
                    [
                        // 'PASS_RATE' => NULL,
                        // 'FAIL_RATE' => NULL,
                        'PASS_COUNT' => NULL,
                        'FAIL_COUNT' => NULL,
                        'TOTAL_REG' => NULL,
                    ];
            }

            $trade_subject_array = count($trade_subjects) > 0 ? [
                'id' => !is_null($trade_subj_id) ? $trade_subjects[0]->id : 'trade',
                'subject_name' => !is_null($trade_subj_id) ? $trade_subjects[0]->subject_name : 'Trade Subjects',
                'details' => [
                    // 'PASS_RATE' => $trade_subjects[0]->PASS_RATE,
                    // 'FAIL_RATE' => $trade_subjects[0]->FAIL_RATE,
                    'PASS_COUNT' => $trade_subjects[0]->PASS_COUNT,
                    'FAIL_COUNT' => $trade_subjects[0]->FAIL_COUNT,
                    'TOTAL_REG' => $trade_subjects[0]->TOTAL_REG,
                ]
            ] : NULL;

            $ar = [
                "lg_name" => $lga->lganame,
                "lga_id" => $lga->id,
                "subj_details" => $subj_arr,
                "trade_subjects"  => $trade_subject_array,
                "subjects" => $subjects
            ];

            array_push($lgaDetails, $ar);
        }
        return $lgaDetails;
    }

    public function general_result_performance_table_data_lga_breakdown(Request $request)
    {
        $sess_term_id = $request->input('filters.session_term_id') ? $request->input('filters.session_term_id') : getActiveSessionTerm()->id;
        $prog_id = $request->input('filters.programme_id');
        $sch_category = $request->input('filters.sch_category_id');
        $type = $request->input('filters.type');
        $gender = $request->input('filters.gender');
        $class_id = $request->input('filters.class_data_id');

        $fail_point = ResultGrade::where('session_term_id', $sess_term_id)
            ->orderBy('grade', 'ASC')
            ->min('max_score');

        $sessionCondition = '';
        if (isset($sess_term_id)) {
            if (!is_null($sess_term_id)) {
                $sessionCondition .= " AND reg.session_term_id = $sess_term_id";
            }
        }

        $schCondition = '';
        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $schCondition = " AND s.school_category = '$sch_category'";
            }
        }

        $genderCondition = '';
        if ($gender == 'male') {
            $genderCondition  = " AND u.sex = 'male'";
        }
        if ($gender == 'female') {
            $genderCondition  = " AND u.sex = 'female'";
        }

        $query_param = 'reg.student_average';
        $sess_term_details = SessionTerm::where('id', $sess_term_id)->first();
        if ($sess_term_details->term_id == 3) {
            $query_param = 'reg.all_term_average';
        }

        $where = "";
        if ($prog_id && $prog_id > 0) {
            $where .= " AND cp.programme_id = $prog_id ";
        }

        $typeCondition = '';
        if ($type == 'pass') {
            $typeCondition = "ROUND((COUNT(IF($query_param > $fail_point, 1, NULL))*100)/COUNT(reg.user_id))  AS TOTAL,";
        } else {
            $typeCondition = "ROUND((COUNT(IF($query_param <= $fail_point, 1, NULL))*100)/COUNT(reg.user_id)) AS TOTAL,";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame, sl.id as lga_id, $typeCondition
                    COUNT(reg.user_id) as TOTAL_STUDENTS
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id 
                    LEFT JOIN registrations reg ON reg.school_id = s.id $sessionCondition
                    LEFT JOIN users u ON u.id = reg.user_id
                    LEFT JOIN class_schools cs ON cs.id = reg.class_school_id
                    LEFT JOIN class_descriptions cd ON cs.class_description_id = cd.id
                    LEFT JOIN class_programmes cp ON cp.id = cd.class_programme_id 
                    WHERE sl.state_id = $state_id AND cp.classes_id = $class_id
                    $schCondition $where $genderCondition
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        return response()->json(['status' => true, 'data' => $lgas]);
    }

    public function general_result_performance_table_data_student_breakdown(Request $request)
    {
        // dd($request->all());
        $sess_term_id = $request->input('filters.session_term_id') ? $request->input('filters.session_term_id') : getActiveSessionTerm()->id;
        $prog_id = $request->input('filters.programme_id');
        $sch_category = $request->input('filters.sch_category_id');
        $type = $request->input('filters.type');
        $gender = $request->input('filters.gender');
        $class_id = $request->input('filters.class_data_id');
        $lga_id = $request->input('filters.lga_id');

        $fail_point = ResultGrade::where('session_term_id', $sess_term_id)
            ->orderBy('grade', 'ASC')
            ->min('max_score');

        $sessionCondition = '';
        if (isset($sess_term_id)) {
            if (!is_null($sess_term_id)) {
                $sessionCondition .= " AND reg.session_term_id = $sess_term_id";
            }
        }

        $schCondition = '';
        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $schCondition = " AND s.school_category = '$sch_category'";
            }
        }

        $genderCondition = '';
        if ($gender == 'male') {
            $genderCondition  = " AND u.sex = 'male'";
        }
        if ($gender == 'female') {
            $genderCondition  = " AND u.sex = 'female'";
        }

        $query_param = 'reg.student_average';
        $sess_term_details = SessionTerm::where('id', $sess_term_id)->first();
        if ($sess_term_details->term_id == 3) {
            $query_param = 'reg.all_term_average';
        }

        $where = "";
        if ($prog_id && $prog_id > 0) {
            $where .= " AND cp.programme_id = $prog_id ";
        }

        $typeCondition = '';
        if ($type == 'pass') {
            $typeCondition = " AND $query_param > $fail_point";
        } else {
            $typeCondition = " AND $query_param <= $fail_point";
        }

        $students = DB::select("SELECT u.lname, u.fname, u.mname, u.image, u.sex, u.userid, s.school_name,
                                s.school_logo, u.id, s.school_code, s.school_category, $query_param
                    FROM schools s 
                    JOIN registrations reg ON reg.school_id = s.id $sessionCondition
                    JOIN users u ON u.id = reg.user_id
                    JOIN class_schools cs ON cs.id = reg.class_school_id
                    JOIN class_descriptions cd ON cs.class_description_id = cd.id
                    JOIN class_programmes cp ON cp.id = cd.class_programme_id 
                    WHERE s.state_lga_id = $lga_id AND cp.classes_id = $class_id
                    $schCondition $where $genderCondition $typeCondition
                    ORDER BY $query_param DESC");

        return response()->json(['status' => true, 'data' => $students]);
    }

    public function export_general_result_performance_table_data_student_breakdown(Request $request)
    {
        // return $request->all();
        $class_name = $request->input('filters.className');
        $session_term = SessionTerm::where('id', $request->input('filters.session_term_id'))->first();
        $session_term_name = $session_term->session->session_name . ' ' . $session_term->term->term_name;
        $lga_name = $request->input('filters.lganame');
        $gender = $request->input('filters.gender');
        $type = $request->input('filters.type');
        $students = $request->data;
        $no_of_students =  count($students);
        $row_number = ($no_of_students + 7) - 1;

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(false);
        $security->setLockStructure(false);
        $security->setWorkbookPassword("!Crownbirth2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($lga_name . ' Result analysis for ' . $class_name . "(" . $session_term_name . ")")
            ->setLastModifiedBy("Admin")
            ->setTitle("OGSERA Result Report Analysis")
            ->setSubject("student")
            ->setManager("8ukkjkii")
            ->setDescription($class_name . " Result report analysis for " . $lga_name)
            ->setKeywords("office 2007 openxml Result analysis")
            ->setCategory("Uploadable Student format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A1:F6')->applyFromArray($styleArray);
        $sheet->getRowDimension('1')->setRowHeight(30);                                 //  set row height for row 1
        // $sheet->getRowDimension('2')->setRowHeight(30);                                 //  set row height for row 2
        $sheet->getRowDimension('3')->setRowHeight(15);                                   //  set row height for row 4
        $sheet->getRowDimension('4')->setRowHeight(40);

        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1:F1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('A1', 'OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA');

        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A2:F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('A2', 'DEPARTMENT OF PLANING, RESEARCH AND STATISTICS');

        $sheet->mergeCells('A3:F3');
        $sheet->setCellValue('A3', '');

        $sheet->mergeCells('A4:F4');
        $sheet->getStyle('A4:F4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('A4', 'ANALYSIS SHOWING ' . strtoupper($gender) . ' ' . strtoupper($type) . ' RESULT OF ' . strtoupper($session_term_name) . ' EXAMINATION IN ' .
            strtoupper($class_name) . ' CLASS OF ' . strtoupper($lga_name) . ' LOCAL GOVERNMENT AREA OF OGUN STATE');

        $sheet->mergeCells('A5:F5');
        $sheet->setCellValue('A5', '');

        $sheet->getStyle('A6:F6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);

        $sheet->setCellValue('A6', 'S/N');                      //  set cell A6 to non editable header (Serial Number)
        $sheet->getColumnDimension('A')->setWidth(4);

        $sheet->setCellValue('B6', 'STUDENT DETAILS');            //  set cell B6 to non editable header (Form Number)
        $sheet->getColumnDimension('B')->setWidth(30);       //  set column width for column B

        $sheet->setCellValue('C6', 'LIN');
        $sheet->getColumnDimension('C')->setWidth(20);

        $sheet->setCellValue('D6', 'NAME OF SCHOOL IN FULL');
        $sheet->getColumnDimension('D')->setWidth(60);

        $sheet->setCellValue('E6', 'AVERAGE SCORE');
        $sheet->getColumnDimension('E')->setWidth(15);

        $sheet->setCellValue('F6', 'CLASS');
        $sheet->getColumnDimension('F')->setWidth(15);

        // auto generate serial numbers and fill into column A, starting from cell A7
        $number = 0;
        for ($cell = 7; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
            $sheet->getStyle('A' . $cell)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        //  auto fill students Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getRowDimension(($cell + 7))->setRowHeight(20);

            $sheet->getStyle('E' . ($cell + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
            $sheet->getStyle('F' . ($cell + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);

            $sheet->setCellValue('B' . ($cell + 7), $students[$cell]['lname'] . " " . $students[$cell]['fname'] . " " . $students[$cell]['mname']);               //  auto fill applicant fullname starting from column C
            $sheet->setCellValue('C' . ($cell + 7), $students[$cell]['userid']);
            $sheet->setCellValue('D' . ($cell + 7), $students[$cell]['school_name'] . ' (' . $students[$cell]['school_code'] . ')');
            $sheet->setCellValue('E' . ($cell + 7), isset($students[$cell]['student_average']) ? $students[$cell]['student_average'] : $students[$cell]['all_term_average']);
            $sheet->setCellValue('F' . ($cell + 7), strtoupper($class_name));
        }



        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=result_analysis.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function general_result_performance_per_lga_school_breakdown(Request $request)
    {
        // return $request->all();
        $sess_term_id = $request->input('filters.session_term_id') ? $request->input('filters.session_term_id') : getActiveSessionTerm()->id;
        $prog_id = $request->input('filters.programme_id');
        $sch_category = $request->input('filters.sch_category_id');
        $type = $request->input('filters.type');
        $class_id = $request->input('filters.class_id');
        $lga_id = $request->input('filters.lga_id');
        $subject_id = $request->input('filters.subject_id');

        $query_param = 'res.overall_total';
        $sess_term_details = SessionTerm::where('id', $sess_term_id)->first();
        if ($sess_term_details->term_id == 3) {
            $query_param = 'res.overall_third_term_total';
        }

        $sessionCondition = '';
        if (isset($sess_term_id)) {
            if (!is_null($sess_term_id)) {
                $sessionCondition .= " AND res.session_term_id = $sess_term_id";
            }
        }

        $where = "";
        if ($prog_id && $prog_id > 0) {
            $where .= " AND cp.programme_id = $prog_id ";
        }

        $schCondition = '';
        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $schCondition = " AND s.school_category = '$sch_category'";
            }
        }

        $typeCondition = '';
        if ($type == 'pass') {
            $typeCondition = "SUM(CASE WHEN $query_param > 39.9 THEN 1 ELSE 0 END) AS TOTAL,";
        } else {
            $typeCondition = "SUM(CASE WHEN $query_param <= 39.9 THEN 1 ELSE 0 END) AS TOTAL,";
        }

        $schools_data = School::select(DB::raw("$typeCondition
                                COUNT('cr.registration_id') AS TOTAL_REG, schools.id,
                                schools.school_name, schools.school_category, schools.school_logo, schools.school_code"))
            ->leftJoin('registrations as reg', 'reg.school_id', 'schools.id')
            ->leftJoin('course_registrations as cr', 'cr.registration_id', 'reg.id')
            ->leftJoin('results as res', 'res.course_reg_id', 'cr.id')
            ->leftJoin('class_schools as cs', 'cs.id', 'reg.class_school_id')
            ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->where([
                'schools.state_lga_id' => $lga_id,
                'cr.subject_id' => $subject_id,
                'cp.classes_id' => $class_id,
                'res.session_term_id' => $sess_term_id
            ])
            ->groupBy('schools.school_name')
            ->orderBy('schools.school_name', 'ASC');

        if ($prog_id && $prog_id > 0) {
            $schools_data->where('cp.programme_id', $prog_id);
        }

        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $schools_data->where('sch.school_category', $sch_category);
            }
        }


        // DB::select("SELECT $typeCondition
        //     COUNT('cr.registration_id') AS TOTAL_REG,
        //     sch.school_name, sch.school_category, sch.school_logo, sch.school_code
        //     FROM schools sch
        //     LEFT JOIN registrations reg ON sch.id = reg.school_id 
        //     LEFT JOIN course_registrations cr ON reg.id = cr.registration_id 
        //     LEFT JOIN results res ON res.course_reg_id = cr.id
        //     LEFT JOIN class_schools cs ON cs.id = reg.class_school_id
        //     LEFT JOIN class_descriptions cd ON cs.class_description_id = cd.id
        //     LEFT JOIN class_programmes cp ON cp.id = cd.class_programme_id 
        //     where sch.state_lga_id = $lga_id AND cr.subject_id = $subject_id AND cp.classes_id = $class_id 
        //     $schCondition $sessionCondition $where
        //     GROUP BY sch.school_name ORDER BY sch.school_name ASC");

        return $schools_data->paginate(50);
    }

    public function general_result_performance_per_lga_students_breakdown(Request $request)
    {
        $sess_term_id = $request->input('filters.session_term_id') ? $request->input('filters.session_term_id') : getActiveSessionTerm()->id;
        $prog_id = $request->input('filters.programme_id');
        $sch_category = $request->input('filters.sch_category_id');
        $type = $request->input('filters.type');
        $class_id = $request->input('filters.class_id');
        $subject_id = $request->input('filters.subject_id');
        $school_id = $request->input('filters.school_id');

        $query_param = 'res.overall_total';
        $sess_term_details = SessionTerm::where('id', $sess_term_id)->first();
        if ($sess_term_details->term_id == 3) {
            $query_param = 'res.overall_third_term_total';
        }

        $students_data = School::select(DB::raw("$query_param, u.image, u.sex, 
                                u.userid, schools.id, u.lname, u.fname, u.mname, 
                                schools.school_name, schools.school_category, schools.school_logo, schools.school_code"))
            ->leftJoin('registrations as reg', 'reg.school_id', 'schools.id')
            ->leftJoin('course_registrations as cr', 'cr.registration_id', 'reg.id')
            ->leftJoin('results as res', 'res.course_reg_id', 'cr.id')
            ->leftJoin('class_schools as cs', 'cs.id', 'reg.class_school_id')
            ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('users as u', 'u.id', 'reg.user_id')
            ->where([
                'cr.subject_id' => $subject_id,
                'cp.classes_id' => $class_id,
                'res.session_term_id' => $sess_term_id,
                'schools.id' => $school_id
            ])
            ->orderBy($query_param, 'DESC');
        if ($type == 'pass') {
            $students_data->where($query_param, '>', 39.9);
        } else 
        if ($type == 'fail') {
            $students_data->where($query_param, '<=', 39.9);
        }
        if ($prog_id && $prog_id > 0) {
            $students_data->where('cp.programme_id', $prog_id);
        }

        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $students_data->where('sch.school_category', $sch_category);
            }
        }


        // DB::select("SELECT $typeCondition
        //     COUNT('cr.registration_id') AS TOTAL_REG,
        //     sch.school_name, sch.school_category, sch.school_logo, sch.school_code
        //     FROM schools sch
        //     LEFT JOIN registrations reg ON sch.id = reg.school_id 
        //     LEFT JOIN course_registrations cr ON reg.id = cr.registration_id 
        //     LEFT JOIN results res ON res.course_reg_id = cr.id
        //     LEFT JOIN class_schools cs ON cs.id = reg.class_school_id
        //     LEFT JOIN class_descriptions cd ON cs.class_description_id = cd.id
        //     LEFT JOIN class_programmes cp ON cp.id = cd.class_programme_id 
        //     where sch.state_lga_id = $lga_id AND cr.subject_id = $subject_id AND cp.classes_id = $class_id 
        //     $schCondition $sessionCondition $where
        //     GROUP BY sch.school_name ORDER BY sch.school_name ASC");

        return $students_data->paginate(50);
    }

    public function general_result_performance_per_lga_best_ten(Request $request)
    {
        $sess_term_id = $request->input('filters.session_term_id') ? $request->input('filters.session_term_id') : getActiveSessionTerm()->id;
        $prog_id = $request->input('filters.programme_id');
        $sch_category = $request->input('filters.sch_category_id');
        $class_id = $request->input('filters.class_id');
        $subject_id = $request->input('filters.subject_id');
        $school_id = $request->input('filters.school_id');

        $query_param = 'res.overall_total';
        $sess_term_details = SessionTerm::where('id', $sess_term_id)->first();
        if ($sess_term_details->term_id == 3) {
            $query_param = 'res.overall_third_term_total';
        }

        $students_data = School::select(DB::raw("$query_param, u.image, u.sex, 
                                u.userid, schools.id, u.lname, u.fname, u.mname, 
                                schools.school_name, schools.school_category, schools.school_logo, schools.school_code"))
            ->leftJoin('registrations as reg', 'reg.school_id', 'schools.id')
            ->leftJoin('course_registrations as cr', 'cr.registration_id', 'reg.id')
            ->leftJoin('results as res', 'res.course_reg_id', 'cr.id')
            ->leftJoin('class_schools as cs', 'cs.id', 'reg.class_school_id')
            ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('users as u', 'u.id', 'reg.user_id')
            ->where([
                'cr.subject_id' => $subject_id,
                'cp.classes_id' => $class_id,
                'res.session_term_id' => $sess_term_id
            ])
            ->where($query_param, '>', 39.9)
            ->orderBy($query_param, 'DESC');

        if ($prog_id && $prog_id > 0) {
            $students_data->where('cp.programme_id', $prog_id);
        }

        if (isset($sch_category)) {
            if (!is_null($sch_category)) {
                $students_data->where('sch.school_category', $sch_category);
            }
        }


        // DB::select("SELECT $typeCondition
        //     COUNT('cr.registration_id') AS TOTAL_REG,
        //     sch.school_name, sch.school_category, sch.school_logo, sch.school_code
        //     FROM schools sch
        //     LEFT JOIN registrations reg ON sch.id = reg.school_id 
        //     LEFT JOIN course_registrations cr ON reg.id = cr.registration_id 
        //     LEFT JOIN results res ON res.course_reg_id = cr.id
        //     LEFT JOIN class_schools cs ON cs.id = reg.class_school_id
        //     LEFT JOIN class_descriptions cd ON cs.class_description_id = cd.id
        //     LEFT JOIN class_programmes cp ON cp.id = cd.class_programme_id 
        //     where sch.state_lga_id = $lga_id AND cr.subject_id = $subject_id AND cp.classes_id = $class_id 
        //     $schCondition $sessionCondition $where
        //     GROUP BY sch.school_name ORDER BY sch.school_name ASC");

        return $students_data->limit(10)->get();
    }

    public function get_bece_result($sess_id)
    {

        $bece_result_count = DB::select("SELECT
                            COUNT(IF(ber.total_score > 0, 1, NULL)) AS TOTAL_RESULT,
                            COUNT(IF(ber.total_score > 0 AND sex = 'male', 1, NULL)) AS MALE_RESULT,
                            COUNT(IF(ber.total_score > 0 AND sex = 'female', 1, NULL)) AS FEMALE_RESULT
                            FROM new_beces b
                            JOIN users u on u.id = b.user_id
                            JOIN new_bece_exam_results ber ON ber.bece_id = b.id 
                            JOIN admissions adm ON adm.id = ber.admission_id 
                            WHERE adm.session_id = $sess_id
                            ");

        return response()->json(['status' => true, 'data' => $bece_result_count]);
    }

    public function get_qualified_student()
    {
        // dd(23333);
        try {
            return  $get_candidates = BeceExamResult::all();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
