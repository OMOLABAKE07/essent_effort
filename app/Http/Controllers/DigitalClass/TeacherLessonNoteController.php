<?php

namespace App\Http\Controllers\DigitalClass;

use App\Http\Controllers\Controller;
use App\Models\ClassProgramme;
use App\Models\ClassSchool;
use App\Models\LessonNote;
use App\Models\LessonNoteVisit;
use App\Models\Programme;
use App\Models\ProgrammeSubject;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizQuestion;
use App\Models\QuizTotalScore;
use App\Models\SchemeOfWork;
use App\Models\Term;
use App\Models\Week;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Mpdf\Tag\Select;

class TeacherLessonNoteController extends Controller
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
            'category' => 'teacher'
        ]);

        // Increment the visit count
        $visitRecord->count++;

        // dd($visitRecord);
        $visitRecord->save();

        return response()->json(['message' => 'Visit recorded successfully']);
    }
    public function index()
    {
        return Inertia::render('DigitalClass/StudentLessonNote/Teacher/Topic');
    }

    public function topic(Request $request)
    {
        $weekId = $request->input('weekId');
        $sessTermId = $request->input('sessTermId');
        $classDescId = $request->input('classDescId');
        $progId = $request->input('progId');
        $subjectId = $request->input('subjectId');

        return Inertia::render('DigitalClass/StudentLessonNote/Teacher/Topic', [
            'weekId' => $weekId,
            'sessTermId' => $sessTermId,
            'classDescId' => $classDescId,
            'progId' => $progId,
            'subjectId' => $subjectId,
        ]);
    }

    public function viewContent($scheme_of_work_id)
    {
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
        // dd($lesson_note);
        return Inertia::render(
            'DigitalClass/StudentLessonNote/Teacher/ViewContent',
            [
                'scheme_of_work_id' => $scheme_of_work_id,
                'lesson_note' => $lesson_note,
                'content' => $wordContent,
            ]
        );
    }
    public function teacher_lesson_note(Request $request)
    {
        try {

            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
            $progId = $request['filters']['progId'];
            $week_id = $request['filters']['weekId'];
            $subjectId = $request['filters']['subjectId'];
            $classDescId = $request['filters']['classDescId'];



            $get_classess = DB::table('subject_teachers as st')
                ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
                ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
                ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
                ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
                ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
                ->join('classes as cl', 'cp.classes_id', '=', 'cl.id')
                ->where('st.user_id', $user_id)
                ->where('cp.programme_id', $progId)
                ->where('cd.id', $classDescId)
                ->where('st.subject_id', $subjectId)
                ->distinct()
                ->select('cs.id as class_school_id')
                ->first();



            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $get_classess->class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();


            // if ($registrations) {
            //     $lesson_analytics = DB::table('scheme_of_works as schm')
            //         ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
            //         ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
            //         ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
            //         ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
            //         ->leftJoin('reading_lesson_note_modes as rn', function ($q) use ($user_id) {
            //             $q->on('rn.scheme_of_work_id', 'schm.id');
            //             // ->where('rn.user_id', $user_id);
            //         })
            //         ->select(
            //             'schm.week_id',
            //             DB::raw('count(rn.scheme_of_work_id) as note_read_count'),
            //             DB::raw('count(CASE WHEN ln.content IS NOT NULL THEN 1 END) as content_count'),
            //         )
            //         ->where([
            //             'schm.week_id' => $week_id,
            //             'cs.id' => $registrations->class_school_id,
            //             'schm.term_id' => $term_id,
            //             'schm.subject_id' => $subjectId
            //         ])
            //         ->get();
            // }

            // dd($lesson_analytics);
            // return $lesson_analytics;



            // $registrations = DB::table('registrations')
            //     ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
            //     ->first();
            if ($registrations) {
                $scheme_of_work = DB::table('scheme_of_works as schm')
                    ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
                    ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                    ->leftJoin('reading_lesson_note_modes as rn', function ($q) {
                        $q->on('rn.scheme_of_work_id', 'schm.id')
                            ->on('rn.lesson_note_id', 'ln.id');
                    })->leftJoin('quizzes as qz', function ($q) {
                        $q->on('qz.scheme_of_work_id', 'schm.id')
                            ->join('quiz_total_scores as qt', 'qt.quiz_id', 'qz.id')
                            ->where('qz.status', 'active');
                    })
                    ->leftJoin('quizzes as qzs', function ($q) {
                        $q->on('qzs.scheme_of_work_id', 'schm.id')
                            ->where('qzs.status', 'active');
                    })
                    ->leftJoin('track_quiz_takens as tqt', function ($q) {
                        $q->on('tqt.quiz_id', 'qz.id')
                            ->on('tqt.scheme_of_work_id', 'schm.id')
                            ->on('tqt.lesson_note_id', 'ln.id');
                    })
                    ->leftJoin('subjects as subj', 'subj.id', 'schm.subject_id')
                    ->select(
                        DB::raw('count(rn.scheme_of_work_id) as note_read_count'),
                        DB::raw('count(DISTINCT schm.topic_reference_id) as total_topics'),
                        DB::raw('count(schm.subtopic) as total_subtopic'),
                        DB::raw('count(DISTINCT qzs.id) as total_assessment'),
                        DB::raw('count(DISTINCT qz.id) as taken_assessment'),
                        DB::raw('count(DISTINCT tqt.user_id) as total_student_took_assement'),
                        DB::raw('count(DISTINCT rn.user_id) as total_student_accessed_note'),
                        DB::raw('count(DISTINCT CASE WHEN ln.content IS NOT NULL THEN ln.id ELSE NULL END) as content_count'),
                    )

                    ->where([
                        'schm.week_id' => $week_id,
                        'schm.subject_id' => $subjectId,
                        'cs.id' => $registrations->class_school_id,
                        'schm.term_id' => $term_id
                    ])
                    ->groupBy('subj.id')
                    ->orderByRaw('ISNULL(ln.content), subj.subject_name ASC')
                    ->get();
            }

            return $scheme_of_work;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    // not weekly
    public function teacher_lesson_note_percentage_concept_understand(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
            $progId = $request['filters']['progId'];
            $week_id = $request['filters']['weekId'];
            $subjectId = $request['filters']['subjectId'];
            $classDescId = $request['filters']['classDescId'];

            $get_classess = DB::table('subject_teachers as st')
                ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
                ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
                ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
                ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
                ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
                ->join('classes as cl', 'cp.classes_id', '=', 'cl.id')
                ->where('st.user_id', $user_id)
                ->where('cp.programme_id', $progId)
                ->where('cd.id', $classDescId)
                ->where('st.subject_id', $subjectId)
                ->distinct()
                ->select('cs.id as class_school_id')
                ->first();

            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $get_classess->class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                $concept_understand = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', 'schm.id')
                    ->join('class_programmes as cp', 'schm.class_programme_id', 'cp.id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->leftJoin('class_schools as cs', 'cd.id', 'cs.class_description_id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('cs.id', $registrations->class_school_id)
                    ->select('qts.user_id', DB::raw('sum(qts.score) as total_score'), 'score', 'qz.id as quiz_id')
                    ->groupBy('qts.user_id')
                    ->get();
                dd($concept_understand);

                // Determine the maximum possible score for the quizzes
                $max_possible_score = $concept_understand->max('score');
                dd($max_possible_score);
                // Assuming this gives the max possible score

                // Define the average score threshold as half of the maximum possible score
                $average_score_threshold = $max_possible_score / 2;

                // Initialize counters
                $top_learners_count = 0;
                $average_learners_count = 0;
                $struggle_learners_count = 0;
                $total_students = $concept_understand->count();

                // Count students in each category
                foreach ($concept_understand as $student) {
                    if ($student->total_score > $average_score_threshold) {
                        $top_learners_count++;
                    } elseif ($student->total_score == $average_score_threshold) {
                        $average_learners_count++;
                    } else {
                        $struggle_learners_count++;
                    }
                }

                // Calculate percentages
                $top_learners_percentage = ($top_learners_count / $total_students) * 100;
                $average_learners_percentage = ($average_learners_count / $total_students) * 100;
                $struggle_learners_percentage = ($struggle_learners_count / $total_students) * 100;

                // Calculate passed and failed percentages
                $passed_percentage = $top_learners_percentage + $average_learners_percentage;
                $failed_percentage = $struggle_learners_percentage;

                // Prepare the result
                $result = [
                    'top_learners' => [
                        'count' => $top_learners_count,
                        'percentage' => $top_learners_percentage
                    ],
                    'average_learners' => [
                        'count' => $average_learners_count,
                        'percentage' => $average_learners_percentage
                    ],
                    'struggle_learners' => [
                        'count' => $struggle_learners_count,
                        'percentage' => $struggle_learners_percentage
                    ],
                    'passed' => [
                        'percentage' => $passed_percentage
                    ],
                    'failed' => [
                        'percentage' => $failed_percentage
                    ],
                ];

                // Return the result
                return response()->json($result);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function teacher_lesson_note_graph_concept_understand(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
            $progId = $request['filters']['progId'];
            $week_id = $request['filters']['weekId'];
            $subjectId = $request['filters']['subjectId'];
            $classDescId = $request['filters']['classDescId'];

            $get_classess = DB::table('subject_teachers as st')
                ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
                ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
                ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
                ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
                ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
                ->join('classes as cl', 'cp.classes_id', '=', 'cl.id')
                ->where('st.user_id', $user_id)
                ->where('cp.programme_id', $progId)
                ->where('cd.id', $classDescId)
                ->where('st.subject_id', $subjectId)
                ->distinct()
                ->select('cs.id as class_school_id')
                ->first();

            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $get_classess->class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                $concept_understand = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', 'schm.id')
                    ->join('class_programmes as cp', 'schm.class_programme_id', 'cp.id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->leftJoin('class_schools as cs', 'cd.id', 'cs.class_description_id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('cs.id', $registrations->class_school_id)
                    ->select('schm.topic', 'qts.user_id', DB::raw('sum(qts.score) as total_score', 'score'))
                    ->groupBy('qts.user_id', 'schm.topic')
                    ->get();

                $results = [];
                $topics = [];
                $passed_percentages = [];

                $grouped_by_topic = $concept_understand->groupBy('topic');

                foreach ($grouped_by_topic as $topic => $students) {
                    // Add the topic to the topics array
                    $topics[] = $topic;

                    // Determine the maximum possible score for the quizzes
                    $max_possible_score = $students->max('score'); // Assuming this gives the max possible score

                    // Define the average score threshold as half of the maximum possible score
                    $average_score_threshold = $max_possible_score / 2;

                    $top_learners_count = 0;
                    $average_learners_count = 0;
                    $struggle_learners_count = 0;
                    $total_students = $students->count();

                    foreach ($students as $student) {
                        if ($student->total_score > $average_score_threshold) {
                            $top_learners_count++;
                        } elseif ($student->total_score == $average_score_threshold) {
                            $average_learners_count++;
                        } else {
                            $struggle_learners_count++;
                        }
                    }

                    $top_learners_percentage = ($top_learners_count / $total_students) * 100;
                    $average_learners_percentage = ($average_learners_count / $total_students) * 100;
                    $struggle_learners_percentage = ($struggle_learners_count / $total_students) * 100;

                    $passed_percentage = $top_learners_percentage + $average_learners_percentage;

                    // Add the passed percentage to the passed_percentages array
                    $passed_percentages[] = $passed_percentage;

                    $results[] = [
                        'topic' => $topic,
                        'top_learners' => [
                            'count' => $top_learners_count,
                            'percentage' => $top_learners_percentage
                        ],
                        'average_learners' => [
                            'count' => $average_learners_count,
                            'percentage' => $average_learners_percentage
                        ],
                        'struggle_learners' => [
                            'count' => $struggle_learners_count,
                            'percentage' => $struggle_learners_percentage
                        ],
                        'passed' => [
                            'percentage' => $passed_percentage
                        ],
                        'failed' => [
                            'percentage' => $struggle_learners_percentage
                        ]
                    ];
                }

                return response()->json([
                    'topics' => $topics,
                    'passed_percentages' => $passed_percentages,
                    'results' => $results
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    //weekly
    public function teacher_lesson_note_percentage_retention_rate(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
            $progId = $request['filters']['progId'];
            $week_id = $request['filters']['weekId'];
            $subjectId = $request['filters']['subjectId'];
            $classDescId = $request['filters']['classDescId'];

            $get_classess = DB::table('subject_teachers as st')
                ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
                ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
                ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
                ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
                ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
                ->join('classes as cl', 'cp.classes_id', '=', 'cl.id')
                ->where('st.user_id', $user_id)
                ->where('cp.programme_id', $progId)
                ->where('cd.id', $classDescId)
                ->where('st.subject_id', $subjectId)
                ->distinct()
                ->select('cs.id as class_school_id')
                ->first();

            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $get_classess->class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                $retention_rate = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', 'schm.id')
                    ->join('class_programmes as cp', 'schm.class_programme_id', 'cp.id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->leftJoin('class_schools as cs', 'cd.id', 'cs.class_description_id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('cs.id', $registrations->class_school_id)
                    ->where('qts.week_id', $week_id)
                    ->select('qts.user_id', 'qts.score')
                    ->groupBy('qts.user_id')
                    ->get();

                // Determine the maximum possible score for the quizzes
                // $max_possible_score = $retention_rate->max('total_score'); // Assuming this gives the max possible score

                // Define the average score threshold as half of the maximum possible score
                // $average_score_threshold = $max_possible_score / 2;

                // Determine the maximum possible score for the quizzes
                $max_possible_score = $retention_rate->max('score');

                // Define the average score threshold as half of the maximum possible score
                $average_score_threshold = $max_possible_score / 2;


                // Initialize counters
                $top_learners_count = 0;
                $average_learners_count = 0;
                $struggle_learners_count = 0;
                $total_students = $retention_rate->count();

                // Count students in each category
                foreach ($retention_rate as $student) {
                    if ($student->score > $average_score_threshold) {
                        $top_learners_count++;
                    } elseif ($student->score == $average_score_threshold) {
                        $average_learners_count++;
                    }
                    if ($student->score <  $average_score_threshold) {
                        $struggle_learners_count++;
                    }
                }

                // Calculate percentages
                $top_learners_percentage = ($top_learners_count / $total_students) * 100;
                $average_learners_percentage = ($average_learners_count / $total_students) * 100;
                $struggle_learners_percentage = ($struggle_learners_count / $total_students) * 100;

                // Calculate passed and failed percentages
                $passed_percentage = $top_learners_percentage + $average_learners_percentage;
                $failed_percentage = $struggle_learners_percentage;

                // Prepare the result
                $result = [
                    'top_learners' => [
                        'count' => $top_learners_count,
                        'percentage' => $top_learners_percentage
                    ],
                    'average_learners' => [
                        'count' => $average_learners_count,
                        'percentage' => $average_learners_percentage
                    ],
                    'struggle_learners' => [
                        'count' => $struggle_learners_count,
                        'percentage' => $struggle_learners_percentage
                    ],
                    'passed' => [
                        'percentage' => $passed_percentage
                    ],
                    'failed' => [
                        'percentage' => $failed_percentage
                    ],
                ];

                // Return the result
                return response()->json($result);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        //

    }
    public function teacher_lesson_note_graph_retention_rate(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
            $progId = $request['filters']['progId'];
            $week_id = $request['filters']['weekId'];
            $subjectId = $request['filters']['subjectId'];
            $classDescId = $request['filters']['classDescId'];

            $get_classess = DB::table('subject_teachers as st')
                ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
                ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
                ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
                ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
                ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
                ->join('classes as cl', 'cp.classes_id', '=', 'cl.id')
                ->where('st.user_id', $user_id)
                ->where('cp.programme_id', $progId)
                ->where('cd.id', $classDescId)
                ->where('st.subject_id', $subjectId)
                ->distinct()
                ->select('cs.id as class_school_id')
                ->first();

            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $get_classess->class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                $concept_understand = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', 'schm.id')
                    ->join('class_programmes as cp', 'schm.class_programme_id', 'cp.id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->leftJoin('class_schools as cs', 'cd.id', 'cs.class_description_id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('cs.id', $registrations->class_school_id)
                    ->where('qts.week_id', $week_id)
                    ->select('schm.topic', 'qts.user_id', DB::raw('sum(qts.score) as sum_score'), 'qts.score')
                    ->groupBy('qts.user_id', 'schm.topic')
                    ->get();

                $results = [];
                $topics = [];
                $passed_percentages = [];

                $grouped_by_topic = $concept_understand->groupBy('topic');

                foreach ($grouped_by_topic as $topic => $students) {
                    // Add the topic to the topics array
                    $topics[] = $topic;

                    // Determine the maximum possible score for the quizzes
                    $max_possible_score = $students->max('score');

                    // Define the average score threshold as half of the maximum possible score
                    $average_score_threshold = $max_possible_score / 2;

                    $top_learners_count = 0;
                    $average_learners_count = 0;
                    $struggle_learners_count = 0;
                    $total_students = $students->count();

                    foreach ($students as $student) {
                        if ($student->score > $average_score_threshold) {
                            $top_learners_count++;
                        } elseif ($student->score == $average_score_threshold) {
                            $average_learners_count++;
                        } else {
                            $struggle_learners_count++;
                        }
                    }

                    $top_learners_percentage = ($top_learners_count / $total_students) * 100;
                    $average_learners_percentage = ($average_learners_count / $total_students) * 100;
                    $struggle_learners_percentage = ($struggle_learners_count / $total_students) * 100;

                    $passed_percentage = $top_learners_percentage + $average_learners_percentage;

                    // Add the passed percentage to the passed_percentages array
                    $passed_percentages[] = $passed_percentage;

                    $results[] = [
                        'topic' => $topic,
                        'top_learners' => [
                            'count' => $top_learners_count,
                            'percentage' => $top_learners_percentage
                        ],
                        'average_learners' => [
                            'count' => $average_learners_count,
                            'percentage' => $average_learners_percentage
                        ],
                        'struggle_learners' => [
                            'count' => $struggle_learners_count,
                            'percentage' => $struggle_learners_percentage
                        ],
                        'passed' => [
                            'percentage' => $passed_percentage
                        ],
                        'failed' => [
                            'percentage' => $struggle_learners_percentage
                        ]
                    ];
                }

                return response()->json([
                    'topics' => $topics,
                    'passed_percentages' => $passed_percentages,
                    'results' => $results
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        ///

    }






    public function get_all_term()
    {
        return response()->json(Term::where('status', 'active')->orderBy('id', 'asc')->get(), 200);
    }

    public function getAllProgrammes($term_id)
    {
        $user_id = Auth::user()->id;
        $get_programmes = DB::table('subject_teachers as st')
            ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
            ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
            ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
            ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
            ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
            ->where('st.user_id', $user_id)
            ->where('sesst.term_id', $term_id)->distinct()
            ->select('pr.*', 'pr.id as prog_id')
            ->get();
        // dd($get_programmes);


        // $data =  Programme::all();
        return response()->json(['status' => true, 'data' => $get_programmes]);
    }

    public function getClassesOnly($programme_id)
    {
        $user_id = Auth::user()->id;
        $get_classess = DB::table('subject_teachers as st')
            ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
            ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
            ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
            ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
            ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
            ->join('classes as cl', 'cp.classes_id', '=', 'cl.id')
            ->where('st.user_id', $user_id)
            ->where('cp.programme_id', $programme_id)
            ->distinct()
            ->select('cl.id', 'cl.division_id', 'cl.name', 'pr.id as prog_id', 'cl.id as class_id')
            ->orderBy('cl.name')
            ->get();

        // $data =  Programme::all();
        return response()->json(['status' => true, 'data' => $get_classess]);
    }

    public function getProgrammeSubject($programme_id)
    {
        $user_id = Auth::user()->id;
        $get_subjects = DB::table('subject_teachers as st')
            ->join('subjects as sub', 'st.subject_id', '=', 'sub.id')
            ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
            ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
            ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
            ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
            ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
            ->join('classes as cl', 'cp.classes_id', '=', 'cl.id')
            ->where('st.user_id', $user_id)
            ->where('cp.programme_id', $programme_id)
            ->distinct()
            ->select('sub.*', 'pr.id as prog_id', 'cl.id as class_id', 'sub.id as sub_id')
            ->groupBy('sub.id')
            ->get();

        // dd($get_subjects);

        return response()->json(['status' => true, 'data' => $get_subjects]);
    }


    public function getClassSubject($class_id)
    {
        $user_id = Auth::user()->id;
        $get_subjects = DB::table('subject_teachers as st')
            ->join('subjects as sub', 'st.subject_id', '=', 'sub.id')
            ->join('session_terms as sesst', 'st.session_term_id', '=', 'sesst.id')
            ->join('class_schools as cs', 'st.class_school_id', '=', 'cs.id')
            ->join('class_descriptions as cd', 'cs.class_description_id', '=', 'cd.id')
            ->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
            ->join('programmes as pr', 'cp.programme_id', '=', 'pr.id')
            ->join('classes as cl', 'cp.classes_id', '=', 'cl.id')
            ->where('st.user_id', $user_id)
            ->where('cp.classes_id', $class_id)
            ->distinct()
            ->select('sub.*', 'pr.id as prog_id', 'cl.id as class_id', 'sub.id as sub_id')
            ->groupBy('sub.id')
            ->get();

        // dd($get_subjects);

        return response()->json(['status' => true, 'data' => $get_subjects]);
    }

    public function getSchemeOfWork(Request $request)
    {
        try {


            $class_prog_id = ClassProgramme::where([
                'classes_id' => $request->input('filters.classDescId'),
                'programme_id' => $request->input('filters.progId')
            ])->first()->id;
        } catch (\Exception $e) {
            return $e->getMessage();
        }

        $weeks = Week::get();
        foreach ($weeks as $key => $week) {
            $scheme = SchemeOfWork::where([
                'class_programme_id' => $class_prog_id,
                'term_id' => $request->input('filters.sessTermId'),
                'subject_id' => $request->input('filters.subjectId'),
                'week_id' => $week->id
            ]);

            // $week->quiz = count($scheme->get());
            $week->sub_topic_count = count($scheme->get());
            $week->topic_count = count($scheme->groupBy('topic_reference_id')->get());
            // Get the count of quizzes using the scheme_of_work_id field
            $quizCount = Quiz::whereIn('scheme_of_work_id', $scheme->pluck('id'))->count();
            $week->quiz_count = $quizCount;
        }
        return $weeks;
    }



    public function getTopic(Request $request)
    {
        // Retrieve parameters from the request
        $weekId = $request->input('weekId');
        $sessTermId = $request->input('sessTermId');
        $classDescId = $request->input('classDescId');
        $progId = $request->input('progId');
        $subjectId = $request->input('subjectId');

        $class_prog_id = ClassProgramme::where([
            'classes_id' => $classDescId,
            'programme_id' => $progId
        ])->first()->id;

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
    }
    public function showQuizReport(Request $request)
    {
        $weekId = $request->input('weekId');
        $sessTermId = $request->input('sessTermId');
        $classDescId = $request->input('classDescId');
        $progId = $request->input('progId');
        $subjectId = $request->input('subjectId');
        $topic_reference_id = $request->input('topic_reference_id');

        return Inertia::render(
            'DigitalClass/StudentLessonNote/Teacher/ShowQuizReport',
            [
                'weekId' =>  $weekId,
                'sessTermId' =>  $sessTermId,
                'classDescId' =>  $classDescId,
                'progId' =>  $progId,
                'subjectId' =>  $subjectId,
                'topic' =>  $topic_reference_id,
            ]
        );
    }

    public function get_quiz_assesment(Request $request, $weekId, $topic_reference_id)
    {
        $sessTermId = $request->input('sessTermId');
        $classDescId = $request->input('classDescId');
        $progId = $request->input('progId');
        $subjectId = $request->input('subjectId');

        $class_prog_id = ClassProgramme::where([
            'classes_id' => $classDescId,
            'programme_id' => $progId
        ])->first()->id;
        // dd($sessTermId); 
        $scheme = SchemeOfWork::where('class_programme_id', $class_prog_id)
            ->where('subject_id', $subjectId,)
            ->where('term_id', $sessTermId)
            ->where('week_id', $weekId)
            ->where('topic_reference_id', $topic_reference_id);
        $teacherQuizProps = Quiz::whereIn('scheme_of_work_id', $scheme->pluck('id')->toArray())
            ->with(['questions.style', 'questions.answer'])->get();
        // $teacherQuizProps->each(function ($quizProp) use ($scheme) {
        //     $quizProp->sub_topic = $scheme->pluck('subtopic')->toArray();
        // });
        $quizSubtopics = [];
        foreach ($teacherQuizProps as $quiz) {
            $scheme = $scheme->where('id', $quiz->scheme_of_work_id)->first();
            $quizSubtopics[$quiz->id] = $scheme ? $scheme->subtopic : null;
        }
        foreach ($teacherQuizProps as $quiz) {
            $quiz->subtopic = $quizSubtopics[$quiz->id];
        }
        // dd( $teacherQuizProps);
        return response()->json(['data' => $teacherQuizProps], 200);
        // return response()->json(['data' => $teacherQuizProps],200);
    }

    public function fetchWeekForTeacher(Request $request)
    {
        // $data = Week::join('scheme_of_works as sw', 'sw.week_id', '=', 'weeks.id')->get();
        // dd($data);
        // return $data;

        // Retrieve parameters from the request
        // $weekId = $weekId;
        $weekId = $request->input('weekId');
        $sessTermId = $request->input('sessTermId');
        $classDescId = $request->input('classDescId');
        $progId = $request->input('progId');
        $subjectId = $request->input('subjectId');

        $class_prog_id = ClassProgramme::where([
            'classes_id' => $classDescId,
            'programme_id' => $progId
        ])->first()->id;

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

        // dd($data);

        return $data;
    }
    public function analytic(Request $request)
    {
        return Inertia::render('DigitalClass/StudentLessonNote/Teacher/Analytic');
    }
}
