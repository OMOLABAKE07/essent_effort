<?php

namespace App\Http\Controllers\LinManager;

use Carbon\Carbon;
use App\Models\User;
use Inertia\Inertia;
use Ramsey\Uuid\Uuid;
use App\Models\School;
use App\Models\SchoolWebhook;
use App\Models\Session;
use App\Models\Student;
use App\Models\LinRequest;
use App\Models\ClassSchool;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\GuardianWard;
use App\Models\StudentNumberManager;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;


class LinManagerController extends Controller
{
	public function index()
	{
		return Inertia::render('LinManager/Admin/Index');
	}
	public function generate()
	{
		return Inertia::render('LinManager/GenerateLin/Index');
	}
	public function getSchools(Request $request)
	{
		try {
			$schools = LinRequest::join('schools', 'schools.school_code', '=', 'lin_requests.school_code')
				->where(['session_id' => $request->input('filters.session_id')])
				->select(
					DB::raw('count(schools.school_code) as learners_count'),
					DB::raw('SUM(CASE WHEN learner_id IS NOT NULL THEN 1 ELSE 0 END) AS learners_withlin'),
					DB::raw("SUM(CASE WHEN is_verified = 'true' THEN 1 ELSE 0 END) AS verified_learners"),
					'schools.*'
				)
				->groupBy('schools.school_code');
			$verified_schools = LinRequest::join('schools', 'schools.school_code', '=', 'lin_requests.school_code')
				->where(['session_id' => $request->input('filters.session_id'), 'lin_requests.is_verified' => 'true'])
				->select(
					DB::raw('count(schools.school_code) as learners_count'),
					DB::raw('SUM(CASE WHEN learner_id IS NOT NULL THEN 1 ELSE 0 END) AS learners_withlin'),
					'schools.*'
				)
				->groupBy('schools.school_code');
			if ($request->has('filters')) {
				if (!is_null($request->input('filters.lga'))) {
					$schools->where(['schools.state_lga_id' => $request->input('filters.lga')]);
					$verified_schools->where(['schools.state_lga_id' => $request->input('filters.lga')]);
				}
				if (!is_null($request->input('filters.sch_cat'))) {
					$schools->where(['schools.school_category' => $request->input('filters.sch_cat')]);
					$verified_schools->where(['schools.school_category' => $request->input('filters.sch_cat')]);
				}
				if (!is_null($request->input('filters.search'))) {
					$schools->where('schools.school_code', 'like', '%' . $request->input('filters.search') . '%');
					$verified_schools->where('schools.school_code', 'like', '%' . $request->input('filters.search') . '%');
				}
			}


			$approved_schools_count = $verified_schools->where('lin_requests.is_verified', 'true')->get()->count();

			$data = [
				"approved_schools_count" => $approved_schools_count,
				"schools_count_percentage" => ($approved_schools_count == 0) ? 0 : round(($approved_schools_count / $schools->get()->count() ?? 1) * 30),
			];
			return response()->json(['status' => true, 'schools' => $schools->paginate(30), 'total_school' =>  $schools->get()->count(), 'total_learners' => $schools->get()->sum('learners_count'), 'data' => $data]);
		} catch (\Exception $th) {
			throw $th->getMessage();
		}


		$approved_schools_count = $verified_schools->where('lin_requests.is_verified', 'true')->get()->count();

		$data = [
			"approved_schools_count" => $approved_schools_count,
			"schools_count_percentage" => ($approved_schools_count == 0) ? 0 : round(($approved_schools_count / $schools->get()->count() ?? 1) * 30),
		];
		return response()->json(['status' => true, 'schools' => $schools->paginate(30), 'total_school' =>  $schools->get()->count(), 'total_learners' => $schools->get()->sum('learners_count'), 'data' => $data]);
	}

	public function getVerifedSchools(Request $request)
	{
		try {

			$schools = LinRequest::join('schools', 'schools.school_code', '=', 'lin_requests.school_code')
				->where(['is_verified' => 'true'])
				->whereNull('learner_id')
				->where('session_id', $request->input('filters.session_id'))
				->select(DB::raw('count(lin_requests.id) as learners_count'), 'schools.*');

			if ($request->has('filters')) {
				if (!is_null($request->input('filters.session_id'))) {
					$schools->where('session_id', $request->input('filters.session_id'));
				}
				if (!is_null($request->input('filters.lga'))) {
					$schools->where('schools.state_lga_id', $request->input('filters.lga'));
				}
				if (!is_null($request->input('filters.sch_cat'))) {
					$schools->where('schools.school_category', $request->input('filters.sch_cat'));
				}
				if (!is_null($request->input('filters.search'))) {
					$schools->where('schools.school_code', 'like', '%' . $request->input('filters.search') . '%');
				}
			}
			return response()->json(['status' => true, 'schools' => $schools->groupBy('lin_requests.school_code')->paginate(50)]);
		} catch (\Exception $e) {
			return $e->getMessage();
		}
	}

