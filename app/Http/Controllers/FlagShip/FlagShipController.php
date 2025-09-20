<?php

namespace App\Http\Controllers\FlagShip;

use Carbon\Carbon;
use App\Models\User;
use Inertia\Inertia;
use Ramsey\Uuid\Uuid;
use App\Models\School;
use App\Models\SchoolWebhook;
use App\Models\Session;
use App\Models\Student;
use App\Models\LinRequest;
use App\Models\ClassSchool;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\FlagshipSchool;
use App\Models\FlagShipSchoolEnquiry;
use App\Models\Guardian;
use App\Models\GuardianWard;
use App\Models\StudentNumberManager;
use Illuminate\Support\Composer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;


class FlagShipController extends Controller
{
	public function index()
	{
		return Inertia::render('FlagShip/Admin/Index');
	}


	public function getFlagShipSchool(Request $request)
	{
		try {
			$active_session_term = getActiveSessionTerm();

			$flagshipschools = School::leftJoin('flagship_schools', 'flagship_schools.school_id', 'schools.id')
				->where('is_model', 'yes')
				->join('state_lgas as lga', 'lga.id', 'schools.state_lga_id')

				->leftJoin(
					DB::raw("(SELECT school_id, COUNT(*) as total_teachers 
									 FROM teachers 
									 GROUP BY school_id) as teacher_counts"),
					'teacher_counts.school_id',
					'=',
					'schools.id'
				)

				->leftJoin(
					DB::raw("(SELECT school_id, 
											COUNT(*) as total_students, 
											SUM(CASE WHEN sex = 'male' THEN 1 ELSE 0 END) as total_male_students, 
											SUM(CASE WHEN sex = 'female' THEN 1 ELSE 0 END) as total_female_students 
									 FROM users 
									 JOIN students ON users.id = students.user_id 
									 GROUP BY school_id) as student_counts"),
					'student_counts.school_id',
					'=',
					'schools.id'
				)

				->leftJoin('appointments as app', function ($join) use ($active_session_term) {
					$join->on('app.school_id', '=', 'schools.id')
						->where('app.session_term_id', '=', $active_session_term->id);
				})
				->leftJoin('positions as pos', 'pos.id', '=', 'app.position_id')
				->leftJoin('users as principal', 'principal.id', '=', 'app.user_id')

				->select(
					'schools.id as school_id',
					'schools.school_name as school_name',
					'schools.school_code as school_code',
					// 'schools.school_email as school_email',
					// 'schools.school_phone as school_phone',
					'schools.school_category as school_category',
					'schools.school_logo as school_logo',
					'schools.address',
					'flagship_schools.year_founded',
					'flagship_schools.school_email as school_email',
					'flagship_schools.school_phone as school_phone',
					'flagship_schools.school_mission',
					'flagship_schools.school_address',
					'flagship_schools.school_vision',
					'flagship_schools.brief_history',
					'flagship_schools.school_capacity',
					'flagship_schools.recent_accomplishments',
					'flagship_schools.developmental_plan',
					'flagship_schools.safety_and_security',
					'flagship_schools.extra_curricular_focus',
					'flagship_schools.hostel_facilities_images',
					'flagship_schools.learners_images',
					'flagship_schools.school_views_images',
					'flagship_schools.facilities_images',
					'flagship_schools.feedback_and_contact',
					'flagship_schools.teacher_learner_relationship',
					'flagship_schools.club_voluntary_images',
					'flagship_schools.front_view_images',
					'lga.lganame',
					DB::raw("COALESCE(total_teachers, 0) as total_no_of_teachers"),
					DB::raw("COALESCE(total_students, 0) as total_no_of_students"),
					DB::raw("COALESCE(total_male_students, 0) as total_no_of_male"),
					DB::raw("COALESCE(total_female_students, 0) as total_no_of_female"),
					DB::raw("COALESCE(CONCAT(principal.fname, ' ', principal.mname, ' ', principal.lname), app.display_name) as principal_incharge")
				)
				->groupBy(
					'schools.id'
				)
				->orderBy('schools.school_name', 'asc');

			if ($request->has('filters')) {
				$search = $request->input('filters.search');
				if (!is_null($search)) {
					$flagshipschools = $flagshipschools->where(function ($query) use ($search) {
						$query->where('schools.school_code', 'like', '%' . $search . '%')
							->orWhere('schools.school_name', 'like', '%' . $search . '%')
							->orWhere('schools.school_email', 'like', '%' . $search . '%')
							->orWhere('schools.school_category', 'like', '%' . $search . '%');
					});
				}
			}


			return response()->json(['status' => true, 'data' => $flagshipschools->get()], 200);
		} catch (\Throwable $th) {
			return response()->json(['status' => false, 'error' => $th->getMessage()], 500);
		}
	}
	public function uploadAvatar($originalImage, $path, $name, $custum_resize = null)
	{
		$destination = storage_path('app/public/' . $path);

		if (!File::isDirectory($destination)) {
			File::makeDirectory($destination, 0777, true, true);
		}

		$thumbnailImage = Image::make($originalImage);

		if ($custum_resize !== null) {
			$thumbnailImage->resize($custum_resize['width'], $custum_resize['height']);
		}

		$thumbnailImage->save($destination . $name . '.png', 100, 'png');

		// Return the asset URL.
		return asset('storage/' . $path . $thumbnailImage->basename);
	}



