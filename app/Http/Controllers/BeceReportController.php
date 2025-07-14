<?php

namespace App\Http\Controllers;

use App\Models\NewBece;
use App\Models\Registration;
use App\Models\School;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BeceReportController extends Controller
{
    public function index()
    {
        return Inertia::render('LearnersEnrollment/Bece/Admin/Report/Index');
    }

    public function analytics(Request $request)
    {


        $session_term_id = getActiveSessionTerm()->id;

        // registered school public
        $registeredSchoolCountPublic = NewBece::groupBy('prev_sch_id')
            ->join('schools', 'schools.id', 'new_beces.prev_sch_id')
            ->where('schools.school_category', 'public')
            ->where('new_beces.admission_id', $request->admission);

        // registered school private
        $registeredSchoolCountPrivate = NewBece::groupBy('prev_sch_id')
            ->join('schools', 'schools.id', 'new_beces.prev_sch_id')
            ->where('schools.school_category', 'private')
            ->where('new_beces.admission_id', $request->admission);

        // expected school public
        $expectedSchoolCountPublic = School::whereIn('school_type_id', [2, 4])->where('school_category', 'public');

        // expected school private
        $expectedSchoolCountPrivate = School::whereIn('school_type_id', [2, 4])->where('school_category', 'private');

        // registered student public
        $registeredStudentPublic = NewBece::join('schools', 'schools.id', 'new_beces.prev_sch_id')
            ->where('school_category', 'public')
            ->where('new_beces.admission_id', $request->admission);
        // expected student public
        $expectedStudentPublic = Registration::join('users as u', 'u.id', 'registrations.user_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('schools as s', 's.id', 'cs.school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('u.*', 'registrations.id as id')
            ->where([
                'session_term_id' => $session_term_id,
                'cp.classes_id' => 13
            ])->where('school_category', 'public');

        // registered student private
        $registeredStudentPrivate = NewBece::join('schools', 'schools.id', 'new_beces.prev_sch_id')
            ->where('school_category', 'private')
            ->where('new_beces.admission_id', $request->admission);

        // ecpected student private
        $expectedStudentPrivate = Registration::join('users as u', 'u.id', 'registrations.user_id')
            ->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('schools as s', 's.id', 'cs.school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->select('u.*', 'registrations.id as id')
            ->where([
                'session_term_id' => $session_term_id,
                'cp.classes_id' => 13
            ])->where('school_category', 'private');

        // expected CAS school public
        $uploadedCasSchoolPublic = DB::table('users')
            ->join('new_beces', 'users.id', '=', 'new_beces.user_id')
            ->leftJoin('new_bece_exam_results', 'new_beces.id', '=', 'new_bece_exam_results.bece_id')
            ->join('schools', 'new_beces.prev_sch_id', '=', 'schools.id')
            ->select('schools.id')
            ->groupBy('schools.id')
            ->where('school_category', 'public')
            ->where('new_beces.admission_id', $request->admission)
            ->havingRaw('COUNT(DISTINCT new_bece_exam_results.id) > 0');

        // expected CAS school private
        $uploadedCasSchoolPrivate = DB::table('users')
            ->join('new_beces', 'users.id', '=', 'new_beces.user_id')
            ->leftJoin('new_bece_exam_results', 'new_beces.id', '=', 'new_bece_exam_results.bece_id')
            ->join('schools', 'new_beces.prev_sch_id', '=', 'schools.id')
            ->select('schools.id')
            ->groupBy('schools.id')
            ->where('school_category', 'private')
            ->where('new_beces.admission_id', $request->admission)
            ->havingRaw('COUNT(DISTINCT new_bece_exam_results.id) > 0');


        if ($request->lgaId) {
            $registeredSchoolCountPublic->where('schools.state_lga_id', $request->lgaId);
            $expectedSchoolCountPublic->where('schools.state_lga_id', $request->lgaId);

            $registeredSchoolCountPrivate->where('schools.state_lga_id', $request->lgaId);
            $expectedSchoolCountPrivate->where('schools.state_lga_id', $request->lgaId);

            $registeredStudentPublic->where('schools.state_lga_id', $request->lgaId);
            $expectedStudentPublic->where('s.state_lga_id', $request->lgaId);

            $registeredStudentPrivate->where('schools.state_lga_id', $request->lgaId);
            $expectedStudentPrivate->where('s.state_lga_id', $request->lgaId);

            $uploadedCasSchoolPublic->where('schools.state_lga_id', $request->lgaId);
            $uploadedCasSchoolPrivate->where('schools.state_lga_id', $request->lgaId);
        }

        if ($request->school_category) {
            $registeredSchoolCountPublic->where('schools.school_category', $request->school_category);
            $expectedSchoolCountPublic->where('schools.school_category', $request->school_category);

            $registeredSchoolCountPrivate->where('schools.school_category', $request->school_category);
            $expectedSchoolCountPrivate->where('schools.school_category', $request->school_category);

            $registeredStudentPublic->where('schools.school_category', $request->school_category);
            $expectedStudentPublic->where('s.school_category', $request->school_category);

            $registeredStudentPrivate->where('schools.school_category', $request->school_category);
            $expectedStudentPrivate->where('s.school_category', $request->school_category);

            $uploadedCasSchoolPublic->where('schools.school_category', $request->school_category);
            $uploadedCasSchoolPrivate->where('schools.school_category', $request->school_category);
        }

        $registeredSchoolCountPublic = count($registeredSchoolCountPublic->get());
        $expectedSchoolCountPublic = $expectedSchoolCountPublic->count();

        $registeredSchoolCountPrivate = count($registeredSchoolCountPrivate->get());
        $expectedSchoolCountPrivate = $expectedSchoolCountPrivate->count();

        $registeredStudentPublic = $registeredStudentPublic->count();
        $expectedStudentPublic = $expectedStudentPublic->count();

        $registeredStudentPrivate = $registeredStudentPrivate->count();
        $expectedStudentPrivate = $expectedStudentPrivate->count();

        $uploadedCasSchoolPublic = $uploadedCasSchoolPublic->count();
        $uploadedCasSchoolPrivate = $uploadedCasSchoolPrivate->count();

        // registered CAS student private
        $expectedCasStudentPrivate = $expectedStudentPrivate * 14;
        // expected CAS student  private
        $registeredCasStudentPrivate = $registeredStudentPrivate * 14;

        // registered CAS student Public
        $expectedCasStudentPublic = $expectedStudentPublic * 14;
        // expected CAS student  Public
        $registeredCasStudentPublic = $registeredStudentPublic * 14;


        return response()->json([
            'registeredSchoolCountPublic' => $registeredSchoolCountPublic,
            'expectedSchoolCountPublic' => $expectedSchoolCountPublic,

            'registeredSchoolCountPrivate' => $registeredSchoolCountPrivate,
            'expectedSchoolCountPrivate' => $expectedSchoolCountPrivate,

            'registeredStudentCountPublic' => $registeredStudentPublic,
            'expectedStudentCountPublic' => $expectedStudentPublic,

            'registeredStudentCountPrivate' => $registeredStudentPrivate,
            'expectedStudentCountPrivate' => $expectedStudentPrivate,

            'registeredCasStudentPrivate' => $registeredCasStudentPrivate,
            'expectedCasStudentPrivate' => $expectedCasStudentPrivate,

            'registeredCasStudentPublic' => $registeredCasStudentPublic,
            'expectedCasStudentPublic' => $expectedCasStudentPublic,

            'uploadedCasSchoolPublic' => $uploadedCasSchoolPublic,
            'uploadedCasSchoolPrivate' => $uploadedCasSchoolPrivate,

        ], 200);
    }


    public function getPaginatedBeceStudentPerSchool(Request $request)
    {
        $beceStudent = NewBece::where('prev_sch_id', $request->school_id)
            ->join('users', 'users.id', 'new_beces.user_id')
            ->select('new_beces.*', 'users.lname', 'users.mname', 'users.userid', 'users.fname', 'users.sex', 'users.image')
            ->paginate(50);

        return $beceStudent;
    }

    public function schoolsData(Request $request)
    {
        $admission_id = $request->admission;
        $school = School::select(
            'schools.*',
            'schools.id as schid',
            DB::raw('COUNT(new_beces.id) AS student_count'),
            DB::raw("(SELECT COUNT(DISTINCT bece_id) 
              FROM new_bece_exam_results 
              WHERE ca_computed IS NOT NULL 
              AND bece_id IN (SELECT id 
                              FROM new_beces 
                              WHERE prev_sch_id = schools.id 
                              AND admission_id = $admission_id)
             ) AS uploaded_count")
        )->leftJoin('new_beces', function ($q) use ($request) {
            $q->on('new_beces.prev_sch_id', 'schools.id');
            $q->where('new_beces.admission_id', $request->admission);
            if ($request->has('lgaId') && $request->lgaId != "") {
                $q->where('schools.state_lga_id', $request->lgaId);
            }
        })
            ->leftJoin('new_bece_exam_results', function ($join) {
                $join->on('new_beces.id', '=', 'new_bece_exam_results.bece_id')
                    ->where('new_bece_exam_results.ca_computed', '!=', NULL);
            })
            ->groupBy('schools.id')
            ->whereIn('schools.school_type_id', [2, 4])
            ->orderBy('student_count', 'desc');

        if ($request->has('search') && $request->search != '') {
            $school->where('schools.school_name', 'like', "%$request->search%")
                ->orWhere('schools.school_code', 'like', "%$request->search%");
        }

        if ($request->school_category) {
            $school->where('schools.school_category', $request->school_category);
        }

        $school = $school->paginate(50);

        return $school;
    }
}
