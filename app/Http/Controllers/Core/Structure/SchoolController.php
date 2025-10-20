<?php

namespace App\Http\Controllers\Core\Structure;

use PDF;
use Carbon\Carbon;
use App\Jobs\QueJob;
use App\Models\User;
use Inertia\Inertia;
use Ramsey\Uuid\Uuid;
use App\Models\School;
use App\Models\Classes;
use App\Models\Session;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassTeacher;
use App\Models\StateLga;
use App\Models\Admission;
use App\Models\SchoolType;
use App\Models\ClassSchool;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Mail\SendKeysToAdmin;
use App\Models\ClassProgramme;
use App\Models\ClassDescription;
use App\Models\SchoolCertificate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AdmissionBeceResult;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Models\AdmissionSchoolCutOff;
use App\Models\Alumni;
use App\Models\Applicant;
use App\Models\Appointment;
use App\Models\Attendance\Attendance;
use App\Models\Attendance\AttendanceAffectivePsychomotor;
use App\Models\Award;
use App\Models\AwardWinners;
use App\Models\Bece;
use App\Models\BeceExamResult;
use App\Models\BecePlacement;
use App\Models\BestSchoolAward;
use App\Models\BroadsheetPublish;
use App\Models\CourseRegistration;
use App\Models\DataUpdaterequest;
use App\Models\PaymentSlot;
use App\Models\Placement;
use App\Models\PlacementQuota;
use App\Models\PosTransactionVerification;
use App\Models\QuickTransfer;
use App\Models\Quota;
use App\Models\Result;
use App\Models\ResultComment;
use App\Models\ResultsPublish;
use Illuminate\Support\Facades\Cache;
use App\Models\SchoolAdmissionCategory;
use App\Models\SchoolBuildings;
use App\Models\SchoolInfastructure;
use App\Models\SchoolOwner;
use App\Models\SchoolProgrammeSubject;
use App\Models\SchoolQuoter;
use App\Models\SchoolResultPromotion;
use App\Models\SchoolTransfer;
use App\Models\SchScriptDistribution;
use App\Models\SessionTerm;
use App\Models\SpaScriptDistribution;
use App\Models\StaffTransfer;
use App\Models\StudentBecePlacement;
use App\Models\StudentNumberManager;
use App\Models\StudentPlacement;
use App\Models\SubjectTeacher;
use App\Models\TeacherSchool;
use App\Models\Transfer;
use App\Models\TransferPlacement;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use Illuminate\Support\Facades\Response;
use Spatie\Permission\Models\Role;
use Intervention\Image\Facades\Image;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Facades\Log;





