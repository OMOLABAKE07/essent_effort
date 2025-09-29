<?php

namespace App\Http\Controllers\LearnersEnrollment;

use Inertia\Inertia;
use App\Models\School;
use App\Models\Student;
use App\Models\Admission;
use App\Models\SessionTerm;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\PlacementQuota;
use App\Models\AdmissionPayment;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AdmissionSchoolCutOff;
use App\Models\AdmissionSchoolQuota;
use App\Models\BeceCatchementArea;
use App\Models\ClassSchool;
use App\Models\CourseRegistration;
use App\Models\FslcSubjectRegistration;
use App\Models\GenerateFlscCertificateDate;
use App\Models\NewTransaction;
use App\Models\PaymentGateway;
use App\Models\PaymentSchedule;
use App\Models\Placement;
use App\Models\SchoolCatchementArea;
use App\Models\SchoolProgrammeSubject;
use App\Models\ScreeningTestApplicant;
use App\Models\ScreeningTestApplicantPlacement;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Response;

class PlacementController extends Controller
{
    public function __construct() {}

    /**
     * Render the setup page
     *
     * @param Request $request
     * @return void
     */
    public function setup(Request $request)
    {
        return Inertia::render("LearnersEnrollment/LearnersPlacement/Admin/Setup/Index");
    }


    public function printCertificate($admission_id, $school_id, $user_id = null)
    {
        if ($user_id) {
            FslcSubjectRegistration::where('user_id', $user_id)->update([
                'is_printed'  => 'yes'
            ]);
        }
        return Inertia::render("LearnersEnrollment/LearnersPlacement/Admin/PlacementList/OutgoingPlacement/Partials/PrintFlscCertificate", [
            'admissionId' => $admission_id,
            'schoolId' => $school_id,
            'userId' => $user_id
        ]);
    }

    public function verifyCertificate($admission_id, $school_id, $user_id)
    {
        if ($user_id) {
            FslcSubjectRegistration::where('user_id', $user_id)->update([
                'is_printed'  => 'yes'
            ]);
        }
        return Inertia::render("LearnersEnrollment/LearnersPlacement/Admin/PlacementList/OutgoingPlacement/Partials/VerifyFlscCertificate", [
            'admissionId' => $admission_id,
            'schoolId' => $school_id,
            'userId' => $user_id
        ]);
    }


    /**
     * get All paginated admission
     *
     * @param Request $request
     * @return void
     */
    public function getAllPaginatedAdmissions(Request $request, $fetch_type = 'paginated')
    {
        $admission = Admission::withCount('placedStudents')->without(['admissionSchoolCutoff'])->withCount('admissionSchoolCutoff')
            ->with('admission_payments')->where('apptype_id', 5);

        if ($request->has('filters.session_id') && $request->filters['session_id'] > 0) {
            $admission->where('session_id', $request->filters['session_id']);
        }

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
        $admission = Admission::without(['admissionSchoolCutoff'])->where('apptype_id', 5);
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

        $this->validate($request, [
            'admission_name' => 'required',
            'session_id' => 'required ',
            'reg_session_term' => 'required',
            'status' => 'required',
            'apply_status' => 'required',
            'resumption_date_and_time' => 'sometimes'
        ]);

        if ($request->input('apply_status') == 'active') {
            Admission::where('apptype_id', 5)->update([
                'apply_status' => 'inactive'
            ]);
        }


        $admission = Admission::create([
            'admission_name' => $request->input('admission_name'),
            'session_id' => $request->input('session_id'),
            'reg_session_term' => $request->input('reg_session_term'),
            'apptype_id' => 5,
            'status' => $request->input('status'),
            'apply_status' => $request->input('apply_status'),
            'resumption_date_and_time' => $request->input('resumption_date_and_time'),
        ]);
        $messg = auth()->user()->fname . auth()->user()->lname . " Performed a create  placement admission action";

        activity()->log($messg);
        return response()->json(['message' => 'Admission Created successfully']);
    }



    /**
     * Edit Admission
     *
     * @param Request $request
     * @return void
     */
    public function editAdmission(Request $request, $admission_id)
    {
        $request->validate([
            'admission_name' => 'required',
            'session_id' => 'required',
            'reg_session_term' => 'required',
            'status' => 'required',
            'apply_status' => 'required',
            'resumption_date_and_time' => 'sometimes'
        ]);
        if ($request->input('apply_status') == 'active') {
            Admission::where('apptype_id', 5)->update([
                'apply_status' => 'inactive'
            ]);
        }

        $admission  = Admission::where('id', $admission_id);
        $admission->update([
            'admission_name' => $request->admission_name,
            'session_id' => $request->session_id,
            'reg_session_term' => $request->input('reg_session_term'),
            'status' => $request->status,
            'apply_status' => $request->apply_status,
            'resumption_date_and_time' => $request->input('resumption_date_and_time'),
        ]);
        $messg = auth()->user()->fname . auth()->user()->lname . " Performed an update  placement admission action";

        activity()->log($messg);
        return response()->json(['message' => "Admission Successfully Updated!!!"], 200);
    }

