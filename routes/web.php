<?php

use App\Models\Bece;

use App\Models\School;
use App\Models\Admission;

use App\Models\ClassSchool;
use App\Models\Transaction;

use App\Models\Registration;

use App\Models\SchoolTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuotaController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\StatesController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Core\AclController;
use App\Http\Controllers\Core\MenuContoller;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\Admissions\BeceCertificateController;
use App\Http\Controllers\Core\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlacementController;


use App\Http\Controllers\Quiz\QuizController;
use App\Http\Controllers\Core\AgentController;
use App\Http\Controllers\Phet\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\PaymentNameController;
use App\Http\Controllers\Phet\ClientController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Core\SessionController;
use App\Http\Controllers\Core\TeacherController;
use App\Http\Controllers\Core\CalendarController;
use App\Http\Controllers\Core\StudentsController;
use App\Http\Controllers\Core\WeekTermController;
use App\Http\Controllers\QuickTransferController;
use App\Http\Controllers\StaffTransferController;
use App\Http\Controllers\Core\AnalyticsController;
use App\Http\Controllers\Core\GuardiansController;
use App\Http\Controllers\DataCollectionController;
use App\Http\Controllers\Messaging\MailController;
use App\Http\Controllers\PaymentGatewayController;
use App\Http\Controllers\PaymentRevenueController;
use App\Http\Controllers\RevenueManagerController;
use App\Http\Controllers\Admissions\BECEController;
use App\Http\Controllers\PaymentScheduleController;
use App\Http\Controllers\PrivateTransferController;
use App\Http\Controllers\Awards\BestAdminController;
use App\Http\Controllers\Core\ActivityLogController;
use App\Http\Controllers\Core\SessionTermController;
use App\Http\Controllers\ProgrammeSubjectController;
use App\Http\Controllers\Result\PromotionController;
use App\Http\Controllers\Awards\BestSchoolController;
use App\Http\Controllers\Core\GuardianWardController;
use App\Http\Controllers\Core\RegistrationController;
use App\Http\Controllers\EdutamsDataUpdateController;
use App\Http\Controllers\Result\ResultEditController;
use App\Http\Controllers\SchoolCodeManagerController;
use App\Http\Controllers\Core\MinistryStaffController;
use App\Http\Controllers\Result\CaBreakdownController;
use App\Http\Controllers\Result\ReportSheetController;
use App\Http\Controllers\Admissions\TransferController;
use App\Http\Controllers\Awards\BestTeachersController;
use App\Http\Controllers\BeceResultPromotionController;
use App\Http\Controllers\EdutamsRegistrationController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Core\Structure\SchoolController;
use App\Http\Controllers\Result\ResultSettingsController;
use App\Http\Controllers\Core\Structure\ClassesController;
use App\Http\Controllers\Core\Structure\SubjectController;
use App\Http\Controllers\DigitalClass\LiveClassController;
use App\Http\Controllers\DigitalClass\LessonNoteController;
use App\Http\Controllers\Result\ResultBroadsheetController;
use App\Http\Controllers\Quiz\QuizSettingsController;
use App\Http\Controllers\Core\Structure\ProgrammeController;
use App\Http\Controllers\EdutamsDataUpdateRequestController;
use App\Http\Controllers\Result\ResultCommentBankController;
use App\Http\Controllers\Result\ResultCommentController;
use App\Http\Controllers\Admissions\CommonEntranceController;
use App\Http\Controllers\DigitalClass\SchemeOfWorkController;
use App\Http\Controllers\Result\ResultSummarySheetController;
use App\Http\Controllers\ScriptDistribution\ReportController;
use App\Http\Controllers\Core\Structure\SchoolAdminController;
use App\Http\Controllers\DigitalClass\RecordedClassController;
use App\Http\Controllers\PosTransactionVerificationController;
use App\Http\Controllers\RevenueManager\MakePaymentController;
use App\Http\Controllers\Admissions\BeceSummarySheetController;
use App\Http\Controllers\Core\Structure\ClassTeacherController;
use App\Http\Controllers\Core\Structure\SubjectGroupController;
use App\Http\Controllers\Result\Uploads\ResultUploadController;
use App\Http\Controllers\Core\Structure\SubjectTeacherController;
use App\Http\Controllers\LearnersEnrollment\BECEClientController;
use App\Http\Controllers\ScriptDistribution\LgaMappingController;
use App\Http\Controllers\ScriptDistribution\SchMappingController;
use App\Http\Controllers\ScriptDistribution\SpaMappingController;
use App\Http\Controllers\ScriptDistribution\BeceDossierController;
use App\Http\Controllers\LearnersEnrollment\ScreeningTestController;
use App\Http\Controllers\DataCollectionExcels\StudentExcelController;
use App\Http\Controllers\DataCollectionExcels\TeacherExcelController;
use App\Http\Controllers\ScriptDistribution\TeacherMappingController;
use App\Http\Controllers\Admissions\TransferPlacement\SpecialPlacement;
use App\Http\Controllers\Awards\AdminController as AwardAdminController;
use App\Http\Controllers\Admissions\BecePlacement\BecePlacementController;
use App\Http\Controllers\Admissions\QuotaController as AdmissionsQuotaController;
use App\Http\Controllers\Admissions\TechnicalScreeningTestController as AdmissionsTechnicalScreeningTestController;
use App\Http\Controllers\Admissions\TransferPlacement\RelocationController;
use App\Http\Controllers\Attendance\TakeAttendance\TakeAttendanceController;
use App\Http\Controllers\Admissions\TransferPlacement\SchoolTransferController;

use App\Http\Controllers\LearnersEnrollment\BeceController as NewBeceController;
use App\Http\Controllers\Admissions\TransferPlacement\SpecialPlacementController;
use App\Http\Controllers\Placements\AdminController as PlacementsAdminController;
use App\Http\Controllers\Placements\ClientController as PlacementsClientController;
use App\Http\Controllers\ScriptDistribution\SpreadAdmissionBeceResultScriptController;
use App\Http\Controllers\LearnersEnrollment\PlacementController as LearnersEnrollmentPlacementController;
use App\Http\Controllers\Admissions\TransferPlacement\AdminController as TransferPlacementAdminController;
use App\Http\Controllers\Ame\AgencyForMassEducationController;
use App\Http\Controllers\EResourcesController;
use App\Http\Controllers\DigitalClass\ForumChatController;
use App\Http\Controllers\BeceApplicantPlacementController;
use App\Http\Controllers\BeceDataCollectionController;
use App\Http\Controllers\BeceReportController;
use App\Http\Controllers\DigitalClass\StudentLessonNoteController;
use App\Http\Controllers\DigitalClass\TeacherLessonNoteController;
use App\Http\Controllers\DigitalContent\DigitalContentController;
use App\Http\Controllers\DigitalContent\DigitalContentCreatorController;
use App\Http\Controllers\DigitalContent\DigitalCoordinatorReviewerController;
use App\Http\Controllers\DigitalContent\UploadReportController;
use App\Http\Controllers\FlagShip\FlagShipController;
use App\Http\Controllers\LinManager\LinManagerController;
use App\Http\Controllers\NewTransferController;
use App\Http\Controllers\OgunTeachController;
use App\Http\Controllers\Quiz\CreateQuizController;
use App\Http\Controllers\Quiz\QuizListController;
use App\Http\Controllers\SchoolClassQuotaController;
use App\Http\Controllers\ScriptController;
use App\Http\Controllers\ScriptDistribution\AdminController as ScriptDistributionAdminController;
use App\Models\BeceApplicantPlacement;
use App\Http\Controllers\WebController;
use App\Models\SchoolClassQuota;
use PhpParser\Node\Expr\List_;
use App\Http\Controllers\LearnersEnrollment\TechnicalScreeningTestController;
use App\Http\Controllers\Ogsq\SkillAquisitionController;
use App\Http\Controllers\Ogsq\TrainingCenterController;
use App\Http\Controllers\NecoController;
use Inertia\Inertia;

// use App\Http\Controllers\GeneralReport\StudentReportController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware g artisan roup. Now create something great!
|
*/

Route::get('/data-update-empty-name-record', [ScriptController::class, 'updateDataUpdateEmptyName'])->name('dataupdateemptyname');


Route::post('/generate-certificate-date', [LearnersEnrollmentPlacementController::class, 'generateCertificateDate']);
Route::get('/get-certificate-date/{admission_id}', [LearnersEnrollmentPlacementController::class, 'getCertificateDate']);

// Route::get('/neco_test', [HomeController::class, 'fetch_neco_test'])->name('neco_test');
Route::get('/update-teacher-school-migration', [ScriptController::class, 'updateTeacherMigrationSchool'])->name('update.teacher.school.migration');
Route::get('/upload-csv', [ScriptController::class, 'uploadCsv'])->name('upload.csv');
Route::get('update-applicant', [ScriptController::class, 'update_applicant'])->name('update-applicant');
Route::get('/update-teach_teacher', [ScriptController::class, 'moveTeachUsersToUsersTable'])->name('upload.moveTeachUsersToUsersTable');
Route::get('/update-normal-placement/{lin}', [ScriptController::class, 'updateNormalPlacementAdmission'])->name('upload_normal_placement.csv');
Route::get('/update-admitted-school-and-school-placed/{school_code}/{lin?}', [ScriptController::class, 'updateSchoolPlacedAndAdmittedSchoolId'])->name('updateSchoolPlacedAndAdmittedSchoolId');
Route::get('/get-update-bece-remarks/{school_code}/{admission_id}', [ScriptController::class, 'updateStudentBeceRemark'])->name('updateStudentBeceRemark');
Route::get('/reverse-student-promotion/{school_code}', [ScriptController::class, 'reverseStudentToInitialClass'])->name('reverseStudentToInitialClass');
Route::post('/upload-csv-file', [ScriptController::class, 'uploadCsvFile'])->name('upload.csv.file');
Route::get('/download-teach-applicant', [ScriptController::class, 'downloadTeachApplicants'])->name('download_teach_applicant');
Route::get('/run-bece-script', [ScriptController::class, 'mapOldBeceToNow'])->name('mapOldBeceToNow');
Route::post('/website-form', [DocsController::class, 'websiteForm'])->name('websiteForm');
Route::get('/get-employement-status', [TeacherController::class, 'employement'])->name('employement');
Route::get('/get-specializations', [TeacherController::class, 'specializations'])->name('specializations');
Route::get('/get-qualification', [TeacherController::class, 'qualification'])->name('qualification');
Route::get('/get-teacher-grade', [TeacherController::class, 'teachers_grades'])->name('teachers_grades');
Route::get('/get-teacher-subjects', [TeacherController::class, 'teachers_subjects'])->name('teachers_subjects');
Route::get('/approved-schools', [TeacherController::class, 'teachers_subjects'])->name('teachers_subjects');
Route::get('/search-student/{leaners_id}', [HomeController::class, 'getApplicantDetails'])->name('getApplicantDetails');

Route::get('/wassce-list/{lga}/{school_category}/{school_type}/{school_id}/{session_term_id}', [RegistrationController::class, 'admin_student_registration_wassce_list'])
    ->name('admin_student_registration_wassce_list');


Route::get('/wassce-list-certificate/{lga}/{school_category}/{school_type}/{school_id}/{session_term_id}', [RegistrationController::class, 'wassce_list_cert'])
    ->name('admin_student_registration_wassce_list_cert');

Route::get('/learners_enrollment/learner_placement/admin/process/verify-flsc-certificate/{admission_id}/{school_id}/{user_id}', [LearnersEnrollmentPlacementController::class, 'verifyCertificate'])->name('verify_flsc_certificate');
Route::match(['get', 'post'], '/learners_enrollment/learner_placement/admin/process/verify_eligible_learners_flsc', [LearnersEnrollmentPlacementController::class, 'verifyEligibleLearnerForPlacementFLSC'])->name('verify_eligible_learners_flsc');

	//neco open route
	Route::get('/neco-list/{school_id}/{session_term_id}', [NecoController::class, 'necoList'])
    ->name('student_registration_neco_list');


Route::prefix('flagship')->name('flagship.')->group(function () {
    Route::get('/', [FlagShipController::class, 'flagship'])->name('flagship');
    Route::get('/about-us', [FlagShipController::class, 'aboutUs'])->name('about_us');
    Route::get('/school/{school_id}', [FlagShipController::class, 'school'])->name('school');
    Route::get('/contact-us', [FlagShipController::class, 'contactUs'])->name('contact_us');
    Route::get('/flagship_analytic', [FlagShipController::class, 'getFlagShipSchoolAnalytics'])->name('flagship_analytic');
    Route::post('/get_flagship_schools', [FlagShipController::class, 'getFlagShipSchool']);
    Route::post('/flagship_school_enquiry', [FlagShipController::class, 'flagShipSchoolEnquiry'])->name('flagship_school_enquiry');
});


Route::prefix('edu-analytics')->name('edu_analytics.')->group(function () {
    Route::get('/', [HomeController::class, 'eduAnaytics'])->name('eduAnaytics');
    Route::post('/get_school_analytics', [HomeController::class, 'get_school_analytics'])->name('analytics');
    Route::get('/get_school_type', [HomeController::class, 'get_school_type'])->name('get_school_type');
    Route::post('/lga_analytics', [HomeController::class, 'get_school_lga_analytics'])->name('lga_analytics');
    Route::get('/get-analytics/{school_type_id?}', [HomeController::class, 'get_analytics'])->name('get_analytics');
    Route::get('/get-teacher-analytics/{school_type_id?}', [HomeController::class, 'get_teacher_analytics'])->name('get_teacher_analytics');
    Route::get('/get-other_analytics/{school_type_id?}', [HomeController::class, 'get_other_analytics'])->name('get_other_analytics');
    Route::get('/student_class_registration/{session_term?}', [HomeController::class, 'student_class_registration'])->name('student_class_registration');
    Route::get('/moest/lgas', [HomeController::class, 'moest_lgas'])->name('get_moest_lga');

    Route::post('/school-analytics', [HomeController::class, 'create'])->name('create');
    Route::get('/form/{id}', [AlumniController::class, 'form'])->name('form');
    Route::get('/details/{id?}', [AlumniController::class, 'details'])->name('details');
});
Route::post('/analytics', [HomeController::class, 'get_school_analytics'])->name('analytics');

Route::get('/non_teaching_staff_posting_letter', function () {
    $pdf = PDF::LoadView('non_teaching_staff_posting_letter');
    return $pdf->stream('document.pdf');
    // return view('commission');
});

Route::prefix('ogsq')->group(function () {

    Route::get('/', [SkillAquisitionController::class, 'home'])->name('home');
    Route::get('/login', [SkillAquisitionController::class, 'login'])->name('log_in');
    Route::get('/about', [SkillAquisitionController::class, 'about'])->name('about');
    Route::get('/tsp', [SkillAquisitionController::class, 'tsp'])->name('tsp');
    // Route::get('/register-tsp', [SkillAquisitionController::class, 'registerTsp'])->name('register_tsp');

    Route::get('/registration', [SkillAquisitionController::class, 'registration'])->name('registration');
    Route::get('/organization-details', [SkillAquisitionController::class, 'organizationDetails'])->name('organization_details');
    Route::get('/requirements', [SkillAquisitionController::class, 'requirements'])->name('requirements');
    Route::get('/staffing', [SkillAquisitionController::class, 'staffing'])->name('staffing');
    Route::get('/add-staff-modal', [SkillAquisitionController::class, 'addStaff'])->name('add_staff_modal');
    Route::get('/reset-password', [SkillAquisitionController::class, 'resetPassword'])->name('password_reset');
    Route::get('/certification', [SkillAquisitionController::class, 'certification'])->name('certification');

    //
    Route::get('/fetch_skill_area_web', [SkillAquisitionController::class, 'fetch_skill_area_web'])->name('fetch_skill_area_web');
    Route::get('/skill_area_qualification/{skill_area_id}', [SkillAquisitionController::class, 'skill_area_qualification'])->name('skill_area_qualification');
    Route::post('/create_train_center', [TrainingCenterController::class, 'create_train_center'])->name('create_train_center');
    Route::get('/get_train_center', [TrainingCenterController::class, 'get_train_center'])->name('get_train_center');
    Route::post('/check_train_staff_exist', [TrainingCenterController::class, 'check_train_staff_exist'])->name('check_train_staff_exist');
});

Route::get('/states/lgas/{id}', [StatesController::class, 'state_lgas'])->name('lgas');
Route::get('/api/state/lgas2', [StatesController::class, 'getMyLga'])->name('get_my_lga2');


Route::get('/process_promotion', [HomeController::class, 'process_promotion']);

Route::get('/approved-schools', [HomeController::class, 'getApprovedSchools']);

Route::get('/phet_analytics', [WebController::class, 'fetch_phet_analytic'])->name('phet_analytic');


Route::get('/update_all_declined_transaction', function () {

    $transactions = Transaction::where(['gateway_type' => 'bpms', 'if_updated' => 'no'])->whereNull('batch_id')->whereNotIn('status', ['approved'])->limit(1000)->get();

    foreach ($transactions as $transaction) {

        $record = Transaction::where(['id' => $transaction['id']])->first();
        $transref = $record->transaction_reference_id;

        $private_key = config('autocredit.keys.private');

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => config('autocredit.url.creditpay') . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));

        $response = curl_exec($curl);
        $stat = json_decode($response, true);

        $status = $stat['status'] ?? false;


        if ($status && $stat['data']['amount'] > 0) {
            $record->status = 'approved';
            $record->amount = $status['amount'] ?? 500;
        } else {
            $record->status = "declined";
            $record->amount = 0.0;
        }
        $record->raw_response = $stat;
        $record->if_updated = 'yes';
        $record->save();
    }


    return true;
});

Route::get('/documentation', [DocsController::class, 'index']);
Route::get('osf2022rfp', [AlumniController::class, 'osf']);
Route::get('/purge-duplicate-affective', [AttendanceController::class, 'purge_duplicate_affective']);
Route::get('/purge-duplicate-psychomotor', [AttendanceController::class, 'purge_duplicate_pyschomotor']);
Route::prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/', [AlumniController::class, 'index'])->name('index');
    Route::post('/create', [AlumniController::class, 'create'])->name('create');
    Route::get('/form/{id}', [AlumniController::class, 'form'])->name('form');
    Route::get('/details/{id?}', [AlumniController::class, 'details'])->name('details');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AlumniController::class, 'admin_index'])->name('admin_index');
        Route::post('/paginated_alumni', [AlumniController::class, 'paginated_alumni'])->name('paginated_alumni');
    });
});




Route::post('/login_from_edutams_web', [BECEController::class, 'login_from_edutams']);

Route::get('/generate_bece_dayo', function () {
    DB::transaction(function () {
        $applicant = Bece::where('admission_id', 1)
            ->join('admissions', 'admissions.id', 'bece.admission_id')
            ->where('is_paid', 'yes')
            ->whereNull('applicant_number')
            ->orderBy('lname', 'asc')
            ->select('*', 'bece.id as id')->limit(1000)
            ->get();

        foreach ($applicant as $key => $reg) {
            $adm = Admission::where('id', 1)->first();
            $app_num = $adm->app_counter + 1;

            Bece::where('id', $reg->id)->update([
                'applicant_number' => 'BECE_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT),
                'form_submit_status' => 'completed'
            ]);


            $adm->app_counter = $app_num;
            $adm->save();
        }
    });
});

Route::get('/get/highest-score-female-student-per-lga/', [ResultBroadsheetController::class, 'getHighestFemaleStudent'])->name('get_highest_female_student');
Route::get('/get/highest-score-student-per-school/', [ResultBroadsheetController::class, 'getHighestStudentPerSchoolClass'])->name('getHighestStudentPerSchoolClass');
Route::get('/calculate_total_attendance/{session_term}', [RegistrationController::class, 'calculateTotalAttendance']);


Route::get('/requery_bece_pay', function () {
    $trans = Transaction::whereNotNull('batch_id')->whereNotIn('status', ['approved'])->chunk(200, function ($trans) {
        foreach ($trans as $t) {
            $post_data = ['request_id' => $t->batch_id];
            $response = Http::withBody(json_encode($post_data), 'application/json')
                ->post("https://edutams.tasued.edu.ng/admission/client/bece/payment/callback");
        }
    });
});



Route::get('/', [WebController::class, 'index'])->name('landing_page');
Route::get('/test', function () {
    return view('hello');
});
Route::post('/register-agent', [ProfileController::class, 'registerAgent'])->name('register_agent');

Route::get('/apply', [AdmissionController::class, 'apply'])->name('apply');
Route::get('/tvet', [AdmissionController::class, 'technical_application'])->name('technical-application');
Route::get('/transfer', [AdmissionController::class, 'transfer'])->name('private.transfer');
Route::get('/placement', [AdmissionController::class, 'placement'])->name('placement');
Route::get('/admission-info', [AdmissionController::class, 'admission_info'])->name('admission_info');
Route::get('/admission-cutt-off-info/{admission_id}', [AdmissionController::class, 'admission_cutt_off_info'])->name('admission_cutt_off_info');
Route::get('/list_result/{admission_id}/{school_id}', [AdmissionController::class, 'admission_result'])->name('admission_result');

Route::get('/ogun_teach/get-batch-status', [OgunTeachController::class, 'batchStatus'])->name('ogun_teach.get-batch-status');
Route::get('/not-active', [HomeController::class, 'inactiveSchool'])->name('not-active');


