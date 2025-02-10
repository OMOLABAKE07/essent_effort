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
use Illuminate\Support\Facades\Hash;

class TrainingCenterController extends Controller
{
    public function index()
    {
        return Inertia::render('Ogsq/Admin/TrainingCenter/Index');
    }

    public function create_train_center(Request $request)
    {
        return $request->all();
        DB::beginTransaction();

        try {
            $request->validate([
                'org_name' => 'required',
                'phone' => 'required',
                'email' => 'required',
                // 'org_type' => 'required',
                'lga_id' => 'required',
                'address' => 'required',
                'property_status' => 'required',
                'facilities' => 'required|array',
                'available_classroom' => 'required',
                'available_office' => 'required',
            ]);

            $organization = OgsqTrainingCenterOrganization::create([
                'org_name' => $request->org_name,
                'phone' => $request->phone,
                'email' => $request->email,
                // 'org_type' => $request->org_type,
                'lga_id' => $request->lga_id,
                'address' => $request->address,
                'property_status' => $request->property_status,
                'facilities' => $request->facilities,
                'available_classroom' => $request->available_classroom,
                'available_office' => $request->available_office,
            ]);

            if ($organization) {
                $request->validate([
                    'equipment_name' => 'required',
                    'quanity_per_training_guide' => 'required',
                    'quanity_physically_available_at_the_location' => 'required',
                    'organization_agreement_ensure_tools_and_equipment_required' => 'required',
                ]);
                $eqp_count =  0;
                foreach ($equipments as $key => $eqp) {
                    $insert_equipment = OgsqTrainingCenterTradeSelection::create([
                        'organization_id' => $organization->id,
                        'sector_id' => $eqp->skill_area_id,
                        'skill_area_qualifications' => $eqp->skill_area_qualifications,
                        'equipment_list' => $eqp->equipment_list,
                        'quanity_per_training_guide' => $eqp->quanity_per_training_guide,
                        'quanity_physically_available_at_the_location'  => $eqp->quanity_physically_available_at_the_location,
                        'organization_agreement_ensure_tools_and_equipment_required' => $eqp->organization_agreement_ensure_tools_and_equipment_required
                    ]);
                    $eqp_count++;
                }
            }

            if ($organization) {
                $request->validate([
                    'coordinator_fname' => 'required',
                    'coordinator_lname' => 'required',
                    'coordinator_email' => 'required',
                    'coordinator_phone' => 'required',
                    'coordinator_gender' => 'required',
                    'coordinator_mname' => 'sometimes',
                ]);
                $coordinator = User::create([
                    'fname' => $request->coordinator_fname,
                    'lname' => $request->coordinator_lname,
                    'email' => $request->coordinator_email,
                    'phone' => $request->coordinator_phone,
                    'gender' => $request->coordinator_gender,
                    'mname' => $request->coordinator_mname,
                    'user_type_id' => 9,
                    'password' => Hash::make('lname'),
                ]);
                $organization->coordinator_id  = $coordinator->id;
                $organization->save();
            }

            if ($organization) {

                foreach ($staffs as $staff) {
                    $user = User::create([
                        'fname' => $staff->fname,
                        'lname' => $staff->lname,
                        'email' => $staff->email,
                        'phone' => $staff->phone,
                        'gender' => $staff->gender,
                        'mname' => $staff->mname,
                        'user_type_id' => 10,
                        'password' => Hash::make('lname'),
                    ]);

                    $staff_record = OgsqTrainingCenterOrganizationStaff::create([
                        'user_id' => $user->id,
                        'organization_id' => $organization->id,
                        'position' => $staff->position,
                        'employment_type' => $staff->employment_type,
                        'qualification' => $staff->qualification,
                        'qualification_date' => $staff->qualification_date,
                        'cv' => $staff->cv,
                        'highest_degree' => $staff->highest_degree,
                        'employment_letter' => $staff->employment_letter,
                        'previous_work_exprience' => $staff->previous_work_exprience,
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
                    $q->where('status', 'approved')
                        ->orWhere('status', 'rejected');
                });
            }

            if (isset($request->filters['status']) && $request->filters['status'] === "pend") {
                $data = $data->where('status', 'pending');
            }

            $data = $data->paginate(30);

            $allQualificationIds = [];

            $data->getCollection()->transform(function ($item) use (&$allQualificationIds) {
                if ($item->trade_selection->isNotEmpty()) {
                    $item->trade_selection->transform(function ($trade) use (&$allQualificationIds) {
                        $qualificationIds = json_decode($trade->skill_area_qualifications, true) ?? [];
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
            ]);

            foreach ($request->trade_selection as $key => $eqp) {
                $qualificationIds = array_map(fn($q) => $q['id'], $eqp["qualification"]);
                $insert_equipment = OgsqTrainingCenterTradeSelection::where(['organization_id' => $id, 'id' => $eqp["id"]])->update([
                    'sector_id' => $eqp["sector_id"],
                    'skill_area_qualifications' => $qualificationIds,
                    'equipment_list' => $eqp["equipment_list"],
                    'quanity_per_training_guide' => $eqp["quanity_per_training_guide"],
                    'quanity_physically_available_at_the_location'  => $eqp["quanity_physically_available_at_the_location"],
                    'organization_agreement_ensure_tools_and_equipment_required' => $eqp["organization_agreement_ensure_tools_and_equipment_required"]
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
}
