<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\ClassSchool;
use App\Models\SchoolClassQuota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolClassQuotaController extends Controller
{
    public function getQuota(Request $request, $school_id, $admission_id)
    {
        $admission = Admission::where('id', $request->admission_id)->first();
        $quota = SchoolClassQuota::with('classes', 'admission', 'schools')
            ->where(['school_id' => $school_id, 'session_id' => $admission->session_id])
            ->orderBy('class_id')
            ->get();

        // $quota = DB::table('school_class_quotas')
        //     ->leftJoin('screening_test_applicant_placements', function ($join) use ($school_id, $admission_id) {
        //         $join->on('school_class_quotas.admission_id', '=', 'screening_test_applicant_placements.admission_id')
        //             ->on('school_class_quotas.school_id', '=', 'screening_test_applicant_placements.prev_school_id')
        //             ->join('class_schools', 'class_schools.id', 'screening_test_applicant_placements.class_school_id')
        //             ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
        //             ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
        //             ->join('classes', 'classes.id', 'class_programmes.classes_id')

        //             ->where('classes.id', $school_id)
        //             ->where('screening_test_applicant_placements.prev_school_id', $school_id)
        //             ->where('screening_test_applicant_placements.admission_id', $admission_id);
        //     })
        //     ->select(
        //         'school_class_quotas.*',
        //         DB::raw('COUNT(screening_test_applicant_placements.id) as applicant_count')
        //     )
        //     ->groupBy('school_class_quotas.id')
        //     ->orderBy('class_id')
        //     ->get();


        return $quota;
    }

    public function setQuota(Request $request, $school_id, $admission_id)
    {
        $quota = SchoolClassQuota::updateOrCreate(
            [
                'class_id' => $request->class_id,
                'admission_id' =>  $admission_id,
                'school_id' => $school_id
            ],
            [
                'school_id' => $school_id,
                'admission_id' =>  $admission_id,
                'class_id' => $request->class_id,
                'quota' => $request->input('quota'),
                'space' => $request->input('quota')
            ]
        );

        return response()->json(['message' => 'Quota Created successfully']);
    }


    public function saveQuota(Request $request, $session_id)
    {

        foreach ($request->classes as $key => $value) {
            if ($value !== null && $value !== '' && is_numeric($value)) {
                $quota = SchoolClassQuota::updateOrCreate(
                    [
                        'class_id' => $key,
                        'session_id' =>  $session_id,
                        'school_id' => $request->id
                    ],
                    [
                        'class_id' => $key,
                        'session_id' =>  $session_id,
                        'school_id' => $request->id,
                        'quota' => $value,
                        'space' => $value

                    ]
                );
            }
        }
        $messg = auth()->user()->fname . auth()->user()->lname . " Performed a save quota action";

        activity()->log($messg);

        return response()->json(['message' => 'Quota Created successfully']);
    }

    public function checkQuota(Request $request)
    {
        $admission = Admission::where('id', $request->admission_id)->first();

        if ($admission) {

            $class_school_id = $request->class_id;
            $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->select('cp.classes_id as class_id')
                ->where('class_schools.id', $class_school_id)
                ->first();

            $quota = SchoolClassQuota::where(
                [
                    'class_id' => $data->class_id,
                    'session_id' =>  $admission->session_id,
                    'school_id' => $request->school_id
                ],
            )->first();

            if (!empty($quota)) {
                if ($quota->space > 0) {
                    return response()->json(['status' => true, 'message' => "Congratulations !!! there is still " . $quota->space . " Available space(s) for the selected class"], 200);
                }
                return response()->json(['message' => 'Sorry!, There is no space left for the selected Class'], 500);
            }
            return response()->json(['message' => 'Oops!, Quota has not been set for this class'], 500);
        }

        return response()->json(['message' => 'Admission has not been set'], 500);
    }

    public function checkQuotaRelocation(Request $request)
    {
        $admission = Admission::where('id', $request->admission_id)->first();

        if ($admission) {

            $class_school_id = $request->class_id;
            $data =  ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                ->select('cp.classes_id as class_id')
                ->where('cp.classes_id', $class_school_id)
                ->first();

            $quota = SchoolClassQuota::where(
                [
                    'class_id' => $data->class_id,
                    'session_id' =>  $admission->session_id,
                    'school_id' => $request->school_id
                ],
            )->first();

            if (!empty($quota)) {
                if ($quota->space > 0) {
                    return response()->json(['status' => true, 'message' => "Congratulations !!! there is still " . $quota->space . " Available space(s) for JSS 1 class"], 200);
                }
                return response()->json(['message' => 'Sorry!, There is no space left for JSS1'], 500);
            }
            return response()->json(['message' => 'Oops!, Quota has not been set for this JSS 1'], 500);
        }

        return response()->json(['message' => 'Admission has not been set'], 500);
    }


    public function deleteQuota(Request $request, $quota_id)
    {
        $delete = SchoolClassQuota::where('id', $quota_id)->delete();

        if ($delete) {
            return response()->json(['message' => 'You have successfully deleted this quota']);
        }
    }
}
