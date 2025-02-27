<?php

namespace App\Http\Controllers\Core\Structure;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DigitalContentUploadMapping;
use App\Models\Programme;
use App\Models\ProgrammeSubject;
use App\Models\SchoolProgrammeSubject;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;

use function GuzzleHttp\Promise\all;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Core/Structure/Subject/Index');
    }


    public function school_subject(Request $request)
    {
        return Inertia::render('Core/Structure/SchoolSubjects/Index');
    }


    public function get_paginated_subject(Request $request)
    {
        $subjects = Subject::with('division');
        // check if filters are being selected 
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.div_id'))) {
                $subjects->where('division_id', $request->input('filters.div_id'));
            }
            if (!is_null($request->input('filters.search'))) {
                $subjects->where(function ($query) use ($request) {
                    $query->orwhere('subject_code', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('subject_name', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        return response()->json(['status' => true, 'data' => $subjects->orderBy('created_at', 'DESC')->paginate(20)]);
    }

    public function create(Request $request)
    {
        $checkDuplicate = Subject::where('subject_code', $request->subject_code)->get();
        if (count($checkDuplicate) > 0) {
            return response()->json(['error' => 'Subject code already exist'], 270);
        }

        $subject = Subject::create([
            'subject_code' => $request->subject_code,
            'subject_name' => $request->subject_name,
            'division_id' => $request->division_id
        ]);
        if ($subject) {
            return response()->json(['status' => true, 'data' => 'Uploaded successfully']);
        }
    }

    public function edit(Request $request)
    {
        $subject = Subject::where('id', $request->id)->update([
            'subject_code' => $request->subject_code,
            'subject_name' => $request->subject_name,
            'division_id' => $request->division_id
        ]);
        return response()->json(['message' => "Subject updated Successfully"], 200);
    }



    public function set_is_bece_subject(Request $request)
    {
        $update_bece_status = ProgrammeSubject::where('id', $request->id)->update([
            'is_bece_subject' => $request->is_bece_subject,
        ]);
        return response()->json(['message' => "BECE subject status updated Successfully"], 200);
    }
    public function search_subjects(Request $request)
    {

        $div_id = Programme::where('id', $request->programme_id)->first()->division_id;
        $data =  Subject::where('division_id', $div_id)
            ->where(function ($query) use ($request) {
                $query->orWhere('subject_name', 'LIKE', '%' . $request->qry . '%');
                $query->orWhere('subject_code', 'LIKE', '%' . $request->qry . '%');
            })->limit(5)->select('*', 'subjects.id as subject_id')->get();

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_class_trade_subjects($class_id)
    {
        $trade_subjects = Subject::join('classes as cls', function ($q) use ($class_id) {
            $q->on('subjects.division_id', 'cls.division_id');
            $q->where('cls.id', $class_id);
        })
            ->select('subjects.*')
            ->where(['category' => 'Elective', 'subjects.status' => 'active'])->get();

        return $trade_subjects;
    }

    public function get_division_subjects($division_id)
    {
        $user = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->first();
        $subject_array = DigitalContentUploadMapping::where('user_id', Auth::user()->id)->select('subject_id')->get()->pluck('subject_id')->toArray();

        $subjects = Subject::where('division_id', $division_id);

        if ($user && $user->user_type == 'content_creator') {
            $subjects->whereIn('id', $subject_array);
        }

        return response()->json(['status' => true, 'data' => $subjects->get()]);
    }
}
