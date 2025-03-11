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
        return  PaymentSchedule::all();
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
            'platform_type' => 'required',
            'session_id' => 'required',
            'amount' => 'required',
        ]);
        $payment_gateway =  PaymentSchedule::create([
            "revenue_id" => $request->revenue_id,
            "payment_name_id" => $request->payment_name_id,
            "payment_gateway_id" => $request->payment_gateway_id,
            "session_id" => $request->session_id,
            "platform_type" => $request->platform_type,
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
            'platform_type' => 'required',
            'session_id' => 'required',
            'amount' => 'required',
        ]);

        $payment_revenue =  PaymentSchedule::where('id', $payment_schedule_id)->update([
            "revenue_id" => $request->revenue_id,
            "payment_name_id" => $request->payment_name_id,
            "payment_gateway_id" => $request->payment_gateway_id,
            "session_id" => $request->session_id,
            'amount' => $request->amount,
            "platform_type" => $request->platform_type,

        ]);
        return response()->json(['status' => true, 'data' => $payment_revenue]);
    }

    public function get_schedule($session_id)
    {
        $payment_revenue = PaymentSchedule::where('session_id', $session_id)->get();

        return response()->json(['data' => $payment_revenue], 200);
    }
}
