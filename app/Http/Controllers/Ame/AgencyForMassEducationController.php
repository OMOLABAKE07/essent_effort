<?php

namespace App\Http\Controllers\Ame;

use App\Http\Controllers\Controller;
use App\Models\AgencyForMassEducation\AmeCenter;
use App\Models\AgencyForMassEducation\AmeCenterType;
use App\Models\AgencyForMassEducation\AmeProgramme;
use App\Models\AgencyForMassEducation\AmeProgrammeSubject;
use App\Models\AgencyForMassEducation\AmeSubjectBank;
use App\Models\AmeFacilitator;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            'image' => 'nullable|string',
            'center_id' => 'required|integer|exists:ame_centers,center_id',
        ]);

        try {
            DB::beginTransaction();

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
				'image' => $request->input('image'),
				'user_type_id' => 13,
				'password' => bcrypt('password')
			]);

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

}
