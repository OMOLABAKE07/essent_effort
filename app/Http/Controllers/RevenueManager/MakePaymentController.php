<?php

namespace App\Http\Controllers\RevenueManager;

use Exception;
use Illuminate\Http\Request;

use App\Models\NewTransaction;
use App\Models\PaymentSchedule;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

class MakePaymentController extends Controller
{
    private $gateway;
    private $schedule;



    public function initiate(Request $request)
    {
        // dd($request->input('applicant.user_id'));
        // dd($request->input('applicant.user.id'));
        // $request->validate([
        //
        //     'schedule_id' => 'required',
        //     'schedule_amount' => 'required',
        //
        // ]);
        //This keep track of the page that initaite the payment. this page will be redirected
        //to after payment is complete


        $this->schedule = PaymentSchedule::where('id', $request->input('payable.payment_schedule_id'))->firstOrFail();
        // dd($this->schedule);
        $getways = [
            'ticrms' => 'App\Services\Payments\TicrmsGateway',
            'creditpay' => 'App\Services\Payments\CreditPayGateway',
            'skoolpay' => 'App\Services\Payments\SkoolPayGateway',
        ];

        if (!key_exists($this->schedule->payment_gateway->gateway_slug, $getways)) {
            throw new Exception("Could not build the payment gateway Engine");
        }

        $this->gateway = new $getways[$this->schedule->payment_gateway->gateway_slug];
        // dd($this->gateway);

        $pay_parameters = [
            'user' => [
                'id' => $request->user()->id,
                'lname' => $request->user()->lname,
                'fname' => $request->user()->fname,
                'mname' => $request->user()->mname,
                'phone' => $request->user()->phone ?? '08074000367',
                'email' => $request->user()->email ?? $request->user()->userid . "@ogsera.ogunstate.gov.ng",
                'address' => $request->user()->address ? $request->user()->address : 'Institution Address',
            ],
            'pay_for' => $request->input('applicant.user.id'),
            'schedule' => $this->schedule,
            'description' => $this->schedule->session->session_name . ' ' . $this->schedule->payment_name->name,
            'amount' => $this->schedule->amount,
        ];
        // dd($pay_parameters);

        $fullname = auth()->user()->lname . ' ' . auth()->user()->fname . '(' . auth()->user()->email . ')';
        activity()
            ->log($fullname . 'Initiated a Payemt');
        return $this->gateway->initiatePayment($pay_parameters);
    }



    public function callbackResponse(Request $request)
    {
        try {
            $trans_id = "";
            if ($request->has('request_id')) {
                $trans_id = $request->input('request_id');
            }

            if ($request->has('transaction_id')) {
                $trans_id = $request->input('transaction_id');
            }

            $transaction = NewTransaction::where('batch_id', $trans_id)->firstOrFail();
            if (empty($transaction)) {
                return response()->json(['status' => true, 'message' => "Incorrect batch id provided"], 500);
            }

            // $exist = NewTransaction::where('paid_for', $transaction->paid_for)
            //     ->where(['payment_schedule_id' => $transaction->payment_schedule_id, 'status' => 'approved'])
            //     ->exists();

            // if ($exist) {
            //     return response()->json(['status' => true, 'message' => "There is an approved trasaction for some of the learners in this payment batch"], 500);
            // }

            $this->schedule = $transaction->payment_schedule;
            $getways = [
                'ticrms' => 'App\Services\Payments\TicrmsGateway',
                'creditpay' => 'App\Services\Payments\CreditPayGateway',
                'skoolpay' => 'App\Services\Payments\SkoolPayGateway',
            ];

            if (!key_exists($this->schedule->payment_gateway->gateway_slug, $getways)) {
                throw new Exception("Could not build the payment gateway Engine");
            }

            $this->gateway = new $getways[$this->schedule->payment_gateway->gateway_slug];
            return $this->gateway->requeryPayment($transaction);
        } catch (\Exception $th) {
            return $th->getMessage();
        }
    }

