<?php

namespace App\Http\Controllers\DigitalContent;

use App\Http\Controllers\Controller;
use App\Models\DigitalContentTeacher;
use App\Models\DigitalContentUploadMapping;
use App\Models\Division;
use App\Models\SchemeOfWork;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\UploadedContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DigitalContentCreatorController extends Controller
{
    public function index()
    {
        return Inertia::render('DigitalContent/DigitalContentCreator/Index');
    }

    public function add_teachers_for_content(Request $request)
    {
        $teacher = DigitalContentTeacher::firstOrNew([
            'user_id' => $request->user_id
        ]);
        $teacher->save();

        return true;
    }

    public function remove_teachers_for_content($user_id)
    {
        $teacher = DigitalContentTeacher::where('user_id', $user_id)->delete();

        return true;
    }

    public function getTeachers(Request $request)
    {
        // dd($request->filters);
        $teachers = DigitalContentTeacher::select('digital_content_teachers.*', 'users.*')
            ->join('users', 'digital_content_teachers.user_id', '=', 'users.id');

        return response()->json(['status' => true, 'data' => $teachers->get()]);
    }

    public function get_subject_teacher(Request $request)
    {
        $result = Subject::leftJoin('digital_content_upload_mappings as dcp', function ($q) use ($request) {
            $q->on('dcp.subject_id', '=', 'subjects.id')
                ->where('dcp.class_id', $request->classId)
                ->where('dcp.division_id', '=', $request->divisionId);
        })
            ->leftJoin('users as u', 'u.id', 'dcp.user_id')
            ->select('subjects.subject_name', 'subjects.id', 'dcp.user_id', 'u.lname', 'u.fname', 'u.mname')
            ->where('subjects.division_id', $request->divisionId)
            ->get();
        return response()->json(['data' => $result]);
    }

    public function save_mapping(Request $request)
    {
        $mapping = DigitalContentUploadMapping::firstOrNew([
            'subject_id' => $request->id,
            'class_id' => $request->classId,
            'division_id' => $request->divisionId,
            'user_type' => 'content_creator'
        ]);
        $mapping->user_id = $request->user_id;
        $mapping->save();
        return response()->json([
            'message' => 'Content creator Mapping successful',
            'data' => $mapping,
            'status' => 'success'
        ]);
    }


    public function get_divisions_mapping()
    {
        $user = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->select('division_id')->get()->pluck('division_id')->toArray();

        // $divisions = Division::whereIn('div_code', ['PRY', 'JSS', 'SSS']);
        $divisions = Division::select('*');

        if ($user) {
            $divisions->whereIn('id', $user);
        }

        $div = $divisions->get();
        return response()->json(['status' => true, 'data' => $div]);
    }

    public function get__subject_for_mapping(Request $request)
    {
        // Fetch the subject data based on the first criteria
        $query = Subject::leftJoin('scheme_of_works as sow', 'subjects.id', 'sow.subject_id')
            ->leftJoin('uploaded_contents as uc', 'sow.id', 'uc.scheme_of_work_id')
            ->select('subjects.subject_name', 'subjects.id')
            ->where('subjects.division_id', $request->filter['divisionId'])
            ->distinct('sow.subject_id');

        // Check if the filter for subjectId is present in the request
        if (isset($request->filter['subjectId'])) {
            // If subjectId is provided, add it as an additional filter to the query
            $query->where('subjects.id', $request->filter['subjectId']);
        }

        $scheme_of_work = SchemeOfWork::join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
            ->where(['subject_id' => $request->filter['subjectId'], 'cp.classes_id' => $request->filter['classId']])
            ->count();

        $result = $query->get();
        return response()->json(['data' => $result, 'upload_count' => $scheme_of_work]);
    }

    public function get_upload_analytics(Request $request)
    {
        // Fetch the subject data based on the first criteria
        $subjectsQuery = Subject::leftJoin('scheme_of_works as sow', 'subjects.id', 'sow.subject_id')
            ->leftJoin('uploaded_contents as uc', 'sow.id', 'uc.scheme_of_work_id')
            ->select('subjects.subject_name', 'subjects.id')
            ->where('subjects.division_id', $request->filter['divisionId'])
            ->distinct('sow.subject_id');

        // Check if the filter for subjectId is present in the request
        if (isset($request->filter['subjectId'])) {
            // If subjectId is provided, add it as an additional filter to the query
            $subjectsQuery->where('subjects.id', $request->filter['subjectId']);
        }

        $subjects = $subjectsQuery->get();

        // Initialize an array to store the data for each subject
        $subjectsData = [];

        foreach ($subjects as $subject) {
            // Fetch the scheme_of_work IDs for the current subject ID
            $schemeOfWorkIds = SchemeOfWork::join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
                ->where('subject_id', $subject->id)
                ->where('cp.classes_id', $request->filter['classId'])
                ->pluck('scheme_of_works.id')
                ->toArray();

            // Fetch the uploaded contents associated with the scheme_of_work IDs
            $uploadedContents = UploadedContent::whereIn('scheme_of_work_id', $schemeOfWorkIds)->get();

            // Count the number of uploaded contents for this subject entry
            $uploadedContentCount = $uploadedContents->count();

            // Count the number of uploaded contents that have "coordinator_review_status" as 'approved'
            $coordinatorApprovedCount = $uploadedContents->whereIn('coordinator_review_status', ['approved'])->count();

            // Count the number of uploaded contents that have "coordinator_review_status" as 'approved'
            $reviewerApprovedCount = $uploadedContents->whereIn('reviewer_review_status', ['approved'])->count();
            // Perform the count query for each subject ID with the additional where criteria to count sub-topics
            $subTopicCount = SchemeOfWork::join('class_programmes as cp', 'cp.id', 'scheme_of_works.class_programme_id')
                ->where('subject_id', $subject->id)
                ->where('cp.classes_id', $request->filter['classId'])
                ->count();

            // Store the subject data along with uploaded contents and the count in the $subjectsData array
            $subjectsData[] = [
                'subject_name' => $subject->subject_name,
                'subject_id' => $subject->id,
                'uploaded_contents' => $uploadedContents,
                'uploaded_content_count' => $uploadedContentCount,
                'scheme_sub_topic_count' => $subTopicCount,
                'coordinator_approved_count' => $coordinatorApprovedCount,
                'reviewer_approved_count' => $reviewerApprovedCount,
            ];
        }

        // Return the subject data along with uploaded contents, counts, and sub-topic count
        return response()->json(['data' => $subjectsData]);
    }
}
