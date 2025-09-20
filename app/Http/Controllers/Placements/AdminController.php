<?php

namespace App\Http\Controllers\Placements;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EdutamsPlacementController;
use App\Models\Applicant;
use App\Models\Attendance\Attendance;
use App\Models\Attendance\AttendanceAffectivePsychomotor;
use App\Models\CourseRegistration;
use Illuminate\Http\Request;
use App\Models\Placement;
use App\Models\PlacementQuota;
use App\Models\Registration;
use App\Models\Result;
use App\Models\School;
use App\Models\Session;
use App\Models\StudentPlacement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        return Inertia::render("Placement/Admin/Index");
    }

    public function quota_index()
    {
        return Inertia::render("Placement/Admin/SchoolQuota/index");
    }

    public function placement_index()
    {
        return Inertia::render("Placement/Admin/List/index");
    }


    public function get_all_schools(Request $request)
    {
        $data = School::with(['placementQuotas' => function ($q) {
            $q->where('session_id', getActiveSessionTerm()->session_id);
        }])->withCount(['studentPlacementSecondary' => function ($q) {
            $q->where('session_id', getActiveSessionTerm()->session_id);
        }]);
        if ($request->has('filters')) {

            if (!is_null($request->input('filters.lga'))) {
                $data->where('state_lga_id', $request->input('filters.lga'));
            }


            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        $data->where('id', '!=', $request->sec_school_id)->where([
            'school_category' => 'public',
        ])->whereIn('school_type_id', [2, 4]);

        return response()->json(['status' => true, 'data' => $data->get()]);
    }




    public function get_paginated_schools(Request $request)
    {
        $sesid = ($request->has('filters.ses_id')) ? $request->input('filters.ses_id') : '-1';
        $school = School::with(['studentPlacementSecondary', 'placementQuotas' => function ($join) use ($sesid) {
            return $join->where('session_id', $sesid);
        }])
            ->orderBy('school_name', 'asc');

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $school->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $school->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $school->where('school_category', $request->input('filters.school_category'));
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

    public function removeSchoolPlacement($school_id, $session_id, $type)
    {
        // $checkStudentRegistration = Registration::where('')
        $typeStr = $type == 1 ? 'primary_school_id' : 'school_placed';
        $data = School::where('id', $school_id)->firstOrFail();
        $session = Session::where('id', $session_id)->firstOrFail();
        $deleteRecord = StudentPlacement::where([
            $typeStr => $school_id,
            'session_id' => $session_id
        ])->delete();
        $messg = auth()->user()->fname . auth()->user()->lname . " Removed " . $data->school_name . " student placement for  " . $session->session_name . " session";
        activity()->log($messg);

        return response('Action successful', 200);
    }

    public function change_school(Request $request)
    {
        $getPrevSchoolname = School::where("id", $request->school_placed)->select("school_name", "school_code")->first();
        $ChangedPrevSchoolname = School::where("id", $request->changed_school_id)->select("school_name", "school_code")->first();
        $userInfo = User::where('id', $request->user_id)->select("fname", "lname", "mname")->first();
        $applicant = Applicant::where('learner_id', $userInfo->userid)->first();

        $action = auth()->user()->fname . ' ' . auth()->user()->lname . ' ' . auth()->user()->mname . " changed " .
            $userInfo->fname . ' ' . $userInfo->lname . ' ' . $userInfo->mname . ' Placed school from ' . $getPrevSchoolname->school_name .
            "(" . $getPrevSchoolname->school_code . ")" . " to "  . $ChangedPrevSchoolname->school_name . "(" . $ChangedPrevSchoolname->school_code . ")";

        // $reg = Registration::where('session_term_id', getActiveSessionTerm()->id)
        //                         ->where('user_id', $request->user_id)->first();
        // if($reg) {
        //     Attendance::where('registration_id', $reg->id)->delete();
        //     AttendanceAffectivePsychomotor::where('registration_id', $reg->id)->delete();
        //     CourseRegistration::where('registration_id', $reg->id)->delete();
        //     $reg->delete();
        // }

        // Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
        //         ->where('cr.registration_id', $reg->id)->delete();

        // $checkForRegistrationEntry = Registration::join('session_terms as st', 'st.id', 'registrations.session_term_id')
        //     ->where('st.session_id', getActiveSessionTerm()->session_id)->where('user_id', $request->user_id)->count();

        // if ($checkForRegistrationEntry > 0) return response(['message' => 'Has registration entry'], 405);

        $changeStudentPlacement = StudentPlacement::join('users', 'users.id', 'student_placements.user_id')
            ->join('students', 'students.user_id', 'users.id')->where([
                'student_placements.user_id' => $request->user_id,
                'student_placements.school_placed' => $request->school_placed
            ])->update([
                'students.school_id' => $request->changed_school_id,
                'student_placements.school_placed' => $request->changed_school_id,
            ]);

        if ($applicant) {
            $applicant->update([
                'admitted_school_id' => $request->changed_school_id
            ]);
        }


        if ($changeStudentPlacement > 1) {
            activity()->log($action);

            return response('Action successful', 200);
        } else return response('Action  not successful', 500);
    }
    public function updatePublicPrimarySchoolQuota()
    {
        // insert primary 6 student in the placement quota table
        // $totPrimarySchool = DB::select("SELECT schools.id, COUNT(r.school_id) as studentCount FROM `registrations` r
        //             JOIN schools  on r.school_id = schools.id
        //             JOIN class_schools as cs ON cs.id = r.class_school_id
        //             JOIN class_descriptions as cd ON cd.id = cs.class_description_id
        //             JOIN class_programmes as cp ON cp.id = cd.class_programme_id
        //             WHERE school_category = 'public' AND cp.classes_id = '10' AND r.session_term_id = ?
        //             GROUP BY r.school_id", [getActiveSessionTerm()->id]);
        // // dd($totPrimarySchool);
        // foreach ($totPrimarySchool as $key => $value) {
        //     $placement = PlacementQuota::firstOrNew(['school_id' => $value->id,  'session_id' => getActiveSessionTerm()->session_id+1]);
        //     $placement->quota = $value->studentCount;
        //     $placement->save();
        // }

    }

    public function get_placement_list_schools(Request $request)
    {

        // insert primary 6 student in the placement quota table
        $totStudent = DB::select("SELECT schools.id, COUNT(r.school_id) as studentCount FROM `schools`
                    JOIN registrations r on r.school_id = schools.id
                    JOIN session_terms as st ON st.id = r.session_term_id
                    JOIN class_schools as cs ON cs.school_id = schools.id
                    JOIN class_descriptions as cd ON cd.id = cs.class_description_id
                    JOIN class_programmes as cp ON cp.id = cd.class_programme_id
                    WHERE school_category = 'public' AND cp.classes_id = '10' AND st.session_id = ?
                    GROUP BY r.school_id", [getActiveSessionTerm()->session_id]);
        foreach ($totStudent as $key => $value) {
            $placement = PlacementQuota::firstOrNew(['school_id' => $value->id]);
            $placement->session_id = getActiveSessionTerm()->session_id;
            $placement->quota = $value->studentCount;
            $placement->save();
        }

        $data = School::with(['placementQuotas' => function ($query) use ($request) {
            if (!is_null($request->input('filters.session_term_id'))) {
                $query->where('session_id', $request->input('filters.session_id'));
            } else {
                $query->where('session_id', getActiveSessionTerm()->session_id);
            }
        }, 'studentPlacementSecondary', 'studentPlacement']);


        if (!is_null($request->input('filters.session_id'))) {
            $data->join('placement_quotas', 'placement_quotas.school_id', 'schools.id');
            $data->where('session_id', $request->input('filters.session_id'));
        }

        if (!is_null(request()->input("filters.lga"))) {
            $data->where('state_lga_id', $request->input("filters.lga"));
        }
        if (!is_null($request->input('filters.school_type_id'))) {
            $data->where('schools.school_type_id', $request->input('filters.school_type_id'));
        }
        if (!is_null($request->input('filters.school_category'))) {
            $data->where('schools.school_category', $request->input('filters.school_category'));
        }
        if (!is_null($request->input('filters.status'))) {
            $data->where('schools.school_category', $request->input('filters.school_category'));
        }

        if (!is_null(request()->input("filters.search"))) {
            $data->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
        }

        return (['data' => $data->orderBy('school_name', 'asc')->paginate(40)]);
    }

    public function getOutgoingQuota(Request $request)
    {
        $data = StudentPlacement::join('placement_quotas', function ($join) {
            $join->on('placement_quotas.school_id', '=', 'student_placements.primary_school_id')
                ->on('student_placements.session_id', '=', 'placement_quotas.session_id');
        })->join('schools', 'schools.id', 'placement_quotas.school_id')
            ->select('schools.*', 'placement_quotas.quota', 'placement_quotas.session_id', DB::raw('COUNT(student_placements.user_id) as studentPlaced'))
            ->where('schools.school_type_id', 1);

        // $data = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
        //     ->leftJoin('student_placements', 'student_placements.primary_school_id', 'schools.id')
        //     ->select('schools.*', 'placement_quotas.quota', DB::raw('COUNT(user_id) as studentPlaced'))
        //     ->where('school_type_id', 1)
        //     ->groupBy('schools.id');

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.session_id'))) {
                $data->where('placement_quotas.session_id', $request->input('filters.session_id'));
            } else {
                $data->where('placement_quotas.session_id', getActiveSessionTerm()->session_id);
            }

            if (!is_null($request->input('filters.lga'))) {
                $data->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $data->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $data->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = $data->groupBy('schools.id')->paginate(20);
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function getOutgoingQuotaPrint(Request $request)
    {

        $data = StudentPlacement::join('placement_quotas', function ($join) {
            $join->on('placement_quotas.school_id', '=', 'student_placements.primary_school_id')
                ->on('student_placements.session_id', '=', 'placement_quotas.session_id');
        })->join('schools', 'schools.id', 'placement_quotas.school_id')
            ->select('schools.*', 'placement_quotas.quota', DB::raw('COUNT(student_placements.user_id) as studentPlaced'))
            ->where('schools.school_type_id', 1);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $data->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $data->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $data->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $print = $data->groupBy('schools.id')->get();
        return response()->json(['status' => true, 'print' => $print]);
    }

    public function getIncomingQuota(Request $request)
    {
        $data = School::join('placement_quotas', 'placement_quotas.school_id', 'schools.id')
            ->leftJoin('student_placements', 'student_placements.school_placed', 'schools.id')
            ->select('schools.*', 'placement_quotas.quota', 'placement_quotas.session_id', DB::raw('COUNT(user_id) as studentPlaced'), DB::raw('(placement_quotas.quota - COUNT(user_id)) as placedQuota'))
            ->where('schools.school_category', 'public')
            ->where('schools.school_type_id', '>', '1')
            ->groupBy('schools.id');


        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $data->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $data->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $data->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = $data->paginate(20);
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function getIncomingQuotaPrint(Request $request)
    {
        $data = School::join('placement_quotas', 'placement_quotas.school_id', 'schools.id')
            ->leftJoin('student_placements', 'student_placements.school_placed', 'schools.id')
            ->select('schools.*', 'placement_quotas.quota', DB::raw('COUNT(user_id) as studentPlaced'), DB::raw('(placement_quotas.quota - COUNT(user_id)) as placedQuota'))
            ->where('schools.school_category', 'public')
            ->where('schools.school_type_id', '>', '1')
            ->groupBy('schools.id');


        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $data->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $data->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $data->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $print = $data->get();
        return response()->json(['status' => true, 'print' => $print]);
    }

    public function getPlacedStudent(Request $request, $school_id)
    {
        $data = StudentPlacement::join('schools', 'schools.id', 'student_placements.primary_school_id')
            ->where('student_placements.primary_school_id', $school_id);

        if (!is_null($request->input('filters')) && $request->input('filters.session_id')) {
            $data->join('placement_quotas', 'placement_quotas.school_id', 'schools.id');
            $data->where('student_placements.session_id', $request->input('filters.session_id'));
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $data->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $data->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $data->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = $data->get();
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function getSecondaryPlacedStudent(Request $request, $school_id)
    {
        $data = StudentPlacement::join('schools', 'schools.id', 'student_placements.primary_school_id')
            ->where('student_placements.school_placed', $school_id);

        if (!is_null($request->input('filters')) && $request->input('filters.session_id')) {
            $data->join('placement_quotas', 'placement_quotas.school_id', 'schools.id');
            $data->where('placement_quotas.session_id', $request->input('filters.session_id'));
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $data->where('state_lga_id', $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $data->where('school_type_id', $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $data->where('school_category', $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $data = $data->get();
        return response()->json(['status' => true, 'data' => $data]);
    }




    public function paginated_placement_list_analytics(Request $request, $session_id = null)
    {
        $session_id = (int)getActiveSessionTerm()->session_id;
        if (!is_null(request()->input("filters.session_id"))) {
            $session_id = request()->input("filters.session_id");
        }

        $public_quotas = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->select(DB::raw('SUM(quota) as quota'))
            ->where(['schools.school_category' => 'public', 'placement_quotas.session_id' => $session_id]);


        $private_quotas = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->select(DB::raw('SUM(quota) as quota'))
            ->where(['schools.school_category' => 'private', 'placement_quotas.session_id' => $session_id]);


        $public_primary_quotas = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->select(DB::raw('SUM(quota) as quota'))
            ->where(['schools.school_category' => 'public', 'placement_quotas.session_id' => $session_id])->whereIn('schools.school_type_id', [1]);


        $private_primary_quotas = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->select(DB::raw('SUM(quota) as quota'))
            ->where(['schools.school_category' => 'private', 'placement_quotas.session_id' => $session_id])->whereIn('schools.school_type_id', [1]);

        $public_secondary_quotas = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->select(DB::raw('SUM(quota) as quota'))
            ->where(['schools.school_category' => 'public', 'placement_quotas.session_id' => $session_id])->whereIn('schools.school_type_id', [2, 3, 4]);


        $private_secondary_quotas = PlacementQuota::join('schools', 'schools.id', 'placement_quotas.school_id')
            ->select(DB::raw('SUM(quota) as quota'))
            ->where(['schools.school_category' => 'private', 'placement_quotas.session_id' => $session_id])->whereIn('schools.school_type_id', [2, 3, 4]);


        $public_placed = StudentPlacement::join('schools', 'schools.id', 'student_placements.primary_school_id')
            ->select(DB::raw('COUNT(student_placements.user_id) as total_placed'))
            ->where(['schools.school_category' => 'public', 'student_placements.session_id' => $session_id,  'schools.is_model' => 'no']);


        $private_placed = StudentPlacement::join('schools', 'schools.id', 'student_placements.primary_school_id')
            ->select(DB::raw('COUNT(student_placements.user_id) as total_placed'))
            ->where(['schools.school_category' => 'private', 'student_placements.session_id' => $session_id, 'schools.is_model' => 'no']);


        if (!is_null(request()->input("filters.search"))) {
            $public_primary_quotas->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
            $private_primary_quotas->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
            $private_placed->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
            $public_placed->where(function ($query) use ($request) {
                $query->orWhere('school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('school_phone', 'like', '%' . $request->input('filters.search') . '%');
            });
        }

        if (!is_null(request()->input("filters.lga"))) {
            $public_primary_quotas->where('schools.state_lga_id', $request->input("filters.lga"));
            $private_primary_quotas->where('schools.state_lga_id', $request->input("filters.lga"));
            $private_placed->where('schools.state_lga_id', $request->input("filters.lga"));
            $public_placed->where('schools.state_lga_id', $request->input("filters.lga"));
        }

        if (!is_null(request()->input("filters.school_category"))) {
            $public_primary_quotas->where('schools.school_category', $request->input("filters.school_category"));
            $private_primary_quotas->where('schools.school_category', $request->input("filters.school_category"));
            $private_placed->where('schools.school_category', $request->input("filters.school_category"));
            $public_placed->where('schools.school_category', $request->input("filters.school_category"));
        }

        $public_primary_quotas->first();
        $private_primary_quotas->first();
        $private_placed->first();
        $public_placed->first();

        $analytics = [
            "public_quotas" => $public_quotas->first()->quota ?? 0,
            "private_quota" => $private_quotas->first()->quota ?? 0,
            "public_primary_quota" => $public_primary_quotas->first()->quota ?? 0,
            "private_primary_quota" => $private_primary_quotas->first()->quota ?? 0,
            "private_secondary_quota" => $private_secondary_quotas->first()->quota ?? 0,
            "public_secondary_quota" => $public_secondary_quotas->first()->quota ?? 0,
            "public_primary_placed" => $public_placed->first()->total_placed ?? 0,
            "private_primary_placed" => $private_placed->first()->total_placed ?? 0,
        ];

        return (['analytics' => $analytics]);
    }

    public function student_school_information(Request $request)
    {
        $getSchoolCachmentInfo = new ClientController;
        $requestClass = new Request([
            "school_id" => $request->school_id,
            "user_id" => $request->user_id,
            "single_user" => true
        ]);
        $data = $getSchoolCachmentInfo->all_students($requestClass);
        return response()->json(['status' => $data != null ? true : false, 'data' => $data]);
    }

    public function store_quota(Request $request)
    {
        $school = School::where(['id' => $request->school_id])->first();
        $quota = PlacementQuota::firstOrNew([
            'school_id' => $request->school_id,
            'session_id' => $request->ses_id
        ]);
        $messg = auth()->user()->fname . auth()->user()->lname . " Changed " . $school->school_name . " Quota from " .  $quota->quota . " to " . $request->quota;
        $quota->quota = $request->quota;
        $quota->available_quota = $request->quota;
        $quota->session_id = $request->ses_id;
        $quota->school_id = $request->school_id;
        $quota->save();


        activity()->log($messg);
        return true;
    }

    public function all_secondary(Request $request)
    {
        return response(
            School::whereIn('school_type_id', [2, 4, 5])
                ->where(['state_lga_id' => $request->lgaid])
                // ->where(['school_category' => 'public', 'state_lga_id' => $request->lgaid])
                // ->where('is_model', '!=', 'yes')
                ->get(),
            200
        );
    }

    public function all_secondary_for_flagship(Request $request)
    {
        return response(
            School::whereIn('school_type_id', [2, 4])
                ->where(['school_category' => 'public', 'state_lga_id' => $request->lgaid])
                ->get(),
            200
        );
    }


    public function create(Request $request)
    {

        $school = School::where(['id' => $request->pry_id])->first();
        $ids = array_column($request->sec_schools_ids, "id");
        $schoolNames = $this->catchmentAreasSchools($ids);
        $messg = auth()->user()->fname . auth()->user()->lname . " Added cachment areas for  " . $school->school_name . ". Cachment Schools :" . $schoolNames;

        foreach ($request->sec_schools_ids as $key => $value) {

            $data = Placement::updateOrCreate(
                ['id' => $value["placement_id"]],
                ['pry_sch_id' => $request->pry_id, "sec_sch_id" => $value["id"]]
            );
        }
        activity()->log($messg);
        return response('Action successful', 200);
    }

    public function catchmentAreasSchools($data = [])
    {
        $school = array_column(School::whereIn('id', $data)->select("school_name")->get()->toArray(), "school_name");

        return implode(",", $school);
    }


    public function show(Request $request)
    {
        $data = School::with('cachment_areas')->where('school_type_id', 1);
        if ($request->has("filters")) {
            if ($request->input("filters.search") != null) {
                $data->where('school_name', 'LIKE', '%' . $request->input("filters.search") . '%');
            }
            if ($request->input("filters.lga") != null) {
                $data->where('state_lga_id', $request->input("filters.lga"));
            }
            if ($request->input("filters.school_category") != null) {
                $data->where('school_category', $request->input("filters.school_category"));
            }
        }
        $data = $data->orderBy('created_at', 'desc')->paginate(40);


        return response()->json(['status' => true, 'data' => $data]);
    }


    public function destroy(Request $request)
    {
        $data = Placement::where(['pry_sch_id' => $request->pryId, 'sec_sch_id' => $request->secId])->delete();
        if ($data) {
            return response('Action successful', 200);
        }
        return response('Unable to remove school ', 200);
    }
}
