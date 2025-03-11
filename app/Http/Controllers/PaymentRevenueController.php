<?php

namespace App\Http\Controllers;

use App\Models\PaymentRevenue;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PaymentRevenueController extends Controller
{
    public function index()
    {
        return Inertia::render('Revenue/Index');
    }

    public function all_revenues()
    {
        return  PaymentRevenue::with('PaymentGateway')->get();
    }

    public function create_revenues(Request $request)
    {
        $request->validate([
            'revenue_name' => 'required',
            'revenue_code' => 'required',
            'gateway_id' => 'required',
            'platform_type' => 'required'
        ]);

        $payment_gateway =  PaymentRevenue::create([
            'gateway_id' => $request->gateway_id,
            'revenue_name' => $request->revenue_name,
            'revenue_code' => $request->revenue_code,
            'platform_type' => $request->platform_type,


        ]);
        return response()->json(['status' => true, 'data' => $payment_gateway]);
    }


    public function update_revenues(Request $request, $payment_revenue_id)
    {
        $request->validate([
            'revenue_name' => 'required',
            'revenue_code' => 'required',
            'gateway_id' => 'required',
            'platform_type' => 'required'
        ]);

        $payment_revenue =  PaymentRevenue::where('id', $payment_revenue_id)->update([
            'gateway_id' => $request->gateway_id,
            'revenue_name' => $request->revenue_name,
            'revenue_code' => $request->revenue_code,
            'platform_type' => $request->platform_type,
        ]);
        return response()->json(['status' => true, 'data' => $payment_revenue]);
    }
}