class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Core/Structure/School/Index');
    }

    public function analysis()
    {
        return Inertia::render('Core/Structure/School/Analytics');
    }

    public function getAnalysis(Request $request)
    {

        $session_term = SessionTerm::where('session_id', $request->session_id)->first();

        if (empty($session_term)) {
            return response()->json(['message' => 'Invalid Session Id'], 500);
        }
        $schoolTypeId = ($request->school_type == 'Primary Schools') ? '= 1' : ($request->school_type == 'Secondary Schools' ? '> 1' : '');

        $analysis = DB::select(
            "SELECT s.id, s.school_name, s.school_code, sl.lganame,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 1 THEN 1 ELSE 0 END) AS tot_kg1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 3 THEN 1 ELSE 0 END) AS tot_nur1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 4 THEN 1 ELSE 0 END) AS tot_nur2,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 5 THEN 1 ELSE 0 END) AS tot_pry1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 6 THEN 1 ELSE 0 END) AS tot_pry2,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 7 THEN 1 ELSE 0 END) AS tot_pry3,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 8 THEN 1 ELSE 0 END) AS tot_pry4,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 9 THEN 1 ELSE 0 END) AS tot_pry5,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 10 THEN 1 ELSE 0 END) AS tot_pry6,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 11 THEN 1 ELSE 0 END) AS tot_jss1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 12 THEN 1 ELSE 0 END) AS tot_jss2,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 13 THEN 1 ELSE 0 END) AS tot_jss3,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 14 THEN 1 ELSE 0 END) AS tot_sss1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 15 THEN 1 ELSE 0 END) AS tot_sss2,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 16 THEN 1 ELSE 0 END) AS tot_sss3
		FROM schools s
		JOIN state_lgas sl ON s.state_lga_id = sl.id
		JOIN registrations r ON r.school_id = s.id
		JOIN class_schools cs ON r.class_school_id = cs.id
		JOIN class_descriptions cd ON cs.class_description_id = cd.id
		JOIN class_programmes cp ON cd.class_programme_id = cp.id
		JOIN classes c ON cp.classes_id = c.id
		WHERE  s.school_type_id {$schoolTypeId}  AND r.session_term_id = $session_term->id
		GROUP BY s.id ORDER BY s.school_name"
        );


        return $analysis;
    }

    public function generateanalysiscsv(Request $request)
    {

        $session_term = SessionTerm::where('session_id', $request->filters['session_id'])->first();

        if (empty($session_term)) {
            return response()->json(['message' => 'Invalid Session Id'], 500);
        }
        $schoolTypeId = ($request->filters['school_type'] == 'Primary Schools') ? '= 1' : ($request->filters['school_type'] == 'Secondary Schools' ? '> 1' : '');

        $analysis = DB::select(
            "SELECT s.id, s.school_name, s.school_code, sl.lganame,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 1 THEN 1 ELSE 0 END) AS tot_kg1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 3 THEN 1 ELSE 0 END) AS tot_nur1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 4 THEN 1 ELSE 0 END) AS tot_nur2,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 5 THEN 1 ELSE 0 END) AS tot_pry1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 6 THEN 1 ELSE 0 END) AS tot_pry2,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 7 THEN 1 ELSE 0 END) AS tot_pry3,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 8 THEN 1 ELSE 0 END) AS tot_pry4,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 9 THEN 1 ELSE 0 END) AS tot_pry5,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 10 THEN 1 ELSE 0 END) AS tot_pry6,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 11 THEN 1 ELSE 0 END) AS tot_jss1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 12 THEN 1 ELSE 0 END) AS tot_jss2,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 13 THEN 1 ELSE 0 END) AS tot_jss3,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 14 THEN 1 ELSE 0 END) AS tot_sss1,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 15 THEN 1 ELSE 0 END) AS tot_sss2,
		SUM(CASE WHEN r.user_id IS NOT NULL AND c.id = 16 THEN 1 ELSE 0 END) AS tot_sss3
		FROM schools s
		JOIN state_lgas sl ON s.state_lga_id = sl.id
		JOIN registrations r ON r.school_id = s.id
		JOIN class_schools cs ON r.class_school_id = cs.id
		JOIN class_descriptions cd ON cs.class_description_id = cd.id
		JOIN class_programmes cp ON cd.class_programme_id = cp.id
		JOIN classes c ON cp.classes_id = c.id
		WHERE  s.school_type_id {$schoolTypeId} AND r.session_term_id = $session_term->id
		GROUP BY s.id ORDER BY s.school_name"
        );

        $csvData = $this->generateCSV($analysis);

        // Set the file name and headers
        $filename = 'data.csv';
        $headers = array(
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        // Generate the response with the file and headers
        return Response::make($csvData, 200, $headers);
    }
    private function generateCSV($results)
    {
        $keys = [];
        foreach ($results[0] as $key => $value) {
            if ($key !== 'lganame' && $key !== 'school_code' && $key !== 'school_name' && $key !== 'id') {
                array_push($keys, $key);
            }
        }
        // return $results;
        $output = fopen('php://temp', 'w');
        // Write the header row
        fputcsv($output, [
            'School Students Analysis'
        ]);
        $head = ['School Name', 'School Code', 'Local Government'];
        $header = array_merge($head, $keys);
        fputcsv($output, $header); // Replace with your column names
        // Write the data rows
        $data = [];
        foreach ($results as $result) {
            foreach ($keys as $key) {
                array_push($data, $result->$key);
            }
        }
        foreach ($results as $index => $item) {
            $rowData = [
                $item->school_name,
                $item->school_code,
                $item->lganame,
            ];
            $rowData = array_merge($rowData, array_slice($data, $index * count($keys), count($keys)));

            fputcsv($output, $rowData);
        }
        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        return $csvData;
    }
    public function school_quota()
    {
        return Inertia::render('Core/Structure/School/Quota');
    }


    public function school_quota_placed($school_id, $session_id)
    {
        $placement = StudentPlacement::join('users as u', 'student_placements.user_id', 'u.id')
            ->where('student_placements.school_placed', $school_id)
            ->where('student_placements.session_id', $session_id);

        return response()->json(['status' => true, 'data' => $placement->paginate(40)]);
    }



    public function adminIndex()
    {
        return Inertia::render('Core/Structure/School/AdminIndex');
    }


    public function adminResult()
    {
        return Inertia::render('Core/Structure/School/AdminResult');
    }

    public function getClasses(Request $request)
    {


        $where = [];
        $schoolTypeCode = "";
        if ($request->division_id) {
            switch ($request->division_id) {
                case 1:
                    $schoolTypeCode = "PRY";
                    break;
                case 2:
                    $schoolTypeCode = "J_SEC";
                    break;
                case 3:
                    $schoolTypeCode = "S_SEC";
                    break;
                default:
                    $schoolTypeCode = "CMB_SEC";
                    break;
            }
            $schoolTypeId = SchoolType::where('id', $request->division_id)->first();
        }

        $classes =  Classes::where('id', '!=', '');

        if ($request->division_id) {
            if ($schoolTypeCode == "CMB_SEC") {
                $classes->where(function ($whr) {
                    $whr->orWhere('school_type_code', "J_SEC");
                    $whr->orWhere('school_type_code', "S_SEC");
                });
                $classes->orWhere('school_type_code', "S_SEC");
            } else {
                $classes->where('school_type_code',  $schoolTypeCode);
            }
        }

        return $classes->get();
    }

    public function getFlagshipSchoolsForCe()
    {
        return  School::where(['status' => 'active', 'is_model' => 'yes', 'school_category' => 'public'])
            ->whereIn('school_admission_category', [1, 3])->get();
    }


    public function get_schools(Request $request)
    {

        $schools = School::select('id', 'school_name', 'school_code');

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $schools->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $schools->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $schools->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $schools->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.school_type'))) {
                $schools->where('school_type_id', $request->input('filters.school_type'));
            }
        }
        if (request()->input("filters.sch_choice")) {
            $schools->where('is_model', 'yes');
        }
        return response()->json(['status' => true, 'data' => $schools->orderBy('school_name', 'ASC')->get()]);
    }


    public function get_bece_school(Request $request)
    {

        $schools = School::select('id', 'school_name');
        $schools->whereIn('schools.school_type_id',  [1, 4]);
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $schools->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $schools->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.school_type'))) {
                $schools->where('school_type_id', $request->input('filters.school_type'));
            }
        }
        if (request()->input("filters.sch_choice")) {
            $schools->where('is_model', 'yes');
        }
        return response()->json(['status' => true, 'data' => $schools->get()]);
    }



    public function upload_logo(Request $request, $shoool_id)
    {
        $path = 'school_logo/';
        $school = School::where('id', $shoool_id)->first();
        $logo_name = 'logo_' . $school->id;
        $school->school_logo = uploadAvater($request->image, $path, $logo_name);
        $school->save();
        return response()->json(['status' => true, 'data' => 'Logo uploaded successfully']);
    }


    public function upload_stamp(Request $request, $shoool_id)
    {
        $path = 'school_stamp/';
        $school = School::where('id', $shoool_id)->first();
        $logo_name = 'school_stamp_' . $school->id;
        $school->stamp = uploadAvater($request->image, $path, $logo_name, true);


        $school->save();
        return response()->json(['status' => true, 'data' => 'Stamp uploaded successfully']);
    }


    /**
     * this is to get paginated schools
     *
     * @param Request $request
     * @return void
     */
    public function get_paginated_schools(Request $request)
    {
        $school = DB::table('schools')
            ->leftJoin('school_certificates as sc', 'sc.school_id', 'schools.id')
            ->select(
                'schools.*',
                'sc.id as cert_id',
                'schools.address as sch_addr',
                'schools.id AS schid',
                'school_types.type',
                'users.*',
                'state_lgas.lganame',
                'sch_owner_info.lname as sch_owner_info_lname',
                'sch_owner_info.mname as sch_owner_info_mname',
                'sch_owner_info.fname as sch_owner_info_fname',
                'sch_owner_info.email as sch_owner_info_email',
                'sch_owner_info.phone as sch_owner_info_phone',
                'sch_owner_info.sex as sch_owner_info_sex',
                'sch_owner_info.image as sch_owner_info_image',
                'sch_owner_info.userid as sch_owner_info_userid',

                'school_head_info.lname as school_head_info_lname',
                'school_head_info.mname as school_head_info_mname',
                'school_head_info.fname as school_head_info_fname',
                'school_head_info.email as school_head_info_email',
                'school_head_info.phone as school_head_info_phone',
                'school_head_info.sex as school_head_info_sex',
                'school_head_info.image as school_head_info_image',
                'school_head_info.userid as school_head_info_userid',
            )
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('school_admission_categories', 'schools.school_admission_category_id', '=', 'school_admission_categories.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->leftJoin('teachers', function ($join) {
                $join->on('teachers.school_id', '=', 'schools.id')
                    ->where('teachers.is_school_admin', '=', 'yes')->limit(1);
            })
            ->leftJoin('users', 'teachers.user_id', '=', 'users.id')
            ->leftJoin('school_owners', function ($join) {
                $join->on('school_owners.school_id', '=', 'schools.id');
            })
            ->leftJoin('users as sch_owner_info', function ($join) {
                $join->on('school_owners.user_id', '=', 'sch_owner_info.id');
            })
            ->leftJoin('appointments', function ($join) {
                $join->on('appointments.school_id', '=', 'schools.id')
                    ->where('session_term_id', getActiveSessionTerm()->id);
            })
            ->leftJoin('users as school_head_info', function ($join) {
                $join->on('appointments.user_id', '=', 'school_head_info.id');
            })
            ->orderBy('school_name', 'asc');

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $school->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $school->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        // Restric query if auth user is zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $school->where('state_lgas.id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $school->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $school->where('schools.school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $school->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = $school->paginate(20);
        return response()->json(['status' => true, 'data' => $data]);
    }
    /**
     * this is to get paginated schools
     *
     * @param Request $request
     * @return void
     */
    public function quota_paginated(Request $request)
    {
        $school =  DB::table('schools')
            ->join('admission_school_cut_offs as asc', 'asc.school_id', 'schools.id')
            ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
            ->join('school_admission_categories', 'schools.school_admission_category_id', '=', 'school_admission_categories.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->join('admissions as a', 'asc.admission_id', 'a.id')
            ->join('placement_quotas as pq', function ($q) {
                $q->on('pq.session_id', 'a.session_id');
                $q->on('asc.school_id',  'pq.school_id');
            })
            ->join('student_placements as sp', function ($q) {
                $q->on('sp.school_placed', 'pq.school_id');
                $q->on('sp.session_id', 'pq.session_id');
            })
            ->select('asc.cutoff', 'schools.*', 'schools.address as sch_addr', 'schools.id AS schid', 'school_types.type', 'state_lgas.lganame', 'pq.quota')
            ->selectRaw('COUNT(sp.user_id) as total_placed')
            ->where(['is_model' => 'yes']);

        if (!is_null($request->input('filters.admission_id'))) {
            $school->where('asc.admission_id', $request->input('filters.admission_id'));
        } else {
            $school->where('asc.admission_id', $this->getActiveScreeningTestAdmission()->id);
        }

        $school->groupBy('schools.id')
            ->orderBy('school_name', 'asc');


        // Restric query if auth user is zonal officer
        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $school->where('state_lgas.id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $school->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $school->where('schools.school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $school->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = $school->paginate(50);
        return response()->json(['status' => true, 'data' => $data]);
    }

    private function getActiveScreeningTestAdmission()
    {
        return Admission::where('apptype_id', 1)->orderBy('id', 'desc')->first();
    }

    public function getOpenedAdmissions($apptype_id = 1)
    {
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptype_id', $apptype_id)
            ->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->get();

        return  $admission;
    }



    public function set_cut_off(Request $request, $school_id)
    {
        $data = AdmissionSchoolCutOff::firstOrNew([
            'school_id' => $school_id,
            'admission_id' => $this->getActiveScreeningTestAdmission()->id
        ]);
        $data->cutoff = $request->cutoff;
        $data->save();

        $data = School::where('id', $school_id)->first();
        $messg = auth()->user()->fname . auth()->user()->lname . " Set" . $request->cutoff . " as Cut off mark for " . $data->school_name;
        activity()->log($messg);
        return response()->json(['status' => true, 'message' => "Cut Off Set Successfully"]);
    }

    public function get_primary_schools($lga_id, $school_type_id)
    {
        $school = DB::table('schools')
            ->select('schools.*')
            ->where('school_type_id', $school_type_id)
            ->where('state_lga_id', $lga_id)
            ->where('school_category', 'private')
            ->orderBy('school_name', 'asc');


        $data = $school->get();
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_schools_student_count(Request $request)
    {
        $active =  getActiveSessionTerm()->id;
        $where = "";

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $where .= " AND sch.state_lga_id = " . $request->filters['lga'];
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $where .= " AND sch.school_type_id =" . $request->input('filters.school_type_id');
            }

            if (!is_null($request->input('filters.school_category'))) {
                $where .= " AND sch.school_category = '" . $request->input('filters.school_category') . "'";
            }

            if (!is_null($request->input('filters.search'))) {
                $search = $request->input('filters.search');
                $where .= " AND (school_name LIKE '%$search%'
                            OR school_email LIKE '%$search%'
                            OR school_code LIKE '%$search%'
                            OR school_phone LIKE '%$search%'
                            )";
            }
        }
        $select = " COUNT(r.id) AS TOTAL_REG_STUDENT,
                    COUNT(IF(c.name = 'CRECHE 1', 1, NULL)) as CRECHE1,
                    COUNT(IF(c.name = 'CRECHE 2', 1, NULL)) as CRECHE2,
                    COUNT(IF(c.name = 'KG 1', 1, NULL)) as KG1,
                    COUNT(IF(c.name = 'KG 1', 1, NULL)) as KG2,
                    COUNT(IF(c.name = 'PRY 1', 1, NULL)) as PRY1,
                    COUNT(IF(c.name = 'PRY 2', 1, NULL)) as PRY2,
                    COUNT(IF(c.name = 'PRY 3', 1, NULL)) as PRY3,
                    COUNT(IF(c.name = 'PRY 4', 1, NULL)) as PRY4,
                    COUNT(IF(c.name = 'PRY 5', 1, NULL)) as PRY5,
                    COUNT(IF(c.name = 'PRY 6', 1, NULL)) as PRY6,
                    COUNT(IF(c.name = 'JSS 1', 1, NULL)) as JSS1,
                    COUNT(IF(c.name = 'JSS 2', 1, NULL)) as JSS2,
                    COUNT(IF(c.name = 'JSS 3', 1, NULL)) as JSS3,
                    COUNT(IF(c.name = 'SSS 1', 1, NULL)) as SSS1,
                    COUNT(IF(c.name = 'SSS 2', 1, NULL)) as SSS2,
                    COUNT(IF(c.name = 'SSS 3', 1, NULL)) as SSS3";
        if (!is_null($request->input('filters.school_type_id'))) {
            $where .= " AND sch.school_type_id =" . $request->input('filters.school_type_id');

            if ($request->input('filters.school_type_id') == 1) {
                $select = " COUNT(r.id) AS TOTAL_REG_STUDENT,
                    COUNT(IF(c.name = 'CRECHE 1', 1, NULL)) as CRECHE1,
                    COUNT(IF(c.name = 'CRECHE 2', 1, NULL)) as CRECHE2,
                    COUNT(IF(c.name = 'KG 1', 1, NULL)) as KG1,
                    COUNT(IF(c.name = 'KG 1', 1, NULL)) as KG2,
                    COUNT(IF(c.name = 'PRY 1', 1, NULL)) as PRY1,
                    COUNT(IF(c.name = 'PRY 2', 1, NULL)) as PRY2,
                    COUNT(IF(c.name = 'PRY 3', 1, NULL)) as PRY3,
                    COUNT(IF(c.name = 'PRY 4', 1, NULL)) as PRY4,
                    COUNT(IF(c.name = 'PRY 5', 1, NULL)) as PRY5,
                    COUNT(IF(c.name = 'PRY 6', 1, NULL)) as PRY6";
            }

            if ($request->input('filters.school_type_id') == 2) {
                $select =   "COUNT(r.id) AS TOTAL_REG_STUDENT,
                            COUNT(IF(c.name = 'JSS 1', 1, NULL)) as JSS1,
                            COUNT(IF(c.name = 'JSS 2', 1, NULL)) as JSS2,
                            COUNT(IF(c.name = 'JSS 3', 1, NULL)) as JSS3";
            }
            if ($request->input('filters.school_type_id') == 3) {
                $select =   "COUNT(r.id) AS TOTAL_REG_STUDENT,
                            COUNT(IF(c.name = 'SSS 1', 1, NULL)) as SSS1,
                            COUNT(IF(c.name = 'SSS 2', 1, NULL)) as SSS2,
                            COUNT(IF(c.name = 'SSS 3', 1, NULL)) as SSS3";
            }

            if ($request->input('filters.school_type_id') == 4) {
                $select = " COUNT(r.id) AS TOTAL_REG_STUDENT,
                COUNT(IF(c.name = 'JSS 1', 1, NULL)) as JSS1,
                COUNT(IF(c.name = 'JSS 2', 1, NULL)) as JSS2,
                COUNT(IF(c.name = 'JSS 3', 1, NULL)) as JSS3,
                COUNT(IF(c.name = 'SSS 1', 1, NULL)) as SSS1,
                COUNT(IF(c.name = 'SSS 2', 1, NULL)) as SSS2,
                COUNT(IF(c.name = 'SSS 3', 1, NULL)) as SSS3";
            }
        }
        $school = DB::select(" SELECT
                (SELECT COUNT(t.user_id) FROM teachers t where t.school_id = sch.id) as TOTAL_TEACHER,
                school_name, school_email, school_code, school_phone,
                st.type, school_logo, school_type_id, c.id as class_id, sch.id as school_id,
                    COUNT(r.id) AS TOTAL_REG_STUDENT,
                    $select
                    FROM schools sch
                    JOIN school_types st ON st.id = sch.school_type_id
                    LEFT JOIN registrations r ON sch.id = r.school_id
                    LEFT JOIN class_schools cs ON r.class_school_id = cs.id
                    LEFT JOIN class_descriptions cd ON cs.class_description_id = cd.id
                    LEFT JOIN class_programmes cp ON cd.class_programme_id = cp.id
                    LEFT JOIN classes c ON cp.classes_id = c.id
                    where sch.id != ''
                    $where
                    GROUP BY sch.id LIMIT 500");
        return response()->json(['status' => true, 'data' => $school]);
    }

    public function getStdInfo(Request $request)
    {

        $classes = Registration::without(['subjects', 'user', 'class_school', 'session_term', 'school'])
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->where('c.name', $request->class_name)
            ->where([
                'registrations.school_id' => $request->school_id,
                'registrations.session_term_id' => $request->session_term_id
            ])
            ->select(
                'cd.name as desc_name',
                'c.name as class_name',
                'cs.id',
                DB::raw('COUNT(registrations.user_id) as studentCount')
            )
            ->groupBy('cd.name')->get();

        foreach ($classes as $cls) {
            $cls->teacher = ClassTeacher::join('users as u', 'u.id', 'class_teachers.user_id')
                ->select('u.*', 'u.id as user_id')
                ->where([
                    'class_school_id' => $cls->id,
                    'session_term_id' => $request->session_term_id
                ])->first();
        }
        return $classes;
    }

    public function get_student_result_count(Request $request)
    {
        $active =  getActiveSessionTerm()->id;
        $where = "";

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $where .= " AND sch.state_lga_id = " . $request->filters['lga'];
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $where .= " AND sch.school_type_id =" . $request->input('filters.school_type_id');
            }

            if (!is_null($request->input('filters.school_category'))) {
                $where .= " AND sch.school_category = '" . $request->input('filters.school_category') . "'";
            }
            if (!is_null($request->input('filters.ses_term_id'))) {
                $active = $request->input('filters.ses_term_id');
                // $where .= " AND r.session_term_id = '".$request->input('filters.ses_term_id')."'";
            }

            if (!is_null($request->input('filters.search'))) {
                $search = $request->input('filters.search');
                $where .= " AND (school_name LIKE '%$search%'
                            OR school_email LIKE '%$search%'
                            OR school_code LIKE '%$search%'
                            OR school_phone LIKE '%$search%'
                            )";
            }
        }
        $select = " COUNT(r.id) AS TOTAL_REG_STUDENT,
                    COUNT(IF(c.name = 'CRECHE 1', 1, NULL)) as CRECHE1,
                    COUNT(IF(c.name = 'CRECHE 2', 1, NULL)) as CRECHE2,
                    COUNT(IF(c.name = 'KG 1', 1, NULL)) as KG1,
                    COUNT(IF(c.name = 'KG 1', 1, NULL)) as KG2,
                    COUNT(IF(c.name = 'PRY 1', 1, NULL)) as PRY1,
                    COUNT(IF(c.name = 'PRY 2', 1, NULL)) as PRY2,
                    COUNT(IF(c.name = 'PRY 3', 1, NULL)) as PRY3,
                    COUNT(IF(c.name = 'PRY 4', 1, NULL)) as PRY4,
                    COUNT(IF(c.name = 'PRY 5', 1, NULL)) as PRY5,
                    COUNT(IF(c.name = 'PRY 6', 1, NULL)) as PRY6,
                    COUNT(IF(c.name = 'JSS 1', 1, NULL)) as JSS1,
                    COUNT(IF(c.name = 'JSS 2', 1, NULL)) as JSS2,
                    COUNT(IF(c.name = 'JSS 3', 1, NULL)) as JSS3,
                    COUNT(IF(c.name = 'SSS 1', 1, NULL)) as SSS1,
                    COUNT(IF(c.name = 'SSS 2', 1, NULL)) as SSS2,
                    COUNT(IF(c.name = 'SSS 3', 1, NULL)) as SSS3";
        if (!is_null($request->input('filters.school_type_id'))) {
            $where .= " AND sch.school_type_id =" . $request->input('filters.school_type_id');

            if ($request->input('filters.school_type_id') == 1) {
                $select = " COUNT(r.id) AS TOTAL_REG_STUDENT,
                    COUNT(IF(c.name = 'CRECHE 1', 1, NULL)) as CRECHE1,
                    COUNT(IF(c.name = 'CRECHE 2', 1, NULL)) as CRECHE2,
                    COUNT(IF(c.name = 'KG 1', 1, NULL)) as KG1,
                    COUNT(IF(c.name = 'KG 1', 1, NULL)) as KG2,
                    COUNT(IF(c.name = 'PRY 1', 1, NULL)) as PRY1,
                    COUNT(IF(c.name = 'PRY 2', 1, NULL)) as PRY2,
                    COUNT(IF(c.name = 'PRY 3', 1, NULL)) as PRY3,
                    COUNT(IF(c.name = 'PRY 4', 1, NULL)) as PRY4,
                    COUNT(IF(c.name = 'PRY 5', 1, NULL)) as PRY5,
                    COUNT(IF(c.name = 'PRY 6', 1, NULL)) as PRY6";
            }

            if ($request->input('filters.school_type_id') == 2) {
                $select =   "COUNT(r.id) AS TOTAL_REG_STUDENT,
                            COUNT(IF(c.name = 'JSS 1', 1, NULL)) as JSS1,
                            COUNT(IF(c.name = 'JSS 2', 1, NULL)) as JSS2,
                            COUNT(IF(c.name = 'JSS 3', 1, NULL)) as JSS3";
            }
            if ($request->input('filters.school_type_id') == 3) {
                $select =   "COUNT(r.id) AS TOTAL_REG_STUDENT,
                            COUNT(IF(c.name = 'SSS 1', 1, NULL)) as SSS1,
                            COUNT(IF(c.name = 'SSS 2', 1, NULL)) as SSS2,
                            COUNT(IF(c.name = 'SSS 3', 1, NULL)) as SSS3";
            }

            if ($request->input('filters.school_type_id') == 4) {
                $select = " COUNT(r.id) AS TOTAL_REG_STUDENT,
                COUNT(IF(c.name = 'JSS 1', 1, NULL)) as JSS1,
                COUNT(IF(c.name = 'JSS 2', 1, NULL)) as JSS2,
                COUNT(IF(c.name = 'JSS 3', 1, NULL)) as JSS3,
                COUNT(IF(c.name = 'SSS 1', 1, NULL)) as SSS1,
                COUNT(IF(c.name = 'SSS 2', 1, NULL)) as SSS2,
                COUNT(IF(c.name = 'SSS 3', 1, NULL)) as SSS3";
            }
        }

        $school = DB::select(" SELECT
                school_name, school_email, school_code, school_phone,
                st.type, school_logo, school_type_id,
                    COUNT(r.id) AS TOTAL_REG_STUDENT,
                    $select
                    FROM schools sch
                    JOIN school_types st ON st.id = sch.school_type_id
                    LEFT JOIN results_publishes r ON sch.id = r.school_id and r.school_id = sch.id and r.session_term_id = $active
                    LEFT JOIN class_programmes cp ON r.class_programme_id = cp.id
                    LEFT JOIN classes c ON cp.classes_id = c.id
                    where sch.id != ''
                    $where
                    GROUP BY sch.id LIMIT 200");
        return response()->json(['status' => true, 'data' => $school]);
    }

    public function get_student_result_analytics(Request $request)
    {
        $active =  getActiveSessionTerm()->id;
        $where = "";

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $where .= " AND s.state_lga_id = " . $request->filters['lga'];
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $where .= " AND s.school_type_id =" . $request->input('filters.school_type_id');
            }

            if (!is_null($request->input('filters.school_category'))) {
                $where .= " AND s.school_category = '" . $request->input('filters.school_category') . "'";
            }

            if (!is_null($request->input('filters.search'))) {
                $search = $request->input('filters.search');
                $where .= " AND (school_name LIKE '%$search%'
                            OR school_email LIKE '%$search%'
                            OR school_code LIKE '%$search%'
                            OR school_phone LIKE '%$search%'
                            )";
            }
        }


        $school = DB::select("
                            SELECT type, s.school_type_id, COUNT(rp.id) as resultUploaded,
                            COUNT(IF(rp.spa_publish = 'yes',1,NULL)) as spaResultPublished,
                            COUNT(IF(rp.head_of_school_publish = 'yes',1,NULL)) as headResultPublished,
                            COUNT(s.id) as schoolCount  FROM `schools` s
                            LEFT JOIN results_publishes rp ON rp.school_id = s.id
                            LEFT JOIN school_types st ON st.id = s.school_type_id
                            where s.id != ''
                            $where
                            GROUP BY s.school_type_id");

        foreach ($school as $key => $sch) {
            $classCount = ClassSchool::join('schools as s', 's.id', 'class_schools.school_id')
                ->where('school_type_id', $sch->school_type_id);

            if (!is_null($request->input('filters.school_category'))) {
                $classCount->where('s.school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.lga'))) {
                $classCount->where('s.state_lga_id', $request->input('filters.lga'));
            }


            $sch->school_type_count = $classCount->count();
        }
        return response()->json(['status' => true, 'data' => $school]);
    }

    public function get_school_type(Request $request)
    {
        $data = SchoolType::query();
        if (!is_null($request->user()) && $request->user()->ministry_staff) {
            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $data->where('id',  1);
                    break;
                case 'tescom':
                    $data->where('id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }
        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function get_school_admission_category()
    {
        $data = SchoolAdmissionCategory::all();
        return response()->json(['status' => true, 'data' => $data]);
    }


    public function get_school_lga_analytics(Request $request)
    {
        $where = "";
        if ($request->has('school_category')) {
            $where .= " AND s.school_category = '$request->school_category' ";
        }
        // if($school_type_id && $school_type_id > 0){
        //     $where .= " AND s.school_type_id = $school_type_id ";
        // }

        if (!is_null($request->user()) && $request->user()->ministry_staff) {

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


    public function get_school_analytics(Request $request)
    {
        $analytics = School::select(DB::raw("COUNT(id) AS total_school,
                        SUM(school_category = 'public') AS total_public,
                        SUM(school_category = 'aprivate') AS total_aprivate,
                        SUM(school_category = 'uprivate') AS total_uprivate,
                        SUM(school_category = 'aprivate' AND school_abbreviation IS NOT NULL) AS total_active_aprivate,
                        SUM(school_category = 'uprivate' AND school_abbreviation IS NOT NULL) AS total_active_uprivate,
                        SUM(school_type_id = 1) AS total_primary,
                        SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
                        SUM(school_type_id = 1 AND school_category = 'aprivate') AS total_primary_aprivate,
                        SUM(school_type_id = 1 AND school_category = 'uprivate') AS total_primary_uprivate,
                        SUM(school_type_id = 1 AND school_category = 'aprivate' AND school_abbreviation IS NOT NULL) AS total_primary_aprivate_active,
                        SUM(school_type_id = 1 AND school_category = 'uprivate' AND school_abbreviation IS NOT NULL) AS total_primary_uprivate_active,
                        SUM(school_type_id = 2) AS total_junior,
                        SUM(school_type_id = 2 AND school_category = 'public') AS total_junior_public,
                        SUM(school_type_id = 2 AND school_category = 'aprivate') AS total_junior_aprivate,
                        SUM(school_type_id = 2 AND school_category = 'uprivate') AS total_junior_uprivate,
                        SUM(school_type_id = 2 AND school_category = 'aprivate' AND school_abbreviation IS NOT NULL) AS total_junior_aprivate_active,
                        SUM(school_type_id = 2 AND school_category = 'uprivate' AND school_abbreviation IS NOT NULL) AS total_junior_uprivate_active,
                        SUM(school_type_id = 3) AS total_senior,
                        SUM(school_type_id = 3 AND school_category = 'public') AS total_senior_public,
                        SUM(school_type_id = 3 AND school_category = 'aprivate') AS total_senior_aprivate,
                        SUM(school_type_id = 3 AND school_category = 'uprivate') AS total_senior_uprivate,
                        SUM(school_type_id = 3 AND school_category = 'aprivate' AND school_abbreviation IS NOT NULL) AS total_senior_aprivate_active,
                        SUM(school_type_id = 3 AND school_category = 'uprivate' AND school_abbreviation IS NOT NULL) AS total_senior_uprivate_active,
                        SUM(school_type_id = 4) AS total_combine,
                        SUM(school_type_id = 4 AND school_category = 'public') AS total_combine_public,
                        SUM(school_type_id = 4 AND school_category = 'aprivate') AS total_combine_aprivate,
                        SUM(school_type_id = 4 AND school_category = 'aprivate') AS total_combine_uprivate,
                        SUM(school_type_id = 4 AND school_category = 'aprivate' AND school_abbreviation IS NOT NULL) AS total_combine_aprivate_active,
                        SUM(school_type_id = 4 AND school_category = 'uprivate' AND school_abbreviation IS NOT NULL) AS total_combine_uprivate_active,


                        SUM(is_model = 'yes') AS total_model,
                        SUM(is_model = 'no') AS total_non_model"));
        $analytics->where('schools.status', 'active');
        if (!is_null($request->user())  && $request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $analytics->where('schools.school_type_id',  1);
                    break;
                case 'tescom':

                    $analytics->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }

            if ($request->user()->ministry_staff->staff_type == 'zonal') {
                $analytics->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
            }
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $analytics->where('state_lga_id', $request->input('filters.lga'));
            }
        }
        $data = $analytics->first();
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_all_classes_for_school_type(Request $request)
    {
        $code = [];
        if ($request->school_type_id == 1)
            $code = ['PRY'];
        if ($request->school_type_id == 2)
            $code = ['J_SEC'];
        if ($request->school_type_id == 3)
            $code = ['S_SEC'];
        if ($request->school_type_id == 4)
            $code = ['J_SEC', 'S_SEC'];
        if ($request->school_type_id == 5)
            $code = ['J_SEC', 'S_SEC', 'TECH'];

        $data =  ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
            ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
            ->select('*', 'p.name as prog_name', 'cl.name as class_name', 'class_programmes.id as class_programme_id')
            ->whereIn('school_type_code', $code)->orderBy('cl.id', 'asc')->get();

        return $data;
    }
    /**
     * Create School.
     *
     * @param  \App\Models\School  $school
     * @return \Illuminate\Http\Response
     */
    public function create_school(Request $request)
    {
        try {
            $school = null; // declare variable outside so we can use it after

            DB::transaction(function () use ($request, &$school) { // note the & here
                $rules = [
                    'school_name' => 'required',
                    'school_type_id' => 'required',
                    'school_admission_category_id' => 'required',
                    'state_lga_id' => 'required',
                    'is_model' => 'required',
                ];

                if ($request->school_category == 'uprivate') {
                    $rules['definedQuota'] = 'required';
                }

                if (in_array($request->school_category, ['aprivate', 'uprivate'])) {
                    $rules = array_merge($rules, [
                        'school_owner_email' => 'required|email|unique:users,email',
                        'school_owner_phone' => 'required|unique:users,phone',
                        'school_head_email' => 'required|email|unique:users,email',
                        'school_head_phone' => 'required|unique:users,phone',
                    ]);
                }

                $validated = $request->validate($rules);

                $schoolData = $request->only([
                    'school_name',
                    'school_email',
                    'school_phone',
                    'address',
                    'school_type_id',
                    'school_admission_category_id',
                    'state_lga_id',
                    'status',
                    'school_category',
                    'is_model',
                ]);

                if ($request->school_category == 'uprivate') {
                    $schoolData['school_defined_class_quota'] = json_encode($request->definedQuota);
                }

                $school = School::create($schoolData);

                if (in_array($request->school_category, ['aprivate', 'uprivate'])) {
                    $school_owner = User::create([
                        'image' => $this->uploadAvatar($request->school_owner_image, 'avatars/school_owners/'),
                        'lname' => $request->school_owner_lname,
                        'mname' => $request->school_owner_mname,
                        'fname' => $request->school_owner_fname,
                        'email' => $request->school_owner_email,
                        'phone' => $request->school_owner_phone,
                        'sex' => $request->school_owner_sex,
                        'user_type_id' => 8,
                    ]);

                    SchoolOwner::create([
                        'user_id' => $school_owner->id,
                        'school_id' => $school->id,
                    ]);

                    $school_head = User::create([
                        'image' => $this->uploadAvatar($request->school_head_image, 'avatars/school_heads/'),
                        'lname' => $request->school_head_lname,
                        'mname' => $request->school_head_mname,
                        'fname' => $request->school_head_fname,
                        'email' => $request->school_head_email,
                        'phone' => $request->school_head_phone,
                        'sex' => $request->school_head_sex,
                    ]);

                    $session_term_id = getActiveSessionTerm()->id;
                    $appointment = Appointment::firstOrNew([
                        'position_id' => 1,
                        'school_id' => $school->id,
                        'session_term_id' => $session_term_id,
                        'user_id' => $school_head->id,
                    ]);
                    $appointment->display_name = $request->school_type_id == 1 ? 'School Head' : 'Principal';
                    $appointment->user_id = $school_head->id;
                    $appointment->status = 'active';
                    $appointment->save();

                    $roles = Role::where('name', 'principal')->first();
                    $school_head->roles()->attach($roles);
                }
            });

            if ($school && strtolower($school->status) == 'active') {
                getSchoolCode();
                $data = School::query()
                    ->where('schools.id', $school->id)
                    ->join('school_types AS sch_type', 'schools.school_type_id', '=', 'sch_type.id')
                    ->select('schools.*', 'sch_type.type as type')
                    ->first();

                $url = config('services.V2_BASE_URL') . 'ogsera/migrate-new-school';
                $response = Http::post($url, ['data' => $data]);
                Log::info(['school_testing_response' => $response]);
            }

            return response()->json(['status' => true, 'data' => $school]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['status' => false, 'errors' => $e->errors()], 422);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'error' => $th->getMessage()], 500);
        }
    }



    public function uploadAvatar($image, $path, $custum_resize = null)
    {
        $name =  uniqid();
        $destination = storage_path('app/public/' . $path);
        //  check if file storage path already exists. If No, create a new one
        if (!File::isDirectory($destination)) {
            File::makeDirectory($destination, 0777, true, true);
        }

        if ($custum_resize !== null) {
            $thumbnailImage = Image::make($image)
                ->resize(100, 100)
                ->save($destination . $name . '.png');
        }

        $thumbnailImage = Image::make($image)
            ->resize(150, 150)
            ->save($destination . $name . '.png');

        return  asset('storage/' . $path . $thumbnailImage->basename);
    }


    public function create_abbreviation(Request $request)
    {
        $duplicate = School::where('school_abbreviation', $request->school_abbreviation)->first();
        $school_details = $request->schoolDetails;
        if ($duplicate) return response('Duplicate entry detected', 405);

        $abbreviation = strtolower($this->RemoveSpecialChar($request->school_abbreviation));

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
        ])
            ->post('https://edutams.net/api/edutams/register_schools', [
                'tenant_name' => $school_details['school_name'],
                'tenant_short_name' => $abbreviation,
                'admin_email' => $school_details['email'],
                'admin_phone' => $school_details['phone'],
                'admin_lname' => $school_details['lname'],
                'admin_fname' => $school_details['fname'],
                'address' => $school_details['sch_addr'] == NULL ? 'Ogun state'  : $school_details['sch_addr'],
                'lga_id' => $school_details['state_lga_id'],
                'state' => 27,
                'school_type' => $school_details['school_type_id'],
                'school_code' => $school_details['school_code']
            ]);
        $api_response = $response->json();

        if (is_null($api_response)) {
            $error_response = Http::withHeaders([
                "access-control-allow-credentials" => "false",
                "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                "access-control-allow-origin" => "*",
            ])->post('https://edutams.net/api/edutams/delete_tenant', ['tenant_short_name' => $abbreviation]);

            if ($error_response->json()) {
                return response('Unable to create Moest Profile', 420);
            }
        }

        if ($api_response && $api_response['status'] === true) {
            $this->class_info_create($school_details['schid']);
            $data = School::where('id', request()->id)->update([
                'school_abbreviation' => $abbreviation
            ]);
            return response('Moest profile created successfully', 200);
        }
        return response('Error creating Moest profile', 420);

        // else {
        //     return response('Error creating Moest profile', 400);
        // }
    }


    public function downloadCsv(Request $request)
    {
        try {
            $state_lga = StateLga::where('id', $request->input("form.state_lga_id"))->first()->lganame;
            if ($request->input("form.school_category") == 'uprivate') {
                $code = [];
                if ($request->input("form.school_type_id") == 1)
                    $code = ['PRY'];
                if ($request->input("form.school_type_id") == 2)
                    $code = ['J_SEC'];
                if ($request->input("form.school_type_id") == 3)
                    $code = ['S_SEC'];
                if ($request->input("form.school_type_id") == 4)
                    $code = ['J_SEC', 'S_SEC'];
                if ($request->input("form.school_type_id") == 5)
                    $code = ['J_SEC', 'S_SEC', 'TECH'];

                $data =  ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
                    ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
                    ->select('*', 'p.name as prog_name', 'cl.name as class_name', 'class_programmes.id as class_programme_id')
                    ->whereIn('school_type_code', $code)->orderBy('cl.id', 'asc')->get();
            }

            //  declare a new spreadsheet class
            $spreadsheet = new Spreadsheet();
            $security = $spreadsheet->getSecurity();

            $security->setLockWindows(true);
            $security->setLockStructure(true);
            $security->setWorkbookPassword("!24434#");

            //  set workbook metadata
            $spreadsheet->getProperties()
                ->setCreator($state_lga . ' School Upload')
                ->setLastModifiedBy($state_lga . " Admin")
                ->setTitle("School List for " . $state_lga)
                ->setSubject("school")
                ->setManager("8ukkjkii")
                ->setDescription("Generated Registered school for " . $state_lga)
                ->setKeywords("office 2007 openxml '.$state_lga. ' Teachers List ")
                ->setCategory("Uploadable School format ");


            //  get active sheet from the spreadsheet class
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->getProtection()->setSheet(false);
            $sheet->getProtection()->setPassword('SecurePassword');

            // $sheet->getDefaultStyle()->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

            // Dynamically get the last column and last row
            $lastColumn = $sheet->getHighestColumn(); // Get the highest column
            $lastRow = $sheet->getHighestRow(); // Get the highest row


            $sheet->getColumnDimension('F')->setVisible(false);
            $sheet->getColumnDimension('G')->setVisible(false);

            for ($cell = 5; $cell <= 15; $cell++) {
                $validation = $sheet->getCell('D' . $cell)->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setShowDropDown(true);
                $validation->setErrorTitle('Model type Input error');
                $validation->setError('Value is not in list.');
                $validation->setPromptTitle('Pick from list');
                $validation->setPrompt('Please pick a value from the drop-down list.');
                $validation->setFormula1('"yes, no"');
                //

                $validation = $sheet->getCell('N' . $cell)->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setShowDropDown(true);
                $validation->setErrorTitle('Sex type Input error');
                $validation->setError('Value is not in list.');
                $validation->setPromptTitle('Pick from list');
                $validation->setPrompt('Please pick a value from the drop-down list.');
                $validation->setFormula1('"male, female"');

                $validation = $sheet->getCell('T' . $cell)->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setShowDropDown(true);
                $validation->setErrorTitle('Sex type Input error');
                $validation->setError('Value is not in list.');
                $validation->setPromptTitle('Pick from list');
                $validation->setPrompt('Please pick a value from the drop-down list.');
                $validation->setFormula1('"male, female"');
            }

            // Array containing different fomatting for cells
            $styleArray = [
                'font' => [
                    'bold' => true,
                ]
            ];
            $sheet->getStyle('A2:E4')->applyFromArray($styleArray);
            $sheet->getStyle('A3:E4')->applyFromArray($styleArray);

            $sheet->mergeCells('A1:E1');

            $sheet->getStyle('A1:E1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
            $sheet->getStyle('A1:E1')->getFill()->setFillType(Fill::FILL_SOLID);
            $sheet->getStyle('A1:E1')->getFill()->getStartColor()->setARGB('FF0000');
            $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);

            $sheet->getRowDimension('1')->setRowHeight(30);
            //  set non editable data to merged cells starting from cell A1
            $sheet->setCellValue('A1', 'This excel sheet can only accomodate 100 schools at a time. Download another worksheet to add more schools');
            $sheet->mergeCells('A2:E2');
            $sheet->setCellValue('A2', 'School Registration for ' . $state_lga);
            $sheet->mergeCells('A3:E3');
            if ($request->input("form.school_category") == 'uprivate') {
                $sheet->setCellValue('A3', 'Note : The Generated Class are meant for you to enter the number of students you want to upload for the school class');
            } else {
                $sheet->setCellValue('A3', '');
            }
            $row = $request->input("form.school_category") == 'uprivate' ? '5' : '4';

            $sheet->setCellValue('A' . $row, '#');
            $sheet->getColumnDimension('A')->setWidth(4);

            $number = 0;
            for ($cell = ($request->input("form.school_category") == 'uprivate' ? 6 : 5); $cell <= 14; $cell++) {
                $sheet->setCellValue('A' . $cell, $number += 1);
            }

            $sheet->setCellValue('B' . $row, 'School Name');
            $sheet->getColumnDimension('B')->setWidth(13);
            $sheet->setCellValue('C' . $row, 'Email');
            $sheet->getColumnDimension('C')->setWidth(20);
            $sheet->setCellValue('D' . $row, 'Model');
            $sheet->getColumnDimension('D')->setWidth(20);
            $sheet->setCellValue('E' . $row, 'Address');
            $sheet->getColumnDimension('E')->setWidth(50);
            $sheet->setCellValue('H' . $row, 'Phone Number');
            $sheet->getColumnDimension('H')->setWidth(50);

            if ($request->input("form.school_category") == 'uprivate') {
                $sheet->setCellValue('I' . $row, 'School Owner First Name');
                $sheet->getColumnDimension('I')->setWidth(50);
                $sheet->setCellValue('J' . $row, 'School Owner Last Name');
                $sheet->getColumnDimension('J')->setWidth(50);
                $sheet->setCellValue('K' . $row, 'School Owner Middle Name');
                $sheet->getColumnDimension('K')->setWidth(50);
                $sheet->setCellValue('L' . $row, 'School Owner Email');
                $sheet->getColumnDimension('L')->setWidth(50);
                $sheet->setCellValue('M' . $row, 'School Owner Phone');
                $sheet->getColumnDimension('M')->setWidth(50);

                $sheet->setCellValue('N' . $row, 'School Owner Sex');
                $sheet->getColumnDimension('N')->setWidth(50);

                $sheet->setCellValue('O' . $row, 'School Head First Name');
                $sheet->getColumnDimension('O')->setWidth(50);
                $sheet->setCellValue('P' . $row, 'School Head Last Name');
                $sheet->getColumnDimension('P')->setWidth(50);
                $sheet->setCellValue('Q' . $row, 'School Head Middle Name');
                $sheet->getColumnDimension('Q')->setWidth(50);
                $sheet->setCellValue('R' . $row, 'School Head Email');
                $sheet->getColumnDimension('R')->setWidth(50);
                $sheet->setCellValue('S' . $row, 'School Head Phone');
                $sheet->getColumnDimension('S')->setWidth(50);
                $sheet->setCellValue('T' . $row, 'School Head Sex');
                $sheet->getColumnDimension('T')->setWidth(50);
            }



            $sheet->getStyle('A1:A5')->getProtection()->setLocked(Protection::PROTECTION_PROTECTED);

            // $sheet->getStyle('A5:Z100')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

            if ($request->input("form.school_category") == 'uprivate') {
                $startColumn = 21;
                $row = 5;
                $currentIndex = 0;

                if ($data->isEmpty()) {
                    throw new \Exception("No data available for the specified criteria.");
                }

                foreach ($data as $value) {
                    $column = Coordinate::stringFromColumnIndex($startColumn + $currentIndex);
                    $sheet->setCellValue($column . $row, $value->class_name);
                    $sheet->getColumnDimension($column)->setAutoSize(true);

                    $validation = $sheet->getCell($column . $row)->getDataValidation();
                    $validation->setType(DataValidation::TYPE_WHOLE)
                        ->setAllowBlank(true)
                        ->setShowDropDown(false)
                        ->setErrorTitle('Invalid input')
                        ->setError('Only numeric values are allowed')
                        ->setFormula1(0);

                    $currentIndex++;
                }
            }




            $sheet->setCellValue('F1', $request->input("form.state_lga_id"));
            $sheet->setCellValue('F2', $request->input("form.school_category"));
            $sheet->setCellValue('F3', 'school');
            $sheet->setCellValue('G1', $request->input("form.school_type_id"));
            $sheet->setCellValue('G2', $request->input("form.school_admission_category_id"));


            $writer = new Xlsx($spreadsheet);

            //     set header info
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-disposition: attachment; filename=hello world.xlsx');
            header('Cache-Control: max-age=0');

            //  return spreadsheet to the client side for download
            return $writer->save('php://output');
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function uploadMultipleSchool(Request $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $fileData = $request->input('fileData');

                $pos = strpos($fileData, ',');
                $data = base64_decode(substr($fileData, $pos + 1));
                $path = storage_path('app/public/multiple_schools_upload/files/');
                $filename = time() . '.xlsx';

                if (!File::isDirectory($path)) {
                    File::makeDirectory($path, 0777, true, true);
                }

                file_put_contents($path . $filename, $data);

                $reader = IOFactory::createReaderForFile($path . $filename);
                $spreadsheet = $reader->load($path . $filename);
                $sheet = $spreadsheet->getActiveSheet();

                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                $state_lga = $sheet->getCell('F1')->getValue();
                $school_category = $sheet->getCell('F2')->getValue();
                $name = $sheet->getCell('F3')->getValue();
                $school_type_id = $sheet->getCell('G1')->getValue();
                $school_adm_cat_id = $sheet->getCell('G2')->getValue();

                $headers = [];
                foreach (range(1, \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn)) as $col) {
                    $value = $sheet->getCellByColumnAndRow($col, 5)->getValue();
                    if ($value) {
                        $headers[$col] = strtolower(str_replace(' ', '_', trim($value)));
                    }
                }

                $response = [];
                $status_code = 0;
                $startRow = ($sheet->getCell('F2')->getValue() === 'uprivate') ? 6 : 5;
                $schoolsToInsert = [];


                for ($row = $startRow; $row <= $highestRow; $row++) {
                    $rowData = [];
                    foreach ($headers as $col => $field) {
                        $rowData[$field] = (string)$sheet->getCellByColumnAndRow($col, $row)->getValue();
                    }

                    if (empty($rowData['school_name']) || empty($rowData['email']) || empty($rowData['phone_number'])) {
                        continue;
                    }

                    // dd($rowData);



                    $checkForDuplicate = School::where('school_email', $rowData['email'])->count();
                    if ($checkForDuplicate > 0) {
                        $response[] = ['error' => "Email: {$rowData['email']} already exists for {$rowData['school_name']}."];
                        continue;
                    }

                    $classData = [];
                    if ($sheet->getCell('F2')->getValue() === 'uprivate') {
                        $code = [];
                        if ($school_type_id == 1) $code = ['PRY'];
                        if ($school_type_id == 2) $code = ['J_SEC'];
                        if ($school_type_id == 3) $code = ['S_SEC'];
                        if ($school_type_id == 4) $code = ['J_SEC', 'S_SEC'];
                        if ($school_type_id == 5) $code = ['J_SEC', 'S_SEC', 'TECH'];

                        $classNames = ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
                            ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
                            ->select('cl.name as class_name')
                            ->whereIn('school_type_code', $code)
                            ->orderBy('cl.id', 'asc')
                            ->pluck('class_name');

                        // dd($classNames, $headers);

                        foreach ($headers as $col => $headerName) {
                            $headerNameFormatted = str_replace('_', ' ', $headerName);

                            $headerNameUpper = strtoupper(trim($headerNameFormatted));
                            $classNamesFormatted = $classNames->map(function ($item) {
                                return strtoupper(trim($item));
                            });
                            if ($classNamesFormatted->contains($headerNameUpper)) {
                                $classData[$headerNameUpper] = (string)$sheet->getCellByColumnAndRow($col, $row)->getValue();
                            }
                        }
                    }
                    // dd($classData);

                    $school = [
                        'school_name' => $rowData['school_name'],
                        'school_email' => $rowData['email'],
                        'school_category' => $school_category,
                        'school_type_id' => $school_type_id,
                        'school_admission_category_id' => $school_adm_cat_id,
                        'state_lga_id' => $state_lga,
                        'is_model' => $rowData['model'] ?? null,
                        'address' => $rowData['address'] ?? null,
                        'school_phone' => $rowData['phone_number'],
                        'school_defined_class_quota' => !empty($classData) ? json_encode($classData) : null,
                    ];

                    $school_owner = [
                        'user_type_id' => 8,
                        'email' => $rowData['school_owner_email'],
                        'phone' => $rowData['school_owner_phone'],
                        'lname' => $rowData['school_owner_last_name'],
                        'fname' => $rowData['school_owner_first_name'],
                        'mname' => $rowData['school_owner_middle_name'],
                        'sex' => $rowData['school_owner_sex'],

                    ];
                    $school_head = [
                        'user_type_id' => 3,
                        'email' => $rowData['school_head_email'],
                        'phone' => $rowData['school_head_phone'],
                        'lname' => $rowData['school_head_first_name'],
                        'fname' => $rowData['school_head_last_name'],
                        'mname' => $rowData['school_head_middle_name'],
                        'sex' => $rowData['school_head_sex'],
                    ];

                    $schoolsToInsert[] = $school;
                }
                // dd($schoolsToInsert);

                if (count($schoolsToInsert) > 0) {
                    foreach ($schoolsToInsert as  $value) {
                        $school = School::create($value);

                        $inserted_sch_owner = User::create($school_owner);
                        SchoolOwner::create([
                            'user_id' => $inserted_sch_owner->id,
                            'school_id' => $school->id,
                        ]);
                        $inserted_sch_head = User::create($school_head);


                        $session_term_id = getActiveSessionTerm()->id;
                        $appointment = Appointment::firstOrNew([
                            'position_id' => 1,
                            'school_id' => $school->id,
                            'session_term_id' => $session_term_id,
                            'user_id' => $inserted_sch_head->id,
                        ]);

                        $appointment->display_name = $request->school_type_id == 1 ? 'School Head' : 'Principal';
                        $appointment->user_id = $inserted_sch_head->id;
                        $appointment->status = 'active';
                        $appointment->save();

                        $roles = Role::where('name', 'principal')->first();
                        $inserted_sch_head->roles()->attach($roles);
                    }


                    $response[] = ['success' => count($schoolsToInsert) . ' schools have been uploaded successfully.'];
                    $status_code = 201;
                } else {
                    $response[] = ['error' => 'No valid schools to upload.'];
                    $status_code = 400;
                }

                Storage::delete($path . $filename);

                return response()->json($response, $status_code);
            });
        } catch (\Throwable $th) {
            return response(['error' => $th->getMessage()], 500);
        }
    }




    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function update_school(Request $request, $school_id)
    {

        $res = School::where('id', $school_id)
            ->update([
                'school_name' => $request->school_name,
                'school_email' => $request->admin_email,
                'school_phone' => $request->phone,
                'school_type_id' => $request->school_type_id,
                'school_category' => $request->school_category,
                'school_admission_category_id' => $request->school_admission_category_id,
                'state_lga_id' => $request->state_lga_id,
                'status' => $request->status,
                'address' => $request->sch_addr,
                'is_model' => $request->is_model,
                'is_special' => $request->is_special,
                'longitude' => $request->longitude,
                'latitude' => $request->latitude,
                'wards' => $request->wards,
                'school_location' => $request->school_location,
                'school_defined_class_quota' => json_encode($request->definedQuota)
            ]);
        if ($request->status == 'active') {
            getSchoolCode();
            $data = School::query()
                ->where('schools.id', $school_id)
                ->join('school_types AS sch_type', 'schools.school_type_id', '=', 'sch_type.id')
                ->select('schools.*', 'sch_type.type as type')
                ->first();

            $url = config('services.V2_BASE_URL') . 'ogsera/migrate-new-school';
        }
        $response = Http::post($url, ['data' => $data]);
        return response()->json(['status' => true, 'data' => $res]);
    }

    public function change_approval_status(Request $request)
    {
        $changeStatus = School::where('id', $request->id)->update([
            'approval_status' => $request->status
        ]);

        if ($changeStatus) return response()->json('Action successfully', 200);
        return response()->json('Action not  successful', 500);
    }

    public function clear_cert_record(Request $request)
    {
        $data = SchoolCertificate::where('school_id', $request->schid)->delete();
        if ($data) return response('Action successful', 200);
        return response('Action not successful', 405);
    }

    public function change_certificate_status(Request $request)
    {
        $changeStatus = School::where('id', $request->id)->update([
            'required_certificate' => $request->status
        ]);

        if ($changeStatus) return response()->json('Action successfully', 200);
        return response()->json('Action not  successful', 500);
    }


    public function update_school_info(Request $request, $school_id)
    {

        $res = School::where('id', $school_id)
            ->update([
                'longitude' => $request->longitude,
                'latitude' => $request->latitude,
                'wards' => $request->wards,
                'school_location' => $request->school_location
            ]);

        $data = School::query()
            ->where('schools.id', $res->id)
            ->join('school_types AS sch_type', 'schools.school_type_id', '=', 'sch_type.id')
            ->select('schools.*', 'sch_type.type as type')
            ->first();

        $url = config('services.V2_BASE_URL') . 'ogsera/migrate-new-school';
        $response = Http::post($url, ['data' => $data]);
        return response()->json(['status' => true, 'data' => $res]);
    }


    /**
     * Manage School newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function manage_school_class(Request $request, $school_id = null)
    {
        $schoolId = $school_id;
        if (is_null($school_id)) {
            $schoolId = $request->user()->teacher->school_id;
        }
        $school = School::join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->where('schools.id', $schoolId)
            ->select('*', 'schools.id as schid', 'schools.address as sch_addr')->first();
        return Inertia::render('Core/Structure/School/ManageSchools', [
            'school' => $school
        ]);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\School  $school
     * @return \Illuminate\Http\Response
     */
    public function delete_school(School $school)
    {
        DB::transaction(function () use ($school) {
            $reg = Registration::where('school_id', $school->id);
            $bece = Bece::where('prev_sch_id', $school->id);
            $applicant = Applicant::where('prev_sch_id', $school->id);

            Attendance::join('registrations as reg', 'reg.id', 'attendances.registration_id')
                ->where('reg.school_id', $school->id)->delete();
            AttendanceAffectivePsychomotor::join('registrations as reg', 'reg.id', 'attendance_affective_psychomotor.registration_id')
                ->where('reg.school_id', $school->id)->delete();
            AwardWinners::where('sch_id', $school->id)->delete();
            Award::where('school_id', $school->id)->delete();
            Appointment::where('school_id', $school->id)->delete();
            Alumni::where('pry_sch_id', $school->id)
                ->orWhere('pry_sch_to', $school->id)
                ->orWhere('pry_sch_from', $school->id)
                ->orWhere('sec_sch_id', $school->id)
                ->orWhere('sec_sch_to', $school->id)
                ->orWhere('sec_sch_from', $school->id)
                ->delete();
            AdmissionSchoolCutOff::where('school_id', $school->id)->delete();
            Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
                ->join('registrations as reg', 'reg.id', 'cr.registration_id')
                ->where('reg.school_id', $school->id)->delete();
            CourseRegistration::join('registrations as reg', 'reg.id', 'course_registrations.registration_id')
                ->where('reg.school_id', $school->id)->delete();
            PaymentSlot::join('applicants as ap', 'ap.id', 'payment_slots.applicant_id')
                ->where('ap.prev_sch_id', $school->id)->delete();
            ResultsPublish::where('school_id', $school->id)->delete();
            ResultComment::join('registrations as reg', 'reg.id', 'result_comments.registration_id')
                ->where('reg.school_id', $school->id)->delete();
            TransferPlacement::where('school_id', $school->id)->delete();
            Transfer::where('prev_sch_id', $school->id)
                ->orWhere('sch_choice_id', $school->id)
                ->delete();
            TeacherSchool::where('school_id', $school->id)->delete();
            Teacher::where('school_id', $school->id)->delete();
            SubjectTeacher::join('class_schools as cs', 'cs.id', 'subject_teachers.class_school_id')
                ->where('cs.school_id', $school->id)->delete();
            ClassTeacher::join('class_schools as cs', 'cs.id', 'class_teachers.class_school_id')
                ->where('cs.school_id', $school->id)->delete();
            StudentPlacement::where('primary_school_id', $school->id)
                ->orWhere('school_placed', $school->id)
                ->orWhere('school_placed', $school->id)
                ->delete();
            StudentNumberManager::where('school_id', $school->id)->delete();
            StudentBecePlacement::where('junior_school_id', $school->id)
                ->orWhere('senior_school_placed', $school->id)
                ->delete();
            Student::where('school_id', $school->id)->delete();
            StaffTransfer::where('old_school', $school->id)
                ->orWhere('new_school', $school->id)
                ->delete();
            SpaScriptDistribution::where('allocated_sch_id', $school->id)->delete();
            SchScriptDistribution::where('school_id', $school->id)
                ->orWhere('mapped_sch_id', $school->id)
                ->delete();
            SchoolTransfer::where('school_id', $school->id)->delete();
            SchoolResultPromotion::where('school_id', $school->id)->delete();
            SchoolQuoter::where('school_id', $school->id)->delete();
            SchoolProgrammeSubject::where('school_id', $school->id)->delete();
            SchoolInfastructure::where('school_id', $school->id)->delete();
            SchoolCertificate::where('school_id', $school->id)->delete();
            SchoolBuildings::where('school_id', $school->id)->delete();
            Quota::where('school_id', $school->id)->delete();
            QuickTransfer::where('from', $school->id)
                ->orWhere('to', $school->id)
                ->delete();
            PosTransactionVerification::where('school_id', $school->id)->delete();
            PlacementQuota::where('school_id', $school->id)->delete();
            Placement::where('pry_sch_id', $school->id)
                ->orWhere('sec_sch_id', $school->id)
                ->delete();
            DataUpdaterequest::where('school_id', $school->id)->delete();
            $reg->delete();
            ClassSchool::where('school_id', $school->id)->delete();
            BestSchoolAward::where('sch_id', $school->id)->delete();
            BecePlacement::where('from_sch_id', $school->id)
                ->orWhere('to_sch_id', $school->id)
                ->delete();
            BeceExamResult::join('bece', 'bece.id', 'bece_exam_results.bece_id')
                ->where('bece.prev_sch_id', $school->id)->delete();
            AdmissionBeceResult::join('bece', 'bece.id', 'admission_bece_results.bece_id')
                ->where('bece.prev_sch_id', $school->id)->delete();

            $applicant->delete();
            $bece->delete();
            $school->delete();

            $messg = auth()->user()->fname . auth()->user()->lname . " Deleted " . $school->school_name;

            activity()->log($messg);
            return response()->json(['message' => 'School Deleted Successfully']);
        });
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\School  $school
     * @return \Illuminate\Http\Response
     */
    public function deactivate_school(School $school)
    {
        DB::transaction(function () use ($school) {

            TeacherSchool::where('school_id', $school->id)->update(['status' => 'inactive']);
            Teacher::where('school_id', $school->id)->update(['status' => 'inactive']);
            Student::where('school_id', $school->id)->update(['status' => 'inactive']);
            SubjectTeacher::join('class_schools as cs', 'cs.id', 'subject_teachers.class_school_id')
                ->where('cs.school_id', $school->id)->update(['subject_teachers.status' => 'inactive']);
            ClassTeacher::join('class_schools as cs', 'cs.id', 'class_teachers.class_school_id')
                ->where('cs.school_id', $school->id)->update(['class_teachers.status' => 'inactive']);
            $school->status = 'inactive';
            $school->save();
            $messg = auth()->user()->fname . auth()->user()->lname . " Deactivated " . $school->school_name;

            activity()->log($messg);
            return response()->json(['message' => 'School Deactivated Successfully']);
        });
    }

    public function activate_school(School $school)
    {
        $school = $school;
        DB::transaction(function () use ($school) {

            TeacherSchool::where('school_id', $school->id)->update(['status' => 'active']);
            Teacher::where('school_id', $school->id)->update(['status' => 'active']);
            Student::where('school_id', $school->id)->update(['status' => 'active']);
            SubjectTeacher::join('class_schools as cs', 'cs.id', 'subject_teachers.class_school_id')
                ->where('cs.school_id', $school->id)->update(['subject_teachers.status' => 'active']);
            ClassTeacher::join('class_schools as cs', 'cs.id', 'class_teachers.class_school_id')
                ->where('cs.school_id', $school->id)->update(['class_teachers.status' => 'active']);

            $school->status = 'active';
            $school->save();


            $messg = auth()->user()->fname . auth()->user()->lname . " Activated " . $school->school_name;

            activity()->log($messg);
        });
        if ($school && strtolower($school->status) === 'active') {
            if (is_null($school->school_code)) {
                getSchoolCode();
            }

            $data = School::query()
                ->where('schools.id', $school->id)
                ->join('school_types AS sch_type', 'schools.school_type_id', '=', 'sch_type.id')
                ->select('schools.*', 'sch_type.type as type')
                ->first();

            $url = config('services.V2_BASE_URL') . 'ogsera/migrate-new-school';
            $response = Http::post($url, ['data' => $data]);
        }
        return response()->json(['message' => 'School Activated Successfully']);
    }

    // onboarding

    public function dettach_school_onboard($school)
    {
        // Find the school admin with their user
        $schoolAdmin = Teacher::with('user')
            ->where(['school_id' => $school, 'is_school_admin' => 'yes'])
            ->first();


        if (!$schoolAdmin) {
            return response()->json([
                'message' => 'No School Admin found',
                'status' => false
            ], 404);
        }

        // Find the School Onboarding role
        $role = Role::where('name', 'School Onboarding')->first();

        if (!$role) {
            return response()->json([
                'message' => 'School Onboarding role not found',
                'status' => false
            ], 404);
        }

        // Detach the role from the user
        $schoolAdmin->user->roles()->detach($role);

        return response()->json([
            'message' => 'School Onboarding role detached successfully',
            'status' => true
        ], 200);
    }

    public function attach_school_onboard($school)
    {
        // Find the school admin with their user
        $schoolAdmin = Teacher::with('user')
            ->where(['school_id' => $school, 'is_school_admin' => 'yes'])
            ->first();

        if (!$schoolAdmin) {
            return response()->json([
                'message' => 'No School Admin found',
                'status' => false
            ], 404);
        }

        // Find the School Onboarding role
        $role = Role::where('name', 'School Onboarding')->first();

        if (!$role) {
            return response()->json([
                'message' => 'School Onboarding role not found',
                'status' => false
            ], 404);
        }

        // Attach the role to the user (if not already attached)
        $schoolAdmin->user->roles()->syncWithoutDetaching($role->id);

        return response()->json([
            'message' => 'School Onboarding role attached successfully',
            'status' => true
        ], 200);
    }

    // end



    public function generate_school_keys(School $school)
    {

        $school->public_key = 'PUB_' . $school->school_code . strtoupper(Uuid::uuid4());
        $school->private_key = 'PRI_' . $school->school_code . strtoupper(Uuid::uuid4());
        $school->save();
        return response()->json(['message' => 'School Keys Generated Successfully']);
    }

    public function sendkeysToAdmin(Request $request)
    {
        dispatch(new QueJob($request->data, $request->receiver));
        return true;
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


        if (!is_null($request->user()) && $request->user()->ministry_staff) {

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

        if (!is_null($request->user()) && $request->user()->ministry_staff) {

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


    public function export_to_excel(Request $request)
    {
        try {


            $spreadsheet = new Spreadsheet();


            $schools = School::with(['schoolOwner', 'schoolHead', 'schoolAdmin']);


            if ($request->user()->ministry_staff) {
                switch ($request->user()->ministry_staff->ministry_staff_category) {
                    case 'subeb':
                        $schools->where('schools.school_type_id', 1);
                        break;
                    case 'tescom':
                        $schools->where('schools.school_type_id', '>', 1);
                        break;
                }
            }

            if ($request->has('filters')) {
                $filters = $request->input('filters');
                if (!is_null($filters['lga'] ?? null)) {
                    $schools->where('state_lga_id', $filters['lga']);
                }
                if (!is_null($filters['school_category'] ?? null)) {
                    $schools->where('school_category', $filters['school_category']);
                }
                if (!is_null($filters['school_type'] ?? null)) {
                    $schools->where('school_type_id', $filters['school_type']);
                }
                if (!is_null($filters['search'] ?? null)) {
                    $schools->where('school_name', $filters['search'])->orWhere('school_email', $filters['search'])
                        ->orWhere('school_code', $filters['search']);
                }
            }

            if ($request->input("filters.sch_choice")) {
                $schools->where('is_model', 'yes');
            }



            $schools_data = $schools->get()->toArray();


            $sheet = $spreadsheet->getActiveSheet();
            $sheet->getProtection()->setSheet(true);
            $spreadsheet->getSecurity()->setLockWindows(true)->setLockStructure(true)
                ->setWorkbookPassword("!OpenToMe2#");

            $columns = [
                'A' => 6,
                'B' => 10,
                'C' => 35,
                'D' => 25,
                'E' => 10,
                'F' => 15,
                'G' => 20,
                'H' => 10,
                'I' => 20,
                'J' => 30,
                'K' => 30,
                'L' => 30,
                'M' => 30,
                'N' => 30
            ];
            foreach ($columns as $column => $width) {
                $sheet->getColumnDimension($column)->setWidth($width);
            }

            $sheet->getStyle('A1:N1')->applyFromArray(['font' => ['bold' => true]]);

            $headers = [
                'A1' => '#',
                'B1' => 'School Code',
                'C1' => 'School Name',
                'D1' => 'Type',
                'E1' => 'Category',
                'F1' => 'Adm. Category',
                'G1' => 'Email',
                'H1' => 'Phone',
                'I1' => 'Address',
                'J1' => 'LGA',
                'K1' => 'Link',
                'L1' => 'School Owner Information',
                'M1' => 'School Head Information',
                'N1' => 'School Admin Information',
            ];
            foreach ($headers as $cell => $header) {
                $sheet->setCellValue($cell, strtoupper($header));
            }
            // dd($schools_data[0]['school_admin']);

            foreach ($schools_data as $key => $value) {
                $row = $key + 2;
                $sheet->setCellValue("A{$row}", $key + 1);
                $sheet->setCellValue("B{$row}", $value['school_code']);
                $sheet->setCellValue("C{$row}", $value['school_name']);
                $sheet->setCellValue("D{$row}", $value['school_type']['type'] ?? '');
                $sheet->setCellValue("E{$row}", $value['school_category']);
                $sheet->setCellValue("F{$row}", $value['school_admission_category']['school_category'] ?? '');
                $sheet->setCellValue("G{$row}", $value['school_email']);
                $sheet->setCellValue("H{$row}", $value['school_phone']);
                $sheet->setCellValue("I{$row}", $value['address']);
                $sheet->setCellValue("J{$row}", $value['lga']['lganame'] ?? '');
                $sheet->setCellValue("K{$row}", $value['school_category'] === 'private' ? $value['school_abbreviation'] . '.edutams.net' : '');

                $schoolHeadInfo = isset($value['school_head'][0]) ?
                    "Name: " . ($value['school_head'][0]['user']['fname'] ?? '') . " " . ($value['school_head'][0]['user']['lname'] ?? '') . "\n" .
                    "Email: " . ($value['school_head'][0]['user']['email'] ?? '') . "\n" .
                    "Position: " . ($value['school_head'][0]['display_name'] ?? '') : '';

                $schoolOwnerInfo = isset($value['school_owner']['user']) ?
                    "Name: " . ($value['school_owner']['user']['fname'] ?? '') . " " . ($value['school_owner']['user']['lname'] ?? '') . "\n" .
                    "Email: " . ($value['school_owner']['user']['email'] ?? '') . "\n" .
                    "Phone: " . ($value['school_owner']['user']['phone'] ?? '') : '';

                $schoolAdminInfo = isset($value['school_admin']['user']) ?
                    "Name: " . ($value['school_admin']['user']['fname'] ?? '') . " " . ($value['school_admin']['user']['lname'] ?? '') . "\n" .
                    "Email: " . ($value['school_admin']['user']['email'] ?? '') . "\n" .
                    "Phone: " . ($value['school_admin']['user']['phone'] ?? '') : '';


                $sheet->setCellValue("L{$row}", $schoolOwnerInfo);
                $sheet->setCellValue("M{$row}", $schoolHeadInfo);
                $sheet->setCellValue("N{$row}", $schoolAdminInfo);
                $sheet->getStyle("L{$row}")->getAlignment()->setWrapText(true);
                $sheet->getStyle("M{$row}")->getAlignment()->setWrapText(true);
                $sheet->getStyle("N{$row}")->getAlignment()->setWrapText(true);
                $sheet->getStyle("A{$row}:K{$row}")
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);
            }

            // Output the Excel file
            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-disposition: attachment; filename=School_Report.xlsx');
            header('Cache-Control: max-age=0');
            if (ob_get_contents()) ob_end_clean();

            return $writer->save('php://output');
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }



    public function create_certificate($code = null)
    {
        try {
            if (empty($code)) {
                $code = request()->user()->teacher->school->school_code;
            }

            $activeTerm = getActiveSessionTerm();

            $school = School::with('schoolCertificate')
                ->where('school_code', $code)
                ->first();

            if (blank($school)) {
                return abort(404, 'School not found');
            }

            $classes = Classes::where('status', 'active');
            $class_ids = [];

            switch ($school->school_type_id) {
                case 1:
                    $class_ids = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
                    break;
                case 2:
                    $class_ids = [11, 12, 13];
                    break;
                case 3:
                    $class_ids = [14, 15, 16];
                    break;
                default:
                    $class_ids = [11, 12, 13, 14, 15, 16];
            }

            $classes->whereIn('id', $class_ids);
            $classes = $classes->get();

            $total_per_class = DB::select("
            SELECT c.id as class_id, c.name,
            count(r.user_id) as total_students
            FROM `class_schools` cs 
            LEFT JOIN registrations r ON cs.id = r.class_school_id
            LEFT JOIN class_descriptions cd ON cd.id = cs.class_description_id
            LEFT JOIN class_programmes cp ON cp.id = cd.class_programme_id
            LEFT JOIN classes c ON c.id = cp.classes_id
            WHERE c.status = 'active' 
            AND cs.school_id = ? 
            AND r.session_term_id = ?
            GROUP BY c.id
        ", [$school->id, $activeTerm->id]);

            $newArr = [];
            foreach ($classes as $value) {
                $count_key = array_search($value->id, array_column($total_per_class, 'class_id'));
                $newArr[] = [
                    "name" => $value->name,
                    "count" => is_int($count_key) ? $total_per_class[$count_key]->total_students : 0,
                ];
            }

            // Refresh certificate if invalid
            if (
                $school->schoolCertificate &&
                (is_null($school->schoolCertificate->student_count_per_class) ||
                    is_null($school->schoolCertificate->no_of_teachers))
            ) {
                SchoolCertificate::where('school_id', $school->id)->delete();
            }

            // Create new certificate if none exists
            // if ($school->schoolCertificate == null) {
            //     $no_of_students = Student::where('school_id', $school->id)->distinct()->count();
            //     $no_of_teachers = Teacher::where(['school_id' => $school->id, 'type' => 'teaching'])->distinct()->count();

            //     SchoolCertificate::create([
            //         'school_id' => $school->id,
            //         'no_of_students' => $no_of_students,
            //         'no_of_teachers' => $no_of_teachers,
            //         'student_count_per_class' => json_encode($newArr),
            //     ]);
            // }

            // $studentCount = $school->schoolCertificate->student_count_per_class
            //     ? json_decode($school->schoolCertificate->student_count_per_class)
            //     : null;

            if ($school->schoolCertificate == null) {
                $no_of_students = Student::where('school_id', $school->id)->distinct()->count();
                $no_of_teachers = Teacher::where(['school_id' => $school->id, 'type' => 'teaching'])->distinct()->count();

                SchoolCertificate::create([
                    'school_id' => $school->id,
                    'no_of_students' => $no_of_students,
                    'no_of_teachers' => $no_of_teachers,
                    'student_count_per_class' => json_encode($newArr),
                ]);

                $school->load('schoolCertificate'); 
            }

            $studentCount = optional($school->schoolCertificate)->student_count_per_class
                ? json_decode($school->schoolCertificate->student_count_per_class)
                : null;


            $createdAt = Carbon::parse($school->created_at);


            $schoolcategory = $school->school_type_id == 1 ? "primary" : "secondary";

            $total_std = Registration::where([
                'session_term_id' => $activeTerm->id,
                'school_id' => $school->id,
            ])->count('user_id');

            // $data = collect([
            //     "school_name" => $school->school_name,
            //     "school_address" => $school->address,
            //     "school_lga" => $school->lga->lganame ?? '',
            //     "school_code" => $code,
            //     "date" => $createdAt->format('M d, Y'),
            //     "schoolcategory" => $schoolcategory,
            //     "studentcount" => $studentCount,
            //     "total_students" => $total_std,
            //     "teacher_count" => $school->schoolCertificate->no_of_teachers,
            // ])->toArray();

            $schooldata = (object) [
                "school_name" => $school->school_name,
                "school_address" => $school->address,
                "school_lga" => $school->lga->lganame ?? '',
                "school_code" => $code,
                "date" => $createdAt->format('M d, Y'),
                "schoolcategory" => $schoolcategory,
                "studentcount" => $studentCount,
                "total_students" => $total_std,
                "teacher_count" => optional($school->schoolCertificate)->no_of_teachers ?? 0,
            ];


            return PDF::loadView('onboarding', [
                'data' => json_decode(json_encode($schooldata))
            ])->stream('document.pdf');



            // dd($data);

            // return PDF::chunkLoadView('<html-separator/>', 'onboarding', $data)
            //     ->stream('document.pdf');
            // return PDF::loadView('onboarding', $data)->stream('document.pdf');
            // return PDF::loadView('onboarding', ['data' => $data])->stream('document.pdf');

        } catch (\Exception $e) {
            Log::error("Certificate generation failed: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while generating the certificate.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // public function create_certificate($code = null)
    // {
    //     try {
    //         ini_set('memory_limit', '256M');
    //         set_time_limit(60);

    //         if (empty($code)) {
    //             $code = request()->user()->teacher->school->school_code;
    //         }

    //         $activeTerm = getActiveSessionTerm();

    //         $school = School::with('schoolCertificate')
    //             ->where('school_code', $code)
    //             ->first();

    //         if (blank($school)) {
    //             Log::warning("School not found for code: {$code}");
    //             return abort(404, 'School not found');
    //         }

    //         $classes = Classes::where('status', 'active');
    //         $class_ids = [];

    //         switch ($school->school_type_id) {
    //             case 1:
    //                 $class_ids = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    //                 break;
    //             case 2:
    //                 $class_ids = [11, 12, 13];
    //                 break;
    //             case 3:
    //                 $class_ids = [14, 15, 16];
    //                 break;
    //             default:
    //                 $class_ids = [11, 12, 13, 14, 15, 16];
    //         }

    //         $classes->whereIn('id', $class_ids);
    //         $classes = $classes->get();

    //         $total_per_class = DB::select("
    //         SELECT c.id as class_id, c.name,
    //         count(r.user_id) as total_students
    //         FROM `class_schools` cs 
    //         LEFT JOIN registrations r ON cs.id = r.class_school_id
    //         LEFT JOIN class_descriptions cd ON cd.id = cs.class_description_id
    //         LEFT JOIN class_programmes cp ON cp.id = cd.class_programme_id
    //         LEFT JOIN classes c ON c.id = cp.classes_id
    //         WHERE c.status = 'active' 
    //         AND cs.school_id = ? 
    //         AND r.session_term_id = ?
    //         GROUP BY c.id
    //     ", [$school->id, $activeTerm->id]);

    //         $newArr = empty($total_per_class)
    //             ? collect($classes)->map(function ($value) {
    //                 return [
    //                     "name" => $value->name,
    //                     "count" => 0,
    //                 ];
    //             })->toArray()
    //             : collect($classes)->map(function ($value) use ($total_per_class) {
    //                 $count_key = array_search($value->id, array_column($total_per_class, 'class_id'));
    //                 return [
    //                     "name" => $value->name,
    //                     "count" => is_int($count_key) ? $total_per_class[$count_key]->total_students : 0,
    //                 ];
    //             })->toArray();

    //         // Refresh certificate if invalid
    //         if (
    //             $school->schoolCertificate &&
    //             (is_null($school->schoolCertificate->student_count_per_class) ||
    //                 is_null($school->schoolCertificate->no_of_teachers))
    //         ) {
    //             SchoolCertificate::where('school_id', $school->id)->delete();
    //             $school->refresh(); // Refresh to clear cached relationship
    //         }

    //         // Create new certificate if none exists
    //         if ($school->schoolCertificate == null) {
    //             $no_of_students = Student::where('school_id', $school->id)->distinct()->count();
    //             $no_of_teachers = Teacher::where(['school_id' => $school->id, 'type' => 'teaching'])->distinct()->count();

    //             $certificate = SchoolCertificate::create([
    //                 'school_id' => $school->id,
    //                 'no_of_students' => $no_of_students,
    //                 'no_of_teachers' => $no_of_teachers,
    //                 'student_count_per_class' => json_encode($newArr),
    //             ]);

    //             // Refresh school to load the new certificate
    //             $school->refresh();

    //             Log::info("Created new SchoolCertificate for school ID: {$school->id}", [
    //                 'certificate_id' => $certificate->id,
    //                 'no_of_students' => $no_of_students,
    //                 'no_of_teachers' => $no_of_teachers,
    //             ]);
    //         }

    //         // Log certificate state for debugging
    //         Log::info("SchoolCertificate state", [
    //             'school_id' => $school->id,
    //             'school_certificate_exists' => $school->schoolCertificate ? true : false,
    //             'student_count_per_class' => $school->schoolCertificate ? $school->schoolCertificate->student_count_per_class : null,
    //         ]);

    //         // Safely handle student_count_per_class
    //         $studentCount = $school->schoolCertificate && $school->schoolCertificate->student_count_per_class
    //             ? json_decode($school->schoolCertificate->student_count_per_class)
    //             : [];

    //         $schoolcategory = $school->school_type_id == 1 ? "primary" : "secondary";

    //         $total_std = Registration::where([
    //             'session_term_id' => $activeTerm->id,
    //             'school_id' => $school->id,
    //         ])->count('user_id');

    //         $data = collect([
    //             "school_name" => $school->school_name,
    //             "school_address" => $school->address,
    //             "school_lga" => $school->lga->lganame ?? '',
    //             "school_code" => $code,
    //             "date" => Carbon::parse($school->created_at)->format('M d, Y'),
    //             "schoolcategory" => $schoolcategory,
    //             "studentcount" => $studentCount,
    //             "total_students" => $total_std,
    //             "teacher_count" => $school->schoolCertificate ? $school->schoolCertificate->no_of_teachers : 0,
    //         ])->toArray();

    //         Log::info("Certificate data prepared", ['data' => $data]);

    //         return PDF::setOptions(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true])
    //             ->chunkLoadView('<html-separator/>', 'onboarding', $data)
    //             ->stream('document.pdf');
    //     } catch (\Exception $e) {
    //         Log::error("Certificate generation failed", [
    //             'message' => $e->getMessage(),
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //             'trace' => $e->getTraceAsString(),
    //             'school_code' => $code,
    //         ]);

    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'An error occurred while generating the certificate.',
    //             'error' => $e->getMessage(),
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //         ], 500);
    //     }
    // }


    // Function to remove the spacial
    public function RemoveSpecialChar($str)
    {
        $res = str_replace(['\'', '"', ',', '&', '.', ';', '<', '>', '/', '#', '+', '(', ')', '$', '~', '`', '@', ':', '*', '?', '<', '>', '{', '}', '-', '_', '^', '%', '!', ' '], '', $str);

        // Returning the result
        return $res;
    }


    //  function to create class info for moest schools
    public function class_info_create($school_id)
    {
        $school = School::where('id', $school_id)->first();
        $code = [];
        if ($school->school_type_id == 1)
            $code = ['PRY'];
        if ($school->school_type_id == 2)
            $code = ['J_SEC'];
        if ($school->school_type_id == 3)
            $code = ['S_SEC'];
        if ($school->school_type_id == 4)
            $code = ['J_SEC', 'S_SEC'];

        $data =  ClassProgramme::join('classes as cl', 'cl.id', 'class_programmes.classes_id')
            ->join('programmes as p', 'p.id', 'class_programmes.programme_id')
            ->select('class_programmes.*')
            ->whereIn('school_type_code', $code)->orderBy('cl.id', 'asc')->get();

        foreach ($data as $key => $value) {
            $class_desc_id = ClassDescription::where(['class_programme_id' => $value['id'], 'name' => 'A'])->first();

            if ($class_desc_id) {
                $class_school = ClassSchool::firstOrNew([
                    'school_id' => $school_id,
                    'class_description_id' => $class_desc_id->id
                ]);
                $class_school->status = "active";
                $class_school->save();
            }
        }
        return true;
    }

    public function search_school(Request $request)
    {

        // dd($request->filters['school']);
        $school =  School::where('school_name', '!=', '');

        // check if filters are being selected
        if ($request->has('filters')) {

            if ($request->user()->ministry_staff) {
                switch ($request->user()->ministry_staff->ministry_staff_category) {
                    case 'subeb':
                        $school->where('schools.school_type_id',  1);
                        break;
                    case 'tescom':
                        $school->where('schools.school_type_id', '>', 1);
                        break;

                    default:
                        # code...
                        break;
                }
            }

            // restric teacher record for zonal officer
            if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
                $school->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
            }


            if (!is_null($request->filters['school'])) {
                $school->where(function ($query) use ($request) {
                    $query->Where('school_name', 'like', '%' . $request->filters['school'] . '%')
                        ->orWhere('school_code', 'like', '%' . $request->filters['school'] . '%');
                });
            }
        }
        $school->select('schools.*');
        return response()->json(['status' => true, 'data' => $school->get()]);
    }

    public function change_school(Request $request)
    {

        $activeSessionTerm = getActiveSessionTerm();
        $getPrevSchoolname = Registration::join('schools', 'schools.id', 'registrations.school_id')
            ->where(['user_id' => $request->user_id, 'session_term_id' => $activeSessionTerm->id])
            ->select("school_name", "school_code")->first();
        $school_id = $request->filters['school_id']['id'];

        $ChangedPrevSchoolname = School::where("id", $school_id)->select("school_name", "school_code")->first();

        $userInfo = User::where('id', $request->user_id)->select("fname", "lname", "mname")->first();
        try {
            $reg = Registration::where(['user_id' => $request->user_id, 'session_term_id' => $activeSessionTerm->id])->first();
            if ($reg) {
                AttendanceAffectivePsychomotor::where('registration_id', $reg->id)->delete();
                Attendance::where('registration_id', $reg->id)->delete();
                Result::where([
                    'session_term_id' => $activeSessionTerm->id,
                    'user_id' => $request->user_id
                ])->delete();
                CourseRegistration::where('registration_id', $reg->id)->delete();

                $reg->delete();
            }
            $student = Student::where('user_id', $request->user_id)->first();

            if ($student) {
                $student->school_id = $school_id;
                $student->save(); // This will trigger the updated event
            }



            $action = auth()->user()->fname . ' ' . auth()->user()->lname . ' ' . auth()->user()->mname . " changed " .
                $userInfo->fname . ' ' . $userInfo->lname . ' ' . $userInfo->mname . ' school from ' . $getPrevSchoolname->school_name .
                "(" . $getPrevSchoolname->school_code . ")" . " to "  . $ChangedPrevSchoolname->school_name . "(" . $ChangedPrevSchoolname->school_code . ")";
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }


        return response()->json(['status' => true, 'message' => "School Changed Successfully"]);
    }
}
