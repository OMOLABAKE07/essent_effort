<?php

namespace App\Http\Controllers\Ame;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassEducationCenterRequest;
use App\Models\AgencyForMassEducation\AmeCenter;
// use App\Models\AgencyForMassEducation\AmeCenter;
use App\Models\AgencyForMassEducation\AmeCenterType;
use App\Models\AgencyForMassEducation\AmeProgramme;
use App\Models\AgencyForMassEducation\AmeProgrammeSubject;
use App\Models\AgencyForMassEducation\AmeSubjectBank;
use App\Models\AmeClassRegistration;
use App\Models\AmeFacilitator;
use App\Models\StateLga;
use App\Models\User;
// use App\Models\AmeFacilitator;
use App\Models\AmeStudent;
use App\Models\UserType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AgencyForMassEducationController extends Controller
{
	public function index()
	{
		return Inertia::render('AgencyForMassEducation/Index');
	}

	public function programme()
	{
		return Inertia::render('AgencyForMassEducation/Programme/Index');
	}

	public function curriculum()
	{
		return Inertia::render('AgencyForMassEducation/Curriculum/Index');
	}

	public function centerIndex()
	{
		return Inertia::render('AgencyForMassEducation/Center/Index');
	}

	public function student()
	{
		return Inertia::render('AgencyForMassEducation/Profile/Student/Index');
	}

	public function facilitator()
	{
		return Inertia::render('AgencyForMassEducation/Profile/Facilitator/Index');
	}


	public function ameProgramme(Request $request)
	{
		$filters = $request->input('filters', []);
		$user = Auth::user();

		if ($user->hasRole('ame_center_facilitator')) {
			$facilitator = AmeFacilitator::with('ame_center')->where('user_id', $user->id)->first();
			$filters['ame_center_type'] = $facilitator->ame_center->center_type_id;
		}


		$query = AmeProgramme::with('centerType'); // Eager load center type relationship

		if (!empty($filters['ame_center_type'])) {
			$centerTypeId = DB::table('ame_center_types')
				->where('name', $filters['ame_center_type'])
				->value('center_type_id');
			$query->where('center_type_id', $centerTypeId);
		}
		if (!empty($filters['ame_programme_name'])) {
			$query->where('ame_programme_name', 'like', '%' . $filters['ame_programme_name'] . '%');
		}

		$programmes = $query->get()->map(function ($programme) {
			return [
				'id' => $programme->ame_programme_id,
				'ame_programme_id' => $programme->ame_programme_id,
				'ame_center_type' => $programme->centerType->name, // Use center type name
				'ame_programme_name' => $programme->ame_programme_name,
				'ame_levels' => json_decode($programme->ame_levels, true),
			];
		});
		return response()->json([
			'data' => $programmes,
		]);
	}

	public function getProgrammesByCenterType(Request $request)
	{
		$request->validate([
			'center_type_id' => 'required|integer|exists:ame_programmes,center_type_id',
		]);

		$centerTypeId = $request->center_type_id;

		$programmes = AmeProgramme::where('center_type_id', $centerTypeId)->get();

		return response()->json([
			'status' => 'success',
			'data' => $programmes
		]);
	}

	public function stateRegCenterAnalytic(Request $request)
	{
		try {

			$data = $data = DB::table('ame_centers as center')
				->select(
					'center_type.name as center_type_name',
					DB::raw('COUNT(center.center_id) as total_centers'),
					DB::raw('SUM(CASE WHEN center.center_type = "public" THEN 1 ELSE 0 END) as public_count'),
					DB::raw('SUM(CASE WHEN center.center_type = "private" THEN 1 ELSE 0 END) as private_count'),
					DB::raw('SUM(CASE WHEN center.center_type = "NGO" THEN 1 ELSE 0 END) as ngo_count'),
					DB::raw('ROUND((SUM(CASE WHEN center.center_type = "public" THEN 1 ELSE 0 END) / COUNT(center.center_id)) * 100, 1) as public_percentage'),
					DB::raw('ROUND((SUM(CASE WHEN center.center_type = "private" THEN 1 ELSE 0 END) / COUNT(center.center_id)) * 100, 1) as private_percentage'),
					DB::raw('ROUND((SUM(CASE WHEN center.center_type = "NGO" THEN 1 ELSE 0 END) / COUNT(center.center_id)) * 100, 1) as ngo_percentage')
				)
				->join('ame_center_types as center_type', 'center.center_type_id', '=', 'center_type.center_type_id')
				->groupBy('center.center_type_id', 'center_type.name')
				->get();

			return response()->json([
				'status' => true,
				'data' => $data
			], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function enrollmentCompletionRateCenterAnalytic(Request $request)
	{
		try {
			$rawData = DB::table('ame_centers as center')
				->select(
					'center_type.name as center_type_name',
					DB::raw('COUNT(center.center_id) as total_centers'),
					DB::raw('COUNT(student.id) as enrolled_count'),
					DB::raw('COUNT(CASE WHEN users.sex = "male" THEN 1 ELSE NULL END) as male_enrolled'),
					DB::raw('COUNT(CASE WHEN users.sex = "female" THEN 1 ELSE NULL END) as female_enrolled'),
					DB::raw('COUNT(CASE WHEN student.is_graduated = "yes" THEN 1 ELSE NULL END) as graduated_count'),
					DB::raw('COUNT(CASE WHEN student.is_graduated = "yes" AND users.sex = "male" THEN 1 ELSE NULL END) as male_graduated'),
					DB::raw('COUNT(CASE WHEN student.is_graduated = "yes" AND users.sex = "female" THEN 1 ELSE NULL END) as female_graduated')
				)
				->join('ame_center_types as center_type', 'center.center_type_id', '=', 'center_type.center_type_id')
				->leftJoin('ame_students as student', 'center.center_id', '=', 'student.center_id')
				->leftJoin('users', 'student.user_id', '=', 'users.id')
				->groupBy('center.center_type_id', 'center_type.name')
				->get();

			$formattedData = $rawData->map(function ($item) {
				return [
					'type' => $item->center_type_name,
					'sections' => [
						[
							'name' => 'Enrolled',
							'TOTAL_STUDENTS' => $item->enrolled_count,
							'subcategories' => [
								['name' => 'Male', 'count' => $item->male_enrolled],
								['name' => 'Female', 'count' => $item->female_enrolled]
							]
						],
						[
							'name' => 'Graduated',
							'TOTAL_STUDENTS' => $item->graduated_count,
							'subcategories' => [
								['name' => 'Male', 'count' => $item->male_graduated],
								['name' => 'Female', 'count' => $item->female_graduated]
							]
						]
					]
				];
			});

			return response()->json([
				'status' => true,
				'data' => $formattedData
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}

	public function stateRegCenterChartData(Request $request)
	{
		$state_id = config('moest.state_id');

		try {
			$lgas = DB::table('state_lgas')
				->where('state_id', $state_id)
				->pluck('lganame')
				->values()
				->all();

			$categories = DB::table('ame_center_types')
				->pluck('name')
				->values()
				->all();

			$rawData = DB::table('ame_centers as center')
				->join('ame_center_types as ct', 'center.center_type_id', '=', 'ct.center_type_id')
				->join('state_lgas as sl', 'sl.id', '=', 'center.lga_id')
				->where('sl.state_id', $state_id)
				->groupBy('sl.lganame', 'ct.name')
				->select(
					'sl.lganame as lga_name',
					'ct.name as center_type',
					DB::raw('COUNT(center.center_id) as center_count')
				)
				->get()
				->all();

			$series = array_fill_keys(
				$categories,
				array_fill(0, count($lgas), 0)
			);

			foreach ($rawData as $row) {
				$lgaIndex = array_search($row->lga_name, $lgas);
				if ($lgaIndex !== false) {
					$series[$row->center_type][$lgaIndex] = (int) $row->center_count;
				}
			}

			return response()->json([
				'status' => true,
				'data' => [
					'LGA' => $lgas,
					'categories' => $categories,
					'series' => $series
				]
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}

	public function centerFacilitatorChartData(Request $request)
	{
		$state_id = config('moest.state_id');

		try {
			$lgas = DB::table('state_lgas')
				->where('state_id', $state_id)
				->pluck('lganame')
				->values()
				->all();

			$categories = DB::table('ame_center_types')
				->pluck('name')
				->values()
				->all();

			$rawData = DB::table('ame_facilitators as f')
				->join('ame_centers as center', 'f.center_id', '=', 'center.center_id')
				->join('ame_center_types as ct', 'center.center_type_id', '=', 'ct.center_type_id')
				->join('state_lgas as sl', 'sl.id', '=', 'center.lga_id')
				->where('sl.state_id', $state_id)
				->groupBy('sl.lganame', 'ct.name')
				->select(
					'sl.lganame as lga_name',
					'ct.name as center_type',
					DB::raw('COUNT(f.id) as facilitator_count')
				)
				->get()
				->all();

			$series = array_fill_keys(
				$categories,
				array_fill(0, count($lgas), 0)
			);

			foreach ($rawData as $row) {
				$lgaIndex = array_search($row->lga_name, $lgas);
				if ($lgaIndex !== false) {
					$series[$row->center_type][$lgaIndex] = (int) $row->facilitator_count;
				}
			}

			return response()->json([
				'status' => true,
				'data' => [
					'LGA' => $lgas,
					'categories' => $categories,
					'series' => $series
				]
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}





	public function analysisOverview(Request $request)
	{
		try {
			// center overview
			$center_overview = DB::table('ame_centers as center')
				->select(
					'center_type.name as center_type_name',
					DB::raw('COUNT(center.center_id) as total_centers'),
					DB::raw('ROUND((COUNT(center.center_id) / (SELECT COUNT(*) FROM ame_centers)) * 100, 1) as percentage')
				)
				->join('ame_center_types as center_type', 'center.center_type_id', '=', 'center_type.center_type_id')
				->groupBy('center.center_type_id', 'center_type.name')
				->get();

			$totalCenters = $center_overview->sum('total_centers');

			// enrolment overview

			$enrolment_overiew = DB::table('ame_centers as center')
				->select(
					'center_type.name as center_type_name',
					DB::raw('COUNT(student.id) as enrolled_count'),
					DB::raw('ROUND((COUNT(student.id) / (SELECT COUNT(*) FROM ame_students)) * 100, 1) as enrollment_percentage')
				)
				->join('ame_center_types as center_type', 'center.center_type_id', '=', 'center_type.center_type_id')
				->leftJoin('ame_students as student', 'center.center_id', '=', 'student.center_id')
				->groupBy('center.center_type_id', 'center_type.name')
				->get();

			$totalEnrollment = DB::table('ame_students')->count();

			// graduated overiew
			$graduated_overview = DB::table('ame_centers as center')
				->select(
					'center_type.name as center_type_name',
					DB::raw('COUNT(CASE WHEN student.is_graduated = "yes" THEN 1 ELSE NULL END) as graduated_count'),
					DB::raw('ROUND((COUNT(CASE WHEN student.is_graduated = "yes" THEN 1 ELSE NULL END) / (SELECT COUNT(*) FROM ame_students WHERE is_graduated = "yes")) * 100, 1) as graduation_percentage')
				)
				->join('ame_center_types as center_type', 'center.center_type_id', '=', 'center_type.center_type_id')
				->leftJoin('ame_students as student', 'center.center_id', '=', 'student.center_id')
				->where('student.is_graduated', 'yes')
				->groupBy('center.center_type_id', 'center_type.name')
				->get();

			// Get total graduated count separately
			$totalGraduated = DB::table('ame_students')->where('is_graduated', 'yes')->count();

			// faciitator overview
			$facilitator_overview = DB::table('ame_centers as center')
				->select(
					'center_type.name as center_type_name',
					DB::raw('COUNT(facilitator.id) as facilitator_count'),
					DB::raw('ROUND((COUNT(facilitator.id) / (SELECT COUNT(*) FROM ame_facilitators)) * 100, 1) as facilitator_percentage')
				)
				->join('ame_center_types as center_type', 'center.center_type_id', '=', 'center_type.center_type_id')
				->leftJoin('ame_facilitators as facilitator', 'center.center_id', '=', 'facilitator.center_id')
				->groupBy('center.center_type_id', 'center_type.name')
				->get();

			$totalFacilitators = DB::table('ame_facilitators')->where('status', 'active')->count();


			$data = [
				'center_overview' => [
					'data' => $center_overview,
					'total_centers' => $totalCenters,
				],
				'enrolment_overview' => [
					'data' => $enrolment_overiew,
					'total_enrollment' => $totalEnrollment,
				],
				'graduated_overview' => [
					'data' => $graduated_overview,
					'total_graduated' => $totalGraduated,
				],
				'facilitator_overview' => [
					'data' => $facilitator_overview,
					'total_facilitators' => $totalFacilitators,
				]
			];

			return response()->json([
				'status' => true,
				'data' => $data
			], 200);
		} catch (\Throwable $th) {
			return response()->json(['status' => false, 'message' => $th->getMessage()], 500);
		}
	}




	public function saveAmeProgramme(Request $request)
	{
		$request->validate([
			'centerTypeId' => 'required',
			'programmeName' => 'required|string|max:100',
			'levels' => 'required|array',
		]);

		try {
			$programme = AmeProgramme::create([
				'center_type_id' => $request->centerTypeId,
				'ame_programme_name' => $request->programmeName,
				'ame_levels' => $request->levels,
			]);

			return response()->json([
				'message' => 'Programme created successfully',
				'data' => $programme,
			], 201);
		} catch (\Exception $e) {
			return response()->json(['error' => $e->getMessage()], 500);
		}
	}

	public function updateAmeProgramme(Request $request, $id)
	{
		$request->validate([
			'programmeName' => 'required|string|max:100',
			'levels' => 'required|array',
		]);

		$programme = AmeProgramme::findOrFail($id);

		$updated_programme = $programme->update([
			'ame_programme_name' => $request->programmeName,
			'ame_levels' => $request->levels,
		]);

		return response()->json([
			'data' => $updated_programme,
			'message' => 'Programme updated successfully',
		]);
	}

	public function deleteAmeProgramme($id)
	{
		$programme = AmeProgramme::findOrFail($id);
		$programme->delete();

		return response()->json([
			'message' => 'Programme deleted successfully',
		]);
	}

	public function ameProgrammeAnalytics(Request $request, $center_type_id)
	{
		$programmes = AmeProgramme::where('center_type_id', $center_type_id)->get();

		$analytics = [
			'total_programmes' => $programmes->count(),
			'total_levels' => $programmes->sum(function ($programme) {
				return count($programme->ame_levels);
			})
		];

		return response()->json(['data' => $analytics]);
	}


	public function getSubjects(Request $request)
	{
		$centerTypeId = $request->query('center_type_id');
		$subjects = AmeSubjectBank::whereHas('center', function ($query) use ($centerTypeId) {
			$query->where('center_type_id', $centerTypeId);
		})->get()->map(function ($subject) {
			return [
				'subject_id' => $subject->subject_id,
				'subject_name' => $subject->subject_name,
				'center_id' => $subject->center_id,
				'status' => $subject->status,
			];
		});
		return response()->json(['data' => $subjects]);
	}
	public function ameProgrammes(Request $request)
	{
		$programmes = AmeProgramme::where('center_type_id', $request->centerTypeId)->get();
		return response()->json(['data' => $programmes]);
	}

	// Fetch subjects attached to a specific programme
	public function getProgrammeSubjects(Request $request, $programmeId)
	{
		$subjects = AmeProgrammeSubject::where('ame_programme_id', $programmeId)
			->with('subject')
			->get()
			->map(function ($programmeSubject) {
				return [
					'id' => $programmeSubject->id,
					'subject_id' => $programmeSubject->subject_id,
					'subject_name' => $programmeSubject->subject->subject_name,
					'status' => $programmeSubject->status,
				];
			});
		return response()->json(['data' => $subjects]);
	}

	// Attach subject to programme
	public function attachSubjectToProgramme(Request $request)
	{
		$request->validate([
			'ame_programme_id' => 'required|exists:ame_programmes,ame_programme_id',
			'subject_id' => 'required|exists:ame_subject_banks,subject_id',
			'status' => 'required|in:Active,Inactive',
		]);

		$exists = AmeProgrammeSubject::where('ame_programme_id', $request->ame_programme_id)
			->where('subject_id', $request->subject_id)
			->exists();

		if ($exists) {
			return response()->json(['message' => 'Subject already attached to programme'], 422);
		}

		$programmeSubject = AmeProgrammeSubject::create($request->all());
		return response()->json([
			'data' => [
				'id' => $programmeSubject->id,
				'subject_id' => $programmeSubject->subject_id,
				'subject_name' => $programmeSubject->subject->subject_name,
				'status' => $programmeSubject->status,
			],
			'message' => 'Subject attached successfully',
		], 201);
	}
	// Update programme subject status
	public function updateProgrammeSubject(Request $request, $id)
	{
		$programmeSubject = AmeProgrammeSubject::findOrFail($id);
		$programmeSubject->update($request->only('status'));
		return response()->json([
			'data' => [
				'id' => $programmeSubject->id,
				'subject_id' => $programmeSubject->subject_id,
				'subject_name' => $programmeSubject->subject->subject_name,
				'status' => $programmeSubject->status,
			],
			'message' => 'Subject updated successfully',
		]);
	}

	// Detach subject from programme
	public function detachSubjectFromProgramme($id)
	{
		$programmeSubject = AmeProgrammeSubject::findOrFail($id);
		$programmeSubject->delete();
		return response()->json(['message' => 'Subject removed successfully']);
	}

	// Add new subject to Subject Bank
	public function createSubject(Request $request)
	{
		$request->validate([
			'subject_name' => 'required|string|max:100',
			'center_type_id' => 'required|exists:ame_center_types,center_type_id', // Changed to center_type_id
			'status' => 'required|in:Active,Inactive',
		]);
		// Find a center with this center_type_id (e.g., first available center)
		$center = AmeCenter::where('center_type_id', $request->center_type_id)->firstOrFail();
		$subjectData = [
			'subject_name' => $request->subject_name,
			'center_id' => $center->center_id, // Derive center_id
			'status' => $request->status,
		];
		$subject = AmeSubjectBank::create($subjectData);

		return response()->json([
			'data' => [
				'subject_id' => $subject->subject_id,
				'subject_name' => $subject->subject_name,
				'center_id' => $subject->center_id,
				'status' => $subject->status,
			],
			'message' => 'Subject added to bank successfully',
		]);
	}
	// Update subject in Subject Bank
	public function updateSubject(Request $request, $id)
	{
		$subject = AmeSubjectBank::findOrFail($id);
		$request->validate([
			'subject_name' => 'required|string|max:100',
			'center_type_id' => 'required|exists:ame_center_types,center_type_id',
			'status' => 'required|in:Active,Inactive',
		]);

		$center = AmeCenter::where('center_type_id', $request->center_type_id)->firstOrFail();
		$subject->update([
			'subject_name' => $request->subject_name,
			'center_id' => $center->center_id,
			'status' => $request->status,
		]);

		return response()->json([
			'data' => [
				'id' => $subject->subject_id,
				'subject_name' => $subject->subject_name,
				'center_id' => $subject->center_id,
				'status' => $subject->status,
			],
			'message' => 'Subject updated successfully',
		]);
	}

	public function getCenter($id)
	{
		$center = AmeCenter::with('centerType')->findOrFail($id);
		return response()->json([
			'data' => [
				'center_id' => $center->center_id,
				'ame_center_details' => $center->ame_center_details,
				'center_type' => $center->centerType->name,
			],
		]);
	}

	public function getCenterTypes()
	{
		$user = Auth::user();
		$center_types = AmeCenterType::select('*');

		if ($user->user_type_id == 15) {
			$ame_admin = AmeCenter::where('ame_head_id', $user->id)->first();
			if (!is_null($ame_admin)) {
				$center_types->where('center_type_id', $ame_admin->center_type_id);
			}
		}

		return response()->json([
			'status' => true,
			'data' => $center_types->get(),
			'message' => 'All center types retrieved successfully'
		]);
	}

	// public function createCenters(MassEducationCenterRequest $request)
	// {
	// 	$data = $request->validated();
	// 	try {
	// 		// Start a database transaction
	// 		DB::transaction(function () use ($request, $data) {

	// 			$existingUser = User::where('email', $data['head_email'])->first();
	// 			if ($existingUser) {
	// 				$existingCenter = AmeCenter::where('ame_head_id', $existingUser->id)->first();
	// 				if ($existingCenter) {
	// 					return response()->json(['head_email' => ['A center already exists for this head email: ' . $data['head_email']]], 422);
	// 				}
	// 			}
	// 			$path = 'avatars/center/';


	// 			$byEmail = User::where('email', $data['head_email'])->first();
	// 			$byPhone = User::where('phone',  $data['head_phone'])->first();
	// 			$user = $byEmail ?? $byPhone;

	// 			if (is_null($user)) {

	// 				$user = User::create([
	// 					'fname' => $data['head_fname'],
	// 					'mname' => $data['head_mname'],
	// 					'lname' => $data['head_lname'],
	// 					'email' => $data['head_email'],
	// 					'phone' => $data['head_phone'],
	// 					'sex' => $data['sex'],
	// 					'user_type_id' => 15,
	// 					'password' => bcrypt('12345678'),
	// 					'email_verified_at' => now(),

	// 				]);
	// 				$user->image = ($data['head_image'] == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($data['head_image'], $path, $user->id);
	// 				$user->assignRole('ame_center_admin');
	// 			}


	// 			// Create the center
	// 			$center = AmeCenter::create([
	// 				'center_name' => $data['center_name'],
	// 				'center_type' => $data['center_type'],
	// 				'ame_head_id' => $user->id,
	// 				'lga_id' => $data['lga_id'],
	// 				'managed_by' => $data['managed_by'],
	// 				'center_type_id' => $data['center_type_id'],
	// 				'status' => 'active',
	// 			]);


	// 			$center->center_logo = ($request->center_logo == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($request->center_logo, $path, $center->center_id);
	// 			$center->save();
	// 			DB::commit();

	// 			return response()->json([
	// 				'status' => true,
	// 				'message' => 'Center and head created successfully'
	// 			], 201);
	// 		});
	// 	} catch (\Exception $e) {
	// 		DB::rollBack();
	// 		return response()->json(['error' => 'Failed to create center', 'message' => $e->getMessage()], 500);
	// 	}
	// }

	public function createCenters(MassEducationCenterRequest $request)
	{
		$data = $request->validated();
		try {
			return DB::transaction(function () use ($request, $data) {
				$path = 'avatars/center/';

				// Check for existing user by email or phone
				$byEmail = User::where('email', $data['head_email'])->first();
				$byPhone = User::where('phone', $data['head_phone'])->first();
				$user = $byEmail ?? $byPhone;

				$user_type = UserType::where('user_type_name', 'Ame Head')->first();

				if (is_null($user_type)) {
					return response()->json(['error' => 'User type not found'], 500);
				}

				if (is_null($user)) {
					// Create new user if doesn't exist
					$user = User::create([
						'fname' => $data['head_fname'],
						'mname' => $data['head_mname'],
						'lname' => $data['head_lname'],
						'email' => $data['head_email'],
						'phone' => $data['head_phone'],
						'sex' => $data['sex'],
						'user_type_id' => $user_type->id,
						'password' => bcrypt('12345678'),
						'email_verified_at' => now(),
					]);

					// Set default image if no image is provided
					$user->image = "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";

					// Only try to upload image if it's provided and valid
					if (isset($data['head_image']) && $data['head_image'] !== "undefined" && $data['head_image'] !== null) {
						try {
							$user->image = uploadAvater($data['head_image'], $path, $user->id);
						} catch (\Exception $e) {
							// Keep default image if upload fails
						}
					}

					$user->assignRole('ame_center_admin');
					$user->save();
				}

				// Create the center
				$center = AmeCenter::create([
					'center_name' => $data['center_name'],
					'center_type' => $data['center_type'],
					'ame_head_id' => $user->id,
					'lga_id' => $data['lga_id'],
					'managed_by' => $data['managed_by'],
					'center_type_id' => $data['center_type_id'],
					'status' => 'active',
				]);

				// Set default center logo
				$center->center_logo = "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";

				// Only try to upload logo if it's provided and valid
				if (isset($request->center_logo) && $request->center_logo !== "undefined" && $request->center_logo !== null) {
					try {
						$center->center_logo = uploadAvater($request->center_logo, $path, $center->center_id);
					} catch (\Exception $e) {
					}
				}

				$center->save();

				return response()->json([
					'status' => true,
					'message' => 'Center and head created successfully'
				], 201);
			});
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json([
				'error' => 'Failed to create center',
				'message' => $e->getMessage()
			], 500);
		}
	}
	public function getAllCenters(Request $request)
	{
		$lga_id = $request->lga_id;
		$centerName = $request->centreName;

		$allCenters = AmeCenter::with(['user', 'lga'])
			->where('center_type_id', $request->center_type_id);

		if (!empty($lga_id)) {
			$allCenters->where('lga_id', $lga_id);
		}

		if (!empty($centerName)) {
			$allCenters->where('center_name', 'LIKE', "%{$centerName}%");
		}

		// Use paginate instead of pagination
		$allCenters = $allCenters->paginate(30);

		return response()->json([
			'status' => true,
			'data' => $allCenters,
			'message' => 'All center types retrieved successfully'
		]);
	}


	public function editCenter(Request $request, $center_id)
	{
		$request->validate([
			'center_name' => 'nullable|string|max:255',
			'center_type' => 'required|in:public,private',
			'managed_by' => 'required|in:ngo,private_organization,government',
			'center_logo' => 'nullable|string',
			'status' => 'required|in:active,inactive',
			'lga_id' => 'nullable|integer|exists:state_lgas,id',
			'center_type_id' => 'required|integer|exists:ame_center_types,center_type_id',
			'head_fname' => 'required|string|max:255',
			'head_mname' => 'nullable|string|max:255',
			'head_lname' => 'required|string|max:255',
			'head_email' => 'required|email',
			'head_phone' => 'nullable|string|max:20',
			'head_image' => 'nullable|string',
			'sex' => 'nullable|string',
		]);

		DB::beginTransaction();

		try {
			$center = AmeCenter::where('center_id', $center_id)->first();
			if (!$center) {
				return response()->json([
					'error' => 'No Center found with the given center id.'
				], 404);
			}

			$path = 'avatars/center/';
			$data = $request->all();

			// Find user by email or phone
			$byEmail = User::where('email', $data['head_email'])->first();
			$byPhone = isset($data['head_phone'])
				? User::where('phone', $data['head_phone'])->first()
				: null;
			$user_type = UserType::where('user_type_name', 'Ame Head')->first();
			if (is_null($user_type)) {
				return response()->json(['error' => 'User type not found'], 500);
			}

			// Conflict check: both exist but are not the same user
			if ($byEmail && $byPhone && $byEmail->id !== $byPhone->id) {
				return response()->json([
					'error' => 'The provided email and phone number may belong to different users.',
					'status' => false
				], 422);
			}

			// Use whichever user was found, or null if none
			$user = $byEmail ?? $byPhone;

			// If no user found, create new one
			if (!$user) {
				$user = User::create([
					'fname' => $data['head_fname'],
					'mname' => $data['head_mname'],
					'lname' => $data['head_lname'],
					'email' => $data['head_email'],
					'phone' => $data['head_phone'],
					'sex' => $data['sex'],
					'user_type_id' => $user_type->id,
					'password' => bcrypt('12345678'),
					'email_verified_at' => now(),
				]);

				// Set default image
				$user->image = "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";

				// Try uploading if provided
				if (isset($data['head_image']) && $data['head_image'] !== "undefined" && $data['head_image'] !== null) {
					try {
						$user->image = uploadAvater($data['head_image'], $path, $user->id);
					} catch (\Exception $e) {
						// Ignore image upload error
					}
				}

				$user->assignRole('ame_center_admin');
				$user->save();
			} else {
				// Update existing user details
				$user->update([
					'fname' => $data['head_fname'],
					'mname' => $data['head_mname'],
					'lname' => $data['head_lname'],
					'email' => $data['head_email'],
					'phone' => $data['head_phone'],
					'sex' => $data['sex'],
				]);

				// Update image if necessary
				if (isset($data['head_image']) && $data['head_image'] !== "undefined" && !Str::startsWith($data['head_image'], 'http')) {
					try {
						$user->image = uploadAvater($data['head_image'], $path, $user->id . uniqid());
						$user->save();
					} catch (\Exception $e) {
						// Ignore image upload error
					}
				}
			}

			// Update center details
			$center->center_name = $data['center_name'];
			$center->center_type = $data['center_type'];
			$center->managed_by = $data['managed_by'];
			$center->lga_id = $data['lga_id'];
			$center->center_type_id = $data['center_type_id'];
			$center->status = $data['status'];
			$center->ame_head_id = $user->id;

			if (isset($data['center_logo']) && $data['center_logo'] !== "undefined" && !Str::startsWith($data['center_logo'], 'http')) {
				try {
					$center->center_logo = uploadAvater($data['center_logo'], $path, $center->center_id . uniqid());
				} catch (\Exception $e) {
					// Ignore upload error
				}
			}

			$center->save();

			DB::commit();

			return response()->json([
				'message' => 'Center updated successfully',
				'status' => true
			], 201);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json([
				'error' => 'Failed to update center',
				'message' => $e->getMessage()
			], 500);
		}
	}


	public function getAnalytics(Request $request)
	{
		$analytics = [];

		// Get center type names
		$center_types = AmeCenterType::pluck('name', 'center_type_id')->toArray();

		// Group by center_type_id
		$grouped = AmeCenter::selectRaw(
			'center_type_id,
				 SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active_centers,
				 SUM(CASE WHEN status = "inactive" THEN 1 ELSE 0 END) as inactive_centers,
				 COUNT(*) as total_centers'
		)
			->groupBy('center_type_id')
			->get();

		foreach ($grouped as $group) {
			$type_name = strtolower($center_types[$group->center_type_id] ?? 'unknown');
			$analytics[$type_name] = [
				'active_centers' => (int) $group->active_centers,
				'inactive_centers' => (int) $group->inactive_centers,
				'total_centers' => (int) $group->total_centers,
			];
		}

		// Overall totals
		$overall = AmeCenter::selectRaw(
			'SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active_centers,
				 SUM(CASE WHEN status = "inactive" THEN 1 ELSE 0 END) as inactive_centers,
				 COUNT(*) as total_centers'
		)->first();

		$analytics['overall'] = [
			'active_centers' => (int) $overall->active_centers,
			'inactive_centers' => (int) $overall->inactive_centers,
			'total_centers' => (int) $overall->total_centers,
		];
		return response()->json([
			'message' => 'Center analytics retrieved successfully',
			'data' => $analytics,
			'status' => true,
		], 200);
	}
	public function getCenterDistribution()
	{
		$query = DB::table('state_lgas')
			->select(
				'state_lgas.lganame as lga_name',
				'ame_center_types.name as center_type_name',
				DB::raw('COUNT(ame_centers.center_id) as center_count')
			)
			->leftJoin('ame_centers', 'state_lgas.id', '=', 'ame_centers.lga_id')
			->leftJoin('ame_center_types', 'ame_centers.center_type_id', '=', 'ame_center_types.center_type_id')
			->where('state_lgas.state_id', 27)
			->groupBy('state_lgas.lganame', 'ame_center_types.name')
			->orderBy('state_lgas.lganame')
			->orderBy('ame_center_types.name')
			->get();

		return response()->json($query);
	}

	public function getCentersByType(Request $request)
	{
		$request->validate([
			'center_type_id' => 'required|exists:ame_center_types,center_type_id',
		]);

		$centers = AmeCenter::where('center_type_id', $request->center_type_id)->get();

		return response()->json([
			'success' => true,
			'data' => $centers
		]);
	}

	public function addFacilitator(Request $request)
	{
		$request->validate([
			'fName' => 'required|string|max:255',
			'mName' => 'nullable|string|max:255',
			'lName' => 'required|string|max:255',
			'email' => 'required|email|unique:users,email',
			'phone' => 'required|string|max:20|unique:users,phone',
			'gender' => 'required|string|in:Male,Female',
			'idNumber' => 'required|string|max:50|unique:users,userId',
			'state_id' => 'required|exists:states,id',
			'lga_id' => 'required|exists:state_lgas,id',
			'image' => 'nullable',
			'center_id' => 'required|integer|exists:ame_centers,center_id',
		]);

		try {
			DB::beginTransaction();

			$path = 'avatars/facilitators/';

			$user = User::create([
				'fname' => $request->input('fName'),
				'mname' => $request->input('mName'),
				'lname' => $request->input('lName'),
				'email' => $request->input('email'),
				'phone' => $request->input('phone'),
				'sex' => $request->input('gender'),
				'userid' => $request->input('idNumber'),
				'state_id' => $request->input('state_id'),
				'lga_id' => $request->input('lga_id'),
				'user_type_id' => 13,
				'password' => bcrypt('12345678'),
				'email_verified_at' => now()
			]);

			$user->image = ($request->image == "undefined")
				? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848"
				: uploadAvater($request->image, $path, $user->id);

			$user->assignRole('ame_center_facilitator');
			$user->save();

			AmeFacilitator::create([
				'user_id' => $user->id,
				'center_id' => $request->center_id,
				'status' => 'active',
			]);

			DB::commit();

			return response()->json(['message' => 'Facilitator added successfully'], 201);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['error' => 'Failed to add facilitator', 'message' => $e->getMessage()], 500);
		}
	}


	public function getFacilitators(Request $request)
	{
		// dd($request->all());
		$query = AmeFacilitator::with(['user', 'ame_center'])
			->whereHas('ame_center', function ($q) use ($request) {
				if ($request->has('center_type_id')) {
					$q->where('center_type_id', $request->center_type_id);
				}
			})
			->whereHas('ame_center', function ($q) use ($request) {
				if ($request->has('lga_id')) {
					$q->where('lga_id', $request->lga_id);
				}

				if ($request->has('search')) {
					$search = $request->search;
					$q->where(function ($query) use ($search) {
						$query->where('fname', 'LIKE', "%$search%")
							->orWhere('mname', 'LIKE', "%$search%")
							->orWhere('lname', 'LIKE', "%$search%")
							->orWhere('userId', 'LIKE', "%$search%");
					});
				}
			});

		if ($request->has('center_id')) {
			$query->where('center_id', $request->center_id);
		}

		$facilitators = $query->get();

		return response()->json($facilitators);
	}


	public function updateFacilitator(Request $request)
	{
		$request->validate([
			'user.id' => 'required|exists:users,id',
			'user.fname' => 'required|string|max:255',
			'user.lname' => 'required|string|max:255',
			'user.phone' => 'nullable|string|max:15',
			'user.email' => [
				'nullable',
				'email',
				'max:255',
				Rule::unique('users', 'email')->ignore($request->input('user.id')),
			],
			'user.state_id' => 'required|exists:states,id',
			'user.lga_id' => 'required|exists:state_lgas,id',
			'center_id' => 'required|exists:ame_centers,center_id',
		]);

		DB::beginTransaction();

		try {
			$user = User::findOrFail($request->input('user.id'));
			$facilitator = AmeFacilitator::where('user_id', $user->id)->firstOrFail();

			$user->update([
				'fname' => $request->input('user.fname'),
				'lname' => $request->input('user.lname'),
				'phone' => $request->input('user.phone'),
				'email' => $request->input('user.email'),
				'state_id' => $request->input('user.state_id'),
				'lga_id' => $request->input('user.lga_id'),
			]);

			$facilitator->update([
				'center_id' => $request->input('center_id'),
			]);

			DB::commit();

			return response()->json([
				'message' => 'Facilitator details updated successfully',
				'facilitator' => $facilitator->load('user'),
			]);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['error' => 'Failed to update facilitator'], 500);
		}
	}


	public function addStudent(Request $request)
	{
		$request->validate([
			'fname' => 'required|string|max:255',
			'mname' => 'nullable|string|max:255',
			'lname' => 'required|string|max:255',
			'gender' => 'required|string|in:Male,Female',
			'idNumber' => 'required|string|max:50|unique:users,userId',
			'state_id' => 'required|exists:states,id',
			'lga_id' => 'required|exists:state_lgas,id',
			'image' => 'nullable',
			'center_id' => 'required|integer|exists:ame_centers,center_id',
			'program_id' => 'required|integer|exists:ame_programmes,ame_programme_id',
			'level' => 'required|string|max:255',
		]);

		try {
			DB::beginTransaction();

			$path = 'avatars/students/';

			$user = User::create([
				'fname' => $request->input('fname'),
				'mname' => $request->input('mname'),
				'lname' => $request->input('lname'),
				'sex' => $request->input('gender'),
				'userid' => $request->input('idNumber'),
				'state_id' => $request->input('state_id'),
				'lga_id' => $request->input('lga_id'),
				'user_type_id' => 14,
				'password' => bcrypt('12345678'),
				'email_verified_at' => now()
			]);

			$user->image = ($request->image == "undefined")
				? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848"
				: uploadAvater($request->image, $path, $user->id);

			$user->assignRole('ame_center_student');
			$user->save();

			$student = AmeStudent::create([
				'user_id' => $user->id,
				'center_id' => $request->center_id,
				'ame_programme_id' => $request->program_id,
				'level' => $request->level,
				'status' => 'active',
			]);

			AmeClassRegistration::create([
				'student_id' => $student->id,
				'current_level' => $request->level,
			]);

			DB::commit();

			return response()->json(['message' => 'Student added successfully'], 201);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['error' => 'Failed to add student', 'message' => $e->getMessage()], 500);
		}
	}


	public function getLevelsByProgramme(Request $request)
	{
		$ameProgramId = $request->query('ame_program_id');
		$centerTypeId = $request->query('center_type_id');

		$data = DB::table('ame_programmes')
			->where('ame_programme_id', $ameProgramId)
			->where('center_type_id', $centerTypeId)
			->first();

		if ($data) {
			$data->ame_levels = json_decode($data->ame_levels, true);
		}

		return response()->json(['ame_levels' => $data->ame_levels ?? []]);
	}

	public function getStudents(Request $request)
	{
		$query = AmeStudent::with(['user', 'ame_center', 'ame_programme', 'latestClassRegistration'])
			->whereHas('ame_center', function ($q) use ($request) {
				if ($request->has('center_type_id')) {
					$q->where('center_type_id', $request->center_type_id);
				}
			})
			->whereHas('ame_center', function ($q) use ($request) {
				if ($request->has('lga_id')) {
					$q->where('lga_id', $request->lga_id);
				}

				if ($request->has('search')) {
					$search = $request->search;
					$q->whereHas('user', function ($query) use ($search) {
						$query->where('fname', 'LIKE', "%$search%")
							->orWhere('mname', 'LIKE', "%$search%")
							->orWhere('lname', 'LIKE', "%$search%")
							->orWhere('userId', 'LIKE', "%$search%");
					});
				}
			});

		if ($request->has('center_id')) {
			$query->where('center_id', $request->center_id);
		}

		$students = $query->get()->map(function ($student) {
			$latestRegistration = $student->latestClassRegistration;

			if (!$latestRegistration) {
				$student->is_highest_level = false;
				return $student;
			}

			$currentLevel = strtolower(trim($latestRegistration->current_level));

			$programme = $student->ame_programme;
			$levels = $programme ? $programme->ame_levels : [];

			if (!is_array($levels) || empty($levels)) {
				$student->is_highest_level = false;
				return $student;
			}

			$normalizedLevels = array_map(fn($level) => strtolower(trim($level)), $levels);
			$highestLevel = end($normalizedLevels);

			$student->is_highest_level = ($currentLevel === $highestLevel);


			return $student;
		});

		return response()->json($students);
	}




	public function updateStudent(Request $request)
	{
		$request->validate([
			'studentData' => 'required|Array',
			'studentData.user.fname' => 'required|string|max:255',
			'studentData.user.mname' => 'nullable|string|max:255',
			'studentData.user.lname' => 'required|string|max:255',
			'studentData.user.sex' => 'required|string|in:male,female',
			'studentData.user.userid' => "required|string",
			'studentData.user.lga.state_id' => 'required|exists:states,id',
			'studentData.user.lga_id' => 'required|exists:state_lgas,id',
			'studentData.user.image' => 'nullable',
			'studentData.center_id' => 'required|integer|exists:ame_centers,center_id',
			'studentData.ame_programme_id' => 'required|integer|exists:ame_programmes,ame_programme_id',
			'studentData.level' => 'required|string|max:255',
		]);
		$userData = $request->studentData['user'];


		try {
			DB::beginTransaction();

			$user = User::findOrFail($userData['id']);

			$user->update([
				'fname' => $userData['fname'],
				'mname' => $userData['mname'],
				'lname' => $userData['lname'],
				'sex' => $userData['sex'],
				'userid' => $userData['userid'],
				'state_id' => $userData['lga']['state_id'],
				'lga_id' => $userData['lga_id'],
			]);

			// Handle Image Upload
			// if ($userData->hasFile(['image']) && $userData['image'] != "undefined") {
			//     $path = 'avatars/students/';
			//     $user->image = uploadAvater($userData['image'], $path, $user->id);
			// }

			if ($userData['image'] != "undefined") {
				$path = 'avatars/students/';
				$user->image = uploadAvater($userData['image'], $path, $user->id);
			}

			$user->save();


			AmeStudent::updateOrCreate(
				['user_id' => $user->id],
				[
					'center_id' => $request->studentData['ame_center']['center_id'],
					'ame_programme_id' => $request->studentData['ame_programme']['ame_programme_id'],
					'level' => $request->studentData['level'],
					'status' => 'active',
				]
			);

			DB::commit();

			return response()->json(['message' => 'Student updated successfully'], 200);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['error' => 'Failed to update student', 'message' => $e->getMessage()], 500);
		}
	}

	public function toggleStudentStatus(Request $request)
	{
		$request->validate([
			'user_id' => 'required|exists:users,id',
			'status' => 'required|in:active,inactive'
		]);

		$student = AmeStudent::where('user_id', $request->user_id)->first();

		if (!$student) {
			return response()->json(['message' => 'Student not found'], 404);
		}

		$student->status = $request->status;
		$student->save();

		return response()->json(['message' => 'Student status updated successfully']);
	}

	public function toggleFacilitatorStatus(Request $request)
	{
		$request->validate([
			'user_id' => 'required|exists:users,id',
			'status' => 'required|in:active,inactive'
		]);

		$facilitator = AmeFacilitator::where('user_id', $request->user_id)->first();

		if (!$facilitator) {
			return response()->json(['message' => 'Student not found'], 404);
		}

		$facilitator->status = $request->status;
		$facilitator->save();

		return response()->json(['message' => 'Facilitator status updated successfully']);
	}

	public function getFacilitatorAnalytics()
	{
		$centers = AmeCenter::with('centerType')->get();

		$facilitators = AmeFacilitator::with(['ame_center.centerType', 'user'])
			->get()
			->groupBy('ame_center.center_type_id');

		$analytics = $centers->groupBy('center_type_id')->map(function ($centers, $centerTypeId) use ($facilitators) {
			$firstCenter = $centers->first();
			$facilitatorGroup = $facilitators->get($centerTypeId, collect());

			return [
				'center_type_id' => $centerTypeId,
				'center_type_name' => $firstCenter?->centerType?->name ?? 'Unknown',
				'total_facilitators' => $facilitatorGroup->where('status', 'active')->count(),
				'total_male' => $facilitatorGroup->where('status', 'active')->where('user.sex', 'male')->count(),
				'total_female' => $facilitatorGroup->where('status', 'active')->where('user.sex', 'female')->count(),
			];
		})->values();

		return response()->json(['data' => $analytics]);
	}



	public function getStudentAnalytics()
	{
		$students = AmeStudent::with(['ame_center', 'user'])->where('status', 'active')->get();

		$groupedStudents = $students->groupBy(fn($student) => $student->ame_center?->center_type_id ?? 'unknown');

		$centerTypes = AmeCenterType::pluck('name', 'center_type_id');

		$analytics = $centerTypes->map(function ($centerTypeName, $centerTypeId) use ($groupedStudents) {
			$studentGroup = $groupedStudents->get($centerTypeId, collect());

			return [
				'center_type_id' => $centerTypeId,
				'center_type_name' => $centerTypeName,
				'total_students' => $studentGroup->count(),
				'total_male' => $studentGroup->filter(fn($s) => $s->user?->sex === 'male')->count(),
				'total_female' => $studentGroup->filter(fn($s) => $s->user?->sex === 'female')->count(),
			];
		})->values();

		return response()->json(['data' => $analytics]);
	}

	public function getFacilitatorByLga(Request $request)
	{
		$query = DB::table('state_lgas')
			->select(
				'state_lgas.lganame as lga_name',
				'ame_center_types.name as center_type_name',
				DB::raw("SUM(CASE WHEN users.sex = 'male' THEN 1 ELSE 0 END) as male_count"),
				DB::raw("SUM(CASE WHEN users.sex = 'female' THEN 1 ELSE 0 END) as female_count"),
				DB::raw('COUNT(ame_facilitators.id) as total_facilitators')
			)
			->leftJoin('ame_centers', 'state_lgas.id', '=', 'ame_centers.lga_id')
			->leftJoin('ame_facilitators', 'ame_centers.center_id', '=', 'ame_facilitators.center_id')
			->leftJoin('users', 'ame_facilitators.user_id', '=', 'users.id')
			->leftJoin('ame_center_types', 'ame_centers.center_type_id', '=', 'ame_center_types.center_type_id')
			->where('state_lgas.state_id', 27)
			->when($request->has('center_type_id'), function ($query) use ($request) {
				$query->where('ame_centers.center_type_id', $request->center_type_id);
			})
			->groupBy('state_lgas.lganame', 'ame_center_types.name')
			->orderBy('state_lgas.lganame')
			->orderBy('ame_center_types.name')
			->get();

		return response()->json($query);
	}

	public function getStudentByLga(Request $request)
	{
		$query = DB::table('state_lgas')
			->select(
				'state_lgas.lganame as lga_name',
				'ame_center_types.name as center_type_name',
				DB::raw("SUM(CASE WHEN users.sex = 'male' THEN 1 ELSE 0 END) as male_count"),
				DB::raw("SUM(CASE WHEN users.sex = 'female' THEN 1 ELSE 0 END) as female_count"),
				DB::raw('COUNT(ame_students.id) as total_students')
			)
			->leftJoin('ame_centers', 'state_lgas.id', '=', 'ame_centers.lga_id')
			->leftJoin('ame_students', 'ame_centers.center_id', '=', 'ame_students.center_id')
			->leftJoin('users', 'ame_students.user_id', '=', 'users.id')
			->leftJoin('ame_center_types', 'ame_centers.center_type_id', '=', 'ame_center_types.center_type_id')
			->where('state_lgas.state_id', 27)
			->when($request->has('center_type_id'), function ($query) use ($request) {
				$query->where('ame_centers.center_type_id', $request->center_type_id);
			})
			->groupBy('state_lgas.lganame', 'ame_center_types.name')
			->orderBy('state_lgas.lganame')
			->orderBy('ame_center_types.name')
			->get();

		return response()->json($query);
	}


	public function centerWithStudents()
	{
		$centerTypes = AmeCenterType::withCount('centers')
			->with(['centers' => function ($query) {
				$query->leftJoin('ame_students', 'ame_students.center_id', '=', 'ame_centers.center_id')
					->selectRaw('ame_centers.center_id, ame_centers.center_type_id, ame_centers.center_name, count(ame_students.id) as total_students')
					->groupBy('ame_centers.center_id', 'ame_centers.center_name', 'ame_centers.center_type_id');
			}])
			->get();

		$centerTypes->each(function ($centerType) {
			$centerType->total_students = $centerType->centers->sum('total_students');
		});

		return response()->json($centerTypes);
	}


	public function curriculumAnalytics(Request $request)
	{
		$centerTypeId = $request->query('center_type_id');
		if (!$centerTypeId) {
			return response()->json(['message' => 'Center Type ID is required'], 400);
		}

		try {
			// Total programmes for this center type
			$totalProgrammes = AmeProgramme::where('center_type_id', $centerTypeId)->count();

			// Active subjects for this center type
			$activeSubjects = AmeSubjectBank::where('center_id', $centerTypeId)
				->where('status', 'Active')
				->count();

			// Inactive subjects for this center type
			$inactiveSubjects = AmeSubjectBank::where('center_id', $centerTypeId)
				->where('status', 'Inactive')
				->count();

			return response()->json([
				'data' => [
					'total_programmes' => $totalProgrammes,
					'active_subjects' => $activeSubjects,
					'inactive_subjects' => $inactiveSubjects,
				],
				'message' => 'Analytics retrieved successfully',
			]);
		} catch (\Exception $e) {
			return response()->json([
				'message' => 'Failed to retrieve analytics',
				'error' => $e->getMessage(),
			], 500);
		}
	}

	public function promoteStudent(Request $request)
	{
		$request->validate([
			'student_id' => 'required|exists:ame_students,id',
			'current_level' => 'required',
			'programme_id' => 'required|exists:ame_programmes,ame_programme_id',
		]);

		$studentId = $request->student_id;
		$currentLevel = (string) $request->current_level;
		$programmeId = $request->programme_id;

		$programme = AmeProgramme::find($programmeId);

		if (!$programme || empty($programme->ame_levels)) {
			return response()->json(['message' => 'Programme levels not found'], 404);
		}

		$levels = is_array($programme->ame_levels) ? $programme->ame_levels : json_decode($programme->ame_levels, true);

		if (!is_array($levels) || empty($levels)) {
			return response()->json(['message' => 'Invalid levels format'], 400);
		}

		$normalizedLevels = array_map(fn($level) => strtolower(trim((string) $level)), $levels);
		$normalizedCurrentLevel = strtolower(trim((string) $currentLevel));

		$currentLevelIndex = array_search($normalizedCurrentLevel, $normalizedLevels);

		if ($currentLevelIndex === false) {
			return response()->json(['message' => 'Current level not found in programme levels'], 400);
		}

		if ($currentLevelIndex >= count($levels) - 1) {
			return response()->json(['message' => 'Student is already at the highest level'], 400);
		}

		$nextLevel = $levels[$currentLevelIndex + 1];

		AmeClassRegistration::create([
			'student_id' => $studentId,
			'current_level' => $nextLevel,
		]);

		return response()->json([
			'message' => 'Student promoted successfully',
			'new_level' => $nextLevel,
		], 200);
	}


	public function graduateStudent(Request $request)
	{
		$request->validate([
			'student_id' => 'required|exists:ame_students,id',
		]);

		$student = AmeStudent::with('latestClassRegistration', 'ame_programme')->find($request->student_id);

		if (!$student) {
			return response()->json(['message' => 'Student not found'], 404);
		}

		$programmeLevels = is_array($student->ame_programme->ame_levels)
			? $student->ame_programme->ame_levels
			: json_decode($student->ame_programme->ame_levels, true);

		if (!is_array($programmeLevels) || empty($programmeLevels)) {
			return response()->json(['message' => 'Programme levels not found'], 400);
		}

		$normalizedLevels = array_map('strtolower', $programmeLevels);
		$highestLevel = end($normalizedLevels);

		$currentLevel = strtolower(optional($student->latestClassRegistration)->current_level);

		if ($currentLevel !== $highestLevel) {
			return response()->json(['message' => 'Student has not yet reached the highest level'], 400);
		}

		$student->update(['is_graduated' => 'yes']);

		return response()->json([
			'message' => 'Student graduated successfully',
			'student_id' => $student->id,
		], 200);
	}
}
