<?php

namespace App\Http\Controllers\Placements;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PlacementController;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\ClassSchool;
use Illuminate\Http\Request;
use App\Models\Placement;
use App\Models\PlacementQuota;
use App\Models\Registration;
use App\Models\School;
use App\Models\ScreeningTestApplicant;
use App\Models\ScreeningTestApplicantPlacement;
use App\Models\User;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\StudentPlacement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class ClientController extends Controller
{
    public function client_index()
    {
        return Inertia::render("Placement/Client/Index");
    }

    public function client_index_for_normal_placement()
    {
        return Inertia::render("Placement/Client/Index2");
    }

    public function student_index()
    {
        return Inertia::render("Placement/Client/Student");
    }

    public function  student_info(Request $request)
    {
        $session = $request->filters['ses_id'] ? $request->filters['ses_id'] : getActiveSessionTerm()->session_id;
        $adm = Admission::without(['admissionSchoolCutoff'])
            ->where('session_id', $session)
            ->where('apptype_id', 5)
            ->first();
        if (empty($adm)) {
            return false;
        }

        $data = Registration::with([
            'school.cachment_areas.school.placementQuotas',
            'school.cachment_areas.school' => function ($query) {
                $query->withCount('studentPlacementSecondary');
            },
            'user.studentPlacement.secondarySchool.placementQuotas',
            'user.studentPlacement.secondarySchool.cachment_areas',
            'user.studentPlacement.secondarySchool' => function ($query) use ($adm) {
                $query->withCount(['studentPlacementSecondary' => function ($where) use ($adm) {
                    $where->where('admission_id', $adm->id);
                }]);
            },
            'school.studentPlacement',
            'school.placementQuotas'
        ])
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('session_terms', 'session_terms.id', 'registrations.session_term_id')
            ->join('screening_test_applicant_placements', function ($join) use ($adm) {
                $join->on('screening_test_applicant_placements.user_id', 'registrations.user_id')
                    ->where('screening_test_applicant_placements.admission_id', $adm->id);
            })
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name as class_name', 'cd.name as class_desc_name', 'registrations.*')
            ->where([
                'c.id' => 10,
                'session_terms.term_id' => 3,
                'registrations.user_id' => request()->user()->id,
            ]);
        if ($data->first()) {
            $myData = $data->first();
        } else {
            $myData = false;
        }
        return response()->json($myData, 200);
    }

    public function  all_students(Request $request)
    {
        $admissionSession = new PlacementController;
        $admissionSession = $admissionSession->get_active_placement_admission($request)->session_id ?? null;

        if ($admissionSession == null) return response('Admission is not active', 405);

        $data = Registration::with([
            'school.cachment_areas.school.placementQuotas',
            'school.cachment_areas.school' => function ($query) {
                $query->withCount('studentPlacementSecondary');
            },
            'user.studentPlacement.secondarySchool.placementQuotas',
            'user.studentPlacement.secondarySchool.cachment_areas',
            'user.studentPlacement.secondarySchool' => function ($query) use ($admissionSession) {
                $query->withCount(['studentPlacementSecondary' => function ($where) use ($admissionSession) {
                    $where->where('session_id', $admissionSession);
                }]);
            },
            'school.studentPlacement',
            'school.placementQuotas'
        ])
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('session_terms', 'session_terms.id', 'registrations.session_term_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name as class_name', 'cd.name as class_desc_name', 'registrations.*')
            ->where([
                'c.id' => 10,
                'session_terms.term_id' => 3
            ]);

        // return $data->get();

        if ($request->has("single_user")) {
            $data->where([
                'registrations.user_id' => $request->user_id,
                'registrations.school_id' => $request->school_id,
            ]);

            return $data->first();
        }

        $data->where('registrations.school_id', $request->user()->teacher->school_id);



        if ($request->has('filters')) {
            // if (!is_null($request->input('filters.lga'))) {
            //     $data->where('state_lga_id', $request->input('filters.lga'));
            // }

            // if (!is_null($request->input('filters.school_type_id'))) {
            //     $data->where('school_type_id', $request->input('filters.school_type_id'));
            // }

            // if (!is_null($request->input('filters.school_category'))) {
            //     $data->where('school_category', $request->input('filters.school_category'));
            // }

            // if ($request->input("filters.ses_id") != null) {
            //     $data->where('session_terms.session_id', $request->input('filters.ses_id'));
            // }

            if (!is_null($request->input('filters.search'))) {
                $data->whereHas('user', function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $analytics = [
            "male" => 0,
            "female" => 0,
            "public" => 0,
            "private" => 0,
            "total" => $data->count(),
        ];

        foreach ($data->get()->toArray() as $key => $value) {

            if ($value['user'] && $value['user']['sex'] == 'male')
                $analytics['male']++;
            if ($value['user'] && $value['user']['sex'] == 'female')
                $analytics['female']++;
            // if($value['secondary_school'] && $value['secondary_school']['school_category'] == 'public')
            //     $analytics['public'] ++;
            // if($value['secondary_school'] && $value['secondary_school']['school_category'] == 'private')
            //     $analytics['private'] ++;
        }

        return response()->json(["analytics" => $analytics, "data" => $data->groupBy("user_id")->paginate(40)], 200);

        // return response()->json($data->groupBy("user_id")->paginate(40), 200);
    }

    public function  all_placed_students(Request $request)
    {
        $schid = $request->user()->teacher->school_id;

        $data =  ScreeningTestApplicantPlacement::join('users', 'users.id', 'screening_test_applicant_placements.user_id')
            ->join('screening_test_applicants as a', 'a.user_id', 'users.id')
            ->join('admissions as ad', function ($join) {
                $join->on('a.admission_id', '=', 'ad.id');
            })
            ->leftJoin('schools as s', 's.id', 'screening_test_applicant_placements.school_placed')
            ->leftJoin('schools as ps', 'ps.id', 'screening_test_applicant_placements.prev_school_id')
            ->leftJoin('school_types as st', 'st.id', 'ps.school_type_id')
            ->leftJoin('class_schools as cs', 'cs.id', 'screening_test_applicant_placements.class_school_id')
            ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
            ->select(
                "users.*",
                "screening_test_applicant_placements.*",
                "st.*",
                "c.*",
                "s.school_name as sec_school_name",
                "s.school_code as sec_school_code",
                "s.school_logo as sec_school_logo",
                "a.ce_score",
                "ps.school_name as pry_school_name",
                "ps.school_code as pry_school_code",
                "ps.school_logo as pry_school_logo",
                "cd.name as class_desc_name"
            )
            ->where('a.admitted_school_id', $schid)
            ->where('ad.apptype_id', 1)
            ->where('a.form_submit_status', 'completed');


        if ($request->has('filters')) {

            if ($request->input("filters.ses_id") != null) {
                $data->where('ad.session_id', $request->input('filters.ses_id'));
            }


            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($q) use ($request) {
                    $q->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('a.form_number', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
            if (!is_null($request->input('filters.status'))) {
                if ($request->input('filters.status') == 'placed') {
                    $data->where('screening_test_applicant_placements.class_school_id', '!=', null);
                } else {
                    $data->where('screening_test_applicant_placements.class_school_id', '=', null);
                }
            }
        }

        return $data->orderBy('lname', 'asc')->paginate(40);
    }



    public function fetchPlacementAnalytics(Request $request)
    {
        $schid = $request->user()->teacher->school_id;

        if ($request->user()->teacher->school->is_model == 'yes') {

            $data =  StudentPlacement::join('users', 'users.id', 'student_placements.user_id')
                ->join('applicants as a', 'a.learner_id', 'users.userid')
                ->join('admissions as ad', function ($join) {
                    $join->on('a.admission_id', '=', 'ad.id')
                        ->on('student_placements.session_id', '=', 'ad.session_id');
                })
                ->join('schools as s', 's.id', 'student_placements.school_placed')
                ->join('schools as ps', 'ps.id', 'student_placements.primary_school_id')
                ->join('school_types as st', 'st.id', 'ps.school_type_id')
                ->leftJoin('class_schools as cs', 'cs.id', 'student_placements.class_school_id')
                ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
                ->select(
                    "users.*",
                    "student_placements.*",
                    "st.*",
                    "c.*",
                    "s.school_name as sec_school_name",
                    "s.school_code as sec_school_code",
                    "s.school_logo as sec_school_logo",
                    "ps.school_name as pry_school_name",
                    "ps.school_code as pry_school_code",
                    "ps.school_logo as pry_school_logo",
                    "ps.school_category",
                    "cd.name as class_desc_name"
                )
                ->where('student_placements.school_placed', $schid)
                ->where('ad.apptype_id', 1)
                ->where('a.form_submit_status', 'completed');

            if ($request->has('filters')) {

                if ($request->input("filters.ses_id") != null) {
                    $data->where('student_placements.session_id', $request->input('filters.ses_id'));
                }

                // if (!is_null($request->input('filters.search'))) {
                //     $data->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                // }
                if (!is_null($request->input('filters.search'))) {
                    $data->where(function ($q) use ($request) {
                        $q->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('a.form_number', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            }
        } else {
            $data =  StudentPlacement::join('users', 'users.id', 'student_placements.user_id')
                ->join('schools as s', 's.id', 'student_placements.school_placed')
                ->join('schools as ps', 'ps.id', 'student_placements.primary_school_id')
                ->join('school_types as st', 'st.id', 'ps.school_type_id')
                ->leftJoin('class_schools as cs', 'cs.id', 'student_placements.class_school_id')
                ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
                ->select(
                    "users.*",
                    "student_placements.*",
                    "st.*",
                    "c.*",
                    "s.school_name as sec_school_name",
                    "s.school_code as sec_school_code",
                    "s.school_logo as sec_school_logo",
                    "ps.school_name as pry_school_name",
                    "ps.school_code as pry_school_code",
                    "ps.school_logo as pry_school_logo",
                    "ps.school_category",
                    "cd.name as class_desc_name"
                )
                ->where('student_placements.school_placed', $schid);
            if ($request->has('filters')) {

                if ($request->input("filters.ses_id") != null) {
                    $data->where('session_id', $request->input('filters.ses_id'));
                }

                // if (!is_null($request->input('filters.search'))) {
                //     $data->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orderBy('lname', 'asc');
                // }

                if (!is_null($request->input('filters.search'))) {
                    $data->where(function ($q) use ($request) {
                        $q->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('a.form_number', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            }
        }



        $analytics = [
            "male" => 0,
            "female" => 0,
            "public" => 0,
            "private" => 0,
            "placed" => 0,
            "unplaced" => 0,
            "total" => $data->count(),
        ];

        foreach ($data->get()->toArray() as $key => $value) {

            if ($value['user'] && $value['sex'] == 'male')
                $analytics['male']++;
            if ($value['user'] && $value['sex'] == 'female')
                $analytics['female']++;
            if ($value['school_category'] == 'public')
                $analytics['public']++;
            if ($value['school_category'] == 'private')
                $analytics['private']++;
            if ($value['class_school_id'] > 0)
                $analytics['placed']++;
            if ($value['class_school_id'] == "" || $value['class_school_id']  < 1)
                $analytics['unplaced']++;
        }

        return $analytics;
    }

    public function  getSchoolCutoff(Request $request)
    {
        // dd($request->all());
        $adm = Admission::where(['session_id' => $request->filters['ses_id'] ?? 8, 'apptype_id' => '1'])->first();
        $data = School::join('admission_school_cut_offs', 'admission_school_cut_offs.school_id', 'schools.id')
            ->where('schools.id', $request->user()->teacher->school_id);


        if ($request->has('filters')) {
            if ($request->input("filters.ses_id") != null) {
                $data->where('admission_id', $adm->id);
            }
        }

        return response()->json($data->first(), 200);
    }

    public function create(Request $request)
    {

        $studentPlacement = StudentPlacement::updateOrCreate(
            [
                'session_id' => $request->admission_session,
                'user_id' => $request->user_id
            ],
            [
                'registration_b4_placemen' => 5,
                'primary_school_id' => $request->primary_school_id,
                'school_placed' => $request->school_placed
            ]
        );
        // Insert user records to db using first or new

        // $studentPlacement->user_id = $request->user_id;
        // $studentPlacement->primary_school_id = ;
        // $studentPlacement->session_id = $request->admission_session;
        // $studentPlacement->school_placed = $request->school_placed;


        if ($studentPlacement->save()) return response()->json('Student Placed successfully', 200);
        return response()->json('Something went wrong', 400);
    }

    public function remove_student_placement(Request $request)
    {
        try {
            $removeData = StudentPlacement::where([
                'user_id' => $request->user_id,
                'primary_school_id' => $request->pry_sch_id,
                'school_placed' => $request->placement_sch_id,
                'session_id' => $request->admission_session
            ])->delete();

            if ($removeData) return response()->json('Action successful', 200);
            return response()->json('Action not successful', 405);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function get_jss1_classes(Request $request, $school_id)
    {
        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id')
            // ->where('c.id', '=', 11, )
            ->whereIn('c.id', [11, 17, 18, 19])
            ->where('class_schools.school_id', $school_id);

        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function add_to_class(Request $request, $school_id)
    {
        //  dd($request->all());
        if (empty($request->userid)) {
            $generateLearnerId = generate_number(Student::join('sessions as ss', 'ss.id', 'students.entry_session_id')->where(['user_id' => $request->user_id])->first());
        }

        $session_term_id = SessionTerm::where(['session_id' => $request->session_id, 'term_id' => 1])->first()->id;

        Student::where('user_id', $request->user_id)->update([
            'school_id'  => $school_id
        ]);

        Registration::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'session_term_id' => $session_term_id
            ],
            [
                'school_id' => $school_id,
                'class_school_id' => $request->class_school_id,
            ]
        );



        StudentPlacement::updateOrCreate(
            ['user_id' => $request->user_id, 'session_id' => $request->session_id],
            [
                'school_placed' => $school_id,
                'class_school_id' => $request->class_school_id,
            ]
        );
        return true;
    }




    public function all_ce_applicants(Request $request)
    {
        $cut_off = $request->filters['cut_off_mark'];
        $ses_id = $request->filters['ses_id'];
        $sch_id = auth()->user()->teacher->school_id;

        $query = Applicant::join('admissions', 'applicants.admission_id', 'admissions.id')
            ->leftJoin('users', 'applicants.learner_id', 'users.userid')
            ->select('applicants.*', 'admissions.admission_name', 'admissions.session_id', 'users.userid')
            ->where([
                'applicants.sch_choice_one' => $sch_id,
                'admissions.session_id' => $ses_id,
                'applicants.form_submit_status' => 'completed',
                'admissions.apptype_id' => 1,
            ])->where(
                'applicants.ce_score',
                '>=',
                DB::raw($cut_off)
            );
        if (isset($request->filters['status'])) {
            if ($request->filters['status'] == 'admitted') {
                $query->where('applicants.admitted_school_id', '!=', null);
            } else {
                $query->where('applicants.admitted_school_id', '=', null);
            }
        }



        if (!is_null($request->input('filters.search'))) {
            $query->where(function ($q) use ($request) {
                $q->orWhere('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('applicants.lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('applicants.mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('applicants.fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('applicants.form_number', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        ///////////////////////////////////////////////////////////////////////

        $query2 = Applicant::join('admissions', 'applicants.admission_id', 'admissions.id')
            ->join('users', 'applicants.learner_id', 'users.userid')
            ->where([
                'applicants.sch_choice_one' => $sch_id,
                'admissions.session_id' => $ses_id,
                'applicants.form_submit_status' => 'completed',
                'admissions.apptype_id' => 1,
            ])->where(
                'applicants.ce_score',
                '>=',
                DB::raw($cut_off)
            );
        if (isset($request->filters['status'])) {
            if ($request->filters['status'] == 'admitted') {
                $query2->where('applicants.admitted_school_id', '!=', null);
            } else {
                $query2->where('applicants.admitted_school_id', '=', null);
            }
        }



        if (!is_null($request->input('filters.search'))) {
            $query2->where(function ($q2) use ($request) {
                $q2->orWhere('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('applicants.lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('applicants.mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('applicants.fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('applicants.form_number', 'like', '%' . $request->input('filters.search') . '%');
            });
        }




        $result = [
            'status' => true,
            'analysis' =>  $query2->select(DB::raw("
                                                SUM(CASE WHEN applicants.prev_sch_category = 'public' THEN 1 ELSE 0 END) AS total_public,
                                                SUM(CASE WHEN applicants.prev_sch_category = 'private' THEN 1 ELSE 0 END ) AS total_private,
                                                SUM(CASE WHEN users.sex = 'male' THEN 1 ELSE 0 END ) AS total_male,
                                                SUM(CASE WHEN users.sex = 'female' THEN 1 ELSE 0 END ) AS total_female,
                                                SUM(CASE WHEN applicants.id IS NOT NULL THEN 1 ELSE 0 END ) AS total_app,
                                                SUM(CASE WHEN applicants.admitted_school_id IS NOT NULL THEN 1 ELSE 0 END) AS total_admitted,
                                                SUM(CASE WHEN applicants.admitted_school_id IS  NULL THEN 1 ELSE 0 END) AS total_not_admitted"))->first(),
            'data' => $query->groupBy('applicants.learner_id')->orderBy('users.lname', 'asc')->paginate(20),
        ];

        return response()->json($result);
    }


    public function admitToMySch(Request $request)
    {
        // dd(empty($request->data['learner_id']));
        $sch_id = auth()->user()->teacher->school_id;

        if (empty($request->data['learner_id'])) {
            $instantiateRequest = new Request([
                "lname" => $request->data["lname"],
                "fname" => $request->data["fname"],
                "mname" => $request->data["mname"],
                "sex" => $request->data["gender"],
                "applicant_id" => $request->data['id'],
                "school_id" => $sch_id,
                "dob" => $request->data["dob"],
                "lga_id" => $request->data["lga_id"],
                "image" => $request->data['image'],
                "session_id" => $request->data['session_id']

            ]);
            //    dd($request->all());
            $result = $this->create_student($instantiateRequest);
        }


        DB::transaction(function () use ($request, $sch_id) {
            $updateApplicant = Applicant::join('admissions', 'admissions.id', 'applicants.admission_id')
                ->where(['applicants.id' => $request->data['id'], 'admissions.session_id' => $request->data['session_id']])->select('applicants.id', 'applicants.learner_id')->first();

            Applicant::where('id', $updateApplicant->id)->update(['admitted_school_id' => $sch_id, 'sch_choice_one' => $sch_id, 'sch_choice_two' => $sch_id, 'is_accepted' => 'yes']);

            $user = User::where('userid', $updateApplicant->learner_id)->firstOrFail();

            $updatePlacement = StudentPlacement::updateOrCreate(
                ['user_id' => $user->id, 'session_id' => $request->data['session_id']],
                [
                    'registration_b4_placement' => 3,
                    'school_placed' => $sch_id,
                    'primary_school_id' => empty($request->data['prev_sch_id']) ? $sch_id : $request->data['prev_sch_id']
                ]
            );
        });


        return response()->json(['message' => 'Student is  Admitted', 'status' => 200]);
    }



    private static function create_student(Request $request)
    {

        $request->validate([
            // 'student_id' => 'required',
            'lname' => 'required',
            'fname' => 'required',
            // 'mname' => 'required',
            'sex' => 'required',
            'school_id' => 'required',
            // 'image' => 'required',
            'dob' => 'required'
        ]);

        $checkCreds = User::where([
            'lname' => $request->lname,
            'fname' => $request->fname,
            'mname' => $request->mname,
            'sex' => $request->sex,
            'dob' => $request->dob
        ])->count();

        if ($checkCreds > 0) {
            return response()->json(['message' => "(Surname)  (Firstname) (Sex) (dob) already exist"], 209);
        }

        $path = 'avatars/students/'; //   define the file storage path to store the file

        DB::transaction(function () use ($request, $path) {
            $user = User::create([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'sex' => $request->sex,
                'dob' => $request->dob,
                'lga_id' => $request->lga_id,
                'image' => $request->image,
                'password' => Hash::make('12345678'),
                'user_type_id' => 4,
                'email_verified_at' => now(),
            ]);

            $student = Student::create([
                'user_id' => $user->id,
                'school_id' => $request->school_id,
                'entry_session_id' => $request->session_id
            ]);


            $generateLearnerId = generate_number($student::join('sessions as ss', 'ss.id', 'students.entry_session_id')->where(['user_id' => $user->id, 'school_id' => $request->school_id])->first());

            $userLearnerId = User::where('id', $user->id)->firstOrFail();

            // $userLearnerId->image = $request->image ?? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";
            $applicant = Applicant::where('id', $request->applicant_id)->update([
                'learner_id' => $userLearnerId->userid
            ]);
            // $userLearnerId->save();
            // activity()
            // ->on($student)->log('Created a student');
        });


        return response()->json(['status' => true, 'data' => "Student created"]);
    }

    public function all_flagship_students(Request $request)
    {
        $ses_id = $request->filters['ses_id'] ?? 8;
        $sch_id = auth()->user()->teacher->school_id;

        $placed_students = StudentPlacement::join('users', 'student_placements.user_id', 'users.id')
            // ->Join('applicants as a', 'a.learner_id', 'users.userid')
            ->where([
                'student_placements.session_id' => $ses_id,
                'student_placements.school_placed' => $sch_id,
                'student_placements.registration_b4_placement' => 5
            ]);

        if (!is_null($request->input('filters.search'))) {
            $placed_students->where(function ($q) use ($request) {
                $q->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        if (isset($request->filters['status'])) {
            if (!is_null($request->filters['status'])) {
                if ($request->filters['status'] == 'placed') {
                    $placed_students->where('student_placements.class_school_id', '!=', null);
                } else {
                    $placed_students->where('student_placements.class_school_id', '=', null);
                }
            }
        }
        // $placed_students;
        return response()->json([
            'status' => true,
            'data' => $placed_students->groupBy('student_placements.user_id')->orderBy('users.lname', 'asc')->paginate(20)
        ]);
    }

    public function fetch_ce_applicant_analytics(Request $request)
    {
        $schid = $request->user()->teacher->school_id;
        $cut_off = $request->filters['cut_off_mark'];
        if ($request->user()->teacher->school->is_model == 'yes') {

            $data =  StudentPlacement::join('users', 'users.id', 'student_placements.user_id')
                ->join('applicants as a', 'a.learner_id', 'users.userid')
                ->join('admissions as ad', function ($join) {
                    $join->on('a.admission_id', '=', 'ad.id')
                        ->on('student_placements.session_id', '=', 'ad.session_id');
                })
                ->join('schools as s', 's.id', 'student_placements.school_placed')
                ->join('schools as ps', 'ps.id', 'student_placements.primary_school_id')
                ->join('school_types as st', 'st.id', 'ps.school_type_id')
                ->leftJoin('class_schools as cs', 'cs.id', 'student_placements.class_school_id')
                ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
                ->select(
                    "users.*",
                    "student_placements.*",
                    "st.*",
                    "c.*",
                    "s.school_name as sec_school_name",
                    "s.school_code as sec_school_code",
                    "s.school_logo as sec_school_logo",
                    "ps.school_name as pry_school_name",
                    "ps.school_code as pry_school_code",
                    "ps.school_logo as pry_school_logo",
                    "ps.school_category",
                    "cd.name as class_desc_name"
                )
                ->where('student_placements.school_placed', $schid)
                ->where('ad.apptype_id', 1)
                ->where([
                    'a.form_submit_status' => 'completed',
                    'a.sch_choice_one' => $schid,
                ])
                ->where('a.ce_score', '>=', DB::raw($cut_off));


            if ($request->has('filters')) {

                if ($request->input("filters.ses_id") != null) {
                    $data->where([
                        'student_placements.session_id' => $request->input('filters.ses_id'),
                        'ad.session_id' => $request->input('filters.ses_id')
                    ]);
                }

                if (!is_null($request->input('filters.search'))) {
                    $data->where(function ($q) use ($request) {
                        $q->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('a.form_number', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            }
        } else {
            $data =  StudentPlacement::join('users', 'users.id', 'student_placements.user_id')
                ->join('schools as s', 's.id', 'student_placements.school_placed')
                ->join('schools as ps', 'ps.id', 'student_placements.primary_school_id')
                ->join('school_types as st', 'st.id', 'ps.school_type_id')
                ->leftJoin('class_schools as cs', 'cs.id', 'student_placements.class_school_id')
                ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
                ->select(
                    "users.*",
                    "student_placements.*",
                    "st.*",
                    "c.*",
                    "s.school_name as sec_school_name",
                    "s.school_code as sec_school_code",
                    "s.school_logo as sec_school_logo",
                    "ps.school_name as pry_school_name",
                    "ps.school_code as pry_school_code",
                    "ps.school_logo as pry_school_logo",
                    "ps.school_category",
                    "cd.name as class_desc_name"
                )
                ->where('student_placements.school_placed', $schid);
            if ($request->has('filters')) {

                if ($request->input("filters.ses_id") != null) {
                    $data->where('session_id', $request->input('filters.ses_id'));
                }

                // if (!is_null($request->input('filters.search'))) {
                //     $data->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orderBy('lname', 'asc');
                // }

                if (!is_null($request->input('filters.search'))) {
                    $data->where(function ($q) use ($request) {
                        $q->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('a.form_number', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            }
        }



        $analytics = [
            "male" => 0,
            "female" => 0,
            "public" => 0,
            "private" => 0,
            "total" => $data->count(),
        ];

        foreach ($data->get()->toArray() as $key => $value) {

            if ($value['user'] && $value['sex'] == 'male')
                $analytics['male']++;
            if ($value['user'] && $value['sex'] == 'female')
                $analytics['female']++;
            if ($value['school_category'] == 'public')
                $analytics['public']++;
            if ($value['school_category'] == 'private')
                $analytics['private']++;
        }

        return $analytics;
    }
    public function fetch_direct_placement_analytics(Request $request)
    {
        $schid = $request->user()->teacher->school_id;
        if ($request->user()->teacher->school->is_model == 'yes') {

            $data =  StudentPlacement::join('users', 'users.id', 'student_placements.user_id')
                ->join('applicants as a', 'a.learner_id', 'users.userid')
                ->join('admissions as ad', function ($join) {
                    $join->on('a.admission_id', '=', 'ad.id')
                        ->on('student_placements.session_id', '=', 'ad.session_id');
                })
                ->join('schools as s', 's.id', 'student_placements.school_placed')
                ->join('schools as ps', 'ps.id', 'student_placements.primary_school_id')
                ->join('school_types as st', 'st.id', 'ps.school_type_id')
                ->leftJoin('class_schools as cs', 'cs.id', 'student_placements.class_school_id')
                ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
                ->select(
                    "users.*",
                    "student_placements.*",
                    "st.*",
                    "c.*",
                    "s.school_name as sec_school_name",
                    "s.school_code as sec_school_code",
                    "s.school_logo as sec_school_logo",
                    "ps.school_name as pry_school_name",
                    "ps.school_code as pry_school_code",
                    "ps.school_logo as pry_school_logo",
                    "ps.school_category",
                    "cd.name as class_desc_name"
                )
                ->where([
                    'student_placements.school_placed' => $schid,
                    'student_placements.registration_b4_placement' => 5
                ])
                ->where('ad.apptype_id', 1)
                ->where([
                    'a.form_submit_status' => 'completed',
                    'a.sch_choice_one' => $schid,
                ]);

            if ($request->has('filters')) {

                if ($request->input("filters.ses_id") != null) {
                    $data->where([
                        'student_placements.session_id' => $request->input('filters.ses_id'),
                        'ad.session_id' => $request->input('filters.ses_id')
                    ]);
                }

                if (!is_null($request->input('filters.search'))) {
                    $data->where(function ($q) use ($request) {
                        $q->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('a.form_number', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            }
        } else {
            $data =  StudentPlacement::join('users', 'users.id', 'student_placements.user_id')
                ->join('schools as s', 's.id', 'student_placements.school_placed')
                ->join('schools as ps', 'ps.id', 'student_placements.primary_school_id')
                ->join('school_types as st', 'st.id', 'ps.school_type_id')
                ->leftJoin('class_schools as cs', 'cs.id', 'student_placements.class_school_id')
                ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
                ->select(
                    "users.*",
                    "student_placements.*",
                    "st.*",
                    "c.*",
                    "s.school_name as sec_school_name",
                    "s.school_code as sec_school_code",
                    "s.school_logo as sec_school_logo",
                    "ps.school_name as pry_school_name",
                    "ps.school_code as pry_school_code",
                    "ps.school_logo as pry_school_logo",
                    "ps.school_category",
                    "cd.name as class_desc_name"
                )
                ->where('student_placements.school_placed', $schid);
            if ($request->has('filters')) {

                if ($request->input("filters.ses_id") != null) {
                    $data->where('session_id', $request->input('filters.ses_id'));
                }

                // if (!is_null($request->input('filters.search'))) {
                //     $data->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%')
                //         ->orderBy('lname', 'asc');
                // }

                if (!is_null($request->input('filters.search'))) {
                    $data->where(function ($q) use ($request) {
                        $q->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('a.form_number', 'like', '%' . $request->input('filters.search') . '%');
                    });
                }
            }
        }



        $analytics = [
            "male" => 0,
            "female" => 0,
            "public" => 0,
            "private" => 0,
            "total" => $data->count(),
        ];

        foreach ($data->get()->toArray() as $key => $value) {

            if ($value['user'] && $value['sex'] == 'male')
                $analytics['male']++;
            if ($value['user'] && $value['sex'] == 'female')
                $analytics['female']++;
            if ($value['school_category'] == 'public')
                $analytics['public']++;
            if ($value['school_category'] == 'private')
                $analytics['private']++;
        }

        return $analytics;
    }
}
