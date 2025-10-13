<?php

namespace App\Http\Controllers\LearnersEnrollment;

use App\Http\Controllers\Controller;
use App\Models\GenerateTechTestimonialDate;
use App\Models\Registration;
use App\Models\School;
use App\Models\SessionTerm;
use App\Models\TestimonialRegisteredTechStudent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class TechnicalSchoolController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render("LearnersEnrollment/TechnicalTestimonial/Spa/Index");
    }
    public function admin_index(Request $request)
    {
        return Inertia::render("LearnersEnrollment/TechnicalTestimonial/Admin/Index");
    }

    public function technicalStudentList(Request $request, $school_id, $session_term_id)
    {
       
        return Inertia::render('LearnersEnrollment/TechnicalTestimonial/Spa/List', [
            'school_id' => $school_id,
            'sessTermId' => $session_term_id,
        ]);
    }

    public function printTestimonial($session_term_id, $school_id, $user_id = null, $reg_id = null)
    {
        if ($reg_id) {
            TestimonialRegisteredTechStudent::where('reg_id', $reg_id)->update([
                'is_printed'  => 'yes'
            ]);
        }
        return Inertia::render("LearnersEnrollment/TechnicalTestimonial/Admin/Partials/PrintTechTestimonial", [
            'session_term_id' => $session_term_id,
            'schoolId' => $school_id,
            'userId' => $user_id
        ]);
    }

    public function verifyTechnical($session_term_id, $school_id, $user_id)
    {

        return Inertia::render("LearnersEnrollment/TechnicalTestimonial/Admin/Partials/VerifyTechTestimonial", [
            'session_term_id' => $session_term_id,
            'schoolId' => $school_id,
            'userId' => $user_id
        ]);
    }

    public function getAllTechnicaltudents(Request $request)
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'sesterm_id' => 'required|exists:session_terms,id'
        ]);
        $activeSesterm = getActiveSessionTerm();
        $activeeSestermId = $activeSesterm ? $activeSesterm->id : null;
        $technicalStudents = Registration::without('next_class', 'subjects')
            ->join('schools as sc', 'sc.id', 'registrations.school_id')
            ->where('school_id', $request->school_id)
            ->where('session_term_id', $activeeSestermId)
            ->where('sc.school_type_id', 5)
            ->select('registrations.id', 'registrations.school_id')
            // ->whereHas('class_school.classDescription.classProgramme.classess')
            ->whereHas('class_school.classDescription.classProgramme.classess', function ($query) {
                $query->where('name', 'TECH 3');
            })
            ->get();

        foreach ($technicalStudents as $student) {
            TestimonialRegisteredTechStudent::updateOrCreate(
                [
                    'reg_id' => $student->id,
                    'school_id' => $student->school_id,
                    'is_registered' => 'yes'
                ]
            );
        }

        return response()->json($technicalStudents);
    }

    public function getRegisteredTechnicalStudents(Request $request)
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'sesterm_id' => 'required|exists:session_terms,id',
        ]);
        $sessionTerm = SessionTerm::where('id', $request->sesterm_id)
            ->with([
                'session:id,session_name',
            ])
            ->first();
        $students = TestimonialRegisteredTechStudent::where('testimonial_registered_tech_students.school_id', $request->school_id)
            ->whereHas('registration', function ($query) use ($request) {
                $query->where('session_term_id', $request->sesterm_id);
            })
            ->select(
                'testimonial_registered_tech_students.reg_id', 
                'testimonial_registered_tech_students.school_id', 
                'testimonial_registered_tech_students.id', 
                'testimonial_registered_tech_students.academic_ability',
                'testimonial_registered_tech_students.conduct',
                'testimonial_registered_tech_students.is_registered',
                'testimonial_registered_tech_students.is_printed'
            )
            ->join('registrations', 'testimonial_registered_tech_students.reg_id', '=', 'registrations.id')
            ->join('users', 'registrations.user_id', '=', 'users.id')
            ->with([
                'registration' => function ($query) {
                    $query->select('id', 'user_id', 'school_id', 'class_school_id')
                        ->without(['next_class', 'subjects', 'school'])
                        ->with([
                            'user' => function ($query) {
                                $query->select('id', 'lname', 'mname', 'sex', 'dob', 'image', 'userid', 'fname')
                                    ->without(['ogun_teaches', 'teach_qualification', 'centre', 'user_type', 'lga', 'teacher']);
                            },
                            'class_school' => function ($query) {
                                $query->select('id', 'class_description_id')
                                    ->without(['school'])
                                    ->with([
                                        'classDescription' => function ($query) {
                                            $query->select('id', 'class_programme_id', 'name')
                                                ->with([
                                                    'classProgramme' => function ($query) {
                                                        $query->select('id', 'classes_id', 'programme_id')
                                                            ->with([
                                                                'classess:id,name',
                                                                'programme:id,name'
                                                            ]);
                                                    }
                                                ]);
                                        }
                                    ]);
                            }
                        ]);
                },
            ])

            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC')
            ->orderBy('users.mname', 'ASC')
            ->get();

        $count = $students->count();
        return response()->json([
            'data' => $students,
            'count' => $count,
            'session_name' => $sessionTerm->session->session_name ?? 'N/A',

        ]);
    }
    public function deleteStudent($id)
    {
        $student = TestimonialRegisteredTechStudent::findOrFail($id);
        $student->delete();
        return response()->json(['message' => 'Student removed successfully']);
    }

    public function addComment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:testimonial_registered_tech_students,id',
            'school_id' => 'required|exists:schools,id',
            'reg_id' => 'required|exists:registrations,id',
            'academic_ability' => 'nullable|string|max:64',
            'conduct' => 'nullable|string|max:64',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $comment = TestimonialRegisteredTechStudent::where('id', $request->id)
            ->where('school_id', $request->school_id)
            ->where('reg_id', $request->reg_id)
            ->first();


        if ($comment) {
            $comment->update([
                'academic_ability' => $request->academic_ability,
                'conduct' => $request->conduct,
            ]);
            $message = 'Comment updated successfully.';
        } 
       
        return response()->json([
            'success' => true,
            'message' => $message,
        ], 200);
    }

    public function getComment(Request $request, $id)
    {
        $comment = TestimonialRegisteredTechStudent::where('id', $id)
            ->where('school_id', $request->school_id)
            ->select('academic_ability', 'conduct')
            ->first();

        if ($comment) {
            return response()->json([
                'success' => true,
                'data' => $comment,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'No comment found.',
        ], 404);
    }

    public function getEligibleLearnerForTechnical(Request $request)
    {
        $active_session = getActiveSessionTerm();
        $school_id = $request->has('filters.school_id') && !is_null($request->input('filters.school_id')) ? $request->input('filters.school_id') : $request->user()->teacher->school_id;

        $school = School::without(['lga', 'schoolType', 'schoolAdmissionCategory'])->where('id', $school_id)->first();

        if (is_null($school)) {
            return response()->json(['message' => "Invalid School Id Passed"], 500);
        }
        
        $student = Registration::with(['user' => function ($query) {
            $query->without(['lga', 'teacher', 'teach_qualification', 'ogun_teaches', 'user_type']);
        }])->without(['class_school', 'subjects', 'session_term', 'next_class'])
            ->whereHas('user', function ($with) use ($request) {
                if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                    $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                        $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                    });
                } else {
                    $with->without(['lga', 'teacher']);
                }
            })
            ->join('users', 'users.id', '=', 'registrations.user_id')
            ->join('screening_test_applicants as scr', 'scr.user_id', '=', 'registrations.user_id')
            ->join('subjects as sub', 'sub.id', '=', 'scr.subject_id1')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->leftJoin('schools', 'schools.id', 'registrations.school_id')
            ->leftJoin('testimonial_registered_tech_students  as test', 'test.reg_id', 'registrations.id')
            // ->leftJoin('apptypes', 'apptypes.id', '=', 'ad.apptype_id')
            ->join('session_terms as st', 'st.id', 'registrations.session_term_id')
            ->select(
                'registrations.id',
                'registrations.school_id',
                'registrations.user_id',
                'class_programmes.classes_id',
                'schools.school_name',
                'schools.school_code',
                'registrations.session_term_id',
                'test.academic_ability',
                'test.conduct',
                'test.is_registered',
                'test.is_printed',
                'sub.subject_name'
            )
            ->where('registrations.session_term_id', $request->input('filters.sessTermId'))
            ->where('classes.id', 19)
            ->groupBy('registrations.user_id')
            ->orderBy('users.lname')
            ->orderBy('users.mname')
            ->orderBy('users.fname');


        if ($school_id) {
            $student->where('registrations.school_id', $school_id);
        }

        if ($request->has('filters.user_id') && !is_null($request->input('filters.user_id'))) {
            $student->where('registrations.user_id', $request->input('filters.user_id'));
        }

        if ($request->has('filters.admission_id') && !is_null($request->input('filters.admission_id'))) {
            $student->where('scr.admission_id', $request->input('filters.admission_id'));
        }

        $data = [];

        if ($request->has('filters.fetch_type') && $request->input('filters.fetch_type') == 'non-paginated')
            $data = $student->get();
        else
            $data = $student->paginate(20);
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function verifyEligibleLearnerForTechnical(Request $request){
        $active_session = getActiveSessionTerm();
        $school_id = $request->has('filters.school_id') && !is_null($request->input('filters.school_id')) ? $request->input('filters.school_id') : $request->user()->teacher->school_id;

        $school = School::without(['lga', 'schoolType', 'schoolAdmissionCategory'])->where('id', $school_id)->first();

        if (is_null($school)) {
            return response()->json(['message' => "Invalid School Id Passed"], 500);
        }

        $student = Registration::with(['user' => function ($query) {
            $query->without(['lga', 'teacher', 'teach_qualification', 'ogun_teaches', 'user_type']);
        }])->without(['class_school', 'subjects', 'session_term', 'next_class'])
            ->whereHas('user', function ($with) use ($request) {
                if ($request->has('filters.search') && !empty($request->input('filters.search'))) {
                    $with->without(['lga', 'teacher'])->where(function ($where) use ($request) {
                        $where->where('userid', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                            ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%');
                    });
                } else {
                    $with->without(['lga', 'teacher']);
                }
            })
            ->join('users', 'users.id', '=', 'registrations.user_id')
            ->join('class_schools', 'class_schools.id', 'registrations.class_school_id')
            ->join('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->join('classes', 'classes.id', 'class_programmes.classes_id')
            ->leftJoin('schools', 'schools.id', 'registrations.school_id')
            ->leftJoin('testimonial_registered_tech_students  as test', 'test.reg_id', 'registrations.id')
            // ->leftJoin('apptypes', 'apptypes.id', '=', 'ad.apptype_id')
            ->join('session_terms as st', 'st.id', 'registrations.session_term_id')
            ->select(
                'registrations.id',
                'registrations.school_id',
                'registrations.user_id',
                'class_programmes.classes_id',
                'schools.school_name',
                'schools.school_code',
                'registrations.session_term_id',
                'test.academic_ability',
                'test.conduct',
                'test.is_registered',
                'test.is_printed'
            )
            ->where('registrations.session_term_id', $request->input('filters.sessTermId'))
            ->where('classes.id', 19)
            ->groupBy('registrations.user_id')
            ->orderBy('users.lname')
            ->orderBy('users.mname')
            ->orderBy('users.fname');


        if ($school_id) {
            $student->where('registrations.school_id', $school_id);
        }

        if ($request->has('filters.user_id') && !is_null($request->input('filters.user_id'))) {
            $student->where('registrations.user_id', $request->input('filters.user_id'));
        }

        $data = [];

        if ($request->has('filters.fetch_type') && $request->input('filters.fetch_type') == 'non-paginated')
            $data = $student->get();
        else
            $data = $student->paginate(20);
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function generateTestimonialeDate(Request $request)
    {
        $request->validate([
            'session_term_id' => 'required|exists:session_terms,id',
            'testimonial_date' => 'required|date_format:Y-m-d',
        ]);

        $testimonial = GenerateTechTestimonialDate::updateOrCreate(
            ['session_term_id' => $request->session_term_id],
            ['testimonial_date' => $request->testimonial_date]
        );

        return response()->json([
            'success' => true,
            'testimonial_date' => $testimonial->testimonial_date,
            'id' => $testimonial->id
        ]);
    }

    public function getTestimonialeDate($session_term_id)
    {
        $testimonial_date = GenerateTechTestimonialDate::where('session_term_id', $session_term_id)->first();

        return $testimonial_date;
    }

    
}
