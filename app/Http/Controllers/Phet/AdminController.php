<?php

namespace App\Http\Controllers\Phet;

use App\Http\Controllers\Controller;
use App\Models\Phet\PhetSimulationLink;
use App\Models\Phet\PhetSubject;
use App\Models\Phet\PhetTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        return Inertia::render('Phet/Admin/SubjectaAndSims/Index.vue');
    }



    public function all_subjects(Request $request)
    {
        $allSubjects = PhetSubject::select("phet_subjects.*");
        if ($request->has("clientRequest") && $request->has("clientRequest")) return $allSubjects->where('phet_subjects.status', 'active')->orderBy('phet_subjects.created_at', 'desc')->get();

        if ($request->has("filters")) {
            if (!is_null($request->input("filters.search"))) {
                $allSubjects->where('subject_name', 'LIKE', '%' . $request->input("filters.search") . '%');
            }
        }
        return $allSubjects->orderBy('phet_subjects.created_at', 'desc')->paginate(40);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create_subject(Request $request)
    {
        $request->validate([
            'subject_code' => 'required',
            'subject_name' => 'required'
        ]);

        $duplicate = PhetSubject::where(['subject_name' => $request->subject_name])->get();

        if (count($duplicate) > 0) return response('Duplicate entry for Subject name and Admission', 405);
        $create_subject = PhetSubject::create([
            'subject_name' => $request->subject_name,
            'subject_code' => $request->subject_code,
            'status' => $request->status ?? 'active'
        ]);

        if ($create_subject) return response('Phet Subject created Successfully', 200);
            return response('Unable to create Phet Subject please try again later', 500);
        }

    public function edit_subject(Request $request)
    {
        $request->validate([
            'subject_code' => 'required',
            'subject_name' => 'required'
        ]);

        $editPhetSubject = PhetSubject::where('id', $request->id)->update([
            'subject_name' => $request->subject_name,
            'subject_code' => $request->subject_code,
            'status' => $request->status ?? 'active'
        ]);

        if ($editPhetSubject) return response('Phet subject updated Successfully', 200);
        return response('Unable to update Topic please try again later', 500);
    }


    public function delete_subject(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        try {
            $deletePhetSubject = PhetSubject::where('id', $request->id)->delete();
            return response('Phet subject deleted Successfully', 200);
        } catch (\Throwable $th) {
            return response($th, 405);
        }
    }


    public function all_topic(Request $request)
    {
        $allTopic = PhetTopic::join('phet_subjects as ps', 'ps.id', 'phet_topics.phet_subject_id')
            ->select("phet_topics.*", "ps.subject_name")->orderBy('phet_topics.created_at', 'desc');

        if ($request->has("activeStatus")) return response($allTopic->where('phet_topics.status', 'active')->orderBy('phet_topics.created_at', 'desc')->get(), 200);

        if ($request->has("filters")) {
            if (!is_null($request->input("filters.subject_id"))) {
                $allTopic->where('phet_subject_id', $request->input("filters.subject_id"));
            }
        }
        return $allTopic->paginate(40);
    }

    public function create_topic(Request $request)
    {
        $request->validate([
            'topic' => 'required',
            'phet_subject_id' => 'required',
            'status' => 'required',
        ]);

        $create_topic = PhetTopic::create([
            'topic' => $request->topic,
            'phet_subject_id' => $request->phet_subject_id,
            'status' => $request->status ?? 'active'
        ]);

        if ($create_topic) return response('Phet topic created Successfully', 200);
        return response('Unable to create Topic please try again later', 500);
    }


    public function edit_topic(Request $request)
    {
        $request->validate([
            'topic' => 'required',
            'phet_subject_id' => 'required',
        ]);

        $editPhetSubject = PhetTopic::where('id', $request->id)->update([
            'topic' => $request->topic,
            'phet_subject_id' => $request->phet_subject_id,
            'status' => $request->status ?? 'active',
        ]);

        if ($editPhetSubject) return response('Phet topic updated Successfully', 200);
        return response('Unable to update Topic please try again later', 500);
    }

    public function delete_topic(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        try {
            $deletePhetSubject = PhetTopic::where('id', $request->id)->delete();
            return response('Phet topic deleted Successfully', 200);
        } catch (\Throwable $th) {
            return response($th, 405);
        }
    }

    // Simulation Link
    public function simulation_link_index()
    {
        return Inertia::render('Phet/Admin/SimulationLink/Index.vue');
    }

    public function all_simulation_links()
    {
        $allSimLinks = PhetSimulationLink::join('phet_topics as pt', 'pt.id', 'phet_simulation_links.phet_topic_id')
            ->join('phet_subjects as ps', 'ps.id', 'pt.phet_subject_id')
            ->select("phet_simulation_links.*", "pt.topic", "ps.subject_name")->orderBy('phet_simulation_links.created_at', 'desc')->paginate(40);
        return $allSimLinks;
    }

    public function create_simulation_link(Request $request)
    {
        $request->validate([
            'sub_topic' => 'required',
            'phet_topic_id' => 'required',
            'status' => 'required',
        ]);

        $create_topic = new PhetSimulationLink;
        $create_topic->sub_topic = $request->sub_topic;
        $create_topic->phet_topic_id = $request->phet_topic_id;
        $create_topic->link = $request->link;
        $create_topic->status = $request->status ?? 'active';

        if ($create_topic->save()) return response('Phet Simulation link created Successfully', 200);
        return response('Unable to create Phet Simulation link  please try again later', 500);
    }


    public function edit_simulation_link(Request $request)
    {
        $request->validate([
            'sub_topic' => 'required',
            'phet_topic_id' => 'required',
            'link' => 'required',
        ]);

        $editPhetSimulationLink = PhetSimulationLink::where('id', $request->id)->update([
            'sub_topic' => $request->sub_topic,
            'phet_topic_id' => $request->phet_topic_id,
            'link' => $request->link,
            'status' => $request->status ?? 'active',
        ]);

        if ($editPhetSimulationLink) return response('Phet simulation link updated Successfully', 200);
        return response('Unable to update Simulation link please try again later', 500);
    }

    public function delete_simulation_link(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        try {
            $delete = PhetSimulationLink::where('id', $request->id)->delete();
            return response('Phet topic deleted Successfully', 200);
        } catch (\Throwable $th) {
            return $th;
        }
    }
}
