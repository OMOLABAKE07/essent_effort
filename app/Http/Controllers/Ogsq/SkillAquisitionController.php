<?php

namespace App\Http\Controllers\Ogsq;


use Inertia\Inertia;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\SkillAreaPayment;
use App\Models\SkillAreaQualification;
use App\Models\SkillAreaSector;

class SkillAquisitionController extends Controller
{
	public function index()
	{
		return Inertia::render('Ogsq/Admin/SkillQualification/Index');
	}


	public function home()
	{
		return Inertia::render('Ogsq/OgsqWeb/Index');
	}

	public function about()
	{
		return Inertia::render('Ogsq/OgsqWeb/About');
	}

	public function tsp()
	{
		return Inertia::render('Ogsq/OgsqWeb/Tsp');
	}

	public function certification()
	{
		return Inertia::render('Ogsq/OgsqWeb/Certification');
	}

	public function login()
	{
		return Inertia::render('Ogsq/OgsqWeb/OgsqAuthentication/Login');
	}
	public function registration()
	{
		return Inertia::render('Ogsq/OgsqWeb/TSPRegistration/BasicDetails');
	}
	public function organizationDetails()
	{
		return Inertia::render('Ogsq/OgsqWeb/TSPRegistration/OrganizationDetails');
	}
	public function requirements()
	{
		return Inertia::render('Ogsq/OgsqWeb/TSPRegistration/Requirements');
	}

	public function staffing()
	{
		return Inertia::render('Ogsq/OgsqWeb/TSPRegistration/Staffing');
	}

	public function addStaff()
	{
		return Inertia::render('Ogsq/OgsqWeb/TSPRegistration/AddStaffModal');
	}

	public function resetPassword()
	{
		return Inertia::render('Ogsq/OgsqWeb/OgsqAuthentication/Passwords/ResetPassword');
	}



