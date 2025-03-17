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
        $data = PaymentRevenue::with('PaymentGateway');


        if (auth()->user()->user_type_id == 12) {
            $data->where('platform_type', 'ogsq');
        } else {
            $data->where('platform_type', 'ogsera');
        }

        return $data = $data->get();
    }

    public function create_revenues(Request $request)
    {
        $request->validate([
            'revenue_name' => 'required',
            'revenue_code' => 'required',
            'gateway_id' => 'required',
        ]);

        $payment_gateway =  PaymentRevenue::create([
            'gateway_id' => $request->gateway_id,
            'revenue_name' => $request->revenue_name,
            'revenue_code' => $request->revenue_code,
            'platform_type' => auth()->user()->user_type_id == 12 ? 'ogsq' : 'ogsera',



        ]);
        return response()->json(['status' => true, 'data' => $payment_gateway]);
    }


    public function update_revenues(Request $request, $payment_revenue_id)
    {
        $request->validate([
            'revenue_name' => 'required',
            'revenue_code' => 'required',
            'gateway_id' => 'required',

        ]);

        $payment_revenue =  PaymentRevenue::where('id', $payment_revenue_id)->update([
            'gateway_id' => $request->gateway_id,
            'revenue_name' => $request->revenue_name,
            'revenue_code' => $request->revenue_code,
            'platform_type' => auth()->user()->user_type_id == 12 ? 'ogsq' : 'ogsera',

        ]);
        return response()->json(['status' => true, 'data' => $payment_revenue]);
    }
}
