<?php

namespace App\Http\Controllers\DigitalContent;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DigitalClass\LessonNoteController;
use App\Models\DigitalContentUploadMapping;
use App\Models\LessonNote;
use App\Models\SchemeOfWork;
use App\Models\UploadedContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;


class UploadReportController extends Controller
{
    //   capture review index
    public function capture_index()
    {
        return Inertia::render('DigitalContent/UploadReport/Index');
    }

    public function report_analytics()
    {

        return Inertia::render('DigitalContent/UploadReport/ReportAnalytics');
    }

    public function fetch_upload_scheme(Request $request)
    {
        $uploaded_content = DB::table('scheme_of_works')
            ->join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
            ->leftJoin('uploaded_contents as upc', 'upc.scheme_of_work_id', 'scheme_of_works.id')
            ->join('weeks', 'weeks.id', 'scheme_of_works.week_id')
            ->where([
                'scheme_of_works.subject_id' => $request->subjectId,
                'cp.classes_id' => $request->classId, 'scheme_of_works.term_id' => $request->termId
            ])
            ->select(
                'scheme_of_works.*',
                'scheme_of_works.id as scheme_id',
                'upc.*',
                'upc.id as upload_id',
                'weeks.week_name'
            )
            ->orderBy('scheme_of_works.week_id', 'asc')
            ->get();

        return $uploaded_content;
    }



    public function fetch_content_mappings(Request $request)
    {

        $content_creator = DigitalContentUploadMapping::where([
            'subject_id' => $request->subjectId, 'class_id' => $request->classId, 'user_type' => 'content_creator'
        ])
            ->first();

        $coordinator = DigitalContentUploadMapping::where([
            'subject_id' => $request->subjectId, 'user_type' => 'coordinator'
        ])
            ->first();
        $reviewer = DigitalContentUploadMapping::where([
            'subject_id' => $request->subjectId, 'user_type' => 'reviewer'
        ])
            ->first();

        $data = [
            'contentCreator' =>  $content_creator,
            'coordinator' => $coordinator,
            'reviewer' => $reviewer
        ];


        return $data;
    }

    public function upload_content_for_subtopic(Request $request)
    {
        $scheme_of_work = SchemeOfWork::where(['id' => $request->schemeId])->first();
        if (is_null($scheme_of_work)) {
            return response()->json(['message' => 'Content cannot be uploaded,scheme of work is not set'], 500);
        }
        $existing_upload = UploadedContent::where('scheme_of_work_id', $request->input('schemeId'))->first();
        $lesson_note_class = new LessonNoteController();

        if (!is_null($existing_upload)) {
            $this->removeContent($existing_upload->content);
            $textFile = $lesson_note_class->uploadContent($request->input('textData'));
            $existing_upload->content = $textFile;
            $existing_upload->save();
            if($existing_upload) return response()->json(['message' => 'Content reuploaded successfully'], 200);
        } else {

            if ($request->input('textData') != "") {
                $request->validate([
                    'textData' => 'required ',
                ]);

                $textFile = $lesson_note_class->uploadContent($request->input('textData'));

                $new_content = UploadedContent::create([
                    'scheme_of_work_id' => $request->input('schemeId'),
                    'content' => $textFile
                ]);
            }
        }


        return response()->json(['message' => 'Content uploaded successfully'], 200);
    }

    public function review_content(Request $request)
    {
        DB::beginTransaction();
        $lesson_note_content_array = [];
        $uploaded_content = UploadedContent::where('id', $request->contentId)->first();
        $lesson_note = LessonNote::where('scheme_of_work_id', $request->schemeId)->first();
        $lesson_note_content_array[] = $uploaded_content->content;

        if ($request->type == 'coordinator') {
            $uploaded_content->coordinator_review_status = $request->status;
        }

        if ($request->type == 'reviewer') {
            $uploaded_content->reviewer_review_status = $request->status;
            if ($lesson_note && $request->status == 'approved') {
                $lesson_note->content = json_encode($lesson_note_content_array);
                $lesson_note->save();
            } else {
                if ($request->status == 'approved') {
                    LessonNote::create([
                        'scheme_of_work_id' => $request->schemeId,
                        'content' => json_encode($lesson_note_content_array),
                        'status' => 'active'
                    ]);
                }
            }
        }

        $uploaded_content->save();
        DB::commit();

        return true;
    }

    public function fetch_upload_analytics(Request $request)
    {


        $class_id = $request->classId;
        $division_id = $request->divisionId;
        $term_id = $request->termId;
        $subject_id = $request->subjectId;

        $selects = array(
            "COUNT(scheme_of_works.id) as total_content",
            "COUNT(upc.content) as total_uploaded",
            "SUM(upc.coordinator_review_status = 'approved') as total_cordinator_approval",
            "SUM(upc.reviewer_review_status = 'approved') as total_reviewer_approval"
        );

        $uploaded_content = DB::table('scheme_of_works')
            ->join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
            ->leftJoin('uploaded_contents as upc', 'upc.scheme_of_work_id', 'scheme_of_works.id')
            ->where([
                'scheme_of_works.subject_id' => $subject_id,
                'cp.classes_id' => $class_id, 'scheme_of_works.term_id' => $term_id
            ])
            ->selectRaw(implode(',', $selects))
            ->get();

        return $uploaded_content;
    }

