<?php

namespace App\Http\Controllers\DigitalClass;

use App\Models\User;
use Inertia\Inertia;
use App\Models\LiveClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\Registration;
use App\Models\SchoolProgrammeSubject;
use App\Models\Student;
use App\Models\UserMonitor;
use App\Models\UserRating;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class LiveClassController extends Controller
{
    public function index()
    {
        return Inertia::render('DigitalClass/LiveClass/Index');
    }

    public function CreateMeetingLink(Request $request)
    {
        $validatedData = $request->validate([ 
            'link' => 'required',
        ]);
        $meetingLink = User::where('id', $request->input('id'));
        $meetingLink->update([
            'meeting_url' => $request->input('link')
        ]);

        return true;
    }

    public function count_classes(Request $request)
    {
        $class_school = $request->classSchId;
        $school_id = $request->schoolId;
        $subject_id = $request->subjectId;
        $sess_term_id = $request->selectedSesTerm;

        $getClassCount = DB::table('live_class as lc')
                    ->join('class_schools as cs', 'cs.id', '=', 'lc.class_school_id')
                    ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                    ->where(['lc.school_id'=> $school_id, 
                            'lc.subject_id'=> $subject_id,
                            'lc.class_school_id'=> $class_school,
                            'lc.session_term_id'=> $sess_term_id ])
                    ->count();
        return $getClassCount;
    }

    public function fetch_live_classes(Request $request)
    {
        date_default_timezone_set('Africa/Lagos');

        // Then call the date functions
        $date = date('Y-m-d');

        $statusElasped = LiveClass::where('date' ,'<',  $date)
                        ->update(['status' => '3']);

        $statusOngoing = LiveClass::where('date' , $date)
                        ->update(['status' => '1']);

        $statusScheduled = LiveClass::where('date','>' , $date)
                        ->update(['status' => '2']);

        $class_school = $request->classSchId;
        $school_id = $request->schoolId;
        $subject_id = $request->subjectId;
        $sess_term_id = $request->selectedSesTerm;
        
        $ratingCat = Rating::where('package_code', 'digital_class')->count();
        $getClass = DB::table('live_class as lc')
                        ->join('class_schools as cs', 'cs.id', '=', 'lc.class_school_id')
                        ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                        ->select('lc.*','s.subject_name', 's.subject_code',)
                        ->where(['lc.school_id'=> $school_id, 'lc.subject_id'=> $subject_id,
                            'lc.class_school_id'=> $class_school, 'lc.session_term_id'=> $sess_term_id ])
                        ->orderBy('lc.status', 'asc')
                        ->get()->toArray();
            //get rating for an individual class
            foreach($getClass as $data){
                $averageRate = UserRating::where('ratingable_id', $data->id)
                                ->where('ratingable_type','App\Models\LiveClass')->avg('score');
                $data->rate = $averageRate;
                $totalRate = UserRating::where('ratingable_id', $data->id)
                                ->where('ratingable_type','App\Models\LiveClass')->count();
                if ($ratingCat == 0) {
                    $ratingCat = 1;
                };
                $data->totalRate = $totalRate / $ratingCat; 

                //student monitor
                $totalJoined = UserMonitor::where('monitorable_id', $data->id)
                                ->where('monitorable_type','App\Models\LiveClass')->count();
                $data->joined = $totalJoined;

                //view student in monitor
                $studentJoined =DB::table('user_monitors as um')
                                    ->join('users as u', 'u.id', '=', 'um.user_id')
                                    ->select('u.id','u.userid','u.fname','u.lname','u.mname','u.image')
                                    ->where('monitorable_id', $data->id)
                                    ->where('monitorable_type','App\Models\LiveClass')
                                    ->get();
                $data->student = $studentJoined;
            }  

        return $getClass;
    }

    public function getClassRating(Request $request)
    {
        $class_school = $request->classSchId;
        $school_id = $request->schoolId;
        $subject_id = $request->subjectId;
        $sess_term_id = $request->selectedSesTerm;

        $ClassRating = DB::table('live_class as lc')
                        ->join('class_schools as cs', 'cs.id', '=', 'lc.class_school_id')
                        ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                        ->select('lc.*','s.subject_name', 's.subject_code',)
                        ->where(['lc.school_id'=> $school_id, 'lc.subject_id'=> $subject_id,
                            'lc.class_school_id'=> $class_school, 'lc.session_term_id'=> $sess_term_id ])
                        ->pluck('id')->toArray();

        $averageRate = UserRating::whereIn('ratingable_id', $ClassRating)
                        ->where('ratingable_type','App\Models\LiveClass')->avg('score');
        $totalRate = UserRating::whereIn('ratingable_id', $ClassRating)
                        ->where('ratingable_type','App\Models\LiveClass')->count();
        $ratingCat = Rating::where('package_code', 'digital_class')->count();
        if ($ratingCat == 0) {
            $ratingCat = 1;
        };

        $totalRate = $totalRate / $ratingCat; 

        //student monitor
        $totalJoined = UserMonitor::whereIn('monitorable_id', $ClassRating)
                        ->where('monitorable_type','App\Models\LiveClass')->count();
        
        return response()->json(['averageRate' => $averageRate, 
                                'totalRate' => $totalRate, 'totalJoined' => $totalJoined, ]);
    }

    public function GetWeeks()
    {
        $ses_term = getActiveSessionTerm();
        $getweeks = DB::table('session_term_weeks as wt')
                    ->join('weeks as w', 'w.id', '=', 'wt.week_id' )
                    ->join('session_terms as st', 'st.id', '=', 'wt.session_term_id' )
                    ->select('w.week_name','w.id')
                    ->where('wt.session_term_id', $ses_term->id)
                    ->get();
                
        return $getweeks;     
    }
    //function to schedule classes
    public function createLiveClass(Request $request)
    {   
        $ses_term = getActiveSessionTerm();
        $url = Auth::user()->meeting_url;
        $validatedData = $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
            'week_id' => 'required',
            'topic' => 'required',
            'date_id' => 'required',
            'time_id' => 'required',
        ]);

        $create = LiveClass::create([
            'class_school_id' => $request->input('class_id'),
            'subject_id' => $request->input('subject_id'),
            'week_id' => $request->input('week_id'),
            'session_term_id' => $ses_term->id,
            'topic' => $request->input('topic'),
            'date' => $request->input('date_id'),
            'time' => $request->input('time_id'),
            'school_id' => $request->input('school_id'),
            'meeting_url' => $url,
            'status' => '2',

        ]);
        return true;
    }

    //func to get scheme of work topic
    public function SchemeTopic(Request $request)
    {
        $ses_term = getActiveSessionTerm();
        $topic = DB::table('class_schools as cs')
                        ->join('class_descriptions as cd', 'cs.class_description_id', 'cd.id')
                        ->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
                        ->join('scheme_of_works as sw', 'sw.class_programme_id', '=', 'cp.id')
                        ->select('sw.topic')
                        ->where(['sw.week_id'=> $request->input('filters.week_id'),
                                'sw.subject_id' => $request->input('filters.subject_id'),
                                'sw.session_term_id' => $ses_term->id , 
                                'cs.id' => $request->input('filters.class_id')])
                        ->get();

        return $topic;
    }

    //edit live class schedule
    public function editLiveClass(Request $request)
    {
        $liveClassEdit = LiveClass::where('id', $request->input('id'));

         // get the old request and store it in a variable to use to log activity 
         $logEdit = LiveClass::where('id', $request->input('id'))->first();

        $validatedData = $request->validate([
            'topic' => 'required',
            'date' => 'required',
            'time' => 'required'
        ]);
        $liveClassEdit->update([
            'topic' => $request->input('topic'),
            'date' => $request->input('date'),
            'time' => $request->input('time'),
        ]);
            // activity()
            //     // ->performedOn($logEdit)
            //     ->withProperties(['Topic' => $request->input('topic'),
            //                          'Date' => $request->input('date'),
            //                          'Time' => $request->input('time'),])
            //     ->log('Edited a Scheduled Live Class' );
        return true;
    }

    //  fetch student subjects
    public function fetch_student_subject(Request $request)
    {
        $ses_term = getActiveSessionTerm();
        $student = Auth::user();

        $student_reg = Registration::where(['user_id' => $student->id, 'session_term_id' => $ses_term->id])->first();

        if(is_null($student_reg)) {
            return response()->json(['Student not yet registered for current Session and Term'], 400);
        }

        $subjects = SchoolProgrammeSubject::join('class_programmes as cp', 'cp.programme_id', 'school_programme_subjects.programme_id')
                                ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                                ->join('class_schools as cs', 'cd.id', 'cs.class_description_id')
                                ->join('subjects as subj', 'subj.id', 'school_programme_subjects.subject_id')
                                ->select('subj.*')
                                ->orderBy('subj.subject_name', 'ASC')
                                ->where(['cs.id' => $student_reg->class_school_id, 
                                    'school_programme_subjects.school_id' => $student_reg->school_id])
                                ->get();
        return $subjects;
    }

    public function fetch_student_liveclasses(Request $request)
    {
        date_default_timezone_set('Africa/Lagos');

        // Then call the date functions
        $date = date('Y-m-d');

        $statusElasped = LiveClass::where('date' ,'<',  $date)
                        ->update(['status' => '3']);

        $statusOngoing = LiveClass::where('date' , $date)
                        ->update(['status' => '1']);

        $statusScheduled = LiveClass::where('date','>' , $date)
                        ->update(['status' => '2']);

        $ses_term = getActiveSessionTerm();
        $student = Auth::user();
        
        $getClass = DB::table('live_class as lc')
                        ->join('class_schools as cs', 'cs.id', '=', 'lc.class_school_id')
                        ->join('registrations as reg', 'reg.class_school_id', 'cs.id')
                        ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                        ->select('lc.*','s.subject_name', 's.subject_code',)
                        ->where(['reg.user_id' => $student->id, 'reg.session_term_id'=> $ses_term->id]);
                        
        // check if filters are being selected
        if ($request->has('filters')) {
            // check if filter is by session term
            if (!is_null($request->input('filters.selectedSubj'))) {
                $getClass->where('lc.subject_id' , $request->input('filters.selectedSubj'));
            }
        }

        return $getClass->orderBy('status', 'asc')->paginate(10);
    }

    public function fetch_student_liveclassesCount(Request $request)
    {
        $ses_term = getActiveSessionTerm();
        $student = Auth::user();

        $getClassCount = DB::table('live_class as lc')
                    ->join('registrations as r', 'r.class_school_id', '=', 'lc.class_school_id')
                    ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                    ->select('lc.*','s.subject_name', 's.subject_code')
                    ->where(['r.user_id'=> $student->id,'r.session_term_id'=> $ses_term->id]);

                    // check if filters are being selected
                    if ($request->has('filters')) {
                        // check if filter is by session term
                        if (!is_null($request->input('filters.selectedSubj'))) {
                            $getClassCount->where('lc.subject_id' , $request->input('filters.selectedSubj'));
                        }
                    }
        
        $getOngoingClasses = DB::table('live_class as lc')
                        ->join('registrations as r', 'r.class_school_id', '=', 'lc.class_school_id')
                        ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                        ->select('lc.*','s.subject_name', 's.subject_code')
                        ->where(['r.user_id'=> $student->id,'r.session_term_id'=> $ses_term->id, 'lc.status'=> 1]);

                        // check if filters are being selected
                        if ($request->has('filters')) {
                            // check if filter is by session term
                            if (!is_null($request->input('filters.selectedSubj'))) {
                                $getOngoingClasses->where('lc.subject_id' , $request->input('filters.selectedSubj'));
                            }
                        }

            $getScheduledClasses = DB::table('live_class as lc')
                        ->join('registrations as r', 'r.class_school_id', '=', 'lc.class_school_id')
                        ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                        ->select('lc.*','s.subject_name', 's.subject_code')
                        ->where(['r.user_id' => $student->id,'r.session_term_id'=> $ses_term->id, 'lc.status'=> 2]);

                        // check if filters are being selected
                        if ($request->has('filters')) {
                            // check if filter is by session term
                            if (!is_null($request->input('filters.selectedSubj'))) {
                                $getScheduledClasses->where('lc.subject_id' , $request->input('filters.selectedSubj'));
                            }
                        }

            //student monitor
            $totalJoined = UserMonitor::whereIn('monitorable_id', $getClassCount->pluck('id')->toArray())
                        ->where('user_id', Auth::user()->id)
                        ->where('monitorable_type','App\Models\LiveClass')->count();

        return response()->json(['classCount' => $getClassCount->count(), 
                                'ongoingClass' => $getOngoingClasses->count(),
                                'totalJoined' => $totalJoined,
                                'scheduledClass' => $getScheduledClasses->count()]);
    }

    public function student_join_class(Request $request)
    {
        $class = LiveClass::find($request->input('class_id'));
            $joined = $class->monitors()
                    ->firstOrNew([
                        'user_id' => Auth::user()->id,
                    ]);
                    $joined->parameters = 1;
            $joined->save();
    }

    public function get_rating_categories()
    {
        $ratingCat = Rating::where('package_code', 'digital_class')->get();

        return $ratingCat;
    }

    public function save_student_ratings(Request $request)
    {
        $class = LiveClass::find($request->input('class_id'));
        foreach($request->input('rateCat') as $data){
            $ratings = $class->ratings()
                    ->firstOrNew([
                        'user_id' => Auth::user()->id,
                        'rating_id' => $data['id'],
                    ]);
                    $ratings->score = $data['rate'];
            $ratings->save();
        }

        return true;
    }
}
