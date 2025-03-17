<?php

namespace App\Http\Controllers\Ame;

use App\Http\Controllers\Controller;
use App\Models\AgencyForMassEducation\AmeCenter;
use App\Models\AgencyForMassEducation\AmeCenterType;
use App\Models\AgencyForMassEducation\AmeProgramme;
use App\Models\AgencyForMassEducation\AmeProgrammeSubject;
use App\Models\AgencyForMassEducation\AmeSubjectBank;
use App\Models\StateLga;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Illuminate\Support\Str;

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

		$query = AmeProgramme::query();

		if (!empty($filters['ame_center_type'])) {
			$query->where('ame_center_type', $filters['ame_center_type']);
		}
		if (!empty($filters['ame_programme_name'])) {
			$query->where('ame_programme_name', 'like', '%' . $filters['ame_programme_name'] . '%');
		}

		$programmes = AmeProgramme::all()->map(function ($programme) {
			return [
				'id' => $programme->ame_programme_id,
				'ame_center_type' => $programme->ame_center_type,
				'ame_programme_name' => $programme->ame_programme_name,
				'ame_levels' => json_decode($programme->ame_levels, true),
			];
		});
		return response()->json([
			'center' => $programmes,
		]);
	}

	public function saveAmeProgramme(Request $request)
	{
		$request->validate([
			'ame_center_type' => 'required|in:Literacy,Vocational',
			'ame_programme_name' => 'required|string|max:100',
			'ame_levels' => 'required|array',
		]);

		// Check if request contains an ID (update scenario)
		if ($request->has('id')) {
			$programme = AmeProgramme::findOrFail($request->id);
			$programme->update([
				'ame_center_type' => $request->ame_center_type,
				'ame_programme_name' => $request->ame_programme_name,
				'ame_levels' => json_encode($request->ame_levels),
			]);
		} else {
			$programme = AmeProgramme::create([
				'ame_center_type' => $request->ame_center_type,
				'ame_programme_name' => $request->ame_programme_name,
				'ame_levels' => json_encode($request->ame_levels),
			]);
		}

		return response()->json([
			'data' => [
				'id' => $programme->id,
				'ame_center_type' => $programme->ame_center_type,
				'ame_programme_name' => $programme->ame_programme_name,
				'ame_levels' => json_decode($programme->ame_levels, true),
			],
			'message' => $request->has('id') ? 'Programme updated successfully' : 'Programme created successfully',
		]);
	}

	public function updateAmeProgramme(Request $request, $id)
	{
		$programme = AmeProgramme::findOrFail($id);
		$request->validate([
			'ame_center_type' => 'required|in:Literacy,Vocational',
			'ame_programme_name' => 'required|string|max:100',
			'ame_levels' => 'required|array',
		]);

		$programme->update([
			'ame_center_type' => $request->ame_center_type,
			'ame_programme_name' => $request->ame_programme_name,
			'ame_levels' => json_encode($request->ame_levels),
		]);

		return response()->json([
			'data' => [
				'id' => $programme->ame_programme_id,
				'ame_center_type' => $programme->ame_center_type,
				'ame_programme_name' => $programme->ame_programme_name,
				'ame_levels' => json_decode($programme->ame_levels, true),
			],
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

	public function ameProgrammeAnalytics(Request $request)
	{
		$programmes = AmeProgramme::all();
		$literacyProgrammes = $programmes->where('ame_center_type', 'Literacy');
		$vocationalProgrammes = $programmes->where('ame_center_type', 'Vocational');
		$analytics = [
			'total_literacy_programmes' => $literacyProgrammes->count(),
			'total_vocational_programmes' => $vocationalProgrammes->count(),
			'total_literacy_levels' => $literacyProgrammes->sum(function ($programme) {
				$levels = json_decode($programme->ame_levels, true);
				return is_array($levels) ? count($levels) : 0;
			}),
			'total_vocational_levels' => $vocationalProgrammes->sum(function ($programme) {
				$levels = json_decode($programme->ame_levels, true);
				return is_array($levels) ? count($levels) : 0;
			}),
		];
		return response()->json(['data' => $analytics]);
	}


	public function getSubjects(Request $request)
	{
		$centerId = $request->query('center_id');
		$subjects = AmeSubjectBank::where('center_id', $centerId)->get()->map(function ($subject) {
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
		$centerType = $request->query('center_type');
		$centerTypeId = DB::table('ame_center_types')->where('name', $centerType)->value('center_type_id');
		$programmes = AmeProgramme::where('center_type_id', $centerTypeId)->get();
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

	public function getProgrammes(Request $request)
	{
		$centerType = $request->query('center_type');
		$programmes = AmeProgramme::where('ame_center_type', $centerType)->get();
		return response()->json(['data' => $programmes]);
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
			'center_id' => 'required|exists:ame_centers,center_id',
			'status' => 'required|in:Active,Inactive',
		]);

		$subject = AmeSubjectBank::create($request->only(['subject_name', 'center_id', 'status']));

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
			'center_id' => 'required|exists:ame_centers,center_id',
			'status' => 'required|in:Active,Inactive',
		]);

		$subject->update($request->only(['subject_name', 'center_id', 'status']));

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
		$center_types = AmeCenterType::all();
		// dd($center_types);

		if ($center_types->isEmpty()) {
			return response()->json([
				'status' => false,
				'message' => 'No center types found'
			], 404);
		}

		return response()->json([
			'status' => true,
			'data' => $center_types,
			'message' => 'All center types retrieved successfully'
		]);
	}

	public function createCenters(Request $request)
	{
		$data = $request->validate([
			'center_name' => 'nullable|string|max:255',
			'center_type' => 'required|in:public,private',
			'managed_by' => 'required|in:ngo,private_organization,government',
			'center_logo' => 'nullable|string',
			'lga_id' => 'nullable|integer|exists:state_lgas,id',
			'center_type_id' => 'required|integer|exists:ame_center_types,center_type_id',
			'head_fname' => 'required|string|max:255',
			'head_mname' => 'nullable|string|max:255',
			'head_lname' => 'required|string|max:255',
			'head_email' => 'required|email|unique:users,email',
			'head_phone' => 'nullable|string|max:20',
			'head_image' => 'nullable|string',
			'sex' => 'nullable|string',
		]);
		// try {
			// Start a database transaction
			DB::transaction(function () use ($request, $data) {

				$existingUser = User::where('email', $data['head_email'])->first();
				if ($existingUser) {
					$existingCenter = AmeCenter::where('ame_head_id', $existingUser->id)->first();
					if ($existingCenter) {
						throw ValidationException::withMessages([
							'head_email' => ['A center already exists for this head email: ' . $data['head_email']],
						]);
					}
				}
				$path = 'avatars/center/';

				// Create the user (center head)
				$user = User::create([
					'fname' => $data['head_fname'],
					'mname' => $data['head_mname'],
					'lname' => $data['head_lname'],
					'email' => $data['head_email'],
					'phone' => $data['head_phone'],
					'sex' => $data['sex'],
					'user_type_id' => 15,
					'password' => bcrypt('default_password'),
				]);
				$user->image = ($data['head_image'] == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($data['head_image'] , $path, $user->id);
				$user->save();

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


				$center->center_logo = ($request->center_logo == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($request->center_logo, $path, $center->center_id);
            	$center->save();

				return response()->json([
					'status' => true,
					'message' => 'Center and head created successfully'
				], 201);
			});
	}

	public function getAllCenters(Request $request)
	{
		$lga_id =$request->lga_id;
		$centerName =$request->centreName;

		$allCenters = AmeCenter::with(['user','lga'])->where('center_type_id', $request->center_type_id);

		if ($lga_id && !is_null($lga_id)) {
			$allCenters->where('lga_id', $lga_id);
		}
		if ($centerName && !is_null($centerName)) {
			$allCenters->where('center_name','LIKE', "%$centerName%");
		}

		$allCenters = $allCenters;

		return response()->json([
			'status' => true,
			'data' => $allCenters->get(),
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
			'lga_id' => 'nullable|integer|exists:state_lgas,id',
			'center_type_id' => 'required|integer|exists:ame_center_types,center_type_id',
			'head_fname' => 'required|string|max:255',
			'head_mname' => 'nullable|string|max:255',
			'head_lname' => 'required|string|max:255',
			'head_phone' => 'nullable|string|max:20',
			'head_image' => 'nullable|string',
			'sex' => 'nullable|string',
		]);

		$center = AmeCenter::where('center_id', $center_id)->first();
        if (!$center) {
            return response()->json([
                'error' => 'No Center found with the given center id.'
            ], 404); // Not Found error
        }

		// $center->center_id = $request->center_id;
        $center->center_name = $request->center_name;
        $center->center_type = $request->center_type;
        $center->managed_by= $request->managed_by;
        $center->lga_id = $request->lga_id;
        $center->center_type_id = $request->center_type_id;

		if ($request->has('center_logo') && $request->center_logo !== "undefined") {
			$path = 'avatars/center/';
			if (!Str::startsWith($request->center_logo, 'http')) {
				$center->center_logo = uploadAvater(
					$request->center_logo,
					$path,
					$center->center_id . uniqid()
				);
			}
		}
		$center->save();
		$userId = $request->input('user.id');

		$center_head = User::where('id', $userId)->first();

		if ($center_head) {
            // Update existing head user
            $center_head->update([
                'fname' => $request->head_fname,
                'lname' => $request->head_lname,
                'mname' => $request->head_mname,
                'email' => $request->head_email,
                'phone' => $request->head_phone,
                'sex' => $request->sex,
			]);
		}

		if ($request->has('head_image') && $request->head_image !== "undefined") {
			$path = 'avatars/center/';
			if (!Str::startsWith($request->head_image, 'http')) {
				$center_head->image = uploadAvater(
					$request->head_image,
					$path,
					$center_head->id . uniqid()
				);
			}
		}
		$center_head->save();


		return response()->json([
            'message' => 'Teacher edited successfully, with qualifications',
            'status' => true,
        ], 201);
	}

	public function getAnalytics(Request $request)
{
	dd($request->all());
    $request->validate([
        'center_id' => 'nullable|integer|exists:ame_centers,center_id',
    ]);

    $center_id = $request->input('center_id');

    // Query to count active and inactive centers
    $query = AmeCenter::query();

    // If center_id is provided, filter by it
    if ($center_id) {
        $query->where('center_id', $center_id);
    }

    // Get counts based on status
    $analytics = [
        'active_centers' => $query->clone()->where('status', 'active')->count(),
        'inactive_centers' => $query->clone()->where('status', 'inactive')->count(),
        'total_centers' => $query->clone()->count(), // Total regardless of status
    ];

    // Return the analytics as a JSON response
    return response()->json([
        'message' => 'Center analytics retrieved successfully',
        'data' => $analytics,
        'status' => true,
    ], 200);
}


}
