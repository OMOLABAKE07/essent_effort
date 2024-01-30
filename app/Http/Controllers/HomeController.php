<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Session;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\Appointment;
use App\Models\ClassSchool;
use App\Models\ClassTeacher;
use App\Models\Registration;
use App\Models\SchoolType;
use App\Models\StateLga;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class HomeController extends Controller
{
    function dashboard(Request $request)
    {
        // if ($request->user()->user_type == 'parent') {
        //     return redirect()->route('ce.index');
        // }
        // if ($request->user()->user_type == 'school_admin') {
        //     return redirect()->route('bece.index');
        // }
        return inertia('Dashboard/Index');
    }


    function test(Request $request)
    {
        return inertia('Test');
    }

    function main(Request $request)
    {
        return inertia('Main');
    }

    public function eduAnaytics(Request $request)
    {
        return Inertia::render('ApprovedSchools/EducationalAnalytics');
    }

    function web(Request $request)
    {

        return redirect('/login');
        // $data = array(
        //     'session' =>[],
        //     'ce_adm' => [],
        //     'bece_adm' => [],
        //     'ce_schools'=> []
        // );
        // return view('web', $data);


    }

    function list_result(Request $request, $school_id)
    {


        $data = array(
            'session' => [],
            'ce_applicants' => [],
            'school' => []
        );

        return view('ce_result_list', $data);
    }

    public function process_repeaters(Request $request)
    {
        School::where('school_category', 'public')->whereIn('school_type_id', [1])->chunk(5, function ($schools) {
            foreach ($schools as $school) {
                $promotables =  Registration::without(['class_school', 'user', 'school', 'subjects', 'session_term'])
                    ->join('class_schools as cs', 'registrations.class_school_id', 'cs.id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    // ->join('schools as s', 's.id', 'registrations.school_id')
                    ->where('c.id', 8)
                    ->where('registrations.session_term_id', 21)
                    ->where('registrations.promotion_recommendation', '=', 'not promoted')
                    ->where('registrations.school_id',  $school->id)
                    ->select('registrations.id as reg_id', 'registrations.*', 'cs.*', 'cd.id as cd_id', 'cp.*', 'c.name as c_name', 'cd.name as cd_name', 'cp.programme_id');

                foreach ($promotables->lazy() as $promotable) {
                    try {
                        // dd($promotable);
                        Registration::updateOrCreate(
                            ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                            ['class_school_id' => $promotable->class_school_id, 'school_id' => $promotable->school_id]
                        );
                        // dd($promotable);
                    } catch (\Throwable $th) {
                        dump($th);
                    }
                }
            }
        });
        return "completed";
    }



    public function process_promotion(Request $request)
    {
        School::where('school_category', 'public')->whereIn('school_type_id', [2, 4])->chunk(5, function ($schools) {

            foreach ($schools as $school) {
                $promotables =  Registration::without(['class_school', 'user', 'school', 'subjects', 'session_term'])
                    ->join('class_schools as cs', 'registrations.class_school_id', 'cs.id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    // ->join('schools as s', 's.id', 'registrations.school_id')
                    ->where('c.id', 11)
                    // ->where('s.school_category', 'public')
                    ->where('registrations.session_term_id', 21)
                    ->where('registrations.promotion_recommendation', 'promoted')
                    ->where('registrations.school_id',  $school->id)
                    // ->whereNotIn('registrations.user_id', function($query) use($school){
                    //     $query->select('user_id')->from('registrations')->where('school_id', $school->id)->where('session_term_id', 22);
                    // })
                    ->select('registrations.id as reg_id', 'registrations.*', 'cs.*', 'cd.id as cd_id', 'cp.*', 'c.name as c_name', 'cd.name as cd_name', 'cp.programme_id');

                foreach ($promotables->lazy() as $promotable) {
                    // dump($promotable->toArray());
                    try {
                        $class_schools = ClassSchool::without(['classDescription', 'school'])->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                            ->join('classes as c', 'c.id', 'cp.classes_id')
                            ->where('c.id', 12)
                            ->where('cp.programme_id', $promotable->programme_id)
                            ->where('cd.name', $promotable->cd_name)
                            ->where('class_schools.school_id', $promotable->school_id)
                            ->select('class_schools.*')->first();

                        // dd($class_schools->toArray());

                        if ($class_schools) {

                            Registration::updateOrCreate(
                                ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                                ['class_school_id' => $class_schools->id, 'school_id' => $class_schools->school_id]
                            );
                        } else {
                            $class_schools = ClassSchool::without(['classDescription', 'school'])->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                                ->join('classes as c', 'c.id', 'cp.classes_id')
                                ->where('c.id', 12)
                                ->where('cp.programme_id', $promotable->programme_id)
                                // ->where('cd.name', 'A')
                                ->where('class_schools.school_id', $promotable->school_id)
                                ->select('class_schools.*')->OrderBy('cd.name', 'asc')->first();
                            // dd($promotable->school_id);
                            if ($class_schools) {
                                Registration::updateOrCreate(
                                    ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                                    ['class_school_id' => $class_schools->id, 'school_id' => $class_schools->school_id]
                                );
                            }
                        }
                    } catch (\Throwable $th) {
                        //throw $th;
                        dump($th);
                    }
                }
            }
        });

        return "completed";
    }



    public function process_graduated(Request $request)
    {
        School::where('school_category', 'public')->whereIn('school_type_id', [2, 4])->chunk(5, function ($schools) {

            foreach ($schools as $school) {
                $promotables =  Registration::without(['class_school', 'user', 'school', 'subjects', 'session_term'])
                    ->join('class_schools as cs', 'registrations.class_school_id', 'cs.id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('programmes as p', 'p.id', 'cp.programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    // ->join('schools as s', 's.id', 'registrations.school_id')
                    ->where('c.id', 11)
                    // ->where('s.school_category', 'public')
                    ->where('registrations.session_term_id', 21)
                    ->where('registrations.promotion_recommendation', 'promoted')
                    ->where('registrations.school_id',  $school->id)
                    // ->whereNotIn('registrations.user_id', function($query) use($school){
                    //     $query->select('user_id')->from('registrations')->where('school_id', $school->id)->where('session_term_id', 22);
                    // })
                    ->select('registrations.id as reg_id', 'registrations.*', 'cs.*', 'cd.id as cd_id', 'cp.*', 'c.name as c_name', 'cd.name as cd_name', 'cp.programme_id');

                foreach ($promotables->lazy() as $promotable) {
                    // dump($promotable->toArray());
                    try {
                        $class_schools = ClassSchool::without(['classDescription', 'school'])->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                            ->join('classes as c', 'c.id', 'cp.classes_id')
                            ->where('c.id', 12)
                            ->where('cp.programme_id', $promotable->programme_id)
                            ->where('cd.name', $promotable->cd_name)
                            ->where('class_schools.school_id', $promotable->school_id)
                            ->select('class_schools.*')->first();

                        // dd($class_schools->toArray());

                        if ($class_schools) {

                            Registration::updateOrCreate(
                                ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                                ['class_school_id' => $class_schools->id, 'school_id' => $class_schools->school_id]
                            );
                        } else {
                            $class_schools = ClassSchool::without(['classDescription', 'school'])->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                                ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                                ->join('classes as c', 'c.id', 'cp.classes_id')
                                ->where('c.id', 13)
                                ->where('cp.programme_id', $promotable->programme_id)
                                // ->where('cd.name', 'A')
                                ->where('class_schools.school_id', $promotable->school_id)
                                ->select('class_schools.*')->OrderBy('cd.name', 'asc')->first();
                            // dd($promotable->school_id);
                            if ($class_schools) {
                                Registration::updateOrCreate(
                                    ['user_id' => $promotable->user_id, 'session_term_id' => 22],
                                    ['class_school_id' => $class_schools->id, 'school_id' => $class_schools->school_id]
                                );
                            }
                        }
                    } catch (\Throwable $th) {
                        //throw $th;
                        dump($th);
                    }
                }
            }
        });

        return "completed";
    }


    public function fetch_neco_test(Request $request)
    {
        $url = "https://www.necoproductions.com:8095/api/results/check?exam_year=$request->emam_year&exam_type=$request->exam_type&reg_no=$request->reg_no&token=$request->token";
        $response = Http::get($url);
        return $response->json();
    }

    public function getApprovedSchools()
    {
        return Inertia::render('ApprovedSchools/Index');
    }

    public function getApplicantDetails($leaners_id)
    {
        $user = User::with('userGuardian')->join('students as s', 's.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 's.school_id')
            ->leftJoin('registrations as r', function ($join) {
                $join->on('r.user_id', '=', 's.user_id')
                    ->orderBy('r.id', 'desc')->limit(1);
            })->leftJoin('class_schools', 'class_schools.id', 'r.class_school_id')
            ->leftJoin('class_descriptions', 'class_schools.class_description_id', 'class_descriptions.id')
            ->leftJoin('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
            ->leftJoin('classes', 'classes.id', 'class_programmes.classes_id')
            ->where('users.userid', $leaners_id)
            ->select('sch.address as school_address', 'sch.*', 'users.*', 's.*', 'classes.name as class_name', 'r.class_school_id')
            ->first();
        if (blank($user)) return response()->json('User not found', 405);
        $appointMent = Appointment::with('user')->where(['school_id' => $user->school_id])->latest()->first();
        $user->prev_sch_head_teacher = ($appointMent) ? $appointMent->user->lname . ' ' . $appointMent->user->fname . ' ' . $appointMent->user->mname : '';

        return $user;
    }

    public function get_school_analytics(Request $request)
    {
        $analytics = School::select(DB::raw("COUNT(id) AS total_school,
                        SUM(school_category = 'public') AS total_public,
                        SUM(school_category = 'private') AS total_private,
                        SUM(school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_active_private,
                        SUM(school_type_id = 1) AS total_primary,
                        SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
                        SUM(school_type_id = 1 AND school_category = 'private') AS total_primary_private,
                        SUM(school_type_id = 1 AND school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_primary_private_active,
                        SUM(school_type_id = 2) AS total_junior,
                        SUM(school_type_id = 2 AND school_category = 'public') AS total_junior_public,
                        SUM(school_type_id = 2 AND school_category = 'private') AS total_junior_private,
                        SUM(school_type_id = 2 AND school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_junior_private_active,
                        SUM(school_type_id = 3) AS total_senior,
                        SUM(school_type_id = 3 AND school_category = 'public') AS total_senior_public,
                        SUM(school_type_id = 3 AND school_category = 'private') AS total_senior_private,
                        SUM(school_type_id = 3 AND school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_senior_private_active,
                        SUM(school_type_id = 4) AS total_combine,
                        SUM(school_type_id = 4 AND school_category = 'public') AS total_combine_public,
                        SUM(school_type_id = 4 AND school_category = 'private') AS total_combine_private,
                        SUM(school_type_id = 4 AND school_category = 'private' AND school_abbreviation IS NOT NULL) AS total_combine_private_active,


                        SUM(is_model = 'yes') AS total_model,
                        SUM(is_model = 'no') AS total_non_model,

						ROUND((SUM(CASE WHEN school_type_id = 1 AND school_category = 'public' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_primary_public,
						ROUND((SUM(CASE WHEN school_type_id = 2 AND school_category = 'public' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_junior_public,
						ROUND((SUM(CASE WHEN school_type_id = 3 AND school_category = 'public' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_senior_public,
						ROUND((SUM(CASE WHEN school_type_id = 4 AND school_category = 'public' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_combine_public,
						ROUND((SUM(CASE WHEN is_model = 'yes' THEN 1 ELSE 0 END) /COUNT(id)) * 100) AS percentage_technical
						"

					));
        $analytics->where('schools.status', 'active');

		$teachers_analytics = User::join('teachers as t', 't.user_id' , 'users.id')
			->join('schools as s', 's.id', 't.school_id')
			->where('user_type_id' , 3);

		$learners_analytics = User::join('students as s', 's.user_id' , 'users.id')
									->join('schools as sch', 'sch.id', 's.school_id')
									->where('user_type_id' , 4);

		// DB::table('students')
		// ->join('schools as s', 's.id', 'students.school_id');

		$teachers_analytics
		->select(DB::raw("COUNT(user_id) AS total_teachers,
			SUM(sex = 'male') AS total_male,
			SUM(sex = 'female') AS total_female,
			SUM(school_category = 'public') AS total_public,
			SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
			SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
			SUM(school_type_id = 2 AND school_category = 'public') AS total_junior_public,
			SUM(school_type_id = 3 AND school_category = 'public') AS total_senior_public,
			SUM(school_type_id = 4 AND school_category = 'public') AS total_combine_public,
			SUM(is_model = 'yes') AS total_technical,

			ROUND((SUM(CASE WHEN school_type_id = 1 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_primary_public,
			ROUND((SUM(CASE WHEN school_type_id = 2 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_junior_public,
			ROUND((SUM(CASE WHEN school_type_id = 3 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_senior_public,
			ROUND((SUM(CASE WHEN school_type_id = 4 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_combine_public,
			ROUND((SUM(CASE WHEN is_model = 'yes' THEN 1 ELSE 0 END) / COUNT(user_id)) * 100) AS percentage_technical
		"));

		$learners_analytics
		->select(DB::raw("COUNT(users.id) AS total_learners,
			SUM(school_category = 'public') AS total_public,
			SUM(sex = 'male') AS total_male,
			SUM(sex = 'female') AS total_female,
			SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
			SUM(school_type_id = 1 AND school_category = 'public') AS total_primary_public,
			SUM(school_type_id = 2 AND school_category = 'public') AS total_junior_public,
			SUM(school_type_id = 3 AND school_category = 'public') AS total_senior_public,
			SUM(school_type_id = 4 AND school_category = 'public') AS total_combine_public,
			SUM(is_model = 'yes') AS total_technical,
			ROUND((SUM(CASE WHEN school_type_id = 1 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_primary_public,
			ROUND((SUM(CASE WHEN school_type_id = 2 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_junior_public,
			ROUND((SUM(CASE WHEN school_type_id = 3 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_senior_public,
			ROUND((SUM(CASE WHEN school_type_id = 4 AND school_category = 'public' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_combine_public,
			ROUND((SUM(CASE WHEN is_model = 'yes' THEN 1 ELSE 0 END) / COUNT(users.id)) * 100) AS percentage_technical
		"));

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $analytics->where('state_lga_id', $request->input('filters.lga'));
            }
        }
        $data = $analytics->first();
		$teacher = $teachers_analytics->first();
		$learners = $learners_analytics->first();
        return response()->json(['status' => true, 'data' => $data, 'teacher_analytics' => $teacher,'learners_analytics' => $learners]);
    }
    public function get_school_type(Request $request)
    {
        $data = SchoolType::query();
        return response()->json(['status' => true, 'data' => $data->get()]);
    }


    public function get_school_lga_analytics(Request $request)
    {
        $where = "";
        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
        COUNT(s.id) AS TOTAL,
        IF((SUM(s.school_type_id = 4) IS NULL), 0, SUM(s.school_type_id = 4)) AS COMBINE_TOTAL,
        IF((SUM(s.school_type_id = 4 AND school_category = 'public') IS NULL), 0, SUM(s.school_type_id = 4 AND school_category = 'public')) AS COMBINE_PUBLIC,
        IF((SUM(s.school_type_id = 4 AND school_category = 'private') IS NULL), 0, SUM(s.school_type_id = 4 AND school_category = 'private')) AS COMBINE_PRIVATE,

        IF((SUM(s.school_type_id = 1) IS NULL), 0, SUM(s.school_type_id = 1)) AS PRIMARY_TOTAL,
        IF((SUM(s.school_type_id = 1 AND school_category = 'public') IS NULL), 0, SUM(s.school_type_id = 1 AND school_category = 'public')) AS PRIMARY_PUBLIC,
        IF((SUM(s.school_type_id = 1 AND school_category = 'private') IS NULL), 0, SUM(s.school_type_id = 1 AND school_category = 'private')) AS PRIMARY_PRIVATE,

        IF((SUM(s.school_type_id = 2) IS NULL), 0, SUM(s.school_type_id = 2)) AS JUNIOR_TOTAL,
        IF((SUM(s.school_type_id = 2 AND school_category = 'public') IS NULL), 0, SUM(s.school_type_id = 2 AND school_category = 'public')) AS JUNIOR_PUBLIC,
        IF((SUM(s.school_type_id = 2 AND school_category = 'private') IS NULL), 0, SUM(s.school_type_id = 2 AND school_category = 'private')) AS JUNIOR_PRIVATE,

        IF((SUM(s.school_type_id = 3) IS NULL), 0, SUM(s.school_type_id = 3)) AS SENIOR_TOTAL,
        IF((SUM(s.school_type_id = 3 AND school_category = 'public') IS NULL), 0, SUM(s.school_type_id = 3 AND school_category = 'public')) AS SENIOR_PUBLIC,
        IF((SUM(s.school_type_id = 3 AND school_category = 'private') IS NULL), 0, SUM(s.school_type_id = 3 AND school_category = 'private')) AS SENIOR_PRIVATE

        FROM state_lgas sl
        LEFT JOIN schools s ON sl.id = s.state_lga_id $where
        WHERE sl.state_id = $state_id
        GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['COMBINE_TOTAL'] = array_map('intval', array_column($lgas, 'COMBINE_TOTAL'));
        $data['COMBINE_PUBLIC'] = array_map('intval', array_column($lgas, 'COMBINE_PUBLIC'));
        $data['COMBINE_PRIVATE'] = array_map('intval', array_column($lgas, 'COMBINE_PRIVATE'));

        $data['PRIMARY_TOTAL'] = array_map('intval', array_column($lgas, 'PRIMARY_TOTAL'));
        $data['PRIMARY_PUBLIC'] = array_map('intval', array_column($lgas, 'PRIMARY_PUBLIC'));
        $data['PRIMARY_PRIVATE'] = array_map('intval', array_column($lgas, 'PRIMARY_PRIVATE'));

        $data['JUNIOR_TOTAL'] = array_map('intval', array_column($lgas, 'JUNIOR_TOTAL'));
        $data['JUNIOR_PUBLIC'] = array_map('intval', array_column($lgas, 'JUNIOR_PUBLIC'));
        $data['JUNIOR_PRIVATE'] = array_map('intval', array_column($lgas, 'JUNIOR_PRIVATE'));

        $data['SENIOR_TOTAL'] = array_map('intval', array_column($lgas, 'SENIOR_TOTAL'));
        $data['SENIOR_PUBLIC'] = array_map('intval', array_column($lgas, 'SENIOR_PUBLIC'));
        $data['SENIOR_PRIVATE'] = array_map('intval', array_column($lgas, 'SENIOR_PRIVATE'));

        $data['LGA'] = array_column($lgas, 'lganame');
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_analytics(Request $request, $school_type_id = false)
    {
        $where = "";
        if ($school_type_id && $school_type_id > 0) {
            $where .= " AND s.school_type_id = $school_type_id ";
        }

        if ($request->school_category) {
            $where .= " AND s.school_category = '$request->school_category' ";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                    IF((SUM(u.user_type_id = 4) IS NULL), 0, SUM(u.user_type_id = 4)) AS TOTAL,
                    IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                    IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id $where
                    LEFT JOIN students stu ON stu.school_id = s.id
                    LEFT JOIN users u ON u.id = stu.user_id
                    WHERE sl.state_id = $state_id
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['LGA'] = array_column($lgas, 'lganame');

        return response()->json(['status' => true, 'data' => $data]);
    }


    public function get_teacher_analytics(Request $request, $school_type_id = false)
    {
        $where = "";
        if ($school_type_id && $school_type_id > 0) {
            $where .= " AND s.school_type_id = $school_type_id ";
        }
        if ($request->school_category) {
            $where .= " AND s.school_category = '$request->school_category' ";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                    IF((SUM(u.user_type_id = 3) IS NULL), 0, SUM(u.user_type_id = 3)) AS TOTAL,
                    IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                    IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id $where

                    LEFT JOIN teachers t ON t.school_id = s.id
                    LEFT JOIN users u ON u.id = t.user_id
                    WHERE sl.state_id = $state_id
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['LGA'] = array_column($lgas, 'lganame');
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_other_analytics(Request $request, $school_type_id = false)
    {
        $where = "";
        if ($school_type_id && $school_type_id > 0) {
            $where .= " AND s.school_type_id = $school_type_id ";
        }

        if ($request->school_category) {
            $where .= " AND s.school_category = '$request->school_category' ";
        }

        $state_id = config('moest.state_id');

        $lgas = DB::select("SELECT sl.lganame,
                    IF((SUM(u.user_type_id = 4) IS NULL), 0, SUM(u.user_type_id = 4)) AS TOTAL,
                    IF((SUM(u.sex = 'male') IS NULL), 0, SUM(u.sex = 'male')) AS MALE,
                    IF((SUM(u.sex = 'female') IS NULL), 0, SUM(u.sex = 'female')) AS FEMALE
                    FROM state_lgas sl
                    LEFT JOIN schools s ON sl.id = s.state_lga_id $where
                    LEFT JOIN students stu ON stu.school_id = s.id
                    LEFT JOIN users u ON u.id = stu.user_id
                    WHERE sl.state_id = $state_id
                    GROUP BY  sl.lganame ORDER BY sl.lganame ASC");

        $data['MALE'] = array_map('intval', array_column($lgas, 'MALE'));
        $data['FEMALE'] = array_map('intval', array_column($lgas, 'FEMALE'));
        $data['TOTAL'] = array_map('intval', array_column($lgas, 'TOTAL'));
        $data['LGA'] = array_column($lgas, 'lganame');

        return response()->json(['status' => true, 'data' => $data]);
    }
    public function student_class_registration(Request $request, $session_term = null)
    {
        $active_term = is_null($session_term) ? getActiveSessionTerm()->id : $session_term;
        $where = "";
        if ($request->has('lga') && $request->input('lga') > 0) {
            return $where .= " AND schools.state_lga_id = " . $request->input('lga');
            // dd($request->input('lga'));
        }

        if ($request->has('school_category') && $request->input('school_category') != '') {
            $where .= " AND schools.school_category = '$request->school_category'";
        }

        $data = DB::select("SELECT c.name, concat('#',SUBSTRING((lpad(hex(round(rand() * 10000000)),6,0)),-6)) AS bg_color, concat('#',SUBSTRING((lpad(hex(round(rand() * 10000000)),6,0)),-6)) AS hv_color, COUNT(r.id) AS total
                FROM registrations r
                JOIN users ON r.user_id = users.id
                JOIN students ON users.id = students.user_id
                JOIN schools ON students.school_id = schools.id
                JOIN class_schools cs ON cs.id = r.class_school_id
                JOIN class_descriptions cd ON cd.id = cs.class_description_id
                JOIN class_programmes cp ON cp.id = cd.class_programme_id
                JOIN classes c ON cp.classes_id = c.id
                WHERE r.session_term_id = $active_term  $where
                GROUP BY c.id ");

        $datas['label'] = array_column($data, 'name');
        $datas['bg_color'] = array_column($data, 'bg_color');
        $datas['hv_color'] = array_column($data, 'hv_color');
        $datas['total'] = array_column($data, 'total');

        return $datas;
    }
    public function moest_lgas(Request $request)
    {
        $state_lga = StateLga::where('state_id', config('moest.state_id'))->with('state');

        $ministry_staff = $request->user()->ministry_staff ?? false;

        if ($ministry_staff && $ministry_staff->staff_type == 'zonal' && $ministry_staff->zonal_lga_id) {
            $state_lga->where('id', $ministry_staff->zonal_lga_id);
        }

        return $state_lga->get();
    }
}
