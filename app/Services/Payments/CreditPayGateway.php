<?php

namespace App\Services\Payments;

use Inertia\Inertia;
use App\Models\NewTransaction;
use Illuminate\Support\Facades\Http;

class CreditPayGateway implements GatewayInterface
{
    public function initiatePayment($param)
    {
        // dd($param['schedule']['payment_revenue']);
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
        $data['public_key'] = $param['schedule']['payment_gateway']['public_key'];
        $private_key = $param['schedule']['payment_gateway']['private_key'];
        $data['school_code'] = $param['schedule']['payment_gateway']['merchant_id'];
        $data['revenue_code'] = $param['schedule']['payment_revenue']['revenue_code'];
        $data['payment_head'] = $param['schedule']['payment_name']['name'];
        $data['charges_bearer'] = 'merchant'; //$param['schedule']->revenue_head->fee_bearer;
        $data['hash_type'] = $param['schedule']['payment_gateway']['enc_type'];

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
        // dd($data);
        if ($transactions->save()) {
            return Inertia::render('Revenue/Gateways/CreditPay/Index', ['data' => $data]);
        }


        return redirect()->back()->with('error', 'Could not initiate payment');
    }



    public function requeryPayment($param)
    {
        try {
            //code...
            $url = config('autocredit.url.creditpay') . "/api/v1/payment/new/transactions/verify-transaction?private_key={$param->payment_schedule->payment_gateway->private_key}&transaction_id={$param->transaction_reference_id}";

            $response = Http::get($url);

            $re_query_response = $response->json();

            $transaction = NewTransaction::where('batch_id', $param->transaction_reference_id)->firstOrFail();

            if ($re_query_response['status'] == 'success') {
                $transaction->amount_paid = $re_query_response['data']['amount'];
                $transaction->status = 'approved';
                $transaction->transaction_date = $re_query_response['data']['date_paid'];
            } else {
                $transaction->status = 'declined';
                $transaction->amount_paid = 0;
            }
            $transaction->raw_response = $re_query_response;
            $transaction->save();


            if (!request()->expectsJson()) {
                return Inertia::render('Gateways/CreditPay/Response', ['data' => [
                    'transaction' => collect($transaction->load('service_payable')->refresh())->all(),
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
