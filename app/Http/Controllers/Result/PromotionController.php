<?php

namespace App\Http\Controllers\Result;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\ClassSchool;
use App\Models\Programme;
use App\Models\Registration;
use App\Models\Result;
use App\Models\ResultPromotion;
use App\Models\SchoolResultPromotion;
use App\Models\Session;
use App\Models\SessionTerm;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PromotionController extends Controller
{
    //get promotion settings for the result setup homepage
    public function getPromotionConfig(Request $request)
    {

        if ($request->form['use_mark'] == 'no') {
            //get compulsory settings
            $compulsory = ResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'subject_type' => 'compulsory'
            ])
                ->first();
            $subjects = [];

            if ($compulsory) {
                if ($compulsory->subjects != null) {
                    $subject = json_decode($compulsory->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $compulsory->subjects = $subjects;
                }
            }

            //get elective settings
            $elective = ResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'subject_type' => 'elective'
            ])
                ->first();
            $subjects = [];

            if ($elective) {
                if ($elective->subjects != null) {
                    $subject = json_decode($elective->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $elective->subjects = $subjects;
                }
            }

            //get trade settings
            $trade = ResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'subject_type' => 'trade'
            ])
                ->first();
            $subjects = [];

            if ($trade) {
                if ($trade->subjects != null) {
                    $subject = json_decode($trade->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $trade->subjects = $subjects;
                }
            }
            return response()->json(['compulsory' => $compulsory, 'elective' => $elective, 'trade' => $trade]);
        } elseif ($request->form['use_mark'] == 'yes') {
            //get cummulative mark settings
            $cummulative_mark = ResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                ['cummulative_mark', '!=', null]
            ])->first();
            return response()->json(['cummulative_mark' => $cummulative_mark]);
        }
    }

    //search subject based on programme
    public function searchsubject(Request $request)
    {
        $subjects = DB::table('programme_subjects as ps')
            ->join('programmes as p', 'ps.programme_id', 'p.id')
            ->join('subjects as s', 's.id', 'ps.subject_id')
            ->where('p.id', $request->prog_id)
            ->where('s.subject_name', 'like', "%$request->qry%")
            ->select('s.*')
            ->limit(5)->get();

        return $subjects;
    }

    //get promotion settings for edit view based on subject type
    public function getEditPromotion(Request $request)
    {
        $settings = ResultPromotion::where([
            'session_id' => $request->ses_id,
            'programme_id' => $request->prog_id,
            'subject_type' => $request->subj_type
        ])->first();

        $subjects = [];

        if ($settings) {
            if ($settings->subjects != null) {
                $subject = json_decode($settings->subjects);
                foreach ($subject as $key => $subj) {
                    $subj_id = Subject::where('id', $subj)->first();
                    array_push($subjects, $subj_id);
                }
                $settings->subjects = $subjects;
            }
            return response()->json(['data' => $settings], 200);
        }
        return response()->json(['data' => ''], 400);
    }

    //save promotion settings
    public function editPromotion(Request $request)
    {
        $validatedData = $request->validate([
            'prog_id' => 'required',
            'ses_id' => 'required',
            'form.total_subj' => 'required',
            'form.pass_mark' => 'required',
        ]);
        if ($request->has('subject')) {

            //delete cummulative mark if it exists
            $cum_mark = ResultPromotion::where([
                'programme_id' => $request->prog_id,
                'session_id' => $request->ses_id,
                ['cummulative_mark', '!=', null]
            ])->first();

            if ($cum_mark) {
                $cum_mark->delete();
            }
            //create record in DB
            $subj_id = [];
            foreach ($request->input('subject') as $key => $subj) {
                array_push($subj_id, (int)$subj['id']);
            }

            //check if the total no of subjects is not more than the subjects selected
            if (count($subj_id) < $request->form['total_subj']) {
                return response()->json(['message' => 'Not enough subjects selected'], 422);
            }

            $settings = ResultPromotion::firstOrNew([
                'programme_id' => $request->prog_id,
                'session_id' => $request->ses_id,
                'subject_type' => $request->subj_type,
            ]);
            $settings->total_subj = $request->form['total_subj'];
            $settings->pass_mark = $request->form['pass_mark'];
            $settings->subjects = json_encode($subj_id);
            $settings->save();
            return true;
        } else {
            return response()->json(['message' => 'No subject was selected'], 422);
        }
    }

    //save cummulative mark
    public function saveCummulative(Request $request)
    {
        $validatedData = $request->validate([
            'form.prog_id' => 'required',
            'form.ses_id' => 'required',
            'cummulative_mark' => 'required',
        ]);

        //delete settings if it exists
        $cum_mark = ResultPromotion::where([
            'programme_id' => $request->form['prog_id'],
            'session_id' => $request->form['ses_id'],
            ['cummulative_mark', null]
        ])->get();

        if ($cum_mark) {
            foreach ($cum_mark as $key => $cum) {
                $cum->delete();
            }
        }

        $settings = ResultPromotion::firstOrNew([
            'programme_id' => $request->form['prog_id'],
            'session_id' => $request->form['ses_id'],
        ]);
        $settings->cummulative_mark = $request->cummulative_mark;
        $settings->save();


        return true;
    }

    /**
     * =====================================================================
     *         School-based promotion settings
     * =====================================================================
     */
    public function spaIndex()
    {
        return Inertia::render('Result/Settings/SchoolAdmin/Index');
    }

    //get promotion settings for the school promotion setup homepage
    // public function getSchoolPromotionConfig(Request $request)
    // {

    //     if ($request->form['use_mark'] == 'no') {
    //         //get compulsory settings
    //         $compulsory = SchoolResultPromotion::where([
    //             'session_id' => $request->form['ses_id'],
    //             'programme_id' => $request->form['prog_id'],
    //             'school_id' => $request->form['school_id'],
    //             'subject_type' => 'compulsory'
    //         ])
    //             ->first();
    //         $subjects = [];

    //         if ($compulsory) {
    //             if ($compulsory->subjects != null) {
    //                 $subject = json_decode($compulsory->subjects);
    //                 foreach ($subject as $key => $subj) {
    //                     $subj_id = Subject::where('id', $subj)->first();
    //                     array_push($subjects, $subj_id);
    //                 }
    //                 $compulsory->subjects = $subjects;
    //             }
    //         }

    //         //get elective settings
    //         $elective = SchoolResultPromotion::where([
    //             'session_id' => $request->form['ses_id'],
    //             'programme_id' => $request->form['prog_id'],
    //             'school_id' => $request->form['school_id'],
    //             'subject_type' => 'elective'
    //         ])
    //             ->first();
    //         $subjects = [];

    //         if ($elective) {
    //             if ($elective->subjects != null) {
    //                 $subject = json_decode($elective->subjects);
    //                 foreach ($subject as $key => $subj) {
    //                     $subj_id = Subject::where('id', $subj)->first();
    //                     array_push($subjects, $subj_id);
    //                 }
    //                 $elective->subjects = $subjects;
    //             }
    //         }

    //         //get trade settings
    //         $trade = SchoolResultPromotion::where([
    //             'session_id' => $request->form['ses_id'],
    //             'programme_id' => $request->form['prog_id'],
    //             'school_id' => $request->form['school_id'],
    //             'subject_type' => 'trade'
    //         ])
    //             ->first();
    //         $subjects = [];

    //         if ($trade) {
    //             if ($trade->subjects != null) {
    //                 $subject = json_decode($trade->subjects);
    //                 foreach ($subject as $key => $subj) {
    //                     $subj_id = Subject::where('id', $subj)->first();
    //                     array_push($subjects, $subj_id);
    //                 }
    //                 $trade->subjects = $subjects;
    //             }
    //         }
    //         return response()->json(['compulsory' => $compulsory, 'elective' => $elective, 'trade' => $trade]);
    //     } elseif ($request->form['use_mark'] == 'yes') {
    //         //get cummulative mark settings
    //         $cummulative_mark = SchoolResultPromotion::where([
    //             'session_id' => $request->form['ses_id'],
    //             'programme_id' => $request->form['prog_id'],
    //             'school_id' => $request->form['school_id'],
    //             ['cummulative_mark', '!=', null]
    //         ])->first();
    //     }

    //     return response()->json(['cummulative_mark' => $cummulative_mark]);
    // }


    public function getSchoolPromotionConfig(Request $request)
    {
        if ($request->form['use_mark'] == 'no') {
            // Compulsory subjects handling
            $result_promotion = ResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'subject_type' => 'compulsory'
            ])->first();

            $result_subjects = [];
            if ($result_promotion && $result_promotion->subjects != null) {
                $result_subjects = json_decode($result_promotion->subjects, true) ?? [];
                if (!is_array($result_subjects)) {
                    $result_subjects = [];
                }
            }

            $compulsory = SchoolResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'school_id' => $request->form['school_id'],
                'subject_type' => 'compulsory'
            ])->first();

            $subjects = [];
            $subject_ids = $result_subjects;

            if ($compulsory && $compulsory->subjects != null) {
                $decoded_subjects = json_decode($compulsory->subjects, true);
                $school_subjects = is_array($decoded_subjects) ? array_values($decoded_subjects) : [];

                $additional_subjects = array_diff($school_subjects, $result_subjects);
                $subject_ids = array_unique(array_merge($result_subjects, $additional_subjects));
            }

            foreach ($subject_ids as $subj_id) {
                $subject = Subject::where('id', $subj_id)->first();
                if ($subject) {
                    array_push($subjects, $subject);
                }
            }

            if ($compulsory) {
                $compulsory->subjects = $subject_ids;
                $compulsory->total_subj = count($subject_ids);
                $compulsory->subjects = $subjects;
            } else {
                $compulsory = SchoolResultPromotion::create([
                    'session_id' => $request->form['ses_id'],
                    'programme_id' => $request->form['prog_id'],
                    'school_id' => $request->form['school_id'],
                    'subject_type' => 'compulsory',
                    'subjects' => json_encode($subject_ids),
                    'total_subj' => count($subject_ids),
                    'pass_mark' => $result_promotion->pass_mark ?? NULL,
                ]);
                $compulsory->subjects = $subjects;
            }

            // Elective subjects handling
            $result_promotion_elective = ResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'subject_type' => 'elective'
            ])->first();

            $result_subjects_elective = [];
            if ($result_promotion_elective && $result_promotion_elective->subjects != null) {
                $result_subjects_elective = json_decode($result_promotion_elective->subjects, true) ?? [];
                if (!is_array($result_subjects_elective)) {
                    $result_subjects_elective = [];
                }
            }

            $elective = SchoolResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'school_id' => $request->form['school_id'],
                'subject_type' => 'elective'
            ])->first();

            $subjects = [];
            $subject_ids = $result_subjects_elective;

            if ($elective && $elective->subjects != null) {
                $decoded_subjects = json_decode($elective->subjects, true);
                $school_subjects = is_array($decoded_subjects) ? array_values($decoded_subjects) : [];

                $additional_subjects = array_diff($school_subjects, $result_subjects_elective);
                $subject_ids = array_unique(array_merge($result_subjects_elective, $additional_subjects));
            }

            foreach ($subject_ids as $subj_id) {
                $subject = Subject::where('id', $subj_id)->first();
                if ($subject) {
                    array_push($subjects, $subject);
                }
            }

            if ($elective) {
                $elective->subjects = $subject_ids;
                $elective->total_subj = count($subject_ids);
                $elective->subjects = $subjects;
            } else {
                $elective = SchoolResultPromotion::create([
                    'session_id' => $request->form['ses_id'],
                    'programme_id' => $request->form['prog_id'],
                    'school_id' => $request->form['school_id'],
                    'subject_type' => 'elective',
                    'subjects' => json_encode($subject_ids),
                    'total_subj' => count($subject_ids),
                    'pass_mark' => $result_promotion_elective->pass_mark ?? NULL,
                ]);
                $elective->subjects = $subjects;
            }

            // Trade subjects handling
            $result_promotion_trade = ResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'subject_type' => 'trade'
            ])->first();

            $result_subjects_trade = [];
            if ($result_promotion_trade && $result_promotion_trade->subjects != null) {
                $result_subjects_trade = json_decode($result_promotion_trade->subjects, true) ?? [];
                if (!is_array($result_subjects_trade)) {
                    $result_subjects_trade = [];
                }
            }

            $trade = SchoolResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'school_id' => $request->form['school_id'],
                'subject_type' => 'trade'
            ])->first();

            $subjects = [];
            $subject_ids = $result_subjects_trade;

            if ($trade && $trade->subjects != null) {
                $decoded_subjects = json_decode($trade->subjects, true);
                $school_subjects = is_array($decoded_subjects) ? array_values($decoded_subjects) : [];

                $additional_subjects = array_diff($school_subjects, $result_subjects_trade);
                $subject_ids = array_unique(array_merge($result_subjects_trade, $additional_subjects));
            }

            foreach ($subject_ids as $subj_id) {
                $subject = Subject::where('id', $subj_id)->first();
                if ($subject) {
                    array_push($subjects, $subject);
                }
            }

            if ($trade) {
                $trade->subjects = $subject_ids;
                $trade->total_subj = count($subject_ids);
                $trade->save();
                $trade->subjects = $subjects;
            } else {
                $trade = SchoolResultPromotion::create([
                    'session_id' => $request->form['ses_id'],
                    'programme_id' => $request->form['prog_id'],
                    'school_id' => $request->form['school_id'],
                    'subject_type' => 'trade',
                    'subjects' => json_encode($subject_ids),
                    'total_subj' => count($subject_ids),
                    'pass_mark' => $result_promotion_trade->pass_mark ?? NULL,
                ]);
                $trade->subjects = $subjects;
            }

            return response()->json(['compulsory' => $compulsory, 'elective' => $elective, 'trade' => $trade]);
        } elseif ($request->form['use_mark'] == 'yes') {
            // Get cumulative mark settings
            // $cummulative_mark = SchoolResultPromotion::join('result_promotions as rp', 'rp.programme_id', 'school_result_promotions.programme_id')->where([
            //     'rp.session_id' => $request->form['ses_id'],
            //     'rp.programme_id' => $request->form['prog_id'],
            //     ['rp.cummulative_mark', '!=', null]
            // ])->select('rp.cummulative_mark')->first();
            $cummulative_mark = SchoolResultPromotion::where([
                'session_id' => $request->form['ses_id'],
                'programme_id' => $request->form['prog_id'],
                'school_id' => $request->form['school_id'],
            ])->whereNotNull('pass_mark')->select('pass_mark as cummulative_mark')->first();

            if (!$cummulative_mark) {
                $cummulative_mark = ResultPromotion::where([
                    'session_id' => $request->form['ses_id'],
                    'programme_id' => $request->form['prog_id'],
                ])->whereNotNull('pass_mark')->select('pass_mark as cummulative_mark')->first();
            }

            return response()->json(['cummulative_mark' => $cummulative_mark]);
        }
    }

    //search subject based on school programme
    public function searchSchoolSubject(Request $request)
    {
        $subjects = DB::table('school_programme_subjects as sps')
            ->join('programmes as p', 'sps.programme_id', 'p.id')
            ->join('subjects as s', 's.id', 'sps.subject_id')
            ->where(['p.id' => $request->prog_id, 'sps.school_id' => $request->school_id])
            ->where('s.subject_name', 'like', "%$request->qry%")
            ->select('s.*')
            ->limit(5)->get();

        return $subjects;
    }

    //save cummulative mark
    public function saveSchoolCummulative(Request $request)
    {
        $validatedData = $request->validate([
            'form.prog_id' => 'required',
            'form.ses_id' => 'required',
            'cummulative_mark' => 'required',
        ]);

        //delete settings if it exists
        $cum_mark = SchoolResultPromotion::where([
            'programme_id' => $request->form['prog_id'],
            'session_id' => $request->form['ses_id'],
            ['cummulative_mark', null],
            'school_id' =>  $request->form['school_id']
        ])->get();

        if ($cum_mark) {
            foreach ($cum_mark as $key => $cum) {
                $cum->delete();
            }
        }

        $settings = SchoolResultPromotion::firstOrNew([
            'programme_id' => $request->form['prog_id'],
            'session_id' => $request->form['ses_id'],
            'school_id' =>  $request->form['school_id']
        ]);
        $settings->cummulative_mark = $request->cummulative_mark;
        $settings->save();


        return true;
    }

    //get school promotion settings for edit view based on subject type
    public function getEditSchoolPromotion(Request $request)
    {
        $settings = SchoolResultPromotion::where([
            'session_id' => $request->ses_id,
            'programme_id' => $request->prog_id,
            'subject_type' => $request->subj_type,
            'school_id' => $request->school_id
        ])->first();

        $subjects = [];

        if ($settings) {
            if ($settings->subjects != null) {
                $subject = json_decode($settings->subjects);
                foreach ($subject as $key => $subj) {
                    $subj_id = Subject::where('id', $subj)->first();
                    array_push($subjects, $subj_id);
                }
                $settings->subjects = $subjects;
            }
            return response()->json(['data' => $settings], 200);
        }
        return response()->json(['data' => ''], 400);
    }

    //save school promotion settings
    public function editSchoolPromotion(Request $request)
    {
        $validatedData = $request->validate([
            'prog_id' => 'required',
            'ses_id' => 'required',
            'form.total_subj' => 'required',
            'form.pass_mark' => 'required',
        ]);
        if ($request->has('subject')) {

            //delete cummulative mark if it exists
            $cum_mark = SchoolResultPromotion::where([
                'programme_id' => $request->prog_id,
                'session_id' => $request->ses_id,
                'school_id' => $request->school_id,
                ['cummulative_mark', '!=', null]
            ])->first();

            if ($cum_mark) {
                $cum_mark->delete();
            }
            //create record in DB
            $subj_id = [];
            foreach ($request->input('subject') as $key => $subj) {
                array_push($subj_id, (int)$subj['id']);
            }

            //check if the total no of subjects is not more than the subjects selected
            if (count($subj_id) < $request->form['total_subj']) {
                return response()->json(['message' => 'Not enough subjects selected'], 422);
            }

            $settings = SchoolResultPromotion::firstOrNew([
                'programme_id' => $request->prog_id,
                'session_id' => $request->ses_id,
                'subject_type' => $request->subj_type,
                'school_id' => $request->school_id
            ]);
            $settings->total_subj = $request->form['total_subj'];
            $settings->pass_mark = $request->form['pass_mark'];
            $settings->subjects = json_encode($subj_id);
            $settings->save();
            return true;
        } else {
            return response()->json(['message' => 'No subject was selected'], 422);
        }
    }

    //  fetch default government promotion settings
    public function fetchGovernmentSettings(Request $request)
    {
        $prog = null;
        $sess = null;
        $sett = ResultPromotion::where(['session_id' => $request->sessId, 'programme_id' => $request->progId])->first();

        if ($sett && $sett->cummulative_mark == null) {
            $prog = Programme::select('name')->where('id', $request->progId)->first();
            $sess = Session::select('session_name')->where('id', $request->sessId)->first();

            //get compulsory settings
            $compulsory = ResultPromotion::where([
                'session_id' => $request->sessId,
                'programme_id' => $request->progId,
                'subject_type' => 'compulsory'
            ])
                ->first();
            $subjects = [];

            if ($compulsory) {
                if ($compulsory->subjects != null) {
                    $subject = json_decode($compulsory->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $compulsory->subjects = $subjects;
                }
            }

            //get elective settings
            $elective = ResultPromotion::where([
                'session_id' => $request->sessId,
                'programme_id' => $request->progId,
                'subject_type' => 'elective'
            ])
                ->first();
            $subjects = [];

            if ($elective) {
                if ($elective->subjects != null) {
                    $subject = json_decode($elective->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $elective->subjects = $subjects;
                }
            }

            //get trade settings
            $trade = ResultPromotion::where([
                'session_id' => $request->sessId,
                'programme_id' => $request->progId,
                'subject_type' => 'trade'
            ])
                ->first();
            $subjects = [];

            if ($trade) {
                if ($trade->subjects != null) {
                    $subject = json_decode($trade->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $trade->subjects = $subjects;
                }
            }
            return response()->json(['programme' => $prog, 'session' => $sess, 'compulsory' => $compulsory, 'elective' => $elective, 'trade' => $trade]);
        } elseif ($sett && $sett->cummulative_mark != null) {
            //get cummulative mark settings
            $cummulative_mark = ResultPromotion::where([
                'session_id' => $request->sessId,
                'programme_id' => $request->progId,
                ['cummulative_mark', '!=', null]
            ])->first();
            return response()->json(['cummulative_mark' => $cummulative_mark]);
        }
    }
    //======= end of school-based promotion settings========================


    //  function to get promotion list
    public function get_promotion_list(Request $request)
    {

        $ses_term = $request->session_term_id;
        $check_term = SessionTerm::where('id', $ses_term)->first();
        $prog_id = $request->programme_id;
        $class_id = $request->classId;
        $statusz = in_array($class_id, [10, 13, 16]) ? 'graduated' : 'promoted';

        // check if school has promotion settings
        $check_school_settings = SchoolResultPromotion::where('school_id', $request->school_id)->first();

        //if yes ,
        // if($check_school_settings) {
        //     return 1111;
        //     //for cummulative
        //     $cum_mark = SchoolResultPromotion::where([
        //         'session_id' => $check_term->session_id,
        //         'programme_id' => $prog_id,
        //         'school_id' => $request->school_id,
        //         ['cummulative_mark', '!=', null]
        //     ])->first();

        //     //for compulsory
        //     $compulsory = SchoolResultPromotion::where([
        //         'session_id' => $check_term->session_id,
        //         'programme_id' => $prog_id,
        //         'school_id' => $request->school_id,
        //         'subject_type' => 'compulsory'
        //     ])->first();

        //     //for elective
        //     $elective = SchoolResultPromotion::where([
        //         'session_id' => $check_term->session_id,
        //         'programme_id' => $prog_id,
        //         'school_id' => $request->school_id,
        //         'subject_type' => 'elective'
        //     ])->first();

        //     //for trade
        //     $trade = SchoolResultPromotion::where([
        //         'session_id' => $check_term->session_id,
        //         'programme_id' => $prog_id,
        //         'school_id' => $request->school_id,
        //         'subject_type' => 'trade'
        //     ])->first();
        // }
        //  if no, use Government default settings
        //else {
        //for cummulative
        $cum_mark = ResultPromotion::where([
            'session_id' => $check_term->session_id,
            'programme_id' => $prog_id,
            ['cummulative_mark', '!=', null]
        ])->first();

        //for compulsory
        $compulsory = ResultPromotion::where([
            'session_id' => $check_term->session_id,
            'programme_id' => $prog_id,
            'subject_type' => 'compulsory'
        ])->first();

        //for elective
        $elective = ResultPromotion::where([
            'session_id' => $check_term->session_id,
            'programme_id' => $prog_id,
            'subject_type' => 'elective'
        ])->first();

        //for trade
        $trade = ResultPromotion::where([
            'session_id' => $check_term->session_id,
            'programme_id' => $prog_id,
            'subject_type' => 'trade'
        ])->first();
        //}

        $students = Registration::without(['user', 'subjects', 'class_school'])->join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
            ->where([
                'registrations.session_term_id' => $ses_term,
                'cp.programme_id' => $prog_id,
                'cp.classes_id' => $class_id,
                'registrations.school_id' => $request->school_id
            ])
            ->select('registrations.*')
            ->get();

        foreach ($students as $student => $value) {
            $student_result =  Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
                ->where('cr.registration_id', $value['id']);


            //check based on the promotion setting
            if ($cum_mark) {
                $total_score = $student_result->sum('overall_third_term_total');
                $obtainable_score = $student_result->count() * 100;
                $obtainable_score ? $student_average = $total_score / $obtainable_score * 100 : $student_average = 0;

                if ($student_average < $cum_mark->cummulative_mark) {
                    $value->update([
                        'promotion_recommendation' => 'not promoted'
                    ]);
                } else {
                    $value->update([
                        'promotion_recommendation' => $statusz
                    ]);
                }
            } else {
                $promotion_status = [];
                //for compulsory settings
                if ($compulsory) {
                    if ($compulsory->subjects != null) {
                        $num = 0;
                        $subject = json_decode($compulsory->subjects);
                        foreach ($subject as $key => $subj) {
                            $student_single_subject = Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
                                ->where(['cr.registration_id' => $value['id'], 'cr.subject_id' => $subj])->first();
                            if ($student_single_subject && $student_single_subject->overall_third_term_total != null && round($student_single_subject->overall_third_term_total) >= $compulsory->pass_mark) {
                                $num++;
                            }
                        }

                        if ($num >= $compulsory->total_subj) {
                            array_push($promotion_status, true);
                        } else {
                            array_push($promotion_status, false);
                        }
                    }
                }

                //for elective settings
                if ($elective) {
                    if ($elective->subjects != null) {
                        $num = 0;
                        $subject = json_decode($elective->subjects);
                        foreach ($subject as $key => $subj) {
                            $student_single_subject = Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
                                ->where(['cr.registration_id' => $value['id'], 'cr.subject_id' => $subj])->first();
                            if ($student_single_subject && $student_single_subject->overall_third_term_total != null && round($student_single_subject->overall_third_term_total) >= $elective->pass_mark) {
                                $num++;
                            }
                        }

                        if ($num >= $elective->total_subj) {
                            array_push($promotion_status, true);
                        } else {
                            array_push($promotion_status, false);
                        }
                    }
                }

                //for trade settings
                if ($trade) {
                    if ($trade->subjects != null) {
                        $num = 0;
                        $subject = json_decode($trade->subjects);
                        foreach ($subject as $key => $subj) {
                            $student_single_subject = Result::join('course_registrations as cr', 'cr.id', 'results.course_reg_id')
                                ->where(['cr.registration_id' => $value['id'], 'cr.subject_id' => $subj])->first();
                            if ($student_single_subject && $student_single_subject->overall_third_term_total != null && round($student_single_subject->overall_third_term_total) >= $trade->pass_mark) {
                                $num++;
                            }
                        }

                        if ($num >= $trade->total_subj) {
                            array_push($promotion_status, true);
                        } else {
                            array_push($promotion_status, false);
                        }
                    }
                }

                //recommend based on performance
                if (in_array(false, $promotion_status)) {
                    $value->update([
                        'promotion_recommendation' => 'not promoted'
                    ]);
                } else {
                    $value->update([
                        'promotion_recommendation' => $statusz
                    ]);
                }
            }
        }
    }

    //function to edit promotion status for a student
    public function changeStudentPromotion(Request $request)
    {
        $reg = Registration::findOrFail($request->input('reg.id'));
        $reg->promotion_recommendation = $request->input('status');
        $reg->save();

        return $request->input('status');
    }

    //get next class of students
    public function next_class(Request $request)
    {
        try {
            $currentclass  = Classes::findOrFail($request->classId);
            if ($currentclass) {
                $nextclassId = $currentclass->id + 1;
                $next_class = Classes::findOrFail($nextclassId);
                $nextclassorder = $next_class->status == 'inactive' ? $currentclass->id + 2 : $currentclass->id + 1;
                $next_cls = Classes::findOrFail($nextclassorder);

                $classes = ClassSchool::join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('classes as cls', 'cls.id', 'cp.classes_id')
                    ->select('class_schools.id', 'cd.name as arm_name', 'cls.name as class_name')
                    ->where([
                        'cls.id' => $nextclassorder,
                        'class_schools.school_id' => $request->school_id
                    ]);
                if ($currentclass->division_id == $next_cls->division_id) {
                    $classes->where('cp.programme_id', $request->programme_id);
                }
                if ($classes) {
                    return $classes->get();
                }
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    //func to use recommendation
    public function use_recommendation(Request $request)
    {

        //get current session
        $cur_ses = SessionTerm::findOrFail($request->input('filter.session_term_id'));

        //check if next session has been created
        $next_ses = $cur_ses->session_id + 1;

        $next_ses_term = SessionTerm::where(['session_id' => $next_ses, 'term_id' => 1])->first();

        //check if next term exists and create it if its hasnt
        if (!$next_ses_term) {
            $next_ses_term = SessionTerm::create([
                'session_id' => $next_ses,
                'term_id' => 1,
                'status' => 'inactive'
            ]);
        }
        $class_id = $class_id = $request->filter['classId'];
        $prev_reg = session("class-$class_id")['registrations'];
        //register promoted students for next session term
        foreach ($request->input('nextclass') as $key => $class) {
            if ($class) {
                $stud_details = Registration::where('id', $prev_reg[$key]['id'])->first();
                $promotedClass =  $class;
                if ($stud_details->promotion_recommendation == 'not promoted') {
                    $promotedClass = $stud_details->class_school_id;
                }

                // $next_reg = Registration::firstOrNew([
                //     'user_id' => $stud_details->user_id,
                //     'session_term_id' => $next_ses_term->id,
                // ]);
                // $next_reg->school_id = $request->input('filter.school_id');
                // $next_reg->class_school_id = $promotedClass;
                // $next_reg->save();

                $next_reg = Registration::where('user_id', $stud_details->user_id)
                    ->where('session_term_id',  $next_ses_term->id)
                    ->first();

                if ($next_reg) {
                    $next_reg->school_id = $request->input('filter.school_id');
                    $next_reg->class_school_id = $promotedClass;
                } else {
                    $next_reg = new Registration();
                    $next_reg->user_id = $stud_details->user_id;
                    $next_reg->session_term_id =  $next_ses_term->id;
                    $next_reg->school_id = $request->input('filter.school_id');
                    $next_reg->class_school_id = $promotedClass;
                }

                $next_reg->save();

                $stud_details->next_class_school = $promotedClass;
                $stud_details->save();
            }
        }
        return true;
    }
}