	public function analytics(Request $request)
	{
		try {
			$analytics = LinRequest::selectRaw('COUNT(*) as tot_lin_request,
			SUM(CASE WHEN lin_requests.is_verified = "true" THEN 1 ELSE 0 END) as tot_approved_lin,
			SUM(CASE WHEN lin_requests.is_verified = "false" AND lin_requests.status = "pending" THEN 1 ELSE 0 END) as tot_pending_lin,
			SUM(CASE WHEN lin_requests.is_verified = "false" AND lin_requests.status = "rejected" THEN 1 ELSE 0 END) as tot_rejected_lin,
			CASE WHEN COUNT(*) = 0 THEN 0
				ELSE ROUND((SUM(CASE WHEN lin_requests.is_verified = "true" THEN 1 ELSE 0 END) / COUNT(*)) * 100)
			END as tot_approved_lin_percentage,
			CASE WHEN COUNT(*) = 0 THEN 0
				ELSE ROUND((SUM(CASE WHEN lin_requests.is_verified = "false" AND lin_requests.status = "pending" THEN 1 ELSE 0 END) / COUNT(*)) * 100)
			END as tot_pending_lin_percentage,
			CASE WHEN COUNT(*) = 0 THEN 0
				ELSE ROUND((SUM(CASE WHEN lin_requests.is_verified = "false" AND lin_requests.status = "rejected" THEN 1 ELSE 0 END) / COUNT(*)) * 100)
			END as tot_rejected_lin_percentage
		   ');


			$data = LinRequest::query();
			if ($request->has('filters')) {
				if (!is_null($request->input('filters.session_id'))) {
					$session_id = $request->input('filters.session_id');
					$analytics->where('lin_requests.session_id', $session_id);
					$data->where('lin_requests.session_id', $session_id);
				}
				if (!is_null($request->input('filters.lga'))) {
					$lga_id = $request->input('filters.lga');
					$analytics->join('schools', 'schools.school_code', '=', 'lin_requests.school_code')
						->where('schools.state_lga_id', $lga_id);
					$data->join('schools', 'schools.school_code', '=', 'lin_requests.school_code')
						->where('schools.state_lga_id', $lga_id);
				}
				return response()->json(['status' => true, 'analytics' => $analytics->first(), 'data' => $data->get()]);
			}
		} catch (\Exception $th) {

			return $th->getMessage();
		}
	}

	public function adminanalytics(Request $request)
	{
		try {


			$analytics = LinRequest::selectRaw('
			SUM(CASE WHEN lin_requests.learner_id IS NULL  THEN 1 ELSE 0 END) as tot_lin_request,
			SUM(CASE WHEN lin_requests.is_verified = "true" AND lin_requests.status = "approved" AND lin_requests.learner_id IS NULL THEN 1 ELSE 0 END) as tot_approved_lin,
			SUM(CASE WHEN lin_requests.is_verified = "true" AND lin_requests.status = "pending" AND lin_requests.learner_id IS NULL  THEN 1 ELSE 0 END) as tot_pending_lin,
			SUM(CASE WHEN lin_requests.is_verified = "false" AND lin_requests.status = "rejected" AND lin_requests.learner_id IS NULL THEN 1 ELSE 0 END) as tot_rejected_lin,
			CASE WHEN SUM(CASE WHEN learner_id IS NULL  THEN 1 ELSE 0 END)  = 0 THEN 0
				ELSE ROUND((SUM(CASE WHEN lin_requests.is_verified = "true" AND lin_requests.status = "approved" AND lin_requests.learner_id IS NULL THEN 1 ELSE 0 END) / SUM(CASE WHEN lin_requests.learner_id IS NULL  THEN 1 ELSE 0 END) ) * 100)
			END as tot_approved_lin_percentage,
			CASE WHEN SUM(CASE WHEN lin_requests.learner_id IS NULL  THEN 1 ELSE 0 END) = 0 THEN 0
				ELSE ROUND((SUM(CASE WHEN lin_requests.is_verified = "true" AND lin_requests.status = "pending" AND lin_requests.learner_id IS NULL  THEN 1 ELSE 0 END) / SUM(CASE WHEN lin_requests.learner_id IS NULL  THEN 1 ELSE 0 END) ) * 100)
			END as tot_pending_lin_percentage,
			CASE WHEN SUM(CASE WHEN lin_requests.learner_id IS NULL  THEN 1 ELSE 0 END)  = 0 THEN 0
				ELSE ROUND((SUM(CASE WHEN lin_requests.is_verified = "false" AND lin_requests.status = "rejected" AND lin_requests.learner_id IS NULL THEN 1 ELSE 0 END) / SUM(CASE WHEN lin_requests.learner_id IS NULL  THEN 1 ELSE 0 END) ) * 100)
			END as tot_rejected_lin_percentage
		');

			$data = LinRequest::whereNull('learner_id');
			if ($request->has('filters')) {
				if (!is_null($request->input('filters.session_id'))) {
					$session_id = $request->input('filters.session_id');
					$analytics->where('session_id', $session_id);
					$data->where('session_id', $session_id);
				}
				if (!is_null($request->input('filters.lga'))) {
					$lga_id = $request->input('filters.lga');
					$analytics->join('schools', 'schools.school_code', '=', 'lin_requests.school_code')
						->where('schools.state_lga_id', $lga_id);
					$data->join('schools', 'schools.school_code', '=', 'lin_requests.school_code')
						->where('schools.state_lga_id', $lga_id);
				}
			}

			return response()->json(['status' => true, 'analytics' => $analytics->first(), 'data' => $data->get()]);
		} catch (\Exception $th) {
			return $th->getMessage();
		}
	}

	public function getStudents(Request $request)
	{
		try {
			$analytics = LinRequest::selectRaw("
					COUNT(*) AS tot_lin_request,
					SUM(CASE WHEN status = 'approved' AND session_id = $request->session_id THEN 1 ELSE 0 END) AS tot_approved_lin,
					SUM(CASE WHEN status = 'pending' AND session_id = $request->session_id THEN 1 ELSE 0 END) AS tot_pending_lin,
					SUM(CASE WHEN status = 'rejected' AND session_id = $request->session_id THEN 1 ELSE 0 END) AS tot_rejected_lin,
					CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'pending' AND session_id = $request->session_id THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_pending_lin_percentage,
					CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'approved' AND session_id = $request->session_id THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_approved_lin_percentage,
					CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'rejected' AND session_id = $request->session_id THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_rejected_lin_percentage
				")
				->where('school_code', $request->school_code)
				->first();

			// Access the values
			$analyticsArray = $analytics->toArray();


			$students = LinRequest::where(['school_code' => $request->school_code, 'session_id' => $request->session_id]);
			$students->leftJoin('class_schools as cs', 'cs.id', 'lin_requests.class_school_id')
				->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
				->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->leftJoin('classes as c', 'c.id', 'cp.classes_id')
				->join('state_lgas as lg', 'lg.id', 'lin_requests.lga_id')
				->select('*', 'cd.name as class_desc_name', 'c.name as class_name', 'lin_requests.id as lin_id', 'lin_requests.status as lin_status');
			if ($request->has('filters')) {
				if (!is_null($request->input('filters.status'))) {
					$students->where(['lin_requests.status' => $request->input('filters.status')]);
				}
				if (!is_null($request->input('filters.search'))) {
					$searchData = $request->input('filters.search');
					$students->where(function ($query) use ($searchData) {
						$query->where('lname', 'LIKE', "%$searchData%")
							->orWhere('fname', 'LIKE', "%$searchData%")
							->orWhere('mname', 'LIKE', "%$searchData%")
							->orWhere('email', 'LIKE', "%$searchData%");
					});
				}
			}
			return response()->json(['status' => true, 'students' => $students->paginate(40), 'analytics' => $analytics]);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function getAnaStudents(Request $request)
	{
		$students = LinRequest::where(['school_code' => $request->school_code, 'session_id' => $request->session_id, 'status' => $request->status]);

		return response()->json(['status' => true, 'students' => $students->get()]);
	}

	public function getVerifiedStudents(Request $request)
	{
		// $analytics = [];
		// $analytics['tot_lin_request'] = LinRequest::where(['school_code' => $request->school_code, 'is_verified' => 'true'])->whereNull('learner_id')->count();
		// $analytics['tot_approved_lin'] = LinRequest::where(['status' => 'approved', 'school_code' => $request->school_code, 'is_verified' => 'true'])->whereNull('learner_id')->count();
		// $analytics['tot_pending_lin'] = LinRequest::where(['status' => 'pending', 'school_code' => $request->school_code, 'is_verified' => 'true'])->whereNull('learner_id')->count();
		// $analytics['tot_rejected_lin'] = LinRequest::where(['status' => 'rejected', 'school_code' => $request->school_code, 'is_verified' => 'true'])->whereNull('learner_id')->count();

		// $analytics['tot_pending_lin_percentage'] = ($analytics['tot_lin_request'] == 0) ? 0 : round(($analytics['tot_pending_lin'] / $analytics['tot_lin_request']) * 100);
		// $analytics['tot_approved_lin_percentage'] = ($analytics['tot_lin_request'] == 0) ? 0 : round(($analytics['tot_approved_lin'] / $analytics['tot_lin_request']) * 100);
		// $analytics['tot_rejected_lin_percentage'] = ($analytics['tot_lin_request'] == 0) ? 0 : round(($analytics['tot_rejected_lin'] / $analytics['tot_lin_request']) * 100);

		$analytics = LinRequest::selectRaw("
			COUNT(*) AS tot_lin_request,
			SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS tot_approved_lin,
			SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS tot_pending_lin,
			SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS tot_rejected_lin,
			CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_pending_lin_percentage,
			CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_approved_lin_percentage,
			CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_rejected_lin_percentage
		")
			->where('school_code', $request->school_code)
			->where('is_verified', 'true')
			->whereNull('learner_id')
			->first();


		$students = LinRequest::where(['school_code' => $request->school_code, 'session_id' => $request->session_id, 'is_verified' => 'true'])->whereNull('learner_id');
		$students->leftJoin('class_schools as cs', 'cs.id', 'lin_requests.class_school_id')
			->leftJoin('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
			->leftJoin('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->leftJoin('classes as c', 'c.id', 'cp.classes_id')
			->join('state_lgas as lg', 'lg.id', 'lin_requests.lga_id')
			->select('*', 'cd.name as class_desc_name', 'c.name as class_name', 'lin_requests.id as lin_id', 'lin_requests.status as lin_status');
		if ($request->has('filters')) {
			if (!is_null($request->input('filters.search'))) {
				$searchData = $request->input('filters.search');
				$students->where(function ($query) use ($searchData) {
					$query->where('lname', 'LIKE', "%$searchData%")
						->orWhere('fname', 'LIKE', "%$searchData%")
						->orWhere('mname', 'LIKE', "%$searchData%")
						->orWhere('email', 'LIKE', "%$searchData%");
				});
			}
		}
		return response()->json(['status' => true, 'students' => $students->paginate(40), 'analytics' => $analytics]);
	}

	public function approve($school_code)
	{

		$students = LinRequest::where([
			'school_code' => $school_code,
			'session_id' => request()->session_id,
			'is_verified' => 'false'
		])->whereNull('learner_id')->get();
		if (empty($students)) {
			return response()->json(['status' => false, 'message' => 'No Students Found']);
		}

		foreach ($students as $student) {
			$apistatus = false;
			if (!empty($student->api_uuid)) {
				$check_webhook = SchoolWebhook::where(['school_code' => $student->school_code, 'type' => 'lin_generation'])->first();
				if (empty($check_webhook)) {
					return response()->json(['message' => 'Please set your webhook url'], 500);
				}
				$apistatus = true;
			}
			// Check for name resemblance to find duplicates
			$duplicate = studentNameResemblance($student->fname, $student->lname, $student->mname);
			// If no duplicate is found, create a new user and related records
			if (!count($duplicate)) {
				$student->is_verified = 'true';
				$student->status = 'pending';
				$student->save();

				if ($apistatus) {
					try {
						// Log::channel('daily')->info('Webhook', $student->refresh()->toArray());
						$getSchoolInfo = Http::post($check_webhook->school_webhook, $student->refresh()->toArray());
					} catch (\Exception $e) {
						return response()->json(['status' => false, 'message' => $e->getMessage()]);
					}
				}
			} else {
				// If a duplicate is found, add the student to the existing user array
				$existed_user[] = $student;

				// return response()->json(['message' => $student->lname . ' ' . $student->fname . ' ' . $student->mname . ' ' . 'already Exists', 'unsucessful' => $existed_user], 500);
			}
		}
		return response()->json(['status' => true, 'message' => 'Action Successfull']);
	}
	public function rejectAll($school_code, Request $request)
	{

		$students = LinRequest::where([
			'school_code' => $school_code,
			'session_id' => request()->session_id,
		])->whereNull('learner_id')->get();
		if (empty($students)) {
			return response()->json(['status' => false, 'message' => 'No Students Found']);
		}

		foreach ($students as $student) {
			$apistatus = false;
			if (!empty($student->api_uuid)) {
				$check_webhook = SchoolWebhook::where(['school_code' => $student->school_code, 'type' => 'lin_generation'])->first();
				if (empty($check_webhook)) {
					return response()->json(['message' => 'Please set your webhook url'], 500);
				}
				$apistatus = true;
			}
			$student->is_verified = 'false';
			$student->reason = $request['reason'];
			$student->status = 'rejected';
			$student->save();

			if ($apistatus) {
				try {
					// Log::channel('daily')->info('Webhook', $student->refresh()->toArray());
					$getSchoolInfo = Http::post($check_webhook->school_webhook, $student->refresh()->toArray());
				} catch (\Exception $e) {
					return response()->json(['status' => false, 'message' => $e->getMessage()]);
				}
			}
		}
		return response()->json(['status' => true, 'message' => 'Action Successfull']);
	}

	public function generatelin($school_code)
	{
		// Initialize an array to store existing users
		$existed_user = [];

		// Fetch students from the LinRequest table based on specific criteria
		$students = LinRequest::where([
			'school_code' => $school_code,
			'session_id' => request()->session_id,
			'is_verified' => true
		])->whereNull('learner_id')->get();

		// return $students;
		// If no students are found, return a JSON response indicating the same
		if (empty($students)) {
			return response()->json(['status' => false, 'message' => 'No Students Found'], 500);
		}

		// Fetch school details based on the provided school code
		$sch = School::where('school_code', $school_code)->first();

		// If the school does not exist, return a JSON response indicating the same
		if (empty($sch)) {
			return response()->json(['status' => false, 'message' => 'School Does Not Exist']);
		}

		// Get the active session term
		$activeSesTerm = getActiveSessionTerm()->id;

		// Loop through each student
		try {
			foreach ($students as $student) {
				$duplicate = studentNameResemblance($student->fname, $student->lname, $student->mname);
				// If no duplicate is found, create a new user and related records
				if (!count($duplicate)) {
					$apistatus = false;
					if (!empty($student->api_uuid)) {
						$check_webhook = SchoolWebhook::where(['school_code' => $student->school_code, 'type' => 'lin_generation'])->first();
						if (empty($check_webhook)) {
							return response()->json(['message' => 'Please set your webhook url'], 500);
						}
						$apistatus = true;
					}
					// return $student;
					// Create a new user
					$user = User::create([
						'fname' => $student->fname,
						'lname' => $student->lname,
						'mname' => $student->mname,
						'sex' => $student->sex,
						'image' =>   $student->image,
						'dob' => $student->dob,
						'lga_id' => $student->lga_id,
						'address' => $student->address,
						'email_verified_at' => Carbon::now(),
						'password' => Hash::make('12345678'),
						'user_type_id' => 4
					]);

					// Create a new student
					Student::create([
						'user_id' => $user->id,
						'status' => 'active',
						'school_id' => $sch->id,
						'entry_session_id' => $student->session_id,
						'profile_completed' => 'no'
					]);

					// Create a new registration record if class_school_id is provided
					if (!empty($student->class_school_id)) {

						$registration = Registration::firstOrNew([
							'user_id' => $user->id,
							'session_term_id' => $activeSesTerm
						]);

						$registration->school_id = $sch->id;
						$registration->class_school_id = $student->class_school_id;
						$registration->save();

						// $registration = Registration::create([
						// 	'user_id' => $user->id,
						// 	'school_id' => $sch->id,
						// 	'class_school_id' => $student->class_school_id,
						// 	'session_term_id' => $activeSesTerm
						// ]);
					}
					if ($student->parent_surname) {
						DB::transaction(function () use ($student, $user) {
							$parent = User::where('phone', $student->parent_phone)->first();
							// return $parent;
							if (!$parent) {
								$parent = User::updateOrcreate(
									[
										'phone' => $student->parent_phone,
									],
									[
										'fname' => $student->parent_firstname,
										'lname' => $student->parent_surname,
										'mname' => $student->parent_othername,
										'sex' => $student->parent_gender,
										'phone' => $student->parent_phone,
										'address' => $student->parent_address,
										'lga_id' => $student->lga_id,
										'password' => Hash::make($student->parent_surname),
										'user_type_id' => 5,
									]
								);
								$guardian = Guardian::updateOrcreate(
									[
										'user_id' => $parent->id,
									],
									[
										'user_id' => $parent->id,
										'title' => $student->parent_title,
										'occupation' => $student->parent_occupation,
										'relationship' => $student->relationship
									]
								);
								$guardian_ward = GuardianWard::updateOrCreate(
									[
										'student_ward_user_id' => $user->id,
										'guardian_ward_user_id' => $guardian->user_id
									],
									[
										'guardian_ward_user_id' => $guardian->user_id,
										'student_ward_user_id' => $user->id
									]
								);
							}
						});
					}

					// Generate a learner_id
					generate_student_number($sch->id);

					// Update the LinRequest record to mark the student as approved
					$user_id = User::where('id', $user->id)->first()->userid;
					$lin_request = LinRequest::where(['id' => $student->id, 'school_code' => $school_code])->first();

					$lin_request->learner_id = $user_id;
					$lin_request->status = 'approved';
					$lin_request->save();
					$lin_request->refresh();

					if ($apistatus) {
						try {
							// Log::channel('daily')->info('Webhook', $student->refresh()->toArray());
							$response = Http::post($check_webhook->school_webhook, $student->refresh()->toArray());
						} catch (\Exception $e) {
							return response()->json(['status' => false, 'message' => $e->getMessage()]);
						}
					}
					// Refresh the student record and add it to the existing user array
					$student->refresh();
				}
			}
		} catch (\Exception $e) {
			return $e->getMessage();
		}
		// Return a JSON response indicating a successful action and the existing users
		return response()->json(['status' => true, 'existing_user' => $existed_user, 'message' => 'Action Successful']);
	}

	public function verify($student_id)
	{
		$student = LinRequest::where(['id' => $student_id])->first();
		if (empty($student)) {
			return response()->json(['message' => 'Student Does Not Exist'], 500);
		}
		// 		$duplicate = studentNameResemblance($student->fname, $student->lname, $student->mname);
		//             // If no duplicate is found, create a new user and related records
		// 		if (count($duplicate)) {
		// 			return response()->json(['message' => $student->lname . ' ' . $student->fname . ' ' . $student->mname . ' ' . 'already Exists'], 500);
		// 		}
		$apistatus = false;

		$sch = School::where('school_code', $student->school_code)->first();
		if (empty($sch)) {
			return response()->json(['status' => false, 'message' => 'School Does Not Exist'], 500);
		}

		if (!empty($student->api_uuid)) {
			$check_webhook = SchoolWebhook::where(['school_code' => $student->school_code, 'type' => 'lin_generation'])->first();
			if (empty($check_webhook)) {
				return response()->json(['message' => 'Please set your webhook url'], 500);
			}
			$apistatus = true;
		}


		$student->is_verified = 'true';
		$student->status = 'pending';

		$student->save();
		if ($apistatus) {
			try {
				$getSchoolInfo = Http::post($check_webhook->school_webhook, $student->refresh()->toArray());
			} catch (\Exception $e) {
				return response()->json(['status' => false, 'message' => $e->getMessage()]);
			}
		}

		return response()->json(['status' => true, 'message' => 'Action Successfull']);
	}

	public function approveduplicate($student_id)
	{
		$student = LinRequest::where(['id' => $student_id])->first();
		if (empty($student)) {
			return response()->json(['message' => 'Student Does Not Exist'], 500);
		}

		$sch = School::where('school_code', $student->school_code)->first();
		if (empty($sch)) {
			return response()->json(['status' => false, 'message' => 'School Does Not Exist'], 500);
		}

		try {
			$result = $this->performApproveDuplicate($student, $sch);
			return $result;
		} catch (\PDOException $e) {
			$errorCode = $e->getCode();
			if ($errorCode == 23000) {
				$student_manager_number_last_code = StudentNumberManager::where(['entry_session_id' => $student->session_id, 'school_id' => $sch->id])->first();
				if (!is_null($student_manager_number_last_code)) {

					$new_code = intval($student_manager_number_last_code->last_generated_code) + 2;
					$student_manager_number_last_code->last_generated_code = sprintf('%04d', $new_code);

					$student_manager_number_last_code->save();
				}
				$this->performApproveDuplicate($student, $sch);
			} else {
				return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
			}
		}
	}
	public function performApproveDuplicate($student, $sch)
	{
		try {
			$apistatus = false;

			if (!empty($student->api_uuid)) {
				$check_webhook = SchoolWebhook::where(['school_code' => $student->school_code, 'type' => 'lin_generation'])->first();
				if (empty($check_webhook)) {
					return response()->json(['message' => 'Please set your webhook url'], 500);
				}
				$apistatus = true;
			}

			$activeSesTerm = getActiveSessionTerm()->id;
			DB::beginTransaction();
			$user = User::create([
				'fname' => $student->fname,
				'lname' => $student->lname,
				'mname' => $student->mname,
				'sex' => $student->sex,
				'image' =>   $student->image,
				'dob' => $student->dob,
				'lga_id' => $student->lga_id,
				'address' => $student->address,
				'email_verified_at' => Carbon::now(),
				'password' => Hash::make('12345678'),
				'user_type_id' => 4
			]);
			$created_student = Student::create([
				'user_id' => $user->id,
				'status' => 'active',
				'school_id' => $sch->id,
				'entry_session_id' => $student->session_id,
				'profile_completed' => 'no'
			]);
			if ($student->class_school_id) {

				$registration = Registration::where('user_id', $user->id)
					->where('session_term_id', $activeSesTerm)
					->first();

				if ($registration) {
					$registration->school_id = $sch->id;
					$registration->class_school_id = $student->class_school_id;
				} else {
					$registration = new Registration();
					$registration->user_id = $user->id;
					$registration->session_term_id = $activeSesTerm;
					$registration->school_id = $sch->id;
					$registration->class_school_id = $student->class_school_id;
				}

				$registration->save();

				// $registration = Registration::firstOrNew([
				// 	'user_id' =>  $user->id,
				// 	'session_term_id' => $activeSesTerm
				// ]);

				// $registration->school_id = $sch->id;
				// $registration->class_school_id = $student->class_school_id;
				// $registration->save();

				// $registration = Registration::create([
				// 	'user_id' => $user->id,
				// 	'school_id' => $sch->id,
				// 	'class_school_id' => $student->class_school_id,
				// 	'session_term_id' => $activeSesTerm
				// ]);
			}
			if ($student->parent_surname) {
				$parent = User::where('phone', $student->parent_phone)->first();
				// return $parent;
				if (!$parent) {
					$parent = User::updateOrcreate(
						[
							'phone' => $student->parent_phone,
						],
						[
							'fname' => $student->parent_firstname,
							'lname' => $student->parent_surname,
							'mname' => $student->parent_othername,
							'sex' => $student->parent_gender,
							'phone' => $student->parent_phone,
							'address' => $student->parent_address,
							'lga_id' => $student->lga_id,
							'password' => Hash::make($student->parent_surname),
							'user_type_id' => 5,
						]
					);
					$guardian = Guardian::updateOrcreate(
						[
							'user_id' => $parent->id,
						],
						[
							'user_id' => $parent->id,
							'title' => $student->parent_title,
							'occupation' => $student->parent_occupation,
							'relationship' => $student->relationship
						]
					);
					$guardian_ward = GuardianWard::updateOrCreate(
						[
							'student_ward_user_id' => $user->id,
							'guardian_ward_user_id' => $guardian->user_id
						],
						[
							'guardian_ward_user_id' => $guardian->user_id,
							'student_ward_user_id' => $user->id
						]
					);
				}
			}
			generate_student_number($sch->id);

			$user_id = User::where('id', $user->id)->first()->userid;
			$lin_request = LinRequest::where(['id' => $student->id, 'school_code' => $student->school_code])->first();
			$lin_request->learner_id = $user_id;
			$lin_request->status = 'approved';

			$lin_request->save();
			if ($apistatus) {
				try {
					$getSchoolInfo = Http::post($check_webhook->school_webhook, $lin_request->refresh()->toArray());
				} catch (\Exception $e) {
					return response()->json(['status' => false, 'message' => $e->getMessage()]);
				}
			}
			DB::commit();
			return response()->json(['status' => true, 'message' => 'Action Sucessfull', 'data' => $lin_request->refresh()]);
		} catch (\Exception $e) {
			return response()->json(['status' => false, 'message' => $e->getMessage()]);
		}
	}



	public function reject($id, Request $request)
	{
		// dd($request->all(),$id);
		try {
			$lin_request = LinRequest::where('id', $id)->first();
			if (empty($lin_request)) {
				return response()->json(['message' => 'Student Does Not Exist'], 500);
			}
			if (!empty($lin_request->api_uuid)) {
				$check_webhook = SchoolWebhook::where('school_code', $lin_request->school_code)->first();
				if (empty($check_webhook)) {
					return response()->json(['message' => 'School Webhook Does Not Exist'], 500);
				}
			}
			$lin_request->is_verified = 'false';
			$lin_request->reason = $request['reason'];
			$lin_request->status = 'rejected';
			$lin_request->save();
			if (!empty($lin_request->api_uuid)) {
				// Log::channel('daily')->info('Webhook', $lin_request->refresh()->toArray());
				Http::post($check_webhook->school_webhook, $lin_request->refresh()->toArray());
			}
			return response()->json(['message' => 'Action Sucessfull'], 200);
		} catch (\Exception $e) {
			return response()->json(['message' => $e->getMessage()], 500);
		}
	}

	public function mergeStudent(Request $request, $student_id)
	{
		$session_term_id =  getActiveSessionTerm()->id;
		$student_curr_reg = Registration::where(['user_id' => $request->student_id, 'session_term_id' => $session_term_id])->without('user', 'class_school', 'school')->first();
		$student = LinRequest::where(['id' => $student_id])->first();
		$school = School::where(['school_code' => $request->sch_code])->first();
		$student_prev_info = Student::where(['user_id' => $request->student_id])->first();
		if (empty($student)) {
			return response()->json(['message' => 'Student Does Not Exist'], 500);
		}
		if (empty($student_curr_reg)) {
			return response()->json(['message' => 'Student Does Not Have a registration for this term'], 500);
		}
		if (empty($school)) {
			return response()->json(['message' => 'School Does Not Exist'], 500);
		}
		if (!empty($student->api_uuid)) {
			$check_webhook = SchoolWebhook::where('school_code', $student->school_code)->first();
			if (empty($check_webhook)) {
				return response()->json(['message' => 'School Webhook Does Not Exist'], 500);
			}
		}
		$student->learner_id = $request->user_id;
		$student_prev_info->school_id = $school->id;
		$student_curr_reg->school_id = $school->id;
		$student_curr_reg->class_school_id = $student->class_school_id;
		$student->is_verified = 'true';
		$student->status = 'approved';
		$student->is_merged = 'true';
		$student->save();
		$student_prev_info->save();
		$student_curr_reg->save();
		if ($student->parent_surname) {
			DB::transaction(function () use ($student) {
				$parent = User::where('phone', $student->parent_phone)->first();
				$user = User::where('userid', $student->learner_id)->first();
				// return $parent;
				if (!$parent) {
					$parent = User::updateOrcreate(
						[
							'phone' => $student->parent_phone,
						],
						[
							'fname' => $student->parent_firstname,
							'lname' => $student->parent_surname,
							'mname' => $student->parent_othername,
							'sex' => $student->parent_gender,
							'phone' => $student->parent_phone,
							'address' => $student->parent_address,
							'lga_id' => $student->lga_id,
							'password' => Hash::make($student->parent_surname),
							'user_type_id' => 5
						]
					);
					$guardian = Guardian::updateOrcreate(
						[
							'user_id' => $parent->id,
						],
						[
							'user_id' => $parent->id,
							'title' => $student->parent_title,
							'occupation' => $student->parent_occupation,
							'relationship' => $student->relationship
						]
					);
					$guardian_ward = GuardianWard::updateOrCreate(
						[
							'student_ward_user_id' => $user->id,
							'guardian_ward_user_id' => $guardian->user_id
						],
						[
							'guardian_ward_user_id' => $guardian->user_id,
							'student_ward_user_id' => $user->id
						]
					);
				}
			});
		}
		if (!empty($student->api_uuid)) {
			$check_webhook = SchoolWebhook::where('school_code', $student->school_code)->first();
			if (empty($check_webhook)) {
				return response()->json(['message' => 'School Webhook Does Not Exist'], 500);
			}
			$response = Http::post($check_webhook->school_webhook, $student->refresh()->toArray());
		}
		return response()->json(['status' => true, 'message' => 'Action Sucessfull']);
	}
	public function getNameResemblanceStudent($student_id)
	{
		$student = LinRequest::where(['id' => $student_id])->first();
		if (empty($student)) {
			return response()->json(['message' => 'Student Does Not Exist'], 500);
		}

		$users = studentNameResemblance($student->fname, $student->lname, $student->mname);
		return response()->json(['status' => true, 'data' => $users]);
	}

	public function getNameResemblanceStudentRequest(Request $request)
	{
		// $student = LinRequest::where(['id' => $student_id])->first();
		// if (empty($student)) {
		// 	return response()->json(['message' => 'Student Does Not Exist'], 500);
		// }

		$users = studentNameResemblance($request->fname, $request->lname, $request->mname);
		return response()->json(['status' => true, 'data' => $users]);
	}

	public function setWebhook(Request $request, $school_code)
	{
		$check_sch = School::where('school_code', $school_code)->first();
		if (empty($check_sch)) {
			return response()->json(['message' => 'School Does Not Exist'], 500);
		}

		try {

			$webhook = SchoolWebhook::updateOrCreate(
				['school_code' => $school_code],
				[
					'school_webhook' => $request->school_webhook,
					'school_code' => $school_code,
					'type' => 'lin_generation'
				]
			);
		} catch (\Exception $e) {
			return $e;
		}
		return response()->json(['message' => 'Webhook Set Sucessfully', "data" => $webhook], 200);
	}


	public function client()
	{
		return Inertia::render('LinManager/Client/Index');
	}

	public function get_sch_class($sch_code)
	{
		$sch_id = School::where('school_code', $sch_code)->first()->id;
		if (!is_null($sch_id)) {
			$data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->join('classes as c', 'c.id', 'cp.classes_id')
				->join('programmes as p', 'cp.programme_id', 'p.id')
				->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'p.name as p_name')
				->where('class_schools.school_id', $sch_id)->where('c.status', 'active')->orderBy('cd.id');

			if ((request()->user()->teacher->school->school_category == 'uprivate' || request()->user()->teacher->school->school_category == 'aprivate' || request()->user()->teacher->school->school_category == 'public') && !request()->user()->hasPermissionTo('lin_manager.client.all_classes')) {
				$data->whereIn('c.id', [1, 2, 3, 4, 5]);
			}

			// if (request()->user()->teacher->school->school_category == 'private') {
			// 	$data->whereIn('c.id', [1, 2, 3, 4, 5]);
			// }

			$data =  $data->get();
			return response()->json(['data' => $data], 200);
		}
		return response()->json(['message' => 'School Not Exist'], 400);
	}

	public function create_student(Request $request)
	{
		// dd($request->all());
		$activeSesId = getActiveSessionTerm()->session_id;
		$request->validate([
			'fname' => 'required',
			'mname' => 'required',
			'lname' => 'required',
			'sex' => 'required',
			'dob' => 'required',
			'lga_id' => 'sometimes',
			'phone' => 'sometimes',
			'address' => 'sometimes',
			'class_school_id' => 'required',
			'image' => 'required'
		]);
		$check_sch = School::where('school_code', $request->sch_code)->first();
		if (empty($check_sch)) {
			return response()->json(['message' => 'School Does Not Exist'], 500);
		}
		$path = 'avatars/students/';
		$create_student = LinRequest::create([
			'fname' => $request->fname,
			'lname' => $request->lname,
			'mname' => $request->mname,
			'sex' => $request->sex,
			'dob' => $request->dob,
			'email' => $request->email,
			'phone' => $request->phone,
			'address' => $request->address,
			'religion' => $request->religion,
			'lga_id' => $request->lga_id,
			'school_code' => $request->sch_code,
			'session_id' => $activeSesId,
			'class_school_id' => $request->class_school_id,
			'parent_title' => $request->parent_title,
			'relationship' => $request->relationship,
			'parent_surname' => $request->parent_surname,
			'parent_firstname' => $request->parent_firstname,
			'parent_othername' => $request->parent_othername,
			'parent_phone' => $request->parent_phone,
			'parent_email' => $request->parent_email,
			'parent_gender' => $request->parent_gender,
			'parent_occupation' => $request->parent_occupation,
			'parent_address' => $request->parent_address,
		]);
		$create_student->image =  ($request->image == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($request->image, $path, $create_student->id);
		$create_student->save();
		if ($create_student) return response()->json(['message' => 'created successfully'], 200);
	}
	public function edit_student(Request $request)
	{
		// dd($request->all());
		$activeSesId = getActiveSessionTerm()->session_id;
		$request->validate([
			'fname' => 'required',
			'mname' => 'required',
			'lname' => 'required',
			'sex' => 'required',
			'dob' => 'required',
			'lga_id' => 'sometimes',
			'phone' => 'sometimes',
			'address' => 'sometimes',
			'class_school_id' => 'required',
			'image' => 'required'
		]);
		$check_sch = School::where('school_code', $request->sch_code)->first();
		if (empty($check_sch)) {
			return response()->json(['message' => 'School Does Not Exist'], 500);
		}
		$path = 'avatars/students/';
		$create_student = LinRequest::where('id', $request->lin_req_id)->update([
			'fname' => $request->fname,
			'lname' => $request->lname,
			'mname' => $request->mname,
			'sex' => $request->sex,
			'dob' => $request->dob,
			'email' => $request->email,
			'phone' => $request->phone,
			'address' => $request->address,
			'religion' => $request->religion,
			'lga_id' => $request->lga_id,
			'school_code' => $request->sch_code,
			'session_id' => $activeSesId,
			'class_school_id' => $request->class_school_id,
			'parent_title' => $request->parent_title,
			'relationship' => $request->relationship,
			'parent_surname' => $request->parent_surname,
			'parent_firstname' => $request->parent_firstname,
			'parent_othername' => $request->parent_othername,
			'parent_phone' => $request->parent_phone,
			'parent_email' => $request->parent_email,
			'parent_gender' => $request->parent_gender,
			'parent_occupation' => $request->parent_occupation,
			'parent_address' => $request->parent_address,
			'is_verified' => 'false',
			'status' => 'pending'
		]);
		$get = LinRequest::where('id', $request->lin_req_id)->first(); // Fetch the model instance

		if ($get) {
			$get->image = ($request->image == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($request->image, $path, $request->lin_req_id);
			$get->update([
				'image' => $get->image
			]);
		}
		if ($create_student && $get) return response()->json(['message' => 'Learners Info Updated successfully'], 200);
	}
	public function verify_phone(Request $request)
	{
		$lin_phone_verify = User::with('guardian')->where(['phone' => $request->parent_phone, 'user_type_id' => 5])->first();
		if (!is_null($lin_phone_verify)) {
			return response()->json(['message' => 'Parent Already Exist', 'parent_info' => $lin_phone_verify, 'status' => true], 200);
		} else {
			return response()->json(['message' => 'Parent Does Not Exist', 'status' => false], 200);
		}
	}

	public function getAllStudentsRequests(Request $request)
	{
		// dd($request->all());

		$analytics = [];
		$analytics['tot_lin_request'] = LinRequest::where('school_code', $request->filters["school_code"])->count();
		$analytics['tot_approved_lin'] = LinRequest::where(['status' => 'approved', 'school_code' => $request->filters["school_code"]])->count();
		$analytics['tot_approved_lin_student'] = LinRequest::where(['status' => 'approved', 'school_code' => $request->filters["school_code"]])->get();
		$analytics['tot_pending_lin_student'] = LinRequest::where(['status' => 'pending', 'school_code' => $request->filters["school_code"]])->get();
		$analytics['tot_pending_lin'] = LinRequest::where(['status' => 'pending', 'school_code' => $request->filters["school_code"]])->count();
		$analytics['tot_rejected_lin'] = LinRequest::where(['status' => 'rejected', 'school_code' => $request->filters["school_code"]])->count();
		$analytics['tot_rejected_lin_student'] = LinRequest::where(['status' => 'rejected', 'school_code' => $request->filters["school_code"]])->get();


		$students = LinRequest::join('state_lgas as lga', 'lga.id', '=', 'lin_requests.lga_id')
			->join('states as st', 'st.id', '=', 'lga.state_id')
			->join('sessions', 'sessions.id', '=', 'lin_requests.session_id')
			->leftJoin('class_schools', 'class_schools.id', '=', 'lin_requests.class_school_id')
			->leftJoin('class_descriptions as cd', 'cd.id', '=', 'class_schools.class_description_id')
			->leftJoin('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->leftJoin('classes as c', 'c.id', 'cp.classes_id')
			// ->join('schools', 'schools.id', '=', 'class_schools.school_id') // Join schools
			->select(
				'lin_requests.*',
				'lin_requests.learner_id as lin',
				'lga.lganame',
				'st.stname',
				'sessions.session_name as sess_name',
				'class_schools.*',
				'cd.name as armname',
				'c.name as class_name',
				'lin_requests.id as lin_req_id',
				'lin_requests.status as lin_req_status'
			)
			->where([
				'lin_requests.school_code' => $request->filters["school_code"],
				'lin_requests.session_id' => $request->filters["session_id"]
			]);

		if ($request->has('filters')) {
			if (!is_null($request->input('filters.lin_req_status'))) {
				$students->where('lin_requests.status', 'LIKE', $request->input('filters.lin_req_status'));
			}
			// if (!is_null($request->input('filters.request_status'))) {
			//     $students->where('lin_requests.is_verified', 'LIKE',$request->input('filters.request_status'));
			// }
		}


		return response()->json(['status' => true, 'students' => $students->paginate(50), 'analytics' => $analytics]);
	}

	public function requestLin(Request $request)
	{
		// dd($request->filters["school_code"]);
		try {
			$request_lin = LinRequest::where(['school_code' => $request->filters["school_code"], 'session_id' => $request->filters["session_id"]])->update([
				'is_verified' => 'true'
			]);
			if ($request_lin)  return response()->json(['message' => 'LIN Requested Successfully']);
		} catch (\Throwable $th) {
			return response()->json(['message' => $th->getMessage(), "status" => false], 500);
		}
	}
	public function request_lin_status(Request $request)
	{
		$is_request = LinRequest::where(['school_code' => $request->filters["school_code"], 'session_id' => $request->filters["session_id"], 'id' => $request->id])->first();
		if ($is_request->is_verified == 'true' && $is_request->learner_id == null) {
			$is_request->update(['is_verified' => 'false']);
			return  response()->json(['message' => 'LIN Requested cancelled'], 200);
		}

		if ($is_request->is_verified == 'false') {
			$is_request->update(['is_verified' => 'true']);
			return  response()->json(['message' => 'LIN Requested for this student'], 200);
		}
	}

	public function api_request_lin(Request $request)
	{
		$activeSesId = getActiveSessionTerm()->session_id;
		$request->validate([
			'sch_code' => 'required',
		]);

		$check_sch = School::where('school_code', $request->sch_code)->first();
		if (empty($check_sch)) {
			return response()->json(['status' => false, 'data' => ['error' => 'School Does Not Exist']], 500);
		}
		$check_webhook = SchoolWebhook::where(['school_code' => $request->sch_code, 'type' => 'lin_generation'])->first();
		if (empty($check_webhook) && $request->webhook_url) {
			$webhook = SchoolWebhook::updateOrCreate(
				['school_code' => $request->sch_code],
				[
					'school_webhook' => $request->webhook_url,
					'school_code' => $request->sch_code,
					'type' => 'lin_generation'
				]
			);
			// return response()->json(['message' => 'Webhook Set Sucessfully', "data" => $webhook], 200);
		}

		try {
			$students = $request->students;
			$data = [
				'successful' => [],
				'unsuccessful' => []
			];
			$path = 'avatars/students/';

			foreach ($students as $std) {
				$validationRules = [
					'fname' => 'required',
					'lname' => 'required',
					'mname' => 'sometimes',
					'sex' => 'required',
					'dob' => 'required|date',
					'lga_id' => 'sometimes',
					'phone' => 'sometimes',
					'address' => 'sometimes',
					'image' => 'required'
				];


				$validator = Validator::make($std, $validationRules);

				if ($validator->fails()) {
					$std['reason'] = $validator->errors();
					$data['unsuccessful'][] = $std;
				} else {
					$create_student = LinRequest::updateOrCreate(
						['api_uuid' => $std["api_uuid"]],
						[
							'fname' => $std["fname"],
							'lname' => $std["lname"],
							'mname' => $std["mname"]  ?? NULL,
							'sex' => $std["sex"],
							'dob' => $std["dob"]  ?? NULL,
							'email' => $std["email"]  ?? NULL,
							'phone' => $std["phone"]  ?? NULL,
							'address' => $std["address"]  ?? NULL,
							'religion' => $std["religion"] ?? NULL,
							'lga_id' => $std["lga_id"] ?? NULL,
							'school_code' => $request->sch_code,
							'session_id' => $activeSesId,
							'api_uuid' => $std["api_uuid"],
							'image' => $this->uploadAvatar($std["image"], $path)
						]
					);
					$data['successful'][] = $std;
				}
			}
			return response()->json(['status' => true, 'message' => "Students Created successfully", "data" => $data], 200);
		} catch (\Exception $e) {
			return response()->json(['message' => $e->getMessage(), "status" => false], 500);
		}
	}

	public function uploadAvatar($image, $path, $custum_resize = null)
	{
		$name =  uniqid();
		$destination = storage_path('app/public/' . $path);
		//  check if file storage path already exists. If No, create a new one
		if (!File::isDirectory($destination)) {
			File::makeDirectory($destination, 0777, true, true);
		}

		if ($custum_resize !== null) {
			$thumbnailImage = Image::make($image)
				->resize(100, 100)
				->save($destination . $name . '.png');
		}

		$thumbnailImage = Image::make($image)
			->resize(150, 150)
			->save($destination . $name . '.png');

		return  asset('storage/' . $path . $thumbnailImage->basename);
	}
	//api query to get all lin requester
	public function api_getAllStudentsRequests(Request $request)
	{
		try {
			$analytics = [];
			$analytics['tot_lin_request'] = LinRequest::where('school_code', $request->filters["school_code"])->count();
			$analytics['tot_approved_lin'] = LinRequest::where(['status' => 'approved', 'school_code' => $request->filters["school_code"]])->count();
			$analytics['tot_pending_lin'] = LinRequest::where(['status' => 'pending', 'school_code' => $request->filters["school_code"]])->count();
			$analytics['tot_rejected_lin'] = LinRequest::where(['status' => 'rejected', 'school_code' => $request->filters["school_code"]])->count();


			$students = LinRequest::join('state_lgas as lga', 'lga.id', '=', 'lin_requests.lga_id')
				->join('states as st', 'st.id', '=', 'lga.state_id')
				->join('sessions', 'sessions.id', '=', 'lin_requests.session_id')
				// ->join('class_schools', 'class_schools.id', '=', 'lin_requests.class_school_id')
				// ->join('class_descriptions as cd', 'cd.id', '=', 'class_schools.class_description_id')
				// ->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
				// ->join('classes as c', 'c.id', 'cp.classes_id')
				// ->join('schools', 'schools.id', '=', 'class_schools.school_id') // Join schools
				->select(
					'lin_requests.*',
					'lin_requests.learner_id as lin',
					'lga.lganame',
					'st.stname',
					'sessions.session_name as sess_name',
					'lin_requests.id as lin_req_id'
				)
				->where([
					'lin_requests.school_code' => $request->filters["school_code"],
					'lin_requests.session_id' => $request->filters["session_id"]
				])
				->paginate(50);

			return response()->json(['status' => true, 'students' => $students, 'analytics' => $analytics]);
		} catch (\Throwable $th) {
			return response()->json(['message' => $th->getMessage(), "status" => false], 500);
		}
	}

	public function getLinApi(Request $request)
	{
		try {
			// $userId = '2021T215400045';
			$ses = getActiveSessionTerm()->session_id;
			$userId = $request->query('userid');

			if (!$userId) {
				return response()->json(['status' => false, 'message' => 'User ID is required'], 400);
			}

			// $user = User::where('userid', $userId)->get();
			$registration = Registration::with('class_school', 'user', 'school')
				->whereHas('user', function ($query) use ($userId) {
					$query->where('userid', $userId);
				})
				->whereHas('session_term', function ($query) use ($ses) {
					$query->where('session_id', $ses);
				})
				->get();


			if (!$registration) {
				return response()->json(['status' => false, 'message' => 'User not found'], 404);
			}

			return response()->json(['status' => true, 'student' => $registration]);
		} catch (\Throwable $th) {
			return response()->json(['message' => $th->getMessage(), "status" => false], 500);
		}
	}
}
