<?php

namespace App\Http\Controllers\DigitalClassApi;

use App\Http\Controllers\Controller;
use App\Models\LessonNoteVisit;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizQuestion;
use App\Models\QuizTotalScore;
use App\Models\ReadingLessonNoteMode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
                    'wk.week_name',
                    'sc.topic',
                    'sc.subtopic',
                    'sc.learning_objective',
                    'su.subject_name',
                    'sc.id as scheme_of_work_id',
                    'ln.id as lesson_id',
                    'qz.scheme_of_work_id as qz_scheme_of_work_id',

                )
                ->where([
                    'sc.subject_id' => $subject_id,
                    'sc.class_programme_id' => $class_prog_id,
                    'sc.term_id' => $term_id
                ])
                ->orderBy('sc.week_id', 'asc')
                ->get();

            return response()->json($lessons);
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

    public function studentAssessment(Request $request)
    {
        $scheme_of_work_id = $request->scheme_of_work_id;
        $user_id = $request->user_id;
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
            'sub_id' => $sub_id->subject_id
        ], 200);
    }

    public function endExam(Request $request)
    {

        DB::transaction(function () use ($request) {
            $quizId = $request->input('id');
            $userId =  $request->input('user_id');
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
                'total_correct_answer' => $totalCorrectAnswer,
                'score' => $sum,
                // 'week_id' => $week_id,
            ]);

            $quiz->save();

            $quizDetails = Quiz::where('id', $request->input('id'))->first();
        });
    }

    public function completed(Request $request)
    {
        $quiz_id = $request->input('id');
        $user_id =  $request->input('user_id');
        $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
            ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
            ->where('quizzes.id', $quiz_id)->first();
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

            )
            ->where([
                'quiz_total_scores.quiz_id' => $quiz_id,
                'quiz_total_scores.user_id' => $user_id,
                'quiz_total_scores.week_id' => null,
            ])
            ->get(); //->last();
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
            ->where('user_id', $userId )
            ->firstOrNew();

        $answer->quiz_question_id = $request->input('question.id');
        $answer->user_id = $userId;
        $answer->chosen_opton = $chosen_opt;
        $answer->correct_opton = $ans;
        $answer->week_id = $week_id;

        $answer->save();
    }


    public function quizForQuizStarted(Request $request)
    {
        $scheme_of_work_id= $request->scheme_of_work_id;
        $userId =  $request->user_id;
        $quiz = Quiz::where('scheme_of_work_id', $scheme_of_work_id)->with(['questions.style', 'questions.answer' => function ($query) use ($userId) {
            $query->where('user_id', $userId);
        }])->first();

        return $quiz;
    }
}
