<?php

namespace App\Http\Controllers\Result;

use App\Events\SyncConfiguration;
use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\PaymentSchedule;
use App\Models\ResultAffective;
use App\Models\ResultCommentNomenclature;
use App\Models\ResultGrade;
use App\Models\ResultMarksConfiguration;
use App\Models\ResultPayment;
use App\Models\ResultPsychomotor;
use App\Models\ResultTemplate;
use App\Models\ResumptionClosingDate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ResultSettingsController extends Controller
{
    //  render result settings page
    public function index()
    {
        return Inertia::render('Result/Settings/Index');
    }

    public function school_index()
    {
        return Inertia::render('Result/Settings/SchoolAdmin/Index');
    }

    //  get all Divisions
    public function get_all_divisions()
    {
        $divisions = Division::all();

        return response()->json(['status' => true, 'data' => $divisions]);
    }

    //  configure marks
    public function configure_marks($id)
    {
        $mark = ResultMarksConfiguration::with('division')->where('id', $id)->first();
        return Inertia::render('Result/Settings/MarksConfig/ConfigureMark', ['configurations' => $mark]);
    }

    //  fetch grade
    public function fetch_grade(Request $request)
    {
        $grades = ResultGrade::where([
            'division_id' => $request->input('filters.div_id'),
            'session_term_id' => $request->input('filters.sesterm_id')
        ])->get();

        return $grades;
    }

    //  create grade
    public function create_grade(Request $request)
    {
        $request->validate([
            'max' => 'required|numeric|max:100',
            'min' => 'required|numeric|max:100',
            'grade' => 'required',
            'remark' => 'required',
            'division_id' => 'required',
            'sesterm' => 'required',
            'point' => 'required',
        ]);

        ResultGrade::create([
            'point' => $request->input('point'),
            'max_score' => $request->input('max'),
            'min_score' => $request->input('min'),
            'grade' => $request->input('grade'),
            'remark' => $request->input('remark'),
            'division_id' => $request->input('division_id'),
            'session_term_id' => $request->input('sesterm'),
        ]);

        return true;
    }

    //  edit grade
    public function edit_grade(Request $request)
    {
        $request->validate([
            'max_score' => 'required|numeric|max:100',
            'min_score' => 'required|numeric|max:100',
            'grade' => 'required',
            'point' => 'required|numeric',
            'remark' => 'required',
            'session_term_id' => 'required',
        ]);

        $grade = ResultGrade::find($request->input('id'));
        $grade->max_score = $request->input('max_score');
        $grade->min_score = $request->input('min_score');
        $grade->grade = $request->input('grade');
        $grade->point = $request->input('point');
        $grade->remark = $request->input('remark');
        $grade->session_term_id = $request->input('session_term_id');

        $grade->save();
    }

    //  delete grade
    public function delete_grade($id)
    {
        ResultGrade::where('id', $id)->delete();

        return true;
    }

    //  switch grade status
    public function switch_grade_status(Request $request)
    {
        return $this->switch_module_status($request->get('id'), $request->get('status'));
    }

    private function switch_module_status($id, $status)
    {
        ResultGrade::where('id', $id)
            ->update([
                'status' => $status
            ]);

        return true;
    }

    //  fetch result marks configuration
    public function fetch_marks_config(Request $request)
    {
        $sestermId = $request->input('filters.sesTermId') == null ? getActiveSessionTerm()->id : $request->input('filters.sesTermId');
        $marks_config =  ResultMarksConfiguration::with('division')->where('session_term_id', $sestermId)->get();

        return $marks_config;
    }

    //  sync marks configuration
    public function sync_marks_config()
    {
        $sesterm = getActiveSessionTerm();
        event(new SyncConfiguration($sesterm));
    }

    //  set marks configuration
    public function set_marks_config(Request $request)
    {
        $configuration = ResultMarksConfiguration::where('id', $request->input('id'))->first();
        $rec = [];
        foreach ($request->input('tests') as $key => $value) {

            $rec[$value[0]] = $value[1];
            $rec[$value[0]]['entities'] = [];


            foreach ($request->input('entities')[$key] as $entKey => $ent) {

                $rec[$value[0]]['entities'][$ent[0]] = [];

                $rec[$value[0]]['entities'][$ent[0]] = $ent[1];
            }
        }
        $configuration->update([
            'exam_max_score' => $request->input('exam'),
            'ca_max_score' => $request->input('ca'),
            'no_of_ca' => $request->input('numofCA'),
            'max_point' => $request->input('max_point'),
            'use_decimal' => $request->input('use_decimal'),
            'ca_content' => json_encode($rec)
        ]);

        return true;
    }

    //  fetch result affective domains
    public function fetch_affectives()
    {
        $sesterm = getActiveSessionTerm();
        $affective = ResultAffective::where('session_term_id', $sesterm->id)->get();

        return $affective;
    }

    //  fetch result psychomotor domains
    public function fetch_psychomotor()
    {
        $sesterm = getActiveSessionTerm();
        $psychomotor = ResultPsychomotor::where('session_term_id', $sesterm->id)->get();

        return $psychomotor;
    }

    //  create new affectives
    public function create_affectives(Request $request)
    {
        $ses_term_id = getActiveSessionTerm()->id;
        $affective = ResultAffective::create([
            'name' => $request->name,
            'session_term_id' => $ses_term_id,
            'status' => 'active'
        ]);

        return true;
    }

    //  edit result affectives domain
    public function edit_affectives(Request $request)
    {
        $affective = ResultAffective::where('id', $request->input('id'))->first();

        $affective->update([
            'name' => $request->input('name'),
        ]);

        return true;
    }

    //  create psychomotor
    public function create_psychomotor(Request $request)
    {
        $ses_term_id = getActiveSessionTerm()->id;
        $affective = ResultPsychomotor::create([
            'name' => $request->name,
            'session_term_id' => $ses_term_id,
            'status' => 'active'
        ]);

        return true;
    }

    //  edit result psychomotor domain
    public function edit_psychomotor(Request $request)
    {
        $psychomotor = ResultPsychomotor::where('id', $request->input('id'))->first();

        $psychomotor->update([
            'name' => $request->input('name')
        ]);

        return true;
    }

    //  fetch result nomenclature
    public function fetch_nomenclature()
    {
        $nomenclature = ResultCommentNomenclature::select('*')->get();

        return $nomenclature;
    }

    //  edit result nomenclature
    public function edit_nomenclature(Request $request)
    {
        $nomenclature = ResultCommentNomenclature::where('id', $request->input('id'));

        $validated = $request->validate([
            'position_name' => 'required',
            'status' => 'required',
        ]);

        $nomenclature->update([
            'position_name' => $request->input('position_name'),
            'status' => $request->input('status'),
        ]);

        return true;
    }

    //  fetch active result template
    public function fetch_active_template(Request $request)
    {
        $ses_term = getActiveSessionTerm();

        $template = ResultTemplate::where(['session_term_id' => $ses_term->id, 'division_id' => $request->input('div_id')])->first();

        return $template;
    }

    //  set template as active for division and session term
    public function set_active_template(Request $request)
    {
        $ses_term = getActiveSessionTerm();

        $template = ResultTemplate::firstorNew([
            'session_term_id' => $ses_term->id,
            'division_id' => $request->input('div_id')
        ]);
        $template->result_sample = $request->input('sample');
        $template->save();
    }

    //  toggle ca_report status
    public function toggle_ca_report_status(Request $request)
    {
        $ses_term = getActiveSessionTerm();
        $template = ResultTemplate::where('session_term_id', $ses_term->id);

        if ($request->input('value') == false) {
            $template->update([
                'enable_ca_report' => 'no'
            ]);
        } elseif ($request->input('value') == true) {
            $template->update([
                'enable_ca_report' => 'yes'
            ]);
        }

        return true;
    }

    // fetch resumption closing date
    public function fetch_resumption_closing_date()
    {
        $sestermId = getActiveSessionTerm()->id;

        // $set = [];
        $set = ResumptionClosingDate::where('session_term_id', $sestermId)->first();

        if ($set == null) {
            $set = [
                'resumption_date' => '',
                'closing_date' => ''
            ];
            return $set;
        } else {
            return $set;
        }
    }

    //  set resumption and closing date
    public function set_resumption_closing_date(Request $request)
    {
        $sestermId = getActiveSessionTerm()->id;

        $set = ResumptionClosingDate::firstOrNew(['session_term_id' => $sestermId]);

        $set->resumption_date = $request->input('begin_date');
        $set->closing_date = $request->input('end_date');
        $set->session_term_id = $sestermId;
        $set->save();

        return true;
    }

    public function createResultPayment(Request $request)
    {

        $this->validate($request, [
            'sesterm' => 'required ',
            'admission_payments' => 'required:array'
        ]);

        foreach ($request->input('admission_payments') as $value) {
            $exists = PaymentSchedule::where([
                'revenue_id'        => $value['revenue_id'],
                'payment_gateway_id' => $value['payment_gateway_id'],
                'session_id'        => $value['session_id'],
                'payment_name_id'   => $value['payment_name_id'],
                'session_term_id'   => $request->sesterm['id'],
            ])->exists();

            if (! $exists) {
                PaymentSchedule::create([
                    'revenue_id'        => $value['revenue_id'],
                    'payment_gateway_id' => $value['payment_gateway_id'],
                    'session_id'        => $value['session_id'],
                    'payment_name_id'   => $value['payment_name_id'],
                    'session_term_id'   => $request->sesterm['id'],
                    'amount'            => $value['amount'],
                    'status'            => $request->status ?? 'active',
                ]);
            }
        }
        return response()->json(['error' => 'Error Creating Session']);
    }
    public function getAllPaginatedResultPayment(Request $request)
    {
        // Start building the query
        // $query = ResultPayment::with([
        //     'payment_schedule',
        //     'payment_schedule.payment_name',
        //     'payment_schedule.payment_revenue',
        //     'payment_schedule.payment_gateway',
        //     'session_term'
        // ]);

        $query = PaymentSchedule::join('payment_names', 'payment_names.id', '=', 'payment_schedules.payment_name_id')
            ->join('payment_revenues', 'payment_revenues.id', '=', 'payment_schedules.revenue_id')
            ->join('payment_gateways', 'payment_gateways.id', '=', 'payment_schedules.payment_gateway_id')
            ->join('session_terms', 'session_terms.id', '=', 'payment_schedules.session_term_id')
            ->join('sessions', 'sessions.id', '=', 'session_terms.session_id')
            ->join('terms', 'terms.id', '=', 'session_terms.term_id')
            ->select(
                'payment_schedules.amount',
                'payment_names.name',
                'payment_revenues.revenue_name as revenue_name',
                'payment_gateways.name as gateway_name',
                'sessions.session_name',
                'terms.term_name',
                'session_terms.id as session_term_id',
                'sessions.id as session_id',
            )->whereIn('payment_names.code', ['res_pay_fee_student', 'res_pay_fee_spa']);

        // Apply session_id filter if provided
        if ($request->has('filters.session_term_id') && $request->filters['session_term_id'] > 0) {
            $query->where('session_term_id', $request->filters['session_term_id']);
        }

        // dd($query);
        // // Paginate the results
        $result_payment = $query->paginate(20);

        return response()->json(['status' => true, 'data' => $result_payment]);
    }
}
