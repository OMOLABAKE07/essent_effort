<?php

namespace App\Http\Controllers;

use App\Models\OgunTeach;
use App\Models\OgunTeachBatch;
use App\Models\OgunTeachCentre;
use App\Models\School;
use App\Models\StateLga;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSchool;
use App\Models\TeachQualification;
use App\Models\TeachScreeningCentre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Carbon\Carbon;
use Mpdf\Tag\Sub;
use Spatie\Permission\Contracts\Role;
use Spatie\Permission\Models\Role as ModelsRole;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class OgunTeachController extends Controller
{
	public function downloadTeachAttendance($centre_id)
	{
		$teach_attendance = TeachScreeningCentre::select('users.*', 'users.id as uu_id', 'ogun_teach_centres.*', 'ogun_teach_centres.id as id', 'teach_screening_centres.sit_no')->join('ogun_teach_centres', 'ogun_teach_centres.id', '=', 'teach_screening_centres.centre_id')
			->join('users', 'users.id', '=', 'teach_screening_centres.user_id')->where('teach_screening_centres.centre_id', $centre_id)->get();
		// return $teach_attendance;
		$spreadsheet = new Spreadsheet();

		$spreadsheet->getProperties()
			->setCreator("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY SCREENING TEST EXAMINATION FOR APPLICANTS AS OGUNTEACH INTERNS 	")
			->setLastModifiedBy("Admin")
			->setTitle("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA")
			->setSubject(" (ATTENDANCE SHEET)")
			//  ->setManager("8ukkjkii")
			->setDescription("DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS")
			->setKeywords("office 2007 openxml ATTENDANCE SHEET ")
			->setCategory("downloadable format");



		$sheet = $spreadsheet->getActiveSheet();

		$sheet->protectCells('A1:A10', 'Olamideerdtfyghj');
		$sheet->getProtection()->setSheet(true);
		//unlocking Cells



		// $spreadsheet->getActiveSheet()->getStyle('F8')
		// 	->getProtection()
		// 	->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


		// $spreadsheet->getActiveSheet()->getStyle('G8')
		// 	->getProtection()
		// 	->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


		$styleArray = [
			'font' => [
				'bold' => true,
			]
		];


		$sheet->mergeCells('B1:P1');
		$sheet->getStyle('B1:P1')->getFont()->setSize(17);
		$sheet->setCellValue('B1', strtoupper("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA"));
		$sheet->getStyle('B1:P1')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getStyle('B1:P1')->applyFromArray($styleArray);


		$sheet->mergeCells('B2:P2');
		$sheet->getStyle('B2:P2')->getFont()->setSize(17);
		$sheet->setCellValue('B2', strtoupper("SCREENING TEST EXAMINATION FOR APPLICANTS AS OGUNTEACH INTERNS"));
		$sheet->getStyle('B1:P2')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getStyle('B2:P2')->applyFromArray($styleArray);



		$sheet->mergeCells('B4:P4');
		$sheet->getStyle('B4:P4')->getFont()->setSize(17);
		$sheet->setCellValue('B4', strtoupper("(ATTENDANCE SHEET)"));
		$sheet->getStyle('B1:P4')->getAlignment()->setHorizontal('center')->setWrapText(true);
		$sheet->getStyle('B4:P4')->applyFromArray($styleArray);



		$sheet->mergeCells('B4:P4');
		$sheet->getStyle('B4:P4')->getFont()->setSize(17);
		$sheet->setCellValue('B4', strtoupper("(ATTENDANCE SHEET)"));
		$sheet->getStyle('B4:P4')->getFont()->setSize(17);
		$sheet->getStyle('B4:P4')->applyFromArray($styleArray);




		$sheet->mergeCells('B6:P6');
		$sheet->setCellValue('B6', strtoupper("NAME OF CENTRE") . ':' . '  ' . strtoupper($teach_attendance[0]["centre_name"]));
		$sheet->getStyle('B6:P6')->getFont()->setSize(15);
		$sheet->getStyle('B6:P6')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getStyle('B6:P6')->applyFromArray($styleArray);



		$sheet->getStyle('B8')->getFont()->setSize(14);
		$sheet->setCellValue('B8', strtoupper("S/N"));
		$sheet->getStyle('B8')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getStyle('B8')->applyFromArray($styleArray);



		$sheet->getStyle('C8')->getFont()->setSize(14);
		$sheet->setCellValue('C8', strtoupper("OGT_NUMBER"));
		$sheet->getStyle('C8')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getStyle('C8')->applyFromArray($styleArray);



		$sheet->getStyle('D8')->getFont()->setSize(14);
		$sheet->setCellValue('D8', strtoupper("FULL NAME"));
		$sheet->getStyle('D8')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getStyle('D8')->applyFromArray($styleArray);



		$sheet->getStyle('E8')->getFont()->setSize(14);
		$sheet->setCellValue('E8', strtoupper("SEAT NUMBER"));
		$sheet->getStyle('E8')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getProtection()->setSheet(true);
		$sheet->getStyle('E8')->applyFromArray($styleArray);


		$sheet->getStyle('F8')->getFont()->setSize(14);
		$sheet->setCellValue('F8', strtoupper("SIGNATURE"));
		$sheet->getStyle('F8')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getStyle('F8')->applyFromArray($styleArray);



		$sheet->getStyle('G8')->getFont()->setSize(14);
		$sheet->setCellValue('G8', strtoupper("EXAMINATION SCORE"));
		$sheet->getStyle('G8')->getAlignment()->setHorizontal('left')->setWrapText(true);
		$sheet->getStyle('G8')->applyFromArray($styleArray);






		//SETTING WIDTH
		$sheet->getColumnDimension('A')->setWidth(5);
		$sheet->getColumnDimension('B')->setWidth(5);
		$sheet->getColumnDimension('C')->setWidth(20);
		$sheet->getColumnDimension('D')->setWidth(50);
		$sheet->getColumnDimension('E')->setWidth(30);
		$sheet->getColumnDimension('F')->setWidth(30);
		$sheet->getColumnDimension('G')->setWidth(30);

		// $break = ' \r\n ' ;
		for ($i = 0; $i < count($teach_attendance); $i++) {
			$sheet->setCellValue('B' . (8 + ($i + 1)), $i + 1)->getStyle('B' . (8 + ($i + 1)));

			$sheet->setCellValue('C' . (8 + ($i + 1)), strtoupper($teach_attendance[$i]["userid"]));

			$sheet->setCellValue('D' . (8 + ($i + 1)), strtoupper($teach_attendance[$i]["lname"]) . ' ' . strtoupper($teach_attendance[$i]["fname"]) . ' ' . strtoupper($teach_attendance[$i]["mname"]));
			$sheet->setCellValue('E' . (8 + ($i + 1)), strtoupper($teach_attendance[$i]["sit_no"]));

			// getStyle('F8:G8')

			$spreadsheet->getActiveSheet()->getStyle('F' . (8 + $i + 1))
				->getProtection()
				->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


			$spreadsheet->getActiveSheet()->getStyle('G' . (8 + $i + 1))
				->getProtection()
				->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
		}

		$writer = new Xlsx($spreadsheet);

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-disposition: attachment; filename=hello world.xlsx');
		header('Cache-Control: max-age=0');

		if (ob_get_contents())
			ob_end_clean();

		//return spreadsheet to the client side for download
		$excel = $writer->save('php://output');
		return response()->json($excel);
	}
	public function index()
	{
		// return view('/inactive');
		return Inertia::render('OgunTeachAuth/register');
	}

	public function forgotOgNumber()
	{

		// return view('/inactive');
		return Inertia::render('OgunTeachAuth/passwords/forgotogtno');
	}

	public function teach()
	{
		return view('/inactive');

		return Inertia::render('ogunTeach/Teach');
	}
	public function RegisterProspectiveTeacher(Request $request)
	{
		$user = '';
		$request->validate([
			'lname' => 'required',
			'fname' => 'required',
			'mname' => 'required',
			'email' => 'required|unique:users',
			'phone' => 'required|unique:users',
			'password' => 'required',
			'password_confirmation' => ['required', 'same:password'],

		]);

		DB::transaction(function () use ($request, $user) {
			$user = User::create([
				'fname' => $request->fname,
				'lname' => $request->lname,
				'mname' => $request->mname,
				'email' => $request->email,
				'phone' => $request->phone,
				'password' => Hash::make($request->password),
				'user_type_id' => 7,
				'email_verified_at' => Carbon::now(),
				'userid' => generateOgunTeachNumber(),
			]);

			// attach role agent to created agent
			$roles = ModelsRole::where('name', 'ogun_teach')->first();
			$user->roles()->attach($roles);

			Auth::loginUsingId($user->id);
		});
		return true;
	}

	public function Setup(Request $request)
	{
		return Inertia::render('ogunTeach/Admin/Setup/Index');
	}

	public function login()
	{
		// return view('/inactive');
		return Inertia::render('OgunTeachAuth/login');
	}

	public function forgot_password()
	{
		// return view('/inactive');
		return Inertia::render('OgunTeachAuth/passwords/email');
	}

	public function admin()
	{
		return Inertia::render('ogunTeach/Admin/Index');
	}

	public function addQualification(Request $request)
	{
		$request->validate([
			'school_name' => 'required',
			'from_year' => 'required',
			'to_year' => 'required',
			'sch_type' => 'required',
		]);
		$qualification = OgunTeach::create([
			"user_id" => Auth::user()->id,
			"school_name" => $request->school_name,
			"from_year" => $request->from_year,
			"to_year" => $request->to_year,
			"education_level" => $request->education_level,
			"sch_type" => $request->sch_type,
			"qualification" => $request->qualification,
			"grade" => $request->grade,
			"specialization" => $request->specialization,
		]);

		return response()->json(['message' => 'Qualification created successfully'], 200);
	}
	public function AdminAddQualification(Request $request)
	{
		// dd($request->all());
		$request->validate([
			'school_name' => 'required',
			'from_year' => 'required',
			'to_year' => 'required',
			'sch_type' => 'required',
		]);
		$qualification = OgunTeach::create([
			"user_id" => $request->user_id,
			"school_name" => $request->school_name,
			"from_year" => $request->from_year,
			"to_year" => $request->to_year,
			"education_level" => $request->education_level,
			"sch_type" => $request->sch_type,
			"qualification" => $request->qualification,
			"grade" => $request->grade,
			"specialization" => $request->specialization,
		]);

		return response()->json(['message' => 'Qualification created successfully'], 200);
	}

	public function fetchSubjects(Request $request)
	{
		$subjects = Subject::query();

		if ($request->division == 'SUBEB') {
			$subjects->where('division_id', 4);
		}
		if ($request->division == 'TESCOM') {
			$subjects->where('division_id', 5);
		}
		if ($request->division == 'TECHNICAL') {
			$subjects->where('division_id', 5);
		}

		return response()->json(['message' => 'All Subjects', 'subjects' => $subjects->get()], 200);
	}
	public function editQualification(Request $request, $id)
	{
		$qualification = OgunTeach::where('id', $id)->update([
			"school_name" => $request->school_name,
			"from_year" => $request->from_year,
			"to_year" => $request->to_year,
			"education_level" => $request->education_level,
			"sch_type" => $request->sch_type,
			"qualification" => $request->qualification,
			"grade" => $request->grade,
			"specialization" => $request->specialization,
		]);

		return response()->json(['message' => 'Qualification updated successfully'], 200);
	}


	public function getQualification(Request $request)
	{
		$qualification = OgunTeach::with('users')->where('user_id', Auth::user()->id)->get();

		return response()->json(['qualifications' => $qualification, 'message' => 'All Qualification'], 200);
	}

	public function getQualificationForUser(Request $request)
	{
		$qualification = OgunTeach::with('users')->where('user_id', $request->id)->get();

		return response()->json(['qualifications' => $qualification, 'message' => 'All Qualification'], 200);
	}

	public function deleteQualification($id)
	{
		$qualification = OgunTeach::where(['id' => $id, 'user_id' => Auth::user()->id])->first();
		if (!empty($qualification)) {
			$qualification->delete();
			return response()->json(['message' => 'Action Successful'], 200);
		}
		return response()->json(['message' => 'Qualification does not exist'], 500);
	}

	public function get_origin_state_lgas($state_of_origin_id)
	{
		$all_states = StateLga::select('*')->where('state_id', $state_of_origin_id)->get();
		if ($all_states) {
			return response()->json($all_states, 200);
		}
		return response()->json("Unable to Fetch State List", 405);
	}

	public function updateData(Request $request)
	{
		$request->validate([
			'sex' => 'required',
			'image' => 'required',
			'religion' => 'required',
			'lga_id' => 'required',
			'category_choice' => 'required',
			'post_lga_id' => 'required',
			'major_subject_id' => 'required',
			'minor_subject_id' => 'required',
			'years_of_experience' => 'required',
		]);
		$check = OgunTeach::where('user_id', Auth::user()->id)->get();

		if (count($check) < 1) {
			return response()->json(['message' => 'Kindly Add Your Qualification'], 500);
		}

		try {


			DB::transaction(function () use ($request) {
				$path = 'avatars/prospective_user/';

				$user = User::where('id', $request->id)->first();

				if (empty($user)) {
					return response()->json(['message' => 'User does not exist'], 500);
				}

				$check = User::where(function ($query) use ($request) {
					$query->where('email', $request->email)
						->orWhere('phone', $request->phone);
				})->first();

				if (empty($check)) {
					$user->email = $request->email;
					$user->phone = $request->phone;
				}
				$user->dob = $request->dob;
				$user->sex = $request->sex;
				$user->religion = $request->religion;
				$user->lga_id = $request->lga_id;
				$user->address = $request->address;
				if ($request->image) {
					if (check_base64_image($request->image)) {
						$user->image =  uploadAvater($request->image, $path, uniqid());
					} elseif (is_null($request->image)) {
						$user->image = "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";
					}
				}
				$user->save();
				// Fetch the batch that is currently active and has 'is_current' set to 'yes'
				$currentBatch = OgunTeachBatch::where('status', 'active')
				->where('is_current', 'yes')
				->first();

				// If a current batch is found, include its batch_id in the qualifications update
				$batchId = $currentBatch ? $currentBatch->id : null;

				TeachQualification::updateOrcreate(
					["user_id" => Auth::user()->id],
					[
						"user_id" => Auth::user()->id,
						"category_choice" => $request->category_choice,
						"lga_id" => $request->post_lga_id,
						"major_subject_id" => $request->major_subject_id,
						"minor_subject_id" => $request->minor_subject_id,
						"years_of_experience" => $request->years_of_experience,
						"profile_complete" => 'true',
						"batch_id" => $batchId, 
					]
				);
			});
		} catch (\Exception $e) {
			return $e->getMessage();
		}
		// return response()->json(['message' => 'Action Successful'], 200);
	}
	public function adminPpdateData(Request $request)
	{


		$check = OgunTeach::where('user_id', $request['id'])->get();
		if (is_null($check)) {
			return response()->json(['message' => 'User Is Not An Ogun teach Applicant'], 500);
		}

		try {


			DB::transaction(function () use ($request) {
				$path = 'avatars/prospective_user/';

				$user = User::where('id', $request['id'])->first();

				if (empty($user)) {
					return response()->json(['message' => 'User does not exist'], 500);
				}

				$check = User::where(function ($query) use ($request) {
					$query->where('email', $request['email'])
						->orWhere('phone', $request['phone']);
				})->first();

				if (empty($check)) {
					$user->email = $request['email'];
					$user->phone = $request['phone'];
				}
				$user->fname = $request['fname'];
				$user->lname = $request['lname'];
				$user->mname = $request['mname'];
				$user->dob = $request['dob'];
				$user->sex = $request['sex'];
				$user->religion = $request['religion'];
				$user->lga_id = $request['lga_id'];
				$user->address = $request['address'];

				if (!filter_var($request['image'], FILTER_VALIDATE_URL)) {
					if ($request['image']) {
						if (check_base64_image($request['image'])) {
							$user->image =  uploadAvater($request['image'], $path, uniqid());
						} elseif (is_null($request->image)) {
							$user->image = "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";
						}
					}
				}
				$user->save();
				// dd($request['years_of_experience']);

				TeachQualification::updateOrcreate(
					["user_id" => $request['id']],
					[
						"user_id" => $request['id'],
						"category_choice" => $request['category_choice'],
						"lga_id" => $request['post_lga_id'],
						"major_subject_id" => $request['major_subject_id'],
						"minor_subject_id" => $request['minor_subject_id'],
						"years_of_experience" => $request['years_of_experience'],
						"profile_complete" => 'true'
					]
				);
			});
		} catch (\Exception $e) {
			return $e->getMessage();
		}
		return response()->json(['message' => 'Updated Successful'], 200);
	}

	public function completeProfile()
	{
		$teach_qualifications = TeachQualification::where('user_id', Auth::user()->id)->first();

		if (empty($teach_qualifications)) {
			return response()->json(['message' => 'Record does not exist'], 500);
		}

		$teach_qualifications->profile_complete = 'true';
		$teach_qualifications->save();
	}

	public function getTeachQualification(Request $request)
	{

		$teach_qualifications =  TeachQualification:: join('ogun_teach_batches as bat', 'teach_qualifications.batch_id', 'bat.id')
		->leftJoin('teach_screening_centres as otb','otb.user_id', 'teach_qualifications.user_id' )
		->where('bat.is_current', 'yes')
			->where('teach_qualifications.user_id', Auth::user()->id)->first();
		return response()->json(['teach_qualifications' => $teach_qualifications, 'message' => 'All Data'], 200);
		// return $teach_qualifications;
	}

	public function batchStatus(Request $request)
	{
		$batch_status = OgunTeachBatch::where(['is_current' => 'yes'])->first();
		return $batch_status;

	}

	public function allApplicants(Request $request)
	{

		$prospective_teachers =  User::whereHas('roles', function ($query) {
			$query->where('name', 'ogun_teach');
		});

		if ($request->has('filters')) {
			if (!is_null($request->input('filters.lga'))) {
				$prospective_teachers->whereHas('teach_qualification', function ($query) use ($request) {
					$query->where('lga_id', $request->input('filters.lga'));
				});;
			}
			if (!is_null($request->input('filters.cat'))) {
				$prospective_teachers->whereHas('teach_qualification', function ($query) use ($request) {
					$query->where('category_choice', $request->input('filters.cat'));
				});;
			}
			if (!is_null($request->input('filters.batchStatus'))) {
				$prospective_teachers->whereHas('teach_qualification', function ($query) use ($request) {
					$query->where('batch_id', $request->input('filters.batchStatus'));
				});;
			}
			if (!is_null($request->input('filters.search'))) {
				$searchTerm = $request->input('filters.search');

				$prospective_teachers->where(function ($query) use ($searchTerm) {
					$query->where('fname', 'like', '%' . $searchTerm . '%')
						->orWhere('lname', 'like', '%' . $searchTerm . '%')
						->orWhere('mname', 'like', '%' . $searchTerm . '%')
						->orWhere('email', 'like', '%' . $searchTerm . '%')
						->orWhere('userid', 'like', '%' . $searchTerm . '%');
				});
			}
		}

		return response()->json(['prospective_teachers' => $prospective_teachers->orderBy('created_at', 'desc')->paginate(100), 'message' => 'All Prospective Teachers'], 200);
		// return $teach_qualifications;
	}

	public function analytics(Request $request)
	{
		$batchStatus = $request->input('filters.batchStatus');
		$analytics = User::selectRaw(
			'COUNT(*) as total_applicants,
				SUM(CASE WHEN sex = "male" THEN 1 ELSE 0 END) as total_male,
				SUM(CASE WHEN sex = "female" THEN 1 ELSE 0 END) as total_female,
				SUM(CASE WHEN (teach_qualifications.profile_complete = "false" OR teach_qualifications.profile_complete IS NULL) THEN 1 ELSE 0 END) as total_pending_applicants,
				SUM(CASE WHEN sex = "male" AND (teach_qualifications.profile_complete = "false" OR teach_qualifications.profile_complete IS NULL) THEN 1 ELSE 0 END) as total_pending_male,
				SUM(CASE WHEN sex = "female" AND (teach_qualifications.profile_complete = "false" OR teach_qualifications.profile_complete IS NULL) THEN 1 ELSE 0 END) as total_pending_female,
				SUM(CASE WHEN teach_qualifications.profile_complete = "true" THEN 1 ELSE 0 END) as total_approved_applicants,
				SUM(CASE WHEN sex = "male" AND teach_qualifications.profile_complete = "true" THEN 1 ELSE 0 END) as total_approved_male,
				SUM(CASE WHEN sex = "female" AND teach_qualifications.profile_complete = "true" THEN 1 ELSE 0 END) as total_approved_female,

				SUM(CASE WHEN teach_qualifications.category_choice = "SUBEB" THEN 1 ELSE 0 END) as total_applied_subeb,
				SUM(CASE WHEN teach_qualifications.category_choice = "SUBEB" and sex = "male" THEN 1 ELSE 0 END) as total_applied_subeb_male,
				SUM(CASE WHEN teach_qualifications.category_choice = "SUBEB"  and sex = "female" THEN 1 ELSE 0 END) as total_applied_subeb_female,
				SUM(CASE WHEN teach_qualifications.category_choice = "TESCOM" THEN 1 ELSE 0 END) as total_applied_tescom,
				SUM(CASE WHEN teach_qualifications.category_choice = "TESCOM"  and sex = "male" THEN 1 ELSE 0 END) as total_applied_tescom_male,
				SUM(CASE WHEN teach_qualifications.category_choice = "TESCOM"  and sex = "female" THEN 1 ELSE 0 END) as total_applied_tescom_female,

				SUM(CASE WHEN teach_qualifications.is_enrolled = "true" AND teach_qualifications.profile_complete = "true" THEN 1 ELSE 0 END) as enrolled,
				SUM(CASE WHEN sex = "male" AND teach_qualifications.is_enrolled = "true" THEN 1 ELSE 0 END) as total_enrolled_male,
				SUM(CASE WHEN sex = "female" AND teach_qualifications.is_enrolled = "true" THEN 1 ELSE 0 END) as total_enrolled_female,
				SUM(CASE WHEN teach_qualifications.is_enrolled = "true" THEN 1 ELSE 0 END) as total_approved_enrolled
				'
		)

			->whereHas('roles', function ($query) {
				$query->where('name', 'ogun_teach');
			})
			->leftJoin('teach_qualifications', 'users.id', '=', 'teach_qualifications.user_id');

		// Apply the batchStatus filter if it's provided
		if ($batchStatus) {
			$analytics->where('teach_qualifications.batch_id', $batchStatus); // Adjust this field based on your database schema
		}

		$analytics = $analytics->first(); // Execute the query

		return $analytics;
	}

	public function reverseApplication($id)
	{
		$teach_qualifications =  TeachQualification::where('user_id', $id)->first();
		if (empty($teach_qualifications)) {
			return response()->json(['message' => 'Record does not exist'], 500);
		}

		$teach_qualifications->profile_complete = 'false';
		$teach_qualifications->save();

		return response()->json(['message' => 'Action Sucessful'], 200);
	}

	public function resetPassword($id)
	{
		$user =  User::where('id', $id)->first();
		if (empty($user)) {
			return response()->json(['message' => 'User does not exist'], 500);
		}

		$user->password = Hash::make(12345678);
		$user->save();

		return response()->json(['message' => 'Action Sucessful'], 200);
	}
	public function school_get(Request $request)
	{
		// dd($request->all());
		$schools = School::select('id', 'school_name');

		if ($request->user()->ministry_staff) {

			switch ($request->user()->ministry_staff->ministry_staff_category) {
				case 'subeb':
					$schools->where('schools.school_type_id',  1);
					break;
				case 'tescom':
					$schools->where('schools.school_type_id', '>', 1);
					break;

				default:
					# code...
					break;
			}
		}

		if ($request->has('filters')) {
			if (!is_null($request->input('filters.lga'))) {
				$schools->where('state_lga_id', $request->input('filters.lga'));
			}

			if (!is_null($request->input('filters.school_category'))) {
				$schools->where('school_category', $request->input('filters.school_category'));
			}

			if (!is_null($request->input('filters.school_type'))) {
				$schools->where('school_type_id', $request->input('filters.school_type'));
			}
		}
		if (request()->input("filters.sch_choice")) {
			$schools->where('is_model', 'yes');
		}
		return response()->json(['status' => true, 'data' => $schools->get()]);
	}

	public function enrolTeacher(Request $request)
	{
		$user =  User::where('id', $request->id)->first();
		if (empty($user)) {
			return response()->json(['message' => 'User does not exist'], 500);
		}

		$teach = TeachQualification::where(['user_id' => $user->id, "profile_complete" => "true"])->first();
		if (empty($teach)) {
			return response()->json(['message' => 'Not an Ogun TEACh candidate or yet to complete application'], 500);
		}

		Teacher::updateOrCreate(
			[
				'user_id' => $user->id
			],
			[
				'user_id' => $user->id,
				'type' => 'teaching',
				'school_id' => $request->school_id
			]
		);

		$teacher_school = TeacherSchool::updateOrCreate(
			[
				'user_id' => $user->id,
				'session_term_id' => getActiveSessionTerm()->id,
			],
			[
				'user_id' => $user->id,
				'session_term_id' => getActiveSessionTerm()->id,
				'school_id' => $request->school_id
			]
		);

		$roles = ModelsRole::whereIn('name', ['teacher', 'user'])->get();
		$ogun_teach_role = ModelsRole::where('name', 'ogun_teach')->first();
		if ($ogun_teach_role) {
			$user->roles()->detach($ogun_teach_role);
		}
		foreach ($roles as $key => $role) {
			$record = DB::select("SELECT * FROM `model_has_roles` where model_id = '$user->id' and role_id = $role->id");
			if (empty($record))
				$user->roles()->attach($role);
		}

		$teach->is_enrolled = 'true';
		$user->user_type_id = 3;
		$user->save();
		$teach->save();
		return response()->json(['message' => 'Action Sucessful'], 200);
	}

	public function generateOgunTeachNumber($id)
	{
		$user =  User::where('id', $id)->first();
		if (empty($user)) {
			return response()->json(['message' => 'User does not exist'], 500);
		}

		$user->userid = generateOgunTeachNumber();
		$user->save();

		return response()->json(['message' => 'Action Sucessful'], 200);
	}



	public function get_form_user_details(Request $request)
	{

		// 		$prospective_teachers =  User::where(['user_type_id' => '7', 'id' => Auth::user()->id]);
		$prospective_teachers =  User::where(['id' => Auth::user()->id]);
		$prospective_teachers->whereHas('teach_qualification', function ($query) {
			$query->where('profile_complete', 'true');
		});
		return response()->json(['prospective_teachers' => $prospective_teachers->first(), 'message' => ' Prospective Teacher'], 200);
		// return $teach_qualifications;
	}

	public function printform()
	{
		return Inertia::render('ogunTeach/PrintForm');
	}

	public function printslip()
	{
		return Inertia::render('ogunTeach/PrintSlip');
	}

	public function getOgNumber(Request $request)
	{
		$user = User::where(['lname' => $request->surname, 'dob' => $request->date, 'user_type_id' => 7])->first();

		if ($user) {
			if (is_null($user->userid)) {
				return response()->json(['message' => 'This user does not have an OG Number'], 500);
			}
			return response()->json(['user' => $user, 'message' => 'User retrieved successfully'], 200);
		}

		return response()->json(['message' => 'This user does not exist'], 500);
	}

	public function getEmail(Request $request)
	{
		$user = User::where(['userid' => $request->ogtno])->first();

		if ($user) {
			$user->password = Hash::make('12345678');
			$user->save();
			return response()->json(['user' => $user, 'message' => 'Operation Sucessfull'], 200);
		}

		return response()->json(['message' => 'This user does not exist'], 500);
	}

	public function ResetPasswordToDefault(Request $request)
	{
		$user = User::where(['email' => $request->email])->first();

		if ($user) {
			if (is_null($user->userid)) {
				return response()->json(['message' => 'This user does not Exist'], 500);
			}
			return response()->json(['user' => $user, 'message' => 'User retrieved successfully'], 200);
		}

		return response()->json(['message' => 'This user does not exist'], 500);
	}

	public function getScoreInfo()
	{
		$userid = request()->user()->userid;
		$teachScoreInfo = DB::select("SELECT * FROM teach_previous_data where userid = '$userid'");

		return $teachScoreInfo[0] ?? false;
	}

	public function centre(Request $request)
	{
		return Inertia::render('ogunTeach/Centre');
	}

	public function allCentre(Request $request)
	{

		$centres =  OgunTeachCentre::with('lga');

		if ($request->has('filters')) {
			if (!is_null($request->input('filters.lga'))) {
				$centres->where('lga_id', $request->input('filters.lga'));
			}
			if (!is_null($request->input('filters.search'))) {
				$searchTerm = $request->input('filters.search');
				$centres->where('centre_name', 'like', '%' . $searchTerm . '%');
			}

			if (!is_null($request->input('filters.batchStatus'))) {
				$batchStatus = $request->input('filters.batchStatus');
				$centres->where('batch_id', 'like', '%' . $batchStatus . '%');
			}
		}

		return response()->json(['centres' => $centres->orderBy('created_at', 'desc')->paginate(40), 'message' => 'All Centres Teachers'], 200);
	}

	public function CreateCentre(Request $request)
	{
		$request->validate([
			'centre_name' => 'required',
			'batchStatus' => 'required',
			'quota' => 'required',
		]);

		$centre = OgunTeachCentre::create([
			"centre_name" => $request->centre_name,
			"batch_id" => $request->batchStatus,
			"quota" => $request->quota,
			"quota_used" => 0,
		]);

		return response()->json(['status' => true, 'message' =>  'Centre created successfully'], 200);
	}

	public function UpdateCentre(Request $request, $centre_id)
	{

		$centre = OgunTeachCentre::where('id', $centre_id)->first();
		if (empty($centre)) {
			return response()->json(['status' => false, 'message' =>  'Centre does not exist'], 404);
		}
		$centre->centre_name = $request->centre_name;
		// $centre->lga_id = $request->lga_id;
		$centre->quota = $request->quota;

		$centre->save();
		return response()->json(['status' => true, 'message' =>  'Centre updated successfully'], 200);
	}

	public function DeleteCentre(Request $request, $centre_id)
	{
		$centre = OgunTeachCentre::where('id', $centre_id)->delete();
		return response()->json(['status' => true, 'message' =>  'Centre deleted successfully'], 200);
	}

	public function getCentre(Request $request, $lga_id = null)
	{
		DB::beginTransaction();
		try {
			DB::raw('LOCK TABLES ogun_teach_centres READ');

			$centre = OgunTeachCentre::with('batch')
			->whereHas('batch', function ($query) {
				$query->where('is_current', 'yes');
			})->get();

			DB::commit();
			DB::raw('UNLOCK TABLES');

			return response()->json([
				'status' => true,
				'centre' => $centre,
				'message' => 'Centre updated successfully'
			], 200);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json(['status' => false, 'message' => 'An error occurred'], 500);
		}
	}

	public function updateCentreQuota(Request $request)
	{
		DB::beginTransaction();
		DB::raw('LOCK TABLES ogun_teach_centres WRITE');
		$check = TeachScreeningCentre::where('user_id', Auth::user()->id)->first();
		if ($check) {
			return response()->json(['status' => false, 'message' =>  'You have selected a center before'], 404);
		}
		$centre = OgunTeachCentre::where('id', $request->centre_id)->first();
		if (empty($centre)) {
			return response()->json(['message' =>  'Centre does not exist'], 404);
		}
		DB::transaction(
			function () use ($request, $centre) {
				$screening_centre = TeachScreeningCentre::create([
					"user_id" => Auth::user()->id,
					"centre_id" => $request->centre_id
				]);

				$centre->increment('quota_used');

				$quota_used = $centre->quota_used;

				// Determine the number of zeros to pad based on the length of quota_used
				$num_zeros = 4 - strlen((string)$quota_used);

				// Pad the quota_used with the appropriate number of zeros
				$quota_used_padded = str_repeat('0', $num_zeros) . $quota_used;
				$screening_centre->sit_no = $quota_used_padded;

				$screening_centre->save();
			}
		);
		DB::commit();
		DB::raw('UNLOCK TABLES');
		return response()->json(['status' => true,  'message' =>  'Opration Sucessful'], 200);
	}

	public function checkQuota($centre_id)
	{
		//
		$check = OgunTeachCentre::where('id', $centre_id)->first();

		if ($check->quota_used >= $check->quota) {
			return response()->json(['status' => false,  'message' =>  'The selected center has reached its quota limit. Kindly, select another center'], 200);
		}
	}


	// Store a newly created resource in storage
	public function CreateBatch(Request $request)
	{
		// Validate request data
		$validatedData = $request->validate([
			'name' => 'required|string|max:255',
			'status' => 'required|in:active,inactive',
			'is_current' => 'required|in:yes,no',
		]);

		if ($validatedData['status'] === 'active' || $validatedData['is_current'] === 'yes') {
			OgunTeachBatch::where('status', 'active')
			->update(['status' => 'inactive', 'is_current' => 'no']);
		}

		// Create a new batch
		$batch = OgunTeachBatch::create($validatedData);

		return response()->json([
			'message' => 'Batch created successfully',
			'batch' => $batch,
		]);

	}
	public function GetSetup()
	{
		return OgunTeachBatch::all();
	}

	public function UpdateBatch(Request $request, $id)
	{
		$batch = OgunTeachBatch::findOrFail($id);

		$validated = $request->validate([
			'name' => 'sometimes|string|max:255',
			'status' => 'sometimes|in:active,inactive',
			'is_current' => 'required|in:yes,no',

		]);

		// Check if the batch is being set to current (is_current = 'yes')
		if ($validated['is_current'] === 'yes') {
			// Set all other batches to not current
			OgunTeachBatch::where('id', '!=', $id) // Exclude the current batch
				->update(['is_current' => 'no']);
		}
		$batch->update($validated);

		return response()->json($batch, 200);
	}

	public function getBatch(Request $request)
	{
		$batch = OgunTeachBatch::get();
		return $batch;
	}

}
