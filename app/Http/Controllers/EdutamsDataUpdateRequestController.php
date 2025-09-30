<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Bece;
use App\Models\User;
use Inertia\Inertia;
use App\Models\Applicant;
use App\Models\Classes;
use App\Models\ClassProgramme;
use App\Models\ClassSchool;
use App\Models\PaymentName;
use Illuminate\Support\Str;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\NewTransaction;
use App\Models\PaymentSchedule;
use App\Models\DataUpdaterequest;
use App\Models\NewBece;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use PDF;

class EdutamsDataUpdateRequestController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		return Inertia::render("DataUpdateRequest/Index");
	}
	public function clientIndex()
	{
		return Inertia::render("DataUpdateRequest/Client/Index");
	}


	public function get_paginated_records(Request $request)
	{
		$data = DataUpdaterequest::with(['lga', 'school']);
		if ($request->has('filters') && isset($request->filters['status'])) {
			$data->where('status', $request->filters['status']);
		}

		if ($request->has('filters') && isset($request->filters['lga'])) {
			$data->whereHas('school',  function ($q) use ($request) {
				$q->where('state_lga_id', $request->filters['lga']);
			});
		}
		if ($request->has('filters') && isset($request->filters['session_id'])) {
			$data->where('session_id', $request->filters['session_id']);
		}
		if ($request->has('filters') && isset($request->filters['search'])) {
			$searchData = $request->filters['search'];
			$data->where(function ($query) use ($searchData) {
				$query->where('lname', 'LIKE', "%$searchData%")
					->orWhere('fname', 'LIKE', "%$searchData%")
					->orWhere('mname', 'LIKE', "%$searchData%")
					->orWhere('email', 'LIKE', "%$searchData%")
					->orWhere('userid', 'LIKE', "%$searchData%");
			});
		}
		$data = $data->orderBy('created_at', 'desc')->paginate(40);
		return response($data, 200);
	}

	public function analytics(Request $request)
	{
		$analytics = DataUpdaterequest::selectRaw('COUNT(*) as total_applicants,
				SUM(CASE WHEN status= "processing" THEN 1 ELSE 0 END) as total_processing_applicants,
				SUM(CASE WHEN status= "declined" THEN 1 ELSE 0 END) as total_declined_applicants,
				SUM(CASE WHEN status= "approved" THEN 1 ELSE 0 END) as total_approved_applicants');
		if ($request->has('filters')) {
			if (!is_null($request->input('filters.session_id'))) {
				$analytics->where('session_id', $request->input('filters.session_id'));
			}
		}
		return $analytics->first();
	}

	public function reverse($id)
	{
		$data = DataUpdaterequest::where('id', $id)->first();
		if (empty($data)) {
			return response()->json(['message' => 'Record not found'], 400);
		}
		$data->status = 'processing';
		$data->save();
		return response()->json(['message' => 'Action Sucessfull'], 200);
	}

	public function change_status(Request $request)
	{
		$data = DataUpdaterequest::with('school')->where([
			'id' => $request->id
		])->first();

		$messg = auth()->user()->fname . auth()->user()->lname . " Changed Data update request status of " . $data->school->school_name . " to " . $request->status;
		if ($request->status == "approved") {

			$prevClassProgramme = $data->initial_data['userRecords']['user_class_programme_id'];
			$data->status = "approved";
			$data->save();
			$post_data = $data->fresh();

			// dd($post_data->toArray());


			//Connect to Edutams Basic using webhook url
			if (!is_null($data->webhook_url)) {
				$getSchoolInfo = Http::withHeaders([
					'Content-Type' => 'application/json',
					'Accept' => 'application/json, text/plain, */*'
				])->post($data->webhook_url, $post_data->toArray());

				// dd($getSchoolInfo->json());
				// $data=json_decode($getSchoolInfo->body(), true);

				if (!$getSchoolInfo) {
					$data = DataUpdaterequest::where([
						'id' => $request->id
					])->first()->update([
						'status' => 'processing'
					]);
					return response()->json(['message' => 'Unable to process webhook request'], 400);
				}
			}
			$updateUserRecord = User::with('student')->where('userid', $post_data->userid)->first();

			if (!empty($post_data->fname)) {
				$updateUserRecord->fname = $post_data->fname;
			}

			if (!empty($post_data->lname)) {
				$updateUserRecord->lname = $post_data->lname;
			}

			if (!is_null($post_data->mname)) {
				$updateUserRecord->mname = $post_data->mname;
			}
			if (!is_null($post_data->sex)) {
				$updateUserRecord->sex = $post_data->sex;
			}
			if (!is_null($post_data->address)) {
				$updateUserRecord->address = $post_data->address;
			}
			if (!is_null($post_data->dob)) {
				$updateUserRecord->dob = $post_data->dob;
			}
			if (!is_null($post_data->lga_id)) {
				$updateUserRecord->lga_id = $post_data->lga_id;
			}
			if (!is_null($post_data->religion)) {
				$updateUserRecord->religion = $post_data->religion;
			}

			// dd($updateUserRecord);
			if (!empty($post_data->image)) {
				$updateUserRecord->image = $post_data->image;
			}
			$updateUserRecord->save();
			$updateUserRecord->fresh();
			$applicant = Applicant::where('learner_id', $updateUserRecord->userid)->first();
			if (!is_null($applicant)) {
				if (!is_null($updateUserRecord->fname)) {
					$applicant->fname = $updateUserRecord->fname;
				}
				if (!is_null($updateUserRecord->lname)) {
					$applicant->lname = $updateUserRecord->lname;
				}
				if (!is_null($updateUserRecord->mname)) {
					$applicant->mname = $updateUserRecord->mname;
				}
				if (!is_null($updateUserRecord->gender)) {
					$applicant->gender = $updateUserRecord->gender;
				}
				if (!is_null($updateUserRecord->dob)) {
					$applicant->dob = $updateUserRecord->dob;
				}
				if (!is_null($updateUserRecord->address)) {
					$applicant->address = $updateUserRecord->address;
				}
				if (!is_null($updateUserRecord->lga_id)) {
					$applicant->lga_id = $updateUserRecord->lga_id;
				}


				if (!empty($post_data->image)) {
					$applicant->image = $updateUserRecord->image;
				}
				$applicant->save();
			}

			$class_school = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->select('class_schools.*')
				->where(['cp.id' => $post_data->class_programme_id, 'class_schools.school_id' => $updateUserRecord->student->school_id])->first();
			// return $updateUserRecord;
			// dd($class_school, $post_data->session_id);

			// dd($updateUserRecord->id, $post_data->session_id, $updateUserRecord->student->school_id);
			$updateStudentClass = Registration::join('session_terms as st', 'st.id', 'registrations.session_term_id')
				->where([
					'st.session_id' => $post_data->session_id,
					'user_id' => $updateUserRecord->id,
					'school_id' => $updateUserRecord->student->school_id
				])->first();
			// dd($updateStudentClass, 31332323);
			$updateStudentClass->class_school_id = $class_school->id;
			$updateStudentClass->save();
		} else {
			$data->declination_message = $request->message;
			$data->status = "declined";
			$data->save();
			$post_data = $data->fresh();

			if (!empty($data->webhook_url)) {
				//Connect to Edutams Basic using webhook url
				try {
					$getSchoolInfo = Http::withHeaders([
						'Content-Type' => 'application/json',
						'Accept' => 'application/json, text/plain, */*'
					])->post($data->webhook_url, $post_data->toArray());
					// $data=json_decode($getSchoolInfo->body(), true);
				} catch (\Throwable $th) {
					// dd($th->getMessage());
					$data = DataUpdaterequest::where([
						'id' => $request->id
					])->first()->update([
						'status' => 'processing',
						'declination_message' => ''
					]);
					return response()->json($th->getMessage(), 400);
				}
			}


			return true;
		}

		activity()->log($messg);

		return true;
	}


	public function payment_receipt($transaction_id)
	{


		$data = DataUpdaterequest::leftJoin('schools', 'schools.id', 'data_update_requests.school_id')
			->join('users', 'users.userid', 'data_update_requests.userid')
			->join('new_transactions', 'new_transactions.paid_for', 'users.id')
			->where('transaction_reference_id', $transaction_id)
			->where('new_transactions.status', 'approved')
			->first();

		$pdf = PDF::chunkLoadView('<html-separator/>', 'ce_payment_receipt', ['data' => $data]);
		return $pdf->stream('document.pdf');
	}

	public function get_paginated_records_client(Request $request)
	{
		try {
			$school_id = $request->user()->teacher->school->id;

			if (is_null($school_id)) {
				return response()->json([
					'message' => 'Only SPA can Access This Page',
					'status' => false
				], 500);
			}

			$data = DataUpdaterequest::with(['lga', 'school'])
				->leftJoin('users as u', 'u.userid', '=', 'data_update_requests.userid')
				->leftJoin('new_transactions as nt', function ($join) {
					$join->on('nt.paid_for', '=', 'u.id')
						->on('nt.data_update_field', '=', 'data_update_requests.data_update_field')
						->where('nt.status', 'approved');
				})
				->leftJoin('payment_schedules as ps', 'ps.id', '=', 'nt.payment_schedule_id')
				->leftJoin('payment_names as pn', 'pn.id', '=', 'ps.payment_name_id')
				->where(function ($query) {
					$query->where('pn.code', 'change_of_data_fee')
						->orWhereNull('data_update_requests.data_update_field');
				})
				->where('data_update_requests.school_id', $school_id)
				->where(function ($query) {
					$query->where('nt.status', 'approved')->orWhereNull('nt.status');
				});

			if ($request->has('filters') && isset($request->filters['status'])) {
				$data->where('data_update_requests.status', $request->filters['status']);
			}

			$data = $data->select(
				'data_update_requests.*',
				'data_update_requests.id as dup_id',
				'nt.data_update_field as nt_data_update_field',
				'nt.id as transaction_id',
				'nt.status as new_status'
			)
				->groupBy('data_update_requests.id')
				->orderBy('data_update_requests.created_at', 'desc')
				->paginate(40);

			return response()->json([
				'data' => $data,
				'status' => true
			], 200);
		} catch (\Exception $e) {
			return response()->json([
				'error' => $e->getMessage(),
				'status' => false
			], 500);
		}
	}


	public function get_payment_schedule_for_change_of_data(Request $request)
	{
		$activeSesId = getActiveSessionTerm()->session_id;
		$payment_schedule = PaymentName::join('payment_schedules', 'payment_names.id', '=', 'payment_schedules.payment_name_id')
			->where('code', 'change_of_data_fee')
			->where('payment_schedules.session_id', $activeSesId)->select('payment_schedules.*', 'payment_names.*', 'payment_schedules.id as schedule_id', 'payment_names.id as pay_name_id')
			->first();
		return response()->json(['status' => true, 'data' =>  $payment_schedule], 200);
	}

	public function getClasses(Request $request, $school_id)
	{
		try {
			$session_term_id = getActiveSessionTerm()->id;
			$current_user_class_programme_id = $request->current_user_class_programme_id;
			$userid = $request->userid;


			$class_prog = ClassProgramme::join('class_descriptions as cd', 'class_programmes.id', 'cd.class_programme_id')
				->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
				->select('class_programmes.*')->where('cs.school_id', $school_id)
				->where('class_programmes.id', $current_user_class_programme_id)->first();


			$reg_query = Registration::without(['school', 'session_term', 'subjects', 'attendanceAffectivePsychomotor'])
				->join('users as u', 'u.id', 'registrations.user_id')
				->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
				->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->where('registrations.school_id',  $school_id)
				->where('cp.programme_id', $class_prog->programme_id)
				->where('u.id', $userid)
				->where('registrations.session_term_id', $session_term_id)
				->first();


			$class_school_id = $reg_query->class_school_id;

			$currentclass  = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->join('programmes', 'cp.programme_id', 'programmes.id')
				->join('classes as cls', 'cls.id', 'cp.classes_id')
				->select('cls.name', 'cd.name as armname', 'cls.id as id', 'class_schools.school_id', 'programmes.name as prog_name', 'cp.id as class_programme_id', 'cls.division_id')
				->where('class_schools.id',  $class_school_id)
				->first();


			if ($currentclass) {
				$nextclassId = $currentclass->id + 1;


				$next_class = Classes::find($nextclassId);
				if (!$next_class) {
					return  $class_school_id;
				}

				$nextclassorder = $next_class->status == 'inactive' ? $currentclass->id + 2 : $currentclass->id + 1;

				$next_class_school = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
					->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
					->join('programmes', 'cp.programme_id', 'programmes.id')
					->join('classes as cls', 'cls.id', 'cp.classes_id')
					->select('cls.name', 'cd.name as armname', 'class_schools.id as id', 'programmes.name as prog_name', 'cp.id as class_programme_id')
					->where([
						'cls.id' => $nextclassorder,
						'class_schools.school_id' => $currentclass->school_id,
						'cd.name' => $currentclass->armname
					]);

				return $next_class_school->get();
			}
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}


	public function check_payment(Request $request)
	{
		$lin = $request->lin;
		$record = NewTransaction::select('new_transactions.id', 'new_transactions.data_update_field', 'durs.status')
			->distinct()
			->join('users as u', 'u.id', '=', 'new_transactions.paid_for')
			->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
			->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
			->join('data_update_requests as durs', 'durs.userid', 'u.userid')
			->where('u.userid', $lin)
			->where('pn.code', "change_of_data_fee")
			->where('new_transactions.status', "approved")
			->where('durs.status', "processing")
			->where('new_transactions.data_update_field', $request->data_update_field)
			->first();

		if (empty($record)) {
			return response()->json(['message' => 'No Processing data Request yet', 'status' => false], 200);
		}
		return response()->json(['message' => 'fetched', 'status' => true, 'data' => $record], 200);
	}


	public function change_request_edit(Request $request)
	{
		$lin = $request->data['lin'];
		$check = NewTransaction::join('users as u', 'u.id', '=', 'new_transactions.paid_for')
			->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
			->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
			->join('data_update_requests as durs', 'durs.userid', 'u.userid')
			->where('u.userid', $lin)
			->where('pn.code', "change_of_data_fee")
			->where('new_transactions.status', "approved")
			->where('durs.status', "processing")
			->first();

		if (is_null($check)) {
			return response()->json(['message' => 'Thief,Go and payment your payment!!!', 'status' => false], 200);
		}
		$school_id = $request->user()->teacher->school->id;
		$path = 'avatars/dataupdate/';
		$data = DataUpdaterequest::with('school')->where([
			'id' => $request->data["id"],
		])->first();

		$base64_image = $request->data["image"] ?? null;
		if (!check_base64_image($base64_image)) {
			return response()->json(['status' => false, 'message' => "Image should be in base 64 format"], 500);
		}

		if ($check->data_update_field == 'surname') {
			$data->lname = $request->data["lname"];
		} elseif ($check->data_update_field == 'first_name') {
			$data->fname = $request->data["fname"];
		} elseif ($check->data_update_field == 'middle_name') {
			$data->mname = $request->data["mname"];
		} elseif ($check->data_update_field == 'date_of_birth') {
			$data->dob = $request->data["dob"];
		} elseif ($check->data_update_field == 'address') {
			$data->address = $request->data["address"];
		} elseif ($check->data_update_field == 'religion') {
			$data->religion = $request->data["religion"];
		} elseif ($check->data_update_field == 'state_of_origin' || $check->data_update_field == 'lga_of_origin') {
			$data->lga_id = $request->data["lga_id"];
		} elseif ($check->data_update_field == 'class_with_document_upload') {
			$data->class_programme_id = $request->data["class_programme_id"];
			$data->class_name = $request->data["class_name"];
			$data->change_of_data_prove = $this->fileUpload($request->data["file"], $path);
		} elseif ($check->data_update_field == 'sex') {
			$data->sex = $request->data["sex"];
		}
		// $messg = auth()->user()->fname . auth()->user()->lname . " Changed Data update request status of " . $data->school->school_name . " to " . $request->status;
		$data->image = (!$base64_image) ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($base64_image, $path, $data->reference_id ?? uniqid());
		$data->save();

		if ($data) {
			return response()->json(['status' => true, 'message' => "Change Of Data Requested Successfully"], 200);
		} else {
			return response()->json(['status' => false, 'message' => "Unable To Update Data"], 500);
		}
	}

	public function fileUpload($file)
	{
		$page_link = uniqid();
		$imageName = "";
		$data = explode(',', $file)[1];
		$data = base64_decode($data);
		$path = storage_path('app/public/images/');
		$extension = explode('/', explode(':', substr($file, 0, strpos($file, ';')))[1])[1];
		$filename = $page_link . '.' . $extension;
		//  check if file storage path already exists. If No, create a new one
		if (!File::isDirectory($path)) {
			File::makeDirectory($path, 0777, true, true);
		}
		//  save file in file storage path
		file_put_contents($path . $filename, $data);
		return url('/') . '/storage/images/' . $filename;
		// $value->imgdat = $filename;
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function get_learner_with_lin(Request $request)
	{
		$school_id = $request->user()->teacher->school->id;
		$activeSesId = getActiveSessionTerm()->id;
		$student = User::with('userGuardian')
			->join('students as s', 's.user_id', 'users.id')
			->join('schools as sch', 'sch.id', 's.school_id')
			->leftJoin('registrations as r', function ($join) use ($activeSesId) {
				$join->on('r.user_id', '=', 'users.id')
					->where('r.session_term_id', $activeSesId);

				// ->orderBy('r.registration_date', 'desc')->limit(1);
			})
			->leftJoin('class_schools', 'class_schools.id', 'r.class_school_id')
			->leftJoin('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
			->leftJoin('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
			->leftJoin('classes', 'classes.id', 'class_programmes.classes_id')
			->where('users.userid', $request->lin)
			->where('sch.id', $school_id)
			->select('classes.id as class_id', 'sch.address as school_address', 'sch.*', 'users.*', 's.*', 'r.*', 'classes.name as class_name', 'class_descriptions.name as class_desc', 'users.id as user_id')
			->first();

		if (is_null($student)) {
			return response()->json(['status' => false, 'message' => "Student with  $request->lin LIN Does not Exist In This School"], 500);
		} else {
			return response()->json(['status' => true, 'data' => $student], 200);
		}
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function make_payment(Request $request)
	{
		try {
			// 3f4a8909-0e16-4e7b-b56d-fccb3eaae73e
			$activeSesId = getActiveSessionTerm()->session_id;
			$randNumber = rand(pow(10, 11 - 1) - 1, pow(10, 11) - 1);
			$payment_schedule = PaymentName::join('payment_schedules', 'payment_names.id', '=', 'payment_schedules.payment_name_id')
				->where('code', 'change_of_data_fee')
				->where('payment_schedules.session_id', $activeSesId)->select('payment_schedules.*', 'payment_names.*', 'payment_schedules.id as schedule_id', 'payment_names.id as pay_name_id')
				->first();

			if (!is_null($payment_schedule)) {
				$userInfo = Auth::user();
				$transaction_reference_id = Str::random(12) . time();
				$batch_id =  $batch_id = Str::random(12) . time();

				$transaction =  NewTransaction::create([
					'transaction_reference_id' => $transaction_reference_id,
					'user_id' => $userInfo->id,
					'paid_for' => $request->selectedApplicant['user_id'],
					'transaction_description' => 'Payment for Change Of Data',
					'expected_amount' => $request->payment_schedule['amount'],
					'amount_paid' => $request->payment_schedule['amount'],
					'batch_id' => $batch_id,
					'payment_schedule_id' =>  $payment_schedule->schedule_id,
					'transaction_date' => Carbon::now(),
					'data_update_field' => $request->paylist,

				]);
				$data = [];
				// $data['pay_type'] = 'change_of_data_fee' . $userInfo->lname . "|" . $userInfo->fname . "|" .  $request->payment_schedule['amount'];
				// $data['public_key'] = config('autocredit.keys.public');
				// $data['private_key'] = config('autocredit.keys.private');
				// $data['customer'] = Auth::user();
				// $data['tranaction'] = $transaction;


				$data['request_id'] =  $transaction_reference_id;
				$data['customer_email'] = Auth::user()->email ?? Auth::user()->id . '@changeyourmail.com';
				$data['customer_phone'] = Auth::user()->phone ?? $randNumber;
				$data['customer_id'] = $request['id'];
				$data['amount'] = $request->payment_schedule['amount'];
				$data['customer_fname'] = $userInfo->fname;
				$data['customer_lname'] = $userInfo->lname;
				$data['customer_mname'] = $userInfo->mname;
				$data['pay_type'] = 'change_of_data_fee for ' . $userInfo->lname . "|" . $userInfo->fname;
				$data['public_key'] = config('skoolPay.keys.public');
				$data['private_key'] = config('skoolPay.keys.private');
				$data['merchant_id'] = config('skoolPay.keys.merchant_id');
				$data['transaction_items'][] = [
					"item_description" => 'change_of_data_fee for ' . $userInfo->lname . "|" . $userInfo->fname,
					"item_amount" => $request->payment_schedule['amount'],
					"item_revenue_code" => $transaction['payment_schedule']['payment_name']['revenue_code'],
					'data_update_field' => $request->paylist
				];
				return response()->json(['status' => true, 'data' =>   $data], 200);
			} else {
				return response()->json(['message' => 'Payment Schedule Not Set For Data Update,Contact Ministry', 'status' => false], 500);
			}
		} catch (\Exception $e) {
			return $e->getMessage();
		}
	}
	// public function callback_autocredit(Request $request)
	// {
	// 	// dd($request->learner_info());
	// 	$activeSesId = getActiveSessionTerm()->session_id;
	// 	$school_id = $request->user()->teacher->school->id;

	// 	$record = NewTransaction::where('transaction_reference_id', $request->request_id)->first();
	// 	if (empty($record)) {
	// 		return response()->json(['message' => 'Transaction does not exist', 'status' => false], 500);
	// 	}

	// 	$user = User::with('student', 'registration')
	// 		->where('id', $record->paid_for)->first();
	// 	$userRegistration = DB::table('registrations')->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
	// 		->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
	// 		->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
	// 		->join('programmes as p', 'p.id', 'cp.programme_id')
	// 		->join('classes as c', 'c.id', 'cp.classes_id')
	// 		->where('registrations.user_id', $user->id)
	// 		->select('c.name as class_name', 'p.name as programme_name', 'cp.id as class_programme_id')
	// 		->orderBy('registrations.id', 'asc')
	// 		->get();

	// 	$user->class_name = $userRegistration[count($userRegistration) - 1]->class_name;
	// 	$user->user_class_programme_id = $userRegistration[count($userRegistration) - 1]->class_programme_id;
	// 	// $user->user_class_programme_id = $userRegistration[count($userRegistration)-1]->class_programme_id;
	// 	// $user->class_name = $userRegistration[count($userRegistration)-1]->class_name;
	// 	$data = [
	// 		'userRecords' => $user,
	// 		'relatedClassess' => $userRegistration
	// 	];
	// 	if (empty($user)) {
	// 		return response()->json(['message' => 'User does not exist', 'status' => false], 500);
	// 	}
	// 	$payment = verifySkoolPayment($record->transaction_reference_id, $record->user_id);
	// 	$status = ($payment && $payment['status']) ?? false;
	// 	if ($payment['status'] == 'approved') {
	// 		if ($payment['amount'] < $record->expected_amount) {
	// 			NewTransaction::where('transaction_reference_id', $request->request_id)->update([
	// 				'status' => 'declined',
	// 			]);
	// 			return response()->json(['message' => '', 'status' => false], 500);
	// 		}

	// 		NewTransaction::where('transaction_reference_id', $request->request_id)->update([
	// 			'status' => 'approved',
	// 			'raw_response' => $payment
	// 		]);

	// 		$attached_data_update_field = DB::table('new_transactions')->join('users as u', 'u.id', '=', 'new_transactions.paid_for')
	// 			->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
	// 			->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
	// 			->where('pn.code', "change_of_data_fee")
	// 			->where('u.id', $record->paid_for)
	// 			->where('new_transactions.status', "approved")
	// 			->where('transaction_reference_id', $request->request_id)
	// 			->select('new_transactions.data_update_field', 'u.userid')
	// 			->first();

	// 		$data_update = DB::table('data_update_requests')->where('userid', $attached_data_update_field->userid)
	// 			->where('status', 'processing')
	// 			->whereNull('data_update_field');

	// 		if (is_null($data_update->first())) {
	// 			$data = DataUpdaterequest::create(
	// 				[
	// 					'initial_data' => $data,
	// 					'school_id' => $school_id,
	// 					'userid' => $user->userid,
	// 					'status' => 'processing',
	// 					'declination_message' => '',
	// 					'class_name' => $user->class_name,
	// 					'class_programme_id' => $user->user_class_programme_id,
	// 					'session_id' => $activeSesId,
	// 					'data_update_field' => $attached_data_update_field->data_update_field,
	// 				]
	// 			);
	// 			// $data->fresh();
	// 		} else {
	// 			$data_update->update([
	// 				'data_update_field' => $attached_data_update_field->data_update_field
	// 			]);
	// 		}
	// 	} else {
	// 		NewTransaction::where('transaction_reference_id', $request->request_id)->update([
	// 			'status' => 'declined',
	// 			'raw_response' => $payment
	// 		]);
	// 		return response()->json(['message' => 'Payment failed', 'status' => false], 500);
	// 	}


	// 	return $record;
	// }

	public function callback_autocredit(Request $request)
	{
		$activeSessionId = getActiveSessionTerm()->session_id;
		$schoolId = $request->user()->teacher->school->id;

		// Fetch transaction
		$transaction = NewTransaction::where('transaction_reference_id', $request->request_id)->first();
		if (!$transaction) {
			return response()->json(['message' => 'Transaction does not exist', 'status' => false], 500);
		}

		// Fetch user with related data
		$user = User::with(['student', 'registration'])
			->where('id', $transaction->paid_for)
			->first();
		if (!$user) {
			return response()->json(['message' => 'User does not exist', 'status' => false], 500);
		}

		// Fetch latest user registration details
		$userRegistration = DB::table('registrations')
			->join('class_schools', 'class_schools.id', '=', 'registrations.class_school_id')
			->join('class_descriptions as cd', 'cd.id', '=', 'class_schools.class_description_id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', '=', 'cp.programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->where('registrations.user_id', $user->id)
			->select('c.name as class_name', 'cp.id as class_programme_id')
			->orderBy('registrations.id', 'desc')
			->first();

		if (!$userRegistration) {
			return response()->json(['message' => 'User registration not found', 'status' => false], 500);
		}

		// Attach registration data to user
		$user->class_name = $userRegistration->class_name;
		$user->user_class_programme_id = $userRegistration->class_programme_id;

		// Verify payment
		$payment = verifySkoolPayment($transaction->transaction_reference_id, $transaction->user_id);
		if (!$payment || $payment['status'] !== 'approved') {
			NewTransaction::where('transaction_reference_id', $request->request_id)->update([
				'status' => 'declined',
				'raw_response' => $payment
			]);
			return response()->json(['message' => 'Payment failed', 'status' => false], 500);
		}

		// Check payment amount
		if ($payment['amount'] < $transaction->expected_amount) {
			NewTransaction::where('transaction_reference_id', $request->request_id)->update([
				'status' => 'declined',
			]);
			return response()->json(['message' => 'Insufficient payment amount', 'status' => false], 500);
		}

		// Update transaction status
		NewTransaction::where('transaction_reference_id', $request->request_id)->update([
			'status' => 'approved',
			'raw_response' => $payment
		]);

		// Fetch data update field
		$dataUpdateField = DB::table('new_transactions')
			->join('users as u', 'u.id', '=', 'new_transactions.paid_for')
			->join('payment_schedules as ps', 'ps.id', '=', 'new_transactions.payment_schedule_id')
			->join('payment_names as pn', 'pn.id', '=', 'ps.payment_name_id')
			->where('pn.code', 'change_of_data_fee')
			->where('u.id', $transaction->paid_for)
			->where('new_transactions.status', 'approved')
			->where('transaction_reference_id', $request->request_id)
			->select('new_transactions.data_update_field', 'u.userid')
			->first();

		if (!$dataUpdateField) {
			return response()->json(['message' => 'Data update field not found', 'status' => false], 500);
		}

		// Check for existing data update request
		$dataUpdateRequest = DataUpdateRequest::where([
			'userid' => $dataUpdateField->userid,
			'status' => 'processing',
			'data_update_field' => null
		])->first();

		if ($dataUpdateRequest) {
			// Update existing record
			$dataUpdateRequest->update([
				'data_update_field' => $dataUpdateField->data_update_field
			]);
		} else {
			// Create new record
			DataUpdateRequest::create([
				'initial_data' => [
					'userRecords' => $user,
					'relatedClassess' => [$userRegistration]
				],
				'school_id' => $schoolId,
				'userid' => $dataUpdateField->userid,
				'status' => 'processing',
				'declination_message' => '',
				'class_name' => $user->class_name,
				'class_programme_id' => $user->user_class_programme_id,
				'session_id' => $activeSessionId,
				'data_update_field' => $dataUpdateField->data_update_field,
			]);
		}

		return response()->json($transaction);
	}

	public function pay_history(Request $request)
	{
		$school_id = $request->user()->teacher->school->id;
		$transaction = NewTransaction::join('students as s', 's.user_id', 'new_transactions.paid_for')
			->join('payment_schedules as ps', 'ps.id', 'new_transactions.payment_schedule_id')
			->join('payment_names as pn', 'pn.id', 'ps.payment_name_id')
			->where('s.school_id', $school_id)
			->where('pn.code', "change_of_data_fee")
			->select('*', 'new_transactions.status as status')
			->orderBy('new_transactions.created_at', 'desc')
			->paginate(50);
		if (is_null($transaction)) {
			return response()->json(['message' => 'Something went wrong!!!', 'status' => false], 500);
		} else {
			return response()->json(['data' => $transaction, 'status' => false], 200);
		}
	}



	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		//
	}
}
