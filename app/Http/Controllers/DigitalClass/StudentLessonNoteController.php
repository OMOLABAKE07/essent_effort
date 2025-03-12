<?php

namespace App\Http\Controllers\DigitalClass;

use App\Http\Controllers\Controller;
use App\Models\ForumChat;
use App\Models\LessonNoteRating;
use App\Models\LessonNoteVisit;
use App\Models\Quiz;
use App\Models\QuizAnalytic;
use App\Models\QuizAnswer;
use App\Models\QuizDuration;
use App\Models\QuizQuestion;
use App\Models\QuizTimeSpent;
use App\Models\QuizTotalScore;
use App\Models\ReadingLessonNoteMode;
use App\Models\Registration;
use App\Models\SchemeOfWork;
use App\Models\SessionTerm;
use App\Models\Subject;
use App\Models\TrackQuizTaken;
use App\Models\Week;
use Carbon\Carbon;
use Hamcrest\Core\IsNot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentLessonNoteController extends Controller
{
    public function index()
    {
        return Inertia::render('DigitalClass/StudentLessonNote/Index');
    }

    public function subjectAssessment($subId)
    {
        $user = Auth::user(); // Get the authenticated user

        return Inertia::render('DigitalClass/StudentLessonNote/SubjectsAssessment', [
            'userName' => $user->lname,
            'subId' => $subId,
        ]);
        // }
    }

    public function random_assessment($week_id)
    {
        $user = Auth::user();

        $user_id = Auth::user()->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;

        $registrations = DB::table('registrations')
            ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
            ->first();

        if ($registrations) {
            $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
                ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
                ->join('subjects as su', 'sw.subject_id', '=', 'su.id')
                ->join('class_programmes as cp', 'sw.class_programme_id', '=', 'cp.id')
                ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                ->select('quizzes.*', 'su.subject_name', 'sw.id as scheme_of_work_id', 'ln.id as lesson_id', 'sw.week_id')
                ->where('sw.week_id', $week_id)
                ->where('cs.id', $registrations->class_school_id)
                ->where('sw.term_id', $term_id)
                ->groupBY('su.id', 'sw.id')
                ->get();

            $data = [];
            foreach ($quiz as $quizes) {
                $subjectData = [
                    'subject_name' => $quizes->subject_name,
                    'scheme_of_work_id' => $quizes->scheme_of_work_id,
                    'quizzes' => Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
                        ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
                        ->where('quizzes.status', 'active')
                        ->select('quizzes.*', 'ln.id as lesson_id', 'sw.week_id as week_id')
                        ->with(['questions.style', 'questions.answer' => function ($query) use ($user_id) {
                            $query->where('user_id', $user_id);
                        }])
                        ->where('sw.id', $quizes->scheme_of_work_id)
                        ->get(),
                ];

                $data[] = $subjectData;
            }
            $data2 = [];
            $schemeOfWorkIds = [];
            foreach ($data as $quizData) {
                foreach ($quizData['quizzes'] as $quiz) {
                    $data2[] = $quiz;
                    if (isset($quiz['scheme_of_work_id'])) {
                        $schemeOfWorkIds[] = $quiz['scheme_of_work_id'];
                    }
                }
            }

            $data3 = [];
            foreach ($data2 as $quizData2) {
                foreach ($quizData2['questions'] as $quizes) {
                    $data3[] = $quizes;
                }
            }
            $week = $data2[0]->toArray()['week_id'];
            $track_quiz_taken = null;
            foreach ($schemeOfWorkIds as $schemeOfWorkId) {
                $track_quiz_taken = TrackQuizTaken::where([
                    'user_id' => $user->id,
                    'quiz_id' => $quiz->id,
                    'scheme_of_work_id' => $schemeOfWorkId,
                    'week_id' => $week,
                ])->first();

                // Check if track_quiz_taken exists and count is greater than 1
                if ($track_quiz_taken && $track_quiz_taken->count >= 1) {
                    return Inertia::render('DigitalClass/StudentLessonNote/Index');
                }
            }

            return Inertia::render('DigitalClass/StudentLessonNote/RandomAssessment', [
                'userName' => $user->lname,
                'quizProp' => $data2,
                'quizQuestion' => $data3,
                'week_id' => $week_id,
            ]);
        }
    }

    public function attemptQuiz($week_id)
    {

        // $attempted = QuizQuestion::where(['quiz_id' => $id])->first();
        // if ($attempted) {
        //     return Inertia::render('Quiz/Attempt/Index');
        // } else {
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')->where('sw.week_id', $week_id)
            ->select('sw.week_id as week_id')
            ->first();
        if ($quiz) {
            return Inertia::render('DigitalClass/StudentLessonNote/Attempt', [
                'week_id' => $quiz->week_id
            ]);
        } else {
        }
        // }

    }

    public function lessonContent(Request $request, $scheme_of_work_id)
    {
        // $active_session_term = getActiveSessionTerm();

        $user = Auth::user();
        $user_id = $user->id;

        $lesson_note = DB::table('lesson_notes as ln')
            ->join('scheme_of_works as sw', 'ln.scheme_of_work_id', '=', 'sw.id')
            ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'sw.id')

            ->select(
                'sw.topic',
                'sw.subtopic',
                'sw.subject_id',
                'sw.week_id',
                'qz.scheme_of_work_id as qz_scheme_id',
                'ln.*',
            )
            ->where('ln.scheme_of_work_id', $scheme_of_work_id)
            ->get();

        // return $lesson_note;

        // Decode the content JSON and access the URLs
        $content = json_decode($lesson_note[0]->content);
        if (is_object($content) && property_exists($content, 'word')) {
            $wordContent = $content->word;
        } else {
            // Use a default value if 'word' property is not present
            $wordContent = $content;
        }

        // Query to get lesson_not Id for Chat Forum
        $scheme_of_work = DB::table('scheme_of_works as schm')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'schm.id')
            ->where('ln.scheme_of_work_id', $scheme_of_work_id)
            ->select('ln.*', 'schm.*', 'ln.id as lesson_id')
            ->first();


        return Inertia::render('DigitalClass/StudentLessonNote/LessonNote', [
            'schemeOfWorkId' => $scheme_of_work_id,
            'lessonNote' => $lesson_note,
            'content' => $wordContent,
            'user_id' => $user_id,
            'lesson' => $scheme_of_work,
            'userName' => $user->lname,
            // 'analytics' => $lesson_analytics
        ]);
    }

    public function lessonAnalytic(Request $request)
    {

        return Inertia::render('DigitalClass/StudentLessonNote/Analytics');
    }

    public function fetchAnalytic(Request $request)
    {
        // return $request->all();
        $scheme_of_work_id = $request->input('scheme_id');
        $user = Auth::user();
        $user_id = $user->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;

        $current_scheme = SchemeOfWork::where('id', $scheme_of_work_id)->first();

        $registrations = DB::table('registrations')
            ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
            ->first();

        if ($registrations) {
            $lesson_analytics = DB::table('scheme_of_works as schm')
                ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
                ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
                ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                ->leftJoin('reading_lesson_note_modes as rn', function ($q) use ($user_id) {
                    $q->on('rn.scheme_of_work_id', 'schm.id')
                        ->where('rn.user_id', $user_id);
                })
                ->select(
                    'schm.week_id',
                    DB::raw('count(rn.scheme_of_work_id) as note_read_count'),
                    DB::raw('count(CASE WHEN ln.content IS NOT NULL THEN 1 END) as content_count'),
                )
                ->where([
                    'schm.week_id' => $current_scheme->week_id,
                    'cs.id' => $registrations->class_school_id,
                    'schm.term_id' => $current_scheme->term_id,
                    'schm.subject_id' => $current_scheme->subject_id
                ])
                ->get();

            // dd($lesson_analytics);
            return $lesson_analytics;
        }
    }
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
            'category' => 'student'
        ]);

        // Increment the visit count
        $visitRecord->count++;

        // dd($visitRecord);
        $visitRecord->save();

        return response()->json(['message' => 'Visit recorded successfully']);
    }

    public function recordQuizVisit(Request $request)
    {
        $user_id = $request->input('user_id');
        $lesson_note_id = $request->input('lesson_note_id');
        $scheme_of_work_id = $request->input('scheme_of_work_id');
        $quiz_id = $request->input('quiz_id');
        $week_id = $request->input('week_id');

        // Find existing visit record where week_id is null
        $visitRecord = TrackQuizTaken::where([
            'user_id' => $user_id,
            'scheme_of_work_id' => $scheme_of_work_id,
            'lesson_note_id' => $lesson_note_id,
            'quiz_id' => $quiz_id,
            'main_quiz_week_id' => $week_id, // Ensure week_id is null
        ])->first();

        if ($visitRecord) {
            // Increment the visit count if a record with week_id as null is found
            $visitRecord->count++;
            $visitRecord->save();
        } else {
            // Create a new record if no matching record is found
            $visitRecord = new TrackQuizTaken;
            $visitRecord->user_id = $user_id;
            $visitRecord->scheme_of_work_id = $scheme_of_work_id;
            $visitRecord->lesson_note_id = $lesson_note_id;
            $visitRecord->quiz_id = $quiz_id;
            $visitRecord->main_quiz_week_id = $week_id;
            $visitRecord->count = 1;
            $visitRecord->save();
        }

        return response()->json(['message' => 'Visit recorded successfully']);
    }


    // public function recordQuizVisit(Request $request)
    // {
    //     $user_id = $request->input('user_id');
    //     $lesson_note_id = $request->input('lesson_note_id');
    //     $scheme_of_work_id = $request->input('scheme_of_work_id');
    //     $quiz_id = $request->input('quiz_id');
    //     // dd($lesson_note_id, $scheme_of_work_id, $quiz_id, $user_id);

    //     $visitRecord = TrackQuizTaken::firstOrNew([
    //         'user_id' => $user_id,
    //         'scheme_of_work_id' => $scheme_of_work_id,
    //         'lesson_note_id' => $lesson_note_id,
    //         'quiz_id' => $quiz_id,
    //         // 'category' => 'student'
    //     ]);

    //     // Increment the visit count
    //     $visitRecord->count++;

    //     // dd($visitRecord);
    //     $visitRecord->save();

    //     return response()->json(['message' => 'Visit recorded successfully']);
    // }

    public function recordQuizVisitForWeeklyAssessment(Request $request)
    {
        $user_id = $request->input('user_id');
        $quizData = $request->input('quizData');
        $user_id = Auth::user()->id;

        foreach ($quizData as $quiz) {
            $quiz_id = $quiz['quiz_id'];
            $scheme_of_work_id = $quiz['scheme_of_work_id'];
            $lesson_note_id = $quiz['lesson_note_id'];
            $week_id = $quiz['week_id'];

            $visitRecord = TrackQuizTaken::firstOrNew([
                'user_id' => $user_id,
                'scheme_of_work_id' => $scheme_of_work_id,
                'lesson_note_id' => $lesson_note_id,
                'quiz_id' => $quiz_id,
                'week_id' => $week_id,
            ]);

            $visitRecord->count = ($visitRecord->count ?? 0) + 1;

            // Save the record
            $visitRecord->save();
        }

        return response()->json(['message' => 'Visit recorded successfully']);
    }



    public function student_assessment($scheme_of_work_id, $week_id)
    {

        $user = Auth::user();
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->select('quizzes.*', 'ln.id as lesson_id', 'quizzes.scheme_of_work_id as qz_scheme_of_work_id', 'sw.subject_id as subject_id')
            ->where('sw.id', $scheme_of_work_id)
            ->with(['questions.style', 'questions.answer' => function ($query) {
                $query->where('user_id', Auth::user()->id);
            }])->with(['quizTimeSpent' => function ($query) {
                $query->where('user_id', Auth::user()->id);
            }])
            ->first();
        $sub_id = DB::table('scheme_of_works')
            ->where('id', $scheme_of_work_id)
            ->first();


        $track_quiz_taken = TrackQuizTaken::where([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'scheme_of_work_id' => $quiz->qz_scheme_of_work_id,
            'week_id' => null
        ])
            ->first();
        // dd($track_quiz_taken);

        if ($track_quiz_taken && $track_quiz_taken->count > 1) {
            return Inertia::render('DigitalClass/StudentLessonNote/SubjectsAssessment', [
                'userName' => $user->lname,
                'subId' => $quiz->subject_id,
            ]);
        } else {

            return Inertia::render('DigitalClass/StudentLessonNote/StudentsQuiz', [
                'scheme_of_work_id' => $scheme_of_work_id,
                'quizProp' => $quiz,
                'sub_id' => $quiz->subject_id,
                'weekId' =>  $week_id
            ]);
        }
    }
    public function retake_student_assessment($scheme_of_work_id)
    {
        $userId = Auth::user()->id;
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->select('quizzes.*', 'ln.id as lesson_id')
            ->where('sw.id', $scheme_of_work_id)
            ->with(['questions.style', 'questions.answer' => function ($query) {
                $query->where('user_id', Auth::user()->id);
            }])->first();
        $sub_id = DB::table('scheme_of_works')
            ->where('id', $scheme_of_work_id)
            ->first();
        $quizAnalytics = QuizAnalytic::where(['quiz_id' => $quiz->id, 'user_id' => $userId])->get()->toArray();
        return Inertia::render('DigitalClass/StudentLessonNote/ReTakeStudentsQuiz', [
            'scheme_of_work_id' => $scheme_of_work_id,
            'quizProp' => $quiz,
            'sub_id' => $sub_id->subject_id,
            'quizAnalytics' => $quizAnalytics
        ]);
    }



    public function quizForQuizStarted($scheme_of_work_id)
    {
        // dd($scheme_of_work_id);
        $quiz = Quiz::where('scheme_of_work_id', $scheme_of_work_id)->with(['questions.style', 'questions.answer' => function ($query) {
            $query->where('user_id', Auth::user()->id);
        }])->first();
        // dd($quiz);

        return $quiz;
    }

    public function quizForQuizRandom($week_id)
    {
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->select('quizzes.*', 'ln.id as lesson_id')
            ->where('sw.week_id', $week_id)
            ->with(['questions.style', 'questions.answer' => function ($query) {
                $query->where('user_id', Auth::user()->id);
            }])->first();

        $sub_id = DB::table('weeks')
            ->where('id', $week_id)
            ->first();


        return $quiz;
    }

    public function completedRandom(Request $request, $user_id)
    {
        $quizIds = $request->input('quizIds');
        $quizIdsArray = explode(',', $quizIds);
        // dd($quizIdsArray);
        // Rest of your method...

        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->whereIn('quizzes.id', $quizIdsArray)
            ->get();
        // dd($quiz);

        $examinedData = [];

        foreach ($quizIdsArray as $quizId) {
            $lastExamined = QuizTotalScore::join('users as u', 'u.id', 'quiz_total_scores.user_id')
                ->select(
                    'quiz_total_scores.quiz_id',
                    'quiz_total_scores.week_id',
                    'u.lname',
                    'u.fname',
                    'u.mname',
                    'u.image',
                    'u.userid',
                    'quiz_total_scores.user_id as examinee_id',
                    'quiz_total_scores.score',
                    'quiz_total_scores.total_correct_answer',
                    'quiz_total_scores.total_expected_mark',
                )
                ->where('quiz_total_scores.quiz_id', $quizId)
                ->where('quiz_total_scores.user_id', $user_id)
                ->where('quiz_total_scores.week_id', '!=', null)
                ->latest('quiz_total_scores.created_at')
                ->first();

            if ($lastExamined) {
                $examinedData[] = $lastExamined;
            }
        }


        $totalCorrectAnswerSum = array_sum(array_column($examinedData, 'score'));
        $SumOftotalCorrectAnswer = array_sum(array_column($examinedData, 'total_correct_answer'));
        $SumTotalExpectedMark = array_sum(array_column($examinedData, 'total_expected_mark'));

        // dd($SumTotalExpectedMark);

        $question_count = QuizQuestion::whereIn('quiz_id', $quizIdsArray)->count();

        $total_mark = QuizQuestion::whereIn('quiz_id', $quizIdsArray)->sum('mark');
        // dd($total_mark);

        return Inertia::render('DigitalClass/StudentLessonNote/RandomCompleted', [
            'quizData' => $quiz,
            'totalCorrectAnswerSum' => $totalCorrectAnswerSum,
            "SumOftotalCorrectAnswer" => $SumOftotalCorrectAnswer,
            'examinedData' => $examinedData,
            'questionCount' => $question_count,
            'totalMark' => round($total_mark),
            'SumtotalExpectedMark' => $SumTotalExpectedMark
        ]);
    }


    public function completed($quiz_id, $user_id, $week_id = null)
    {
        $week_id = $week_id === 'null' ? null : $week_id;
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->where('quizzes.id', $quiz_id)->first();
        // dd($quiz);
        $examined = QuizTotalScore::join('users as u', 'u.id', 'quiz_total_scores.user_id')
            ->select(
                'quiz_total_scores.quiz_id',
                'quiz_total_scores.week_id',
                'u.lname',
                'u.fname',
                'u.mname',
                'u.image',
                'u.userid',
                'quiz_total_scores.user_id as examinee_id',
                'quiz_total_scores.score',
                'quiz_total_scores.total_correct_answer',
                'quiz_total_scores.total_expected_mark',

            )
            ->where([
                'quiz_total_scores.quiz_id' => $quiz_id,
                'quiz_total_scores.user_id' => $user_id,
            ])->when($week_id !== null, function ($query) use ($week_id) {
                return $query->where('quiz_total_scores.week_id', $week_id);
            })
            ->get(); //->last();

        //     $td = QuizTotalScore::whereIn('quiz_type', ['retake_quiz', 'main_quiz'])->get()->toArray();

        // dd($td);
        $examined = $examined[count($examined) - 1];
        $question_count = QuizQuestion::where('quiz_id', $quiz_id)->count();
        $total_mark = QuizQuestion::where('quiz_id', $quiz_id)->sum('mark');

        return Inertia::render('DigitalClass/StudentLessonNote/Completed', ['quizData' => $quiz, 'examinedData' => $examined, 'questionCount' => $question_count, 'totalMark' => round($total_mark)]);
    }


    public function endExam(Request $request)
    {

        DB::transaction(function () use ($request) {
            $quizId = $request->input('id');
            $userId = Auth::user()->id;
            $week_id = $request->input('week_id');
            // dd($week_id);
            // Fetch the user's latest quiz attempt
            $latestAttempt = QuizTotalScore::where('user_id', $userId)
                ->where('quiz_id', $quizId)
                ->orderBy('created_at', 'desc')
                ->first();

            $quizAnswers = QuizAnswer::where('user_id', $userId)
                ->whereHas('quizQuestion', function (Builder $query) use ($quizId) {
                    $query->where('quiz_id', $quizId);
                })
                ->get();

            $sum = 0;
            $totalCorrectAnswer = 0;
            $total_mark = QuizQuestion::where('quiz_id', $quizId)
                ->select(DB::raw('SUM(mark) as total_mark'))
                ->pluck('total_mark')
                ->first();

            foreach ($quizAnswers as $key => $a) {
                if ($a->chosen_opton == $a->correct_opton) {
                    $mark = QuizQuestion::where('id', $a->quiz_question_id)->value('mark');
                    $sum += $this->castToNumber($mark);
                    $totalCorrectAnswer += 1;
                }
            }

            $quiz = QuizDuration::firstOrNew([
                'user_id' =>  Auth::user()->id,
                'quiz_id' => $quizId
            ]);

            $quiz->time_started =  Carbon::parse($request->input('start'));
            $quiz->time_ended =  Carbon::parse($request->input('end'));
            $quiz->score =  $sum;
            $quiz->save();
            // dd($totalCorrectAnswer);

            // Create a new QuizTotalScore record for each attempt
            // $quiz = new QuizTotalScore::updateOrCreate([
            //     'user_id' => $userId,
            //     'quiz_id' => $quizId,
            //     'total_correct_answer' => $totalCorrectAnswer,
            //     'score' => $sum,
            //     'week_id' => $week_id,
            // ]);

            $check = QuizTotalScore::where('quiz_id', $quizId)->where('week_id', $week_id)->where('user_id', $userId)
                ->where('quiz_type', 'weekly_quiz')->first();
            // count($check->toArray()) > 0
            if ($check) {
                $quiz = QuizTotalScore::create([
                    'total_correct_answer' => $totalCorrectAnswer,
                    'score' => $sum,
                    'user_id' => $userId,
                    'quiz_id' => $quizId,
                    'week_id' => $week_id,
                    'quiz_type' => 'main_quiz',
                    'total_expected_mark' => $total_mark
                ]);
            } else {
                $quiz = QuizTotalScore::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'quiz_id' => $quizId,
                        'week_id' => $week_id,
                    ],
                    [
                        'total_correct_answer' => $totalCorrectAnswer,
                        'score' => $sum,
                        'user_id' => $userId,
                        'quiz_id' => $quizId,
                        'week_id' => $week_id,
                        'quiz_type' => 'main_quiz',
                        'total_expected_mark' => $total_mark
                    ]
                );
            }




            $total_percentage_score = ($sum / $quiz->total_expected_mark) * 100;

            if ($total_percentage_score >= 70) {
                // Create the quiz analytic record
                $quiz = QuizAnalytic::updateOrCreate([
                    'user_id' => $userId,
                    'quiz_id' => $quizId,
                    'category_type' => 'top_learner',
                    'count' => 0
                ]);
            }




            $quiz->save();

            $quizDetails = Quiz::where('id', $request->input('id'))->first();
        });
    }

    public function retake_endExam(Request $request)
    {
        DB::transaction(function () use ($request) {
            $quizId = $request->input('id');
            $userId = Auth::user()->id;
            $week_id = $request->input('week_id');
            // dd($week_id);
            // Fetch the user's latest quiz attempt
            $latestAttempt = QuizTotalScore::where('user_id', $userId)
                ->where('quiz_id', $quizId)
                ->orderBy('created_at', 'desc')
                ->first();

            $quizAnswers = QuizAnswer::where('user_id', $userId)
                ->whereHas('quizQuestion', function (Builder $query) use ($quizId) {
                    $query->where('quiz_id', $quizId);
                })
                ->get();

            $sum = 0;
            $totalCorrectAnswer = 0;
            $total_mark = QuizQuestion::where('quiz_id', $quizId)
                ->select(DB::raw('SUM(mark) as total_mark'))
                ->pluck('total_mark')
                ->first();

            foreach ($quizAnswers as $key => $a) {
                if ($a->chosen_opton == $a->correct_opton) {
                    $mark = QuizQuestion::where('id', $a->quiz_question_id)->value('mark');
                    $sum += $this->castToNumber($mark);
                    $totalCorrectAnswer += 1;
                }
            }

            $quiz = QuizDuration::firstOrNew([
                'user_id' =>  Auth::user()->id,
                'quiz_id' => $quizId
            ]);

            $quiz->time_started =  Carbon::parse($request->input('start'));
            $quiz->time_ended =  Carbon::parse($request->input('end'));
            $quiz->score =  $sum;
            $quiz->save();

            $check = QuizTotalScore::where('quiz_id', $quizId)->where('week_id', $week_id)->where('user_id', $userId)
                // ->where('quiz_type', 'weekly_quiz')
                ->where('quiz_type', 'main_quiz')
                ->first();
            // dd($check);

            if ($check) {
                $quiz =  QuizTotalScore::create([
                    'total_correct_answer' => $totalCorrectAnswer,
                    'score' => $sum,
                    'user_id' => $userId,
                    'quiz_id' => $quizId,
                    'week_id' => $week_id,
                    'quiz_type' => 'retake_quiz',
                    'total_expected_mark' => $total_mark
                ]);
            } else {
                $quiz = QuizTotalScore::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'quiz_id' => $quizId,
                        'week_id' => $week_id,
                    ],
                    [
                        'total_correct_answer' => $totalCorrectAnswer,
                        'score' => $sum,
                        'user_id' => $userId,
                        'quiz_id' => $quizId,
                        'week_id' => $week_id,
                        'quiz_type' => 'retake_quiz',
                        'total_expected_mark' => $total_mark
                    ]
                );
            }

            $quizAnalytics = QuizAnalytic::where(['quiz_id' => $quizId, 'user_id' => $userId, 'category_type' => 'struggle_learner'])->get()->toArray();
            // dd($quizAnalytics[0]['category_type']);
            // Calculate total percentage score
            $total_percentage_score = ($sum / $total_mark) * 100;
            if ($total_percentage_score >= 70) {
                // Check if the user is a struggle learner who has attempted the quiz before
                $existingQuizAnalytic = QuizAnalytic::where([
                    'user_id' => $userId,
                    'quiz_id' => $quizId,
                    'category_type' => 'struggle_learner',
                ])->first();

                if (!$existingQuizAnalytic) {
                    // User is an average learner and has not attempted the quiz as a struggle learner
                    $category_type = 'average_learner';
                    $count = 1;
                } else {
                    // User is a struggle learner and has attempted the quiz before, do not update to average_learner
                    return;
                }
            } elseif ($total_percentage_score < 50) {
                // User is a struggle learner
                $category_type = 'struggle_learner';
                $count = 1;

                // Check if the struggle learner has attempted before
                $existingQuizAnalytic = QuizAnalytic::where([
                    'user_id' => $userId,
                    'quiz_id' => $quizId,
                    'category_type' => 'struggle_learner',
                ])->first();

                if ($existingQuizAnalytic) {
                    $count = $existingQuizAnalytic->count + 1;
                }
            } else {
                // User is neither average nor struggle learner, do nothing
                return;
            }

            // Save or update QuizAnalytic
            QuizAnalytic::updateOrCreate(
                [
                    'user_id' => $userId,
                    'quiz_id' => $quizId,
                    'category_type' => $category_type,
                ],
                [
                    'count' => $count,
                ]
            );

            $quiz->save();

            $quizDetails = Quiz::where('id', $request->input('id'))->first();
        });
    }


    public function weekly_endExam(Request $request)
    {
        DB::transaction(function () use ($request) {
            $quizIds = $request->input('quiz_ids');
            $week_id = $request->input('week_id');
            // dd($week_id);
            $userId = Auth::user()->id;

            foreach ($quizIds as $quizId) {
                // Fetch the user's latest quiz attempt
                $latestAttempt = QuizTotalScore::where('user_id', $userId)
                    ->where('quiz_id', $quizId)
                    ->orderBy('created_at', 'desc')
                    ->first();

                $quizAnswers = QuizAnswer::where('user_id', $userId)
                    ->whereHas('quizQuestion', function (Builder $query) use ($quizId) {
                        $query->where('quiz_id', $quizId)->where('quiz_answers.week_id',  '!=', null);
                    })
                    ->get();

                $sum = 0;
                $totalCorrectAnswer = 0;
                $total_mark = QuizQuestion::where('quiz_id', $quizId)
                    ->select(DB::raw('SUM(mark) as total_mark'))
                    ->pluck('total_mark')
                    ->first();

                foreach ($quizAnswers as $key => $a) {
                    if ($a->chosen_opton == $a->correct_opton) {
                        $mark = QuizQuestion::where('id', $a->quiz_question_id)->value('mark');
                        $sum += $this->castToNumber($mark);
                        $totalCorrectAnswer += 1;
                    }
                }
                // dd($totalCorrectAnswer);
                $quiz = QuizDuration::firstOrNew([
                    'user_id' =>  Auth::user()->id,
                    'quiz_id' => $quizId,
                    'week_id' => $week_id
                ]);

                $quiz->time_started =  Carbon::parse($request->input('start'));
                $quiz->time_ended =  Carbon::parse($request->input('end'));
                $quiz->score =  $sum;
                $quiz->save();

                // Create a new QuizTotalScore record for each attempt
                $quiz = new QuizTotalScore([
                    'user_id' => $userId,
                    'quiz_id' => $quizId,
                    'week_id' => $week_id,
                    'total_correct_answer' => $totalCorrectAnswer,
                    'score' => $sum,
                    'total_expected_mark' => $total_mark,
                    'quiz_type' => 'weekly_quiz',

                ]);

                $quiz->save();
            }
            // Fetch quiz details if needed
            $quizDetails = Quiz::where('id', $quizId)->first();
        });
    }

    function castToNumber($genericStringNumber)
    {
        return $genericStringNumber + 0;
    }


    public function saveAnswer(Request $request)
    {
        $week_id = $request->input('week_id');
        $options = json_decode($request->input('question.options'), true);
        // dd($options);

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

        $answer = QuizAnswer::where('quiz_question_id', $request->input('question.id'))
            ->where('user_id', Auth::user()->id)
            ->firstOrNew();

        $answer->quiz_question_id = $request->input('question.id');
        $answer->user_id = Auth::user()->id;
        $answer->chosen_opton = $chosen_opt;
        $answer->correct_opton = $ans;
        $answer->week_id = $week_id;

        $answer->save();
        return $answer;
    }

    public function saveTIme(Request $request)
    {
        $time = QuizTimeSpent::where('quiz_id', $request->input('id'))
            ->where('user_id', Auth::user()->id)
            ->where('week_id', null)->first();
        // dd($time);
        $diffTime = Carbon::now()->diffInSeconds($request->input('start'));
        if ($time) {
            $time->quiz_id =  $request->input('id');
            $time->user_id =  Auth::user()->id;
            $time->minutes =  $time->minutes + gmdate('i', $diffTime);
            $time->seconds =  $time->seconds + gmdate('s', $diffTime);
            $time->save();
        } else {
            $time = new QuizTimeSpent;
            $time->quiz_id =  $request->input('id');
            $time->user_id =  Auth::user()->id;
            $time->minutes =  gmdate('i', $diffTime);
            $time->seconds =  gmdate('s', $diffTime);
            $time->save();
        }
        // dd(gmdate('s', $diffTime));

        return [
            'seconds' => gmdate('s', $diffTime),
            'minutes' => gmdate('i', $diffTime),
        ];
    }

    public function saveTImeForWeeklyAssessment(Request $request)
    {
        $userId = Auth::user()->id;
        $quizIds = $request->input('id');
        $week_id = $request->input('week_id');
        $startTime = $request->input('start');

        // foreach ($quizIds as $quizId) {
        //     $time = QuizTimeSpent::where('quiz_id', $quizId)
        //         ->where('user_id', $userId)
        //         ->first();

        //     // Calculate the time difference in seconds
        //     $diffTime = Carbon::now()->diffInSeconds($startTime);

        //     if ($time) {
        //         // Only update if week_id is not null
        //         if (!is_null($time->week_id)) {
        //             // Update the existing record
        //             $time->minutes += gmdate('i', $diffTime);
        //             $time->seconds += gmdate('s', $diffTime);
        //             $time->save();
        //         } else {
        //             // week_id is null, so create a new record
        //             $newTime = new QuizTimeSpent;
        //             $newTime->quiz_id = $quizId;
        //             $newTime->user_id = $userId;
        //             $newTime->week_id = $week_id;
        //             $newTime->minutes = gmdate('i', $diffTime);
        //             $newTime->seconds = gmdate('s', $diffTime);
        //             $newTime->save();
        //         }
        //     } else {
        //         // No existing record, so create a new one
        //         $time = new QuizTimeSpent;
        //         $time->quiz_id = $quizId;
        //         $time->user_id = $userId;
        //         $time->week_id = $week_id;
        //         $time->minutes = gmdate('i', $diffTime);
        //         $time->seconds = gmdate('s', $diffTime);
        //         $time->save();
        //     }
        // }

        // return response()->json([
        //     'seconds' => gmdate('s', $diffTime),
        //     'minutes' => gmdate('i', $diffTime),
        // ]);

        $time = QuizTimeSpent::where('quiz_id', $quizIds[0])
            ->where('user_id', Auth::user()->id)
            ->where('week_id', '!=', null)->first();
        // dd($time);
        $diffTime = Carbon::now()->diffInSeconds($request->input('start'));
        if ($time) {
            if (!is_null($time->week_id)) {
                $time->minutes += gmdate('i', $diffTime);
                $time->seconds += gmdate('s', $diffTime);
                $time->save();
            } else {
                $newTime = new QuizTimeSpent;
                $newTime->quiz_id = $quizIds[0];
                $newTime->user_id = $userId;
                $newTime->week_id = $week_id;
                $newTime->minutes = gmdate('i', $diffTime);
                $newTime->seconds = gmdate('s', $diffTime);
                $newTime->save();
            }
        } else {
            $time = new QuizTimeSpent;
            $time->quiz_id = $quizIds[0];
            $time->user_id = $userId;
            $time->week_id = $week_id;
            $time->minutes = gmdate('i', $diffTime);
            $time->seconds = gmdate('s', $diffTime);
            $time->save();
        }
        // dd(gmdate('s', $diffTime));

        return [
            'seconds' => gmdate('s', $diffTime),
            'minutes' => gmdate('i', $diffTime),
        ];
    }


    public function getSubjectLesson($sub_id)
    {
        // dd($sub_id);
        $user = Auth::user(); // Get the authenticated user
        $user_id = $user->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;
        $registrations = DB::table('registrations')
            ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
            ->first();
        if ($registrations) {
            $lessons = DB::table('weeks as wk')
                ->leftJoin('scheme_of_works as sc', 'sc.week_id', '=', 'wk.id')
                ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'sc.id')
                ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'sc.id')
                ->join('subjects as su', 'sc.subject_id', '=', 'su.id')
                ->join('class_programmes as cp', 'sc.class_programme_id', '=', 'cp.id')
                ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                ->select(
                    'wk.id as week_id',
                    'wk.week_name',
                    'sc.topic',
                    'sc.subtopic',
                    'sc.learning_objective',
                    'su.subject_name',
                    'sc.id as scheme_of_work_id',
                    'ln.id as lesson_id',
                    'qz.scheme_of_work_id as qz_scheme_of_work_id',
                    'cp.id',
                    'qz.id as quiz_id'

                )
                ->where('sc.subject_id', $sub_id)
                ->where('cs.id', $registrations->class_school_id)
                ->where('sc.term_id', $term_id)
                ->orderBy('sc.week_id', 'asc')
                ->get();

            // $quiz_visit = null;
            // foreach ($lessons  as $key => $lesson) {
            //     $track_quiz_taken = TrackQuizTaken::where([
            //         'user_id' => $user->id,
            //         'quiz_id' => $lesson->quiz_id,
            //         'scheme_of_work_id' => $lesson->qz_scheme_of_work_id
            //     ])
            //         ->first();

            //     if (!is_Null($track_quiz_taken)) {
            //         $quiz_visit = $track_quiz_taken;
            //     }
            // }

            $quiz_visit = null;
            $matched_scheme_of_work_ids = [];

            foreach ($lessons as $key => $lesson) {
                // Check if the lesson has a valid qz_scheme_of_work_id
                if (!is_null($lesson->qz_scheme_of_work_id)) {
                    // Fetch all the matching records from TrackQuizTaken based on user_id and scheme_of_work_id
                    $track_quiz_taken = TrackQuizTaken::where([
                        'user_id' => $user->id,
                        'scheme_of_work_id' => $lesson->qz_scheme_of_work_id,
                        'week_id' => null,
                    ])
                        ->pluck('scheme_of_work_id'); // Get only the scheme_of_work_id column

                    if ($track_quiz_taken->isNotEmpty()) {
                        // Merge scheme_of_work_id into the result array
                        $matched_scheme_of_work_ids = array_merge($matched_scheme_of_work_ids, $track_quiz_taken->toArray());
                    }
                }
            }

            // dd($matched_scheme_of_work_ids);
            // Use dd() to inspect the matched scheme_of_work_ids array


            return response()->json([$lessons, $matched_scheme_of_work_ids]);
        }
    }

    public function LessonNote(Request $request)
    {
        // $weekId = $request->input('weekId');
        // dd($weekId);
        try {


            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id;

            $registrations = DB::table('registrations')
                ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                $scheme_of_work = DB::table('scheme_of_works as schm')
                    ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
                    ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                    ->leftJoin('reading_lesson_note_modes as rn', function ($q) use ($user_id) {
                        $q->on('rn.scheme_of_work_id', 'schm.id')
                            ->where('rn.user_id', $user_id);
                    })
                    ->leftJoin('quizzes as qz', function ($q) use ($user_id) {
                        $q->on('qz.scheme_of_work_id', 'schm.id')
                            ->join('quiz_total_scores as qt', 'qt.quiz_id', 'qz.id')
                            ->where('qt.user_id', $user_id)
                            ->where('qz.status', 'active');
                    })
                    ->leftJoin('quizzes as qzs', function ($q) {
                        $q->on('qzs.scheme_of_work_id', 'schm.id')
                            ->where('qzs.status', 'active');
                    })
                    ->leftJoin('subjects as subj', 'subj.id', 'schm.subject_id')
                    ->select(
                        'schm.topic',
                        'schm.subtopic',
                        'schm.id as scheme_of_work_id',
                        'subj.subject_name',
                        'subj.id',
                        'ln.content',
                        DB::raw('count(rn.scheme_of_work_id) as note_read_count'),
                        DB::raw('count(DISTINCT schm.topic_reference_id) as total_topics'),
                        DB::raw('count(schm.subtopic) as total_subtopic'),
                        DB::raw('count(DISTINCT qzs.id) as total_assessment'),
                        DB::raw('count(DISTINCT qz.id) as taken_assessment'),
                        DB::raw('count(DISTINCT CASE WHEN ln.content IS NOT NULL THEN ln.id ELSE NULL END) as content_count'),
                        // DB::raw('count(CASE WHEN ln.content IS NOT NULL THEN 1 END) as content_count'),
                    )
                    ->where([
                        // 'schm.week_id' => $week_id,
                        'cs.id' => $registrations->class_school_id,
                        'schm.term_id' => $term_id
                    ])
                    ->groupBy('subj.id')
                    ->orderByRaw('ISNULL(ln.content), subj.subject_name ASC')
                    ->get();

                // dd($scheme_of_work);
                return $scheme_of_work;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function fetchWeek()
    {
        $data = Week::all();
        // dd($weeks);
        return $data;
    }


    public function saveReadingMode(Request $request)
    {
        $user_id = $request->input('user_id');
        $lesson_note_id = $request->input('lesson_note_id');
        $scheme_of_work_id = $request->input('scheme_of_work_id');

        // Save the reading mode to the database
        $readingMode = ReadingLessonNoteMode::where([
            'user_id' => $user_id,
            'scheme_of_work_id' => $scheme_of_work_id,
            'lesson_note_id' => $lesson_note_id,
        ])->first();
        if (is_null($readingMode)) {
            $request->validate([
                'readingMode' => 'required|in:Yes,No',
            ]);
            $saved =  ReadingLessonNoteMode::create([
                'user_id' => $user_id,
                'scheme_of_work_id' => $scheme_of_work_id,
                'lesson_note_id' => $lesson_note_id,
                'reading_mode' => $request->input('readingMode'),

            ]);
            return response()->json(['status' => true, 'message' => 'Reading mode saved successfully'], 200);
        } else {
            return response()->json(['status' => false], 500);
        }
    }


    public function saveRating(Request $request)
    {

        // Get the user ID from the authenticated user
        $user = Auth::user();
        $user_id = Auth::user()->id;
        // Check if the user_type_id is 4
        if ($user->user_type_id !== 4) {
            return response()->json(['message' => 'You do not have permission to save the rating.'], 403);
        }


        // Save the rating to the database
        LessonNoteRating::updateOrCreate(
            [
                'user_id' => $user_id,
                'scheme_of_work_id' => $request->input('scheme_of_work_id'),
                'lesson_note_id' => $request->input('lesson_note_Id'),
            ],
            ['rating_value' => $request->input('rating_value')]
        );

        return response()->json(['message' => 'Rating saved successfully']);
    }

    public function getRating(Request $request)
    {
        // Get the user ID from the authenticated user
        $user_id = Auth::user()->id;

        // Get the rating from the database
        $rating = LessonNoteRating::where('user_id', $user_id)
            ->where('scheme_of_work_id', $request->input('scheme_of_work_id'))
            ->where('lesson_note_id', $request->input('lesson_note_Id'))
            ->first();

        return response()->json(['rating' => $rating]);
    }

    public function getIntereaction(Request $request)
    {
        // dd($request->input('lesson_note_Id'));
        // Get the user ID from the authenticated user
        $user_id = Auth::user()->id;

        // Get the rating from the database
        $classInteractionCount = ForumChat::where('sender_id', $user_id)
            ->where('chatable_id', $request->input('lesson_note_Id'))
            ->select('message')
            ->count();
        // dd($classInteraction);
        return response()->json(['classInteractionCount' => $classInteractionCount]);
    }

    public function studentAnalytics()
    {
        return Inertia::render('DigitalClass/StudentLessonNote/StudentAnalytics');
    }

	public function showLeaderboard()
{
    return Inertia::render('DigitalClass/StudentLessonNote/StudentAnalytics/LeaderBoardModal');
}

    public function getStudentAnalytics(Request $request)
    {
        try {
            $subject_code = $request->subject_code;
            $weekNumber = $request->weekId;
            $user_id = Auth::user()->id;
            $active_session_term = $request->selectedSesTerm;
            $term_id = $request->term_id;
            $registrations = DB::table('registrations')
                ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term])
                ->first();

            if ($registrations) {
                $query = DB::table('scheme_of_works as schm')
                    ->join('subjects as subj', 'subj.id', '=', 'schm.subject_id')
                    ->join('class_programmes as cp', 'schm.class_programme_id', '=', 'cp.id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                    ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'schm.id')
                    // ->leftJoin('track_quiz_takens as tq', 'tq.scheme_of_work_id', '=', 'schm.id')
                    ->leftJoin('track_quiz_takens as tq', function ($join) use ($user_id) {
                        $join->on('tq.scheme_of_work_id', '=', 'schm.id')
                            ->where('tq.week_id', '=', null);
                    })
                    ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'schm.id')
                    ->leftJoin('reading_lesson_note_modes as rm', function ($join) use ($user_id) {
                        $join->on('rm.scheme_of_work_id', '=', 'schm.id')
                            ->where('rm.user_id', '=', $user_id);
                    })
                    ->select(
                        DB::raw('DISTINCT subj.subject_code as subject_name'),
                        'schm.week_id',
                        DB::raw('SUM(CASE WHEN tq.id IS NOT NULL THEN 1 ELSE 0 END) as total_quiz_taken'),
                        DB::raw('SUM(CASE WHEN qz.id IS NOT NULL THEN 1 ELSE 0 END) as total_quiz'),
                        DB::raw('SUM(CASE WHEN ln.id IS NOT NULL THEN 1 ELSE 0 END) as total_lesson_notes'),
                        DB::raw('SUM(CASE WHEN rm.id IS NOT NULL THEN 1 ELSE 0 END) as total_lesson_notes_read')
                    )
                    ->where('schm.week_id', '=', $weekNumber)
                    ->where('cs.id', $registrations->class_school_id)
                    ->where('schm.term_id', $term_id)
                    ->where(function ($query) use ($user_id) {
                        $query->where('tq.user_id', '=', $user_id)
                            ->orWhereNull('tq.user_id'); // Allow rows where there is no matching user in track_quiz_takens
                    });

                // Optional filter for subject_code
                if ($subject_code && !empty($subject_code)) {
                    $query->where('subj.subject_code', $subject_code);
                }

                // Execute the query
                $scheme_of_work = $query
                    ->groupBy('subj.subject_code', 'schm.week_id')
                    ->get();

                // Initialize totals
                $totals = [
                    'total_quiz_taken' => 0,
                    'total_quiz' => 0,
                    'total_lesson_notes' => 0,
                    'total_lesson_notes_read' => 0,
                ];

                // Calculate totals
                foreach ($scheme_of_work as $subject) {
                    $totals['total_quiz_taken'] += $subject->total_quiz_taken;
                    $totals['total_quiz'] += $subject->total_quiz;
                    $totals['total_lesson_notes'] += $subject->total_lesson_notes;
                    $totals['total_lesson_notes_read'] += $subject->total_lesson_notes_read;
                }

                // Calculate percentages
                foreach ($scheme_of_work as $subject) {
                    $subject->percentage_quiz_taken = $totals['total_quiz'] > 0
                        ? ($subject->total_quiz_taken / $totals['total_quiz']) * 100
                        : 0;

                    $subject->percentage_lesson_notes_read = $totals['total_lesson_notes'] > 0
                        ? ($subject->total_lesson_notes_read / $totals['total_lesson_notes']) * 100
                        : 0;

                    // Calculate total percentage by averaging the two percentages
                    $subject->total_percentage = round(($subject->percentage_quiz_taken + $subject->percentage_lesson_notes_read) / 2, 1);

                    // Assign dynamic color based on the total percentage
                    if ($subject->total_percentage >= 70) {
                        $subject->color = "#0A6914"; // High mark
                    } elseif ($subject->total_percentage >= 50) {
                        $subject->color = "RGBA(0,254,0,0.32)"; // Average mark
                    } else {
                        $subject->color = "RGBA(55, 18, 66, 0.76)"; // Low mark
                    }
                }

                return response()->json([
                    'student_data' => $scheme_of_work,
                    'totals' => $totals,
                ]);
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    public function getSubjects(Request $request)
    {
        $user_id = Auth::user()->id;
        $active_session_term = $request->selectedSesTerm;
        $term_id = $request->term_id;
        $registrations = DB::table('registrations')
            ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term])
            ->first();

        if ($registrations) {

            $subjects = DB::table('scheme_of_works as schm')
                ->join('subjects as subj', 'subj.id', '=', 'schm.subject_id')
                ->join('class_programmes as cp', 'schm.class_programme_id', '=', 'cp.id')
                ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                ->where('cs.id', $registrations->class_school_id)
                ->where('schm.term_id', $term_id)
                ->select(
                   'subj.subject_code as subject_code',
                'subj.subject_name as subject_name',
                )
                ->groupBy('subj.subject_code')
                ->get();
            return response()->json($subjects);
        }
    }

    public function TimeSpentStudying(Request $request)
    {
        $user_id = Auth::user()->id;
        $active_session_term = $request->selectedSesTerm;
        $term_id = $request->term_id;
        $registrations = DB::table('registrations')
        ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term])
            ->first();

        if ($registrations) {
            $totalTime = [];

            // Fetch weeks dynamically from the Week model (assuming the column is 'week_name')
            $weeks = Week::select('id', 'week_name')->get()->toArray();

            // Query the time spent for quizzes
            $scheme_of_work = DB::table('quiz_time_spents as qts')
            ->leftJoin('quizzes as qz', 'qz.id', '=', 'qts.quiz_id')
            ->join('scheme_of_works as schm', 'schm.id', '=', 'qz.scheme_of_work_id')
            ->join('subjects as subj', 'subj.id', '=', 'schm.subject_id')
            ->join('class_programmes as cp', 'schm.class_programme_id', '=', 'cp.id')
            ->join('class_descriptions as cd', 'cp.id', '=', 'cd.class_programme_id')
            ->join('class_schools as cs', 'cs.class_description_id', '=', 'cd.id')
                ->where('qts.user_id', '=', $user_id)
                ->where('cs.id', '=', $registrations->class_school_id)
                ->where('schm.term_id', '=', $term_id)
                ->select(
                    'schm.week_id',
                    DB::raw('SUM(qts.minutes) as total_minutes'),
                    DB::raw('SUM(qts.seconds) as total_seconds')
                )
                ->groupBy('schm.week_id')
                ->get();

            // Create a map of the results indexed by week_id for easy lookup
            $scheme_map = [];
            foreach ($scheme_of_work as $work) {
                $scheme_map[$work->week_id] = [
                    'total_minutes' => $work->total_minutes,
                    'total_seconds' => $work->total_seconds
                ];
            }

            // Loop through each week from the weeks table
            foreach ($weeks as $week) {
                $week_id = $week['id'];  // Assuming 'id' is the week identifier
                $week_name = $week['week_name'];  // Week name column

                $total_minutes = isset($scheme_map[$week_id]) ? $scheme_map[$week_id]['total_minutes'] : 0;
                $total_seconds = isset($scheme_map[$week_id]) ? $scheme_map[$week_id]['total_seconds'] : 0;

                // Adjust minutes and seconds if seconds exceed 60
                if ($total_seconds >= 60) {
                    $total_minutes += floor($total_seconds / 60);
                    $total_seconds = $total_seconds % 60;
                }

                $total_time = sprintf('%02d:%02d', $total_minutes, $total_seconds);

                $totalTime[] = [
                    'week_id' => $week_id,
                    'week_name' => $week_name,  // Include the dynamic week name
                    'total_minutes' => $total_minutes,
                    'total_seconds' => $total_seconds,
                    'time' => $total_time
                ];
            }

            return response()->json($totalTime);
        }

        return response()->json([], 404); // Return empty response if no registration found
    }



    public function createPointForWeekly(Request $request)
    {
        $weekNumber = (int) $request->week_id;
        $user_id = Auth::user()->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;
        $registrations = DB::table('registrations')
            ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
            ->first();

        // Add your selects in the query
        $query = DB::table('scheme_of_works as schm')
            ->join('subjects as subj', 'subj.id', '=', 'schm.subject_id')
            ->join('class_programmes as cp', 'schm.class_programme_id', '=', 'cp.id')
            ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
            ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
            ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'schm.id')
            ->leftJoin('track_quiz_takens as tq', function ($join) use ($user_id) {
                $join->on('tq.scheme_of_work_id', '=', 'schm.id')
                    ->where('tq.user_id', '=', $user_id)
                    ->whereNotNull('tq.week_id');
            })
            ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'schm.id')
            ->leftJoin('reading_lesson_note_modes as rm', function ($join) use ($user_id) {
                $join->on('rm.scheme_of_work_id', '=', 'schm.id')
                    ->where('rm.user_id', '=', $user_id);
            })
            ->leftJoin('quiz_time_spents as qts', function ($join) use ($user_id) {
                $join->on('qts.quiz_id', '=', 'qz.id')
                    ->where('qts.user_id', '=', $user_id)
                    ->whereNotNull('qts.week_id');
            })
            ->select(
                'schm.week_id',
                'qts.user_id',
                DB::raw('COUNT(tq.id) as total_quiz_taken'),
                DB::raw('COUNT(qz.id) as total_quiz'),
                DB::raw('SUM(CASE WHEN ln.id IS NOT NULL THEN 1 ELSE 0 END) as total_lesson_notes'),
                DB::raw('SUM(CASE WHEN rm.id IS NOT NULL THEN 1 ELSE 0 END) as total_lesson_notes_read'),
                DB::raw('SUM(qts.minutes) as total_minutes'),
                DB::raw('SUM(qts.seconds) as total_seconds')
            )
            ->where('schm.week_id', '=', $weekNumber)
            ->where('cs.id', $registrations->class_school_id)
            ->where('schm.term_id', $term_id)
            ->groupBy('schm.week_id');

        // Execute the query
        $scheme_of_work = $query->get();

        // Initialize totals
        $totals = [
            'total_quiz_taken' => 0,
            'total_quiz' => 0,
            'total_lesson_notes' => 0,
            'total_lesson_notes_read' => 0,
            'total_minutes' => 0,
            'total_seconds' => 0,
        ];

        // Calculate totals
        foreach ($scheme_of_work as $subject) {
            $totals['total_quiz_taken'] += $subject->total_quiz_taken;
            $totals['total_quiz'] += $subject->total_quiz;
            $totals['total_lesson_notes'] += $subject->total_lesson_notes;
            $totals['total_lesson_notes_read'] += $subject->total_lesson_notes_read;
            $totals['total_seconds'] += $subject->total_seconds;
            $totals['total_minutes'] += $subject->total_minutes;
        }

        // Normalize total minutes and seconds
        if ($totals['total_seconds'] >= 60) {
            $totals['total_minutes'] += floor($totals['total_seconds'] / 60);
            $totals['total_seconds'] = $totals['total_seconds'] % 60;
        }

        // Calculate total time in "MM:SS" format
        $total_time = sprintf('%02d:%02d', $totals['total_minutes'], $totals['total_seconds']);

        // Points calculation
        $pointsPerContent = 10; // Points per content
        $pointsPerAssessment = 10; // Points per assessment

        // Calculate total points earned and possible points
        $totalPointsEarned = ($totals['total_lesson_notes_read'] * $pointsPerContent) + ($totals['total_quiz_taken'] * $pointsPerAssessment);
        $totalPossiblePoints = ($totals['total_lesson_notes'] * $pointsPerContent) + ($totals['total_quiz'] * $pointsPerAssessment);

        // Calculate earned points percentage
        $earnedPointsPercentage = $totalPossiblePoints > 0
            ? round(($totalPointsEarned / $totalPossiblePoints) * 100, 1)
            : 0;

        // Determine badge allocation
        $badge = '';
        if ($earnedPointsPercentage >= 80) {
            $badge = 'Gold Badge';
        } elseif ($earnedPointsPercentage >= 56) {
            $badge = 'Silver Badge';
        } elseif ($earnedPointsPercentage >= 41) {
            $badge = 'Bronze Badge';
        } else {
            $badge = 'No Badge';
        }

        // Insert into quiz_lesson_badges table
        DB::table('quiz_lesson_badges')->insert([
            'user_id' => $user_id,
            'total_time_spent' => $total_time,
            'total_points_earned' => $totalPointsEarned,
            'total_possible_points' => $totalPossiblePoints,
            'earned_points_percentage' => $earnedPointsPercentage,
            'total_quiz' => $totals['total_quiz'],
            'total_quiz_taken' => $totals['total_quiz_taken'],
            'total_lesson_notes' => $totals['total_lesson_notes'],
            'total_lesson_notes_read' => $totals['total_lesson_notes_read'],
            'badge' => $badge,
            'class_school_id' => $registrations->class_school_id,
            'session_term_id' => $active_session_term->id,
            'week_id' => $weekNumber,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Add totals and badge to the response
        $response = [
            'data' => $scheme_of_work,
            'totals' => $totals,
            'total_time' => $total_time,
            'total_points_earned' => $totalPointsEarned,
            'total_possible_points' => $totalPossiblePoints,
            'earned_points_percentage' => $earnedPointsPercentage,
            'badge' => $badge,
            'class_school_id' => $registrations->class_school_id,
            'sesstion_term' => $active_session_term,
        ];

        return response()->json($response);
    }

    public function createBadgePointForQuiz(Request $request)
    {
        $weekNumber = $request->week_id;
        $user_id = Auth::user()->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;
        $registrations = DB::table('registrations')
        ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
            ->first();

        // Add your selects in the query
        $query = DB::table('scheme_of_works as schm')
        ->join('subjects as subj', 'subj.id', '=', 'schm.subject_id')
        ->join('class_programmes as cp', 'schm.class_programme_id', '=', 'cp.id')
        ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
        ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
        ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'schm.id')
        ->leftJoin('track_quiz_takens as tq', function ($join) use ($user_id, $weekNumber) {
            $join->on('tq.scheme_of_work_id', '=', 'schm.id')
            ->where('tq.user_id', '=', $user_id)
                ->where('tq.main_quiz_week_id', $weekNumber);
        })
            ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'schm.id')
            ->leftJoin('reading_lesson_note_modes as rm', function ($join) use ($user_id) {
                $join->on('rm.scheme_of_work_id', '=', 'schm.id')
                ->where('rm.user_id', '=', $user_id);
            })
            ->select(
                'schm.week_id',
                'tq.user_id',
                DB::raw('COUNT(tq.id) as total_quiz_taken'),
                DB::raw('COUNT(qz.id) as total_quiz'),
                DB::raw('SUM(CASE WHEN ln.id IS NOT NULL THEN 1 ELSE 0 END) as total_lesson_notes'),
                DB::raw('SUM(CASE WHEN rm.id IS NOT NULL THEN 1 ELSE 0 END) as total_lesson_notes_read'),
            )
            ->where('schm.week_id', '=', $weekNumber)
            ->where('cs.id', $registrations->class_school_id)
            ->where('schm.term_id', $term_id)
            ->groupBy('schm.week_id');

        // Execute the query
        $scheme_of_work = $query->get();

        // Initialize totals
        $totals = [
            'total_quiz_taken' => 0,
            'total_quiz' => 0,
            'total_lesson_notes' => 0,
            'total_lesson_notes_read' => 0,
        ];

        // Calculate totals
        foreach ($scheme_of_work as $subject) {
            $totals['total_quiz_taken'] += $subject->total_quiz_taken;
            $totals['total_quiz'] += $subject->total_quiz;
            $totals['total_lesson_notes'] += $subject->total_lesson_notes;
            $totals['total_lesson_notes_read'] += $subject->total_lesson_notes_read;
        }


        // Points calculation
        $pointsPerContent = 10; // Points per content
        $pointsPerAssessment = 10; // Points per assessment

        // Calculate total points earned and possible points
        $totalPointsEarned = ($totals['total_lesson_notes_read'] * $pointsPerContent) + ($totals['total_quiz_taken'] * $pointsPerAssessment);
        $totalPossiblePoints = ($totals['total_lesson_notes'] * $pointsPerContent) + ($totals['total_quiz'] * $pointsPerAssessment);

        // Calculate earned points percentage
        $earnedPointsPercentage = $totalPossiblePoints > 0
            ? round(($totalPointsEarned / $totalPossiblePoints) * 100, 1)
            : 0;

        // Determine badge allocation
        $badge = '';
        if ($earnedPointsPercentage >= 80) {
            $badge = 'Gold Badge';
        } elseif ($earnedPointsPercentage >= 56) {
            $badge = 'Silver Badge';
        } elseif ($earnedPointsPercentage >= 41) {
            $badge = 'Bronze Badge';
        } else {
            $badge = 'No Badge';
        }

        // Insert into quiz_lesson_badges table
        DB::table('quiz_main_badges')->updateOrInsert(
            [
                'user_id' => $user_id,
                'week_id' => $weekNumber,
                'session_term_id' => $active_session_term->id,
                'class_school_id' => $registrations->class_school_id,
            ],
            [
                'total_points_earned' => $totalPointsEarned,
                'total_possible_points' => $totalPossiblePoints,
                'earned_points_percentage' => $earnedPointsPercentage,
                'total_quiz' => $totals['total_quiz'],
                'total_quiz_taken' => $totals['total_quiz_taken'],
                'total_lesson_notes' => $totals['total_lesson_notes'],
                'total_lesson_notes_read' => $totals['total_lesson_notes_read'],
                'badge' => $badge,
                'status' => 'pending',
                'updated_at' => now(),
            ]
        );

        // Add totals and badge to the response
        $response = [
            'data' => $scheme_of_work,
            'totals' => $totals,
            'total_points_earned' => $totalPointsEarned,
            'total_possible_points' => $totalPossiblePoints,
            'earned_points_percentage' => $earnedPointsPercentage,
            'badge' => $badge,
            'class_school_id' => $registrations->class_school_id,
            'session_term' => $active_session_term,
        ];

        return response()->json($response);
    }

    public function getBadgePoint(Request $request)
    {
        $weekNumber = (int) $request->week_id;
        $user_id = Auth::user()->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;
        $registrations = DB::table('registrations')
            ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
            ->first();
        $badge_point = DB::table('quiz_lesson_badges as qtb')
            ->where(
                [
                    'user_id' => $user_id,
                    'class_school_id' => $registrations->class_school_id,
                    'week_id' => $weekNumber,
                    'session_term_id' => $active_session_term->id
                ]
            )->get();

        return response()->json($badge_point);
    }

    public function getBadgePointForMain(Request $request)
    {
        $weekNumber = $request->week_id;
        $user_id = Auth::user()->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;
        $registrations = DB::table('registrations')
        ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
            ->first();
        $badge_point = DB::table('quiz_main_badges as qtb')
        ->where(
            [
                'user_id' => $user_id,
                'class_school_id' => $registrations->class_school_id,
                'week_id' => $weekNumber,
                'session_term_id' => $active_session_term->id
            ]
        )->get();

        return response()->json($badge_point);
    }

    public function getAllBadgePoint(Request $request)
    {
        $user_id = Auth::user()->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;

        // Get the user's registration information
        $registrations = DB::table('registrations')
        ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
        ->first();

        $weeks = Week::all();

        // Prepare a list of badge points for each week (including weeks without badge data)
        $badge_points = $weeks->map(function ($week) use ($user_id, $registrations, $active_session_term) {
            $badge_point = DB::table('quiz_main_badges')
            ->where([
                'user_id' => $user_id,
                'class_school_id' => $registrations->class_school_id,
                'week_id' => $week->id,
                'session_term_id' => $active_session_term->id
            ])
                ->first();

            // Return the badge point or empty fields for weeks without data
            return [
                'week_id' => $week->id,
                'week_name' => $week->week_name,
                'badge_id' => optional($badge_point)->id,
                'user_id' => optional($badge_point)->user_id,
                'total_quiz' => optional($badge_point)->total_quiz,
                'total_quiz_taken' => optional($badge_point)->total_quiz_taken,
                'total_lesson_notes' => optional($badge_point)->total_lesson_notes,
                'total_lesson_notes_read' => optional($badge_point)->total_lesson_notes_read,
                'total_points_earned' => optional($badge_point)->total_points_earned,
                'total_possible_points' => optional($badge_point)->total_possible_points,
                'earned_points_percentage' => optional($badge_point)->earned_points_percentage,
                'badge' => optional($badge_point)->badge,
                'status' => optional($badge_point)->status,
            ];
        });

        return response()->json([
            'badge_points' => $badge_points
        ]);
    }


    public function claimBadgePoint(Request $request)
    {
        // dd((int) $request->all());
        $weekNumber = (int) $request->week_id;  
        $user_id = Auth::user()->id;  
        $active_session_term = getActiveSessionTerm();  
        $term_id = $active_session_term->term_id;

        // Fetch registration data
        $registrations = DB::table('registrations')
            ->where([
                'user_id' => $user_id,
                'session_term_id' => $active_session_term->id
            ])
            ->first();

        // Update the badge point record
        $updated = DB::table('quiz_lesson_badges')
            ->where([
                'user_id' => $user_id,
                'class_school_id' => $registrations->class_school_id,
                'week_id' => $weekNumber,
                'session_term_id' => $active_session_term->id
            ])
            ->update([
                'status' => 'approved', 
                'updated_at' => now()  
            ]);

        if ($updated) {
            return response()->json(['message' => 'Badge points claimed successfully!'], 200);
        } else {
            return response()->json(['error' => 'Badge claim failed.'], 400);
        }
    }


    public function claimBadgePointForMainQuiz(Request $request)
    {
        // dd((int) $request->all());
        $weekNumber = (int) $request->week_id;
        $user_id = Auth::user()->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id;

        // Fetch registration data
        $registrations = DB::table('registrations')
        ->where([
            'user_id' => $user_id,
            'session_term_id' => $active_session_term->id
        ])
            ->first();

        // Update the badge point record
        $updated = DB::table('quiz_main_badges')
        ->where([
            'user_id' => $user_id,
            'class_school_id' => $registrations->class_school_id,
            'week_id' => $weekNumber,
            'session_term_id' => $active_session_term->id
        ])
            ->update([
                'status' => 'approved',
                'updated_at' => now()
            ]);

        if ($updated) {
            return response()->json(['message' => 'Badge points claimed successfully!'], 200);
        } else {
            return response()->json(['error' => 'Badge claim failed.'], 400);
        }
    }

    function getMonthsBySessionTerm(Request $request)
    {
        $session_term_id = $request->session_term_id;
        $months = DB::table('session_term_weeks')
        ->where('session_term_id', $session_term_id)
            ->select(DB::raw('DISTINCT MONTHNAME(start_date) as month'), 'session_term_weeks.session_term_id' )
            ->get();

        return $months;
    }

    function getAllLernersPoint(Request $request)
    {
        $session_term_id = $request->session_term_id;
        $week_id = $request->week_id;
        $period_type = $request->period_type;
        $search = $request->search;
        $perPage = $request->get('per_page', 100); // Items per page, default to 10

        // Step 1: Get the week IDs for the specified month
        $weeksInMonth = DB::table('session_term_weeks')
        ->where('session_term_id', $session_term_id)
            ->where(DB::raw('MONTHNAME(start_date)'), $period_type)
            ->pluck('week_id');

        // Step 2: Query to fetch raw data without summation
        $query = DB::table('quiz_lesson_badges as qlb')
        ->join('users as u', 'u.id', 'qlb.user_id')
        ->join('class_schools as cs', 'qlb.class_school_id', 'cs.id')
        ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
        ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
        ->join('classes as cls', 'cls.id', '=', 'cp.classes_id')
        ->join('schools as sch', 'sch.id', '=', 'cs.school_id')
        ->whereIn('qlb.week_id', $weeksInMonth)
            ->where('qlb.session_term_id', $session_term_id);

        if ($week_id && !empty($week_id)) {
            $query->where('qlb.week_id', $week_id);
        }

        if ($search && !empty($search)) {
            $query->where(DB::raw("CONCAT(u.lname, ' ', u.mname, ' ', u.fname)"), 'LIKE', '%' . $search . '%');
        }

        $studentsPoints = $query->select(
            'sch.school_name',
            DB::raw("CONCAT(u.lname, ' ', u.mname, ' ', u.fname) AS full_name"),
            'cls.name as class_name',
            'qlb.total_points_earned',
            'qlb.total_time_spent',
            'qlb.week_id'
        )->get();

        // Step 3: Sum the points and time spent
        $summedResults = [];

        foreach ($studentsPoints as $student) {
            $key = $student->full_name;

            if (!isset($summedResults[$key])) {
                $summedResults[$key] = [
                    'school_name' => $student->school_name,
                    'class_name' => $student->class_name,
                    'full_name' => $student->full_name,
                    'sum_of_total_points_earned' => 0,
                    'total_time_spent_seconds' => 0,
                ];
            }

            $summedResults[$key]['sum_of_total_points_earned'] += (int)$student->total_points_earned;

            $timeParts = explode(':', $student->total_time_spent);
            $minutes = (int)$timeParts[0];
            $seconds = (int)$timeParts[1];
            $summedResults[$key]['total_time_spent_seconds'] += ($minutes * 60) + $seconds;
        }

        $finalResults = [];
        foreach ($summedResults as $result) {
            $totalTimeSpent = $result['total_time_spent_seconds'];
            $minutes = floor($totalTimeSpent / 60);
            $seconds = $totalTimeSpent % 60;

            $finalResults[] = [
                'school_name' => $result['school_name'],
                'class_name' => $result['class_name'],
                'full_name' => $result['full_name'],
                'sum_of_total_points_earned' => $result['sum_of_total_points_earned'],
                'sum_total_time_spent' => sprintf('%02d:%02d', $minutes, $seconds),
            ];
        }

        // Convert the final results array to a paginated collection
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $perPage;
        $paginatedResults = new LengthAwarePaginator(
            array_slice($finalResults, $offset, $perPage),
            count($finalResults),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $paginatedResults->onEachSide(1);
        return response()->json($paginatedResults);

        // return $paginatedResults;
    }


    public function getTopLearners(Request $request)
    {
        $session_term_id = $request->session_term_id;
        $period_type = $request->period_type;

        // Get the week IDs for the specified month
        $weeksInMonth = DB::table('session_term_weeks')
            ->where('session_term_id', $session_term_id)
            ->where(DB::raw('MONTHNAME(start_date)'), $period_type)
            ->pluck('week_id');

        // Fetch the raw data for calculation
        $studentsPoints = DB::table('quiz_lesson_badges as qlb')
            ->join('users as u', 'u.id', '=', 'qlb.user_id')
            ->join('class_schools as cs', 'qlb.class_school_id', '=', 'cs.id')
            ->join('class_descriptions as cd', 'cd.id', '=', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
            ->join('classes as cls', 'cls.id', '=', 'cp.classes_id')
            ->join('schools as sch', 'sch.id', '=', 'cs.school_id')
            ->whereIn('qlb.week_id', $weeksInMonth)
            ->where('qlb.session_term_id', $session_term_id)
            ->select(
                'sch.school_name',
                DB::raw("CONCAT(u.lname, ' ', u.mname, ' ', u.fname) AS full_name"),
                'cls.name as class_name',
                'qlb.total_points_earned',
                'qlb.total_time_spent'
            )
            ->get();

        // Calculate sums and store in array
        $summedResults = [];

        foreach ($studentsPoints as $student) {
            $key = $student->full_name;

            if (!isset($summedResults[$key])) {
                $summedResults[$key] = [
                    'school_name' => $student->school_name,
                    'class_name' => $student->class_name,
                    'full_name' => $student->full_name,
                    'sum_of_total_points_earned' => 0,
                    'total_time_spent_seconds' => 0,
                ];
            }

            // Sum points and time
            $summedResults[$key]['sum_of_total_points_earned'] += (int)$student->total_points_earned;

            $timeParts = explode(':', $student->total_time_spent);
            $minutes = (int)$timeParts[0];
            $seconds = (int)$timeParts[1];

            $summedResults[$key]['total_time_spent_seconds'] += ($minutes * 60) + $seconds;
        }

        // Convert seconds to "MM:SS" format, add to final results, and sort
        $finalResults = [];
        foreach ($summedResults as $result) {
            $totalTimeSpent = $result['total_time_spent_seconds'];
            $minutes = floor($totalTimeSpent / 60);
            $seconds = $totalTimeSpent % 60;

            $finalResults[] = [
                'school_name' => $result['school_name'],
                'class_name' => $result['class_name'],
                'full_name' => $result['full_name'],
                'sum_of_total_points_earned' => $result['sum_of_total_points_earned'],
                'sum_total_time_spent' => sprintf('%02d:%02d', $minutes, $seconds),
            ];
        }

        // Sort by points and then by time, descending, and take top 3
        $topLearners = collect($finalResults)
            ->sortByDesc('sum_of_total_points_earned')
            // ->sortByDesc('sum_total_time_spent')
            ->sortBy('total_time_spent_seconds')
            ->take(3)
            ->values();

        // Assign position labels to each learner
        $positionedTopLearners = $topLearners->map(function ($learner, $index) {
            $positions = ['1', '2', '3'];
            $learner['position'] = $positions[$index] ?? ($index + 1) . 'th';
            return $learner;
        });

        return response()->json($positionedTopLearners);
    }

    public function getTopFiveLearners(Request $request)
    {
        $session_term_id = $request->session_term_id;
        $week_id = 1;
        $period_type = DB::table('session_term_weeks')
        ->where('session_term_id', $session_term_id)
        ->where('week_id', $week_id)
            ->select(DB::raw('DISTINCT MONTHNAME(start_date) as month'), 'session_term_weeks.session_term_id')
            ->first();
        // Get the week IDs for the specified month
        $weeksInMonth = DB::table('session_term_weeks')
        ->where('session_term_id', $session_term_id)
            ->where(DB::raw('MONTHNAME(start_date)'), $period_type->month)
            ->pluck('week_id');
        // Fetch the raw data for calculation
        $studentsPoints = DB::table('quiz_lesson_badges as qlb')
        ->join('users as u', 'u.id', '=', 'qlb.user_id')
        ->join('class_schools as cs', 'qlb.class_school_id', '=', 'cs.id')
        ->join('class_descriptions as cd', 'cd.id', '=', 'cs.class_description_id')
        ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
        ->join('classes as cls', 'cls.id', '=', 'cp.classes_id')
        ->join('schools as sch', 'sch.id', '=', 'cs.school_id')
        ->whereIn('qlb.week_id', $weeksInMonth)
            ->where('qlb.session_term_id', $session_term_id)
            ->select(
                'sch.school_name',
                DB::raw("CONCAT(u.lname, ' ', u.mname, ' ', u.fname) AS full_name"),
                'cls.name as class_name',
                'qlb.total_points_earned',
                'qlb.total_time_spent'
            )
            ->get();

        // Calculate sums and store in array
        $summedResults = [];

        foreach ($studentsPoints as $student) {
            $key = $student->full_name;

            if (!isset($summedResults[$key])) {
                $summedResults[$key] = [
                    'school_name' => $student->school_name,
                    'class_name' => $student->class_name,
                    'full_name' => $student->full_name,
                    'sum_of_total_points_earned' => 0,
                    'total_time_spent_seconds' => 0,
                ];
            }

            // Sum points and time
            $summedResults[$key]['sum_of_total_points_earned'] += (int)$student->total_points_earned;

            $timeParts = explode(':', $student->total_time_spent);
            $minutes = (int)$timeParts[0];
            $seconds = (int)$timeParts[1];

            $summedResults[$key]['total_time_spent_seconds'] += ($minutes * 60) + $seconds;
        }

        // Convert seconds to "MM:SS" format, add to final results, and sort
        $finalResults = [];
        foreach ($summedResults as $result) {
            $totalTimeSpent = $result['total_time_spent_seconds'];
            $minutes = floor($totalTimeSpent / 60);
            $seconds = $totalTimeSpent % 60;

            $finalResults[] = [
                'school_name' => $result['school_name'],
                'class_name' => $result['class_name'],
                'full_name' => $result['full_name'],
                'sum_of_total_points_earned' => $result['sum_of_total_points_earned'],
                'sum_total_time_spent' => sprintf('%02d:%02d', $minutes, $seconds),
                'month'=>$period_type->month
            ];
        }

        // Sort by points and then by time, descending, and take top 3
        $topLearners = collect($finalResults)
            ->sortByDesc('sum_of_total_points_earned')
            // ->sortByDesc('sum_total_time_spent')
            ->sortBy('total_time_spent_seconds')
            ->take(5)
            ->values();

        // Assign position labels to each learner
        $positionedTopLearners = $topLearners->map(function ($learner, $index) {
            $positions = ['1', '2', '3', '4', '5'];
            $learner['position'] = $positions[$index] ?? ($index + 1) . 'th';
            return $learner;
        });

        return response()->json($positionedTopLearners);
    }

}
