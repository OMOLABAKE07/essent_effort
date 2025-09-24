<?php

namespace App\Http\Controllers\Result;

use App\Models\User;
use Inertia\Inertia;
use App\Models\Result;
use App\Models\School;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\Programme;
use App\Models\ClassSchool;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Models\ResultComment;
use App\Models\ClassProgramme;
use App\Models\ResultsPublish;
use App\Models\SubjectTeacher;
use App\Models\ProgrammeSubject;
use App\Models\BroadsheetPublish;
use App\Models\CourseRegistration;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Attendance\AttendanceAffectivePsychomotor;
use App\Models\CommentBank;
use App\Models\NewBece;
use App\Models\SchoolProgrammeSubject;
use App\Models\SessionTerm;
use App\Models\SubjectGroup;
use App\Models\SubjectGroupResult;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class ResultBroadsheetController extends Controller
{
	public function index(Request $request)
	{
		return Inertia::render('Result/Broadsheet/Index2');
	}

	public function generateComment(Request $request)
	{
		$session_term = SessionTerm::where('id', $request->input('filter.session_term_id'))->first();
		$comments = CommentBank::with('commentGrade')
			->where('user_id', Auth::user()->id)->get()->toArray();

		if (count($comments) == 0) {
			return response()->json(['message' => 'You have no saved comments in the bank'], 400);
		}

		// return $comments;

		foreach ($request->reg as $student) {
			$student_score = $student['student_average'];
			$student_average_psychomotor = $student['aff_psy_domain'];
			$selected_comment = NULL;
			$student_comment = '';
			$student_gender = $student['user']['sex'];

			if ($session_term->term_id == 3) {
				$student_score = $student['all_term_average'];
			}

			if ($student_score) {
				$selected_comment = array_values(array_filter($comments, function ($k) use ($student_score) {
					return $student_score > $k['comment_grade']['min_score'] && $student_score < $k['comment_grade']['max_score'];
				}));

				if ($student_average_psychomotor) {
					if ($student_average_psychomotor >= 0 && $student_average_psychomotor <= 2) {
						$student_comment = $selected_comment[0]['0-2'];
					} elseif ($student_average_psychomotor >= 3 && $student_average_psychomotor <= 4) {
						$student_comment = $selected_comment[0]['3-4'];
					} elseif ($student_average_psychomotor == 5) {
						$student_comment = $selected_comment[0]['=5'];
					}
				}

				// switch ($student_average_psychomotor) {
				//     case $student_average_psychomotor >= 0 && $student_average_psychomotor <= 2:
				//         $student_comment = $selected_comment[0]['0-2'];
				//         break;
				//     case $student_average_psychomotor >= 3 && $student_average_psychomotor <= 4:
				//         $student_comment = $selected_comment[0]['3-4'];
				//         break;
				//     case $student_average_psychomotor == 5:
				//         $student_comment = $selected_comment[0]['=5'];
				//         break;
				//     default:
				//         break;
				// }
				$student_comment = getSentences($student_gender, $student_comment);
				if ($request->type == 'class_teacher') {
					Registration::where('id', $student['id'])->update(['class_teachers_comment' => $student_comment]);
				}
				if ($request->type == 'head_of_school') {
					Registration::where('id', $student['id'])->update(['hos_comment' => $student_comment]);
				}
			}
		}
		return response()->json(['message' => 'Comments generated successfully'], 200);
	}

	public function spa_broadsheet_approve(Request $request)
	{
		$class_id = $request->data['classId'];
		DB::transaction(function () use ($request, $class_id) {
			$data_for_position_calculator = [];
			$all_term_class_position_calculator = [];
			$reg_collections = collect(session("class-$class_id")['registrations']);
			$ses_term_id = $request->data['session_term_id'];

			$check_term = SessionTerm::where(['id' => $ses_term_id])->first();
			$session_id = $check_term->session_id;

			foreach ($reg_collections->chunk(200) as $chunk) {
				foreach ($chunk as $reg) {
					$data_for_position_calculator[$reg['id']] = $reg['comp_average_score'];
					Registration::where('id', $reg['id'])->update(
						[
							'total_score' => $reg['sum_of_all_score'],
							'student_average' => $reg['comp_average_score'],
							'subjects_taken' => $reg['total_subjects']
						]
					);

					if ($check_term->term_id == 3) {
						$all_term_class_position_calculator[$reg['id']] = $reg['all_term_comp_average_score'];
						$firstTermreg = Registration::join('session_terms as st', 'registrations.session_term_id', 'st.id')
							->select('registrations.student_average')
							->where(['user_id' => $reg['user_id'], 'st.session_id' => $session_id, 'st.term_id' => 1])
							->first();
						$secondTermreg = Registration::join('session_terms as st', 'registrations.session_term_id', 'st.id')
							->select('registrations.student_average')
							->where(['user_id' => $reg['user_id'], 'st.session_id' => $session_id, 'st.term_id' => 2])
							->first();
						$thirdTermreg = Registration::join('session_terms as st', 'registrations.session_term_id', 'st.id')
							->select('registrations.student_average')
							->where(['user_id' => $reg['user_id'], 'st.session_id' => $session_id, 'st.term_id' => 3])
							->first();

						Registration::where('id', $reg['id'])->update(
							[
								'all_term_total_score' => $reg['sum_of_all_term_score'],
								'first_term_average' => $firstTermreg ? $firstTermreg->student_average : NULL,
								'second_term_average' => $secondTermreg ? $secondTermreg->student_average : NULL,
								'third_term_average' => $thirdTermreg ? $thirdTermreg->student_average : NULL,
								'all_term_average' => $reg['all_term_comp_average_score'],
								'all_term_obtained_point' => $reg['all_term_obtained_gpa_score'],
							]
						);
					}
				}
			}

			// dd($data_for_position_calculator);

			//persit the cumulative score and average score
			// foreach($request->data[0]['registrations'] as $reg){
			//     $data_for_position_calculator[$reg['id']] = $reg['comp_average_score'];
			//     Registration::where('id', $reg['id'])->update(
			//         ['total_score' => $reg['sum_of_all_score'],
			//         'student_average' => $reg['comp_average_score'],
			//         'subjects_taken' => $reg['total_subjects']]);
			// }
			$class_position = position_calculator($data_for_position_calculator);
			if ($check_term->term_id == 3) {
				$all_term_class_position = position_calculator($all_term_class_position_calculator);
			}

			foreach ($reg_collections->chunk(200) as $chunk2) {
				foreach ($chunk2 as $key => $reg) {
					$student_reg = Registration::where('id', $reg['id'])->first();
					$class_arm_position = $this->generate_student_arm_position($student_reg->class_description_id, $student_reg->session_term_id);

					if ($check_term->term_id == 3) {
						$all_term_class_arm_position = $this->generate_all_term_student_arm_position($student_reg->class_description_id, $student_reg->session_term_id);
						$student_reg->all_term_overall_class_position = $all_term_class_position[$student_reg->id];
						// $student_reg->all_term_overall_arm_position = $all_term_class_arm_position[$student_reg->id];
					}
					$student_reg->overall_class_position = $class_position[$student_reg->id];
					// $student_reg->overall_arm_position = $class_arm_position[$student_reg->id];
					$student_reg->save();
				}
			}

			ResultsPublish::where('id', $request->data['result_publish']['id'])->update(['spa_publish' => 'yes']);
		});

		return response()->json(['status' => 'true', 'message' => 'Broadsheet publish successfully']);
	}

	public function spa_broadsheet_disapprove_all(Request $request)
	{
		$result_pub_id = $request->input('id');
		DB::statement("UPDATE subject_teachers st JOIN
                    class_schools cs ON st.class_school_id = cs.id
                    JOIN class_descriptions cd ON cs.class_description_id = cd.id
                    JOIN results_publishes rp ON rp.class_programme_id = cd.class_programme_id
                    AND st.session_term_id = rp.session_term_id
                    AND rp.school_id = cs.school_id
                    SET st.teacher_submit = 'no', rp.spa_publish = 'no'
                    WHERE rp.id = $result_pub_id");

		return response()->json(['status' => true, 'message' => 'Broadsheet publish successfully']);
	}

	public function spa_broadsheet_disapprove_selected(Request $request)
	{
		$school_id = $request->result_publish['school_id'];
		$class_programme_id = $request->result_publish['class_programme_id'];
		$session_term_id = $request->result_publish['session_term_id'];
		$sub_filt = '(' . implode(',', $request->filters) . ')';

		DB::statement("UPDATE subject_teachers st JOIN
                    class_schools cs ON st.class_school_id = cs.id
                    JOIN class_descriptions cd ON cs.class_description_id = cd.id
                    JOIN results_publishes rp ON rp.class_programme_id = cd.class_programme_id
                    AND st.session_term_id = rp.session_term_id
                    AND rp.school_id = cs.school_id
                    SET st.teacher_submit = 'no', rp.spa_publish = 'no'
                    WHERE cs.school_id = $school_id AND cd.class_programme_id = $class_programme_id and st.session_term_id = $session_term_id AND st.subject_id IN $sub_filt ");

		return response()->json(['status' => true, 'message' => 'Broadsheet disaprove successfully']);
	}

	public function hos_broadsheet_approve(Request $request)
	{
		$result_pub_id = $request->input('id');
		ResultsPublish::where('id', $result_pub_id)->update(['head_of_school_publish' => 'yes']);
		return response()->json(['status' => true, 'message' => 'Broadsheet publish successfully']);
	}


	public function hos_broadsheet_disapprove(Request $request)
	{
		$result_pub_id = $request->input('id');
		ResultsPublish::where('id', $result_pub_id)->update(['head_of_school_publish' => 'no', 'spa_publish' => 'no']);
		return response()->json(['status' => true, 'message' => 'Broadsheet unpublish successfully']);
	}

	public function fetch_broad_sheet_data1(Request $request)
	{

		$class_id = $request->classId;
		$prog_id = $request->programme_id;
		$session_term_id = $request->has('session_term_id') ? $request->session_term_id : getActiveSessionTerm()->id;
		$school_id =  $request->school_id;
		$check_term = SessionTerm::where(['id' => $session_term_id])->first();


		$subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $prog_id)->get();

		$marks = DB::table('result_marks_configurations as rm')
			->join('divisions as d', 'rm.division_id', '=', 'd.id')
			->join('programmes as prog', 'prog.division_id', '=', 'd.id')
			->where(['rm.session_term_id' => $session_term_id, 'prog.id' => $prog_id])->first();

		$subject_id_group_array = [];
		$total_group_point = 0;
		$total_group_unit = 0;
		if (count($subject_group) > 0) {
			foreach ($subject_group as $sub) {
				$subject_ids = json_decode($sub->subject_id, true);
				foreach ($subject_ids as $key) {
					array_push($subject_id_group_array, $key);
				}
				$total_group_point += $sub->unit * $marks->max_point;
				$total_group_unit += $sub->unit;
			}
		}


		$where = "";

		$division_id = Programme::where('id', $prog_id)->first()->division_id;
		$school_info = School::where('id', $school_id)->without(['schoolType'])->first();
		$c_prog_query = ClassProgramme::join('class_descriptions as cd', 'class_programmes.id', 'cd.class_programme_id')
			->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
			->select('class_programmes.*')->where('cs.school_id', $school_id);

		// if ($request->has('class_desc_id') && $request->class_desc_id > 0) {
		// 	$where = "AND cd.id = $request->class_desc_id ";
		// 	$c_prog_query->where('cd.id', $request->class_desc_id);
		// } else {
		// 	$where = "AND cp.classes_id = $class_id AND cp.programme_id = $prog_id";
		// 	$c_prog_query->where(['class_programmes.classes_id' => $class_id, 'class_programmes.programme_id' => $prog_id]);
		// }
		if ($request->has('class_desc_id') && $request->class_desc_id > 0) {
			$where = "AND cd.id = " . (int) $request->class_desc_id;
			$c_prog_query->where('cd.id', $request->class_desc_id);
		} elseif (!empty($class_id) && !empty($prog_id)) {
			$where = "AND cp.classes_id = " . (int) $class_id . " AND cp.programme_id = " . (int) $prog_id;
			$c_prog_query->where([
				'class_programmes.classes_id' => $class_id,
				'class_programmes.programme_id' => $prog_id
			]);
		} else {
			$where = "";
		}

		$class_prog = $c_prog_query->first();


		$class_prog = $c_prog_query->first();



		//Get unsubmited result
		$unsubmiteedResult = DB::select("SELECT st.id, st.teacher_submit, s.subject_code, s.subject_name, c.name AS class_name, cd.name AS arm_name, COUNT(cr.id)
                                        FROM  course_registrations cr
                                        JOIN registrations r ON r.id =  cr.registration_id
                                        join class_schools cs ON  cs.id = r.class_school_id
                                        AND cs.school_id = r.school_id
                                        JOIN class_descriptions cd ON cd.id = cs.class_description_id
                                        JOIN class_programmes cp ON cp.id = cd.class_programme_id
                                        JOIN subject_teachers st ON st.subject_id = cr.subject_id
                                        AND st.session_term_id = r.session_term_id
                                        AND cr.session_term_id = r.session_term_id
										AND st.programme_id = cp.programme_id
                                        AND st.class_school_id = r.class_school_id
                                        JOIN subjects s ON s.id = cr.subject_id
                                        JOIN classes c ON c.id = cp.classes_id
                                        WHERE r.session_term_id = $session_term_id AND r.school_id = $school_id
                                        $where
                                        GROUP BY st.id HAVING COUNT(cr.id) > 0 AND st.teacher_submit = 'no'
                                        ORDER BY s.id, cd.name");

		//get or create publish status of this broadsheet
		$result_published = ResultsPublish::firstOrCreate(
			[
				'school_id' => $school_id,
				'class_programme_id' => $class_prog->id,
				'session_term_id' => $session_term_id
			],
			['spa_publish' => 'no', 'head_of_school_publish' => 'no']
		);

		$marks = DB::table('result_marks_configurations as rm')
			->join('divisions as d', 'rm.division_id', '=', 'd.id')
			->join('programmes as prog', 'prog.division_id', '=', 'd.id')
			->where(['rm.session_term_id' => $session_term_id, 'prog.id' => $prog_id])->first();


		//Get School Programme Subject
		$school_programme_subjects = SchoolProgrammeSubject::join('subjects as subj', 'subj.id', 'school_programme_subjects.subject_id')
			->where([
				'school_id' => $school_id,
				'programme_id' => $prog_id
			])
			->whereNotIn('school_programme_subjects.subject_id', $subject_id_group_array)
			->get();
		//  Get School Programme Subject groups
		$school_group_subjects = SubjectGroup::select(
			'name as subject_name',
			'id as group_id',
			'id as curriculum_id',
			'programme_id',
			'status',
			'unit',
			'pass_mark'
		)
			->where('programme_id', $prog_id)->get();

		if (count($school_group_subjects) > 0) {
			$merged = $school_programme_subjects->push(...$school_group_subjects);
		} else {
			$merged = $school_programme_subjects;
		}

		$sub = $merged->map(function ($item, $key) use ($marks) {
			$item['obtainable_ca'] = $marks->ca_max_score;
			$item['obtainable_exam'] = $marks->exam_max_score;
			$item['obtainable_total'] = $marks->exam_max_score + $marks->ca_max_score;

			return $item;
		});
		//Get session Term name
		$session = SessionTerm::where('id', $session_term_id)->first();

		//Get All registration for the selected class in the school
		$reg_query = Registration::without(['school', 'session_term'])->with(['subjects', 'attendanceAffectivePsychomotor'])->with('user', function ($query) {
			return $query->orderBy('lname', 'asc');
		})->withCount('subjects')
			->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('users', 'registrations.user_id', 'users.id')
			->where('registrations.session_term_id', $session_term_id)
			->where('cp.programme_id', $prog_id)
			->where('registrations.school_id',  $school_id)
			->orderBy('users.lname', 'asc');

		if ($request->has('class_desc_id') && $request->class_desc_id > 0) {
			$reg_query->where('cd.id', $request->class_desc_id);
		} else {
			$reg_query->where('cp.classes_id',  $class_id);
		}

		if ($request->has('perf_range') && $request->perf_range > 0) {
			// dd($request->perf_range);
			$reg_query->where('overall_class_position', "<=", $request->perf_range)->orderBy('overall_class_position', 'asc');
		}


		$registrations = $reg_query->simplePaginate(100);
		// return $reg_query->simplePaginate(5);


		$reg = [];
		//Loop through thr registration to get student details
		foreach ($registrations as $reg_key => $registration) {

			$next_class_school =  $this->getNextClassSchoolId($registration->class_school_id, $prog_id);
			$reg[$reg_key]['next_class_school_id'] = $next_class_school;
			$reg[$reg_key]['id'] =  $registration->id;
			$reg[$reg_key]['user_id'] = $registration->user_id;
			$reg[$reg_key]['session_term_id'] = $registration->session_term_id;
			$reg[$reg_key]['class_school_id'] = $registration->class_school_id;
			$reg[$reg_key]['user'] = $registration->user;
			$reg[$reg_key]['total_subjects'] = $registration->subjects_count;
			$reg[$reg_key]['total_score'] = $registration->total_score;
			$reg[$reg_key]['student_average'] = $registration->student_average;
			$reg[$reg_key]['overall_class_position'] = $registration->overall_class_position;
			$reg[$reg_key]['overall_arm_position'] = $registration->overall_arm_position;
			$reg[$reg_key]['subjects_taken'] = $registration->subjects_taken;
			$reg[$reg_key]['promotion_recommendation'] = $registration->promotion_recommendation;
			$reg[$reg_key]['class_teachers_comment'] = $registration->class_teachers_comment;
			$reg[$reg_key]['hos_comment'] = $registration->hos_comment;
			$reg[$reg_key]['aff_psy_domain'] = $registration->attendanceAffectivePsychomotor ? $registration->attendanceAffectivePsychomotor->average_domain : 0;

			$result = [];
			$sum_of_all_score = 0;
			$sum_of_all_term_score = 0;
			$sum_of_all_group_score = 0;
			$sum_of_all_term_group_score = 0;
			$total_point = 0;
			$total_unit = 0;
			$total_obtained_point = 0;
			$all_term_total_obtained_point = 0;
			$total_group_obtained_point = 0;
			$all_term_total_group_obtained_point = 0;
			$obtained_group_score = 0;
			$all_term_obtained_group_score = 0;
			$obtainable_group_score = 0;


			foreach ($merged as $sub_key => $sch_prog_subj) {
				$result[$sub_key] = array(
					'subject_id' => $sch_prog_subj->subject_id,
					'subject_code' => $sch_prog_subj->subject_code ? $sch_prog_subj->subject_code : explode(' ', $sch_prog_subj->subject_name)[0],
					'subject_name' => $sch_prog_subj->subject_name,
					'score' => array(
						'course_reg_id' =>  '-',
						'ca_total' =>  '-',
						'exam_score' => '-',
						'overall_total' =>  '-',
						'arm_pos' =>  '-',
						'class_pos' =>  '-',
						'submit_status' =>  '-',
						'spa_approval' =>  '-',
						'principal_approval' =>  '-',
						'grade' =>  '-',
						'first_term_score' => '-',
						'second_term_score' => '-',
						'third_term_score' => '-',
						'all_term_total' => '-'
					)

				);


				$score = [];
				$group_score = [];
				//  get subject group results and format it into array to be presented
				$subject_group_res = SubjectGroupResult::join('subject_groups as sgrp', 'sgrp.id', 'subject_group_results.subject_group_id')
					->select('subject_group_results.*', 'sgrp.unit', 'sgrp.pass_mark')
					->where([
						'subject_group_results.reg_id' => $registration->id,
						'subject_group_results.subject_group_id' => $sch_prog_subj->group_id
					])
					->get();

				if (count($subject_group_res) > 0) {
					foreach ($subject_group_res as $subject_grp) {
						$group_score = array(
							'group_id' => $subject_grp ? $subject_grp->subject_group_id : '-',
							'ca_total' => $subject_grp ? round($subject_grp->ca_total) : '',
							'exam_score' => $subject_grp ? round($subject_grp->exam_score) : '-',
							'overall_total' => $subject_grp ? round($subject_grp->overall_total) : '-',
							'arm_pos' => $subject_grp ? $subject_grp->arm_pos : '-',
							'class_pos' => $subject_grp ? $subject_grp->class_pos : '-',
							'grade' => ($subject_grp && !is_null($subject_grp->overall_total)) ? getGrade(round($subject_grp->overall_total, 2), $division_id, $session_term_id, 'grade') : '-',
							'first_term_score' => $subject_grp ? round($subject_grp->first_term_score) : '-',
							'second_term_score' => $subject_grp ? round($subject_grp->second_term_score) : '-',
							'third_term_score' => $subject_grp ? round($subject_grp->third_term_score) : '-',
							'all_term_total' => $subject_grp ? round($subject_grp->overall_third_term_total) : '-',
						);
						$group_grade_point = ($subject_grp && !is_null($subject_grp->overall_total)) ? getGrade(round($subject_grp->overall_total, 2), $division_id, $session_term_id, 'point') : 0;
						$total_group_obtained_point  = $subject_grp->unit * (int)$group_grade_point;
						$result[$sub_key]['score'] = $group_score;
						$sum_of_all_group_score += (int)$subject_grp->overall_total;

						if ($check_term->term_id == 3) {
							$all_term_group_grade_point = ($subject_grp && !is_null($subject_grp->overall_third_term_total)) ? getGrade(round($subject_grp->overall_third_term_total, 2), $division_id, $session_term_id, 'point') : 0;
							$all_term_total_group_obtained_point  = (int)$subject_grp->unit * (int)$all_term_group_grade_point;
							$sum_of_all_term_group_score += (int)$subject_grp->overall_third_term_total;
						}
					}
					$obtainable_group_score = round(($total_group_point / $total_group_unit), 2);
					$obtained_group_score = round(($total_group_obtained_point / $total_group_unit), 2);
					if ($check_term->term_id == 3) {
						$all_term_obtained_group_score = round(($all_term_total_group_obtained_point / $total_group_unit), 2);
					}
				}

				//  loop through non group subject and format into arry for presentation
				foreach ($registration->subjects as $sub_reg) {
					if ($sch_prog_subj->subject_id == $sub_reg->subject_id) {
						$score = array(
							'course_reg_id' => $sub_reg->result ?  $sub_reg->result->course_reg_id : '-',
							'ca_total' => $sub_reg->result ?  $sub_reg->result->ca_total : '-',
							'exam_score' => $sub_reg->result ? $sub_reg->result->exam_score : '-',
							'overall_total' => $sub_reg->result ? $sub_reg->result->overall_total : '-',
							'arm_pos' => $sub_reg->result ? $sub_reg->result->arm_pos : '-',
							'class_pos' => $sub_reg->result ? $sub_reg->result->class_pos : '-',
							'submit_status' => $sub_reg->result ? $sub_reg->result->submit_status : '-',
							'spa_approval' => $sub_reg->result ? $sub_reg->result->spa_approval : '-',
							'principal_approval' => $sub_reg->result ? $sub_reg->result->principal_approval : '-',
							'grade' => ($sub_reg->result && !is_null($sub_reg->result->overall_total)) ? getGrade(round($sub_reg->result->overall_total, 2), $division_id, $session_term_id, 'grade') : '-',
							'first_term_score' => $sub_reg->result ? round($sub_reg->result->first_term_score) : '-',
							'second_term_score' => $sub_reg->result ? round($sub_reg->result->second_term_score) : '-',
							'third_term_score' => $sub_reg->result ? round($sub_reg->result->third_term_score) : '-',
							'all_term_total' => $sub_reg->result ? round($sub_reg->result->overall_third_term_total) : '-',
						);
						$result[$sub_key]['score'] = $score;
						$sum_of_all_score += is_numeric($score['overall_total']) ? $score['overall_total'] : 0;

						$grade_point = ($sub_reg->result && !is_null($sub_reg->result->overall_total)) ? getGrade(round($sub_reg->result->overall_total, 2), $division_id, $session_term_id, 'point') : 0;
						$total_point += $sch_prog_subj->unit * $marks->max_point;
						$total_unit += (int)$sch_prog_subj->unit;

						$total_obtained_point += (int)$sch_prog_subj->unit * (int)$grade_point;

						if ($check_term->term_id == 3) {
							$sum_of_all_term_score += is_numeric($score['all_term_total']) ? $score['all_term_total'] : 0;
							$all_term_grade_point = ($sub_reg->result && !is_null($sub_reg->result->overall_third_term_total)) ? getGrade(round($sub_reg->result->overall_third_term_total, 2), $division_id, $session_term_id, 'point') : 0;
							$all_term_total_obtained_point += (int)$sch_prog_subj->unit * (int)$all_term_grade_point;
						}
						// $total_obtained_unit += $sch_prog_subj->unit;
						break;
					}
				}
			}


			$total_unit = $total_unit == 0 ? 1 : $total_unit;
			$obtainable_score = round(($total_point / $total_unit), 2);
			$obtained_score = round(($total_obtained_point / $total_unit), 2);
			$all_term_obtained_score = round(($all_term_total_obtained_point / $total_unit), 2);

			$reg[$reg_key]['results'] = $result;
			$reg[$reg_key]['sum_of_all_score'] = $sum_of_all_score + $sum_of_all_group_score;
			$reg[$reg_key]['obtainable_gpa_score'] = $obtainable_group_score > 0 ? round((($obtainable_score + $obtainable_group_score) / 2), 2) : round($obtainable_score, 2);
			$reg[$reg_key]['obtained_gpa_score'] = $obtainable_group_score > 0 ? round((($obtained_score + $obtained_group_score) / 2), 2) : round($obtained_score, 2);
			$reg[$reg_key]['comp_average_score'] = ($reg[$reg_key]['total_subjects'] > 0) ?  ($sum_of_all_score + $sum_of_all_group_score) / $reg[$reg_key]['total_subjects'] : 0;


			if ($check_term->term_id == 3) {
				$reg[$reg_key]['sum_of_all_term_score'] = $sum_of_all_term_score;
				$reg[$reg_key]['all_term_obtained_gpa_score'] = round(($all_term_obtained_score + $all_term_obtained_group_score), 2);
				$reg[$reg_key]['all_term_comp_average_score'] = ($reg[$reg_key]['total_subjects'] > 0) ?  ($sum_of_all_term_score + $sum_of_all_term_group_score) / $reg[$reg_key]['total_subjects'] : 0;
				$reg[$reg_key]['first_term_average'] = $registration->first_term_average ? round($registration->first_term_average, 2) : NULL;
				$reg[$reg_key]['second_term_average'] = $registration->second_term_average ? round($registration->second_term_average, 2) : NULL;
				$reg[$reg_key]['third_term_average'] = $registration->third_term_average ? round($registration->third_term_average, 2) : NULL;
				$reg[$reg_key]['all_term_average'] = $registration->all_term_average ? round($registration->all_term_average, 2) : NULL;
				$reg[$reg_key]['all_term_overall_class_position'] = $registration->all_term_overall_class_position;
			}
		}


		$data = array(
			'registrations' => $reg,
			'subjects' => $sub->all(),
			'school' => $school_info,
			'session_term' => $session,
			'result_publish' => $result_published,
			'unsubmited_results' => $unsubmiteedResult
		);
		// save the data in a session so as to use it when you want to export there data
		if ($request->page > 1) {
			if (count($reg)) {
				$downloadedData['subjects'] = $data['subjects'];
				$downloadedData['school'] = $data['school'];
				$downloadedData['session_term'] = $data['session_term'];
				$downloadedData['registrations'] = [...session("class-$class_id")['registrations'], ...$reg];
				session(["class-$class_id" => $downloadedData]);
			}
		} else {
			$downloadedData = $data;
			session(["class-$class_id" => $downloadedData]);
		}
		return response()->json($data);
	}

	public function fetch_broad_sheet_data(Request $request)
	{
		$class_id = $request->classId;
		$prog_id = $request->programme_id;
		$inputsesterm = $request->session_term_id;
		$division_id = Programme::where('id', $prog_id)->first()->division_id;
		// $user = User::where('id', Auth::user()->id)->get();
		// $sess_term = getActiveTerm($this->subschid);
		// $active_session_term_id = $sess_term->id;
		$school_id =  $request->school_id;

		$marks = DB::table('result_marks_configurations as rm')
			->join('divisions as d', 'rm.division_id', '=', 'd.id')
			->join('programmes as prog', 'prog.division_id', '=', 'd.id')
			->where(['rm.session_term_id' => $inputsesterm, 'prog.id' => $prog_id])->first();
		$marksConfig = ["C.A (" . $marks->ca_max_score . ")", "Exam (" . $marks->exam_max_score . ")", "Total (" . ($marks->exam_max_score + $marks->ca_max_score) . ")", "grade"];

		$obtainable_total = $marks->exam_max_score + $marks->ca_max_score;

		$prog_subj = DB::table('school_programme_subjects as sps')
			->join('subjects as subj', 'subj.id', 'sps.subject_id')
			->join('class_programmes as cp', 'cp.programme_id', 'sps.programme_id')
			->select('subj.*')
			->where(['cp.programme_id' => $prog_id, 'cp.classes_id' => $class_id, 'sps.school_id' => $school_id])
			->get();

		$subjects = json_decode($prog_subj, true);

		$school = School::where('id', $school_id)->first();

		foreach ($subjects as $key => $s) {
			$subjects[$key]['marksConfig'] = $marksConfig;
			$subjects[$key]['obtainableScore'] = $obtainable_total;
		}

		$registration = Registration::without(['school', 'subjects'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('users as u', 'u.id', 'registrations.user_id')
			->leftJoin('broadsheet_publishes as bp', function ($join) use ($school_id) {
				$join->on('bp.user_id', 'registrations.user_id');
				$join->on('bp.school_id', '=', DB::raw($school_id));
			})
			->select(
				'registrations.*',
				'u.fname',
				'u.lname',
				'u.mname',
				'u.sex',
				'bp.student_average',
				'bp.overall_class_position',
				'bp.total_score'
			)
			->where([
				'registrations.session_term_id' =>  $inputsesterm,
				'cp.programme_id' => $prog_id,
				'cs.school_id' => $school_id,
				'cp.classes_id' => $class_id
			])->orderBy('u.lname')->get();

		foreach ($registration as $keyz => $reg) {
			$course_registeration = CourseRegistration::where(['registration_id' => $reg->id, 'session_term_id' => $inputsesterm])->get();
			$result_comment = ResultComment::where('registration_id', $reg->id)->first();
			$result_array = [];
			foreach ($prog_subj as $key => $value) {
				$result_array[$key]['subject_id'] = $value->id;
				$result_array[$key]['subject_name'] = $value->subject_name;
				$result = Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
					->select('results.*')
					->where([
						'cr.registration_id' => $reg->id,
						'results.user_id' => $reg->user_id,
						'cr.subject_id' => $value->id,
						'results.submit_status' => 'submitted'
					])->first();

				$result_array[$key]['score'] = $result;
				if ($result) {
					$grade = getGrade(round($result->overall_total, 2), $division_id, $inputsesterm, 'grade');
					$result_array[$key]['score']['grade'] = $grade;
				}
			}
			$reg['result'] = $result_array;
			$reg['total_subjects'] = count($course_registeration);
			$reg['teacher_comment'] = $result_comment ? $result_comment->teacher_comment : NULL;
			$reg['principal_comment'] = $result_comment ? $result_comment->admin_comment : NULL;
		}

		return response()->json(['subject' => $subjects, 'marks' => $marksConfig, 'registration' => $registration, 'school' => $school]);
	}

	public function download_broadsheet(Request $request)
	{

		$class_id =  $request->input('classId');
		$data =  session("class-$class_id");
		$subjects = $data['subjects'];
		// $score = $request->input('reg.marks');
		$ca = $subjects[0]["obtainable_ca"];
		$exam = $subjects[0]["obtainable_exam"];
		$total = $subjects[0]["obtainable_total"];

		$score = ["C.A (" . $ca . ")", "Exam (" . $exam . ")", "Total (" . $total . ")", "grade"];
		$registration = $data['registrations'];                                     //  get current subschool Id
		$school = $data['school'];
		$ses_term = $data['session_term'];
		$ses_term_name = $ses_term['session']['session_name'] . ' - ' . $ses_term['term']['term_name'];      //  get the session-term name from session and term
		$subschoolname = School::where('id', $school['id'])->first()->school_name;          //  get subschool name
		$class_name = Classes::where('id', $class_id)->first()->name;
		$subject_count = count($subjects);
		$no_of_count = ($subject_count * 4) - 1;
		$no_of_students =  count($registration);                          //  get the count/ number of applicants
		$row_number = ($no_of_students + 8) - 1;                       //  calculate the max row number for the selected class to be uploaded

		$cas = [];

		//  array to convert each Subject/respective CA to appropriate excel header columns starting from D
		$alphabet = array(
			'D',
			'E',
			'F',
			'G',
			'H',
			'I',
			'J',
			'K',
			'L',
			'M',
			'N',
			'O',
			'P',
			'Q',
			'R',
			'S',
			'T',
			'U',
			'V',
			'W',
			'X',
			'Y',
			'Z',
			'AA',
			'AB',
			'AC',
			'AD',
			'AE',
			'AF',
			'AG',
			'AH',
			'AI',
			'AJ',
			'AK',
			'AL',
			'AM',
			'AN',
			'AO',
			'AP',
			'AQ',
			'AR',
			'AS',
			'AT',
			'AU',
			'AV',
			'AW',
			'AX',
			'AY',
			'AZ',
			'BA',
			'BB',
			'BC',
			'BD',
			'BE',
			'BF',
			'BG',
			'BH',
			'BI',
			'BJ',
			'BK',
			'BL',
			'BM',
			'BN',
			'BO',
			'BP',
			'BQ',
			'BR',
			'BS',
			'BT',
			'BU',
			'BV',
			'BW',
			'BX',
			'BY',
			'BZ',
			'CA',
			'CB',
			'CC',
			'CD',
			'CE',
			'CF',
			'CG',
			'CH',
			'CI',
			'CJ',
			'CK',
			'CL',
			'CM',
			'CN',
			'CO',
			'CP',
			'CQ',
			'CR',
			'CS',
			'CT',
			'CU',
			'CV',
			'CW',
			'CX',
			'CY',
			'CZ',
			'DA',
			'DB',
			'DC',
			'DD',
			'DE',
			'DF',
			'DG',
			'DH',
			'DI',
			'DJ',
			'DK',
			'DL',
			'DM',
			'DN',
			'DO',
			'DP',
			'DQ',
			'DR',
			'DS',
			'DT',
			'DU',
			'DV',
			'DW',
			'DX',
			'DY',
			'DZ',
			'EA',
			'EB',
			'EC',
			'ED',
			'EE',
			'EF',
			'EG',
			'EH',
			'EI',
			'EJ',
			'EK',
			'EL',
			'EM',
			'EN',
			'EO',
			'EP',
			'EQ',
			'ER',
			'ES',
			'ET',
			'EU',
			'EV',
			'EW',
			'EX',
			'EY',
			'EZ',
			'FA',
			'FB',
			'FC',
			'FD',
			'FE',
			'FF',
			'FG',
			'FH',
			'FI',
			'FJ',
			'FK',
			'FL',
			'FM',
			'FN',
			'FO',
			'FP',
			'FQ',
			'FR',
			'FS',
			'FT',
			'FU',
			'FV',
			'FW',
			'FX',
			'FY',
			'FZ',
			'GA',
			'GB',
			'GC',
			'GD',
			'GE',
			'GF',
			'GG',
			'GH',
			'GI',
			'GJ',
			'GK',
			'GL',
			'GM',
			'GN',
			'GO',
			'GP',
			'GQ',
			'GR',
			'GS',
			'GT',
			'GU',
			'GV',
			'GW',
			'GX',
			'GY',
			'GZ',
			'HA',
			'HB',
			'HC',
			'HD',
			'HE',
			'HF',
			'HG',
			'HH',
			'HI',
			'HJ',
			'HK',
			'HL',
			'HM',
			'HN',
			'HO',
			'HP',
			'HQ',
			'HR',
			'HS',
			'HT',
			'HU',
			'HV',
			'HW',
			'HX',
			'HY',
			'HZ',
			'IA',
			'IB',
			'IC',
			'ID',
			'IE',
			'IF',
			'IG',
			'IH',
			'II',
			'IJ',
			'IK',
			'IL',
			'IM',
			'IN',
			'IO',
			'IP',
			'IQ',
			'IR',
			'IS',
			'IT',
			'IU',
			'IV',
			'IW',
			'IX',
			'IY',
			'IZ',
			'JA',
			'JB',
			'JC',
			'JD',
			'JE',
			'JF',
			'JG',
			'JH',
			'JI',
			'JJ',
			'JK',
			'JL',
			'JM',
			'JN',
			'JO',
			'JP',
			'JQ',
			'JR',
			'JS',
			'JT',
			'JU',
			'JV',
			'JW',
			'JX',
			'JY',
			'JZ',
			'KA',
			'KB',
			'KC',
			'KD',
			'KE',
			'KF',
			'KG',
			'KH',
			'KI',
			'KJ',
			'KK',
			'KL',
			'KM',
			'KN',
			'KO',
			'KP',
			'KQ',
			'KR',
			'KS',
			'KT',
			'KU',
			'KV',
			'KW',
			'KX',
			'KY',
			'KZ',
			'LA',
			'LB',
			'LC',
			'LD',
			'LE',
			'LF',
			'LG',
			'LH',
			'LI',
			'LJ',
			'LK',
			'LL',
			'LM',
			'LN',
			'LO',
			'LP',
			'LQ',
			'LR',
			'LS',
			'LT',
			'LU',
			'LV',
			'LW',
			'LX',
			'LY',
			'LZ'
		);

		//  declare a new spreadsheet class
		$spreadsheet = new Spreadsheet();
		$security = $spreadsheet->getSecurity();

		$security->setLockWindows(true);
		$security->setLockStructure(true);
		$security->setWorkbookPassword("!OgunMoest2#");

		//  set workbook metadata
		$spreadsheet->getProperties()
			->setCreator($subschoolname . ' Broadsheet')
			->setLastModifiedBy($subschoolname . " Admin")
			->setTitle("Broadsheet for " . $ses_term_name)
			->setSubject("broadsheet")
			->setManager("8ukkjkii")
			->setDescription("Generated Broadsheet for " . $subschoolname)
			->setKeywords("office 2007 openxml '.$subschoolname. ' Result Broadsheet ")
			->setCategory("Broadsheet format ");

		//  get active sheet from the spreadsheet class
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->protectCells('A1:GZ150', 'crownbirth');     //  protect cell A1 to F7 with password to avoid editing
		$sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

		// Array containing Bold fomatting for defined cells
		$styleArray = [
			'font' => [
				'bold' => true,
			]
		];
		$sizeArray = [
			'font' => [
				'bold' => true,
				'size' => 18
			]
		];
		//  Array containing border outline for defined cells
		$outlineArray = [
			'borders' => [
				'outline' => [
					'borderStyle' => Border::BORDER_THIN,
					//'color' => ['argb' => 'FFFF0000'],
				],
			],
		];
		$sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);
		$sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

		$sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row
		$sheet->getRowDimension('4')->setRowHeight(40);            //  set row height for row
		$sheet->getRowDimension('5')->setRowHeight(40);            //  set row height for row
		$sheet->getRowDimension('6')->setRowHeight(40);            //  set row height for row
		$sheet->getRowDimension('7')->setRowHeight(90);            //  set row height for row

		for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
			$sheet->getRowDimension($cell + 8)->setRowHeight(20);            //  set row height for row
		}

		$sheet->mergeCells('A1:' . $alphabet[$no_of_count] . '3');
		$sheet->getStyle('A1:AA3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->getStyle('A1:AA3')->applyFromArray($sizeArray);
		$sheet->getCell('A1')->setValue("MINISTRY OF EDUCATION,\nSCIENCE AND TECHNOLOGY, ABEOKUTA.");

		//  Add Ogunstate Logo to cell A1
		$drawing = new Drawing;
		$drawing->setName('Ogunstate Logo');
		$drawing->setDescription('Ogunstate, Ministry of science and Technology Logo');
		$drawing->setPath('images/Ogun-State-logox80.png'); /* put your path and image here */
		$drawing->setCoordinates('A1');
		$drawing->setOffsetX(110);
		$drawing->setRotation(0);
		$drawing->getShadow()->setVisible(true);
		$drawing->getShadow()->setDirection(45);
		$drawing->setWorksheet($spreadsheet->getActiveSheet());



		$sheet->setCellValue('A4', '');
		$sheet->mergeCells('B4:c4');
		$sheet->setCellValue('B4', 'NAME OF SCHOOL');
		$sheet->getStyle('B4:C4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->mergeCells('B5:C5');
		$sheet->getStyle('B5:C5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->setCellValue('B5', 'TERM');
		$sheet->mergeCells('D4:AP4');
		$sheet->getStyle('D4:AP4')->applyFromArray($styleArray);
		// $sheet->getStyle('D4:AP4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->setCellValue('D4', strtoupper($subschoolname));
		$sheet->mergeCells('D5:N5');
		$sheet->getStyle('D5:N5')->applyFromArray($styleArray);
		$sheet->getStyle('D5:N5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->setCellValue('D5', $ses_term['term']['term_name']);
		$sheet->mergeCells('O5:R5');
		$sheet->getStyle('O5:R5')->applyFromArray($styleArray);
		$sheet->getStyle('O5:R5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->setCellValue('O5', 'SESSION');
		$sheet->mergeCells('S5:AP5');
		$sheet->getStyle('S5:AP5')->applyFromArray($styleArray);
		$sheet->getStyle('S5:AP5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->setCellValue('S5', $ses_term['session']['session_name']);
		$sheet->mergeCells('AQ5:AR5');
		$sheet->getStyle('A1:GZ150')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
		// $sheet->getStyle('AQ5:AR5')->applyFromArray($styleArray);
		$sheet->getStyle('AQ5:AR5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->setCellValue('AQ5', 'CLASS');
		$sheet->mergeCells('AS5:AU5');
		$sheet->getStyle('AS5:AU5')->applyFromArray($styleArray);
		$sheet->getStyle('AS5:AU5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->setCellValue('AS5', $class_name);
		$sheet->mergeCells('A6:C6');
		$sheet->setCellValue('A6', '');
		$sheet->getStyle('A7:C7')->applyFromArray($styleArray);
		$sheet->getStyle('A7:C7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->getStyle('A7:C7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
		$sheet->getStyle('A7:C7')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
		$sheet->getStyle('A7:C7')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
		$sheet->getStyle('A7:C7')->getFill()->getStartColor()->setARGB('FF9152');       //  set red background color for cell A1 to F1
		$sheet->getStyle('A7')->applyFromArray($outlineArray);
		$sheet->getStyle('B7')->applyFromArray($outlineArray);
		$sheet->getStyle('C7')->applyFromArray($outlineArray);
		$sheet->setCellValue('A7', 'S/N');
		$sheet->setCellValue('B7', 'NAME OF STUDENTS');
		$sheet->setCellValue('C7', 'GENDER (M/F)');

		// $sheet->getStyle('A1:F1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
		$sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
		$sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->getStartColor()->setARGB('FFC003');       //  set red background color for cell A1 to F1

		$summary_cell = $ses_term['term']['id'] == 3 ? 7 : 3;
		//  fill subject names/codes to appropriate column
		$cell_count = 0;
		for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
			$sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6');           //  merge cells that contains each subject name starting from D
			$sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
			$sheet->setCellValue($alphabet[$cell_count] . '6', $subjects[$cell]['subject_name']);             //  Autofill subject names into appropriate columns starting from D
			$sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
			$sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
			// for ($i = 0; $i <= ($no_of_applicants - 1); $i++) {
			//     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->applyFromArray($outlineArray);
			//     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
			// }
			$cell_count += 4;
		}

		$sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + $summary_cell)] . '6');
		$sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + $summary_cell)] . '6')->applyFromArray($outlineArray);
		$sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($styleArray);
		$sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->setFillType(Fill::FILL_SOLID);
		$sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->getStartColor()->setARGB('FFC003');

		$sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
		$sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->applyFromArray($outlineArray);
		$sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->applyFromArray($styleArray);

		for ($cell = $cell_count; $cell < ($cell_count + 8); $cell++) {
			$sheet->getStyle($alphabet[$cell] . '7')->getAlignment()->setTextRotation(90);
			$sheet->getColumnDimension($alphabet[$cell])->setWidth(8);
		}

		$sheet->setCellValue($alphabet[$cell_count] . '6', 'SUMMARY');
		if ($ses_term['term']['id'] == 3) {
			$sheet->setCellValue($alphabet[$cell_count] . '7', 'FIRST TERM AVERAGE SCORE');
			$sheet->setCellValue($alphabet[$cell_count + 1] . '7', 'SECOND TERM AVERAGE SCORE');
			$sheet->setCellValue($alphabet[$cell_count + 2] . '7', 'THIRD TERM AVERAGE SCORE');
			$sheet->setCellValue($alphabet[$cell_count + 3] . '7', 'CUMM. WEIGHTED AVERAGE');
			$sheet->setCellValue($alphabet[$cell_count + 4] . '7', 'POSITION');
			$sheet->setCellValue($alphabet[$cell_count + 5] . '7', 'NUMBER
            OF SUBJECT TAKEN');
			$sheet->setCellValue($alphabet[$cell_count + 6] . '7', 'REMARKS');
			$sheet->setCellValue($alphabet[$cell_count + 7] . '7', 'RECOMMENDATION');
		} else {
			$sheet->setCellValue($alphabet[$cell_count] . '7', 'CUMM. WEIGHTED
            AVERAGE');
			$sheet->setCellValue($alphabet[$cell_count + 1] . '7', 'POSITION');
			$sheet->setCellValue($alphabet[$cell_count + 2] . '7', 'NUMBER
            OF SUBJECT TAKEN');
			$sheet->setCellValue($alphabet[$cell_count + 3] . '7', 'REMARKS');
		}

		// auto generate serial numbers and fill into column A, starting from cell A11
		$number = 0;
		for ($cell = 8; $cell <= $row_number; $cell++) {
			$sheet->setCellValue('A' . $cell, $number += 1);
		}

		//   push marks config into array
		foreach ($subjects as $subj) {
			foreach ($score as $sc) {
				array_push($cas, $sc);
			}
		}

		//  auto fill applicants Details to appropriate column
		for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
			$sheet->getStyle('A' . ($cell + 8))->applyFromArray($outlineArray);
			$sheet->setCellValue('B' . ($cell + 8), ($registration[$cell]['user']['userid'] ? "(" . $registration[$cell]['user']['userid'] . ") - " : "") . $registration[$cell]['user']['lname'] . " " . $registration[$cell]['user']['fname'] . " " . $registration[$cell]['user']['mname']);     //  auto fill student name starting from column B
			$sheet->getStyle('B' . ($cell + 8))->applyFromArray($outlineArray);
			$sheet->setCellValue('C' . ($cell + 8), $registration[$cell]['user']['sex'] == 'female' ? 'F' : 'M');               //  auto fill applicant fullname starting from column C
			$sheet->getStyle('C' . ($cell + 8))->applyFromArray($outlineArray);

			$cell_count = 0;
			foreach ($registration[$cell]['results'] as $regs) {
				$temp_array = [];
				for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
					array_push($temp_array, $alphabet[$i]);
				}
				$sheet->getStyle($temp_array[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle($temp_array[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle($temp_array[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle($temp_array[3] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

				if ($regs['score'] == null) {
					//  $no_of_subject_taken += 1;
					$sheet->setCellValue($temp_array[0] . ($cell + 8), '');
					$sheet->setCellValue($temp_array[1] . ($cell + 8), '');
					$sheet->setCellValue($temp_array[2] . ($cell + 8), '');
					$sheet->setCellValue($temp_array[3] . ($cell + 8), '');
				} else {
					$sheet->setCellValue($temp_array[0] . ($cell + 8), $regs['score'] ? $regs['score']['ca_total'] : '');
					$sheet->setCellValue($temp_array[1] . ($cell + 8), $regs['score'] ? round((int)$regs['score']['exam_score'], 2) : '');
					$sheet->setCellValue($temp_array[2] . ($cell + 8), round((int)$regs['score']['overall_total'], 2));
					$sheet->setCellValue($temp_array[3] . ($cell + 8), $regs['score'] ? $regs['score']['grade'] : '');
				}
				$cell_count += 4;
			}
			$last_column = array_search($temp_array[3], $alphabet);
			$unused_column = array_slice($alphabet, $last_column + 1);

			$sheet->getStyle($unused_column[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle($unused_column[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle($unused_column[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle($unused_column[3] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle($unused_column[4] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle($unused_column[5] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle($unused_column[7] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

			if ($ses_term['term']['id'] == 3) {
				$sheet->setCellValue($unused_column[0] . ($cell + 8), $registration[$cell]['first_term_average']);
				$sheet->setCellValue($unused_column[1] . ($cell + 8), $registration[$cell]['second_term_average']);
				$sheet->setCellValue($unused_column[2] . ($cell + 8), $registration[$cell]['third_term_average']);

				$sheet->setCellValue($unused_column[3] . ($cell + 8), $registration[$cell]['all_term_average']);
				$sheet->setCellValue($unused_column[4] . ($cell + 8), $registration[$cell]['all_term_overall_class_position']);
				$sheet->setCellValue($unused_column[5] . ($cell + 8), $registration[$cell]['total_subjects']);
				$sheet->setCellValue($unused_column[7] . ($cell + 8), $registration[$cell]['promotion_recommendation']);

				$sheet->getColumnDimension($unused_column[7])->setWidth(15);
			} else {
				$sheet->setCellValue($unused_column[0] . ($cell + 8), $registration[$cell]['student_average']);
				$sheet->setCellValue($unused_column[1] . ($cell + 8), $registration[$cell]['overall_class_position']);
				$sheet->setCellValue($unused_column[2] . ($cell + 8), $registration[$cell]['total_subjects']);
			}
		}

		//  fill CA anxd Exam to appropriate column
		$cell_count = 0;
		for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
			for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
				$sheet->setCellValue($alphabet[$i] . '7', strtoupper($cas[$i]));
				$sheet->getStyle($alphabet[$i] . '7')->getAlignment()->setTextRotation(90);
				$sheet->getColumnDimension($alphabet[$i])->setWidth(5);
			}
			$cell_count += 4;
		}

		$sheet->getColumnDimension('A')->setWidth(7);
		$sheet->getStyle('A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->getColumnDimension('B')->setWidth(55);
		$sheet->getColumnDimension('C')->setWidth(8);
		$sheet->getStyle('C')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
		$sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->applyFromArray($styleArray);
		$sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

		$writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

		//     set header info
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-disposition: attachment; filename=hello world.xlsx');
		header('Cache-Control: max-age=0');

		//  return spreadsheet to the client side for download
		return $writer->save('php://output');
	}

	public function generate_students_position(Request $request)
	{
		DB::transaction(function () use ($request) {
			$class_id = $request->classId;
			$prog_id = $request->programme_id;
			$inputsesterm = $request->session_term_id;
			$school_id =  $request->school_id;
			$registrations = $request->input('registrations');

			$class_position_array = $this->get_students_overall_score($school_id, $class_id, null, $inputsesterm, $prog_id);

			$class_position = position_calculator($class_position_array['average_score_array']);
			$subject_taken = $class_position_array['total_subject'];

			$avg_score = $class_position_array['average_score_array'];
			$tot_score = $class_position_array['overall_score_array'];

			foreach ($registrations as $key => $value) {
				$broadsheet_publish = BroadsheetPublish::firstOrNew([
					'user_id' => $value['user_id'],
					'session_term_id' => $inputsesterm,
					'school_id' => $school_id
				]);
				$broadsheet_publish->total_score = $tot_score[$value['user_id']];
				$broadsheet_publish->student_average = $avg_score[$value['user_id']];
				$broadsheet_publish->overall_class_position = $class_position[$value['user_id']];
				$broadsheet_publish->subjects_taken = $subject_taken;
				$broadsheet_publish->save();
			}

			$class_prog = ClassProgramme::where(['classes_id' => $class_id, 'programme_id' => $prog_id])->first();
			$result_publish = ResultsPublish::firstOrNew([
				'session_term_id' => $inputsesterm,
				'class_programme_id' => $class_prog->id,
				'school_id' => $school_id
			]);
			$result_publish->spa_publish = 'yes';
			$result_publish->save();
		});
		return true;
	}

	public function spa_publish_broadsheet(Request $request)
	{
		$class_id = $request->classId;
		$prog_id = $request->programme_id;
		$inputsesterm = $request->session_term_id;
		$school_id =  $request->school_id;
		$class_prog = ClassProgramme::where(['classes_id' => $class_id, 'programme_id' => $prog_id])->first();

		$result_publish = ResultsPublish::firstOrNew([
			'session_term_id' => $inputsesterm,
			'class_programme_id' => $class_prog->id,
			'school_id' => $school_id
		]);
		$result_publish->spa_publish = 'yes';
		$result_publish->save();
	}

	public function spa_dissaprove_published_broadsheet(Request $request)
	{
		$class_id = $request->classId;
		$prog_id = $request->programme_id;
		$inputsesterm = $request->session_term_id;
		$school_id =  $request->school_id;
		$class_prog = ClassProgramme::where(['classes_id' => $class_id, 'programme_id' => $prog_id])->first();
		$registrations = $request->input('registrations');
		$class_school = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
			->select('class_schools.id')
			->where(['cd.class_programme_id' => $class_prog->id, 'class_schools.school_id' => $school_id])
			->first();

		$result_publish = ResultsPublish::where(['class_programme_id' => $class_prog->id, 'school_id' => $school_id, 'session_term_id' => $inputsesterm])->first();

		DB::transaction(function () use ($registrations, $result_publish, $inputsesterm, $school_id, $class_school) {
			foreach ($registrations as $key => $value) {
				$broadsheet_publish = BroadsheetPublish::where([
					'user_id' => $value['user_id'],
					'session_term_id' => $inputsesterm,
					'school_id' => $school_id
				])->first();
				$broadsheet_publish->delete();

				Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
					->where(['cr.registration_id' => $value['id'], 'results.session_term_id' => $inputsesterm])
					->update([
						'submit_status' => 'pending'
					]);
			}
			$result_publish->delete();

			SubjectTeacher::where('class_school_id', $class_school->id)->update([
				'teacher_submit' => 'no'
			]);
		});
	}

	public function fetch_class_arm(Request $request)
	{
		$prog_id = $request->programme_id;
		$inputsesterm = $request->session_term_id;
		$school_id =  $request->school_id;
		$classCheck = null;

		try {


			$class_arm = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->join('class_teachers as class_tch', 'class_tch.class_school_id', 'class_schools.id')
				->join('classes as cls', 'cls.id', 'cp.classes_id')
				->select('cd.*', 'cls.name as class_name')
				->where([
					'class_tch.user_id' => Auth::user()->id,
					'cp.programme_id' => $prog_id,
					'class_schools.school_id' => $school_id,
					'class_tch.session_term_id' => $inputsesterm
				]);

			if (isset($request->classId) && !empty($request->classId)) {
				$class_arm->where('cls.id', $request->classId);
			}
			return $class_arm->get();
		} catch (\Exception $e) {
			return $e->getMessage();
		}
	}

	public function withdraw_publish_by_subject(Request $request)
	{
		$class_id = $request->classId;
		$prog_id = $request->programme_id;
		$inputsesterm = $request->session_term_id;
		$school_id =  $request->school_id;
		$subject_id = $request->subjectId;
		$class_prog = ClassProgramme::where(['classes_id' => $class_id, 'programme_id' => $prog_id])->first();
		$registrations = $request->input('registrations');
		$class_school = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
			->select('class_schools.id')
			->where(['cd.class_programme_id' => $class_prog->id, 'class_schools.school_id' => $school_id])
			->first();

		$result_publish = ResultsPublish::where(['class_programme_id' => $class_prog->id, 'school_id' => $school_id, 'session_term_id' => $inputsesterm])->first();

		DB::transaction(function () use ($registrations, $result_publish, $inputsesterm, $school_id, $class_school, $subject_id) {
			foreach ($registrations as $key => $value) {
				$broadsheet_publish = BroadsheetPublish::where([
					'user_id' => $value['user_id'],
					'session_term_id' => $inputsesterm,
					'school_id' => $school_id
				])->first();
				if ($broadsheet_publish) {
					$broadsheet_publish->delete();
				}

				Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
					->where([
						'cr.registration_id' => $value['id'],
						'results.session_term_id' => $inputsesterm,
						'cr.subject_id' => $subject_id
					])
					->update([
						'submit_status' => 'pending'
					]);
			}
			if ($result_publish) {
				$result_publish->delete();
			}

			SubjectTeacher::where(['class_school_id' => $class_school->id, 'subject_id' => $subject_id])->update([
				'teacher_submit' => 'no'
			]);
		});
	}

	public function head_of_school_publish_broadsheet(Request $request)
	{
		$class_id = $request->classId;
		$prog_id = $request->programme_id;
		$inputsesterm = $request->session_term_id;
		$school_id =  $request->school_id;
		$class_prog = ClassProgramme::where(['classes_id' => $class_id, 'programme_id' => $prog_id])->first();

		$result_publish = ResultsPublish::where(['class_programme_id' => $class_prog->id, 'school_id' => $school_id, 'session_term_id' => $inputsesterm])->first();
		$result_publish->head_of_school_publish = 'yes';
		$result_publish->save();
	}

	public function check_spa_publish_broadsheet(Request $request)
	{
		$class_id = $request->classId;
		$prog_id = $request->programme_id;
		$inputsesterm = $request->session_term_id;
		$school_id =  $request->school_id;
		$class_prog = ClassProgramme::where(['classes_id' => $class_id, 'programme_id' => $prog_id])->first();

		$result_publish = ResultsPublish::where(['class_programme_id' => $class_prog->id, 'school_id' => $school_id, 'session_term_id' => $inputsesterm])->first();

		return $result_publish;
	}

	//  check if all subject teachers have submitted scores for selected class
	public function check_subject_teacher_submit(Request $request)
	{
		$class_id = $request->classId;
		$prog_id = $request->programme_id;
		$inputsesterm = $request->session_term_id;
		$school_id =  $request->school_id;
		$class_prog = ClassProgramme::where(['classes_id' => $class_id, 'programme_id' => $prog_id])->first();
		$class_school = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
			->select('class_schools.id')
			->where(['cd.class_programme_id' => $class_prog->id, 'class_schools.school_id' => $school_id])
			->first();

		$allocation = SubjectTeacher::join('subjects as subj', 'subj.id', 'subject_teachers.subject_id')
			->where(['session_term_id' => $inputsesterm, 'class_school_id' => $class_school->id])
			->get();
		foreach ($allocation as $alloc) {
			$array = [];
			if ($alloc->teacher_submit == 'no') {
				array_push($array, $alloc->subject_name);
				return ['subjects' => $array, 'status' => 'no'];
			}
		}
		return ['status' => 'yes'];
	}

	private function get_students_overall_score($school_id, $class_id = null, $class_desc_id = null, $sess_term_id, $prog_id)
	{
		if ($class_desc_id != null) {
			$registration = Registration::without(['school', 'subjects', 'user'])
				->join('course_registrations as cr', 'cr.registration_id', 'registrations.id')
				->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
				->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->join('classes as c', 'c.id', 'cp.classes_id')
				->select('registrations.*')
				->where([
					'registrations.session_term_id' => $sess_term_id,
					'cd.id' => $class_desc_id,
					'cs.school_id' => $school_id,
					'cp.programme_id' => $prog_id
				])->get();
		}
		if ($class_id != null) {
			$registration = Registration::without(['school', 'subjects', 'user'])
				->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
				->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->join('classes as c', 'c.id', 'cp.classes_id')
				->select('registrations.*')
				->where([
					'registrations.session_term_id' => $sess_term_id,
					'c.id' => $class_id,
					'cs.school_id' => $school_id,
					'cp.programme_id' => $prog_id
				])->get();
		}
		$overall_score_array = [];
		$average_score_array = [];
		foreach ($registration as $key => $reg) {
			$course_reg = CourseRegistration::where(['registration_id' => $reg->id, 'session_term_id' => $sess_term_id])->get();
			$total_subject_taken = count($course_reg);
			$total_subjects_score = 0;

			foreach ($course_reg as $key => $value) {
				$result = Result::where(['course_reg_id' => $value->id, 'session_term_id' => $sess_term_id])
					->first();

				$total_score = $result ? $result->ca_total + $result->exam_score : 0.0;
				$total_subjects_score += $total_score;
			}

			$avg_score = $total_subject_taken == 0 ? 0 : round(($total_subjects_score / $total_subject_taken), 2);
			$average_score_array[$reg->user_id] = $avg_score;
			$overall_score_array[$reg->user_id] = $total_subjects_score;
		}
		$all_array = [
			'average_score_array' => $average_score_array,
			'overall_score_array' => $overall_score_array,
			'total_subject' => $total_subject_taken
		];
		return $all_array;
	}

	private function generate_student_arm_position($class_desc_id, $sess_term_id)
	{
		$class_desc_array = [];
		$class_desc_registered =  Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('class_descriptions as cd', 'cs.class_description_id', 'cd.id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->join('divisions as div', 'div.id', 'c.division_id')
			->select('registrations.*')
			->where([
				'registrations.session_term_id' => $sess_term_id,
				'cd.id' => $class_desc_id
			])
			->get();
		foreach ($class_desc_registered as $reg) {
			$class_desc_array[$reg->id] = $reg->student_average;
		}

		$class_arm_position = position_calculator($class_desc_array);

		return $class_arm_position;
	}

	private function generate_all_term_student_arm_position($class_desc_id, $sess_term_id)
	{
		$class_desc_array = [];
		$class_desc_registered =  Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
			->join('class_descriptions as cd', 'cs.class_description_id', 'cd.id')
			->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
			->join('classes as c', 'c.id', '=', 'cp.classes_id')
			->join('divisions as div', 'div.id', 'c.division_id')
			->select('registrations.*')
			->where(['registrations.session_term_id' => $sess_term_id, 'cd.id' => $class_desc_id])
			->get();
		foreach ($class_desc_registered as $reg) {
			$class_desc_array[$reg->id] = $reg->all_term_average;
		}

		$class_arm_position = position_calculator($class_desc_array);

		return $class_arm_position;
	}

	public function getHighestFemaleStudent()
	{
		// this is to get all lgas in Ogun State
		$lgas = DB::select("SELECT * FROM state_lgas where state_id = 27");
		$third_term_id  = 21;

		// $query  = DB::select("
		//     SELECT u.fname, u.userid as learner_id, u.sex, u.religion, u.lname,u.mname, u.email, results.exam_score, results.overall_total, total_score,
		//     s.state_lga_id, sl.lganame as lganame, sl2.lganame as birth_lga, classes.name as class_name FROM `results`
		//     JOIN course_registrations cr on cr.id = results.course_reg_id AND  cr.subject_id = 2
		//     JOIN registrations r on r.id = cr.registration_id AND r.session_term_id = results.session_term_id
		//     JOIN schools s on s.id = r.school_id AND s.school_category = 'public'
		//     JOIN users u ON r.user_id = u.id
		//     LEFT JOIN state_lgas sl2 ON sl2.id = u.lga_id
		//     JOIN state_lgas sl ON sl.id = s.state_lga_id
		//     JOIN class_schools csch ON csch.id = r.class_school_id
		//     JOIN class_descriptions cd on cd.id = csch.class_description_id
		//     JOIN class_programmes cp ON cp.id = cd.class_programme_id
		//     JOIN classes on classes.id = cp.classes_id
		//     WHERE
		//     cr.subject_id = 2 AND r.session_term_id = 21 AND u.sex = 'female' AND classes.id = 12
		//     ORDER BY overall_total desc
		// ");
		$studentWithLG = [];

		foreach ($lgas as $lg) {

			$query2 = DB::select("
                SELECT u.fname, u.userid as learner_id, u.sex, u.religion, u.lname,u.mname, u.email, rs.overall_third_term_total, all_term_total_score,
                s.state_lga_id, sl2.lganame as birth_lga, c.name as class_name,
                s.school_name, s.school_code
                FROM results rs
                JOIN course_registrations cr ON rs.course_reg_id = cr.id
                JOIN registrations r ON cr.registration_id = r.id
                JOIN class_schools cs ON cs.id = r.class_school_id
                JOIN class_descriptions cd on cd.id = cs.class_description_id
                JOIN class_programmes cp ON cp.id = cd.class_programme_id
                JOIN classes c on c.id = cp.classes_id
                JOIN users u ON r.user_id = u.id
                JOIN schools s ON r.school_id = s.id
                LEFT JOIN state_lgas sl2 ON sl2.id = u.lga_id
                WHERE cr.subject_id = 2 AND r.session_term_id = $third_term_id
                AND c.id = 12
                AND rs.overall_third_term_total IS NOT NULL
                AND r.all_term_total_score IS NOT NULL
                AND s.state_lga_id = $lg->id
                AND u.sex = 'female'
                AND s.school_category = 'public' ORDER BY rs.overall_third_term_total DESC, r.all_term_total_score DESC  LIMIT 5
            ");
			$studentWithLG[$lg->lganame] = $query2;
		}
		//   dd($studentWithLG);
		// $studentWithLG = [];
		// foreach($query as $key => $val){
		//     // get student based on state_lga
		//     $studentWithLG[$val->lganame][] = $val;
		// }
		// dd($studentWithLG);

		$sortStudentsPerState = [];
		// sort by highest score from each state
		foreach ($studentWithLG as $k => $val) {
			$sortStudentsPerState[$k][] = [
				$val[0],
				isset($val[1]) ? $val[1] : null,
				isset($val[2]) ? $val[2] : null,
				isset($val[3]) ? $val[3] : null,
				isset($val[4]) ? $val[4] : null,
				// isset($val[5])?$val[5]:null,
				// isset($val[6])?$val[6]:null,
			];
		}

		return view("student_highest_score", ["data" => $sortStudentsPerState]);
	}

	public function getHighestStudentPerSchoolClass()
	{
		// this is to get all lgas in Ogun State
		$schools = DB::select("SELECT * FROM schools where is_model = 'yes'");
		$allClasses = DB::select("SELECT * FROM classes where school_type_code IN ('J_SEC', 'S_SEC')");
		$third_term_id  = 21;

		$studentWithLG = [];

		foreach ($schools as $school) {

			foreach ($allClasses as $class) {
				$query2 = DB::select("
                SELECT u.fname, u.userid as learner_id, u.sex, u.religion, u.lname,u.mname, u.email,  r.all_term_total_score,
                s.state_lga_id, sl2.lganame as birth_lga, c.name as class_name,
                s.school_name, s.school_code
                FROM registrations r
                JOIN class_schools cs ON cs.id = r.class_school_id
                JOIN class_descriptions cd on cd.id = cs.class_description_id
                JOIN class_programmes cp ON cp.id = cd.class_programme_id
                JOIN classes c on c.id = cp.classes_id
                JOIN users u ON r.user_id = u.id
                JOIN schools s ON r.school_id = s.id
                LEFT JOIN state_lgas sl2 ON sl2.id = u.lga_id
                WHERE s.is_model = 'yes' AND  r.session_term_id = $third_term_id
                AND c.id = $class->id
                AND r.all_term_total_score IS NOT NULL
                AND s.id = $school->id
                AND s.school_category = 'public' ORDER BY r.all_term_total_score DESC  LIMIT 5
            ");
				$studentWithLG[$school->school_name . " - " . $school->school_code][$class->name] = $query2;
			}
		}
		// dd($studentWithLG);
		return view("student_highest_score_model_school", ["data" => $studentWithLG]);
	}

	private function getNextClassSchoolId($class_school_id, $prog_id)
	{
		$currentclass  = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
			->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
			->join('classes as cls', 'cls.id', 'cp.classes_id')
			->select('cls.id', 'cd.name', 'class_schools.school_id', 'cls.division_id')
			->where('class_schools.id', $class_school_id)
			->first();

		if ($currentclass) {
			$nextclassId = $currentclass->id + 1;
			$next_class = Classes::find($nextclassId);
			if (!$next_class) {
				return $class_school_id;
			}
			$nextclassorder = $next_class->status == 'inactive' ? $currentclass->id + 2 : $currentclass->id + 1;
			$next_cls = Classes::findOrFail($nextclassorder);

			$next_class_school = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
				->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
				->join('classes as cls', 'cls.id', 'cp.classes_id')
				->select('class_schools.id')
				->where([
					'cls.id' => $nextclassorder,
					'class_schools.school_id' => $currentclass->school_id,
					'cd.name' => $currentclass->name
				]);

			if ($currentclass->division_id == $next_cls->division_id) {
				$next_class_school->where('cp.programme_id', $prog_id);
			}

			return $next_class_school->first()->id ?? NULL;
		}
	}
}
