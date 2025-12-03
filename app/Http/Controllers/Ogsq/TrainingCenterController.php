<?php

namespace App\Http\Controllers\Ogsq;

use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Jobs\GenerateStudentNumber;
use App\Models\NewTransaction;
use App\Models\OgsqCertGeneration;
use App\Models\OgsqStudentCerticationRegistration;
use App\Models\OgsqTrainee;
use App\Models\OgsqTrainingCenterOrganization;
use App\Models\OgsqTrainingCenterOrganizationStaff;
use App\Models\OgsqTrainingCenterTradeSelection;
use App\Models\PaymentGateway;
use App\Models\PaymentSchedule;
use App\Models\SkillAreaQualification;
use App\Models\SkillAreaSector;
use App\Models\TrainingCenterOrganization;
use App\Models\TrainingCenterOrganizationEquipment;
use App\Models\TrainingCenterOrganizationStaff;
use App\Models\User;
use App\Models\UserType;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Role as ModelsRole;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PDF;


class TrainingCenterController extends Controller
{
	public function index()
	{
		return Inertia::render('Ogsq/Admin/TrainingCenter/Index');
	}

	public function traineeIndex()
	{
		return Inertia::render('Ogsq/Client/TrainService/Trainee/Index');
	}
	public function addTrainee(Request $request)
	{
		$userType = UserType::where('user_type_name', 'Training Center Student')->firstOrFail();

		$user = User::firstOrNew(['email' => $request->email]);

		$user->fill([
			'fname'         => $request->fname,
			'lname'         => $request->lname,
			'mname'         => $request->mname,
			'sex'           => $request->sex,
			'dob'           => $request->dob,
			'lga_id'        => $request->lga_id,
			'religion'      => $request->religion,
			'image'         => $user->image ?? 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
			'user_type_id'  => $userType->id,
			'password'      => $user->exists ? $user->password : Hash::make(strtolower($request->lname))
		]);

		$user->save();

		if ($request->filled('image')) {
			try {
				$path = 'avatars/ogsq_trainee/';
				$imageName = 'ogsq_trainee_' . $user->id . '_' . time();
				$user->image = uploadAvater($request->image, $path, $imageName);
				$user->save();
			} catch (\Exception $e) {
			}
		}

		// Create or update trainee record
		OgsqTrainee::updateOrCreate(
			['user_id' => $user->id],
			[
				'organization_id' => $request->organization_id,
				'professional'    => $request->professional,
				'place_of_work'   => $request->place_of_work,
				'work_address'    => $request->work_address,
				'work_phone'      => $request->work_phone,
				'work_email'      => $request->work_email,
			]
		);

		return response()->json([
			'status'  => true,
			'message' => 'Trainee created successfully!',
			'data'    => $user
		]);
	}

	public function check_exist(Request $request)
	{
		$check = User::without(['teacher', 'ogun_teaches', 'teach_qualification', 'centre'])->where('email', $request->email)->leftJoin('ogsq_trainees', 'ogsq_trainees.user_id', 'users.id')
			->select('users.*', 'ogsq_trainees.*', 'ogsq_trainees.id as ogsq_trainees_id', 'users.id as id')->first();
		if ($check) {
			return response()->json(['status' => true, 'message' => 'User exist.', 'data' => $check], 200);
		} else {
			return response()->json(['status' => false, 'message' => 'User not exist.'], 200);
		}
	}

