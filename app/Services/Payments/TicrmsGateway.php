<?php

namespace App\Services\Payments;

use Inertia\Inertia;
use Illuminate\Support\Facades\Http;
use App\Models\Bursary\StudentAccount\PaymentTransaction;
use App\Models\NewTransaction;

class TicrmsGateway implements GatewayInterface
{
    public function initiatePayment($param)
    {
        $data = [];
        $transaction_id = generateUniqString();

        $data['request_id'] = $transaction_id;
        $data['callback_url'] = route('revenue_manager.client.callback');
        $data['customer_email'] = $param['user']['email'];
        $data['customer_phone'] = $param['user']['phone'];
        $data['customer_first_name'] = $param['user']['fname'];
        $data['customer_last_name'] = $param['user']['lname'];
        $data['customer_address'] = $param['user']['address'];
        $data['customer_id'] = $param['pay_for'];
        $data['billed_amount'] = $param['amount'];
        $data['bill_description'] = $param['description'];
        $data['public_key'] = $param['schedule']->payment_gateway->public_key;
        $private_key = $param['schedule']->payment_gateway->private_key;
        $data['school_code'] = $param['schedule']->payment_gateway->merchant_id;
        $data['revenue_code'] = $param['schedule']->payment_revenue->revenue_code;
        $data['hash_type'] = $param['schedule']->payment_gateway->enc_type;

        ksort($data);
        // dd($data);
        $hash_string = http_build_query($data);
        // dd($hash_string);
        $data['hash'] = hash_hmac($data['hash_type'], $hash_string, $private_key);
        $data['url'] = "https://ticrms.edutams.net/checkout/entry";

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

        if ($transactions->save()) {
            return Inertia::render('Revenue/Gateways/Ticrms/Index', ['data' => $data]);
        }

        return redirect()->back()->with('error', 'Could not initiate payment');
    }


    public function requeryPayment($param)
    {
        // dd($param->toArray());
        $post_data = [
            'public_key' => $param->payment_schedule->payment_gateway->public_key,
            'school_code' => $param->payment_schedule->payment_gateway->merchant_id,
            'request_id' => $param->batch_id,
        ];

        $response = Http::withBody(json_encode($post_data), 'application/json')
            ->post('https://ticrms.edutams.net/checkout/re-query');

      
        $re_query_response = $response->json();

        $transaction = NewTransaction::where('batch_id', $param->batch_id);

        $transaction->update([
            'ogun_pay_code' => $re_query_response['payment_code'] ?? NULL,
            'ogun_pay_url' => $re_query_response['payment_url'] ?? NULL,
            'amount_paid' => $re_query_response['amount'] ?? 0,
            'status' => isset($re_query_response['raw_response'])?$re_query_response['status']: 'declined',
            'raw_response' => $re_query_response
        ]);

        // $transaction->ogun_pay_code = $re_query_response['payment_code'] ?? NULL;
        // $transaction->ogun_pay_url = $re_query_response['payment_url'] ?? NULL;
        // $transaction->amount_paid = $re_query_response['amount'] ?? 0;
        // $transaction->status = isset($re_query_response['raw_response'])?$re_query_response['status']: 'declined';
        // $transaction->raw_response = $re_query_response;

        if (isset($re_query_response['raw_response']['data'])) {
            if (count($re_query_response['raw_response']['data']) > 0) {
                $to = end($re_query_response['raw_response']['data']);

                if (isset($to['transaction_reference_number']) && isset($to['transaction_date'])) {
                    $transaction->update([
                        'transaction_reference_number' => $to['transaction_reference_number'],
                        'transaction_date' => $to['transaction_date'],
                    ]);
                }
            }
        }
        // $transaction->save();
        if (!request()->expectsJson()) {
            return Inertia::render('Revenue/Gateways/Ticrms/Response', ['data' => [
                'transaction' => collect($transaction->refresh())->except(['return_response.raw_response'])->all(),
                'payment_initiated_from' => (request()->session()->has('payment_initiated_from')) ? request()->session()->get('payment_initiated_from', "") : "",
            ]]);
        }
        return response()->json(['status' => true, 'data' => $transaction->refresh()]);


        // return redirect()->back()->with('error', 'Could not initiate payment');
    }
}
