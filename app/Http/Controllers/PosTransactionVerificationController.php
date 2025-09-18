<?php

namespace App\Http\Controllers;

use App\Models\PosTransactionVerification;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class PosTransactionVerificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Admission/Applicants/BECE/POSAdmin');
    }

    public function get_paginated_pos_verification(Request $request)
    {
        $school = DB::table('pos_transaction_verifications')
                    ->select('schools.*', 'schools.address as sch_addr','schools.id AS schid', 'school_types.type',  'users.*',  'state_lgas.lganame', 'pos_transaction_verifications.*')
                    ->join('schools', 'schools.id', 'pos_transaction_verifications.school_id')
                    ->join('school_types', 'schools.school_type_id', '=', 'school_types.id')
                    ->join('school_admission_categories', 'schools.school_admission_category_id', '=','school_admission_categories.id')
                    ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
                    ->leftJoin('users', 'pos_transaction_verifications.treated_by', 'users.id')
                    ->orderBy('school_name', 'asc');

                    if($request->user()->ministry_staff){

                        switch ($request->user()->ministry_staff->ministry_staff_category) {
                            case 'subeb':
                                $school->where('schools.school_type_id',  1);
                                break;
                            case 'tescom':
                                $school->where('schools.school_type_id', '>', 1);
                                break;
            
                            default:
                                # code...
                                break;
                        }
                            
                    }              

        // Restrict query if auth user is zonal officer
        if($request->user()->ministry_staff && $request->user()->ministry_staff->staff_type == 'zonal'){
            $school->where('state_lga_id' , $request->user()->ministry_staff->zonal_lga_id);
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $school->where('state_lgas.id' , $request->input('filters.lga'));
            }

            if (!is_null($request->input('filters.school_type_id'))) {
                $school->where('school_type_id' , $request->input('filters.school_type_id'));
            }

            if (!is_null($request->input('filters.school_category'))) {
                $school->where('schools.school_category' , $request->input('filters.school_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $school->where(function($query) use ($request) {
                    $query->orWhere('school_name', 'like', '%'.$request->input('filters.search').'%')
                    ->orWhere('school_email', 'like', '%'.$request->input('filters.search').'%')
                    ->orWhere('school_code', 'like', '%'.$request->input('filters.search').'%')
                    ->orWhere('school_phone', 'like', '%'.$request->input('filters.search').'%');
                });
            }
        }

        $data = $school->paginate(20);
        return response()->json(['status' => true, 'data' => $data]);
    }

    
    public function declineTransaction()
    {
        PosTransactionVerification::where('transaction_batch_id', request()->transaction_batch_id)->update([
            'treated_by' => auth()->user()->id,
            'transaction_status' => 'declined',
            'treated_date' => Carbon::now()
        ]);

        return response()->json(['message' => "Transaction Declined"], 200);
    }

    public function approveTransaction(Request $request)
    {

        $auth = DB::select('select * from users where id = ?', [Auth::id()]);
        $hashedPassword = $auth[0]->password;
        if(Hash::check($request->password, $hashedPassword)){
            $res = [
                'status' => true,
                'message' => "POS payment Verification"
            ];
            DB::table('transactions')
                ->join('bece', 'transactions.transactionable_id', 'bece.id')
                ->where('transactions.batch_id', $request->transaction_batch_id)
                ->update([
                    'transactions.status' => 'approved',
                    'transactions.raw_response' => json_encode($res),
                    'transactions.pay_type' => 'pos',
                    'bece.is_paid' => 'yes'
                ]);
            PosTransactionVerification::where('transaction_batch_id', request()->transaction_batch_id)->update([
                'treated_by' => auth()->user()->id,
                'transaction_status' => 'approved'
            ]);
            return response()->json(['status' => true, 'message' => "Operation Successful"], 200);

        }else{
            return response()->json(['status' => false, 'message' => "Incorrect Password Supplied"], 500);
        }

        
        
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $duplicate = PosTransactionVerification::where([
            'school_id' => request()->school_id,
            'pay_code' => request()->pay_code,
            'transaction_batch_id' => request()->transaction['batch_id'],
            ])->get();
            

        $no_of_student = Transaction::where('batch_id', request()->transaction['batch_id'])->count();
        if(count($duplicate) > 0) return response(['message' => 'Duplicate entry detected'],405);

        $createEntry = PosTransactionVerification::create([
            'school_id' => request()->school_id,
            'pay_code' => request()->pay_code,
            'transaction_batch_id' => request()->transaction['batch_id'],
            'no_of_student' => $no_of_student,
            'proof_of_payment' => uploadAvater(request()->fileData, "avatars/pos_verification/", request()->school_id),
        ]);
        if($createEntry) return response('Added Successfully', 200);
        return response('Unable to add', 500);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PosTransactionVerification  $posTransactionVerification
     * @return \Illuminate\Http\Response
     */
    public function show(PosTransactionVerification $posTransactionVerification)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PosTransactionVerification  $posTransactionVerification
     * @return \Illuminate\Http\Response
     */
    public function edit(PosTransactionVerification $posTransactionVerification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PosTransactionVerification  $posTransactionVerification
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PosTransactionVerification $posTransactionVerification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PosTransactionVerification  $posTransactionVerification
     * @return \Illuminate\Http\Response
     */
    public function destroy(PosTransactionVerification $posTransactionVerification)
    {
        //
    }
}
