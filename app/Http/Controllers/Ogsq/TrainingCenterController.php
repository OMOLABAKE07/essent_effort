<?php

namespace App\Http\Controllers\Ogsq;


use Inertia\Inertia;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\OgsqTrainingCenterOrganization;
use App\Models\OgsqTrainingCenterOrganizationStaff;
use App\Models\OgsqTrainingCenterTradeSelection;
use App\Models\SkillAreaQualification;
use App\Models\SkillAreaSector;
use App\Models\TrainingCenterOrganization;
use App\Models\TrainingCenterOrganizationEquipment;
use App\Models\TrainingCenterOrganizationStaff;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TrainingCenterController extends Controller
{
    public function index()
    {
        return Inertia::render('Ogsq/Admin/TrainingCenter/Index');
    }


    public function check_train_staff_exist(Request $request)
    {

        $user = User::where('email', $request->email)->first();
        if (!is_null($user)) {
            return response()->json([
                'error' => 'User with the specific email (' . $request->email . ') already exists, modify above or use !!!',
                'status' => true
            ], 200);
        }
        return response()->json(['status' => false], 200);
    }
    public function create_train_center(Request $request)
    {
        DB::beginTransaction();

        try {


            $facilities = is_string($request->facilities) ? json_decode($request->facilities, true) : $request->facilities;

            if (!is_array($facilities)) {
                return response()->json(['error' => 'Facilities must be an array'], 400);
            }

            $organization = OgsqTrainingCenterOrganization::create([
                'org_name' => $request->organizationName,
                'phone' => $request->phoneNumber,
                'email' => $request->emailAddress,
                'lga_id' => $request->localGovernment,
                'address' => $request->trainingCenter,
                'property_status' => $request->isLocationOwned,
                'facilities' =>  $facilities,
                'available_classroom' => $request->classroomsAvailable,
                'available_office' => $request->officesAvailable,
                'organization_agreement' => $request->organization_agreement,
            ]);



            if ($organization) {
                $coordinator = User::create([
                    'fname' => $request->firstName,
                    'lname' => $request->lastName,
                    'email' => $request->adminEmail,
                    'phone' => $request->adminPhone,
                    'sex' => $request->gender,
                    'mname' => $request->middleName,
                    'user_type_id' => 9,
                    'password' => Hash::make(strtolower($request->lastName)),
                    'email_verified_at' => Carbon::now(),

                ]);
                $organization->coordinator_id  = $coordinator->id;
                $organization->save();
            }



            if ($organization) {
                $staffList = is_string($request->staffList) ? json_decode($request->staffList, true) : $request->staffList;

                foreach ($staffList as $index => $staff) {
                    $user = User::where('email', $staff["email"])->first();
                    if (is_null($user)) {
                        $user = User::create([
                            'fname' => $staff["fname"],
                            'lname' => $staff["lname"],
                            'mname' => $staff["mname"],
                            'email' => $staff["email"],
                            'phone' => $staff["phone"],
                            'sex' => $staff["gender"],
                            'user_type_id' => 10,
                            'email_verified_at' => Carbon::now(),
                            'password' => Hash::make(strtolower($staff["lname"]))

                        ]);
                    }

                    $cvPath = $request->hasFile("staffList.$index.cv") ? fileConvertToUrl($request->file("staffList.$index.cv"), 'ogsq/uploads/cvs') : null;
                    $degreePath = $request->hasFile("staffList.$index.degree") ? fileConvertToUrl($request->file("staffList.$index.degree"), 'ogsq/uploads/degree') : null;
                    $employmentLetterPath = $request->hasFile("staffList.$index.employment") ? $request->file("staffList.$index.employment", 'ogsq/uploads/employment') : null;
                    $previousExperiencePath = $request->hasFile("staffList.$index.previousExperience") ? $request->file("staffList.$index.previousExperience", 'ogsq/uploads/previousExperience') : null;

                    $staff_record = OgsqTrainingCenterOrganizationStaff::create([
                        'user_id' => $user->id,
                        'organization_id' => $organization->id,
                        'position' => $staff['position'],
                        'employment_type' => $staff['employmentType'],
                        'qualification' => $staff['qualification'],
                        'qualification_date' => $staff['date'],
                        'cv' => $cvPath,
                        'highest_degree' => $degreePath,
                        'employment_letter' => $employmentLetterPath,
                        'previous_work_exprience' => $previousExperiencePath,
                    ]);
                }
            }

            if ($organization) {
                $tradeData = is_string($request->tradeData) ? json_decode($request->tradeData, true) : $request->tradeData;

                foreach ($tradeData as $key => $eqp) {
                    $insert_equipment = OgsqTrainingCenterTradeSelection::create([
                        'organization_id' => $organization->id,
                        'sector_id' => $eqp["skill_area"],
                        'skill_area_qualifications' => $eqp["selectedQualifications"],
                        'equipment_list' => $eqp["eqp_available"],
                        'physical_quantity'  => $eqp["physical_quantity"],
                    ]);
                }
            }


            DB::commit();

            return response()->json(['status' => true, 'message' => 'Training Center Created Successfully'], 200);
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


    public function fetch_train_center(Request $request)
    {
        try {
            $data = OgsqTrainingCenterOrganization::with(['coordinator', 'trade_selection', 'trade_selection.skill_area_sector', 'staff', 'lga'])
                ->withCount('trade_selection');

            if (isset($request->filters['status']) && $request->filters['status'] === "approve") {
                $data = $data->where(function ($q) {
                    $q->where('status', 'approved');
                });
            }

            if (isset($request->filters['status']) && $request->filters['status'] === "pend") {
                $data = $data->where('status', 'pending')
                    ->orWhere('status', 'rejected');
            }

            if (isset($request->filters['lga_id'])) {
                $data = $data->where('lga_id', $request->filters['lga_id']);
            }

            $data = $data->paginate(30);

            $allQualificationIds = [];

            $data->getCollection()->transform(function ($item) use (&$allQualificationIds) {
                if ($item->trade_selection->isNotEmpty()) {
                    // dd($item);

                    $item->trade_selection->transform(function ($trade) use (&$allQualificationIds) {
                        $qualificationIds = $trade->skill_area_qualifications ?? [];
                        $trade->qualification = SkillAreaQualification::whereIn('id', $qualificationIds)->get();

                        $allQualificationIds = array_merge($allQualificationIds, $qualificationIds);

                        return $trade;
                    });
                }
                $item->total_qualifications = count(array_unique($allQualificationIds));

                return $item;
            });


            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'error' => $th->getMessage()], 500);
        }
    }


	public function get_train_center(Request $request)
	{
		try {
			$lgaId = $request->input('lga_id');
			// return 'Received lga_id parameter: ' . $lgaId;

			$data = OgsqTrainingCenterOrganization::with([
				'coordinator',
				'trade_selection',
				'trade_selection.skill_area_sector',
				'staff',
				'lga'
			])->withCount('trade_selection');

			// Always filter for approved centers
			$data->where('status', 'approved');

			// Apply LGA filter if provided
			if ($lgaId) {
				$data->where('lga_id', $lgaId);
			}

			// Paginate results
			$data = $data->paginate(30);

			// Transform collection to include per-center qualification counts
			$data->getCollection()->transform(function ($item) {
				if ($item->trade_selection->isNotEmpty()) {
					$qualificationIds = $item->trade_selection
						->pluck('skill_area_qualifications')
						->flatten()
						->filter()
						->unique()
						->values()
						->all();
					$item->total_qualifications = count($qualificationIds);
					$item->qualifications = SkillAreaQualification::whereIn('id', $qualificationIds)->get();
				} else {
					$item->total_qualifications = 0;
					$item->qualifications = [];
				}
				return $item;
			});

			return response()->json([
				'status' => true,
				'data' => $data
			], 200);
		} catch (\Throwable $th) {
			return response()->json(['status' => false, 'error' => $th->getMessage()], 500);
		}
	}



    public function fetch_train_center_analytic(Request $request)
    {
        $result = DB::select("
            SELECT
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_centers,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected_centers,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved_centers,
                SUM(CASE WHEN withdrawn = 1 THEN 1 ELSE 0 END) AS withdrawn_centers
            FROM ogsq_training_center_organizations
        ");

        return response()->json([
            'status' => true,
            'data' => $result[0] ?? []
        ], 200);
    }


    public function update_train_center(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            // dd($request->id, $id);
            // dd(OgsqTrainingCenterOrganization::where('id', $request->id)->first());
            $organization = OgsqTrainingCenterOrganization::where('id', $request->id)->update([
                'org_name' => $request->org_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'lga_id' => $request->lga_id,
                'address' => $request->address,
                'property_status' => $request->property_status,
                'facilities' => $request->selectedFacilities,
                'available_classroom' => $request->available_classroom,
                'available_office' => $request->available_office,
                'organization_agreement' => $request->organization_agreement,

            ]);

            foreach ($request->trade_selection as $key => $eqp) {
                $qualificationIds = array_map(fn($q) => $q['id'], $eqp["qualification"]);
                $insert_equipment = OgsqTrainingCenterTradeSelection::where(['organization_id' => $id, 'id' => $eqp["id"]])->update([
                    'sector_id' => $eqp["sector_id"],
                    'skill_area_qualifications' => $qualificationIds,
                    'equipment_list' => $eqp["equipment_list"],
                    // 'skill_area_qualifications' => $eqp["selectedQualifications"],
                    'physical_quantity' => $eqp["physical_quantity"]
                ]);
            }
            DB::commit();
            return response()->json(['status' => true, 'message' => 'Training Center Updated Successfully'], 200);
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

    public function process_application(Request $request, $id)
    {
        try {
            $org = OgsqTrainingCenterOrganization::where('id', $request->id)->first();
            if (is_null($org)) {
                return response()->json(['status' => false, 'message' => 'No record with the id found on the system'], 500);
            }

            if ($request->process_status == 'rejected' || $request->process_status == 'approved') {
                $org->status = $request->process_status;
            }

            if ($request->process_status == 'withdrawn') {
                $org->status = 'pending';
                $org->withdrawn = 1;
            }
            $org->save();


            return response()->json([
                'status' => true,
                'message' => $request->process_status == 'withdrawn' ? 'Approval Withdrawn Successfully' : 'Application Processed Successfully',
            ], 200);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    // client section
    public function clientIndex()
    {
        return Inertia::render('Ogsq/Client/TrainService/Index');
    }

    public function certificate()
    {
        return Inertia::render('Ogsq/Client/TrainService/Certification');
    }

	public function fetch_coordinator_qualifications(Request $request)
	{
		try {
			$coordinator = Auth::user();
			if (!$coordinator || !$coordinator->id) {
				return response()->json(['status' => false, 'message' => 'User not authenticated'], 401);
			}

			$organization = OgsqTrainingCenterOrganization::where('coordinator_id', $coordinator->id)->first();
			if (!$organization) {
				return response()->json(['status' => false, 'message' => 'No organization found for this coordinator', 'coordinator_id' => $coordinator->id], 404);
			}

			$tradeSelections = OgsqTrainingCenterTradeSelection::where('organization_id', $organization->id)->get();
			$qualificationIds = $tradeSelections->pluck('skill_area_qualifications')
			->flatten()
				->filter()
				->unique()
				->values()
				->all();

			$qualifications = SkillAreaQualification::whereIn('id', $qualificationIds)
				->orderBy('qualification_name')
				->get();

			return response()->json([
				'status' => true,
				'data' => $qualifications,
			], 200);
		} catch (\Throwable $th) {
			return response()->json([
				'status' => false,
				'message' => $th->getMessage()
			], 500);
		}
	}
}
