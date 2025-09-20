<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\NewTransaction;
use Illuminate\Support\Facades\DB;
use App\Models\PaymentGateway;


class RevenueManagerController extends Controller
{
    public function setup()
    {
        /**
         * Render the setup page
         *
         * @param Request $request
         * @return void
         */
        return Inertia::render("RevenueManager/Setup/Index");
    }


    public function reportIndex(Request $request)
    {
        return Inertia::render("RevenueManager/Report/Index");
    }



	public function allgateways()
    {
        $data=  PaymentGateway::all();
		return response()->json(['data' => $data],200);
    }




    public function getAllTransactions(Request $request)
    {
        $all_transactions = NewTransaction::query();
        if ($request->has('filters.from_date') && $request->has('filters.to_date') && !empty($request->input('filters.from_date')) && !empty($request->input('filters.to_date'))) {
			$from = $request->input('filters.from_date');
			$to = $request->input('filters.to_date');
            $all_transactions->whereBetween('transaction_date', [$from, $to]);
        }

        if (!is_null($request->input('filters.status'))) {
            if ($request->input('filters.status') == 'APPROVED') {
                $all_transactions->where('status', 'approved');
            } else {
                $all_transactions->where('status', '<>', 'approved');
            }
        }

		 if (!is_null($request->input('filters.paymentGateway'))) {
			$paymentGateway = $request->input('filters.paymentGateway');
            $all_transactions->whereHas('payment_schedule',function ($query) use($paymentGateway) {
				$query->where('payment_gateway_id',$paymentGateway);
			});
        }


        if (!is_null($request->input('filters.search'))) {
            $all_transactions->where(function ($query) use ($request) {
                $query->where('transaction_reference_id', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('ogun_pay_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('batch_id', 'like', '%' . $request->input('filters.search') . '%');
                //     ->orWhere('customer_first_name', 'like', '%' . $request->input('filters.search') . '%')
                //     ->orWhere('customer_last_name', 'like', '%' . $request->input('filters.search') . '%')
                //     ->orWhere('customer_phone', 'like', '%' . $request->input('filters.search') . '%')
                //     ->orWhere('customer_email', 'like', '%' . $request->input('filters.search') . '%')
                //     ->orWhere('student_id', 'like', '%' . $request->input('filters.search') . '%');
                // // ->orWhereRaw('CONCAT(customer_last_name," ",customer_first_name)', 'like', '%'.$request->input('filters.search').'%');
            });
        }

        return response()->json(['status' => true, 'data' => $all_transactions->orderBy('created_at', 'desc')->paginate(20)]);
    }


    public function today_transactions(Request $request)
    {
        $today = DB::table('new_transactions')->where(['status' => 'APPROVED'])->whereDate('transaction_date', Carbon::today());

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.from_date')) && !is_null($request->input('filters.to_date'))) {
                // $today->whereBetween('created_at', [date($request->input('filters.from_date')), date($request->input('filters.to_date'))]);
                $today->whereDate('transaction_date', '>=', date($request->input('filters.from_date')))->whereDate('transaction_date', '<=', date($request->input('filters.to_date')));
            }

            if (!is_null($request->input('filters.search'))) {
                $today->where(function ($query) use ($request) {
                    $query->where('request_id', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('payment_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        if ($request->user()->school_id > 0) {
            $today->where('school_id', $request->user()->school_id);
        }

        $today->select(DB::raw("SUM(amount_paid) as 'total'"));
        return response()->json(['status' => true, 'data' => $today->first()]);
    }

    public function this_week_transactions(Request $request)
    {
        $this_week = DB::table('new_transactions')->where(['status' => 'APPROVED'])
            // ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            ->whereDate('transaction_date', '>=', date(Carbon::now()->startOfWeek()))->whereDate('transaction_date', '<=', date(Carbon::now()->endOfWeek()));

        if ($request->has('filters')) {


            if (!is_null($request->input('filters.from_date')) && !is_null($request->input('filters.to_date'))) {
                // $this_week->whereBetween('created_at', [date($request->input('filters.from_date')), date($request->input('filters.to_date'))]);
                $this_week->whereDate('transaction_date', '>=', date($request->input('filters.from_date')))->whereDate('transaction_date', '<=', date($request->input('filters.to_date')));
            }

            if (!is_null($request->input('filters.search'))) {
                $this_week->where(function ($query) use ($request) {
                    $query->where('request_id', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('payment_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        if ($request->user()->school_id > 0) {
            $this_week->where('school_id', $request->user()->school_id);
        }
        $this_week->select(DB::raw("SUM(amount_paid) as 'total'"));

        return response()->json(['status' => true, 'data' => $this_week->first()]);
    }


    public function this_month_transactions(Request $request)
    {
        $this_month = DB::table('new_transactions')->where(['status' => 'APPROVED'])
            ->whereMonth('transaction_date', date('m'))
            ->whereYear('transaction_date', date('Y'));

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.from_date')) && !is_null($request->input('filters.to_date'))) {
                $this_month->whereDate('transaction_date', '>=', date($request->input('filters.from_date')))->whereDate('transaction_date', '<=', date($request->input('filters.to_date')));
            }

            if (!is_null($request->input('filters.search'))) {
                $this_month->where(function ($query) use ($request) {
                    $query->where('request_id', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('payment_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        $this_month->select(DB::raw("SUM(amount_paid) as 'total'"));

        return response()->json(['status' => true, 'data' => $this_month->first()]);
    }


    public function this_year_transactions(Request $request)
    {
        $this_year = DB::table('new_transactions')->where(['status' => 'APPROVED'])
            ->whereYear('transaction_date', date('Y'));

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.from_date')) && !is_null($request->input('filters.to_date'))) {
                $this_year->whereDate('transaction_date', '>=', date($request->input('filters.from_date')))->whereDate('transaction_date', '<=', date($request->input('filters.to_date')));
            }

            if (!is_null($request->input('filters.search'))) {
                $this_year->where(function ($query) use ($request) {
                    $query->where('request_id', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('payment_code', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }


        $this_year->select(DB::raw("SUM(amount_paid) as 'total'"));

        return response()->json(['status' => true, 'data' => $this_year->first()]);
    }


    public function revenueReport(Request $request)
    {

        $results = DB::table('new_transactions as nt')
            ->select('pr.id', 'pr.revenue_name', 'pr.revenue_code')
            ->join('payment_schedules as ps', 'nt.payment_schedule_id', '=', 'ps.id')
            ->join('payment_revenues as pr', 'pr.id', '=', 'ps.revenue_id')
            ->join('payment_gateways as pg', 'pr.gateway_id', '=', 'pg.id')
            ->join('payment_names as pn', 'pn.id', '=', 'ps.payment_name_id')
            ->where('nt.status', 'approved');

        if ($request->has('filters')) {
            if ($request->has('filters.session') && $request->input('session') > 0) {
                $results->where('ps.session_id', $request->input('session'));
            }
        }

        if (!is_null($request->input('filters.from_date')) && !is_null($request->input('filters.to_date'))) {
            $results->whereDate('nt.transaction_date', '>=', date($request->input('filters.from_date')))->whereDate('nt.transaction_date', '<=', date($request->input('filters.to_date')));
        }


        $results->groupBy('pr.id')
            ->selectRaw('COUNT(nt.transaction_reference_id) AS tot_transaction')
            ->selectRaw('COUNT(DISTINCT nt.batch_id) AS tot_batch')
            ->selectRaw('SUM(nt.amount_paid) AS tot_amount');


        $datas['trans_list'] = $results->get();
        return response()->json(['status' => true, 'data' => $datas]);
    }



    public function paymentHeadReport(Request $request)
    {

        $results = DB::table('new_transactions as nt')
            ->select('pr.id', 'pr.revenue_name', 'pr.revenue_code')
            ->join('payment_schedules as ps', 'nt.payment_schedule_id', '=', 'ps.id')
            ->join('payment_revenues as pr', 'pr.id', '=', 'ps.revenue_id')
            ->join('payment_gateways as pg', 'pr.gateway_id', '=', 'pg.id')
            ->join('payment_names as pn', 'pn.id', '=', 'ps.payment_name_id')
            ->where('nt.status', 'approved');

        if ($request->has('filters')) {
            if ($request->has('filters.session') && $request->input('session') > 0) {
                $results->where('ps.session_id', $request->input('session'));
            }
        }

        if (!is_null($request->input('filters.from_date')) && !is_null($request->input('filters.to_date'))) {
            $results->whereDate('nt.transaction_date', '>=', date($request->input('filters.from_date')))->whereDate('nt.transaction_date', '<=', date($request->input('filters.to_date')));
        }


        $results->groupBy('pn.id')
            ->select('pn.id', 'pn.name', 'pn.code')
            ->selectRaw('COUNT(nt.transaction_reference_id) AS tot_transaction')
            ->selectRaw('COUNT(DISTINCT(nt.batch_id)) AS tot_batch')
            ->selectRaw('SUM(nt.amount_paid) AS tot_amount');

        $datas['trans_list'] = $results->get();
        return response()->json(['status' => true, 'data' => $datas]);
    }
}