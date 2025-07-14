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
use App\Models\ReadingLessonNoteMode;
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


    // 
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
    public function fetch_analytic_concept_understand(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
            $progId = $request['filters']['progId'];
            $week_id = $request['filters']['weekId'];
            $subjectId = $request['filters']['subjectId'];
            $classDescId = $request['filters']['classDescId'];

            // Get the class school ID based on the provided filters
            $class_school_id = DB::table('subject_teachers as st')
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
                ->value('cs.id');

            // Check if there are any registrations for the given class school ID and session term ID
            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                // Retrieve data including question marks, correct answers, etc.
                $concept_understand = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', '=', 'qz.id')
                    ->join('quiz_questions as qq', 'qq.quiz_id', '=', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', '=', 'schm.id')
                    ->join('quiz_analytics as qa', 'qa.quiz_id', 'qz.id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->select(
                        'qz.id as quiz_id',
                        'schm.subtopic',
                        'qa.user_id',
                        'qa.category_type'
                    )
                    ->distinct()
                    ->get();

                if (!empty($week_id)) {
                    $concept_understand->where('qts.week_id', $week_id);
                }

                $subtopic_counts = [];

                // Loop through each item in $quiz_analytics
                foreach ($concept_understand as $item) {
                    $quiz_id = $item->quiz_id;
                    $subtopic = $item->subtopic;
                    $category_type = $item->category_type;

                    // Ensure the subtopic exists in the $subtopic_counts array
                    if (!isset($subtopic_counts[$subtopic])) {
                        $subtopic_counts[$subtopic] = [];
                    }

                    // Ensure the quiz_id exists in the subtopic array
                    if (!isset($subtopic_counts[$subtopic][$quiz_id])) {
                        $subtopic_counts[$subtopic][$quiz_id] = [
                            'top_learner' => 0,
                            'average_learner' => 0,
                            'struggle_learner' => 0,
                        ];
                    }

                    // Increment the respective learner type count
                    switch ($category_type) {
                        case 'top_learner':
                            $subtopic_counts[$subtopic][$quiz_id]['top_learner']++;
                            break;
                        case 'average_learner':
                            $subtopic_counts[$subtopic][$quiz_id]['average_learner']++;
                            break;
                        case 'struggle_learner':
                            $subtopic_counts[$subtopic][$quiz_id]['struggle_learner']++;
                            break;
                        default:
                            // Handle unexpected category types if needed
                            break;
                    }
                }

                // Initialize an array to store the final conceptual scores
                $concept_scores = [];

                // Define weights
                $weights = [
                    'top_learner' => 85,
                    'average_learner' => 59,
                    'struggle_learner' => 24,
                ];

                // Loop through each item in $indexed_counts to calculate percentages
                foreach ($subtopic_counts as $subtopic => $quizData) {
                    foreach ($quizData as $quiz_id => $learnerCounts) {
                        // Calculate total learners
                        $totalLearners = $learnerCounts['top_learner'] + $learnerCounts['average_learner'] + $learnerCounts['struggle_learner'];

                        // Calculate weighted score based on counts and weights
                        $weightedScore = (
                            $learnerCounts['top_learner'] * $weights['top_learner'] +
                            $learnerCounts['average_learner'] * $weights['average_learner'] +
                            $learnerCounts['struggle_learner'] * $weights['struggle_learner']
                        );

                        // Calculate conceptual understanding percentage
                        $percentage = ($weightedScore / ($totalLearners * 100)) * 100;

                        // Store the result in $concept_scores array
                        $concept_scores[] = [
                            'quiz_id' => $quiz_id,
                            'concept_score' => round($percentage, 2), // Rounded to 2 decimal places
                            'sub_topic_name' => $subtopic,
                        ];
                    }
                }

                // Calculate the overall average concept understanding percentage
                $totalConceptScore = array_sum(array_column($concept_scores, 'concept_score'));
                $totalSubtopics = count($concept_scores);
                $overallConceptUnderstanding = $totalSubtopics > 0 ? round($totalConceptScore / $totalSubtopics, 2) : 0;

                return response()->json([
                    'concept_scores' => $concept_scores,
                    'overall_concept_understanding' => $overallConceptUnderstanding
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetch_analytic_note_read_assessment_taken(Request $request)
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
                $scheme_of_work = DB::table('scheme_of_works as schm')
                    ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
                    ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
                    ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                    ->leftJoin('reading_lesson_note_modes as rn', function ($q) {
                        $q->on('rn.scheme_of_work_id', 'schm.id')
                            ->on('rn.lesson_note_id', 'ln.id');
                        // ->where('rn.reading_mode', 'Yes');
                    })
                    ->leftJoin('quizzes as qz', function ($q) {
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
                        DB::raw('count(DISTINCT rn.scheme_of_work_id) as note_read_count'),
                        DB::raw('count(DISTINCT qz.id) as taken_assessment')
                    )
                    ->where([
                        'schm.subject_id' => $subjectId,
                        'cs.id' => $registrations->class_school_id,
                        'schm.term_id' => $term_id
                    ])
                    ->groupBy('subj.id')
                    ->get();

                if (!empty($week_id)) {
                    $scheme_of_work->where('schm.week_id', $week_id);
                }

                return $scheme_of_work;
            }

            // return $scheme_of_work;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
        // Logic for fetching note read assessment taken data and calculating percentage of concept understanding


    }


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
                $top_learners = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', '=', 'qz.id')
                    ->join('quiz_questions as qq', 'qq.quiz_id', '=', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', '=', 'schm.id')
                    ->join('quiz_analytics as qa', 'qa.quiz_id', '=', 'qz.id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('qts.week_id', $week_id) // Assuming week_id is necessary
                    ->select(
                        'qz.id as quiz_id',
                        'schm.subtopic',
                        'qa.category_type',
                        'qa.user_id'
                    )
                    ->distinct()
                    ->get();

                // dd($top_learners);

                // Count top learners
                $topLearnersCount = $top_learners->where('category_type', 'top_learner')->count();

                // Count average learners
                $averageLearnersCount = $top_learners->where('category_type', 'average_learner')->count();

                // Count struggle learners
                $struggleLearnersCount = $top_learners->where('category_type', 'struggle_learner')->count();

                // Count total unique students
                $totalStudentsCount = $top_learners->pluck('user_id')->count();

                // dd($topLearnersCount, $averageLearnersCount, $struggleLearnersCount, $totalStudentsCount);
                // Initialize percentages
                $top_percentage = 0;
                $avg_percentage = 0;
                $struggle_percentage = 0;

                // Calculate percentages if totalStudentsCount is not zero
                if ($totalStudentsCount > 0) {
                    $top_percentage = ($topLearnersCount / $totalStudentsCount) * 100;
                    $avg_percentage = ($averageLearnersCount / $totalStudentsCount) * 100;
                    $struggle_percentage = ($struggleLearnersCount / $totalStudentsCount) * 100;
                }
                // dd($top_percentage, $avg_percentage, $struggle_percentage);


                return response()->json([
                    'top_percentage' => round($top_percentage, 2),
                    'avg_percentage' => round($avg_percentage, 2),
                    'struggle_percentage' => round($struggle_percentage, 2),
                    'total_students' => $totalStudentsCount,
                ]);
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

            // Get the class school ID based on the provided filters
            $class_school_id = DB::table('subject_teachers as st')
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
                ->value('cs.id');

            // Check if there are any registrations for the given class school ID and session term ID
            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                // Retrieve data including question marks, correct answers, etc.
                $concept_understand = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', '=', 'qz.id')
                    ->join('quiz_questions as qq', 'qq.quiz_id', '=', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', '=', 'schm.id')
                    ->join('quiz_analytics as qa', 'qa.quiz_id', 'qz.id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)

                    ->where('qts.week_id', $week_id) // Assuming week_id is necessary
                    ->select(
                        'qz.id as quiz_id',
                        'schm.subtopic',
                        'qa.user_id',
                        'qa.category_type'
                    )
                    // ->groupBy('qa.quiz_id')
                    ->distinct()
                    ->get();

                $subtopic_counts = [];

                // Loop through each item in $quiz_analytics
                foreach ($concept_understand as $item) {
                    $quiz_id = $item->quiz_id;
                    $subtopic = $item->subtopic;
                    $category_type = $item->category_type;

                    // Ensure the subtopic exists in the $subtopic_counts array
                    if (!isset($subtopic_counts[$subtopic])) {
                        $subtopic_counts[$subtopic] = [];
                    }

                    // Ensure the quiz_id exists in the subtopic array
                    if (!isset($subtopic_counts[$subtopic][$quiz_id])) {
                        $subtopic_counts[$subtopic][$quiz_id] = [
                            'top_learner' => 0,
                            'average_learner' => 0,
                            'struggle_learner' => 0,
                        ];
                    }

                    // Increment the respective learner type count
                    switch ($category_type) {
                        case 'top_learner':
                            $subtopic_counts[$subtopic][$quiz_id]['top_learner']++;
                            break;
                        case 'average_learner':
                            $subtopic_counts[$subtopic][$quiz_id]['average_learner']++;
                            break;
                        case 'struggle_learner':
                            $subtopic_counts[$subtopic][$quiz_id]['struggle_learner']++;
                            break;
                        default:
                            // Handle unexpected category types if needed
                            break;
                    }
                }

                // Initialize an array to store the final conceptual scores
                $concept_scores = [];

                // Define weights
                $weights = [
                    'top_learner' => 85,
                    'average_learner' => 59,
                    'struggle_learner' => 24,
                ];

                // Loop through each item in $indexed_counts to calculate percentages
                foreach ($subtopic_counts as $subtopic => $quizData) {
                    foreach ($quizData as $quiz_id => $learnerCounts) {
                        // Calculate total learners
                        $totalLearners = $learnerCounts['top_learner'] + $learnerCounts['average_learner'] + $learnerCounts['struggle_learner'];

                        // Calculate weighted score based on counts and weights
                        $weightedScore = (
                            $learnerCounts['top_learner'] * $weights['top_learner'] +
                            $learnerCounts['average_learner'] * $weights['average_learner'] +
                            $learnerCounts['struggle_learner'] * $weights['struggle_learner']
                        );

                        // Calculate conceptual understanding percentage
                        $percentage = ($weightedScore / ($totalLearners * 100)) * 100;

                        // Store the result in $concept_scores array
                        $concept_scores[] = [
                            'quiz_id' => $quiz_id,
                            'concept_score' => round($percentage, 2), // Rounded to 2 decimal places
                            'sub_topic_name' => $subtopic,
                        ];
                    }
                }

                return response()->json($concept_scores);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // for table data
    public function teacher_lesson_note_combined_concept_understand(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
            $progId = $request['filters']['progId'];
            $subjectId = $request['filters']['subjectId'];
            $classDescId = $request['filters']['classDescId'];

            // Get the class school ID based on the provided filters
            $class_school_id = DB::table('subject_teachers as st')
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
                ->value('cs.id');

            // Check if there are any registrations for the given class school ID and session term ID
            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                // Retrieve data for concept understanding
                $concept_understand = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', '=', 'qz.id')
                    ->join('quiz_questions as qq', 'qq.quiz_id', '=', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', '=', 'schm.id')
                    ->join('quiz_analytics as qa', 'qa.quiz_id', 'qz.id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->select(
                        'qz.id as quiz_id',
                        'schm.subtopic',
                        'qa.user_id',
                        'qa.category_type'
                    )
                    ->distinct()
                    ->get();

                $subtopic_counts = [];

                foreach ($concept_understand as $item) {
                    $quiz_id = $item->quiz_id;
                    $subtopic = $item->subtopic;
                    $category_type = $item->category_type;

                    if (!isset($subtopic_counts[$subtopic])) {
                        $subtopic_counts[$subtopic] = [
                            'top_learner' => 0,
                            'average_learner' => 0,
                            'struggle_learner' => 0,
                            'total_students' => 0,
                        ];
                    }

                    switch ($category_type) {
                        case 'top_learner':
                            $subtopic_counts[$subtopic]['top_learner']++;
                            break;
                        case 'average_learner':
                            $subtopic_counts[$subtopic]['average_learner']++;
                            break;
                        case 'struggle_learner':
                            $subtopic_counts[$subtopic]['struggle_learner']++;
                            break;
                        default:
                            break;
                    }

                    // Increment total students count for the subtopic
                    $subtopic_counts[$subtopic]['total_students']++;
                }

                // Calculate percentages for each subtopic
                $concept_scores = [];
                $weights = [
                    'top_learner' => 85,
                    'average_learner' => 59,
                    'struggle_learner' => 24,
                ];

                foreach ($subtopic_counts as $subtopic => $learnerCounts) {
                    $totalStudentsCount = $learnerCounts['total_students'];

                    // Calculate weighted score and percentages
                    $weightedScore = (
                        $learnerCounts['top_learner'] * $weights['top_learner'] +
                        $learnerCounts['average_learner'] * $weights['average_learner'] +
                        $learnerCounts['struggle_learner'] * $weights['struggle_learner']
                    );
                    $percentage = ($weightedScore / ($totalStudentsCount * 100)) * 100;

                    // Store results in $concept_scores array
                    $concept_scores[] = [
                        'subtopic' => $subtopic,
                        'top_learner_percentage' => round(($learnerCounts['top_learner'] / $totalStudentsCount) * 100, 2),
                        'average_learner_percentage' => round(($learnerCounts['average_learner'] / $totalStudentsCount) * 100, 2),
                        'struggle_learner_percentage' => round(($learnerCounts['struggle_learner'] / $totalStudentsCount) * 100, 2),
                        'concept_score' => round($percentage, 2),
                        'total_students' => $totalStudentsCount,
                    ];
                }

                return response()->json($concept_scores);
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
                $retention_rate_data = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', '=', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', '=', 'schm.id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('qts.quiz_type', 'weekly_quiz')
                    ->where('qts.week_id', $week_id)
                    ->select(
                        'qz.id as quiz_id',
                        'schm.subtopic',
                        'qts.user_id',
                        'qts.score',
                        'qts.total_expected_mark' // Assuming total_expected_mark is available in the quizzes table
                    )
                    ->groupBy('qz.id', 'schm.subtopic', 'qts.user_id', 'qts.score')
                    ->get();

                // Define weights as percentages
                $weights = [
                    'top_learner' => 70,        // High range
                    'average_learner' => 40,    // Medium range
                    'struggle_learner' => 0,    // Low range
                ];

                // Retrieve data
                $subtopic_counts = [];
                $total_counts = [
                    'top_learner' => 0,
                    'average_learner' => 0,
                    'struggle_learner' => 0,
                ];

                // Loop through each item in $retention_rate_data
                foreach ($retention_rate_data as $item) {
                    $quiz_id = $item->quiz_id;
                    $subtopic = $item->subtopic;
                    $score = $item->score;
                    $total_expected_mark = $item->total_expected_mark;

                    // Calculate score percentage
                    $score_percentage = ($score / $total_expected_mark) * 100;

                    // Classify learners based on their score percentages
                    if ($score_percentage >= $weights['top_learner']) {
                        $category_type = 'top_learner';
                    } elseif ($score_percentage >= $weights['average_learner']) {
                        $category_type = 'average_learner';
                    } else {
                        $category_type = 'struggle_learner';
                    }

                    // Ensure the subtopic exists in the $subtopic_counts array
                    if (!isset($subtopic_counts[$subtopic])) {
                        $subtopic_counts[$subtopic] = [
                            'top_learner' => 0,
                            'average_learner' => 0,
                            'struggle_learner' => 0,
                        ];
                    }

                    // Increment the respective learner type count
                    $subtopic_counts[$subtopic][$category_type]++;
                    $total_counts[$category_type]++;
                }

                // Calculate total learners across all subtopics
                $total_learners = array_sum($total_counts);

                // Calculate overall percentages
                $top_percentage = ($total_counts['top_learner'] / $total_learners) * 100;
                $avg_percentage = ($total_counts['average_learner'] / $total_learners) * 100;
                $struggle_percentage = ($total_counts['struggle_learner'] / $total_learners) * 100;

                // Initialize an array to store the final retention scores
                $retention_scores = [];

                // Loop through each item in $subtopic_counts to calculate retention rates
                foreach ($subtopic_counts as $subtopic => $learnerCounts) {
                    // Calculate total learners for each category
                    $total_learners_subtopic = array_sum($learnerCounts);

                    // Calculate weighted scores
                    $total_weighted_score = ($learnerCounts['top_learner'] * $weights['top_learner']) +
                        ($learnerCounts['average_learner'] * $weights['average_learner']) +
                        ($learnerCounts['struggle_learner'] * $weights['struggle_learner']);

                    // Calculate retention rate percentage
                    $retention_rate_percentage = ($total_weighted_score / $total_learners_subtopic);

                    // Store the result in $retention_scores array
                    $retention_scores[] = [
                        'subtopic' => $subtopic,
                        'retention_rate' => round($retention_rate_percentage, 2), // Rounded to 2 decimal places
                    ];
                }

                return response()->json([
                    'retention_scores' => $retention_scores,
                    'overall_top_percentage' => round($top_percentage, 2),
                    'overall_avg_percentage' => round($avg_percentage, 2),
                    'overall_struggle_percentage' => round($struggle_percentage, 2),
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // 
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
                $retention_rate_data = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', '=', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', '=', 'schm.id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('qts.quiz_type', 'weekly_quiz')
                    ->where('qts.week_id', $week_id)
                    ->select(
                        'qz.id as quiz_id',
                        'schm.subtopic',
                        'qts.user_id',
                        'qts.score',
                        'qts.total_expected_mark' // Assuming total_expected_mark is available in the quizzes table
                    )
                    ->groupBy('qz.id', 'schm.subtopic', 'qts.user_id', 'qts.score')
                    ->get();


                // Define weights as percentages
                $weights = [
                    // 'top_learner' => 70,        // High range
                    // 'average_learner' => 40,    // Medium range
                    // 'struggle_learner' => 0,    // Low range
                    'top_learner' => 85,
                    'average_learner' => 59,
                    'struggle_learner' => 24,
                ];

                // Retrieve data
                $subtopic_counts = [];

                // Loop through each item in $retention_rate_data
                foreach ($retention_rate_data as $item) {
                    $quiz_id = $item->quiz_id;
                    $subtopic = $item->subtopic;
                    $score = $item->score;
                    $total_expected_mark = $item->total_expected_mark;

                    // Calculate score percentage
                    $score_percentage = ($score / $total_expected_mark) * 100;

                    // Classify learners based on their score percentages
                    if ($score_percentage >= $weights['top_learner']) {
                        $category_type = 'top_learner';
                    } elseif ($score_percentage >= $weights['average_learner']) {
                        $category_type = 'average_learner';
                    } else {
                        $category_type = 'struggle_learner';
                    }

                    // Ensure the subtopic exists in the $subtopic_counts array
                    if (!isset($subtopic_counts[$subtopic])) {
                        $subtopic_counts[$subtopic] = [
                            'top_learner' => 0,
                            'average_learner' => 0,
                            'struggle_learner' => 0,
                        ];
                    }

                    // Increment the respective learner type count
                    $subtopic_counts[$subtopic][$category_type]++;
                }

                // Initialize an array to store the final retention scores
                $retention_scores = [];

                // Loop through each item in $subtopic_counts to calculate retention rates
                foreach ($subtopic_counts as $subtopic => $learnerCounts) {
                    // Calculate total learners for each category
                    $total_learners = $learnerCounts['top_learner'] + $learnerCounts['average_learner'] + $learnerCounts['struggle_learner'];

                    // Calculate weighted scores
                    $total_weighted_score = ($learnerCounts['top_learner'] * $weights['top_learner']) +
                        ($learnerCounts['average_learner'] * $weights['average_learner']) +
                        ($learnerCounts['struggle_learner'] * $weights['struggle_learner']);

                    // Calculate retention rate percentage
                    $retention_rate_percentage = ($total_weighted_score / $total_learners);

                    // Store the result in $retention_scores array
                    $retention_scores[] = [
                        'subtopic' => $subtopic,
                        'retention_rate' => round($retention_rate_percentage, 2), // Rounded to 2 decimal places
                    ];
                }

                return response()->json($retention_scores);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function teacher_lesson_note_combined_retention_rate(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
            $progId = $request['filters']['progId'];
            $week_id = $request['filters']['weekId'];
            $subjectId = $request['filters']['subjectId'];
            $classDescId = $request['filters']['classDescId'];

            // Get the class school ID based on the provided filters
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

            // Check if there are any registrations for the given class school ID and session term ID
            $registrations = DB::table('registrations')
                ->where(['class_school_id' => $get_classess->class_school_id, 'session_term_id' => $active_session_term->id])
                ->first();

            if ($registrations) {
                // Retrieve quiz scores data for the specified filters
                $retention_rate_data = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', '=', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', '=', 'schm.id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('qts.quiz_type', 'weekly_quiz')
                    ->where('qts.week_id', $week_id)
                    ->select(
                        'qz.id as quiz_id',
                        'schm.subtopic',
                        'qts.user_id',
                        'qts.score',
                        'qts.total_expected_mark'
                    )
                    ->groupBy('qz.id', 'schm.subtopic', 'qts.user_id', 'qts.score', 'qts.total_expected_mark')
                    ->get();
                // dd($retention_rate_data);

                // Define weights based on median ranges (0-39, 40-69, 70-100)
                $weights = [
                    // 'top_learner' => 70,        // High range
                    // 'average_learner' => 40,    // Medium range
                    // 'struggle_learner' => 0,    // Low range

                    'top_learner' => 85,
                    'average_learner' => 59,
                    'struggle_learner' => 24,
                ];

                // Initialize array to store subtopic scores
                $subtopic_scores = [];

                // Loop through each quiz result to classify learners and calculate counts
                foreach ($retention_rate_data as $item) {
                    $subtopic = $item->subtopic;
                    $score = $item->score;
                    $total_expected_mark = $item->total_expected_mark;

                    // Calculate score percentage
                    $score_percentage = ($total_expected_mark > 0) ? ($score / $total_expected_mark) * 100 : 0;

                    // Initialize subtopic if not already initialized
                    if (!isset($subtopic_scores[$subtopic])) {
                        $subtopic_scores[$subtopic] = [
                            'learner_count' => 0,
                            'top_learner_count' => 0,
                            'average_learner_count' => 0,
                            'struggle_learner_count' => 0,
                        ];
                    }

                    // Increment total learner count for the subtopic
                    $subtopic_scores[$subtopic]['learner_count']++;

                    // Classify learner based on score percentage and median ranges
                    if ($score_percentage >= $weights['top_learner']) {
                        $subtopic_scores[$subtopic]['top_learner_count']++;
                    } elseif ($score_percentage >= $weights['average_learner']) {
                        $subtopic_scores[$subtopic]['average_learner_count']++;
                    } else {
                        $subtopic_scores[$subtopic]['struggle_learner_count']++;
                    }
                }

                // Calculate retention rates and percentages for each subtopic
                $retention_scores = [];
                foreach ($subtopic_scores as $subtopic => $scores) {
                    $total_learners_subtopic = $scores['learner_count'];

                    // Calculate weighted score
                    $total_weighted_score = ($scores['top_learner_count'] * $weights['top_learner']) +
                        ($scores['average_learner_count'] * $weights['average_learner']) +
                        ($scores['struggle_learner_count'] * $weights['struggle_learner']);

                    // Calculate retention rate percentage (handle division by zero)
                    $retention_rate_percentage = ($total_learners_subtopic > 0) ?
                        ($total_weighted_score / $total_learners_subtopic) : 0;

                    // Calculate percentages for each learner type within the subtopic
                    $top_percentage_subtopic = ($total_learners_subtopic > 0) ?
                        ($scores['top_learner_count'] / $total_learners_subtopic) * 100 : 0;
                    $avg_percentage_subtopic = ($total_learners_subtopic > 0) ?
                        ($scores['average_learner_count'] / $total_learners_subtopic) * 100 : 0;
                    $struggle_percentage_subtopic = ($total_learners_subtopic > 0) ?
                        ($scores['struggle_learner_count'] / $total_learners_subtopic) * 100 : 0;

                    // Store the result in $retention_scores array
                    $retention_scores[] = [
                        'content' => $subtopic,
                        'retention_rate' => round($retention_rate_percentage, 2),
                        'top_learners' => round($top_percentage_subtopic, 2),
                        'average_learners' => round($avg_percentage_subtopic, 2),
                        'struggle_learners' => round($struggle_percentage_subtopic, 2),
                    ];
                }

                // Return JSON response with retention scores for each subtopic
                return response()->json([
                    'retention_scores' => $retention_scores,
                ]);
            } else {
                // Handle case where there are no registrations found
                return response()->json(['error' => 'No registrations found for the given filters.'], 404);
            }
        } catch (\Exception $e) {
            // Handle any exceptions and return error response
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetch_analytic_retention_rate(Request $request)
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
                $retention_rate_data = DB::table('quiz_total_scores as qts')
                    ->join('quizzes as qz', 'qts.quiz_id', '=', 'qz.id')
                    ->join('scheme_of_works as schm', 'qz.scheme_of_work_id', '=', 'schm.id')
                    ->where('schm.subject_id', $subjectId)
                    ->where('schm.term_id', $term_id)
                    ->where('qts.quiz_type', 'weekly_quiz')
                    // ->where('qts.week_id', $week_id)
                    ->select(
                        'qz.id as quiz_id',
                        'schm.subtopic',
                        'qts.user_id',
                        'qts.score',
                        'qts.total_expected_mark' // Assuming total_expected_mark is available in the quizzes table
                    )
                    ->groupBy('qz.id', 'schm.subtopic', 'qts.user_id', 'qts.score')
                    ->get();

                if (!empty($week_id)) {
                    $retention_rate_data->where('qts.week_id', $week_id);
                }
                // Define weights as percentages
                $weights = [
                    'top_learner' => 85,
                    'average_learner' => 59,
                    'struggle_learner' => 24,
                ];

                // Retrieve data
                $subtopic_counts = [];

                // Loop through each item in $retention_rate_data
                foreach ($retention_rate_data as $item) {
                    $quiz_id = $item->quiz_id;
                    $subtopic = $item->subtopic;
                    $score = $item->score;
                    $total_expected_mark = $item->total_expected_mark;

                    // Calculate score percentage
                    $score_percentage = ($score / $total_expected_mark) * 100;

                    // Classify learners based on their score percentages
                    if ($score_percentage >= $weights['top_learner']) {
                        $category_type = 'top_learner';
                    } elseif ($score_percentage >= $weights['average_learner']) {
                        $category_type = 'average_learner';
                    } else {
                        $category_type = 'struggle_learner';
                    }

                    // Ensure the subtopic exists in the $subtopic_counts array
                    if (!isset($subtopic_counts[$subtopic])) {
                        $subtopic_counts[$subtopic] = [
                            'top_learner' => 0,
                            'average_learner' => 0,
                            'struggle_learner' => 0,
                        ];
                    }

                    // Increment the respective learner type count
                    $subtopic_counts[$subtopic][$category_type]++;
                }

                // Initialize an array to store the final retention scores
                $retention_scores = [];

                // Loop through each item in $subtopic_counts to calculate retention rates
                foreach ($subtopic_counts as $subtopic => $learnerCounts) {
                    // Calculate total learners for each category
                    $total_learners = $learnerCounts['top_learner'] + $learnerCounts['average_learner'] + $learnerCounts['struggle_learner'];

                    // Calculate weighted scores
                    $total_weighted_score = ($learnerCounts['top_learner'] * $weights['top_learner']) +
                        ($learnerCounts['average_learner'] * $weights['average_learner']) +
                        ($learnerCounts['struggle_learner'] * $weights['struggle_learner']);

                    // Calculate retention rate percentage
                    $retention_rate_percentage = ($total_weighted_score / $total_learners);

                    // Store the result in $retention_scores array
                    $retention_scores[] = [
                        'subtopic' => $subtopic,
                        'retention_rate' => round($retention_rate_percentage, 2), // Rounded to 2 decimal places
                    ];
                }

                // Calculate the overall average retention rate
                $totalRetentionRate = array_sum(array_column($retention_scores, 'retention_rate'));
                $totalSubtopics = count($retention_scores);
                $overallRetentionRate = $totalSubtopics > 0 ? round($totalRetentionRate / $totalSubtopics, 2) : 0;

                return response()->json([
                    'retention_scores' => $retention_scores,
                    'overall_retention_rate' => $overallRetentionRate
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function lesson_note_mode_fetch(Request $request)
    {
        $user_id = Auth::user()->id;
        $active_session_term = getActiveSessionTerm();
        $term_id = $active_session_term->term_id ?? $request['filters']['sessTermId'];
        $progId = $request['filters']['progId'];
        $week_id = $request['filters']['weekId'];
        $subjectId = $request['filters']['subjectId'];
        $classDescId = $request['filters']['classDescId'];

        // Get class information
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
            ->select('cs.id as class_school_id', 'cp.id as class_prog_id')
            ->first();

        // Construct the base query
        $query = ReadingLessonNoteMode::join('scheme_of_works as schm', 'schm.id', '=', 'reading_lesson_note_modes.scheme_of_work_id')
            ->where('schm.class_programme_id', $get_classess->class_prog_id)
            ->where('schm.subject_id', $subjectId)
            ->where('schm.term_id', $term_id);

        if (!empty($week_id)) {
            $query->where('schm.week_id', $week_id);
        }

        // Get total distinct student count
        $totalCount = $query->distinct('reading_lesson_note_modes.user_id')->count('reading_lesson_note_modes.user_id');

        // Get count of distinct students who read ahead of the lesson note
        $readAheadCount = clone $query;
        $readAheadCount = $readAheadCount->where('reading_lesson_note_modes.reading_mode', 'Yes')
            ->distinct('reading_lesson_note_modes.user_id')
            ->count('reading_lesson_note_modes.user_id');

        // Get count of distinct students who read after the lesson note
        $readAfterCount = clone $query;
        $readAfterCount = $readAfterCount->where('reading_lesson_note_modes.reading_mode', 'No')
            ->distinct('reading_lesson_note_modes.user_id')
            ->count('reading_lesson_note_modes.user_id');

        // Calculate percentages
        $percentage_ahead_of_class = $totalCount > 0 ? ($readAheadCount / $totalCount) * 100 : 0;
        $percentage_after_of_class = $totalCount > 0 ? ($readAfterCount / $totalCount) * 100 : 0;

        return response()->json([
            'percentage_ahead_of_class' => round($percentage_ahead_of_class, 2),
            'percentage_after_of_class' => round($percentage_after_of_class, 2),
        ]);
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
