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


	public function getFlagShipSchool()
	{
		$flagshipschools = School::leftJoin('flagship_schools', 'flagship_schools.school_id', 'schools.id')->where('is_model', 'yes')
			->select(
				'schools.id as school_id',
				'schools.school_name as school_name',
				'schools.school_code as school_code',
				'schools.school_category as school_category',
				'schools.school_logo as school_logo',
				'schools.address',
				'flagship_schools.year_founded',
				'flagship_schools.school_mission',
				'flagship_schools.school_vision',
				'flagship_schools.brief_history',
				'flagship_schools.school_capacity',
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
			)
			->get();
		return response()->json(['status' => true, 'data' => $flagshipschools], 200);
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
			]);

			// Handle hostel facilities images
			if ($request->hasFile('hostel_facilities_images') && !is_string($request->input('hostel_facilities_images'))) {
				$files = $request->file('hostel_facilities_images');
				foreach ($files as $file) {
					$hostelFacilitiesImages[] = uploadAvater($file, "flagship/{$request->school_code}/", "hostel_facility_" . count($hostelFacilitiesImages) + 1, true);
					if (count($hostelFacilitiesImages) >= 4) break;
				}
			}

			// Handle facilities images
			if ($request->hasFile('facilities_images') && !is_string($request->input('facilities_images'))) {
				$files = $request->file('facilities_images');
				foreach ($files as $file) {
					$facilityImages[] = uploadAvater($file, "flagship/{$request->school_code}/", "facility_" . count($facilityImages) + 1, true);
					if (count($hostelFacilitiesImages) >= 4) break;
				}
			}

			// Handle learners' images
			if ($request->hasFile('learners_images') && !is_string($request->input('learners_images'))) {
				$files = $request->file('learners_images');
				foreach ($files as $file) {
					$learnersImages[] = uploadAvater($file, "flagship/{$request->school_code}/", "learner_" . count($learnersImages) + 1, true);
					if (count($learnersImages) >= 4) break;
				}
			}

			// Handle school views images
			if ($request->hasFile('school_views_images') && !is_string($request->input('school_views_images'))) {
				$files = $request->file('school_views_images');
				foreach ($files as $file) {
					$schoolViewsImages[] = uploadAvater($file, "flagship/{$request->school_code}/", "school_view_" . count($schoolViewsImages) + 1, true);
					if (count($schoolViewsImages) >= 4) break;
				}
			}

			// Handle club voluntary images
			if ($request->hasFile('club_voluntary_images') && !is_string($request->input('club_voluntary_images'))) {
				$files = $request->file('club_voluntary_images');
				foreach ($files as $file) {
					$clubVoluntaryImages[] = uploadAvater($file, "flagship/{$request->school_code}/", "club_voluntary_" . count($clubVoluntaryImages) + 1, true);
					if (count($clubVoluntaryImages) >= 4) break;
				}
			}

			// Prepare image data for storing in JSON columns
			$data['hostel_facilities_images'] = !empty($hostelFacilitiesImages) ? json_encode($hostelFacilitiesImages) : ($flagship->hostel_facilities_images ?? null);
			$data['learners_images'] = !empty($learnersImages) ? json_encode($learnersImages) : ($flagship->learners_images ?? null);
			$data['school_views_images'] = !empty($schoolViewsImages) ? json_encode($schoolViewsImages) : ($flagship->school_views_images ?? null);
			$data['club_voluntary_images'] = !empty($clubVoluntaryImages) ? json_encode($clubVoluntaryImages) : ($flagship->club_voluntary_images ?? null);
			$data['facilities_images'] = !empty($facilityImages) ? json_encode($facilityImages) : ($flagship->facilities_images ?? null);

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

				$data['hostel_facilities_images'] = $hostelFacilitiesImages;
				$data['facilities_images'] = $facilityImages;
				$data['club_voluntary_images'] = $clubVoluntaryImages;
				$data['learners_images'] = $learnersImages;
				$data['school_views_images'] = $schoolViewsImages;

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

	public function flagship()
	{
		return view('FlagShip.flagship');
	}
	public function aboutUs()
	{
		return view('FlagShip.aboutUs');
	}
	public function school()
	{
		return view('FlagShip.school');
	}
	public function contactUs()
	{
		return view('FlagShip.contact');
	}
}
