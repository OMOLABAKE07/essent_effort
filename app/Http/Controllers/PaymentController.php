<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\NewTransaction;
use App\Models\PaymentSlot;
use App\Models\Placement;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return inertia('Placement/Index');
    }


    public function make_payment_ce(Request $request)
    {
        #create a record in the transaction table
        $transaction_reference_id = Str::random(12) . time();

        $transaction = new Transaction([
            'transaction_reference_id' => $transaction_reference_id,
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'transaction_date' => Carbon::now()
        ]);

        $app = Applicant::where('id', $request->id)->first();

        $app->transactions()->save($transaction);

        $data = [];
        $data['application_id'] = $request->id;
        $data['request_id'] =  $transaction_reference_id;
        $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/payment/pay/callback_home";
        $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
        $data['customer_phone'] = Auth::user()->phone;
        $data['customer_id'] = $request->id;
        $data['amount'] = $request->amount;
        $data['customer_fname'] = $request->fname;
        $data['customer_lname'] = $request->lname;
        $data['pay_type'] = "Screening Test|" . $request->lname . "|" . $request->fname . "|" . $request->amount;
        $data['public_key'] = config('bpms.keys.public');
        $data['private_key'] = config('bpms.keys.private');
        $data['school_key'] = config('bpms.keys.school_key');
        $data['school_rev_code'] = config('bpms.keys.school_rev_code');
        $data['hash_type'] = 'sha256';
        $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";

        $data['hash_string'] = "request_id={$data['request_id']}"
            . "&callback_url={$data['callback_url']}"
            . "&customer_email={$data['customer_email']}"
            . "&customer_phone={$data['customer_email']}"
            . "&customer_first_name={$data['customer_email']}"
            . "&customer_first_name={$data['customer_email']}"
            . "&public-key={$data['public_key']}";
        $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);

        return Inertia::render('Admission/Applicants/Pay', ['data' => $data]);
        // return view('test',['data'=> $data]);

    }

    public function make_payment_transfer(Request $request)
    {
        // dd(time());
        // $phoneNum= 0
        #create a record in the transaction table
        $transaction_reference_id = Str::random(12) . time();

        $transaction = new Transaction([
            'transaction_reference_id' => $transaction_reference_id,
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'transaction_date' => Carbon::now()
        ]);

        $app = Applicant::where('id', $request->id)->first();

        $app->transactions()->save($transaction);

        $data = [];
        $data['application_id'] = $request->id;
        $data['request_id'] =  $transaction_reference_id;
        $data['callback_url'] = config('bpms.url.ogmoest_callback') . "/transfer/payment/callback_home";
        $data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
        $data['customer_phone'] = Auth::user()->phone ?? time();
        $data['customer_id'] = $request->id;
        $data['amount'] = $request->amount;
        $data['customer_fname'] = $request->fname;
        $data['customer_lname'] = $request->lname;
        $data['pay_type'] = "Screening Test|" . $request->lname . "|" . $request->fname . "|" . $request->amount;
        $data['public_key'] = config('bpms.keys.public');
        $data['private_key'] = config('bpms.keys.private');
        $data['school_key'] = config('bpms.keys.school_key');
        $data['school_rev_code'] = config('bpms.keys.school_rev_code');
        $data['hash_type'] = 'sha256';
        $data['url'] = config('bpms.url.edutams_bpms') . "/checkout/entry";

        $data['hash_string'] = "request_id={$data['request_id']}"
            . "&callback_url={$data['callback_url']}"
            . "&customer_email={$data['customer_email']}"
            . "&customer_phone={$data['customer_email']}"
            . "&customer_first_name={$data['customer_email']}"
            . "&customer_first_name={$data['customer_email']}"
            . "&public-key={$data['public_key']}";
        $data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);

        return Inertia::render('Admission/Applicants/Pay', ['data' => $data]);
        // return view('test',['data'=> $data]);

    }

    public function callback(Request $request)
    {

        $record = Transaction::where('transaction_reference_id', $request->request_id)->first();
        $payment = $this->verifyPayment($record);

        if (isset($payment['amount'])) {
            $record->status = $payment['status'];
            $record->amount = $payment['amount'];
        } else {
            $record->status = "DECLINED";
            $record->amount = 0.0;
        }
        $record->raw_response = $payment;
        $record->save();

        if ($payment['status'] == 'APPROVED') {
            Applicant::where('id', $record->transactionable_id)->update([
                'is_paid' => 'yes'
            ]);
        }


        return $record;
    }

    public function callback_autocredit(Request $request)
    {

        $record = Transaction::where('transaction_reference_id', $request->request_id)->first();
        $payment = $this->verifyAutocreditPayment($record);
        $status = $payment['status'] ?? false;

        if ($status == 'success') {
            $record->status = 'approved';
            $record->amount = $payment["data"]['amount'] ?? 500;
            //    Applicant::where('id', $record->transactionable_id)->update([
            //         'is_accepted' => 'yes',
            //         // 'admitted_school_id' => 'applicants.sch_choice_one',
            //    ]);
        } else {
            $record->status = "DECLINED";
            $record->amount = 0.0;
        }
        $record->raw_response = $payment;
        $record->save();
        // dd($payment['status']);

        if ($payment['status'] == 'success') {
            Applicant::where('id', $record->transactionable_id)->update([
                'is_paid' => 'yes'
            ]);
        }


        // if($payment['status'] == 'APPROVED'){
        //     Applicant::where('id', $record->transactionable_id)->update([
        //         'is_paid' => 'yes'
        //     ]);
        // }

        return $record;
    }

    public function callback_home(Request $request)
    {

        $record = Transaction::where('transaction_reference_id', $request->request_id)->first();
        $payment = $this->verifyPayment($record);

        if (isset($payment['amount'])) {
            $record->status = $payment['status'];
            $record->amount = $payment['amount'];
        } else {
            $record->status = "DECLINED";
            $record->amount = 0.0;
        }
        $record->raw_response = $payment;
        $record->save();

        if ($payment['status'] == 'APPROVED') {
            Applicant::where('id', $record->transactionable_id)->update([
                'is_paid' => 'yes'
            ]);
        }


        return Inertia::render('Admission/Applicants/CE/Index');
    }

    public function initiate_placement(Request $request)
    {
        $application_no = "OG-TRANS-" . mt_rand(1000000000, 9999999999);
        $prevSchLga = School::where('id', $request->prev_sch_id)->first();
        $check_img = explode(':', $request->image);

        if ($check_img[0] == 'http' || $check_img[0] == 'https') {
            $image = $request->image;
        } else {
            //  get the uploaded file from the base64 encoded format and store in variable
            if (strpos($request->image, ',') !== false) {
                $data = explode(',', $request->image)[1];
            }

            $data = base64_decode($data);                                                   //   decode base64 encoded file and store in variable
            $path = storage_path('app/public/Placement/images/');         //   define the file storage path to store the file 
            $filename = time() . '.png';                                                      //   define a default file name

            //  check if file storage path already exists. If No, create a new one 
            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            //  save file in file storage path
            file_put_contents($path . $filename, $data);
            $image = asset('storage/Placement/images/' . $filename);
        }

        $placement = Placement::where('id', $request->id)->first();

        $placement->lname = $request->lname;
        $placement->fname = $request->fname;
        $placement->dob = $request->dob;
        $placement->address = $request->address;
        $placement->lga_id = $request->lga_id;
        $placement->physical_challeng = $request->physical_challeng;
        $placement->physical_challeng_details = implode(" , ", $request->physical_challeng_details);
        $placement->parent_id = $request->user()->id;
        $placement->mname = $request->mname;
        $placement->gender = $request->gender;
        $placement->image = $image;
        $placement->application_number = $application_no;
        $placement->prev_sch_id = $request->prev_sch_id;
        $placement->prev_sch_name = $request->prev_sch_name;
        $placement->prev_sch_lga_id = $prevSchLga ? $prevSchLga->state_lga_id : NULL;
        $placement->prev_sch_year_one = $request->prev_sch_year_one;
        $placement->prev_sch_cur_class = $request->prev_sch_cur_class;
        $placement->sch_choice = $request->sch_choice;
        $placement->form_submit_status = 'completed';

        $placement->save();

        return response()->json(['status' => true, 'data' => $placement], 200);
    }

    public function initiate_placement_for_existing_applicant(Request $request)
    {
        $sess_id = $request->placementYearId;
        $user_id =  $request->id;

        if (!is_null($request->cardPin) && !is_null($request->cardSn)) {
            if (!$this->card_is_valid($request->cardSn, $request->cardPin)) {
                return response()->json(['status' => false, 'message' => 'INVALID SCRATCH CARD.']);
            }
        }

        $application = Placement::where(['applicant_id' => $user_id, 'placement_session' => $sess_id])->get();

        // foreach ($application as $value) {
        //     if ($value->approval_status != 'approved') {
        //         return response()->json(['message' => 'You have an untreated placement request'], 280);
        //     }
        // }

        $placement_history = Placement::create([
            'applicant_id' => $user_id,
            'placement_session' => $request->placementYearId
        ]);
        return response()->json(['status' => true, 'data' => $user_id], 200);
    }

    public function initiate_basic_placement(Request $request)
    {
        $applicant = Placement::where([
            'lname' => $request->lname,
            'fname' => $request->fname,
            'mname' => $request->mname,
            'dob' => $request->dob,
            'gender' => $request->gender
        ])->count();

        if ($applicant > 0) {
            return response()->json(['status' => false, 'message' => 'An application with this information already exist. Please, check the information supplied or contact support']);
        }

        if ($request->type == 'scratch_card' && !$this->card_is_valid($request->card_sn, $request->card_pin)) {
            return response()->json(['status' => false, 'message' => 'INVALID SCRATCH CARD.']);
        }

        $form_no = "OG-TRANS-" . mt_rand(1000000000, 9999999999);

        $placement = Placement::create([
            'lname' => $request->lname,
            'fname' => $request->fname,
            'dob' => $request->dob,
            'parent_id' => auth()->user()->id,
            'mname' => $request->mname,
            'gender' => $request->gender,
            'image' => "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848",
            'placement_session' => $request->placementYearId
        ]);

        return response()->json(['status' => true, 'message' => "Operation Successful"]);
    }

    public function get_applicant_details(Request $request)
    {
        $placement_id = $request->id;
        $applicant = Placement::where('id', $placement_id)->first();

        $dob = $applicant->dob;
        $age = Carbon::parse($dob)->age;
        $applicant->age = $age;

        return $applicant;
    }

    public function fetch_applicants()
    {
        $applicants = Placement::where('parent_id', Auth::user()->id)->get();

        return $applicants;
    }

    public function fetch_payment_history(Request $request, $user_id)
    {
        $applicant = Applicant::where('id', $user_id)->first();
        $history = Transaction::where('transactionable_id', $user_id)->get();

        foreach ($history as $value) {

            $value['raw_response'] = json_decode($value['raw_response'], true);
        }


        return  response()->json(['history' => $history, 'user' => $applicant]);
    }

    public function print_form(Request $request)
    {
        $id = $request->get('id');
        return inertia('Placement/PrintForm', ['applicant_id' => $id]);
    }

    public function verifySkoolPayPayment(Request $request, $transRef)
    {
        $transaction = NewTransaction::where('batch_id', $transRef)
                            ->orWhere('transaction_reference_id', $transRef)
                            ->first();
                            

        $gateway_response = verifySkoolPayment($transRef, $transaction->user_id);
        
        if ($gateway_response) {
            $status = $gateway_response['status'] ?? false;

            if ($status == 'approved') {
                $amount = $gateway_response['amount'] ?? 0;
                if ($amount < $transaction->expected_amount) return response('Invalid amount', 400);
                NewTransaction::where('batch_id', $transRef)
                    ->orWhere('transaction_reference_id', $transRef)
                    ->update([
                        'status' => 'approved',
                        'amount_paid' => $gateway_response['amount'],
                        'raw_response' => $gateway_response
                    ]);

                PaymentSlot::where('reference_id', $transaction->transaction_reference_id)->update([
                    'status' =>  'approved'
                ]);
                
            } else {
                NewTransaction::where('batch_id', $transRef)
                            ->orWhere('transaction_reference_id', $transRef)
                            ->update([
                                'status' => 'declined',
                                'amount_paid' => 0.0,
                                'raw_response' => $gateway_response
                            ]);
                PaymentSlot::where('reference_id', $transaction->transaction_reference_id)->update([
                    'status' => 'declined'
                ]);
            }

            return response()->json(['status' => true,'message' => 'Payment successful'], 200);
        }
    }

    private function verifyPayment($data)
    {

        $post_data = [
            'public_key' => config('bpms.keys.public'),
            'school_code' => config('bpms.keys.school_key'),
            'request_id' => $data['transaction_reference_id'],
        ];
        $response = Http::withBody(json_encode($post_data), 'application/json')
            ->post(config('bpms.url.edutams_bpms') . '/checkout/re-query');

        return $response->json();
    }

    private function verifyAutocreditPayment($data)
    {
        $transref = $data['transaction_reference_id'];
        $private_key = config('autocredit.keys.private');
        $credit_pay_url = config('autocredit.url.creditpay');

        $url = $credit_pay_url."/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref";
        $response = Http::get($url);
        return $response->json();
    }

    public function show_transaction_history_page(Request $request)
    {
        $user_id = $request->get('id');

        return Inertia::render('Placement/TransactionHistory', ['applicant_id' => $user_id]);
    }

    public function fetch_transaction_history(Request $request)
    {
        $user_id = $request->id;

        $history = Transaction::where(['transactionable_id' => $user_id, 'user_id' =>  Auth::user()->id])->get();

        return $history;
    }

    public function show_placement_settings_page(Request $request)
    {
        return Inertia::render('Placement/PaymentSettings');
    }

    public function create_placement_settings(Request $request)
    {
        $session_id = $request->sessionId;

        $pay_setting = TransferPaymentSetting::firstOrNew([
            'transfer_session' => $session_id
        ]);
        $pay_setting->pay_setting = $request->payMethod;
        $pay_setting->save();

        return true;
    }

    public function fetch_placement_settings(Request $request)
    {
        $session_id = $request->placementSession;

        $pay_setting = TransferPaymentSetting::where('placement_session', $session_id)->first();

        return $pay_setting;
    }

    private function card_is_valid($card_sn, $card_pin)
    {
        $card = Card::where(['card_sn' => $card_sn, 'card_pin' => $card_pin, 'status' => 'unused'])->count();
        if ($card > 0) {
            return true;
        } else {
            return false;
        }
    }
    
}
