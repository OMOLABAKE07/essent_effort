<?php

use App\Http\Controllers\Admissions\CommonEntranceController;
use App\Http\Controllers\Admissions\BECEController;
use App\Http\Controllers\Core\Structure\SchoolController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\EdutamsPlacementController;
use App\Http\Controllers\EdutamsRegistrationController;
use App\Http\Controllers\AwardApi\EdutamsAdminController;
use App\Http\Controllers\AwardApi\EdutamsBestTeachersController;
use App\Http\Controllers\AwardApi\EdutamsBestSchoolController;
use App\Http\Controllers\AwardApi\EdutamsBestAdminController;
use App\Http\Controllers\BeceCbtUploadController;
use App\Http\Controllers\CronjobController;
use App\Http\Controllers\DigitalClassApi\LMSController;
use App\Http\Controllers\EdutamsDataUpdateController;
use App\Http\Controllers\LinManager\LinManagerController;
use App\Http\Controllers\PrivateTransferController;
use App\Http\Controllers\QuickTransferController;
use App\Http\Controllers\ScriptController;
use App\Http\Controllers\ScriptDistribution\BeceDossierController;
use App\Http\Controllers\SsoReceiverController;
use App\Http\Controllers\WhatsappMessageController;
use App\Models\Bece;
use App\Models\School;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
	return $request->user();
});

Route::post('/sso-login', [SsoReceiverController::class, 'receive']);


Route::get('/update-pending-payments', [CronjobController::class, 'updatePendingPayments'])->name('updatePendingPayments');
Route::get('/bece/fix/{school_code}', [BECEController::class, 'fixBeceExam'])->name('fixBeceExam');
Route::get('/bece/applicant/fix', [BECEController::class, 'fixBeceApplicantNotInUsersTable'])->name('fixBeceApplicantNotInUsersTable');
Route::post('/import_student_from_edutams', [BECEController::class, 'import_student_from_edutams'])->name('import_student_from_edutams');
Route::post('/login_from_edutams', [BECEController::class, 'login_from_edutams'])->name('login_from_edutams');
Route::get('/verify_cert/{school_code}', [EdutamsRegistrationController::class, 'verify_school_certificate'])->name('verify_school');

Route::post('/bece_reg_schools', [BECEController::class, 'registered_schools_for_bece'])->name('bece_reg_schools');
Route::post('/bece_registered_student', [BECEController::class, 'registered_student_for_bece'])->name('bece_registered_student');
Route::post('/bece_registered_student_web', [BECEController::class, 'registered_student_for_bece_web'])->name('bece_registered_student_web');
Route::post('/bece_registered_school_web', [BECEController::class, 'bece_registered_school_web'])->name('bece_registered_school_web');
Route::get('/ce_complete_registered_student/{school_code}', [CommonEntranceController::class, 'completed_student_for_ce'])->name('completed_student_for_ce');
Route::get('/update_user_id', [CommonEntranceController::class, 'update_user_id'])->name('update_user_id');

Route::get('/student-result/{bece_id}', [BECEController::class, 'student_bece_result'])->name('single_registered_student');
Route::get('/students/{school_code}', [BECEController::class, 'bece_students'])->name('bece_student');
Route::get('/student/{bece_code}', [BECEController::class, 'bece_student'])->name('single_bece_student');
Route::get('/schools/{lga}', [BECEController::class, 'bece_schools'])->name('bece_schools');
Route::get('/school/{school_code}', [BECEController::class, 'bece_school'])->name('bece_school');
Route::get('/admission', [BECEController::class, 'getOpenedBeceAdmission'])->name('getOpenedBeceAdmission');
Route::post('/bece_payment/{school_code}', [BECEController::class, 'make_payment_bece_edutams'])->name('payment');

