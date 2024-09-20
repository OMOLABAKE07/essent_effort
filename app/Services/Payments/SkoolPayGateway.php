<?php

namespace App\Services\Payments;

use Inertia\Inertia;
use App\Models\NewTransaction;
use Illuminate\Support\Facades\Http;

class SkoolPayGateway implements GatewayInterface
{
    public function initiatePayment($param)
    {
        $data = [];
        $transaction_id = generateUniqString();
        $data['request_id'] = $transaction_id;
        $data['callback_url'] = route('revenue_manager.client.callback');
        $data['customer_email'] = $param['user']['email'];
        $data['customer_phone'] = $param['user']['phone'];
        $data['customer_fname'] = $param['user']['fname'];
        $data['customer_lname'] = $param['user']['lname'];
        $data['customer_mname'] = $param['user']['mname'];
        $data['customer_address'] = $param['user']['address'];
        $data['customer_id'] = $param['pay_for'];
        $data['billed_amount'] = $param['amount'];
        $data['bill_description'] = $param['description'];
        $data['public_key'] = $param['schedule']['payment_gateway']['public_key'];
        $private_key = $param['schedule']['payment_gateway']['private_key'];
        $data['school_code'] = $param['schedule']['payment_gateway']['merchant_id'];
        $data['revenue_code'] = $param['schedule']['payment_revenue']['revenue_code'];
        $data['payment_head'] = $param['schedule']['payment_name']['name'];
        $data['charges_bearer'] = 'merchant'; //$param['schedule']->revenue_head->fee_bearer;
        $data['hash_type'] = $param['schedule']['payment_gateway']['enc_type'];
        $data['public_key'] = config('skoolPay.keys.public');
        $data['private_key'] = config('skoolPay.keys.private');
        $data['merchant_id'] = config('skoolPay.keys.merchant_id');
        $data['transaction_items'][] = [
            "item_description" => $param['description'],
            "item_amount" => $param['amount'],
            "item_revenue_code" => $param['schedule']['payment_name']['revenue_code']
        ];

        ksort($data);
        // dd($data);
        $hash_string = http_build_query($data);
        // dd($hash_string);
        // $data['hash'] = hash_hmac($data['hash_type'], $hash_string, $private_key);
        // $data['url'] = "https://ticrms.edutams.net/checkout/entry";

        // $transactions = new PaymentTransaction;
        // $transactions->request_id = $transaction_id;
        // $transactions->user_id = $data['customer_id'];
        // $transactions->payment_schedule_id = $param['schedule']->id;
        // $transactions->amount = $param['amount'];
        // $transactions->bill_description = $param['description'];
        // $transactions->percentage_paid = $param['pacentage'];
        // $transactions->transaction_status = 'pending';

        // if ($transactions->save()) {
        //     return Inertia::render('Bursary/Gateways/CreditPay/Index', ['data' => $data]);
        // }
        $transactions = new NewTransaction();
        $transactions->transaction_reference_id = $transaction_id;
        $transactions->batch_id = $transaction_id;
        $transactions->user_id = request()->user()->id;
        $transactions->paid_for = $data['customer_id'];
        $transactions->payment_schedule_id = $param['schedule']->id;
        $transactions->amount_paid = $param['amount'];
        $transactions->expected_amount = $param['amount'];
        $transactions->transaction_description = $param['description'];
        $transactions->status = 'pending';

        // dd($transactions);
        if ($transactions->save()) {
            return Inertia::render('Revenue/Gateways/SkoolPay/Index', ['data' => $data]);
        }


        return redirect()->back()->with('error', 'Could not initiate payment');
    }



    public function requeryPayment($param)
    {
        try {
            //code...
            $public_key = config('skoolPay.keys.public');

            $url = env('SKOOLPAY_URL') . "/api/verify_transaction/".$param->transaction_reference_id;

            $response = Http::withHeaders(['publicKey'=> $public_key])->get($url);

            $re_query_response = $response->json();

            $transaction = NewTransaction::where('batch_id', $param->transaction_reference_id)->firstOrFail();

            if ($re_query_response['status'] == 'success' && $re_query_response['data']['transaction_status'] == 'approved') {
                $transaction->amount_paid = $re_query_response['data']['original_amount'];
                $transaction->status = 'approved';
                // $transaction->transaction_date = $re_query_response['data']['date_paid'];
            } else {
                $transaction->status = 'declined';
                $transaction->amount_paid = 0;
            }
            $transaction->raw_response = $re_query_response;
            $transaction->save();


            if (!request()->expectsJson()) {
                return Inertia::render('Revenue/Gateways/SkoolPay/Response', ['data' => [
                    'transaction' => collect($transaction->refresh())->all(),
                    'payment_initiated_from' => (request()->session()->has('payment_initiated_from')) ? request()->session()->get('payment_initiated_from', "") : "",
                ]]);
            }
            return response()->json(['status' => true, 'data' => $transaction->refresh()]);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
}
