<?php

namespace App\Http;

use App\Http\Middleware\EnsureUserHasPermission;
use App\Http\Middleware\RestrictPrivateSchoolSpa;
use App\Http\Middleware\StudentHasUncompletedForm;
use App\Http\Middleware\AuthenticateRouteVisit;
use App\Http\Middleware\EnsurePrivateSchoolSpaAndMinistryAccessPrivateTransferOnly;
use App\Http\Middleware\EnsureSchoolAllocationIsSet;
use App\Http\Middleware\EnsureSchoolStatusIsActive;
use App\Http\Middleware\EnsureTeacherStatusIsActive;
use App\Http\Middleware\Jss3CompleteProfile;
use App\Http\Middleware\OgunTeachMiddleware;
use App\Http\Middleware\RedirectIfNotSuperAdmin;
use App\Http\Middleware\RestrictPrivateSchoolStudent;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,
        \App\Http\Middleware\TrustProxies::class,
        \Fruitcake\Cors\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
        ],

        'api' => [
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'user_is' => \App\Http\Middleware\UserIs::class,
        'student_has_uncompleted_form' => StudentHasUncompletedForm::class,
        'ensure_user_has_permission' => EnsureUserHasPermission::class,
        'role' => \Spatie\Permission\Middlewares\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middlewares\PermissionMiddleware::class,
        'role_or_permission' => \Spatie\Permission\Middlewares\RoleOrPermissionMiddleware::class,
        'restrict_private_school_admin' => RestrictPrivateSchoolSpa::class,
        'restrict_private_school_student' => RestrictPrivateSchoolStudent::class,
        'authenticate_route_visit' => AuthenticateRouteVisit::class,
        'redirect_if_not_superadmin' => RedirectIfNotSuperAdmin::class,
        'jss3_profile_completed' => Jss3CompleteProfile::class,
        'ogunteach' => OgunTeachMiddleware::class,
        'ensure_teacher_status_is_active' => EnsureTeacherStatusIsActive::class,
        'ensure_school_allocation_is_set' => EnsureSchoolAllocationIsSet::class,
        'ensure_private_school_spa_and_ministry_access_private_transfer_only' => EnsurePrivateSchoolSpaAndMinistryAccessPrivateTransferOnly::class,
        'ensure_school_is_active' => EnsureSchoolStatusIsActive::class,
    ];
}
