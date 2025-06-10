<?php

namespace App\Http\Controllers\ResolveIncorrectSchool;

use App\Http\Controllers\Controller;
use App\Models\ClassSchool;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ResolveIncorrectSchoolController extends Controller
{
	public function index()
	{
		return Inertia::render('ResolveIncorrectSchool/Index');
	}


	public function fetchAllStudent(Request $request)
	{
		$school_id = Auth::user()->teacher->school->id;
		// $activeSesTerm = getActiveSessionTerm()->id;

		$session_term_id = $request->session_term_id;

		$students = DB::table('registrations as r')
			->join('students as s', 's.user_id', '=', 'r.user_id')
			->join('users as u', 'u.id', '=', 'r.user_id')
			->join('schools as rs', 'rs.id', '=', 'r.school_id')
			->join('schools as ss', 'ss.id', '=', 's.school_id')
			->where('r.session_term_id', $session_term_id)
			->where('ss.id', $school_id)
			->whereColumn('r.school_id', '!=', 's.school_id')
			->select(
				DB::raw("CONCAT(u.lname, ' ', u.fname, ' ', u.mname) as full_name"),
				'u.userId',
				'u.id',
				'u.image',
				'u.sex',
				'u.email',
				'rs.school_name as registration_school_name',
				'ss.school_name as student_school_name'
			);

			$student = $students->paginate(50);

		return response()->json($student);
	}

	public function getSchoolClassesBySchoolId(Request $request, $school_id)
	{
		
		$data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('programmes', 'cp.programme_id', 'programmes.id')
			->join('classes as c', 'c.id', 'cp.classes_id')
			->select('c.name', 'cd.name as armname', 'class_schools.id as id', 'programmes.name as prog_name')
			->where('class_schools.school_id', $school_id)->get();

		return response()->json($data);
	}


	public function updateRegistration(Request $request): JsonResponse
	{
		
		$validator = Validator::make($request->all(), [
			'data' => 'required|array',
			'data.*.student_id' => 'required|string|exists:registrations,user_id',
			'data.*.filters' => 'required|array',
			'data.*.filters.school_id' => 'required|integer|exists:schools,id',
			'data.*.filters.class_school_id' => 'required|integer|exists:class_schools,id', 
		]);

		if ($validator->fails()) {
			return response()->json([
				'status' => 'error',
				'message' => 'Validation failed',
				'errors' => $validator->errors(),
			], 422);
		}
		// $sessTermId = getActiveSessionTerm()->id;
		$session_term_id = $request->data[0]['session_term_id'];


		try {
			DB::beginTransaction();

			$updatedCount = 0;
			$errors = [];

			foreach ($request->data as $index => $item) {
				$studentId = $item['student_id'];
				$filters = $item['filters'];
				$schoolId = $filters['school_id'];
				$classSchoolId = $filters['class_school_id'];

				$updated = Registration::
				where(['user_id'=> $studentId, 'session_term_id' => $session_term_id])
					->update([
						'school_id' => $schoolId,
						'class_school_id' => $classSchoolId,
					]);

				if ($updated) {
					$updatedCount++;
				} else {
					$errors[] = "Failed to update registration for student ID: {$studentId}";
				}
			}

			if (!empty($errors)) {
				DB::rollBack();
				return response()->json([
					'status' => 'error',
					'message' => 'Some updates failed',
					'errors' => $errors,
				], 400);
			}

			DB::commit();

			return response()->json([
				'status' => 'success',
				'message' => "Successfully updated {$updatedCount} registrations",
				'updated_count' => $updatedCount,
			], 200);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json([
				'status' => 'error',
				'message' => 'An error occurred while updating registrations',
				'error' => $e->getMessage(),
			], 500);
		}
	}
}
