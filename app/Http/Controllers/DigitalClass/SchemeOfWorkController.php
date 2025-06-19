<?php

namespace App\Http\Controllers\DigitalClass;

use Inertia\Inertia;
use App\Models\SchemeOfWork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\ClassProgramme;
use App\Models\LessonNote;
use App\Models\SessionTerm;
use App\Models\UploadedContent;
use App\Models\Week;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;


class SchemeOfWorkController extends Controller
{



    public function index()
    {

        return Inertia::render('DigitalClass/SchemeOfWork/Index');
    }

    public function getSchemeOfWork(Request $request)
    {
        try{
            
        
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
            ->select('weeks.id as wk_id', 'weeks.week_name', 'scheme_of_works.*','scheme_of_works.id')
            ->orderBy('weeks.id')
            ->orderBy('topic_reference_id')
            ->get();
		foreach ($scheme as $s) {
			$lessonNotes = LessonNote::where(['scheme_of_work_id' => $s->id, 'new_upload' => 'true'])->first();

			if ($lessonNotes) {
				$s->lesson_note_upload = 'true';
			}else{
				$s->lesson_note_upload = 'false';
			}
		}
		}catch(\Exception $e){
		    return $e->getMessage();
		}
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

    public function downloadSchemeOfWorkCsv(Request $request)
    {
        try {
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
                ->join('subjects', 'scheme_of_works.subject_id', '=', 'subjects.id')
                ->join('class_programmes', 'scheme_of_works.class_programme_id', '=', 'class_programmes.id')
                ->join('classes', 'class_programmes.classes_id', '=', 'classes.id')
                ->join('programmes', 'class_programmes.programme_id', '=', 'programmes.id')
                ->join('terms', 'scheme_of_works.term_id', '=', 'terms.id')
                ->select(
                    'subjects.subject_name',
                    'classes.name as class_name',
                    'programmes.name as program_name',
                    'terms.term_name',
                    'weeks.week_name',
                    'scheme_of_works.topic',
                    'scheme_of_works.subtopic',
                    'scheme_of_works.topic_reference_id',
                    'scheme_of_works.learning_objective',
                    'scheme_of_works.teacher_activity',
                    'scheme_of_works.learner_activity',
                    'scheme_of_works.starter',
                    'scheme_of_works.practical_approach',
                    'scheme_of_works.evaluation',
                    'scheme_of_works.instructional_resources',
                    'scheme_of_works.teaching_note',
                )
                ->orderBy('weeks.id')
                ->orderBy('scheme_of_works.topic_reference_id')
                ->get();



            $first = $scheme->first();
            $termName = Str::slug($first->term_name);
            $subjectName = Str::slug($first->subject_name);
            $className = Str::slug($first->class_name);
            $fileName = "{$termName}_{$subjectName}_{$className}_scheme.csv";

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            ];

            $callback = function () use ($scheme) {
                $file = fopen('php://output', 'w');
                fputcsv($file, [
                    'Subject Name',
                    'Class Name',
                    'Program Name',
                    'Term name',
                    'Week Name',
                    'Topic',
                    'Subtopic',
                    'Learner Objective',
                    'Teacher Activity',
                    'Learner Activity',
                    'Topic Reference ID',
                    'Starter',
                    'Practical Approach',
                    'Evaluation',
                    'Instructional Resources',
                    'Teaching Note'
                ]);

                foreach ($scheme as $row) {
                    fputcsv($file, [
                        $row->subject_name,
                        $row->class_name,
                        $row->program_name,
                        $row->term_name,
                        $row->week_name,
                        $row->topic,
                        $row->subtopic,
                        $row->learning_objective,
                        $row->teacher_activity,
                        $row->learner_activity,
                        $row->topic_reference_id,
                        $row->starter,
                        $row->practical_approach,
                        $row->evaluation,
                        $row->instructional_resources,
                        $row->teaching_note
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }




    public function updateSchemeofWork(Request $request)
    {
        $class_prog_id = ClassProgramme::where([
            'classes_id' => $request->input('filters.classDescId'),
            'programme_id' => $request->input('filters.progId')
        ])->first()->id;

        $topic_reference_id = $request->input('schemes.topic_reference_id');
        $week_id = $request->input('schemes.wk_id');
        $id = $request->input('schemes.id');

        SchemeOfWork::where([
            'subject_id' => $request->input('filters.subjectId'),
            'class_programme_id' => $class_prog_id,
            'term_id' => $request->input('filters.sessTermId'),
            'week_id' => $week_id
        ])->where(['topic_reference_id' => $topic_reference_id, 'id' => $id])
            ->update([
                'period' => $request->input('schemes.period'),
                'topic' => $request->input('schemes.topic'),
                'subtopic' => $request->input('schemes')['subtopic'],
                'starter' => $request->input('schemes')['starter'] ?? NULL,
                'learning_objective' => $request->input('schemes')['learning_objective'] ?? NULL,
                'teacher_activity' => $request->input('schemes')['teacher_activity'] ?? NULL,
                'learner_activity' => $request->input('schemes')['learner_activity'] ?? NULL,
                'practical_approach' => $request->input('schemes')['practical_approach'] ?? NULL,
                'evaluation' => $request->input('schemes')['evaluation'] ?? NULL,
                'instructional_resources' => $request->input('schemes')['instructional_resources'] ?? NULL,
                'teaching_note' => $request->input('schemes')['teaching_note'] ?? NULL,
                'resource_links' => $request->input('schemes')['resource_links'] ?? NULL,
            ]);

        return response()->json(['status' => true, 'message' => "Scheme Of Work Updated"]);
    }

    public function update_scheme_topic(Request $request)
    {



        $class_prog_id = ClassProgramme::where([
            'classes_id' => $request->input('filters.classDescId'),
            'programme_id' => $request->input('filters.progId')
        ])->first()->id;


        $update_scheme_topic = SchemeOfWork::where([

            'topic_reference_id' => $request->input('schemes.topic_reference_id'),

        ])->update([
            'term_id' => $request->input('filters.sessTermId'),
            'class_programme_id' => $class_prog_id,
            'week_id' => $request->input('schemes.week_id'),
            'topic' => $request->input('schemes.topic')
        ]);

        return response()->json(['status' => true, 'message' => "Topic Updated"]);
    }


    public function add_scheme(Request $request)
    {
        // dd($request->all());
        $topicReferenceIds = []; // Array to store topic reference IDs

        foreach ($request->data as $key => $value) {
            $class_prog_id = ClassProgramme::where([
                'classes_id' => $request->input('filters.classDescId'),
                'programme_id' => $request->input('filters.progId')
            ])->first()->id;

            $topic = $value['topic'];

            // Generate a topic_reference_id if it doesn't exist for the current topic
            if (!isset($topicReferenceIds[$topic])) {
                $digits = str_pad(rand(0, 99), 2, '0', STR_PAD_LEFT); // Generate random 2-digit number
                $alphabets = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2); // Generate random 2 alphabets
                $topicReferenceIds[$topic] = $digits . $alphabets;
            }

            $topic_reference_id = $topicReferenceIds[$topic]; // Get the topic_reference_id for the current topic


            foreach ($value['subdata'] as  $d) {
                $scheme = SchemeOfWork::Create(array(
                    'subject_id' => $request->input('filters')['subjectId'],
                    'class_programme_id' => $class_prog_id,
                    'term_id' => $request->input('filters.sessTermId'),
                    'week_id' => $request->input('data.0.week'),
                    'period' => $request->input('data.0.period'),
                    'topic' => $topic,
                    'subtopic' => $d['subtopic'],
                    'resource_links' => $d['resource_link'] ?? NULL,
                    'starter' => $d['starter'] ?? NULL,
                    'learning_objective' => $d['learning_objectives'] ?? NULL,
                    'teacher_activity' => $d['teachers_activity'] ?? NULL,
                    'learner_activity' => $d['learners_activity'] ?? NULL,
                    'practical_approach' => $d['practical_approach'] ?? NULL,
                    'evaluation' => $d['evaluation_assessment'] ?? NULL,
                    'instructional_resources' => $d['instructional_resources'] ?? NULL,
                    'teaching_note' => $d['teaching_note'] ?? NULL,
                    'topic_reference_id' => $topic_reference_id
                ));
            }
        }
    }


    public function add_more_subtopic(Request $request)
    {

        $topicReferenceIds = []; // Array to store topic reference IDs

        foreach ($request->data as $key => $value) {
            $class_prog_id = ClassProgramme::where([
                'classes_id' => $request->input('filters.classDescId'),
                'programme_id' => $request->input('filters.progId')
            ])->first()->id;

            $topic = $value['topic'];

            $get_topic_reference_id = SchemeOfWork::where('topic', $topic = $value['topic'])
                ->select('topic_reference_id')
                ->first();


            $topicReferenceId = $get_topic_reference_id->topic_reference_id;
            // dd($topicReferenceId);

            foreach ($value['subdata'] as  $d) {
                $scheme = SchemeOfWork::Create(array(
                    'subject_id' => $request->input('filters')['subjectId'],
                    'class_programme_id' => $class_prog_id,
                    'term_id' => $request->input('filters.sessTermId'),
                    'week_id' => $request->input('data.0.week'),
                    'period' => $request->input('data.0.period'),
                    'topic' => $topic,
                    'subtopic' => $d['subtopic'],
                    'resource_links' => $d['resource_link'] ?? NULL,
                    'starter' => $d['starter'] ?? NULL,
                    'learning_objective' => $d['learning_objectives'] ?? NULL,
                    'teacher_activity' => $d['teachers_activity'] ?? NULL,
                    'learner_activity' => $d['learners_activity'] ?? NULL,
                    'practical_approach' => $d['practical_approach'] ?? NULL,
                    'evaluation' => $d['evaluation_assessment'] ?? NULL,
                    'instructional_resources' => $d['instructional_resources'] ?? NULL,
                    'teaching_note' => $d['teaching_note'] ?? NULL,
                    'topic_reference_id' => $topicReferenceId,
                ));
            }
        }
    }

    public function get_weeks(Request $request)
    {


        $scheme_of_work_weeks = Week::all();

        return $scheme_of_work_weeks;
    }

    public function delete_subtopic(Request $request)
    {

        $subtopic_id = $request->id;
        $topic_ref_id = $request->topic_ref_id;
        $deleteScheme = SchemeOfWork::where([
            'id' => $subtopic_id,
            'topic_reference_id' => $topic_ref_id
        ])->delete();
    }

    public function delete_topic(Request $request)
    {
        $topic_ref_id = $request->topic_ref_id;
        $deleteScheme = SchemeOfWork::where([
            'topic_reference_id' => $topic_ref_id
        ])->delete();

        if ($deleteScheme) {
            return response()->json(['message' => 'Entries deleted successfully'], 200);
        } else {
            return response()->json(['message' => 'No matching entries found'], 404);
        }
    }

	public function delete_lesson_note(Request $request)
    {
        $scheme_of_work_id = $request->scheme_of_work_id;
        $deleteScheme = LessonNote::where([
            'scheme_of_work_id' => $scheme_of_work_id
        ])->delete();

        if ($deleteScheme) {
            return response()->json(['message' => 'Entries deleted successfully'], 200);
        } else {
            return response()->json(['message' => 'No matching entries found'], 404);
        }
    }

    public  function get_content_for_scheme($scheme_id)
    {
        // dd($scheme_id);
        $content_scheme = UploadedContent::where('scheme_of_work_id', $scheme_id)->first();
        return response()->json(['data' =>  $content_scheme], 200);
    }

    public  function update_scheme_set_topic(Request $request)
    {
        // dd($request);
        $scheme = SchemeOfWork::where('id', $request->schemes["id"])->update([
            'subject_id' => $request->schemes["subject_id"],
            'class_programme_id' => $request->schemes["class_programme_id"],
            'term_id' => $request->schemes["term_id"],
            'week_id' => $request->schemes["week_id"],
            // 'period' => $request->input('data.0.period'),
            'topic' => $request->schemes["topic"],
            'subtopic' => $request->schemes["subtopic"],
            'resource_links' => $request->schemes["resource_links"],
            'starter' => $request->schemes["starter"],
            'learning_objective' => $request->schemes["learning_objective"],
            'teacher_activity' => $request->schemes["teacher_activity"],
            'learner_activity' => $request->schemes["learner_activity"],
            'practical_approach' => $request->schemes["practical_approach"],
            'evaluation' => $request->schemes["evaluation"],
            'instructional_resources' => $request->schemes["instructional_resources"],
            'teaching_note' => $request->schemes["teaching_note"],
            'topic_reference_id' => $request->schemes["topic_reference_id"]
        ]);
        if ($scheme) return response()->json(['message' => 'Topic Updated Successfully'], 200);
    }
}