    public function callbackForBulkPayment(Request $request)
    {
        try {
            // this will get everybody in that batch
            $record = NewTransaction::where(['batch_id' => $request->request_id])->get();
            if (empty($record)) {
                return response()->json(['status' => true, 'message' => "Incorrect batch id provided"], 500);
            }
            $userIds = collect($record)->pluck('paid_for')->toArray();
            // query the transaction to get the gateway
            $paymentInfo =  NewTransaction::join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
                ->join('payment_gateways as pg', 'pg.id', 'ps.payment_gateway_id')
                ->where('batch_id', $request->request_id)->first()->toArray();

            // test the gateway
            if ($paymentInfo['payment_schedule']['payment_gateway']['gateway_slug'] == 'skoolpay') {
                return $this->verifyBulkPayment($request->request_id);
            }

            if ($paymentInfo['payment_schedule']['payment_gateway']['gateway_slug'] == 'ticrms') {
                return $this->verifyPaymentTicrms($request->request_id);
            }


            $record = NewTransaction::where(['batch_id' => $request->request_id])->get();
            return $record;
        } catch (\Exception $e) {
            // Handle the exception
            return "Error: " . $e->getMessage();
        }
    }



    private function verifyBulkPayment($batch_id)
    {
        $paymentInfo =  NewTransaction::join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('payment_gateways as pg', 'pg.id', 'ps.payment_gateway_id')
            ->where('batch_id', $batch_id);
        $countStudent =    $paymentInfo->count();
        $paymentInfo = $paymentInfo->first()->toArray();
        $public_key = config('skoolPay.keys.public');

        $url = config('skoolPay.keys.url') . "/api/verify_transaction/" . $batch_id;

        // $res = Http::get($url);
        $res = Http::withHeaders(['publicKey' => $public_key])->get($url);
        $response = $res->json();


        if (($response['status'] == 'success' && $response['data']['transaction_status'] == 'approved') && $response['data']['original_amount'] >= $paymentInfo['expected_amount']) {
            DB::table('new_transactions')
                ->where('new_transactions.batch_id', $batch_id)
                ->update([
                    'new_transactions.status' => 'approved',
                    'new_transactions.raw_response' => $response,
                    'new_transactions.amount_paid' => $response['data']['original_amount'] / $countStudent
                ]);
        } else {
            if (!is_null($batch_id)) {
                $record = NewTransaction::where(['batch_id' => $batch_id])->update([
                    'status' => "DECLINED",
                    'raw_response' => $response
                ]);
            }
        }

        return $response;
    }

    private function verifyPaymentTicrms($batch_id)
    {

        $paymentInfo =  NewTransaction::join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
            ->join('payment_gateways as pg', 'pg.id', 'ps.payment_gateway_id')
            ->where('batch_id', $batch_id);

        $countStudent = $paymentInfo->count();
        $paymentInfo = $paymentInfo->first()->toArray();

        $post_data = [
            'public_key' => $paymentInfo['payment_schedule']['payment_gateway']['public_key'],
            'school_code' => $paymentInfo['payment_schedule']['payment_gateway']['merchant_id'],
            'request_id' => $batch_id,
        ];

        $response = Http::withBody(json_encode($post_data), 'application/json')
            ->post(config('bpms.url.edutams_bpms') . '/checkout/re-query');

        $payment =  $response->json();
        if (
            isset($payment['amount'])
            && $payment['amount'] >= $paymentInfo['expected_amount']
        ) {

            DB::table('new_transactions')
                // ->join('new_beces', 'new_transactions.paid_for', 'bece.id')
                ->where('new_transactions.batch_id', $batch_id)
                ->update([
                    'new_transactions.status' => $payment['status'],
                    'new_transactions.raw_response' => $payment,
                    'new_transactions.amount_paid' => $payment['amount'] / $countStudent,
                    'new_transactions.ogun_pay_code' => $payment['payment_code'],
                    'new_transactions.ogun_pay_url' => $payment['payment_url'],
                    'new_transactions.transaction_reference_number' => $payment['transaction_reference_number'],
                ]);
        } else {
            if (!is_null($batch_id)) {
                $record = NewTransaction::where(['batch_id' => $batch_id])->update([
                    'status' => "DECLINED",
                    'raw_response' => $payment
                ]);
            }
        }

        return $payment;
    }
}