Route::middleware(['auth', 'verified', 'restrict_private_school_admin', 'ensure_teacher_status_is_active', 'ensure_school_allocation_is_set', 'ensure_school_is_active'])->group(function () {
    // DOWNLOAD List

    Route::get('/download-list', [HomeController::class, 'DownloadList'])->name('DownloadList');
    Route::post('/excel-download-spa', [HomeController::class, 'excelDownloadSpa'])->name('exceldownloadspa');
    Route::post('/excel-download-hos-list', [HomeController::class, 'exceldownloadhoslist'])->name('exceldownloadhoslist');
    Route::post('/excel-download-enrollment-list', [HomeController::class, 'downloadExcelEnrollmentList'])->name('downloadExcelEnrollmentList');
    Route::post('/excel-download-moest-list', [HomeController::class, 'downloadExcelMoestList'])->name('downloadExcelMoestList');
    Route::post('/excel-download-bece-list', [HomeController::class, 'becedownloadExcelList'])->name('becedownloadExcelList');
    Route::get('/get-bece-list', [HomeController::class, 'getBeceDownloadAdmission'])->name('getBeceDownloadAdmission');


    /*
    |----------------------------------------------------
    |   FLAGSHIP ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/flagship')->name('flagship.')->group(function () {

        Route::prefix('/admin')->name('admin.')->group(function () {
            Route::get('/', [FlagShipController::class, 'Index'])->name('index');
            Route::post('/get_flagship_schools', [FlagShipController::class, 'getFlagShipSchool'])->name('get_flagship_schools');
            Route::post('/submit_data', [FlagShipController::class, 'submitData'])->name('submit_data');
            Route::post('/change_file', [FlagShipController::class, 'changeFile'])->name('change_file');
            Route::post('/make_enquiry', [FlagShipController::class, 'make_enquiry'])->name('make_enquiry');
            Route::post('/removeFile', [FlagShipController::class, 'removeFile'])->name('removeFile');
        });
    });


    /*
    |----------------------------------------------------
    |   AWARDS ROUTE
    |----------------------------------------------------
    */
    Route::prefix('awards')->name('awards.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [AwardAdminController::class, 'index'])->name('index');
            Route::prefix('best_teachers')->name('best_teachers.')->group(function () {
                Route::get('/', [BestTeachersController::class, 'index'])->name('index');
                Route::post('/get_paginated_schools', [BestTeachersController::class, 'get_paginated_schools'])->name('get_paginated_schools');
                Route::post('/get_origin_state_lgas', [BestTeachersController::class, 'get_origin_state_lgas'])->name('get_origin_state_lgas');
                Route::post('/submit_section_a', [BestTeachersController::class, 'submit_section_a'])->name('submit_section_a');
                Route::post('/submit_section_b', [BestTeachersController::class, 'submit_section_b'])->name('submit_section_b');
                Route::post('/uploadCV', [BestTeachersController::class, 'uploadCV'])->name('uploadCV');
                Route::post('/upload_trc_certificate', [BestTeachersController::class, 'upload_trc_certificate'])->name('upload_trc_certificate');
                Route::post('/upload_credential', [BestTeachersController::class, 'upload_credential'])->name('upload_credential');
                Route::post('/upload_awards', [BestTeachersController::class, 'upload_awards'])->name('upload_awards');
                Route::post('/upload_publication', [BestTeachersController::class, 'upload_publication'])->name('upload_publication');
                Route::post('/get_user_data', [BestTeachersController::class, 'get_user_data'])->name('get_user_data');
                Route::post('/submit_score', [BestTeachersController::class, 'submit_score'])->name('submit_score');
                Route::get('/get_score', [BestTeachersController::class, 'get_score'])->name('get_score');
                Route::get('/get_teachers_analytics', [BestTeachersController::class, 'get_teachers_analytics'])->name('get_teachers_analytics');
                Route::get('/check_upload_status', [BestTeachersController::class, 'check_upload_status'])->name('check_upload_status');
            });
            Route::prefix('best_admin')->name('best_admin.')->group(function () {
                Route::get('/', [BestAdminController::class, 'index'])->name('index');
                Route::post('/get_origin_state_lgas', [BestAdminController::class, 'get_origin_state_lgas'])->name('get_origin_state_lgas');
                Route::post('/get_paginated_schools', [BestAdminController::class, 'get_paginated_schools'])->name('get_paginated_schools');
                Route::post('/submit_section_a', [BestAdminController::class, 'submit_section_a'])->name('submit_section_a');
                Route::post('/get_user_details', [BestAdminController::class, 'get_user_details'])->name('get_user_details');
                Route::post('/submit_section_b', [BestAdminController::class, 'submit_section_b'])->name('submit_section_b');
                Route::post('/uploadCV', [BestAdminController::class, 'uploadCV'])->name('uploadCV');
                Route::post('/upload_trc_certificate', [BestAdminController::class, 'upload_trc_certificate'])->name('upload_trc_certificate');
                Route::post('/upload_credential', [BestAdminController::class, 'upload_credential'])->name('upload_credential');
                Route::post('/upload_awards', [BestAdminController::class, 'upload_awards'])->name('upload_awards');
                Route::post('/upload_publication', [BestAdminController::class, 'upload_publication'])->name('upload_publication');
                Route::post('/submit_score', [BestAdminController::class, 'submit_score'])->name('submit_score');
                Route::get('/get_score', [BestTeachersController::class, 'get_score'])->name('get_score');
                Route::get('/get_admin_analytics', [BestAdminController::class, 'get_admin_analytics'])->name('get_admin_analytics');
                Route::get('/check_upload_status', [BestAdminController::class, 'check_upload_status'])->name('check_upload_status');
            });
            Route::prefix('best_school')->name('best_school.')->group(function () {
                Route::get('/', [BestSchoolController::class, 'index'])->name('index');
                Route::post('/get_origin_state_lgas', [BestSchoolController::class, 'get_origin_state_lgas'])->name('get_origin_state_lgas');
                Route::post('/get_paginated_schools', [BestSchoolController::class, 'get_paginated_schools'])->name('get_paginated_schools');
                Route::post('/submit_section_a', [BestSchoolController::class, 'submit_section_a'])->name('submit_section_a');
                Route::post('/get_user_data', [BestSchoolController::class, 'get_user_data'])->name('get_user_data');
                Route::post('/submit_section_b', [BestSchoolController::class, 'submit_section_b'])->name('submit_section_b');

                Route::post('/historyUpload', [BestSchoolController::class, 'historyUpload'])->name('historyUpload');
                Route::post('/uploadAward', [BestSchoolController::class, 'uploadAward'])->name('uploadAward');
                Route::post('/uploadProspectus', [BestSchoolController::class, 'uploadProspectus'])->name('uploadProspectus');
                Route::post('/uploadInfrastructure', [BestSchoolController::class, 'uploadInfrastructure'])->name('uploadInfrastructure');
                Route::post('/uploadStaffList', [BestSchoolController::class, 'uploadStaffList'])->name('uploadStaffList');
                Route::post('/uploadTimeTable', [BestSchoolController::class, 'uploadTimeTable'])->name('uploadTimeTable');
                Route::post('/submit_score', [BestSchoolController::class, 'submit_score'])->name('submit_score');
                Route::get('/get_score', [BestTeachersController::class, 'get_score'])->name('get_score');
                Route::get('/get_sch_analytics', [BestSchoolController::class, 'get_sch_analytics'])->name('get_sch_analytics');
                Route::get('/check_upload_status', [BestSchoolController::class, 'check_upload_status'])->name('check_upload_status');
            });
            Route::prefix('manage-admin')->name('manage-admin.')->group(function () {
                Route::post('/create_award', [AwardAdminController::class, 'create_award'])->name('create_award');
                Route::post('/get_award', [AwardAdminController::class, 'get_award'])->name('get_award');
                Route::post('/delete_award_type', [AwardAdminController::class, 'delete_award_type'])->name("delete_award_type");
                Route::post('/edit_award', [AwardAdminController::class, 'edit_award'])->name("edit_award");
                Route::post('/get_applicants', [AwardAdminController::class, 'get_applicants'])->name('get_applicants');
                Route::get('/view_applicants/{id}/{award_id}', [AwardAdminController::class, 'view_applicants'])->name('view_applicants');
                Route::get('/view_school/{sch_id}/{award_id}', [AwardAdminController::class, 'view_school'])->name('view_school');
                Route::post('/pass_applicants', [AwardAdminController::class, 'pass_applicants'])->name('pass_applicants');
                Route::post('/set_as_winner', [AwardAdminController::class, 'set_as_winner'])->name('set_as_winner');
                Route::post('/get_winner_availability', [AwardAdminController::class, 'get_winner_availability'])->name('get_winner_availability');
                Route::post('/get_award_by_session', [AwardAdminController::class, 'get_award_by_session'])->name('get_award_by_session');
                Route::get('/get_applicants_data_to_view/{applicant_id}/{award_type}', [AwardAdminController::class, 'get_applicants_data_to_view'])->name('get_applicants_data_to_view');
                Route::get('/get_school_data_to_view/{sch_id}/{award_type_id}', [AwardAdminController::class, 'get_school_data_to_view'])->name('get_school_data_to_view');
                Route::post('/activate_award_for_session', [AwardAdminController::class, 'activate_award_for_session'])->name('activate_award_for_session');
                Route::post('/toggle_status', [AwardAdminController::class, 'toggle_status'])->name('toggle_status');
            });
        });
    });
    /*
    |----------------------------------------------------
    |   DATA COLLECTION ROUTE
    |----------------------------------------------------
    */
    Route::prefix('datacollection')->name('datacollection.')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            // Route::get('/', [AwardAdminController::class, 'index'])->name('index');
            Route::prefix('teachers')->name('teachers.')->group(function () {
                Route::get('/', [DataCollectionController::class, 'index'])->name('index');
                Route::post('/get_teacher_analytics', [DataCollectionController::class, 'get_teacher_analytics'])->name('get_teacher_analytics');
                Route::post('/get_qualification_analytics', [DataCollectionController::class, 'get_qualification_analytics'])->name('get_qualification_analytics');
                Route::post('/get_qualification_analytics2', [DataCollectionController::class, 'get_qualification_analytics2'])->name('get_qualification_analytics2');
                Route::post('/get_qualification_analytics3', [DataCollectionController::class, 'get_qualification_analytics3'])->name('get_qualification_analytics3');
                Route::post('/get_qualification_analytics4', [DataCollectionController::class, 'get_qualification_analytics4'])->name('get_qualification_analytics4');
                Route::post('/get_table_analytics', [DataCollectionController::class, 'get_table_analytics'])->name('get_table_analytics');
                Route::post('/get_table_analytics2', [DataCollectionController::class, 'get_table_analytics2'])->name('get_table_analytics2');
                Route::post('/get_school_breakdown', [DataCollectionController::class, 'get_school_breakdown'])->name('get_school_breakdown');
                Route::post('/get_teacher_school_breakdown', [DataCollectionController::class, 'get_teacher_school_breakdown'])->name('get_teacher_school_breakdown');
                Route::post('/get_teacher_breakdown', [DataCollectionController::class, 'get_teacher_breakdown'])->name('get_teacher_breakdown');
                Route::post('/get_teacher_breakdown2', [DataCollectionController::class, 'get_teacher_breakdown2'])->name('get_teacher_breakdown2');
                Route::post('/get_teachers_excel_data', [TeacherExcelController::class, 'testing_eloquent'])->name('get_teachers_excel_data');
                // Route::post('/get_subject_teachers_excel_data', [TeacherExcelController::class, 'testing_eloquent'])->name('get_subject_teachers_excel_data');
                Route::post('/build_teachers_excel', [TeacherExcelController::class, 'build_teachers_excel'])->name('build_teachers_excel');
                Route::post('/get_subjects', [DataCollectionController::class, 'get_subjects'])->name('get_subjects');

                // Route::post('/get_paginated_schools', [BestTeachersController::class, 'get_paginated_schools'])->name('get_paginated_schools');
                // Route::post('/get_origin_state_lgas', [BestTeachersController::class, 'get_origin_state_lgas'])->name('get_origin_state_lgas');
                // Route::post('/submit_section_b', [BestTeachersController::class, 'submit_section_b'])->name('submit_section_b');
                // Route::post('/uploadCV', [BestTeachersController::class, 'uploadCV'])->name('uploadCV');
                // Route::post('/upload_trc_certificate', [BestTeachersController::class, 'upload_trc_certificate'])->name('upload_trc_certificate');
                // Route::post('/upload_credential', [BestTeachersController::class, 'upload_credential'])->name('upload_credential');
                // Route::post('/upload_awards', [BestTeachersController::class, 'upload_awards'])->name('upload_awards');
                // Route::post('/upload_publication', [BestTeachersController::class, 'upload_publication'])->name('upload_publication');
                // Route::post('/get_user_data', [BestTeachersController::class, 'get_user_data'])->name('get_user_data');
                // Route::post('/submit_score', [BestTeachersController::class, 'submit_score'])->name('submit_score');
                // Route::get('/get_score', [BestTeachersController::class, 'get_score'])->name('get_score');
                // Route::get('/get_teachers_analytics', [BestTeachersController::class, 'get_teachers_analytics'])->name('get_teachers_analytics');
                // Route::get('/check_upload_status', [BestTeachersController::class, 'check_upload_status'])->name('check_upload_status');
            });
            Route::prefix('student')->name('student.')->group(function () {
                Route::get('/student_index', [DataCollectionController::class, 'student_index'])->name('student_index')->middleware('ensure_user_has_permission:datacollection.admin.student.student_index');
                Route::get('/get_analytics', [DataCollectionController::class, 'get_analytics'])->name('get_analytics');
                Route::get('/studentPerClassAnalytics', [DataCollectionController::class, 'studentPerClassAnalytics'])->name('studentPerClassAnalytics');
                Route::get('/studentLgaClassDistribution', [DataCollectionController::class, 'studentLgaClassDistribution'])->name('studentLgaClassDistribution');
                Route::post('/school/breakdown', [DataCollectionController::class, 'get_school_breakdown'])->name('school.breakdown');
                Route::post('/school/total_breakdown', [DataCollectionController::class, 'get_total_school_breakdown'])->name('school.total_breakdown');
                Route::post('/school/class_breakdown', [DataCollectionController::class, 'get_total_class_breakdown'])->name('school.class_breakdown');
                Route::post('/school/student_per_class_breakdown', [DataCollectionController::class, 'get_student_total_breakdown'])->name('school.student_per_class_breakdown');
                Route::post('/school/breakdown/learners', [DataCollectionController::class, 'get_learners_breakdown'])->name('school.breakdown.learners');
                Route::post('/get_student_details', [StudentExcelController::class, 'get_student_details'])->name('get_student_details');
                Route::post('/get_school_student_details', [StudentExcelController::class, 'get_school_student_details'])->name('get_school_student_details');
                Route::post('/download_student_details', [StudentExcelController::class, 'download_student_details'])->name('download_student_details');
            });
            Route::prefix('school')->name('school.')->group(function () {
                Route::get('/school_index/{id}', [DataCollectionController::class, 'school_index'])->name('school_index')->middleware('ensure_user_has_permission:datacollection.admin.student.student_index');
                Route::get('/get_analytics/{school_id}/{sess_term_id?}', [DataCollectionController::class, 'get_sch_analytics'])->name('get_sch_analytics');
                Route::get('/studentClassSchAnalytics/{school_id}/{sess_term_id?}', [DataCollectionController::class, 'studentClassSchAnalytics'])->name('studentClassSchAnalytics');
                // Route::get('/studentClassSchAnalytics/{school_id}', [DataCollectionController::class, 'studentClassSchAnalytics'])->name('studentClassSchAnalytics');
                Route::get('/getSchoolDetails/{school_id}', [DataCollectionController::class, 'getSchoolDetails'])->name('getSchoolDetails');
                Route::get('/getAppointment/{school_id}', [DataCollectionController::class, 'getAppointment'])->name('getAppointment');
                Route::get('/getSchoolOwner/{school_id}', [DataCollectionController::class, 'getSchoolOwner'])->name('getSchoolOwner');
                Route::get('/getTeachersTypes/{school_id}', [DataCollectionController::class, 'getTeachingStaffsCount'])->name('getTeachingStaffsCount');
                Route::post('/getTeachersTypes', [DataCollectionController::class, 'getTeachingStaffs'])->name('getTeachersTypes');
                Route::get('/getNonTeachersTypes/{school_id}', [DataCollectionController::class, 'getNonTeachingStaffsCount'])->name('getNonTeachingStaffsCount');
                Route::post('/getNonTeachersTypes', [DataCollectionController::class, 'getNonTeachingStaffs'])->name('getNonTeachingStaffs');
                Route::get('/getTeacherQualificationCount/{school_id}', [DataCollectionController::class, 'getTeacherQualificationCount'])->name('getTeacherQualificationCount');
                Route::get('/get_sch_classes/{school_id}', [DataCollectionController::class, 'get_sch_classes'])->name('get_sch_classes');
                Route::get('/getClassTeacher/{class_id}/{school_id}', [DataCollectionController::class, 'getClassTeacher'])->name('getClassTeacher');
                Route::get('/getClassPerformance/{class_id}/{school_id}/{sess_term_id?}', [DataCollectionController::class, 'getClassPerformance'])->name('getClassPerformance');
                Route::get('/getSubjectTeacherPerf/{school_id}/{class_id?}', [DataCollectionController::class, 'getSubjectTeacherPerf'])->name('getSubjectTeacherPerf');
                Route::post('/getQualificationDetails', [DataCollectionController::class, 'getQualificationDetails'])->name('getQualificationDetails');
                Route::get('/getRatio/{school_id}', [DataCollectionController::class, 'getRatio'])->name('getRatio');
                Route::get('/getQuota/{school_id}/{sess_term_id?}', [DataCollectionController::class, 'getQuota'])->name('getQuota');
                Route::get('/quota_placed/{school_id}', [DataCollectionController::class, 'quotaPlaced'])->name('quota_placed');
            });

            Route::prefix('bece_result')->name('bece_result.')->group(function () {
                Route::get('/', [DataCollectionController::class, 'bece_result_index'])->name('bece_result_index')->middleware('ensure_user_has_permission:datacollection.admin.bece_result.index');
                Route::get('/get_analytics/{sess_id?}', [DataCollectionController::class, 'get_bece_result_analytics'])->name('get_bece_result_analytics');
                Route::get('/get_bece_result_breakdown/{sess_id?}', [DataCollectionController::class, 'get_bece_result_breakdown'])->name('get_bece_result_breakdown');
                Route::get('/get_bece_result/{sess_id?}', [DataCollectionController::class, 'get_bece_result'])->name('get_bece_result');
                Route::get('/get_qualified_student/{sess_id?}', [DataCollectionController::class, 'get_qualified_student'])->name('get_qualified_student');
            });

            Route::prefix('result')->name('result.')->group(function () {
                Route::get('/', [DataCollectionController::class, 'general_result_index'])->name('index')->middleware('ensure_user_has_permission:datacollection.admin.result.index');
                Route::post('/chartdata', [DataCollectionController::class, 'general_result_chart_data'])->name('chartdata');
                Route::post('/performance_table', [DataCollectionController::class, 'general_result_performance_table_data'])->name('performance_table');
                Route::post('/performance_table/lga_breakdown', [DataCollectionController::class, 'general_result_performance_table_data_lga_breakdown'])->name('performance_table.lga_breakdown');
                Route::post('/performance_table/student_breakdown', [DataCollectionController::class, 'general_result_performance_table_data_student_breakdown'])->name('performance_table.student_breakdown');
                Route::post('/performance_table/student_breakdown/export', [DataCollectionController::class, 'export_general_result_performance_table_data_student_breakdown'])->name('performance_table.student_breakdown.export');
                Route::post('/performance_per_lga', [DataCollectionController::class, 'general_result_performance_per_lga'])->name('performance_per_lga');
                Route::post('/performance_per_lga/school_breakdown', [DataCollectionController::class, 'general_result_performance_per_lga_school_breakdown'])->name('performance_per_lga.school_breakdown');
                Route::post('/performance_per_lga/students_breakdown', [DataCollectionController::class, 'general_result_performance_per_lga_students_breakdown'])->name('performance_per_lga.students_breakdown');
                Route::post('/performance_per_lga/best_ten', [DataCollectionController::class, 'general_result_performance_per_lga_best_ten'])->name('performance_per_lga.best_ten');
            });
        });
    });
    /*
    |----------------------------------------------------
    |   SCRIPT DISTRIBUTION ROUTE
    |----------------------------------------------------
    */
    Route::prefix('script_distribution')->name('script_distribution.')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            /*
            |----------------------------------------------------
            |   LGA SCRIPT DISTRIBUTION ROUTE
            |----------------------------------------------------
            */
            Route::prefix('lga-mapping')->name('lga-mapping.')->group(function () {
                Route::get('/', [LgaMappingController::class, 'index'])->name('index');
                Route::post('/submit_lga_mapping', [LgaMappingController::class, 'submit_lga_mapping'])->name('submit_lga_mapping');
                Route::post('/get_lgas', [LgaMappingController::class, 'get_lgas'])->name('get_lgas');
                Route::get('/get_lgas_for_mapping', [LgaMappingController::class, 'get_lgas_for_mapping'])->name('get_lgas_for_mapping');
            });
            /*
            |----------------------------------------------------
            |  LGA SCHOOL SCRIPT DISTRIBUTION ROUTE
            |----------------------------------------------------
            */
            Route::prefix('sch-mapping')->name('sch-mapping.')->group(function () {
                Route::get('/', [SchMappingController::class, 'index'])->name('index');
                Route::post('/get_mapped_lgas', [SchMappingController::class, 'get_mapped_lgas'])->name('get_mapped_lgas');
                Route::post('/get_auth_zeo_schs', [SchMappingController::class, 'get_auth_zeo_schs'])->name('get_auth_zeo_schs');
                Route::post('/get_schs', [SchMappingController::class, 'get_schs'])->name('get_schs');
                Route::post('/insert_schs', [SchMappingController::class, 'insert_schs'])->name('insert_schs');
                Route::post('/submit_sch_mapping', [SchMappingController::class, 'submit_sch_mapping'])->name('submit_sch_mapping');
                Route::post('/prefill_selected_sch', [SchMappingController::class, 'prefill_selected_sch'])->name('prefill_selected_sch');
            });
            // });
            /*
            |----------------------------------------------------
            |  LGA SCHOOL SCRIPT DISTRIBUTION ROUTE
            |----------------------------------------------------
            */
            Route::prefix('spa-mapping')->name('spa-mapping.')->group(function () {
                Route::get('/', [SpaMappingController::class, 'index'])->name('index');
                Route::post('/get_mapped_schs', [SpaMappingController::class, 'get_mapped_schs'])->name('get_mapped_schs');
                Route::post('/get_auth_spa_sub', [SpaMappingController::class, 'get_auth_spa_sub'])->name('get_auth_spa_sub');
                Route::post('/get_teachers', [SpaMappingController::class, 'get_teachers'])->name('get_teachers');
                Route::post('/insert_subjects', [SpaMappingController::class, 'insert_subjects'])->name('insert_subjects');
                Route::post('/submit_spa_mapping', [SpaMappingController::class, 'submit_spa_mapping'])->name('submit_spa_mapping');
            });
            /*
            |----------------------------------------------------
            |  Teacher SCHOOL SCRIPT DISTRIBUTION ROUTE
            |----------------------------------------------------
            */
            Route::prefix('teacher-mapping')->name('teacher-mapping.')->group(function () {
                Route::get('/', [TeacherMappingController::class, 'index'])->name('index');
                Route::post('/get_allocated_schools', [TeacherMappingController::class, 'get_allocated_schools'])->name('get_allocated_schools');
                Route::post('/get_allocated_subjects', [TeacherMappingController::class, 'get_allocated_subjects'])->name('get_allocated_subjects');
                Route::post('/get_reg_sub_std', [TeacherMappingController::class, 'get_reg_sub_std'])->name('get_reg_sub_std');
                Route::post('/delete_score', [TeacherMappingController::class, 'delete_score'])->name("delete_score");
                Route::post('/add_score', [TeacherMappingController::class, 'add_score'])->name("add_score");

                Route::prefix('download')->name('download.')->group(function () {
                    Route::post('/bece_sample', [TeacherMappingController::class, 'download_bece_result_sample'])->name('bece_sample');
                });
                Route::prefix('upload')->name('upload.')->group(function () {
                    Route::post('/upload_result', [TeacherMappingController::class, 'upload_result'])->name('upload_result');
                });
            });
            /*
            |----------------------------------------------------
            |  LGA SCHOOL SCRIPT DISTRIBUTION ROUTE
            |----------------------------------------------------
            */
            Route::prefix('report')->name('report.')->group(function () {
                Route::get('/', [ReportController::class, 'index'])->name('index');
                Route::post('/get_school_data', [ReportController::class, 'get_school_data'])->name('get_school_data');
                Route::post('/clear_scores/{session_id}/{exam_type}/{sch_id}', [ReportController::class, 'clear_scores'])->name('clear_scores');
                Route::post('/get_total_uploaded_std', [ReportController::class, 'get_total_uploaded_std'])->name('get_total_uploaded_std');
                Route::post('/get_total_applicants', [ReportController::class, 'get_total_applicants'])->name('get_total_applicants');
                Route::post('/get_student_list', [ReportController::class, 'get_student_list'])->name('get_student_list');
                Route::post('/download_report_analysis', [ReportController::class, 'download_report_analysis'])->name('download_report_analysis');
            });
            /*
            |----------------------------------------------------
            |  Admission Bece Results Spread Script
            |----------------------------------------------------
            */
            Route::prefix('script')->name('script.')->group(function () {
                Route::get('/spread_admission_bece_results', [SpreadAdmissionBeceResultScriptController::class, 'spread_admission_bece_results'])->name('spread_admission_bece_results');
                Route::get('/sum_obj_and_theory', [SpreadAdmissionBeceResultScriptController::class, 'sum_obj_and_theory'])->name('sum_obj_and_theory');
                Route::get('/get_total_score', [SpreadAdmissionBeceResultScriptController::class, 'get_total_score'])->name('get_total_score');
                Route::post('/reconcile_learner', [SpreadAdmissionBeceResultScriptController::class, 'reconcile_learner'])->name('reconcile_learner');
            });
            /*
            |----------------------------------------------------
            |   BECE DOSSIER  ROUTE
            |----------------------------------------------------
            */
            Route::prefix('dossier')->name('dossier.')->group(function () {
                Route::get('/dossier_fillter/{school_id}/{session_id}', [BeceDossierController::class, 'dossier_fillter'])->name('dossier_fillter');
            });
            Route::prefix('bece')->name('bece.')->group(function () {
                Route::get('/certificate/{school_id}/{session_id}', [BeceDossierController::class, 'certificate_fillter'])->name('certificate');
            });
        });
    });

    /*
    |----------------------------------------------------
    |   PLACEMENT ROUTE
    |----------------------------------------------------
    */
    Route::prefix('placements')->name('placements.')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [PlacementsAdminController::class, 'index'])->name('index');
            Route::post('/all-secondary', [PlacementsAdminController::class, 'all_secondary'])->name('all-secondary');
            Route::post('/all-secondary-flagship', [PlacementsAdminController::class, 'all_secondary_for_flagship'])->name('all_secondary_for_flagship');
            Route::post('/create', [PlacementsAdminController::class, 'create'])->name('create');
            Route::post('/remove/school', [PlacementsAdminController::class, 'destroy'])->name('remove.school');
            Route::post('/paginated', [PlacementsAdminController::class, 'show'])->name('paginated');

            Route::prefix('list')->name('list.')->group(function () {
                Route::get('/', [PlacementsAdminController::class, 'placement_index'])->name('placement_index');
                Route::match(['GET', 'POST'], '/all', [PlacementsAdminController::class, 'get_placement_list_schools'])->name('paginated_placement_list_schools');
                Route::match(['GET', 'POST'], '/outgoing-quota', [PlacementsAdminController::class, 'getOutgoingQuota'])->name('getOutgoingQuota');
                Route::match(['GET', 'POST'], '/outgoing-quota-print', [PlacementsAdminController::class, 'getOutgoingQuotaPrint'])->name('getOutgoingQuotaPrint');
                Route::match(['GET', 'POST'], '/update-quota', [PlacementsAdminController::class, 'updatePublicPrimarySchoolQuota'])->name('updatePublicPrimarySchoolQuota');
                Route::match(['GET', 'POST'], '/incoming-quota', [PlacementsAdminController::class, 'getIncomingQuota'])->name('getIncomingQuota');
                Route::match(['GET', 'POST'], '/incoming-quota-print', [PlacementsAdminController::class, 'getIncomingQuotaPrint'])->name('getIncomingQuotaPrint');
                Route::match(['GET', 'POST'], '/placed-student/{school_id}', [PlacementsAdminController::class, 'getPlacedStudent'])->name('get_placed_student');
                Route::match(['GET', 'POST'], '/placed-secondary-student/{school_id}', [PlacementsAdminController::class, 'getSecondaryPlacedStudent'])->name('get_Secondary_placed_student');
                Route::post('/analytics/{school_type?}', [PlacementsAdminController::class, 'paginated_placement_list_analytics'])->name('paginated_placement_list_analytics');
                Route::post('/student_school_information', [PlacementsAdminController::class, 'student_school_information'])->name('student_school_information');
                Route::post('/set', [PlacementsAdminController::class, 'store_quota'])->name('store');
                Route::get('/remove_all_placements/{school_id}/{session_id}/{type}', [PlacementsAdminController::class, 'removeSchoolPlacement'])->name('remove_all_placements');
                Route::post('change_school', [PlacementsAdminController::class, 'change_school'])->name('change_school');
                Route::post('/get_all_schools', [PlacementsAdminController::class, 'get_all_schools'])->name('get_all_schools');
            });
            Route::prefix('quota')->name('quota.')->group(function () {
                Route::get('/', [PlacementsAdminController::class, 'quota_index'])->name('index');
                Route::post('/all', [PlacementsAdminController::class, 'get_paginated_schools'])->name('painated');
                Route::post('/set', [PlacementsAdminController::class, 'store_quota'])->name('store');
            });
        });
        Route::prefix('client')->name('client.')->middleware('authenticate_route_visit')->group(function () {
            Route::get('/', [PlacementsClientController::class, 'client_index'])->name('index');
            Route::post('/all-students', [PlacementsClientController::class, 'all_students'])->name('paginated');
            Route::post('/all_ce_applicants', [PlacementsClientController::class, 'all_ce_applicants'])->name('all_ce_applicants');
            Route::post('/admitToMySch', [PlacementsClientController::class, 'admitToMySch'])->name('admitToMySch');
            Route::post('/all_flagship_students', [PlacementsClientController::class, 'all_flagship_students'])->name('all_flagship_students');
            Route::post('/all-splaced-students', [PlacementsClientController::class, 'all_placed_students'])->name('paginated_placed');
            Route::post('/all-splaced-analytics', [PlacementsClientController::class, 'fetchPlacementAnalytics'])->name('placed_analytics');
            Route::post('/ce_applicant_analytics', [PlacementsClientController::class, 'fetch_ce_applicant_analytics'])->name('ce_applicant_analytics');
            Route::post('/direct_placement_analytics', [PlacementsClientController::class, 'fetch_direct_placement_analytics'])->name('direct_placement_analytics');
            Route::post('/get-admission-school-cutoff', [PlacementsClientController::class, 'getSchoolCutoff'])->name('getSchoolCutoff');
            Route::post('/create', [PlacementsClientController::class, 'create'])->name('create');
            Route::post('/remove', [PlacementsClientController::class, 'remove_student_placement'])->name('remove');
            Route::get('/get-jss1-classes/{school_id}', [PlacementsClientController::class, 'get_jss1_classes'])->name('get_jss1_classes');
            Route::post('/add_to_class/{school_id}', [PlacementsClientController::class, 'add_to_class'])->name('add_to_class');
        });
        Route::get('/my-placement', [PlacementsClientController::class, 'student_index'])->name('my_placement');
        Route::post('/student-info', [PlacementsClientController::class, 'student_info'])->name('student_info');
    });

    /*
    |----------------------------------------------------
    |   Data Update Request
    |----------------------------------------------------
    */
    Route::prefix('data_update_request')->name('data_update_request.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
        Route::get('/', [EdutamsDataUpdateRequestController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:data_update_request.index'); //->middleware('permission:data_update_request.admin');
        Route::post('/paginated', [EdutamsDataUpdateRequestController::class, 'get_paginated_records'])->name('paginated');
        Route::post('/analytics', [EdutamsDataUpdateRequestController::class, 'analytics'])->name('analytics');
        Route::post('/reverse-application/{id}', [EdutamsDataUpdateRequestController::class, 'reverse'])->name('reverse_application');
        Route::put('/change-status', [EdutamsDataUpdateRequestController::class, 'change_status'])->name('change-status');

        Route::prefix("/client")->name("client.")->group(function () {

            Route::get('/', [EdutamsDataUpdateRequestController::class, 'clientIndex'])->name('index'); //->middleware('permission:data_update_request.client');//->name('index')->middleware('ensure_user_has_permission:data_update_request.index');
            Route::post('/class/{school_id}', [EdutamsDataUpdateRequestController::class, 'getClasses'])->name('get_classes'); //->middleware('permission:data_update_request.client');//->name('index')->middleware('ensure_user_has_permission:data_update_request.index');
            Route::post('/paginated', [EdutamsDataUpdateRequestController::class, 'get_paginated_records_client'])->name('paginated');
            Route::post('/get_learner_with_lin', [EdutamsDataUpdateRequestController::class, 'get_learner_with_lin'])->name('get_learner_with_lin');
            Route::get('/get_payment_schedule_for_change_of_data', [EdutamsDataUpdateRequestController::class, 'get_payment_schedule_for_change_of_data'])->name('get_payment_schedule_for_change_of_data');
            Route::post('/make_payment', [EdutamsDataUpdateRequestController::class, 'make_payment'])->name('make_payment');
            Route::post('/callback-autocredit', [EdutamsDataUpdateRequestController::class, 'callback_autocredit'])->name('callback-autocredit');
            Route::post('/pay_history', [EdutamsDataUpdateRequestController::class, 'pay_history'])->name('pay_history');
            Route::post('/change_request_edit', [EdutamsDataUpdateRequestController::class, 'change_request_edit'])->name('change_request_edit');
            Route::post('/check_payment', [EdutamsDataUpdateRequestController::class, 'check_payment'])->name('check_payment');
        });
        Route::get('/print_receipt/{transaction_reference_id}', [EdutamsDataUpdateRequestController::class, 'payment_receipt'])->name('print_receipt');
    });

    /*
    |----------------------------------------------------
    |   PHET ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/phet')->name('phet.')->group(function () {
        // Admin Route
        Route::prefix('/admin')->name('admin.')->group(function () {
            Route::prefix("/manage_subjects_topics")->name("manage_subjects_topics.")->group(function () {
                Route::get('/', [AdminController::class, 'index'])->name('index');
                Route::post('/subjects/all', [AdminController::class, 'all_subjects'])->name("subjects.all");
                Route::post('/create_subject', [AdminController::class, 'create_subject'])->name("subjects.create");
                Route::post('/edit_subject', [AdminController::class, 'edit_subject'])->name("subjects.edit");
                Route::post('/delete_subject', [AdminController::class, 'delete_subject'])->name("subjects.delete");
                // Topics
                Route::post('/topics/all', [AdminController::class, 'all_topic'])->name("topics.all");
                Route::post('/create_topic', [AdminController::class, 'create_topic'])->name("topics.create");
                Route::post('/edit_topic', [AdminController::class, 'edit_topic'])->name("topics.edit");
                Route::post('/delete_topic', [AdminController::class, 'delete_topic'])->name("topics.delete");
            });

            Route::prefix("/manage_simulation_link")->name("manage_simulation_link.")->group(function () {
                Route::get('/', [AdminController::class, 'simulation_link_index'])->name('index');
                Route::post('/all', [AdminController::class, 'all_simulation_links'])->name("all");
                Route::post('/create', [AdminController::class, 'create_simulation_link'])->name("create");
                Route::post('/edit', [AdminController::class, 'edit_simulation_link'])->name("edit");
                Route::post('/delete', [AdminController::class, 'delete_simulation_link'])->name("delete");
            });
        });

        // Client
        Route::prefix("/client")->name("client.")->group(function () {
            Route::prefix('/simulations')->name("simulations.")->group(function () {
                Route::get('/', [ClientController::class, 'index'])->name("index");
                Route::get('/view', [ClientController::class, 'showSimulation'])->name("showSimulation");
                Route::post('/all', [ClientController::class, 'show'])->name("all");
                Route::post('/streaming', [ClientController::class, 'streamPhetSim'])->name("stream");
                Route::post('/streamed/{user_id}', [ClientController::class, 'streamedPhetSim'])->name("streamed");
            });
        });
    });

    /*
    |----------------------------------------------------
    |   GATEWAY SETUP ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/gateway')->name('gateway.')->group(function () {
        Route::get('/', [PaymentGatewayController::class, 'index'])->name('index');
        Route::get('/get', [PaymentGatewayController::class, 'all_gateways'])->name('get');
        Route::post('/', [PaymentGatewayController::class, 'create_gateways'])->name('create');
        Route::post('/{payment_gateway_id}', [PaymentGatewayController::class, 'update_gateways'])->name('update');
    });

    /*
    |----------------------------------------------------
    |   REVENUE HEAD SETUP ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/revenue')->name('revenue.')->group(function () {
        Route::get('/', [PaymentRevenueController::class, 'index'])->name('index');
        Route::get('/get', [PaymentRevenueController::class, 'all_revenues'])->name('get');
        Route::post('/', [PaymentRevenueController::class, 'create_revenues'])->name('create');
        Route::post('/{payment_revenue_id}', [PaymentRevenueController::class, 'update_revenues'])->name('update');
    });
    /*
    |----------------------------------------------------
    |   PAYMENT NAME SETUP ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/payment_name')->name('payment_name.')->group(function () {
        Route::get('/', [PaymentNameController::class, 'index'])->name('index');
        Route::get('/get', [PaymentNameController::class, 'all_payment_name'])->name('get');
        Route::post('/', [PaymentNameController::class, 'create_payment_name'])->name('create');
        Route::post('/{payment_name_id}', [PaymentNameController::class, 'update_payment_name'])->name('update');
    });
    /*
    |----------------------------------------------------
    |   PAYMENT NAME SETUP ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/payment_name')->name('payment_name.')->group(function () {
        Route::get('/', [PaymentScheduleController::class, 'index'])->name('index');
        Route::get('/get', [PaymentScheduleController::class, 'all_payment_name'])->name('get');
        Route::post('/', [PaymentScheduleController::class, 'create_payment_name'])->name('create');
        Route::post('/{payment_name_id}', [PaymentScheduleController::class, 'update_payment_name'])->name('update');
    });

    /*
    |----------------------------------------------------
    |   DIGITAL CONTENT ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/digital_content')->name('digital_content.')->group(function () {
        Route::post('/add_teachers', [TeacherController::class, 'add_teachers_for_content'])->name('add_teachers');
        Route::post('/remove_teachers/{user_id}', [TeacherController::class, 'remove_teachers_for_content'])->name('remove_teachers');
        Route::prefix('/content_creator')->name('content_creator.')->group(function () {
            Route::get('/', [DigitalContentCreatorController::class, 'index'])->name('index');
            Route::match(['post', 'get'], '/getTeachers', [DigitalContentCreatorController::class, 'getTeachers'])->name('getTeachers');
            Route::match(['post', 'get'], '/get_subject_teacher', [DigitalContentCreatorController::class, 'get_subject_teacher'])->name('get_subject_teacher');
            Route::post('/save_mapping', [DigitalContentCreatorController::class, 'save_mapping'])->name('save_mapping');
            Route::get('/get_divisions_mapping', [DigitalContentCreatorController::class, 'get_divisions_mapping'])->name('get_divisions_mapping');
        });

        Route::prefix('/digital_cord_reviewer')->name('digital_cord_reviewer.')->group(function () {
            Route::get('/', [DigitalCoordinatorReviewerController::class, 'index'])->name('index');
            Route::match(['post', 'get'], '/save_mapping_coord_Reviewer', [DigitalCoordinatorReviewerController::class, 'save_mapping_coord_Reviewer'])->name('save_mapping_coord_Reviewer');
            Route::match(['post', 'get'], '/get_subject', [DigitalCoordinatorReviewerController::class, 'get_subject'])->name('get_subject');
            Route::post('/get_mapping_count', [DigitalCoordinatorReviewerController::class, 'get_mapping_count'])->name('get_mapping_count');
        });

        // upload_report
        Route::prefix('/upload_report')->name('upload_report.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
            Route::get('/', [UploadReportController::class, 'capture_index'])->name('index');
            Route::post('/mappings', [UploadReportController::class, 'fetch_content_mappings'])->name('mappings');
            Route::post('/upload_scheme', [UploadReportController::class, 'fetch_upload_scheme'])->name('upload_scheme');
            Route::post('/add_content', [UploadReportController::class, 'upload_content_for_subtopic'])->name('add_content');
            Route::post('/review_content', [UploadReportController::class, 'review_content'])->name('review_content');
            Route::post('/analytics', [UploadReportController::class, 'fetch_upload_analytics'])->name('analytics');
            Route::post('/analytics_without_subject', [UploadReportController::class, 'fetch_upload_analytics_without_subject'])->name('analytics_without_subject');
            // Analytics
            Route::prefix('/report_analytics')->name('report_analytics.')->group(function () {
                Route::get('', [UploadReportController::class, 'report_analytics'])->name('index');
                Route::get('/get_upload_analytics', [DigitalContentCreatorController::class, 'get_upload_analytics'])->name('get_upload_analytics');
            });
            Route::post('/map_scheme_for_content', [UploadReportController::class, 'map_scheme_for_content'])->name('map_scheme_for_content');
            Route::post('/get_scheme', [UploadReportController::class, 'get_scheme'])->name('get_scheme');
        });
    });


    /*
    |----------------------------------------------------
    |   DIGITAL CLASS ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/digital_class')->name('digital_class.')->group(function () {
        Route::prefix('/scheme_of_work')->name('scheme_of_work.')->group(function () {
            Route::get('/', [SchemeOfWorkController::class, 'index'])->name('index'); //->middleware('ensure_user_has_permission:digital_class.scheme_of_work.index');
            Route::get('/get_weeks', [SchemeOfWorkController::class, 'get_weeks'])->name('get_weeks');
            Route::match(['get', 'post'], '/get_scheme_of_work', [SchemeOfWorkController::class, 'getSchemeOfWork'])->name('get_scheme_of_work');
            Route::post('/add_scheme', [SchemeOfWorkController::class, 'add_scheme'])->name('add_scheme');
            Route::post('/add_more_subtopic', [SchemeOfWorkController::class, 'add_more_subtopic'])->name('add_more_subtopic');
            Route::post('/update_scheme', [SchemeOfWorkController::class, 'updateSchemeofWork'])->name('update_scheme');
            Route::post('/update_scheme_topic', [SchemeOfWorkController::class, 'update_scheme_topic'])->name('update_scheme_topic');
            Route::post('/delete_subtopic', [SchemeOfWorkController::class, 'delete_subtopic'])->name('delete_subtopic');
            Route::post('/delete_topic', [SchemeOfWorkController::class, 'delete_topic'])->name('delete_topic');
            Route::post('/delete_lessonnote', [SchemeOfWorkController::class, 'delete_lesson_note'])->name('delete_lessonnote');
            Route::post('/delete_scheme_of_work', [SchemeOfWorkController::class, 'delete_scheme_of_work'])->name('delete_scheme_of_work');
            Route::post('/update_scheme_set_topic', [SchemeOfWorkController::class, 'update_scheme_set_topic'])->name('update_scheme_set_topic');
            Route::get('/get_content_for_scheme/{scheme_id}', [SchemeOfWorkController::class, 'get_content_for_scheme'])->name('get_content_for_scheme');
        });

        Route::prefix('/recorded_class')->name('recorded_class.')->group(function () {
            Route::get('/', [RecordedClassController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:digital_class.recorded_class.index');
            Route::match(['get', 'post'], '/get_recorded_videos', [RecordedClassController::class, 'RecordedVideos'])->name('get_recorded_videos');
            Route::post('/add_content', [RecordedClassController::class, 'add_recorded_class_content'])->name('add_content');
            Route::get('/classroom', [RecordedClassController::class, 'classroom'])->name('classroom.index')->middleware('ensure_user_has_permission:digital_class.recorded_class.content.join_class');
            Route::get('/view_content', [RecordedClassController::class, 'viewContent'])->name('view_content')->middleware('ensure_user_has_permission:digital_class.recorded_class.content.view');;
            Route::post('/delete_content', [RecordedClassController::class, 'deleteContent'])->name('delete_content');
            Route::post('/student/joined', [RecordedClassController::class, 'studentJoined'])->name('student.joined');
            Route::get('/activate', [RecordedClassController::class, 'approve_recorded_video'])->name('activate');
            Route::get('/rating/get', [RecordedClassController::class, 'get_rating_categories'])->name('rating.get');
            Route::post('rating/save', [RecordedClassController::class, 'save_rating'])->name('rating.save');
        });

        Route::prefix('/live_class')->name('live_class.')->group(function () {
            Route::get('/', [LiveClassController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:digital_class.live_class.index');
            Route::post('/create', [LiveClassController::class, 'CreateMeetingLink'])->name('create');
            Route::post('/classes_count', [LiveClassController::class, 'count_classes'])->name('classes_count');
            Route::post('/fetch', [LiveClassController::class, 'fetch_live_classes'])->name('fetch');
            Route::get('/weeks', [LiveClassController::class, 'GetWeeks'])->name('weeks');
            Route::post('/topic', [LiveClassController::class, 'SchemeTopic'])->name('topic');
            Route::post('/schedule', [LiveClassController::class, 'createLiveClass'])->name('schedule');
            Route::post('/schedule/edit', [LiveClassController::class, 'editLiveClass'])->name('schedule.edit');
            Route::post('/get_rating', [LiveClassController::class, 'getClassRating'])->name('get_rating');

            Route::prefix('/student')->name('student.')->group(function () {
                Route::get('/subject', [LiveClassController::class, 'fetch_student_subject'])->name('subject');
                Route::post('/liveclasses', [LiveClassController::class, 'fetch_student_liveclasses'])->name('liveclasses');
                Route::post('/liveclasses/count', [LiveClassController::class, 'fetch_student_liveclassesCount'])->name('liveclasses.count');
                Route::post('/join_class', [LiveClassController::class, 'student_join_class'])->name('join_class');
                Route::get('/rating/get', [LiveClassController::class, 'get_rating_categories'])->name('rating.get');
                Route::post('/rating/save', [LiveClassController::class, 'save_student_ratings'])->name('rating.save');
            });
        });

        // student Lesson Note Route
        Route::prefix('/student_lesson_note')->name('student_lesson_note.')->group(function () {
            Route::get('/', [StudentLessonNoteController::class, 'index'])->name('index');
            Route::get('/subject_assessment/lesson/{subject_id}', [StudentLessonNoteController::class, 'getSubjectLesson'])->name('digital_class.subject_assessment');
            Route::get('/subject_assessment/{subject_id}', [StudentLessonNoteController::class, 'subjectAssessment'])->name('subject_assessment');
            Route::get('/lesson_content/{scheme_of_work_id}', [StudentLessonNoteController::class, 'lessonContent'])->name('lesson_content');
            Route::get('/get/lesson_content/{scheme_of_work_id}', [StudentLessonNoteController::class, 'getLessonContent'])->name('get_lesson_content');
            Route::get('/student_assessment/{scheme_of_work_id}/{week_id}', [StudentLessonNoteController::class, 'student_assessment'])->name('student_assessment');
            Route::get('/retake_student_assessment/{scheme_of_work_id}', [StudentLessonNoteController::class, 'retake_student_assessment'])->name('retake_student_assessment');
            Route::get('/random_assessment/{week_id}', [StudentLessonNoteController::class, 'random_assessment'])->name('random_assessment');
            Route::get('/completed/{quiz_id}/{user_id}/{week_id?}', [StudentLessonNoteController::class, 'completed'])->name('completed');
            Route::get('/completedRandom/{user_id}', [StudentLessonNoteController::class, 'completedRandom'])->name('completedRandom');
            Route::get('/attempt/{id}', [StudentLessonNoteController::class, 'attemptQuiz'])->name('attempt');

            // Route::get('/lesson_note/{weekId}', [StudentLessonNoteController::class, 'LessonNote'])->name('student_lesson_note.lesson_note');
            Route::get('/lesson_note', [StudentLessonNoteController::class, 'LessonNote'])->name('student_lesson_note.lesson_note');
            Route::get('/weeks', [StudentLessonNoteController::class, 'fetchWeek'])->name('student_lesson_note.weeks');

            Route::get('/get-quiz/{scheme_of_work_id}', [StudentLessonNoteController::class, 'quizForQuizStarted'])->name('student_lesson_note.get_quiz');
            Route::get('/get-quiz-random/{week_id}', [StudentLessonNoteController::class, 'quizForQuizRandom'])->name('student_lesson_note.get_quiz_random');
            Route::post('/endExam', [StudentLessonNoteController::class, 'endExam'])->name('student_lesson_note.endExam');
            Route::post('/retake_endExam', [StudentLessonNoteController::class, 'retake_endExam'])->name('student_lesson_note.retake_endExam');
            Route::post('/weekly_endExam', [StudentLessonNoteController::class, 'weekly_endExam'])->name('student_lesson_note.weekly_endExam');
            Route::post('/saveAnswer', [StudentLessonNoteController::class, 'saveAnswer'])->name('quiz.student.saveAnswer');
            Route::post('/save-reading-mode', [StudentLessonNoteController::class, 'saveReadingMode'])->name('quiz.save-reading-mode');
            Route::post('/record-visit', [StudentLessonNoteController::class, 'recordVisit'])->name('quiz.record-visit');
            Route::post('/record-quiz-visit', [StudentLessonNoteController::class, 'recordQuizVisit'])->name('quiz.record-quiz-visit');
            Route::post('/record-quiz-visit-weekly-assessment', [StudentLessonNoteController::class, 'recordQuizVisitForWeeklyAssessment'])->name('quiz.record-quiz-visit-weekly-assessment');

            Route::post('/saveTIme', [StudentLessonNoteController::class, 'saveTIme'])->name('quiz.student.saveTIme');
            Route::post('/saveTImeForWeeklyAssessment', [StudentLessonNoteController::class, 'saveTImeForWeeklyAssessment'])->name('quiz.student.saveTImeForWeeklyAssessment');

            Route::get('/lesson-analytic', [StudentLessonNoteController::class, 'lessonAnalytic'])->name('lesson-analytic');
            Route::post('/fetch-analytic', [StudentLessonNoteController::class, 'fetchAnalytic'])->name('fetch-analytic');

            // student Rating
            Route::post('/save-rating', [StudentLessonNoteController::class, 'saveRating'])->name('save-rating');
            Route::post('/get-rating', [StudentLessonNoteController::class, 'getRating'])->name('get-rating');
            Route::post('/get-intereaction', [StudentLessonNoteController::class, 'getIntereaction'])->name('get-intereaction');

            // student Analytics
            Route::get('/student-analytics', [StudentLessonNoteController::class, 'studentAnalytics'])->name('student-analytics');
            Route::get('/student-analytics/leaderboard', [StudentLessonNoteController::class, 'showLeaderboard'])->name('student-analytics-leaderboard');
            Route::get('/get-student-analytics', [StudentLessonNoteController::class, 'getStudentAnalytics'])->name('get-student-analytics');
            Route::get('/get_time_studied', [StudentLessonNoteController::class, 'TimeSpentStudying'])->name('get_time_studied');
            Route::post('/create-point-weekly', [StudentLessonNoteController::class, 'createPointForWeekly'])->name('create-point-weekly');
            Route::post('/create-badge-point-quiz', [StudentLessonNoteController::class, 'createBadgePointForQuiz'])->name('create-badge-point-quiz');
            Route::get('/get-badge-point', [StudentLessonNoteController::class, 'getBadgePoint'])->name('get-badge-point');
            Route::get('/get-badge-point-quiz-main', [StudentLessonNoteController::class, 'getBadgePointForMain'])->name('get-badge-point-quiz-main');
            Route::get('/get-all-badge-point', [StudentLessonNoteController::class, 'getAllBadgePoint'])->name('get-all-badge-point');
            Route::post('/claim-badge-point', [StudentLessonNoteController::class, 'claimBadgePoint'])->name('claim-badge-point');
            Route::post('/claim-badge-point-quiz-main', [StudentLessonNoteController::class, 'claimBadgePointForMainQuiz'])->name('claim-badge-point-quiz-main');
            Route::get('/get_subjects', [StudentLessonNoteController::class, 'getSubjects'])->name('get_subjects');
            Route::get('/get_months_by_session_term', [StudentLessonNoteController::class, 'getMonthsBySessionTerm'])->name('get_months_by_session_term');
            Route::post('/get_all_learners_points', [StudentLessonNoteController::class, 'getAllLernersPoint'])->name('get_all_learners_points');
            Route::get('/get_top_learners', [StudentLessonNoteController::class, 'getTopLearners'])->name('get_top_learners');
            Route::get('/get_top_five_learners', [StudentLessonNoteController::class, 'getTopFiveLearners'])->name('get_top_five_learners');
        });
        // End of Student Lesson Note route


        // Teacher Lesson Note Route
        Route::prefix('/teacher_lesson_note')->name('teacher_lesson_note.')->group(function () {
            Route::get('/', [TeacherLessonNoteController::class, 'index'])->name('index');
            Route::post('/record-visit', [TeacherLessonNoteController::class, 'recordVisit'])->name('quiz.record-visit');
            Route::get('/index-two', [TeacherLessonNoteController::class, 'indexTwo'])->name('index-two');
            Route::get('/show_quiz_report', [TeacherLessonNoteController::class, 'showQuizReport'])->name('show_quiz_report');
            Route::get('/get_quiz_assesment/{week_id}/{topic_reference_id}', [TeacherLessonNoteController::class, 'get_quiz_assesment'])->name('get_quiz_assesment');
            Route::get('/weeks', [TeacherLessonNoteController::class, 'fetchWeekForTeacher'])->name('student_lesson_note.weeks');

            Route::match(['get', 'post'], '/topic', [TeacherLessonNoteController::class, 'topic'])->name('topic');
            Route::get('/view_content/{scheme_of_work_id}', [TeacherLessonNoteController::class, 'viewContent'])->name('view-content');

            Route::get('/get_all_term', [TeacherLessonNoteController::class, 'get_all_term'])->name('digital_class.get_all_term');
            Route::get('/get_all_programmes/{term_id}', [TeacherLessonNoteController::class, 'getAllProgrammes'])->name('digital_class.get_all_programmes');
            Route::get('/get_class_only/{programme_id}', [TeacherLessonNoteController::class, 'getClassesOnly'])->name('digital_class.get_class_only');
            Route::get('/get_programme_subject/{programme_id}', [TeacherLessonNoteController::class, 'getProgrammeSubject'])->name('digital_class.get_programme_subject');
            Route::match(['get', 'post'], '/get_scheme_of_work', [TeacherLessonNoteController::class, 'getSchemeOfWork'])->name('digital_class.get_scheme_of_work');
            Route::get('/get_topic', [TeacherLessonNoteController::class, 'getTopic'])->name('digital_class.get_topic');
            Route::get('/analytic', [TeacherLessonNoteController::class, 'analytic'])->name('digital_class.analytic');
            Route::get('/get_class_subject_only/{class_id}', [TeacherLessonNoteController::class, 'getClassSubject'])->name('digital_class.get_class_subject_only');
            Route::post('/fetch_analytic', [TeacherLessonNoteController::class, 'teacher_lesson_note'])->name('fetch_analytic');
            Route::post('/fetch_analytic_concept_understand', [TeacherLessonNoteController::class, 'fetch_analytic_concept_understand'])->name('fetch_analytic_concept_understand');
            Route::post('/fetch_analytic_retention_rate', [TeacherLessonNoteController::class, 'fetch_analytic_retention_rate'])->name('fetch_analytic_retention_rate');
            Route::post('/analytic_note_read_assessment_take', [TeacherLessonNoteController::class, 'fetch_analytic_note_read_assessment_taken'])->name('analytic_note_read_assessment_take');
            //not weekly
            Route::post('/teacher_lesson_note_percentage_concept_understand', [TeacherLessonNoteController::class, 'teacher_lesson_note_percentage_concept_understand'])->name('teacher_lesson_note_percentage_concept_understand');
            Route::post('/teacher_lesson_note_graph_concept_understand', [TeacherLessonNoteController::class, 'teacher_lesson_note_graph_concept_understand'])->name('teacher_lesson_note_graph_concept_understand');
            Route::post('/teacher_lesson_note_combined_concept_understand', [TeacherLessonNoteController::class, 'teacher_lesson_note_combined_concept_understand'])->name('teacher_lesson_note_combined_concept_understand');
            // weekly
            Route::post('/teacher_lesson_note_percentage_retention_rate', [TeacherLessonNoteController::class, 'teacher_lesson_note_percentage_retention_rate'])->name('teacher_lesson_note_percentage_retention_rate');
            Route::post('/teacher_lesson_note_graph_retention_rate', [TeacherLessonNoteController::class, 'teacher_lesson_note_graph_retention_rate'])->name('teacher_lesson_note_graph_retention_rate');
            Route::post('/teacher_lesson_note_combined_retention_rate', [TeacherLessonNoteController::class, 'teacher_lesson_note_combined_retention_rate'])->name('teacher_lesson_note_combined_retention_rate');

            //    mode

            Route::post('/lesson_note_mode_fetch', [TeacherLessonNoteController::class, 'lesson_note_mode_fetch'])->name('lesson_note_mode_fetch');
        });
        // End of Teacher Lesson Note route


        Route::prefix('/lesson_note')->name('lesson_note.')->group(function () {
            Route::post('/record-visit', [LessonNoteController::class, 'recordVisit'])->name('quiz.record-visit');
            Route::get('/', [LessonNoteController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:digital_class.lesson_note.index');
            Route::get('rating/get', [LessonNoteController::class, 'get_rating_categories'])->name('rating.get');
            Route::get('/classroom', [LessonNoteController::class, 'classroom'])->name('classroom.index')->middleware('ensure_user_has_permission:digital_class.lesson_note.content.join_class');
            Route::get('/view_content', [LessonNoteController::class, 'viewContent'])->name('view_content')->middleware('ensure_user_has_permission:digital_class.lesson_note.content.view');
            Route::post('/delete_content', [LessonNoteController::class, 'deleteContent'])->name('delete_content');
            Route::post('/student/joined', [LessonNoteController::class, 'studentJoined'])->name('student.joined');
            Route::get('/classes/{school_id}', [LessonNoteController::class, 'get_classes'])->name('classes');
            Route::post('/subjects', [LessonNoteController::class, 'get_subjects'])->name('subjects');
            Route::post('/fetch', [LessonNoteController::class, 'get_lesson_notes'])->name('fetch');
            Route::post('/add_content', [LessonNoteController::class, 'add_lesson_note_content'])->name('add_content');
            Route::get('/activate', [LessonNoteController::class, 'approve_lesson_note'])->name('activate');
            Route::post('rating/save', [LessonNoteController::class, 'save_rating'])->name('rating.save');
        });

        Route::prefix('/forum')->name('forum.')->group(function () {
            Route::post('/messages', [ForumChatController::class, 'getMessages'])->name('messages');
            Route::post('/messages/send', [ForumChatController::class, 'sendMessage'])->name('messages.send');
            Route::post('/messages/delete', [ForumChatController::class, 'deleteMessage'])->name('messages.delete');
            Route::post('/messages/send/file', [ForumChatController::class, 'sendFile'])->name('messages.send.file');
        });
    });

    Route::prefix('/e_resources')->name('e_resources.')->group(function () {
        Route::get('/', [EResourcesController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:digital_class.e_resources.index');
        // Route::get('/fetch_e_resources', [EResourcesController::class, 'fetch_e_resources'])->name('fetch_e_resources');
        Route::match(['get', 'post'], '/fetch_e_resources', [EResourcesController::class, 'fetch_e_resources'])->name('fetch_e_resources');
    });


    /*
    |----------------------------------------------------
    |   QUIZ ROUTE
    |----------------------------------------------------
    */
    Route::prefix('/quiz')->name('quiz.')->group(function () {
        // Route::get('/', [QuizController::class, 'quiz'])->name('quiz');

        Route::prefix('/admin')->name('admin.')->group(function () {
            Route::get('/settings', [QuizController::class, 'setting'])->name('settings.index');
            Route::prefix('/library')->name('library.')->group(function () {
                Route::get('', [QuizController::class, 'library'])->name('index');
                Route::post('/scheme_of_work', [QuizController::class, 'getSchemeForQuiz'])->name('scheme_of_work');
                Route::get('/get/quiz/{id}', [QuizController::class, 'getQuiz'])->name('get.quiz');
                Route::get('/get/quiz/question/{id}', [QuizController::class, 'getQuestions'])->name('get.quiz.question');
                Route::get('/question/delete', [QuizController::class, 'deleteQuestion'])->name('question.delete');
                Route::get('/questions/count/{quizId}', [QuizController::class, 'getNumberOfQuizQuestions'])->name('question.count');;
            });

            Route::post('/report/score-breakdown/print', [QuizController::class, 'print_breakdown'])->name('report.score-breakdown.print');

            Route::get('/manage-question/{id}', [QuizController::class, 'manageQuestion'])->name('manage-question');

            //create quiz route
            Route::post('/updateQuiz', [CreateQuizController::class, 'updateQuiz'])->name('quiz.admin.update.post');
            Route::post('/updateQuizForAll', [CreateQuizController::class, 'updateQuizForAll'])->name('quiz.admin.updateQuizForAll');
            Route::post('/createQuizQuestion', [CreateQuizController::class, 'createQuizQuestion'])->name('quiz.admin.createquizquestion.post');
            Route::post('/updateQuizQuestion', [CreateQuizController::class, 'updateQuizQuestion'])->name('quiz.admin.updatequizquestion.post');

            //quiz settings route
            Route::get('/category/manage-status', [QuizSettingsController::class, 'manage_cat_status'])->name('category.manage_status');
            Route::get('/settings/seed-settings', [QuizSettingsController::class, 'seedQuizSetup'])->name('seed.settings');
            // Route::get('/settings/seed-ratings', [QuizSettingsController::class, 'seedQuizRating'])->name('seed.ratings');


            // Quiz styles route
            Route::get('/settings/get-style', [QuizSettingsController::class, 'getStyle'])->name('settings.get-style');
            Route::get('/settings/manage-status', [QuizSettingsController::class, 'manage_style_status'])->name('settings.style-manage-status');

            ////library route

            Route::get('/term', [QuizController::class, 'get_term'])->name('get_all_term');
            Route::get('/all-programme', [QuizController::class, 'getAllProgrammes'])->name('getAllProgrammes');
            Route::get('/classes/{programme_id}', [QuizController::class, 'get_classes_only'])->name('classes');
            Route::get('/programme-subjects/{programme_id}', [QuizController::class, 'getProgrammeSubject'])->name('getProgrammeSubject');
            Route::post('/submit_pending', [QuizController::class, 'submit_faulty_quiz_scores'])->name('quiz.admin.submit_pending');
            Route::get('/manage_status', [QuizController::class, 'manage_status'])->name('manage_status');
            Route::get('/active-session-term', [QuizController::class, 'getActiveTerm'])->name('get_active_term');
            Route::post('/get/stats', [QuizController::class, 'Stats'])->name('quizzes.stats');
            Route::post('all/quizzes', [QuizController::class, 'allQuiz'])->name('quiz.quizzes');
        });

        //quiz list route
        Route::prefix('/quiz-list')->name('client.')->group(function () {
            Route::get('/', [QuizListController::class, 'QuizListIndex'])->name('quiz.admin.quiz-list');
            Route::match(['get', 'post'], '/sessionterm/subschool', [QuizListController::class, 'getSubSchSesTerm'])->name('sessionterm.subschool');
        });
        Route::prefix('/client')->name('client.')->group(function () {
            Route::get('/attempt/{id}', [QuizController::class, 'attempt'])->name('client.student.attempt');
            Route::get('/started/{id}', [QuizController::class, 'started'])->name('client.student.started');
            Route::get('/started/getquiz/{id}', [QuizController::class, 'quizForQuizStarted'])->name('quiz.student.started.getquiz');
            Route::post('/endExam', [QuizController::class, 'endExam'])->name('quiz.student.endExam');
            Route::post('/saveAnswer', [QuizController::class, 'saveAnswer'])->name('quiz.student.saveAnswer');
            Route::get('/show-report/{quiz_id}/{user_id}', [QuizController::class, 'show_report'])->name('quiz.student.show-report');
            Route::get('/report/score-breakdown/{quiz}/{id}', [QuizController::class, 'score_breakdown'])->name('report.score-breakdown');
        });
    });



    Route::get('/menu', [MenuContoller::class, 'menu'])->withoutMiddleware(['restrict_private_school_admin', 'ensure_teacher_status_is_active', 'ensure_school_allocation_is_set'])->name('menu');

    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard')->middleware(['student_has_uncompleted_form'])->withoutMiddleware(['restrict_private_school_admin']);

    Route::get('/profile/{user_id?}', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'updateUser'])->name('updateUser');
    Route::post('/change-profile-pic', [ProfileController::class, 'change_img'])->name('updatePicture');
    Route::post('/upload-signture', [ProfileController::class, 'upload_signature'])->name('upload_signature');
    Route::post('/change-password', [ProfileController::class, 'change_password'])->name('change_password');
    Route::post('/reset-password', [ProfileController::class, 'reset_password'])->name('reset_password');
    Route::get('/getSubjectAllocation/{user_id?}', [ProfileController::class, 'getSubjectAllocation'])->name('profile.getSubjectAllocation');


    Route::post('/dologin', [UserController::class, 'doLoginAs'])->name('dologin')->middleware('permission:core.users.teachers.login_as');
    Route::post('/dologinback', [UserController::class, 'dologinback'])->name('dologinback')->withoutMiddleware('ensure_school_allocation_is_set');
    Route::get('/previousLoggedUser', [UserController::class, 'previousLoggedUser'])->withoutMiddleware('ensure_school_allocation_is_set')->name('previousLoggedUser');

    Route::prefix('info')->name('info.')->group(function () {
        Route::get('/class-teacher', [DashboardController::class, 'classTeacher'])->name('classTeacher');
        Route::get('/subject-teacher/{user_id?}', [DashboardController::class, 'subjectTeacher'])->name('subjectTeacher');
    });



    Route::prefix('admission')->name('admission.')->group(function () {
        Route::get('/', [AdmissionController::class, 'index'])->name('index');
        Route::post('/get-admission-classes/{school_type_id}', [AdmissionController::class, 'getAdmissionClasses'])->name('getAdmissionClasses');
        Route::post('/get-quota/{school_id}/{admission_id}', [SchoolClassQuotaController::class, 'getQuota'])->name('getQuotas');
        Route::post('/set-quota/{school_id}/{admission_id}', [SchoolClassQuotaController::class, 'setQuota'])->name('setQuotas');
        Route::post('/save-quota/{session_id}', [SchoolClassQuotaController::class, 'saveQuota'])->name('saveQuota');
        Route::post('/check-quota', [SchoolClassQuotaController::class, 'checkQuota'])->name('checkQuota');
        Route::post('/check-quota-relocation', [SchoolClassQuotaController::class, 'checkQuotaRelocation'])->name('checkQuotaRelocation');
        Route::get('/getAdmissions/{fetch_type}', [AdmissionController::class, 'getAllPaginatedAdmissions'])->name('getAdmissionsNonPaginated');
        Route::delete('/delete-quota/{quota_id}', [SchoolClassQuotaController::class, 'deleteQuota'])->name('deleteQuotas');
        Route::get('/opened_admission/{id}', [AdmissionController::class, 'getOpenedAdmissions'])->name('getOpenedAdmissions');
        Route::get('/opened_bece_admission/{id}', [AdmissionController::class, 'getBeceOpenedAdmissions'])->name('getBeceOpenedAdmissions');
        Route::get('/opened_transfer_admission', [AdmissionController::class, 'getOpenedTransferAdmissions'])->name('getOpenedTransferAdmissions');
        Route::get('/active_admission/{is_bece?}', [AdmissionController::class, 'getActiveAdmissions'])->name('getActiveAdmissions');
        Route::get('/bece_admissions', [AdmissionController::class, 'getBeceAdmissions'])->name('getBeceAdmissions');
        Route::get('/active_ce_admission', [AdmissionController::class, 'getActiveCeAdmissions'])->name('getActiveCeAdmissions');
        Route::post('/toggleResult', [AdmissionController::class, 'toggleResult'])->name('toggleResult');
        Route::post('/check_if_paid', [AdmissionController::class, 'check_if_paid'])->name('check_if_paid');
        Route::post('/check_status', [AdmissionController::class, 'check_status'])->name('check_status');
        Route::post('/accept_offer', [AdmissionController::class, 'accept_offer'])->name('accept_offer');
        Route::get('/accept_offer_bulk', [AdmissionController::class, 'accept_offer_bulk'])->name('accept_offer_bulk');
        Route::post('/getAdmissionAnalytics/{admission_id}', [AdmissionController::class, 'getAdmissionAnalytics'])->name('getAdmissionAnalytics');
        Route::post('/getCeAdmissionAnalytics/{admission_id}', [AdmissionController::class, 'getCeAdmissionAnalytics'])->name('getCeAdmissionAnalytics');
        Route::get('/transfer_admission/{app_type}', [AdmissionController::class, 'getTransferAdmissions'])->name('getTransferAdmissions');
        Route::get('/applicant_details/{leaners_id}', [AdmissionController::class, 'getApplicantDetails'])->name('getApplicantDetails');
        Route::get('/technical_applicant_details/{leaners_id}', [AdmissionController::class, 'getTechnicalLearner'])->name('technical_applicant_details');
        Route::get('/applicant_details_screening/{leaners_id}', [AdmissionController::class, 'getApplicantDetailScreening'])->name('getApplicantDetailScreening');
        Route::get('/applicant_details_transfer/{leaners_id}', [AdmissionController::class, 'getApplicantDetailTransfer'])->name('getApplicantDetailTransfer');
        Route::get('/applicant_details2/{leaners_id}/{session_id}', [AdmissionController::class, 'getApplicantDetailsForPublic'])->name('getApplicantDetailsForPublic');
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [AdmissionController::class, 'admission_bursary'])->name('admission_bursary');
            Route::post('/all', [ApplicationController::class, 'paginated_applicants'])->name('paginated_applicants');
            Route::get('/payment', [AdmissionController::class, 'admission_payment_bursary'])->name('admission_payment_bursary');

            Route::prefix('bece')->name('bece.')->group(function () {
                Route::get('/', [BECEController::class, 'resultIndex'])->name('resultIndex');
                Route::get('/all_applicants', [BECEController::class, 'all_applicants'])->name('reports')->middleware('ensure_user_has_permission:admission.admin.bece.reports');
                Route::get('/results/applicants', [BECEController::class, 'bece_lga_applicants'])->name('bece_lga_applicants');
                Route::prefix("result")->name("result.")->group(function () {
                    Route::prefix("grade")->name("grade.")->group(function () {
                        Route::get('/', [BECEController::class, 'beceGrade'])->name('index');
                        Route::post('all_grade_result', [BECEController::class, 'allGradeResult'])->name('all');
                        Route::get('active_admission', [BECEController::class, 'activeAdmission'])->name('all_admission');
                        Route::post('create', [BECEController::class, 'createGrade'])->name('create');
                        Route::post('update', [BECEController::class, 'updateGrade'])->name('update');
                        Route::post('delete', [BECEController::class, 'deleteGradeResult'])->name('delete');
                        Route::post('manage_status', [BECEController::class, 'chageStatus'])->name('manage_status');
                    });
                });
                Route::get('/lin/update', [BECEController::class, 'update_lin'])->name('update_lin');
                Route::get('/result/payment', [BECEController::class, 'result_service_charge_index'])->name('result.payment');
                Route::post('/lin/update/applicants', [BECEController::class, 'fetch_private_applicant'])->name('update_lin.applicants');
                Route::post('/lin/update/applicants/verify', [BECEController::class, 'verify_applicant_lin'])->name('update_lin.applicants.verify');
                Route::post('/lin/update/applicants/save', [BECEController::class, 'update_applicant_lin'])->name('update_lin.applicants.save');
                Route::post('/result/payment/create_transaction', [BECEController::class, 'result_service_charge_payment'])->name('result.payment.create_transaction');
                Route::post('/result/payment/history', [BECEController::class, 'result_payment_history'])->name('result.payment.history');
                Route::post('/result/payment/callback-autocredit', [BECEController::class, 'callback_autocredit'])->name('result.payment.callback-autocredit');
                Route::prefix('broadsheet')->name('broadsheet.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
                    Route::get('/', [BECEController::class, 'broadsheet'])->name('index');
                    Route::post('fetch', [BECEController::class, 'fetch_bece_broad_sheet_data'])->name('fetch');
                    Route::post('export', [BECEController::class, 'export_broad_sheet_data'])->name('export');
                });
                Route::prefix('summarysheet')->name('summarysheet.')->group(function () {
                    Route::get('/', [BeceSummarySheetController::class, 'summarysheet'])->name('index');
                    Route::post('fetch', [BeceSummarySheetController::class, 'fetch_summarysheet_data'])->name('fetch');
                    Route::prefix('download')->name('download.')->group(function () {
                        Route::post('/summary_excel', [BeceSummarySheetController::class, 'summary_excel'])->name('admission.admin.bece.summarysheet.download.summary_excel');
                    });
                });
                Route::prefix('view_dossier')->name('view_dossier.')->group(function () {
                    Route::get('/', [BeceDossierController::class, 'index'])->name('index');
                    Route::match(['get', 'post'], '/get_schools', [BeceDossierController::class, 'get_schools'])->name('get_schools');
                    Route::match(['post', 'get'], '/paginated_students', [BeceDossierController::class, 'show'])->withoutMiddleware('restrict_private_school_admin')->name('paginated_students');
                    Route::get('/verify_dossier/{applicant_no}', [BeceDossierController::class, 'verify_dossier'])->withoutMiddleware(['restrict_private_school_admin'])->name('verify_dossier');
                    Route::get('/verify_certificate/{applicant_no}', [BeceDossierController::class, 'verify_certificate'])->name('verify_certificate');
                    Route::get('/admin_bece_result/{applicant_number?}', [BeceDossierController::class, 'admin_bece_result'])->name('admin_bece_result');
                    Route::get('/my_bece_result/{applicant_number?}', [BeceDossierController::class, 'my_bece_result'])->withoutMiddleware(['restrict_private_school_admin'])->name('my_bece_result');
                    Route::get('/student_preview_bece_result/{learner_id}', [BeceDossierController::class, 'student_preview_bece_result'])->name('student_preview_bece_result');
                    Route::get('/check_payment_status/{applicant_no}', [BeceDossierController::class, 'check_payment_status'])->name('check_payment_status');
                    Route::post('/create_transaction', [BeceDossierController::class, 'create_transaction'])->name('create_transaction');
                    Route::match(['get', 'post'], '/callback-autocredit', [BeceDossierController::class, 'callback_autocredit'])->name('callback_autocredit');
                    Route::get('/display_transaction_btn/{applicant_no}', [BeceDossierController::class, 'display_transaction_btn'])->name('display_transaction_btn');
                    Route::post('/fetch_transaction_history', [BeceDossierController::class, 'fetch_transaction_history'])->name('fetch_transaction_history');
                });

                Route::prefix('placement')->name('placement.')->group(function () {
                    Route::get('/', [BecePlacementController::class, 'index'])->name('index')
                        ->middleware('ensure_user_has_permission:admission.admin.bece.placement.place_to');
                    Route::post('/paginated', [BecePlacementController::class, 'show'])->name('paginated');
                    Route::post('/secondary_schs', [BecePlacementController::class, 'secondary_schs'])->name('secondary_schs');
                    Route::post('/create', [BecePlacementController::class, 'create'])->name('create');
                    Route::match(['GET', 'POST'], '/place_to', [BecePlacementController::class, 'place_to'])->name('place_to')
                        ->middleware('ensure_user_has_permission:admission.admin.bece.placement.place_to');

                    Route::get('/placement_status/{learner_id}', [BecePlacementController::class, 'placement_status'])->name('placement_status');
                    Route::post('/all-students', [BecePlacementController::class, 'all_students'])->name('all_students_paginated');
                    Route::match(['get', 'post'], '/place_students', [BecePlacementController::class, 'place_students'])->name('place');

                    Route::get('/sch_placement_list', [BecePlacementController::class, 'sch_placement_list'])->name('sch_placement_list')
                        ->middleware('ensure_user_has_permission:admission.admin.bece.placement.place_to');

                    Route::post('/all-placed-students', [BecePlacementController::class, 'all_placed_students'])->name('paginated_placed');
                    Route::get('/get-ss1-classes/{school_id?}', [BecePlacementController::class, 'get_ss1_classes'])->name('get_ss1_classes');
                    Route::post('/add_to_class/{school_id?}', [BecePlacementController::class, 'add_to_class'])->name('add_to_class');
                    Route::post('/reverse_placement', [BecePlacementController::class, 'reverse_placement'])->name('reverse_placement');

                    Route::get('/dashboard', [BecePlacementController::class, 'bece_placement_landpage'])->name('dashboard')
                        ->middleware('ensure_user_has_permission:admission.admin.bece.placement.place_to');
                });
            });
            Route::prefix('ce')->name('ce.')->group(function () {
                Route::get('/payment', [AdmissionController::class, 'admission_ce_payment_bursary'])->name('admission_payment_bursary');
                Route::get('/all_applicants', [CommonEntranceController::class, 'all_applicants'])->name('all_applicants');
                Route::get('/school_applicants', [CommonEntranceController::class, 'school_applicants'])->name('school_applicants');
                Route::post('/get_school_applicant_analytics', [CommonEntranceController::class, 'get_school_applicant_analytics'])->name('get_school_applicant_analytics');
                Route::post('/download_school_applicant_analytics', [CommonEntranceController::class, 'download_excel_school_applicant_analytics'])->name('download_school_applicant_analytics');
                Route::post('/download_school_applicant_analytics/spa', [CommonEntranceController::class, 'download_excel_school_applicant_analytics_spa'])->name('download_school_applicant_analytics.spa');
            });
        });

        Route::prefix('client')->name('client.')->group(function () {
            Route::prefix('ce')->withoutMiddleware('restrict_private_school_admin')->name('ce.')->group(function () {
                Route::get('/', [CommonEntranceController::class, 'index'])->name('index');
                Route::post('/create_applicants', [CommonEntranceController::class, 'create_application'])->name('create_application');
                Route::post('/change_school', [CommonEntranceController::class, 'change_school'])->name('change_school');
                Route::get('/getApplicants/{admission_id}', [CommonEntranceController::class, 'get_applicant'])->name('get_applicant');
                Route::post('/getApplicantsForAdmin', [CommonEntranceController::class, 'get_applicant_for_admin'])->name('get_applicant_for_admin');
                Route::post('/getApplicantsForSpa', [CommonEntranceController::class, 'get_applicant_for_spa'])->name('get_applicant_for_spa');
                Route::post('/get_agent_info', [CommonEntranceController::class, 'get_agent_info'])->name('get_agent_info');
                Route::post('/getApplicantsAnalyticsForAdmin', [CommonEntranceController::class, 'get_applicant_analytics_for_admin'])->name('get_applicant_analytics_for_admin');
                Route::post('/getApplicantsAnalyticsForSpa', [CommonEntranceController::class, 'get_applicant_analytics_for_spa'])->name('get_applicant_analytics_for_spa');
                Route::get('/print_receipt/{transaction_reference_id}', [CommonEntranceController::class, 'payment_receipt'])->name('print_receipt');
                Route::get('/form/{applicant_id}', [CommonEntranceController::class, 'form'])->name('form_index');
                Route::get('/flagship-schools/{lga_id?}', [CommonEntranceController::class, 'get_flagship_schools_for_ce'])->name('get_flagship_schools');
                Route::get('/available-schools/{form_number?}', [CommonEntranceController::class, 'getAvailableSchools'])->name('available_schools');
                Route::post('/change-school/{form_number}', [CommonEntranceController::class, 'changeSchool'])->name('change_schools');
                Route::post('/form/applicant_details', [CommonEntranceController::class, 'get_ce_form_applicant_details'])->name('get_ce_form_applicant_details');
                Route::get('/payment/callback', [CommonEntranceController::class, 'index'])->name('pay_callback');
                Route::post('/form/complete', [CommonEntranceController::class, 'complete'])->name('form.complete');
                Route::get('/printform', [CommonEntranceController::class, 'printform'])->name('printform');
                Route::get('/updateFormNumber', [CommonEntranceController::class, 'generateCeNumberForStudent'])->name('updateFormNumber');
                Route::get('/ce_admission_letter/{form_number}', [CommonEntranceController::class, 'ce_admission_letter'])->name('ce_admission_letter');
                Route::get('/receipt/{transaction_id}', [BECEController::class, 'beceReceipt'])->name('receipt');
            });


            Route::prefix('bece')->name('bece.')->group(function () {
                Route::get('/', [BECEController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:admission.client.bece.index');
                Route::get('/getApplicants/{admission_id}/{school_id}', [BECEController::class, 'get_applicant'])->name('get_applicant');
                Route::post('/getApplicantsForAdmin', [BECEController::class, 'get_applicant_for_admin'])->name('get_applicant_for_admin');
                Route::post('/uploadPassport', [CommonEntranceController::class, 'uploadPassport'])->name('uploadPassport');

                Route::post('/getApplicantsAnalyticsForAdmin', [BECEController::class, 'get_applicant_analytics_for_admin'])->name('get_applicant_analytics_for_admin');
                Route::post('/edit', [BECEController::class, 'edit_bece'])->name('edit');
                Route::post('/import/{school_id}', [BECEController::class, 'import'])->name('import');
                Route::post('/remove/{bece_id}', [BECEController::class, 'remove'])->name('remove');
                Route::post('/payment', [BECEController::class, 'make_payment_bece'])->name('payment');
                Route::post('/payment/callback', [BECEController::class, 'callback'])->name('pay_callback');
                Route::post('/payment/callback_new', [BECEController::class, 'callback_new'])->name('pay_callback_new');
                Route::get('/payment-history/{id}', [BECEController::class, 'history'])->name('pay_history');
                Route::get('/school-payment-history', [BECEController::class, 'school_history'])->name('school_pay_history');
                Route::post('/form/complete', [BECEController::class, 'complete'])->name('form.complete');
                Route::post('/multiple', [BECEController::class, 'downloadCsv'])->name('downloadCsv');
                Route::post('/form/applicant_details', [BECEController::class, 'get_bece_form_applicant_details'])->name('get_bece_form_applicant_details');
                Route::post('/downloadTemplate', [BECEController::class, 'download_bece_result_template'])->name('downloadTemplate');
                Route::post('/uploadStudent', [BECEController::class, 'upload_old_multiple_student'])->name('upload-old-multiple-student');
                Route::post('/uploadTemplate', [BECEController::class, 'upload_old_bece_result'])->name('uploadTemplateOld');
                Route::get('/generateBeceCode/{admission_id}/{school_id}', [BECEController::class, 'generateBeceCode'])->name('generate_bece_code');
                Route::get('/printform', [BECEController::class, 'printform'])->name('printform');
                Route::get('/form/{applicant_id}', [BECEController::class, 'form'])->name('form_index');
                Route::post('/history/fetch/{user_id}', [BECEController::class, 'fetch_bece_payment_history'])->name('fetch_bece_payment_history');
                Route::post('/history/fetch-school/{school_id}', [BECEController::class, 'fetch_bece_school_payment_history'])->name('fetch_bece_school_payment_history');
                Route::get('/receipt/{batch_id}', [BECEController::class, 'beceReceipt'])->name('receipt');
                Route::prefix("pos-verify")->name("pos-verify.")->group(function () {
                    Route::get('/', [PosTransactionVerificationController::class, 'index'])->name('index');
                    Route::post('/verify', [PosTransactionVerificationController::class, 'store'])->name("verify");
                    Route::post('/paginated', [PosTransactionVerificationController::class, 'get_paginated_pos_verification'])->name("paginated");
                    Route::post('/decline', [PosTransactionVerificationController::class, 'declineTransaction'])->name("decline");
                    Route::post('/approve', [PosTransactionVerificationController::class, 'approveTransaction'])->name("approve");
                });
            });

            Route::prefix('transfer')->name('transfer.')->group(function () {
                Route::get('/', [TransferController::class, 'index'])->name('Index');
                Route::get('/apply/{apptype_name}', [TransferController::class, 'applicants'])->name('applicants');
                Route::get('/getApplicants/{admission_id}', [TransferController::class, 'get_applicant'])->name('get_applicant');
                Route::get('/form/{id}', [TransferController::class, 'form'])->name('form');
                Route::post('/create_applicants', [TransferController::class, 'create_application'])->name('create_application');
                Route::get('/agent_applicants/{app_type}/{admission_id}', [ApplicationController::class, 'agent_applicants'])->name('agent_applicants');
                Route::post('/form/complete', [ApplicationController::class, 'complete'])->name('form.complete');
                Route::post('/form/intra', [ApplicationController::class, 'intra'])->name('form.intra');
                Route::post('/form/inter', [ApplicationController::class, 'inter'])->name('form.inter');
                Route::get('/printform', [ApplicationController::class, 'printform'])->name('printform');
                Route::get('/printTransferForm', [ApplicationController::class, 'printTransferForm'])->name('printTransferForm');
                Route::get('/payment-history/{user_id}', [AdmissionController::class, 'paymentHistory'])->name('paymentHistory');
            });
        });
        Route::prefix('transfer_placement')->withoutMiddleware('restrict_private_school_admin')->name('transfer_placement.')->group(function () {
            Route::prefix('student')->name('student.')->group(function () {

                Route::get('/', [TransferPlacementAdminController::class, 'student_index'])->name('index');
            });
            Route::prefix('school_transfer')->name('school_transfer.')->group(function () {

                Route::get('/all_transfer', [SchoolTransferController::class, 'allTransfer'])->name('all_transfer');
                Route::get('/private_all_transfer', [SchoolTransferController::class, 'privateAllTransfer'])->name('privateAllTransfer');

                Route::get('/all_transferred_student/{transfer_id}', [SchoolTransferController::class, 'allTransferredStudent'])->name('all_transferred_student');
                Route::get('/', [SchoolTransferController::class, 'index'])->name('index');
                Route::get('/private', [SchoolTransferController::class, 'privateIndex'])->name('privateIndex')->middleware('ensure_private_school_spa_and_ministry_access_private_transfer_only');
                Route::post('/getApplicants', [SchoolTransferController::class, 'get_applicant'])->name('get_applicant');
                // Route::post('/getApplicants/{admission_id}', [SchoolTransferController::class, 'get_applicant'])->name('get_applicant');
                Route::get('/form/{applicant_id}', [SchoolTransferController::class, 'form'])->name('form_index');
                Route::get('/form-private/{applicant_id}', [SchoolTransferController::class, 'formPrivate'])->name('form_private_index');
                Route::get('/printform', [SchoolTransferController::class, 'printform'])->name('printform');
                Route::get('/print-private-form', [SchoolTransferController::class, 'printPrivateform'])->name('printPrivateform');
                Route::post('/create_applicants', [SchoolTransferController::class, 'create_application'])->name('create_application');
                Route::post('/create_applicants_private', [SchoolTransferController::class, 'create_application_private'])->name('create_application_private');
                Route::post('/form/applicant_details', [SchoolTransferController::class, 'get_form_applicant_details'])->name('get_form_applicant_details');
                Route::post('/form/get_form_applicant_private_details', [SchoolTransferController::class, 'get_form_applicant_private_details'])->name('get_form_applicant_private_details');

                Route::post('/', [SchoolTransferController::class, 'get_flagship_schools_for_ce'])->name('get_flagship_schools');
                Route::post('/form/complete', [SchoolTransferController::class, 'complete'])->name('form.complete');
                Route::get('/unauthorized', [SchoolTransferController::class, 'unauthorized'])->name('unauthorized');
            });
            Route::prefix('relocation')->name('relocation.')->group(function () {

                Route::get('/', [RelocationController::class, 'index'])->name('index');
                Route::post('/getApplicants/{admission_id}', [RelocationController::class, 'get_applicant'])->name('get_applicant');
                Route::get('/form/{applicant_id}', [RelocationController::class, 'form'])->name('form_index');
                Route::get('/printform', [RelocationController::class, 'printform'])->name('printform');
                Route::post('/create_applicants', [RelocationController::class, 'create_application'])->name('create_application');
                Route::post('/form/applicant_details', [RelocationController::class, 'get_form_applicant_details'])->name('get_form_applicant_details');
                Route::post('/', [RelocationController::class, 'get_flagship_schools_for_ce'])->name('get_flagship_schools');
                Route::post('/form/complete', [RelocationController::class, 'complete'])->name('form.complete');
            });
            Route::prefix('special_placement')->name('special_placement.')->group(function () {

                Route::get('/', [SpecialPlacementController::class, 'index'])->name('index');
                Route::post('/getApplicants/{admission_id}', [SpecialPlacementController::class, 'get_applicant'])->name('get_applicant');
                Route::get('/get_pry_six_applicant/{leaners_id}', [SpecialPlacementController::class, 'get_pry_six_applicant'])->name('get_pry_six_applicant');
                Route::get('/form/{applicant_id}', [SpecialPlacementController::class, 'form'])->name('form_index');
                Route::get('/printform', [SpecialPlacementController::class, 'printform'])->name('printform');
                Route::post('/create_applicants', [SpecialPlacementController::class, 'create_application'])->name('create_application');
                Route::post('/form/applicant_details', [SpecialPlacementController::class, 'get_form_applicant_details'])->name('get_form_applicant_details');
                Route::post('/', [SpecialPlacementController::class, 'get_flagship_schools_for_ce'])->name('get_flagship_schools');
                Route::post('/form/complete', [SpecialPlacementController::class, 'complete'])->name('form.complete');
            });
            Route::prefix('admin_report')->name('admin_report.')->group(function () {
                Route::get('/', [TransferPlacementAdminController::class, 'show_admin_page'])->name('index');
                // this should get student from within the state
                Route::post('/all', [TransferPlacementAdminController::class, 'fetch_report'])->name('all');
                Route::post('/fetch_all_applicant_report', [TransferPlacementAdminController::class, 'fetch_all_applicant_report'])->name('fetch_all_applicant_report');
                // Route::post('/all-outside', [TransferPlacementAdminController::class, 'fetch_report_outside'])->name('all_outside');
                Route::put('/reverse_admission', [TransferPlacementAdminController::class, 'reverse_admission'])->name('reverse_admission');
                Route::post('/admit_student', [TransferPlacementAdminController::class, 'admit_student'])->name('admit_student');
                Route::post('/analytics', [TransferPlacementAdminController::class, 'admin_analytics'])->name('analytics');
                Route::put('/change_status', [TransferPlacementAdminController::class, 'change_status'])->name('change_status');
                Route::post('/{applicant_id}/merge', [TransferPlacementAdminController::class, 'mergeStudent'])->name('merge_student');
                // school transfer
                Route::post('/change_addmission', [TransferPlacementAdminController::class, 'change_addmission'])->name('change_addmission');
                Route::post('/get_addmission_current_session', [TransferPlacementAdminController::class, 'get_addmission_current_session'])->name('get_addmission_current_session');
                Route::post('/get_old_addmission', [TransferPlacementAdminController::class, 'get_old_addmission'])->name('get_old_addmission');
            });
            Route::prefix('spa')->name('spa.')->middleware('authenticate_route_visit')->group(function () {

                Route::get('/', [TransferPlacementAdminController::class, 'show_spa_page'])->name('index');
                Route::post('/all', [TransferPlacementAdminController::class, 'fetch_applicants'])->name('all');
                Route::post('/add_to_class', [TransferPlacementAdminController::class, 'add_to_class'])->name('add_to_class');
                Route::get('/get_school_classes/{school_id}', [TransferPlacementAdminController::class, 'get_school_classes'])->name('get_school_classes');
                Route::get('/get_school_classes_transfer/{school_id}', [TransferPlacementAdminController::class, 'get_school_classes_transfer'])->name('get_school_classes_transfer');
                Route::get('/get_name_resemblance/{applicant_id}', [TransferPlacementAdminController::class, 'getNameResemblanceApplicant'])->name('get_name_resemblance');

                // Route::put('/change_status', [TransferPlacementAdminController::class, 'change_status'])->name('change_status');

                // Route::get('/', [SchoolTransferController::class, 'show_spa_page'])->name('index');
                // Route::post('/all', [SchoolTransferController::class, 'fetch_applicants'])->name('all');
                // Route::post('/add_to_class', [SchoolTransferController::class, 'add_to_class'])->name('add_to_class');
                // Route::get('/get_school_classes/{school_id}', [SchoolTransferController::class, 'get_school_classes'])->name('get_school_classes');

                // Route::put('/change_status', [SchoolTransferController::class, 'change_status'])->name('change_status');



            });
            Route::prefix('transactions')->name('transactions.')->group(function () {

                Route::post('/create_transaction_private', [TransferPlacementAdminController::class, 'make_payment_private'])->name('create_transaction_private');
                Route::post('/create_transaction', [TransferPlacementAdminController::class, 'make_payment'])->name('create_transaction');
                Route::delete('/remove_entry', [TransferPlacementAdminController::class, 'remove_entry'])->name('remove_entry');
                Route::post('/pay/callback-autocredit', [TransferPlacementAdminController::class, 'callback_autocredit'])->name('callback_autocredit');
                Route::post('/history/fetch/{user_id}', [TransferPlacementAdminController::class, 'fetch_payment_history'])->name('fetch_payment_history');
                Route::post('/history/all/fetch', [TransferPlacementAdminController::class, 'fetch_all_payment_history'])->name('fetch_all_payment_history');
                Route::post('/history/all/fetch_all_payment_private_history', [TransferPlacementAdminController::class, 'fetch_all_payment_private_history'])->name('fetch_all_payment_private_history');

                Route::match(['post', 'get'], '/callback_home', [TransferPlacementAdminController::class, 'callback_home'])->name('callback_home');
                Route::get('/payment-history/{user_id}', [TransferPlacementAdminController::class, 'paymentHistory'])->name('paymentHistory');
                Route::post('/make_payment_transfer', [TransferPlacementAdminController::class, 'make_payment_transfer'])->name('pay_transfer');
                Route::post('/make_payment_transfer_private', [TransferPlacementAdminController::class, 'make_payment_transfer_private'])->name('make_payment_transfer_private');
            });

            Route::get('/reconcile_learner/{fname}/{lname}/{mname}/{sex}', [TransferPlacementAdminController::class, 'reconcile_learner'])->name('reconcile_learner');
            Route::get('/print_receipt/{transaction_reference_id}', [TransferPlacementAdminController::class, 'payment_receipt'])->name('print_receipt');
        });

        Route::get('/set-quota', [AdmissionController::class, 'setQuota'])->name('setQuota'); //->middleware('permission:admission.admin.setup.school.quota');
        Route::get('/all-admission/{session_id?}', [AdmissionController::class, 'getAdmissions'])->name('all-admission');
        Route::post('/all-schtransfer/{session_id?}', [AdmissionController::class, 'getParticularAdmission'])->name('particular-admission');
        Route::post('/all-applicable-schools/{admission_id}', [AdmissionController::class, 'getApplicableSchools'])->name('applicable_schools');
        Route::post('/get-applicable-schools/{session_id}', [AdmissionController::class, 'getAllApplicableSchools'])->name('get_applicable_schools');
        Route::get('/all-admission-student', [AdmissionController::class, 'getAdmissionsStudent'])->name('all-admission-student');
        Route::get('/getAppType', [AdmissionController::class, 'getAppType'])->name('getAppType');
        Route::match(['get', 'post'], '/admissions', [AdmissionController::class, 'getAllAdmissions'])->name('admissions');
        Route::post('/create', [AdmissionController::class, 'create'])->name('create');
        Route::post('/update', [AdmissionController::class, 'update'])->name('update');
        Route::get('/applicants/{admission_id}', [AdmissionController::class, 'applicants'])->name('applicants');
        Route::get('/agent_applicants/{app_type}/{admission_id}', [ApplicationController::class, 'agent_applicants'])->name('agent_applicants');
        Route::post('/create_applicants', [ApplicationController::class, 'create_application'])->name('create_application');
        Route::get('/admission_session', [AdmissionController::class, 'admission_session'])->name('admission_session');
        Route::get('/form', [ApplicationController::class, 'index'])->name('form_index');
        Route::post('/form/applicant_details', [ApplicationController::class, 'get_ce_form_applicant_details'])->name('form.applicant_details');
        Route::post('/form/applicant_details2', [ApplicationController::class, 'get_ce_form_applicant_details2'])->name('form.applicant_details2');
        Route::post('/form/complete', [ApplicationController::class, 'complete'])->name('form.complete');
        Route::post('/form/intra', [ApplicationController::class, 'intra'])->name('form.intra');
        Route::post('/form/inter', [ApplicationController::class, 'inter'])->name('form.inter');
        Route::get('/printform', [ApplicationController::class, 'printform'])->name('printform');
        Route::get('/printTransferForm', [ApplicationController::class, 'printTransferForm'])->name('printTransferForm');
        Route::get('/payment-history/{user_id}', [AdmissionController::class, 'paymentHistory'])->name('paymentHistory');
    });



    Route::prefix('payment')->name('payment.')->withoutMiddleware('restrict_private_school_admin')->group(function () {

        Route::get('verify/skool_pay/{transRef}', [PaymentController::class, 'verifySkoolPayPayment'])->name('verify_skoolpay');
        Route::post('/', [PaymentController::class, 'make_payment_ce'])->name('pay');
        Route::post('/make_payment_transfer', [PaymentController::class, 'make_payment_transfer'])->name('pay_transfer');
        Route::get('/applicants', [PaymentController::class, 'fetch_applicants'])->name('applicants');
        Route::get('/history', [PaymentController::class, 'history_index'])->name('history');
        Route::post('/history/fetch/{user_id}', [PaymentController::class, 'fetch_payment_history'])->name('fetch_payment_history');
        Route::match(['post', 'get'], '/pay/callback', [PaymentController::class, 'callback'])->name('callback');
        Route::match(['post', 'get'], '/pay/callback-autocredit', [PaymentController::class, 'callback_autocredit'])->name('callback_autocredit');
        Route::match(['post', 'get'], '/pay/callback_home', [PaymentController::class, 'callback_home'])->name('callback_home');

        Route::get('/transaction/history', [PaymentController::class, 'show_transaction_history_page'])->name('transaction.history');
        Route::post('/transaction/history/fetch', [PaymentController::class, 'fetch_transaction_history'])->name('transaction.history.fetch');
        Route::get('/settings/payment', [PaymentController::class, 'show_placement_settings_page'])->name('settings.payment')->middleware('user_is:admin');
        Route::post('/settings/payment/create', [PaymentController::class, 'create_placement_settings'])->name('settings.payment.create')->middleware('user_is:admin');
        Route::post('/settings/payment/fetch', [PaymentController::class, 'fetch_placement_settings'])->name('settings.payment.fetch');
    });


    Route::prefix('api')->name('api.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
        Route::get('/states', [StatesController::class, 'states'])->name('states')->withoutMiddleware(['auth', 'verified']);
        Route::get('/states_without_ogun', [StatesController::class, 'states_without_ogun'])->name('states_without_ogun')->withoutMiddleware(['auth', 'verified']);
        Route::get('/state/lgas/{id}', [StatesController::class, 'lgas'])->name('lgas')->withoutMiddleware(['auth', 'verified']);
        Route::get('/state/technical_lgas/{id}', [StatesController::class, 'technical_lgas'])->name('technical_lgas')->withoutMiddleware(['auth', 'verified']);
        Route::get('/state/fetchPrimarySchool/{lgaid}', [StatesController::class, 'fetchPrimarySchool'])->name('fetchPrimarySchool')->withoutMiddleware(['auth', 'verified']);
        Route::get('/state/fetchSecondarySchool/{lgaid}/{sch_type}', [StatesController::class, 'fetchSecondarySchool'])->name('fetchSecondarySchool')->withoutMiddleware(['auth', 'verified']);
        Route::get('/state/school_type', [StatesController::class, 'school_type'])->name('school_type')->withoutMiddleware(['auth', 'verified']);
        Route::get('/state/lgas', [StatesController::class, 'getMyLga'])->name('get_my_lga');
        Route::get('/get_active_placement_admission', [PlacementController::class, 'get_active_placement_admission'])->name('get_active_placement_admission');
        Route::get('/moest/lgas', [StatesController::class, 'moest_lgas'])->name('get_moest_lga');
        Route::get('/all-programme', [ProgrammeController::class, 'getAllProgrammes'])->name('getAllProgrammes');
        Route::get('/school-programme/{school_id}', [ProgrammeController::class, 'getSchoolProgrammes'])->name('school_programme');
        Route::get('/get-school-classes/{programme_id}/{school_id?}', [ProgrammeController::class, 'getSchoolClasses'])->name('get_school_classes');
        Route::get('/get-school-class/{programme_id}/{class_id}', [ProgrammeController::class, 'getSchoolClass'])->name('get_school_class');

<<<<<<< HEAD
		Route::get('/get-higher-classes', [ProgrammeController::class, 'getHigherClass'])->name('get_high_class');
		Route::get('/school-classes/{programme_id}', [ProgrammeController::class, 'getSchoolClasses'])->name('school_classes');
		Route::get('/all-school-classes/{school_id}', [ProgrammeController::class, 'getAllSchoolClasses'])->name('all_school_classes');
		Route::get('/programme-subject/{programme_id}', [ProgrammeSubjectController::class, 'getProgrammeSubject'])->name('getProgrammeSubject');
		Route::get('/school-programme-subject/{programme_id}', [ProgrammeSubjectController::class, 'getSchoolProgrammeSubject'])->name('getSchoolProgrammeSubject');
		Route::get('/session-term', [SessionTermController::class, 'get_session_term'])->name('get_session_term')->withoutMiddleware(['ensure_school_allocation_is_set']);
		Route::get('/get-active-session-term', [SessionTermController::class, 'get_active_session_term'])->name('get_active_session_terms')->withoutMiddleware(['ensure_school_allocation_is_set']);
		
		Route::get('/term', [SessionTermController::class, 'get_all_term'])->name('get_term');
		Route::get('/sessions', [SessionTermController::class, 'get_sessions'])->name('sessions');
		Route::get('/all-sessions', [SessionTermController::class, 'get_all_sessions'])->name('all_sessions');
		Route::get('/prev_session/{cur_ses_id}', [SessionTermController::class, 'prev_session'])->name('prev_session');
		Route::get('/active-session-term', [SessionTermController::class, 'getActiveSessionTerm'])->name('get_active_term')->withoutMiddleware(['ensure_school_allocation_is_set']);
		Route::get('/divisions', [ResultSettingsController::class, 'get_all_divisions'])->name('divisions');
		Route::get('/get-analytics/{school_type_id?}', [SchoolController::class, 'get_analytics'])->name('get_analytics');
		Route::get('/get-teacher-analytics/{school_type_id?}', [SchoolController::class, 'get_teacher_analytics'])->name('get_teacher_analytics');
		Route::get('/get_school_type', [SchoolController::class, 'get_school_type'])->name('get_school_type');
		Route::get('/searchUser', [UserController::class, 'searchUser'])->name('search_user');
		Route::get('/classes/{programme_id}', [ProgrammeController::class, 'get_classes_only'])->name('classes');
		Route::get('/division/{division_id}', [ClassesController::class, 'get_classes_division_id'])->name('division');
		Route::get('/school_classes/{school_id}', [ClassesController::class, 'getSchoolClasses'])->name('school_classes_new');
		Route::get('/school_class_arm/{class_school_id}', [ClassesController::class, 'getSchoolClassArm'])->name('school_class_arms');
		Route::get('/get-student-class-analytics/{school_id}', [StudentsController::class, 'get_student_class_analytics'])->name('get_stdent_class_analytics');
		Route::get('/get_all_subjects', [BestTeachersController::class, 'get_all_subjects'])->name('get_all_subjects');
		Route::get('/get_all_classes', [BestTeachersController::class, 'get_all_classes'])->name('get_all_classes');
		Route::get('/trade_subjects/{class_id}', [SubjectController::class, 'get_class_trade_subjects'])->name('trade_subjects');
		Route::get('/subjects/{division_id}', [SubjectController::class, 'get_division_subjects'])->name('subjects.division');
	});
