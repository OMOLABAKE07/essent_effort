<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\ClassSchool;
use App\Models\QuizCategory;
use Illuminate\Http\Request;
use App\Models\QuizSettings;
use App\Models\QuizStyle;
use App\Models\Rating;
use App\Models\School;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class QuizSettingsController extends Controller
{
    public function index()
    {
        return Inertia::render('Quiz/Settings/index');
    }

    public function manage_style_status(Request $request)
    {
        $status = QuizStyle::where('id', $request->input('id'));

        $status->update([
            'status' => $request->input('status')
        ]);
    }


    //fun to seed quiz settings for already existing schools
    public function seedQuizSetup()
    {
       DB::beginTransaction();
        $this->seed_quiz();
        $this->seed_quiz_rating();
       DB::commit();
       return true;
    }

        /*
function to seed quiz setup for already existing schools
*/
    private function seed_quiz()
    {
    
        //insert record to quiz style table
        $quiz_style = [
            ['name' => 'Multiple Choice (Tiles)','status' => 'active'],
            ['name' => 'Multiple Choice (List)','status' => 'active'],
            ['name' => 'True or False','status' => 'active'],
            ['name' => 'Multiple Choice (Shapes)','status' => 'active'],
        ];
    
        foreach($quiz_style as $value){
            QuizStyle::firstOrCreate([
                'name' => $value['name'],
                'status' => $value['status']  
            ]);
        }
    }
 
 /*
 function to seed quiz rating for already existing schools
 */
    private function seed_quiz_rating()
    {
        //insert quiz rating category record to ratings table
        $quiz_rating_category = [
            ['name' => 'Quiz Clarity','package_code' => 'quiz'],
            ['name' => 'General Experience','package_code' => 'quiz'],
        ];
    
        foreach($quiz_rating_category as $value){
            Rating::firstOrCreate([
                'name' => $value['name'],
                'package_code' => $value['package_code'],
            ]);
        }
    } 

    //func to get quiz styles
    public function getStyle(Request $request)
    {
        // $school_id = $request->input('school_id');
        $styles = QuizStyle::all();

        return $styles;
    }
    
}
