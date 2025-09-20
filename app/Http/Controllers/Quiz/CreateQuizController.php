<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\ClassTeacher;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\SchemeOfWork;
use App\Models\SessionTerm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class CreateQuizController extends Controller
{


    /**
     * function to create quiz question
     */
    public function createQuizQuestion(Request $request)
    {


        $request->validate([
            'question' => 'required',
            'options' => 'required',
            'quiz_style' => 'required',
            'quiz' => 'required',
            'mark' => 'required',
        ]);

        $quizQuestion = QuizQuestion::create([
            'quiz_id' => $request->input('quiz'),
            'quiz_style_id' => $request->input('quiz_style'),
            'question' => $request->input('question'),
            'mark' => $request->input('mark'),
            'options' => json_encode($request->input('options')),
        ]);
    }


     /**
     * function to update quiz question
     */
    public function updateQuizQuestion(Request $request)
    {

        // $subschid = Cookie::get('current_sub_school');

        $request->validate([
            'question' => 'required',
            'options' => 'required',
            'quiz_style' => 'required',
            'quiz' => 'required',
            'id' => 'required',
            'mark' => 'required',
        ]);

        $question = QuizQuestion::where('id', $request->input('id'))->first();

        $question->quiz_style_id = $request->input('quiz_style');
        $question->question = $request->input('question');
        $question->mark = $request->input('mark');
        $question->options = json_encode($request->input('options'));

       
        $question->save();
    }


    /**
     * function to update quiz
     */
    public function updateQuiz(Request $request)
    {
        $request->validate([
            'duration' => 'required',
            'id' => 'required',
            'enable_random' => 'required',
        ]);

        $quiz = Quiz::firstOrNew([
            'scheme_of_work_id' => $request->input('id')
        ]);
        $quiz->title = $request->input('title');
        $quiz->duration = $request->input('duration');
        $quiz->view_report = $request->input('view_report');
        $quiz->enable_random = $request->input('enable_random');

        $quiz->save();
    }

    /**
     * function to update quiz
     */
    public function updateQuizForAll(Request $request)
    {
        $data = $request->data;

        foreach ($data as $quiz) {
            if(!is_null($quiz['subtopic'])) {
                $quiz = Quiz::firstOrNew([
                    'scheme_of_work_id' => $quiz['id']
                ]);
                // $quiz->title = $request->input('title');
                $quiz->duration = $request->input('duration');
                $quiz->view_report = $request->input('view_report');
                $quiz->enable_random = $request->input('enable_random');
    
                $quiz->save();
            }
        }
        return true;

    }

}