=======
        Route::get('/get-higher-classes', [ProgrammeController::class, 'getHigherClass'])->name('get_high_class');
        Route::get('/school-classes/{programme_id}', [ProgrammeController::class, 'getSchoolClasses'])->name('school_classes');
        Route::get('/all-school-classes/{school_id}', [ProgrammeController::class, 'getAllSchoolClasses'])->name('all_school_classes');
        Route::get('/programme-subject/{programme_id}', [ProgrammeSubjectController::class, 'getProgrammeSubject'])->name('getProgrammeSubject');
        Route::get('/school-programme-subject/{programme_id}', [ProgrammeSubjectController::class, 'getSchoolProgrammeSubject'])->name('getSchoolProgrammeSubject');
        Route::get('/session-term', [SessionTermController::class, 'get_session_term'])->name('get_session_term')->withoutMiddleware(['ensure_school_allocation_is_set']);
        Route::get('/term', [SessionTermController::class, 'get_all_term'])->name('get_term');
        Route::get('/sessions', [SessionTermController::class, 'get_sessions'])->name('sessions');
        Route::get('/all-sessions', [SessionTermController::class, 'get_all_sessions'])->name('all_sessions');
        Route::get('/prev_session/{cur_ses_id}', [SessionTermController::class, 'prev_session'])->name('prev_session');
        Route::get('/active-session-term', [SessionTermController::class, 'getActiveSessionTerm'])->name('get_active_term')->withoutMiddleware(['ensure_school_allocation_is_set']);
        Route::get('/divisions', [ResultSettingsController::class, 'get_all_divisions'])->name('divisions');
        Route::get('/get-analytics/{school_type_id?}', [SchoolController::class, 'get_analytics'])->name('get_analytics');
        Route::get('/get-teacher-analytics/{school_type_id?}', [SchoolController::class, 'get_teacher_analytics'])->name('get_teacher_analytics');
        Route::get('/get_school_type', [SchoolController::class, 'get_school_type'])->name('get_school_type');
        Route::get('/searchUser', [UserController::class, 'searchUser'])->name('search_user');
        Route::get('/classes/{programme_id}', [ProgrammeController::class, 'get_classes_only'])->name('classes');
        Route::get('/division/{division_id}', [ClassesController::class, 'get_classes_division_id'])->name('division');
        Route::get('/school_classes/{school_id}', [ClassesController::class, 'getSchoolClasses'])->name('school_classes_new');
        Route::get('/school_class_arm/{class_school_id}', [ClassesController::class, 'getSchoolClassArm'])->name('school_class_arms');
        Route::get('/get-student-class-analytics/{school_id}', [StudentsController::class, 'get_student_class_analytics'])->name('get_stdent_class_analytics');
        Route::get('/get_all_subjects', [BestTeachersController::class, 'get_all_subjects'])->name('get_all_subjects');
        Route::get('/get_all_classes', [BestTeachersController::class, 'get_all_classes'])->name('get_all_classes');
        Route::get('/trade_subjects/{class_id}', [SubjectController::class, 'get_class_trade_subjects'])->name('trade_subjects');
        Route::get('/subjects/{division_id}', [SubjectController::class, 'get_division_subjects'])->name('subjects.division');
    });
