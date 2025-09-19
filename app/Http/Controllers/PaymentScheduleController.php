<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\PaymentSchedule;

class PaymentScheduleController extends Controller
{
    public function index()
    {
        return Inertia::render('Revenue/Index');
    }

    public function all_payment_schedule()
    {
        $data =  PaymentSchedule::query()

            ->join('payment_revenues as pr', 'pr.id', 'payment_schedules.revenue_id');

        if (auth()->user()->user_type_id == 12) {
            $data->where('pr.platform_type', 'ogsq');
        } else {
            $data->where('pr.platform_type', 'ogsera');
        }

        return $data = $data->select('payment_schedules.*', 'payment_schedules.id as id')->get();
    }

    public function toggleStatus($id, Request $request)
    {
        // Find the payment schedule by ID
        $schedule = PaymentSchedule::find($id);

        if (!$schedule) {
            return response()->json([
                'message' => 'Payment schedule not found.',
            ], 404);
        }

        $validatedData = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $schedule->status = $validatedData['status'];
        $schedule->save();

        return response()->json([
            'message' => 'Payment schedule status updated successfully.',
            'status' => $schedule->status,
        ]);
    }

    public function create_payment_schedule(Request $request)
    {

        $request->validate([
            'revenue_id' => 'required',
            'payment_name_id' => 'required',
            'payment_gateway_id' => 'required',
            'session_id' => 'required',
            'amount' => 'required',
        ]);
        $payment_gateway =  PaymentSchedule::create([
            "revenue_id" => $request->revenue_id,
            "payment_name_id" => $request->payment_name_id,
            "payment_gateway_id" => $request->payment_gateway_id,
            "session_id" => $request->session_id,
            'amount' => $request->amount,
        ]);
        return response()->json(['status' => true, 'data' => $payment_gateway]);
    }

    public function update_payment_schedule(Request $request, $payment_schedule_id)
    {
        $request->validate([
            'revenue_id' => 'required',
            'payment_name_id' => 'required',
            'payment_gateway_id' => 'required',
            'session_id' => 'required',
            'amount' => 'required',
        ]);

        $payment_revenue =  PaymentSchedule::where('id', $payment_schedule_id)->update([
            "revenue_id" => $request->revenue_id,
            "payment_name_id" => $request->payment_name_id,
            "payment_gateway_id" => $request->payment_gateway_id,
            "session_id" => $request->session_id,
            'amount' => $request->amount,


        ]);
        return response()->json(['status' => true, 'data' => $payment_revenue]);
    }

    public function get_schedule(Request $request, $session_id = null)
    {
        // $payment_revenue = PaymentSchedule::join('payment_revenues as pr', 'pr.id', 'payment_schedules.revenue_id');

        // if (auth()->user()->user_type_id == 12) {
        //     $payment_revenue->where('pr.platform_type', 'ogsq');
        // } else {
        //     $payment_revenue->where('pr.platform_type', 'ogsera')
        //         ->where('session_id', $session_id);
        // }

        $payment_revenue = PaymentSchedule::join('payment_revenues as pr', 'pr.id', 'payment_schedules.revenue_id')
            ->join('payment_names as pn', 'pn.id', 'payment_schedules.payment_name_id');

        if (auth()->user()->user_type_id == 12) {
            $payment_revenue->where('pr.platform_type', 'ogsq');
        } else {
            $payment_revenue->where('pr.platform_type', 'ogsera')
                ->where('session_id', $session_id);
        }


        if ($request->has('res_pay_code') && !is_null($request->input('res_pay_code'))) {
            $payment_revenue->whereIn('pn.code', $request->input('res_pay_code'));
        }



        $payment_revenue = $payment_revenue->select('payment_schedules.*', 'payment_schedules.id as id')
            ->groupBy('payment_schedules.payment_name_id')
        ->get();

        return response()->json(['data' => $payment_revenue], 200);
    }
}
