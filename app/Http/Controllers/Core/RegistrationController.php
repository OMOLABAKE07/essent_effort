<?php

namespace App\Http\Controllers\Core;

use Carbon\Carbon;
use App\Models\User;
use Inertia\Inertia;
use App\Models\Classes;
use App\Models\Student;
use App\Models\Subject;
use App\Models\ClassSchool;
use App\Models\SessionTerm;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\MinistryStaff;
use App\Models\ProgrammeSubject;
use App\Models\CourseRegistration;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\Models\Attendance\Attendance;
use App\Models\SchoolProgrammeSubject;
use App\Models\Session;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PDF;


class RegistrationController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		$status = false;
		$ses_term = getActiveSessionTerm();
		$all_session_term = SessionTerm::orderBy('session_id', 'asc')->orderBy('term_id', 'asc')->get()->toArray();
		$cur_index = 0;
		foreach ($all_session_term as $key => $value) {
			if ($value['session_id'] == $ses_term->session_id && $value['term_id'] == $ses_term->term_id) {
				$cur_index = $key;
				break;
			}
		}
		if ($cur_index > 0) {
			$cur_index = $cur_index - 1;
		}

		$prevSesTermDetails = SessionTerm::with('session', 'term')
			->where('id', $all_session_term[$cur_index]['id'])
			->first();

		// Get 50% of student in previous term;
		$prevRegistrations = Registration::where([
			'school_id' => auth()->user()->teacher->school_id,
			'session_term_id' => $prevSesTermDetails->id
		])->count();
		// Get All records of student for current session term;
		$currentRegistration = Registration::where([
			'school_id' => auth()->user()->teacher->school_id,
			'session_term_id' => $ses_term->id
		])->count();
		$fiftyPercentOfRecords = (int)round(($prevRegistrations / 100) * 50);

		if ($fiftyPercentOfRecords > $currentRegistration &&  $ses_term->term_id != 1) {
			$status = true;
		}



		return Inertia::render('Core/Registration/Index', ['migrate' => $status, 'prev_ses_term' => $prevSesTermDetails->id]);
	}

	public function getClassesArm($class_id, $school_id)
	{
		$class_arm = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', 'cp.programme_id')
			->join('classes as cl', 'cp.classes_id', 'cl.id')
			->select('p.name as progname', 'p.prog_code as p_code', 'class_schools.id as class_school_id', 'class_schools.id', 'cd.name as class_desc_name', 'cd.id as class_desc_id', 'cl.name')
			->where(
				[
					'school_id' => $school_id,
					'cl.id' => $class_id,
				]
			)->get();
		return response()->json($class_arm);
	}

	public function ChangeClassArm(Request $request)
	{
		$session_term =  SessionTerm::where(['session_id' => $request->session_id, 'term_id' => $request->term_id])->first();

		$registration =  Registration::where(['session_term_id' => $session_term->id, 'user_id' => $request->user_id])->first();
		$registration->class_school_id = $request->class_school_id;
		$registration->save();
		return response('Action successfull', 200);
	}

	public function migrate_students()
	{
		$school_id = request()->school_id;
		$prev_ses_term = request()->prev_ses_term;
		$active_ses_term = getActiveSessionTerm();
		$prev_ses = SessionTerm::where('id', $prev_ses_term)->first();

		if ($prev_ses->term_id != 3) {
			if ($active_ses_term->term_id == 1) return response('Action successfull', 200);
			$migrateStudent = DB::statement("
               INSERT  INTO registrations SELECT 0,r1.user_id, r1.school_id, r1.class_school_id, $prev_ses_term, NOW(), NOW(),
                NULL, NULL,NULL,NULL, NULL, NULL,NULL,NULL
                FROM registrations r1 where r1.school_id = $school_id
                and r1.session_term_id = $active_ses_term->id
                and user_id NOT IN (SELECT user_id FROM registrations WHERE school_id = $school_id and session_term_id = $prev_ses_term)
            ");

			if ($migrateStudent) return response('Action successfull', 200);
		} else {
			return response('Action successfull', 200);
		}
	}


	public function admin_student_registration_index()
	{
		return Inertia::render('Core/Registration/AdminStudentRegistration');
	}



	public function wassce_list_cert(Request $request, $lga, $school_category, $school_type, $school_id, $session_term_id)
	{
		$data =  Registration::without(['user', 'subjects', 'school', 'next_class', 'class_school'])->join('users as u', 'u.id', 'registrations.user_id')
			->join('schools as s', 's.id', 'registrations.school_id')
			->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
			->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', 'cp.programme_id')
			->join('classes as c', 'c.id', 'cp.classes_id')
			->join('students as stu', 'stu.user_id', 'u.id')
			->select(
				's.school_code',
				's.school_name',
				's.school_logo',
				's.id as sch_id',
				'sl.lganame',
				's.address',
				's.state_lga_id',
				'registrations.user_id',
				'registrations.school_id',
				'registrations.session_term_id',
				'u.id',
				'u.image',
				'u.userid',
				'u.fname',
				'u.lname',
				'u.mname',
				'u.sex',
				'u.dob',
				'u.lga_id',
				'registrations.id as reg_id',
				's.school_category',
				's.school_type_id'
			)

			->where('s.state_lga_id', $lga)
			->where('s.school_category',  $school_category)
			->where('s.school_type_id', $school_type)
			// ->where('registrations.class_school_id', $class_school_id)
			// ->where('p.id', $programme_id)
			->where('registrations.school_id', $school_id)
			->where('registrations.session_term_id', $session_term_id)
			->where('c.name', 'SSS 3')
			->whereRaw("userid NOT LIKE '2024%'")
			->orderBy('lname', 'asc')->orderBy('c.name', 'asc')->get()->toArray();



		// dd($data);

		if (count($data) === 0) {
			dd('No Registered Student for the selected Session and  Term');
		}

		$session = $data[0]['session_term']['session']['session_name'];
		$data[0]['session_term']['session']['session_name'] = explode('/', $session)[1];

		$previousTwoAndCurrentSessions = Session::where('session_name', '<=', $session)
			->orderBy('session_name', 'desc')
			->limit(3)
			->select('id', 'session_name')
			->get();

		foreach ($data as &$student) {
			$student_session_record = $this->getPreviousRegistrationSessionClass($student, $previousTwoAndCurrentSessions);
			$student['reg_count'] = $student_session_record['regCount'];
		}

		// return $data;

		return  PDF::chunkLoadView('<html-separator/>', 'certificate.wassce_pdf', ['data' => $data])
			->stream('document.pdf');
	}

	public function admin_student_registration_wassce_list(Request $request, $lga, $school_category, $school_type, $school_id, $session_term_id)
	{
		$data =  Registration::without(['user', 'subjects', 'school', 'next_class', 'class_school'])->join('users as u', 'u.id', 'registrations.user_id')
			->join('schools as s', 's.id', 'registrations.school_id')
			->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
			->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', 'cp.programme_id')
			->join('classes as c', 'c.id', 'cp.classes_id')
			->join('students as stu', 'stu.user_id', 'u.id')
			->select(
				's.school_code',
				's.school_name',
				's.school_logo',
				's.id as sch_id',
				'registrations.user_id',
				'registrations.school_id',
				'registrations.session_term_id',
				'u.id',
				'u.image',
				'u.userid',
				'u.fname',
				'u.lname',
				'u.mname',
				'u.sex',
				'u.dob',
				'u.lga_id',
				'registrations.id as reg_id'
			)
			->where('s.state_lga_id', $lga)
			->where('s.school_category',  $school_category)
			->where('s.school_type_id', $school_type)
			// ->where('registrations.class_school_id', $class_school_id)
			// ->where('p.id', $programme_id)
			->where('registrations.school_id', $school_id)
			->where('registrations.session_term_id', $session_term_id)
			->where('c.name', 'SSS 3')
			->orderBy('lname', 'asc')->orderBy('c.name', 'asc')->get()->toArray();

		if (count($data) === 0) {
			dd('No Registered Student for the selected Session and  Term');
		}

		$session = $data[0]['session_term']['session']['session_name'];

		$previousTwoAndCurrentSessions = Session::where('session_name', '<=', $session)
			->orderBy('session_name', 'desc')
			->limit(3)
			->select('id', 'session_name')
			->get();

		foreach ($data as &$student) {
			$student_session_record = $this->getPreviousRegistrationSessionClass($student, $previousTwoAndCurrentSessions);
			$student['prev_class_session'] = $student_session_record['session_class'];
			$student['reg_count'] = $student_session_record['regCount'];
		}


		$appointment = Appointment::where(['session_term_id' => $data[0]['session_term_id'], 'school_id' => $data[0]['sch_id']])
			->join('users', 'users.id', 'appointments.user_id')
			->select('users.fname', 'users.lname', 'users.mname')->first();


		$data[0]['school_head'] =  $appointment ? $appointment->fname . ' ' . $appointment->lname . ' ' . $appointment->mname : '';

		$data[0]['session_name'] = $data[0]['session_term']['session']['session_name'];

		return Inertia::render('Core/Registration/WassceList', ['wassce_data' => $data]);


		// $dataChunks = array_chunk($data, 500);

		// foreach ($dataChunks as $chunk) {
		//     PDF::chunkLoadView('<html-separator/>', 'wassce_list', ['data' => $chunk])
		//         ->stream('document_part.pdf');
		// }
	}

	public function getPreviousRegistrationSessionClass($reg, $previousTwoAndCurrentSessions)
	{
		$sessionClasses = [];

		$reg_count = 0;

		foreach ($previousTwoAndCurrentSessions as $session) {

			$userIds = $reg["user_id"];
			$schoolIds = $reg['school_id'];

			$registrations = Registration::without(['user', 'subjects', 'school', 'next_class', 'session_term', 'class_school'])
				->join('session_terms as st', 'st.id', 'registrations.session_term_id')
				->join('users as u', 'u.id', 'registrations.user_id')
				->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
				->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->join('classes as cls', 'cls.id', 'cp.classes_id')
				->select('registrations.class_school_id', 'cls.name as class_name', 'cls.division_id', 'u.userid')
				->where('registrations.user_id', $userIds)
				// ->where('registrations.school_id', $schoolIds)
				->where('st.session_id', $session->id)
				->first();
			if ($registrations && $registrations->division_id == 5) {
				$class = $registrations->class_name ?? null;
				if (substr($registrations->userid, 0, 4) != '2024') {
					$reg_count += 1;
				}
			} else {
				$class = '--';
			}
			$sessionClasses[$session->session_name] = $class;
		}
		$data = ['session_class' => $sessionClasses, 'regCount' => $reg_count];
		return $data;
	}




	public function admin_student_registration_paginated(Request $request)
	{
		$registrations = Registration::with(['subjects', 'session_term'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', 'cp.programme_id')
			->join('classes as c', 'c.id', 'cp.classes_id')
			->select(
				'registrations.*',
				'p.name as progname',
				'c.name as class_name',
				'cd.name as class_desc_name',

			);


		if ($request->has('filters')) {

			if (!is_null($request->input('filters.lga'))) {
				$registrations->whereHas('school', function ($q) use ($request) {
					$q->where('state_lga_id', $request->input('filters.lga'));
				});
			}
			if (!is_null($request->input('filters.school_category'))) {
				$registrations->whereHas('school', function ($q) use ($request) {
					$q->where('school_category', $request->input('filters.school_category'));
				});
			}
			if (!is_null($request->input('filters.school_category'))) {
				$registrations->whereHas('school', function ($q) use ($request) {
					$q->where('school_category', $request->input('filters.school_category'));
				});
			}
			if (!is_null($request->input('filters.school_type'))) {
				$registrations->whereHas('school', function ($q) use ($request) {
					$q->where('school_type_id', $request->input('filters.school_type'));
				});
			}
			if (!is_null($request->input('filters.school_id'))) {
				$registrations->where('registrations.school_id', $request->input('filters.school_id'));
			}
			if (!is_null($request->input('filters.session_term_id'))) {
				$registrations->where('registrations.session_term_id', $request->input('filters.session_term_id'));
			}
			if (!is_null($request->input('filters.class_school_id'))) {
				$registrations->where('registrations.class_school_id', $request->input('filters.class_school_id'));
			}

			if (!is_null($request->input('filters.programme_id'))) {
				$registrations->where('p.id', $request->input('filters.programme_id'));
			}

			// if (!is_null($request->input('filters.search'))) {
			//     $registrations->where(function($query) use($request){
			//         $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
			//             ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
			//             ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
			//             ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
			//             ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
			//             ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
			//     });
			// }
		}
		return response()->json($registrations->orderBy('created_at', 'desc')->paginate(40));
	}

	public function updateSubjectForStudent(Request $request)
	{

		$active_ses_term = getActiveSessionTerm();

		$student = user::where('id', $request->UserId)->get();
		$subject_name = Subject::where('id', $request->subjId)->pluck('subject_name')->first();


		if (count($request->deletedRecord) > 0) {
			foreach ($request->deletedRecord as $key => $deleted_record) {
				CourseRegistration::where('id', $deleted_record['id'])->delete();
			}
		}

		$messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
			" deleted Registered Subject  " . $subject_name . " for " . $student[0]['fname'] . ' ' . $student[0]['mname'] . ' ' . $student[0]['lname']
			. " in " . $request->className;


		activity()->log($messg);

		if ($messg) {
			return response('Action successful', 200);
		}
		return response('Something went wrong, please try again later', 500);
	}


	public function reg_analytics(Request $request)
	{
		$analytics = Registration::join('users', 'registrations.user_id', '=', 'users.id')
			->join('students', 'users.id', '=', 'students.user_id')
			->join('class_schools', 'class_schools.id', '=', 'registrations.class_school_id')
			->join('class_descriptions', 'class_descriptions.id', '=', 'class_schools.class_description_id')
			->join('class_programmes', 'class_programmes.id', '=', 'class_descriptions.class_programme_id')
			->join('programmes', 'programmes.id', '=', 'class_programmes.programme_id')
			->join('schools', 'students.school_id', '=', 'schools.id')
			->select(DB::raw("COUNT(students.user_id) AS total,
                            SUM(users.sex = 'male') AS total_male,
                            SUM(users.sex = 'female') AS total_female,
                            SUM(schools.school_type_id = 1) AS total_primary,
                            SUM(schools.school_type_id = 1 AND users.sex = 'male') AS total_primary_male,
                            SUM(schools.school_type_id = 1 AND users.sex = 'female') AS total_primary_female,
                            SUM(schools.school_type_id = 2) AS total_junior,
                            SUM(schools.school_type_id = 2  AND users.sex = 'male') AS total_junior_male,
                            SUM(schools.school_type_id = 2 AND users.sex = 'female') AS total_junior_female,
                            SUM(schools.school_type_id = 3) AS total_senior,
                            SUM(schools.school_type_id = 3  AND users.sex = 'male') AS total_senior_male,
                            SUM(schools.school_type_id = 3 AND users.sex = 'female') AS total_senior_female,
                            SUM(schools.school_type_id = 4 ) AS total_combine,
                            SUM(schools.school_type_id = 4 AND users.sex = 'male') AS total_combine_male,
                            SUM(schools.school_type_id = 4 AND users.sex = 'female') AS total_combine_female"));


		if ($request->has('filters')) {
			if (!is_null($request->input('filters.lga'))) {
				$analytics->where('schools.state_lga_id', $request->input('filters.lga'));
			}
			if (!is_null($request->input('filters.session_term_id'))) {
				$analytics->where('registrations.session_term_id', $request->input('filters.session_term_id'));
			}

			if (!is_null($request->input('filters.school_type')) && $request->user()->ministry_staff->ministry_staff_category = 'all') {
				$analytics->where('schools.school_type_id', $request->input('filters.school_type'));
			}

			if (!is_null($request->input('filters.programme_id'))) {
				$analytics->where('programmes.id', $request->input('filters.programme_id'));
			}

			if (!is_null($request->input('filters.school_category'))) {
				$analytics->where('schools.school_category', $request->input('filters.school_category'));
			}

			if (!is_null($request->input('filters.school_id'))) {
				$analytics->where('schools.id', $request->input('filters.school_id'));
			}
		}
		return response()->json(['status' => true, 'data' => $analytics->first()]);
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create(Request $request)
	{
		$request->validate([
			'userid' => 'required',
			'lname' => 'required',
			'fname' => 'required',
			'mname' => 'required',
			'email' => 'required',
			'sex' => 'required',
			'staff_type' => 'required',
			'zonal_lga_id' => 'required',
			'school_id' => 'required',
			'image' => 'required',
		]);
		// $zonal_id = ($request->zonal_lga_id !== "undefined") ? $request->zonal_lga_id : 0;

		$check_img = explode(':', $request->image);
		if ($check_img[0] == 'http' || $check_img[0] == 'https') {
			$image = $request->image;
		} else {
			//  get the uploaded file from the base64 encoded format and store in variable
			if (strpos($request->image, ',') !== false) {
				$data = explode(',', $request->image)[1];
			}

			$data = base64_decode($data);                                                   //   decode base64 encoded file and store in variable
			$path = storage_path('app/public/Users/images/ministryStaff');         //   define the file storage path to store the file
			$filename = time() . '.png';                                                      //   define a default file name

			//  check if file storage path already exists. If No, create a new one
			if (!File::isDirectory($path)) {
				File::makeDirectory($path, 0777, true, true);
			}

			//  save file in file storage path
			file_put_contents($path . $filename, $data);
			$image = asset('storage/images/ministryStaff' . $filename);
		}

		DB::transaction(function () use ($request, $image) {
			$user = User::create([
				'fname' => $request->fname,
				'userid' => $request->userid,
				'lname' => $request->lname,
				'mname' => $request->mname,
				'sex' => $request->sex,
				'email' => $request->email,
				'image' => $image,
				'password' => Hash::make($request->lname),
				'user_type_id' => 1,
			]);
			if ($request->zonal_lga_id !== "undefined") {
				$min_staff = MinistryStaff::create([
					'user_id' => $user->id,
					'staff_type' => $request->staff_type,
					'zonal_lga_id' => $request->zonal_lga_id,
					'school_id' => $request->school_id,
				]);
			} else {
				$min_staff = MinistryStaff::create([
					'user_id' => $user->id,
					'staff_type' => $request->staff_type,
					'school_id' => $request->school_id,
				]);
			}
		});
		return response()->json(['message' => "Ministry staff created Successfully"], 200);
	}



	/**
	 * Display the specified resource.
	 *
	 * @param  \App\Models\MinistryStaff  $ministryStaff
	 * @return \Illuminate\Http\Response
	 */
	public function show(Request $request)
	{
		$mins_staff = MinistryStaff::with(['user', function ($query) {
			$query->select('id', 'userid', 'lname', 'fname', 'mname', 'email', 'phone');
		}]);

		// check if filters are being selected
		if ($request->has('filters')) {
			if (!is_null($request->input('filters.staff_type'))) {
				$mins_staff->where('staff_type', $request->input('filters.staff_type'));
			}
			if (!is_null($request->input('filters.school_id'))) {
				$mins_staff->where('school_id', $request->input('filters.school_id'));
			}

			if (!is_null($request->input('filters.search'))) {
				$mins_staff->where(function ($query) use ($request) {
					$query->orwhere('user.lname', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('user.fname', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('user.mname', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('user.email', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('user.phone', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('user.user_id', 'like', '%' . $request->input('filters.search') . '%');
				});
			}
		}

		return response()->json(['status' => true, 'data' => $mins_staff->paginate(40)]);
	}


	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  \App\Models\MinistryStaff  $ministryStaff
	 * @return \Illuminate\Http\Response
	 */
	public function edit(Request $request)
	{
		DB::transaction(function () use ($request) {
			$user = User::where('id', $request->user_id)->update([
				'userid' => $request->staff_id,
				'fname' => $request->fname,
				'lname' => $request->lname,
				'mname' => $request->mname,
				'email' => $request->email,
				'sex' => $request->sex,
			]);
			$min_staff = MinistryStaff::where('user_id', $request->user_id)->update([
				'user_id' => $request->user_id,
				'staff_type' => $request->staff_type,
				'school_id' => $request->school_id
			]);
		});
		return response()->json(['message' => "Ministry Staff updated Successfully"], 200);
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \App\Models\MinistryStaff  $ministryStaff
	 * @return \Illuminate\Http\Response
	 */
	public function search_student(Request $request)
	{
		// dd($request->all());
		$registeredStudent = Registration::without(['user', 'subjects', 'school'])
			->where(['session_term_id' => $request->sessTermID, 'school_id' => $request->school_id])
			->pluck('user_id');

		$search = $request->filters;

		$result =  Student::join('users as u', 'u.id', 'students.user_id')
			->where('students.school_id', $request->school_id)
			->whereNotIn('students.user_id', $registeredStudent)
			->where(function ($query) use ($search) {
				$query->orWhere('u.fname', 'LIKE', '%' . $search . '%');
				$query->orWhere('u.lname', 'LIKE', '%' . $search . '%');
				$query->orWhere('u.mname', 'LIKE', '%' . $search . '%');
				$query->orWhere('u.userid', 'LIKE', '%' . $search . '%');
			})->limit(5)->get();

		return $result;
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  \App\Models\MinistryStaff  $ministryStaff
	 * @return \Illuminate\Http\Response
	 */
	public function register_student(Request $request)
	{
		DB::transaction(function () use ($request) {
			foreach ($request->data as $key => $value) {

				Registration::updateOrCreate(
					['user_id' => $value['user_id'], 'session_term_id' => $request->session_term_id],
					[
						'school_id' => $request->school_id,
						'class_school_id' => $request->classSchId,
					]
				);
			}
		});
		return true;
	}


	public function change_student_class(Request $request)
	{
		$active_session_term = $request->sessTerm ? $request->sessTerm : getActiveSessionTerm()->id;

		// dd($request->school_id);
		$reg = Registration::updateOrCreate(
			[
				'user_id' => $request->data,
				'session_term_id' => $active_session_term,
				'school_id' => $request->school_id
			],
			[
				'class_school_id' => $request->classSchId,
				'promotion_recommendation' => NULL
			]
		);


		return true;
	}

	public function getAnalytics(Request $request)
	{

		// $programme, $classes, $session;
		$data = [];

		$where = "";

		$session_term_id = getActiveSessionTerm()->id;
		if ($request->has('filters')) {
			if (!is_null($request->input('filters.programme_id'))) {
				$where .= " AND cp.programme_id = " . $request->filters['programme_id'];
			}

			if (!is_null($request->input('filters.class_school_id'))) {
				$where .= " AND cs.id = " . $request->filters['class_school_id'];
			}

			if (!is_null($request->input('filters.session_term_id'))) {
				$session_term_id = $request->input('filters.session_term_id');
			}
		}

		if ($request->user()->teacher && $request->user()->teacher->school_id > 0) {
			$school_id = $request->user()->teacher->school_id;
		}

		$classes = ClassSchool::where('school_id', $school_id)->count();


		$students = DB::select(
			"SELECT COUNT(*) as allStudent,
                    COUNT(IF(users.sex='male', 1, NULL)) as male,
                    COUNT(IF(users.sex='female', 1, NULL)) as female
                    FROM registrations r JOIN users ON r.user_id = users.id
                    JOIN class_schools cs ON cs.id = r.class_school_id
                    JOIN class_descriptions cd ON cd.id = cs.class_description_id
                    JOIN class_programmes cp ON cp.id = cd.class_programme_id
                    WHERE r.school_id = ? and session_term_id = ? $where ",
<<<<<<< HEAD
            [$school_id, $session_term_id]
        );
        $data['classes'] = $classes;
        $data['students'] = $students[0];

        return response()->json(['status' => true, 'data' => $data]);
    }


    public function registered_student(Request $request)
    {

        $data =  Registration::without(['user', 'subjects', 'school'])->join('users as u', 'u.id', 'registrations.user_id')
            ->join('schools as s', 's.id', 'registrations.school_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->join('students as stu', 'stu.user_id', 'u.id')
            ->select(
                's.school_code',
                's.school_name',
                's.school_logo',
                's.id as sch_id',
                'registrations.*',
                'u.id',
                'u.image',
                'u.userid',
                'u.fname',
                'u.lname',
                'u.mname',
                'u.sex',
                'u.dob',
                'u.lga_id',
                'p.name as progname',
                'registrations.id as reg_id',
                'c.name as class_name',
                'cd.name as class_desc_name',
                'lganame',
                'stu.birth_cert_no',
                'stu.lga_of_birth_id',
                'stu.challenges_value',
                'stu.entry_session_id'
            );

        if ($request->user()->teacher && $request->user()->teacher->school_id > 0) {
            $data->where('stu.school_id', $request->user()->teacher->school_id);
        }

        if ($request->has('filters') && !is_null($request->input('filters.session_term_id'))) {
            $data->where('registrations.session_term_id', $request->input('filters.session_term_id'));
        } else {
            $data->where('registrations.session_term_id', getActiveSessionTerm()['id']);
        }

        if ($request->has('filters')) {
            if ($request->has('fromSpa')) {
                if (!is_null($request->input('filters.lga'))) {
                    $data->where('s.state_lga_id', $request->input('filters.lga'));
                }
                if (!is_null($request->input('filters.school_category'))) {
                    $data->where('s.school_category', $request->input('filters.school_category'));
                }

                if (!is_null($request->input('filters.school_type'))) {
                    $data->where('s.school_type_id', $request->input('filters.school_type'));
                }
            }
            if (!is_null($request->input('filters.class_school_id'))) {
                $data->where('registrations.class_school_id', $request->input('filters.class_school_id'));
            }

            if (!is_null($request->input('filters.programme_id'))) {
                $data->where('p.id', $request->input('filters.programme_id'));
            }

            if (!is_null($request->input('filters.search'))) {
                $data->where(function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }
        if (request()->has("not_paginated")) {
            return response()->json(['status' => true, 'data' => $data->orderBy('lname', 'asc')->orderBy('c.name', 'asc')->get()]);
        }
        return response()->json(['status' => true, 'data' => $data->orderBy('lname', 'asc')->orderBy('c.name', 'asc')->paginate(200)]);
    }

    public function registered_student_for_course(Request $request, $class_id = null, $session_term_id = null)
    {
        $data =  Registration::query();

        $active_session_term = getActiveSessionTerm()->id;
        if (!is_null($session_term_id)) {
            $active_session_term = $session_term_id;
        }
        if ($class_id) {
            $data->where('registrations.class_school_id', $class_id);
            $data->where('registrations.session_term_id', $active_session_term);
        }

        if ($request->user()->teacher && $request->user()->teacher->school_id > 0) {
            $data->where('registrations.school_id', $request->user()->teacher->school_id);
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.class_school_id'))) {
                $data->where('registrations.class_school_id', $request->input('filters.class_school_id'));
            }

            if (!is_null($request->input('filters.session_term_id'))) {
                $data->where('registrations.session_term_id', $request->input('filters.session_term_id'));
            }
        }

        return response()->json(['status' => true, 'data' => $data->paginate(500)]);
    }


    public function registered_student_for_attendance(Request $request, $class_id = null)
    {
        $active_session_term = getActiveSessionTerm()->id;
        if ($request->filters['session_term_id']) {
            $active_session_term = $request->filters['session_term_id'];
        }
        $school_id = request()->user()->teacher->school_id;
        ///Get all students record for that class and session/term
        $students = DB::table('registrations as sr')
            ->join('users as u', 'u.id', '=', 'sr.user_id')
            ->select('fname', 'mname', 'lname', 'userid', 'sr.id')
            ->where(['sr.session_term_id' => $active_session_term, 'sr.class_school_id' => $class_id])
            ->orderBy('u.lname', 'asc')
            ->get();
        // dd($students);
        //loop through each student and check if the student exists for that student and week
        foreach ($students as $student) {

            foreach ($request->filters['days'] as $date) {

                $attendance = Attendance::firstOrNew(['registration_id' => $student->id, 'date' => $date]);
                $attendance->registration_id = $student->id;
                $attendance->session_term_week_id  = $request->filters['current_week'];
                $attendance->date = $date;
                if ($attendance->content == null) {
                    $attendance->content = json_encode(['morning' => ['is_present' => null, 'reason' => null, 'datetime' => null], 'afternoon' => ['is_present' => null, 'reason' => null, 'datetime' => null]]);
                }
                $attendance->save();
            }
        }
        $data = Registration::with(['attendances' => function ($attendance) use ($request) {
            $attendance->where('attendances.session_term_week_id', '=', $request->filters['current_week'])
                ->leftJoin('holidays as h', function ($join) use ($request) {
                    $join->on('h.holiday_date', '=', 'attendances.date')
                        ->where('h.session_term_id', '=', $request->filters['session_term_id']);
                })
                ->select('attendances.*', 'h.*', 'h.id as holiday_id', 'attendances.id as id')->orderBy('attendances.date', 'asc');
        }])
            ->with(['user' => function ($user) {
                $user->orderBy('lname', 'asc');
            }])
            ->where(['registrations.class_school_id' => $class_id, 'session_term_id' => $active_session_term]);

        return response()->json(['status' => true, 'data' => $data->paginate(500)]);
    }


    public function mark_attendance(Request $request)
    {
        // return $request->all();
        $student = Registration::without(['class_school', 'school', 'subjects', 'session_term'])
            ->where('id', $request->reg_id)->first();
        $student_info = $student->user->lname . " " . $student->user->fname . " " . $student->user->mname;

        $switchTime = $request->switchTime;
        $attendance = Attendance::where([
            'date' => $request->day,
            'registration_id' => $request->reg_id,
            'session_term_week_id' => $request->session_term_week_id
        ])->first();

        if ($attendance) {
            $content = json_decode($attendance->content);
            if ($content->$switchTime->is_present === false) {
                $content->$switchTime->is_present = null;
            } else {
                $content->$switchTime->is_present = !$content->$switchTime->is_present;
            }
            $content->$switchTime->date = Carbon::now();

            $status = $content->$switchTime->is_present ? 'absent' : 'present';

            $attendance->update(['content' => json_encode($content)]);

            $morning_present = Attendance::where('registration_id', $request->reg_id)->whereJsonContains('content->morning->is_present', true)->count();
            $afternoon_present = Attendance::where('registration_id', $request->reg_id)->whereJsonContains('content->afternoon->is_present', true)->count();
            $days_present = $morning_present + $afternoon_present;

            $student->update(['total_attendance' => $days_present]);

            $messg = auth()->user()->fname . " " . auth()->user()->lname . " marked " . $student_info . " of " .
                $request->className . ", " . $status . " at " . $request->schoolName .
                " for " . $request->sessTerm . " on " . $request->day;
            activity()->log($messg);

            return response()->json(['status' => true, 'data' => true]);
        } else {
            return response()->json(['status' => false, 'data' => false], 404);
        }
    }

    public function promote_student(Request $request)
    {
        if (in_array($request->classId, [10, 13, 16])) {
            return response()->json(['status' => true, 'message' => 'These students cannot be promoted'], 500);
        }

        try {
            // Fetch all students once
            $uncheckedUserIds = $request->unchecked;

            $all_students = Registration::where([
                'school_id' => $request->school_id,
                'session_term_id' => $request->session_term_id,
                'class_school_id' => $request->class_school_id
            ])->whereNotIn('user_id', $uncheckedUserIds)->get();
            // Determine the next session term ID and the new class ID
            $session_term_id = $request->session_term_id + 1;
            $checkClass = Classes::find($request->classId);
            $programme = $request->programme_id;
            $myClass = $request->classId + 1;

            if ($checkClass->name == 'NUR 2' || $checkClass->name == 'KG 1') {
                $programme = $request->programme_id + 1;
                if ($checkClass->name == 'KG 1') {
                    $myClass++;
                }
            }

            // Get new class school ID
            $class = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->join('programmes as p', 'p.id', 'cp.programme_id')
                ->join('classes as cl', 'cp.classes_id', 'cl.id')
                ->select('class_schools.id as class_school_id')
                ->where([
                    'school_id' => $request->school_id,
                    'cd.name' => 'A',
                    'cl.id' => $myClass,
                    'cp.programme_id' => $programme
                ])->first();

            $newClassId = $class->class_school_id;

            // Update previous session term records to 'promoted'
            // Registration::whereIn('user_id', $all_students->pluck('user_id')->toArray())->where([
            //     'session_term_id' => $request->session_term_id,
            //     'class_school_id' => $request->class_school_id,
            //     'school_id' => $request->school_id
            // ])->update(['promotion_recommendation' => 'promoted']);
            foreach ($all_students as $key => $value) {
                $value->update([
                    'promotion_recommendation' => 'promoted',
                    'next_class_school' => $newClassId,
                ]);
              
                Registration::updateOrCreate(
                    [
                        'user_id' => $value->user_id,
                        'session_term_id' => $session_term_id,
                    ],
                    [
                        'school_id' => $value->school_id,
                        'class_school_id' => $newClassId,
                    ]

                );
            };

            $unchecked_students = Registration::whereIn('user_id', $uncheckedUserIds)
                ->where([
                    'session_term_id' => $request->session_term_id,
                    'school_id' => $request->school_id,
                    'class_school_id' => $request->class_school_id,
                ])->get();

            foreach ($unchecked_students as $key => $value) {
                $value->update([
                    'promotion_recommendation' => 'not promoted',
                    'next_class_school' =>  $request->class_school_id,

                ]);
              
                Registration::updateOrCreate(
                    [
                        'user_id' => $value->user_id,
                        'session_term_id' => $session_term_id,
                    ],
                    [
                        'school_id' => $value->school_id,
                        'class_school_id' => $newClassId,
                    ]
                    
                );
            };
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }

        return response()->json(['status' => true, 'message' => 'Action Successful'], 200);
    }




    public function calculateTotalAttendance($session_term)
    {
        Registration::without(['class_school', 'school', 'subjects', 'session_term'])
            ->where(['session_term_id' => $session_term, 'is_calculated' => 'no'])
            ->chunk(1000, function ($registrations) {
                foreach ($registrations as $registration) {
                    $morning_present = Attendance::where('registration_id', $registration->id)->whereJsonContains('content->morning->is_present', true)->count();
                    $afternoon_present = Attendance::where('registration_id', $registration->id)->whereJsonContains('content->afternoon->is_present', true)->count();
                    $days_present = $morning_present + $afternoon_present;

                    Registration::where('id', $registration->id)->update(['total_attendance' => $days_present, 'is_calculated' => 'yes']);
                }
            });

        return "DONE";
    }



    public function removeStudentFromClass(Request $request)
    {

        Registration::where([
            'user_id' => $request->filters['user_id'],
            'session_term_id' => $request->filters['session_term_id'],
            'school_id' => $request->filters['school_id']
        ])
            ->delete();
        return true;
    }

    public function registerSubject(Request $request)
    {
        $reg = Registration::where('id', $request->filters['reg_id'])->first();

        $division_id = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->where('class_schools.id', $reg->class_school_id)->first()->division_id;

        $subject = SchoolProgrammeSubject::join('programmes as p', 'p.id', 'school_programme_subjects.programme_id')
            ->where('p.division_id', $division_id)
            ->where('school_programme_subjects.school_id', $reg->school_id)
            ->get();

        foreach ($subject as $key => $value) {
            CourseRegistration::updateOrCreate([
                'registration_id' => $request->filters['reg_id'],
                'subject_id' => $value->id,
                'session_term_id' => $request->filters['session_term_id']
            ]);
        }
        return true;
    }

    public function registerAllSubject(Request $request)
    {
        try {
            //    get all the student in that class
            $allStudentInTheClass = Registration::where([
                'class_school_id' => $request->filters['class_school_id'],
                'session_term_id' => $request->filters['session_term_id']
            ])->get();
            // get all the subject for that class
            $subjects = ProgrammeSubject::where('programme_id', $request->filters['programme_id'])->pluck('subject_id');
            foreach ($allStudentInTheClass as $key => $value) {
                $data = [];
                $courses =  CourseRegistration::where([
                    'registration_id' => $value['id'],
                    'session_term_id' => $request->filters['session_term_id']
                ])
                    ->whereIn('subject_id', $subjects)->pluck('subject_id')->toArray();
                // prepare data for an insert
                foreach ($subjects as $key => $val) {
                    if (!in_array($val, $courses)) {
                        $data[$key]['registration_id'] = $value['id'];
                        $data[$key]['subject_id'] = $val;
                        $data[$key]['session_term_id'] = $request->filters['session_term_id'];
                    }
                }
                CourseRegistration::upsert($data, ['registration_id', 'subject_id', 'session_term_id'], ['subject_id']);
            }

            return true;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function registerSubjectForStudent(Request $request)
    {
        //    get all the student in that class
        $allStudentInTheClass = Registration::where([
            'class_school_id' => $request->filters['class_school_id'],
            'session_term_id' => $request->filters['session_term_id']
        ])->get();

        foreach ($allStudentInTheClass as $key => $value) {
            $data = [];
            $courses =  CourseRegistration::where([
                'registration_id' => $value['id'],
                'session_term_id' => $request->filters['session_term_id']
            ])
                ->where('subject_id', $request->filters['subject_id'])->pluck('subject_id')->toArray();
            // prepare data for an insert

            if (!in_array($request->filters['subject_id'], $courses)) {
                $data[$key]['registration_id'] = $value['id'];
                $data[$key]['subject_id'] = $request->filters['subject_id'];
                $data[$key]['session_term_id'] = $request->filters['session_term_id'];
            }

            CourseRegistration::upsert($data, ['registration_id', 'subject_id', 'session_term_id'], ['subject_id']);
        }

        return true;
    }

    public function deRegisterSubjectForStudent(Request $request)
    {

        //    get all the student in that class
        $allStudentInTheClass = Registration::where([
            'class_school_id' => $request->filters['class_school_id'],
            'session_term_id' => $request->filters['session_term_id']
        ])->pluck('id')->toArray();


        $courses =  CourseRegistration::whereIn('registration_id', $allStudentInTheClass)
            ->where(['session_term_id' => $request->filters['session_term_id']])
            ->where('subject_id', $request->filters['subject_id'])->delete();

        return true;
    }

    public function manageSubjects()
    {
        return Inertia::render('Core/Registration/ManageCourses');
    }

    public function manageElectiveSubjects()
    {
        return Inertia::render('Core/Registration/ManageElectiveCourses');
    }

    public function register_subject(Request $request)
    {
        $data = [
            'registration_id' => $request->reg_id,
            'session_term_id' => $request->sessTermId,
            'subject_id' => $request->subj_id
        ];
        $course_reg = CourseRegistration::where($data)->exists();
        if ($course_reg) {
            CourseRegistration::where($data)->delete();
            return true;
        }
        CourseRegistration::create($data);
        return true;
    }

    public function download_registered_student(Request $request)
    {
        // return $request->all();
        $ses_term = $request->studentData[0]['session_term'];                                               //  get active session-term details
        $ses_term_name = $ses_term['session']['session_name'] . ' - ' . $ses_term['term']['term_name'];                                                        //  get session-term Id
        $lga = $request->lgaName;
        $school_category = $request->schoolCategory;
        $school_type = $request->schoolType;
        $registration = $request->studentData;
        $no_of_students =  count($registration);
        $row_number = ($no_of_students + 8) - 1;

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!Crownbirth2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator('Student Register Downloas')
            ->setLastModifiedBy("Admin")
            ->setTitle("Student List for " . $ses_term_name)
            ->setSubject("student")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Registered student for " . $lga)
            ->setKeywords("office 2007 openxml Student List ")
            ->setCategory("Downloadable Student format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        // $sheet->protectCells('A1:F7', 'James');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A1:G7')->applyFromArray($styleArray);     // set cells A2 to F7 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:G1');

        $sheet->getStyle('A1:G1')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'OGUN STATE OF NIGERIA MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY ABEOKUTA.');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to F2
        $sheet->setCellValue('A2', 'Student Registration for ' . $lga . ' LGA');   //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to F3
        $sheet->setCellValue('A3', 'School Category:- ' . $school_category);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to F4
        $sheet->setCellValue('A4', 'Session Term  :- ' . $ses_term_name);           //  set non editable data to merged cells starting from cell A4
        $sheet->mergeCells('A5:G5');                                                //  merge cells A5 to F5
        $sheet->setCellValue('A5', 'School Type:- ' . $school_type);                  //  set non editable data to merged cells starting from cell A5
        $sheet->mergeCells('A6:G6');                                                //  merge cells A6 to F6
        $sheet->setCellValue('A6', '');                                             //  set cell to be empty as a space starting from A6
        $sheet->setCellValue('A7', '#');                                            //  set cell A7 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A8
        $number = 0;
        for ($cell = 8; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }


        $sheet->setCellValue('B7', 'Student ID');           //  set cell B7 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(15);      //  set column width for column B
        $sheet->setCellValue('C7', 'Fullname');           //  set cell C7 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(35);      //  set column width for column C
        $sheet->setCellValue('D7', 'Gender');                  //  set cell F7 to non editable header (Sex)
        $sheet->getColumnDimension('D')->setWidth(10);       //  set column width for column F
        $sheet->setCellValue('E7', 'Class');                  //  set cell F7 to non editable header (Sex)
        $sheet->getColumnDimension('E')->setWidth(35);       //  set column width for column F
        $sheet->setCellValue('F7', 'School');                  //  set cell F7 to non editable header (Sex)
        $sheet->getColumnDimension('F')->setWidth(30);       //  set column width for column F
        $sheet->setCellValue('G7', 'School code');                  //  set cell F7 to non editable header (Sex)
        $sheet->getColumnDimension('G')->setWidth(15);       //  set column width for column F

        //  auto fill student Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->setCellValue('B' . ($cell + 8), $registration[$cell]['userid']);         //  auto fill student sex starting from column F
            $sheet->setCellValue('C' . ($cell + 8), $registration[$cell]['lname'] . " " . $registration[$cell]['fname'] . " " . $registration[$cell]['mname']);
            $sheet->setCellValue('D' . ($cell + 8), $registration[$cell]['sex']);         //  auto fill student sex starting from column F
            $sheet->setCellValue('E' . ($cell + 8), $registration[$cell]['class_name'] . "-" . $registration[$cell]['class_desc_name'] . " (" . $registration[$cell]['progname'] . ")");
            $sheet->setCellValue('F' . ($cell + 8), $registration[$cell]['school_name']);
            $sheet->setCellValue('G' . ($cell + 8), $registration[$cell]['school_code']);
        }


        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }


    public function exportToExcel(Request $request)
    {

        $registrations = Registration::without(['subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', 'cp.programme_id')
            ->join('classes as c', 'c.id', 'cp.classes_id')
            ->select(
                'registrations.*',
                'p.name as progname',
                'c.name as class_name',
                'cd.name as class_desc_name'
            );

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.lga'))) {
                $registrations->whereHas('school', function ($q) use ($request) {
                    $q->where('state_lga_id', $request->input('filters.lga'));
                });
            }
            if (!is_null($request->input('filters.school_category'))) {
                $registrations->whereHas('school', function ($q) use ($request) {
                    $q->where('school_category', $request->input('filters.school_category'));
                });
            }
            if (!is_null($request->input('filters.school_category'))) {
                $registrations->whereHas('school', function ($q) use ($request) {
                    $q->where('school_category', $request->input('filters.school_category'));
                });
            }
            if (!is_null($request->input('filters.school_type'))) {
                $registrations->whereHas('school', function ($q) use ($request) {
                    $q->where('school_type_id', $request->input('filters.school_type'));
                });
            }
            if (!is_null($request->input('filters.school_id'))) {
                $registrations->where('registrations.school_id', $request->input('filters.school_id'));
            }
            if (!is_null($request->input('filters.session_term_id'))) {
                $registrations->where('registrations.session_term_id', $request->input('filters.session_term_id'));
            }
            if (!is_null($request->input('filters.class_school_id'))) {
                $registrations->where('registrations.class_school_id', $request->input('filters.class_school_id'));
            }

            if (!is_null($request->input('filters.programme_id'))) {
                $registrations->where('p.id', $request->input('filters.programme_id'));
            }
        }

        $registrations_data = $registrations->get()->toArray();

        $spreadsheet = new Spreadsheet();

        $security = $spreadsheet->getSecurity();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getProtection()->setSheet(true);

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OpenToMe2#");

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(40);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(30);
        $sheet->getColumnDimension('H')->setWidth(30);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(30);
        $sheet->getColumnDimension('K')->setWidth(30);
        $sheet->getColumnDimension('L')->setWidth(30);
        $sheet->getColumnDimension('M')->setWidth(30);
        $sheet->getColumnDimension('N')->setWidth(30);
        $sheet->getColumnDimension('O')->setWidth(30);
        $sheet->getColumnDimension('P')->setWidth(30);

        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A1:P1')->applyFromArray($styleArray);

        // Set table header
        $sheet->setCellValue('A1', strtoupper('#'));
        $sheet->setCellValue('B1', strtoupper('Learners ID'));
        $sheet->setCellValue('C1', strtoupper('Surname'));
        $sheet->setCellValue('D1', strtoupper('First Name'));
        $sheet->setCellValue('E1', strtoupper('Other Name'));
        $sheet->setCellValue('F1', strtoupper('Sex'));
        $sheet->setCellValue('G1', strtoupper('Date of Birth'));
        $sheet->setCellValue('H1', strtoupper('State of Origin'));
        $sheet->setCellValue('I1', strtoupper('Religion'));
        $sheet->setCellValue('J1', strtoupper('Contact Address'));
        $sheet->setCellValue('K1', strtoupper('School Code'));
        $sheet->setCellValue('L1', strtoupper('School Name'));
        $sheet->setCellValue('M1', strtoupper('School Address'));
        $sheet->setCellValue('N1', strtoupper('School LGA'));
        $sheet->setCellValue('O1', strtoupper('School Type'));
        $sheet->setCellValue('P1', strtoupper('Current Class'));


        // Set table data
        foreach ($registrations_data as $key => $value) {
            //  dd($value->toArray());
            $sheet->setCellValue('A' . ($key + 2), ($key + 1));
            $sheet->setCellValue('B' . ($key + 2), $value['user']['userid']);
            $sheet->setCellValue('C' . ($key + 2), $value['user']['lname']);
            $sheet->setCellValue('D' . ($key + 2), $value['user']['fname']);
            $sheet->setCellValue('E' . ($key + 2), $value['user']['mname']);
            $sheet->setCellValue('F' . ($key + 2), $value['user']['sex']);
            $sheet->setCellValue('G' . ($key + 2), $value['user']['dob']);
            $sheet->setCellValue('H' . ($key + 2), (!is_null($value['user']['lga'])) ?  $value['user']['lga']['state']['stname'] . ' ' . $value['user']['lga']['lganame'] : '');
            $sheet->setCellValue('I' . ($key + 2), $value['user']['religion']);
            $sheet->setCellValue('J' . ($key + 2), $value['user']['address']);
            $sheet->setCellValue('K' . ($key + 2), $value['school']['school_code']);
            $sheet->setCellValue('L' . ($key + 2), $value['school']['school_name']);
            $sheet->setCellValue('M' . ($key + 2), $value['school']['address']);
            $sheet->setCellValue('N' . ($key + 2), $value['school']['lga']['lganame']);
            $sheet->setCellValue('O' . ($key + 2), $value['school']['school_category']);
            $sheet->setCellValue('P' . ($key + 2), $value['progname'] . ' ' . $value['class_name'] . ' ' . $value['class_desc_name']);
        }


        $writer = new Xlsx($spreadsheet);

        // set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=Transaction_report.xlsx');
        header('Cache-Control: max-age=0');

        return $writer->save('php://output');
    }

    public function remove_unregistered_subjects(Request $request)
    {
        $class_school_id = $request->class_school_id;
        $session_term_id = $request->session_term_id;
        $programme_id = $request->programme_id;
        $school_id = $request->schoolId;

        try {
            //code...
            DB::transaction(function () use ($session_term_id, $school_id, $class_school_id, $programme_id) {
                DB::table('course_registrations as cr')
                    ->join('registrations as r', 'cr.registration_id', 'r.id')
                    ->where([
                        'cr.session_term_id' => $session_term_id,
                        'r.school_id' => $school_id,
                        'r.class_school_id' => $class_school_id
                    ])
                    ->whereNotIn(
                        'cr.subject_id',
                        DB::table('school_programme_subjects as sps')
                            ->where([
                                'sps.programme_id' => $programme_id,
                                'sps.school_id' => $school_id
                            ])
                            ->pluck('sps.subject_id')->toArray()
                    )
                    ->delete();

                DB::table('course_registrations as cr')
                    ->join('registrations as reg', 'reg.id', '=', 'cr.registration_id')
                    ->leftJoin('results as res', 'res.course_reg_id', '=', 'cr.id')
                    ->where('reg.school_id', '=', $school_id)
                    ->where('cr.session_term_id', '=', $session_term_id)
                    ->where('reg.class_school_id', $class_school_id)
                    ->whereNull('res.ca')
                    ->delete();

                return true;
            });
        } catch (\Throwable $th) {
            return response()->json(['messqge' => $th->getMessage()], 400);
        }
    }

    public function resolveDomain(Request $request)
    {
        try {
            DB::table('attendance_affective_psychomotor as af')
                ->join('registrations as r', 'r.id', '=', 'af.registration_id')
                ->join('schools as sch', 'sch.id', '=', 'r.school_id')
                ->where('sch.school_code', '=', $request->schoolCode)
                ->where('r.session_term_id', '=', $request->sess_term_id)
                ->where('af.affective', '=', '[]')
                ->orWhere('af.psychomotor', '=', '[]')
                ->delete();

            return true;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 400);
        }
    }
}
=======
			[$school_id, $session_term_id]
		);
		$data['classes'] = $classes;
		$data['students'] = $students[0];

		return response()->json(['status' => true, 'data' => $data]);
	}


	public function registered_student(Request $request)
	{

		$data =  Registration::without(['user', 'subjects', 'school'])->join('users as u', 'u.id', 'registrations.user_id')
			->join('schools as s', 's.id', 'registrations.school_id')
			->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('state_lgas as sl', 'sl.id', 's.state_lga_id')
			->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', 'cp.programme_id')
			->join('classes as c', 'c.id', 'cp.classes_id')
			->join('students as stu', 'stu.user_id', 'u.id')
			->select(
				's.school_code',
				's.school_name',
				's.school_logo',
				's.id as sch_id',
				'registrations.*',
				'u.id',
				'u.image',
				'u.userid',
				'u.fname',
				'u.lname',
				'u.mname',
				'u.sex',
				'u.dob',
				'u.lga_id',
				'p.name as progname',
				'registrations.id as reg_id',
				'c.name as class_name',
				'cd.name as class_desc_name',
				'lganame',
				'stu.birth_cert_no',
				'stu.lga_of_birth_id',
				'stu.challenges_value',
				'stu.entry_session_id'
			);

		if ($request->user()->teacher && $request->user()->teacher->school_id > 0) {
			$data->where('stu.school_id', $request->user()->teacher->school_id);
		}

		if ($request->has('filters') && !is_null($request->input('filters.session_term_id'))) {
			$data->where('registrations.session_term_id', $request->input('filters.session_term_id'));
		} else {
			$data->where('registrations.session_term_id', getActiveSessionTerm()['id']);
		}

		if ($request->has('filters')) {
			if ($request->has('fromSpa')) {
				if (!is_null($request->input('filters.lga'))) {
					$data->where('s.state_lga_id', $request->input('filters.lga'));
				}
				if (!is_null($request->input('filters.school_category'))) {
					$data->where('s.school_category', $request->input('filters.school_category'));
				}

				if (!is_null($request->input('filters.school_type'))) {
					$data->where('s.school_type_id', $request->input('filters.school_type'));
				}
			}
			if (!is_null($request->input('filters.class_school_id'))) {
				$data->where('registrations.class_school_id', $request->input('filters.class_school_id'));
			}

			if (!is_null($request->input('filters.programme_id'))) {
				$data->where('p.id', $request->input('filters.programme_id'));
			}

			if (!is_null($request->input('filters.search'))) {
				$data->where(function ($query) use ($request) {
					$query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
						->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
				});
			}
		}
		if (request()->has("not_paginated")) {
			return response()->json(['status' => true, 'data' => $data->orderBy('lname', 'asc')->orderBy('c.name', 'asc')->get()]);
		}
		return response()->json(['status' => true, 'data' => $data->orderBy('lname', 'asc')->orderBy('c.name', 'asc')->paginate(200)]);
	}

	public function registered_student_for_course(Request $request, $class_id = null, $session_term_id = null)
	{
		$data =  Registration::query();

		$active_session_term = getActiveSessionTerm()->id;
		if (!is_null($session_term_id)) {
			$active_session_term = $session_term_id;
		}
		if ($class_id) {
			$data->where('registrations.class_school_id', $class_id);
			$data->where('registrations.session_term_id', $active_session_term);
		}

		if ($request->user()->teacher && $request->user()->teacher->school_id > 0) {
			$data->where('registrations.school_id', $request->user()->teacher->school_id);
		}

		if ($request->has('filters')) {
			if (!is_null($request->input('filters.class_school_id'))) {
				$data->where('registrations.class_school_id', $request->input('filters.class_school_id'));
			}

			if (!is_null($request->input('filters.session_term_id'))) {
				$data->where('registrations.session_term_id', $request->input('filters.session_term_id'));
			}
		}

		return response()->json(['status' => true, 'data' => $data->paginate(500)]);
	}


	public function registered_student_for_attendance(Request $request, $class_id = null)
	{
		$active_session_term = getActiveSessionTerm()->id;
		if ($request->filters['session_term_id']) {
			$active_session_term = $request->filters['session_term_id'];
		}
		$school_id = request()->user()->teacher->school_id;
		///Get all students record for that class and session/term
		$students = DB::table('registrations as sr')
			->join('users as u', 'u.id', '=', 'sr.user_id')
			->select('fname', 'mname', 'lname', 'userid', 'sr.id')
			->where(['sr.session_term_id' => $active_session_term, 'sr.class_school_id' => $class_id])
			->orderBy('u.lname', 'asc')
			->get();
		// dd($students);
		//loop through each student and check if the student exists for that student and week
		foreach ($students as $student) {

			foreach ($request->filters['days'] as $date) {

				$attendance = Attendance::firstOrNew(['registration_id' => $student->id, 'date' => $date]);
				$attendance->registration_id = $student->id;
				$attendance->session_term_week_id  = $request->filters['current_week'];
				$attendance->date = $date;
				if ($attendance->content == null) {
					$attendance->content = json_encode(['morning' => ['is_present' => null, 'reason' => null, 'datetime' => null], 'afternoon' => ['is_present' => null, 'reason' => null, 'datetime' => null]]);
				}
				$attendance->save();
			}
		}
		$data = Registration::with(['attendances' => function ($attendance) use ($request) {
			$attendance->where('attendances.session_term_week_id', '=', $request->filters['current_week'])
				->leftJoin('holidays as h', function ($join) use ($request) {
					$join->on('h.holiday_date', '=', 'attendances.date')
						->where('h.session_term_id', '=', $request->filters['session_term_id']);
				})
				->select('attendances.*', 'h.*', 'h.id as holiday_id', 'attendances.id as id')->orderBy('attendances.date', 'asc');
		}])
			->with(['user' => function ($user) {
				$user->orderBy('lname', 'asc');
			}])
			->where(['registrations.class_school_id' => $class_id, 'session_term_id' => $active_session_term]);

		return response()->json(['status' => true, 'data' => $data->paginate(500)]);
	}


	public function mark_attendance(Request $request)
	{
		// return $request->all();
		$student = Registration::without(['class_school', 'school', 'subjects', 'session_term'])
			->where('id', $request->reg_id)->first();
		$student_info = $student->user->lname . " " . $student->user->fname . " " . $student->user->mname;

		$switchTime = $request->switchTime;
		$attendance = Attendance::where([
			'date' => $request->day,
			'registration_id' => $request->reg_id,
			'session_term_week_id' => $request->session_term_week_id
		])->first();

		if ($attendance) {
			$content = json_decode($attendance->content);
			if ($content->$switchTime->is_present === false) {
				$content->$switchTime->is_present = null;
			} else {
				$content->$switchTime->is_present = !$content->$switchTime->is_present;
			}
			$content->$switchTime->date = Carbon::now();

			$status = $content->$switchTime->is_present ? 'absent' : 'present';

			$attendance->update(['content' => json_encode($content)]);

			$morning_present = Attendance::where('registration_id', $request->reg_id)->whereJsonContains('content->morning->is_present', true)->count();
			$afternoon_present = Attendance::where('registration_id', $request->reg_id)->whereJsonContains('content->afternoon->is_present', true)->count();
			$days_present = $morning_present + $afternoon_present;

			$student->update(['total_attendance' => $days_present]);

			$messg = auth()->user()->fname . " " . auth()->user()->lname . " marked " . $student_info . " of " .
				$request->className . ", " . $status . " at " . $request->schoolName .
				" for " . $request->sessTerm . " on " . $request->day;
			activity()->log($messg);

			return response()->json(['status' => true, 'data' => true]);
		} else {
			return response()->json(['status' => false, 'data' => false], 404);
		}
	}

	public function promote_student(Request $request)
	{
		if (in_array($request->classId, [10, 13, 16])) {
			return response()->json(['status' => true, 'message' => 'These students cannot be promoted'], 500);
		}

		try {
			// Fetch all students once
			$uncheckedUserIds = $request->unchecked;

			$all_students = Registration::where([
				'school_id' => $request->school_id,
				'session_term_id' => $request->session_term_id,
				'class_school_id' => $request->class_school_id
			])->whereNotIn('user_id', $uncheckedUserIds)->get();
			// Determine the next session term ID and the new class ID
			$session_term_id = $request->session_term_id + 1;
			$checkClass = Classes::find($request->classId);
			$programme = $request->programme_id;
			$myClass = $request->classId + 1;

			if ($checkClass->name == 'NUR 2' || $checkClass->name == 'KG 1') {
				$programme = $request->programme_id + 1;
				if ($checkClass->name == 'KG 1') {
					$myClass++;
				}
			}

			// Get new class school ID
			$class = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->join('programmes as p', 'p.id', 'cp.programme_id')
				->join('classes as cl', 'cp.classes_id', 'cl.id')
				->select('class_schools.id as class_school_id')
				->where([
					'school_id' => $request->school_id,
					'cd.name' => 'A',
					'cl.id' => $myClass,
					'cp.programme_id' => $programme
				])->first();

			$newClassId = $class->class_school_id;

			// Update previous session term records to 'promoted'
			// Registration::whereIn('user_id', $all_students->pluck('user_id')->toArray())->where([
			//     'session_term_id' => $request->session_term_id,
			//     'class_school_id' => $request->class_school_id,
			//     'school_id' => $request->school_id
			// ])->update(['promotion_recommendation' => 'promoted']);
			foreach ($all_students as $key => $value) {
				$value->update([
					'promotion_recommendation' => 'promoted',
					'next_class_school' => $newClassId,
				]);

				Registration::updateOrCreate(
					[
						'user_id' => $value->user_id,
						'session_term_id' => $session_term_id,
					],
					[
						'school_id' => $value->school_id,
						'class_school_id' => $newClassId,
					]

				);
			};

			$unchecked_students = Registration::whereIn('user_id', $uncheckedUserIds)
				->where([
					'session_term_id' => $request->session_term_id,
					'school_id' => $request->school_id,
					'class_school_id' => $request->class_school_id,
				])->get();

			foreach ($unchecked_students as $key => $value) {
				$value->update([
					'promotion_recommendation' => 'not promoted',
					'next_class_school' =>  $request->class_school_id,

				]);

				Registration::updateOrCreate(
					[
						'user_id' => $value->user_id,
						'session_term_id' => $session_term_id,
					],
					[
						'school_id' => $value->school_id,
						'class_school_id' => $newClassId,
					]

				);
			};
		} catch (\Exception $e) {
			return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
		}

		return response()->json(['status' => true, 'message' => 'Action Successful'], 200);
	}




	public function calculateTotalAttendance($session_term)
	{
		Registration::without(['class_school', 'school', 'subjects', 'session_term'])
			->where(['session_term_id' => $session_term, 'is_calculated' => 'no'])
			->chunk(1000, function ($registrations) {
				foreach ($registrations as $registration) {
					$morning_present = Attendance::where('registration_id', $registration->id)->whereJsonContains('content->morning->is_present', true)->count();
					$afternoon_present = Attendance::where('registration_id', $registration->id)->whereJsonContains('content->afternoon->is_present', true)->count();
					$days_present = $morning_present + $afternoon_present;

					Registration::where('id', $registration->id)->update(['total_attendance' => $days_present, 'is_calculated' => 'yes']);
				}
			});

		return "DONE";
	}



	public function removeStudentFromClass(Request $request)
	{

		Registration::where([
			'user_id' => $request->filters['user_id'],
			'session_term_id' => $request->filters['session_term_id'],
			'school_id' => $request->filters['school_id']
		])
			->delete();
		return true;
	}

	public function registerSubject(Request $request)
	{
		$reg = Registration::where('id', $request->filters['reg_id'])->first();

		$division_id = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('classes as c', 'c.id', 'cp.classes_id')
			->where('class_schools.id', $reg->class_school_id)->first()->division_id;

		$subject = SchoolProgrammeSubject::join('programmes as p', 'p.id', 'school_programme_subjects.programme_id')
			->where('p.division_id', $division_id)
			->where('school_programme_subjects.school_id', $reg->school_id)
			->get();

		foreach ($subject as $key => $value) {
			CourseRegistration::updateOrCreate([
				'registration_id' => $request->filters['reg_id'],
				'subject_id' => $value->id,
				'session_term_id' => $request->filters['session_term_id']
			]);
		}
		return true;
	}

	public function registerAllSubject(Request $request)
	{
		try {
			//    get all the student in that class
			$allStudentInTheClass = Registration::where([
				'class_school_id' => $request->filters['class_school_id'],
				'session_term_id' => $request->filters['session_term_id']
			])->get();
			// get all the subject for that class
			$subjects = ProgrammeSubject::where('programme_id', $request->filters['programme_id'])->pluck('subject_id');
			foreach ($allStudentInTheClass as $key => $value) {
				$data = [];
				$courses =  CourseRegistration::where([
					'registration_id' => $value['id'],
					'session_term_id' => $request->filters['session_term_id']
				])
					->whereIn('subject_id', $subjects)->pluck('subject_id')->toArray();
				// prepare data for an insert
				foreach ($subjects as $key => $val) {
					if (!in_array($val, $courses)) {
						$data[$key]['registration_id'] = $value['id'];
						$data[$key]['subject_id'] = $val;
						$data[$key]['session_term_id'] = $request->filters['session_term_id'];
					}
				}
				CourseRegistration::upsert($data, ['registration_id', 'subject_id', 'session_term_id'], ['subject_id']);
			}

			return true;
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function registerSubjectForStudent(Request $request)
	{
		//    get all the student in that class
		$allStudentInTheClass = Registration::where([
			'class_school_id' => $request->filters['class_school_id'],
			'session_term_id' => $request->filters['session_term_id']
		])->get();

		foreach ($allStudentInTheClass as $key => $value) {
			$data = [];
			$courses =  CourseRegistration::where([
				'registration_id' => $value['id'],
				'session_term_id' => $request->filters['session_term_id']
			])
				->where('subject_id', $request->filters['subject_id'])->pluck('subject_id')->toArray();
			// prepare data for an insert

			if (!in_array($request->filters['subject_id'], $courses)) {
				$data[$key]['registration_id'] = $value['id'];
				$data[$key]['subject_id'] = $request->filters['subject_id'];
				$data[$key]['session_term_id'] = $request->filters['session_term_id'];
			}

			CourseRegistration::upsert($data, ['registration_id', 'subject_id', 'session_term_id'], ['subject_id']);
		}

		return true;
	}

	public function deRegisterSubjectForStudent(Request $request)
	{

		//    get all the student in that class
		$allStudentInTheClass = Registration::where([
			'class_school_id' => $request->filters['class_school_id'],
			'session_term_id' => $request->filters['session_term_id']
		])->pluck('id')->toArray();


		$courses =  CourseRegistration::whereIn('registration_id', $allStudentInTheClass)
			->where(['session_term_id' => $request->filters['session_term_id']])
			->where('subject_id', $request->filters['subject_id'])->delete();

		return true;
	}

	public function manageSubjects()
	{
		return Inertia::render('Core/Registration/ManageCourses');
	}

	public function manageElectiveSubjects()
	{
		return Inertia::render('Core/Registration/ManageElectiveCourses');
	}

	public function register_subject(Request $request)
	{
		$data = [
			'registration_id' => $request->reg_id,
			'session_term_id' => $request->sessTermId,
			'subject_id' => $request->subj_id
		];
		$course_reg = CourseRegistration::where($data)->exists();
		if ($course_reg) {
			CourseRegistration::where($data)->delete();
			return true;
		}
		CourseRegistration::create($data);
		return true;
	}

	public function download_registered_student(Request $request)
	{
		// return $request->all();
		$ses_term = $request->studentData[0]['session_term'];                                               //  get active session-term details
		$ses_term_name = $ses_term['session']['session_name'] . ' - ' . $ses_term['term']['term_name'];                                                        //  get session-term Id
		$lga = $request->lgaName;
		$school_category = $request->schoolCategory;
		$school_type = $request->schoolType;
		$registration = $request->studentData;
		$no_of_students =  count($registration);
		$row_number = ($no_of_students + 8) - 1;

		//  declare a new spreadsheet class
		$spreadsheet = new Spreadsheet();
		$security = $spreadsheet->getSecurity();

		$security->setLockWindows(true);
		$security->setLockStructure(true);
		$security->setWorkbookPassword("!Crownbirth2#");

		//  set workbook metadata
		$spreadsheet->getProperties()
			->setCreator('Student Register Downloas')
			->setLastModifiedBy("Admin")
			->setTitle("Student List for " . $ses_term_name)
			->setSubject("student")
			->setManager("8ukkjkii")
			->setDescription("Generated Registered student for " . $lga)
			->setKeywords("office 2007 openxml Student List ")
			->setCategory("Downloadable Student format ");


		//  get active sheet from the spreadsheet class
		$sheet = $spreadsheet->getActiveSheet();

		// $sheet->protectCells('A1:F7', 'James');     //  protect cell A1 to F7 with password to avoid editing
		$sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

		// Array containing different fomatting for cells
		$styleArray = [
			'font' => [
				'bold' => true,
			]
		];
		$sheet->getStyle('A1:G7')->applyFromArray($styleArray);     // set cells A2 to F7 to be bold by picking formatting from the style array

		$sheet->mergeCells('A1:G1');

		$sheet->getStyle('A1:G1')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

		$sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
		//  set non editable data to merged cells starting from cell A1
		$sheet->setCellValue('A1', 'OGUN STATE OF NIGERIA MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY ABEOKUTA.');
		$sheet->mergeCells('A2:G2');                                                //  merge cells A2 to F2
		$sheet->setCellValue('A2', 'Student Registration for ' . $lga . ' LGA');   //  set non editable data to merged cells starting from cell A2
		$sheet->mergeCells('A3:G3');                                                //  mege cells A3 to F3
		$sheet->setCellValue('A3', 'School Category:- ' . $school_category);                     //  set non editable data to merged cells starting from cell A3
		$sheet->mergeCells('A4:G4');                                                //  merge cells A4 to F4
		$sheet->setCellValue('A4', 'Session Term  :- ' . $ses_term_name);           //  set non editable data to merged cells starting from cell A4
		$sheet->mergeCells('A5:G5');                                                //  merge cells A5 to F5
		$sheet->setCellValue('A5', 'School Type:- ' . $school_type);                  //  set non editable data to merged cells starting from cell A5
		$sheet->mergeCells('A6:G6');                                                //  merge cells A6 to F6
		$sheet->setCellValue('A6', '');                                             //  set cell to be empty as a space starting from A6
		$sheet->setCellValue('A7', '#');                                            //  set cell A7 to hold serial number header
		$sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

		// auto generate serial numbers and fill into column A, starting from cell A8
		$number = 0;
		for ($cell = 8; $cell <= $row_number; $cell++) {
			$sheet->setCellValue('A' . $cell, $number += 1);
		}


		$sheet->setCellValue('B7', 'Student ID');           //  set cell B7 to non editable header (Student ID)
		$sheet->getColumnDimension('B')->setWidth(15);      //  set column width for column B
		$sheet->setCellValue('C7', 'Fullname');           //  set cell C7 to non editable header (First Name)
		$sheet->getColumnDimension('C')->setWidth(35);      //  set column width for column C
		$sheet->setCellValue('D7', 'Gender');                  //  set cell F7 to non editable header (Sex)
		$sheet->getColumnDimension('D')->setWidth(10);       //  set column width for column F
		$sheet->setCellValue('E7', 'Class');                  //  set cell F7 to non editable header (Sex)
		$sheet->getColumnDimension('E')->setWidth(35);       //  set column width for column F
		$sheet->setCellValue('F7', 'School');                  //  set cell F7 to non editable header (Sex)
		$sheet->getColumnDimension('F')->setWidth(30);       //  set column width for column F
		$sheet->setCellValue('G7', 'School code');                  //  set cell F7 to non editable header (Sex)
		$sheet->getColumnDimension('G')->setWidth(15);       //  set column width for column F

		//  auto fill student Details to appropriate column
		for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
			$sheet->setCellValue('B' . ($cell + 8), $registration[$cell]['userid']);         //  auto fill student sex starting from column F
			$sheet->setCellValue('C' . ($cell + 8), $registration[$cell]['lname'] . " " . $registration[$cell]['fname'] . " " . $registration[$cell]['mname']);
			$sheet->setCellValue('D' . ($cell + 8), $registration[$cell]['sex']);         //  auto fill student sex starting from column F
			$sheet->setCellValue('E' . ($cell + 8), $registration[$cell]['class_name'] . "-" . $registration[$cell]['class_desc_name'] . " (" . $registration[$cell]['progname'] . ")");
			$sheet->setCellValue('F' . ($cell + 8), $registration[$cell]['school_name']);
			$sheet->setCellValue('G' . ($cell + 8), $registration[$cell]['school_code']);
		}


		$writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

		//     set header info
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-disposition: attachment; filename=hello world.xlsx');
		header('Cache-Control: max-age=0');

		//  return spreadsheet to the client side for download
		return $writer->save('php://output');
	}


	public function exportToExcel(Request $request)
	{

		$registrations = Registration::without(['subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('programmes as p', 'p.id', 'cp.programme_id')
			->join('classes as c', 'c.id', 'cp.classes_id')
			->select(
				'registrations.*',
				'p.name as progname',
				'c.name as class_name',
				'cd.name as class_desc_name'
			);

		if ($request->has('filters')) {

			if (!is_null($request->input('filters.lga'))) {
				$registrations->whereHas('school', function ($q) use ($request) {
					$q->where('state_lga_id', $request->input('filters.lga'));
				});
			}
			if (!is_null($request->input('filters.school_category'))) {
				$registrations->whereHas('school', function ($q) use ($request) {
					$q->where('school_category', $request->input('filters.school_category'));
				});
			}
			if (!is_null($request->input('filters.school_category'))) {
				$registrations->whereHas('school', function ($q) use ($request) {
					$q->where('school_category', $request->input('filters.school_category'));
				});
			}
			if (!is_null($request->input('filters.school_type'))) {
				$registrations->whereHas('school', function ($q) use ($request) {
					$q->where('school_type_id', $request->input('filters.school_type'));
				});
			}
			if (!is_null($request->input('filters.school_id'))) {
				$registrations->where('registrations.school_id', $request->input('filters.school_id'));
			}
			if (!is_null($request->input('filters.session_term_id'))) {
				$registrations->where('registrations.session_term_id', $request->input('filters.session_term_id'));
			}
			if (!is_null($request->input('filters.class_school_id'))) {
				$registrations->where('registrations.class_school_id', $request->input('filters.class_school_id'));
			}

			if (!is_null($request->input('filters.programme_id'))) {
				$registrations->where('p.id', $request->input('filters.programme_id'));
			}
		}

		$registrations_data = $registrations->get()->toArray();

		$spreadsheet = new Spreadsheet();

		$security = $spreadsheet->getSecurity();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->getProtection()->setSheet(true);

		$security->setLockWindows(true);
		$security->setLockStructure(true);
		$security->setWorkbookPassword("!OpenToMe2#");

		// Set column widths
		$sheet->getColumnDimension('A')->setWidth(6);
		$sheet->getColumnDimension('B')->setWidth(30);
		$sheet->getColumnDimension('C')->setWidth(30);
		$sheet->getColumnDimension('D')->setWidth(30);
		$sheet->getColumnDimension('E')->setWidth(40);
		$sheet->getColumnDimension('F')->setWidth(30);
		$sheet->getColumnDimension('G')->setWidth(30);
		$sheet->getColumnDimension('H')->setWidth(30);
		$sheet->getColumnDimension('I')->setWidth(30);
		$sheet->getColumnDimension('J')->setWidth(30);
		$sheet->getColumnDimension('K')->setWidth(30);
		$sheet->getColumnDimension('L')->setWidth(30);
		$sheet->getColumnDimension('M')->setWidth(30);
		$sheet->getColumnDimension('N')->setWidth(30);
		$sheet->getColumnDimension('O')->setWidth(30);
		$sheet->getColumnDimension('P')->setWidth(30);

		$styleArray = [
			'font' => [
				'bold' => true,
			]
		];
		$sheet->getStyle('A1:P1')->applyFromArray($styleArray);

		// Set table header
		$sheet->setCellValue('A1', strtoupper('#'));
		$sheet->setCellValue('B1', strtoupper('Learners ID'));
		$sheet->setCellValue('C1', strtoupper('Surname'));
		$sheet->setCellValue('D1', strtoupper('First Name'));
		$sheet->setCellValue('E1', strtoupper('Other Name'));
		$sheet->setCellValue('F1', strtoupper('Sex'));
		$sheet->setCellValue('G1', strtoupper('Date of Birth'));
		$sheet->setCellValue('H1', strtoupper('State of Origin'));
		$sheet->setCellValue('I1', strtoupper('Religion'));
		$sheet->setCellValue('J1', strtoupper('Contact Address'));
		$sheet->setCellValue('K1', strtoupper('School Code'));
		$sheet->setCellValue('L1', strtoupper('School Name'));
		$sheet->setCellValue('M1', strtoupper('School Address'));
		$sheet->setCellValue('N1', strtoupper('School LGA'));
		$sheet->setCellValue('O1', strtoupper('School Type'));
		$sheet->setCellValue('P1', strtoupper('Current Class'));


		// Set table data
		foreach ($registrations_data as $key => $value) {
			//  dd($value->toArray());
			$sheet->setCellValue('A' . ($key + 2), ($key + 1));
			$sheet->setCellValue('B' . ($key + 2), $value['user']['userid']);
			$sheet->setCellValue('C' . ($key + 2), $value['user']['lname']);
			$sheet->setCellValue('D' . ($key + 2), $value['user']['fname']);
			$sheet->setCellValue('E' . ($key + 2), $value['user']['mname']);
			$sheet->setCellValue('F' . ($key + 2), $value['user']['sex']);
			$sheet->setCellValue('G' . ($key + 2), $value['user']['dob']);
			$sheet->setCellValue('H' . ($key + 2), (!is_null($value['user']['lga'])) ?  $value['user']['lga']['state']['stname'] . ' ' . $value['user']['lga']['lganame'] : '');
			$sheet->setCellValue('I' . ($key + 2), $value['user']['religion']);
			$sheet->setCellValue('J' . ($key + 2), $value['user']['address']);
			$sheet->setCellValue('K' . ($key + 2), $value['school']['school_code']);
			$sheet->setCellValue('L' . ($key + 2), $value['school']['school_name']);
			$sheet->setCellValue('M' . ($key + 2), $value['school']['address']);
			$sheet->setCellValue('N' . ($key + 2), $value['school']['lga']['lganame']);
			$sheet->setCellValue('O' . ($key + 2), $value['school']['school_category']);
			$sheet->setCellValue('P' . ($key + 2), $value['progname'] . ' ' . $value['class_name'] . ' ' . $value['class_desc_name']);
		}


		$writer = new Xlsx($spreadsheet);

		// set header info
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-disposition: attachment; filename=Transaction_report.xlsx');
		header('Cache-Control: max-age=0');

		return $writer->save('php://output');
	}

	public function remove_unregistered_subjects(Request $request)
	{
		$class_school_id = $request->class_school_id;
		$session_term_id = $request->session_term_id;
		$programme_id = $request->programme_id;
		$school_id = $request->schoolId;

		try {
			//code...
			DB::transaction(function () use ($session_term_id, $school_id, $class_school_id, $programme_id) {
				DB::table('course_registrations as cr')
					->join('registrations as r', 'cr.registration_id', 'r.id')
					->where([
						'cr.session_term_id' => $session_term_id,
						'r.school_id' => $school_id,
						'r.class_school_id' => $class_school_id
					])
					->whereNotIn(
						'cr.subject_id',
						DB::table('school_programme_subjects as sps')
							->where([
								'sps.programme_id' => $programme_id,
								'sps.school_id' => $school_id
							])
							->pluck('sps.subject_id')->toArray()
					)
					->delete();

				DB::table('course_registrations as cr')
					->join('registrations as reg', 'reg.id', '=', 'cr.registration_id')
					->leftJoin('results as res', 'res.course_reg_id', '=', 'cr.id')
					->where('reg.school_id', '=', $school_id)
					->where('cr.session_term_id', '=', $session_term_id)
					->where('reg.class_school_id', $class_school_id)
					->whereNull('res.ca')
					->delete();

				return true;
			});
		} catch (\Throwable $th) {
			return response()->json(['messqge' => $th->getMessage()], 400);
		}
	}

	public function resolveDomain(Request $request)
	{
		try {
			DB::table('attendance_affective_psychomotor as af')
				->join('registrations as r', 'r.id', '=', 'af.registration_id')
				->join('schools as sch', 'sch.id', '=', 'r.school_id')
				->where('sch.school_code', '=', $request->schoolCode)
				->where('r.session_term_id', '=', $request->sess_term_id)
				->where('af.affective', '=', '[]')
				->orWhere('af.psychomotor', '=', '[]')
				->delete();

			return true;
		} catch (\Throwable $th) {
			return response()->json(['message' => $th->getMessage()], 400);
		}
	}
}
>>>>>>> 32f0298ae1f9710aab45e70bb2d93b176634684c