>>>>>>> 59f3dc6ea103f0aa13b7eb4f7f42bf805e8efe80


    Route::prefix('core')->name('core.')->group(function () {
        Route::prefix('analytics')->name('analytics.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
            Route::prefix('state_wide')->name('state_wide.')->group(function () {
                Route::get('/student_class_registration/{session_term?}', [AnalyticsController::class, 'student_class_registration'])->name('student_class_registration');
            });
        });


        Route::prefix('activity-log')->withoutMiddleware('restrict_private_school_admin')->name('activity-log.')->group(function () {
            Route::get('/', [ActivityLogController::class, 'index'])->name('index');
            Route::match(['GET', 'POST'], '/paginated', [ActivityLogController::class, 'getPaginatedLogs'])->name('paginated');
            Route::match(['GET', 'POST'], '/user/{user_id?}', [ActivityLogController::class, 'getUserLogs'])->name('user_log');
            Route::post('/search_user', [ActivityLogController::class, 'searchUser'])->name('search_user');
        });

        /*
        |--------------------------------------------------------------------------
        | Route Group for User
        |--------------------------------------------------------------------------
        |  Every route related to User shoudl be placed within this route group
        |  Pls I DO NOT want to see any route related to User outside of this route group
        | and follow the route naming pattern
        */
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/user_type', [UserController::class, 'get_user_type'])->name('get_user_type');
            Route::match(['GET', 'POST'], '/user', [UserController::class, 'get_user'])->name('get_user');
            Route::match(['GET', 'POST'], '/search_user', [UserController::class, 'search_user'])->name('search_user');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::put('/', [UserController::class, 'update'])->name('update');
            Route::put('/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
            Route::match(['GET', 'POST'], '/search_choice_user', [UserController::class, 'search_user_of_choice'])->name('search_user_of_choice');
            Route::match(['GET', 'POST'], '/search_user_in_school', [UserController::class, 'search_user_in_school'])->name('search_user_in_school');



            /*
            |--------------------------------------------------------------------------
            | Route Group for Ministry Staff
            |--------------------------------------------------------------------------
            |  Every route related to Ministry Staff shoudl be placed within this route group
            |  Pls I DO NOT want to see any route related to Ministry staff outside of this route group
            | and follow the route naming pattern
            */
            Route::prefix('ministry_staff')->name('ministry_staff.')->group(function () {
                Route::get('/', [MinistryStaffController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.users.ministry_staff.index');
                Route::post('/', [MinistryStaffController::class, 'create'])->name('add_min_staff');
                Route::post('/multiple', [MinistryStaffController::class, 'downloadCsv'])->name('downloadCsv');
                Route::post('/uploadMultipleTeacher', [MinistryStaffController::class, 'uploadMultipleTeacher'])->name('uploadMultiple');
                Route::post('/analytics', [MinistryStaffController::class, 'get_ministry_analytics'])->name('analytics');
                Route::match(['post', 'get'], '/paginated', [MinistryStaffController::class, 'getPaginatedMinistryStaff'])->name('paginated');
                Route::post('/update-teacher', [MinistryStaffController::class, 'edit'])->name('update_min_staff');
            });


            /*
            |--------------------------------------------------------------------------
            | Route Group for Teachers
            |--------------------------------------------------------------------------
            |  Every route related to Teachers shoudl be placed within this route group
            |  Pls I DO NOT want to see any route related to teachers outside of this route group
            | and follow the route naming pattern
            */
            Route::prefix('teachers')->name('teachers.')->withoutMiddleware(['restrict_private_school_admin', 'ensure_school_allocation_is_set'])->group(function () {
                Route::get('/', [TeacherController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.users.teachers.index');
                Route::get('/inactive_teacher', [TeacherController::class, 'inactiveTeacher'])->name('inactive_teacher')->withoutMiddleware('ensure_teacher_status_is_active');
                Route::get('/get_excel', [TeacherController::class, 'exportToExcel'])->name('export_to_excel');
                Route::get('/{school_id}/{session_term_id?}', [TeacherController::class, 'school_teachers'])->name('school_teacher');
                // Route::get('/get-employement-status', [TeacherController::class, 'employement'])->name('employement');
                Route::post('/', [TeacherController::class, 'add_teacher'])->name('add_teacher')->middleware('ensure_user_has_permission:core.users.teachers.create');
                Route::post('/uploadMultipleTeacher', [TeacherController::class, 'uploadMultipleTeacher'])->name('uploadMultipleTeacher')->middleware('ensure_user_has_permission:core.users.teachers.create');
                Route::post('/analytics', [TeacherController::class, 'get_teacher_analytics'])->name('analytics');
                Route::post('/check_sch_class', [TeacherController::class, 'check_school_class'])->name('check_school_class');
                Route::post('/multiple', [TeacherController::class, 'downloadCsv'])->name('downloadCsv');
                Route::match(['post', 'get'], '/paginated', [TeacherController::class, 'getPaginatedTeachers'])->name('paginated');
                Route::match(['post', 'get'], '/teachers-analytics', [TeacherController::class, 'TeacherAnalytics'])->name('teachers-analytics');
                Route::match(['post', 'get'], '/teachers-treat-analytics', [TeacherController::class, 'TreatTeacherAnalytics'])->name('teachers-treat-analytics');
                Route::post('/update-teacher', [TeacherController::class, 'edit'])->name('update_teacher')->middleware('ensure_user_has_permission:core.users.teachers.edit');
                Route::post('/verify_profile', [TeacherController::class, 'verify_profile'])->name('verify_profile')->middleware('ensure_user_has_permission:core.users.teachers.edit');
                Route::post('/change-school', [TeacherController::class, 'change_school'])->name('change_school')->middleware('ensure_user_has_permission:core.users.teachers.change_school');
                Route::post('/purge', [TeacherController::class, 'purge_teacher_data'])->name('purge')->middleware('ensure_user_has_permission:core.user.teacher.purge_allocation');
                Route::post('/purge_all/{school_id}', [TeacherController::class, 'purge_teacher_data_all'])->name('purge_all');


                Route::post('/getSubjectTeachingHistory/{user_id}', [TeacherController::class, 'getSubjectTeachingHistory'])->name('getSubjectTeachingHistory');
                Route::post('/getClassTeachingHistory/{user_id}', [TeacherController::class, 'getClassTeachingHistory'])->name('getClassTeachingHistory');

                // Route::prefix('uncompleted')->name('uncompleted.')->group(function () {
                //     Route::get('/', [StudentsController::class, 'uncompleted_student_page'])->name('index');
                //     Route::match(['post', 'get'],'/data', [StudentsController::class, 'uncompleted_student_data'])->name('data');
                //     Route::get('/count', [StudentsController::class, 'uncompleted_student_count'])->name('count');
                // });
            });


            /*
            |--------------------------------------------------------------------------
            | Route Group for Students
            |--------------------------------------------------------------------------
            |  Every route related to students shoudl be placed within this route group
            |  Pls I DO NOT want to see any route related to students outside of this route group
            | and follow the route naming pattern
            */
            Route::prefix('students')->name('students.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
                Route::group(['middleware' => ['student_has_uncompleted_form']], function () {
                    Route::get('/', [StudentsController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.users.students.index');
                    Route::post('/', [StudentsController::class, 'create'])->name('add_student')->middleware('ensure_user_has_permission:core.users.students.create');
                    Route::post('/uploadStudent', [StudentsController::class, 'upload_multiple_student'])->name('upload-multiple-student')->middleware('ensure_user_has_permission:core.users.students.create');
                    Route::post('/multiple', [StudentsController::class, 'downloadCsv'])->name('downloadCsv');
                    Route::match(['get', 'post'], '/analytics', [StudentsController::class, 'get_student_analytics'])->withoutMiddleware('restrict_private_school_admin')->name('analytics');
                    Route::match(['post', 'get'], '/paginated', [StudentsController::class, 'show'])->withoutMiddleware('restrict_private_school_admin')->name('paginated');
                    Route::post('/purge', [StudentsController::class, 'purge_student_data'])->name('purge');
                    Route::post('/remove_from_class', [StudentsController::class, 'remove_from_class'])->name('remove_from_class');
                    Route::post('/change_school', [StudentsController::class, 'change_school'])->name('change_school');
                    Route::post('/change_bece_school', [StudentsController::class, 'update_bece_school'])->name('change_bece_school');
                    Route::post('/purge-all/{school_id}', [StudentsController::class, 'purge_student_data_all'])->name('purge_all');
                    Route::get('/generate-number/{school_id}', [StudentsController::class, 'generate_number'])->name('generate_number')->middleware('ensure_user_has_permission:core.user.student.generate_id');
                    Route::post('download_student_details', [StudentsController::class, 'download_student_details'])->name('download_student_details');
                    Route::post('profile_uncompleted', [StudentsController::class, 'profile_uncompleted'])->name('profile_uncompleted');
                    Route::post('get_lin_student', [StudentsController::class, 'get_lin_student'])->name('get_lin_student');
                    Route::post('/get_sch_class_to_add_student', [StudentsController::class, 'get_sch_class_to_add_student'])->name('get_sch_class_to_add_student');
                    Route::post('/add_class', [StudentsController::class, 'add_class'])->name('add_class');
					Route::post('/migrate_students', [StudentsController::class, 'migrate_students'])->name('migrate_students');
                });

                Route::post('/update-student', [StudentsController::class, 'edit'])->withoutMiddleware('restrict_private_school_admin')->name('update_student')->middleware('ensure_user_has_permission:core.users.students.edit');

                Route::prefix('uncompleted')->name('uncompleted.')->group(function () {
                    Route::get('/', [StudentsController::class, 'uncompleted_student_page'])->name('index');
                    Route::get('/jss3', [StudentsController::class, 'uncompleted_jss3_student_page'])->name('uncompleted_jss3_student_page');
                    Route::match(['post', 'get'], '/data', [StudentsController::class, 'uncompleted_student_data'])->name('data');
                    Route::match(['post', 'get'], '/jss3-data', [StudentsController::class, 'uncompleted_jss3_student_data'])->name('jss3_data');
                    Route::match(['post', 'get'], '/physical_challenges', [StudentsController::class, 'physical_challenges_data'])->name('physical_challenges');
                    Route::get('/count', [StudentsController::class, 'uncompleted_student_count'])->name('count');
                });
            });


            Route::prefix('parents')->name('parents.')->group(function () {
                Route::get('/', [GuardiansController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.users.parents.index');
                Route::post('/', [GuardiansController::class, 'create'])->name('add_guardian');
                Route::post('/analytics', [GuardiansController::class, 'get_parent_analytics'])->withoutMiddleware('restrict_private_school_admin')->name('analytics');
                Route::match(['post', 'get'], '/paginated', [GuardiansController::class, 'getPaginatedGuardian'])->withoutMiddleware('restrict_private_school_admin')->name('paginated');
                Route::post('/update-guardians', [GuardiansController::class, 'edit'])->name('update_guardian');
                Route::post('/attach-student', [GuardiansController::class, 'attach_student'])->name('attach_student');
                Route::prefix('wards')->name('wards.')->group(function () {
                    Route::get('/', [GuardianWardController::class, 'index'])->name('index');
                    Route::post('/get_paginated_wards', [GuardianWardController::class, 'get_paginated_wards'])->name('get_paginated_wards');
                    Route::get('/get_associated_students/{id}', [GuardianWardController::class, 'get_associated_students'])->name('get_associated_students');
                    Route::post('/manage_attached_students', [GuardianWardController::class, 'manage_attached_students'])->name('manage_attached_students');
                    Route::post('/delete_attached_parent', [GuardianWardController::class, 'delete_attached_parent'])->name('delete_attached_parent');
                });
            });

            Route::prefix('agents')->name('agents.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
                Route::get('/', [AgentController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.users.agents.index');
                Route::post('/', [AgentController::class, 'create'])->name('add_agent');
                Route::post('/analytics', [AgentController::class, 'get_agent_analytics'])->name('analytics');
                Route::match(['post', 'get'], '/paginated', [AgentController::class, 'getPaginatedAgent'])->name('paginated');
                Route::post('/update-agent', [AgentController::class, 'edit'])->name('update_agent');
                Route::post('/attach-student', [GuardiansController::class, 'attach_student'])->name('attach_student');
                Route::prefix('wards')->name('wards.')->group(function () {
                    Route::get('/', [GuardianWardController::class, 'index'])->name('index');
                    Route::post('/get_paginated_wards', [GuardianWardController::class, 'get_paginated_wards'])->name('get_paginated_wards');
                    Route::get('/get_associated_students/{id}', [GuardianWardController::class, 'get_associated_students'])->name('get_associated_students');
                    Route::post('/manage_attached_students', [GuardianWardController::class, 'manage_attached_students'])->name('manage_attached_students');
                    Route::post('/delete_attached_parent', [GuardianWardController::class, 'delete_attached_parent'])->name('delete_attached_parent');
                });
            });

            Route::prefix('position')->name('position.')->group(function () {
                Route::get('/', [AclController::class, 'position_index'])->name('position_index');
                Route::get('/get_position', [AclController::class, 'get_position'])->name('get_position');
                Route::post('create_position', [AclController::class, 'create_position'])->name('create_position');
                Route::post('edit_position', [AclController::class, 'edit_position'])->name('edit_position');
                Route::get('/activate', [AclController::class, 'activate_position'])->name('active');
            });
        });


        /*
        |--------------------------------------------------------------------------
        | Route Group for ACL
        |--------------------------------------------------------------------------
        |  Every route related to ACL shoudl be placed within this route group
        |  Pls I DO NOT want to see any route related to ACL outside of this route group
        | and follow the route naming pattern
        */
        Route::prefix('acl')->name('acl.')->group(function () {
            Route::get('/', [AclController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.acl.index');

            Route::prefix('user')->name('user.')->group(function () {
                Route::match(['GET', 'POST'], '/', [AclController::class, 'get_paginated_user'])->name('index');
                Route::put('/{user_id}/permission', [AclController::class, 'attach_permission_to_user'])->name('permission');
                Route::get('/{user_id}/roles', [AclController::class, 'role_with_user_has_role'])->name('roles');
                Route::put('/{user_id}/role', [AclController::class, 'attach_role_to_user'])->name('role');
            });

            Route::prefix('role')->name('role.')->group(function () {
                Route::get('/', [AclController::class, 'roles'])->name('index');
                Route::post('/', [AclController::class, 'create_role'])->name('create');
                Route::put('/{role_id}/permission', [AclController::class, 'attach_permission_to_role'])->name('attach_permission');
                Route::put('/{role_id}', [AclController::class, 'update_role'])->name('update');
                Route::get('/{role_id}/permissions', [AclController::class, 'get_role_permissions'])->name('permissions');
            });

            Route::prefix('permission')->name('permission.')->group(function () {
                Route::get('/all', [AclController::class, 'get_all_permission'])->name('index');
                Route::get('/permission_with_perm_has_role/{role_id}', [AclController::class, 'permission_with_perm_has_role'])->name('permission_with_perm_has_role');
                Route::get('/permission_with_user_has_perm/{user_id}', [AclController::class, 'permission_with_user_has_perm'])->name('permission_with_user_has_perm');
            });
        });


        /*
        |--------------------------------------------------------------------------
        | Route Group for Structure
        |--------------------------------------------------------------------------
        |  Every route related to User shoudl be placed within this route group
        |  Pls I DO NOT want to see any route related to User outside of this route group
        | and follow the route naming pattern
        */
        Route::prefix('structure')->name('structure.')->group(function () {
            Route::prefix('calendar')->name('calendar.')->group(function () {
                Route::get('/', [CalendarController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.structure.calendar.index');

                Route::prefix('session')->name('session.')->group(function () {
                    Route::get('/', [SessionController::class, 'index'])->name('index');
                    Route::post('/', [SessionController::class, 'create'])->name('create');
                    Route::put('/{session_id}', [SessionController::class, 'update'])->name('update');
                    Route::match(['get', 'post'], '/paginated', [SessionController::class, 'getPaginatedSessions'])->name('paginated');


                    Route::prefix('term')->name('term.')->group(function () {
                        Route::post('/', [SessionTermController::class, 'create'])->name('create');
                        Route::match(['get', 'post'], '/paginated', [SessionTermController::class, 'getPaginatedSessionTerm'])->name('paginated');
                        Route::get('/active', [SessionTermController::class, 'getActiveSessionTerm'])->name('active');
                        Route::get('/weeks', [SessionTermController::class, 'getSessionTermWeeks'])->name('weeks');
                        Route::get('/status', [SessionTermController::class, 'manage_status'])->name('status');
                        Route::get('/manage_allocation', [SessionTermController::class, 'manage_allocation'])->name('manage_allocation');
                        Route::get('/manage_attendance', [SessionTermController::class, 'manage_attendance'])->name('manage_attendance');
                        Route::get('/manage_upload_status', [SessionTermController::class, 'manage_upload_status'])->name('manage_upload_status');
                        //    start holday route
                        Route::prefix('holiday')->name('holiday.')->group(function () {
                            Route::post('/', [SessionTermController::class, 'create_holiday'])->name('create');
                            Route::get('/session_term/{session_id}', [SessionTermController::class, 'get_session_term'])->name('session_term');
                            Route::post('/delete', [SessionTermController::class, 'delete_holiday'])->name('delete_holiday');
                            Route::post('/index', [SessionTermController::class, 'getPaginatedHoliday'])->name('index');
                        });
                    });
                });

                Route::prefix('term')->name('term.')->group(function () {
                    Route::get('/', [SessionController::class, 'getAllTerm'])->name('index');
                    Route::post('/week/{ses_term}', [WeekTermController::class, 'autoSaveWeek'])->name('week.create');
                    Route::put('/week/{ses_term}', [WeekTermController::class, 'saveWeek'])->name('week.update');
                });

                Route::prefix('week')->name('week.')->group(function () {
                    Route::get('/', [WeekTermController::class, 'getAllWeek'])->name('week');
                    Route::get('/active', [WeekTermController::class, 'activeSessionWeek'])->name('active');
                });
            });


            /*core
            |--------------------------------------------------------------------------
            | Route Group for School
            |--------------------------------------------------------------------------
            |  Every route related to School shoudl be placed within this route group
            |  Pls I DO NOT want to see any route related to school outside of this route group
            | and follow the route naming pattern
            */
            Route::prefix('school')->name('school.')->group(function () {
                Route::get('/', [SchoolController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.structure.school.index');
                Route::get('/analysis', [SchoolController::class, 'analysis'])->name('analysis'); //->middleware('ensure_user_has_permission:core.structure.school.index');
                Route::post('/getanalysis', [SchoolController::class, 'getAnalysis'])->name('getanalysis'); //->middleware('ensure_user_has_permission:core.structure.school.index');
                Route::post('/csv', [SchoolController::class, 'generateanalysiscsv'])->name('generatecsv'); //->middleware('ensure_user_has_permission:core.structure.school.index');
                Route::get('/school-quota', [SchoolController::class, 'school_quota'])->name('school_quota');
                Route::match(['get', 'post'], '/school-quota/placed/{school_id}/{session_id}', [SchoolController::class, 'school_quota_placed'])->name('school_quota.placed');
                Route::get('/get-admission/{apptype_id}', [SchoolController::class, 'getOpenedAdmissions'])->name('getOpenedAdmissions');
                Route::get('/curriculum', [SubjectController::class, 'school_subject'])->name('school_subject');
                Route::get('/admin', [EdutamsRegistrationController::class, 'moest_registration_sync_report'])->name('adminIndex')
                    ->middleware('ensure_user_has_permission:core.structure.school.defaulter');
                Route::get('/admin/onboarding/progress', [EdutamsRegistrationController::class, 'private_school_onboarding_index'])->name('admin.onboarding.index');
                Route::post('/admin/lga/registration-analytics', [EdutamsRegistrationController::class, 'registration_per_lga_report'])->name('admin.registration.lga.report');
                Route::get('/admin-result-analytics', [SchoolController::class, 'adminResult'])->name('adminResult');
                Route::post('/', [SchoolController::class, 'create_school'])->name('create');
                Route::post('/get_all_classes_for_school_type', [SchoolController::class, 'get_all_classes_for_school_type'])->name('get_all_classes_for_school_type');
                Route::get('/get_excel', [SchoolController::class, 'export_to_excel'])->name('export_to_excel');
                Route::get('/certificate/create_entry/{code?}', [SchoolController::class, 'create_certificate'])->name('create_certificate')->withoutMiddleware('restrict_private_school_admin');
                // Route::post('/create/abbreviation', [SchoolController::class, 'create_abbreviation'])->name('create-abbreviation');
                Route::post('/update/{school_id}', [SchoolController::class, 'update_school_info'])->name('update_school_info');
                Route::post('/uploadSchool', [SchoolController::class, 'uploadMultipleSchool'])->name('uploadMultipleSchool');
                Route::post('/multiple', [SchoolController::class, 'downloadCsv'])->name('downloadCsv');
                Route::post('/analytics', [SchoolController::class, 'get_school_analytics'])->name('analytics');
                Route::put('/change_approval_status', [SchoolController::class, 'change_approval_status'])->name('change_approval_status');
                Route::put('/clear_cert_record', [SchoolController::class, 'clear_cert_record'])->name('clear_cert_record');
                Route::put('/change_certificate_status', [SchoolController::class, 'change_certificate_status'])->name('change_certificate_status');
                Route::post('/lga_analytics', [SchoolController::class, 'get_school_lga_analytics'])->name('lga_analytics');
                Route::put('/{school_id}', [SchoolController::class, 'update_school'])->name('update');
                Route::post('/add-logo/{school_id}', [SchoolController::class, 'upload_logo'])->name('upload_logo');
                Route::post('/upload-stamp/{school_id}', [SchoolController::class, 'upload_stamp'])->name('upload_stamp');
                Route::post('/set-cut-off/{school_id}', [SchoolController::class, 'set_cut_off'])->name('set_cut_off');
                Route::get('/manage_class/{school_id?}', [SchoolController::class, 'manage_school_class'])->name('manage.class')->middleware('ensure_user_has_permission:core.structure.school.manage')->withoutMiddleware('restrict_private_school_admin');
                Route::match(['get', 'post'], '/get_paginated_schools', [SchoolController::class, 'get_paginated_schools'])->name('paginated');
                Route::match(['get', 'post'], '/quota_paginated', [SchoolController::class, 'quota_paginated'])->name('quota_paginated');
                Route::match(['get', 'post'], '/get_primary_schools/{lga_id}/{school_type_id}', [SchoolController::class, 'get_primary_schools'])->name('primary');
                Route::get('/school_students', [SchoolController::class, 'adminIndex'])->name('school_students');
                Route::match(['get', 'post'], '/get_schools_student_count', [SchoolController::class, 'get_schools_student_count'])->name('paginatedStudentCount');
                Route::match(['get', 'post'], '/getStdInfo', [SchoolController::class, 'getStdInfo'])->name('getStdInfo');
                Route::match(['get', 'post'], '/get_student_result_count', [SchoolController::class, 'get_student_result_count'])->name('paginatedStudentResultCount');
                Route::match(['get', 'post'], '/get_student_result_analytics', [SchoolController::class, 'get_student_result_analytics'])->name('getClassesResultAnalytics');
                Route::match(['get', 'post'], '/get_classes', [SchoolController::class, 'getClasses'])->name('getClasses');
                Route::match(['get', 'post'], '/get_schools', [SchoolController::class, 'get_schools'])->name('get');
                Route::match(['get', 'post'], '/get_bece_school', [SchoolController::class, 'get_bece_school'])->name('get_bece_school');
                Route::get('/get-school-type', [SchoolController::class, 'get_school_type'])->name('type');
                Route::get('/get-school-admission-category', [SchoolController::class, 'get_school_admission_category'])->name('get_school_admission_category');
                Route::delete('/delete/{school}', [SchoolController::class, 'delete_school'])->name('delete_school');
                Route::put('/deactivate/{school}', [SchoolController::class, 'deactivate_school'])->name('deactivate_school');
                Route::put('/activate/{school}', [SchoolController::class, 'activate_school'])->name('activate_school');
                Route::post('/generate-keys/{school}', [SchoolController::class, 'generate_school_keys'])->name('generate_school_keys');
                Route::post('/sendkeysToAdmin', [SchoolController::class, 'sendkeysToAdmin'])->name('sendkeysToAdmin');
                Route::get('/generate_code', [SchoolCodeManagerController::class, 'generate_school_code'])->name('generate_code');
                Route::match(['GET', 'POST'], '/search_school', [SchoolController::class, 'search_school'])->name('search_school');
                Route::post('/change_school', [SchoolController::class, 'change_school'])->name('change_school');

                Route::prefix('admin')->name('admin.')->group(function () {
                    Route::get('/{school_id}', [SchoolAdminController::class, 'get_admin'])->name('first');
                    Route::put('/{school_id}', [SchoolAdminController::class, 'attach_school_admin'])->name('attach');
                    Route::post('/{school_id}', [SchoolAdminController::class, 'create_school_admin'])->name('create');
                    Route::delete('/{school_id}', [SchoolAdminController::class, 'detach_school_admin'])->name('detach');
                });
                Route::prefix('infrastructure')->name('infrastructure.')->group(function () {
                    Route::prefix('admin')->name('admin.')->group(function () {
                        Route::get('/', [SchoolAdminController::class, 'admin_infrastructure_index'])->name('index');
                        Route::get('/analytics', [SchoolAdminController::class, 'getBuildingAnalytics'])->name('analytics');
                        Route::match(['get', 'post'], '/analytics_data', [SchoolAdminController::class, 'getBuildingAnalyticsData'])->name('analytics_data');
                        Route::match(['get', 'post'], '/student_school_lga', [SchoolAdminController::class, 'getStudentSchoolDataForLga'])->name('student_school_lga');
                        Route::match(['get', 'post'], '/teacher_school_lga', [SchoolAdminController::class, 'getTeacherSchoolDataForLga'])->name('teacher_school_lga');
                        Route::match(['get', 'post'], '/teacher_in_school', [SchoolAdminController::class, 'getTeachersInSchool'])->name('teacher_in_school');
                        Route::match(['get', 'post'], '/student_teacher_ratio', [SchoolAdminController::class, 'getSchoolTeacherStudentRatio'])->name('teacher_student_ratio');
                        Route::match(['get', 'post'], '/classes_in_school', [SchoolAdminController::class, 'getClassesInSchool'])->name('class_in_school');
                        Route::match(['get', 'post'], '/student_class_ratio', [SchoolAdminController::class, 'getStudentClassRatio'])->name('student_class_ratio');
                        Route::match(['get', 'post'], '/furniture_in_schoool', [SchoolAdminController::class, 'getFurnitureInSchool'])->name('furniture_in_schoool');
                        Route::post('/downloadExcel', [SchoolAdminController::class, 'downloadInfrastructureExcel'])->name('downloadExcel');
                    });
                    Route::get('/', [SchoolAdminController::class, 'infrastructure_index'])->name('index');
                    Route::post('/save_school_buildings', [SchoolAdminController::class, 'save_school_buildings'])->name('save_school_buildings');
                    Route::post('/save_school_furnitures', [SchoolAdminController::class, 'save_school_furnitures'])->name('save_school_furnitures');
                    Route::post('/all', [SchoolAdminController::class, 'fetchSchoolBuildings'])->name('all');
                    Route::get('/room-types', [SchoolAdminController::class, 'roomType'])->name('room-types');
                });

                Route::prefix('quota')->name('quota.')->group(function () {
                    Route::get('/', [AdmissionsQuotaController::class, 'index'])->name('index');
                    Route::post('/', [AdmissionsQuotaController::class, 'store'])->name('store');
                    Route::post('/get_schools', [AdmissionsQuotaController::class, 'get_paginated_schools'])->name('paginated');
                    Route::get('/update', [AdmissionsQuotaController::class, 'update_total_student'])->name('update');
                    Route::post('/{school_id}', [AdmissionsQuotaController::class, 'add'])->name('add');
                    Route::delete('/{school_id}', [AdmissionsQuotaController::class, 'destroy'])->name('destroy');
                });
            });


            /*
            |--------------------------------------------------------------------------
            | Route Group Student Registration
            |--------------------------------------------------------------------------
            |  Every route related to Student Registration shoudld be placed within this route group
            |  Pls I DO NOT want to see any route related to Registration student outside of this route group
            | and follow the route naming pattern
            */
            Route::prefix('registration')->name('registration.')->middleware(['student_has_uncompleted_form'])->withoutMiddleware('restrict_private_school_admin')->group(function () {
                Route::get('/', [RegistrationController::class, 'index'])->name('index');
                Route::get('/get-school-classes/{class_id}/{school_id}', [RegistrationController::class, 'getClassesArm'])->name('get_classes_arms');
                Route::post('/change-arm', [RegistrationController::class, 'ChangeClassArm'])->name('change_class_arm');
                Route::post('/migrate_students', [RegistrationController::class, 'migrate_students'])->name('migrate_students');

                Route::get('/admin', [RegistrationController::class, 'admin_student_registration_index'])->name('admin_student_registration_index')->middleware('ensure_user_has_permission:core.structure.registration.admin_student_registration_index');

                //->middleware('ensure_user_has_permission:core.structure.registration.admin_student_registration_index');
                Route::get('/export_excel', [RegistrationController::class, 'exportToExcel'])->name('export_to_excel');
                Route::post('/all', [RegistrationController::class, 'admin_student_registration_paginated'])->name('paginated');
                Route::post('/deleteSubjectForStudent/subjId/regId/UserId/className', [RegistrationController::class, 'updateSubjectForStudent'])->name('updateSubjectForStudent');
                Route::post('/reg/analytics', [RegistrationController::class, 'reg_analytics'])->name('reg_analytics');
                Route::post('/', [RegistrationController::class, 'create'])->name('add_min_staff');
                Route::post('/search-student', [RegistrationController::class, 'search_student'])->name('search_student');
                Route::post('/save', [RegistrationController::class, 'register_student'])->name('register_student');
                Route::post('/change-class', [RegistrationController::class, 'change_student_class'])->name('change_student_class');
                Route::match(['get', 'post'], '/registered-student', [RegistrationController::class, 'registered_student'])->name('registered_student');
                Route::match(['get', 'post'], '/registered-student/download', [RegistrationController::class, 'download_registered_student'])->name('registered_student.download');
                Route::match(['get', 'post'], '/registered-student-for-course/{class_id?}/{session_term_id?}', [RegistrationController::class, 'registered_student_for_course'])->name('registered_student_for_course');
                Route::match(['get', 'post'], '/registered-student-for-attendance/{class_id?}', [RegistrationController::class, 'registered_student_for_attendance'])->name('registered_student_for_attendance');
                Route::match(['get', 'post'], '/mark_attendance', [RegistrationController::class, 'mark_attendance'])->name('mark_attendance');
                Route::post('/promote_student', [RegistrationController::class, 'promote_student'])->name('promote_student');
                Route::post('/unregistered_subjects/remove', [RegistrationController::class, 'remove_unregistered_subjects'])->name('remove_unregistered_subjects');
                Route::post('/remove-student', [RegistrationController::class, 'removeStudentFromClass'])->name('remove_student');
                Route::post('/register-subject', [RegistrationController::class, 'registerSubject'])->name('register_subject');
                Route::post('/register-all-subject', [RegistrationController::class, 'registerAllSubject'])->name('register_all_subjects_for_student');
                Route::post('/register-subject-for-all-student', [RegistrationController::class, 'registerSubjectForStudent'])->name('register_subject_for_all_student');
                Route::post('/de-register-subject-for-all-student', [RegistrationController::class, 'deRegisterSubjectForStudent'])->name('de_register_subject_for_all_student');
                Route::get('/manage-subjects', [RegistrationController::class, 'manageSubjects'])->name('manage_subjects');
                Route::get('/manage-elective-subjects', [RegistrationController::class, 'manageElectiveSubjects'])->name('manage_elective_subjects');
                Route::post('/getAnalytics', [RegistrationController::class, 'getAnalytics'])->name('getAnalytics');

                Route::post('/resolveDomain', [RegistrationController::class, 'resolveDomain'])->name('resolveDomain');


                Route::prefix('class_teacher')->name('class_teacher.')->group(function () {
                    Route::get('/', [ClassTeacherController::class, 'index'])->name('index');
                    Route::get('/allocated_arms/{class_id}', [ClassTeacherController::class, 'save_class_teacher'])->name('arms');
                    Route::post('/save_class_teacher', [ClassTeacherController::class, 'save_class_teacher'])->name('save_class_teacher');
                    Route::post('/get_my_school_classes', [ClassTeacherController::class, 'get_my_school_classes'])->name('get_my_school_classes');
                    Route::post('/remove_class_teacher', [ClassTeacherController::class, 'remove_class_teacher'])->name('remove_class_teacher');
                });

                Route::prefix('subject_teacher')->name('subject_teacher.')->group(function () {
                    Route::get('/', [SubjectTeacherController::class, 'index'])->name('index');
                    Route::post('/get_subject_teacher/{class_school}/{school_id?}', [SubjectTeacherController::class, 'get_subject_teacher'])->name('get_subject_teacher');
                    Route::post('/save_subject_teacher', [SubjectTeacherController::class, 'save_subject_teacher'])->name('save_subject_teacher');
                    Route::post('/remove_subject_teacher', [SubjectTeacherController::class, 'remove_subject_teacher'])->name('remove_subject_teacher');
                    Route::get('/get_subject/{programme_id}/{school_id?}', [SubjectTeacherController::class, 'get_subjects'])->name('get_subjects');
                    Route::get('/get_elective_subject/{programme_id}/{school_id?}', [SubjectTeacherController::class, 'get_elective_subject'])->name('get_elective_subject');
                    Route::get('/get_subjects_religion/{school_id?}', [SubjectTeacherController::class, 'get_subjects_religion'])->name('get_subjects_religion');
                });

                Route::prefix('student_subject')->name('student_subject.')->group(function () {
                    Route::get('/', [RegistrationController::class, 'manageSubjects'])->name('index');
                    Route::get('/elective', [RegistrationController::class, 'manageElectiveSubjects'])->name('elective');
                    Route::post('/register-subject', [RegistrationController::class, 'register_subject'])->name('register_subject');
                });
            });


            /*
            |--------------------------------------------------------------------------
            |  Attendance routes
            |--------------------------------------------------------------------------
            |
            */
            Route::prefix('attendance')->name('attendance.')->middleware(['student_has_uncompleted_form', 'restrict_private_school_admin'])->group(function () {
                Route::get('/', [AttendanceController::class, 'index'])->name('index');

                Route::get('/psychomotor-domain', [AttendanceController::class, 'affectivePschomotor'])->name('psychomotor-domain');
                Route::match(['get', 'post'], '/registered-student-for-attendance/{class_id?}', [RegistrationController::class, 'registered_student_for_attendance'])->name('registered_student_for_attendance');
                Route::match(['get', 'post'], '/registered-student-for-domain', [AttendanceController::class, 'registered_student_for_domain'])->name('registered_student_for_domain');
                Route::post('/mark_domain', [AttendanceController::class, 'mark_domain'])->name('mark_domain');
                Route::get('/attendance_config', 'App\Http\Controllers\Attendance\Setup\AttendanceSetupController@get_config')->name('app.attendance.setup.config');
                Route::get('/all_config', 'App\Http\Controllers\Attendance\Setup\AttendanceSetupController@get_all_config')->name('app.attendance.setup.config.all');
                Route::get('/set_configuration', 'App\Http\Controllers\Attendance\Setup\AttendanceSetupController@manage_status')->name('app.attendance.set_configuration');
                Route::get('/sync_configuration', 'App\Http\Controllers\Attendance\Setup\AttendanceSetupController@sync_config')->name('app.attendance.sync_configuration');
                Route::get('/take_attendance', 'App\Http\Controllers\Attendance\TakeAttendance\TakeAttendanceController@index')->name('app.attendance.take-attendance');
                Route::get('/attendance_get_classes', 'App\Http\Controllers\Attendance\TakeAttendance\TakeAttendanceController@get_classes')->name('app.attendance.take-attendance.get-classes');
                Route::post('/get_students', 'App\Http\Controllers\Attendance\TakeAttendance\TakeAttendanceController@getAttendanceRecord')->name('app.attendance.take-attendance.get-students');
                Route::post('/mark_attendance', 'App\Http\Controllers\Attendance\TakeAttendance\TakeAttendanceController@markAttendance')->name('app.attendance.take-attendance.mark-attendance');
                Route::post('/get-date-range', [TakeAttendanceController::class, 'getDateRangeByWeekId'])->name('get-date-range');
                Route::post('/get-week', [TakeAttendanceController::class, 'getWeek'])->name('get-week');
                Route::post('/get-attendance-config', [TakeAttendanceController::class, 'getAttendanceConfig'])->name('get-attendance-config');
                Route::post('/mark-students-present', [TakeAttendanceController::class, 'markStudentsPresent'])->name('mark-students-present');
                Route::post('/mark-students-absent', [TakeAttendanceController::class, 'markStudentsAbsent'])->name('mark-students-absent');
                Route::post('/mark-students-yet', [TakeAttendanceController::class, 'markStudentsyetToBeMarked'])->name('mark-students-yet');
                Route::post('/punctuality_rate', 'App\Http\Controllers\Attendance\Report\AttendanceReportController@calculatePunctuality')->name('app.attendance.punctuality-rate');
                Route::get('/attendance_report', 'App\Http\Controllers\Attendance\Report\AttendanceReportController@index')->name('app.attendance.attendance-report');
                Route::post('/attendance_weekly_report', 'App\Http\Controllers\Attendance\Report\AttendanceReportController@getWeeklyReport')->name('app.attendance.weekly-report');
                Route::post('/attendance_analytics_report', 'App\Http\Controllers\Attendance\Report\AttendanceReportController@analyticsReport')->name('app.attendance.analytics-report');
                Route::post('/attendance_broad_report', 'App\Http\Controllers\Attendance\Report\AttendanceReportController@broadReport')->name('app.attendance.broad-report');
                Route::get('/attendance_settings', [AttendanceController::class, 'show_attendance_settings'])->name('show_attendance_settings');
                Route::get('/get_days_school/{registration_id?}', [AttendanceController::class, 'get_days_school'])->name('get_days_school');
                Route::post('/days_school_is_active', [AttendanceController::class, 'days_school_is_active'])->name('days_school_is_active');
                Route::post('/get_paginated_attendance', [AttendanceController::class, 'getPaginatedAtSettings'])->name('getPaginatedAtSettings');
                Route::post('/toggle_status/{id}', [AttendanceController::class, 'toggle_status'])->name('toggle_status');
                // Route::post('/get_days_present_in_school', [AttendanceController::class, 'get_days_present_in_school'])->name('get_days_present_in_school');
                Route::get('/attendance_report', [AttendanceController::class, 'attendance_report'])->name('attendance_report');
                Route::get('/attendance_report_download', [AttendanceController::class, 'attendance_report_download'])->name('attendance_report_download');
                Route::post('/get_attendance_report', [TakeAttendanceController::class, 'get_attendance_report'])->name('get_attendance_report');
            });
            // end attendance route


            Route::prefix('classes')->name('classes.')->group(function () {
                Route::get('/all-class', [ClassesController::class, 'get_all_classes'])->name('get_all_classes');
                Route::get('/all-class-desc', [ClassesController::class, 'get_all_classes_with_description'])->name('get_all_classes_with_description');
                Route::get('/all-class-desc/{class_programme_id}/{school_id}', [ClassesController::class, 'get_all_class_desc'])->name('get_all_class_desc');
                Route::post('/save_class', [ClassesController::class, 'save_class'])->name('save_class');
                Route::post('/remove_class', [ClassesController::class, 'remove_class'])->name('remove_class');
            });

            Route::prefix('subjects')->name('subjects.')->group(function () {
                Route::get('/', [SubjectController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:core.structure.subjects.index');
                Route::match(['get', 'post'], '/paginate', [SubjectController::class, 'get_paginated_subject'])->name('paginated');
                Route::post('/search_subject', [SubjectController::class, 'search_subjects'])->name('searchsubject');
                Route::post('/add_subject', [SubjectController::class, 'create'])->name('add_subject');
                Route::post('/update_subject', [SubjectController::class, 'edit'])->name('update');
            });

            Route::prefix('subjectGroup')->name('subjectGroup.')->group(function () {
                Route::post('/subject-group/get', [SubjectGroupController::class, 'getSubjectGroup'])->name('get');
                Route::post('/subject-group/create', [SubjectGroupController::class, 'createSubjectGroup'])->name('create');
                Route::post('/subject-group/edit', [SubjectGroupController::class, 'editSubjectGroup'])->name('edit');
                Route::get('/subject-group/delete', [SubjectGroupController::class, 'deleteSubject'])->name('delete');
            });

            Route::prefix('programme_subject')->name('programme_subject.')->group(function () {
                Route::post('/', [ProgrammeSubjectController::class, 'store'])->name('store');
                Route::post('/school_subject', [ProgrammeSubjectController::class, 'store_school_subject'])->name('store_school_subject');
                Route::post('/school_subject_remove', [ProgrammeSubjectController::class, 'remove_school_subject'])->name('remove_school_subject');
                Route::post('/category', [ProgrammeSubjectController::class, 'category'])->name('category');
                Route::match(['get', 'post'], '/paginate', [SubjectController::class, 'get_paginated_subject'])->name('paginated');
                Route::post('/search_subject', [SubjectController::class, 'search_subjects'])->name('searchsubject');
                Route::post('/set_is_bece_subject', [SubjectController::class, 'set_is_bece_subject'])->name('set_is_bece_subject');
            });
        });
    });

    Route::prefix('position')->name('position.')->withoutMiddleware(['ensure_school_allocation_is_set'])->group(function () {
        Route::get('/', [PositionController::class, 'index'])->withoutMiddleware(['restrict_private_school_admin'])->name('index');
        Route::get('/manage', [PositionController::class, 'managePosition'])->name('managePosition');
        Route::get('/get-position', [PositionController::class, 'getPositions'])->name('getPositions');
        Route::post('/add-position', [PositionController::class, 'addPosition'])->name('addPosition');
        Route::post('/edit-position', [PositionController::class, 'updatePosition'])->name('updatePosition');
        Route::delete('/delete-position/{position_id}', [PositionController::class, 'deletePosition'])->name('deletePosition');
        Route::post('/{school_id}', [PositionController::class, 'getTeacherAndPosition'])->name('getTeacherAndPosition');
        Route::post('allocation/{school_id}', [PositionController::class, 'saveTeacherAndPosition'])->name('saveTeacherAndPosition')->withoutMiddleware(['ensure_school_allocation_is_set']);
        Route::post('remove-teacher/{school_id}', [PositionController::class, 'removeTeacher'])->name('removeTeacher');
    });

    Route::prefix('location')->name('location.')->group(function () {
        Route::get('/index', [LocationController::class, 'index'])->name('index');
        Route::get('/{school_id?}', [LocationController::class, 'details'])->name('details');
        Route::put('/{school_id}', [LocationController::class, 'update'])->name('update');
        Route::post('/upload_school_pictures', [LocationController::class, 'uploadSchoolPicture'])->name('upload_school_pictures');
        Route::match(['get', 'post'], '/get_paginated_schools', [LocationController::class, 'get_paginated_schools'])->name('paginated_school');
        Route::match(['get', 'post'], '/get_analytics', [LocationController::class, 'getSchoolAnalytics'])->name('analytics');
    });

    Route::prefix('quick_transfer')->name('quick_transfer.')->group(function () {
        Route::get('/', [QuickTransferController::class, 'index'])->name('index');
        Route::get('/transfers/{school_id}', [QuickTransferController::class, 'getTransferRecord'])->name('transfers');
        Route::get('/fromTransfers/{school_id}', [QuickTransferController::class, 'fromTransfers'])->name('fromTransfers');
        Route::post('/create/{school_id}', [QuickTransferController::class, 'createTransfer'])->name('createTransfer');
        Route::get('/delete/{id}', [QuickTransferController::class, 'deleteTransfer'])->name('delete');
        Route::post('/update', [QuickTransferController::class, 'approveTransfer'])->name('approveTransfer');
        Route::post('/decline', [QuickTransferController::class, 'declineTransfer'])->name('declineTransfer');
        Route::get('/getDetails/{leaners_id}/{school_id}', [QuickTransferController::class, 'getApplicantDetails'])->name('getApplicantDetails');
    });

    /*
        |--------------------------------------------------------------------------
        | Route Group for Transfer
        |--------------------------------------------------------------------------
        |  Every route related to User should be placed within this route group
        |  Pls I DO NOT want to see any route related to User outside of this route group
        | and follow the route naming pattern
        */
    Route::prefix('transfer')->name('transfer.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
        Route::get('/', [PrivateTransferController::class, 'index'])->name('index');
        Route::get('/admin-index', [PrivateTransferController::class, 'AdminIndex'])->name('admin_index');
        Route::post('/change_status', [PrivateTransferController::class, 'change_status'])->name('change_status');
        Route::post('/analytic_admin', [PrivateTransferController::class, 'analytic_admin'])->name('analytic_admin');
        Route::post('/outward-history/{school_id?}', [PrivateTransferController::class, 'outwardHistory'])->name('outward_history');
        Route::post('/inward-hsitory/{school_id?}', [PrivateTransferController::class, 'inWardHistory'])->name('inward_history');
        Route::post('/analytics/{school_id}', [PrivateTransferController::class, 'analytics'])->name('analytics');
        Route::post('/create/{school_id}', [PrivateTransferController::class, 'createTransfer'])->name('createTransfer');
        Route::post('/edit/{school_id}', [PrivateTransferController::class, 'editTransfer'])->name('editTransfer');
        Route::post('/approve', [PrivateTransferController::class, 'approveTransfer'])->name('approveTransfer');
        Route::post('/release/{school_id}/{school_code?}', [PrivateTransferController::class, 'release_student'])->name('releaseStudent');
        Route::post('/declineStudent/{school_id}/{school_code?}', [PrivateTransferController::class, 'decline_student'])->name('declineStudent');
        /*decline_student
        |----------------------------------------------------
        |   GATEWAY SETUP ROUTE
        |----------------------------------------------------
        */
        Route::prefix('/admin')->name('admin.')->group(function () {

            Route::prefix('setup')->name('setup.')->group(function () {
                Route::get('/', [NewTransferController::class, 'setup'])->name('setup');
                Route::match(['get', 'post'], '/admissions', [NewBeceController::class, 'getAllPaginatedAdmissions'])->name('get_all_paginated_admission');
                Route::post('/admissions/create', [NewBeceController::class, 'createAdmission'])->name('create_admission');
                Route::put('/admissions/update/{admission_id}', [NewBeceController::class, 'editAdmission'])->name('update_admission');
                Route::put('/admissions/update-payment/{admission_id}', [NewBeceController::class, 'updateAdmissionPayment'])->name('update_admission_payment');
                Route::delete('/admissions/delete/{admission_id}', [NewBeceController::class, 'deleteAdmission'])->name('delete_admission');

                Route::prefix('applicable_schools')->name('applicable_schools.')->group(function () {
                    Route::get('/{admission_id}', [NewBeceController::class, 'getAllApplicableSchools'])->name('all_schools');
                });
                Route::get('/get_schedule/{session_id}', [PaymentScheduleController::class, 'get_schedule'])->name('get_schedule');
            });

            Route::get('/', [PaymentGatewayController::class, 'index'])->name('index');
            Route::get('/get', [PaymentGatewayController::class, 'all_gateways'])->name('get');
            Route::post('/', [PaymentGatewayController::class, 'create_gateways'])->name('create');
            Route::post('/{payment_gateway_id}', [PaymentGatewayController::class, 'update_gateways'])->name('update');
        });
    });


    Route::prefix('staff_transfer')->name('staff_transfer.')->group(function () {
        Route::get('/', [StaffTransferController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:staff_transfer.index');
        Route::get('/searchedTeacher/{teacher_id}', [StaffTransferController::class, 'searchedTeacher'])->name('searchedTeacher');
        Route::post('/createTransfer', [StaffTransferController::class, 'createTransfer'])->name('createTransfer');
        Route::post('/get_transfer_list_approved', [StaffTransferController::class, 'get_transfer_list_approved'])->name('get_transfer_list_approved');
        Route::post('/get_transfer_list_pend', [StaffTransferController::class, 'get_transfer_list_pend'])->name('get_transfer_list_pend');
        Route::post('/get_transfer_list_declined', [StaffTransferController::class, 'get_transfer_list_declined'])->name('get_transfer_list_declined');
        Route::post('/declineTransfer', [StaffTransferController::class, 'declineTransfer'])->name('declineTransfer');
        Route::post('/approveTransfer', [StaffTransferController::class, 'approveTransfer'])->name('approveTransfer');
        Route::match(['get', 'post'], '/get_schools', [StaffTransferController::class, 'get_schools'])->name('get');
        Route::get('/check_staff_transfer', [StaffTransferController::class, 'checkStaffTransfer'])->name('check_staff_transfer');
        Route::get('/print_posting_letter', [StaffTransferController::class, 'printPostingLetter'])->name('print_posting_letter');
        Route::get('/print_non_teaching_posting_letter', [StaffTransferController::class, 'printNonTeachingPostingLetter'])->name('print_non_teaching_posting_letter');
    });

    // Route::prefix('general_report')->name('general_report.')->group(function () {
    //     Route::get('/student_index', [DataCollectionController::class, 'student_index'])->name('student_index');
    //     Route::get('/get_analytics', [DataCollectionController::class, 'get_analytics'])->name('get_analytics');
    // });

    Route::prefix('moest')->name('moest.')->group(function () {
        Route::get('/registration/analysis', [EdutamsRegistrationController::class, 'moest_registration_sync_report'])->name('registration.analysis');
        Route::match(['get', 'post'], '/registration/analysis/data', [EdutamsRegistrationController::class, 'get_moest_registration_sync_report'])->name('registration.analysis.data');
        Route::post('/download_excel', [EdutamsRegistrationController::class, 'download_excel'])->name('moest.download_excel');
    });




    /*
        |--------------------------------------------------------------------------
        | Route Group for Result
        |--------------------------------------------------------------------------
        |  Every route related to User shoudl be placed within this route group
        |  Pls I DO NOT want to see any route related to User outside of this route group
        | and follow the route naming pattern
        */
    Route::prefix('result')->name('result.')->middleware('student_has_uncompleted_form')->group(function () {

        // Route::get('/calculateallca', [ReportSheetController::class, 'calculate_existing_ca_total']);
        Route::get('/reportsheet/{id?}/{sess_term?}/{school?}', [ReportSheetController::class, 'reportsheet_index'])->name('reportsheet');
        Route::post('/reportsheet/next_class', [ReportSheetController::class, 'next_class'])->name('next_class');

        Route::prefix('edit')->name('edit.')->group(function () {
            Route::get('/', [ResultEditController::class, 'result_editor_tiles'])->name('index');
            Route::get('/edit-scores', [ResultEditController::class, 'viewEditResult'])->name('edit-scores');
            Route::post('/subjects/fetch', [ResultEditController::class, 'fetch_subjects'])->name('subjects.fetch');
            Route::post('/search_user', [ResultEditController::class, 'search_user'])->name('search_user');
            Route::get('/student/details/{id}', [ResultEditController::class, 'fetch_student_details'])->name('student.details');
            Route::post('/student/catype', [ResultEditController::class, 'getCaType'])->name('student.catype');
            Route::post('/student/result/fetch', [ResultEditController::class, 'getStudentResult'])->name('student.result.fetch');
            Route::post('/score/change', [ResultEditController::class, 'editResult'])->name('score.change');
            Route::post('/score/create', [ResultEditController::class, 'create_new_score'])->name('score.create');

            Route::prefix('admin')->name('admin.')->group(function () {
                Route::get('/edited/view', [ResultEditController::class, 'edited_result_index'])->name('edited.view');
                Route::post('/edited/scores/fetch', [ResultEditController::class, 'fetch_edited_scores'])->name('edited.scores.fetch');
                Route::post('/edited/statistics/fetch', [ResultEditController::class, 'fetch_edited_scores_statistics'])->name('edited.statistics.fetch');
                Route::post('/edited/scores/consider', [ResultEditController::class, 'consider_edited_scores'])->name('edited.scores.consider');
                Route::get('/edited/treated/view', [ResultEditController::class, 'view_treated_scores_index'])->name('edited.treated.view');
                Route::post('/edited/treated/fetch', [ResultEditController::class, 'fetch_treated_scores'])->name('edited.treated.fetch');
            });
        });


        Route::prefix('client')->name('client.')->group(function () {
            Route::get('/cascores/{id?}/{sessterm?}', [CaBreakdownController::class, 'view_cascores'])->name('cascores');
            Route::get('/cascores/subjects/fetch/{id?}/{ses_term?}/{caTyp?}', [CaBreakdownController::class, 'fetch_registered_courses'])->name('cascores.subjects.fetch');

            /*
            |=========================================
            | Start of Sule-Odu Update of Report sheet
            |=========================================
            */
            Route::prefix('dossier')->name('dossier.')->group(function () {
                Route::get('/{user_id?}', [ReportSheetController::class, 'dossier'])->name('dossier');
                Route::get('/view_all_class_dossier/{class_description_id}/{school_id}/{session_term_id}', [ReportSheetController::class, 'all_class_student_dossier'])->name('view_all_class_dossier');
                Route::get('/registration/{user_id}', [ReportSheetController::class, 'getStudentEntireRegistration'])->name('student_reg');
                Route::get('/result/{registration_id}', [ReportSheetController::class, 'getStudentResultForJs'])->name('student_result_for_js');
                Route::get('/result/{registration_id}/ss', [ReportSheetController::class, 'getStudentResultForSs'])->name('student_result_for_ss');
                Route::post('/registration/all_class_students', [ReportSheetController::class, 'getAllClassStudentRegistration'])->name('all_class_student_reg');

                //    result payment
                Route::get('/check_result_payment_status/{user_id}/{session_term_id}', [ReportSheetController::class, 'check_result_payment_status'])->name('check_result_payment_status');
                Route::get('/check_result_payment_status_bulk/{session_term_id}/{class_school_id}', [ReportSheetController::class, 'check_result_payment_status_bulk'])->name('check_result_payment_status_bulk');
                Route::post('/create_transaction', [ReportSheetController::class, 'create_transaction'])->name('create_transaction');
                Route::match(['get', 'post'], '/callback-autocredit', [ReportSheetController::class, 'callback_autocredit'])->name('callback_autocredit');
                Route::post('/make_report_payment_bulk', [ReportSheetController::class, 'make_report_payment_bulk'])->name('make_report_payment_bulk');
                Route::post('/get_my_pay_history/{user_id}/{session_term_id}', [ReportSheetController::class, 'myPaymentHistory'])->name('get_my_pay_history');
                Route::post('/list_get_my_pay_history/{session_term_id}', [ReportSheetController::class, 'allListPaymentHistory'])->name('list_get_my_pay_history');
            });
        });

        Route::prefix('admin')->name('admin.')->group(function () {
            /*
            |=========================================
            | Start of Sule-Odu Update of Report sheet
            |=========================================
            */

            Route::prefix('broadsheet2')->name('broadsheet2.')->group(function () {
                Route::get('/publish/analysis', [ResultSummarySheetController::class, 'result_publication_report'])->name('publish.analysis');
                Route::match(['get', 'post'], '/publish/analysis/data', [ResultSummarySheetController::class, 'get_publication_report_data'])->name('publish.analysis.data');

                Route::get('/', [ResultBroadsheetController::class, 'index'])->name('index');
                Route::post('/fetch', [ResultBroadsheetController::class, 'fetch_broad_sheet_data1'])->name('fetch');
                Route::post('/class/arm/fetch', [ResultBroadsheetController::class, 'fetch_class_arm'])->name('class.arm.fetch');


                Route::prefix('spa')->name('spa.')->group(function () {
                    Route::post('/approve', [ResultBroadsheetController::class, 'spa_broadsheet_approve'])->name('approve');
                    Route::post('/disapprove_all', [ResultBroadsheetController::class, 'spa_broadsheet_disapprove_all'])->name('disapprove_all');
                    Route::post('/disapprove_selected', [ResultBroadsheetController::class, 'spa_broadsheet_disapprove_selected'])->name('disapprove_selected');
                });

                Route::prefix('hos')->name('hos.')->group(function () {
                    Route::post('/approve', [ResultBroadsheetController::class, 'hos_broadsheet_approve'])->name('approve');
                    Route::post('/disapprove', [ResultBroadsheetController::class, 'hos_broadsheet_disapprove'])->name('disapprove');
                });
            });


            // Route::get('/broadsheet', [ReportSheetController::class, 'view_broad_sheet'])->name('broadsheet');

            Route::post('/broadsheet/fetch', [ResultBroadsheetController::class, 'fetch_broad_sheet_data'])->name('broadsheet.fetch');
            Route::post('/broadsheet/download', [ResultBroadsheetController::class, 'download_broadsheet'])->name('broadsheet.download');
            Route::post('/broadsheet/positioning', [ResultBroadsheetController::class, 'generate_students_position'])->name('broadsheet.positioning');
            Route::post('/broadsheet/spa/publish/check', [ResultBroadsheetController::class, 'check_spa_publish_broadsheet'])->name('broadsheet.spa.publish.check');
            Route::post('/broadsheet/spa/publish', [ResultBroadsheetController::class, 'spa_publish_broadsheet'])->name('broadsheet.spa.publish');
            Route::post('/broadsheet/spa/unpublish', [ResultBroadsheetController::class, 'spa_dissaprove_published_broadsheet'])->name('broadsheet.spa.unpublish');
            Route::post('/broadsheet/subject_scores/unpublish', [ResultBroadsheetController::class, 'withdraw_publish_by_subject'])->name('broadsheet.subject_scores.unpublish');
            Route::post('/broadsheet/teacher/submit/check', [ResultBroadsheetController::class, 'check_subject_teacher_submit'])->name('broadsheet.teacher.submit.check');
            Route::post('/broadsheet/hos/publish', [ResultBroadsheetController::class, 'head_of_school_publish_broadsheet'])->name('broadsheet.hos.publish');

            Route::prefix('setup')->name('setup.')->group(function () {
                Route::get('/', [ResultSettingsController::class, 'index'])->name('index');
                Route::get('/configure-marks/{id}', [ResultSettingsController::class, 'configure_marks'])->name('configure-marks');
                Route::post('/grade/create', [ResultSettingsController::class, 'create_grade'])->name('grade.create');
                Route::post('/grade/fetch', [ResultSettingsController::class, 'fetch_grade'])->name('grade.fetch');
                Route::post('/grade/update', [ResultSettingsController::class, 'edit_grade'])->name('grade.update');
                Route::get('/grade/delete/{id}', [ResultSettingsController::class, 'delete_grade'])->name('grade.delete');
                Route::get('/grade/manage_status', [ResultSettingsController::class, 'switch_grade_status'])->name('grade.manage_status');
                Route::post('/marks-configuration/fetch', [ResultSettingsController::class, 'fetch_marks_config'])->name('marks-configuration.fetch');
                Route::get('/marks-configuration/sync', [ResultSettingsController::class, 'sync_marks_config'])->name('marks-configuration.sync');
                Route::post('/marks-configuration/set', [ResultSettingsController::class, 'set_marks_config'])->name('marks-configuration.set');
                Route::get('/affectives/fetch', [ResultSettingsController::class, 'fetch_affectives'])->name('affectives.fetch');
                Route::post('/affectives/create', [ResultSettingsController::class, 'create_affectives'])->name('affectives.create');
                Route::post('/affectives/update', [ResultSettingsController::class, 'edit_affectives'])->name('affectives.update');
                Route::get('/psychomotor/fetch', [ResultSettingsController::class, 'fetch_psychomotor'])->name('psychomotor.fetch');
                Route::post('/psychomotor/create', [ResultSettingsController::class, 'create_psychomotor'])->name('psychomotor.create');
                Route::post('/psychomotor/update', [ResultSettingsController::class, 'edit_psychomotor'])->name('psychomotor.update');
                Route::get('/nomenclature/fetch', [ResultSettingsController::class, 'fetch_nomenclature'])->name('nomenclature.fetch');
                Route::post('/nomenclature/update', [ResultSettingsController::class, 'edit_nomenclature'])->name('nomenclature.update');
                Route::post('/template/fetch', [ResultSettingsController::class, 'fetch_active_template'])->name('template.fetch');
                Route::post('/template/set', [ResultSettingsController::class, 'set_active_template'])->name('template.set');
                Route::post('/ca_report/toggle', [ResultSettingsController::class, 'toggle_ca_report_status'])->name('ca_report.toggle');
                Route::get('/resumption_and_closing_date/fetch', [ResultSettingsController::class, 'fetch_resumption_closing_date'])->name('resumption_and_closing_date.fetch');
                Route::post('/resumption_and_closing_date/set', [ResultSettingsController::class, 'set_resumption_closing_date'])->name('resumption_and_closing_date.set');
                //    result payment troute

                Route::post('/result_payment', [ResultSettingsController::class, 'createResultPayment'])->name('result_payment');
                Route::post('/result_payment_all', [ResultSettingsController::class, 'getAllPaginatedResultPayment'])->name('result_payment_all');
            });

            Route::prefix('uploads')->name('uploads.')->group(function () {
                Route::post('/upload_single', [ResultUploadController::class, 'upload_single_subject_result_file'])->name('upload_single');
                Route::get('/', [ResultUploadController::class, 'index'])->name('index');
                Route::get('/scoresheet/view/{id?}/{school_id?}', [ReportSheetController::class, 'view_score_sheet'])->name('view-scores');
                Route::get('teacher/scoresheet/view/{id?}/{school_id?}', [ReportSheetController::class, 'view_teachers_profile_score_sheet'])->name('teachers_view-scores');
                Route::post('/scoresheet/registered', [ReportSheetController::class, 'view_registered_students'])->name('registered');
                // Route::post('/scoresheet/students_for_comment', [ReportSheetController::class, 'view_registered_students_for_comments'])->name('students_for_comment');
                // Route::post('/scoresheet/reportcard', [ReportSheetController::class, 'fetch_reportcard_data'])->name('scoresheet.reportcard');
                Route::post('/scoresheet/hos/publish', [ReportSheetController::class, 'check_head_of_school_publish'])->name('scoresheet.hos.publish');
                Route::post('/scoresheet/template/fetch', [ReportSheetController::class, 'fetch_template'])->name('scoresheet.template.fetch');
                Route::get('/scoresheet/allocation/{id}', [ReportSheetController::class, 'fetch_user_allocation'])->name('scoresheet.allocation');
                Route::post('/scoresheet/submit', [ResultUploadController::class, 'subject_teacher_submit_scores'])->name('scoresheet.submit');
                Route::post('/scoresheet/submit-all-subject-scores', [ResultUploadController::class, 'subject_teacher_submit_all_scores'])->name('scoresheet.submit-all-subject-scores');
                Route::get('/scoresheet/registered_sessterm/{user_id}', [ReportSheetController::class, 'fetch_student_registered_session_term'])->name('scoresheet.registered_sessterm');
                Route::post('/scoresheet/scores/edit', [ResultUploadController::class, 'edit_uploaded_scores'])->name('scoresheet.scores.edit');
                Route::post('/scoresheet/reverse_submit', [ResultUploadController::class, 'subject_teacher_reverse_submitted_scores'])->name('scoresheet.reverse_submit');
                Route::get('/scoresheet/fetch/{id?}/{sess_term?}', [ResultUploadController::class, 'fetch_uploaded_scores'])->name('scoresheet.fetch');
                Route::post('/combined', [ResultUploadController::class, 'download_combined_subject_result_sample'])->name('combined');
                Route::post('/single', [ResultUploadController::class, 'download_single_subject_result_sample'])->name('single');
                Route::post('/upload_combined', [ResultUploadController::class, 'upload_combined_subject_file'])->name('upload_combined');

                Route::post('/combined_ca_exam', [ResultUploadController::class, 'download_combined_ca_and_exam_result_sample'])->name('combined_ca_exam');
                Route::post('/upload_ca_exam', [ResultUploadController::class, 'upload_ca_and_exam_file'])->name('upload_ca_exam');

                Route::post('/marks_configuration', [ResultUploadController::class, 'fetch_school_marks_configuration'])->name('marks_configuration');
                Route::post('/clear_scores', [ResultUploadController::class, 'delete_uploaded_scores'])->name('clear_scores');
                Route::get('/programme/fetch/{school_id}', [ResultUploadController::class, 'get_programme'])->name('programme.fetch');
                Route::get('/class_teacher/programme/fetch/{school_id}', [ResultUploadController::class, 'get_class_teacher_programme'])->name('class_teacher.programme.fetch');
                Route::get('/classes/fetch/{programme_id}/{session_term_id?}', [ResultUploadController::class, 'get_class_descriptions'])->name('classes.fetch');
                Route::get('/class_teacher/classes/fetch/{programme_id}', [ResultUploadController::class, 'get_class_teacher_class_descriptions'])->name('class_teacher.classes.fetch');
                Route::post('/subjects/fetch', [ResultUploadController::class, 'get_subjects'])->name('subjects.fetch');
                Route::get('/classesonly/fetch/{school_id?}', [ResultUploadController::class, 'get_classes_without_arms'])->name('classesonly.fetch');
                Route::post('/registered_students', [ResultUploadController::class, 'get_registered_students'])->name('registered_students');
                Route::post('/admin/result/manual_uploads', [ResultUploadController::class, 'result_manual_uploads'])->name('manual.upload');
                Route::prefix('allocation')->name('allocation.')->group(function () {
                    Route::post('/fetch', [ResultUploadController::class, 'get_subject_teacher_allocation'])->name('fetch');
                });
            });

            // Route::prefix('consideration')->name('consideration.')->group(function () {
            //     Route::get('/', [ResultConsiderationController::class, 'index'])->name('index');
            //     Route::post('/scores/fetch', [ResultConsiderationController::class, 'fetch_uploaded_scores'])->name('scores.fetch');
            //     Route::post('/status/toggle', [ResultConsiderationController::class, 'change_consideration_status'])->name('status.toggle');
            // });

            /*
                |=========================================
                | Result Comments Bank
                |=========================================
                */

            Route::prefix('comments')->name('comments.')->group(function () {
                Route::get('/', [ResultCommentController::class, 'index'])->name('index')->middleware('ensure_user_has_permission:result.admin.comments.index');
                Route::get('/fetch', [ResultCommentController::class, 'CommentBank'])->name('fetch');
                Route::post('/save', [ResultCommentController::class, 'saveCommentBank'])->name('save');

                //Result auto-comment
                Route::post('/generate', [ResultBroadsheetController::class, 'generateComment'])->name('generate');

                // Route::get('/', [ResultCommentBankController::class, 'index'])->name('index');
                // Route::post('admin/add', [ResultCommentBankController::class, 'create_admin_comment'])->name('admin.add');
                // Route::post('teacher/add', [ResultCommentBankController::class, 'create_class_teacher_comment'])->name('teacher.add');
                // Route::post('/bank/get', [ResultCommentBankController::class, 'getTeacherComment'])->name('bank.get');


                Route::prefix('client')->name('client.')->group(function () {
                    Route::post('class_teacher_update', [ResultCommentBankController::class, 'class_teacher_update'])->name('class_teacher_update');
                    Route::post('hos_update', [ResultCommentBankController::class, 'hos_update'])->name('hos_update');
                });
            });

            Route::prefix('summarysheet')->name('summarysheet.')->group(function () {
                Route::get('/', [ResultSummarySheetController::class, 'index'])->name('index');
                Route::post('/subjects/fetch', [ResultSummarySheetController::class, 'fetch_class_subjects'])->name('subjects.fetch');
                Route::post('/grades/fetch', [ResultSummarySheetController::class, 'fetch_grades'])->name('grades.fetch');
                Route::post('/fetch', [ResultSummarySheetController::class, 'fetch_summarysheet_data'])->name('fetch');
                Route::post('/fetch/breakdown', [ResultSummarySheetController::class, 'fetch_summarysheet_breakdown'])->name('fetch.breakdown');
            });



            Route::prefix('scoresheet')->name('scoresheet.')->group(function () {
                Route::get('/', [ResultSummarySheetController::class, 'view_class_scoresheet'])->name('index');
            });
            Route::prefix('download')->name('download.')->group(function () {
                Route::post('/summary_excel', [ResultSummarySheetController::class, 'summary_excel'])->name('result.admin.download.summary_excel');
            });
        });


        // PROMOTION
        Route::prefix('promotion')->name('promotion.')->group(function () {
            Route::prefix('admin')->name('admin.')->group(function () {
                Route::post('/get-config', [PromotionController::class, 'getPromotionConfig'])->name('config');
                Route::post('/save-cummulative', [PromotionController::class, 'saveCummulative'])->name('save.cummulative');
                Route::post('/subject/searchSubject', [PromotionController::class, 'searchsubject'])->name('subject.searchsubject');
                Route::post('/get/edit-promotion', [PromotionController::class, 'getEditPromotion'])->name('subject.getpromotion');
                Route::post('/edit-promotion', [PromotionController::class, 'editPromotion'])->name('edit');
                Route::post('/recommend', [PromotionController::class, 'get_promotion_list'])->name('recommend');
            });
            Route::prefix('spa')->name('spa.')->group(function () {
                Route::get('/', [PromotionController::class, 'spaIndex'])->name('index');
                Route::post('/get-config', [PromotionController::class, 'getSchoolPromotionConfig'])->name('config');
                Route::post('/save-cummulative', [PromotionController::class, 'saveSchoolCummulative'])->name('save.cummulative');
                Route::post('/subject/searchSubject', [PromotionController::class, 'searchSchoolSubject'])->name('subject.searchsubject');
                Route::post('/get/edit-promotion', [PromotionController::class, 'getEditSchoolPromotion'])->name('subject.getpromotion');
                Route::post('/edit-promotion', [PromotionController::class, 'editSchoolPromotion'])->name('edit');
                Route::post('/default/fetch', [PromotionController::class, 'fetchGovernmentSettings'])->name('default.fetch');
                Route::post('/change_status', [PromotionController::class, 'changeStudentPromotion'])->name('change_status');
                Route::post('/next_class', [PromotionController::class, 'next_class'])->name('next_class');
                Route::post('/use_recommendation', [PromotionController::class, 'use_recommendation'])->name('use_recommendation');
            });
        });
    });







    //Reword of the CTO please DO NOT ALTER IT
    Route::prefix('learners_enrollment')->name('learners_enrollment.')->group(function () {

        Route::prefix('learner_placement')->name('learner_placement.')->group(function () {
            Route::prefix('admin')->name('admin.')->group(function () {
                Route::prefix('setup')->name('setup.')->group(function () {

                    Route::match(['GET', 'POST'], '/get_duplicate_applicants', [NewBeceController::class, 'getDuplicateApplicants'])->name('get_duplicate_applicants');


                    Route::get('/', [LearnersEnrollmentPlacementController::class, 'setup'])->name('index'); //->middleware('permission:learners_enrollment.learner_placement.admin.setup.index');
                    Route::post('/admissions/create', [LearnersEnrollmentPlacementController::class, 'createAdmission'])->name('create_admission')->middleware('permission:learners_enrollment.learner_placement.admin.setup.create_admission');
                    Route::match(['get', 'post'], '/admissions/{fetch_type?}', [LearnersEnrollmentPlacementController::class, 'getAllPaginatedAdmissions'])->name('get_all_paginated_admission');
                    Route::get('/admissions/status/{status_type}', [LearnersEnrollmentPlacementController::class, 'getActiveAdmission'])->name('get_active_admission');
                    Route::put('/admissions/update/{admission_id}', [LearnersEnrollmentPlacementController::class, 'editAdmission'])->name('update_admission'); //->middleware('permission:learners_enrollment.learner_placement.admin.setup.edit_admission');

                    Route::prefix('applicable_schools')->name('applicable_schools.')->group(function () {
                        Route::match(['GET', 'POST'], '/{admission_id}', [LearnersEnrollmentPlacementController::class, 'getAllApplicableSchools'])->name('all_schools');
                        Route::match(['GET', 'POST'], '/add_schools/{admission_id}', [NewBeceController::class, 'add_all_schools'])->name('add_schools');
                        Route::match(['GET', 'POST'], '/remove_schools/{admission_id}', [NewBeceController::class, 'remove_all_schools'])->name('remove_schools');
                    });
                });

                Route::prefix('catchment_area')->name('catchment_area.')->group(function () {
                    Route::get('/', [LearnersEnrollmentPlacementController::class, 'manageCatchmentArea'])->name('index'); //->middleware('permission:learners_enrollment.learner_placement.admin.catchment_area.index');
                    Route::post('/create', [LearnersEnrollmentPlacementController::class, 'setCatchmentAreaForSchool'])->name('create'); //->middleware('permission:learners_enrollment.learner_placement.admin.catchment_area.set_catchment_area');
                    Route::post('/set_quota', [LearnersEnrollmentPlacementController::class, 'setPlacementQuota'])->name('set_quota'); //->middleware('permission:learners_enrollment.learner_placement.admin.catchment_area.set_quota');
                    Route::match(['get', 'post'], '/get_all_school', [LearnersEnrollmentPlacementController::class, 'GetPrimarySchoolsWithCatchmentArea'])->name('get_all_paginated_schools');
                    Route::match(['get', 'post'], '/get_all_secondary_school', [LearnersEnrollmentPlacementController::class, 'GetSecondarySchoolsWithCatchmentArea'])->name('get_all_paginated_sec_schools');
                    Route::match(['get', 'post'], '/get_placement_primary_analytics', [LearnersEnrollmentPlacementController::class, 'GetPrimarySchoolsCatchmentAreaAnalytics'])->name('get_placement_primary_analytics');
                    Route::match(['get', 'post'], '/get_placement_secondary_analytics', [LearnersEnrollmentPlacementController::class, 'GetSecondarySchoolsCatchmentAreaAnalytics'])->name('get_placement_secondary_analytics');
                });

                Route::prefix('placement_list')->name('placement_list.')->group(function () {
                    Route::get('/', [LearnersEnrollmentPlacementController::class, 'placementList'])->name('index'); //->middleware('permission:learners_enrollment.learner_placement.admin.placement_list.index');

                    Route::match(['get', 'post'], '/all_outward_placed_schools', [LearnersEnrollmentPlacementController::class, 'outwardPlacementListBySchools'])->name('outward_placement_schools');
                    Route::match(['get', 'post'], '/all_outward_placed_learner', [LearnersEnrollmentPlacementController::class, 'getLearnersPlacementFromSchool'])->name('outward_placement_learners');
                    Route::match(['get', 'post'], '/primary_analytics', [LearnersEnrollmentPlacementController::class, 'GetOutwardPlacementAnalytics'])->name('outward_placement_analytics');
                    Route::post('/download_csv', [LearnersEnrollmentPlacementController::class, 'downloadCSV'])->name('downloadCSV');
                    Route::match(['get', 'post'], '/secondary_analytics', [LearnersEnrollmentPlacementController::class, 'GetInwardPlacementAnalytics'])->name('inward_placement_analytics');
                    Route::match(['get', 'post'], '/all_inward_placed_schools', [LearnersEnrollmentPlacementController::class, 'inwardPlacementListBySchools'])->name('inward_placement_schools');
                    Route::post('/download_inward_csv', [LearnersEnrollmentPlacementController::class, 'downloadInwardCSV'])->name('downloadInwardCSV');
                    Route::match(['get', 'post'], '/all_inward_placed_learner', [LearnersEnrollmentPlacementController::class, 'getLearnersPlacementToSchool'])->name('inward_placement_learners');
                    Route::match(['get', 'post'], '/withdraw-student', [LearnersEnrollmentPlacementController::class, 'withdraw_student'])->name('withdraw_student');
                    Route::put('/update_placement_quota/{admission_id}', [LearnersEnrollmentPlacementController::class, 'updatePublicPrimarySchoolQuota'])->name('update_placement_quota');
                });

                //for SPA
                Route::prefix('process')->name('process.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
                    Route::get('/', [LearnersEnrollmentPlacementController::class, 'processPlacement'])->name('index'); //->middleware('permission:learners_enrollment.learner_placement.admin.process.index')->withoutMiddleware('restrict_private_school_admin');
                    Route::match(['get', 'post'], '/get_eligible_learners', [LearnersEnrollmentPlacementController::class, 'getEligibleLearnerForPlacement'])->name('get_eligible_learners');
                    Route::match(['get', 'post'], '/get_eligible_learners_flsc', [LearnersEnrollmentPlacementController::class, 'getEligibleLearnerForPlacementFLSC'])->name('get_eligible_learners_flsc');
                    Route::match(['get', 'post'], '/get_registered_learners_flsc', [LearnersEnrollmentPlacementController::class, 'getRegisteredLearnersForFLSC'])->name('get_registered_learners_for_flsc');
                    Route::post('/register-flsc-subject', [LearnersEnrollmentPlacementController::class, 'registerFlscSubject'])->name('register_flsc_subject');
                    Route::post('/register-subject-for-all-student', [LearnersEnrollmentPlacementController::class, 'registerFslcSubjectForAllStudent'])->name('registerFslcSubjectForAllStudent');
                    Route::post('/de-register-subject-for-all-student', [LearnersEnrollmentPlacementController::class, 'deRegisterSubjectForStudent'])->name('de_register_subject_for_all_fslc_student');
                    Route::get('/getApprovedStd/{admission_id}/{school_id}', [LearnersEnrollmentPlacementController::class, 'get_approved_payment'])->name('get_approved_payment');
                    Route::post('/payment/{payment_schedule_id}', [LearnersEnrollmentPlacementController::class, 'make_payment_fslc'])->name('payment');
                    Route::post('/redirect', [LearnersEnrollmentPlacementController::class, 'redirect'])->name('redirect');
                    Route::post('/downlodcsv', [LearnersEnrollmentPlacementController::class, 'generateEligibleLearnerForPlacementCSV'])->name('downlodcsv'); //->middleware('permission:learners_enrollment.learner_placement.admin.setup.index');
                    Route::match(['get', 'post'], '/get_analytics/{school_id}', [LearnersEnrollmentPlacementController::class, 'getAnalyticsForPlacementPrimary'])->name('get_analytics');
                    Route::post('/catchment_schools', [LearnersEnrollmentPlacementController::class, 'getCatchmentSchools'])->name('get_catchment_schools');
                    Route::post('/catchment_schools_stat', [LearnersEnrollmentPlacementController::class, 'getCatchmentSchoolsStat'])->name('get_catchment_schools_stat');
                    Route::post('/place_to_school', [LearnersEnrollmentPlacementController::class, 'placeLearnerToSchool'])->name('place_to_school'); //->middleware('permission:learners_enrollment.learner_placement.admin.process.place_learner_to_school');
                    Route::get('/school-payment-history', [LearnersEnrollmentPlacementController::class, 'school_history'])->name('school_pay_history');
                    Route::post('/history/fetch-school/{school_id}', [LearnersEnrollmentPlacementController::class, 'fetch_fslc_payment_history'])->name('fetch_fslc_payment_history');
                    Route::post('/history/fetch-school-students/{school_id}/{batch_id}', [LearnersEnrollmentPlacementController::class, 'fetch_flsc_school_payment_history_students'])->name('fetch_flsc_school_payment_history_students');


                    Route::get('/print-flsc-certificate/{admission_id}/{school_id}/{user_id?}', [LearnersEnrollmentPlacementController::class, 'printCertificate'])->name('print_flsc_certificate');

                    Route::post('/setCertificateToPrinted', [LearnersEnrollmentPlacementController::class, 'setStudentCertificateToPrinted'])->name('print');


                    Route::prefix('into')->name('into.')->group(function () {
                        Route::match(['get', 'post'], '/get_eligible_learners', [LearnersEnrollmentPlacementController::class, 'getAllPlacedLearners'])->name('get_eligible_learners');
                        Route::post('/downlodcsv', [LearnersEnrollmentPlacementController::class, 'generateAllPlacedLearnersCSV'])->name('downlodcsv');
                        Route::match(['get', 'post'], '/get_analytics/{school_id}', [LearnersEnrollmentPlacementController::class, 'getAnalyticsForPlacementSecondary'])->name('get_analytics');
                        Route::post('/place_to_class', [LearnersEnrollmentPlacementController::class, 'placeLearnerToClass'])->name('place_to_class'); //->middleware('permission:learners_enrollment.learner_placement.admin.process.place_learner_to_class');
                    });
                });
            });
        });

        Route::prefix('screening_test')->name('screening_test.')->group(function () {
            Route::prefix('admin')->name('admin.')->group(function () {
                Route::prefix('setup')->name('setup.')->group(function () {
                    Route::get('/', [ScreeningTestController::class, 'setup'])->name('index')->middleware('permission:learners_enrollment.screening_test.admin.setup.index');
                    Route::post('/admissions/create', [ScreeningTestController::class, 'createAdmission'])->name('create_admission')->middleware('permission:learners_enrollment.screening_test.admin.setup.create_admission');
                    Route::match(['get', 'post'], '/admissions/{fetch_type?}', [ScreeningTestController::class, 'getAllPaginatedAdmissions'])->name('get_all_paginated_admission');
                    Route::get('/admissions/status/{status_type}', [ScreeningTestController::class, 'getActiveAdmission'])->name('get_active_admission');

                    Route::put('/admissions/update/{admission_id}', [ScreeningTestController::class, 'editAdmission'])->name('update_admission')->middleware('permission:learners_enrollment.screening_test.admin.setup.update_admission');
                    Route::delete('/admissions/delete/{admission_id}', [ScreeningTestController::class, 'deleteAdmission'])->name('delete_admission')->middleware('permission:learners_enrollment.screening_test.admin.setup.delete_admission');
                    Route::post('/toggle_result_enablement', [ScreeningTestController::class, 'toggleResultResultEnablement'])->name('toggle_result_enablement')->middleware('permission:learners_enrollment.screening_test.admin.setup.update_admission');

                    Route::prefix('applicable_schools')->name('applicable_schools.')->group(function () {
                        Route::get('/{admission_id}', [ScreeningTestController::class, 'getAllApplicableSchools'])->name('all_schools');
                        Route::post('/enable', [ScreeningTestController::class, 'enableSchool'])->name('enable_schools')->middleware('permission:learners_enrollment.screening_test.admin.setup.applicable_schools.manage');
                        Route::post('/disable', [ScreeningTestController::class, 'disableSchool'])->name('disable_schools')->middleware('permission:learners_enrollment.screening_test.admin.setup.applicable_schools.manage');
                        Route::post('/set_cutoff_and_quota', [ScreeningTestController::class, 'setCutoffAndQuota'])->name('set_cutoff_and_quota')->middleware('permission:learners_enrollment.screening_test.admin.setup.applicable_schools.manage_cutoff_and_quota');
                    });
                });

                Route::prefix('process')->name('process.')->group(function () {

                    Route::get('/', [ScreeningTestController::class, 'processApplication'])->name('index'); //->middleware('permission:learners_enrollment.screening_test.admin.process.index');
                    Route::get('/applicable_schools/{admission_id}', [ScreeningTestController::class, 'applicableSchools'])->name('applicable_schools');
                    Route::post('/get_student', [ScreeningTestController::class, 'getStudent'])->name('get_student');
                    Route::post('/get_student_by_change', [ScreeningTestController::class, 'getStudentByChange'])->name('get_student_by_change');
                    Route::post('/print_student', [ScreeningTestController::class, 'printStudent'])->name('print_student');
                    Route::post('/download_csv', [ScreeningTestController::class, 'downloadCSV'])->name('downloadCSV');
                    Route::post('/download_csv_admitted_by_change', [ScreeningTestController::class, 'downloadCSVOfChage'])->name('downloadCSVOfChage');
                    Route::get('/admit_applicant/{admission_school_cut_off_id}', [ScreeningTestController::class, 'admitApplicant'])->name('admit_applicant');

                    //   ce_score_upload
                    Route::post('/download_ce_score_upload', [ScreeningTestController::class, 'download_ce_score_upload'])->name('download_ce_score_upload');
                    Route::post('/upload_ce_score_upload', [ScreeningTestController::class, 'upload_ce_score'])->name('upload_ce_score_upload');
                });

                Route::prefix('report')->name('report.')->group(function () {
                    Route::get('/', [ScreeningTestController::class, 'reportPage'])->name('index')->middleware('permission:learners_enrollment.screening_test.admin.report.index');
                });

                Route::prefix('manage')->name('manage.')->group(function () {
                    Route::get('/', [ScreeningTestController::class, 'manageApplicantPage'])->name('index')->withoutMiddleware('permission:learners_enrollment.screening_test.admin.manage.index');
                    Route::post('/reverse', [ScreeningTestController::class, 'reverseApplication'])->name('reverse')->withoutMiddleware('permission:learners_enrollment.screening_test.admin.manage.index');
                    Route::match(['get', 'post'], '/get_all_applicants', [ScreeningTestController::class, 'getAllApplicants'])->name('all_applicant');
                    Route::get('/get_analytics/{admission_id}', [ScreeningTestController::class, 'getAnalytics'])->name('get_analytics');

                    Route::prefix('applicants_outside_state')->name('applicants_outside_state.')->group(function () {
                        Route::match(['get', 'post'], '/get_all', [ScreeningTestController::class, 'getAllApplicantsOutsideState'])->name('get_all');
                        Route::put('/{applicant_id}/approve_form', [ScreeningTestController::class, 'approveApplicant'])->name('approve_form')->middleware('permission:learners_enrollment.screening_test.admin.applicants_outside_state.approve_form');
                        Route::get('/{applicant_id}/name_resemblance', [ScreeningTestController::class, 'getNameResemblance'])->name('get_name_resemblance');
                        Route::post('/{applicant_id}/merge', [ScreeningTestController::class, 'mergeStudent'])->name('merge_student');
                    });
                });
            });

            Route::prefix('client')->name('client.')->group(function () {
                Route::get('/', [ScreeningTestController::class, 'clientIndex'])->name('index')->withoutMiddleware('permission:learners_enrollment.screening_test.client.index');
                Route::post('/create', [ScreeningTestController::class, 'createApplication'])->name('create');
                Route::match(['get', 'post'], '/my_applications', [ScreeningTestController::class, 'getMyApplication'])->name('my_applicants');
                Route::get('/get_primary_six_learners/{learner_id}', [ScreeningTestController::class, 'getPrimaySixLearner'])->name('get_primary_six_learner');

                Route::prefix('form')->name('form.')->group(function () {
                    Route::get('/{applicant_id}', [ScreeningTestController::class, 'applicantionForm'])->name('index');
                    Route::get('/{applicant_id}/print', [ScreeningTestController::class, 'printScreeningFrom'])->name('print');
                    Route::get('/{applicant_id}/reverse_submission', [ScreeningTestController::class, 'reverseFormSubmission'])->name('reverse_submission');
                    Route::get('/{applicant_id}/print_admission_letter', [ScreeningTestController::class, 'printAdmissionLetter'])->name('print_admission_letter');
                    Route::post('/{admission_id}/schools', [ScreeningTestController::class, 'getFlagshipSchools'])->name('get_admission_schools');
                    Route::post('/{applicant_id}/complete', [ScreeningTestController::class, 'submitApplicationForm'])->name('submit');
                    Route::post('/{applicant_id}/change_school', [ScreeningTestController::class, 'changeSchool'])->name('change_school');
                });

                Route::prefix('payment')->name('payment.')->group(function () {
                    Route::get('/determine_pay/{applicant_id}', [ScreeningTestController::class, 'determinMyPayable'])->name('get_my_payables');
                    Route::post('/history/{applicant_id}', [ScreeningTestController::class, 'myPaymentHistory'])->name('get_my_pay_history');
                });
            });
        });
        // technicalscreeningtest
        Route::prefix('technical_screening_test')->name('technical_screening_test.')->group(function () {
            Route::match(['GET', 'POST'], '/get_duplicate_applicants_screenint_test', [TechnicalScreeningTestController::class, 'getDuplicateApplicantsforScreeningTest'])->name('get_duplicate_applicants_screenint_test');

            Route::prefix('admin')->name('admin.')->group(function () {
                Route::prefix('setup')->name('setup.')->group(function () {
                    Route::get('/', [TechnicalScreeningTestController::class, 'setup'])->name('index')->middleware('permission:learners_enrollment.technical_screening_test.admin.setup.index');
                    Route::post('/admissions/create', [TechnicalScreeningTestController::class, 'createAdmission'])->name('create_admission')->middleware('permission:learners_enrollment.technical_screening_test.admin.setup.create_admission');
                    Route::match(['get', 'post'], '/admissions/{fetch_type?}', [TechnicalScreeningTestController::class, 'getAllPaginatedAdmissions'])->name('get_all_paginated_admission');
                    Route::get('/admissions/status/{status_type}', [TechnicalScreeningTestController::class, 'getActiveAdmission'])->name('get_active_admission');

                    Route::put('/admissions/update/{admission_id}', [TechnicalScreeningTestController::class, 'editAdmission'])->name('update_admission')->middleware('permission:learners_enrollment.technical_screening_test.admin.setup.update_admission');
                    Route::delete('/admissions/delete/{admission_id}', [TechnicalScreeningTestController::class, 'deleteAdmission'])->name('delete_admission')->middleware('permission:learners_enrollment.technical_screening_test.admin.setup.delete_admission');
                    Route::post('/toggle_result_enablement', [TechnicalScreeningTestController::class, 'toggleResultResultEnablement'])->name('toggle_result_enablement')->middleware('permission:learners_enrollment.technical_screening_test.admin.setup.update_admission');

                    Route::prefix('applicable_schools')->name('applicable_schools.')->group(function () {
                        Route::get('/{admission_id}', [TechnicalScreeningTestController::class, 'getAllApplicableSchools'])->name('all_schools');
                        Route::post('/enable', [TechnicalScreeningTestController::class, 'enableSchool'])->name('enable_schools')->middleware('permission:learners_enrollment.technical_screening_test.admin.setup.applicable_schools.manage');
                        Route::post('/disable', [TechnicalScreeningTestController::class, 'disableSchool'])->name('disable_schools')->middleware('permission:learners_enrollment.technical_screening_test.admin.setup.applicable_schools.manage');
                        Route::post('/set_cutoff_and_quota', [TechnicalScreeningTestController::class, 'setCutoffAndQuota'])->name('set_cutoff_and_quota')->middleware('permission:learners_enrollment.technical_screening_test.admin.setup.applicable_schools.manage_cutoff_and_quota');
                    });
                });

                Route::prefix('process')->name('process.')->group(function () {

                    Route::get('/', [TechnicalScreeningTestController::class, 'processApplication'])->name('index')->middleware('permission:learners_enrollment.technical_screening_test.admin.process.index');
                    Route::get('/applicable_schools/{admission_id}', [TechnicalScreeningTestController::class, 'applicableSchools'])->name('applicable_schools');
                    Route::post('/get_student', [TechnicalScreeningTestController::class, 'getStudent'])->name('get_student');
                    Route::post('/get_student_by_change', [TechnicalScreeningTestController::class, 'getStudentByChange'])->name('get_student_by_change');
                    Route::post('/print_student', [TechnicalScreeningTestController::class, 'printStudent'])->name('print_student');
                    Route::post('/download_csv', [TechnicalScreeningTestController::class, 'downloadCSV'])->name('downloadCSV');
                    Route::post('/download_csv_admitted_by_change', [TechnicalScreeningTestController::class, 'downloadCSVOfChage'])->name('downloadCSVOfChage');
                    Route::get('/admit_applicant/{admission_school_cut_off_id}', [TechnicalScreeningTestController::class, 'admitApplicant'])->name('admit_applicant');
                    //   ce_score_upload
                    Route::post('/download_ce_score_upload', [TechnicalScreeningTestController::class, 'download_ce_score_upload'])->name('download_ce_score_upload');
                    Route::post('/upload_ce_score_upload', [TechnicalScreeningTestController::class, 'upload_ce_score'])->name('upload_ce_score_upload');
                });

                Route::prefix('report')->name('report.')->group(function () {
                    Route::get('/', [TechnicalScreeningTestController::class, 'reportPage'])->name('index')->middleware('permission:learners_enrollment.technical_screening_test.admin.report.index');
                });

                Route::prefix('manage')->name('manage.')->group(function () {
                    Route::get('/', [TechnicalScreeningTestController::class, 'manageApplicantPage'])->name('index')->withoutMiddleware('permission:learners_enrollment.technical_screening_test.admin.manage.index');
                    Route::post('/reverse', [TechnicalScreeningTestController::class, 'reverseApplication'])->name('reverse')->withoutMiddleware('permission:learners_enrollment.technical_screening_test.admin.manage.index');
                    Route::match(['get', 'post'], '/get_all_applicants', [TechnicalScreeningTestController::class, 'getAllApplicants'])->name('all_applicant');
                    Route::get('/get_analytics/{admission_id}', [TechnicalScreeningTestController::class, 'getAnalytics'])->name('get_analytics');

                    Route::prefix('applicants_outside_state')->name('applicants_outside_state.')->group(function () {
                        Route::match(['get', 'post'], '/get_all', [TechnicalScreeningTestController::class, 'getAllApplicantsOutsideState'])->name('get_all');
                        Route::put('/{applicant_id}/approve_form', [TechnicalScreeningTestController::class, 'approveApplicant'])->name('approve_form')->middleware('permission:learners_enrollment.technical_screening_test.admin.applicants_outside_state.approve_form');
                        Route::get('/{applicant_id}/name_resemblance', [TechnicalScreeningTestController::class, 'getNameResemblance'])->name('get_name_resemblance');
                        Route::post('/{applicant_id}/merge', [TechnicalScreeningTestController::class, 'mergeStudent'])->name('merge_student');
                    });
                });
            });
            Route::get('/get_all_subject', [TechnicalScreeningTestController::class, 'get_all_subject'])->name('get_all_subject');
            Route::post('/map_tech_school_to_subject', [TechnicalScreeningTestController::class, 'map_tech_school_to_subject'])->name('map_tech_school_to_subject');
            Route::post('/school_subject', [TechnicalScreeningTestController::class, 'school_subject'])->name('school_subject');


            Route::prefix('client')->name('client.')->group(function () {
                Route::get('/', [TechnicalScreeningTestController::class, 'clientIndex'])->name('index')->withoutMiddleware('permission:learners_enrollment.technical_screening_test.client.index');
                Route::post('/create', [TechnicalScreeningTestController::class, 'createApplication'])->name('create');
                Route::match(['get', 'post'], '/my_applications', [TechnicalScreeningTestController::class, 'getMyApplication'])->name('my_applicants');
                Route::get('/get_technical_learner/{learner_id}', [TechnicalScreeningTestController::class, 'getTechnicalLearner'])->name('get_technical_learner');

                Route::prefix('form')->name('form.')->group(function () {
                    Route::get('/{applicant_id}', [TechnicalScreeningTestController::class, 'applicantionForm'])->name('index');
                    Route::get('/{applicant_id}/print', [TechnicalScreeningTestController::class, 'printScreeningFrom'])->name('print');
                    Route::get('/{applicant_id}/reverse_submission', [TechnicalScreeningTestController::class, 'reverseFormSubmission'])->name('reverse_submission');
                    Route::get('/{applicant_id}/print_admission_letter', [TechnicalScreeningTestController::class, 'printAdmissionLetter'])->name('print_admission_letter');
                    Route::post('/{admission_id}/schools', [TechnicalScreeningTestController::class, 'getFlagshipSchools'])->name('get_admission_schools');
                    Route::post('/{applicant_id}/complete', [TechnicalScreeningTestController::class, 'submitApplicationForm'])->name('submit');
                    Route::post('/{applicant_id}/change_school', [TechnicalScreeningTestController::class, 'changeSchool'])->name('change_school');
                });

                Route::prefix('payment')->name('payment.')->group(function () {
                    Route::get('/determine_pay/{applicant_id}', [TechnicalScreeningTestController::class, 'determinMyPayable'])->name('get_my_payables');
                    Route::post('/history/{applicant_id}', [TechnicalScreeningTestController::class, 'myPaymentHistory'])->name('get_my_pay_history');
                });
            });
        });

        Route::prefix('bece')->name('bece.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
            Route::prefix('admin')->name('admin.')->group(function () {
                Route::prefix('analytics')->name('analytics.')->group(function () {
                    Route::get('/', [NewBeceController::class, 'analytics'])->name('analytics');
                    Route::post('/get_distribution', [NewBeceController::class, 'get_distribution'])->name('get_distribution');
                    Route::post('/school_distribution', [NewBeceController::class, 'get_school_distribution'])->name('get_school_distribution');
                });

                Route::prefix('setup')->name('setup.')->group(function () {
                    Route::get('/', [NewBeceController::class, 'setup'])->name('setup');
                    Route::match(['get', 'post'], '/admissions', [NewBeceController::class, 'getAllPaginatedAdmissions'])->name('get_all_paginated_admission');
                    Route::post('/admissions/create', [NewBeceController::class, 'createAdmission'])->name('create_admission');
                    Route::put('/admissions/update/{admission_id}', [NewBeceController::class, 'editAdmission'])->name('update_admission');
                    Route::put('/admissions/update-payment/{admission_id}', [NewBeceController::class, 'updateAdmissionPayment'])->name('update_admission_payment');
                    Route::delete('/admissions/delete/{admission_id}', [NewBeceController::class, 'deleteAdmission'])->name('delete_admission');

                    Route::prefix('applicable_schools')->name('applicable_schools.')->group(function () {
                        Route::match(['GET', 'POST'], '/{admission_id}', [NewBeceController::class, 'getAllApplicableSchools'])->name('all_schools');
                        Route::match(['GET', 'POST'], '/add_schools/{admission_id}', [NewBeceController::class, 'add_all_schools'])->name('add_schools');
                        Route::match(['GET', 'POST'], '/remove_schools/{admission_id}', [NewBeceController::class, 'remove_all_schools'])->name('remove_schools');
                    });

                    Route::prefix('result')->name('result.')->group(function () {
                        Route::get('/', [BeceResultPromotionController::class, 'resultSetup'])->name('index');
                        Route::get('/analysis', [BeceResultPromotionController::class, 'resultAnalysis'])->name('resultAnalysis');
                        Route::post('/getanalysis', [BeceResultPromotionController::class, 'getResultAnalysis'])->name('getResultAnalysis');
                        Route::post('/generateCsv', [BeceResultPromotionController::class, 'generateResultCSV'])->name('generateCSV');
                        Route::post('/get-promotion', [BeceResultPromotionController::class, 'getEditPromotion'])->name('get.promotion');
                        Route::post('/subject/searchSubject', [BeceResultPromotionController::class, 'searchsubject'])->name('subject.searchsubject');
                        Route::post('/edit-promotion', [BeceResultPromotionController::class, 'editPromotion'])->name('promotion.edit');
                        Route::post('/get-config', [BeceResultPromotionController::class, 'getPromotionConfig'])->name('promotion.config');
                        Route::get('/process-student-result/{admission_id}/{school_id}', [BeceResultPromotionController::class, 'ProcessStudentResult'])->name('ProcessStudentResult');

                        Route::prefix("grade")->name("grade.")->group(function () {
                            // Route::get('/', [BECEController::class, 'beceGrade'])->name('index');
                            Route::post('all_grade_result', [BECEController::class, 'allGradeResult'])->name('all');
                            Route::get('active_admission', [BECEController::class, 'activeAdmission'])->name('all_admission');
                            Route::post('create', [BECEController::class, 'createGrade'])->name('create');
                            Route::post('update', [BECEController::class, 'updateGrade'])->name('update');
                            Route::post('delete', [BECEController::class, 'deleteGradeResult'])->name('delete');
                            Route::post('manage_status', [BECEController::class, 'chageStatus'])->name('manage_status');
                        });
                    });

                    Route::prefix('catchment_area')->name('catchment_area.')->group(function () {
                        Route::post('/all-secondary', [LearnersEnrollmentPlacementController::class, 'all_secondary'])->name('all-secondary');
                        Route::get('/', [LearnersEnrollmentPlacementController::class, 'manageBeceCatchmentArea'])->name('index');
                        Route::get('/get-school_catchment/{school_id}', [LearnersEnrollmentPlacementController::class, 'get_school_catchment_area'])->name('get_school_catchment_area');
                        Route::post('/create', [LearnersEnrollmentPlacementController::class, 'setCatchmentAreaForBeceSchool'])->name('create');
                        Route::post('/set_quota', [LearnersEnrollmentPlacementController::class, 'setBecePlacementQuota'])->name('set_quota');
                        Route::match(['get', 'post'], '/get_all_school', [LearnersEnrollmentPlacementController::class, 'GetBecebSchoolsWithCatchmentArea'])->name('get_all_paginated_schools');
                        Route::match(['get', 'post'], '/get_all_secondary_school', [LearnersEnrollmentPlacementController::class, 'GetSecondarySchoolsWithCatchmentArea'])->name('get_all_paginated_sec_schools');
                    });
                });

                Route::prefix('broadsheet')->name('broadsheet.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
                    Route::get('/', [BECEController::class, 'broadsheet'])->name('index');
                    Route::post('fetch', [BECEController::class, 'fetch_bece_broad_sheet_data'])->name('fetch');
                    Route::post('export', [BECEController::class, 'export_broad_sheet_data'])->name('export');
                    Route::post('/update_student_bece_remark', [BECEController::class, 'update_student_bece_remark'])->name('update_student_bece_remark');
                });

                Route::prefix('summarysheet')->name('summarysheet.')->group(function () {
                    Route::get('/', [BeceSummarySheetController::class, 'summarysheet'])->name('index');
                    Route::post('fetch', [BeceSummarySheetController::class, 'fetch_summarysheet_data'])->name('fetch');
                    Route::prefix('download')->name('download.')->group(function () {
                        Route::post('/summary_excel', [BeceSummarySheetController::class, 'summary_excel'])->name('admission.admin.bece.summarysheet.download.summary_excel');
                    });
                });

                Route::prefix('report')->name('report.')->group(function () {
                    Route::prefix('registration')->name('registration.')->group(function () {
                        Route::get('/', [BeceReportController::class, 'index'])->name('index');
                        Route::post('/analytics', [BeceReportController::class, 'analytics'])->name('analytics');
                        Route::post('/school-data', [BeceReportController::class, 'schoolsData'])->name('schools_data');
                        Route::post('/view-students', [BeceReportController::class, 'getPaginatedBeceStudentPerSchool'])->name('view_students');
                    });
                });

                Route::prefix('placement')->name('placement.')->group(function () {
                    Route::get('/', [BeceApplicantPlacementController::class, 'index'])->name('index');
                    Route::post('/placement/{school_id}', [BeceApplicantPlacementController::class, 'placed_to'])->name('placed_to');
                    Route::post('/placement-from/{school_id}', [BeceApplicantPlacementController::class, 'from_placed'])->name('from_placed');
                    Route::post('/place/{school_id}', [BeceApplicantPlacementController::class, 'placeStudent'])->name('place_student');
                    Route::post('/place-to-class/{school_id}', [BeceApplicantPlacementController::class, 'placeStudentToClass'])->name('place_student_to_class');
                    Route::get('/get-school-classes/{programme_id}', [BeceApplicantPlacementController::class, 'getSchoolClasses'])->name('get_school_classes');
                });

                Route::prefix("certificate")->name("certificate.")->group(function () {
                    Route::get('/', [BeceCertificateController::class, 'index'])->name('index');
                    Route::get('/student_preview_bece_result/{learner_id}', [BECEController::class, 'student_preview_bece_result'])->name('student_preview_bece_result');
                    Route::match(['get', 'post'], '/get_schools', [BeceDossierController::class, 'get_schools'])->name('get_schools');
                    Route::match(['post', 'get'], '/paginated_students', [BeceDossierController::class, 'show'])->withoutMiddleware('restrict_private_school_admin')->name('paginated_students');
                    Route::get('/verify_dossier/{applicant_no}', [BECEController::class, 'verify_dossier'])->name('verify_dossier');
                    Route::get('/verify_certificate/{applicant_no}', [BECEController::class, 'verify_certificate'])->name('verify_certificate');
                    Route::get('/check_payment_status/{applicant_no}', [BeceDossierController::class, 'check_payment_status'])->name('check_payment_status');
                    Route::post('/create_transaction', [BeceDossierController::class, 'create_transaction'])->name('create_transaction');
                    Route::match(['get', 'post'], '/callback-autocredit', [BeceDossierController::class, 'callback_autocredit'])->name('callback_autocredit');
                    Route::get('/display_transaction_btn/{applicant_no}', [BeceDossierController::class, 'display_transaction_btn'])->name('display_transaction_btn');
                    Route::post('/fetch_transaction_history', [BeceDossierController::class, 'fetch_transaction_history'])->name('fetch_transaction_history');
                });

                Route::prefix('datacollection')->name('datacollection.')->group(function () {
                    Route::get('/', [BeceDataCollectionController::class, 'bece_result_index'])->name('bece_result_index')->middleware('ensure_user_has_permission:datacollection.admin.bece_result.index');
                    Route::get('/get_analytics/{sess_id?}', [BeceDataCollectionController::class, 'get_bece_result_analytics'])->name('get_bece_result_analytics');
                    Route::get('/get_bece_result_breakdown/{sess_id?}', [BeceDataCollectionController::class, 'get_bece_result_breakdown'])->name('get_bece_result_breakdown');
                    Route::get('/get_bece_result/{sess_id?}', [BeceDataCollectionController::class, 'get_bece_result'])->name('get_bece_result');
                    Route::get('/get_qualified_student/{sess_id?}', [BeceDataCollectionController::class, 'get_qualified_student'])->name('get_qualified_student');
                });
            });
            /*
            |----------------------------------------------------
            |   SCRIPT DISTRIBUTION ROUTE
            |----------------------------------------------------
            */
            Route::prefix('script_distribution')->name('script_distribution.')->group(function () {
                Route::prefix('admin')->name('admin.')->group(function () {
                    Route::get('/', [ScriptDistributionAdminController::class, 'index'])->name('index');

                    /*
                    |----------------------------------------------------
                    |   LGA SCRIPT DISTRIBUTION ROUTE
                    |----------------------------------------------------
                    */
                    Route::prefix('lga-mapping')->name('lga-mapping.')->group(function () {
                        Route::get('/', [LgaMappingController::class, 'index'])->name('index');
                        Route::post('/submit_lga_mapping', [LgaMappingController::class, 'submit_lga_mapping'])->name('submit_lga_mapping');
                        Route::post('/get_lgas', [LgaMappingController::class, 'get_lgas'])->name('get_lgas');
                        Route::get('/get_lgas_for_mapping', [LgaMappingController::class, 'get_lgas_for_mapping'])->name('get_lgas_for_mapping');
                    });
                    /*
                    |----------------------------------------------------
                    |  LGA SCHOOL SCRIPT DISTRIBUTION ROUTE
                    |----------------------------------------------------
                    */
                    Route::prefix('sch-mapping')->name('sch-mapping.')->group(function () {
                        Route::get('/', [SchMappingController::class, 'index'])->name('index');
                        Route::post('/get_mapped_lgas', [SchMappingController::class, 'get_mapped_lgas'])->name('get_mapped_lgas');
                        Route::post('/get_auth_zeo_schs', [SchMappingController::class, 'get_auth_zeo_schs'])->name('get_auth_zeo_schs');
                        Route::post('/get_schs', [SchMappingController::class, 'get_schs'])->name('get_schs');
                        Route::post('/insert_schs', [SchMappingController::class, 'insert_schs'])->name('insert_schs');
                        Route::post('/submit_sch_mapping', [SchMappingController::class, 'submit_sch_mapping'])->name('submit_sch_mapping');
                        Route::post('/prefill_selected_sch', [SchMappingController::class, 'prefill_selected_sch'])->name('prefill_selected_sch');
                    });
                    // });
                    /* A14002
                    |----------------------------------------------------
                    |  LGA SCHOOL SCRIPT DISTRIBUTION ROUTE
                    |----------------------------------------------------
                    */
                    Route::prefix('spa-mapping')->name('spa-mapping.')->group(function () {
                        Route::get('/', [SpaMappingController::class, 'index'])->name('index');
                        Route::post('/get_mapped_schs', [SpaMappingController::class, 'get_mapped_schs'])->name('get_mapped_schs');
                        Route::post('/get_auth_spa_sub', [SpaMappingController::class, 'get_auth_spa_sub'])->name('get_auth_spa_sub');
                        Route::post('/get_teachers', [SpaMappingController::class, 'get_teachers'])->name('get_teachers');
                        Route::post('/insert_subjects', [SpaMappingController::class, 'insert_subjects'])->name('insert_subjects');
                        Route::post('/submit_spa_mapping', [SpaMappingController::class, 'submit_spa_mapping'])->name('submit_spa_mapping');
                    });
                    /*
                    |----------------------------------------------------
                    |  Teacher SCHOOL SCRIPT DISTRIBUTION ROUTE
                    |----------------------------------------------------
                    */
                    Route::prefix('teacher-mapping')->name('teacher-mapping.')->group(function () {
                        Route::get('/', [TeacherMappingController::class, 'index'])->name('index');
                        Route::post('/get_allocated_schools', [TeacherMappingController::class, 'get_allocated_schools'])->name('get_allocated_schools');
                        Route::post('/get_allocated_subjects', [TeacherMappingController::class, 'get_allocated_subjects'])->name('get_allocated_subjects');
                        Route::post('/get_reg_sub_std', [TeacherMappingController::class, 'get_reg_bece_sub_std'])->name('get_reg_sub_std');
                        Route::post('/delete_score', [TeacherMappingController::class, 'delete_bece_score'])->name("delete_score");
                        Route::post('/add_score', [TeacherMappingController::class, 'add_bece_score'])->name("add_score");

                        Route::prefix('download')->name('download.')->group(function () {
                            Route::post('/bece_sample', [TeacherMappingController::class, 'download_bece_result_sample'])->name('bece_sample');
                        });
                        Route::prefix('upload')->name('upload.')->group(function () {
                            Route::post('/upload_result', [TeacherMappingController::class, 'upload_bece_result'])->name('upload_result');
                        });
                    });
                    /*
                    |----------------------------------------------------
                    |  LGA SCHOOL SCRIPT DISTRIBUTION ROUTE
                    |----------------------------------------------------
                    */
                    Route::prefix('report')->name('report.')->group(function () {
                        Route::get('/', [ReportController::class, 'index'])->name('index');
                        Route::post('/get_school_data', [ReportController::class, 'get_school_data'])->name('get_school_data');
                        Route::post('/clear_scores/{session_id}/{exam_type}/{sch_id}', [ReportController::class, 'clear_scores'])->name('clear_scores');
                        Route::post('/get_total_uploaded_std', [ReportController::class, 'get_total_uploaded_std'])->name('get_total_uploaded_std');
                        Route::post('/get_total_applicants', [ReportController::class, 'get_total_applicants'])->name('get_total_applicants');
                        Route::post('/get_student_list', [ReportController::class, 'get_student_list'])->name('get_student_list');
                        Route::post('/download_report_analysis', [ReportController::class, 'download_report_analysis'])->name('download_report_analysis');
                    });
                    /*
                    |----------------------------------------------------
                    |  Admission Bece Results Spread Script
                    |----------------------------------------------------
                    */
                    Route::prefix('script')->name('script.')->group(function () {
                        Route::get('/spread_admission_bece_results', [SpreadAdmissionBeceResultScriptController::class, 'spread_admission_bece_results'])->name('spread_admission_bece_results');
                        Route::get('/sum_obj_and_theory', [SpreadAdmissionBeceResultScriptController::class, 'sum_obj_and_theory'])->name('sum_obj_and_theory');
                        Route::get('/get_total_score', [SpreadAdmissionBeceResultScriptController::class, 'get_total_score'])->name('get_total_score');
                        Route::post('/reconcile_learner', [SpreadAdmissionBeceResultScriptController::class, 'reconcile_learner'])->name('reconcile_learner');
                    });
                    /*
                    |----------------------------------------------------
                    |   BECE DOSSIER  ROUTE
                    |----------------------------------------------------
                    */
                    Route::prefix('dossier')->name('dossier.')->group(function () {
                        Route::get('/dossier_fillter/{school_id}/{session_id}', [BeceDossierController::class, 'dossier_fillter'])->name('dossier_fillter');
                    });
                    Route::prefix('bece')->name('bece.')->group(function () {
                        Route::get('/certificate/{school_id}/{session_id}', [BeceDossierController::class, 'certificate_fillter'])->name('certificate');
                    });
                });
            });

            Route::prefix('client')->name('client.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
                Route::get('/', [NewBeceController::class, 'index'])->name('index')
                    // 'jss3_profile_completed',
                    // 'jss3_profile_completed',
                    ->middleware(['ensure_user_has_permission:admission.client.bece.index']);
                Route::match(['get', 'post'], '/getApplicants/{admission_id}/{school_id}', [NewBeceController::class, 'get_applicant'])->name('get_applicant');
                Route::match(['get', 'post'], '/get-qualified-applicants/{admission_id}/{school_id}', [NewBeceController::class, 'get_qualified_applicant'])->name('get_qualified_applicant');
                Route::get('/getApprovedStd/{admission_id}/{school_id}', [NewBeceController::class, 'get_approved_payment'])->name('get_approved_payment');
                Route::get('/getJss3StudentCount/{school_id}', [NewBeceController::class, 'get_Jss3_student_count'])->name('get_Jss3_student_count');
                Route::post('/getApplicantsForAdmin', [NewBeceController::class, 'get_applicant_for_admin'])->name('get_applicant_for_admin');
                Route::post('/uploadPassport', [NewBeceController::class, 'uploadPassport'])->name('uploadPassport');
                Route::get('/clearResult/{id}', [NewBeceController::class, 'clearResult'])->name('clearResult');

                Route::post('/getApplicantsAnalyticsForAdmin', [NewBeceController::class, 'get_applicant_analytics_for_admin'])->name('get_applicant_analytics_for_admin');
                Route::post('/edit', [BECEController::class, 'edit_bece'])->name('edit');
                Route::post('/import/{school_id}', [NewBeceController::class, 'import'])->name('import');
                Route::post('/remove/{bece_id}', [NewBeceController::class, 'remove'])->name('remove');
                Route::post('/payment/{payment_schedule_id}', [NewBeceController::class, 'make_payment_bece'])->name('payment');
                Route::post('/get_approved_student_payment_bece/{payment_schedule_id}', [NewBeceController::class, 'get_approved_student_payment_bece'])->name('payment_student_approve');
                Route::post('/callback/payment', [NewBeceController::class, 'callback'])->name('pay_callback');
                Route::get('/payment-history/{id}', [BECEController::class, 'history'])->name('pay_history');
                Route::get('/school-payment-history', [NewBeceController::class, 'school_history'])->name('school_pay_history');
                Route::post('/form/complete', [BECEController::class, 'complete'])->name('form.complete');
                Route::post('/multiple', [BECEController::class, 'downloadCsv'])->name('downloadCsv');
                Route::post('/form/applicant_details', [BECEController::class, 'get_bece_form_applicant_details'])->name('get_bece_form_applicant_details');
                Route::post('/downloadTemplate', [NewBeceController::class, 'download_bece_result_template'])->name('downloadTemplate');
                Route::post('/downloadAttendanceTemplate', [NewBeceController::class, 'download_bece_attendance_template'])->name('downloadAttendanceTemplate');
                Route::post('/uploadStudent', [BECEController::class, 'upload_multiple_student'])->name('upload-multiple-student');
                Route::post('/uploadTemplate', [NewBeceController::class, 'upload_bece_result'])->name('uploadTemplate');
                Route::get('/school_curriculum_subject/{school_id}', [NewBeceController::class, 'school_curriculum_subject'])->name('school_curriculum_subject');
                Route::get('/generateBeceCode/{admission_id}/{school_id}', [NewBeceController::class, 'generateBeceCode'])->name('generate_bece_code');
                Route::get('/printform', [BECEController::class, 'printform'])->name('printform');
                Route::get('/form/{applicant_id}', [BECEController::class, 'form'])->name('form_index');
                Route::post('/history/fetch/{user_id}', [BECEController::class, 'fetch_bece_payment_history'])->name('fetch_bece_payment_history');
                Route::post('/history/fetch-school/{school_id}', [NewBeceController::class, 'fetch_bece_school_payment_history'])->name('fetch_bece_school_payment_history');
                Route::post('/history/fetch-school-students/{school_id}/{batch_id}', [NewBeceController::class, 'fetch_bece_school_payment_history_students'])->name('fetch_bece_school_payment_history_students');
                Route::get('/receipt/{batch_id}', [BECEController::class, 'beceReceiptNew'])->name('receipt');

                Route::prefix("pos-verify")->name("pos-verify.")->group(function () {
                    Route::get('/', [PosTransactionVerificationController::class, 'index'])->name('index');
                    Route::post('/verify', [PosTransactionVerificationController::class, 'store'])->name("verify");
                    Route::post('/paginated', [PosTransactionVerificationController::class, 'get_paginated_pos_verification'])->name("paginated");
                    Route::post('/decline', [PosTransactionVerificationController::class, 'declineTransaction'])->name("decline");
                    Route::post('/approve', [PosTransactionVerificationController::class, 'approveTransaction'])->name("approve");
                });

                Route::prefix("view_dossier")->name("view_dossier.")->group(function () {
                    Route::get('/my_bece_result', [BECEController::class, 'my_bece_result'])->name('my_result');
                    Route::get('/student_preview_bece_result/{learner_id}', [BECEController::class, 'student_preview_bece_result'])->name('student_preview_bece_result');
                    Route::get('/', [BeceDossierController::class, 'index'])->name('index');
                    Route::match(['get', 'post'], '/get_schools', [BeceDossierController::class, 'get_schools'])->name('get_schools');
                    Route::match(['post', 'get'], '/paginated_students', [BeceDossierController::class, 'show'])->withoutMiddleware('restrict_private_school_admin')->name('paginated_students');
                    Route::get('/verify_dossier/{applicant_no}', [BECEController::class, 'verify_dossier'])->name('verify_dossier');
                    Route::get('/verify_certificate/{admission_id}/{school_id}/{applicant_no?}', [BECEController::class, 'verify_certificate'])->name('verify_certificate');
                    Route::get('/check_payment_status/{applicant_no}', [BeceDossierController::class, 'check_payment_status'])->name('check_payment_status');
                    Route::post('/create_transaction', [BeceDossierController::class, 'create_transaction'])->name('create_transaction');
                    Route::match(['get', 'post'], '/callback-autocredit', [BeceDossierController::class, 'callback_autocredit'])->name('callback_autocredit');
                    Route::get('/display_transaction_btn/{applicant_no}', [BeceDossierController::class, 'display_transaction_btn'])->name('display_transaction_btn');
                    Route::post('/fetch_transaction_history', [BeceDossierController::class, 'fetch_transaction_history'])->name('fetch_transaction_history');
                });
            });
        });
		Route::prefix('neco')->name('neco.')->group(function () {
			Route::prefix('client')->name('client.')->group(function () {
				Route::get('/', [NecoController::class, 'index'])->name('index');
				Route::get('/all-sss3-students', [NecoController::class, 'getAllSS3Students'])->name('all_sss3_students');
				Route::post('/save-studennts', [NecoController::class, 'saveStudents'])->name('save-students');
				Route::get('/neco-students', [NecoController::class, 'getRegisteredNecoStudents'])->name('neco_students');
				Route::post('/delete-student/{id}', [NecoController::class, 'deleteStudent'])->name('delete_student');

			});
		});

        Route::get('/get_schedule/{session_id?}', [PaymentScheduleController::class, 'get_schedule'])->name('get_schedule');
    });

    //Reword of the CTO please DO NOT ALTER IT
    Route::prefix('unified_exams')->name('unified_exams.')->group(function () {
        Route::prefix('bece')->name('bece.')->group(function () {
            Route::prefix('admin')->name('admin.')->group(function () {
                Route::prefix('setup')->name('setup.')->group(function () {});

                Route::prefix('report')->name('report.')->group(function () {});
            });
        });
    });


    Route::prefix('revenue_manager')->name('revenue_manager.')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::prefix('report')->name('report.')->group(function () {
                Route::get('/', [RevenueManagerController::class, 'reportIndex'])->name('index');
                Route::match(['get', 'post'], '/transactions', [RevenueManagerController::class, 'getAllTransactions'])->name('get_all_transaction');
                Route::match(['GET', 'POST'], '/today', [RevenueManagerController::class, 'today_transactions'])->name('today');
                Route::match(['GET', 'POST'], '/this_week', [RevenueManagerController::class, 'this_week_transactions'])->name('this_week');
                Route::match(['GET', 'POST'], '/this_month', [RevenueManagerController::class, 'this_month_transactions'])->name('this_month');
                Route::match(['GET', 'POST'], '/this_year', [RevenueManagerController::class, 'this_year_transactions'])->name('this_year');
                Route::match(['get', 'post'], '/revenue', [RevenueManagerController::class, 'revenueReport'])->name('revenue_report');
                Route::match(['get', 'post'], '/payhead', [RevenueManagerController::class, 'paymentHeadReport'])->name('payhead_report');
            });
        });

        Route::prefix('setup')->name('setup.')->group(function () {
            Route::get('/', [RevenueManagerController::class, 'setup'])->name('setup');
            /*
                |----------------------------------------------------
                |   GATEWAY SETUP ROUTE
                |----------------------------------------------------
                */
            Route::prefix('/gateway')->name('gateway.')->group(function () {
                Route::get('/', [PaymentGatewayController::class, 'index'])->name('index');
                Route::get('/get', [PaymentGatewayController::class, 'all_gateways'])->name('get');
                Route::post('/', [PaymentGatewayController::class, 'create_gateways'])->name('create');
                Route::post('/{payment_gateway_id}', [PaymentGatewayController::class, 'update_gateways'])->name('update');
            });

            /*
                |----------------------------------------------------
                |   REVENUE HEAD SETUP ROUTE
                |----------------------------------------------------
                */
            Route::prefix('/revenue')->name('revenue.')->group(function () {
                Route::get('/', [PaymentRevenueController::class, 'index'])->name('index');
                Route::get('/get', [PaymentRevenueController::class, 'all_revenues'])->name('get');
                Route::post('/', [PaymentRevenueController::class, 'create_revenues'])->name('create');
                Route::post('/{payment_revenue_id}', [PaymentRevenueController::class, 'update_revenues'])->name('update');
            });
            /*
                |----------------------------------------------------
                |   PAYMENT NAME SETUP ROUTE
                |----------------------------------------------------
                */
            Route::prefix('/payment_name')->name('payment_name.')->group(function () {
                Route::get('/', [PaymentNameController::class, 'index'])->name('index');
                Route::get('/get', [PaymentNameController::class, 'all_payment_name'])->name('get');
                Route::post('/analytics', [PaymentNameController::class, 'analytics'])->name('analytics');
                Route::post('/', [PaymentNameController::class, 'create_payment_name'])->name('create');
                Route::post('/{payment_name_id}', [PaymentNameController::class, 'update_payment_name'])->name('update');
            });

            /*
            |----------------------------------------------------
            |   PAYMENT NAME SETUP ROUTE
            |----------------------------------------------------
            */
            Route::prefix('/payment_schedule')->name('payment_schedule.')->group(function () {
                Route::get('/', [PaymentScheduleController::class, 'index'])->name('index');
                Route::get('/get', [PaymentScheduleController::class, 'all_payment_schedule'])->name('get');
                Route::post('/payment-schedule/toggle-status/{id}', [PaymentScheduleController::class, 'toggleStatus'])->name('toggle_status');
                Route::post('/create', [PaymentScheduleController::class, 'create_payment_schedule'])->name('create');
                Route::post('/{payment_schedule_id}', [PaymentScheduleController::class, 'update_payment_schedule'])->name('update');
            });
        });

        Route::prefix('client')->name('client.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
            Route::match(['get', 'post'], '/', [MakePaymentController::class, 'initiate'])->name('initiate');
            Route::match(['get', 'post'], '/call_back', [MakePaymentController::class, 'callbackResponse'])->name('callback');
            Route::match(['get', 'post'], '/call_back_for_bulk_payment', [MakePaymentController::class, 'callbackForBulkPayment'])->name('call_back_for_bulk_payment');
        });
    });
    Route::prefix('lin_manager')->name('lin_manager.')->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::match(['get', 'post'], '/', [LinManagerController::class, 'index'])->name('index'); //->middleware('permission:lin_manager.admin');
            Route::post('/analytics', [LinManagerController::class, 'analytics'])->name('analytics');
            Route::post('/getschools', [LinManagerController::class, 'getSchools'])->name('getschools');
            Route::post('/getstudents', [LinManagerController::class, 'getStudents'])->name('getstudents');
            Route::post('/getanastudents', [LinManagerController::class, 'getAnaStudents'])->name('getanastudents');
            Route::post('/approve/{school_code}', [LinManagerController::class, 'approve'])->name('approve');
            Route::post('/reject_all/{school_code}', [LinManagerController::class, 'rejectAll'])->name('reject_all');
            Route::get('/get_name_resemblance/{student_id}', [LinManagerController::class, 'getNameResemblanceStudent'])->name('get_name_resemblance');
            Route::post('/get_name_resemblance_request', [LinManagerController::class, 'getNameResemblanceStudentRequest'])->name('getNameResemblanceStudentRequest');

            Route::post('/verify/{student_id}', [LinManagerController::class, 'verify'])->name('verify');
            Route::post('/approve_duplicate/{student_id}', [LinManagerController::class, 'approveduplicate'])->name('approve_duplicate');
            Route::post('/reject/{id}', [LinManagerController::class, 'reject'])->name('reject_lin');
            Route::post('/{student_id}/merge', [LinManagerController::class, 'mergeStudent'])->name('merge_student');
            Route::prefix('generate_lin')->name('generate_lin.')->group(function () {
                Route::post('/getschools', [LinManagerController::class, 'getVerifedSchools'])->name('getschools');
                Route::post('/analytics', [LinManagerController::class, 'adminanalytics'])->name('analytics');
                Route::match(['get', 'post'], '/', [LinManagerController::class, 'generate'])->middleware('permission:lin_manager.admin.generate')->name('index');
                Route::post('/getstudents', [LinManagerController::class, 'getVerifiedStudents'])->name('getstudents');
                Route::post('/generatelin/{school_code}', [LinManagerController::class, 'generatelin'])->name('generate_lin');
            });
        });
        // ->withoutMiddleware('restrict_private_school_admin')
        Route::prefix('client')->withoutMiddleware('restrict_private_school_admin')->name('client.')->group(function () {
            Route::get('/', [LinManagerController::class, 'client'])->name('index'); //->middleware('permission:lin_manager.client.request_lin');
            Route::get('/get_sch_class/{sch_code}', [LinManagerController::class, 'get_sch_class'])->name('get_sch_class');
            Route::post('/create_student', [LinManagerController::class, 'create_student'])->name('create_student');
            Route::post('/edit_student', [LinManagerController::class, 'edit_student'])->name('edit_student');
            Route::post('/get_all_students_requests', [LinManagerController::class, 'getAllStudentsRequests'])->name('get_all_students_requests');
            Route::post('/request_lin', [LinManagerController::class, 'requestLin'])->name('request_lin');
            Route::post('/request_lin_status', [LinManagerController::class, 'request_lin_status'])->name('request_lin_status');
            Route::post('/verify_phone', [LinManagerController::class, 'verify_phone'])->name('verify_phone');
        });
    });
    Route::prefix('ogun_teach')->name('ogun_teach.')->withoutMiddleware('restrict_private_school_admin')->group(function () {
        Route::get('/get-batch', [OgunTeachController::class, 'getBatch'])->name('get-batch');
        Route::get('/teach', [OgunTeachController::class, 'teach'])->name('teach');
        Route::post('/school_get', [OgunTeachController::class, 'school_get'])->name('school_get');
        Route::post('/teacher_apply', [OgunTeachController::class, 'teach'])->name('teacher_apply');
        Route::post('/update-data', [OgunTeachController::class, 'updateData'])->name('update_data');
        Route::post('/complete-profile', [OgunTeachController::class, 'completeProfile'])->name('complete_profile');
        Route::post('/get-subjects', [OgunTeachController::class, 'fetchSubjects'])->name('fetch');
        Route::post('/add-qualification', [OgunTeachController::class, 'addQualification'])->name('add-qualification');
        Route::post('/edit-qualification/{id}', [OgunTeachController::class, 'editQualification'])->name('edit-qualification');
        Route::get('/get-qualification', [OgunTeachController::class, 'getQualification'])->name('get-qualification');
        Route::post('/delete-qualification/{id}', [OgunTeachController::class, 'deleteQualification'])->name('delete-qualification');
        Route::get('/get-teach-qualification', [OgunTeachController::class, 'getTeachQualification'])->name('get-teach-qualification');
        Route::get('/printform', [OgunTeachController::class, 'printform'])->name('printform');
        Route::get('/printslip', [OgunTeachController::class, 'printslip'])->name('printslip');
        Route::get('/get-score-info', [OgunTeachController::class, 'getScoreInfo'])->name('getScoreInfo');
        Route::post('/get_form_user_details', [OgunTeachController::class, 'get_form_user_details'])->name('get_form_user_details');
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::prefix('setup')->name('setup.')->group(function () {
                Route::get('/', [OgunTeachController::class, 'Setup'])->name('index');
                Route::post('/create-setup', [OgunTeachController::class, 'CreateBatch'])->name('create-setup');
                Route::post('/edit-setup/{id}', [OgunTeachController::class, 'UpdateBatch'])->name('edit-setup');
                Route::post('/get-setup', [OgunTeachController::class, 'GetSetup'])->name('get-setup');
            });


            Route::post('/update-data', [OgunTeachController::class, 'adminPpdateData'])->name('update_data');
            Route::post('/get-qualification', [OgunTeachController::class, 'getQualificationForUser'])->name('get-qualification');
            Route::post('/add-qualification', [OgunTeachController::class, 'AdminAddQualification'])->name('add-qualification');
            Route::get('/', [OgunTeachController::class, 'admin'])->name('index');
            Route::post('/analytics', [OgunTeachController::class, 'analytics'])->name('analytics');
            Route::post('/all-applicants', [OgunTeachController::class, 'allApplicants'])->name('all_applicants');
            Route::post('/reverse-application/{id}', [OgunTeachController::class, 'reverseApplication'])->name('reverse-application');
            Route::post('/reset-password/{id}', [OgunTeachController::class, 'resetPassword'])->name('reset-password');
            Route::post('/enroll-teacher', [OgunTeachController::class, 'enrolTeacher'])->name('enrol_teacher');
            Route::post('/generate-ogtnumber/{id}', [OgunTeachController::class, 'generateOgunTeachNumber'])->name('generate-ogtnumber');
            Route::prefix('centre')->name('centre.')->group(function () {
                Route::get('/', [OgunTeachController::class, 'centre'])->name('teach');
                Route::post('/get-centre', [OgunTeachController::class, 'allCentre'])->name('all_centre');
                Route::post('/create-centre', [OgunTeachController::class, 'CreateCentre'])->name('create_centre');
                Route::post('/update-centre/{centre_id}', [OgunTeachController::class, 'UpdateCentre'])->name('update_centre');
                Route::delete('/delete-centre/{centre_id}', [OgunTeachController::class, 'DeleteCentre'])->name('delete_centre');
                Route::get('/download_teach_attendance/{centre_id}', [OgunTeachController::class, 'downloadTeachAttendance'])->name('download_teach_attendance');
            });
        });
        Route::prefix('centre')->name('centre.')->group(function () {
            Route::get('/', [OgunTeachController::class, 'centre'])->name('centre')->middleware(['permission:ogun_teach.centre.centre', 'ogunteach']);
            Route::get('/get-centre/{lga_id?}', [OgunTeachController::class, 'getCentre'])->name('get_centre');
            Route::post('/update-centre', [OgunTeachController::class, 'updateCentreQuota'])->name('update_centre_quota');
            Route::post('/check-quota/{centre_id}', [OgunTeachController::class, 'checkQuota'])->name('check_quota');
        });
    });

    Route::prefix('ogsq')->name('ogsq.')->group(function () {
        Route::prefix('skill_area')->name('skill_area.')->group(function () {
            Route::get('/', [SkillAquisitionController::class, 'index'])->name('index');
            Route::post('/create_skill_area', [SkillAquisitionController::class, 'create_skill_area'])->name('create_skill_area');
            Route::post('/fetch_skill_area', [SkillAquisitionController::class, 'fetch_skill_area'])->name('fetch_skill_area');
            Route::post('/update_skill_area', [SkillAquisitionController::class, 'update_skill_area'])->name('update_skill_area');
            Route::post('/skill_analytic', [SkillAquisitionController::class, 'skill_analytic'])->name('skill_analytic');

            Route::prefix('payment')->name('payment.')->group(function () {
                Route::put('/set_payment/{skill_area_id}', [SkillAquisitionController::class, 'set_payment'])->name('set_payment');
            });
        });

        Route::prefix('training_center')->name('training_center.')->group(function () {
            Route::get('/', [TrainingCenterController::class, 'index'])->name('index');
            Route::post('/fetch_train_center', [TrainingCenterController::class, 'fetch_train_center'])->name('fetch_train_center');
            Route::post('/fetch_train_center_analytic', [TrainingCenterController::class, 'fetch_train_center_analytic'])->name('fetch_train_center_analytic');
            Route::put('/update-train-center/{id}', [TrainingCenterController::class, 'update_train_center'])->name('update_train_center');
            Route::put('/process-application/{id}', [TrainingCenterController::class, 'process_application'])->name('process_application');

            Route::prefix('client')->name('client.')->group(function () {
                Route::get('/', [TrainingCenterController::class, 'clientIndex'])->name('clientIndex');
                Route::get('/certificate', [TrainingCenterController::class, 'certificate'])->name('certificate');
                Route::get('/coordinator-qualifications', [TrainingCenterController::class, 'coordinator_organization_skill_area'])->name('coordinator_organization_skill_area');
                Route::get('/skill_area_qualification/{skill_area_id}', [TrainingCenterController::class, 'coordinator_organization_skill_area_qualification'])->name('coordinator_organization_skill_area_qualification');
                Route::post('/check_existing_student', [TrainingCenterController::class, 'check_existing_student'])->name('check_existing_student');
                Route::post('/check_existing_student_with_mail', [TrainingCenterController::class, 'check_existing_student_with_mail'])->name('check_existing_student_with_mail');
                Route::post('/register_student_for_cert', [TrainingCenterController::class, 'register_student_for_cert'])->name('register_student_for_cert');
                Route::post('/fetch_student_cert_request_by_batch', [TrainingCenterController::class, 'fetch_student_cert_request_by_batch'])->name('fetch_student_cert_request_by_batch');
                Route::post('/fetch_student_cert_request_by_skill_area', [TrainingCenterController::class, 'fetch_student_cert_request_by_skill_area'])->name('fetch_student_cert_request_by_skill_area');
                Route::get('/get_batch_list/{batch_no}/{type}', [TrainingCenterController::class, 'get_batch_list'])->name('get_batch_list');
                Route::get('/get_qualification_list/{skill_area_id}/{type}', [TrainingCenterController::class, 'get_qualification_list'])->name('get_qualification_list');
                Route::post('/analytic', [TrainingCenterController::class, 'analytic'])->name('analytic');
                Route::post('/create_transaction', [TrainingCenterController::class, 'create_transaction'])->name('create_transaction');
                Route::post('/redirect', [TrainingCenterController::class, 'redirect'])->name('redirect');
                Route::get('/pay_history', [TrainingCenterController::class, 'pay_history'])->name('pay_history');
            });

            Route::prefix('admin')->name('admin.')->group(function () {
                Route::prefix('certificate')->name('certificate.')->group(function () {
                    Route::get('/', [TrainingCenterController::class, 'adminCertificateIndex'])->name('adminCertificateIndex');
                    Route::post('/fetch_certificate_by_org', [TrainingCenterController::class, 'fetch_certificate_by_org'])->name('fetch_certificate_by_org');
                    Route::post('/fetch_certificate_in_all_org_together', [TrainingCenterController::class, 'fetch_certificate_in_all_org_together'])->name('fetch_certificate_in_all_org_together');
                    Route::post('/fetch_certificate_by_batch', [TrainingCenterController::class, 'fetch_certificate_by_batch'])->name('fetch_certificate_by_batch');
                    Route::post('/treat_status', [TrainingCenterController::class, 'treat_status'])->name('treat_status');
                    Route::post('/treat_all', [TrainingCenterController::class, 'treat_all'])->name('treat_all');
                    Route::post('/admin_cert_analytic', [TrainingCenterController::class, 'admin_cert_analytic'])->name('admin_cert_analytic');
                });

                Route::prefix('dashboard')->name('dashboard.')->group(function () {
                    Route::get('/', [TrainingCenterController::class, 'dashboard'])->name('index');
                    Route::post('/top_train_center_by_certification_obtained', [TrainingCenterController::class, 'top_train_center_by_certification_obtained'])->name('top_train_center_by_certification_obtained');
                    Route::post('/top_Qualification_by_certification_obtained', [TrainingCenterController::class, 'top_Qualification_by_certification_obtained'])->name('top_Qualification_by_certification_obtained');
                    Route::post('/admin_dashboard_analytic_overview', [TrainingCenterController::class, 'admin_dashboard_analytic_overview'])->name('admin_dashboard_analytic_overview');
                    Route::post('/train_center_by_distribution', [TrainingCenterController::class, 'train_center_by_distribution'])->name('train_center_by_distribution');
                    Route::post('/skill_area_distribution', [TrainingCenterController::class, 'skill_area_distribution'])->name('skill_area_distribution');
                });
            });
        });
    });

    Route::prefix('ame')->name('ame.')->group(function () {
        Route::get('/', [AgencyForMassEducationController::class, 'index'])->name('dashboard.index');

		Route::get('/programme', [AgencyForMassEducationController::class, 'programme'])->name('programme.index');
		Route::get('/programmes-by-type', [AgencyForMassEducationController::class, 'getProgrammesByCenterType'])->name('programmes_by_center_type');
		Route::get('/programme-analytics/{center_type_id}', [AgencyForMassEducationController::class, 'ameProgrammeAnalytics'])->name('programme_analytics');
		// Route::get('/ame-programme', [AgencyForMassEducationController::class, 'ameProgramme'])->name('ame_programme');
		Route::post('/save-ame-programme', [AgencyForMassEducationController::class, 'saveAmeProgramme'])->name('save_ame_programme');
		Route::post('/update-ame-programme/{id}', [AgencyForMassEducationController::class, 'updateAmeProgramme'])->name('update_ame_programme');
		Route::post('/delete-ame-programme/{id}', [AgencyForMassEducationController::class, 'deleteAmeProgramme'])->name('delete_ame_programme');
		Route::get('/curriculum', [AgencyForMassEducationController::class, 'curriculum'])->name('curriculum.index');
		Route::get('/subjects', [AgencyForMassEducationController::class, 'getSubjects'])->name('ame.subjects');
		Route::get('/programmes', [AgencyForMassEducationController::class, 'ameProgrammes'])->name('programmes');
		Route::get('/programme-subjects/{programmeId}', [AgencyForMassEducationController::class, 'getProgrammeSubjects'])->name('programme_subjects');
		Route::post('/programme-subjects', [AgencyForMassEducationController::class, 'attachSubjectToProgramme'])->name('attach_subject');
		Route::put('/programme-subjects/{id}', [AgencyForMassEducationController::class, 'updateProgrammeSubject'])->name('update_programme_subject');
		Route::delete('/programme-subjects/{id}', [AgencyForMassEducationController::class, 'detachSubjectFromProgramme'])->name('detach_subject');
		Route::get('/subjects', [AgencyForMassEducationController::class, 'getSubjects'])->name('subjects');
		Route::post('/create-subjects', [AgencyForMassEducationController::class, 'createSubject'])->name('create_subject');
		Route::get('/center', [AgencyForMassEducationController::class, 'center'])->name('center');
		Route::put('/subjects/{id}', [AgencyForMassEducationController::class, 'updateSubject'])->name('update_subject');
		Route::get('/centers/{id}', [AgencyForMassEducationController::class, 'getCenter'])->name('get_center');
		Route::get('/curriculum-analytics', [AgencyForMassEducationController::class, 'curriculumAnalytics'])->name('curriculum_analytics');
		Route::get('/facilitator-overview', [AgencyForMassEducationController::class, 'getFacilitatorByLga'])->name('facilitator_overview');
		Route::get('/student-overview', [AgencyForMassEducationController::class, 'getStudentByLga'])->name('student_overview');
		Route::get('/center-student-overview', [AgencyForMassEducationController::class, 'centerWithStudents'])->name('center_student_overview');
		Route::get('/center-distribution', [AgencyForMassEducationController::class, 'getCenterDistribution'])->name('center_distribution');


        Route::prefix('/center')->name('center.')->group(function () {
            Route::get('/', [AgencyForMassEducationController::class, 'centerIndex'])->name('index');
            Route::post('/create-centers', [AgencyForMassEducationController::class, 'createCenters'])->name('create_centers');
            Route::get('/get-center_types', [AgencyForMassEducationController::class, 'getCenterTypes'])->name('get_center_types');
            Route::post('/get_all-centers', [AgencyForMassEducationController::class, 'getAllCenters'])->name('get_all_centers');
            Route::post('/edit-center/{center_id}', [AgencyForMassEducationController::class, 'editCenter'])->name('edit_center');
            Route::get('/get-analytics', [AgencyForMassEducationController::class, 'getAnalytics'])->name('get_analytics');
            Route::get('/get-centers', [AgencyForMassEducationController::class, 'getCentersByType'])->name('get_centers_by_centerTypes');
        });

        // Route::get('/programme', [AgencyForMassEducationController::class, 'programme'])->name('programme');
        // Route::get('/curriculum', [AgencyForMassEducationController::class, 'curriculum'])->name('curriculum');
        // Route::get('/center', [AgencyForMassEducationController::class, 'center'])->name('center');
        // Route::get('/profile', [AgencyForMassEducationController::class, 'profile'])->name('profile');

        Route::prefix('/profile')->name('profile.')->group(function () {
            Route::get('/student', [AgencyForMassEducationController::class, 'student'])->name('student.index');
            Route::get('/facilitator', [AgencyForMassEducationController::class, 'facilitator'])->name('facilitator.index');
            Route::post('/add-facilitator', [AgencyForMassEducationController::class, 'addFacilitator'])->name('add_facilitator');
            Route::get('/get-facilitators', [AgencyForMassEducationController::class, 'getFacilitators'])->name('get_facilitators_by_centerType');
            Route::post('/facilitators/update', [AgencyForMassEducationController::class, 'updateFacilitator'])->name('update_facilitator');
            Route::post('/add-student', [AgencyForMassEducationController::class, 'addStudent'])->name('add_student');
            Route::get('/get-students', [AgencyForMassEducationController::class, 'getStudents'])->name('get_students_by_centerType');
            Route::post('/students/update', [AgencyForMassEducationController::class, 'updateStudent'])->name('update_student');
            // Route::get('/programmes-by-type', [AgencyForMassEducationController::class, 'getProgrammesByCenterType'])->name('programmes_by_center_type');
            Route::get('/levels-by-program', [AgencyForMassEducationController::class, 'getLevelsByProgramme'])->name('levels_by_program');
            Route::post('/profile/toggle-student-status', [AgencyForMassEducationController::class, 'toggleStudentStatus'])->name('toggle_student_status');
            Route::post('/profile/toggle-facilitator-status', [AgencyForMassEducationController::class, 'toggleFacilitatorStatus'])->name('toggle_facilitator_status');
            Route::get('/analytics/facilitators', [AgencyForMassEducationController::class, 'getFacilitatorAnalytics'])->name('get_facilitator_analytics');
            Route::get('/analytics/students', [AgencyForMassEducationController::class, 'getStudentAnalytics'])->name('get_student_analytics');
			Route::post('/promote-student', [AgencyForMassEducationController::class, 'promoteStudent'])->name('promote_student');
			Route::post('/graduate-student', [AgencyForMassEducationController::class, 'graduateStudent'])->name('graduate_student');

        });
        Route::prefix('/analytics')->name('analytics.')->group(function () {
            Route::prefix('/overview')->name('overview.')->group(function () {
                Route::post('/state_reg_center_analytic', [AgencyForMassEducationController::class, 'stateRegCenterAnalytic'])->name('state_reg_center_analytic');
                Route::post('/enrollment_completion_analytic', [AgencyForMassEducationController::class, 'enrollmentCompletionRateCenterAnalytic'])->name('enrollment_completion_analytic');
            });
            Route::prefix('/distribution_analysis')->name('distribution_analysis.')->group(function () {
                Route::post('/facilitator_chart_data', [AgencyForMassEducationController::class, 'centerFacilitatorChartData'])->name('facilitator_chart_data');
                Route::post('/center_chart_data', [AgencyForMassEducationController::class, 'stateRegCenterChartData'])->name('center_chart_data');
                Route::post('/overview', [AgencyForMassEducationController::class, 'analysisOverview'])->name('overview');
            });
        });
    });
});


Route::prefix('ogun_teach')->name('ogun_teach.')->group(function () {
    Route::get('/', [OgunTeachController::class, 'login'])->name('login');
    Route::get('/forgot-password', [OgunTeachController::class, 'forgot_password'])->name('forgot_password');
    Route::get('/register', [OgunTeachController::class, 'index'])->name('index');
    Route::post('/register-user', [OgunTeachController::class, 'RegisterProspectiveTeacher'])->name('register-prospective-teacher');
    Route::get('/forgot-ognumber', [OgunTeachController::class, 'forgotOgNumber'])->name('forgot_ognumber');
    Route::post('/get-ognumber', [OgunTeachController::class, 'getOgNumber'])->name('get_ognumber');
    Route::post('/get-email', [OgunTeachController::class, 'getEmail'])->name('get_email');
    Route::post('/reset-password', [OgunTeachController::class, 'ResetPasswordToDefault'])->name('reset_pass');
});
