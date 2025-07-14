<?php

namespace App\Http\Controllers\Core\Structure;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\SubjectGroup;
use Illuminate\Http\Request;

class SubjectGroupController extends Controller
{
    public function createSubjectGroup(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'programme_id' => 'required',
            'unit' => 'required',
            'mark' => 'required',
        ]);
        if ($request->has('subject')) {
            $subj_id = [];
            foreach ($request->input('subject') as $key => $subj) {
                array_push($subj_id, (int)$subj['id']);
            }
            $subject_group = SubjectGroup::create([
                'programme_id' => $request->input('programme_id'),
                'name' => $request->input('name'),
                'unit' => $request->input('unit'),
                'pass_mark' => $request->input('mark'),
                'subject_id' => json_encode($subj_id),
            ]);
            return true;
        }
        else {
            return response()->json(['message' => 'No subject was selected'], 422);
        }
    }

    //get subj group
    public function getSubjectGroup(Request $request)
    {
        $subject_group = SubjectGroup::where('programme_id',$request->input('programme_id'))->get();

        foreach ($subject_group as $key => $sub_grp) {
            $subjects =[];
            foreach (json_decode($sub_grp->subject_id) as $key => $sub_id) {
                $subj = Subject::where('id', $sub_id)->first();
                array_push($subjects, $subj);
            }
            $sub_grp->subjects = $subjects;
        }

        return $subject_group;
        
    }
    public function editSubjectGroup(Request $request)
    {
        // dd($request->all());

        $validatedData = $request->validate([
            'name' => 'required',
            'programme_id' => 'required',
            'unit' => 'required',
            'pass_mark' => 'required',
        ]);

        if ($request->input('subjects') != []) {
            $subj_id = [];
            foreach ($request->input('subjects') as $key => $subj) {
                array_push($subj_id, (int)$subj['id']);
            }

            $subject_group = SubjectGroup::where('id', $request->input('id'))->first()->update([
                'programme_id' => $request->input('programme_id'),
                'name' => $request->input('name'),
                'unit' => $request->input('unit'),
                'pass_mark' => $request->input('pass_mark'),
                'subject_id' => json_encode($subj_id),
            ]);
            return true;
        }
        else {
            return response()->json(['message' => 'No subject was selected'], 422);
        }
    }

    //delete subject group
    /**
     * Function to delete subject
     */
    public function deleteSubject(Request $request){
        $subject = SubjectGroup::where('id', $request->get('id'))->delete();
        return true;
        // activity()
        // ->withProperties($subject)
        // ->log('Deleted subject group');
    }
}