//  EDUTAMS REGISTRATION ROUTE
Route::post('/edutams/fetch_schools', [EdutamsRegistrationController::class, 'get_private_schools'])->name('get_private_schools');
Route::post('/edutams/bece_registered_student_for_school', [EdutamsRegistrationController::class, 'bece_registered_student_for_school'])->name('bece_registered_student_for_school');
Route::post('/edutams/registration/sync', [EdutamsRegistrationController::class, 'sync_student_registration_from_moest'])->name('sync_registration');
Route::post('/edutams/teacher/sync', [EdutamsRegistrationController::class, 'sync_teacher_from_moest'])->name('sync_teacher');
Route::post('/edutams/make-school-head', [EdutamsRegistrationController::class, 'make_school_head'])->name('make_school_head');
Route::post('/edutams/registration/classes', [EdutamsRegistrationController::class, 'get_classes'])->name('sync_registration.classes');
Route::post('/edutams/registration/fetch', [EdutamsRegistrationController::class, 'fetch_synced_students'])->name('sync_registration.fetch');
Route::post('/edutams/registration/update_sch_type', [EdutamsRegistrationController::class, 'update_school_type']);

// API FOR SYNCHRONIZATION
// Route::get('/school-programmes-class/{school_code}/{public_key}', [DocsController::class, 'getSchoolProgrammes'])->name('getSchoolProgrammes');
// Route::get('/all-session-term/{school_code}/{public_key}', [DocsController::class, 'allSessionTerm'])->name('allSessionTerm');
// Route::post('/synchronize/{school_code}/{public_key}', [DocsController::class, 'synchronization'])->name('synchronization');
// Route::get('/school-classes/{school_code}', [DocsController::class, 'getSchoolProgrammes'])->name('getSchoolProgrammes');

Route::post('/edutams/subject/fetch', [EdutamsRegistrationController::class, 'fetch_subject'])->name('api.fetch_subject');
Route::post('/edutams/check-certificate-status', [EdutamsRegistrationController::class, 'checkCertificateStatus'])->name('api.checkCertificateStatus');
Route::post('/edutams/certificate', [EdutamsRegistrationController::class, 'certificate'])->name('api.certificate');

// API FOR TAMS BASIC PLACEMENTS
Route::prefix('edutams/placement')->name('edutams.placement.')->group(function () {
	Route::get('/check_placement_admission/{code}', [EdutamsPlacementController::class, 'check_placement_admission'])->name('check_placement_admission');

	Route::get('/get-quota/{code}', [EdutamsPlacementController::class, 'get_quota'])->name('get_quota');
	Route::post('/create/{code}', [EdutamsPlacementController::class, 'create_student_placement'])->name('create_student_placement');
	Route::post('/remove/{code}', [EdutamsPlacementController::class, 'remove_student_placement']);
	Route::post('/eligible_for_placement/{code}', [EdutamsPlacementController::class, 'eligible_for_placement']);
});
// API FOR TAMS DATA UPDATE
Route::prefix('edutams/data_update')->name('edutams.data_update.')->group(function () {

	Route::post('/student_information/{code}', [EdutamsDataUpdateController::class, 'student_information'])->name('student_information');
	Route::post('/create/{code}', [EdutamsDataUpdateController::class, 'create_request'])->name('create_request');
	Route::get('/check_status/{code}/{reference_id}', [EdutamsDataUpdateController::class, 'check_status'])->name('check_status');
	// Route::post('/remove/{code}', [EdutamsDataUpdateController::class, 'remove_student_placement']);
	// Route::post('/eligible_for_placement/{code}', [EdutamsDataUpdateController::class, 'eligible_for_placement']);
});
//Award Api Routes FOR TAMS BASIC
Route::prefix('edutams/awards')->name('awards.')->group(function () {
	Route::prefix('best_teachers')->name('best_teachers.')->group(function () {
		Route::get('/check_active_award/{id}', [EdutamsBestTeachersController::class, 'check_active_award'])->name('check_active_award');
		Route::get('/get_all_states', [EdutamsBestTeachersController::class, 'get_all_states'])->name('get_all_states');
		Route::get('/get_all_subjects', [EdutamsBestTeachersController::class, 'get_all_subjects'])->name('get_all_subjects');
		Route::get('/get_all_classes', [EdutamsBestTeachersController::class, 'get_all_classes'])->name('get_all_classes');
		Route::get('/get_schools/{lga_id}', [EdutamsBestTeachersController::class, 'get_schools'])->name('get_schools');
		Route::get('/get_origin_state_lgas/{state_of_origin_id}', [EdutamsBestTeachersController::class, 'get_origin_state_lgas'])->name('get_origin_state_lgas');
		Route::post('/submit_section_a', [EdutamsBestTeachersController::class, 'submit_section_a'])->name('submit_section_a');
		Route::post('/sych_teacher', [EdutamsBestTeachersController::class, 'sych_teacher'])->name('sych_teacher');
		Route::post('/check_teacher_sych_status/{staff_id}/{phone_no}', [EdutamsBestTeachersController::class, 'check_teacher_sych_status'])->name('check_teacher_sych_status');
		Route::post('/get_user_data/{user_id}', [EdutamsBestTeachersController::class, 'get_user_data'])->name('get_user_data');
		Route::post('/submit_section_b/{user_id}', [EdutamsBestTeachersController::class, 'submit_section_b'])->name('submit_section_b');
	});
	Route::prefix('best_admin')->name('best_admin.')->group(function () {});
	Route::prefix('best_school')->name('best_school.')->group(function () {});
});

