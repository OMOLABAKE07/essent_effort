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
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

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
			'data' => $programmes,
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

		public function getLocalGovernments()
	{
		$lgas = StateLga::all(['id', 'name']);

		return response()->json(['data' => $lgas, 'message' => 'LocalGovernments retrieved successfully']);
	}

	public function getAllCenterTypes()
	{
		$center_types = AmeCenterType::all(['center_type_id as id', 'name']);

		return response()->json(['data' => $center_types, 'message' => 'LocalGovernments retrieved successfully']);
	}

    public function createCenters(Request $request)
    {
        try {
            // Validate the incoming request data
            $data = $request->validate([
                'center_name' => 'nullable|string|max:255',
                'center_type' => 'required|in:public,private',
                'center_logo' => 'nullable|file|image|max:2048',
                'lga_id' => 'nullable|integer|exists:state_lgas,id',
                'center_type_id' => 'required|integer|exists:ame_center_types,center_type_id',
                'head_fname' => 'required|string|max:255',
                'head_mname' => 'nullable|string|max:255',
                'head_lname' => 'required|string|max:255',
                'head_email' => 'required|email|unique:users,email',
                'head_phone' => 'nullable|string|max:20',
                'sex' => 'nullable|string|max:20',
            ]);

            // Start a database transaction
            return DB::transaction(function () use ($request, $data) {
                $existingUser = User::where('email', $data['head_email'])->first();
                if ($existingUser) {
                    $existingCenter = AmeCenter::where('ame_head_id', $existingUser->id)->first();
                    if ($existingCenter) {
                        throw ValidationException::withMessages([
                            'head_email' => ['A center already exists for this head email: ' . $data['head_email']],
                        ]);
                    }
                }

                // Create the user (center head)
                $user = User::create([
                    'fname' => $data['head_fname'],
                    'mname' => $data['head_mname'],
                    'lname' => $data['head_lname'],
                    'email' => $data['head_email'],
                    'phone' => $data['head_phone'],
                    'sex' => $data['sex'],
                ]);

                // Create the center
                $center = AmeCenter::create([
                    'center_name' => $data['center_name'],
                    'center_type' => $data['center_type'],
                    'center_logo' => $data['center_logo'],
                    'ame_head_id' => $user->id,
                    'lga_id' => $data['lga_id'],
                    'center_type_id' => $data['center_type_id'],
                    'status' => 'active',
                ]);

                return response()->json([
                    'message' => 'Center and head created successfully',
                    'center' => $center,
                    'center_head' => $user
                ], 201);
            });
        } catch (ValidationException $e) {
            // Handle validation errors (e.g., center already exists)
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            // Handle any other unexpected errors
            return response()->json([
                'message' => 'An error occurred while creating the center',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