    public function  getAllApplicableSchools(Request $request, $admission_id)
    {

        $schools = School::leftjoin('admission_school_cut_offs', function ($join) use ($admission_id) {
            $join->on('schools.id', '=', 'admission_school_cut_offs.school_id')
                ->where('admission_id', '=', $admission_id);
        })
            ->whereIn('school_type_id', [1])
            ->select('schools.*', 'admission_school_cut_offs.id as asco_id', 'admission_school_cut_offs.cutoff')
            ->orderBy('schools.school_name', 'asc');
        if (request()->has('filter')) {
            if (!is_null(request()->input('filter.school_type'))) {
                $schools->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.lga'))) {
                $schools->where('schools.state_lga_id', request()->input('filter.lga'));
            }
            if (!is_null(request()->input('filter.schools'))) {
                $schools->where('schools.id', request()->input('filter.schools'));
            }
            if (!is_null(request()->input('filter.school_type'))) {
                $schools->where('schools.school_type_id', request()->input('filter.school_type'));
            }
            if (!is_null(request()->input('filter.school_category'))) {
                $schools->where('schools.school_category', strtolower(request()->input('filter.school_category')));
            }
            if (!is_null($request->input('filter.search'))) {
                $search = $request->input('filter.search');
                $schools->where(function ($where) use ($search) {
                    $where->where('school_name', 'LIKE', "%$search%")
                        ->orWhere('school_email', 'LIKE', "%$search%")
                        ->orWhere('school_code', 'LIKE', "%$search%")
                        ->orWhere('school_phone', 'LIKE', "%$search%");
                });
            }
        }

        return response()->json(['status' => true, 'data' => $schools->paginate(200)]);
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
     * @return void
     */
    public function manageCatchmentArea(Request $request)
    {
        return Inertia::render("LearnersEnrollment/LearnersPlacement/Admin/CatchmentArea/Index");
    }

    public function manageBeceCatchmentArea(Request $request)
    {
        return Inertia::render("LearnersEnrollment/Bece/Admin/Setup/CatchmentArea/Index");
    }


    public function get_school_catchment_area($school_id)
    {
        return BeceCatchementArea::join('schools', 'schools.id', 'bece_catchement_areas.to_sch_id')->where('from_sch_id', $school_id)->select('schools.*')->get();
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function GetPrimarySchoolsWithCatchmentArea(Request $request)
    {
        $adm = Admission::without(['admissionSchoolCutoff'])->where('apptype_id', 5);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id')) {
            $adm->where('id', $request->input('filters.admission_id'));
        } else {
            $adm->where('status', 'active');
        }
        $admission = $adm->first();

        $school = School::leftJoin('placement_quotas as pq', function ($join) use ($admission) {
            $join->on('schools.id', '=', 'pq.school_id')->where('pq.session_id', $admission->session_id ?? -1);
        })->with(['catchmentSeconadrySchools'])
            ->where('school_type_id', 1)->select('schools.*', 'pq.quota');

        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $school->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $school->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $school->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        return response()->json(['status' => true, 'data' => $school->paginate(20), 'admission' => $admission]);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function GetBecebSchoolsWithCatchmentArea(Request $request)
    {
        $adm = Admission::without(['admissionSchoolCutoff']);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id')) {
            $adm->where('id', $request->input('filters.admission_id'));
        }
        $admission = $adm->first();

        $school = School::with(['catchmentBeceSeconadrySchools'])
            ->whereIn('school_type_id', [2, 4, 5])
            ->select('schools.*');

        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $school->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $school->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $school->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        return response()->json(['status' => true, 'data' => $school->paginate(20), 'admission' => $admission]);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function GetSecondarySchoolsWithCatchmentArea(Request $request)
    {
        $adm = Admission::without(['admissionSchoolCutoff'])->where('apptype_id', 5);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id')) {
            $adm->where('id', $request->input('filters.admission_id'));
        } else {
            $adm->where('status', 'active');
        }
        $admission = $adm->first();

        $school = School::leftJoin('placement_quotas as pq', function ($join) use ($admission) {
            $join->on('schools.id', '=', 'pq.school_id')->where('pq.session_id', $admission->session_id ?? -1);
        })->with(['catchmentSeconadrySchools'])
            ->where('school_type_id', '>', 1)->select('schools.*', 'pq.quota');

        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $school->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $school->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $school->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        return response()->json(['status' => true, 'data' => $school->paginate(20), 'admission' => $admission]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function GetPrimarySchoolsCatchmentAreaAnalytics(Request $request)
    {
        $data = [];

        $adm = Admission::without(['admissionSchoolCutoff']);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id')) {
            $adm->where('id', $request->input('filters.admission_id'));
        }
        $admission = $adm->first();

        // schools with catchment;
        $catchmentSchool = School::join('school_catchement_areas', 'school_catchement_areas.pry_sch_id', 'schools.id')
            ->where('school_type_id', 1)
            ->groupBy('school_catchement_areas.pry_sch_id')
            ->select(DB::raw('COUNT(*) as count'))
            ->having('count', '>', '0');

        // schools with quota
        $schoolQuota = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->where('school_type_id', 1)
            ->where('session_id', $admission->session_id ?? -1);

        // total available schools
        $availSchool = School::where('school_type_id', 1);


        $totPrimarySixStudent = Registration::join('schools', 'schools.id', 'registrations.school_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_descriptions.id', 'class_schools.class_description_id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->where(['class_programmes.classes_id' => 10, 'registrations.session_term_id' => getActiveSessionTerm()->id]);


        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $catchmentSchool->where('state_lga_id', $request->input('filters.lga'));
                $availSchool->where('state_lga_id', $request->input('filters.lga'));
                $schoolQuota->where('state_lga_id', $request->input('filters.lga'));
                $totPrimarySixStudent->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $catchmentSchool->where('school_category', $request->input('filters.school_category'));
                $availSchool->where('school_category', $request->input('filters.school_category'));
                $schoolQuota->where('school_category', $request->input('filters.school_category'));
                $totPrimarySixStudent->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $catchmentSchool->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $availSchool->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $schoolQuota->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $totPrimarySixStudent->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = [
            "total_catchment" => $catchmentSchool->count(),
            "total_avail_school" => $availSchool->count(),
            "catchment_percentage" => ($availSchool->count() == 0) ? 0 : round(($catchmentSchool->count() / $availSchool->count()) * 100),
            "total_school_quota" => $schoolQuota->count(),
            "quota_percentage" => ($availSchool->count() == 0) ? 0 : round(($schoolQuota->count() / $availSchool->count()) * 100),
            "total_quota" => $schoolQuota->sum('quota'),
            "learners" => $totPrimarySixStudent->count(),
            "percentage" => ($totPrimarySixStudent->count() == 0) ? 0 : round(($schoolQuota->sum('quota') / $totPrimarySixStudent->count()) * 100),
        ];

        return response()->json(['status' => true, 'data' => $data, 'admission' => $admission]);
    }

    public function GetSecondarySchoolsCatchmentAreaAnalytics(Request $request)
    {
        $data = [];

        $adm = Admission::without(['admissionSchoolCutoff']);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id')) {
            $adm->where('id', $request->input('filters.admission_id'));
        }
        $admission = $adm->first();

        // schools with catchment;
        $catchmentSchool = School::join('school_catchement_areas', 'school_catchement_areas.pry_sch_id', 'schools.id')
            ->where('school_type_id', 1)
            ->groupBy('school_catchement_areas.pry_sch_id')
            ->select(DB::raw('COUNT(*) as count'))
            ->having('count', '>', '0');

        // schools with quota
        $schoolQuota = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->where('school_type_id', '>', 2)
            ->where('session_id', $admission->session_id ?? -1);

        // total available schools
        $availSchool = School::where('school_type_id', '>',  1);


        $totPrimarySixStudent = Registration::join('schools', 'schools.id', 'registrations.school_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_descriptions.id', 'class_schools.class_description_id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->where(['class_programmes.classes_id' => 10, 'registrations.session_term_id' => getActiveSessionTerm()->id]);


        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $catchmentSchool->where('state_lga_id', $request->input('filters.lga'));
                $availSchool->where('state_lga_id', $request->input('filters.lga'));
                $schoolQuota->where('state_lga_id', $request->input('filters.lga'));
                $totPrimarySixStudent->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $catchmentSchool->where('school_category', $request->input('filters.school_category'));
                $availSchool->where('school_category', $request->input('filters.school_category'));
                $schoolQuota->where('school_category', $request->input('filters.school_category'));
                $totPrimarySixStudent->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $catchmentSchool->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $availSchool->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $schoolQuota->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $totPrimarySixStudent->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = [
            "carrying_capacity" => $schoolQuota->sum('quota'),
            "total_avail_school" => $availSchool->count(),
            "total_school_quota" => $schoolQuota->count(),
            "quota_percentage" => round(($schoolQuota->count() / $availSchool->count()) * 100),
            "learners" => $totPrimarySixStudent->count(),
        ];

        return response()->json(['status' => true, 'data' => $data, 'admission' => $admission]);
    }

    public function all_secondary(Request $request)
    {
        return response(
            School::whereIn('school_type_id', [3, 4])
                ->where(['school_category' => 'public', 'state_lga_id' => $request->lgaid])
                // ->where('is_model', '!=', 'yes')
                ->get(),
            200
        );
    }

    public function GetBeceSecondarySchoolsWithCatchmentArea(Request $request)
    {
        $adm = Admission::without(['admissionSchoolCutoff']);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id')) {
            $adm->where('id', $request->input('filters.admission_id'));
        }
        $admission = $adm->first();

        $school = School::leftJoin('placement_quotas as pq', function ($join) use ($admission) {
            $join->on('schools.id', '=', 'pq.school_id')->where('pq.session_id', $admission->session_id ?? -1);
        })->with(['catchmentSeconadrySchools'])
            ->where('school_type_id', '>', 1)->select('schools.*', 'pq.quota');

        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $school->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $school->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $school->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        return response()->json(['status' => true, 'data' => $school->paginate(20), 'admission' => $admission]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function setCatchmentAreaForSchool(Request $request)
    {

        $school = School::where(['id' => $request->pry_id])->first();
        $ids = array_column($request->sec_schools_ids, "id");
        $schoolNames = $this->catchmentAreasSchools($ids);

        $messg = auth()->user()->fname . auth()->user()->lname . " Added cachment areas for  " . $school->school_name . ". Cachment Schools :" . $schoolNames;

        $school->catchmentSeconadrySchools()->sync($ids);

        activity()->log($messg);
        return response('Action successful', 200);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function setCatchmentAreaForBeceSchool(Request $request)
    {

        $school = School::where(['id' => $request->pry_id])->first();
        $ids = array_column($request->sec_schools_ids, "id");
        $schoolNames = $this->catchmentAreasSchools($ids);

        $messg = auth()->user()->fname . auth()->user()->lname . " Added cachment areas for  " . $school->school_name . ". Cachment Schools :" . $schoolNames;

        $school->catchmentBeceSeconadrySchools()->sync($ids);

        activity()->log($messg);
        return response('Action successful', 200);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function setPlacementQuota(Request $request)
    {

        PlacementQuota::updateOrCreate(['school_id' => $request->school_id, 'session_id' => $request->session_id], ['quota' => $request->quota]);
        $school = School::where(['id' => $request->school_id])->first();

        $messg = auth()->user()->fname . auth()->user()->lname . " Set Placment quota of  " . $school->school_name . ".for session id" . $request->session_id . " to :" . $request->quota;

        activity()->log($messg);

        return response('Action successful', 200);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function setBecePlacementQuota(Request $request)
    {

        PlacementQuota::updateOrCreate(['school_id' => $request->school_id, 'session_id' => $request->session_id], ['quota' => $request->quota]);
        $school = School::where(['id' => $request->school_id])->first();

        $messg = auth()->user()->fname . auth()->user()->lname . " Set Placment quota of  " . $school->school_name . ".for session id" . $request->session_id . " to :" . $request->quota;

        activity()->log($messg);

        return response('Action successful', 200);
    }


    /**
     * Undocumented function
     *
     * @param array $data
     * @return void
     */
    private function catchmentAreasSchools($data = [])
    {
        $school = array_column(School::whereIn('id', $data)->select("school_name")->get()->toArray(), "school_name");

        return implode(",", $school);
    }




    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function processPlacement(Request $request)
    {
        return Inertia::render("LearnersEnrollment/LearnersPlacement/Admin/Process/Index");
    }

    public function getEligibleLearnerForPlacementFLSCs(Request $request)
    {
        $school_id = $request->has('school_id') && !is_null($request->input('school_id')) ? $request->input('school_id') : $request->user()->teacher->school_id;

        $school = School::without(['lga', 'schoolType', 'schoolAdmissionCategory'])->where('id', $school_id)->first();

        if (is_null($school)) {
            return response()->json(['message' => "Invalid School Id Passed"], 500);
        }

        $adm = Admission::without(['admissionSchoolCutoff', 'eligible_learner_registered_session_term'])->with('admission_payments')
            ->with('apptype:id,apptype_name');

        if ($request->has('admission_id') && $request->input('admission_id') > 0) {
            $adm->where('admissions.id', $request->input('admission_id'));
            $adm->leftJoin('admission_school_cut_offs', function ($query) use ($request, $school_id) {
                $query->on('admission_school_cut_offs.admission_id', 'admissions.id');
                $query->where('admission_school_cut_offs.admission_id', $request->input('admission_id'));
                $query->where('admission_school_cut_offs.school_id', $school_id);
            });
            $adm->select('admission_school_cut_offs.*', 'admissions.*', 'admission_school_cut_offs.id as admission_sch_eligible');
        }
        $admission = $adm->first();

        $session = $admission->session_id - 1;




        $admission_payment = AdmissionPayment::where('admission_id',  $request->input('admission_id'))->get();

        if (count($admission_payment) === 0) {
            return response()->json(['message' => "Payment Schdule No Yet Set For This FSLC Admission"], 500);
        }

        $first_admission_payment = $admission_payment->first(function ($payment) {
            return $payment->payment_schedule->payment_name->code === 'flsc_app_fee';
        });


        $last_admission_payment = null;
        if ($school->school_category === 'aprivate' || $school->school_category === 'uprivate') {
            $last_admission_payment = $admission_payment->first(function ($payment) {
                return $payment->payment_schedule->payment_name->code === 'flsc_sub_reg_fee_private';
            });
        } elseif ($school->school_category === 'public') {
            $last_admission_payment = $admission_payment->first(function ($payment) {
                return $payment->payment_schedule->payment_name->code === 'flsc_sub_reg_fee_public';
            });
        }

        if (!$first_admission_payment || !$last_admission_payment) {
            return response()->json(['message' => "Required payment schedules not found"], 500);
        }

        $student = Registration::with(['user' => function ($query) {
            $query->without(['lga', 'teacher', 'teach_qualification', 'ogun_teaches', 'user_type']);
        }])->without(['class_school', 'subjects', 'session_term', 'next_class'])
            ->whereHas('user', function ($with) use ($request) {
                if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                    $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                        $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                    });
                } else {
                    $with->without(['lga', 'teacher']);
                }
            })
            ->join('users', 'users.id', '=', 'registrations.user_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->leftJoin('screening_test_applicant_placements as stap', function ($join) {
                $join->on('stap.user_id', '=', 'registrations.user_id')
                    ->on('stap.prev_school_id', '=', 'registrations.school_id');
            })
            ->leftJoin('schools', 'schools.id', 'stap.school_placed')
            ->leftJoin('admissions as ad', 'stap.admission_id', '=', 'ad.id')
            ->leftJoin('apptypes', 'apptypes.id', '=', 'ad.apptype_id')
            ->leftJoin('new_transactions', function ($query) use ($last_admission_payment) {
                $query->on('registrations.user_id', 'new_transactions.paid_for');
                $query->where('new_transactions.payment_schedule_id', $last_admission_payment->payment_schedule_id);
                $query->where('new_transactions.status', 'approved');
            })
            ->leftJoin('new_transactions as t1', function ($query) use ($first_admission_payment) {
                $query->on('registrations.user_id', 't1.paid_for');
                $query->where('t1.payment_schedule_id', $first_admission_payment->payment_schedule_id);
                $query->where('t1.status', 'approved');
            })
            ->leftJoin('fslc_subject_registrations  as fslc_subject_reg', 'fslc_subject_reg.user_id', 'registrations.user_id')
            ->leftJoin('subjects as subj', 'subj.id', 'fslc_subject_reg.religion_subject')
            ->join('session_terms as st', 'st.id', 'registrations.session_term_id')
            ->select(
                'registrations.id',
                'registrations.school_id',
                'registrations.user_id',
                'class_programmes.classes_id',
                DB::raw("IF(new_transactions.status = 'approved', true, false) as is_paid"),
                DB::raw("IF(t1.status = 'approved', true, false) as platform_fee_paid"),
                'fslc_subject_reg.religion_subject',
                'fslc_subject_reg.is_registered',
                'fslc_subject_reg.is_printed',
                'fslc_subject_reg.id as fslc_subject_reg_id',
                'stap.school_placed',
                'schools.school_name',
                'schools.school_code',
                'apptypes.apptype_name',
                'subj.subject_name'
            )
            ->where('st.session_id', $session)
            ->where('classes.id', 10)
            ->groupBy('registrations.user_id')
            ->orderBy('users.lname')
            ->orderBy('users.mname')
            ->orderBy('users.fname');


        if ($school_id) {
            $student->where('registrations.school_id', $school_id);
        }


        if ($request->has('placed_status') && !is_null($request->input('placed_status'))) {
            if ($request->input('placed_status') == 'no') {
                $student->whereNull('fslc_subject_reg.is_registered');
            } else {
                $student->where('fslc_subject_reg.is_registered', $request->input('placed_status'));
            }
        }

        // if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'unplaced') {
        //     $student->whereNull('stap.school_placed');
        // }

        if ($request->has('user_id') && !is_null($request->input('user_id'))) {
            $student->where('registrations.user_id', $request->input('user_id'));
        }

        // if ($request->has('printStatus') && $request->input('printStatus') == 'notPrinted') {
        //     $student->where('fslc_subject_reg.is_printed', 'no');
        // }

        $data = [];

        if ($request->has('fetch_type') && $request->input('fetch_type') == 'non-paginated')
            $data = $student->get();

        // $student->chunk(500, function ($students) use (&$data) {
        //     foreach ($students as $student) {
        //         $data[] = $student;
        //     }
        // });
        else
            $data = $student->paginate(20);
        return response()->json(['status' => true, 'data' => $data, 'admission' => $admission]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     */
    public function getEligibleLearnerForPlacementFLSC(Request $request)
    {

        $active_session = getActiveSessionTerm();
        $school_id = $request->has('school_id') && !is_null($request->input('school_id')) ? $request->input('school_id') : $request->user()->teacher->school_id;

        $school = School::without(['lga', 'schoolType', 'schoolAdmissionCategory'])->where('id', $school_id)->first();

        if (is_null($school)) {
            return response()->json(['message' => "Invalid School Id Passed"], 500);
        }

        $adm = Admission::without(['admissionSchoolCutoff', 'eligible_learner_registered_session_term'])->with('admission_payments')
            ->with('apptype:id,apptype_name');

        if ($request->has('admission_id') && $request->input('admission_id') > 0) {
            $adm->where('admissions.id', $request->input('admission_id'));
            $adm->leftJoin('admission_school_cut_offs', function ($query) use ($request, $school_id) {
                $query->on('admission_school_cut_offs.admission_id', 'admissions.id');
                $query->where('admission_school_cut_offs.admission_id', $request->input('admission_id'));
                $query->where('admission_school_cut_offs.school_id', $school_id);
            });
            $adm->select('admission_school_cut_offs.*', 'admissions.*', 'admission_school_cut_offs.id as admission_sch_eligible');
        }
        $admission = $adm->first();

        $session = $admission->session_id - 1;




        $admission_payment = AdmissionPayment::where('admission_id',  $request->input('admission_id'))->get();

        if (count($admission_payment) === 0) {
            return response()->json(['message' => "Payment Schdule No Yet Set For This FSLC Admission"], 500);
        }

        $first_admission_payment = $admission_payment->first(function ($payment) {
            return $payment->payment_schedule->payment_name->code === 'flsc_app_fee';
        });


        $last_admission_payment = null;
        if ($school->school_category === 'aprivate' || $school->school_category === 'uprivate') {
            $last_admission_payment = $admission_payment->first(function ($payment) {
                return $payment->payment_schedule->payment_name->code === 'flsc_sub_reg_fee_private';
            });
        } elseif ($school->school_category === 'public') {
            $last_admission_payment = $admission_payment->first(function ($payment) {
                return $payment->payment_schedule->payment_name->code === 'flsc_sub_reg_fee_public';
            });
        }

        if (!$first_admission_payment || !$last_admission_payment) {
            return response()->json(['message' => "Required payment schedules not found"], 500);
        }

        $student = Registration::with(['user' => function ($query) {
            $query->without(['lga', 'teacher', 'teach_qualification', 'ogun_teaches', 'user_type']);
        }])->without(['class_school', 'subjects', 'session_term', 'next_class'])
            ->whereHas('user', function ($with) use ($request) {
                if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                    $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                        $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                    });
                } else {
                    $with->without(['lga', 'teacher']);
                }
            })
            ->join('users', 'users.id', '=', 'registrations.user_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->leftJoin('screening_test_applicant_placements as stap', function ($join) {
                $join->on('stap.user_id', '=', 'registrations.user_id')
                    ->on('stap.prev_school_id', '=', 'registrations.school_id');
            })
            ->leftJoin('schools', 'schools.id', 'stap.school_placed')
            ->leftJoin('admissions as ad', 'stap.admission_id', '=', 'ad.id')
            ->leftJoin('apptypes', 'apptypes.id', '=', 'ad.apptype_id')
            ->leftJoin('new_transactions', function ($query) use ($last_admission_payment) {
                $query->on('registrations.user_id', 'new_transactions.paid_for');
                $query->where('new_transactions.payment_schedule_id', $last_admission_payment->payment_schedule_id);
                $query->where('new_transactions.status', 'approved');
            })
            ->leftJoin('new_transactions as t1', function ($query) use ($first_admission_payment) {
                $query->on('registrations.user_id', 't1.paid_for');
                $query->where('t1.payment_schedule_id', $first_admission_payment->payment_schedule_id);
                $query->where('t1.status', 'approved');
            })
            ->leftJoin('fslc_subject_registrations  as fslc_subject_reg', 'fslc_subject_reg.user_id', 'registrations.user_id')
            ->leftJoin('subjects as subj', 'subj.id', 'fslc_subject_reg.religion_subject')
            ->join('session_terms as st', 'st.id', 'registrations.session_term_id')
            ->select(
                'registrations.id',
                'registrations.school_id',
                'registrations.user_id',
                'class_programmes.classes_id',
                DB::raw("IF(new_transactions.status = 'approved', true, false) as is_paid"),
                DB::raw("IF(t1.status = 'approved', true, false) as platform_fee_paid"),
                'fslc_subject_reg.religion_subject',
                'fslc_subject_reg.is_registered',
                'fslc_subject_reg.is_printed',
                'fslc_subject_reg.id as fslc_subject_reg_id',
                'stap.school_placed',
                'schools.school_name',
                'schools.school_code',
                'apptypes.apptype_name',
                'subj.subject_name'
            )
            ->where('st.session_id', $session)
            ->where('classes.id', 10)
            ->where('registrations.session_term_id', $active_session->id)
            ->groupBy('registrations.user_id')
            ->orderBy('users.lname')
            ->orderBy('users.mname')
            ->orderBy('users.fname');


        if ($school_id) {
            $student->where('registrations.school_id', $school_id);
        }


        if ($request->has('placed_status') && !is_null($request->input('placed_status'))) {
            if ($request->input('placed_status') == 'no') {
                $student->whereNull('fslc_subject_reg.is_registered');
            } else {
                $student->where('fslc_subject_reg.is_registered', $request->input('placed_status'));
            }
        }

        // if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'unplaced') {
        //     $student->whereNull('stap.school_placed');
        // }

        if ($request->has('user_id') && !is_null($request->input('user_id'))) {
            $student->where('registrations.user_id', $request->input('user_id'));
        }

        // if ($request->has('printStatus') && $request->input('printStatus') == 'notPrinted') {
        //     $student->where('fslc_subject_reg.is_printed', 'no');
        // }

        $data = [];

        if ($request->has('fetch_type') && $request->input('fetch_type') == 'non-paginated')
            $data = $student->get();

        // $student->chunk(500, function ($students) use (&$data) {
        //     foreach ($students as $student) {
        //         $data[] = $student;
        //     }
        // });
        else
            $data = $student->paginate(20);
        return response()->json(['status' => true, 'data' => $data, 'admission' => $admission]);
    }
    public function generateEligibleLearnerForPlacementFLSCcSV(Request $request)
    {

        $active_session = getActiveSessionTerm();
        $school_id = $request->has('school_id') && !is_null($request->input('school_id')) ? $request->input('school_id') : $request->user()->teacher->school_id;

        $school = School::without(['lga', 'schoolType', 'schoolAdmissionCategory'])->where('id', $school_id)->first();

        if (is_null($school)) {
            return response()->json(['message' => "Invalid School Id Passed"], 500);
        }

        $adm = Admission::without(['admissionSchoolCutoff', 'eligible_learner_registered_session_term'])->with('admission_payments')
            ->with('apptype:id,apptype_name');

        if ($request->has('admission_id') && $request->input('admission_id') > 0) {
            $adm->where('admissions.id', $request->input('admission_id'));
            $adm->leftJoin('admission_school_cut_offs', function ($query) use ($request, $school_id) {
                $query->on('admission_school_cut_offs.admission_id', 'admissions.id');
                $query->where('admission_school_cut_offs.admission_id', $request->input('admission_id'));
                $query->where('admission_school_cut_offs.school_id', $school_id);
            });
            $adm->select('admission_school_cut_offs.*', 'admissions.*', 'admission_school_cut_offs.id as admission_sch_eligible');
        }
        $admission = $adm->first();

        $session = $admission->session_id - 1;

        $admission_payment = AdmissionPayment::where('admission_id',  $request->input('admission_id'))->get();

        if (count($admission_payment) === 0) {
            return response()->json(['message' => "Payment Schdule No Yet Set For This FSLC Admission"], 500);
        }

        $first_admission_payment = $admission_payment->first(function ($payment) {
            return $payment->payment_schedule->payment_name->code === 'flsc_app_fee';
        });


        $last_admission_payment = null;
        if ($school->school_category === 'aprivate' || $school->school_category === 'uprivate') {
            $last_admission_payment = $admission_payment->first(function ($payment) {
                return $payment->payment_schedule->payment_name->code === 'flsc_sub_reg_fee_private';
            });
        } elseif ($school->school_category === 'public') {
            $last_admission_payment = $admission_payment->first(function ($payment) {
                return $payment->payment_schedule->payment_name->code === 'flsc_sub_reg_fee_public';
            });
        }

        if (!$first_admission_payment || !$last_admission_payment) {
            return response()->json(['message' => "Required payment schedules not found"], 500);
        }

        $student = Registration::with(['user' => function ($query) {
            $query->without(['lga', 'teacher', 'teach_qualification', 'ogun_teaches', 'user_type']);
        }])->without(['class_school', 'subjects', 'session_term', 'next_class'])
            ->whereHas('user', function ($with) use ($request) {
                if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                    $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                        $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                    });
                } else {
                    $with->without(['lga', 'teacher']);
                }
            })
            ->join('users', 'users.id', '=', 'registrations.user_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->leftJoin('screening_test_applicant_placements as stap', function ($join) {
                $join->on('stap.user_id', '=', 'registrations.user_id')
                    ->on('stap.prev_school_id', '=', 'registrations.school_id');
            })
            ->leftJoin('schools', 'schools.id', 'stap.school_placed')
            ->leftJoin('admissions as ad', 'stap.admission_id', '=', 'ad.id')
            ->leftJoin('apptypes', 'apptypes.id', '=', 'ad.apptype_id')
            ->leftJoin('new_transactions', function ($query) use ($last_admission_payment) {
                $query->on('registrations.user_id', 'new_transactions.paid_for');
                $query->where('new_transactions.payment_schedule_id', $last_admission_payment->payment_schedule_id);
                $query->where('new_transactions.status', 'approved');
            })
            ->leftJoin('new_transactions as t1', function ($query) use ($first_admission_payment) {
                $query->on('registrations.user_id', 't1.paid_for');
                $query->where('t1.payment_schedule_id', $first_admission_payment->payment_schedule_id);
                $query->where('t1.status', 'approved');
            })
            ->leftJoin('fslc_subject_registrations  as fslc_subject_reg', 'fslc_subject_reg.user_id', 'registrations.user_id')
            ->leftJoin('subjects as subj', 'subj.id', 'fslc_subject_reg.religion_subject')
            ->join('session_terms as st', 'st.id', 'registrations.session_term_id')
            ->select(
                'registrations.id',
                'registrations.school_id',
                'registrations.user_id',
                'class_programmes.classes_id',
                DB::raw("IF(new_transactions.status = 'approved', true, false) as is_paid"),
                DB::raw("IF(t1.status = 'approved', true, false) as platform_fee_paid"),
                'fslc_subject_reg.religion_subject',
                'fslc_subject_reg.is_registered',
                'fslc_subject_reg.is_printed',
                'fslc_subject_reg.id as fslc_subject_reg_id',
                'stap.school_placed',
                'schools.school_name',
                'schools.school_code',
                'apptypes.apptype_name',
                'subj.subject_name'
            )
            ->where('st.session_id', $session)
            ->where('classes.id', 10)
            ->where('registrations.session_term_id', $active_session->id)
            ->groupBy('registrations.user_id')
            ->orderBy('users.lname')
            ->orderBy('users.mname')
            ->orderBy('users.fname');


        if ($school_id) {
            $student->where('registrations.school_id', $school_id);
        }


        if ($request->has('placed_status') && !is_null($request->input('placed_status'))) {
            if ($request->input('placed_status') == 'no') {
                $student->whereNull('fslc_subject_reg.is_registered');
            } else {
                $student->where('fslc_subject_reg.is_registered', $request->input('placed_status'));
            }
        }

        // if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'unplaced') {
        //     $student->whereNull('stap.school_placed');
        // }

        if ($request->has('user_id') && !is_null($request->input('user_id'))) {
            $student->where('registrations.user_id', $request->input('user_id'));
        }

        // if ($request->has('printStatus') && $request->input('printStatus') == 'notPrinted') {
        //     $student->where('fslc_subject_reg.is_printed', 'no');
        // }

        $data = [];

        if ($request->has('fetch_type') && $request->input('fetch_type') == 'non-paginated')
            $data = $student->get();

        $schName = "School Quota Information";

        $csvData = $this->downloadEligibleLearnerForPlacementFLSC_CSV($student->get(), $schName);
        // Set the file name and headers
        $filename = 'data.csv';
        $headers = array(
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        // Generate the response with the file and headers
        return Response::make($csvData, 200, $headers);
    }
    public function getEligibleLearnerForPlacementSchools(Request $request)
    {
        $active_session = getActiveSessionTerm()->id;


        $school = Registration::with(['user' => function ($query) {
            $query->without(['lga', 'teacher', 'teach_qualification', 'ogun_teaches', 'user_type']);
        }])->without(['class_school', 'subjects', 'session_term', 'next_class'])
            ->join('users', 'users.id', '=', 'registrations.user_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            // ->leftJoin('schools', 'schools.id', 'registrations.school_id')
            ->leftJoin('schools', function ($join) {
                $join->on('registrations.school_id', '=', 'schools.id')
                    ->where('schools.school_type_id', '=', 1)
                ;
            })
            ->join('state_lgas as lga', 'lga.id', 'schools.state_lga_id')
            // ->leftJoin('fslc_subject_registrations  as fslc_subject_reg', 'fslc_subject_reg.user_id', 
            // 'registrations.user_id')
            ->leftJoin('fslc_subject_registrations as fslc_subject_reg', function ($join) {
                $join->on('fslc_subject_reg.user_id', '=', 'registrations.user_id');
            })
            ->select(
                'schools.*',
                'lga.lganame',
                // DB::raw('COUNT(registrations.user_id) as registration_count'),
                DB::raw('COUNT(CASE WHEN schools.school_type_id = 1 THEN registrations.user_id END) as registration_count'),

                DB::raw('COUNT(DISTINCT CASE WHEN fslc_subject_reg.is_registered = "yes" THEN fslc_subject_reg.user_id END) as registered_user_count')
            )
            ->where('registrations.session_term_id', $active_session)
            ->where('schools.school_type_id', '=', 1)
            ->where('classes.id', 10)
            ->groupBy('schools.id')
            ->orderBy('schools.school_name');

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

        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }



        if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
            $school->where('schools.state_lga_id', '=', $request->input('filters.lga'));
        }


        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $school->where('schools.school_category', '=', $request->input('filters.school_category'));
        }

        if ($request->has('filters.search') &&  !is_null($request->input('filters.search'))) {
            $school->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $data = [];
        if (request()->fetch_type == 'non-paginated')
            $data = $school->groupBy('schools.id')->orderby('schools.school_name')->get();
        else
            $data = $school->groupBy('schools.id')->orderby('schools.school_name')->paginate(100);

        return response()->json(['status' => true, 'data' => $data]);
    }



    public function verifyEligibleLearnerForPlacementFLSC(Request $request)
    {
        $school_id = $request->input('school_id');
        $school = School::where('id', $school_id)->first();

        if (is_null($school)) {
            return response()->json(['message' => "Invalid School Id Passed"], 500);
        }

        $adm = Admission::without(['admissionSchoolCutoff'])->with('admission_payments');

        if ($request->has('admission_id') && $request->input('admission_id') > 0) {
            $adm->where('admissions.id', $request->input('admission_id'));
            $adm->leftJoin('admission_school_cut_offs', function ($query) use ($request, $school_id) {
                $query->on('admission_school_cut_offs.admission_id', 'admissions.id');
                $query->where('admission_school_cut_offs.admission_id', $request->input('admission_id'));
                $query->where('admission_school_cut_offs.school_id', $school_id);
            });
            $adm->select('admission_school_cut_offs.*', 'admissions.*', 'admission_school_cut_offs.id as admission_sch_eligible');
        }
        $admission = $adm->first();

        $session = $admission->session_id - 1;


        $admission_payment = AdmissionPayment::where('admission_id',  $request->input('admission_id'))->get();

        if (count($admission_payment) === 0) {
            return response()->json(['message' => "Payment Schdule No Yet Set For This FSLC Admission"], 500);
        }

        $first_admission_payment = $admission_payment->first(function ($payment) {
            return $payment->payment_schedule->payment_name->code === 'flsc_app_fee';
        });


        $last_admission_payment = null;
        if ($school->school_category === 'aprivate' || $school->school_category === 'uprivate') {
            $last_admission_payment = $admission_payment->first(function ($payment) {
                return $payment->payment_schedule->payment_name->code === 'flsc_sub_reg_fee_private';
            });
        } elseif ($school->school_category === 'public') {
            $last_admission_payment = $admission_payment->first(function ($payment) {
                return $payment->payment_schedule->payment_name->code === 'flsc_sub_reg_fee_public';
            });
        }

        if (!$first_admission_payment || !$last_admission_payment) {
            return response()->json(['message' => "Required payment schedules not found"], 500);
        }

        $student = Registration::without(['class_school', 'subjects', 'session_term'])
            ->whereHas('user', function ($with) use ($request) {
                if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                    $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                        $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                    });
                } else {
                    $with->without(['lga', 'teacher']);
                }
            })
            ->join('users', 'users.id', '=', 'registrations.user_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->leftJoin('screening_test_applicant_placements as stap', function ($join) {
                $join->on('stap.user_id', '=', 'registrations.user_id')
                    ->on('stap.prev_school_id', '=', 'registrations.school_id');
            })
            ->leftJoin('schools', 'schools.id', 'stap.school_placed')
            ->leftJoin('admissions as ad', 'stap.admission_id', '=', 'ad.id')
            ->leftJoin('apptypes', 'apptypes.id', '=', 'ad.apptype_id')
            ->leftJoin('new_transactions', function ($query) use ($last_admission_payment) {
                $query->on('registrations.user_id', 'new_transactions.paid_for');
                $query->where('new_transactions.payment_schedule_id', $last_admission_payment->payment_schedule_id);
                $query->where('new_transactions.status', 'approved');
            })
            ->leftJoin('new_transactions as t1', function ($query) use ($first_admission_payment) {
                $query->on('registrations.user_id', 't1.paid_for');
                $query->where('t1.payment_schedule_id', $first_admission_payment->payment_schedule_id);
                $query->where('t1.status', 'approved');
            })
            ->leftJoin('fslc_subject_registrations  as fslc_subject_reg', 'fslc_subject_reg.user_id', 'registrations.user_id')
            ->leftJoin('subjects as subj', 'subj.id', 'fslc_subject_reg.religion_subject')
            ->join('session_terms as st', 'st.id', 'registrations.session_term_id')
            ->select(
                'registrations.*',
                'class_programmes.classes_id',
                DB::raw("IF(new_transactions.status = 'approved', true, false) as is_paid"),
                DB::raw("IF(t1.status = 'approved', true, false) as platform_fee_paid"),
                'fslc_subject_reg.religion_subject',
                'fslc_subject_reg.is_registered',
                'fslc_subject_reg.is_printed',
                'fslc_subject_reg.id as fslc_subject_reg_id',
                'stap.school_placed',
                'schools.school_name',
                'schools.school_code',
                'apptypes.apptype_name',
                'subj.subject_name'
            )
            ->where('st.session_id', $session)
            ->where('classes.id', 10)
            ->groupBy('registrations.user_id')
            ->orderBy('users.lname')
            ->orderBy('users.mname')
            ->orderBy('users.fname');


        if ($school_id) {
            $student->where('registrations.school_id', $school_id);
        }


        // if ($request->has('placed_status') && $request->input('placed_status') == 'placed') {
        //     $student->where('stap.school_placed', '>', 0);
        // }
        if ($request->has('placed_status') && !is_null($request->input('placed_status'))) {
            if ($request->input('placed_status') == 'no') {
                $student->whereNull('fslc_subject_reg.is_registered');
            } else {
                $student->where('fslc_subject_reg.is_registered', $request->input('placed_status'));
            }
        }

        // if ($request->has('placed_status') && $request->input('placed_status') == 'unplaced') {
        //     $student->whereNull('stap.school_placed');
        // }

        if ($request->has('user_id') && !is_null($request->input('user_id'))) {
            $student->where('registrations.user_id', $request->input('user_id'));
        }

        // if ($request->has('printStatus') && $request->input('printStatus') == 'notPrinted') {
        //     $student->where('fslc_subject_reg.is_printed', 'no');
        // }

        $data = [];

        if ($request->has('fetch_type') && $request->input('fetch_type') == 'non-paginated')
            $data = $student->get();

        // $student->chunk(500, function ($students) use (&$data) {
        //     foreach ($students as $student) {
        //         $data[] = $student;
        //     }
        // });
        else
            $data = $student->paginate(20);
        return response()->json(['status' => true, 'data' => $data, 'admission' => $admission]);
    }

    public function generateCertificateDate(Request $request)
    {
        $request->validate([
            'admission_id' => 'required|exists:admissions,id',
            'certificate_date' => 'required|date_format:Y-m-d',
        ]);

        $certificate = GenerateFlscCertificateDate::updateOrCreate(
            ['admission_id' => $request->admission_id],
            ['certificate_date' => $request->certificate_date]
        );

        return response()->json([
            'success' => true,
            'certificate_date' => $certificate->certificate_date,
            'id' => $certificate->id
        ]);
    }

    public function getCertificateDate($admission_id)
    {
        $certificate_date = GenerateFlscCertificateDate::where('admission_id', $admission_id)->first();

        return $certificate_date;
    }

    public function setStudentCertificateToPrinted(Request $request)
    {
        $students = $request->printedCertificates;

        FslcSubjectRegistration::whereIn('user_id', $students)->update([
            'is_printed'  => 'yes'
        ]);
    }
    public function registerFlscSubject(Request $request)
    {
        try {


            // dd($request->all());
            $check_subject_exist = Subject::where('id', $request->subj_id)->first();

            if (is_null($check_subject_exist)) {
                dd('subject not exist in system');
            }

            $create_fslc = FslcSubjectRegistration::updateOrCreate(
                [
                    'user_id' =>  $request->user_id,

                ],
                [
                    'religion_subject' =>  $request->subj_id,
                    'school_id' =>  $request->school_id,
                    'is_registered' => 'yes',
                    'is_paid' => 'yes',
                ]
            );


            return true;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function registerFslcSubjectForAllStudent(Request $request)
    {
        try {
            $std = $request->filters['placable_learners'];

            foreach ($std as $key => $value) {
                if ((isset($value['is_paid']) && $value['is_paid'] == 1) && (isset($value['platform_fee_paid']) && $value['platform_fee_paid'] == 1)) {
                    FslcSubjectRegistration::updateOrCreate(
                        [
                            'user_id' =>  $value['user_id'],
                            'school_id' =>  $value['school_id'],
                        ],
                        [
                            'religion_subject' =>  $request->filters['subject_id'],
                            'is_registered' => 'yes',
                            'is_paid' => 'yes',
                        ]
                    );
                }
            }

            return true;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }



    public function deRegisterSubjectForStudent(Request $request)
    {
        $std = array_column($request->filters['placable_learners'], 'user_id');
        $courses =  FslcSubjectRegistration::whereIn('user_id', $std)
            ->where('religion_subject', $request->filters['subject_id'])->delete();

        return true;
    }

    public function get_approved_payment($admission_id, $school_id)
    {
        // get Admission Payments for this admission
        $admission_payment = AdmissionPayment::with('payment_schedule.payment_name', 'admission')->where('admission_id', $admission_id)->get();

        $data = [];
        foreach ($admission_payment as $key => $value) {
            $data[] = NewTransaction::join('registrations', 'registrations.user_id', 'new_transactions.paid_for')
                ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
                ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
                ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
                ->join('classes', 'classes.id', 'class_programmes.classes_id')
                ->join('session_terms as st', 'st.id', 'registrations.session_term_id')
                // join('fslc_subject_registrations as fslc', 'fslc.user_id', 'new_transactions.paid_for')
                ->where([
                    'new_transactions.status' => 'approved',
                    'payment_schedule_id' => $value->payment_schedule_id,
                    'registrations.school_id' => $school_id
                ])
                ->where('st.session_id', $value->admission->session_id)
                ->where('classes.id', 10)
                ->groupBy('registrations.user_id')
                ->count();
        }

        return $data;
    }

    public function make_payment_fslc(Request $request, $payment_schedule_id)
    {
        try {
            if ($request->status == false) {
                $batch_id = Str::random(12) . time();
                $payment_schedule = PaymentSchedule::with(['payment_name', 'payment_gateway', 'payment_revenue'])->where('id', $payment_schedule_id)->first()->toArray();
                $private_key = PaymentGateway::where('id', $payment_schedule['payment_gateway']['id'])->first()->private_key;

                $data = [];

                foreach ($request->selectedApplicant as $key => $value) {
                    $transaction_reference_id = Str::random(12) . time();

                    $data[] = [
                        'transaction_reference_id' => $transaction_reference_id,
                        'user_id' => Auth::id(),
                        'paid_for' => $value,
                        'expected_amount' => $payment_schedule['amount'] * count($request->selectedApplicant),
                        'transaction_date' => Carbon::now(),
                        'batch_id' => $batch_id,
                        'payment_schedule_id' => $payment_schedule_id
                    ];
                }

                NewTransaction::insert($data);
                $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);

                $data = [];
                $data['request_id'] =  $batch_id;
                $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
                $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
                $data['customer_id'] = Auth::user()->id;
                $data['amount'] = $payment_schedule['amount'] * count($request->selectedApplicant);
                $data['customer_fname'] = Auth::user()->fname;
                $data['customer_lname'] = Auth::user()->lname;
                $data['pay_type'] = $payment_schedule['payment_name']['name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'];

                $data['public_key'] = config('skoolPay.keys.public');
                $data['private_key'] = config('skoolPay.keys.private');
                $data['merchant_id'] = config('skoolPay.keys.merchant_id');
                $data['schedule'] = $payment_schedule;
                $data['fee_bearer'] = 'client';
                $data['school_rev_code'] = $payment_schedule['payment_revenue']['revenue_code'];
                $data['school_key'] = config('skoolPay.keys.merchant_id');
                $data['status'] = $request->status;


                $data['transaction_items'][] = [
                    "item_description" => $payment_schedule['payment_name']['name'] . " for " . $payment_schedule['session']['session_name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'],
                    "item_amount" => $payment_schedule['amount'] * count($request->selectedApplicant),
                    "item_revenue_code" => $payment_schedule['payment_name']['revenue_code']
                ];
                $data['application_id'] = $request->id;
                $data['callback_url'] = config('bpms.url.ogmoest_callback') . "leaners_enrollment/bece/payment/callback";
                $data['hash_type'] = 'sha256';
                $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";

                $data['hash_string'] = "request_id={$data['request_id']}"
                    . "&callback_url={$data['callback_url']}"
                    . "&customer_email={$data['customer_email']}"
                    . "&customer_phone={$data['customer_email']}"
                    . "&customer_first_name={$data['customer_fname']}"
                    . "&customer_first_name={$data['customer_lname']}"
                    . "&public-key={$data['public_key']}";
                $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);

                return $data;
            } else {
                $batch_id = Str::random(12) . time();
                $payment_schedule = PaymentSchedule::with(['payment_name', 'payment_gateway', 'payment_revenue'])->where('id', $payment_schedule_id)->first()->toArray();

                // dd($payment_schedule);
                $data = [];

                foreach ($request->selectedApplicant as $key => $value) {

                    $transaction_reference_id = Str::random(12) . time();
                    $data[] = [
                        'transaction_reference_id' => $transaction_reference_id,
                        'user_id' => Auth::id(),
                        'paid_for' => $value,
                        'expected_amount' => $payment_schedule['amount'] * count($request->selectedApplicant),
                        'transaction_date' => Carbon::now(),
                        'batch_id' => $batch_id,
                        'payment_schedule_id' => $payment_schedule_id
                    ];
                }

                NewTransaction::insert($data);
                $randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);

                $data = [];
                $data['request_id'] =  $batch_id;
                $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
                $data['customer_phone'] = Auth::user()->phone ?? $randNumber;
                $data['customer_id'] = Auth::user()->id;
                $data['amount'] = $payment_schedule['amount'] * count($request->selectedApplicant);
                $data['customer_fname'] = Auth::user()->fname;
                $data['customer_lname'] = Auth::user()->lname;
                $data['pay_type'] = $payment_schedule['payment_name']['name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'];

                $data['public_key'] = config('bpms.keys.public');
                $data['private_key'] = config('bpms.keys.private');
                $data['school_rev_code'] = config('bpms.keys.school_rev_code');
                $data['hash_type'] = 'sha256';
                $data['school_key'] = config('bpms.keys.school_key');

                $data['schedule'] = $payment_schedule;
                $data['merchant_id'] = $payment_schedule['payment_gateway']['merchant_id'];
                $data['fee_bearer'] = 'client';
                $data['status'] = $request->status;


                $data['transaction_items'][] = [
                    "item_description" => $payment_schedule['payment_name']['name'] . " for " . $payment_schedule['session']['session_name'] . "|" . Auth::user()->lname . "|" . Auth::user()->fname . "|" . $data['amount'],
                    "item_amount" => $payment_schedule['amount'] * count($request->selectedApplicant),
                    "item_revenue_code" => $payment_schedule['payment_name']['revenue_code']
                ];
                $data['application_id'] = $request->id;
                $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/learners_enrollment/learner_placement/admin/process";
                $data['hash_type'] = 'sha256';
                $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";



                $data['hash_string'] = "request_id={$data['request_id']}"
                    . "&callback_url={$data['callback_url']}"
                    . "&customer_email={$data['customer_email']}"
                    . "&customer_phone={$data['customer_email']}"
                    . "&customer_first_name={$data['customer_fname']}"
                    . "&customer_first_name={$data['customer_lname']}"
                    . "&public-key={$data['public_key']}";
                $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);
                return ['data' => $data];

                return Inertia::render('LearnersEnrollment/Pay', ['data' => $data['data']]);
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function redirect(Request $request)
    {
        return Inertia::render('LearnersEnrollment/Pay', ['data' => $request->data['data']]);
    }
    public function getEligibleLearnerForPlacement(Request $request)
    {
        $active_session = getActiveSessionTerm();

        $adm = Admission::without(['admissionSchoolCutoff']);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id') > 0) {
            $adm->where('admissions.id', $request->input('filters.admission_id'));
            $adm->leftJoin('admission_school_cut_offs', function ($query) use ($request) {
                $query->on('admission_school_cut_offs.admission_id', 'admissions.id');
                $query->where('admission_school_cut_offs.admission_id', $request->input('filters.admission_id'));
                $query->where('admission_school_cut_offs.school_id', $request->user()->teacher->school_id);
            });
            $adm->select('admission_school_cut_offs.*', 'admissions.*', 'admission_school_cut_offs.id as admission_sch_eligible');
        }
        $admission = $adm->first();

        $session = $admission->session_id - 1;


        $session_term = SessionTerm::where('session_id', $session)->where('term_id', 3)->first();
        if (empty($session_term)) {
            return response()->json(['message' => "No Session Term for the selected session "], 500);
        }



        $student = Registration::without(['class_school', 'subjects', 'session_term'])->whereHas('user', function ($with) use ($request) {
            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                    $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                });
            } else {
                $with->without(['lga', 'teacher']);
            }
        })
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->leftJoin('screening_test_applicant_placements as stap', function ($join) {
                $join->on('stap.user_id', '=', 'registrations.user_id')
                    ->on('stap.prev_school_id', '=', 'registrations.school_id');
            })
            ->leftJoin('schools', 'schools.id', 'stap.school_placed')
            ->leftJoin('admissions as ad', 'stap.admission_id', '=', 'ad.id')
            ->leftJoin('apptypes', 'apptypes.id', '=', 'ad.apptype_id')
            ->select('registrations.*', 'classes.*', 'class_programmes.classes_id', 'stap.school_placed', 'schools.school_name', 'schools.school_code', 'apptypes.apptype_name', 'stap.created_at as placement_date', 'stap.updated_at as placement_updated_date')
            ->where('registrations.session_term_id', $session_term->id)
            ->where('classes.id', 10);

        if ($request->user()->teacher) {
            $student->where('registrations.school_id', $request->user()->teacher->school_id);
        }


        if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'placed') {
            $student->where('stap.school_placed', '>', 0);
        }

        if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'unplaced') {
            $student->whereNull('stap.school_placed');
        }



        // if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
        //     $student->orWhere('stap.form_number', $request->input('filters.search'));
        // }
        // ->has('user', function ($with) use ($request) {
        //
        // })
        // dd($student->paginate(20));
        $data = [];
        // return request()->fetch_type;
        if (isset(request()->fetch_type) && request()->fetch_type == 'non-paginated')
            $data = $student->get();
        else
            $data = $student->paginate(20);
        return response()->json(['status' => true, 'data' => $data, 'admission' => $admission]);
    }

    public function generateEligibleLearnerForPlacementCSV(Request $request)
    {
        $active_session = getActiveSessionTerm();

        $adm = Admission::without(['admissionSchoolCutoff']);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id') > 0) {
            $adm->where('admissions.id', $request->input('filters.admission_id'));
            $adm->leftJoin('admission_school_cut_offs', function ($query) use ($request) {
                $query->on('admission_school_cut_offs.admission_id', 'admissions.id');
                $query->where('admission_school_cut_offs.admission_id', $request->input('filters.admission_id'));
                $query->where('admission_school_cut_offs.school_id', $request->user()->teacher->school_id);
            });
            $adm->select('admission_school_cut_offs.*', 'admissions.*', 'admission_school_cut_offs.id as admission_sch_eligible');
        }

        $admission = $adm->first();

        // $session_term = SessionTerm::where('session_id', $admission->session_id)->where('term_id', 3)->firstOrFail();

        $student = Registration::without(['class_school', 'subjects', 'session_term'])->whereHas('user', function ($with) use ($request) {
            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                    $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                });
            } else {
                $with->without(['lga', 'teacher']);
            }
            // $with->orderBy('users.lname', 'desc');
        })
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->leftJoin('screening_test_applicant_placements as stap', function ($join) {
                $join->on('stap.user_id', '=', 'registrations.user_id')
                    ->on('stap.prev_school_id', '=', 'registrations.school_id');
            })
            ->leftJoin('schools', 'schools.id', 'stap.school_placed')
            ->leftJoin('admissions as ad', 'stap.admission_id', '=', 'ad.id')
            ->leftJoin('apptypes', 'apptypes.id', '=', 'ad.apptype_id')
            ->select('registrations.*', 'classes.*', 'class_programmes.classes_id', 'stap.school_placed', 'schools.school_name', 'schools.school_code', 'apptypes.apptype_name','stap.created_at as placement_date', 'stap.updated_at as placement_updated_date')
            ->where('registrations.session_term_id', $active_session->id)
            ->where('classes.id', 10);

        if ($request->user()->teacher) {
            $student->where('registrations.school_id', $request->user()->teacher->school_id);
        }


        if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'placed') {
            $student->where('stap.school_placed', '>', 0);
        }

        if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'unplaced') {
            $student->whereNull('stap.school_placed');
        }

        // get Currenrt School name
        $mySchool = School::where('id', $request->user()->teacher->school_id)->first();
        $schName = "School Quota Information";

        if (!empty($mySchool))
            $schName = $mySchool->school_name . " (" . $mySchool->school_code . ")";

        $csvData = $this->downloadEligibleLearnerForPlacementCSV($student->get(), $schName);
        // Set the file name and headers
        $filename = 'data.csv';
        $headers = array(
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        // Generate the response with the file and headers
        return Response::make($csvData, 200, $headers);
    }
    private function downloadEligibleLearnerForPlacementCSV($student, $schName)
    {
        // return $student;
        $output = fopen('php://temp', 'w');
        // Write the header row
        fputcsv($output, [
            // $school->school_name . ' (' . $school->school_code . ') '
            "$schName"
        ]);
        fputcsv($output, ['Fullname', 'Gender', 'DOB', 'Learner Id', 'School Placed	', 'School Code', 'Placement Type','Placement Date']); // Replace with your column names

        // Write the data rows
        foreach ($student as $item) {
            // return $item;
            fputcsv($output, [
                // stu.lname + " " + stu.fname + " " + stu.mname
                $item['user']['lname'] . ' ' . $item['user']['fname'] . ' ' . $item['user']['mname'],
                $item['user']['sex'],
                $item['user']['dob'],
                $item['user']['userid'],
                $item['school_name'],
                $item['school_code'],
                $item['apptype_name'],
                Carbon::parse($item['placement_date'])->format('M d, Y, g:i A'),
            ]);
        }

        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        return $csvData;
    }
    private function downloadEligibleLearnerForPlacementFLSC_CSV($student, $schName)
    {
        // return $student;
        $output = fopen('php://temp', 'w');
        // Write the header row
        fputcsv($output, [
            // $school->school_name . ' (' . $school->school_code . ') '
            "$schName"
        ]);
        fputcsv($output, ['Fullname', 'Gender', 'DOB', 'Learner Id', 'Subject']); // Replace with your column names

        // Write the data rows
        foreach ($student as $item) {
            // return $item;
            fputcsv($output, [
                // stu.lname + " " + stu.fname + " " + stu.mname
                $item['user']['lname'] . ' ' . $item['user']['fname'] . ' ' . $item['user']['mname'],
                $item['user']['sex'],
                $item['user']['dob'],
                $item['user']['userid'],
                $item['subject_name'],
            ]);
        }

        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        return $csvData;
    }
    ////getAllPlacedLearners
    public function generateAllPlacedLearnersCSV(Request $request)
    {
        // return 12;
        $pa = ScreeningTestApplicantPlacement::whereHas('user', function ($with) use ($request) {
            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                    $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
            $with->without(['lga', 'teacher']);
        })
            ->leftJoin('screening_test_applicants as sta', function ($join) {
                $join->on('sta.user_id', '=', 'screening_test_applicant_placements.user_id')
                    ->on('sta.admission_id', '=', 'screening_test_applicant_placements.admission_id');
            })->join('admissions as a', 'a.id', 'screening_test_applicant_placements.admission_id')
            ->select('sta.form_number', 'sta.ce_score', 'screening_test_applicant_placements.*', 'a.session_id', 'sta.created_at as application_date', 'sta.updated_at as application_updated_date');

        if ($request->has('filters.session_id') && $request->input('filters.session_id') > 0) {
            $pa->where('a.session_id', $request->input('filters.session_id'));
        }

        if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'placed') {
            $pa->where('screening_test_applicant_placements.class_school_id', '>', 0);
        }

        if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'unplaced') {
            $pa->whereNull('screening_test_applicant_placements.class_school_id');
        }

        if ($request->user()->teacher) {
            $pa->where('screening_test_applicant_placements.school_placed', $request->user()->teacher->school_id);
        }

        // $data = $pa->paginate(20);
        // // return request()->fetch_type;
        // if (isset(request()->fetch_type) && request()->fetch_type == 'non-paginated')
        //     $data = $pa->get();
        // return response()->json(['status' => true, 'data' => $data]);

        // get Currenrt School name
        $mySchool = School::where('id', $request->user()->teacher->school_id)->first();
        // $schName = "School Quota Information";
        if (!empty($mySchool))
            $schName = $mySchool->school_name . " (" . $mySchool->school_code . ")";
        $csvData = $this->downloadAllPlacedLearnersCSV($pa->get(), $schName);
        // Set the file name and headers
        $filename = 'data.csv';
        $headers = array(
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        // Generate the response with the file and headers
        return Response::make($csvData, 200, $headers);
    }
    private function downloadAllPlacedLearnersCSV($data, $schName)
    {
        // return $data;
        $output = fopen('php://temp', 'w');
        // Write the header row
        fputcsv($output, [
            // $school->school_name . ' (' . $school->school_code . ') '
            "$schName"
        ]);
        fputcsv($output, ['Fullname', 'Gender', 'DOB', 'Learner Id', 'School Placed	From', 'School Placed', 'Placement Type', 'Class Placed', 'Placement Date']); // Replace with your column names

        // Write the data rows
        foreach ($data as $item) {
            fputcsv($output, [
                // stu.lname + " " + stu.fname + " " + stu.mname
                $item['user']['lname'] . ' ' . $item['user']['fname'] . ' ' . $item['user']['mname'],
                $item['user']['sex'],
                $item['user']['dob'],
                $item['user']['userid'],
                $item['previous_school']['school_name'] . '' . ($item['previous_school']['school_code']),
                $schName,
                $item['admission']['apptype']['apptype_name'],
                Carbon::parse($item['application_date'])->format('M d, Y, g:i A'),
                // $item['class_school']['class_description'][0]['class_programme'][0]['classess'][0]['name'].' '. $item['class_school']['class_description'][0]['name']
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
     */
    public function getAnalyticsForPlacementPrimary(Request $request, $school_id)
    {
        $active_session = getActiveSessionTerm();

        $adm = Admission::without(['admissionSchoolCutoff']);
        if ($request->has('filters.admission_id') && $request->input('filters.admission_id')) {
            $adm->where('id', $request->input('filters.admission_id'));
        }
        $admission = $adm->first();

        // schools with quota
        $schoolCount = SchoolCatchementArea::join('schools', 'schools.id', 'school_catchement_areas.sec_sch_id')
            ->where('pry_sch_id', $school_id);

        $schoolQuotaCount = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->where('school_id', $school_id)
            ->where('session_id', $admission->session_id ?? -1);

        $placedStd = ScreeningTestApplicantPlacement::without(['school_placed'])->join('users', 'users.id', 'screening_test_applicant_placements.user_id')
            ->where('prev_school_id', $school_id)->join('schools', 'schools.id', 'screening_test_applicant_placements.prev_school_id')
            ->where('admission_id', $admission->id);

        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $schoolCount->where('state_lga_id', $request->input('filters.lga'));
                $schoolQuotaCount->where('state_lga_id', $request->input('filters.lga'));
                $placedStd->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $schoolCount->where('school_category', $request->input('filters.school_category'));
                $schoolQuotaCount->where('school_category', $request->input('filters.school_category'));
                $placedStd->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $schoolCount->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $schoolQuotaCount->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $placedStd->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }


        $placedStd  = $placedStd->selectRaw("COUNT(*) as total")
            ->selectRaw("SUM(CASE WHEN sex = 'male' THEN 1 ELSE 0 END) as male")
            ->selectRaw("SUM(CASE WHEN sex = 'female' THEN 1 ELSE 0 END) as female")
            ->first();

        $quota = $schoolQuotaCount->first() ? $schoolQuotaCount->first()->quota : 0;
        $data = [
            "attached_count" => $schoolCount->count() ?? 0,
            "all_schools" => $schoolCount->get(),
            "school_quota_given" => $quota,
            "percentage" => $quota ? round(($placedStd->total / $quota) * 100) : 0,
            "total_placed" => $placedStd->total,
            "male" => $placedStd->male ?? 0,
            "female" => $placedStd->female ?? 0,
        ];

        return response()->json(['status' => true, 'data' => $data]);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     */
    public function getAnalyticsForPlacementSecondary(Request $request, $school_id)
    {

        $adm = Admission::without(['admissionSchoolCutoff'])->where('apptype_id', 5);
        if ($request->has('filters.session_id') && $request->input('filters.session_id')) {
            $adm->where('session_id', $request->input('filters.session_id'));
        } else {
            $adm->where('status', 'active');
        }
        $admission = $adm->first();

        // schools with quota
        $schoolCount = SchoolCatchementArea::join('schools', 'schools.id', 'school_catchement_areas.pry_sch_id')
            ->where('sec_sch_id', $school_id);

        $schoolQuotaCount = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->where('school_id', $school_id)
            ->where('session_id', $request->input('filters.session_id') ?? -1);

        $placedStd = ScreeningTestApplicantPlacement::without(['school_placed'])
            ->join('users', 'users.id', 'screening_test_applicant_placements.user_id')
            ->join('schools', 'schools.id', 'screening_test_applicant_placements.school_placed')
            ->where('school_placed', $school_id)
            ->where('admission_id', $admission ? $admission->id : -1);

        // get student registration
        $session_term = SessionTerm::where(['session_id' => $request->input('filters.session_id'), 'term_id' => 1])->first();

        $registration = Registration::where(['school_id' => $school_id, 'session_term_id' => $session_term->id ?? -1])
            ->join('schools', 'schools.id', 'registrations.school_id')
            ->join('screening_test_applicant_placements', 'screening_test_applicant_placements.user_id', 'registrations.user_id');

        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $schoolCount->where('state_lga_id', $request->input('filters.lga'));
                $schoolQuotaCount->where('state_lga_id', $request->input('filters.lga'));
                $placedStd->where('state_lga_id', $request->input('filters.lga'));
                $$registration->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $schoolCount->where('school_category', $request->input('filters.school_category'));
                $schoolQuotaCount->where('school_category', $request->input('filters.school_category'));
                $placedStd->where('school_category', $request->input('filters.school_category'));
                $$registration->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $schoolCount->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $schoolQuotaCount->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $placedStd->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
                $registration->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }





        $placedStd  = $placedStd->selectRaw("COUNT(*) as total")
            ->selectRaw("SUM(CASE WHEN sex = 'male' THEN 1 ELSE 0 END) as male")
            ->selectRaw("SUM(CASE WHEN sex = 'female' THEN 1 ELSE 0 END) as female")
            ->first();


        $data = [
            "attached_count" => $schoolCount->count(),
            "all_schools" => $schoolCount->get(),
            "school_quota_given" => $schoolQuotaCount->first() ? $schoolQuotaCount->first()->quota : 0,
            "percentage" => ($schoolQuotaCount->first() && $schoolQuotaCount->first()->quota > 0) ? round(($placedStd->total / $schoolQuotaCount->first()->quota) * 100) : 0,
            "total_placed" => $placedStd->total,
            "male" => $placedStd->male ?? 0,
            "female" => $placedStd->female ?? 0,
            "reg_count" => $registration->count(),
            "reg_percentage" => ($placedStd->total > 0) ? round(($registration->count() / $placedStd->total) * 100) : 0,
        ];

        return response()->json(['status' => true, 'data' => $data]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getCatchmentSchools(Request $request)
    {
        $schools = SchoolCatchementArea::join('schools', 'schools.id', 'school_catchement_areas.sec_sch_id')->where('pry_sch_id', $request->input('pry_sch_id'));

        if ($request->has('sex') && $request->sex == "male") {
            $schools->whereIn('schools.gender_specification', ['male', 'both']);
        }

        if ($request->has('sex') && $request->sex == "female") {
            $schools->whereIn('schools.gender_specification', ['female', 'both']);
        }

        return response()->json(['status' => true, 'data' => $schools->get()]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getCatchmentSchoolsStat(Request $request)
    {
        //get primary school quota
        $primarySchoolQuota = PlacementQuota::where(
            [
                'school_id' => $request->pry_sch_id,
                'session_id' => $request->session_id
            ]
        )->first();

        $secondarySchoolQuota = PlacementQuota::where(
            [
                'school_id' => $request->sec_sch_id,
                'session_id' => $request->session_id
            ]
        )->first();

        $primarySchoolPlaced = ScreeningTestApplicantPlacement::where(
            [
                'prev_school_id' => $request->pry_sch_id,
                'admission_id' => $request->admission_id
            ]
        )->count();

        $secondarySchoolPlaced = ScreeningTestApplicantPlacement::where(
            [
                'school_placed' => $request->sec_sch_id,
                'admission_id' => $request->admission_id
            ]
        )->count();

        $buildData = [
            'primary_school_quota' => $primarySchoolQuota->quota ?? 0,
            'secondary_school_quota' => $secondarySchoolQuota->quota ?? 0,
            'primary_school_placed' => $primarySchoolPlaced ?? 0,
            'secondary_school_received' => $secondarySchoolPlaced ?? 0,
        ];

        return response()->json(['status' => true, 'data' => $buildData]);
    }

    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function placeLearnerToSchool(Request $request)
    {
        $placement = ScreeningTestApplicantPlacement::where('user_id', $request->input('user_id'))->count();
        if ($placement > 0) {
            return response()->json(['status' => false, 'message' => "This learner has already been place to school"]);
        } else {
            $placed = ScreeningTestApplicantPlacement::create(['user_id' => $request->input('user_id'), 'admission_id' => $request->input('admission_id'), 'prev_school_id' => $request->input('pry_sch_id'), 'school_placed' => $request->input('school_placed')]);
            return response()->json(['status' => true, 'data' => $placed]);
        }
    }

    public function school_history(Request $request)
    {
        return Inertia::render('LearnersEnrollment/LearnersPlacement/Admin/Process/Outward/Flsc/SchoolHistory');
    }

    public function fetch_fslc_payment_history(Request $request, $school_id)
    {
        $history = NewTransaction::join('teachers as t', 't.user_id', 'new_transactions.user_id')
            ->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
            ->whereIn('pn.code', ['flsc_app_fee', 'flsc_sub_reg_fee_private', 'flsc_sub_reg_fee_public'])
            ->where(['t.school_id' => $school_id]);
        // Filter by status
        if ($request->has('filters') && isset($request->filters['status'])) {
            $history->where('new_transactions.status', $request->filters['status']);
        }

        // Filter by search
        if ($request->has('filters') && isset($request->filters['search'])) {
            $searchData = $request->filters['search'];
            $history->where(function ($query) use ($searchData) {
                $query->where('pn.name', 'LIKE', "%$searchData%")
                    ->orWhere('new_transactions.batch_id', 'LIKE', "%$searchData%");
            });
        }

        // Filter by date range
        if ($request->has('filters') && (isset($request->filters['from']) || isset($request->filters['to']))) {
            $to = $request->filters['to'] ?? null;
            $from = $request->filters['from'] ?? null;

            $history->where(function ($query) use ($to, $from) {
                if ($from) {
                    $query->where('new_transactions.transaction_date', '>=', $from);
                }
                if ($to) {
                    $query->where('new_transactions.transaction_date', '<=', $to);
                }
            });
        }
        $history = $history->select(
            'new_transactions.*',
            'new_transactions.amount_paid as amount',
            DB::raw('SUM(amount_paid) as calculated_amount'),
            'expected_amount',
            DB::raw('COUNT(paid_for) as no_of_student'),
            'pn.name'
        )
            ->groupBy('new_transactions.batch_id')->get();

        return $history;
    }

    public function fetch_flsc_school_payment_history_students(Request $request, $school_id, $batch_id)
    {
        $history = NewTransaction::join('teachers as t', 't.user_id', 'new_transactions.user_id')
            ->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('users', 'users.id', 'new_transactions.paid_for')
            ->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
            ->where(['t.school_id' => $school_id, 'batch_id' => $batch_id])
            ->whereIn('pn.code', ['flsc_app_fee', 'flsc_sub_reg_fee_private', 'flsc_sub_reg_fee_public'])
            ->select(
                'users.fname as fname',
                'users.lname as lname',
                'users.mname as mname',
                'users.image as image',
                'users.sex as sex',
                'users.userid as userid',
                'new_transactions.*',
                'new_transactions.amount_paid as amount',
                DB::raw('SUM(amount_paid) as calculated_amount'),
                'expected_amount',
                DB::raw('COUNT(paid_for) as no_of_student'),
                'pn.name'
            )
            ->groupBy('users.id')->get();
        // $history = Transaction::where('transactionable_id', $user_id)->get();

        return $history;
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getAllPlacedLearners(Request $request)
    {
        $pa = ScreeningTestApplicantPlacement::whereHas('user', function ($with) use ($request) {
            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                    $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
            $with->without(['lga', 'teacher']);
        })
            ->leftJoin('screening_test_applicants as sta', function ($join) {
                $join->on('sta.user_id', '=', 'screening_test_applicant_placements.user_id')
                    ->on('sta.admission_id', '=', 'screening_test_applicant_placements.admission_id');
            })->join('admissions as a', 'a.id', 'screening_test_applicant_placements.admission_id')
            ->select('sta.form_number', 'sta.ce_score', 'screening_test_applicant_placements.*', 'a.session_id', 'screening_test_applicant_placements.created_at as application_date', 'screening_test_applicant_placements.updated_at as application_updated');

        if ($request->has('filters.session_id') && $request->input('filters.session_id') > 0) {
            $pa->where('a.session_id', $request->input('filters.session_id'));
        }

        if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'placed') {
            $pa->where('screening_test_applicant_placements.class_school_id', '>', 0);
        }

        if ($request->has('filters.placed_status') && $request->input('filters.placed_status') == 'unplaced') {
            $pa->whereNull('screening_test_applicant_placements.class_school_id');
        }

        if ($request->user()->teacher) {
            $pa->where('screening_test_applicant_placements.school_placed', $request->user()->teacher->school_id);
        }

        $data = [];
        // return request()->fetch_type;
        if (isset(request()->fetch_type) && request()->fetch_type == 'non-paginated')
            $data = $pa->get();
        else
            $data = $pa->paginate(20);

        return response()->json(['status' => true, 'data' => $data]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function placeLearnerToClass(Request $request)
    {
        $session_term = SessionTerm::where(['session_id' => $request->input('session_id'), 'term_id' => 1])->firstOrFail();
        $student = Student::where('user_id', $request->input('user_id'))->first();

        if ($student) {
            $student->school_id = $request->input('placed_school_id');
            $student->save();
        } else {
            Student::create([
                'user_id' => $request->input('user_id'),
                'school_id' => $request->input('placed_school_id'),
                'entry_session_id' => $request->input('session_id'),
            ]);
        }


        $registration = Registration::where('user_id', $request->input('user_id'))
            ->where('session_term_id', $session_term->id)
            ->first();

        if ($registration) {
            $registration->school_id = $request->input('placed_school_id');
            $registration->class_school_id = $request->input('class_school_id');
        } else {
            $registration = new Registration();
            $registration->user_id = $request->input('user_id');
            $registration->session_term_id = $session_term->id;
            $registration->school_id = $request->input('placed_school_id');
            $registration->class_school_id = $request->input('class_school_id');
        }

        $registration->save();


        $stap = ScreeningTestApplicantPlacement::where('id', $request->input('placement_id'))->first();
        $stap->class_school_id = $request->input('class_school_id');
        $stap->status = 'approved';
        $stap->save();

        return response()->json(['status' => true, 'message' => 'Learners placed to class']);
    }




    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function placementList(Request $request)
    {
        return Inertia::render("LearnersEnrollment/LearnersPlacement/Admin/PlacementList/Index");
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function outwardPlacementListBySchools(Request $request)
    {
        $school = School::join('screening_test_applicant_placements as stap', 'stap.prev_school_id', 'schools.id')
            ->join('admissions as a', 'stap.admission_id', 'a.id')
            ->leftJoin('placement_quotas as pq', function ($l_join) {
                $l_join->on('schools.id', '=', 'pq.school_id')
                    ->on('pq.session_id', '=', 'a.session_id');
            })
            ->select(DB::raw("schools.*, pq.quota, stap.created_at as placement_date, stap.updated_at as placement_updated, stap.admission_id, a.session_id,
                            SUM(CASE WHEN stap.user_id IS NOT NULL THEN 1 ELSE 0 END) AS tot_placed"))
            ->where('schools.school_type_id', '=', 1);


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

        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters.session_id') && $request->input('filters.session_id') > 0) {
            $school->where('a.session_id', '=', $request->input('filters.session_id'));
        } else {
            $school->where('a.session_id', '=', -1);
        }


        if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
            $school->where('schools.state_lga_id', '=', $request->input('filters.lga'));
        }


        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $school->where('schools.school_category', '=', $request->input('filters.school_category'));
        }

        if ($request->has('filters.search') &&  !is_null($request->input('filters.search'))) {
            $school->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $data = [];
        if (request()->fetch_type == 'non-paginated')
            $data = $school->groupBy('schools.id')->orderby('schools.school_name')->get();
        else
            $data = $school->groupBy('schools.id')->orderby('schools.school_name')->paginate(20);

        return response()->json(['status' => true, 'data' => $data]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getLearnersPlacementFromSchool(Request $request)
    {
        $student = ScreeningTestApplicantPlacement::where('prev_school_id', $request->input('filters.prev_school_id'))
            ->whereHas('admission', function ($query) use ($request) {
                $query->where('session_id', $request->input('filters.session_id'));
            })
            ->whereHas('user', function ($query) use ($request) {
                if ($request->has('filters.sex') && !empty($request->input('filters.sex'))) {
                    $query->where('sex', $request->input('filters.sex'));
                }

                if ($request->has('filters.search') &&  !is_null($request->input('filters.search'))) {
                    $query->where(function ($query) use ($request) {
                        $query->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            });

        return response()->json(['status' => true, 'data' => $student->paginate(20)]);
    }

    public function GetOutwardPlacementAnalytics(Request $request)
    {
        $data = [];

        // schools with quota
        $schoolQuota = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->where('school_type_id', 1)
            ->where('session_id', $request->input('filters.session_id') ?? -1);




        $totPrimarySixStudent = Registration::join('schools', 'schools.id', 'registrations.school_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_descriptions.id', 'class_schools.class_description_id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->where(['class_programmes.classes_id' => 10, 'registrations.session_term_id' => getActiveSessionTerm()->id]);


        // get placement admission
        $adm = Admission::where('session_id', $request->input('filters.session_id') ?? -1)->where('apptype_id', 5)->first();
        $total_placed = ScreeningTestApplicantPlacement::join('schools', 'schools.id', 'screening_test_applicant_placements.prev_school_id')->where('admission_id', $adm->id ?? -1);

        // total available schools
        $allSchool = ScreeningTestApplicantPlacement::where('school_type_id',  1)
            ->join('schools', 'schools.id', 'screening_test_applicant_placements.prev_school_id')
            ->groupBy('prev_school_id');

        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $schoolQuota->where('state_lga_id', $request->input('filters.lga'));
                $totPrimarySixStudent->where('state_lga_id', $request->input('filters.lga'));
                $total_placed->where('state_lga_id', $request->input('filters.lga'));
                $allSchool->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $schoolQuota->where('school_category', $request->input('filters.school_category'));
                $totPrimarySixStudent->where('school_category', $request->input('filters.school_category'));
                $total_placed->where('school_category', $request->input('filters.school_category'));
                $allSchool->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {

                $schoolQuota->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $totPrimarySixStudent->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
                $total_placed->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $allSchool->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        $data = [
            "quota" => $schoolQuota->sum('quota'),
            "learners_percentage" => round(($total_placed->count() / $totPrimarySixStudent->count() ?? 1) * 100),
            "learners" => $totPrimarySixStudent->count(),
            "learners_placed" => $total_placed->count(),
            "average_placed" => $allSchool->count() == 0 ? 0 : round($total_placed->count() / ($allSchool->count() > 0) ? $allSchool->count() : 1),
        ];

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function downloadCSV(Request $request)
    {
        $school = School::join('screening_test_applicant_placements as stap', 'stap.prev_school_id', 'schools.id')
            ->join('admissions as a', 'stap.admission_id', 'a.id')
            ->leftJoin('placement_quotas as pq', function ($l_join) {
                $l_join->on('schools.id', '=', 'pq.school_id')
                    ->on('pq.session_id', '=', 'a.session_id');
            })
            ->select(DB::raw("schools.*, pq.quota, stap.admission_id, a.session_id,
                        SUM(CASE WHEN stap.user_id IS NOT NULL THEN 1 ELSE 0 END) AS tot_placed"))
            ->where('schools.school_type_id', '=', 1);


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

        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters.session_id') && $request->input('filters.session_id') > 0) {
            $school->where('a.session_id', '=', $request->input('filters.session_id'));
        } else {
            $school->where('a.session_id', '=', -1);
        }


        if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
            $school->where('schools.state_lga_id', '=', $request->input('filters.lga'));
        }


        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $school->where('schools.school_category', '=', $request->input('filters.school_category'));
        }

        if ($request->has('filters.search') &&  !is_null($request->input('filters.search'))) {
            $school->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        // return $school->get();
        // return response()->json(['status' => true, 'data' => $school->groupBy('schools.id')->orderby('schools.school_name')->paginate(20)]);

        $csvData = $this->generateCSV($school->groupBy('schools.id')->orderby('schools.school_name')->get());

        // Set the file name and headers
        $filename = 'data.csv';
        $headers = array(
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        // Generate the response with the file and headers
        return Response::make($csvData, 200, $headers);
    }

    public function downloadInwardCSV(Request $request)
    {
        $school = School::join('screening_test_applicant_placements as stap', 'stap.school_placed', 'schools.id')
            ->join('admissions as a', 'stap.admission_id', 'a.id')
            ->leftJoin('placement_quotas as pq', function ($l_join) {
                $l_join->on('schools.id', '=', 'pq.school_id')
                    ->on('pq.session_id', '=', 'a.session_id');
            })
            // ->select('schools.*', 'pq.quota')
            ->select(DB::raw("schools.*, pq.quota, stap.admission_id, a.session_id,  SUM(CASE WHEN stap.user_id IS NOT NULL THEN 1 ELSE 0 END) AS tot_placed"))
            ->where('schools.school_type_id', '!=', 1);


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

        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters.session_id') && $request->input('filters.session_id') > 0) {
            $school->where('a.session_id', '=', $request->input('filters.session_id'));
        } else {
            $school->where('a.session_id', '=', -1);
        }


        if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
            $school->where('schools.state_lga_id', '=', $request->input('filters.lga'));
        }


        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $school->where('schools.school_category', '=', $request->input('filters.school_category'));
        }

        if ($request->has('filters.search') &&  !is_null($request->input('filters.search'))) {
            $school->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        // return $school->groupBy('schools.id')->orderby('schools.school_name')->get();
        // return response()->json(['status' => true, 'data' => $school->groupBy('schools.id')->orderby('schools.school_name')->paginate(20)]);

        $csvData = $this->generateCSV($school->groupBy('schools.id')->orderby('schools.school_name')->get());

        // Set the file name and headers
        $filename = 'data.csv';
        $headers = array(
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        );

        // Generate the response with the file and headers
        return Response::make($csvData, 200, $headers);
    }

    private function generateCSV($school)
    {
        $output = fopen('php://temp', 'w');
        // Write the header row
        fputcsv($output, [
            // $school->school_name . ' (' . $school->school_code . ') '
            'School Quota Information'
        ]);
        fputcsv($output, ['School Name', 'School Lg', 'Category', 'School Code', 'Quota', 'Placement', 'Available Space']); // Replace with your column names

        // Write the data rows
        foreach ($school as $item) {
            // return $item['school_name'];
            fputcsv($output, [
                // stu.lname + " " + stu.fname + " " + stu.mname
                $item['school_name'],
                $item['lga']['lganame'],
                $item['school_category'],
                $item['school_code'],
                $item['quota'],
                $item['tot_placed'],
                $item['quota'] - $item['tot_placed'],
            ]);
        }

        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        return $csvData;
    }

    public function GetInwardPlacementAnalytics(Request $request)
    {
        $data = [];

        // schools with quota
        $schoolQuota = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->where('school_type_id', '>', 1)
            ->where('session_id', $request->input('filters.session_id') ?? -1);


        $totPrimarySixStudent = Registration::join('schools', 'schools.id', 'registrations.school_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_descriptions.id', 'class_schools.class_description_id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->where(['class_programmes.classes_id' => 10, 'registrations.session_term_id' => getActiveSessionTerm()->id]);


        // get placement admission
        $adm = Admission::where('session_id', $request->input('filters.session_id') ?? -1)->where('apptype_id', 1)->first();
        $total_placed = ScreeningTestApplicantPlacement::join('schools', 'schools.id', 'screening_test_applicant_placements.prev_school_id')->where('admission_id', $adm->id ?? -1);

        // total available schools
        $allSchool = ScreeningTestApplicantPlacement::where('school_type_id', '>',  1)
            ->join('schools', 'schools.id', 'screening_test_applicant_placements.prev_school_id')
            ->groupBy('prev_school_id');

        if ($request->has('filters')) {
            if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
                $schoolQuota->where('state_lga_id', $request->input('filters.lga'));
                $totPrimarySixStudent->where('state_lga_id', $request->input('filters.lga'));
                $total_placed->where('state_lga_id', $request->input('filters.lga'));
                $allSchool->where('state_lga_id', $request->input('filters.lga'));
            }

            if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
                $schoolQuota->where('school_category', $request->input('filters.school_category'));
                $totPrimarySixStudent->where('school_category', $request->input('filters.school_category'));
                $total_placed->where('school_category', $request->input('filters.school_category'));
                $allSchool->where('school_category', $request->input('filters.school_category'));
            }

            if ($request->has('filters.search') && !empty($request->input('filters.search'))) {

                $schoolQuota->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $totPrimarySixStudent->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
                $total_placed->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });

                $allSchool->where(function ($where) use ($request) {
                    $where->where('school_name', 'like', '%' . $request->input('filters.search') . '%');
                    $where->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        $data = [
            "quota" => $schoolQuota->sum('quota'),
            "learners_percentage" => round(($total_placed->count() / $totPrimarySixStudent->count()) * 100),
            "learners" => $totPrimarySixStudent->count(),
            "learners_placed" => $total_placed->count(),
            "average_placed" => round($total_placed->count() / ($allSchool->count() > 0) ? $allSchool->count() : 1),
        ];

        return response()->json(['status' => true, 'data' => $data]);
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function inwardPlacementListBySchools(Request $request)
    {
        $school = School::join('screening_test_applicant_placements as stap', 'stap.school_placed', 'schools.id')
            ->join('admissions as a', 'stap.admission_id', 'a.id')
            ->leftJoin('placement_quotas as pq', function ($l_join) {
                $l_join->on('schools.id', '=', 'pq.school_id')
                    ->on('pq.session_id', '=', 'a.session_id');
            })
            // ->select('schools.*', 'pq.quota')
            ->select(DB::raw("schools.*, pq.quota, stap.admission_id, a.session_id,  SUM(CASE WHEN stap.user_id IS NOT NULL THEN 1 ELSE 0 END) AS tot_placed"))
            ->where('schools.school_type_id', '!=', 1);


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

        if ($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal') {
            $school->where('schools.state_lga_id', $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters.session_id') && $request->input('filters.session_id') > 0) {
            $school->where('a.session_id', '=', $request->input('filters.session_id'));
        } else {
            $school->where('a.session_id', '=', -1);
        }


        if ($request->has('filters.lga') && $request->input('filters.lga') > 0) {
            $school->where('schools.state_lga_id', '=', $request->input('filters.lga'));
        }


        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $school->where('schools.school_category', '=', $request->input('filters.school_category'));
        }

        if ($request->has('filters.search') &&  !is_null($request->input('filters.search'))) {
            $school->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $data = [];
        if (request()->fetch_type == 'non-paginated')
            $data = $school->groupBy('schools.id')->orderby('schools.school_name')->get();
        else
            $data = $school->groupBy('schools.id')->orderby('schools.school_name')->paginate(20);

        return response()->json(['status' => true, 'data' => $data]);
    }



    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function getLearnersPlacementToSchool(Request $request)
    {
        $student = ScreeningTestApplicantPlacement::where('school_placed', $request->input('filters.school_placed'))
            ->whereHas('admission', function ($query) use ($request) {
                $query->where('session_id', $request->input('filters.session_id'));
            })
            ->whereHas('user', function ($query) use ($request) {
                if ($request->has('filters.sex') && !empty($request->input('filters.sex'))) {
                    $query->where('sex', $request->input('filters.sex'));
                }

                if ($request->has('filters.search') &&  !is_null($request->input('filters.search'))) {
                    $query->where(function ($query) use ($request) {
                        $query->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            });

        return response()->json(['status' => true, 'data' => $student->paginate(20)]);
    }

    public function withdraw_student(Request $request)
    {
        $var =  ScreeningTestApplicantPlacement::where('id', $request->input('id'))->first();

        $messg = auth()->user()->fname . auth()->user()->lname . " Performed a Withdraw applicant action on applicant with form number " . $var->form_number;
        $var->delete();

        activity()->log($messg);

        return response()->json(['status' => true, 'data' => "Updated successfully"]);
    }


    /**
     * Undocumented function
     * this function get total registered
     * learner for a a perticular term
     * and update placement quota
     *
     * @return void
     */
    public function updatePublicPrimarySchoolQuota(Request $request, $admission_id)
    {
        // return $admission_id;
        $adm = Admission::without(['admissionSchoolCutoff'])->where('id', $admission_id)->first();
        // $sessionTermId = $adm->reg_session_term;
        // insert primary 6 student in the placement quota table

        $totPrimarySchool = DB::select("SELECT schools.id, COUNT(r.user_id) as studentCount FROM `registrations` r
                    JOIN schools  on r.school_id = schools.id
                    JOIN class_schools as cs ON cs.id = r.class_school_id
                    JOIN class_descriptions as cd ON cd.id = cs.class_description_id
                    JOIN class_programmes as cp ON cp.id = cd.class_programme_id
                    WHERE school_category IN ('public', 'aprivate', 'uprivate')
                    AND cp.classes_id = 10 AND school_type_id = 1 AND r.session_term_id = ?
                    GROUP BY r.school_id", [$adm->reg_session_term]);
        // GROUP BY r.school_id", [$adm->reg_session_term - 1]);
        foreach ($totPrimarySchool as  $value) {
            PlacementQuota::updateOrCreate(['school_id' => $value->id,  'session_id' => $adm->session_id], ['quota' => $value->studentCount]);
        }
        $messg = auth()->user()->fname . auth()->user()->lname . " Performed an update applicant action on school quota";

        activity()->log($messg);
        return response()->json(['status' => true, 'message' => "Operation successful"]);
    }
}