//API for Bece CBT upload
Route::prefix('ogsera/bece')->name('ogsera.bece.')->group(function () {
	Route::get('/subjects', [BeceCbtUploadController::class, 'subjects'])->name('subjects');
	Route::get('/activeAdmission', [BeceCbtUploadController::class, 'activeAdmission'])->name('activeAdmission');
	Route::post('/applicants/{school_code}', [BeceController::class, 'fetch_edutams_applicants'])->name('applicants');
	Route::post('/applicant/verify', [BeceController::class, 'verify_applicant_lin'])->name('applicant.verify');
	Route::post('/applicant/update_lin', [BeceController::class, 'update_applicant_lin'])->name('applicant.update_lin');
	Route::post('/result/broadsheet', [BeceController::class, 'fetch_broadsheet_for_basic'])->name('result.broadsheet');
	Route::post('/submitObjSCores/{public_key?}', [BeceCbtUploadController::class, 'submitBeceObjSCores'])->name('submitObjSCores');
});
//API for CE update
Route::prefix('ogsera/ce')->name('ogsera.ce.')->group(function () {
	Route::post('/updateCE', [BeceCbtUploadController::class, 'updateCE'])->name('updateCE');
});

//API to verify bece dossier
Route::get('/verify_dossier/{applicant_no}', [BeceDossierController::class, 'verify_dossier'])->name('verify_dossier')
	->middleware(['auth', 'verified', 'restrict_private_school_admin']);
Route::get('/verify_certificate/{applicant_no}', [BeceDossierController::class, 'verify_certificate'])->name('verify_certificate');
//GetBeceDossier
Route::post('/ogsera/bece/edutams_bece_dossier', [BeceDossierController::class, 'edutams_bece_dossier'])->name('edutams_bece_dossier');
Route::get('/bece/edutams_bece_dossier/{applicant_no}/{freeSub}/{show}', [BeceDossierController::class, 'edutams_beceDossier'])->name('edutams_beceDossier');

//Api to set school_webhook

Route::post('/webhook/{school_code}', [LinManagerController::class, 'setWebhook'])->name('set_webhook');

//lin request

