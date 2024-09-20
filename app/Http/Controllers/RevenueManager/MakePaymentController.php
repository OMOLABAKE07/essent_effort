<?php

namespace App\Http\Controllers\RevenueManager;

use Exception;
use Illuminate\Http\Request;

use App\Models\NewTransaction;
use App\Models\PaymentSchedule;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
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
}
