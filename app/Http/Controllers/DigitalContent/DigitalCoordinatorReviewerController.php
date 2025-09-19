<?php

namespace App\Http\Controllers\DigitalContent;

use App\Http\Controllers\Controller;
use App\Models\DigitalContentUploadMapping;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DigitalCoordinatorReviewerController extends Controller
{
    public function index()
    {

        return Inertia::render('DigitalContent/CoordinatorReviewer/Index');
    }

    public function save_mapping_coord_Reviewer(Request $request)
    {
        $mapping = DigitalContentUploadMapping::firstOrNew([
            'subject_id' => $request->id,
            'class_id' => $request->classId,
            'division_id' => $request->divisionId,
            'user_type' => $request->user_type,
        ]);
        $mapping->user_id = $request->user_type == 'coordinator' ? $request->coordinator_user_id : $request->reviewer_user_id;


        $mapping->save();

        return response()->json([
            'message' => 'Content creator, reviewer, and coordinator mappings successful',
            'data' => [
                'mapping' => $mapping,
            ],
            'status' => 'success'
        ]);
    }

    public function get_subject(Request $request)
    {
        $result = Subject::leftJoin('digital_content_upload_mappings as dcp', function($q) use ($request) {
                            $q->on('dcp.subject_id', 'subjects.id');
                            $q->where('dcp.division_id', $request->divisionId)
                                ->where('dcp.user_type', 'coordinator');
                        })
                        ->leftJoin('digital_content_upload_mappings as dcpm', function($q) use ($request) {
                            $q->on('dcpm.subject_id', 'subjects.id');
                            $q->where('dcpm.division_id', $request->divisionId)
                                ->where('dcpm.user_type', 'reviewer');
                        })
                        ->leftJoin('users as coordinator', 'coordinator.id', 'dcp.user_id')
                        ->leftJoin('users as reviewer', 'reviewer.id', 'dcpm.user_id')
                        ->select('subjects.*', 'coordinator.lname as coordinator_lname', 'coordinator.fname as coordinator_fname',
                        'coordinator.id as coordinator_user_id', 'reviewer.lname as reviewer_lname', 
                        'reviewer.fname as reviewer_fname', 'reviewer.id as reviewer_user_id')
                        ->where('subjects.division_id', $request->divisionId)
                        ->get();

        return response()->json(['data' => $result]);
    }


    public function get_mapping_count(Request $request){
        $content_creator_count = DigitalContentUploadMapping::where('user_type', 'content_creator');
        $reviewer_count = DigitalContentUploadMapping::where('user_type', 'reviewer');
        $coordinator_count = DigitalContentUploadMapping::where('user_type', 'coordinator');
        $subject_count = Subject::select('*');


        if(!is_null($request->divisionId)) {
            $content_creator_count->where('division_id', $request->divisionId);
            $reviewer_count->where('division_id', $request->divisionId);
            $coordinator_count->where('division_id', $request->divisionId);
            $subject_count->where('division_id', $request->divisionId);
        }

        if(!is_null($request->classId)) {
            $content_creator_count->where('class_id', $request->classId);
        }

        $data = [
            'reviewerCount' => $reviewer_count->count(),
            'coordinatorCount' => $coordinator_count->count(),
            'subjectCount' => $subject_count->count(),
            'contentCreatorCount' => $content_creator_count->count()
        ];

        return response()->json(['data' => $data]);
    }

}