Route::prefix('lin_manager')->name('lin_manager.')->group(function () {
	Route::post('/request_lin', [LinManagerController::class, 'api_request_lin'])->name('api_request_lin');
	// Route::post('/get_all_students_requests', [LinManagerController::class, 'api_getAllStudentsRequests'])->name('get_all_students_requests');
	// Route::post('/request_lin_status', [LinManagerController::class, 'request_lin_status'])->name('request_lin_status');
	Route::post('/get_Lin', [LinManagerController::class, 'getLinApi'])->name('get_Lin');
	Route::post('/get_name_resemblance_request', [LinManagerController::class, 'getNameResemblanceStudentRequest'])->name('getNameResemblanceStudentRequest');
});
Route::prefix('transfer')->name('transfer.')->group(function () {
	Route::get('/getDetails/{leaners_id}', [QuickTransferController::class, 'getApplicantDetails'])->name('getApplicantDetails');
	Route::post('/get_transfer_class', [PrivateTransferController::class, 'api_ogsera_class_school'])->name('api_ogsera_class_school');
	Route::post('/create_transfer', [PrivateTransferController::class, 'createTransfer'])->name('create_transfer');
	Route::post('/edit_class_transfer', [PrivateTransferController::class, 'editTransfer'])->name('edit_class_transfer');
	Route::post('/get_api_transfer/{school_code}', [PrivateTransferController::class, 'get_api_transfer'])->name('get_api_transfer');
	Route::post('/get_api_transfer_outward_history/{school_code}', [PrivateTransferController::class, 'get_api_transfer_outward_history'])->name('get_api_transfer_outward_history');
	Route::get('/get_api_transfer_analytic/{school_code}', [PrivateTransferController::class, 'get_api_transfer_analytic'])->name('get_api_transfer_analytic');
	Route::post('/release_student/{school_id?}', [PrivateTransferController::class, 'release_student'])->name('release_Student');
	Route::post('/decline_student/{school_id?}', [PrivateTransferController::class, 'decline_student'])->name('decline_Student');
	Route::post('/add_to_class', [PrivateTransferController::class, 'add_to_class'])->name('add_to_class');
});
Route::get('/all-session-term', [PrivateTransferController::class, 'allSessionTerm'])->name('all-session-term');
Route::prefix('lms')->name('lms.')->group(function () {

	Route::prefix('lesson_note')->name('lesson_note.')->group(function () {
		Route::post('/fetch', [LMSController::class, 'fecthLessonNoteForClass'])->name('fetch');
		Route::post('/subject_assessment_lesson/{subject_id}/{class_prog_id}', [LMSController::class, 'getSubjectLesson'])->name('subject_assessment');
		Route::post('/lesson_content/{scheme_of_work_id}/{user_id}', [LMSController::class, 'lessonContent'])->name('lesson_content');
		Route::post('/record-visit', [LMSController::class, 'recordVisit'])->name('quiz.record-visit');
		Route::post('/save-reading-mode', [LMSController::class, 'saveReadingMode'])->name('quiz.save-reading-mode');
		Route::post('/student_assessment/{scheme_of_work_id}/{user_id}/{week_id}', [LMSController::class, 'studentAssessment'])->name('student_assessment');
		Route::post('/endExam', [LMSController::class, 'endExam'])->name('student_lesson_note.endExam');
		Route::post('/retake_endExam', [LMSController::class, 'retake_endExam'])->name('student_lesson_note.retake_endExam');
		Route::post('/weekly_endExam', [LMSController::class, 'weekly_endExam'])->name('student_lesson_note.weekly_endExam');
		Route::get('/completed/{quiz_id}/{user_id}/{week_id?}', [LMSController::class, 'completed'])->name('completed');
		Route::post('/saveAnswer', [LMSController::class, 'saveAnswer'])->name('quiz.student.saveAnswer');
		Route::post('/get-quiz/{scheme_of_work_id}', [LMSController::class, 'quizForQuizStarted'])->name('student_lesson_note.get_quiz');
		Route::post('/record-quiz-visit', [LMSController::class, 'recordQuizVisit'])->name('quiz.record-quiz-visit');
		Route::post('/saveTIme', [LMSController::class, 'saveTIme'])->name('quiz.student.saveTIme');
		Route::get('/retake_student_assessment/{scheme_of_work_id}/{user_id}', [LMSController::class, 'retake_student_assessment'])->name('retake_student_assessment');
		Route::post('/fetch-analytic', [LMSController::class, 'fetchAnalytic'])->name('fetch-analytic');
		Route::post('/save-rating', [LMSController::class, 'saveRating'])->name('save-rating');
		Route::post('/get-rating', [LMSController::class, 'getRating'])->name('get-rating');
		Route::post('/get-intereaction', [LMSController::class, 'getIntereaction'])->name('get-intereaction');
		Route::get('/attempt/{week_id}', [LMSController::class, 'attemptQuiz'])->name('attempt');
		Route::get('/random_assessment/{week_id}', [LMSController::class, 'random_assessment'])->name('random_assessment');
		Route::post('/endExamRandom', [LMSController::class, 'endExamRandom'])->name('lesson_note.endExamRandom');
		Route::get('/completedRandom/{user_id}', [LMSController::class, 'completedRandom'])->name('completedRandom');
		Route::get('/get-quiz-random/{week_id}', [LMSController::class, 'quizForQuizRandom'])->name('lesson_note.get_quiz_random');
		Route::get('/weeks', [LMSController::class, 'fetchWeek'])->name('student_lesson_note.weeks');
		Route::post('/lesson_note_content', [LMSController::class, 'fetchLessonNoteContent'])->name('lesson_note.contents');


		Route::prefix('/forum')->name('forum.')->group(function () {
			Route::post('/messages', [LMSController::class, 'getMessages'])->name('messages');
			Route::post('/messages/send', [LMSController::class, 'sendMessage'])->name('messages.send');
			Route::post('/messages/delete', [LMSController::class, 'deleteMessage'])->name('messages.delete');
			Route::post('/messages/send/file', [LMSController::class, 'sendFile'])->name('messages.send.file');
		});

		// Route::post('/get_all_students_requests', [LinManagerController::class, 'api_getAllStudentsRequests'])->name('get_all_students_requests');
		// Route::post('/request_lin_status', [LinManagerController::class, 'request_lin_status'])->name('request_lin_status');
		// Route::post('/request_lin', [LinManagerController::class, 'requestLin'])->name('request_lin');
	});

	// Teacher Lesson Note Route
	Route::prefix('/teacher_lesson_note')->name('teacher_lesson_note.')->group(function () {
		Route::get('/get_all_term', [LMSController::class, 'get_all_term'])->name('digital_class.get_all_term');
		Route::get('/get_programme_subject_api', [LMSController::class, 'getProgrammeSubject'])->name('digital_class.get_programme_subject_api');
		Route::get('/get_topic_api', [LMSController::class, 'getTopic'])->name('digital_class.get_topic_api');
		Route::get('/view_content', [LMSController::class, 'viewContent'])->name('view-content');
		Route::get('/get_quiz_assesment/{week_id}/{topic_reference_id}', [LMSController::class, 'get_quiz_assesment'])->name('get_quiz_assesment');
		Route::get('/weeks', [LMSController::class, 'fetchWeekForTeacher'])->name('student_lesson_note.weeks');


		//     Route::get('/', [LMSController::class, 'index'])->name('index');
		//     Route::get('/index-two', [LMSController::class, 'indexTwo'])->name('index-two');
		//     // Route::get('/view-content', [LMSController::class, 'viewContent'])->name('view-content');
		//     Route::get('/show_quiz_report', [LMSController::class, 'showQuizReport'])->name('show_quiz_report');
		//     Route::get('/get_quiz_assesment/{week_id}/{topic}', [LMSController::class, 'get_quiz_assesment'])->name('get_quiz_assesment');
		//     Route::get('/weeks', [LMSController::class, 'fetchWeekForTeacher'])->name('student_lesson_note.weeks');

		//     Route::match(['get', 'post'], '/topic', [LMSController::class, 'topic'])->name('topic');


		//     Route::match(['get', 'post'], '/get_scheme_of_work', [LMSController::class, 'getSchemeOfWork'])->name('digital_class.get_scheme_of_work');
		//     Route::get('/analytic', [LMSController::class, 'analytic'])->name('digital_class.analytic');
		//     Route::get('/get_class_subject_only/{class_id}', [LMSController::class, 'getClassSubject'])->name('digital_class.get_class_subject_only');
		//     Route::post('/fetch_analytic', [LMSController::class, 'teacher_lesson_note'])->name('fetch_analytic');
		//     //not weekly
		//     Route::post('/teacher_lesson_note_percentage_concept_understand', [LMSController::class, 'teacher_lesson_note_percentage_concept_understand'])->name('teacher_lesson_note_percentage_concept_understand');
		//     Route::post('/teacher_lesson_note_graph_concept_understand', [LMSController::class, 'teacher_lesson_note_graph_concept_understand'])->name('teacher_lesson_note_graph_concept_understand');
		//     // weekly
		//     Route::post('/teacher_lesson_note_percentage_retention_rate', [LMSController::class, 'teacher_lesson_note_percentage_retention_rate'])->name('teacher_lesson_note_percentage_retention_rate');
		//     Route::post('/teacher_lesson_note_graph_retention_rate', [LMSController::class, 'teacher_lesson_note_graph_retention_rate'])->name('teacher_lesson_note_graph_retention_rate');
	});
});
Route::prefix('/update_v2')->name('update_v2.')->group(function () {
	Route::post('exportSchool', [ScriptController::class, 'exportSchool'])->name('exportSchool');
	Route::post('exportToUpdateSchoolCurriculum', [ScriptController::class, 'exportToUpdateSchoolCurriculum'])->name('exportToUpdateSchoolCurriculum');
	Route::post('exportToUpdateSchoolClassArm', [ScriptController::class, 'exportToUpdateSchoolClassArm'])->name('exportToUpdateSchoolClassArm');
	Route::post('markCurriculumAsUpdated', [ScriptController::class, 'markCurriculumAsUpdated'])->name('markCurriculumAsUpdated');


	Route::post('webhook/school-migration-progress', [ScriptController::class, 'schoolMigrationProgress'])->name('schoolMigrationProgress');
	Route::get('exportSubject', [ScriptController::class, 'exportSubject'])->name('exportSubject');
	Route::get('exportProgramSubject', [ScriptController::class, 'exportProgramSubject'])->name('exportProgramSubject');
	Route::get('exportUsersOnly', [ScriptController::class, 'exportUsersOnly'])->name('exportUsersOnly');
	Route::post('webhook/migrate-user-progress', [ScriptController::class, 'exportUsersOnlyMigrationProgress'])->name('exportUsersOnlyMigrationProgress');
	Route::get('exportTerm', [ScriptController::class, 'exportTerm'])->name('exportTerm');
	Route::post('exportTeachersOnly', [ScriptController::class, 'exportTeachersOnly'])->name('exportTeachersOnly');
	Route::post('webhook/migrate-teacher-progress', [ScriptController::class, 'exportTeachersOnlyMigrationProgress'])->name('exportTeachersOnlyMigrationProgress');

	Route::post('exportStudentsOnly', [ScriptController::class, 'exportStudentsOnly'])->name('exportStudentsOnly');
	Route::get('students/export/{school_code?}/{session_term_id?}', [ScriptController::class, 'exportStudentsBySchool'])->name('exportStudentsBySchool');
	Route::get('students/export/active/{school_code?}/{session_term_id?}', [ScriptController::class, 'exportStudentsBySchoolToTerm'])->name('exportStudentsBySchoolToTerm');
	Route::get('students/export/admission/{school_code?}/{type}', [ScriptController::class, 'exportStudentsByAdmission'])->name('exportStudentsByAdmission');
	Route::get('students/populate-registration', [ScriptController::class, 'populateRegistration'])->name('populateRegistration');
	Route::get('lessonnote/export', [ScriptController::class, 'exportLessonNote'])->name('exportLessonNote');

	Route::post('webhook/migrate-student-progress', [ScriptController::class, 'exportStudentsOnlyMigrationProgress'])->name('exportStudentsOnlyMigrationProgress');

	Route::get('get-session-term', [ScriptController::class, 'getPaginatedSessionTerm'])->name('getPaginatedSessionTerm');
	Route::get('migrate_spa', [ScriptController::class, 'migrate_spa'])->name('migrate_spa');
	Route::post('webhook/migrate_spa_migrated', [ScriptController::class, 'migrate_spa_migrated'])->name('migrate_spa_migrated');
	Route::post('exportLearnerById', [ScriptController::class, 'exportStudentsBySchoolLearnerID'])->name('exportLearnerById');
	Route::post('exportSingleTeacher', [ScriptController::class, 'exportSingleTeacher'])->name('exportSingleTeacher');
	Route::post('markTeacherAdminAsMigrated', [ScriptController::class, 'markTeacherAdminAsMigrated'])->name('markTeacherAdminAsMigrated');
	Route::post('searchLearner', [ScriptController::class, 'searchLearner'])->name('searchLearner');

	Route::post('update-learner-class', [ScriptController::class, 'getCurrentLeanerClass'])->name('getCurrentLeanerClass');
	Route::get('export-js1-transfer-placement/{admission_id}/{admission_session_id}', [ScriptController::class, 'getTransferPlacementForJs1'])->name('getTransferPlacementForJs1');

	Route::get('exportTeacherSchoolAdminData', [ScriptController::class, 'exportTeacherSchoolAdminData'])->name('exportTeacherSchoolAdminData');
    // 🆕 Check export job status and get results
	Route::get('exportTeacherSchoolAdminData/status/{jobId}', [ScriptController::class, 'getExportStatus'])
        ->name('getExportStatus');
});

Route::post('/attendance/bulk-send', [WhatsappMessageController::class, 'sendBulkWhatsappMessages']);
Route::get('/school-detail-by-code/{school_code}', [ScriptController::class, 'schoolDetailByCode']);
Route::get('/transfer-placement/populate-proposed-class', [ScriptController::class, 'populateProsedClass']);
