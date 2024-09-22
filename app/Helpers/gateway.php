<?php

use App\Models\NewTransaction;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\TenantGateway;
use Illuminate\Support\Facades\Http;

/*********************
 * Function to verify skoolPayment payment
 */


function verifySkoolPayment($transref, $user_id)
{


    $public_key = config('skoolPay.keys.public');

    $url = config('skoolPay.keys.url') . "/api/verify_transaction/".$transref;

    // $res = Http::get($url);
    $res = Http::withHeaders(['publicKey'=> $public_key])->get($url);
    $response = $res->json();

    if ($response['status'] == 'success') {
        $data = [
            'user_id' => $user_id,
            'transaction_reference_id' => $transref,
            'raw_response' => json_encode($response['data']),
            'amount' => $response['data']['original_amount'],
            'status' => strtolower($response['data']['transaction_status']) == 'approved' ? 'approved' : 'declined',
            // 'amount_paid' => $result['data']['payment']['chargedAmount'],
        ];
    } else {
        $data = [
            'user_id' => $user_id,
            'transaction_reference_id' => $transref,
            'raw_response' => $response['message'],
            'status' => 'declined',
            // 'amount_paid' => $result['data']['payment']['chargedAmount'],
        ];
    }

    return $data;
}

/*****************************
 * function to save gateway response to payment history
 */
function saveGatewayResponse($gatewayResponse)
{

    $transaction = NewTransaction::where('transaction_reference_id', $gatewayResponse['transaction_reference_id'])->where('paid_for', $gatewayResponse['user_id'])->get();

    foreach ($transaction as $key => $transaction) {
        $transaction->raw_response = $gatewayResponse['raw_response'];
        $transaction->status = $gatewayResponse['status'];

        $transaction->save();

        activity()
            ->withProperties($transaction)->log($transaction->status . ' transaction created for ' . $transaction->transaction_description);
    }


    return true;
}
