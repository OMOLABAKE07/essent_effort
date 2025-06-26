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
                $levels = $value['levels'];

                if (isset($value['qualification_id'])) {
                    SkillAreaQualification::where('id', $value['qualification_id'])->update([
                        'qualification_name' => $value['qualification_name'],
                        'skill_area_sector_id' => $request->sector_id,
                        'levels' => ($levels && $levels[0] !== null) ? $levels : null,
                    ]);
                } else {
                    SkillAreaQualification::create([
                        'qualification_name' => $value['qualification_name'],
                        'skill_area_sector_id' => $request->sector_id,
                        'levels' => ($levels && $levels[0] !== null) ? $levels : null,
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
