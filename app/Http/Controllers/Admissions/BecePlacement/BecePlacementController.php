<?php

namespace App\Http\Controllers\Admissions\BecePlacement;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PlacementController;
use App\Models\Admission;
use App\Models\Bece;
use App\Models\NewBece;
use App\Models\BecePlacement;
use App\Models\ClassSchool;
use App\Models\Registration;
use App\Models\School;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\StudentBecePlacement;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BecePlacementController extends Controller
{
    public function bece_placement_landpage()
    {
        return Inertia::render('Admission/Admin/Bece/Placement/landpage');
    }
    public function index()
    {
        return Inertia::render('Admission/Admin/Bece/Placement/Cachment/index');
    }

    public function place_to()
    {
        return Inertia::render('Admission/Admin/Bece/Placement/Client/Index');
    }

    public function sch_placement_list()
    {
        return Inertia::render('Admission/Admin/Bece/Placement/Client/PlaceAllocatedStudents/Index');
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function show(Request $request)
    {
        // ->where('school_category','public')
        $data = School::with('bece_cachment_areas.school')->whereIn('school_type_id', [2, 4])
            ->where('school_category', 'public');

        if ($request->has("filters")) {
            if ($request->input("filters.search") != null) {
                $data->where('school_name', 'LIKE', '%' . $request->input("filters.search") . '%');
            }
            if ($request->input("filters.lga") != null) {
                $data->where('state_lga_id', $request->input("filters.lga"));
            }
            // if ($request->input("filters.school_category") != null) {
            //     $data->where('school_category', $request->input("filters.school_category"));
            // }
        }
        $data = $data->orderBy('schools.school_name', 'asc')->paginate(40);
        // return  $data[0];

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function secondary_schs(Request $request)
    {
        return response(
            School::whereIn('school_type_id', [3, 4])
                ->where(['school_category' => 'public', 'state_lga_id' => $request->lgaid])
                ->get(),
            200
        );
    }

    public function create(Request $request)
    {

        $school = School::where(['id' => $request->from_school])->first();
        $ids = array_column($request->sec_schools_ids, "id");
        $schoolNames = $this->catchmentAreasSchools($ids);
        $messg = auth()->user()->fname . auth()->user()->lname . " Added cachment areas for  " . $school->school_name . ". Cachment Schools :" . $schoolNames;

        foreach ($request->sec_schools_ids as $key => $value) {

            $data = BecePlacement::updateOrCreate(
                ['id' => $value["placement_id"]],
                ['from_sch_id' => $request->from_school, "to_sch_id" => $value["id"]]
            );
        }
        activity()
            ->withProperties([
                'name' => auth()->user()->fname . auth()->user()->lname,
                'school_name' => $school->school_name,
                'Cachment Schools' => $schoolNames
            ])
            ->log($messg);
        return response('Action successful', 200);
    }
    public function catchmentAreasSchools($data = [])
    {
        $school = array_column(School::whereIn('id', $data)->select("school_name")->get()->toArray(), "school_name");
        return implode(",", $school);
    }


    public function  all_students(Request $request)
    {
        try {



            $admissionId = Admission::where(['session_id' => $request->filters["ses_id"], 'apptype_id' => 2])->first();

            $admissionId = $admissionId->id ?? null;
            if ($admissionId == null) return response('No record found!!!', 405);



            $data = NewBece::with('bece_result')->where(['admission_id' => $admissionId, 'prev_sch_id' => auth()->user()->teacher->school_id])
                ->join('users', 'users.id', 'new_beces.user_id')
                ->join('bece_placement', 'new_beces.prev_sch_id', 'bece_placement.from_sch_id')
                ->join('schools as s', 's.id', 'bece_placement.to_sch_id')
                ->join('state_lgas', 'state_lgas.id', 's.state_lga_id')
                ->join('school_types', 'school_types.id', 's.school_type_id')
                //    ->leftJoin('student_bece_placements as sbp','sbp.user_id','users.id')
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
                    'users.id as logged_user_id',
                    'new_beces.applicant_number',
                    'new_beces.id as bece_id',
                    'new_beces.applicant_number',
                    'new_beces.admitted_school_id',
                    's.id as snr_sch_id',
                    's.school_name',
                    's.school_logo',
                    's.school_code',
                    's.school_category',
                    'bece_placement.from_sch_id as current_sch_id',
                    'school_types.type',
                    'state_lgas.*'
                );
            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($where) use ($request) {
                    $where->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('new_beces.applicant_number', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%');
                });
            }

            $data = $data->where('remarks', 'pass')->orderBy('users.lname')->paginate(40);

            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }


    /**
     * Undocumented function
     *
     * @param Request $request
     * @return void
     */
    public function get_active_placement_admission(Request $request)
    {
        $admission = Admission::join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')
            ->where('apptype_id', 2)
            ->where('admissions.status', 'active')
            ->where('admissions.apply_status', 'active')
            ->select('*', 'admissions.id as admission_id')
            ->groupBy('admissions.id')
            ->first();

        return $admission;
    }

    public function placement_status($learner_id)
    {
        $checkPlacement = NewBece::join('users', 'users.id', 'new_beces.user_id')->where('userid', $learner_id)->first()->admitted_school_id;
        return response()->json(["data" => $checkPlacement], 200);
    }

    public function place_students(Request $request)
    {
        // dd($request->all(), $request->senior_sch_id);
        // dd($request->senior_sch_id);
        $learner_id = $request->learner_id;
        $admissionId = Admission::where([
            'session_id' => $request->session,
            'apptype_id' => 2
        ])->first()->id;
        // dd($admissionId);

        $update = NewBece::where([
            'admission_id' => $admissionId,
            'applicant_number' => $request->bece_id
        ])->update([
            'admitted_school_id' => $request->senior_sch_id
        ]);
        // $insert = StudentBecePlacement::create([
        //     'user_id' => $student_id,
        //     'session_id' => $request->session,
        //     'junior_school_id' => $request->junior_sch_id,
        //     'senior_school_placed' => $request->senior_sch_id,
        // ]);
        return response()->json(["message" => 'successfully placed student'], 200);
    }

    public function  all_placed_students(Request $request)
    {
        try {
            $admissionId = Admission::where(['session_id' => $request->filters["session_id"], 'apptype_id' => 2])->first();
            $admissionId = $admissionId->id ?? null;
            if ($admissionId == null) return response('No record found!!!', 405);
            $schid = $request->user()->teacher->school_id;

            $data = NewBece::where(['admitted_school_id' => $schid, 'admission_id' => $admissionId])
                ->join('users', 'users.id', 'new_beces.user_id')
                ->join('schools as s', 's.id', 'new_beces.prev_sch_id')
                ->join('school_types as st', 'st.id', 's.school_type_id')
                ->leftJoin('class_schools as cs', 'cs.id', 'new_beces.class_school_id')
                ->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                ->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->leftJoin('programmes as p', 'p.id', 'cp.programme_id')
                ->leftJoin('classes as c', 'c.id', 'cp.classes_id')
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
                    "st.*",
                    "c.*",
                    "s.id as prev_school_id",
                    "s.school_name as prev_school_name",
                    "s.school_code as prev_school_code",
                    "s.school_logo as prev_school_logo",
                    'p.name as dept_name',
                    "cd.name as class_desc_name",
                    'new_beces.applicant_number',
                    'new_beces.admitted_school_id as current_sch_id'
                );

            if ($request->has('filters')) {

                if ($request->input("filters.ses_id") != null) {
                    $data->where('session_id', $request->input('filters.ses_id'));
                }

                if (!is_null($request->input('filters.search'))) {
                    $data->where('users.lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.mname', 'like', '%' . $request->input('filters.search') . '%')
                        // ->orWhere('users.email', 'like', '%'.$request->input('filters.search').'%')
                        ->orWhere('new_beces.applicant_number', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('users.userid', 'like', '%' . $request->input('filters.search') . '%')
                        ->orderBy('lname', 'asc');
                }
            }
            return $data->paginate(40);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function get_ss1_classes($school_id = null)
    {
        if (!$school_id) {
            $school_id = request()->user()->teacher->school_id;
        }

        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->leftJoin('programmes as p', 'p.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'p.name as dept_name')
            ->whereIn('c.id', [14, 17])
            ->where('class_schools.school_id', $school_id);

        return response()->json(['status' => true, 'data' => $data->get()]);
    }



    public function add_to_class(Request $request, $school_id = null)
    {
        $user_id = User::where('userid', $request->userid)->first()->id;
        if (empty($user_id)) {
            return response()->json(['message' => 'User Does not exist'], 500);
        }
        $session_id = getActiveSessionTerm()->session_id;
        $session_term_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 1])->first()->id;
        $admissionId = Admission::where(['session_id' => $request->session_id, 'apptype_id' => 2])->first()->id;

        if (!$school_id) {
            $school_id = $request->user()->teacher->school_id;
        }
        $admissionId = $admissionId ?? null;
        if ($admissionId == null) return response('No Record Found', 405);

        Registration::updateOrCreate([
            'user_id' => $user_id,
            'session_term_id' => $session_term_id,
        ], [
            'school_id' => $school_id,
            'class_school_id' => $request->class_school_id
        ]);

        Student::where(['user_id' => $user_id])->update([
            'school_id' => $school_id,
        ]);

        NewBece::where([
            'user_id' => $user_id,
            'admission_id' => $admissionId
        ])->update([
            'class_school_id' => $request->class_school_id,
        ]);
        return true;
    }



    public function reverse_placement(Request $request)
    {
        $user_id = User::where('userid', $request->data['userid'])->first();
        // dd($user_id);
        $student_bece_detail = Bece::where('applicant_number', $request->data['applicant_number'])->first();

        $session_term_id = SessionTerm::where([
            'session_id' => $request->session_id,
            'term_id' => 1
        ])->first();

        if (empty($session_term_id)) {
            return response()->json(["message" => 'Session Term does not exist'], 500);
        }
        $session_term_id = $session_term_id->id;

        $prev_class = Registration::where([
            'user_id' => $user_id->id,
            'session_term_id' => $session_term_id - 1
        ])->first();

        if (empty($prev_class)) {
            $prev_class = Registration::where([
                'user_id' => $user_id->id,
                'session_term_id' => $session_term_id
            ])->first();

            if (empty($prev_class)) {
                return response()->json(["message" => 'Record does not exist for last session term'], 500);
            }
        }

        $prev_class = $prev_class->class_school_id;
        Registration::updateOrCreate([
            'user_id' => $user_id->id,
            'session_term_id' => $session_term_id,
        ], [
            'school_id' => $student_bece_detail->prev_sch_id,
            'class_school_id' => $prev_class
        ]);

        Student::where(['user_id' => $user_id->id])->update([
            'school_id' => $student_bece_detail->prev_sch_id,
        ]);

        $remove_from_placed_class = Bece::where([
            'applicant_number' => $request->data['applicant_number'],
            'admission_id' => $student_bece_detail->admission_id
        ])->update([
            'class_school_id' => null,
        ]);
        if ($remove_from_placed_class) {
            return response()->json(["message" => 'Placement reversed successfully!!!'], 200);
        }
    }
}
