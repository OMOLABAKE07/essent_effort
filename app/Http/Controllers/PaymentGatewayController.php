<?php

namespace App\Http\Controllers;

use App\Models\PaymentGateway;
use Inertia\Inertia;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        return Inertia::render('Gateway/Index');
    }

    public function all_gateways()
    {
        return  PaymentGateway::all();
    }

    public function create_gateways(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'public_key' => 'required',
            'private_key' => 'required',
            'merchant_id' => 'sometimes',
            'enc_type' => 'sometimes',
        ]);

        $payment_gateway =  PaymentGateway::create([
            'name' => $request->name,
            'public_key' => $request->public_key,
            'private_key' => $request->private_key,
            'merchant_id' => $request->merchant_id,
            'enc_type' => $request->enc_type,
        ]);
        return response()->json(['status' => true, 'data' => $payment_gateway]);
    }

    public function update_gateways(Request $request, $payment_gateway_id)
    {
        $request->validate([
            'name' => 'required',
            'public_key' => 'required',
            'private_key' => 'required',
            'merchant_id' => 'sometimes',
            'enc_type' => 'sometimes',
        ]);

        $payment_gateway =  PaymentGateway::where('id', $payment_gateway_id)->update([
            'name' => $request->name,
            'public_key' => $request->public_key,
            'private_key' => $request->private_key,
            'merchant_id' => $request->merchant_id,
            'enc_type' => $request->enc_type,
        ]);
        return response()->json(['status' => true, 'data' => $payment_gateway]);
    }
}
