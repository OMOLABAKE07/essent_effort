<?php

namespace App\Http\Controllers\Phet;

use App\Models\Phet\PhetSimulationLink;
use App\Http\Controllers\Controller;
use App\Models\Phet\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ClientController extends Controller
{
    public function index()
    {
        return Inertia::render('Phet/User/Index.vue');
    }

    public function showSimulation()
    {
        return Inertia::render('Phet/User/ViewSimulation.vue');
    }

    public function show(Request $request)
    {
        $sims = PhetSimulationLink::join('phet_topics as pt', 'pt.id', 'phet_simulation_links.phet_topic_id')
            ->join('phet_subjects as ps', 'ps.id', 'pt.phet_subject_id')
            ->select("phet_simulation_links.*", "pt.topic", "ps.subject_name", "ps.subject_code")->where('phet_simulation_links.status', 'active');
        if ($request->has('filters')) {
            if (!is_null($request->input("filters.phet_subject_id"))) {
                $sims->where('pt.phet_subject_id', $request->input("filters.phet_subject_id"));
            }
            if (!is_null($request->input("filters.sub_topic"))) {
                $sims->where('phet_simulation_links.sub_topic', 'like', '%' . $request->input("filters.sub_topic") . '%');
            }
        }
        $sims = $sims->orderBy('phet_simulation_links.created_at', 'desc')->paginate(40);

        return response($sims, 200);
    }


    public function streamPhetSim(Request $request)
    {
        $data = Activity::firstOrNew(
            [
                'user_id' => $request->user_id,
                'sim_link' => $request->sim_link,
            ],
            [
                'user_id' => $request->user_id,
                'sim_link' => $request->sim_link
            ]
        );
        $data->watch_count += 1;
        $data->save();
        return response('Ok..', 200);
    }


    public function streamedPhetSim(Request $request, $id)
    {
        $data =  Activity::where(['user_id' => $id, 'sim_link' => $request->sim_link])->select('watch_count', 'updated_at')->first();
        return response(
            $data,
            200
        );
    }
}
