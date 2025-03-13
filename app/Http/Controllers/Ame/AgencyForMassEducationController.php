<?php
namespace App\Http\Controllers\Ame;

use App\Http\Controllers\Controller;
use App\Models\AgencyForMassEducation\AmeCenter;
use App\Models\AgencyForMassEducation\AmeCenterType;
use App\Models\AgencyForMassEducation\AmeProgramme;
use App\Models\AgencyForMassEducation\AmeProgrammeSubject;
use App\Models\AgencyForMassEducation\AmeSubjectBank;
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

	public function center()
	{
		return Inertia::render('AgencyForMassEducation/Center/Index');
	}

	public function profile()
	{
		return Inertia::render('AgencyForMassEducation/Profile/Index');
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

		return response()->json(['data' => $programmes]);
	}


	public function saveAmeProgramme(Request $request)
	{
		$request->validate([
			'ame_center_type' => 'required|string',
			'ame_programme_name' => 'required|string|max:100',
			'ame_levels' => 'required|array',
		]);

		try {
			$centerType = AmeCenterType::where('name', $request->ame_center_type)->first();
			if (!$centerType) {
				return response()->json(['error' => 'Center type not found'], 404);
			}

			$programme = AmeProgramme::create([
				'center_type_id' => $centerType->center_type_id,
				'ame_programme_name' => $request->ame_programme_name,
				'ame_levels' => json_encode($request->ame_levels),
			]);

			return response()->json([
				'message' => 'Programme created successfully',
				'data' => [
					'ame_programme_id' => $programme->ame_programme_id,
					'ame_center_type' => $centerType->name,
					'ame_programme_name' => $programme->ame_programme_name,
					'ame_levels' => json_decode($programme->ame_levels, true),
				],
			], 201);
		} catch (\Exception $e) {
			return response()->json(['error' => $e->getMessage()], 500);
		}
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
		$programmes = AmeProgramme::with('centerType')->get();

		$literacyProgrammes = $programmes->filter(function ($programme) {
			return $programme->centerType->name === 'Literacy';
		});
		$vocationalProgrammes = $programmes->filter(function ($programme) {
			return $programme->centerType->name === 'Vocational';
		});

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
		$centerType = $request->query('center_type'); // 'Literacy' or 'Vocational'
		$centerTypeId = DB::table('ame_center_types')->where('name', $centerType)->value('center_type_id');
		$programmes = AmeProgramme::where('center_type_id', $centerTypeId)->get()->map(function ($programme) {
			return [
				'id' => $programme->ame_programme_id,
				'ame_programme_id' => $programme->ame_programme_id,
				'center_type_id' => $programme->center_type_id,
				'ame_center_type' => $programme->centerType->name, // Include for compatibility
				'ame_programme_name' => $programme->ame_programme_name,
				'ame_levels' => json_decode($programme->ame_levels, true),
			];
		});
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
			'center_id' => 'nullable|exists:ame_centers,center_id',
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
}
