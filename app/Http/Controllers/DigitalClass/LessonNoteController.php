<?php

namespace App\Http\Controllers\DigitalClass;

use App\Http\Controllers\Controller;
use App\Models\ClassSchool;
use App\Models\LessonNote;
use App\Models\LessonNoteVisit;
use App\Models\ProgrammeSubject;
use App\Models\Rating;
use App\Models\SchemeOfWork;
use App\Models\SchoolProgrammeSubject;
use App\Models\SessionTerm;
use App\Models\SubjectTeacher;
use App\Models\User;
use App\Models\UserMonitor;
use App\Models\UserRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;

class LessonNoteController extends Controller
{
    public function recordVisit(Request $request)
    {
        $user_id = $request->input('user_id');
        $lesson_note_id = $request->input('lesson_note_id');
        $scheme_of_work_id = $request->input('scheme_of_work_id');
        // dd($lesson_note_id);

        $visitRecord = LessonNoteVisit::firstOrNew([
            'user_id' => $user_id,
            'scheme_of_work_id' => $scheme_of_work_id,
            'lesson_note_id' => $lesson_note_id,
            'category' => 'administration'
        ]);

        // Increment the visit count
        $visitRecord->count++;

        // dd($visitRecord);
        $visitRecord->save();

        return response()->json(['message' => 'Visit recorded successfully']);
    }
    public function index()
    {
        return Inertia::render('DigitalClass/LessonNote/Index');
    }

    public function classroom(Request $request)
    {
        $lesson_id = $request->get('id');
        $lesson = LessonNote::where('id', $lesson_id)->with('subjectTeacher.user')->first();

        return Inertia::render('DigitalClass/LessonNote/JoinClass', ['lesson' => $lesson]);
    }

    public function viewContent(Request $request)
    {
        $lesson_id = $request->get('id');

        $lesson = LessonNote::where('scheme_of_work_id', $lesson_id)->with('subjectTeacher.user')->first();
        return Inertia::render('DigitalClass/LessonNote/ViewManageContent', ['lesson' => $lesson]);
    }



    //  function to get classes
    public function get_classes(Request $request, $school_id)
    {
        $session_term_id =  getActiveSessionTerm()->id;

        if (Auth::user()->user_type_id == 1) {
            $data =  ClassSchool::without('classDescription')
                ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as prog', 'prog.id', 'cp.programme_id')
                ->join('classes as c', 'c.id', 'cp.classes_id')
                ->select(
                    'c.name',
                    'cd.name as armname',
                    'cd.id as class_description_id',
                    'class_schools.id',
                    'prog.name as prog_name'
                )
                ->orderBy('c.name', 'ASC')
                ->orderBy('cd.name', 'ASC')
                ->get();
        } else {
            $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                ->where('tch.user_id', Auth::user()->id)
                ->first();

            if ($user->is_school_admin == 'yes' || isCurrentHeadOfSchool()) {
                $data =  ClassSchool::without('classDescription')
                    ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as prog', 'prog.id', 'cp.programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    ->select(
                        'c.name',
                        'cd.name as armname',
                        'cd.id as class_description_id',
                        'class_schools.id',
                        'prog.name as prog_name'
                    )
                    ->where(['class_schools.school_id' => $school_id])
                    ->orderBy('c.name', 'ASC')
                    ->orderBy('cd.name', 'ASC')
                    ->get();
            } else if ($user->type == 'teaching' && $user->is_school_admin == 'no') {
                $data = ClassSchool::without('classDescription')
                    ->join('subject_teachers as stf_subj', 'class_schools.id', 'stf_subj.class_school_id')
                    ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                    ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as pc', 'pc.id', '=', 'cd.class_programme_id')
                    ->join('programmes as prog', 'prog.id', 'cp.programme_id')
                    ->join('classes as c', 'c.id', '=', 'pc.classes_id')
                    ->select(
                        'c.name',
                        'cd.name as armname',
                        'cd.id as class_description_id',
                        'class_schools.id',
                        'prog.name as prog_name'
                    )
                    ->where([
                        'stf_subj.user_id' => $user->user_id,
                        'class_schools.school_id' => $school_id,
                        'stf_subj.session_term_id' => $session_term_id
                    ])
                    ->orderBy('c.name', 'ASC')
                    ->orderBy('cd.name', 'ASC')
                    ->distinct()
                    ->get();
            }
        }
        return $data;
    }

