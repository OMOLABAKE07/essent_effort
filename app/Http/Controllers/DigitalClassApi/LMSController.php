<?php

namespace App\Http\Controllers\DigitalClassApi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LMSController extends Controller
{
    public function fecthLessonNoteForClass(Request $reg)
    {
            $user_id = $reg->userId;
            $term_id = $reg->termId;
        try {
            $string = $reg['className'];
            $string2 = $reg['progCode'];
            if ($string == 'CRECHE1') {
                $new_class_name = 'CRECHE 1';
            } else if ($string == 'CRECHE2') {
                $new_class_name = 'CRECHE 2';
            } else if ($string == 'KG1') {
                $new_class_name = 'KG 1';
            } else if ($string == 'KG2') {
                $new_class_name = 'KG 2';
            } else {
                $new_class_name = substr($string, 0, 3) . " " . substr($string, -1);
            }

            if ($string2 == 'JSS') {
                $new_code = 'JS';
            } else if ($string2 == 'SSS_SCIENCE') {
                $new_code = 'SS_SCIENCE';
            } else if ($string2 == 'SSS_HUMANITIES') {
                $new_code = 'SS_HUMANITIES';
            } else if ($string2 == 'SSS_BUSINESS') {
                $new_code = 'SS_BUSINESS';
            } else if ($string2 == 'SSS_TECHNOLOGY') {
                $new_code = 'SS_TECHNOLOGY';
            } else if ($string2 == 'NUR') {
                $new_code = 'KG';
            } else if ($string2 == 'KG') {
                $new_code = 'CRE';
            } else {
                $new_code = $string2;
            }
            $class_programme = DB::table('class_programmes as cp')
                ->join('classes as cls', 'cls.id', 'cp.classes_id')
                ->join('programmes as prog', 'prog.id', 'cp.programme_id')
                ->select('cp.id')
                ->where(['prog.prog_code' => $new_code, 'cls.name' => $new_class_name, 'cls.status' => 'active'])->first();

            if ($class_programme) {
            $scheme_of_work = DB::table('scheme_of_works as schm')
                ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
                ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
                ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
                ->leftJoin('reading_lesson_note_modes as rn', function ($q) use ($user_id) {
                    $q->on('rn.scheme_of_work_id', 'schm.id')
                        ->where('rn.user_id', $user_id);
                })
                ->leftJoin('quizzes as qz', function ($q) use ($user_id) {
                    $q->on('qz.scheme_of_work_id', 'schm.id')
                        ->join('quiz_total_scores as qt', 'qt.quiz_id', 'qz.id')
                        ->where('qt.user_id', $user_id)
                        ->where('qz.status', 'active');
                })
                ->leftJoin('quizzes as qzs', function ($q) {
                    $q->on('qzs.scheme_of_work_id', 'schm.id')
                        ->where('qzs.status', 'active');
                })
                ->leftJoin('subjects as subj', 'subj.id', 'schm.subject_id')
                ->select(
                    'schm.topic',
                    'schm.subtopic',
                    'schm.id as scheme_of_work_id',
                    'subj.subject_name',
                    'subj.id',
                    'ln.content',
                    DB::raw('count(rn.scheme_of_work_id) as note_read_count'),
                    DB::raw('count(DISTINCT schm.topic_reference_id) as total_topics'),
                    DB::raw('count(schm.subtopic) as total_subtopic'),
                    DB::raw('count(DISTINCT qzs.id) as total_assessment'),
                    DB::raw('count(DISTINCT qz.id) as taken_assessment'),
                    DB::raw('count(DISTINCT CASE WHEN ln.content IS NOT NULL THEN ln.id ELSE NULL END) as content_count'),
                    // DB::raw('count(CASE WHEN ln.content IS NOT NULL THEN 1 END) as content_count'),
                )
                ->where([
                    // 'schm.week_id' => $week_id,
                    'cp.id' => $class_programme->id,
                    'schm.term_id' => $term_id
                ])
                ->groupBy('subj.id')
                ->orderByRaw('ISNULL(ln.content), subj.subject_name ASC')
                ->get();

            dd($scheme_of_work);
            return $scheme_of_work;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
