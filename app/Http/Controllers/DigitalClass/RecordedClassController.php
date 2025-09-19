<?php

namespace App\Http\Controllers\DigitalClass;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\RecordedVideo;
use App\Models\SessionTerm;
use App\Models\SubjectTeacher;
use App\Models\UserMonitor;
use App\Models\UserRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;

class RecordedClassController extends Controller
{
    public function index()
    {
        return Inertia::render('DigitalClass/RecordedClass/Index');
    }

    public function RecordedVideos(Request $request)
    {

        $class_school_id = $request->input('classSchId');
        $ses_term = getActiveSessionTerm();;
        $term_id = $ses_term->term_id;
        $session_id =  $ses_term->session_id;
        $prev_sess_id =  $session_id - 1;
        $subject_id = $request->input('subjectId');
        $existing_recorded_videos = [];

        $prev_sess_term = SessionTerm::where(['session_id' => $prev_sess_id, 'term_id' => $term_id])->first();
        $prev_subject_teacher_id = SubjectTeacher::where(['class_school_Id' => $class_school_id, 'subject_id' => $subject_id,
                                    'session_term_id' => $prev_sess_term->id])->first();
        if($prev_subject_teacher_id) {
            $existing_recorded_videos = RecordedVideo::where('subject_teacher_id', $prev_subject_teacher_id->id)->get();
        }
        ///declearation of empty array for stat
        $joined = [];
        $rated = [];

        $videos = DB::table('scheme_of_works')
                    ->join('subject_teachers as st','st.subject_id', '=', 'scheme_of_works.subject_id')
                    ->join('users', 'users.id', '=', 'st.user_id')
                    ->join('class_descriptions as cd', 'cd.class_programme_id', 'scheme_of_works.class_programme_id')
                    ->join('class_schools as cs', 'cd.id', 'cs.class_description_id')
                    ->leftJoin('recorded_videos', function ($join) {
                        $join->on('recorded_videos.subject_teacher_id', '=', 'st.id');
                        $join->on('recorded_videos.scheme_of_work_id', '=', 'scheme_of_works.id');
                    })
                    ->where(['scheme_of_works.subject_id' => $subject_id, 'cs.id' => $class_school_id, 
                            'scheme_of_works.session_term_id' => $ses_term->id])
                    ->select('scheme_of_works.*', 'scheme_of_works.id as sowid', 'st.*', 'st.id as ssid', 
                            'users.fname', 'users.lname', 'users.mname', 'recorded_videos.*', 'recorded_videos.id as lsid', 
                            'recorded_videos.status as lsstatus', 'st.user_id as tid')
                    ->orderBy('scheme_of_works.week_id', 'asc')
                    ->distinct()
                    ->get()
                    ->toArray();  
                    $videos = $this->my_array_unique($videos);   

        foreach ($videos as $key => $l) {
            $avgRating = UserRating::where([['ratingable_id', $l->lsid], ['ratingable_type', 'App\Models\RecordedVideo']])->avg('score');
            $studentJoined = UserMonitor::where([['monitorable_id', $l->lsid], ['monitorable_type', 'App\Models\RecordedVideo']])->whereJsonContains('parameters->joined', true)->count();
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
                            ->join('subject_teachers', function ($join) use ($class_school_id, $ses_term) {
                                $join->on('subject_teachers.subject_id', '=', 'course_registrations.subject_id');
                                $join->where('subject_teachers.class_school_id', $class_school_id);
                                $join->where('subject_teachers.session_term_id', $ses_term->id);
                            })
                            ->join('registrations', function ($join) use ($class_school_id, $ses_term) {
                                $join->on('registrations.id', '=', 'course_registrations.registration_id');
                                $join->where('registrations.class_school_id', $class_school_id);
                                $join->where('registrations.session_term_id', $ses_term->id);
                            })
                            ->where(['course_registrations.subject_id' => $subject_id, 'course_registrations.session_term_id' => $ses_term->id])
                            ->count();;

        $stat = [
            'totalStudents' => $totalStudent,
            'avgJoined' => count($joined) == 0 ? 0 : array_sum($joined)/count($joined),
            'totalRate' => count($rated),
            'avgRating' => count($rated) == 0 ? 0 : array_sum($rated)/count($rated)
        ];

        return response()->json(['videos' => $videos, 'stat' => $stat, 'existing_recorded_videos' => $existing_recorded_videos]);
    }

    public function add_recorded_class_content(Request $request)
    {
        $request->validate([
            'ssi' => 'required ',
            'sowi' => 'required',
        ]);

        $recorded_videos = RecordedVideo::firstOrNew(['subject_teacher_id' => $request->input('ssi'), 'scheme_of_work_id' => $request->input('sowi')]);
        $recorded_videos->subject_teacher_id = $request->input('ssi');
        $recorded_videos->scheme_of_work_id = $request->input('sowi');
        $recorded_videos->school_id = $request->input('schoolId');

        if($request->input('videoData') != ""){
            $videoFile = $this->uploadContent($request->input('videoData'));   
        } else {
            $videoFile = $request->input('url');
        }

        $contArr = ['video' => [$videoFile]];              
        
        if($recorded_videos->content == null){
            $recorded_videos->content = json_encode($contArr);
        } else {
            $contentData = json_decode($recorded_videos->content, true);
        
            array_push($contentData['video'], $contArr['video'][0]);           

            $recorded_videos->content = json_encode($contentData);
        }   

        $recorded_videos->save();

        return true;
    }

    public function  viewContent(Request $request)
    {
        $recorded_id = $request->get('id');

        $recorded = RecordedVideo::where('id', $recorded_id)->with(['subjectTeacher.user', 'schemeOfWork'])->first();
        return Inertia::render('DigitalClass/RecordedClass/ViewVideo', ['lesson' => $recorded]);
    }

    public function deleteContent(Request $request)
    {
        $recorded_videos = RecordedVideo::where('id', $request->input('lsid'))->first();
        $contentData = json_decode($recorded_videos->content, true);

        if($request->input('type') == 'word'){
            $url = $contentData['word'][$request->input('index')];
        } else {
            $url = $contentData['video'][$request->input('index')];
        }

        $name = substr($url, strrpos($url, '/') + 1);

         ///////get the file dir of tenant previous image
         $file = str_replace(url('/storage/recordedVideos/'), "", $url);
 
         ////if condition to check if image exist and if it exist it should delete it
         if (file_exists(storage_path('app/public/recordedVideos/' . $file))) {
             unlink(storage_path('app/public/recordedVideos/' . $file));
         }

         $request->input('type') == 'word' ? array_splice($contentData['word'], $request->input('index'), 1) : array_splice($contentData['video'], $request->input('index'), 1);

         $content = ['video' => $contentData['video']];
         $recorded_videos->content = json_encode($content);
         $recorded_videos->save();

         return true;
    }

    public function classroom()
    {
        
    }

    public function studentJoined(Request $request)
    {
        $recorded_video = RecordedVideo::find($request->input('lsid')); 
        
        $monitor =  $recorded_video->UserMonitor()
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

    public function approve_recorded_video(Request $request)
    {
        RecordedVideo::where('id', $request->get('id'))
                    ->update([
                        'status' => $request->get('status')
                    ]);
    }

    public function get_rating_categories()
    {
        $ratingCat = Rating::where('package_code', 'digital_class')->get();

        return $ratingCat;
    }

    public function save_rating(Request $request)
    {
        $recorded_video = RecordedVideo::find($request->input('lsid'));

        foreach($request->input('rateCat') as $data){
            $ratings = $recorded_video->UserRatings()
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

    private function uploadContent($fileData){
        $pos  = strpos($fileData, ';');
        $type = explode(':', substr($fileData, 0, $pos))[1];
        $name = time();
        $typeExt = explode('/',$type)[1];
        $ext='';
        $filename = '';
        
        if (strpos($fileData, ',') != false) {
            $data = explode(',', $fileData)[1];
        }

        $data = base64_decode($data);
        $path = storage_path('app/public/recordedVideos/');
        if(!File::isDirectory($path)){
            File::makeDirectory($path, 0777, true, true);
        }
        
        if ($typeExt == 'mp4' || $typeExt == 'mpeg' || $typeExt == 'avi'){
            $ext = 'mp4';
            $filename  = $name.'.'.$ext;           
        } else {
            $ext = 'docx';
            $filename  = $name.'.'.$ext;
        }
        
        file_put_contents($path.$filename, $data);

        return  asset('storage/recordedVideos/' . $filename);
    }
}