	public function submitData(Request $request)
	{
		try {
			// Initialize image arrays
			$facilityImages = [];
			$learnersImages = [];
			$schoolViewsImages = [];
			$clubVoluntaryImages = [];
			$hostelFacilitiesImages = [];
			$frontViews = [];

			// Fetch existing flagship data if it exists
			$flagship = FlagshipSchool::where('school_id', $request->school_id)->first();

			$data = $request->only([
				'feedback_and_contact',
				'teacher_learner_relationship',
				'school_name',
				'school_address',
				'school_id',
				'school_code',
				'school_mission',
				'school_vision',
				'brief_history',
				'school_capacity',
				'total_no_of_students',
				'total_no_of_male',
				'total_no_of_female',
				'recent_accomplishments',
				'safety_and_security',
				'developmental_plan',
				'extra_curricular_focus',
				'year_founded',
				'principal_incharge',
				'total_no_of_teacher',
				'school_phone',
				'school_email'
			]);

			if ($request->hasFile('hostel_facilities_images') && !is_string($request->input('hostel_facilities_images'))) {
				$arrIndex = $request->hostel_facilities_images_idx;
				$files = $request->file('hostel_facilities_images');

				$convert_json = !is_null($flagship) ? json_decode($flagship->hostel_facilities_images, true) : [];

				foreach ($files as $key => $file) {
					$idx = $arrIndex[$key];
					$convert_json[$idx] = $this->uploadAvatar($file, "flagship/{$request->school_code}/", "hostel_facility_" . ($idx + 1));
				}

				$hostelFacilitiesImages = $convert_json;
			}

			if ($request->hasFile('facilities_images') && !is_string($request->input('facilities_images'))) {
				$arrIndex = $request->facilities_images_idx;
				$files = $request->file('facilities_images');

				$convert_json = !is_null($flagship) ? json_decode($flagship->facilities_images, true) : [];

				foreach ($files as $key => $file) {
					$idx = $arrIndex[$key];
					$convert_json[$idx] = $this->uploadAvatar($file, "flagship/{$request->school_code}/", "facility_" . ($idx + 1));
				}

				$facilityImages = $convert_json;
			}

			if ($request->hasFile('front_view_images') && !is_string($request->input('front_view_images'))) {
				$arrIndex = $request->front_view_images_idx;
				$files = $request->file('front_view_images');

				$convert_json = !is_null($flagship) ? json_decode($flagship->front_view_images, true) : [];

				foreach ($files as $key => $file) {
					$idx = $arrIndex[$key];
					$convert_json[$idx] = $this->uploadAvatar($file, "flagship/{$request->school_code}/", "front_view_" . ($idx + 1));
				}

				$frontViews = $convert_json;
			}

			if ($request->hasFile('learners_images') && !is_string($request->input('learners_images'))) {
				$arrIndex = $request->learners_images_idx;
				$files = $request->file('learners_images');

				$convert_json = !is_null($flagship) ? json_decode($flagship->learners_images, true) : [];

				foreach ($files as $key => $file) {
					$idx = $arrIndex[$key];
					$convert_json[$idx] = $this->uploadAvatar($file, "flagship/{$request->school_code}/", "learner_" . ($idx + 1));
				}

				$learnersImages = $convert_json;
			}

			if ($request->hasFile('school_views_images') && !is_string($request->input('school_views_images'))) {
				$arrIndex = $request->school_views_images_idx;
				$files = $request->file('school_views_images');

				$convert_json = !is_null($flagship) ? json_decode($flagship->school_views_images, true) : [];

				foreach ($files as $key => $file) {
					$idx = $arrIndex[$key];
					$convert_json[$idx] = $this->uploadAvatar($file, "flagship/{$request->school_code}/", "school_view_" . ($idx + 1));
				}

				$schoolViewsImages = $convert_json;
			}

			if ($request->hasFile('club_voluntary_images') && !is_string($request->input('club_voluntary_images'))) {
				$arrIndex = $request->club_voluntary_images_idx;
				$files = $request->file('club_voluntary_images');

				$convert_json = !is_null($flagship) ? json_decode($flagship->club_voluntary_images, true) : [];

				foreach ($files as $key => $file) {
					$idx = $arrIndex[$key];
					$convert_json[$idx] = $this->uploadAvatar($file, "flagship/{$request->school_code}/", "club_voluntary_" . ($idx + 1));
				}

				$clubVoluntaryImages = $convert_json;
			}


			// Prepare image data for storing in JSON columns
			$data['hostel_facilities_images'] = !empty($hostelFacilitiesImages) ? json_encode($hostelFacilitiesImages) : ($flagship->hostel_facilities_images ?? null);
			$data['learners_images'] = !empty($learnersImages) ? json_encode($learnersImages) : ($flagship->learners_images ?? null);
			$data['school_views_images'] = !empty($schoolViewsImages) ? json_encode($schoolViewsImages) : ($flagship->school_views_images ?? null);
			$data['club_voluntary_images'] = !empty($clubVoluntaryImages) ? json_encode($clubVoluntaryImages) : ($flagship->club_voluntary_images ?? null);
			$data['facilities_images'] = !empty($facilityImages) ? json_encode($facilityImages) : ($flagship->facilities_images ?? null);
			$data['front_view_images'] = !empty($frontViews) ? json_encode($frontViews) : ($flagship->front_view_images ?? null);
			// Update or create flagship school record
			$flagship = FlagshipSchool::updateOrCreate(
				['school_id' => $request->school_id],
				$data
			);

			return response()->json(['status' => true, 'data' => $flagship->fresh()]);
		} catch (\Throwable $th) {
			return response()->json(['status' => false, 'message' => $th->getMessage()], 500);
		}
	}


