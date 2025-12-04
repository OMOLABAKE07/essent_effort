<?php

namespace App\Http\Controllers;

use App\Jobs\ExportV2StudentJob;
use App\Jobs\ExportV2StudentToCurrentTerm;
use App\Jobs\ExportTeacherSchoolAdminDataJob;
use App\Jobs\LessonNoteJob;
use App\Jobs\PopulateV2StudentNullReg;
use App\Models\Applicant;
use App\Models\Bece;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ClassSchool;
use App\Models\NewBece;
use App\Models\NewBeceExamResult;
use App\Models\Registration;
use App\Models\CourseRegistration;
use App\Models\Attendance\Attendance;
use App\Models\DataUpdaterequest;
use App\Models\Subject;
use App\Models\User;
use App\Models\School;
use App\Models\SchoolClassQuota;
use App\Models\ScreeningTestApplicantPlacement;
use App\Models\ScreeningTestApplicant;
use App\Models\Session;
use App\Models\SessionTerm;
use App\Models\StaffTransfer;
use App\Models\TeacherSchool;
use App\Models\Term;
use App\Models\TransferPlacement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Mpdf\Tag\Tr;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ScriptController extends Controller
{


	public function schoolDetailByCode(Request $request, $school_code)
	{
		$schools = DB::select(
			"SELECT
            sch.school_name,
            sch.school_email,
            sch.school_phone,
            sch.school_category,
            sch.address,
            stl.id AS lga_id,
            stl.lganame AS lganame,
            sch_type.type AS sch_type_name,
            sch_type.id AS sch_type_id
        FROM schools AS sch
        LEFT JOIN state_lgas stl ON stl.id = sch.state_lga_id
        LEFT JOIN school_types sch_type ON sch_type.id = sch.school_type_id
        WHERE sch.school_code = ?",
			[$school_code]
		);

		if (empty($schools)) {
			return response()->json([
				'data' => [],
				'status' => false,
				'message' => 'School code does not exist,check again'
			], 404);
		}

		return response()->json([
			'data' => $schools,
			'status' => true,
			'message' => 'ogsera school api'
		], 200);
	}



	// migration methods
	public function exportSchool(Request $request)
	{
		try {
			$limit = (int) ($request->limit ?? 500);
			$offset = (int) ($request->offset ?? 0);
			$sessionTermId = getActiveSessionTerm()->id;

			$schools = DB::select("
							SELECT
								sch.*,
								sch.created_at AS sch_created_at,
								sch_type.*,
								sch_owner.*,
								u.*,
								u.created_at As u_created_at,
								u.id AS uuid,
								sch.id AS sch_id,
								sch_owner.id AS sch_owner_id,
								u.lga_id AS sch_owner_lga_id,
								fs.school_views_images AS school_view,
								sch.status AS sch_status,
								school_admin_user_info.id AS school_admin_user_info_uuid,
								school_admin_user_info.created_at AS school_admin_user_info_created_at,
								school_admin_user_info.userId AS school_admin_user_info_userId,
								school_admin_user_info.email AS school_admin_user_info_email,
								school_admin_user_info.phone AS school_admin_user_info_phone,
								school_admin_user_info.fname AS school_admin_user_info_fname,
								school_admin_user_info.lname AS school_admin_user_info_lname,
								school_admin_user_info.mname AS school_admin_user_info_mname,
								school_admin_user_info.dob AS school_admin_user_info_dob,
								school_admin_user_info.sex AS school_admin_user_info_sex,
								school_admin_user_info.image AS school_admin_user_info_image,
								school_admin_user_info.address AS school_admin_user_info_address,
								school_admin_user_info.password AS school_admin_user_info_password,
								school_admin_user_info.lga_id AS school_admin_user_info_lga_id,
								school_admin_user_info.religion AS school_admin_user_info_religion,
								school_head_user_info.id AS school_head_user_info_uuid,
								school_head_user_info.userId AS school_head_user_info_userId,
								school_head_user_info.email AS school_head_user_info_email,
								school_head_user_info.phone AS school_head_user_info_phone,
								school_head_user_info.fname AS school_head_user_info_fname,
								school_head_user_info.lname AS school_head_user_info_lname,
								school_head_user_info.mname AS school_head_user_info_mname,
								school_head_user_info.dob AS school_head_user_info_dob,
								school_head_user_info.sex AS school_head_user_info_sex,
								school_head_user_info.image AS school_head_user_info_image,
								school_head_user_info.address AS school_head_user_info_address,
								school_head_user_info.password AS school_head_user_info_password,
								school_head_user_info.lga_id AS school_head_user_info_lga_id,
								school_head_user_info.religion AS school_head_user_info_religion,
								school_head_user_info.created_at AS school_head_user_info_created_at,
								appointment.school_id AS appointment_school_id,
								school_admin.created_at AS school_admin_created_at,
								school_admin.type AS school_admin_user_info_teach_type
							FROM schools AS sch
							JOIN school_types AS sch_type ON sch.school_type_id = sch_type.id
							LEFT JOIN school_owners AS sch_owner ON sch.id = sch_owner.school_id
							LEFT JOIN users AS u ON u.id = sch_owner.user_id
							LEFT JOIN flagship_schools AS fs ON fs.school_id = sch.id
							LEFT JOIN (
								SELECT t.*
								FROM teachers t
								INNER JOIN (
									SELECT school_id, MAX(updated_at) AS latest_update
									FROM teachers
									WHERE is_migrated = 'no' AND is_school_admin = 'yes'
									GROUP BY school_id
								) latest ON t.school_id = latest.school_id AND t.updated_at = latest.latest_update
								WHERE t.is_migrated = 'no' AND t.is_school_admin = 'yes'
							) AS school_admin ON school_admin.school_id = sch.id
							LEFT JOIN users AS school_admin_user_info ON school_admin.user_id = school_admin_user_info.id
							LEFT JOIN appointments AS appointment
								ON appointment.school_id = sch.id
								AND appointment.status = 'active'
								AND appointment.session_term_id = ?
							LEFT JOIN users AS school_head_user_info
							ON appointment.user_id = school_head_user_info.id
							WHERE sch.is_migrated = 'no'
							AND sch.status = 'active'
							LIMIT ?
						", [$sessionTermId, $limit]);




			foreach ($schools as &$school) {
				$school->school_classes_detail = $this->get_all_classes_with_description($school->sch_id);
			}

			return response()->json([
				'data' => $schools,
				'status' => true,
				'message' => 'ogsera school api'
			], 200);
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}

	public function exportToUpdateSchoolClassArm(Request $request)
	{
		try {
			$school_code = $request->school_code;
			$sql = "
				SELECT sch.id AS sch_id,
				 sch.school_type_id,
				  sch.school_code
				FROM schools AS sch
				WHERE sch.school_code = ?
			";

			$schools = DB::select($sql, [$school_code]);

			foreach ($schools as $school) {
				$school->school_classes_detail = $this->get_all_classes_with_description($school->sch_id);
			}

			return response()->json([
				'data' => $schools,
				'status' => true,
				'message' => 'ogsera school class arm api'
			], 200);
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}


	public function get_all_classes_with_description($school_id)
	{
		$school = DB::table('schools')->where('id', $school_id)->first();
		if (!$school) {
			return [];
		}

		$code = match ($school->school_type_id) {
			1 => ['PRY'],
			2 => ['J_SEC'],
			3 => ['S_SEC'],
			4 => ['J_SEC', 'S_SEC'],
			5 => ['J_SEC', 'S_SEC', 'TECH'],
			default => []
		};

		$data = DB::table('class_programmes')
			->join('classes as cl', 'cl.id', '=', 'class_programmes.classes_id')
			->join('programmes as p', 'p.id', '=', 'class_programmes.programme_id')
			->select('*', 'p.name as prog_name', 'cl.name as class_name', 'class_programmes.id as class_programme_id')
			->whereIn('school_type_code', $code)
			->orderBy('cl.id', 'asc')
			->get();

		foreach ($data as $key => $value) {
			$querySchoolClass = DB::table('class_schools')
				->join('class_descriptions as cd', 'cd.id', '=', 'class_schools.class_description_id')
				->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
				->join('programmes as p', 'p.id', '=', 'cp.programme_id')
				->select('p.name as progname', 'p.prog_code as p_code', 'cd.*', 'class_schools.id as class_school_id', 'cd.name as class_desc_name', 'cd.id as class_desc_id')
				->where([
					'school_id' => $school_id,
					'cp.classes_id' => $value->classes_id,
					'programme_id' => $value->programme_id,
				])
				->get();

			$data[$key]->class_desc = $querySchoolClass;
		}

		return $data;
	}
	public function exportToUpdateSchoolCurriculum(Request $request)
	{
		try {
			$limit = $request->limit ? (int) $request->limit : null;

			// Base query
			$sql = "
            SELECT
                sch.id AS sch_id,
                sch.school_name,
                sch.school_code AS school_code,
                sch.address AS school_address,
                sch.school_type_id,
                sch.created_at AS sch_created_at,
                sch.status AS sch_status,
                sch_type.type AS school_type
            FROM schools AS sch
            JOIN school_types AS sch_type ON sch.school_type_id = sch_type.id
            WHERE sch.is_migrated = 'yes'
			AND is_updated = 'no'
            AND sch.status = 'active'
        ";

			// Add limit only if passed
			$bindings = [];
			if ($limit !== null) {
				$sql .= " LIMIT ?";
				$bindings[] = $limit;
			}

			$schools = DB::select($sql, $bindings);

			// Attach class descriptions for each school
			foreach ($schools as &$school) {
				$school->school_classes_detail = $this->get_all_classes_with_description($school->sch_id);
			}

			return response()->json([
				'data' => $schools,
				'status' => true,
				'message' => 'ogsera school api'
			], 200);
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}


	public function populateRegistration(Request $request)
	{
		try {
			// Dispatch the job to handle this in the background
			PopulateV2StudentNullReg::dispatch();

			return response()->json([
				'status' => true,
				'message' => 'Job dispatched successfully to populate V2 student null registrations'
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'error' => $th->getMessage()
			], 500);
		}
	}


	public function markCurriculumAsUpdated(Request $request)
	{
		try {
			$schoolCodes = $request->input('school_codes', []);

			if (empty($schoolCodes) || !is_array($schoolCodes)) {
				return response()->json([
					'status' => false,
					'message' => 'No valid school codes provided',
				], 400);
			}

			DB::table('schools')
				->whereIn('school_code', $schoolCodes)
				->update(['is_updated' => 'yes']);

			return response()->json([
				'status' => true,
				'message' => 'Schools marked as updated successfully',
				'updated_count' => count($schoolCodes),
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'error' => $th->getMessage(),
			], 500);
		}
	}



	public function exportSubject(Request $request)
	{
		$all_subject = DB::table('subjects')->get();


		return response()->json([
			'data' => $all_subject,
			'status' => true,
			'message' => 'ogsera subject api'
		], 200);
	}



	public function exportProgramSubject(Request $request)
	{

		$prog_subject = DB::select("
            SELECT
				ps.* ,
				sub.*,
				ps.id AS ps_id,
				sub.id AS sub_id,
				sub.status AS sub_status,
				ps.status AS ps_status
            FROM programme_subjects AS ps
            JOIN subjects AS sub ON sub.id = ps.subject_id
        ");
		return response()->json([
			'data' => $prog_subject,
			'status' => true,
			'message' => 'ogsera ministry program subject api'
		], 200);
	}


	public function schoolMigrationProgress(Request $request)
	{
		try {
			$school_codes = $request->school_codes;
			DB::table('schools')->whereIn('school_code', $school_codes)->update([
				'is_migrated' => 'yes'
			]);
			// DB::statement("
			// 	UPDATE teachers
			// 	INNER JOIN schools ON schools.id = teachers.school_id
			// 	SET teachers.is_migrated = 'yes'
			// 	WHERE schools.school_code IN (?)
			// ", [implode(',', $school_codes)]);


			return response()->json(['status' => true, 'message' => 'ogsera school api'], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}


	public function exportUsersOnly(Request $request)
	{
		$limit = 1000;

		$users = DB::table('users as u')
			->select(
				'u.id as uuid',
				'u.fname',
				'u.userid',
				'u.password',
				'u.lname',
				'u.mname',
				'u.email',
				'u.phone',
				'u.sex',
				'u.dob',
				'u.image',
				'u.religion',
				'u.lga_id',
				'u.address',
				'u.user_type_id',
				'user_type.user_type_name',
				'ms.staff_type',
				'ms.ministry_staff_category',
				'ms.status as ms_status'
			)
			->join('user_types as user_type', 'u.user_type_id', '=', 'user_type.id')
			->leftJoin('ministry_staff as ms', 'ms.user_id', '=', 'u.id')
			->where('u.is_migrated', 'no')
			->where('u.email', '!=', 'ttihub@tasued.edu.ng')
			->where('u.id', '!=', '')
			->limit($limit)
			->get();

		return response()->json([
			'data' => $users,
			'status' => true,
			'message' => 'Ogsera users only API'
		]);
	}


	public function exportUsersOnlyMigrationProgress(Request $request)
	{
		try {
			$migrated = $request->migrated;

			foreach ($migrated as $userId) {
				DB::table('users')->where('id', $userId)->update(['is_migrated' => 'yes']);
				DB::table('ministry_staff')->where('user_id', $userId)->update(['is_migrated' => 'yes']);
			}

			return response()->json(['status' => true, 'message' => 'ogsera migrated api'], 200);
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}

	public function exportTeachersOnly(Request $request)
	{
		$limit = (int) ($request->limit ?? 500);

		// Step 1: Get user IDs of distinct teachers to migrate
		$teacherUserIds = DB::table('teachers')
			->join('users', 'teachers.user_id', '=', 'users.id')
			->join('schools', 'teachers.school_id', '=', 'schools.id')
			->where('teachers.is_migrated', 'no')
			// ->where('users.is_migrated', 'no')
			->where('schools.is_migrated', 'yes')
			->distinct()
			->limit($limit)
			->pluck('teachers.user_id');

		// Log::info('Teacher User Ids', $teacherUserIds->toArray());

		if ($teacherUserIds->isEmpty()) {
			return response()->json(['data' => [], 'status' => true, 'message' => 'No more teachers to migrate.'], 200);
		}

		// Step 2: Get base teacher data (users + teachers table)
		$teachers = DB::table('users as u')
			->join('teachers as teacher', 'u.id', '=', 'teacher.user_id')
			->leftJoin('teachers_grades as grade', 'teacher.grade_id', '=', 'grade.id')
			->leftJoin('teachers_specializations as specialization', 'teacher.specialization_id', '=', 'specialization.id')
			->leftJoin('subjects as major_subject', 'teacher.major_subject_id', '=', 'major_subject.id')
			->leftJoin('subjects as minor_subject', 'teacher.minor_subject_id', '=', 'minor_subject.id')
			->whereIn('u.id', $teacherUserIds)
			->select(
				'u.id as uu_id',
				'u.userid',
				'u.user_type_id',
				'u.lga_id as u_lga_RGB_id',
				'u.fname',
				'u.mname',
				'u.lname',
				'u.email',
				'u.phone',
				'u.sex',
				'u.dob',
				'u.image',
				'u.password',
				'u.address',
				'u.email_verified_at',
				DB::raw("CASE WHEN u.religion IS NULL OR u.religion = '' THEN 'Christianity' WHEN LOWER(u.religion) = 'islam' THEN 'Islam' WHEN LOWER(u.religion) = 'christianity' THEN 'Christianity' WHEN LOWER(u.religion) = 'traditional' THEN 'Traditional' ELSE 'others' END as religion"),
				'u.created_at',
				DB::raw('NULL as physical_disability'),
				DB::raw('NULL as marital_status'),
				DB::raw('NULL as genotype'),
				DB::raw('NULL as blood_group'),
				'teacher.*',
				'grade.name as grade_name',
				'specialization.name as specialization_name',
				'major_subject.subject_code as major_subject_code',
				'minor_subject.subject_code as minor_subject_code'
			)
			->get()
			->keyBy('uu_id');

		// Step 3: Get related data for all teachers in batches
		$latestTeacherSchoolIds = DB::table('teacher_schools')
			->select(DB::raw('max(id) as id'))
			->whereIn('user_id', $teacherUserIds)
			->groupBy('user_id');

		$teacherSchools = DB::table('teacher_schools as ts')
			->join('schools as sch', 'ts.school_id', '=', 'sch.id')
			->join('session_terms as st', 'ts.session_term_id', '=', 'st.id')
			->join('sessions', 'sessions.id', '=', 'st.session_id')
			->join('terms', 'terms.id', '=', 'st.term_id')
			->joinSub($latestTeacherSchoolIds, 'latest_ts', function ($join) {
				$join->on('ts.id', '=', 'latest_ts.id');
			})
			->whereIn('ts.user_id', $teacherUserIds)
			->select('ts.*', 'sch.school_code', 'sch.school_type_id', 'sessions.session_name as teacher_school_session_name', 'terms.term_name as teacher_school_term_name')
			->get()
			->groupBy('user_id');

		$teacherQualifications = DB::table('teacher_qualifications as tq')
			->join('qualifications as q', 'tq.qualification_id', '=', 'q.id')
			->whereIn('tq.user_id', $teacherUserIds)
			->select('tq.*', 'q.name as qualification_name')
			->get()
			->groupBy('user_id');

		// Fetch all class and subject teacher assignments for the teachers.
		$classTeachers = collect();
		$subjectTeachers = collect();

		// Get current session term
		$currentSessionTerm = getActiveSessionTerm();
		$currentSessionTermId = $currentSessionTerm->id;

		// Simplified Class Teacher Query - filtered by current session term
		$classTeachersData = DB::table('class_teachers as ct')
			->whereIn('ct.user_id', $teacherUserIds)
			->where('ct.session_term_id', $currentSessionTermId)
			->get();

		if ($classTeachersData->isNotEmpty()) {
			$classSchoolIds = $classTeachersData->pluck('class_school_id')->unique();
			$sessionTermIds = $classTeachersData->pluck('session_term_id')->unique();

			$classSchoolDetails = DB::table('class_schools as cls')
				->join('schools', 'schools.id', '=', 'cls.school_id')
				->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
				->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
				->join('classes as c', 'cp.classes_id', '=', 'c.id')
				->join('programmes as p', 'cp.programme_id', '=', 'p.id')
				->whereIn('cls.id', $classSchoolIds)
				->select(
					'cls.id as class_school_id',
					'schools.school_code as ct_school_code',
					'cd.name as ct_cd_name',
					'p.name as ct_p_name',
					'p.prog_code as ct_p_prog_code',
					'c.name as ct_c_name'
				)
				->get()
				->keyBy('class_school_id');

			$sessionTermDetails = DB::table('session_terms as st')
				->join('sessions', 'sessions.id', '=', 'st.session_id')
				->join('terms', 'terms.id', '=', 'st.term_id')
				->whereIn('st.id', $sessionTermIds)
				->select('st.id as session_term_id', 'sessions.session_name', 'terms.term_name')
				->get()
				->keyBy('session_term_id');

			$classTeachers = $classTeachersData->map(function ($ct) use ($classSchoolDetails, $sessionTermDetails) {
				$details = $classSchoolDetails->get($ct->class_school_id);
				if ($details) {
					$ct->ct_school_code = $details->ct_school_code;
					$ct->ct_cd_name = $details->ct_cd_name;
					$ct->ct_p_name = $details->ct_p_name;
					$ct->ct_p_prog_code = $details->ct_p_prog_code;
					$ct->ct_c_name = $details->ct_c_name;
				}
				$termDetails = $sessionTermDetails->get($ct->session_term_id);
				if ($termDetails) {
					$ct->ct_session_name = $termDetails->session_name;
					$ct->ct_term_name = $termDetails->term_name;
				}
				return $ct;
			})->groupBy('user_id');
		}

		// Simplified Subject Teacher Query - filtered by current session term
		$subjectTeachersData = DB::table('subject_teachers as st')
			->whereIn('st.user_id', $teacherUserIds)
			->where('st.session_term_id', $currentSessionTermId)
			->get();


		if ($subjectTeachersData->isNotEmpty()) {
			$subjectIds = $subjectTeachersData->pluck('subject_id')->unique();
			$subjectClassSchoolIds = $subjectTeachersData->pluck('class_school_id')->unique();
			$subjectSessionTermIds = $subjectTeachersData->pluck('session_term_id')->unique();

			$subjectDetails = DB::table('subjects')
				->whereIn('id', $subjectIds)
				->select('id', 'subject_code as subject_teacher_subject_subject_code', 'subject_name as subject_teacher_subject_subject_name')
				->get()
				->keyBy('id');

			$subjectClassSchoolDetails = DB::table('class_schools as cls')
				->join('schools', 'schools.id', '=', 'cls.school_id')
				->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
				->join('class_programmes as cp', 'cd.class_programme_id', '=', 'cp.id')
				->join('classes as c', 'cp.classes_id', '=', 'c.id')
				->join('programmes as p', 'cp.programme_id', '=', 'p.id')
				->whereIn('cls.id', $subjectClassSchoolIds)
				->select(
					'cls.id as class_school_id',
					'schools.school_code as sub_teacher_school_code',
					'cd.name as sub_cd_cd_name',
					'p.name as sub_p_name',
					'p.prog_code as sub_p_prog_code',
					'c.name as sub_c_name'
				)
				->get()
				->keyBy('class_school_id');

			$subjectSessionTermDetails = DB::table('session_terms as st')
				->join('sessions', 'sessions.id', '=', 'st.session_id')
				->join('terms', 'terms.id', '=', 'st.term_id')
				->whereIn('st.id', $subjectSessionTermIds)
				->select('st.id as session_term_id', 'sessions.session_name', 'terms.term_name')
				->get()
				->keyBy('session_term_id');

			$subjectTeachers = $subjectTeachersData->map(function ($st) use ($subjectDetails, $subjectClassSchoolDetails, $subjectSessionTermDetails) {
				$subDetails = $subjectDetails->get($st->subject_id);
				if ($subDetails) {
					$st->subject_teacher_subject_subject_code = $subDetails->subject_teacher_subject_subject_code;
					$st->subject_teacher_subject_subject_name = $subDetails->subject_teacher_subject_subject_name;
				}

				$clsDetails = $subjectClassSchoolDetails->get($st->class_school_id);
				if ($clsDetails) {
					$st->sub_teacher_school_code = $clsDetails->sub_teacher_school_code;
					$st->sub_cd_cd_name = $clsDetails->sub_cd_cd_name;
					$st->sub_p_name = $clsDetails->sub_p_name;
					$st->sub_p_prog_code = $clsDetails->sub_p_prog_code;
					$st->sub_c_name = $clsDetails->sub_c_name;
				}

				$termDetails = $subjectSessionTermDetails->get($st->session_term_id);
				if ($termDetails) {
					$st->sub_teacher_session_name = $termDetails->session_name;
					$st->sub_teacher_term_name = $termDetails->term_name;
				}
				return $st;
			})->groupBy('user_id');
			// Log::info('Subject Teachers', $subjectTeachers->toArray());
		}


		// Step 4: Combine data
		$result = $teachers->map(function ($teacher) use ($teacherSchools, $teacherQualifications, $classTeachers, $subjectTeachers) {
			$userId = $teacher->uu_id;

			// Get the most recent school for agency mapping
			$currentSchool = $teacherSchools->get($userId, collect())->first();

			// Nest the related data. Note: teacher_schools will now only contain the most recent school.
			$teacher->teacher_schools = $teacherSchools->get($userId, collect());
			$teacher->teacher_qualifications = $teacherQualifications->get($userId, collect());
			$teacher->class_teachers = $classTeachers->get($userId, collect());
			$teacher->subject_teachers = $subjectTeachers->get($userId, collect());

			// Set teacher status
			$teacher->teacher_status = match ($teacher->retirement_status) {
				'retired' => 'retired',
				'suspended' => 'suspended',
				'deceased' => 'dead',
				default => 'active'
			};

			// Set agency_id based on the current school
			$teacher->agency_id = null;
			if ($currentSchool) {
				$teacher->school_code = $currentSchool->school_code;
				$teacher->agency_id = match ($currentSchool->school_type_id) {
					1 => 2,
					2, 3, 4 => 1,
					5 => 3,
					default => null
				};
			}

			// Add other top-level keys for consistency
			$teacher->teacher_is_current_school_admin = $teacher->is_school_admin;
			$teacher->teacher_physically_challenge = 'no';
			$teacher->teacher_physical_challenge_id = null;
			$teacher->teacher_retirement_year = null;
			$teacher->state_of_origin_id = null;

			return $teacher;
		});

		// Log::info('Result', $result->toArray());

		return response()->json([
			'data' => $result->values(),
			'status' => true,
			'message' => 'Ogsera teachers only API'
		], 200);
	}

	public function exportTeachersOnlyMigrationProgress(Request $request)
	{
		try {
			$migratedUserIds = $request->migrated;

			if (!is_array($migratedUserIds) || empty($migratedUserIds)) {
				return response()->json(['error' => 'Invalid or empty input, "migrated" should be an array of user IDs.'], 400);
			}

			DB::table('teachers')->whereIn('user_id', $migratedUserIds)->update(['is_migrated' => 'yes']);

			return response()->json(['status' => true, 'message' => 'Teachers migrated successfully.'], 200);
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}

	public function populateProsedClass(Request $request)
	{
		DB::table('transfer_placements as tsp')
			->where([
				'admission_session_id' => 11,
				'classes_id' => 11,
				'status' => 'approved',
			])
			->whereNull('proposed_class_id')
			->orderBy('tsp.id')
			->chunk(500, function ($records) {

				foreach ($records as $record) {

					$class_school = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
						->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
						->select('class_schools.id')
						->where([
							'cp.classes_id' => $record->classes_id,
							'cp.programme_id' => 4,
							'class_schools.school_id' => $record->school_id,
						])
						->first();

					if (!$class_school) {
						continue;
					}

					DB::table('transfer_placements')
						->where('id', $record->id)
						->update([
							'proposed_class_id' => $class_school->id,
						]);
				}
			});

		return 'update completed';
	}


	public function getPaginatedSessionTerm(Request $request)
	{
		$session_term = SessionTerm::with(['session', 'term'])
			->orderBy('id', 'asc');

		// check if filters are being selected
		if ($request->has('filters')) {
			if (!is_null($request->input('filters.session_id'))) {
				$session_term->where('session_id', $request->input('filters.session_id'));
			}
		}
		return response()->json(['status' => true, 'data' => $session_term->get()]);
	}
	public function migrate_spa(Request $request)
	{
		$limit = 20;

		$spa = DB::table('teachers as tch')
			->join('schools as sch', 'sch.id', '=', 'tch.school_id')
			->where('is_school_admin', 'yes')
			->where('tch.is_migrated', 'no')
			->select('tch.user_id', 'sch.school_code')
			->limit($limit)
			->get();

		return response()->json([
			'data' => $spa,
			'status' => true,
			'message' => 'Ogsera spa only API'
		], 200);
	}
	public function exportSingleTeacher(Request $request)
	{
		$email = $request->email;
		$schoolCode = $request->school_code;

		// Get the active session/term (needed for class_teachers and subject_teachers)
		$activeSessionTerm = getActiveSessionTerm();

		// 1. Get teacher main record
		$teacher = DB::selectOne("
        SELECT
            u.id AS uu_id,
            u.userid,
            u.user_type_id,
            u.lga_id AS u_lga_RGB_id,
            u.fname,
            u.mname,
            u.lname,
            u.email,
            u.phone,
            u.sex,
            u.dob,
            u.image,
            u.password,
            u.address,
            u.email_verified_at,
            CASE
                WHEN u.religion IS NULL OR u.religion = '' THEN 'Christianity'
                WHEN LOWER(u.religion) = 'islam' THEN 'Islam'
                WHEN LOWER(u.religion) = 'christianity' THEN 'Christianity'
                WHEN LOWER(u.religion) = 'traditional' THEN 'Traditional'
                ELSE 'others'
            END as religion,
            u.created_at,
            NULL as physical_disability,
            NULL as marital_status,
            NULL as genotype,
            NULL as blood_group,
            t.*,
            g.name as grade_name,
            s.name as specialization_name,
            major.subject_code as major_subject_code,
            minor.subject_code as minor_subject_code
        FROM teachers t
        JOIN users u ON u.id = t.user_id
        JOIN schools sch ON sch.id = t.school_id
        LEFT JOIN teachers_grades g ON g.id = t.grade_id
        LEFT JOIN teachers_specializations s ON s.id = t.specialization_id
        LEFT JOIN subjects major ON major.id = t.major_subject_id
        LEFT JOIN subjects minor ON minor.id = t.minor_subject_id
        WHERE u.email = ? AND sch.school_code = ? AND t.is_migrated = 'no' AND sch.is_migrated = 'yes'
        LIMIT 1
    ", [$email, $schoolCode]);
		// , $schoolCode AND sch.school_code = ?

		if (!$teacher) {
			return response()->json([
				'status' => false,
				'message' => 'No teacher found for this email and school code'
			], 404);
		}

		$userId = $teacher->uu_id;

		// 2. Teacher latest school record
		$teacherSchools = DB::select("
        SELECT ts.*, sch.school_code, sch.school_type_id, sess.session_name, trm.term_name
        FROM teacher_schools ts
        JOIN schools sch ON sch.id = ts.school_id
        JOIN session_terms st ON st.id = ts.session_term_id
        JOIN sessions sess ON sess.id = st.session_id
        JOIN terms trm ON trm.id = st.term_id
        WHERE ts.user_id = ?
        ORDER BY ts.id DESC
        LIMIT 1
    ", [$userId]);

		// 3. Teacher qualifications
		$teacherQualifications = DB::select("
        SELECT tq.*, q.name as qualification, q.name as abbreviation
        FROM teacher_qualifications tq
        JOIN qualifications q ON q.id = tq.qualification_id
        WHERE tq.user_id = ?
    ", [$userId]);

		// 4. Class teacher records (active session_term only)
		$classTeachers = DB::select("
        SELECT * FROM class_teachers
        WHERE user_id = ? AND session_term_id = ?
    ", [$userId, $activeSessionTerm->id]);

		// 5. Subject teacher records (active session_term only)
		$subjectTeachers = DB::select("
        SELECT st.*, subj.subject_code, subj.subject_name as subject_name
        FROM subject_teachers st
        JOIN subjects subj ON subj.id = st.subject_id
        WHERE st.user_id = ? AND st.session_term_id = ?
    ", [$userId, $activeSessionTerm->id]);

		// ========== Assemble response ==========

		// Attach related records
		$teacher->teacher_schools = $teacherSchools;
		$teacher->teacher_qualifications = $teacherQualifications;
		$teacher->class_teachers = $classTeachers;
		$teacher->subject_teachers = $subjectTeachers;

		// Teacher status
		$teacher->teacher_status = match ($teacher->retirement_status) {
			'retired' => 'retired',
			'suspended' => 'suspended',
			'deceased' => 'dead',
			default => 'active'
		};

		// Agency from latest school
		$teacher->agency_id = null;
		if ($teacherSchools) {
			$currentSchool = $teacherSchools[0];
			$teacher->school_code = $currentSchool->school_code;
			$teacher->agency_id = match ($currentSchool->school_type_id) {
				1 => 2,
				2, 3, 4 => 1,
				5 => 3,
				default => null
			};
		}

		// Defaults
		$teacher->teacher_is_current_school_admin = $teacher->is_school_admin;
		$teacher->teacher_physically_challenge = 'no';
		$teacher->teacher_physical_challenge_id = null;
		$teacher->teacher_retirement_year = null;
		$teacher->state_of_origin_id = null;

		return response()->json([
			'status' => true,
			'message' => 'Single teacher export (raw SQL)',
			'data' => $teacher
		]);
	}

	public function migrate_spa_migrated(Request $request)
	{
		// Log::info($request);
		$spa = DB::table('teachers as tch')
			->join('schools as sch', 'sch.id', '=', 'tch.school_id')
			->where('is_school_admin', 'yes')
			->whereIn('user_id', $request->user_ids)
			->update([
				'tch.is_migrated' => 'yes'
			]);

		return true;
	}




	public function exportStudentsOnly(Request $request)
	{
		$limit = (int) ($request->limit ?? 500);
		$offset = (int) ($request->offset ?? 0);
		$session_name = $request->session_name;
		$term_name = $request->term_name;
		$school_codes = $request->school_codes;

		$session = Session::where('session_name', $session_name)->first();
		$term = Term::where('term_name', $term_name)->first();
		$session_term = SessionTerm::where('session_id', $session->id)->where('term_id', $term->id)->first();

		$session_term_id = $session_term->id;
		$lga_name = $request->lga_name;

		$students = DB::table('users as u')
			->selectRaw("
        u.*,
        u.id AS std_uuid,
        user_type.user_type_name,
        user_type.id AS user_type_id,
        sch.school_code,
        std.*,
        std.created_at AS std_created_at,
        std.status AS std_status,
        reg.*,
        reg.user_id AS reg_user_id,
        reg.id AS reg_id,
        c.v2_class_id AS v2_class_id,
        p.v2_programme_id AS v2_programme_id,
        cd.name AS cd_name
    ")
			->join('user_types as user_type', 'u.user_type_id', '=', 'user_type.id')
			->join('students as std', 'std.user_id', '=', 'u.id')
			->join('schools as sch', 'sch.id', '=', 'std.school_id')
			->join('state_lgas as st_lga', 'st_lga.id', '=', 'sch.state_lga_id')
			->join('registrations as reg', function ($join) use ($session_term_id) {
				$join->on('reg.user_id', '=', 'u.id')
					->where('reg.session_term_id', '=', $session_term_id);
			})
			->join('class_schools as cls', 'cls.id', '=', 'reg.class_school_id')
			->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', '=', 'cp.programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->where('u.user_type_id', 4)
			->where('reg.is_migrated', 'no')
			->where('st_lga.lganame', $lga_name)
			// ->whereIn('sch.school_code', (array) $school_codes)
			->limit($limit)
			->offset($offset)
			->get();


		return response()->json([
			'data' => $students,
			'status' => true,
			'message' => 'Ogsera students only API'
		], 200);
	}

	public function exportStudentsOnlyMigrationProgress(Request $request)
	{
		try {
			//  dispatch(function() use ($request) {
			$migratedUserIds = $request->migrated;
			Log::info(['migratedIds' => $request->migrated, 'session' => $request->session_name, 'term' => $request->term_name]);
			if ($request->type == 'bece') {
				$admission_id = 35;

				DB::table('new_beces')->whereIn('user_id', $migratedUserIds)
					->where('admission_id', $admission_id)->update(['is_migrated' => 'yes']);
			} else if ($request->type == 'transfer_placement') {
				$admission_session_id = 11;

				DB::table('transfer_placements as placement')
					->join('applicants as applicant', 'applicant.id', 'placement.applicant_id')
					->whereIn('applicant.user_id', $migratedUserIds)
					->where('placement.admission_session_id', $admission_session_id)->update(['placement.is_migrated' => 'yes']);
			} else {
				$session = Session::where('session_name', $request->session_name)->first();
				$term = Term::where('term_name', $request->term_name)->first();
				$session_term = SessionTerm::where('session_id', $session->id)->where('term_id', $term->id)->first();

				$session_term_id = $session_term->id;

				if (!is_array($migratedUserIds) || empty($migratedUserIds)) {
					// Log::error(['error' => 'Invalid or empty input, "migrated" should be an array of user IDs.']);
				}

				DB::table('registrations')->whereIn('user_id', $migratedUserIds)
					->where('session_term_id', $session_term_id)->update(['is_migrated' => 'yes']);
			}
			//  });
		} catch (\Throwable $th) {
			return response()->json(['error' => $th->getMessage()], 500);
		}
	}




	public function exportTerm(Request $request)
	{
		$terms = DB::select("SELECT * FROM terms");
		$weeks = DB::select("SELECT * FROM weeks");
		$sessions = DB::select("SELECT * FROM sessions");

		$session_term_week = DB::select("
								SELECT DISTINCT
									session_terms.id AS session_termId,
									session_terms.session_id,
									session_terms.term_id,
									session_terms.status AS session_terms_status,
									session_term_weeks.week_id,
									session_term_weeks.start_date,
									session_term_weeks.end_date,
									session_term_weeks.status AS session_term_weeks_status,
									sessions.session_name,
									terms.term_name,
									weeks.week_name
								FROM session_terms
								LEFT JOIN session_term_weeks ON session_term_weeks.session_term_id = session_terms.id
								LEFT JOIN sessions ON sessions.id = session_terms.session_id
								LEFT JOIN terms ON terms.id = session_terms.term_id
								LEFT JOIN weeks ON weeks.id = session_term_weeks.week_id
							");


		return response()->json([
			'terms' => $terms,
			'weeks' => $weeks,
			'sessions' => $sessions,
			'session_term_week' => $session_term_week,
		], 200);
	}





	//
	public function updateDataUpdateEmptyName(Request $request)
	{
		try {



			DataUpdaterequest::where('is_updated', 'no')
				->where(function ($query) {
					$query->where('fname', '')
						->orWhereNull('fname');
				})
				->orWhere(function ($query) {
					$query->where('lname', '')
						->orWhereNull('lname');
				})
				->orWhere(function ($query) {
					$query->where('mname', '')
						->orWhereNull('mname');
				})
				->chunk(100, function ($script_qry) {
					foreach ($script_qry as $value) {
						$value->update([
							'fname' => $value->initial_data['userRecords']['fname'],
							'lname' => $value->initial_data['userRecords']['lname'],
							'mname' => $value->initial_data['userRecords']['mname'],
							'is_updated' => 'yes'
						]);
						$user_to_update = User::where('userid', $value->userid)->first();
						if ((is_null($user_to_update->mname) || empty($user_to_update->mname)) ||
							(is_null($user_to_update->fname) || empty($user_to_update->fname)) ||
							(is_null($user_to_update->fname) || empty($user_to_update->lname))
						) {
							$user_to_update->update([
								'fname' => $value->fname,
								'lname' => $value->lname,
								'mname' => $value->mname
							]);
						}
					}
				});

			return 'is_updated';
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}


	public function updateTeacherMigrationSchool()
	{
		try {
			$session_term_id = getActiveSessionTerm()->id;

			$session_term_session_id = getActiveSessionTerm()->session_id;

			TeacherSchool::without('user')->where(['session_term_id' => $session_term_id, 'is_updated' => 'no'])
				->chunk(200, function (Collection $teacher_school) use ($session_term_session_id, $session_term_id) {
					foreach ($teacher_school as $key => $value) {
						$staff_transfer = StaffTransfer::where(['user_id' => $value->user_id, 'session_id' => $session_term_session_id])->first();
						if ($staff_transfer) {
							TeacherSchool::where(['session_term_id' => $session_term_id, 'user_id' => $value->user_id])->update([
								'school_id' => $staff_transfer->new_school,
								'is_updated' => 'yes'
							]);
						}
					}
				});
			dd("Update successful");
		} catch (\Exception $th) {
			return  $th->getMessage();
		}
	}
	public function update_applicant(Request $request)
	{

		$applicant = Applicant::where('id', $request->id)
			->where('form_submit_status', 'completed')
			// ->where('space_deduction_done', 1)
			// ->whereNull('prev_sch_id')
			->first();


		if (is_null($applicant)) {
			return response()->json(['message' => 'Applicant Not Exist'], 500);
		}
		$update_transfer_placement = TransferPlacement::where('applicant_id', $applicant->id)
			->update(['new_learner_id' => null]);


		$user = User::create([
			'fname' => $request->fname,
			'lname' => $request->lname,
			'mname' => $request->mname,
			'password' => bcrypt(12345678),
			'user_type_id' => 4
		]);



		if (!$user) {
			return response()->json(['message' => 'Failed to create User'], 200);
		}

		$applicant->fname = $user->fname;
		$applicant->lname = $user->lname;
		$applicant->mname = $user->mname;
		$applicant->user_id = $user->id;
		$applicant->learner_id = null;

		$applicant->save();

		if ($applicant) {
			return response()->json(['message' => 'updated successfully'], 200);
		}
	}
	public function changeClassScript(Request $request)
	{
		// this query gets all school that has students in KG1
		$schools = DB::select("
            SELECT  DISTINCT(s.id), s.school_code FROM registrations r JOIN schools s  ON r.school_id = s.id
            WHERE  class_school_id  IN (SELECT id FROM `class_schools` WHERE class_description_id IN
            (SELECT id FROM `class_descriptions` WHERE class_programme_id = 2))
            ");
		// return count($schools);

		$data = [];
		foreach ($schools as $key => $value) {
			$class_school = DB::select("
                    SELECT * FROM `class_schools` WHERE class_description_id IN
                    (SELECT id FROM `class_descriptions`
                    WHERE class_programme_id IN (1, 2)) and school_id = $value->id
                    ");
			if (count($class_school) == 2) {
				$data[] = ["school" => $class_school, "count" => count($class_school)];
			}

			// meaning if this school only has kg2 A and does not have KG1
			// if(count($class_school) == 1 and $class_school[0]->class_description_id == 2){

			//     $kg1Sch = null;
			//     $kg2Sch = null;

			//     // we are going to create kg 1 with class Arm of A for the school
			//     $class_desc = ClassSchool::create([
			//         'school_id' => $value->id,
			//         'class_description_id' => 1,
			//         "status"=> "active"
			//     ]);

			//     $kg1Sch = $class_desc;
			//     $kg2Sch = $class_school[0];

			//      DB::select("
			//         UPDATE IGNORE `registrations`  SET class_school_id = $kg1Sch->id where school_id = $value->id and class_school_id = $kg2Sch->id
			//     ");
			//      DB::select("
			//          UPDATE IGNORE `subject_teachers` SET  class_school_id = $kg1Sch->id where class_school_id = $kg2Sch->id
			//     ");
			//     DB::select("
			//          UPDATE IGNORE `class_teachers` SET  class_school_id = $kg1Sch->id where class_school_id = $kg2Sch->id
			//     ");
			//     DB::select("
			//          UPDATE IGNORE `results_publishes` SET  class_programme_id = 1 where class_programme_id = 2 and school_id = $value->id
			//     ");

			//     DB::select("
			//          DELETE FROM `class_schools` where id = $kg2Sch->id and school_id = $value->id
			//     ");
			//     // return [$kg1Sch, $kg2Sch];

			// }
			if (count($class_school) == 3) {

				$kg2ASch = null;
				$kg2BSch = null;
				$kg2CSch = null;

				foreach ($class_school as $csch) {
					if ($csch->class_description_id == 2)
						$kg2ASch = $csch;
					if ($csch->class_description_id == 24)
						$kg2BSch = $csch;
					if ($csch->class_description_id == 46)
						$kg2CSch = $csch;
				}
				return [$kg2ASch, $kg2BSch, $kg2CSch];
				if ($kg2ASch && $kg2BSch && $kg2CSch) {

					// we are going to create kg 1A with class Arm of A for the school
					$kg1A = ClassSchool::create([
						'school_id' => $value->id,
						'class_description_id' => 1,
						"status" => "active"
					]);

					$kg1B = ClassSchool::create([
						'school_id' => $value->id,
						'class_description_id' => 23,
						"status" => "active"
					]);
					$kg1C = ClassSchool::create([
						'school_id' => $value->id,
						'class_description_id' => 45,
						"status" => "active"
					]);

					//
					DB::select("
                                UPDATE IGNORE `registrations`  SET class_school_id = $kg1A->id where school_id = $value->id and class_school_id = $kg2ASch->id
                            ");
					DB::select("
                                UPDATE IGNORE `registrations`  SET class_school_id = $kg1B->id where school_id = $value->id and class_school_id = $kg2BSch->id
                            ");
					DB::select("
                                UPDATE IGNORE `registrations`  SET class_school_id = $kg1C->id where school_id = $value->id and class_school_id = $kg2CSch->id
                            ");
					//

					//
					DB::select("
                                 UPDATE IGNORE `subject_teachers` SET  class_school_id = $kg1A->id where class_school_id = $kg2ASch->id
                            ");
					DB::select("
                                 UPDATE IGNORE `subject_teachers` SET  class_school_id = $kg1B->id where class_school_id = $kg2BSch->id
                            ");
					DB::select("
                                 UPDATE IGNORE `subject_teachers` SET  class_school_id = $kg1C->id where class_school_id = $kg2CSch->id
                            ");
					//

					DB::select("
                                 UPDATE IGNORE `class_teachers` SET  class_school_id = $kg1A->id where class_school_id = $kg2ASch->id
                            ");
					DB::select("
                                 UPDATE IGNORE `class_teachers` SET  class_school_id = $kg1B->id where class_school_id = $kg2BSch->id
                            ");
					DB::select("
                                 UPDATE IGNORE `class_teachers` SET  class_school_id = $kg1C->id where class_school_id = $kg2CSch->id
                            ");

					//
					DB::select("
                                 UPDATE IGNORE `results_publishes` SET  class_programme_id = 1 where class_programme_id = 2 and school_id = $value->id
                            ");
					DB::select("
                                 UPDATE IGNORE `results_publishes` SET  class_programme_id = 23 where class_programme_id = 24 and school_id = $value->id
                            ");
					DB::select("
                                 UPDATE IGNORE `results_publishes` SET  class_programme_id = 45 where class_programme_id = 46 and school_id = $value->id
                            ");
					//
					DB::select("
                                 DELETE FROM `subject_teachers` where class_school_id = $kg2ASch->id
                            ");
					DB::select("
                                 DELETE FROM `subject_teachers` where class_school_id = $kg2BSch->id
                            ");
					DB::select("
                                 DELETE FROM `subject_teachers` where class_school_id = $kg2CSch->id
                            ");
					//

					DB::select("
                                 DELETE FROM `class_teachers` where class_school_id = $kg2ASch->id
                            ");
					DB::select("
                                 DELETE FROM `class_teachers` where class_school_id = $kg2BSch->id
                            ");
					DB::select("
                                 DELETE FROM `class_teachers` where class_school_id = $kg2CSch->id
                            ");
					//


					DB::select("
                                 DELETE FROM `class_schools` where id = $kg2ASch->id and school_id = $value->id
                            ");
					DB::select("
                                 DELETE FROM `class_schools` where id = $kg2BSch->id and school_id = $value->id
                            ");
					DB::select("
                                 DELETE FROM `class_schools` where id = $kg2CSch->id and school_id = $value->id
                            ");

					//   return [$kg2ASch, $kg2BSch];
				}
			}
		}

		return $data;
	}


	public function mapOldBeceToNow()
	{
		$bece = Bece::select('*', 'u.id as user_id', 'bece.id as id')->join('users as u', 'u.userid', 'bece.learner_id')->where('learner_id', 'LIKE', '%______________%')->where('migrated', 'no')->take(10000)->get();
		// return count($bece);
		foreach ($bece as $key => $bec) {
			$bece = new NewBece;
			$bece->id = $bec->id;
			$bece->user_id = $bec->user_id;
			$bece->admission_id = $bec->admission_id;
			$bece->prev_sch_id = $bec->prev_sch_id;
			$bece->applicant_number = $bec->applicant_number;
			$bece->form_submit_status = $bec->form_submit_status;
			$bece->is_paid = $bec->is_paid;
			$bece->is_completed = $bec->is_completed;
			$bece->is_recommended = "recommended";
			$bece->class_school_id = $bec->class_school_id;
			$bece->save();

			DB::statement("INSERT IGNORE INTO new_bece_exam_results
                        (`bece_id`, `admission_id`, `ca_computed`, `subject_id`, `CA1`, `CA2`, `CA3`, `Exam1`, `Exam2`, `created_at`, `updated_at`, `exam_computed`, `total_score`)
                        SELECT
                        '$bece->id', `admission_id`, `ca_computed`, `subject_id`, `CA1`, `CA2`, `CA3`, `Exam1`, `Exam2`, `created_at`, `updated_at`, `exam_computed`, `total_score`
                        FROM bece_exam_results WHERE  bece_id ='$bec->id' ");

			Bece::where('id', $bec->id)->update([
				'migrated' => "yes"
			]);


			// return $bece;
		}
		// return 45678;
		// $bece = Bece::where('learner_id', '!=', "")->chunk(500, function ($beceRecords) {
		//     foreach ($beceRecords as $key => $bec) {
		//         $user = User::where('userid', $bec->learner_id)->first();

		//         $bece = new NewBece;
		//         $bece->id = $bec->id;
		//         $bece->user_id = $user->id;
		//         $bece->admission_id = $bec->admission_id;
		//         $bece->prev_sch_id = $bec->prev_sch_id;
		//         $bece->applicant_number = $bec->applicant_number;
		//         $bece->form_submit_status = $bec->form_submit_status;
		//         $bece->is_paid = $bec->is_paid;
		//         $bece->is_completed = $bec->is_completed;
		//         $bece->is_recommended = "recommended";
		//         $bece->class_school_id = $bec->class_school_id;
		//         $bece->save();

		//         DB::statement("INSERT INTO new_bece_exam_results
		//                     (`bece_id`, `admission_id`, `ca_computed`, `subject_id`, `CA1`, `CA2`, `CA3`, `Exam1`, `Exam2`, `created_at`, `updated_at`, `exam_computed`, `total_score`)
		//                     SELECT
		//                     '{$bece->id}', `admission_id`, `ca_computed`, `subject_id`, `CA1`, `CA2`, `CA3`, `Exam1`, `Exam2`, `created_at`, `updated_at`, `exam_computed`, `total_score`
		//                     FROM bece_exam_results WHERE  bece_id ='$bec->id' ");
		//     }
		// });
		return "Cool";
	}


	public function uploadCsv(Request $request)
	{

		// Update passwords for students
		// User::where('user_type_id', 4) // Assuming 'user_type_id' is the column name
		//     ->update(['password' => bcrypt('12345678')]);

		// // Output a message
		// return  "Passwords updated successfully for students.";
		$data = DB::select("
        SELECT * FROM  students s
        JOIN screening_test_applicants sa ON sa.user_id = s.user_id
        WHERE sa.sch_choice_one = 1889
        AND sa.admission_id = 11
        AND sa.form_submit_status = 'submitted'
        AND sa.form_approve_status = 'approved'
        AND sa.prev_sch_id = 1889
        AND sa.ce_score < 57
        AND sa.user_id IN (SELECT user_id FROM students as st WHERE school_id = 1889)");

		foreach ($data as $d) {

			Student::where('user_id', $d->user_id)
				->delete();
		}
		return view('upload_quota');
	}

	public function uploadCsvFile(Request $request)
	{


		// $validator = Validator::make($request->all(), [
		//     'csv_file' => 'required|mimes:csv,txt|max:2048'
		// ]);

		// if ($validator->fails()) {
		//     return redirect()->route('upload.csv')->withErrors($validator);
		// }

		// $csvFilePath = $request->file('csv_file')->getRealPath();
		//  $csvData = array_map('str_getcsv', file($csvFilePath));
		// foreach($csvData as $data){
		//     $school_id = $this->getSchoolId($data[1]);
		//     try{
		//     if($school_id){
		//         $pry_1 = $data[2];
		//         $pry_2 = $data[3];
		//         $pry_3 = $data[4];
		//         $pry_4 = $data[5];
		//         $pry_5 = $data[6];
		//         $pry_6 = $data[7];

		//         if($request->division == 'pry'){
		//             $class_1 = 5;
		//             $class_2 = 6;
		//             $class_3 = 7;
		//             $class_4 = 8;
		//             $class_5 = 9;
		//             $class_6 = 10;
		//         }else{
		//             $class_1 = 11;
		//             $class_2 = 12;
		//             $class_3 = 13;
		//             $class_4 = 14;
		//             $class_5 = 15;
		//             $class_6 = 16;
		//         }

		//      $data = [
		//             [
		//             'school_id' => $school_id,
		//             'session_id' =>  9,
		//             'class_id' => $class_1,
		//             'quota' => $pry_1,
		//             'space' => $pry_1
		//             ],
		//             [
		//             'school_id' => $school_id,
		//             'session_id' =>  9,
		//             'class_id' => $class_2,
		//             'quota' => $pry_2,
		//             'space' => $pry_2
		//             ],
		//             [
		//             'school_id' => $school_id,
		//             'session_id' =>  9,
		//             'class_id' => $class_3,
		//             'quota' => $pry_3,
		//             'space' => $pry_3
		//             ],
		//             [
		//             'school_id' => $school_id,
		//             'session_id' =>  9,
		//             'class_id' => $class_4,
		//             'quota' => $pry_4,
		//             'space' => $pry_4
		//             ],
		//             [
		//             'school_id' => $school_id,
		//             'session_id' =>  9,
		//             'class_id' => $class_5,
		//             'quota' => $pry_5,
		//             'space' => $pry_5
		//             ],
		//             [
		//             'school_id' => $school_id,
		//             'session_id' =>  9,
		//             'class_id' => $class_6,
		//             'quota' => $pry_6,
		//             'space' => $pry_6
		//             ],

		//         ];
		//   DB::table('school_class_quotas')->insertOrIgnore($data);



		//     }
		//     }catch(\Exception $e){
		//         return $e->getMessage();
		//     }


		// }
		// Process the CSV data as needed
		// For example, you can loop through the rows and perform actions

		return redirect()->route('upload.csv')->with('success', 'CSV file uploaded and processed successfully.');
	}

	function getSchoolId($code)
	{
		$school = School::where('school_code', $code)->first();

		if ($school) {
			return $school->id;
		}
	}

	public function updateStudentBeceRemark(Request $request, $school_code, $admission_id)
	{
		// $school = School::where('school_code', $school_code)->first();
		// if (!$school) {
		//     return response()->json(['message' => 'School Does Not Exist']);
		// }
		$beces = NewBece::where(['schools.state_lga_id' => $school_code, 'admission_id' => $admission_id, 'remarks' => 'pending'])
			->join('users', 'users.id', 'new_beces.user_id')
			->join('schools', 'schools.id', 'new_beces.prev_sch_id')
			->with('results')
			->without('prev_school')
			->select('new_beces.*', 'users.sex as gender', 'users.fname', 'users.lname', 'users.mname', 'users.userid as learner_id')
			->inRandomOrder()->limit(1000)->get();

		if (!$beces) {
			return response()->json(['message' => 'Not Found']);
		}

		//Get BECE Subjects
		$bece_subjects = Subject::select('id', 'subject_code', 'subject_name')->where('division_id', 4)->get();
		$reg = [];

		foreach ($beces as $reg_key => $registration) {

			$reg[$reg_key]['id'] =  $registration->id;
			$reg[$reg_key]['applicant_no'] = $registration->applicant_number;
			$reg[$reg_key]['learner_id'] = $registration->learner_id;
			$reg[$reg_key]['fname'] = $registration->fname;
			$reg[$reg_key]['lname'] = $registration->lname;
			$reg[$reg_key]['mname'] = $registration->mname;
			$reg[$reg_key]['gender'] = $registration->gender;
			$reg[$reg_key]['subjects_taken'] = $registration->results_count;

			$result = [];
			foreach ($registration->results as $bece_subj_reg) {

				if (count($registration->results) > 0 && $bece_subj_reg->total_score) {
					$result['score'][] = array(
						'subject_code' => getSubjectCode($bece_subjects, $bece_subj_reg->subject_id),
						'bece_result_id' =>  $bece_subj_reg->id,
						'ca_computed' =>  $bece_subj_reg->ca_computed,
						'ca1' => $bece_subj_reg->CA1,
						'ca2' =>  $bece_subj_reg->CA2,
						'ca3' =>  $bece_subj_reg->CA3,
						'exam1' =>  $bece_subj_reg->Exam1,
						'exam2' =>  $bece_subj_reg->Exam2,
						'exam_computed' =>  $bece_subj_reg->exam_computed,
						'total_score' =>  $bece_subj_reg->total_score,
						'grade' =>  $bece_subj_reg->total_score ? getBeceGrade($bece_subj_reg->total_score, $registration->admission_id, 'grade') : '-'
					);
				}
			}

			if (count($result)) {
				$remark = getBeceRemarks($result);
				NewBece::where('applicant_number', $registration->applicant_number)->update([
					'remarks' => $remark
				]);
			}
		}

		return 'done';
	}


	public function reverseStudentToInitialClass(Request $request, $school_code)
	{
		$school = School::where('school_code', $school_code)->first();
		if (!$school) {
			return response()->json(['message' => 'School Does Not Exist']);
		}

		$registration = Registration::where([
			'school_id' => $school->id,
			'session_term_id' => 24,
			'promotion_recommendation' => 'not promoted'
		])->get();

		foreach ($registration as $key => $value) {
			// check if the person have registration for the new term
			$newReg = Registration::where([
				'user_id' => $value->user_id,
				'school_id' => $school->id,
				'session_term_id' => 25
			])->first();

			if (!empty($newReg)) {
				$newReg->class_school_id = $value->class_school_id;
				$newReg->save();
			}
		}

		return "done";
	}


	public function updateNormalPlacementAdmission($lin)
	{
		$user = User::where('userid', $lin)->first();
		if (empty($user)) {
			return response()->json(['message' => "Student does not exist"], 500);
		}

		$std = ScreeningTestApplicantPlacement::where('user_id', $user->id)->first();

		if (empty($std)) {
			return response()->json(['message' => "Student does not have applicants record"], 500);
		}

		$std->admission_id = 12;

		$std->save();

		return  response()->json(['status' => "Operation Successful"], 200);
	}

	public function updateSchoolPlacedAndAdmittedSchoolId($school_code, $lin)
	{
		$school = School::where('school_code', $school_code)->first();
		if (!$school) {
			return response()->json(['message' => 'School Does Not Exist']);
		}
		$user = User::where('userid', $lin)->where('user_type_id', 4)->first();
		if (!$user) {
			return response()->json(['message' => 'Student Does Not Exist']);
		}
		$screeningTest = ScreeningTestApplicant::leftJoin('screening_test_applicant_placements', function ($query) {
			$query->on('screening_test_applicants.user_id', 'screening_test_applicant_placements.user_id')
				->on('screening_test_applicants.admission_id', 'screening_test_applicant_placements.admission_id');
		})->where([
			'screening_test_applicants.admission_id' => 20,
			'screening_test_applicants.user_id' => $user->id
		])->select('screening_test_applicants.*', 'screening_test_applicant_placements.id as stap_id', 'screening_test_applicant_placements.class_school_id')->first();
		if (empty($screeningTest)) {
			return response()->json(['message' => 'Student Does Not take Screening test']);
		}

		if (is_null($screeningTest->stap_id)) {
			ScreeningTestApplicantPlacement::updateOrCreate([
				'user_id' => $user->id,
				'admission_id' => 20,
				'prev_school_id' => $screeningTest->prev_sch_id,
				'school_placed' => $school->id,
			]);
		}


		if (!is_null($screeningTest->class_school_id)) {

			$reg = Registration::where(['session_term_id' => getActiveSessionTerm()->id, "user_id" =>  $user->id])->first();
			if (!empty($reg)) {
				try {
					CourseRegistration::where('registration_id', $reg->id)->delete();
					Attendance::where('registration_id', $reg->id)->delete();
					$reg->delete();
				} catch (\Exception $e) {
					return $e->getMessage();
				}
			}


			// return response()->json(['message' => 'Student Already Placed to a school Contact your school manager 🤣']);
		}



		$screeningTest = ScreeningTestApplicant::join('screening_test_applicant_placements', function ($query) {
			$query->on('screening_test_applicants.user_id', 'screening_test_applicant_placements.user_id')
				->on('screening_test_applicants.admission_id', 'screening_test_applicant_placements.admission_id');
		})->where([
			'screening_test_applicants.admission_id' => 20,
			'screening_test_applicants.user_id' => $user->id
		])->update([
			'screening_test_applicant_placements.school_placed' => $school->id,
			'screening_test_applicant_placements.class_school_id' => null,
			'screening_test_applicants.admitted_school_id' => $school->id
		]);

		return "done";
	}

	public function viewScrooltest()
	{
		return Inertia::render('TestScroll/Index');
	}

	public function getDataFromBack()
	{
		return NewBece::where(['admission_id' => 1, 'prev_sch_id' => 632])->paginate(50);
	}
	public function moveTeachUsersToUsersTable()
	{

		$error_data = [];
		$teachUsers = DB::table('employed_subeb_teach')->whereNull('converted_dob')->inRandomOrder()->get();
		foreach ($teachUsers as $teachUser) {
			// Update the 'users' table based on 'teach_previous_data'
			$user = User::where('userid', $teachUser->userid)->first();

			if (empty($user)) {
				if (!User::where('phone', $teachUser->userid)->first()) {
					$user = User::create([
						'fname' => $teachUser->fname,
						'userid' => $teachUser->userid,
						'lname' => $teachUser->lname,
						'mname' => $teachUser->mname,
						'phone' => '0' . $teachUser->phone,
						'lga_id' => $teachUser->state_lga_id ?? null,
						'password' => Hash::make(12345678),
						'user_type_id' => 7,
						'email_verified_at' => Carbon::now()
					]);
				}
			}
			$roles = Role::where('name', 'ogun_teach')->first();
			$record = DB::select("SELECT * FROM `model_has_roles` where model_id = '$user->id' and role_id = $roles->id");
			if (empty($record))
				$user->roles()->attach($roles);

			DB::table('employed_subeb_teach')->where('id', $teachUser->id)->update([
				'converted_dob' => ($user->user_type_id != 7) ? 2 : 1
			]);
		}

		return $error_data;
	}

	public function downloadTeachApplicants()
	{
		$users = User::without('teacher')->with('teach_qualification')
			->join('model_has_roles', 'model_has_roles.model_id', 'users.id')
			->where('model_has_roles.role_id', '28')
			->whereNotNull('userid')
			->whereNotNull('sex')
			->whereNull('updated_teach')
			->whereHas('teach_qualification', function ($q) {
				$q->where('profile_complete', 'true')->where('is_enrolled', 'false');
			})
			->whereHas('ogun_teaches')
			->limit(10000)->get();

		$csvFileName = 'users_data.csv';
		$csvHeaders = [
			'OG Number',
			'Fullname',
			'Email',
			'Gender',
			'Category Choice',
			'lga',
			'Minor Subject',
			'Major Subject',
			'Years of Experience',
			'Sch_attended_1',
			'Qualification_1',
			'Subject_1',
			'Sch_attended_2',
			'Qualification_2',
			'Subject_2',
			'Sch_attended_3',
			'Qualification_3',
			'Subject_3'
		];

		$subjects = Subject::select('id', 'subject_code', 'subject_name')->get();
		// Open a file stream for writing
		$file = fopen(storage_path("app/$csvFileName"), 'w');

		// Write the headers to the CSV file
		fputcsv($file, $csvHeaders);

		// Write each user's data to the CSV file
		foreach ($users as $user) {
			$temp_arr = [];
			foreach ($user->ogun_teaches as $key => $value) {
				if ($value->education_level == 'Tetiary Institution') {
					$temp_arr[] = $value->school_name;
					$temp_arr[] = $value->qualification;
					$temp_arr[] = $value->specialization;
				}
			}
			fputcsv($file, [
				$user->userid,
				$user->lname . ' ' . $user->fname . ' ' . $user->mname,
				$user->email,
				$user->sex,
				$user->teach_qualification->category_choice ?? null,
				$user->lga->lganame ?? null,
				getSubjectName($subjects, $user->teach_qualification->major_subject_id),
				getSubjectName($subjects, $user->teach_qualification->minor_subject_id),
				$user->teach_qualification->years_of_experience ?? null,
				...$temp_arr
			]);

			DB::table('users')
				->where('userid', $user->userid)
				->update(['updated_teach' => 1]);
		}
		// Close the file stream
		fclose($file);

		// Return the CSV file as a downloadable response
		return response()->download(storage_path("app/$csvFileName"))
			->deleteFileAfterSend(true);
	}

	public function getTransferPlacementForJs1(Request $request, $admission_id = 42, $admission_session_id = 11)
	{
		$data = DB::select("
				SELECT
					ap.*,
					tp.is_migrated,
					c.v2_class_id,
					p.v2_programme_id,
					sch.school_code,
					cd.name as cd_name
				FROM applicants ap
				INNER JOIN transfer_placements tp
					ON tp.applicant_id = ap.id
				INNER JOIN schools sch
					ON sch.id = ap.admitted_school_id
				INNER JOIN class_schools cls
					ON cls.school_id = sch.id
				INNER JOIN class_descriptions cd
					ON cd.id = cls.class_description_id
				INNER JOIN class_programmes cp
					ON cp.id = cd.class_programme_id
				INNER JOIN classes c
					ON c.id = cp.classes_id
				INNER JOIN programmes p
					ON p.id = cp.programme_id
				INNER JOIN users u
					ON u.id = ap.user_id
				WHERE ap.admission_id = ?
				AND tp.admission_session_id = ?
				AND tp.status = 'approved'
				AND c.id = 11
				AND p.id = 4
				AND tp.is_migrated = 'no'
				GROUP BY
					ap.id,
					ap.user_id,
					ap.admission_id,
					ap.admitted_school_id,
					tp.is_migrated
		", [$admission_id, $admission_session_id]);

		if (!$data) {
			return response()->json(['error' => 'No data found'], 404);
		}
		$datas = collect($data);

		$datas->chunk(10)->each(function ($chunk) {
			foreach ($chunk as $student) {
				$this->sendDataToV2($student);
			}
		});
	}

	public function sendDataToV2($student)
	{
		$url = config('services.V2_BASE_URL') . 'ogsera/import/js1-transfer-placement';

		$httpResponse = Http::post($url, ['data' => $student]);

		Log::info($httpResponse->json());

		$response = $httpResponse->json();

		if ($response && isset($response['data'])) {

			Log::info(['entered' => $response['data']]);

			DB::update("
            UPDATE transfer_placements tp
            JOIN applicants ap ON ap.id = tp.applicant_id
            SET tp.is_migrated = 'yes'
            WHERE ap.id = ?
              AND ap.admitted_school_id = ?
              AND ap.user_id = ?
              AND ap.admission_id = ?
        ", [
				$response['data']['id'],
				$response['data']['admitted_school_id'],
				$response['data']['user_id'],
				$response['data']['admission_id']
			]);
		}

		// Log the array directly
		Log::info($response);
	}


	public function getCurrentLeanerClass(Request $request)
	{
		$school = School::where('school_code', $request->school_code)->first();

		if (!$school) {
			return response()->json(['error' => 'School not found'], 404);
		}

		$learnerId = $request->learnerId;


		$data = DB::table('users as u')
			->select(
				'u.id as std_uuid',
				'c.v2_class_id',
				'p.v2_programme_id',
				'cd.name as cd_name',
				'std.created_at AS std_created_at'
			)
			->join('students as std', function ($join) use ($school) {
				$join->on('std.user_id', '=', 'u.id')
					->where('std.school_id', $school->id);
			})
			->join('registrations as reg', function ($join) use ($request) {
				$join->on('reg.user_id', '=', 'u.id');
			})
			->join('session_terms as sess_term', 'sess_term.id', '=', 'reg.session_term_id')
			->join('sessions as sess', 'sess.id', '=', 'sess_term.session_id')
			->join('terms as term', 'term.id', '=', 'sess_term.term_id')
			->join('class_schools as cls', 'cls.id', '=', 'reg.class_school_id')
			->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', '=', 'cp.programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->where('u.user_type_id', 4)
			->where('sess_term.v2_session_term_id', $request->session_term_id)
			->where('u.userid', $learnerId)

			->first();

		if (!$data) {
			return response()->json(['error' => 'Learner registration not found'], 404);
		}

		return response()->json($data);
	}

	public function searchLearner(Request $request)
	{
		// return $request->all();
		$school = School::select('id')->where("school_code", $request->school_code)->first();

		if (!$school) {
			return response()->json(['error' => 'School not found'], 404);
		}

		$learnerId = $request->learnerId;
		$school_id = $school->id;


		$latestRegistration = DB::table('registrations as reg')
			->join('session_terms as st', 'st.id', '=', 'reg.session_term_id')
			->join('sessions as s', 's.id', '=', 'st.session_id')
			->where('reg.user_id', function ($q) use ($learnerId) {
				$q->select('id')->from('users')->where('userid', $learnerId);
			})
			->where('reg.is_migrated', 'no')
			->where('s.session_name', $request->session_name)
			->orderBy('reg.id', 'DESC')
			->select('reg.id')
			->first();

		if (!$latestRegistration) {
			return response()->json(['error' => 'No registration found for this session'], 404);
		}


		$data = DB::table('users as u')
			->selectRaw("
            u.userid, u.id AS std_uuid, u.fname, u.lname, u.mname, u.email, u.phone, u.sex, u.dob, u.image, u.address,
            u.lga_id, u.password, u.religion, u.created_at,
            std.created_at AS std_created_at,
            std.status AS std_status, std.birth_cert_no, std.lga_of_birth_id, std.physically_challenged,
            std.challenges_value,
            c.v2_class_id, p.v2_programme_id,
            sess.v2_session_id, sess.session_name,
            term.term_name,
            sess_term.v2_session_term_id,
            cd.name AS cd_name,
            sch.school_name AS school_name,
            sch.school_code AS school_code,
            sch.school_logo AS school_logo,
            reg.user_id AS reg_user_id, reg.id AS reg_id
        ")
			->where('u.userid', $learnerId)
			->join('students as std', function ($join) use ($school_id) {
				$join->on('std.user_id', '=', 'u.id')
					->where('std.school_id', '=', $school_id);
			})
			->join('registrations as reg', function ($join) use ($latestRegistration) {
				$join->on('reg.user_id', '=', 'u.id')
					->where('reg.id', '=', $latestRegistration->id);
			})
			->join('session_terms as sess_term', 'sess_term.id', '=', 'reg.session_term_id')
			->join('sessions as sess', 'sess.id', '=', 'sess_term.session_id')
			->join('terms as term', 'term.id', '=', 'sess_term.term_id')
			->join('class_schools as cls', 'cls.id', '=', 'reg.class_school_id')
			->join('schools as sch', 'sch.id', '=', 'cls.school_id')
			->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', '=', 'cp.programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->where('u.user_type_id', 4)
			->first();

		return response()->json(['data' => $data], 200);
	}

	// public function searchLearner(Request $request)
	// {
	// 	$school = School::select('id')->where("school_code", $request->school_code)->first();

	// 	if (!$school) {
	// 		return response()->json(['error' => 'School not found'], 404);
	// 	}

	// 	$session_term_id = DB::table('session_terms')
	// 		->join('sessions as ss', 'ss.id', '=', 'session_terms.session_id')
	// 		->join('terms as term', 'term.id', '=', 'session_terms.term_id')
	// 		->where('ss.session_name', $request->session_name)
	// 		->where('term.term_name', $request->term_name)
	// 		->value('session_terms.id');

	// 	$session_term_id = $session_term_id ?: 32;
	// 	$learnerId = $request->learnerId;
	// 	$school_id = $school->id;
	// 	$data = DB::table('users as u')
	// 		->selectRaw("
	// 						u.userid, u.id AS std_uuid, u.fname, u.lname, u.mname, u.email, u.phone, u.sex, u.dob, u.image, u.address,
	// 						u.lga_id, u.password, u.religion, u.created_at,std.created_at AS std_created_at,
	// 						std.status AS std_status, std.birth_cert_no, std.lga_of_birth_id, std.physically_challenged, std.challenges_value,
	// 						c.v2_class_id AS v2_class_id, p.v2_programme_id AS v2_programme_id, sess.v2_session_id, sess.session_name,
	// 						term.term_name, sess_term.v2_session_term_id, v2_session_term_id, cd.name AS cd_name,
	// 						reg.user_id AS reg_user_id, reg.id AS reg_id
	// 					")->where('u.userid', $learnerId)
	// 		->join('students as std', function ($join) use ($school_id) {
	// 			$join->on('std.user_id', '=', 'u.id')
	// 				->where('std.school_id', '=', $school_id);
	// 		})
	// 		->join('registrations as reg', function ($join) use ($session_term_id) {
	// 			$join->on('reg.user_id', '=', 'u.id')
	// 				->where('reg.session_term_id', '=', $session_term_id);
	// 		})
	// 		->join('session_terms as sess_term', 'sess_term.id', 'reg.session_term_id')
	// 		->join('sessions as sess', 'sess.id', 'sess_term.session_id')
	// 		->join('terms as term', 'term.id', 'sess_term.term_id')
	// 		->join('class_schools as cls', 'cls.id', '=', 'reg.class_school_id')
	// 		->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
	// 		->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
	// 		->join('programmes as p', 'p.id', '=', 'cp.programme_id')
	// 		->join('classes as c', 'c.id', '=', 'cp.classes_id')
	// 		->where('reg.is_migrated', 'no')
	// 		->where('u.user_type_id', 4)
	// 		->first();

	// 	return response()->json(['data' => $data], 200);
	// }


	public function exportStudentsBySchoolLearnerID(Request $request)
	{
		// return [$request->learnerId];
		$school = School::select('id')->where("school_code", $request->school_code)->first();
		// return $school;
		$learnerId = $request->learnerId;
		if (!$school) {
			return response()->json(['error' => 'School not found'], 404);
		}


		$latestRegistration = DB::table('registrations as reg')
			->join('session_terms as st', 'st.id', '=', 'reg.session_term_id')
			->join('sessions as s', 's.id', '=', 'st.session_id')
			->where('reg.user_id', function ($q) use ($learnerId) {
				$q->select('id')->from('users')->where('userid', $learnerId);
			})
			->where('reg.is_migrated', 'no')
			->where('s.session_name', $request->session_name)
			->orderBy('reg.id', 'DESC')
			->select('reg.id')
			->first();

		$data = $this->getStudentsBySchoolAndLearnerId(
			$school->id,
			$request->learnerId,
			$latestRegistration->id
		);

		return response()->json(['data' => $data], 200);
	}


	public function getStudentsBySchoolAndLearnerId($school_id, $learnerId, $reg_id)
	{
		$students = DB::table('users as u')
			->selectRaw("
							u.userid, u.id AS std_uuid, u.fname, u.lname, u.mname, u.email, u.phone, u.sex, u.dob, u.image, u.address,
							u.lga_id, u.password, u.religion, u.created_at,std.created_at AS std_created_at,
							std.status AS std_status, std.birth_cert_no, std.lga_of_birth_id, std.physically_challenged, std.challenges_value,
							c.v2_class_id AS v2_class_id, p.v2_programme_id AS v2_programme_id, sess.v2_session_id, sess.session_name,
							term.term_name, sess_term.v2_session_term_id, v2_session_term_id, cd.name AS cd_name,
							reg.user_id AS reg_user_id, reg.id AS reg_id
						")->where('u.userid', $learnerId)
			->join('students as std', function ($join) use ($school_id) {
				$join->on('std.user_id', '=', 'u.id')
					->where('std.school_id', '=', $school_id);
			})
			->join('registrations as reg', function ($join) use ($reg_id) {
				$join->on('reg.user_id', '=', 'u.id')
					->where('reg.id', '=', $reg_id);
			})
			->join('session_terms as sess_term', 'sess_term.id', 'reg.session_term_id')
			->join('sessions as sess', 'sess.id', 'sess_term.session_id')
			->join('terms as term', 'term.id', 'sess_term.term_id')
			->join('class_schools as cls', 'cls.id', '=', 'reg.class_school_id')
			->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', '=', 'cp.programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->where('reg.is_migrated', 'no')
			->where('u.user_type_id', 4)
			->first();
		return  $students;
	}
	public function exportStudentsBySchool($school_code = null, $session_term_id = null)
	{
		$schools = School::select('id');

		$sessterm = 32;

		if ($session_term_id) {
			$sessterm = $session_term_id;
		}

		if ($school_code != 'null') {
			$schools->where("school_code", $school_code);
		}

		$schools = $schools->get();

		$schools->chunk(50)->each(function ($chunk) use ($sessterm) {
			// 			dispatch(function () use ($chunk, $sessterm) {
			foreach ($chunk as $school) {
				$students = $this->getStudentsBySchool($school->id, $sessterm);
				if (count($students) == 0) {
					Log::info("No more record for this school: {$school->id}");
				}
				dispatch(new ExportV2StudentJob($students));
			}
			// 			});
		});
	}

	public function getStudentsBySchool($school_id, $session_term_id)
	{

		$students = DB::table('users as u')
			->selectRaw("
							u.userid, u.id AS std_uuid, u.fname, u.lname, u.mname, u.email, u.phone, u.sex, u.dob, u.image, u.address,
							u.lga_id, u.password, u.religion, u.created_at, sch.school_code, std.created_at AS std_created_at,
							std.status AS std_status, std.birth_cert_no, std.lga_of_birth_id, std.physically_challenged, std.challenges_value,
							c.v2_class_id AS v2_class_id, p.v2_programme_id AS v2_programme_id, sess.v2_session_id, sess.session_name,
							term.term_name, sess_term.v2_session_term_id, v2_session_term_id, cd.name AS cd_name,
							reg.user_id AS reg_user_id, reg.id AS reg_id
						")
			// ->join('user_types as user_type', 'u.user_type_id', '=', 'user_type.id')
			->join('students as std', 'std.user_id', '=', 'u.id')
			->join('schools as sch', 'sch.id', '=', 'std.school_id')
			// ->join('state_lgas as st_lga', 'st_lga.id', '=', 'sch.state_lga_id')
			->join('registrations as reg', function ($join) use ($session_term_id) {
				$join->on('reg.user_id', '=', 'u.id')
					->where('reg.session_term_id', '=', $session_term_id);
			})
			->join('session_terms as sess_term', 'sess_term.id', 'reg.session_term_id')
			->join('sessions as sess', 'sess.id', 'sess_term.session_id')
			->join('terms as term', 'term.id', 'sess_term.term_id')
			->join('class_schools as cls', 'cls.id', '=', 'reg.class_school_id')
			->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', '=', 'cp.programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->where('u.user_type_id', 4)
			->where('reg.is_migrated', 'no')
			->where('std.school_id', $school_id)
			->get();


		return $students;
	}
	// migrate to active term
	public function exportStudentsBySchoolToTerm($school_code = null, $session_term_id = null)
	{
		$schools = School::select('id');

		$sessterm = 33;

		if ($session_term_id) {
			$sessterm = intVal($session_term_id);
		}

		if ($school_code != 'null') {
			$schools->where("school_code", $school_code);
		}

		$schools = $schools->get();

		$schools->chunk(50)->each(function ($chunk) use ($sessterm) {
			// 			dispatch(function () use ($chunk, $sessterm) {
			foreach ($chunk as $school) {
				$students = $this->getStudentsBySchoolToActiveTerm($school->id, $sessterm);
				if (count($students) == 0) {
					// Log::info("No more record for this school: {$school->id}");
				}
				dispatch(new ExportV2StudentToCurrentTerm($students));
			}
			// 			});
		});
	}
	public function getStudentsBySchoolToActiveTerm($school_id, $session_term_id)
	{
		$students = DB::table('registrations as reg')
			->join('students as std', 'std.user_id', '=', 'reg.user_id')
			->join('users as u', 'u.id', 'reg.user_id')
			->join('schools as sch', 'sch.id', '=', 'std.school_id')
			->join('session_terms as sess_term', 'sess_term.id', 'reg.session_term_id')
			->join('sessions as sess', 'sess.id', 'sess_term.session_id')
			->join('terms as term', 'term.id', 'sess_term.term_id')
			->join('class_schools as cls', 'cls.id', '=', 'reg.class_school_id')
			->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', '=', 'cp.programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->selectRaw("
						sch.school_code,c.v2_class_id AS v2_class_id, p.v2_programme_id AS v2_programme_id, sess.v2_session_id, sess.session_name,
						term.term_name, sess_term.v2_session_term_id, v2_session_term_id, cd.name AS cd_name,
						reg.user_id AS reg_user_id, reg.id AS reg_id
						")
			->where('reg.session_term_id', $session_term_id)
			->where('u.user_type_id', 4)
			->where('reg.is_migrated', 'no')
			->where('std.school_id', $school_id)
			->get();


		return $students;
	}

	public function exportLessonNote()
	{
		$datas = DB::table('lesson_notes as ln')
			->join('scheme_of_works as schm', 'schm.id', 'ln.scheme_of_work_id')
			->selectRaw("
					schm.subtopic,
					schm.topic_reference_id,
					ln.content
					")
			->where('ln.is_migrated', 'no')
			->whereNotNull('schm.subtopic')
			->get();
		dispatch(new LessonNoteJob($datas));
	}


	public function exportStudentsByAdmission($school_code = null, $type)
	{
		$sessterm = 33;
		$school_id = null;

		// if ($session_term_id) {
		// 	$sessterm = intVal($session_term_id);
		// }

		if ($school_code != 'null') {
			$school = School::where("school_code", $school_code)->select('id')->first();
			$school_id = $school->id;
		}

		$students = $this->getStudentsByAdmission($type, $school_id);
		if (count($students) == 0) {
			Log::info("No more record for this admission: {$type}");
		}
		dispatch(new ExportV2StudentJob($students, $type));
		// dispatch(new ExportV2StudentToCurrentTerm($students, $type));
	}

	public function getStudentsByAdmission($type, $school_id = null)
	{
		if ($type == 'bece') {
			$students = DB::table('new_beces as bece')
				->join('users as u', 'u.id', 'bece.user_id')
				->join('students as std', 'std.user_id', '=', 'u.id')
				->join('schools as sch', 'sch.id', '=', 'bece.admitted_school_id')
				->join('class_schools as cls', 'cls.id', '=', 'bece.class_school_id')
				->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
				->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
				->join('programmes as p', 'p.id', '=', 'cp.programme_id')
				->join('classes as c', 'c.id', '=', 'cp.classes_id')
				->selectRaw("
										u.userid, u.id AS std_uuid, u.fname, u.lname, u.mname, u.email, u.phone, u.sex, u.dob, u.image, u.address,
										u.lga_id, u.password, u.religion, u.created_at, std.created_at AS std_created_at,
										std.status AS std_status, std.birth_cert_no, std.lga_of_birth_id, std.physically_challenged, std.challenges_value,
										sch.school_code,c.v2_class_id AS v2_class_id, p.v2_programme_id AS v2_programme_id, cd.name AS cd_name,
										bece.user_id AS reg_user_id, bece.id AS reg_id
										")
				->where(['bece.admission_id' => 35, 'bece.is_migrated' => 'no'])
				->whereNotNull('bece.admitted_school_id')
				->whereNotNull('bece.class_school_id');
			if ($school_id) {
				$students->where('bece.admitted_school_id', $school_id);
			};
		}
		if ($type == 'transfer_placement') {
			$students = DB::table('transfer_placements as placement')
				->join('applicants as applicant', 'applicant.id', 'placement.applicant_id')
				->join('users as u', 'u.id', 'applicant.user_id')
				->join('students as std', 'std.user_id', '=', 'u.id')
				->join('schools as sch', 'sch.id', '=', 'applicant.admitted_school_id')
				->join('class_schools as cls', 'cls.id', '=', 'placement.proposed_class_id')
				->join('class_descriptions as cd', 'cd.id', '=', 'cls.class_description_id')
				->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
				->join('programmes as p', 'p.id', '=', 'cp.programme_id')
				->join('classes as c', 'c.id', '=', 'cp.classes_id')
				->selectRaw("
										u.userid, u.id AS std_uuid, u.fname, u.lname, u.mname, u.email, u.phone, u.sex, u.dob, u.image, u.address,
										u.lga_id, u.password, u.religion, u.created_at, std.created_at AS std_created_at,
										std.status AS std_status, std.birth_cert_no, std.lga_of_birth_id, std.physically_challenged, std.challenges_value,
										sch.school_code,c.v2_class_id AS v2_class_id, p.v2_programme_id AS v2_programme_id, cd.name AS cd_name,
										applicant.user_id AS reg_user_id, placement.id AS reg_id
										")
				->where(['placement.admission_session_id' => 11, 'placement.is_migrated' => 'no', 'placement.status' => 'approved'])
				->whereNotNull('placement.proposed_class_id');
			// ->whereNotNull('bece.class_school_id');
			if ($school_id) {
				$students->where('applicant.admitted_school_id', $school_id);
			};
		}
		return $students->get();
	}

public function exportTeacherSchoolAdminData(Request $request)
{
    try {
        // Generate unique job ID
        $jobId = uniqid('export_', true);

        // Dispatch the job
        \App\Jobs\ExportTeacherSchoolAdminDataJob::dispatch($jobId);

        return response()->json([
            'status' => true,
            'message' => 'Export job initiated successfully',
            'job_id' => $jobId,
            'check_status_url' => url("/api/update_v2/exportTeacherSchoolAdminData/status/{$jobId}")
        ], 202);
    } catch (\Throwable $th) {
        return response()->json([
            'status' => false,
            'error' => $th->getMessage()
        ], 500);
    }
}

public function getExportStatus(Request $request, $jobId)
{
    try {
        $status = Cache::get("export_job_{$jobId}_status", 'not_found');

        if ($status === 'not_found') {
            return response()->json([
                'status' => false,
                'message' => 'Job not found or expired'
            ], 404);
        }

        if ($status === 'processing') {
            return response()->json([
                'status' => 'processing',
                'message' => 'Export job is still processing',
                'job_id' => $jobId
            ], 202);
        }

        if ($status === 'failed') {
            $data = Cache::get("export_job_{$jobId}_data", []);
            return response()->json([
                'status' => false,
                'message' => 'Export job failed',
                'error' => $data['error'] ?? 'Unknown error'
            ], 500);
        }

        if ($status === 'completed') {
            $data = Cache::get("export_job_{$jobId}_data", []);

            // Clear the cache after successful retrieval
            Cache::forget("export_job_{$jobId}_status");
            Cache::forget("export_job_{$jobId}_data");

            return response()->json($data, 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Unknown job status'
        ], 500);

    } catch (\Throwable $th) {
        return response()->json([
            'status' => false,
            'error' => $th->getMessage()
        ], 500);
    }
}


}

function getSubjectCode($bece_subjects, $ubject_id)
{
	foreach ($bece_subjects as $sub_key => $bece_subj) {
		if ($ubject_id == $bece_subj->id)
			return $bece_subj->subject_code;
	}
}

function getSubjectName($subjects, $ubject_id)
{
	foreach ($subjects as $sub_key => $bece_subj) {
		if ($ubject_id == $bece_subj->id)
			return $bece_subj->subject_name;
	}
}
