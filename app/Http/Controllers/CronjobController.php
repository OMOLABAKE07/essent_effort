<?php

namespace App\Http\Controllers;

use App\Models\NewTransaction;
use App\Models\PaymentSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CronjobController extends Controller
{
    public function updatePendingPayments()
    {
        $today = Carbon::today()->toDateString();
        return $all_transactions = NewTransaction::without(['payment_schedule', 'payer', 'pay_for'])
            ->whereDate('created_at', $today)
            ->where('status', 'pending')
            ->where('expected_amount', 500)
            ->limit(500)->get();
        foreach ($all_transactions as $key => $value) {
            // update transaction table for the successful transactions
            $record = NewTransaction::where('transaction_reference_id', $value->transaction_reference_id)->first();
            $payment = $this->verifyAutocreditPayment($record);
            $status = $payment['status'] ?? false;
            if (isset($payment["data"]) && $payment["data"]["amount"] < $record->expected_amount) {
                dd("You are trying to process a wrong payment. Watch your back!!!");
            }
            if ($status == 'success') {
                $record->status = 'approved';
                $record->amount_paid = $payment["data"]['amount'] ?? 500;
                PaymentSlot::where('reference_id', $record->transaction_reference_id)->update([
                    'status' =>  'approved'
                ]);
            } else {
                $record->status = "DECLINED";
                $record->amount_paid = 0.0;
                PaymentSlot::where('reference_id', $record->transaction_reference_id)->update([
                    'status' => 'declined'
                ]);
            }
            $record->raw_response = $payment;
            $record->save();
        }
        return 'done';
    }

    private function verifyAutocreditPayment($data)
    {
        $transref = $data['transaction_reference_id'];
        $private_key = config('autocredit.keys.private');
        $url = config('autocredit.url.creditpay') . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref";
        $response = Http::get($url);
        return $response->json();
    }
}
