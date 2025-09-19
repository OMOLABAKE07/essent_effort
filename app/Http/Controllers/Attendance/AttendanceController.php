<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance\AttendanceAffectivePsychomotor;
use App\Models\Registration;
use App\Models\ResumptionClosingDate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AttendanceController extends Controller
{
    //
    public function index()
    {
        return Inertia::render('Core/Registration/Attendance/Index');
    }
    //
    public function affectivePschomotor()
    {
        return Inertia::render('Core/Registration/Attendance/AffectivePsychomotorDomain');
    }


    public function show_attendance_settings()
    {
        return Inertia::render('Core/Registration/Attendance/AttendanceSettings');
    }

    public function getPaginatedAtSettings()
    {
        $data = DB::table("attendance_configurations")->select("*")->paginate(20);

        return response()->json($data);
    }

    public function attendance_report()
    {
        return Inertia::render('AttendanceReport/Index');
    }

    public function attendance_report_download()
    {
        return Inertia::render('AttendanceReport/DownloadReport');
    }

    public function toggle_status($id)
    {
        if (request()->status == "activate") {
            $reset_status = DB::table("attendance_configurations")->where('id', '!=', '')->update([
                'status' => 'inactive'
            ]);
            $set_status = DB::table("attendance_configurations")->where('id',  $id)->update([
                'status' => 'active'
            ]);
        } else {
            $set_status = DB::table("attendance_configurations")->where('id',  $id)->update([
                'status' => 'inactive'
            ]);
        }
        return response("Operation successful");
    }


    public function purge_duplicate_affective()
    {
        AttendanceAffectivePsychomotor::select('*')->where('cot', 0)->chunk(1000, function ($data) {
            $result_affectives = DB::table("result_affectives")->where([
                'status' => 'active',
                'session_term_id' => getActiveSessionTerm()->id
            ])->get()->toArray();

            foreach ($data as $key => $value) {

                $nonDuplicate = $value["affective"];

                // dd($nonDuplicate);
                $affectives = array_column($value["affective"], 'name');

                $duplicateCount = array_count_values($affectives);


                foreach ($duplicateCount as $key2 => $value2) {
                    if ($value2 > 1) {
                        foreach ($nonDuplicate as $key3 => $value3) {

                            if ($value3["name"] == $key2 && $value3["value"] == 0) {

                                unset($nonDuplicate[$key3]);
                            }
                        }
                    }

                    // array_push($keyAndName, ["name" => $affectives[$key], "duplicate" => $value]);
                }

                foreach (array_column($result_affectives, 'name') as $key4 => $value_affective) {
                    $nonDuplicate = array_values($nonDuplicate);
                    if (!in_array($value_affective, array_column($nonDuplicate, 'name'))) {
                        $nonDuplicate[] = ["name" => $value_affective, "value" => 0];
                    }
                }

                AttendanceAffectivePsychomotor::where('id', $value['id'])->update([
                    'affective' => json_encode($nonDuplicate),
                    'cot' => 1
                ]);
            }
        });
        return true;
    }

    public function purge_duplicate_pyschomotor()
    {
        AttendanceAffectivePsychomotor::select('*')->where('cot', '!=', 2)->chunk(1000, function ($data) {

            $result_psychomotor = DB::table("result_psychomotors")->where([
                'status' => 'active',
                'session_term_id' => getActiveSessionTerm()->id
            ])->get()->toArray();
            foreach ($data as $key => $value) {

                $nonDuplicatePsychomotors = $value["psychomotor"];
                $affectives_psychomotor = array_column($value["psychomotor"], 'name');
                $duplicateCountPsychomotor = array_count_values($affectives_psychomotor);


                foreach ($duplicateCountPsychomotor as $key2 => $value2) {
                    if ($value2 > 1) {
                        foreach ($nonDuplicatePsychomotors as $key3 => $value3) {
                            if ($value3["name"] == $key2 && $value3["value"] == 0) {

                                unset($nonDuplicatePsychomotors[$key3]);
                            }
                        }
                    }

                    // array_push($keyAndName, ["name" => $affectives[$key], "duplicate" => $value]);
                }

                foreach (array_column($result_psychomotor, 'name') as $key4 => $value_psychomotor) {
                    $nonDuplicatePsychomotors = array_values($nonDuplicatePsychomotors);
                    if (!in_array($value_psychomotor, array_column($nonDuplicatePsychomotors, 'name'))) {
                        $nonDuplicatePsychomotors[] = ["name" => $value_psychomotor, "value" => 0];
                    }
                }
                AttendanceAffectivePsychomotor::where('id', $value['id'])->update([
                    'psychomotor' => json_encode($nonDuplicatePsychomotors),
                    'cot' => 2
                ]);
            }
        });
        return true;
    }

    public function registered_student_for_domain(Request $request)
    {
        $class_id = $request->filters['class_id'];
        // Check and return error if result affectives or result psychomotor is empty
        $affective = DB::table("result_affectives")->where('status', 'active')->get()->toArray();
        $psychomotor = DB::table("result_psychomotors")->where('status', 'active')->get()->toArray();
        if (count($affective) < 1 || count($psychomotor) < 1) return response('Result Affective Or Result Psychomotor is not set', 405);


        $active_session_term = getActiveSessionTerm()->id;

        if ($request->filters['session_term_id']) {
            $active_session_term = $request->filters['session_term_id'];
        }
        ///Get all students record for that class and session/term

        $students = DB::table('registrations as sr')
            ->join('users as u', 'u.id', '=', 'sr.user_id')
            ->select('u.fname', 'u.mname', 'u.lname', 'u.userid', 'sr.id')
            ->where(['sr.session_term_id' => $active_session_term, 'sr.class_school_id' => $class_id])
            ->get();

        //loop through each student and check if the student exists for that student and week
        foreach ($students as $student) {
            $checkIfMarkedForCurrentSesTerm = AttendanceAffectivePsychomotor::join('registrations as r', 'r.id', 'attendance_affective_psychomotor.registration_id')
                ->where([
                    'r.session_term_id' => $active_session_term,
                    'registration_id' => $student->id
                ])->get();
            if (count($checkIfMarkedForCurrentSesTerm) < 1) {
                foreach ($request->filters['days'] as $date) {

                    $attendance = AttendanceAffectivePsychomotor::firstOrNew([
                        'registration_id' => $student->id,
                        'session_term_week_id' => $request->filters['current_week']
                    ]);
                    $attendance->registration_id = $student->id;
                    $attendance->session_term_week_id  = $request->filters['current_week'];
                    if ($attendance->affective == null) {
                        $result_affectives = DB::table("result_affectives")->where([
                            'status' => 'active',
                            'session_term_id' => $active_session_term
                        ])->get()->toArray();
                        $affective_data = [];
                        foreach ($result_affectives as $key => $value) {
                            $affective_data[] = ["name" => $value->name, "value" => 0];
                        }
                        $attendance->affective = $affective_data;
                    }
                    if ($attendance->psychomotor == null) {
                        $result_psychomotors = DB::table("result_psychomotors")->where([
                            'status' => 'active',
                            'session_term_id' => $active_session_term
                        ])->get()->toArray();
                        $psychomotors_data = [];
                        foreach ($result_psychomotors as $key => $value) {
                            $psychomotors_data[] = ["name" => $value->name, "value" => 0];
                        }

                        $attendance->psychomotor = $psychomotors_data;
                    }
                    $attendance->save();
                }
            }
        }

        $data =  Registration::join('attendance_affective_psychomotor as aap', 'registrations.id', 'aap.registration_id')
            ->join('users', 'registrations.user_id', 'users.id')
            ->where([
                'registrations.class_school_id' =>  $class_id,
                'registrations.session_term_id' => $active_session_term
            ])->selectRaw('users.id as user_id, users.fname, users.lname, users.mname, users.image,aap.affective, aap.psychomotor, aap.session_term_week_id')
            ->orderBy('users.lname', 'asc')
            ->paginate(40);

        foreach ($data as $key => $value) {
            // dd(json_decode($value->affective, true));
            $value->affective = json_decode($value->affective, true);
            $value->psychomotor = json_decode($value->psychomotor, true);
        }


        return response()->json(['status' => true, 'data' => $data]);
    }

    public function mark_domain(Request $request)
    {
        $domain_type = request()->domain_type;
        $user = User::where('id', request()->user_id)->first();
        $user_info = $user->lname . " " . $user->fname . " " . $user->mname;


        $get_affective_psychomotor = AttendanceAffectivePsychomotor::join('registrations', 'attendance_affective_psychomotor.registration_id', 'registrations.id')
            ->where([
                'registrations.user_id' =>  request()->user_id,
                'registrations.session_term_id' => request()->session_term,
                'session_term_week_id' => request()->weeks,
            ])->select('attendance_affective_psychomotor.affective', 'attendance_affective_psychomotor.psychomotor', 'attendance_affective_psychomotor.id')->first();
        $type = $get_affective_psychomotor->$domain_type;

        for ($i = 0; $i < count($type); $i++) {

            if ($type[$i]['name'] == request()->domain_name) {
                $type[$i]['value'] = request()->domain_value;
                break;
            }
        }

        $get_affective_psychomotor->$domain_type = $type;
        if ($get_affective_psychomotor->save()) {

            $aff_psy = AttendanceAffectivePsychomotor::join('registrations', 'attendance_affective_psychomotor.registration_id', 'registrations.id')
                ->where([
                    'registrations.user_id' =>  request()->user_id,
                    'registrations.session_term_id' => request()->session_term,
                    'session_term_week_id' => request()->weeks,
                ])->first();

            $aff = $aff_psy->affective;
            $psy = $aff_psy->psychomotor;
            $aff_count = array_sum(array_column($aff_psy->affective, 'value'));
            $psy_count = array_sum(array_column($aff_psy->psychomotor, 'value'));
            $total_count = count($aff) + count($psy);

            $average_domain = ($psy_count + $aff_count) / $total_count;

            $get_affective_psychomotor->average_domain = intVal(round($average_domain));
            $get_affective_psychomotor->save();


            $messg = auth()->user()->fname . " " . auth()->user()->lname . " marked " . $request->domain_name .
                " as " . $request->domain_type . " domain, with value of" . $request->domain_value . " for " .
                $user_info . " of " . $request->className . " at " . $request->schoolName . " for " . $request->sessTerm;
            activity()->log($messg);

            return response("Operation successful", 201);
        }
        return response("Operation not successfull", 500);
    }
    public function days_school_is_active(Request $request)
    {
        $session_term_id = getActiveSessionTerm()->id;
        $days_school_open = (int)$request->details;
        $insert_date = ResumptionClosingDate::firstOrNew(['session_term_id' => $session_term_id]);
        $insert_date->days_school_open = $days_school_open;
        $insert_date->session_term_id = $session_term_id;
        $insert_date->save();
        if ($insert_date) {
            return response()->json(['status' => true, 'data' => $insert_date], 200);
        }
        return response()->json(['status' => false, 'err' => "Unable to add number of days"], 205);
    }
    public function get_days_school($registration_id = null)
    {
        $reg_session_term_id = getActiveSessionTerm()->id;
        if (!is_null($registration_id)) {
            $reg_session_term_id = Registration::where('id', $registration_id)->first()->session_term_id;
        }
        $total_days_school = ResumptionClosingDate::where(['session_term_id' => $reg_session_term_id])->first();
        $result =  $total_days_school ? $total_days_school->days_school_open : NULL;
        return response()->json(['status' => true, 'data' => $result], 200);
    }
}
