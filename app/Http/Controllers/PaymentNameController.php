<?php

namespace App\Http\Controllers;

use App\Models\PaymentName;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentNameController extends Controller
{
    public function index()
    {
        return Inertia::render('PaymentName/Index');
    }

    public function all_payment_name()
    {
        $data = PaymentName::query();

        if (auth()->user()->user_type_id == 12) {
            $data->where('platform_type', 'ogsq');
        } else {
            $data->where('platform_type', 'ogsera');
        }
        return $data = $data->get();
    }

    public function create_payment_name(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            // 'platform_type' => 'required',
        ]);

        $payment_gateway =  PaymentName::create([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'platform_type' => auth()->user()->user_type_id == 12 ? 'ogsq' : 'ogsera',


        ]);
        return response()->json(['status' => true, 'data' => $payment_gateway]);
    }

    public function analytics()
    {
        $analytics = DB::select("SELECT COUNT(*) AS all_record,
                    COUNT(IF(status = 'active', 1, null)) AS active_payment_name,
                    COUNT(IF(status = 'inactive', 1, null)) AS inactive_payment_name
                    FROM payment_names
        ");
        return response()->json(['data' => $analytics]);
    }
    public function update_payment_name(Request $request, $payment_name_id)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            'platform_type' => 'required',
        ]);

        $payment_name =  PaymentName::where('id', $payment_name_id)->update([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'platform_type' => auth()->user()->user_type_id == 12 ? 'ogsq' : 'ogsera',
        ]);
        return response()->json(['status' => true, 'data' => $payment_name]);
    }
}
