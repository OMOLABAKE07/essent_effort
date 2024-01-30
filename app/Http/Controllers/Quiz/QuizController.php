<?php

namespace App\Http\Controllers\Quiz;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ClassProgramme;
use App\Models\ClassSchool;
use App\Models\DigitalContentUploadMapping;
use App\Models\Programme;
use App\Models\ProgrammeSubject;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizCategory;
use App\Models\QuizDuration;
use App\Models\QuizQuestion;
use App\Models\QuizTotalScore;
use App\Models\Registration;
use App\Models\SchemeOfWork;
use App\Models\SessionTerm;
use App\Models\Term;
use App\Models\User;
use App\Models\UserRating;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class QuizController extends Controller
{
     //func to render quiz tiles
    // public function quiz()
    // {
    // return Inertia::render('Quiz/Index');
    // }

    public function library()
    {
        return Inertia::render('Quiz/Library/Index');
    }

    public function attempt($id)
    {

        // $attempted = QuizQuestion::where(['quiz_id' => $id])->first();
        // if ($attempted) {
        //     return Inertia::render('Quiz/Attempt/Index');
        // } else {
            $quiz = Quiz::where('id', $id)->first();
            if ($quiz) {
                return Inertia::render('Quiz/Attempt/Index', ['quiz' => $quiz]);
            } else {
            }
        // }
       
    }


    public function setting()
    {
        return Inertia::render('Quiz/Settings/index');
    }

    /**
     * function to return started quiz page
     */
    public function started($id)
    {
        $quiz = Quiz::where('id', $id)->with(['questions.style', 'questions.answer' => function ($query) {
            $query->where('user_id', Auth::user()->id);
        }])->first();
            
        if ($quiz) {
            return Inertia::render('Quiz/Attempt/Started', ['quizProp' => $quiz]);
            // return Inertia::render('DigitalClass/StudentLessonNote/StudentsQuiz', ['quizProp' => $quiz]);
        } else {
        }
    }

     /**
     * get quiz for the quiz started page
     */
    public function quizForQuizStarted($id)
    {
        $quiz = Quiz::where('id', $id)->with(['questions.style', 'questions.answer' => function ($query) {
            $query->where('user_id', Auth::user()->id);
        }])->first();
            
        return $quiz;
    }


    /**
     * funtion to end exam
     */
    public function endExam(Request $request)
    {
        DB::transaction(function () use ($request) {
            $quizId = $request->input('id');
            $quizAnswers = QuizAnswer::where('user_id', Auth::user()->id)->whereHas('quizQuestion', function (Builder $query) use ($quizId) {
                $query->where('quiz_id', $quizId);
            })->get();

            $sum = 0;
            foreach ($quizAnswers as $key => $a) {
                if ($a->chosen_opton == $a->correct_opton) {
                    $mark = QuizQuestion::where('id', $a->quiz_question_id)->first();
                    $mark = $mark->mark;
                    $sum += $this->castToNumber($mark);
                }
            }
            $quiz = QuizTotalScore::firstOrNew([
                'user_id' =>  Auth::user()->id,
                'quiz_id' => $quizId
            ]);
            // $quiz->time_started =  Carbon::parse($request->input('start'));
            // $quiz->time_ended =  Carbon::parse($request->input('end'));
            $quiz->score =  $sum;
            $quiz->save();

            $quizDetails = Quiz::where('id', $request->input('id'))->first();
            
        });
    }

     /**
     * funtion to save answer
     */
    public function saveAnswer(Request $request)
    {
        $options = json_decode($request->input('question.options'), true);
        $ans = '';
        $chosen_opt = '';

        foreach ($options as $key => $op) {
            if ($op['status'] == true) {
                $ans = $key;
            }
            if ($op['text'] == $request->text) {
                $chosen_opt = $key;
            }
        }
        $answer = QuizAnswer::where('quiz_question_id', $request->input('question.id'))->where('user_id', Auth::user()->id)->first();
        if ($answer) {
            $answer->quiz_question_id =  $request->input('question.id');
            $answer->user_id =  Auth::user()->id;
            $answer->chosen_opton =  $chosen_opt;
            $answer->correct_opton =  $ans;
            $answer->save();
        } else {
            $answer = new QuizAnswer;
            $answer->quiz_question_id =  $request->input('question.id');
            $answer->user_id =  Auth::user()->id;
            $answer->chosen_opton =  $chosen_opt;
            $answer->correct_opton =  $ans;
            $answer->save();
        }
    }


/**
     * function to return quiz report page for who took quiz
     */
    public function show_report($quiz_id, $user_id)
    {
        $quiz = Quiz::where('id', $quiz_id)->first();

        $examined = QuizTotalScore::join('users as u', 'u.id', 'quiz_total_scores.user_id')
            ->select(
                'quiz_total_scores.quiz_id',
                'u.lname',
                'u.fname',
                'u.mname',
                'u.image',
                'u.userid',
                'quiz_total_scores.user_id as examinee_id',
                'quiz_total_scores.score',
            )
            ->where(['quiz_total_scores.quiz_id' => $quiz_id, 'quiz_total_scores.user_id' => $user_id ])->get();

        $question_count = QuizQuestion::where('quiz_id', $quiz_id)->count();
        $total_mark = QuizQuestion::where('quiz_id', $quiz_id)->sum('mark');

        return Inertia::render('Quiz/Attempt/ReportIndex', ['quizData' => $quiz, 'examinedData' => $examined, 'questionCount' => $question_count, 'totalMark' => round($total_mark)]);
    }


     /**
     * get quiz for the quiz score breakdown
     */
    public function score_breakdown($quiz, $id)
    {
        $breakdown = QuizAnswer::join('quiz_questions as qq', 'quiz_answers.quiz_question_id', 'qq.id')
            ->where(['qq.quiz_id' => $quiz, 'quiz_answers.user_id' => $id])->get();
        return $breakdown;
    }

    public function print_breakdown(Request $request)
    {
        return Inertia::render('Quiz/Report/BreakDownPrint', [
            'currentexamined' => $request->currentexamined,
            'questioncount' => $request->questioncount,
            'totalMark' => $request->totalMark,
            'breakDown' => $request->breakDown,
            'correctAnswer' => $request->correctAnswer,
            'wrongAnswer' => $request->wrongAnswer
        ]);
    }

    
    /**
     * function to return manage quiz page
     */
    public function manageQuestion($id)
    {
        $quiz = Quiz::where('id', $id)->first();
        if ($quiz) {
            return Inertia::render('Quiz/Create/ManageQuiz', ['id' => $id]);
        } else {
            return Redirect::route('quiz.admin.library');
        }
    }

    public function get_term()
    {
        return response()->json(Term::where('status', 'active')->orderBy('id','asc')->get(),200);
    }

    public function getAllProgrammes()
    {
        $data =  Programme::all();
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_classes_only($programme_id)
    {
        $user = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->first();
        $class_array = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->select('class_id')->get()->pluck('class_id')->toArray();

        $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select('c.*', 'cd.name as armname', 'cd.id as class_description_id')
            ->groupBy('c.id')
            ->where('cp.programme_id', '=', $programme_id);

        if($user && $user->user_type == 'content_creator') {
            $data->whereIn('c.id', $class_array);
        }

        return response()->json(['status' => true, 'data' => $data->get()]);
    }

    public function getProgrammeSubject($programme_id)
    {
        $user = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->first();
        $subject_array = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->select('subject_id')->get()->pluck('subject_id')->toArray();
        $data = ProgrammeSubject::join('subjects', 'subjects.id', 'programme_subjects.subject_id')->where('programme_id', $programme_id)->get();
        if($user && $user->user_type == 'content_creator') {
            $data->whereIn('subjects.id', $subject_array);
        }
        return response()->json(['status' => true, 'data' => $data]);
    }


    public function manage_status(Request $request)
    {
        $status = Quiz::where('id', $request->input('id'))->first();

        $status->update([
            'status' => $request->input('status')
        ]);


        activity()
            ->log('Set quiz to ' . $request->input('status'));

        return true;
    }

    public function getSchemeForQuiz(Request $request)
    {
        $class_prog_id = ClassProgramme::where([
            'classes_id' => $request->input('filters.classDescId'),
            'programme_id' => $request->input('filters.progId')
        ])->first()->id;

        $scheme = DB::table('weeks')
            ->leftJoin('scheme_of_works', function ($join) use ($request, $class_prog_id) {
                $join->on('scheme_of_works.week_id', '=', 'weeks.id')
                    ->where('scheme_of_works.class_programme_id', '=', $class_prog_id)
                    ->where('scheme_of_works.term_id', '=', $request->input('filters.sessTermId'))
                    ->where('scheme_of_works.subject_id', '=', $request->input('filters.subjectId'));
            })
            ->leftJoin('quizzes as q', 'q.scheme_of_work_id', 'scheme_of_works.id')
            ->leftJoin('quiz_questions as qq', 'qq.quiz_id', 'q.id') 
            ->select('weeks.id as wk_id', 'weeks.week_name', 'scheme_of_works.*', 'q.id as quiz_id',
                    'q.title', 'q.duration', 'q.status', 'q.view_report', 'q.enable_random',  
                    DB::raw('COUNT(qq.id) as question_count'))
            ->groupBy('weeks.id', 'scheme_of_works.id', 'q.id')
            ->orderBy('weeks.id')
            ->orderBy('topic_reference_id') 
            ->get();

        return $scheme;
        // Group the scheme data by both week ID and topic reference ID
        $groupedScheme = $scheme->groupBy(['week_name', 'topic']);
        $test_arr = [];

        foreach ($groupedScheme as $key => $week) {
            $topic_arr = [];
            foreach ($week as $keyz => $topic) {
                $topic_arr[] = [
                    'topic_name' => $keyz,
                    'subtopics' => $topic
                ];
            }

            $test_arr[] = [
                'week_name' => $key,
                'topics' => $topic_arr
            ];
        }


        return $test_arr;
    }


    /**
     * function to get single quiz
     */
    public function getQuiz($id)
    {
        $quiz = Quiz::with(['user', 'questions'])->where('id', $id)->first();
        return $quiz;
    }

    /**
     * Get quiz question
     */
    public function getQuestions($id)
    {
        $questions = QuizQuestion::with(['quiz', 'style',])->where('quiz_id', $id)->get();
        return $questions;
    }

     /**
     * Function to delete question
     */
    public function deleteQuestion(Request $request)
    {
        // dd($request->all());

        $question = QuizQuestion::where('id', $request->get('id'))->delete();

    }

    
    //get all session term
    // public function getActiveTerm(Request $request)
    // {   
    //     // $school_id = $request->input('school_id');
    //     // $activeSesTerm = getActiveSessionTerm($school_id);
    //     $session_term = SessionTerm::with(['session', 'term'])->where('status', 'active')->first();
    //     return response()->json(['status' => true,  'data' => $session_term]);
    // }
    public function getActiveTerm(Request $request)
    {
        $school_id = $request->input('school_id');
        $activeSesTerm = getActiveSessionTerm($school_id);
        $data = SessionTerm::join('sessions as s', 's.id', 'session_terms.session_id')
                    ->join('terms as t', 't.id', 'session_terms.term_id')->select('*', 'session_terms.id as id', 'session_terms.status as status')->orderBy('s.id', 'desc')->orderBy('t.id', 'asc')->get();

        return response()->json(['status' => true, 'activeSesTerm' => $activeSesTerm, 'data' => $data]);
    }


     //func to get total average rating for quiz
     public function Stats(Request $request)
     {
         $user = Auth::user();
        //  $subschid = Cookie::get('current_sub_school');
        $school_id = $request->input('school_id');
 
         $quizzes = Quiz::with(['user', 'questions', 'category', 'quizDuration'])->where('session_term_id', $request->input('filters.stid'));
         if ($user->hasRole('classteacher') || $user->hasRole('subject_teacher')) {
             $quizzes->where('created_by', $user->id);
         }
         if ($request->input('filters.cid') != '') {
             $quizzes->where('quiz_category_id', $request->input('filters.cid'));
         }
 
         if ($request->input('filters.search') != '') {
             $searchData = $request->input('filters.search');
             $quizzes->where('title', 'like', "%{$searchData}%");
         }
 
         $quizzes = $quizzes->pluck('id')->toArray();
 
         $averageRate = UserRating::whereIn('ratingable_id', $quizzes)
             ->where('ratingable_type', 'App\Tenant\Quiz\Quiz')->avg('score');
 
         //get average participation
         $participation = QuizDuration::whereIn('quiz_id', $quizzes)->count();
         $totquiz = count($quizzes);
         if ($totquiz == 0) {
             $averageParticipation = $participation / 1;
         } else {
             $averageParticipation = $participation / $totquiz;
         }
 
         $quizCat = QuizCategory::where('school_id', $school_id)->count();
         if ($quizCat == 0) {
             $quizCat = $totquiz / 1;
         } else {
             $quizCat = $totquiz / $quizCat;
         }
 
         return response()->json(['averageParticipation' => $averageParticipation, 'averageRate' => $averageRate, 'quizCat' => $quizCat]);
    }

    function castToNumber($genericStringNumber) { 
        return $genericStringNumber+0; 
    }
}
