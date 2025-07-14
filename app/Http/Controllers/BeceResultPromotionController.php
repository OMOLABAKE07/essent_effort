<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\BeceApplicantPlacement;
use App\Models\BeceExamResult;
use App\Models\BeceResultPromotion;
use App\Models\NewBece;
use App\Models\NewBeceExamResult;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;

class BeceResultPromotionController extends Controller
{
    public function resultSetup(Request $request)
    {
        return Inertia::render("LearnersEnrollment/Bece/Admin/Setup/Result/Index");
    }

    public function resultAnalysis(Request $request)
    {
        return Inertia::render("LearnersEnrollment/Bece/Admin/Setup/Result/resultAnalysis");
    }

    public function getResultAnalysis(Request $request)
    {
        try {
            $results =  DB::table('new_bece_exam_results as nber')
                ->join('subjects as s', 'nber.subject_id', '=', 's.id')
                ->select(
                    's.subject_name',
                    DB::raw('SUM(CASE WHEN nber.total_score > 0 THEN 1 ELSE 0 END) AS tot_cadidate'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 0 AND 4 OR nber.total_score IS NULL THEN 1 ELSE 0 END) AS `0_4`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 5 AND 9 THEN 1 ELSE 0 END) AS `5_9`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 10 AND 14 THEN 1 ELSE 0 END) AS `10_14`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 15 AND 19 THEN 1 ELSE 0 END) AS `15_19`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 20 AND 24 THEN 1 ELSE 0 END) AS `20_24`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 25 AND 29 THEN 1 ELSE 0 END) AS `25_29`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 30 AND 34 THEN 1 ELSE 0 END) AS `30_34`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 35 AND 39 THEN 1 ELSE 0 END) AS `35_39`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 40 AND 44 THEN 1 ELSE 0 END) AS `40_44`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 45 AND 49 THEN 1 ELSE 0 END) AS `45_49`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 50 AND 54 THEN 1 ELSE 0 END) AS `50_54`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 55 AND 59 THEN 1 ELSE 0 END) AS `55_59`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 60 AND 64 THEN 1 ELSE 0 END) AS `60_64`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 65 AND 69 THEN 1 ELSE 0 END) AS `65_69`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 70 AND 74 THEN 1 ELSE 0 END) AS `70_74`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 75 AND 79 THEN 1 ELSE 0 END) AS `75_79`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 80 AND 84 THEN 1 ELSE 0 END) AS `80_84`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 85 AND 89 THEN 1 ELSE 0 END) AS `85_89`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 90 AND 94 THEN 1 ELSE 0 END) AS `90_94`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 95 AND 99 THEN 1 ELSE 0 END) AS `95_99`'),
                    DB::raw('SUM(CASE WHEN nber.total_score = 100 THEN 1 ELSE 0 END) AS `100`')

                )
                ->where('nber.admission_id', $request->admission_id)
                ->whereNotNull('nber.total_score')
                ->groupBy('nber.subject_id')
                ->get();
            return response()->json(['data' => $results]);
        } catch (\Exception $e) {
            return response()->json([$e->getMessage()]);
        }
    }

    public function generateResultCSV(Request $request)
    {
        try {
            $results =  DB::table('new_bece_exam_results as nber')
                ->join('subjects as s', 'nber.subject_id', '=', 's.id')
                ->select(
                    's.subject_name',
                    DB::raw('SUM(CASE WHEN nber.total_score > 0 THEN 1 ELSE 0 END) AS tot_cadidate'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 0 AND 4 OR nber.total_score IS NULL THEN 1 ELSE 0 END) AS `0_4`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 5 AND 9 THEN 1 ELSE 0 END) AS `5_9`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 10 AND 14 THEN 1 ELSE 0 END) AS `10_14`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 15 AND 19 THEN 1 ELSE 0 END) AS `15_19`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 20 AND 24 THEN 1 ELSE 0 END) AS `20_24`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 25 AND 29 THEN 1 ELSE 0 END) AS `25_29`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 30 AND 34 THEN 1 ELSE 0 END) AS `30_34`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 35 AND 39 THEN 1 ELSE 0 END) AS `35_39`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 40 AND 44 THEN 1 ELSE 0 END) AS `40_44`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 45 AND 49 THEN 1 ELSE 0 END) AS `45_49`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 50 AND 54 THEN 1 ELSE 0 END) AS `50_54`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 55 AND 59 THEN 1 ELSE 0 END) AS `55_59`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 60 AND 64 THEN 1 ELSE 0 END) AS `60_64`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 65 AND 69 THEN 1 ELSE 0 END) AS `65_69`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 70 AND 74 THEN 1 ELSE 0 END) AS `70_74`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 75 AND 79 THEN 1 ELSE 0 END) AS `75_79`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 80 AND 84 THEN 1 ELSE 0 END) AS `80_84`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 85 AND 89 THEN 1 ELSE 0 END) AS `85_89`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 90 AND 94 THEN 1 ELSE 0 END) AS `90_94`'),
                    DB::raw('SUM(CASE WHEN nber.total_score BETWEEN 95 AND 99 THEN 1 ELSE 0 END) AS `95_99`'),
                    DB::raw('SUM(CASE WHEN nber.total_score = 100 THEN 1 ELSE 0 END) AS `100`')

                )
                ->where('nber.admission_id', $request->filters['admission_id'])
                ->whereNotNull('nber.total_score')
                ->groupBy('nber.subject_id')
                ->get();
            $csvData = $this->generateCSV($results);

            // Set the file name and headers
            $filename = 'data.csv';
            $headers = array(
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            );

            // Generate the response with the file and headers
            return Response::make($csvData, 200, $headers);
        } catch (\Exception $e) {
            return response()->json([$e->getMessage()]);
        }
    }

    private function generateCSV($results)
    {
        $keys = [];
        foreach ($results[0] as $key => $value) {
            if ($key !== 'subject_name' && $key !== 'tot_cadidate') {
                array_push($keys, $key);
            }
        }
        // return $results;
        $output = fopen('php://temp', 'w');
        // Write the header row
        fputcsv($output, [
            'BECE Results Analysis'
        ]);
        $head = ['Subject Name', 'Total Candidates'];
        $header = array_merge($head, $keys);
        fputcsv($output, $header); // Replace with your column names
        // Write the data rows
        $data = [];
        foreach ($results as $result) {
            foreach ($keys as $key) {
                array_push($data, $result->$key);
            }
        }
        foreach ($results as $index => $item) {
            $rowData = [
                $item->subject_name,
                $item->tot_cadidate,
            ];
            $rowData = array_merge($rowData, array_slice($data, $index * count($keys), count($keys)));

            fputcsv($output, $rowData);
        }
        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        return $csvData;
    }

    public function getEditPromotion(Request $request)
    {
        $settings = BeceResultPromotion::where([
            'admission_id' => $request->admission_id,
            'subject_type' => $request->subj_type
        ])->first();

        $subjects = [];

        if ($settings) {
            if ($settings->subjects != null) {
                $subject = ($settings->subjects);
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

    //search subject based on programme
    public function searchsubject(Request $request)
    {
        $subjects = DB::table('programme_subjects as ps')
            ->join('programmes as p', 'ps.programme_id', 'p.id')
            ->join('subjects as s', 's.id', 'ps.subject_id')
            ->where('p.id', 4)
            ->where('s.subject_name', 'like', "%$request->qry%")
            ->select('s.*')
            ->limit(5)->get();

        return $subjects;
    }

    //save promotion settings
    public function editPromotion(Request $request)
    {
        $validatedData = $request->validate([
            'admission_id' => 'required',
            'form.total_subj' => 'required',
            'form.pass_mark' => 'required',
        ]);
        if ($request->has('subject')) {

            //delete cummulative mark if it exists
            $cum_mark = BeceResultPromotion::where([
                'admission_id' => $request->admission_id,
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

            $settings = BeceResultPromotion::firstOrNew([
                'admission_id' => $request->admission_id,
                'subject_type' => $request->subj_type,
            ]);
            $settings->total_subj = $request->form['total_subj'];
            $settings->pass_mark = $request->form['pass_mark'];
            $settings->subjects = $subj_id;
            $settings->save();
            return true;
        } else {
            return response()->json(['message' => 'No subject was selected'], 422);
        }
    }

    public function getPromotionConfig(Request $request)
    {

        if ($request->form['use_mark'] == 'no') {
            //get compulsory settings
            $compulsory = BeceResultPromotion::where([
                'admission_id' => $request->form['admission_id'],
                'subject_type' => 'compulsory'
            ])
                ->first();

            $subjects = [];

            if ($compulsory) {
                if ($compulsory->subjects != null) {
                    $subject = ($compulsory->subjects);
                    foreach ($subject as $key => $subj) {

                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $compulsory->subjects = $subjects;
                }
            }

            //get elective settings
            $elective = BeceResultPromotion::where([
                'admission_id' => $request->form['admission_id'],
                'subject_type' => 'elective'
            ])
                ->first();
            $subjects = [];

            if ($elective) {
                if ($elective->subjects != null) {
                    $subject = ($elective->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $elective->subjects = $subjects;
                }
            }

            //get trade settings
            $trade = BeceResultPromotion::where([
                'admission_id' => $request->form['admission_id'],
                'subject_type' => 'trade'
            ])
                ->first();
            $subjects = [];

            if ($trade) {
                if ($trade->subjects != null) {
                    $subject = ($trade->subjects);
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
            $cummulative_mark = BeceResultPromotion::where([
                'admission_id' => $request->form['admission_id'],
                ['cummulative_mark', '!=', null]
            ])->first();
            return response()->json(['cummulative_mark' => $cummulative_mark]);
        }
    }

    public function ProcessStudentResult($admission_id, $school_id)
    {
        $admission = Admission::where('id', $admission_id)->first();

        $newBeceStudentResult = NewBece::with(['results' => function ($result) {
            $result->whereNotNull('total_score');
        }])->without('prev_school')
            ->whereHas('results', function ($result) {
                $result->whereNotNull('total_score');
            })->withCount(['results' => function ($result) {
                $result->whereNotNull('total_score');
            }])->where(['admission_id' => $admission_id, 'prev_sch_id' => $school_id])
            // ->where('is_recommended', 'pending')
            ->get();
        // get all bece result per school

        $resultPromotion = BeceResultPromotion::where([
            'admission_id' => $admission_id,
        ])->get();

        // check if the promotion settings is done for this admission
        if (!count($resultPromotion)) {
            return response()->json(['message' => 'Bece Result Settings not done yet'], 500);
        }


        foreach ($newBeceStudentResult as $key => $value) {
            if ($value->results_count >= 12) {
                foreach ($resultPromotion as $key => $promo) {
                    if ($promo->cummulative_mark) {
                    } else {
                        $responseCheckArray[] = $this->getPassedSubject($value->results, $promo);
                    }
                }

                // check if its passed for all 
                if (count(array_unique($responseCheckArray, SORT_REGULAR)) === 1) {
                    NewBece::where('id', $value->id)->update([
                        'is_recommended' => 'recommended'
                    ]);
                    BeceApplicantPlacement::updateOrCreate([
                        "bece_id" => $value->id
                    ], [
                        "admission_id" => $admission_id,
                        "prev_sch_id" => $value->prev_sch_id
                    ]);
                } else {
                    NewBece::where('id', $value->id)->update([
                        'is_recommended' => 'not-recommended'
                    ]);
                }
            }
        }
    }


    public function getPassedSubject($studentResult, $admission_promition)
    {
        $PassedSubject = [];
        foreach ($studentResult as $key => $value) {
            if (in_array($value->subject_id, $admission_promition->subjects)) {
                // check for the passmark of the subject 
                if ($value->total_score >= $admission_promition->pass_mark) {
                    $PassedSubject[] = $value;
                }
            }
        }
        // check if you have passed more than expected coruses
        if (count($PassedSubject) >= $admission_promition->total_subj) {
            return true;
        }
        return false;
    }

    public function getPassedSubjectCumulative($studentResult, $admission_promition)
    {
        $PassedSubject = [];
        foreach ($studentResult as $key => $value) {
            if (in_array($value->subject_id, $admission_promition->subjects)) {
                // check for the passmark of the subject 
                if ($value->total_score >= $admission_promition->cummulative_mark) {
                    $PassedSubject[] = $value;
                }
            }
        }
        // check if you have passed more than expected coruses
        if (count($PassedSubject) >= $admission_promition->total_subj) {
            return true;
        }
        return false;
    }
}
