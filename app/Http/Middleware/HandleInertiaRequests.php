<?php

namespace App\Http\Middleware;

use App\Models\OgsqTrainingCenterOrganization;
use App\Models\Session;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Middleware;
use phpDocumentor\Reflection\Types\Object_;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    public function version(Request $request)
    {
        return parent::version($request);
    }

    /**
     * Defines the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function share(Request $request)
    {
        $school = [];
        if ($request->user() && in_array($request->user()->user_type_id, [2, 3, 4])) {
            switch ($request->user()->user_type_id) {
                case 2:
                case 3:
                    $school = Teacher::without('user')->where('user_id', $request->user()->id)->first()->school;
                    break;

                case 4:
                    $school = Student::without('user')->where('user_id', $request->user()->id)->first()->school ?? [];
                    break;
                default:
                    $school = new Object_(null);
                    break;
            }
        }
        $organization = null;
        if ($request->user()) {
            $organization = OgsqTrainingCenterOrganization::with(['coordinator', 'trade_selection', 'trade_selection.skill_area_sector', 'staff', 'lga'])
                ->where('coordinator_id', $request->user()->id)->first();
        }
        // dd($request->user());
        return array_merge(parent::share($request), [
            // Synchronously
            'appName' => config('app.name'),
            'bece_result_pay' => env('BECE_RESULT_PAY_AMOUNT'),
            'auth' => function () use ($request, $school, $organization) {
                return [
                    'user' => $request->user() ? $request->user() : null,
                    'permissions' => $request->user() ? $request->user()->getAllPermissions() : [],
                    'roles' => $request->user() ? $request->user()->getRoleNames() : [],
                    'school' =>  $school ?? null,
                    'ogsq_org_info' =>  $organization ?? null,
                ];
            },
            'school_code' => "",
            'active_session' => fn() => getActiveSessionTerm(),
            'active_week' => fn() => getActiveWeek(),
            'class_teacher_allocation' => $request->user() ? getTeacherClassAlocation($request->user()->id) : null,
            'is_current_school_head' => $request->user() ? isCurrentHeadOfSchool() : false,
            'is_subject_teacher' => $request->user() ? isCurrentSubjectTeacher($request->user()->id) : false,
            'ministry_staff_data' => ($request->user() && $request->user()->user_type_id == 1) ? $request->user()->load('ministry_staff') : false,
            'skoolpay_merchant_id' => config('skoolPay.keys.merchant_id'),
            'skoolpay_public_key' => config('skoolPay.keys.public'),
            'skoolpay_private_key' => config('skoolPay.keys.private'),
            'google_map_key' => config('skoolPay.keys.google_map_key'),
            'flash' => function () use ($request) {
                return [
                    'message' => fn() => $request->session()->get('message'),
                    'resent' => fn() => $request->session()->get('message'),
                    'success' => $request->session()->get('success'),
                    'error' => $request->session()->get('error'),
                ];
            },

        ]);
    }
}