    public function get_subjects(Request $request)
    {
        $session_term_id =  getActiveSessionTerm()->id;

        if (Auth::user()->user_type_id == 1) {
            $data =  ProgrammeSubject::join('class_programmes as cp', 'cp.programme_id', 'programme_subjects.programme_id')
                ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                ->join('class_schools as cs', 'cd.id', 'cs.class_description_id')
                ->join('subjects as subj', 'subj.id', 'school_programme_subjects.subject_id')
                ->select('subj.*')
                ->orderBy('subj.subject_name', 'ASC')
                ->where(['cs.id' => $request->class_school_id])
                ->get();
        } else {
            $user = User::join('teachers as tch', 'tch.user_id', 'users.id')
                ->where('tch.user_id', Auth::user()->id)
                ->first();

            if ($user->is_school_admin == 'yes' || isCurrentHeadOfSchool()) {
                $data =  SchoolProgrammeSubject::join('class_programmes as cp', 'cp.programme_id', 'school_programme_subjects.programme_id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->join('class_schools as cs', 'cd.id', 'cs.class_description_id')
                    ->join('subjects as subj', 'subj.id', 'school_programme_subjects.subject_id')
                    ->select('subj.*')
                    ->orderBy('subj.subject_name', 'ASC')
                    ->where([
                        'cs.id' => $request->class_school_id,
                        'school_programme_subjects.school_id' => $request->school_id
                    ])
                    ->get();
            } else if ($user->type == 'teaching' && $user->is_school_admin == 'no') {
                $data =  SchoolProgrammeSubject::join('class_programmes as cp', 'cp.programme_id', 'school_programme_subjects.programme_id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->join('class_schools as cs', 'cd.id', 'cs.class_description_id')
                    ->join('subjects as subj', 'subj.id', 'school_programme_subjects.subject_id')
                    ->join('subject_teachers as stf_subj', 'cs.id', 'stf_subj.class_school_id')
                    ->select('subj.*')
                    ->orderBy('subj.subject_name', 'ASC')
                    ->where([
                        'cs.id' => $request->class_school_id,
                        'school_programme_subjects.school_id' => $request->school_id,
                        'stf_subj.session_term_id' => $session_term_id,
                        'stf_subj.user_id' => $user->user_id,
                    ])
                    ->get();
            }
        }
        return $data;
    }

    public function get_lesson_notes(Request $request)
    {


        $class_id = $request->input('classId');
        $ses_term = SessionTerm::where('id', $request->input('selectedSesTerm'))->first();
        $term_id = $ses_term->term_id;
        $session_id =  $ses_term->session_id;
        $prev_sess_id =  $session_id - 1;
        $subject_id = $request->input('subjectId');
        $progId = $request->input('progId');
        $existing_lesson_note = [];

        $prev_sess_term = SessionTerm::where(['session_id' => $prev_sess_id, 'term_id' => $term_id])->first();
        // $prev_scheme_id = SchemeOfWork::join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
        //                                 ->where(['cp.classes_id' => $class_id, 'cp.programme_id' => $progId, 'subject_id' => $subject_id,
        //                                 'session_term_id' => $prev_sess_term->id])->first();
        if ($prev_sess_term) {
            // $existing_lesson_note = LessonNote::join('scheme_of_works as schm', 'schm.id', 'lesson_notes.scheme_of_work_id')
            //     ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
            //     ->where([
            //         'schm.session_term_id' => $prev_sess_term->id, 'subject_id' => $subject_id,
            //         'cp.classes_id' => $class_id, 'cp.programme_id' => $progId
            //     ])
            //     ->get();
        }
        ///declearation of empty array for stat
        $joined = [];
        $rated = [];

        $lessons = DB::table('scheme_of_works')
            // ->join('subject_teachers as st','st.subject_id', '=', 'scheme_of_works.subject_id')
            // ->join('users', 'users.id', '=', 'st.user_id')
            ->join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
            ->leftJoin('lesson_notes', 'lesson_notes.scheme_of_work_id', 'scheme_of_works.id')
            ->where([
                'scheme_of_works.subject_id' => $subject_id, 'cp.classes_id' => $class_id,
                'cp.programme_id' => $progId, 'scheme_of_works.term_id' => $ses_term->term_id
            ])
            ->select(
                'scheme_of_works.*',
                'scheme_of_works.id as sowid',
                'lesson_notes.*',
                'lesson_notes.id as lsid',
                'lesson_notes.status as lsstatus'
            )
            ->orderBy('scheme_of_works.week_id', 'asc')
            ->distinct()
            ->get()
            ->toArray();
        $lessons = $this->my_array_unique($lessons);

        foreach ($lessons as $key => $l) {
            $avgRating = UserRating::where([['ratingable_id', $l->lsid], ['ratingable_type', 'App\Models\LessonNote']])->avg('score');
            $studentJoined = UserMonitor::where([['monitorable_id', $l->lsid], ['monitorable_type', 'App\Models\LessonNote']])->whereJsonContains('parameters->joined', true)->count();
            $l->avgRating = $avgRating;
            $l->studentJoined = $studentJoined;

            if ($avgRating != null || $avgRating != 0) {
                array_push($rated, $avgRating);
            }
            if ($studentJoined != null || $studentJoined != 0) {
                array_push($joined, $studentJoined);
            }
        }

        $totalStudent = DB::table('course_registrations')
            ->join('registrations', function ($join) use ($ses_term) {
                $join->on('registrations.id', '=', 'course_registrations.registration_id');
                $join->where('registrations.session_term_id', $ses_term->id);
            })
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->where([
                'course_registrations.subject_id' => $subject_id, 'course_registrations.session_term_id' => $ses_term->id,
                'cp.classes_id' => $class_id, 'cp.programme_id' => $progId
            ])
            ->count();;

        $stat = [
            'totalStudents' => $totalStudent,
            'avgJoined' => count($joined) == 0 ? 0 : array_sum($joined) / count($joined),
            'totalRate' => count($rated),
            'avgRating' => count($rated) == 0 ? 0 : array_sum($rated) / count($rated)
        ];

        return response()->json(['lessons' => $lessons, 'stat' => $stat, 'existing_lesson_notes' => $existing_lesson_note]);
    }

    // public function get_lesson_notes_duplicate(Request $request)
    // {
    //     $class_school_id = $request->input('classSchId');
    //     $ses_term = getActiveSessionTerm();;
    //     $term_id = $ses_term->term_id;
    //     $session_id =  $ses_term->session_id;
    //     $prev_sess_id =  $session_id - 1;
    //     $subject_id = $request->input('subjectId');
    //     $existing_lesson_note = [];

    //     $prev_sess_term = SessionTerm::where(['session_id' => $prev_sess_id, 'term_id' => $term_id])->first();
    //     $prev_subject_teacher_id = SubjectTeacher::where(['class_school_Id' => $class_school_id, 'subject_id' => $subject_id,
    //                                 'session_term_id' => $prev_sess_term->id])->first();
    //     if($prev_subject_teacher_id) {
    //         $existing_lesson_note = LessonNote::where('subject_teacher_id', $prev_subject_teacher_id->id)->get();
    //     }
    //     ///declearation of empty array for stat
    //     $joined = [];
    //     $rated = [];

    //     $lessons = DB::table('scheme_of_works')
    //                 ->join('subject_teachers as st','st.subject_id', '=', 'scheme_of_works.subject_id')
    //                 ->join('users', 'users.id', '=', 'st.user_id')
    //                 ->join('class_descriptions as cd', 'cd.class_programme_id', 'scheme_of_works.class_programme_id')
    //                 ->join('class_schools as cs', 'cd.id', 'cs.class_description_id')
    //                 ->leftJoin('lesson_notes', function ($join) {
    //                     $join->on('lesson_notes.subject_teacher_id', '=', 'st.id');
    //                     $join->on('lesson_notes.scheme_of_work_id', '=', 'scheme_of_works.id');
    //                 })
    //                 ->where(['scheme_of_works.subject_id' => $subject_id, 'cs.id' => $class_school_id,
    //                         'scheme_of_works.session_term_id' => $ses_term->id])
    //                 ->select('scheme_of_works.*', 'scheme_of_works.id as sowid', 'st.*', 'st.id as ssid',
    //                         'users.fname', 'users.lname', 'users.mname', 'lesson_notes.*', 'lesson_notes.id as lsid',
    //                         'lesson_notes.status as lsstatus', 'st.user_id as tid')
    //                 ->orderBy('scheme_of_works.week_id', 'asc')
    //                 ->distinct()
    //                 ->get()
    //                 ->toArray();
    //                 $lessons = $this->my_array_unique($lessons);

    //     foreach ($lessons as $key => $l) {
    //         $avgRating = UserRating::where([['ratingable_id', $l->lsid], ['ratingable_type', 'App\Models\LessonNote']])->avg('score');
    //         $studentJoined = UserMonitor::where([['monitorable_id', $l->lsid], ['monitorable_type', 'App\Models\LessonNote']])->whereJsonContains('parameters->joined', true)->count();
    //         $l->avgRating = $avgRating;
    //         $l->studentJoined = $studentJoined;

    //         if ($avgRating != null || $avgRating != 0) {
    //             array_push($rated, $avgRating);
    //         }
    //         if ($studentJoined != null || $studentJoined != 0) {
    //             array_push($joined, $studentJoined);
    //         }
    //     }

    //     $totalStudent = DB::table('course_registrations')
    //                         ->join('subject_teachers', function ($join) use ($class_school_id, $ses_term) {
    //                             $join->on('subject_teachers.subject_id', '=', 'course_registrations.subject_id');
    //                             $join->where('subject_teachers.class_school_id', $class_school_id);
    //                             $join->where('subject_teachers.session_term_id', $ses_term->id);
    //                         })
    //                         ->join('registrations', function ($join) use ($class_school_id, $ses_term) {
    //                             $join->on('registrations.id', '=', 'course_registrations.registration_id');
    //                             $join->where('registrations.class_school_id', $class_school_id);
    //                             $join->where('registrations.session_term_id', $ses_term->id);
    //                         })
    //                         ->where(['course_registrations.subject_id' => $subject_id, 'course_registrations.session_term_id' => $ses_term->id])
    //                         ->count();;

    //     $stat = [
    //         'totalStudents' => $totalStudent,
    //         'avgJoined' => count($joined) == 0 ? 0 : array_sum($joined)/count($joined),
    //         'totalRate' => count($rated),
    //         'avgRating' => count($rated) == 0 ? 0 : array_sum($rated)/count($rated)
    //     ];

    //     return response()->json(['lessons' => $lessons, 'stat' => $stat, 'existing_lesson_notes' => $existing_lesson_note]);
    // }

    public function add_lesson_note_content(Request $request)
    {

        $contArr = [];

        $request->validate([
            'sowi' => 'required',
        ]);

        $lesson = LessonNote::firstOrNew(['scheme_of_work_id' => $request->input('sowi')]);
        // $lesson->subject_teacher_id = $request->input('ssi');
        $lesson->scheme_of_work_id = $request->input('sowi');
        // $lesson->school_id = $request->input('schoolId');
        if ($request->input('textData') != "") {
            $request->validate([
                'textData' => 'required ',
            ]);

            $textFile = $this->uploadContent($request->input('textData'));
            $contArr = ['word' => [$textFile]];
        }

        if ($lesson->content == null) {
            $lesson->content = json_encode($contArr);
        } else {
            $contentData['word'] = [$contArr['word'][0]];


            $lesson->content = json_encode($contentData);
        }

        $lesson->new_upload = 'true';
        $lesson->save();
        return true;
    }

    public function approve_lesson_note(Request $request)
    {
        LessonNote::where('id', $request->get('id'))
            ->update([
                'status' => $request->get('status')
            ]);
    }

    public function deleteContent(Request $request)
    {
        $lesson = LessonNote::where('id', $request->input('lsid'))->first();
        $contentData = json_decode($lesson->content, true);

        if ($request->input('type') == 'word') {
            $url = $contentData['word'][$request->input('index')];
        } else {
            $url = $contentData['video'][$request->input('index')];
        }

        $name = substr($url, strrpos($url, '/') + 1);

        ///////get the file dir of tenant previous image
        $file = str_replace(url('/storage/lessons/'), "", $url);

        ////if condition to check if image exist and if it exist it should delete it
        if (file_exists(storage_path('app/public/lessons/' . $file))) {
            unlink(storage_path('app/public/lessons/' . $file));
        }

        $request->input('type') == 'word' ? array_splice($contentData['word'], $request->input('index'), 1) : array_splice($contentData['video'], $request->input('index'), 1);

        $content = ['word' => $contentData['word']];
        $lesson->content = json_encode($content);
        $lesson->save();
    }

    public function get_rating_categories()
    {
        $ratingCat = Rating::where('package_code', 'elearning')->get();

        return $ratingCat;
    }

    public function studentJoined(Request $request)
    {
        $lesson = LessonNote::find($request->input('lsid'));

        $monitor =  $lesson->UserMonitor()
            ->firstOrNew([
                'user_id' => Auth::user()->id,
            ]);

        if ($monitor->parameters == null) {
            $monitor->parameters = json_encode(['joined' => true, 'engagement' => 0]);
        } else {
            $parameters = json_decode($monitor->parameters, true);
            $parameters['joined'] = true;
            $monitor->parameters = json_encode($parameters);
        }
        $monitor->save();
    }

    public function save_rating(Request $request)
    {
        $lesson = LessonNote::find($request->input('lsid'));

        foreach ($request->input('rateCat') as $data) {
            $ratings = $lesson->UserRatings()
                ->firstOrNew([
                    'user_id' => Auth::user()->id,
                    'rating_id' => $data['id'],
                ]);
            $ratings->score = $data['rate'];
            $ratings->save();
        }
    }

    //unique array
    function my_array_unique($array, $keep_key_assoc = false)
    {
        $duplicate_keys = array();
        $tmp = array();

        foreach ($array as $key => $val) {
            // convert objects to arrays, in_array() does not support objects
            if (is_object($val))
                $id = (string)$val->week_id;

            if (!in_array($id, $tmp)) {

                $tmp[] = $val->week_id;
            } else {

                $duplicate_keys[] = $key;
            }
        }

        foreach ($duplicate_keys as $key)
            unset($array[$key]);

        return $keep_key_assoc ? $array : array_values($array);
    }

    public function uploadContent($fileData)
    {
        $pos  = strpos($fileData, ';');
        $type = explode(':', substr($fileData, 0, $pos))[1];
        $name = time();
        $typeExt = explode('/', $type)[1];
        $ext = '';
        $filename = '';

        if (strpos($fileData, ',') != false) {
            $data = explode(',', $fileData)[1];
        }

        $data = base64_decode($data);
        $path = storage_path('app/public/lessons/');
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        if ($typeExt == 'mp4' || $typeExt == 'mpeg' || $typeExt == 'avi') {
            $ext = 'mp4';
            $filename  = $name . '.' . $ext;
        } else {
            $ext = 'docx';
            $filename  = $name . '.' . $ext;
        }

        file_put_contents($path . $filename, $data);

        return  asset('storage/lessons/' . $filename);
    }
}