    public function fetch_upload_analytics_without_subject(Request $request)
    {



        $class_id = $request->classId;
        $division_id = $request->divisionId;
        $term_id = $request->termId;
        $subject_id = $request->subjectId;

        if (!$class_id && !$division_id) {

            $selects = array(
                "COUNT(scheme_of_works.id) as total_content",
                "COUNT(upc.content) as total_uploaded",
                "SUM(upc.coordinator_review_status = 'approved') as total_cordinator_approval",
                "SUM(upc.reviewer_review_status = 'approved') as total_reviewer_approval"
            );

            $uploaded_content = DB::table('scheme_of_works')
                ->join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
                ->leftJoin('uploaded_contents as upc', 'upc.scheme_of_work_id', 'scheme_of_works.id')
                ->where([

                    'scheme_of_works.term_id' => $term_id
                ])
                ->selectRaw(implode(',', $selects))
                ->get();

            return response()->json(['full_data' => $uploaded_content]);
        } else {

            $selects = array(
                "COUNT(scheme_of_works.id) as total_content",
                "COUNT(upc.content) as total_uploaded",
                "SUM(upc.coordinator_review_status = 'approved') as total_cordinator_approval",
                "SUM(upc.reviewer_review_status = 'approved') as total_reviewer_approval"
            );

            $uploaded_content = DB::table('scheme_of_works')
                ->join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
                ->leftJoin('uploaded_contents as upc', 'upc.scheme_of_work_id', 'scheme_of_works.id')
                ->where([

                    'cp.classes_id' => $class_id, 'scheme_of_works.term_id' => $term_id
                ])
                ->selectRaw(implode(',', $selects))
                ->get();


            $subjects_upload_count = [];
            if ($subject_id) {
                // dd($request->all());



                $get_subject_analytics =
                    SchemeOfWork::join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
                    ->where('subject_id', $subject_id)
                    ->where('cp.classes_id', $class_id)
                    ->pluck('scheme_of_works.id')
                    ->toArray();

                // dd($get_subject_analytics);

                $subTopicCount = SchemeOfWork::join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
                    ->where('subject_id', $subject_id)
                    ->where('cp.classes_id', $class_id)
                    ->count();

                $uploadedContents = UploadedContent::whereIn('scheme_of_work_id', $get_subject_analytics)->get();

                $subjects_uploaded = $uploadedContents->count();

                $coordinator_approval = UploadedContent::whereIn('scheme_of_work_id', $get_subject_analytics)
                    ->where('coordinator_review_status', 'approved')
                    ->count();

                $reviewer_approval = UploadedContent::whereIn('scheme_of_work_id', $get_subject_analytics)
                    ->where('reviewer_review_status', 'approved')
                    ->count();


                $coordinatorApprovedCount = $uploadedContents->whereIn('coordinator_review_status', ['approved'])->count();

                $reviewerApprovedCount = $uploadedContents->whereIn('reviewer_review_status', ['approved'])->count();


                $subjects_upload_count[] = [
                    'total_uploaded' => $subjects_uploaded,
                    'total_content' => $subTopicCount,
                    'total_cordinator_approval' => $coordinator_approval,
                    'total_reviewer_approval' => $reviewer_approval
                ];
            }

            return response()->json(['full_data' => $uploaded_content, 'per_subj' => $subjects_upload_count]);

            // return $uploaded_content;
            // };
        }
    }

    private function removeContent($url)
    {
        ///////get the file dir of tenant previous image
        $file = str_replace(url('/storage/lessons/'), "", $url);

        ////if condition to check if image exist and if it exist it should delete it
        if (file_exists(storage_path('app/public/lessons/' . $file))) {
            unlink(storage_path('app/public/lessons/' . $file));
        }
    }
    public function get_scheme(Request $request)
    {
        $check_scheme_exist = SchemeOfWork::where('id',$request->schemes["scheme_id"])->first();
        if ($check_scheme_exist) return response()->json(['data' => $check_scheme_exist], 200);
    }
    public function map_scheme_for_content(Request $request)
    {
        $check_scheme_exist = SchemeOfWork::where('id',$request->schemes["scheme_id"])->first();
        if(!is_null($check_scheme_exist)){
            $scheme = SchemeOfWork::where('id',$request->schemes["scheme_id"])->update([
                'id' => $request->schemes["scheme_id"],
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
            ]);}else {
                SchemeOfWork::where('id',$request->schemes["scheme_id"])->delete();
                $scheme = SchemeOfWork::create([
                    'id' => $request->schemes["scheme_id"],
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
            };
            if ($scheme) return response()->json(['message' => 'Scheme set Successfully'], 200);

    }
}
