<?php

namespace App\Http\Controllers\DigitalClassApi;

use App\Http\Controllers\Controller;
use App\Models\ClassProgramme;
use App\Models\ForumChat;
use App\Models\LessonNote;
use App\Models\LessonNoteVisit;
use App\Models\Quiz;
use App\Models\QuizAnalytic;
use App\Models\QuizAnswer;
use App\Models\QuizDuration;
use App\Models\QuizQuestion;
use App\Models\QuizTimeSpent;
use App\Models\QuizTotalScore;
use App\Models\ReadingLessonNoteMode;
use App\Models\RecordedVideo;
use App\Models\SchemeOfWork;
use App\Models\Student;
use App\Models\Term;
use App\Models\TrackQuizTaken;
use App\Models\UserMonitor;
use App\Models\Week;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class LMSController extends Controller
{

    function castToNumber($genericStringNumber)
    {
        return $genericStringNumber + 0;
    }

    public function fecthLessonNoteForClass(Request $reg)
    {
        $user_id = $reg->userId;
        $term_id = $reg->termId;
        try {
            $string = $reg['className'];
            $string2 = $reg['progCode'];
            if ($string == 'CRECHE1') {
                $new_class_name = 'CRECHE 1';
            } else if ($string == 'CRECHE2') {
                $new_class_name = 'CRECHE 2';
            } else if ($string == 'KG1') {
                $new_class_name = 'KG 1';
            } else if ($string == 'KG2') {
                $new_class_name = 'KG 2';
            } else {
                $new_class_name = substr($string, 0, 3) . " " . substr($string, -1);
            }

            if ($string2 == 'JSS') {
                $new_code = 'JS';
            } else if ($string2 == 'SSS_SCIENCE') {
                $new_code = 'SS_SCIENCE';
            } else if ($string2 == 'SSS_HUMANITIES') {
                $new_code = 'SS_HUMANITIES';
            } else if ($string2 == 'SSS_BUSINESS') {
                $new_code = 'SS_BUSINESS';
            } else if ($string2 == 'SSS_TECHNOLOGY') {
                $new_code = 'SS_TECHNOLOGY';
            } else if ($string2 == 'NUR') {
                $new_code = 'KG';
            } else if ($string2 == 'KG') {
                $new_code = 'CRE';
            } else {
                $new_code = $string2;
            }
            $class_programme = DB::table('class_programmes as cp')
                ->join('classes as cls', 'cls.id', 'cp.classes_id')
                ->join('programmes as prog', 'prog.id', 'cp.programme_id')
                ->select('cp.id')
                ->where(['prog.prog_code' => $new_code, 'cls.name' => $new_class_name, 'cls.status' => 'active'])->first();


            if ($class_programme) {
                $scheme_of_work = DB::table('scheme_of_works as schm')
                    ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
                    ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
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
                        'subj.id as subject_id',
                        'cp.id as class_program_id',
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
                        'cp.id' => $class_programme->id,
                        'schm.term_id' => $term_id
                    ])
                    ->groupBy('subj.id')
                    ->orderByRaw('ISNULL(ln.content), subj.subject_name ASC')
                    ->get();


                return $scheme_of_work;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function getSubjectLesson(Request $reg)
    {
        $term_id = $reg->termId;
        $user_id = $reg->user_id;
        $subject_id = $reg->subId;
        $class_prog_id = $reg->classProgId;

        try {

            $lessons = DB::table('weeks as wk')
                ->leftJoin('scheme_of_works as sc', 'sc.week_id', '=', 'wk.id')
                ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'sc.id')
                ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'sc.id')
                ->join('subjects as su', 'sc.subject_id', '=', 'su.id')
                ->join('class_programmes as cp', 'sc.class_programme_id', '=', 'cp.id')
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
                ->where([
                    'sc.subject_id' => $subject_id,
                    'sc.class_programme_id' => $class_prog_id,
                    'sc.term_id' => $term_id
                ])
                ->orderBy('sc.week_id', 'asc')
                ->get();

            $quiz_visit = null;
            foreach ($lessons  as $key => $lesson) {
                $track_quiz_taken = TrackQuizTaken::where([
                    'user_id' => $user_id,
                    'quiz_id' => $lesson->quiz_id,
                    'scheme_of_work_id' => $lesson->qz_scheme_of_work_id
                ])
                    ->first();

                if (!is_Null($track_quiz_taken)) {
                    $quiz_visit = $track_quiz_taken;
                }
            }

            return response()->json([$lessons, $quiz_visit]);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function lessonContent(Request $request)
    {

        try {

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
                ->where('ln.scheme_of_work_id', $request->scheme_of_work_id)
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
                ->where('ln.scheme_of_work_id', $request->scheme_of_work_id)
                ->select('ln.*', 'schm.*', 'ln.id as lesson_id')
                ->first();


            return response()->json([
                'schemeOfWorkId' => $request->scheme_of_work_id,
                'lessonNote' => $lesson_note,
                'content' => $wordContent,
                'user_id' => $request->user_id,
                'lesson' => $scheme_of_work,
                // 'userName' => $user->lname,
            ], 200);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function recordVisit(Request $request)
    {
        $user_id = $request->input('user_id');
        $lesson_note_id = $request->input('lesson_note_id');
        $scheme_of_work_id = $request->input('scheme_of_work_id');

        // dd($scheme_of_work_id);

        $visitRecord = LessonNoteVisit::firstOrNew([
            'user_id' => $user_id,
            'scheme_of_work_id' => $scheme_of_work_id,
            'lesson_note_id' => $lesson_note_id,
        ]);

        // Increment the visit count
        $visitRecord->count++;

        $visitRecord->save();

        return response()->json(['message' => 'Visit recorded successfully']);
    }

    public function recordQuizVisit(Request $request)
    {
        $user_id = $request->input('user_id');
        $lesson_note_id = $request->input('lesson_note_id');
        $scheme_of_work_id = $request->input('scheme_of_work_id');
        $quiz_id = $request->input('quiz_id');
        // dd($lesson_note_id, $scheme_of_work_id, $quiz_id, $user_id);

        $visitRecord = TrackQuizTaken::firstOrNew([
            'user_id' => $user_id,
            'scheme_of_work_id' => $scheme_of_work_id,
            'lesson_note_id' => $lesson_note_id,
            'quiz_id' => $quiz_id,
        ]);

        // Increment the visit count
        $visitRecord->count++;

        // dd($visitRecord);
        $visitRecord->save();

        return response()->json(['message' => 'Visit recorded successfully']);
    }

    public function saveTIme(Request $request)
    {
        $user_id = $request->input('user_id');
        $id = $request->input('id');
        $start = $request->input('start');
        $time = QuizTimeSpent::where('quiz_id', $id)->where('user_id', $user_id)->first();
        $diffTime = Carbon::now()->diffInSeconds($start);
        if ($time) {
            $time->quiz_id =  $id;
            $time->user_id =  $user_id;
            $time->minutes =  $time->minutes + gmdate('i', $diffTime);
            $time->seconds =  $time->seconds + gmdate('s', $diffTime);
            $time->save();
        } else {
            $time = new QuizTimeSpent;
            $time->quiz_id =  $id;
            $time->user_id =  $user_id;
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

    // public function saveReadingMode(Request $request)
    // {
    //     $user_id = $request->input('user_id');
    //     $lesson_note_id = $request->input('lesson_note_id');
    //     $scheme_of_work_id = $request->input('scheme_of_work_id');

    //     // Save the reading mode to the database
    //     $readingMode = ReadingLessonNoteMode::where([
    //         'user_id' => $user_id,
    //         'scheme_of_work_id' => $scheme_of_work_id,
    //         'lesson_note_id' => $lesson_note_id,
    //     ])->first();
    //     if (is_null($readingMode)) {
    //         $request->validate([
    //             'readingMode' => 'required|in:Yes,No',
    //         ]);
    //         $saved =  ReadingLessonNoteMode::create([
    //             'user_id' => $user_id,
    //             'scheme_of_work_id' => $scheme_of_work_id,
    //             'lesson_note_id' => $lesson_note_id,
    //             'reading_mode' => $request->input('readingMode'),

    //         ]);

    //         return response()->json(['status' => true, 'message' => 'Reading mode saved successfully'], 200);
    //     } else {
    //         return response()->json(['status' => false], 500);
    //     }
    // }

    public function saveReadingMode(Request $request)
    {
        try {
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

                $saved = ReadingLessonNoteMode::create([
                    'user_id' => $user_id,
                    'scheme_of_work_id' => $scheme_of_work_id,
                    'lesson_note_id' => $lesson_note_id,
                    'reading_mode' => $request->input('readingMode'),
                ]);

                return response()->json(['status' => true, 'message' => 'Reading mode saved successfully'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Reading mode already exists'], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function studentAssessment(Request $request)
    {
        $scheme_of_work_id = $request->scheme_of_work_id;
        $user_id = $request->user_id;
        $week_id = $request->week_id;
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'sw.id')
            ->select('quizzes.*', 'ln.id as lesson_id')
            ->where('sw.id', $scheme_of_work_id)
            ->with(['questions.style', 'questions.answer' => function ($query) use ($user_id) {
                $query->where('user_id', $user_id);
            }])->first();
        $sub_id = DB::table('scheme_of_works')
            ->where('id', $scheme_of_work_id)
            ->first();

        return response()->json([
            'scheme_of_work_id' => $scheme_of_work_id,
            'quizProp' => $quiz,
            'sub_id' => $quiz->subject_id,
            'weekId' => $week_id
        ], 200);
    }

    public function endExam(Request $request)
    {

        DB::transaction(function () use ($request) {
            $quizId = $request->input('id');
            $userId =  $request->input('user_id');
            $week_id = $request->input('week_id');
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
                'user_id' =>  $userId,
                'quiz_id' => $quizId
            ]);

            $quiz->time_started =  Carbon::parse($request->input('start'));
            $quiz->time_ended =  Carbon::parse($request->input('end'));
            $quiz->score =  $sum;
            $quiz->save();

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
    public function saveAnswer(Request $request)
    {
        $week_id = $request->input('week_id');
        $userId =  $request->input('user_id');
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


        $answer = QuizAnswer::where('quiz_question_id', $request->input('question.id'))
            ->where('user_id', $userId)
            ->firstOrNew();

        $answer->quiz_question_id = $request->input('question.id');
        $answer->user_id = $userId;
        $answer->chosen_opton = $chosen_opt;
        $answer->correct_opton = $ans;
        $answer->week_id = $week_id;
        $answer->save();
        return response()->json(['success' => 'Answer saved successfully'], 200);
    }

    public function completed($quiz_id, $user_id, $week_id = null)
    {
        // $quiz_id = $request->input('id');
        // $user_id =  $request->input('user_id');
        // $week_id = $request->input('week_id', null);

        // Convert 'null' string to actual null value if necessary
        $week_id = $week_id === 'null' ? null : $week_id;

        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->where('quizzes.id', $quiz_id)->first();
        // $examined = QuizTotalScore::join('users as u', 'u.id', 'quiz_total_scores.user_id')
        //     ->select(
        //         'quiz_total_scores.quiz_id',
        //         'quiz_total_scores.week_id',
        //         'u.lname',
        //         'u.fname',
        //         'u.mname',
        //         'u.image',
        //         'u.userid',
        //         'quiz_total_scores.user_id as examinee_id',
        //         'quiz_total_scores.score',
        //         'quiz_total_scores.total_correct_answer',

        //     )
        $examined = QuizTotalScore::select(
            'quiz_total_scores.quiz_id',
            'quiz_total_scores.week_id',
            'quiz_total_scores.user_id as examinee_id',
            'quiz_total_scores.score',
            'quiz_total_scores.total_correct_answer'
        )
            ->where([
                'quiz_total_scores.quiz_id' => $quiz_id,
                'quiz_total_scores.user_id' => $user_id,
            ])->when($week_id !== null, function ($query) use ($week_id) {
                return $query->where('quiz_total_scores.week_id', $week_id);
            })->get(); //->last();
        $examined = $examined[count($examined) - 1];

        $question_count = QuizQuestion::where('quiz_id', $quiz_id)->count();
        $total_mark = QuizQuestion::where('quiz_id', $quiz_id)->sum('mark');
        return response()->json([
            'quizData' => $quiz,
            'examinedData' => $examined,
            'questionCount' => $question_count,
            'totalMark' => round($total_mark)
        ], 200);
    }

    public function quizForQuizStarted(Request $request)
    {
        $scheme_of_work_id = $request->scheme_of_work_id;
        $userId =  $request->user_id;
        $quiz = Quiz::where('scheme_of_work_id', $scheme_of_work_id)->with(['questions.style', 'questions.answer' => function ($query) use ($userId) {
            $query->where('user_id', $userId);
        }])->first();

        return $quiz;
    }

    public function retake_student_assessment(Request $request)
    {
        $scheme_of_work_id = $request->scheme_of_work_id;
        $user_id = $request->user_id;
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->select('quizzes.*', 'ln.id as lesson_id')
            ->where('sw.id', $scheme_of_work_id)
            ->with(['questions.style', 'questions.answer' => function ($query) use ($user_id) {
                $query->where('user_id', $user_id);
            }])->first();
        $sub_id = DB::table('scheme_of_works')
            ->where('id', $scheme_of_work_id)
            ->first();

        return response()->json([
            'scheme_of_work_id' => $scheme_of_work_id,
            'quizProp' => $quiz,
            'sub_id' => $sub_id->subject_id
        ], 200);
    }

    public function fetchAnalytic(Request $request)
    {

        $user_id = $request->userId;
        $scheme_of_work_id = $request->scheme_id;
        $class_prog_id = $request->classProgId;


        $current_scheme = SchemeOfWork::where('id', $scheme_of_work_id)->first();

        $lesson_analytics = DB::table('scheme_of_works as schm')
            ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
            ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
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
                'cp.id' => $class_prog_id,
                'schm.term_id' => $current_scheme->term_id,
                'schm.subject_id' => $current_scheme->subject_id
            ])
            ->get();

        return $lesson_analytics;
    }

    public function saveRating(Request $request)
    {

        // Get the user ID from the authenticated user
        $user_id = $request->input('user_id');
        // $user_type_id = $request->input('user_type_id');
        // // Check if the user_type_id is 4
        // if ($user_type_id !== 4) {
        //     return response()->json(['message' => 'You do not have permission to save the rating.'], 403);
        // }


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
        $user_id = $request->input('user_id');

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
        $user_id = $request->input('user_id');

        // Get the rating from the database
        $classInteractionCount = ForumChat::where('sender_id', $user_id)
            ->where('chatable_id', $request->input('lesson_note_Id'))
            ->select('message')
            ->count();
        // dd($classInteraction);
        return response()->json(['classInteractionCount' => $classInteractionCount]);
    }

    public function attemptQuiz(Request $request)
    {
        $week_id = $request->input('week_id');
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')->where('sw.week_id', $week_id)
            ->select('sw.week_id as week_id')
            ->first();
        if ($quiz) {
            return response()->json($quiz->week_id);
        } else {
        }
    }

    public function random_assessment(Request $request)
    {
        // $user = Auth::user();

        // $user_id = Auth::user()->id;
        // $active_session_term = getActiveSessionTerm();
        // $term_id = $active_session_term->term_id;

        $week_id = $request->input('week_id');
        $user_id = $request->input('user_id');
        $term_id = $request->input('term_id');
        $class_prog_id = $request->input('class_prog_id');

            $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
                ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
                ->join('subjects as su', 'sw.subject_id', '=', 'su.id')
                ->join('class_programmes as cp', 'sw.class_programme_id', '=', 'cp.id')
                ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                // ->leftJoin('quiz_questions as qq', 'qq.quiz_id', '=', 'quizzes.id')
                // ->leftJoin('quiz_styles as qs', 'qs.id', '=', 'qq.quiz_style_id')
                // ->rightJoin('quiz_answers as qa', 'qa.quiz_question_id', '=', 'qq.id')
                ->select('quizzes.*', 'su.subject_name', 'sw.id as scheme_of_work_id', 'ln.id as lesson_id', 'sw.week_id')
                ->where('sw.week_id', $week_id)
                ->where('sw.class_programme_id', $class_prog_id,)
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
            foreach ($data as $quizData) {
                foreach ($quizData['quizzes'] as $quiz) {
                    // foreach ($quiz as $quizes) {
                    //     $data2[] = $quizes;
                    // }
                    $data2[] = $quiz;
                }
            }

            $data3 = [];
            foreach ($data2 as $quizData2) {
                foreach ($quizData2['questions'] as $quizes) {
                    $data3[] = $quizes;
                }
            }

            return response()->json([
                // 'userName' => $user->lname,
                'quizProp' => $data2,
                'quizQuestion' => $data3,
                'week_id' => $week_id,
            ], 200);
    }


    public function retake_endExam(Request $request)
    {

        // dd($request->input('start'));
        DB::transaction(function () use ($request) {
            $quizId = $request->input('id');
            $userId = $request->input('user_id');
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
                'user_id' =>  $userId,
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
            $userId = $request->input('user_id');

            // dd($week_id);
            // $userId = Auth::user()->id;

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


    public function endExamRandom(Request $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $quizIds = $request->input('quiz_ids');
                $week_id = $request->input('week_id');
                $userId = $request->input('user_id');
                // $userId = Auth::user()->id;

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

                    foreach ($quizAnswers as $key => $a) {
                        if ($a->chosen_opton == $a->correct_opton) {
                            $mark = QuizQuestion::where('id', $a->quiz_question_id)->value('mark');
                            $sum += $this->castToNumber($mark);
                            $totalCorrectAnswer += 1;
                        }
                    }

                    // Create a new QuizTotalScore record for each attempt
                    $quiz = new QuizTotalScore([
                        'user_id' => $userId,
                        'quiz_id' => $quizId,
                        'week_id' => $week_id,
                        'total_correct_answer' => $totalCorrectAnswer,
                        'score' => $sum,
                    ]);

                    $quiz->save();
                }
                // Fetch quiz details if needed
                $quizDetails = Quiz::where('id', $quizId)->first();
            });

            return response()->json(['status' => 'success', 'message' => 'Quiz results saved successfully.'], 200);
        } catch (\Exception $e) {
            // Log the exception or handle it as needed
            return response()->json(['status' => 'error', 'message' => 'An error occurred while saving quiz results.', 'error' => $e->getMessage()], 500);
        }
    }

    public function completedRandom(Request $request, $user_id)
    {
        $quizIds = $request->input('quizIds');
        $quizIdsArray = explode(',', $quizIds);
        // dd($quizIdsArray);

        // dd($quizIdsArray);
        // Rest of your method...

        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->whereIn('quizzes.id', $quizIdsArray)
            ->get();
        // dd($quiz);

        $examinedData = [];

        foreach ($quizIdsArray as $quizId) {
            // $lastExamined = QuizTotalScore::join('users as u', 'u.id', 'quiz_total_scores.user_id')
            //     ->select(
            //         'quiz_total_scores.quiz_id',
            //         'quiz_total_scores.week_id',
            //         'u.lname',
            //         'u.fname',
            //         'u.mname',
            //         'u.image',
            //         'u.userid',
            //         'quiz_total_scores.user_id as examinee_id',
            //         'quiz_total_scores.score',
            //         'quiz_total_scores.total_correct_answer',
            //         'quiz_total_scores.total_expected_mark',
            //     )
            $lastExamined = QuizTotalScore::select(
                'quiz_total_scores.quiz_id',
                'quiz_total_scores.week_id',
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


        return response()->json([
            'quizData' => $quiz,
            'totalCorrectAnswerSum' => $totalCorrectAnswerSum,
            "SumOftotalCorrectAnswer" => $SumOftotalCorrectAnswer,
            'examinedData' => $examinedData,
            'questionCount' => $question_count,
            'totalMark' => round($total_mark),
            'SumtotalExpectedMark' => $SumTotalExpectedMark
        ], 200);
    }

    public function quizForQuizRandom(Request $request)
    {
        $week_id = $request->input('week_id');
        $userId = $request->input('user_id');
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->select('quizzes.*', 'ln.id as lesson_id')
            ->where('sw.week_id', $week_id)
            ->with(['questions.style', 'questions.answer' => function ($query) {
                $query->where('user_id', $userId);
            }])->first();

        $sub_id = DB::table('weeks')
            ->where('id', $week_id)
            ->first();


        return $quiz;
    }

    public function fetchWeek()
    {
        $data = Week::all();
        return $data;
    }


    /************
     * function to get all messages
     */
    public function getMessages(Request $request)
    {
        // dd($request->input('modelID'));
        switch ($request->input('model')) {
            case 'lessonNote':
                $forum = LessonNote::find($request->input('modelID'));
                break;
            case 'recordedVideo':
                $forum = RecordedVideo::find($request->input('modelID'));
                break;
        }
        if ($request->schoolId) {
            return $forum->forumChats()->with('user')->get();
        }
        return $forum->forumChats()->with('user')->get();
    }


    /************
     * function to save images
     */
    public function sendMessage(Request $request)
    {
        $userId = $request->input('user_id');
        switch ($request->input('model')) {
            case 'lessonNote':
                $forum = LessonNote::find($request->input('modelID'));
                $this->recordStudentEngagement($request->input('modelID'), $request->input('model'), $userId);
                break;
            case 'recordedVideo':
                $forum = RecordedVideo::find($request->input('modelID'));
                $this->recordStudentEngagement($request->input('modelID'), $request->input('model'), $userId);
                break;
        }

        $newMessages = $forum->forumChats()->create([
            'sender_id' =>  $userId,
            'message' => json_encode(['text' => $request->input('message'), 'media' => '', 'filename' =>  '']),
            'reply_to' => $request->input('reply'),
            'school_id' => $request->schoolId ?  $request->schoolId : NULL
        ]);

        // broadcast(new ForumChatEvent($newMessages));

        return  response()->json(['message' => $newMessages]);
    }


    public function deleteMessage(Request $request)
    {
        $forumChat = ForumChat::where('id', $request->input('id'))->first();

        $forumChatMessage = json_decode($forumChat->message, true);

        if ($forumChatMessage['media'] != '') {
            ////if condition to check if image exist and if it exist it should delete it
            if (file_exists(storage_path('app/public/forum/' . $forumChatMessage['filename']))) {
                unlink(storage_path('app/public/forum/' . $forumChatMessage['filename']));
            }
        }

        $forumChat->delete();

        return response()->json(['status' => 'success', 'message' => 'message deleted successfully.'], 200);
    }

    public function sendFile(Request $request)
    {
        try {
            $userId = $request->input('user_id');

            //code...
            $pos  = strpos($request->input('fileData'), ';');
            $type = explode(':', substr($request->input('fileData'), 0, $pos))[1];
            $name = time();
            $typeExt = explode('/', $type)[1];
            $ext = '';
            $filename = '';
            $tags = '';
            $url = '';

            $allowedTypes = ['jpeg', 'jpg', 'gif', 'png', 'mp4', 'mpeg', 'avi', 'pdf', 'x-msvideo'];
            if (!in_array($typeExt, $allowedTypes)) {
                return response()->json(['error' => 'file type not supported'], 404);
            }



            if (strpos($request->input('fileData'), ',') != false) {
                $data = explode(',', $request->input('fileData'))[1];
            }

            $data = base64_decode($data);
            $path = storage_path('app/public/forum/');
            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            if ($typeExt == 'jpeg' || $typeExt == 'gif' || $typeExt == 'png') {
                $ext = 'jpg';
                $filename  = $name . '.' . $ext;
                $url = asset('storage/forum/' . $name . '.' . $ext);
                $tags = "<a href='$url' target='_blank'><img src='$url' class='img-fluid' style='max-width: 100%; max-height: 150px;'></a>";
            }
            if ($typeExt == 'mp4' || $typeExt == 'x-msvideo' || $typeExt == 'avi') {
                $ext = 'mp4';
                $filename  = $name . '.' . $ext;
                $url = asset('storage/forum/' . $name . '.' . $ext);
                $tags = "<video controls style='max-width: 100%; max-height: 150px;'>
                        <source src='$url'>
                    </video>";
            }
            if ($typeExt == 'pdf') {
                $ext = 'pdf';
                $filename  = $name . '.' . $ext;
                $url = asset('storage/forum/' . $name . '.' . $ext);
                $tags = "<object style='max-width: 100%; max-height: 150px;' data='$url'></object><a title='Download' target='_blank' href='$url'><i class='fa fa-download fa-x2 ml-3'></i></a>";
            }
            if ($typeExt == 'mpeg') {
                $ext = 'mp3';
                $filename  = $name . '.' . $ext;
                $url = asset('storage/forum/' . $name . '.' . $ext);
                $tags = "<audio controls style='max-width: 100%; max-height: 150px;'>
                        <source src='$url'>
                    </audio>";
            }

            file_put_contents($path . $filename, $data);

            switch ($request->input('model')) {
                case 'lessonNote':
                    $forum = LessonNote::find($request->input('modelID'));
                    $this->recordStudentEngagement($request->input('modelID'), $request->input('model'),  $userId);
                    break;
                case 'recordedVideo':
                    $forum = RecordedVideo::find($request->input('modelID'));
                    $this->recordStudentEngagement($request->input('modelID'), $request->input('model'),  $userId);
                    break;
            }

            $newMessages = $forum->forumChats()->create([
                'sender_id' => Auth::id(),
                'message' => json_encode(['text' => '', 'media' => $tags, 'filename' =>  $filename]),
                'reply_to' => $request->input('reply') ? $request->input('reply') : NULL,
                'school_id' => $request->schoolId ?  $request->schoolId : NULL
            ]);

            // broadcast(new ForumChatEvent($newMessages));

            return  response()->json(['message' => $newMessages]);
        } catch (\Throwable $th) {
            return  response()->json(['message' => $th->getMessage()]);
        }
    }

    private function recordStudentEngagement($modelID, $model, $userId)
    {
        // $userId = $request->input('user_id');

        if (Student::where('user_id', $userId)->count() > 0) { ///check if the logged in user is a student

            switch ($model) {
                case 'lessonNote':
                    $monitor =  UserMonitor::where([['monitorable_id', $modelID], ['monitorable_type', 'App\Models\LessonNote'], ['user_id', $userId]])->first();
                    break;
                case 'recordedVideo':
                    $monitor =  UserMonitor::where([['monitorable_id', $modelID], ['monitorable_type', 'App\Models\RecordedVideo'], ['user_id', $userId]])->first();
                    break;
            }
            if ($monitor) {
                $parameters = json_decode($monitor->parameters, true);
                $parameters['engagement'] += 1;
                $monitor->parameters = json_encode($parameters);
                $monitor->save();
            }
        }
    }


    // Teacher's page APi function

    public function getProgrammeSubject(Request $reg)
    {

        try {
            $string = $reg['className'];
            $string2 = $reg['progCode'];
            if ($string == 'CRECHE1') {
                $new_class_name = 'CRECHE 1';
            } else if ($string == 'CRECHE2') {
                $new_class_name = 'CRECHE 2';
            } else if ($string == 'KG1') {
                $new_class_name = 'KG 1';
            } else if ($string == 'KG2') {
                $new_class_name = 'KG 2';
            } else {
                $new_class_name = substr($string, 0, 3) . " " . substr($string, -1);
            }

            if ($string2 == 'JSS') {
                $new_code = 'JS';
            } else if ($string2 == 'SSS_SCIENCE') {
                $new_code = 'SS_SCIENCE';
            } else if ($string2 == 'SSS_HUMANITIES') {
                $new_code = 'SS_HUMANITIES';
            } else if ($string2 == 'SSS_BUSINESS') {
                $new_code = 'SS_BUSINESS';
            } else if ($string2 == 'SSS_TECHNOLOGY') {
                $new_code = 'SS_TECHNOLOGY';
            } else if ($string2 == 'NUR') {
                $new_code = 'KG';
            } else if ($string2 == 'KG') {
                $new_code = 'CRE';
            } else {
                $new_code = $string2;
            }
            $class_programme = DB::table('class_programmes as cp')
                ->join('classes as cls', 'cls.id', 'cp.classes_id')
                ->join('programmes as prog', 'prog.id', 'cp.programme_id')
                ->select('cp.id')
                ->where(['prog.prog_code' => $new_code, 'cls.name' => $new_class_name, 'cls.status' => 'active'])->first();
            // dd($class_programme );

            $scheme_of_work = DB::table('scheme_of_works as schm')
                ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
                ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
                ->join('subjects as sub', 'schm.subject_id', '=', 'sub.id')
                ->select('sub.subject_name as sub_name', 'sub.id as sub_id', 'cp.id as clas_prog_id')
                ->where('cp.id', $class_programme->id)
                ->groupBy('sub.id')
                ->get();

            return response()->json(['status' => true, 'data' => $scheme_of_work]);
        } catch (\Throwable $th) {
            return  response()->json(['message' => $th->getMessage()]);
        }
    }

    public function getTopic(Request $request)
    {
        try {

            // Retrieve parameters from the request
            $weekId = $request->input('weekId');
            $sessTermId = $request->input('sessTermId');
            $class_prog_id = $request->input('class_prog_id');
            $subjectId = $request->input('subjectId');

            $topic_lessons = DB::table('scheme_of_works as scheme')
                ->join('weeks as wk', 'scheme.week_id', '=', 'wk.id')
                ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'scheme.id')
                ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'scheme.id')
                ->where('class_programme_id', $class_prog_id)
                ->where('subject_id', $subjectId,)
                ->where('term_id', $sessTermId)
                ->where('week_id', $weekId)
                ->Select(
                    'scheme.*',
                    'ln.*',
                    'scheme.id as scheme_of_work_id',
                    'wk.*',
                    DB::raw(
                        'COUNT(qz.id) as quiz_count'
                        // DB::raw('SUM(COALESCE(1, 0)) as total_quiz_count'
                    )
                )->groupBy('scheme.id')->get();
            // Calculate the sum of quiz counts

            // dd($topic_lessons);

            return $topic_lessons;
        } catch (\Throwable $th) {
            return  response()->json(['message' => $th->getMessage()]);
        }
    }


    public function viewContent(Request $request)
    {
        try {
            $scheme_of_work_id = $request->scheme_of_work_id;
            $lesson_note = DB::table('lesson_notes as ln')
                ->join('scheme_of_works as sw', 'ln.scheme_of_work_id', '=', 'sw.id')
                ->join('class_programmes as cp', 'cp.id', '=', 'sw.class_programme_id')
                ->join('class_descriptions as cd', 'cd.class_programme_id', '=', 'cp.id')
                ->select('sw.*', 'sw.topic', 'sw.subtopic', 'sw.subject_id', 'ln.*', "cd.id as class_description_id", 'cp.programme_id as prog_ig')
                ->where('ln.scheme_of_work_id', $scheme_of_work_id)
                ->orderBy('sw.id')
                ->first();
            // dd($lesson_note);
            // Decode the content JSON and access the URLs
            $content = json_decode($lesson_note->content);
            if (is_object($content) && property_exists($content, 'word')) {
                $wordContent = $content->word;
            } else {
                // Use a default value if 'word' property is not present
                $wordContent = $content;
            }

            return response()->json([
                'scheme_of_work_id' => $scheme_of_work_id,
                'lesson_note' => $lesson_note,
                'content' => $wordContent,
            ], 200);
        } catch (\Throwable $th) {
            return  response()->json(['message' => $th->getMessage()]);
        }
    }

    public function get_quiz_assesment(Request $request, $weekId, $topic_reference_id)
    {
        $sessTermId = $request->input('sessTermId');
        $class_prog_id = $request->input('class_prog_id');
        $subjectId = $request->input('subjectId');

        $scheme = SchemeOfWork::where('class_programme_id', $class_prog_id)
            ->where('subject_id', $subjectId,)
            ->where('term_id', $sessTermId)
            ->where('week_id', $weekId)
            ->where('topic_reference_id', $topic_reference_id);
        $teacherQuizProps = Quiz::whereIn('scheme_of_work_id', $scheme->pluck('id')->toArray())
            ->with(['questions.style', 'questions.answer'])->get();
        $quizSubtopics = [];
        foreach ($teacherQuizProps as $quiz) {
            $scheme = $scheme->where('id', $quiz->scheme_of_work_id)->first();
            $quizSubtopics[$quiz->id] = $scheme ? $scheme->subtopic : null;
        }
        foreach ($teacherQuizProps as $quiz) {
            $quiz->subtopic = $quizSubtopics[$quiz->id];
        }
        return response()->json(['data' => $teacherQuizProps], 200);
    }


    public function fetchWeekForTeacher(Request $request)
    {
        $weekId = $request->input('weekId');
        $sessTermId = $request->input('sessTermId');
        $class_prog_id = $request->input('class_prog_id');
        $subjectId = $request->input('subjectId');


        $data = DB::table('scheme_of_works as scheme')
            ->join('weeks as wk', 'scheme.week_id', '=', 'wk.id')
            ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'scheme.id')
            ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'scheme.id')
            ->where('class_programme_id', $class_prog_id)
            ->where('subject_id', $subjectId,)
            ->where('term_id', $sessTermId)
            ->where('week_id', $weekId)
            ->Select(
                'scheme.*',
                'ln.*',
                'scheme.id as scheme_of_work_id',
                'wk.*',
            )
            ->groupBy('scheme.topic')
            ->orderBy('week_id', 'desc')
            ->get();

        return $data;
    }

    public function fetchLessonNoteContent(Request $request)
    {
        $termName = $request->termName;
        $weekName = $request->weekName;
        $subtopic = $request->subtopic;
        $subjectName = $request->subjectName;
        $topicReferenceId = $request->topicReferenceId;
        $data = DB::table('scheme_of_works as scheme')
            ->join('weeks as wk', 'scheme.week_id', '=', 'wk.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'scheme.id')
            ->join('terms', 'terms.id', '=', 'scheme.term_id')
            ->join('subjects as sub', 'sub.id', '=', 'scheme.subject_id')
            ->where('scheme.subtopic', $subtopic)
            ->where('terms.term_name', $termName)
            ->where('wk.week_name', $weekName)
            ->where('sub.subject_name', $subjectName)
            ->where('scheme.topic_reference_id', $topicReferenceId)
            ->Select(
            'ln.content as lesson_note_content',
            )
            ->get();

        return response()->json(['data' => $data], 200);
    }
}
