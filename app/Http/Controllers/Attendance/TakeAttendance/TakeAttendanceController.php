<?php

namespace App\Http\Controllers\Attendance\TakeAttendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance\Attendance;
use App\Models\Registration;
use App\Models\ResumptionClosingDate;
use App\Models\SessionTermWeek;
use App\Models\Week;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;
use App\Tenant\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TakeAttendanceController extends Controller
{
    //
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
    public function index()
    {
        return Inertia::render('App/Attendance/TakeAttendance/Index');
    }

    /*
      function to get    range
   */
    private function getDateRange($date1, $date2, $format = 'Y-m-d')
    {
        $dates = array();
        $start = strtotime($date1);
        $end = strtotime($date2);
        $stepVal = '+1 day';
        while ($start <= $end) {
            $dates[] = date($format, $start);
            $start = strtotime($stepVal, $start);
        }
        return $dates;
    }

    /*
      function to get date range of a week by the id of a week
   */
    public function getDateRangeByWeekId(Request $request)
    {

        // dd($request->input('filters.weekId'));
        $dates = [];
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.weekId') && !empty($request->input('filters.weekId')))) {
                $weekid = $request->input('filters.weekId');
                $weekterm = SessionTermWeek::where('id', $weekid)->first();
                $dates = $this->getDateRange($weekterm->start_date, $weekterm->end_date);
            } else {

                $activeweek = getActiveWeek($this->subschool_id);
                $weekid = $activeweek->id;
                $dates = $this->getDateRange($activeweek->start_date, $activeweek->end_date);
            }
        }
        return $dates;
    }

    public function getWeek(Request $request)
    {
        $ses_term = $request->filters['ses_term_id'];
        // $ses_term = getActiveSessionTerm()->id;
        return SessionTermWeek::join('weeks', 'session_term_weeks.week_id', 'weeks.id')
            ->select('session_term_weeks.id', 'weeks.week_name')
            ->where('session_term_weeks.session_term_id', $ses_term)
            ->get();
    }

    public function getAttendanceConfig()
    {
        $data =  DB::table('attendance_configurations')->where('status', 'active')->first();
        return response()->json(['status' => true, 'data' => $data]);
    }


    public function markStudentsPresent(Request $request)
    {
        $messg = auth()->user()->fname . " " . auth()->user()->lname . " marked " . $request->filters['className'] . " students present at " . $request->filters['schoolName'] . " for " . $request->filters['sessTerm'] .
            " on " . $request->filters['current_day'];
        $allStudent = Registration::where(['class_school_id' => $request->filters['class_school_id'], 'session_term_id' => $request->filters['session_term_id']])
            ->pluck("id")->toArray();
        Attendance::where([
            'session_term_week_id' => $request->filters['current_week'],
            'date' => $request->filters['current_day']
        ])->whereIn('registration_id', $allStudent)
            ->update(['content' => json_encode(['morning' => ['is_present' => true, 'reason' => null, 'datetime' => Carbon::now()], 'afternoon' => ['is_present' => true, 'reason' => null, 'datetime' => Carbon::now()]])]);
        activity()->log($messg);
    }


    public function markStudentsAbsent(Request $request)
    {
        $messg = auth()->user()->fname . " " . auth()->user()->lname . " marked " . $request->filters['className'] . " students absent at " . $request->filters['schoolName'] . " for " . $request->filters['sessTerm'] .
            " on " . $request->filters['current_day'];
        $allStudent = Registration::where(['class_school_id' => $request->filters['class_school_id'], 'session_term_id' => $request->filters['session_term_id']])
            ->pluck("id")->toArray();
        Attendance::where([
            'session_term_week_id' => $request->filters['current_week'],
            'date' => $request->filters['current_day']
        ])->whereIn('registration_id', $allStudent)
            ->update(['content' => json_encode(['morning' => ['is_present' => false, 'reason' => null, 'datetime' => Carbon::now()], 'afternoon' => ['is_present' => false, 'reason' => null, 'datetime' => Carbon::now()]])]);
        activity()->log($messg);
    }

	public function markStudentsYettobeMarked(Request $request)
    {
        $messg = auth()->user()->fname . " " . auth()->user()->lname . " marked " . $request->filters['className'] . " students yet to be marked at " . $request->filters['schoolName'] . " for " . $request->filters['sessTerm'] .
            " on " . $request->filters['current_day'];
        $allStudent = Registration::where(['class_school_id' => $request->filters['class_school_id'], 'session_term_id' => $request->filters['session_term_id']])
            ->pluck("id")->toArray();
        Attendance::where([
            'session_term_week_id' => $request->filters['current_week'],
            'date' => $request->filters['current_day']
        ])->whereIn('registration_id', $allStudent)
            ->update(['content' => json_encode(['morning' => ['is_present' => null, 'reason' => null, 'datetime' => Carbon::now()], 'afternoon' => ['is_present' => null, 'reason' => null, 'datetime' => Carbon::now()]])]);
        activity()->log($messg);
    }

    /*
      function to process and generate list of student per class for attendance
   */
    public function getAttendanceRecord(Request $request)
    {

        $ses_term = getActiveTerm($this->subschool_id);

        // check if filters are being selected
        if ($request->has('filters')) {


            $dates = [];

            if (!is_null($request->input('filters.classDescId'))) {
                $classId = $request->input('filters.classDescId');
            } else {
                $classes = $this->get_classes();
                $classId = $classes[0]->class_description_id;
            }

            if (!is_null($request->input('filters.weekId'))) {

                $weekid = $request->input('filters.weekId');
                $weekterm = WeekTerm::where('id', $weekid)->first();
                $dates = $this->getDateRange($weekterm->start_date, $weekterm->end_date);
            } else {

                $activeweek = getActiveWeek($this->subschool_id);
                $weekid = $activeweek->id;
                $dates = $this->getDateRange($activeweek->start_date, $activeweek->end_date);
            }


            //Get all students record for that class and session/term
            $students = DB::table('student_registrations as sr')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->select('u.fname', 'u.mname', 'u.lname', 'u.user_id', 'sr.id')
                ->where(['sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->get();

            //loop through each student and check if the student exists for that student and week
            foreach ($students as $student) {

                foreach ($dates as $date) {

                    $attendance = Attendance::firstOrNew(['student_id' => $student->id, 'date' => $date]);
                    $attendance->student_id = $student->id;
                    $attendance->week_term_id = $weekid;
                    $attendance->date = $date;
                    if ($attendance->content == null) {
                        $attendance->content = json_encode(['morning' => ['is_present' => null, 'reason' => null, 'datetime' => null], 'afternoon' => ['is_present' => null, 'reason' => null, 'datetime' => null]]);
                    }
                    $attendance->save();
                }
            }

            //get all the student record from the attendnace table
            $student_attendance = DB::table('attendances as at')
                ->join('student_registrations as sr', 'sr.id', '=', 'at.student_id')
                ->select('at.*')
                ->where(['at.week_term_id' => $weekid, 'sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->get();


            $stdRecord = [];

            //loop the student record to get the attendance of each student for each day of the week
            foreach ($students as $student) {

                foreach ($student_attendance as $value) {

                    if ($student->id == $value->student_id) {
                        $stdRecord[$student->user_id . ' - ' . $student->lname . ' ' . $student->fname . ' ' . $student->mname][] = $value;
                    }
                }
            }
            return $stdRecord;
        }
    }

    // public function get_attendance_report(Request $request)
    // {


    //     $ses_term = getActiveSessionTerm()->id;

    //     $weeks = SessionTermWeek::join('weeks', 'session_term_weeks.week_id', 'weeks.id')
    //         ->select('session_term_weeks.id', 'weeks.week_name')
    //         ->where('session_term_weeks.session_term_id', $ses_term)
    //         ->get();


    //     return $weeks;


    //     $dates = [];
    //     if ($request->has('filters')) {
    //         if (!is_null($request->input('filters.weekId'))) {
    //             $weekid = $request->input('filters.weekId');
    //             $weekterm = SessionTermWeek::where('id', $weekid)->first();
    //             $dates = $this->getDateRange($weekterm->start_date, $weekterm->end_date);
    //         } else {

    //             $activeweek = getActiveWeek($this->subschool_id);
    //             $weekid = $activeweek->id;
    //             $dates = $this->getDateRange($activeweek->start_date, $activeweek->end_date);
    //         }
    //     }
    //     return $dates;
    // }

    public function get_attendance_report(Request $request)
    {

        $ses_term = $request->filters['sessTermId'];
        $school_id = $request->filters['school_id'];

        $students = Attendance::join('registrations as reg', 'reg.id', 'attendances.registration_id')
            ->join('users', 'users.id', 'reg.user_id')
            ->join('class_schools', 'class_schools.id', 'reg.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('reg.id', 'reg.user_id', 'reg.school_id', 'users.sex', 'users.fname', 'users.mname', 'users.lname')
            ->where([
                'cp.classes_id' => $request->filters['classId'],
                'reg.school_id' => $school_id,
                'reg.session_term_id' => $ses_term

            ])
            ->distinct('reg.user_id')
            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC')
            ->orderBy('users.mname', 'ASC')
            ->get();

        $weeks = SessionTermWeek::join('weeks', 'session_term_weeks.week_id', 'weeks.id')
            ->select('session_term_weeks.id', 'weeks.week_name')
            ->where('session_term_weeks.session_term_id', $ses_term)
            ->get();

        // Get the days for each week
        $days = [];
        foreach ($weeks as $week) {
            $weekId = $week->id;
            $dates = [];
            $weekterm = SessionTermWeek::where('id', $weekId)->first();
            $startDate = Carbon::parse($weekterm->start_date);
            $endDate = Carbon::parse($weekterm->end_date);

            while ($startDate <= $endDate) {
                $dates[] = $startDate->format('Y-m-d');
                $startDate->addDay(); // Move to the next day
            }

            $days[$weekId] = collect($dates)->map(function ($date) {
                return Carbon::parse($date)->englishDayOfWeek;
            })->values()->all();
        }

        foreach ($students as $student) {
            $studentId = $student->id;
            $attendanceData = []; // Initialize for each student

            foreach ($weeks as $week) {
                $weekId = $week->id;
                $dates = [];

                $weekterm = SessionTermWeek::where('id', $weekId)->first();
                $startDate = Carbon::parse($weekterm->start_date);
                $endDate = Carbon::parse($weekterm->end_date);

                while ($startDate <= $endDate) {
                    $dates[] = $startDate->format('Y-m-d');
                    $startDate->addDay(); // Move to the next day
                }

                // Generate empty attendance content for each day of the week
                $emptyAttendanceContent = collect($dates)->map(function ($date) use ($weekId, $studentId) {
                    return [
                        'id' => null,
                        'registration_id' => $studentId,
                        'session_term_week_id' => $weekId,
                        'date' => $date,
                        'content' => [
                            'morning' => [
                                'is_present' => null,
                                'reason' => null,
                                'datetime' => null,
                            ],
                            'afternoon' => [
                                'is_present' => null,
                                'reason' => null,
                                'datetime' => null,
                            ],
                        ],
                    ];
                });

                $attendanceContent = Attendance::where('registration_id', $studentId)
                    ->whereIn('date', $dates)
                    ->get();

                foreach ($emptyAttendanceContent as $emptyAttendance) {
                    $matchingContent = $attendanceContent->firstWhere('date', $emptyAttendance['date']);
                    if ($matchingContent) {
                        $emptyAttendance['id'] = $matchingContent['id'];
                        $emptyAttendance['content'] = json_decode($matchingContent['content'], true);
                    }
                    $attendanceData[] = $emptyAttendance; // Add to $attendanceData for each week
                }
            }

            $student->attendance = $attendanceData;
        }

        // Update weeks data with the days
        $weeks = $weeks->map(function ($week) use ($days) {
            $weekId = $week->id;
            $week->days = $days[$weekId];
            return $week;
        });

        $total_days_school = ResumptionClosingDate::where(['session_term_id' => $ses_term])->first();
        $result =  $total_days_school ? $total_days_school->days_school_open : NULL;

        return response()->json(['weeks' => $weeks, 'students' => $students, 'opened' => $result]);
    }
}