	public function get_trainee_data(Request $request)
	{
		if ($request->input('filters.organization_id')) {
			$analytics = OgsqTrainee::selectRaw("
						COUNT(*) AS tot_lin_request,
						SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS tot_approved_lin,
						SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS tot_pending_lin,
						SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS tot_rejected_lin,
						CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_pending_lin_percentage,
						CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_approved_lin_percentage,
						CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_rejected_lin_percentage
					")
				->where('organization_id', $request->input('filters.organization_id'))
				->first();
			$students = OgsqTrainee::with('user');

			if ($request->has('filters')) {

				if (!is_null($request->input('filters.status'))) {
					$students->where('ogsq_trainees.status', $request->input('filters.status'));
				}

				if (!is_null($request->input('filters.search'))) {
					$search = $request->input('filters.search');

					$students->whereHas('user', function ($query) use ($search) {
						$query->where('lname', 'LIKE', "%{$search}%")
							->orWhere('fname', 'LIKE', "%{$search}%")
							->orWhere('mname', 'LIKE', "%{$search}%")
							->orWhere('email', 'LIKE', "%{$search}%");
					});
				}
			}

			$students = $students->paginate(40);

			return response()->json([
				'status' => true,
				'data' => $students,
				'analytics' => $analytics
			]);
		}
		// this is for admin purpose
		if (!$request->input('filters.organization_id')) {
			$analytics = OgsqTrainee::selectRaw("
						COUNT(*) AS tot_lin_request,
						SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS tot_approved_lin,
						SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS tot_pending_lin,
						SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS tot_rejected_lin,
						CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_pending_lin_percentage,
						CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_approved_lin_percentage,
						CASE WHEN COUNT(*) > 0 THEN ROUND((SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) / COUNT(*)) * 100) ELSE 0 END AS tot_rejected_lin_percentage
					")
				->first();
			$students = OgsqTrainee::query()
				->select('organization_id', DB::raw('COUNT(*) as total'))
				->with(['organization:id,org_name,email,lga_id,center_number'])
				->with('user')
				->groupBy('organization_id');


			if ($request->has('filters')) {

				// Filter by status
				if (!is_null($request->input('filters.status'))) {
					$students->where('ogsq_trainees.status', $request->input('filters.status'));
				}

				// Search inside related user table
				if (!is_null($request->input('filters.search'))) {
					$search = $request->input('filters.search');

					// $students->where('lname', 'LIKE', "%{$search}%")
					// 	->orWhere('fname', 'LIKE', "%{$search}%")
					// 	->orWhere('mname', 'LIKE', "%{$search}%")
					// 	->orWhere('email', 'LIKE', "%{$search}%");
				}
			}


			$students = $students->paginate(40);

			return response()->json([
				'status' => true,
				'data' => $students
			]);
		}
	}


	public function check_train_staff_exist(Request $request)
	{

		$user = User::where('email', $request->email)->first();
		if (!is_null($user)) {
			return response()->json([
				'error' => 'User with the specific email (' . $request->email . ') already exists, modify above or use !!!',
				'status' => true
			], 200);
		}
		return response()->json(['status' => false], 200);
	}

	public function check_train_admin_exist(Request $request)
	{

		$user = User::where('email', $request->email)->first();
		if (!is_null($user)) {
			return response()->json([
				'error' => 'User with the specific email already exists,do you wish to use this existing info attached with the email?',
				'data' => $user,
				'status' => true
			], 200);
		}
		return response()->json(['status' => false], 200);
	}

	public function check_train_admin_exist_phone(Request $request)
	{

		$user = User::where('phone', $request->phone)->first();
		if (!is_null($user)) {
			return response()->json([
				'error' => 'User with the specific phone already exists,do you wish to use this existing info attached with the phone?',
				'data' => $user,
				'status' => true
			], 200);
		}
		return response()->json(['status' => false], 200);
	}



	public function create_train_center(Request $request)
	{
		// dd($request->all());
		DB::beginTransaction();

		try {



			$facilities = is_string($request->facilities) ? json_decode($request->facilities, true) : $request->facilities;

			if (!is_array($facilities)) {
				return response()->json(['error' => 'Facilities must be an array'], 400);
			}

			$cacCertificatePath = null;
			if ($request->hasFile('cacCertificate')) {
				$cacCertificatePath = fileConvertToUrl($request->file('cacCertificate'), 'ogsq/uploads/cac_certificates');
			}

			$qaaCertificatePath = null;
			if ($request->hasFile('qaaCertificate')) {
				$qaaCertificatePath = fileConvertToUrl($request->file('qaaCertificate'), 'ogsq/uploads/qaa_certificates');
			}
			$frontViews = [];
			$facilityImages = [];
			$organization = OgsqTrainingCenterOrganization::create([
				'org_name' => $request->organizationName,
				'phone' => $request->phoneNumber,
				'email' => $request->emailAddress,
				'lga_id' => $request->localGovernment,
				'address' => $request->trainingCenter,
				'property_status' => $request->isLocationOwned,
				'facilities' =>  $facilities,
				'available_classroom' => $request->classroomsAvailable,
				'available_office' => $request->officesAvailable,
				'organization_agreement' => $request->organization_agreement,
				'cac_certificate' => $cacCertificatePath,
				'qaa_certificate' => $qaaCertificatePath,
			]);

			if ($request->hasFile('facilities_images') && !is_string($request->input('facilities_images'))) {
				$arrIndex = $request->facilities_images_idx;
				$files = $request->file('facilities_images');

				$convert_json = !is_null($organization) ? json_decode($organization->facilities_images, true) : [];

				foreach ($files as $key => $file) {
					$idx = $arrIndex[$key];
					$convert_json[$idx] = $this->uploadAvatar($file, "ogsq/organization/{$request->school_code}/", "facility_" . ($idx + 1));
				}

				$facilityImages = $convert_json;
			}

			if ($request->hasFile('front_view_images') && !is_string($request->input('front_view_images'))) {
				$arrIndex = $request->front_view_images_idx;
				$files = $request->file('front_view_images');

				$convert_json = !is_null($organization) ? json_decode($organization->front_view_images, true) : [];

				foreach ($files as $key => $file) {
					$idx = $arrIndex[$key];
					$convert_json[$idx] = $this->uploadAvatar($file, "flagship/{$request->school_code}/", "front_view_" . ($idx + 1));
				}

				$frontViews = $convert_json;
			}
			$data['facilities_images'] = !empty($facilityImages) ? json_encode($facilityImages) : ($flagship->facilities_images ?? null);
			$data['front_view_images'] = !empty($frontViews) ? json_encode($frontViews) : ($flagship->front_view_images ?? null);
			$organization->front_view_images = $data['front_view_images'];
			$organization->facilities_images = $data['facilities_images'];
			$organization->save();

			if ($organization) {


				// $coordinator = User::updateOrCreate([
				// 			'email'=> $request->adminEmail,
				// 			'phone' => $request->adminPhone,
				// ],[
				// 			'fname' => $request->firstName,
				// 			'lname' => $request->lastName,
				// 			'sex' => $request->gender,
				// 			'mname' => $request->middleName,
				// 			'user_type_id' => 9,
				// 			'password' => Hash::make(strtolower($request->lastName)),
				// 			'email_verified_at' => Carbon::now(),
				// 		]);
				$byEmail = User::where('email', $request->adminEmail)->first();
				$byPhone = User::where('phone', $request->adminPhone)->first();

				if ($byEmail && $byPhone && $byEmail->id !== $byPhone->id) {
					// Conflict: email and phone belong to different users
					throw ValidationException::withMessages([
						'adminEmail' => 'Email already exists for another user.',
						'adminPhone' => 'Phone already exists for another user.',
					]);
				}

				$coordinator = $byEmail ?? $byPhone;

				if ($coordinator) {
					$coordinator->update([
						'fname' => $request->firstName,
						'lname' => $request->lastName,
						'sex' => $request->gender,
						'mname' => $request->middleName,
						'user_type_id' => 9,
						'password' => Hash::make(strtolower($request->lastName)),
						'email' => $request->adminEmail,
						'phone' => $request->adminPhone,

						'email_verified_at' => Carbon::now(),
					]);
				} else {
					$coordinator = User::create([
						'email' => $request->adminEmail,
						'phone' => $request->adminPhone,
						'fname' => $request->firstName,
						'lname' => $request->lastName,
						'sex' => $request->gender,
						'mname' => $request->middleName,
						'user_type_id' => 9,
						'password' => Hash::make(strtolower($request->lastName)),
						'email_verified_at' => Carbon::now(),
					]);
				}




				$organization->coordinator_id  = $coordinator->id;
				$organization->save();
				$roles = ModelsRole::where('name', 'ogsq_coordinator')->first();
				$coordinator->roles()->sync($roles);
			}



			if ($organization) {
				$staffList = is_string($request->staffList) ? json_decode($request->staffList, true) : $request->staffList;

				foreach ($staffList as $index => $staff) {
					$user = User::where('email', $staff["email"])->first();
					if (is_null($user)) {
						$user = User::create([
							'fname' => $staff["fname"],
							'lname' => $staff["lname"],
							'mname' => $staff["mname"],
							'email' => $staff["email"],
							'phone' => $staff["phone"],
							'sex' => $staff["gender"],
							'user_type_id' => 10,
							'email_verified_at' => Carbon::now(),
							'password' => Hash::make(strtolower($staff["lname"]))

						]);
						$roles = ModelsRole::where('name', 'ogsq_staff')->first();
						$user->roles()->sync($roles);
					}

					$cvPath = $request->hasFile("staffList.$index.cv") ? fileConvertToUrl($request->file("staffList.$index.cv"), 'ogsq/uploads/cvs') : null;
					$degreePath = $request->hasFile("staffList.$index.degree") ? fileConvertToUrl($request->file("staffList.$index.degree"), 'ogsq/uploads/degree') : null;
					$employmentLetterPath = $request->hasFile("staffList.$index.employment") ? $request->file("staffList.$index.employment", 'ogsq/uploads/employment') : null;
					$previousExperiencePath = $request->hasFile("staffList.$index.previousExperience") ? $request->file("staffList.$index.previousExperience", 'ogsq/uploads/previousExperience') : null;

					// Handle category-specific certificate uploads
					$cacCertificatePath = $request->hasFile("staffList.$index.cacCertificate") ? fileConvertToUrl($request->file("staffList.$index.cacCertificate"), 'ogsq/uploads/staff_cac') : null;
					$level1QaaCertificatePath = $request->hasFile("staffList.$index.level1QaaCertificate") ? fileConvertToUrl($request->file("staffList.$index.level1QaaCertificate"), 'ogsq/uploads/staff_qaa_level1') : null;
					$level3QaaCertificatePath = $request->hasFile("staffList.$index.level3QaaCertificate") ? fileConvertToUrl($request->file("staffList.$index.level3QaaCertificate"), 'ogsq/uploads/staff_qaa_level3') : null;
					$iqamCertificatePath = $request->hasFile("staffList.$index.iqamCertificate") ? fileConvertToUrl($request->file("staffList.$index.iqamCertificate"), 'ogsq/uploads/staff_iqam') : null;

					$staff_record = OgsqTrainingCenterOrganizationStaff::create([
						'user_id' => $user->id,
						'organization_id' => $organization->id,
						'position' => $staff['position'],
						'employment_type' => $staff['employmentType'],
						'qualification' => $staff['qualification'],
						'qualification_date' => $staff['date'],
						'staff_category' => $staff['staffCategory'] ?? 'general_staff',
						'cv' => $cvPath,
						'highest_degree' => $degreePath,
						'employment_letter' => $employmentLetterPath,
						'previous_work_exprience' => $previousExperiencePath,
						'cac_certificate' => $cacCertificatePath,
						'level1_qaa_certificate' => $level1QaaCertificatePath,
						'level3_qaa_certificate' => $level3QaaCertificatePath,
						'iqam_certificate' => $iqamCertificatePath,
					]);
				}
			}

			if ($organization) {
				$tradeData = is_string($request->tradeData) ? json_decode($request->tradeData, true) : $request->tradeData;

				foreach ($tradeData as $key => $eqp) {
					$insert_equipment = OgsqTrainingCenterTradeSelection::create([
						'organization_id' => $organization->id,
						'sector_id' => $eqp["skill_area"],
						'skill_area_qualifications' => $eqp["selectedQualifications"],
						'equipment_list' => $eqp["eqp_available"],
						'physical_quantity'  => $eqp["physical_quantity"],
					]);
				}
			}


			DB::commit();

			return response()->json(['status' => true, 'message' => 'Training Center Created Successfully'], 200);
		} catch (\Illuminate\Validation\ValidationException $e) {
			DB::rollBack();

			return response()->json([
				'status' => false,
				'errors' => $e->errors()
			], 422);
		} catch (\Throwable $th) {
			DB::rollBack();

			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}


	public function fetch_train_center(Request $request)
	{
		try {
			$data = OgsqTrainingCenterOrganization::with(['coordinator', 'trade_selection', 'trade_selection.skill_area_sector', 'staff', 'lga'])
				->withCount('trade_selection');

			if (isset($request->filters['status']) && $request->filters['status'] === "approve") {
				$data = $data->where(function ($q) {
					$q->where('status', 'approved');
				});
			}

			if (isset($request->filters['status']) && $request->filters['status'] === "pend") {
				$data = $data->where('status', 'pending')
					->orWhere('status', 'rejected');
			}

			if (isset($request->filters['lga_id'])) {
				$data = $data->where('lga_id', $request->filters['lga_id']);
			}

			$data = $data->paginate(30);

			$allQualificationIds = [];

			$data->getCollection()->transform(function ($item) use (&$allQualificationIds) {
				if ($item->trade_selection->isNotEmpty()) {
					// dd($item);

					$item->trade_selection->transform(function ($trade) use (&$allQualificationIds) {
						$qualificationIds = $trade->skill_area_qualifications ?? [];
						$trade->qualification = SkillAreaQualification::whereIn('id', $qualificationIds)->get();

						$allQualificationIds = array_merge($allQualificationIds, $qualificationIds);

						return $trade;
					});
				}
				$item->total_qualifications = count(array_unique($allQualificationIds));

				return $item;
			});


			return response()->json([
				'status' => true,
				'data' => $data
			], 200);
		} catch (\Throwable $th) {
			return response()->json(['status' => false, 'error' => $th->getMessage()], 500);
		}
	}


	public function get_train_center(Request $request)
	{
		try {
			$lgaId = $request->input('lga_id');
			// return 'Received lga_id parameter: ' . $lgaId;

			$data = OgsqTrainingCenterOrganization::with([
				'coordinator',
				'trade_selection',
				'trade_selection.skill_area_sector',
				'staff',
				'lga'
			])->withCount('trade_selection');

			// Always filter for approved centers
			$data->where('status', 'approved');

			// Apply LGA filter if provided
			if ($lgaId) {
				$data->where('lga_id', $lgaId);
			}

			// Paginate results
			$data = $data->paginate(30);

			// Transform collection to include per-center qualification counts
			$data->getCollection()->transform(function ($item) {
				if ($item->trade_selection->isNotEmpty()) {
					$qualificationIds = $item->trade_selection
						->pluck('skill_area_qualifications')
						->flatten()
						->filter()
						->unique()
						->values()
						->all();
					$item->total_qualifications = count($qualificationIds);
					$item->qualifications = SkillAreaQualification::whereIn('id', $qualificationIds)->get();
				} else {
					$item->total_qualifications = 0;
					$item->qualifications = [];
				}
				return $item;
			});

			return response()->json([
				'status' => true,
				'data' => $data
			], 200);
		} catch (\Throwable $th) {
			return response()->json(['status' => false, 'error' => $th->getMessage()], 500);
		}
	}



	public function fetch_train_center_analytic(Request $request)
	{
		$result = DB::select("
            SELECT
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_centers,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected_centers,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved_centers,
                SUM(CASE WHEN withdrawn = 1 THEN 1 ELSE 0 END) AS withdrawn_centers
            FROM ogsq_training_center_organizations
        ");

		return response()->json([
			'status' => true,
			'data' => $result[0] ?? []
		], 200);
	}


	public function update_train_center(Request $request, $id)
	{
		try {
			DB::beginTransaction();

			$organization = OgsqTrainingCenterOrganization::findOrFail($id);

			$organization->update([
				'org_name' => $request->org_name,
				'phone' => $request->phone,
				'email' => $request->email,
				'lga_id' => $request->lga_id,
				'address' => $request->address,
				'property_status' => $request->property_status,
				'facilities' => $request->selectedFacilities,
				'available_classroom' => $request->available_classroom,
				'available_office' => $request->available_office,
				'organization_agreement' => $request->organization_agreement,
			]);

			if ($organization->coordinator_id && $request->has('coordinator')) {
				$coordinatorData = $request->coordinator;
				$coordinator = User::find($organization->coordinator_id);
				if ($coordinator) {
					$coordinator->update([
						'fname' => $coordinatorData['fname'],
						'lname' => $coordinatorData['lname'],
						'mname' => $coordinatorData['mname'],
						'email' => $coordinatorData['email'],
						'phone' => $coordinatorData['phone'],
						'sex' => $coordinatorData['sex'],
					]);
				}
			}

			foreach ($request->trade_selection as $key => $eqp) {
				$qualificationIds = array_map(fn($q) => $q['id'], $eqp["qualification"]);
				OgsqTrainingCenterTradeSelection::where(['organization_id' => $id, 'id' => $eqp["id"]])->update([
					'sector_id' => $eqp["sector_id"],
					'skill_area_qualifications' => $qualificationIds,
					'equipment_list' => $eqp["equipment_list"],
					// 'skill_area_qualifications' => $eqp["selectedQualifications"],
					'physical_quantity' => $eqp["physical_quantity"]
				]);
			}
			DB::commit();
			return response()->json(['status' => true, 'message' => 'Training Center Updated Successfully'], 200);
		} catch (\Illuminate\Validation\ValidationException $e) {
			DB::rollBack();

			return response()->json([
				'status' => false,
				'errors' => $e->errors()
			], 422);
		} catch (\Throwable $th) {
			DB::rollBack();

			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}
	public function process_application(Request $request, $id)
	{
		try {
			$org = OgsqTrainingCenterOrganization::where('id', $request->id)->first();
			$track_org = $org;
			if (is_null($org)) {
				return response()->json(['status' => false, 'message' => 'No record with the id found on the system'], 500);
			}

			if ($request->process_status == 'rejected' || $request->process_status == 'approved') {
				$org->status = $request->process_status;
			}

			if ($request->process_status == 'withdrawn') {
				$org->status = 'pending';
				$org->withdrawn = 1;
			}
			$org->save();
			$org->center_number = generate_ogsq_center_number($track_org->id);



			return response()->json([
				'status' => true,
				'message' => $request->process_status == 'withdrawn' ? 'Approval Withdrawn Successfully' : 'Application Processed Successfully',
			], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	// client section
	public function clientIndex()
	{
		return Inertia::render('Ogsq/Client/TrainService/Index');
	}
	public function certificate()
	{
		return Inertia::render('Ogsq/Client/TrainService/Certification');
	}

	public function coordinator_organization_skill_area(Request $request)
	{
		try {
			$coordinator = Auth::user();
			if (!$coordinator || !$coordinator->id) {
				return response()->json(['status' => false, 'message' => 'User not authenticated'], 401);
			}

			$organization = OgsqTrainingCenterOrganization::where('coordinator_id', $coordinator->id)->first();
			if (!$organization) {
				return response()->json(['status' => false, 'message' => 'No organization found for this coordinator', 'coordinator_id' => $coordinator->id], 404);
			}

			$tradeSelections = OgsqTrainingCenterTradeSelection::with(['skill_area_sector', 'skill_area_sector.skill_area_payments'])->where('organization_id', $organization->id)->get();

			return response()->json([
				'status' => true,
				'data' => $tradeSelections,
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}

	public function coordinator_organization_skill_area_qualification(Request $request, $skill_area)
	{
		try {
			$coordinator = Auth::user();
			if (!$coordinator || !$coordinator->id) {
				return response()->json(['status' => false, 'message' => 'User not authenticated'], 401);
			}

			$organization = OgsqTrainingCenterOrganization::where('coordinator_id', $coordinator->id)->first();
			if (!$organization) {
				return response()->json(['status' => false, 'message' => 'No organization found for this coordinator', 'coordinator_id' => $coordinator->id], 500);
			}

			$tradeSelections = OgsqTrainingCenterTradeSelection::with('skill_area_sector')->where([
				'organization_id' => $organization->id,
				'sector_id' => $skill_area,
			])->get();

			$qualificationIds = $tradeSelections->pluck('skill_area_qualifications')
				->flatten()
				->filter()
				->unique()
				->values()
				->all();

			$qualifications = SkillAreaQualification::whereIn('id', $qualificationIds)
				->orderBy('qualification_name')
				->get();

			return response()->json([
				'status' => true,
				'data' => $qualifications,
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}
	public function check_existing_student(Request $request)
	{
		$request->validate([
			'registration_number' => 'required',
		]);

		$data = OgsqStudentCerticationRegistration::where('cert_reg_no', $request->registration_number)
			->with('user')->first();

		if (is_null($data)) {
			return response()->json(['status' => false, 'message' => 'No record found with the given registration number'], 500);
		}
		return response()->json([
			'status' => true,
			'data' => $data,
		], 200);
	}

	public function check_existing_student_with_mail(Request $request)
	{

		$request->validate([
			'email' => 'required',
		]);

		$user = User::where('email', $request->email)->first();
		if (is_null($user)) {
			return response()->json(['status' => false, 'message' => 'No record found with the given email'], 200);
		}
		return response()->json([
			'status' => true,
			'message' => 'User with the above email already exist on the system !!!',
			'data' => $user
		], 200);
	}
	public function generate_number(Request $request)
	{
		try {
			DB::beginTransaction();
			$coordinator = Auth::user();
			if (!$coordinator || !$coordinator->id) {
				return response()->json(['status' => false, 'message' => 'User not authenticated'], 401);
			}

			$organization = OgsqTrainingCenterOrganization::where('coordinator_id', $coordinator->id)
				->where('status', 'approved')
				->first();
			if (!$organization) {
				return response()->json(['status' => false, 'message' => 'No organization found, wait for admin approval', 'coordinator_id' => $coordinator->id], 500);
			}

			if (count($request->batch_list) > 0) {
				foreach ($request->batch_list as $key => $student) {

					if (is_null($student['student_number'])) {
						GenerateStudentNumber::dispatch(
							$student['ogsq_student_id'],
							$student['organization_id'],
							$student['skill_area_id'],
							$student['qualification_id']
						);
					}
				}

				DB::commit();

				return response()->json([
					'message' => 'Student Number generated successfully,manually reload for now!!!',
					'status' => true,
				], 200);
			}
		} catch (\Throwable $th) {
			DB::rollBack();

			return response()->json([
				'error' => $th->getMessage(),
			], 500);
		}
	}

	public function register_student_for_cert(Request $request)
	{
		try {
			DB::beginTransaction();

			$coordinator = Auth::user();
			if (!$coordinator || !$coordinator->id) {
				return response()->json(['status' => false, 'message' => 'User not authenticated'], 401);
			}

			$organization = OgsqTrainingCenterOrganization::where('coordinator_id', $coordinator->id)
				->where('status', 'approved')
				->first();

			if (!$organization) {
				return response()->json([
					'status' => false,
					'message' => 'No organization found, wait for admin approval'
				], 500);
			}

			$batchNo = generateBatchId();
			$student_ids = [];

			if (count($request->students) > 0) {
				foreach ($request->students as $student) {

					$registration = null;
					$check_user = null;

					/*
                |--------------------------------------------------------------------------
                | IF A CERT REG NUMBER WAS PROVIDED
                | -> Never create a new registration
                | -> Reuse the existing registration record
                |--------------------------------------------------------------------------
                */
					if (!is_null($student['reg_no'])) {

						$existingReg = OgsqStudentCerticationRegistration::where('cert_reg_no', $student['reg_no'])->first();

						if (!$existingReg) {
							return response()->json([
								'status' => false,
								'message' => 'Invalid registration number provided: ' . $student['reg_no']
							], 404);
						}

						// Get student user
						$check_user = User::find($existingReg->ogsq_student_id);

						// Reuse existing registration
						$registration = $existingReg;
					}

					/*
                |--------------------------------------------------------------------------
                | IF NO REG_NO WAS PROVIDED
                | -> Check if student account exists
                | -> Create user if necessary
                | -> REUSE registration if already exists
                |--------------------------------------------------------------------------
                */ else {
						// Check existing user
						$check_user = User::where('email', $student['email'])->first();

						if (!$check_user) {
							// Create user with default image
							$check_user = User::create([
								'fname' => $student['fname'],
								'lname' => $student['lname'],
								'mname' => $student['mname'],
								'email' => $student['email'],
								'password' => Hash::make(strtolower($student['lname'])),
								'dob' => $student['dob'],
								'sex' => $student['gender'],
								'user_type_id' => 11,
								'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848', // Default image
							]);

							// Handle passport upload for new students
							if (isset($student['passport']) && !empty($student['passport']) && $student['student_type'] === 'no') {
								try {
									$path = 'avatars/ogsq_students/';
									$imageName = 'ogsq_student_' . $check_user->id . '_' . time();
									$check_user->image = uploadAvater($student['passport'], $path, $imageName);
									$check_user->save();
								} catch (\Exception $e) {
									// Log the error but don't stop the process
									// \Log::error('Error uploading passport for OGQS student: ' . $e->getMessage());
								}
							}

							// Attach role
							$role = ModelsRole::where('name', 'ogsq_student')->first();
							$check_user->roles()->attach($role);
						}

						// Check if registration already exists to avoid duplicates
						$existingRegistration = OgsqStudentCerticationRegistration::where([
							'organization_id' => $organization->id,
							'ogsq_student_id' => $check_user->id,
							'skill_area_id' => $student['skill_area'],
							'qualification_id' => $student['skill_qualification'],
						])->first();

						if ($existingRegistration) {
							// Reuse existing registration
							$registration = $existingRegistration;
						} else {
							// Create NEW registration
							$registration = OgsqStudentCerticationRegistration::create([
								'organization_id' => $organization->id,
								'ogsq_student_id' => $check_user->id,
								'skill_area_id' => $student['skill_area'],
								'qualification_id' => $student['skill_qualification'],
								'status' => 'pending',
								'cert_reg_no' => generateOgsqNumber(),
								'batch_no' => $batchNo,
							]);
						}
					}

					/*
                |--------------------------------------------------------------------------
                | PROCESS CERTIFICATION DETAILS (ONLY IF NOT ALREADY STORED)
                |--------------------------------------------------------------------------
                */
					if ($registration && $check_user) {
						array_push($student_ids, $check_user->id);

						if (isset($student['level']) && isset($student['selected_units']) && !empty($student['selected_units'])) {

							$formattedUnits = [];
							foreach ($student['selected_units'] as $unit) {
								$formattedUnits[] = [
									'unit_name' => $unit,
									'status' => 'pending'
								];
							}

							// Prevent duplicate cert generation
							$existingCertGen = OgsqCertGeneration::where('registration_id', $registration->id)->first();

							if (!$existingCertGen) {
								OgsqCertGeneration::create([
									'registration_id' => $registration->id,
									'skill_area_id' => $student['skill_area'],
									'qualification_id' => $student['skill_qualification'],
									'registered_level' => $student['level'],
									'registered_units' => $formattedUnits
								]);
							}
						}

						// Queue student number generation
						GenerateStudentNumber::dispatch(
							$check_user->id,
							$organization->id,
							$student['skill_area'],
							$student['skill_qualification']
						);
					}
				}
			}

			DB::commit();

			return response()->json([
				'message' => 'Students registered successfully. Existing registrations reused.',
				'status' => true,
				'student_user_ids' => $student_ids
			]);
		} catch (\Throwable $th) {

			DB::rollBack();

			return response()->json([
				'error' => $th->getMessage(),
			], 500);
		}
	}
	public function update_student_registered_unit_status(Request $request)
	{
		try {
			// Find the certification record
			$submitted = OgsqCertGeneration::where([
				'id' => $request->certification_id,
				'registration_id' => $request->registration_id,
				'skill_area_id' => $request->skill_area,
				'qualification_id' => $request->skill_qualification,
				'registered_level' => $request->level,
			])->first();

			// Check if record exists
			if (!$submitted) {
				return response()->json([
					'status' => false,
					'message' => 'Certification record not found'
				], 404);
			}

			// Get the registered units array
			$registeredUnits = $submitted->registered_units;

			// Find the unit by name and current status
			$unitIndex = null;
			foreach ($registeredUnits as $index => $unit) {
				if ($unit['unit_name'] === $request->unit_name && $unit['status'] === $request->current_status) {
					$unitIndex = $index;
					break;
				}
			}

			// Validate unit was found
			if ($unitIndex === null) {
				return response()->json([
					'status' => false,
					'message' => 'Unit not found with the specified name and current status'
				], 404);
			}

			// Update the status of the specific unit
			$registeredUnits[$unitIndex]['status'] = $request->new_status;

			// Add credit value if provided and status is approved
			if ($request->new_status === 'approved' && $request->has('credit')) {
				$registeredUnits[$unitIndex]['credit'] = $request->credit;
			} elseif ($request->new_status !== 'approved') {
				// Remove credit if status is not approved
				unset($registeredUnits[$unitIndex]['credit']);
			}

			// Save the updated units back to the database
			$submitted->registered_units = $registeredUnits;
			$submitted->save();

			return response()->json([
				'status' => true,
				'message' => 'Unit status updated successfully',
				'data' => [
					'unit_name' => $request->unit_name,
					'new_status' => $request->new_status,
					'credit' => $request->new_status === 'approved' ? $request->credit : null
				]
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => 'Error updating unit status',
				'error' => $th->getMessage()
			], 500);
		}
	}

	public function registered_unit(Request $request, $cert_id, $reg_id)
	{
		$data = OgsqCertGeneration::where('id', $cert_id)->with([
			'registration.user',
			'qualification',
			'skillArea',
			'registration.organization'
		])
			->first();

		return Inertia::render('Ogsq/Admin/UnitList', ['data' => $data]);
	}
	public function generate_ogsq_certificate(Request $request)
	{
		try {
			// Validate request data
			$request->validate([
				'certification_id' => 'required|integer',
				'registration_id' => 'required|integer',
				'skill_area_id' => 'required|integer',
				'qualification_id' => 'required|integer',
				'level' => 'required|string',
			]);


			// Get the certification data with explicit joins to ensure relationships are loaded
			$certification = OgsqCertGeneration::where([
				'id' => $request->certification_id,
				'registration_id' => $request->registration_id,
				'skill_area_id' => $request->skill_area_id,
				'qualification_id' => $request->qualification_id,
				'registered_level' => $request->level,
			])->first();

			// Check if certification exists
			if (!$certification) {
				return response()->json([
					'status' => false,
					'message' => 'Certification record not found'
				], 404);
			}

			// Load the relationships explicitly
			$certification->load([
				'registration.user',
				'qualification',
				'skillArea',
				'registration.organization'
			]);

			// Log the certification data for debugging

			// Check if registration relationship is loaded
			if (!$certification->registration) {
				return response()->json([
					'status' => false,
					'message' => 'Registration data not found'
				], 500);
			}

			// Check if user relationship is loaded
			if (!$certification->registration->user) {
				return response()->json([
					'status' => false,
					'message' => 'Student data not found'
				], 500);
			}

			// Check if qualification relationship is loaded
			if (!$certification->qualification) {
				return response()->json([
					'status' => false,
					'message' => 'Qualification data not found'
				], 500);
			}

			// Check if skillArea relationship is loaded
			if (!$certification->skillArea) {
				return response()->json([
					'status' => false,
					'message' => 'Skill area data not found'
				], 500);
			}

			// Check if organization relationship is loaded
			if (!$certification->registration->organization) {
				return response()->json([
					'status' => false,
					'message' => 'Organization data not found'
				], 500);
			}

			// Decode registered units if they're stored as JSON
			$registeredUnits = $certification->registered_units;
			if (is_string($registeredUnits)) {
				$registeredUnits = json_decode($registeredUnits, true);
			}


			// Filter approved units
			$approvedUnits = array_filter($registeredUnits, function ($unit) {
				return isset($unit['status']) && $unit['status'] === 'approved';
			});

			// Count approved units
			$approvedCount = count($approvedUnits);

			// If no units are approved, return error
			if ($approvedCount === 0) {
				return response()->json([
					'status' => false,
					'message' => 'No approved units found for this certification'
				], 400);
			}

			// Determine achievement text based on approved units
			$totalUnits = count($registeredUnits);
			if ($approvedCount === $totalUnits) {
				$achievementText = "has achieved the full award";
			} else {
				$achievementText = "has achieved a total of {$approvedCount} units award";
			}

			// Prepare data for certificate with more defensive checks
			$certificateData = [
				'student_name' => trim(
					($certification->registration->user->fname ?? '') . ' ' .
						($certification->registration->user->lname ?? '') . ' ' .
						($certification->registration->user->mname ?? '')
				),
				'level' => $certification->registered_level ?? 'N/A',
				'qualification' => $certification->qualification->qualification_name ?? 'N/A',
				'skill_area' => $certification->skillArea->sector_name ?? 'N/A',
				'achievement_text' => $achievementText,
				'approved_units' => array_values($approvedUnits),
				'organization_name' => $certification->registration->organization->org_name ?? 'N/A',
				'cert_reg_no' => $certification->registration->cert_reg_no ?? 'N/A',
				'date_of_award' => now()->format('jS F, Y'),
				'photo_url' => $certification->registration->user->image ?? null,
				'id' => $certification->id,
				'reg_id' => $certification->registration->id,
			];


			// Generate PDF certificate
			$pdf = PDF::loadView('ogsqcertificate.certificate', $certificateData);

			// Return the PDF as a download with proper headers
			return response($pdf->output(), 200, [
				'Content-Type' => 'application/pdf',
				'Content-Disposition' => 'attachment; filename="ogsq_certificate_' . $certification->id . '.pdf"',
				'Cache-Control' => 'no-cache, no-store, must-revalidate',
				'Pragma' => 'no-cache',
				'Expires' => '0',
			]);
		} catch (\Throwable $th) {
			// Log::error('Error generating certificate: ' . $th->getMessage(), [
			// 	'exception' => $th,
			// 	'trace' => $th->getTraceAsString(),
			// 	'request_data' => $request->all()
			// ]);
			return response()->json([
				'status' => false,
				'message' => 'Error generating certificate',
				'error' => $th->getMessage()
			], 500);
		}
	}
	// public function register_student_for_cert(Request $request)
	// {
	// 	try {
	// 		DB::beginTransaction();
	// 		$coordinator = Auth::user();
	// 		if (!$coordinator || !$coordinator->id) {
	// 			return response()->json(['status' => false, 'message' => 'User not authenticated'], 401);
	// 		}

	// 		$organization = OgsqTrainingCenterOrganization::where('coordinator_id', $coordinator->id)
	// 			->where('status', 'approved')
	// 			->first();
	// 		if (!$organization) {
	// 			return response()->json(['status' => false, 'message' => 'No organization found, wait for admin approval', 'coordinator_id' => $coordinator->id], 500);
	// 		}

	// 		$batchNo = generateBatchId();

	// 		$student_ids = [];
	// 		if (count($request->students) > 0) {
	// 			foreach ($request->students as $key => $student) {
	// 				$registration = null;
	// 				$check_user = null;

	// 				if (!is_null($student['reg_no'])) {
	// 					$std = OgsqStudentCerticationRegistration::where('cert_reg_no', $student['reg_no'])->first();
	// 					if (!is_null($std)) {
	// 						$registration = OgsqStudentCerticationRegistration::create([
	// 							'organization_id' => $organization->id,
	// 							'ogsq_student_id' => $std['ogsq_student_id'],
	// 							'skill_area_id' => $student['skill_area'],
	// 							'qualification_id' => $student['skill_qualification'],
	// 							'status' => 'pending',
	// 							'cert_reg_no' => $std['cert_reg_no'],
	// 							'batch_no' => $batchNo
	// 						]);
	// 						// Get the user associated with this registration
	// 						$check_user = User::find($std['ogsq_student_id']);
	// 					}
	// 				} else {
	// 					$check_user = User::where('email', $student['email'])->first();

	// 					if (is_null($check_user)) {
	// 						$check_user = User::create([
	// 							'fname' => $student['fname'],
	// 							'lname' => $student['lname'],
	// 							'mname' => $student['mname'],
	// 							'email' => $student['email'],
	// 							'password' => Hash::make(strtolower($student['lname'])),
	// 							'dob' => $student['dob'],
	// 							'sex' => $student['gender'],
	// 							'user_type_id' => 11,

	// 						]);
	// 						$roles = ModelsRole::where('name', 'ogsq_student')->first();
	// 						$check_user->roles()->attach($roles);
	// 					}

	// 					$registration = OgsqStudentCerticationRegistration::updateOrCreate([
	// 						'organization_id' => $organization->id,
	// 						'ogsq_student_id' => $check_user->id,
	// 						'skill_area_id' => $student['skill_area'],
	// 						'qualification_id' => $student['skill_qualification'],
	// 						'status' => 'pending'
	// 					], [
	// 						'cert_reg_no' => generateOgsqNumber(),
	// 						'batch_no' => $batchNo
	// 					]);
	// 				}

	// 				if ($registration && $check_user) {
	// 					array_push($student_ids, $check_user->id);

	// 					// Store the certification details including level and units
	// 					if (isset($student['level']) && isset($student['selected_units']) && !empty($student['selected_units'])) {
	// 						// Format units as objects with unit_name and status
	// 						$formattedUnits = [];
	// 						foreach ($student['selected_units'] as $unit) {
	// 							$formattedUnits[] = [
	// 								'unit_name' => $unit,
	// 								'status' => 'pending'
	// 							];
	// 						}

	// 						// Create certification generation record
	// 						OgsqCertGeneration::create([
	// 							'registration_id' => $registration->id,
	// 							'skill_area_id' => $student['skill_area'],
	// 							'qualification_id' => $student['skill_qualification'],
	// 							'registered_level' => $student['level'],
	// 							'registered_units' => $formattedUnits
	// 						]);
	// 					}

	// 					GenerateStudentNumber::dispatch(
	// 						$check_user->id,
	// 						$organization->id,
	// 						$student['skill_area'],
	// 						$student['skill_qualification']
	// 					);
	// 				}
	// 			}

	// 			DB::commit();

	// 			return response()->json([
	// 				'message' => 'Students registered successfully on waitlist,make payment to avoid clear of data',
	// 				'status' => true,
	// 				'student_user_ids' => $student_ids
	// 			]);
	// 		}
	// 	} catch (\Throwable $th) {
	// 		DB::rollBack();

	// 		return response()->json([
	// 			'error' => $th->getMessage(),
	// 		], 500);
	// 	}
	// }



	// public function generateOgsqStudentNumber($stds)
	// {
	// 	if (!empty($stds)) {
	// 		dispatch(function () use ($stds) {
	// 			$std = 
	// 		});
	// 	}
	// }
	public function fetch_student_cert_request_by_batch(Request $request)
	{
		try {
			$organization = null;
			if ($request->user()) {
				$organization = OgsqTrainingCenterOrganization::with([
					'coordinator',
					'trade_selection',
					'trade_selection.skill_area_sector',
					'staff',
					'lga'
				])
					->where('coordinator_id', $request->user()->id)
					->where('status', 'approved')

					->first();
			}

			if (!$organization) {
				return response()->json([
					'status' => false,
					'message' => 'Organization not found',
				], 404);
			}

			$data = OgsqStudentCerticationRegistration::query()
				->select([
					'batch_no',
					'created_at',
					DB::raw('COUNT(*) as applied'),
					DB::raw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved'),
					DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as outstanding')
				])
				->where('organization_id', $organization->id)
				->groupBy('batch_no');

			$results = $data->paginate(10);

			return response()->json([
				'status' => true,
				'message' => 'List of student by batch',
				'data' => $results
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => 'Error fetching data',
				'error' => $th->getMessage()
			], 500);
		}
	}

	public function fetch_student_cert_request_by_skill_area(Request $request)
	{
		try {
			$organization = null;
			if ($request->user()) {
				$organization = OgsqTrainingCenterOrganization::with([
					'coordinator',
					'trade_selection',
					'trade_selection.skill_area_sector',
					'staff',
					'lga'
				])
					->where('status', 'approved')
					->where('coordinator_id', $request->user()->id)
					->first();
			}

			if (!$organization) {
				return response()->json([
					'status' => false,
					'message' => 'Organization not found',
				], 404);
			}

			$data = OgsqStudentCerticationRegistration::with(['qualification', 'skill_area'])
				->where('organization_id', $organization->id)
				->select([
					'skill_area_id',
					'qualification_id',
					'created_at',
					DB::raw('COUNT(*) as applied'),
					DB::raw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved'),
					DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as outstanding')
				])
				->groupBy('skill_area_id');


			$results = $data->paginate(10);

			return response()->json([
				'status' => true,
				'message' => 'List of student by skill area',
				'data' => $results
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => 'Error fetching data',
				'error' => $th->getMessage()
			], 500);
		}
	}

	public function get_batch_list(Request $request, $batch_no, $type)
	{
		try {
			$query = OgsqStudentCerticationRegistration::with(['user', 'qualification'])
				->where('batch_no', $batch_no);

			if ($type == 'approved') {
				$query->where('status', 'approved');
			} elseif ($type == 'pending') {
				$query->where('status', 'pending');
			}

			$results = $query->get();

			return response()->json([
				'status' => true,
				'message' => 'List of students in batch',
				'data' => $results
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => 'Error fetching data',
				'error' => $th->getMessage()
			], 500);
		}
	}

	public function get_qualification_list(Request $request, $skill_area_id, $type)
	{
		try {
			$query = OgsqStudentCerticationRegistration::with(['user', 'qualification'])
				->where('skill_area_id', $skill_area_id);

			if ($type == 'approved') {
				$query->where('status', 'approved');
			} elseif ($type == 'pending') {
				$query->where('status', 'pending');
			}

			$results = $query->get();

			return response()->json([
				'status' => true,
				'message' => 'List of students in batch',
				'data' => $results
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => 'Error fetching data',
				'error' => $th->getMessage()
			], 500);
		}
	}

	public function analytic(Request $request)
	{
		try {

			$organization = null;
			if ($request->user()) {
				$organization = OgsqTrainingCenterOrganization::with([
					'coordinator',
					'trade_selection',
					'trade_selection.skill_area_sector',
					'staff',
					'lga'
				])
					->where('status', 'approved')
					->where('coordinator_id', $request->user()->id)
					->first();
			}

			if (!$organization) {
				return response()->json([
					'status' => false,
					'message' => 'Organization not found',
				], 404);
			}

			$data = OgsqStudentCerticationRegistration::query()
				->join('users', 'users.id', '=', 'ogsq_student_certication_registrations.ogsq_student_id')
				->selectRaw('
            COUNT(*) as total_applied,
            SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as total_approved,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as total_pending,

            SUM(CASE WHEN users.sex = "male" THEN 1 ELSE 0 END) as male_applied,
            SUM(CASE WHEN users.sex = "female" THEN 1 ELSE 0 END) as female_applied,

            SUM(CASE WHEN status = "approved" AND users.sex = "male" THEN 1 ELSE 0 END) as male_approved,
            SUM(CASE WHEN status = "approved" AND users.sex = "female" THEN 1 ELSE 0 END) as female_approved,

            SUM(CASE WHEN status = "pending" AND users.sex = "male" THEN 1 ELSE 0 END) as male_pending,
            SUM(CASE WHEN status = "pending" AND users.sex = "female" THEN 1 ELSE 0 END) as female_pending
        ')
				->where('organization_id', $organization->id)
				->first();



			return response()->json([
				'status' => true,
				'message' => 'Analytics',
				'data' => $data
			], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function adminCertificateIndex()
	{
		return Inertia::render('Ogsq/Admin/Certification/Index');
	}




	public function fetch_certificate_by_org(Request $request)
	{
		try {
			$data = DB::table('ogsq_student_certication_registrations as r')
				->join('ogsq_training_center_organizations as o', 'r.organization_id', '=', 'o.id')
				->join('state_lgas as lga', 'lga.id', '=', 'o.lga_id')
				->select(
					'o.id as organization_id',
					'o.org_name as org_name',
					'r.status as batch_status',
					'lga.id as lga_id',
					'lga.lganame as lganame',
					DB::raw('COUNT(DISTINCT r.batch_no) as total_applications')
				)
				->where('r.status', $request->filters['status'])
				->groupBy('o.id', 'o.org_name');

			if ($request->has('filters')) {
				if (!is_null($request->input('filters.lga'))) {
					$data->where(['o.lga_id' => $request->input('filters.lga')]);
				}
			}
			$data = $data->paginate(20);

			return response()->json(['data' => $data, 'message' => 'Record retrieved successfully', 'status' => true], 200);
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}

	public function fetch_certificate_by_batch(Request $request)
	{
		try {
			$organizationId = $request->input('organization_id');
			$status = $request->filters['status'] ?? null;

			// First, get all registration records with basic student info
			$query = DB::table('ogsq_student_certication_registrations as r')
				->join('users as u', 'u.id', '=', 'r.ogsq_student_id')
				->leftJoin('skill_area_qualifications as q', 'q.id', '=', 'r.qualification_id')
				->leftJoin('skill_area_sectors as s', 's.id', '=', 'r.skill_area_id')
				->join('ogsq_training_center_organizations as o', 'r.organization_id', '=', 'o.id')
				->select(
					'r.batch_no',
					'r.status as batch_status',
					'u.fname',
					'u.lname',
					'u.mname',
					'r.cert_reg_no',
					'r.ogsq_student_id',
					'r.id as reg_id',
					'u.sex',
					'u.email',
					'u.dob',
					'q.qualification_name as qualification_name',
					's.sector_name as sector_name',
					'o.id as organization_id'
				)
				->where('r.organization_id', $organizationId);

			if ($status) {
				$query->where('r.status', $status);
			}

			$records = $query->get();

			// Get all certification generations for these registrations
			$registrationIds = $records->pluck('reg_id')->unique();
			$certGenerations = DB::table('ogsq_cert_generations as cg')
				->leftJoin('skill_area_qualifications as q', 'q.id', '=', 'cg.qualification_id')
				->leftJoin('skill_area_sectors as s', 's.id', '=', 'cg.skill_area_id')
				->select(
					'cg.id',
					'cg.registration_id',
					'cg.registered_level',
					'cg.registered_units',
					'cg.qualification_id',
					'q.qualification_name',
					'cg.skill_area_id',
					's.sector_name as skill_area_name'
				)
				->whereIn('cg.registration_id', $registrationIds)
				->get()
				->groupBy('registration_id');

			$grouped = $records->groupBy('batch_no');

			$formattedData = [];

			foreach ($grouped as $batchNo => $students) {
				$formattedData[] = [
					'batch_no' => $batchNo,
					'total_in_batch' => $students->count(),
					'organization_id' => $organizationId,
					'students' => $students->map(function ($student) use ($certGenerations) {
						// Get all certification entries for this student
						$studentCertifications = [];
						if ($certGenerations->has($student->reg_id)) {
							$studentCertifications = $certGenerations[$student->reg_id]->map(function ($cert) {
								return [
									'registered_level' => $cert->registered_level,
									'registered_units' => $cert->registered_units ? json_decode($cert->registered_units, true) : [],
									'qualification_id' => $cert->qualification_id,
									'qualification_name' => $cert->qualification_name,
									'skill_area_id' => $cert->skill_area_id,
									'skill_area_name' => $cert->skill_area_name,
									'id' => $cert->id,
								];
							})->values()->toArray();
						}

						return [
							'full_name' => $student->fname . ' ' . $student->lname . ' ' . $student->mname,
							'ogsq_number' => $student->cert_reg_no,
							'gender' => $student->sex,
							'email' => $student->email,
							'ogsq_student_id' => $student->ogsq_student_id,
							'reg_id' => $student->reg_id,
							'batch_status' => $student->batch_status,
							'batch_no' => $student->batch_no,
							'dob' => $student->dob,
							'qualification' => $student->qualification_name ?? 'N/A',
							'sector_name' => $student->sector_name ?? 'N/A',
							'organization_id' => $student->organization_id,
							'certifications' => $studentCertifications
						];
					})->values()->toArray(),
				];
			}

			return response()->json(['data' => $formattedData, 'message' => 'Record retrieved successfully'], 200);
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}

	public function fetch_certificate_in_all_org_together(Request $request)
	{
		try {
			$data = DB::table('ogsq_student_certication_registrations as r')
				->join('users as u', 'u.id', '=', 'r.ogsq_student_id')
				->join('ogsq_training_center_organizations as o', 'r.organization_id', '=', 'o.id')
				->join('state_lgas as lga', 'lga.id', '=', 'o.lga_id')
				->leftJoin('skill_area_qualifications as q', 'q.id', '=', 'r.qualification_id')
				->leftJoin('skill_area_sectors as s', 's.id', '=', 'r.skill_area_id')
				->select(
					'o.id as organization_id',
					'o.org_name as org_name',
					'r.status as batch_status',
					'lga.id as lga_id',
					'lga.lganame as lganame',
					'r.batch_no',
					'r.created_at as date_applied',
					'u.fname',
					'u.lname',
					'u.mname',
					'r.cert_reg_no',
					'u.sex',
					'u.email',
					'u.dob',
					'q.qualification_name as qualification_name',
					's.sector_name as sector_name'
				)
				->where('r.status', $request->filters['status']);

			if ($request->has('filters')) {
				if (!is_null($request->input('filters.lga'))) {
					$data->where(['o.lga_id' => $request->input('filters.lga')]);
				}

				if (!is_null($request->input('filters.skill_area'))) {
					$data->where(['r.skill_area_id' => $request->input('filters.skill_area')]);
				}

				if (!is_null($request->input('filters.qualification_id'))) {
					$data->where(['r.qualification_id' => $request->input('filters.qualification_id')]);
				}
			}
			$data = $data->paginate(20);

			return response()->json(['data' => $data, 'message' => 'Record retrieved successfully', 'status' => true], 200);
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}

	public function treat_status(Request $request)
	{
		try {
			$ogsq_student_id = $request->data['ogsq_student_id'];
			$batch_no = $request->data['batch_no'];
			$organization_id = $request->data['organization_id'];
			$batch_status = $request->data['batch_status'];
			$reg_id = $request->data['reg_id'];

			$data_check = OgsqStudentCerticationRegistration::where(
				[
					'ogsq_student_id' => $ogsq_student_id,
					'batch_no' => $batch_no,
					'organization_id' => $organization_id,
					'id' => $reg_id
				]
			)->first();
			if (is_null($data_check)) {
				return response()->json(['message' => 'No data found', 'error' => true], 500);
			}

			$data_check->update([
				'status' => $batch_status
			]);
			return response()->json(['message' => 'Treated Successfully', 'status' => true], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function treat_all(Request $request)
	{


		try {
			$batch_no = $request->data['batch'];
			$organization_id = $request->data['organization_id'];
			$batch_status = $request->data['status'];


			$data_check = OgsqStudentCerticationRegistration::where(
				[
					'batch_no' => $batch_no,
					'organization_id' => $organization_id,
				]
			)->first();
			if (is_null($data_check)) {
				return response()->json(['message' => 'No data found', 'error' => true], 500);
			}

			$data_check->update([
				'status' => $batch_status
			]);
			return response()->json(['message' => 'Treated Successfully', 'status' => true], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function updateStaff(Request $request)
	{
		DB::beginTransaction();
		try {
			// Find the staff record
			$staff = OgsqTrainingCenterOrganizationStaff::findOrFail($request->input('id'));

			// Update user details
			$user = User::findOrFail($staff->user_id);
			$user->fname = $request->input('fname');
			$user->lname = $request->input('lname');
			$user->mname = $request->input('mname');
			$user->email = $request->input('email');
			$user->phone = $request->input('phone');
			$user->save();

			// Update staff details
			$staff->position = $request->input('position');
			$staff->qualification = $request->input('qualification');
			$staff->staff_category = $request->input('staff_category');

			// Handle file uploads
			$fileFields = ['cv', 'highest_degree', 'employment_letter', 'previous_work_exprience', 'cac_certificate', 'level1_qaa_certificate', 'level3_qaa_certificate', 'iqam_certificate'];
			foreach ($fileFields as $field) {
				if ($request->hasFile($field)) {
					if ($staff->$field) {
						$path = str_replace(url('/'), '', $staff->$field);
						$path = ltrim($path, '/');
						if (File::exists(public_path($path))) {
							File::delete(public_path($path));
						}
					}
					$path = fileConvertToUrl($request->file($field), 'ogsq/uploads/' . $field);
					$staff->$field = $path;
				}
			}

			$staff->save();

			DB::commit();

			$updatedStaff = OgsqTrainingCenterOrganizationStaff::with('user')->find($staff->id);

			return response()->json([
				'message' => 'Staff information updated successfully.',
				'staff' => $updatedStaff
			]);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
		}
	}

	public function admin_cert_analytic(Request $request)
	{
		try {
			$data = OgsqStudentCerticationRegistration::query()
				->join('users', 'users.id', '=', 'ogsq_student_certication_registrations.ogsq_student_id')
				->selectRaw("
                    COUNT(ogsq_student_certication_registrations.id) as total_applications,

                    SUM(CASE WHEN users.sex = 'male' THEN 1 ELSE 0 END) as total_male_applied,
                    SUM(CASE WHEN users.sex = 'female' THEN 1 ELSE 0 END) as total_female_applied,

                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'approved' THEN 1 ELSE 0 END) as total_approved,
                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'approved' AND users.sex = 'male' THEN 1 ELSE 0 END) as total_approved_male,
                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'approved' AND users.sex = 'female' THEN 1 ELSE 0 END) as total_approved_female,

                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'pending' THEN 1 ELSE 0 END) as total_pending,
                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'pending' AND users.sex = 'male' THEN 1 ELSE 0 END) as total_pending_male,
                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'pending' AND users.sex = 'female' THEN 1 ELSE 0 END) as total_pending_female,

                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'declined' THEN 1 ELSE 0 END) as total_declined,
                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'declined' AND users.sex = 'male' THEN 1 ELSE 0 END) as total_declined_male,
                    SUM(CASE WHEN ogsq_student_certication_registrations.status = 'declined' AND users.sex = 'female' THEN 1 ELSE 0 END) as total_declined_female
                ")
				->first();

			return response()->json([
				'message' => 'certificate analytics',
				'status' => true,
				'data' => $data
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'message' => 'Error fetching certificate analytics',
				'status' => false,
				'error' => $th->getMessage()
			], 500);
		}
	}
	// dashboard
	public function dashboard()
	{
		return Inertia::render('Ogsq/Admin/Dashboard/Index');
	}

	public function top_train_center_by_certification_obtained()
	{
		try {
			$query = DB::table('ogsq_student_certication_registrations as r')
				->join('ogsq_training_center_organizations as o', 'r.organization_id', '=', 'o.id')
				->join('state_lgas as lga', 'lga.id', '=', 'o.lga_id')
				->leftJoin('ogsq_training_center_trade_selection as offered_sectors', 'offered_sectors.organization_id', '=', 'o.id')
				->selectRaw("
                    o.id as organization_id,
                    o.org_name as org_name,
                    lga.lganame as lganame,
                    COUNT(DISTINCT offered_sectors.sector_id) as total_sectors_offered,
                    COUNT(CASE WHEN r.is_generated = 'yes' THEN 1 ELSE NULL END) as total_certifications_obtained
                ")
				->groupBy('o.id', 'o.org_name', 'lga.lganame')
				->orderByDesc('total_certifications_obtained')
				->get();

			return response()->json([
				'message' => 'Top training centers by certifications obtained',
				'status' => true,
				'data' => $query
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'message' => $th->getMessage(),
				'status' => true
			], 500);
		}
	}

	public function top_Qualification_by_certification_obtained()
	{
		try {
			$query = DB::table('ogsq_student_certication_registrations as r')
				->join('skill_area_qualifications as q', 'q.id', '=', 'r.qualification_id')
				->join('skill_area_sectors as s', 's.id', '=', 'r.skill_area_id')
				->selectRaw("
                    r.qualification_id,
                    s.sector_name,
                    q.qualification_name as qualification_name,
                    COUNT(CASE WHEN r.is_generated = 'yes' THEN 1 ELSE NULL END) as total_certifications_obtained
                ")
				->groupBy('r.qualification_id', 'q.qualification_name')
				->orderByDesc('total_certifications_obtained')
				->get();

			return response()->json([
				'message' => 'Top Qualification by certifications obtained',
				'status' => true,
				'data' => $query
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'message' => $th->getMessage(),
				'status' => false
			], 500);
		}
	}
	public function admin_dashboard_analytic_overview()
	{
		try {
			$totalTrainingCenters = DB::table('ogsq_training_center_organizations')->count();

			$totalSkillAreas = DB::table('ogsq_training_center_trade_selection')
				->distinct('sector_id')
				->count('sector_id');

			$qualifications = DB::table('ogsq_training_center_trade_selection')
				->pluck('skill_area_qualifications')
				->filter()
				->flatMap(function ($json) {
					return json_decode($json, true);
				})
				->unique()
				->count();

			$totalCertificationsIssued = DB::table('ogsq_student_certication_registrations')
				->where('is_generated', 'yes')
				->count();

			return response()->json([
				'message' => 'Admin Dashboard Analytic Overview',
				'status' => true,
				'data' => [
					'total_training_centers' => $totalTrainingCenters,
					'total_skill_areas' => $totalSkillAreas,
					'total_qualifications' => $qualifications,
					'total_certifications_issued' => $totalCertificationsIssued,
				]
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'message' => $th->getMessage(),
				'status' => false
			], 500);
		}
	}

	public function train_center_by_distribution(Request $request)
	{
		try {
			$type = $request->filters['type'] ?? null;
			$state_id = config('moest.state_id');

			if ($type === 'lga') {
				$lgas = DB::table('state_lgas as sl')
					->leftJoin('ogsq_training_center_organizations as org', function ($join) {
						$join->on('org.lga_id', '=', 'sl.id');
					})
					->where('sl.state_id', $state_id)
					->select(
						'sl.lganame',
						DB::raw('COALESCE(COUNT(org.id), 0) as total_organizations')
					)
					->groupBy('sl.lganame')
					->orderBy('sl.lganame', 'ASC')
					->get();

				$data['LGA'] = array_column($lgas->toArray(), 'lganame');
				$data['center_data'] = array_column($lgas->toArray(), 'total_organizations');
			} else {
				$result = DB::table('skill_area_sectors as sa')
					->leftJoin('ogsq_training_center_trade_selection as center_trade', 'center_trade.sector_id', '=', 'sa.id')
					->leftJoin('ogsq_training_center_organizations as org', 'org.id', '=', 'center_trade.organization_id')
					->select(
						'sa.sector_name as skill_area',
						DB::raw('SUM(CASE WHEN center_trade.organization_id IS NULL THEN 0 ELSE 1 END) as total_organizations')
					)
					->groupBy('sa.id', 'sa.sector_name')
					->orderBy('sa.sector_name', 'ASC')
					->get();

				$data['skill_area'] = array_column($result->toArray(), 'skill_area');
				$data['center_data'] = array_column($result->toArray(), 'total_organizations');
			}

			return response()->json([
				'message' => 'Admin Dashboard Analytic Overview',
				'status' => true,
				'data' => $data,
				'type' => $type
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'message' => 'Error processing request',
				'error' => $th->getMessage()
			], 500);
		}
	}

	public function skill_area_distribution(Request $request)
	{
		try {
			$type = $request->filters['type'] ?? null;
			$state_id = config('moest.state_id');

			if ($type === 'lga') {
				$lgas = DB::table('state_lgas as sl')
					->leftJoin('ogsq_training_center_organizations as org', 'org.lga_id', '=', 'sl.id')
					->leftJoin('ogsq_training_center_trade_selection as center_trade', 'org.id', '=', 'center_trade.organization_id')
					->leftJoin('skill_area_sectors as sa', 'center_trade.sector_id', '=', 'sa.id')
					->where('sl.state_id', $state_id)
					->select(
						'sl.lganame',
						DB::raw('COUNT(DISTINCT sa.id) as total_skill_areas')
					)
					->groupBy('sl.id', 'sl.lganame')
					->orderBy('sl.lganame', 'ASC')
					->get();

				$data['LGA'] = array_column($lgas->toArray(), 'lganame');
				$data['center_data'] = array_column($lgas->toArray(), 'total_skill_areas');

				return response()->json($data);
			} else if ($type === 'certification') {
				$result = DB::table('skill_area_sectors as sa')
					->leftJoin('ogsq_student_certication_registrations as certification', 'certification.skill_area_id', '=', 'sa.id')
					->select(
						'sa.sector_name as skill_area',
						DB::raw('COUNT(DISTINCT certification.id) as certification'),
					)
					->groupBy('sa.id', 'sa.sector_name')
					->orderBy('sa.sector_name', 'ASC')
					->get();

				$data['skill_area'] = array_column($result->toArray(), 'skill_area');
				$data['center_data'] = array_column($result->toArray(), 'certification');
			} else if ($type === 'qualification') {
				$result = DB::table('skill_area_sectors as sa')
					->leftJoin('skill_area_qualifications as qualification', 'qualification.skill_area_sector_id', '=', 'sa.id')

					->select(
						'sa.sector_name as skill_area',
						DB::raw('COUNT(DISTINCT qualification.id) as qualification')
					)
					->groupBy('sa.id', 'sa.sector_name')
					->orderBy('sa.sector_name', 'ASC')
					->get();

				$data['skill_area'] = array_column($result->toArray(), 'skill_area');
				$data['center_data'] = array_column($result->toArray(), 'qualification');
			}

			return response()->json([
				'message' => 'Admin Dashboard Analytic Overview',
				'status' => true,
				'data' => $data,
				'type' => $type
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'message' => 'Error processing request',
				'error' => $th->getMessage()
			], 500);
		}
	}
	public function skill_qualification_analytic(Request $request)
	{
		try {
			$totalTrainingCenters = DB::table('ogsq_training_center_organizations')
				->where('status', 'approved')
				->count();

			$total_qualification = DB::table('skill_area_qualifications')
				->count();

			$certificate_issued = DB::table('ogsq_student_certication_registrations')
				->where('is_generated', 'yes')
				->where('status', 'approved')
				->count();

			$certificate_issued_per_gender = DB::table('ogsq_student_certication_registrations')
				->join('users as u', 'u.id', '=', 'ogsq_student_certication_registrations.ogsq_student_id')
				->where('is_generated', 'yes')
				->where('ogsq_student_certication_registrations.status', 'approved')
				->selectRaw('
					SUM(CASE WHEN u.sex = "male" THEN 1 ELSE 0 END) as male_count,
					SUM(CASE WHEN u.sex = "female" THEN 1 ELSE 0 END) as female_count,
					COUNT(*) as total_generated,
					ROUND((SUM(CASE WHEN u.sex = "male" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as male_percentage,
					ROUND((SUM(CASE WHEN u.sex = "female" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as female_percentage
				')
				->first();


			$data = [
				'approved_center' => $totalTrainingCenters,
				'qualifications' => $total_qualification,
				'certificate_issued' => $certificate_issued,
				'certificateData' => $certificate_issued_per_gender
			];
			return response()->json([
				'message' => 'Admin Dashboard Analytic Overview',
				'status' => true,
				'data' => $data,
			], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	// informal technical analytics

	public function technical_education_analytic(Request $request)
	{
		try {
			$technical_schools = DB::table('schools as sch')
				->where('school_type_id', 5)
				->where('status', 'active')
				->selectRaw('
        SUM(CASE WHEN sch.school_category = "public" THEN 1 ELSE 0 END) as public_count,
        SUM(CASE WHEN sch.school_category = "aprivate" THEN 1 ELSE 0 END) as aprivate_count,
        SUM(CASE WHEN sch.school_category = "uprivate" THEN 1 ELSE 0 END) as uprivate_count,
        COUNT(*) as total_technical,
        ROUND((SUM(CASE WHEN sch.school_category = "public" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as public_percentage,
        ROUND((SUM(CASE WHEN sch.school_category = "aprivate" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as aprivate_percentage,
        ROUND((SUM(CASE WHEN sch.school_category = "uprivate" THEN 1 ELSE 0 END) / COUNT(*) * 100), 2) as uprivate_percentage
    ')
				->first();

			// learners
			$technical_learners = DB::table('schools as sch')
				->join('students as std', 'std.school_id', '=', 'sch.id')
				->join('users as u', 'u.id', '=', 'std.user_id')
				->join('registrations as reg', 'reg.user_id', '=', 'u.id')
				->where('sch.school_type_id', 5)
				->where('sch.status', 'active')
				->selectRaw('
						COUNT(*) as enrolled,
						COUNT(CASE WHEN reg.promotion_recommendation = "graduated" THEN 1 END) as graduated,
						ROUND(
							(COUNT(CASE WHEN reg.promotion_recommendation = "graduated" THEN 1 END) / COUNT(*)) * 100, 2
						) as percentage
					')
				->first();

			$data = [
				'technical_schools' => $technical_schools,
				'technical_learners' => $technical_learners,
			];
			return response()->json([
				'message' => 'Admin Dashboard Analytic Overview',
				'status' => true,
				'data' => $data,
			], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}





	//  make payment



	public function create_transaction(Request $request)
	{
		DB::beginTransaction();

		try {
			$payment_summary = $request->paymentList['summary'];
			$payment_total = $request->paymentList['totalAmount'];

			if (count($payment_summary) > 0) {
				$batch_id = Str::random(12) . time();
				$data = [];

				foreach ($payment_summary as $key => $value) {
					$payment_schedule = PaymentSchedule::with(['payment_name', 'payment_gateway', 'payment_revenue'])
						->where('id', $value['payment_schdule_id'])
						->first();

					if (!$payment_schedule) {
						throw new \Exception('Schedule not found! Possible fraud attempt.');
					}

					$private_key = PaymentGateway::where('id', $payment_schedule->payment_gateway->id)
						->first()
						->private_key;

					$transaction_reference_id = Str::random(12) . time();
					$students = $value['user_ids'];

					foreach ($students as $std) {
						$data[] = [
							'transaction_reference_id' => $transaction_reference_id,
							'user_id' => Auth::id(),
							'paid_for' => $std,
							'expected_amount' => $payment_schedule->amount * $value['numStudents'],
							// 'amount_paid' => $payment_schedule->amount * $value['numStudents'],
							'transaction_date' => now(),
							'batch_id' => $batch_id,
							'payment_schedule_id' => $value['payment_schdule_id'],
							'transaction_description' => $value['skillName'] . '...payment for the selected student'
						];
					}
				}

				NewTransaction::insert($data);

				$randNumber = rand(pow(10, 11 - 1), pow(10, 11) - 1);
				$user = Auth::user();

				// dd($payment_schedule->payment_gateway->merchant_id);

				$data = [
					'request_id' => $batch_id,
					'customer_email' => $user->email ?? "{$user->id}@changeyourmail.com",
					'customer_phone' => $user->phone ?? $randNumber,
					'customer_id' => $user->id,
					'amount' => $payment_total,
					'customer_fname' => $user->fname,
					'customer_lname' => $user->lname,
					'pay_type' => "{$payment_schedule->payment_name->name} | {$user->lname} | {$user->fname} | {$payment_total}",
					'public_key' => config('bpms.keys.public'),
					'private_key' => config('bpms.keys.private'),
					'school_rev_code' => config('bpms.keys.school_rev_code'),
					'merchant_id' => $payment_schedule->payment_gateway->merchant_id,
					'fee_bearer' => 'client',
					'school_key' => config('skoolPay.keys.merchant_id'),
					'schedule' => $payment_schedule,
					'transaction_items' => [
						[
							"item_description" => "payment for the selected student",
							"item_amount" => $payment_total,
							"item_revenue_code" => $payment_schedule->payment_name->revenue_code
						]
					],
					'application_id' => $request->id,
					'callback_url' => config('bpms.url.ogmoest_callback') . "leaners_enrollment/bece/payment/callback",
					'hash_type' => 'sha256',
					'url' => config('bpms.url.edutams_bpms') . "/checkout/entry"
				];



				$data['hash_string'] = "request_id={$data['request_id']}"
					. "&callback_url={$data['callback_url']}"
					. "&customer_email={$data['customer_email']}"
					. "&customer_phone={$data['customer_email']}"
					. "&customer_first_name={$data['customer_fname']}"
					. "&customer_first_name={$data['customer_lname']}"
					. "&public-key={$data['public_key']}";
				$data['hash'] = hash_hmac($data['hash_type'], $data['hash_string'], $data['private_key']);

				DB::commit();
				return ['data' => $data];
				// return Inertia::render('LearnersEnrollment/Pay', ['data' => $data]);

				return redirect()->route('ogsq.training_center.client.redirect', ['data' => $data]);
			} else {
				throw new \Exception('Payment summary should not be empty!');
			}
		} catch (\Throwable $th) {
			DB::rollBack();
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}

	public function redirect(Request $request)
	{
		return Inertia::render('LearnersEnrollment/Pay', ['data' => $request->data['data']]);
	}

	public function pay_history(Request $request)
	{
		try {
			$user_id = Auth::user()->id;
			$data = NewTransaction::join('ogsq_training_center_organizations as org', 'org.coordinator_id', 'new_transactions.user_id')
				->where(['org.coordinator_id' => $user_id]);

			// Filter by status
			if ($request->has('filters') && isset($request->filters['status'])) {
				$data->where('new_transactions.status', $request->filters['status']);
			}

			// Filter by search
			if ($request->has('filters') && isset($request->filters['search'])) {
				$searchData = $request->filters['search'];
				$data->where(function ($query) use ($searchData) {
					$query->where('new_transactions.transaction_description', 'LIKE', "%$searchData%")
						->orWhere('new_transactions.batch_id', 'LIKE', "%$searchData%");
				});
			}

			// Filter by date range
			if ($request->has('filters') && (isset($request->filters['from']) || isset($request->filters['to']))) {
				$to = $request->filters['to'] ?? null;
				$from = $request->filters['from'] ?? null;

				$data->where(function ($query) use ($to, $from) {
					if ($from) {
						$query->where('new_transactions.transaction_date', '>=', $from);
					}
					if ($to) {
						$query->where('new_transactions.transaction_date', '<=', $to);
					}
				});
			}
			$data = $data->groupBy('new_transactions.batch_id')
				->select(
					'new_transactions.batch_id',
					'new_transactions.status',
					'new_transactions.transaction_description',
					'new_transactions.transaction_date',
					DB::raw('SUM(DISTINCT new_transactions.expected_amount) as total_expected_amount')
				)
				->get();

			return response()->json(['data' => $data, 'status' => true], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}
}
