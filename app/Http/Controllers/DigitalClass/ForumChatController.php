<?php

namespace App\Http\Controllers\DigitalClass;

use App\Http\Controllers\Controller;
use App\Models\ForumChat;
use App\Models\LessonNote;
use App\Models\RecordedVideo;
use App\Models\Student;
use App\Models\UserMonitor;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ForumChatController extends Controller
{
    /************
     * function to get all messages
     */
    public function getMessages(Request $request){
        // dd($request->input('modelID'));
        switch($request->input('model')) {
            case 'lessonNote':
                $forum = LessonNote::find($request->input('modelID'));              
              break;
            case 'recordedVideo':
                $forum = RecordedVideo::find($request->input('modelID'));     
              break;           
          }
          if($request->schoolId) {
            return $forum->forumChats()->with('user')->get();
          }
          return $forum->forumChats()->with('user')->get();
    }
    
    /************
     * function to save images
     */
    public function sendMessage(Request $request){
        switch($request->input('model')) {
            case 'lessonNote':
                $forum = LessonNote::find($request->input('modelID')); 
                $this->recordStudentEngagement($request->input('modelID'), $request->input('model'));        
              break;
            case 'recordedVideo':
                $forum = RecordedVideo::find($request->input('modelID'));
                $this->recordStudentEngagement($request->input('modelID'), $request->input('model'));
              break;           
          }

        $newMessages = $forum->forumChats()->create([
            'sender_id' => Auth::id(),
            'message' => json_encode(['text' => $request->input('message'), 'media' => '', 'filename' =>  '']),
            'reply_to' => $request->input('reply'),
            'school_id' => $request->schoolId ?  $request->schoolId : NULL
        ]);  
        
        // broadcast(new ForumChatEvent($newMessages));

        return  response()->json(['message'=> $newMessages]); 
    }

    /*************
     * Function to
     */
    public function sendFile(Request $request)
    {
        try {
            //code...
            $pos  = strpos($request->input('fileData'), ';');
            $type = explode(':', substr($request->input('fileData'), 0, $pos))[1];
            $name = time();
            $typeExt = explode('/',$type)[1];
            $ext='';
            $filename = '';
            $tags = '';
            $url='';
            
            $allowedTypes = ['jpeg', 'jpg', 'gif', 'png', 'mp4', 'mpeg', 'avi', 'pdf', 'x-msvideo'];
            if(!in_array($typeExt, $allowedTypes)){
                return response()->json(['error' => 'file type not supported'], 404);
            }
           
    
            
            if (strpos($request->input('fileData'), ',') != false) {
                $data = explode(',', $request->input('fileData'))[1];
            }
    
            $data = base64_decode($data);
            $path = storage_path('app/public/forum/');
            if(!File::isDirectory($path)){
                File::makeDirectory($path, 0777, true, true);
            }
            
            if ($typeExt == 'jpeg' || $typeExt == 'gif' || $typeExt == 'png'){
                $ext = 'jpg';
                $filename  = $name.'.'.$ext;
                $url = asset('storage/forum/'.$name.'.'.$ext);
                $tags = "<a href='$url' target='_blank'><img src='$url' class='img-fluid' style='max-width: 100%; max-height: 150px;'></a>";
                
            }
            if ($typeExt == 'mp4' || $typeExt == 'x-msvideo' || $typeExt == 'avi'){
                $ext = 'mp4';
                $filename  = $name.'.'.$ext;
                $url = asset('storage/forum/'.$name.'.'.$ext);
                $tags="<video controls style='max-width: 100%; max-height: 150px;'>
                        <source src='$url'>
                    </video>";
            }
            if ($typeExt == 'pdf'){
                $ext = 'pdf';
                $filename  = $name.'.'.$ext;
                $url = asset('storage/forum/'.$name.'.'.$ext);
                $tags = "<object style='max-width: 100%; max-height: 150px;' data='$url'></object><a title='Download' target='_blank' href='$url'><i class='fa fa-download fa-x2 ml-3'></i></a>";
            }
            if ($typeExt == 'mpeg'){
                $ext = 'mp3';
                $filename  = $name.'.'.$ext;
                $url = asset('storage/forum/'.$name.'.'.$ext);
                $tags = "<audio controls style='max-width: 100%; max-height: 150px;'>
                        <source src='$url'>
                    </audio>";
            }
            
            file_put_contents($path.$filename, $data);
    
            switch($request->input('model')) {
                case 'lessonNote':
                    $forum = LessonNote::find($request->input('modelID'));  
                    $this->recordStudentEngagement($request->input('modelID'),$request->input('model'));                                             
                  break;
                case 'recordedVideo':
                    $forum = RecordedVideo::find($request->input('modelID'));
                    $this->recordStudentEngagement($request->input('modelID'), $request->input('model')); 
                  break;           
              }
    
            $newMessages = $forum->forumChats()->create([
                'sender_id' => Auth::id(),
                'message' => json_encode(['text' => '', 'media' => $tags, 'filename' =>  $filename]),
                'reply_to' => $request->input('reply') ? $request->input('reply') : NULL,
                'school_id' => $request->schoolId ?  $request->schoolId : NULL
            ]);   
           
            // broadcast(new ForumChatEvent($newMessages));
    
            return  response()->json(['message'=> $newMessages]);  
        } catch (\Throwable $th) {
            return  response()->json(['message'=> $th->getMessage()]); 
        }

    }

    /*********
     * function to delete message
     */
    public function deleteMessage(Request $request){
        $forumChat = ForumChat::where('id', $request->input('id'))->first();

        $forumChatMessage = json_decode($forumChat->message, true);

        if ($forumChatMessage['media'] != '') {
            ////if condition to check if image exist and if it exist it should delete it
            if (file_exists(storage_path('app/public/forum/' . $forumChatMessage['filename']))) {
                unlink(storage_path('app/public/forum/' . $forumChatMessage['filename']));
            }
        }         

        $forumChat->delete();

        return true;

    }


    /************************
     * Private function to store student engagement
     */
    private function recordStudentEngagement($modelID, $model){

        if (Student::where('user_id', Auth::user()->id)->count() > 0) { ///check if the logged in user is a student

            switch($model) {
                case 'lessonNote':
                    $monitor =  UserMonitor::where([['monitorable_id', $modelID], ['monitorable_type', 'App\Models\LessonNote'], ['user_id', Auth::user()->id]])->first();       
                    break;
                case 'recordedVideo':
                    $monitor =  UserMonitor::where([['monitorable_id', $modelID], ['monitorable_type', 'App\Models\RecordedVideo'], ['user_id', Auth::user()->id]])->first();
                    break;           
            }            
            if($monitor){
                $parameters = json_decode($monitor->parameters, true);
                $parameters['engagement'] += 1;
                $monitor->parameters = json_encode($parameters);
                $monitor->save();
            }
        } 
    }
}