	public function create_skill_area(Request $request)
	{
		DB::beginTransaction();

		try {
			$request->validate([
				'sector' => 'required',
				'qualification' => 'required|array',
			]);

			$skill_sector = SkillAreaSector::create([
				'sector_name' => $request->sector,
			]);
			foreach ($request->qualification as $value) {
				$levels = $value['levels'];

				SkillAreaQualification::create([
					'qualification_name' => $value['qualification_name'],
					'skill_area_sector_id' => $skill_sector->id,
					'levels' => ($levels && $levels[0] !== null) ? $levels : null,
				]);
			}


			DB::commit();

			return response()->json(['status' => true, 'message' => 'Skill Area Created Successfully'], 200);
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


	public function fetch_skill_area(Request $request)
	{
		try {
			$skill_area = SkillAreaSector::with(['skill_area_payments', 'skill_area_qualification' => function ($query) {
				$query->orderBy('qualification_name');
			}])->paginate(40);
			return response()->json(['status' => true, 'data' => $skill_area], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function delete_skill_area($id)
	{
		try {
			DB::beginTransaction();

			$skillArea = SkillAreaSector::findOrFail($id);

			SkillAreaPayment::where('skill_area_id', $id)->delete();

			// Delete related qualifications
			SkillAreaQualification::where('skill_area_sector_id', $id)->delete();

			// Delete the main skill area
			$skillArea->delete();

			DB::commit();

			return response()->json([
				'status' => true,
				'message' => 'Skill area and related data deleted successfully.'
			], 200);
		} catch (\Throwable $th) {
			DB::rollBack();

			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}



	public function fetch_skill_area_web(Request $request)
	{
		try {
			$skill_area = SkillAreaSector::with(['skill_area_qualification' => function ($query) {
				$query->orderBy('qualification_name');
			}])->get();
			return response()->json(['status' => true, 'data' => $skill_area], 200);
		} catch (\Throwable $th) {
			throw $th->getMessage();
		}
	}

	public function skill_area_qualification(Request $request, $skill_area_id)
	{
		try {
			$skill_area = SkillAreaQualification::where('skill_area_sector_id', $skill_area_id)->get();
			return response()->json(['status' => true, 'data' => $skill_area], 200);
		} catch (\Throwable $th) {
			throw $th->getMessage();
		}
	}


	public function update_skill_area(Request $request)
	{

		DB::beginTransaction();

		try {
			$request->validate([
				'sector' => 'required',
				'qualification' => 'required|array',
			]);

			$skill_sector = SkillAreaSector::where('id', $request->sector_id)->update([
				'sector_name' => $request->sector
			]);

			foreach ($request->qualification as $value) {

				$levels = null;
				if (isset($value['levels']) && $value['levels'][0] !== null) {
					$levels = $value['levels'];
				}

				if (isset($value['qualification_id'])) {
					// Get existing qualification to preserve existing units
					$qualification = SkillAreaQualification::find($value['qualification_id']);

					// Handle units data - merge with existing units
					$units = $qualification->units ?? [];
					if (isset($value['units']) && !empty($value['units'])) {
						// Merge new units with existing ones
						foreach ($value['units'] as $level => $levelUnits) {
							// Ensure we're working with arrays, not indexed arrays
							if (is_array($levelUnits)) {
								// Convert indexed objects to proper arrays if needed
								$cleanLevelUnits = [];
								foreach ($levelUnits as $key => $unit) {
									if (is_string($unit)) {
										$cleanLevelUnits[] = $unit;
									}
								}
								$levelUnits = $cleanLevelUnits;

								if (isset($units[$level])) {
									// Merge and remove duplicates
									$units[$level] = array_unique(array_merge($units[$level], $levelUnits));
									// Re-index to ensure proper array format
									$units[$level] = array_values($units[$level]);
								} else {
									// Add new level with its units
									$units[$level] = array_values($levelUnits);
								}
							}
						}
					}

					SkillAreaQualification::where('id', $value['qualification_id'])->update([
						'qualification_name' => $value['qualification_name'],
						'skill_area_sector_id' => $request->sector_id,
						'levels' => $levels,
						'units' => $units,
					]);
				} else {
					// Handle units data for new qualification
					$units = null;
					if (isset($value['units']) && !empty($value['units'])) {
						// For new qualifications, just assign the units directly
						$units = [];
						foreach ($value['units'] as $level => $levelUnits) {
							// Ensure we're working with arrays, not indexed arrays
							if (is_array($levelUnits)) {
								// Convert indexed objects to proper arrays if needed
								$cleanLevelUnits = [];
								foreach ($levelUnits as $key => $unit) {
									if (is_string($unit)) {
										$cleanLevelUnits[] = $unit;
									}
								}
								$units[$level] = array_values($cleanLevelUnits);
							}
						}
					}

					SkillAreaQualification::create([
						'qualification_name' => $value['qualification_name'],
						'skill_area_sector_id' => $request->sector_id,
						'levels' => $levels,
						'units' => $units,
					]);
				}
			}


			DB::commit();

			return response()->json(['status' => true, 'message' => 'Skill Area Modified Successfully'], 200);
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

	public function skill_analytic(Request $request)
	{
		$count_sector = SkillAreaSector::count();
		$count_qualification = SkillAreaQualification::count();
		$count_nsq_lvl = SkillAreaQualification::selectRaw('SUM(JSON_LENGTH(levels)) as total_levels')->value('total_levels');

		$data = [
			'total_sector' => $count_sector,
			'total_qualification' => $count_qualification,
			'total_nsq_lvl' => $count_nsq_lvl,
		];


		return response()->json(['data' => $data, 'message' => 'skill area analytic'], 200);
	}

	public function delete_qualification(Request $request, $id)
	{
		try {
			$qualification = SkillAreaQualification::where('id', $id);
			if (is_null($qualification->first())) {
				return response()->json(['status' => false, 'message' => 'This qualification does not exist on system !!!'], 500);
			}

			$qualification->delete();
			return response()->json(['status' => true, 'message' => 'Qualification deleted successfully !!!'], 200);
		} catch (\Throwable $th) {
			$errorCode = $th->getCode();
			if ($errorCode == 23000) {
				return response()->json(['status' => true, 'message' => 'You cannot delete this qualification has it is been used!!!', 'type' => 'exist'], 500);
			}
			return $th->getMessage();
		}
	}


	// public function add_qualification_level(Request $request)
	// {
	//     // dd($request->all());
	//     $qualification = SkillAreaQualification::find($id);

	//     if (is_null($qualification)) {
	//         return response()->json([
	//             'status' => false,
	//             'message' => 'This qualification does not exist on system !!!'
	//         ], 500);
	//     }

	//     $levels = $qualification->levels;

	//     // Check if the index exists
	//     if (isset($levels[$request->idx])) {
	//         unset($levels[$request->idx]);

	//         // Re-index the array to avoid gaps if needed (optional)
	//         $levels = array_values($levels);
	//     }

	//     // Save the updated levels
	//     $qualification->levels = $levels;
	//     $qualification->save();

	//     return response()->json([
	//         'status' => true,
	//         'message' => 'Qualification level deleted successfully !!!'
	//     ], 200);
	// }

	public function delete_qualification_level(Request $request, $id)
	{
		$qualification = SkillAreaQualification::find($id);

		if (is_null($qualification)) {
			return response()->json([
				'status' => false,
				'message' => 'This qualification does not exist on system !!!'
			], 500);
		}

		$levels = $qualification->levels;

		// Check if the index exists
		if (isset($levels[$request->idx])) {
			unset($levels[$request->idx]);

			// Re-index the array to avoid gaps if needed (optional)
			$levels = array_values($levels);
		}

		// Save the updated levels
		$qualification->levels = $levels;
		$qualification->save();

		return response()->json([
			'status' => true,
			'message' => 'Qualification level deleted successfully !!!'
		], 200);
	}


	// Add this new method to fetch levels for a qualification
	public function fetch_qualification_levels(Request $request, $qualification_id)
	{
		try {
			$qualification = SkillAreaQualification::find($qualification_id);

			if (is_null($qualification)) {
				return response()->json([
					'status' => false,
					'message' => 'This qualification does not exist on system !!!'
				], 404);
			}

			// Get levels from the JSON column
			$levels = $qualification->levels ?? [];

			// Format levels as array of objects with id and name
			$formattedLevels = [];
			foreach ($levels as $index => $level) {
				$formattedLevels[] = [
					'id' => $level,  // Use the actual level value as id
					'name' => $level  // Use the actual level value as name
				];
			}

			return response()->json([
				'status' => true,
				'data' => $formattedLevels
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}

	// Add this new method to fetch units for a specific level of a qualification
	public function fetch_qualification_units(Request $request, $qualification_id)
	{
		try {
			$qualification = SkillAreaQualification::find($qualification_id);

			if (is_null($qualification)) {
				return response()->json([
					'status' => false,
					'message' => 'This qualification does not exist on system !!!'
				], 404);
			}

			// Get the level from request
			$level = $request->query('level');

			if (!$level) {
				return response()->json([
					'status' => false,
					'message' => 'Level parameter is required !!!'
				], 400);
			}

			// Get units from the JSON column
			$units = $qualification->units ?? [];

			// Get units for the specific level
			$levelUnits = isset($units[$level]) ? $units[$level] : [];

			// Format units as array of objects with id and name (no code needed)
			$formattedUnits = [];
			foreach ($levelUnits as $index => $unit) {
				$formattedUnits[] = [
					'id' => $unit,  // Use the actual unit value as id
					'name' => $unit,  // Use the actual unit value as name
					'code' => ''  // No code needed
				];
			}

			return response()->json([
				'status' => true,
				'data' => $formattedUnits
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}


	// Add this new method to handle unit deletion
	public function delete_unit(Request $request, $qualification_id)
	{
		try {
			// Validate request
			$request->validate([
				'level' => 'required|string',
				'unit' => 'required|string'
			]);

			// Find the qualification
			$qualification = SkillAreaQualification::findOrFail($qualification_id);

			// Get existing units
			$units = $qualification->units ?? [];

			// Check if the level exists in units
			if (isset($units[$request->level])) {
				// Find and remove the specific unit from this level
				$levelUnits = $units[$request->level];

				// Ensure levelUnits is a proper array
				if (!is_array($levelUnits) && is_object($levelUnits)) {
					// Convert indexed object to proper array if needed
					$cleanLevelUnits = [];
					foreach ($levelUnits as $key => $unit) {
						if (is_string($unit)) {
							$cleanLevelUnits[] = $unit;
						}
					}
					$levelUnits = $cleanLevelUnits;
				} else if (!is_array($levelUnits)) {
					// If it's neither an array nor an object, initialize as empty array
					$levelUnits = [];
				}

				$unitIndex = array_search($request->unit, $levelUnits);

				if ($unitIndex !== false) {
					// Remove the unit
					unset($levelUnits[$unitIndex]);
					// Re-index the array to avoid gaps
					$levelUnits = array_values($levelUnits);
					// Update the units array
					$units[$request->level] = $levelUnits;

					// If no units left for this level, remove the level
					if (empty($levelUnits)) {
						unset($units[$request->level]);
					}

					// Save the updated units
					$qualification->units = $units;
					$qualification->save();

					return response()->json([
						'status' => true,
						'message' => 'Unit deleted successfully !!!'
					], 200);
				}
			}

			return response()->json([
				'status' => false,
				'message' => 'Unit not found !!!'
			], 404);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}


	// payment setup

	public function set_payment(Request $request, $skill_area_id)
	{
		if ($skill_area_id) {
			SkillAreaPayment::where('skill_area_id', $skill_area_id)->delete();
			foreach ($request->input('skill_area_payment') as $key => $value) {
				SkillAreaPayment::create([
					'payment_schedule_id' => $value['id'],
					'skill_area_id' => $skill_area_id,
					'order' => $key + 1,
					'status' => 'active'
				]);
			}

			return response()->json(['message' => 'Skill Area Payment updated successfully']);
		}

		return response()->json(['error' => 'Error Creating Session']);
	}
}