	public function make_enquiry(Request $request)
	{
		$request->validate([
			'name' => 'required',
			'email' => 'required|email',
			'message' => 'required',
			'subject' => 'required',
			'flagship_school_id' => 'required',
		]);

		$enquiry = new FlagShipSchoolEnquiry();
		$enquiry->name = $request->name;
		$enquiry->email = $request->email;
		$enquiry->message = $request->message;
		$enquiry->subject = $request->subject;
		$enquiry->flagship_school_id = $request->flagship_school_id;
		$enquiry->save();

		return response()->json(['status' => true, 'message' => 'Enquiry submitted successfully. We will get back to you shortly.'], 200);
	}

	public function changeFile(Request $request)
	{
		try {


			$flagship = FlagshipSchool::where('school_id', $request->school_id)->first();
			$facilityImages = [];
			$learnersImages = [];
			$schoolViewsImages = [];
			$clubVoluntaryImages = [];
			$hostelFacilitiesImages = [];
			$frontViews = [];


			if (!is_null($flagship)) {
				if ($request->file('hostel_facilities_image')) {

					$check_column = $flagship->hostel_facilities_images;
					$file = $request->file('hostel_facilities_image');
					$arrIndex = $request->arrIndex;

					if (!is_null($check_column)) {
						$convert_json = json_decode($check_column, true);

						if ($arrIndex >= 0 && $arrIndex < count($convert_json)) {
							$existingFilePath = "flagship/{$request->school_code}/" . basename($convert_json[$arrIndex]);
							if (Storage::disk('public')->exists($existingFilePath)) {
								Storage::disk('public')->delete($existingFilePath);
							} else {
								dd('File not found: ' . $existingFilePath);
							}

							$convert_json[$arrIndex] = uploadAvater(
								$file,
								"flagship/{$request->school_code}/",
								"hostel_facility_" . ($arrIndex + 1),
								true
							);
						}

						$hostelFacilitiesImages = json_encode($convert_json);
					}
				}

				if ($request->file('facilities_image')) {

					$check_column = $flagship->facilities_images;
					$file = $request->file('facilities_image');
					$arrIndex = $request->arrIndex;

					if (!is_null($check_column)) {
						$convert_json = json_decode($check_column, true);

						if ($arrIndex >= 0 && $arrIndex < count($convert_json)) {
							$existingFilePath = "flagship/{$request->school_code}/" . basename($convert_json[$arrIndex]);
							if (Storage::disk('public')->exists($existingFilePath)) {
								Storage::disk('public')->delete($existingFilePath);
							} else {
								dd('File not found: ' . $existingFilePath);
							}

							$convert_json[$arrIndex] = uploadAvater(
								$file,
								"flagship/{$request->school_code}/",
								"facility_" . ($arrIndex + 1),
								true
							);
						}

						$facilityImages = json_encode($convert_json);
					}
				}

				if ($request->file('learners_image')) {

					$check_column = $flagship->learners_images;
					$file = $request->file('learners_image');
					$arrIndex = $request->arrIndex;

					if (!is_null($check_column)) {
						$convert_json = json_decode($check_column, true);

						if ($arrIndex >= 0 && $arrIndex < count($convert_json)) {
							$existingFilePath = "flagship/{$request->school_code}/" . basename($convert_json[$arrIndex]);
							if (Storage::disk('public')->exists($existingFilePath)) {
								Storage::disk('public')->delete($existingFilePath);
							} else {
								dd('File not found: ' . $existingFilePath);
							}

							$convert_json[$arrIndex] = uploadAvater(
								$file,
								"flagship/{$request->school_code}/",
								"learner_" . ($arrIndex + 1),
								true
							);
						}

						$learnersImages = json_encode($convert_json);
					}
				}

				if ($request->file('club_voluntary_image')) {

					$check_column = $flagship->club_voluntary_images;
					$file = $request->file('club_voluntary_image');
					$arrIndex = $request->arrIndex;

					if (!is_null($check_column)) {
						$convert_json = json_decode($check_column, true);

						if ($arrIndex >= 0 && $arrIndex < count($convert_json)) {
							$existingFilePath = "flagship/{$request->school_code}/" . basename($convert_json[$arrIndex]);
							if (Storage::disk('public')->exists($existingFilePath)) {
								Storage::disk('public')->delete($existingFilePath);
							} else {
								dd('File not found: ' . $existingFilePath);
							}

							$convert_json[$arrIndex] = uploadAvater(
								$file,
								"flagship/{$request->school_code}/",
								"club_voluntary_" . ($arrIndex + 1),
								true
							);
						}

						$clubVoluntaryImages = json_encode($convert_json);
					}
				}
				if ($request->file('school_views_image')) {

					$check_column = $flagship->school_views_images;
					$file = $request->file('school_views_image');
					$arrIndex = $request->arrIndex;

					if (!is_null($check_column)) {
						$convert_json = json_decode($check_column, true);

						if ($arrIndex >= 0 && $arrIndex < count($convert_json)) {
							$existingFilePath = "flagship/{$request->school_code}/" . basename($convert_json[$arrIndex]);
							if (Storage::disk('public')->exists($existingFilePath)) {
								Storage::disk('public')->delete($existingFilePath);
							} else {
								dd('File not found: ' . $existingFilePath);
							}

							$convert_json[$arrIndex] = uploadAvater(
								$file,
								"flagship/{$request->school_code}/",
								"school_view_" . ($arrIndex + 1),
								true
							);
						}

						$schoolViewsImages = json_encode($convert_json);
					}
				}
				if ($request->file('front_view_image')) {

					$check_column = $flagship->front_view_images;
					$file = $request->file('front_view_image');
					$arrIndex = $request->arrIndex;

					if (!is_null($check_column)) {
						$convert_json = json_decode($check_column, true);

						if ($arrIndex >= 0 && $arrIndex < count($convert_json)) {
							$existingFilePath = "flagship/{$request->school_code}/" . basename($convert_json[$arrIndex]);
							if (Storage::disk('public')->exists($existingFilePath)) {
								Storage::disk('public')->delete($existingFilePath);
							} else {
								dd('File not found: ' . $existingFilePath);
							}

							$convert_json[$arrIndex] = uploadAvater(
								$file,
								"flagship/{$request->school_code}/",
								"front_view_" . ($arrIndex + 1),
								true
							);
						}

						$frontViews = json_encode($convert_json);
					}
				}

				$data['hostel_facilities_images'] = $hostelFacilitiesImages;
				$data['facilities_images'] = $facilityImages;
				$data['club_voluntary_images'] = $clubVoluntaryImages;
				$data['learners_images'] = $learnersImages;
				$data['school_views_images'] = $schoolViewsImages;
				$data['front_view_images'] = $frontViews;

				$flagship->save();
				$flagship->fresh();
				return response()->json(['status' => true, 'message' => 'file changed successfully'], 200);
			} else {
				return response()->json(['status' => false, 'message' => 'Flagship school not found'], 404);
			}
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}
	public function removeFile(Request $request)
	{
		try {
			$flagship = FlagshipSchool::where('school_id', $request->school_id)->first();
			$facilityImages = null;
			$learnersImages = null;
			$schoolViewsImages = null;
			$clubVoluntaryImages = null;
			$hostelFacilitiesImages = null;
			$frontViews = null;
			$req_coulmn = $request->req_coulmn;

			if (!is_null($flagship)) {
				switch ($req_coulmn) {
					case 'hostel_facilities_images':
						$check_column = $flagship->hostel_facilities_images;
						break;
					case 'facilities_images':
						$check_column = $flagship->facilities_images;
						break;
					case 'learners_images':
						$check_column = $flagship->learners_images;
						break;
					case 'club_voluntary_images':
						$check_column = $flagship->club_voluntary_images;
						break;
					case 'school_views_images':
						$check_column = $flagship->school_views_images;
						break;
					case 'front_view_images':
						$check_column = $flagship->front_view_images;
						break;
					default:
						return response()->json(['status' => false, 'message' => 'Invalid column specified'], 400);
				}

				if (!is_null($check_column)) {
					$convert_json = json_decode($check_column, true);
					$arrIndex = $request->arrIndex;

					if ($arrIndex >= 0 && $arrIndex < count($convert_json)) {
						$existingFilePath = "flagship/{$request->school_code}/" . basename($convert_json[$arrIndex]);
						if (Storage::disk('public')->exists($existingFilePath)) {
							Storage::disk('public')->delete($existingFilePath);
							unset($convert_json[$arrIndex]);
							$convert_json = array_values($convert_json);

							// Update the corresponding field
							switch ($req_coulmn) {
								case 'hostel_facilities_images':
									$hostelFacilitiesImages = json_encode($convert_json);
									$flagship->hostel_facilities_images = $hostelFacilitiesImages;
									break;
								case 'facilities_images':
									$facilityImages = json_encode($convert_json);
									$flagship->facilities_images = $facilityImages;
									break;
								case 'learners_images':
									$learnersImages = json_encode($convert_json);
									$flagship->learners_images = $learnersImages;
									break;
								case 'club_voluntary_images':
									$clubVoluntaryImages = json_encode($convert_json);
									$flagship->club_voluntary_images = $clubVoluntaryImages;
									break;
								case 'school_views_images':
									$schoolViewsImages = json_encode($convert_json);
									$flagship->school_views_images = $schoolViewsImages;
									break;
								case 'front_view_images':
									$frontViews = json_encode($convert_json);
									$flagship->front_view_images = $frontViews;
									break;
							}
						} else {
							return response()->json(['status' => false, 'message' => 'File not found: ' . $existingFilePath], 404);
						}
					}
				}

				// Save the flagship school with updated image fields
				$flagship->save();
				$flagship->fresh();


				return response()->json(['status' => true, 'message' => 'File removed successfully'], 200);
			} else {
				return response()->json(['status' => false, 'message' => 'Flagship school not found'], 404);
			}
		} catch (\Throwable $th) {
			return response()->json(['status' => false, 'message' => $th->getMessage()], 500);
		}
	}


	public function flagship()
	{
		return view('FlagShip.flagship');
	}
	public function aboutUs()
	{
		try {
			$total_students_data = School::leftJoin('flagship_schools', 'flagship_schools.school_id', 'schools.id')
				->where('is_model', 'yes')
				->join('state_lgas as lga', 'lga.id', 'schools.state_lga_id')
				->select(
					'schools.id as school_id',
					'schools.school_name as school_name',
					'schools.school_code as school_code',
					'schools.school_email as school_email',
					'schools.school_phone as school_phone',
					'schools.school_category as school_category',
					'schools.school_logo as school_logo',
					'schools.address',
					'flagship_schools.year_founded',
					'flagship_schools.school_mission',
					'flagship_schools.school_vision',
					'flagship_schools.brief_history',
					'flagship_schools.school_capacity',
					'flagship_schools.total_no_of_teacher',
					'flagship_schools.total_no_of_students',
					'flagship_schools.total_no_of_male',
					'flagship_schools.total_no_of_female',
					'flagship_schools.recent_accomplishments',
					'flagship_schools.developmental_plan',
					'flagship_schools.safety_and_security',
					'flagship_schools.extra_curricular_focus',
					'flagship_schools.hostel_facilities_images',
					'flagship_schools.learners_images',
					'flagship_schools.school_views_images',
					'flagship_schools.facilities_images',
					'flagship_schools.feedback_and_contact',
					'flagship_schools.teacher_learner_relationship',
					'flagship_schools.club_voluntary_images',
					'lga.lganame'
				)->orderBy('schools.school_name', 'asc')
				->get();




			$total_flagship_schools = $total_students_data->count();


			return view('FlagShip.aboutUs', compact('total_flagship_schools'));
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}
	public function school($school_id)
	{
		try {
			$active_session_term = getActiveSessionTerm();
			$total_students_data = School::leftJoin('flagship_schools', 'flagship_schools.school_id', 'schools.id')
				->where('is_model', 'yes')
				->where('schools.id', $school_id)

				->leftJoin(
					DB::raw("(SELECT school_id, COUNT(*) as total_teachers 
								 FROM teachers 
								 GROUP BY school_id) as teacher_counts"),
					'teacher_counts.school_id',
					'=',
					'schools.id'
				)

				->leftJoin(
					DB::raw("(SELECT school_id, 
										COUNT(*) as total_students, 
										SUM(CASE WHEN sex = 'male' THEN 1 ELSE 0 END) as total_male_students, 
										SUM(CASE WHEN sex = 'female' THEN 1 ELSE 0 END) as total_female_students 
								 FROM users 
								 JOIN students ON users.id = students.user_id 
								 GROUP BY school_id) as student_counts"),
					'student_counts.school_id',
					'=',
					'schools.id'
				)

				->leftJoin('appointments as app', function ($join) use ($active_session_term) {
					$join->on('app.school_id', '=', 'schools.id')
						->where('app.session_term_id', '=', $active_session_term->id);
				})
				->leftJoin('positions as pos', 'pos.id', '=', 'app.position_id')
				->leftJoin('users as principal', 'principal.id', '=', 'app.user_id')

				->join('state_lgas as lga', 'lga.id', 'schools.state_lga_id')
				->select(
					'schools.id as school_id',
					'schools.school_name as school_name',
					'schools.school_code as school_code',
					// 'schools.school_email as school_email',
					// 'schools.school_phone as school_phone',
					'schools.school_category as school_category',
					'schools.school_logo as school_logo',
					'schools.address',
					'flagship_schools.school_email',
					'flagship_schools.school_phone',
					'flagship_schools.school_address',
					'flagship_schools.year_founded',
					'flagship_schools.school_mission',
					'flagship_schools.school_vision',
					'flagship_schools.brief_history',
					'flagship_schools.school_capacity',
					'flagship_schools.recent_accomplishments',
					'flagship_schools.developmental_plan',
					'flagship_schools.safety_and_security',
					'flagship_schools.extra_curricular_focus',
					'flagship_schools.hostel_facilities_images',
					'flagship_schools.learners_images',
					'flagship_schools.school_views_images',
					'flagship_schools.facilities_images',
					'flagship_schools.feedback_and_contact',
					'flagship_schools.teacher_learner_relationship',
					'flagship_schools.club_voluntary_images',
					'flagship_schools.front_view_images',
					'flagship_schools.id as flagship_id',
					'lga.lganame',
					DB::raw("COALESCE(total_teachers, 0) as total_no_of_teachers"),
					DB::raw("COALESCE(total_students, 0) as total_no_of_students"),
					DB::raw("COALESCE(total_male_students, 0) as total_no_of_male"),
					DB::raw("COALESCE(total_female_students, 0) as total_no_of_female"),
					DB::raw("COALESCE(CONCAT(principal.fname, ' ', principal.mname, ' ', principal.lname), app.display_name) as principal_incharge")
				)
				->groupBy(
					'schools.id'
				)
				->get();
			if ($total_students_data->isEmpty() || is_null($total_students_data[0]['flagship_id'])) {
				return view('FlagShip.school', ['error' => 'School Web App Information Yet To Be Uploaded']);
			}

			$total_no_of_teachers = 0;
			$total_students = 0;
			$total_male = 0;
			$total_female = 0;


			foreach ($total_students_data as $school) {
				$total_no_of_teachers += $school->total_no_of_teachers;
				$total_students += $school->total_no_of_students;
				$total_male += $school->total_no_of_male;
				$total_female += $school->total_no_of_female;
				$result = array_merge(
					json_decode($school->hostel_facilities_images, true) ?? [],
					json_decode($school->club_voluntary_images, true) ?? [],
					json_decode($school->facilities_images, true) ?? [],
					json_decode($school->school_views_images, true) ?? []
				);
			}

			$total_flagship_schools = $total_students_data->count();
			$total_flag_ship_students = $total_students;
			$total_flag_ship_teachers = $total_no_of_teachers;
			$total_flag_ship_male_learners = $total_male;
			$total_flag_ship_female_learners = $total_female;
			$gallery = $result;
			$banners = json_decode($school->school_views_images, true) ?? [];
			$front_view = json_decode($school->front_view_images, true) ?? [];


			return view('FlagShip.school', compact(['front_view', 'total_students_data', 'banners', 'gallery', 'total_flagship_schools', 'total_flag_ship_teachers', 'total_flag_ship_students', 'total_flag_ship_male_learners', 'total_flag_ship_female_learners']));
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function flagShipSchoolEnquiry(Request $request)
	{
		try {

			// Validate the request data
			$request->validate([
				'flagship_school_id' => 'required|exists:flagship_schools,id',
				'name' => 'required|string|max:255',
				'email' => 'required|email|max:255',
				'subject' => 'required|string|max:255',
				'message' => 'required|string',
			]);

			// Create a new contact record
			FlagShipSchoolEnquiry::create([
				'flagship_school_id' => $request->input('flagship_school_id'),
				'name' => $request->input('name'),
				'email' => $request->input('email'),
				'subject' => $request->input('subject'),
				'message' => $request->input('message'),
			]);

			// Flash a success message to the session
			return redirect()->back()->with('success', 'Your enquiry has been submitted successfully!');
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}

	public function contactUs()
	{
		return view('FlagShip.contact');
	}
	public function getFlagShipSchoolAnalytics()
	{
		try {
			$active_session_term = getActiveSessionTerm();


			$total_students_data = School::leftJoin('flagship_schools', 'flagship_schools.school_id', 'schools.id')
				->where('is_model', 'yes')
				->leftJoin(
					DB::raw("(SELECT school_id, COUNT(*) as total_teachers 
									 FROM teachers 
									 GROUP BY school_id) as teacher_counts"),
					'teacher_counts.school_id',
					'=',
					'schools.id'
				)

				->leftJoin(
					DB::raw("(SELECT school_id, 
											COUNT(*) as total_students, 
											SUM(CASE WHEN sex = 'male' THEN 1 ELSE 0 END) as total_male_students, 
											SUM(CASE WHEN sex = 'female' THEN 1 ELSE 0 END) as total_female_students 
									 FROM users 
									 JOIN students ON users.id = students.user_id 
									 GROUP BY school_id) as student_counts"),
					'student_counts.school_id',
					'=',
					'schools.id'
				)

				->leftJoin('appointments as app', function ($join) use ($active_session_term) {
					$join->on('app.school_id', '=', 'schools.id')
						->where('app.session_term_id', '=', $active_session_term->id);
				})
				->leftJoin('positions as pos', 'pos.id', '=', 'app.position_id')
				->leftJoin('users as principal', 'principal.id', '=', 'app.user_id')
				->join('state_lgas as lga', 'lga.id', 'schools.state_lga_id')
				->select(
					'schools.id as school_id',
					'schools.school_name as school_name',
					'schools.school_code as school_code',
					// 'schools.school_email as school_email',
					// 'schools.school_phone as school_phone',
					'schools.school_category as school_category',
					'schools.school_logo as school_logo',
					'schools.address',
					'flagship_schools.school_email as school_email',
					'flagship_schools.school_phone as school_phone',
					'flagship_schools.year_founded',
					'flagship_schools.school_mission',
					'flagship_schools.school_vision',
					'flagship_schools.brief_history',
					'flagship_schools.school_capacity',
					'flagship_schools.recent_accomplishments',
					'flagship_schools.developmental_plan',
					'flagship_schools.safety_and_security',
					'flagship_schools.extra_curricular_focus',
					'flagship_schools.hostel_facilities_images',
					'flagship_schools.learners_images',
					'flagship_schools.school_views_images',
					'flagship_schools.facilities_images',
					'flagship_schools.feedback_and_contact',
					'flagship_schools.teacher_learner_relationship',
					'flagship_schools.club_voluntary_images',
					'flagship_schools.front_view_images',
					'lga.lganame',
					DB::raw("COALESCE(total_teachers, 0) as total_no_of_teachers"),
					DB::raw("COALESCE(total_students, 0) as total_no_of_students"),
					DB::raw("COALESCE(total_male_students, 0) as total_no_of_male"),
					DB::raw("COALESCE(total_female_students, 0) as total_no_of_female"),
					DB::raw("COALESCE(CONCAT(principal.fname, ' ', principal.mname, ' ', principal.lname), app.display_name) as principal_incharge")
				)->orderBy('schools.school_name', 'asc')
				->get();


			$total_students = 0;
			$total_male = 0;
			$total_female = 0;
			$total_no_of_teachers = 0;


			foreach ($total_students_data as $school) {
				$total_students += $school->total_no_of_students;
				$total_flag_ship_teachers = $total_no_of_teachers;
				$total_male += $school->total_no_of_male;
				$total_female += $school->total_no_of_female;
			}

			$data = [
				'total_flagship_schools' => $total_students_data->count(),
				'total_flag_ship_students' => $total_students,
				'total_flag_ship_teachers' => $total_flag_ship_teachers,
				'total_flag_ship_male_learners' => $total_male,
				'total_flag_ship_female_learners' => $total_female,
			];


			return response()->json(['status' => true, 'data' => $data], 200);
		} catch (\Throwable $th) {
			return $th->getMessage();
		}
	}
}
