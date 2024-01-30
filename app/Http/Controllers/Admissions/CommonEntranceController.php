<?php

namespace App\Http\Controllers\Admissions;

use PDF;
use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Applicant;
use App\Models\ScreeningTestApplicant;
use App\Models\ApplicantFileUpload;
use App\Models\School;
use App\Models\User;
use App\Models\Bece;
use App\Models\StudentPlacement;
use App\Models\Transaction;
use App\Models\NewTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Uuid;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CommonEntranceController extends Controller
{
    public function index()
    {
        return Inertia::render('Admission/Applicants/CE/Index');
    }

    public function all_applicants()
    {
        if (auth()->user()->user_type_id == 1) return Inertia::render('Admission/Admin/Ce/Index');
        return Inertia::render('Core/Dashboard/Index');
    }

    public function school_applicants()
    {
        return Inertia::render('Admission/Admin/Ce/SpaReport/Index');
    }

    public function get_school_applicant_analytics(Request $request)
    {
        //     $data = School::join('applicants as ap', function ($query) use ($request) {
        //             $query->on('ap.sch_choice_one', 'schools.id')->orOn('ap.sch_choice_two', 'schools.id')->orOn('ap.sch_choice_three', 'schools.id');
        //         })->join('admissions as am', 'am.id', 'ap.admission_id')->where(['am.session_id' =>$request->session_id, 'school.is_model' => 'yes', 'school_category' => 'public'])->where('am.apptype_id', 1)
        //         ->select('schools.*', DB::raw("COUNT(DISTINCT(ap.id)) as total_applicant "))
        //         ->groupBy('schools.id');
        //     if ($request->has("filters")) {
        //         if (!is_null($request->input("filters.lga"))) {
        //             $data->where('state_lga_id', $request->input("filters.lga"));
        //         }
        //     }
        //   return response()->json($data->paginate(100), 200);


        //    $data = DB::select("SELECT s.id, s.school_name, sl.lganame,COUNT(DISTINCT(ap.id)) AS total_applicant FROM schools s JOIN state_lgas sl ON s.state_lga_id = sl.id
        //                         JOIN applicants ap ON ap.sch_choice_one = s.id OR ap.sch_choice_two = s.id OR ap.sch_choice_three = s.id
        //                         JOIN admissions a ON ap.admission_id = a.id
        //                         WHERE s.school_category = 'public'
        //                         AND s.is_model = 'yes' AND a.session_id = $request->session_id AND a.apptype_id = 1
        //                         GROUP BY s.id");
        //     return response()->json($data, 200);
        $data = School::without(['schoolAdmissionCategory'])->where([
            'is_model' => 'yes',
            'school_category' => 'public',
        ]);

        // if ($request->has("filters")) {
        //     if (!is_null($request->input("filters.lga"))) {
        //         $data->where('state_lga_id', $request->input("filters.lga"));
        //     }
        // }

        $data = $data->get();
        foreach ($data as $key => $value) {
            $schoolChoiceOneCount = Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
                ->where([
                    'session_id' => $request->session_id,
                    'apptype_id' => 1,
                    'sch_choice_one' => $value["id"]
                ]);

            $schoolChoiceTwoCount = Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
                ->where([
                    'session_id' => $request->session_id,
                    'apptype_id' => 1,
                    'sch_choice_two' => $value["id"]
                ]);
            $schoolChoiceThreeCount = Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
                ->where([
                    'session_id' => $request->session_id,
                    'apptype_id' => 1,
                    'sch_choice_three' => $value["id"]
                ]);

            $value["sch_choice_one"] = $schoolChoiceOneCount->count();
            $value["sch_choice_two"] = $schoolChoiceTwoCount->count();
            $value["sch_choice_three"] = $schoolChoiceThreeCount->count();
        }

        return response()->json($data, 200);
    }

    public function check_if_paid($request)
    {
        $data = Transaction::where([
            'transactionable_type' => Applicant::class,
            'transactionable_id' => $request->id,
            'status' => 'approved',
            'gateway_type' => 'creditpay',
            'amount' => 500
        ])->first();

        if ($data) {
            return true;
        }
        return false;
    }

    public function ce_admission_letter(Request $request, $form_number)
    {

        $checkApplicant = Applicant::where('applicants.form_number', $form_number)->first();
        if ($this->check_if_paid($checkApplicant) == false) {
            $checkApplicant->is_accepted = 'no';
            $checkApplicant->save();
            return redirect('/admission/client/ce');
        }


        if ($checkApplicant->admitted_school_id == null) {
            $checkApplicant->is_accepted = 'no';
            $checkApplicant->save();
            return redirect('/admission/client/ce');
        }

        $applicant = Applicant::with('admission')->join('admissions', 'applicants.admission_id', '=', 'admissions.id')
            ->join('schools', 'applicants.admitted_school_id', '=', 'schools.id')
            ->where('applicants.form_number', $form_number)
            ->first();

        $applicant->formatted_date = Carbon::parse($applicant->exam_date_and_time)->format('l, jS F, Y');;
        $data = [
            'applicant' => $applicant
        ];
        // return $applicant->formatted_date;
        $pdf = PDF::loadView('ce_admission_letter', $data);
        return $pdf->stream("{$form_number} ce_admission_letter.pdf");
    }

    public function getAvailableSchools($form_number)
    {
        $ceScore = Applicant::where('form_number', $form_number)->first();
        $studentScore = $ceScore->ce_score;

        $schools = DB::select("SELECT s.id, s.school_name, s.school_code, asco.cutoff, pq.quota, SUM(CASE WHEN (sp.id IS NULL) THEN 0 ELSE 1 END) AS total_placed
                    FROM admission_school_cut_offs asco
                    JOIN admissions a ON asco.admission_id = a.id
                    JOIN schools s ON asco.school_id = s.id
                    JOIN placement_quotas pq ON pq.school_id = s.id AND pq.session_id = a.session_id
                    LEFT JOIN student_placements sp ON sp.session_id = pq.session_id AND pq.school_id = sp.school_placed
                    WHERE a.id = $ceScore->admission_id AND  $studentScore >= asco.cutoff

                    GROUP BY s.id HAVING pq.quota > SUM(CASE WHEN (sp.id IS NULL) THEN 0 ELSE 1 END)");
        return $schools;
    }

    public function changeSchool(Request $request, $form_number)
    {
        $applicant =  Applicant::with('admission', 'user')->where('form_number', $form_number)->first();
        // $user = User::where('userid', $applicant->learner_id)->first();

        $applicant->update([
            'admitted_school_id' => $request->new_school_id,
            // 'sch_choice_one' => $request->new_school_id,
            'is_accepted' => 'yes',
        ]);

        StudentPlacement::firstOrNew(
            ['user_id' => $applicant->user->id],
            [
                'session_id' => $applicant->admission->session_id,
                'registration_b4_placement' => NULL,
                'primary_school_id' => $applicant->prev_sch_id,
                'school_placed' => $request->new_school_id
            ]
        );

        return true;
    }

    public function download_excel_school_applicant_analytics(Request $request)
    {

        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();


        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!222#");

        $spreadsheet->getProperties()
            ->setCreator("Ogsera Common Entrance applicant Download Sheet")
            ->setLastModifiedBy("Admin")
            ->setTitle("Ogsera Common Entrance applicant Download Sheet")
            ->setSubject("school")
            ->setManager("8ukkjkii")
            ->setDescription("Download Ce applicant")
            ->setKeywords("office 2007 openxml School List ")
            ->setCategory("Uploadable format");


        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:A10', 'Olamideerdtfyghj');
        $sheet->getProtection()->setSheet(true);
        //unlocking Cells
        $spreadsheet->getActiveSheet()->getStyle('E11:E212')
            ->getProtection()
            ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


        $stylefontColorArray = array(
            'font'  => array(
                'bold'  => true,
                'color' => array('rgb' => 'FFFFFF'),
            )
        );

        $styleColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => '7daf7c',
                ],
            )

        );

        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1:H1')->getFont()->setSize(14);
        $sheet->setCellValue('A1', strtoupper("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA"));
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A1:H2')->applyFromArray($styleColorArray);
        // $sheet->getStyle('A1:M1')->applyFromArray($stylefontColorArray);

        $sheet->mergeCells('A4:H4');
        $sheet->setCellValue('A4', strtoupper("Common entrance applicant analytics"));
        $sheet->getStyle('A4:H4')->getFont()->setSize(12);

        $sheet->getStyle('A4:H4')->getFont()->setBold(true);
        // $sheet->getStyle('A8:M8')->applyFromArray($styleColorArray);
        // $sheet->getStyle('A8:M8')->applyFromArray($stylefontColorArray);


        // $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2:H2')->getFont()->setSize(12);
        $sheet->setCellValue('A2', strtoupper("Common Entrance analytics for " . $request->payload['school_name']));
        $sheet->getStyle('A2:H2')->getFont()->setBold(true);
        // $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

        // $sheet->mergeCells('A3:M3');
        // $sheet->getStyle('A3:M3')->getFont()->setSize(12);
        // $sheet->setCellValue('A3', strtoupper(" Subject:  ".$subjectName['subject_name']));
        // $sheet->getStyle('A3')->getFont()->setBold(true);

        // $sheet->mergeCells('A4:M4');
        // $sheet->getStyle('A4:M4')->getFont()->setSize(12);
        // $sheet->setCellValue('A4', strtoupper(" Session:  ".$session['session_name']));
        // $sheet->getStyle('A4')->getFont()->setBold(true);

        // $sheet->mergeCells('A5:M5');
        // $sheet->getStyle('A5:M5')->getFont()->setSize(12);
        // $sheet->setCellValue('A5', strtoupper(" Programme: Junior Secondary"));
        // $sheet->getStyle('A5')->getFont()->setBold(true);

        // $sheet->mergeCells('A6:M6');
        // $sheet->getStyle('A6:M6')->getFont()->setSize(12);
        // $sheet->setCellValue('A6', strtoupper(" Class: JSS 3"));
        // $sheet->getStyle('A6')->getFont()->setBold(true);

        // $sheet->mergeCells('A7:M7');
        // $sheet->getStyle('A7:M7')->getFont()->setSize(12);
        // $sheet->setCellValue('A7', strtoupper(" Category: Bece Exam"));
        // $sheet->getStyle('A7')->getFont()->setBold(true);

        $sheet->getStyle('A5:M5')->getFont()->setSize(12);
        $sheet->setCellValue('A5', strtoupper("#"));
        $sheet->getStyle('A5')->getFont()->setBold(true);

        // SCHOOL CHOICE ONE
        $sheet->setCellValue('B5', strtoupper("choice one"));
        $sheet->mergeCells('B5:C5');
        $sheet->getStyle('B5')->getFont()->setBold(true);
        $sheet->setCellValue('B6', strtoupper("Form No"));
        $sheet->getStyle('B6')->getFont()->setBold(true);


        $sheet->setCellValue('C6', strtoupper("Full name"));
        $sheet->getStyle('C6')->getFont()->setBold(true);

        // SCHOOL CHOICE TWO
        $sheet->setCellValue('D5', strtoupper("choice two"));
        $sheet->mergeCells('D5:E5');
        $sheet->getStyle('D5')->getFont()->setBold(true);
        $sheet->setCellValue('D6', strtoupper("Form No"));
        $sheet->getStyle('D6')->getFont()->setBold(true);
        $sheet->setCellValue('E6', strtoupper("Full name"));
        $sheet->getStyle('E6')->getFont()->setBold(true);

        // SCHOOL CHOICE THREE
        $sheet->setCellValue('F5', strtoupper("choice three"));
        $sheet->mergeCells('F5:G5');
        $sheet->getStyle('F5')->getFont()->setBold(true);
        $sheet->setCellValue('F6', strtoupper("Form No"));
        $sheet->getStyle('F6')->getFont()->setBold(true);

        $sheet->setCellValue('G6', strtoupper("Full name"));
        $sheet->getStyle('G6')->getFont()->setBold(true);

        //SETTING WIDTH
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(24);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(24);
        $sheet->getColumnDimension('E')->setWidth(30);
        $sheet->getColumnDimension('F')->setWidth(24);
        $sheet->getColumnDimension('G')->setWidth(30);

        //COICES TEXT CENTER
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A4')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G6')->getAlignment()->setHorizontal('center');

        // dd($request->payload["school_id"]);
        $sch_choice_one = Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
            ->where([
                'session_id' => $request->payload["session"],
                'apptype_id' => 1,
                'sch_choice_one' => $request->payload["school_id"]
            ])->orderBy('form_number', 'ASC')->get()->toArray();

        $sch_choice_two = Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
            ->where([
                'session_id' => $request->payload["session"],
                'apptype_id' => 1,
                'sch_choice_two' => $request->payload["school_id"]
            ])->orderBy('form_number', 'ASC')->get()->toArray();

        $sch_choice_three = Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
            ->where([
                'session_id' => $request->payload["session"],
                'apptype_id' => 1,
                'sch_choice_three' => $request->payload["school_id"]
            ])->orderBy('form_number', 'ASC')->get()->toArray();

        $heighestCount = max([count($sch_choice_one), count($sch_choice_two), count($sch_choice_three)]);
        $array_count = (int) count($sch_choice_one) + count($sch_choice_two) +  count($sch_choice_three);

        // dd($sch_choice_three);
        for ($i = 0; $i < $heighestCount; $i++) {
            $sheet->setCellValue('A' . $i + 7, $i + 1);
            $cellNo = 'B' . $i + 7;
            $sheet->getStyle($cellNo)->getAlignment()->setHorizontal('left');

            $cellNo2 = 'D' . $i + 7;
            $sheet->getStyle($cellNo2)->getAlignment()->setHorizontal('left');
            $cellNo3 = 'F' . $i + 7;
            $sheet->getStyle($cellNo3)->getAlignment()->setHorizontal('left');

            if (array_key_exists($i, $sch_choice_one)) {
                $sheet->setCellValue('B' . $i + 7, $sch_choice_one[$i]["form_number"]);

                $fullame = $sch_choice_one[$i]["fname"] . " " . $sch_choice_one[$i]["lname"] . " " . $sch_choice_one[$i]["mname"];
                $sheet->setCellValue('C' . $i + 7, $fullame);
            }

            if (array_key_exists($i, $sch_choice_two)) {
                $sheet->setCellValue('D' . $i + 7, $sch_choice_two[$i]["form_number"]);

                $fullame = $sch_choice_two[$i]["fname"] . " " . $sch_choice_two[$i]["lname"] . " " . $sch_choice_two[$i]["mname"];
                $sheet->setCellValue('E' . $i + 7, $fullame);
            }

            if (array_key_exists($i, $sch_choice_three)) {
                $sheet->setCellValue('F' . $i + 7, $sch_choice_three[$i]["form_number"]);

                $fullame = $sch_choice_three[$i]["fname"] . " " . $sch_choice_three[$i]["lname"] . " " . $sch_choice_three[$i]["mname"];
                $sheet->setCellValue('G' . $i + 7, $fullame);
            }
        }



        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function download_excel_school_applicant_analytics_spa(Request $request)
    {

        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();


        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!222#");

        $spreadsheet->getProperties()
            ->setCreator("Ogsera Common Entrance applicant Download Sheet")
            ->setLastModifiedBy("Admin")
            ->setTitle("Ogsera Common Entrance applicant Download Sheet")
            ->setSubject("school")
            ->setManager("8ukkjkii")
            ->setDescription("Download Ce applicant")
            ->setKeywords("office 2007 openxml School List ")
            ->setCategory("Uploadable format");


        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:A10', 'Olamideerdtfyghj');
        $sheet->getProtection()->setSheet(true);
        //unlocking Cells
        $spreadsheet->getActiveSheet()->getStyle('E11:E212')
            ->getProtection()
            ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);


        $stylefontColorArray = array(
            'font'  => array(
                'bold'  => true,
                'color' => array('rgb' => 'FFFFFF'),
            )
        );

        $styleColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => '7daf7c',
                ],
            )

        );




        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1:H1')->getFont()->setSize(14);
        $sheet->setCellValue('A1', strtoupper("OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA"));
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A1:H2')->applyFromArray($styleColorArray);
        // $sheet->getStyle('A1:M1')->applyFromArray($stylefontColorArray);

        $sheet->mergeCells('A4:H4');
        $sheet->setCellValue('A4', strtoupper("Common entrance applicant analytics"));
        $sheet->getStyle('A4:H4')->getFont()->setSize(12);

        $sheet->getStyle('A4:H4')->getFont()->setBold(true);
        // $sheet->getStyle('A8:M8')->applyFromArray($styleColorArray);
        // $sheet->getStyle('A8:M8')->applyFromArray($stylefontColorArray);


        // $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2:H2')->getFont()->setSize(12);
        $sheet->setCellValue('A2', strtoupper("Common Entrance analytics for " . $request->payload['school_name']));
        $sheet->getStyle('A2:H2')->getFont()->setBold(true);
        // $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

        // $sheet->mergeCells('A3:M3');
        // $sheet->getStyle('A3:M3')->getFont()->setSize(12);
        // $sheet->setCellValue('A3', strtoupper(" Subject:  ".$subjectName['subject_name']));
        // $sheet->getStyle('A3')->getFont()->setBold(true);

        // $sheet->mergeCells('A4:M4');
        // $sheet->getStyle('A4:M4')->getFont()->setSize(12);
        // $sheet->setCellValue('A4', strtoupper(" Session:  ".$session['session_name']));
        // $sheet->getStyle('A4')->getFont()->setBold(true);

        // $sheet->mergeCells('A5:M5');
        // $sheet->getStyle('A5:M5')->getFont()->setSize(12);
        // $sheet->setCellValue('A5', strtoupper(" Programme: Junior Secondary"));
        // $sheet->getStyle('A5')->getFont()->setBold(true);

        // $sheet->mergeCells('A6:M6');
        // $sheet->getStyle('A6:M6')->getFont()->setSize(12);
        // $sheet->setCellValue('A6', strtoupper(" Class: JSS 3"));
        // $sheet->getStyle('A6')->getFont()->setBold(true);

        // $sheet->mergeCells('A7:M7');
        // $sheet->getStyle('A7:M7')->getFont()->setSize(12);
        // $sheet->setCellValue('A7', strtoupper(" Category: Bece Exam"));
        // $sheet->getStyle('A7')->getFont()->setBold(true);

        $sheet->getStyle('A5:M5')->getFont()->setSize(12);
        $sheet->setCellValue('A5', strtoupper("#"));
        $sheet->getStyle('A5')->getFont()->setBold(true);

        // SCHOOL CHOICE ONE
        $sheet->setCellValue('B5', strtoupper("choice one"));
        $sheet->mergeCells('B5:C5');
        $sheet->getStyle('B5')->getFont()->setBold(true);
        $sheet->setCellValue('B6', strtoupper("Form No"));
        $sheet->getStyle('B6')->getFont()->setBold(true);


        $sheet->setCellValue('C6', strtoupper("Full name"));
        $sheet->getStyle('C6')->getFont()->setBold(true);

        // SCHOOL CHOICE TWO
        // $sheet->setCellValue('D5', strtoupper("choice two"));
        // $sheet->mergeCells('D5:E5');
        // $sheet->getStyle('D5')->getFont()->setBold(true);
        // $sheet->setCellValue('D6', strtoupper("Form No"));
        // $sheet->getStyle('D6')->getFont()->setBold(true);
        // $sheet->setCellValue('E6', strtoupper("Full name"));
        // $sheet->getStyle('E6')->getFont()->setBold(true);

        // SCHOOL CHOICE THREE
        // $sheet->setCellValue('F5', strtoupper("choice three"));
        // $sheet->mergeCells('F5:G5');
        // $sheet->getStyle('F5')->getFont()->setBold(true);
        // $sheet->setCellValue('F6', strtoupper("Form No"));
        // $sheet->getStyle('F6')->getFont()->setBold(true);

        // $sheet->setCellValue('G6', strtoupper("Full name"));
        // $sheet->getStyle('G6')->getFont()->setBold(true);

        //SETTING WIDTH
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(24);
        $sheet->getColumnDimension('C')->setWidth(30);
        // $sheet->getColumnDimension('D')->setWidth(24);
        // $sheet->getColumnDimension('E')->setWidth(30);
        // $sheet->getColumnDimension('F')->setWidth(24);
        // $sheet->getColumnDimension('G')->setWidth(30);

        //COICES TEXT CENTER
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A4')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F6')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G6')->getAlignment()->setHorizontal('center');

        // dd($request->payload["school_id"]);
        $sch_choice_one = Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
            ->where([
                'session_id' => $request->payload["session"],
                'apptype_id' => 1,
                'sch_choice_one' => $request->payload["school_id"]
            ])->orderBy('form_number', 'ASC')->get()->toArray();
        // $sch_choice_two=Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
        // ->where([
        //     'session_id' => $request->payload["session"],
        //     'apptype_id' => 1,
        //     'sch_choice_two' => $request->payload["school_id"]
        // ])->get()->toArray();
        // $sch_choice_three=Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])->join('admissions as a', 'a.id', 'applicants.admission_id')
        // ->where([
        //     'session_id' => $request->payload["session"],
        //     'apptype_id' => 1,
        //     'sch_choice_three' => $request->payload["school_id"]
        // ])->get()->toArray();
        $heighestCount = count($sch_choice_one); //max([count($sch_choice_one), count($sch_choice_two), count($sch_choice_three)]);
        $array_count = (int) count($sch_choice_one);
        // dd($sch_choice_three);
        for ($i = 0; $i < $heighestCount; $i++) {
            $sheet->setCellValue('A' . $i + 7, $i + 1);
            $cellNo = 'B' . $i + 7;
            $sheet->getStyle($cellNo)->getAlignment()->setHorizontal('left');

            $cellNo2 = 'D' . $i + 7;
            $sheet->getStyle($cellNo2)->getAlignment()->setHorizontal('left');
            $cellNo3 = 'F' . $i + 7;
            $sheet->getStyle($cellNo3)->getAlignment()->setHorizontal('left');

            if (array_key_exists($i, $sch_choice_one)) {
                $sheet->setCellValue('B' . $i + 7, $sch_choice_one[$i]["form_number"]);

                $fullame = $sch_choice_one[$i]["fname"] . " " . $sch_choice_one[$i]["lname"] . " " . $sch_choice_one[$i]["mname"];
                $sheet->setCellValue('C' . $i + 7, $fullame);
            }

            // if(array_key_exists($i,$sch_choice_two)) {
            //     $sheet->setCellValue('D'.$i +7, $sch_choice_two[$i]["form_number"]);

            //     $fullame= $sch_choice_two[$i]["fname"] . " " . $sch_choice_two[$i]["lname"] . " ". $sch_choice_two[$i]["mname"];
            //     $sheet->setCellValue('E'.$i +7, $fullame);

            // }

            // if(array_key_exists($i,$sch_choice_three)) {
            //     $sheet->setCellValue('F'.$i +7, $sch_choice_three[$i]["form_number"]);

            //     $fullame= $sch_choice_three[$i]["fname"] . " " . $sch_choice_three[$i]["lname"] . " ". $sch_choice_three[$i]["mname"];
            //     $sheet->setCellValue('G'.$i +7, $fullame);

            // }

        }



        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        if (ob_get_contents())
            ob_end_clean();

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }
    public function generateCeNumberForStudent(Request $request)
    {

        $adm = Admission::where('id', 3)->first();
        $applicants_details = Applicant::whereNull('form_number')->where(['is_paid' => 'yes', 'is_completed' => 'yes'])->get();
        // return $applicants_details;
        foreach ($applicants_details as $key => $value) {
            # code...
            $app_num = $adm->app_counter + 1;
            $adm->app_counter = $app_num;
            $adm->save();
            $applicants_details = Applicant::where(['id' => $value->id])->update([
                'form_number' =>  'ST_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT)
            ]);
        }
        return true;
    }

    public function uploadPassport(Request $request)
    {
        $bece = Bece::where('id', $request->id)->first();
        $url = $bece->image;
        $path = parse_url($url, PHP_URL_PATH);
        $relativePath = str_replace('/storage/', '', $path);

        if (Storage::exists('public/' . $relativePath)) {
            Storage::delete('public/' . $relativePath);
        }
        $bece->image = uploadAvater($request->image, 'avatars/students/', $bece->id);
        $bece->save();
        return response()->json(['message' => "Passport updated Successfully"], 200);
    }


    public function create_application(Request $request)
    {

        if ($request) {

            if ($request->learners_id) {
                $duplicate = Applicant::where([
                    'fname' => $request->fname,
                    'lname' => $request->lname,
                    'mname' => $request->mname,
                    'admission_id' => $request->admission['id'],
                    'learner_id' => $request->learners_id
                ])->count();
            } else {

                $duplicate = Applicant::where([
                    'fname' => $request->fname,
                    'lname' => $request->lname,
                    'mname' => $request->mname,
                    'admission_id' => $request->admission['id']
                ])->count();
            }

            if ($duplicate > 0) {
                return response()->json(['status' => false, 'message' => 'An application with this information already exist. Please, check the information supplied or contact support'], 500);
            }
            $createApplicant = Applicant::create([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'image' => $request->image,
                'agent_user_id' => auth()->user()->id,
                'learner_id' => $request->learners_id,
                'address' => $request->address,
                'prev_sch_id' => $request->prev_sch_id,
                'prev_sch_lga_id' => $request->prev_sch_lga_id,
                'prev_sch_name' => $request->prev_sch_name,
                'prev_sch_address' => $request->prev_sch_address,
                'prev_sch_category' => $request->prev_sch_category,
                'prev_sch_head_teacher' => $request->prev_sch_head_teacher,
                'admission_id' => $request->admission['id']
            ]);
            return response()->json(['status' => true, 'data' => $createApplicant]);
        }

        return response()->json(['status' => false, 'message' => 'No student found with the given id. Please, check the information supplied or contact support']);
    }


    public function change_school(Request $request)
    {

        if ($request) {

            $createApplicant = Applicant::where('id', $request->id)->update([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'image' => $request->image,
                'agent_user_id' => auth()->user()->id,
                'learner_id' => $request->learners_id,
                'address' => $request->address,
                'prev_sch_id' => $request->prev_sch_id,
                'prev_sch_lga_id' => $request->prev_sch_lga_id,
                'prev_sch_name' => $request->prev_sch_name,
                'prev_sch_address' => $request->prev_sch_address,
                'prev_sch_category' => $request->prev_sch_category,
                'prev_sch_head_teacher' => $request->prev_sch_head_teacher,
            ]);
            return response()->json(['status' => true, 'data' => $createApplicant]);
        }

        return response()->json(['status' => false, 'message' => 'No student found with the given id. Please, check the information supplied or contact support']);
    }

    public function get_applicant(Request $request, $admission_id)
    {
        $applicant = Applicant::without(['lgas', 'prev_sch_lgas', 'school_choice_two', 'school_choice_three', 'admitted_school', 'prev_school'])->with('admission')
            ->join('admissions', 'admissions.id', 'applicants.admission_id')
            ->leftJoin('admission_school_cut_offs', function ($join) {
                $join->on('admission_school_cut_offs.school_id', '=', 'applicants.sch_choice_one');
                $join->on('admission_school_cut_offs.admission_id', '=', 'admissions.id');
            })
            ->where('applicants.admission_id', $admission_id)
            ->select('*', 'applicants.*', 'applicants.id as id');

        if ($request->user()->user_type_id == 4) {
            $applicant->where('learner_id', $request->user()->userid);
        } else {
            $applicant->where('agent_user_id', Auth::user()->id);
        }

        return $applicant->get();
    }
    public function get_applicant_for_admin()
    {
        $applicant = Applicant::where('admission_id', request()->admission_id)
            ->join('admissions', 'admissions.id', 'applicants.admission_id')
            ->join('sessions', 'admissions.session_id', 'sessions.id')
            ->leftJoin('schools', 'applicants.prev_sch_id', 'schools.id')
            ->select('*', 'applicants.id as id')->where('apptype_id', 1);

        if (request()->has('filter')) {

            if (!is_null(request()->input('filter.is_paid'))) {
                $applicant->where('is_paid', request()->input('filter.is_paid'));
            }
            if (!is_null(request()->input('filter.lga'))) {
                $applicant->where('schools.state_lga_id', request()->input('filter.lga'));
            }
            if (!is_null(request()->input('filter.schools'))) {
                $applicant->where('schools.id', request()->input('filter.schools'));
            }
            if (!is_null(request()->input('filter.school_type'))) {
                $applicant->where('schools.school_type_id', request()->input('filter.school_type'));
            }

            if (!is_null(request()->input('filter.categories'))) {
                $applicant->where('schools.school_category', strtolower(request()->input('filter.categories')));
            }
            if (!is_null(request()->input('filter.session_id'))) {
                $applicant->where('sessions.id', request()->input('filter.session_id'));
            }

            if (!is_null(request()->input('filter.search'))) {
                $search = request()->input('filter.search');
                $applicant->where("applicants.learner_id", "LIKE", "%{$search}%")
                    ->orWhere("applicants.fname", "LIKE", "%{$search}%")
                    ->orWhere("applicants.lname", "LIKE", "%{$search}%")
                    ->orWhere("applicants.mname", "LIKE", "%{$search}%")
                    ->orWhere("applicants.form_number", "LIKE", "%{$search}%");
            }
        }

        return $applicant->orderBy('applicants.created_at', 'desc')->paginate(40);
    }

    public function get_applicant_for_spa()
    {
        $applicant = Applicant::where('admission_id', request()->admission_id)
            ->join('admissions', 'admissions.id', 'applicants.admission_id')
            ->join('sessions', 'admissions.session_id', 'sessions.id')
            ->leftJoin('schools', 'applicants.sch_choice_one', 'schools.id')
            ->select('*', 'applicants.id as id')->where('apptype_id', 1)
            ->where('schools.id', request()->input('filter.schools'));

        if (request()->has('filter')) {

            if (!is_null(request()->input('filter.is_paid'))) {
                $applicant->where('is_paid', request()->input('filter.is_paid'));
            }
            if (!is_null(request()->input('filter.lga'))) {
                $applicant->where('schools.state_lga_id', request()->input('filter.lga'));
            }
            if (!is_null(request()->input('filter.schools'))) {
                $applicant->where('schools.id', request()->input('filter.schools'));
            }
            if (!is_null(request()->input('filter.school_type'))) {
                $applicant->where('schools.school_type_id', request()->input('filter.school_type'));
            }

            if (!is_null(request()->input('filter.categories'))) {
                $applicant->where('schools.school_category', strtolower(request()->input('filter.categories')));
            }
            if (!is_null(request()->input('filter.session_id'))) {
                $applicant->where('sessions.id', request()->input('filter.session_id'));
            }

            if (!is_null(request()->input('filter.search'))) {
                $search = request()->input('filter.search');
                $applicant->where("applicants.learner_id", "LIKE", "%{$search}%")
                    ->orWhere("applicants.fname", "LIKE", "%{$search}%")
                    ->orWhere("applicants.lname", "LIKE", "%{$search}%")
                    ->orWhere("applicants.mname", "LIKE", "%{$search}%");
            }
        }

        return $applicant->orderBy('applicants.created_at', 'desc')->paginate(40);
    }

    public function get_agent_info(Request $request)
    {
        $applicant = Applicant::where('agent_user_id', request()->agent_id)
            ->join('users as u', 'u.id', 'applicants.agent_user_id')
            ->select('u.fname', 'u.lname', 'u.mname', 'u.email', 'u.id')->first();

        return $applicant;
    }

    public function get_applicant_analytics_for_admin()
    {
        $select = array("COUNT(applicants.id) AS total,
            SUM(gender ='Male') AS total_male,
            SUM(gender ='Female') AS total_female,
            SUM(is_paid ='yes' AND gender='Female') AS total_paid_female,
            SUM(is_paid ='yes' AND gender='Male') AS total_paid_male,
            SUM(form_submit_status ='completed') AS total_form_submit,
            SUM(form_submit_status ='completed' AND gender='Male') AS total_form_submit_male,
            SUM(form_submit_status ='completed' AND gender='Female') AS total_form_submit_female,
            SUM(is_completed ='yes') AS total_completed,
            SUM(is_completed ='yes' AND gender='Male') AS total_completed_male,
            SUM(is_completed ='yes' AND gender='Female') AS total_completed_female");
        try {
            $analytics = Applicant::join('admissions', 'admissions.id', 'applicants.admission_id')
                ->join('sessions', 'admissions.session_id', 'sessions.id')->leftJoin('schools', 'prev_sch_id', 'schools.id')
                ->selectRaw(implode(',', $select))->where('apptype_id', 1);

            if (request()->has('filter')) {
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.is_paid'))) {
                    $analytics->where('is_paid', request()->input('filter.is_paid'));
                }
                if (!is_null(request()->input('filter.lga'))) {
                    $analytics->where('schools.state_lga_id', request()->input('filter.lga'));
                }
                if (!is_null(request()->input('filter.schools'))) {
                    $analytics->where('schools.id', request()->input('filter.schools'));
                }
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.categories'))) {
                    $analytics->where('schools.school_category', strtolower(request()->input('filter.categories')));
                }
                if (!is_null(request()->input('filter.session_id'))) {
                    $analytics->where('sessions.id', request()->input('filter.session_id'));
                }
            }
            return $analytics->first();
        } catch (\Throwable $th) {
            return response($th, 401);
        }
    }

    public function get_applicant_analytics_for_spa()
    {
        $select = array("COUNT(applicants.id) AS total,
            SUM(gender ='Male') AS total_male,
            SUM(gender ='Female') AS total_female,
            SUM(is_paid ='yes' AND gender='Female') AS total_paid_female,
            SUM(is_paid ='yes' AND gender='Male') AS total_paid_male,
            SUM(form_submit_status ='completed') AS total_form_submit,
            SUM(form_submit_status ='completed' AND gender='Male') AS total_form_submit_male,
            SUM(form_submit_status ='completed' AND gender='Female') AS total_form_submit_female,
            SUM(is_completed ='yes') AS total_completed,
            SUM(is_completed ='yes' AND gender='Male') AS total_completed_male,
            SUM(is_completed ='yes' AND gender='Female') AS total_completed_female");
        try {
            $analytics = Applicant::join('admissions', 'admissions.id', 'applicants.admission_id')
                ->join('sessions', 'admissions.session_id', 'sessions.id')->leftJoin('schools', 'applicants.sch_choice_one', 'schools.id')
                ->selectRaw(implode(',', $select))->where('apptype_id', 1)
                ->where('schools.id', request()->input('filter.schools'));

            if (request()->has('filter')) {
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.is_paid'))) {
                    $analytics->where('is_paid', request()->input('filter.is_paid'));
                }
                if (!is_null(request()->input('filter.lga'))) {
                    $analytics->where('schools.state_lga_id', request()->input('filter.lga'));
                }
                if (!is_null(request()->input('filter.schools'))) {
                    $analytics->where('schools.id', request()->input('filter.schools'));
                }
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.school_type'))) {
                    $analytics->where('schools.school_type_id', request()->input('filter.school_type'));
                }
                if (!is_null(request()->input('filter.categories'))) {
                    $analytics->where('schools.school_category', strtolower(request()->input('filter.categories')));
                }
                if (!is_null(request()->input('filter.session_id'))) {
                    $analytics->where('sessions.id', request()->input('filter.session_id'));
                }
            }
            return $analytics->first();
        } catch (\Throwable $th) {
            return response($th, 401);
        }
    }


    public function get_flagship_schools_for_ce($lga_id = -1)
    {
        return  School::where(['status' => 'active', 'is_model' => 'yes', 'school_category' => 'public', 'state_lga_id' => $lga_id])
            ->whereIn('school_admission_category_id', [1, 3])->get();
    }


    public function payment_receipt($transaction_id)
    {


        $data = ScreeningTestApplicant::leftJoin('schools', 'schools.id', 'screening_test_applicants.prev_sch_id')
            ->join('new_transactions', 'new_transactions.paid_for', 'screening_test_applicants.user_id')
            ->join('users', 'users.id', 'new_transactions.paid_for')
            ->where('transaction_reference_id', $transaction_id)
            ->where('new_transactions.status', 'approved')
            ->first();

        $pdf = PDF::chunkLoadView('<html-separator/>', 'ce_payment_receipt', ['data' => $data]);
        return $pdf->stream('document.pdf');
    }


    public function form(Request $request, $applicant_id)
    {
        $admission = Applicant::join('admissions', 'admissions.id', 'applicants.admission_id')->join('sessions', 'sessions.id', 'admissions.session_id')
            ->join('apptypes', 'apptypes.id', 'admissions.apptype_id')->select('sessions.*', 'apptypes.*', 'admissions.*')
            ->where('applicants.id', $applicant_id)->first();
        return Inertia::render('Admission/Applicants/CE/Form', ['data' => $admission, 'application_id' => $applicant_id]);
    }


    public function get_ce_form_applicant_details(Request $request)
    {
        $applicant = Applicant::join('admissions as a', 'a.id', 'applicants.admission_id')
            ->join('apptypes as apt', 'apt.id', 'a.apptype_id')->where('applicants.id', $request->id)
            ->select('applicants.*', 'a.admission_name', 'apt.apptype_name')->first();

        if ($applicant['physical_challeng'] === 1) {
            $applicant['physical_challeng'] = true;
        } else {
            $applicant['physical_challeng'] = false;
        }

        $applicant['physical_challeng_details'] = explode(" , ", $applicant['physical_challeng_details']);

        return $applicant;
    }


    public function printform()
    {
        return Inertia::render('Admission/Applicants/CE/PrintForm', ['application_id' => request()['id']]);
    }



    public function complete(Request $request)
    {


        DB::transaction(function () use ($request) {

            $value = request()->physical_challeng == true ? 1 : 0;

            $adm = Admission::where('id', $request->admission_id)->first();

            $app_num = $adm->app_counter + 1;
            $adm->app_counter = $app_num;
            $adm->save();
            $applicants_details = Applicant::where('id', $request->id)->update([
                'form_number' =>  'ST_' . explode('/', $adm->session->session_name)[1] . '_' . $adm->id . '_' . str_pad($app_num, 7, '0', STR_PAD_LEFT),
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'lga_id' => $request->lga_id,
                'address' => $request->address,
                'image' => 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png',
                'p_full_name' => $request->p_full_name,
                'p_phone' => $request->p_phone,
                'p_address' => $request->p_address,
                'prev_sch_name' => $request->prev_sch_name,
                'prev_sch_category' => $request->prev_sch_category,
                'prev_sch_address' => $request->prev_sch_address,
                'prev_sch_lga_id' => $request->prev_sch_lga_id,
                'prev_sch_year_one' => $request->prev_sch_year_one,
                'prev_sch_cur_class' => $request->prev_sch_cur_class,
                'prev_sch_head_teacher' => $request->prev_sch_head_teacher,
                'sch_choice_one' => $request->sch_choice_one,
                'sch_choice_two' => $request->sch_choice_two,
                'sch_choice_three' => $request->sch_choice_three,
                'is_completed' => 'yes',
                'physical_challeng' => $value,
                'physical_challeng_details' => $request->physical_challeng == true ? $request->physical_challeng_details : null,
                'form_submit_status' => 'completed'
            ]);
            $adm->save();
            if ($applicants_details) {
                $path = 'applicant_passport/';
                $passport_name = 'passport_' . Uuid::uuid4() . $adm->app_counter;
                $update_passport = Applicant::where('id', $request->id)->update([
                    'image' => uploadAvater($request->image, $path, $passport_name)
                ]);
                if ($update_passport) {

                    return response()->json('Form submit successfully', 200);
                }
                return response()->json('Unable to  upload passport', 500);
            } else {
                return response()->json('Unable to submit form', 406);
            }
        });
    }

    public function upload_document(Request $request)
    {

        $request->validate([
            'application_id' => 'required',
            'name' => 'required',
            'file' => 'required',
        ]);
        $file = $request->file("file");
        $file_name = $request->file->getClientOriginalName();

        $validExt = ['pdf'];
        if (!in_array($file->extension(), $validExt)) {
            return response()->json('Invalid file format', 405);
        }

        $generated_new_name = time() . '.' . $request->file->getClientOriginalName();

        $destinationPath = 'storage';
        $file->move($destinationPath, $generated_new_name);

        $url =  url('/') . '/storage/' . $generated_new_name;

        $create = ApplicantFileUpload::create([
            'name' => $request->name,
            'applicant_id' => $request->application_id,
            'file' => $generated_new_name,
            'filename' => $file_name,
        ]);

        if ($create) return response('Action successful');
        return response('Action not  successful', 405);
    }

    public function remove_file_upload(Request $request)
    {

        $request->validate([
            'id' => 'required',
            'filename' => 'required',
        ]);
        $destination = "storage/" . $request->filename;
        if (file_exists(public_path($destination))) {
            unlink(public_path($destination));
        }

        $deleteRecord = ApplicantFileUpload::where('id', $request->id)->delete();
        if ($deleteRecord) return response('Action successful');
        return response('Action not successful', 405);
    }





    /**
     * @OA\Post(
     * path="/api/ce_completed_registered_student",
     * operationId="Student that has completed there registration",
     * tags={"BECE"},
     * summary="This return all registered students that has completed there form for bece",
     * description="This return all registered students for bece",
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *        required={"school_code","public_key"},
     *               @OA\Property(property="school_code", type="text", example="KI00432P"),
     *       ),
     *    ),
     *      @OA\Response(
     *          response=201,
     *          description="Login Successfully",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Student Imported",
     *         @OA\JsonContent(
     *               @OA\Property(property="status", type="text", example="true"),
     *               @OA\Property(property="school", type="array",
     *               @OA\Items(
     *                               type="object",
     *                               format="query",
     *                               @OA\Property(property="prev_sch_id", type="string", example="1893"),
     *                               @OA\Property(property="id", type="string", example="1893"),
     *                               @OA\Property(property="school_name", type="string",  example="AJUWON HIGH SCHOOL (JUNIOR), IJU AJUWON"),
     *                               @OA\Property(property="school_email", type="string",  example="ajuwonhighschjnr05@ogunstate.gov.ng"),
     *                               @OA\Property(property="school_phone", type="string",  example="08034824449"),
     *                               @OA\Property(property="school_logo", type="string",  example="https://ogsera.ogunstate.gov.ng/storage/school_logo/logo_1843.png"),
     *                               @OA\Property(property="school_code", type="string", example="K12009OH"),
     *                               @OA\Property(property="school_category", type="string", example="public"),
     *                               @OA\Property(property="school_type_id", type="string", example="2"),
     *                               @OA\Property(property="school_admission_category_id", type="string", example="3"),
     *                               @OA\Property(property="state_lga_id", type="string", example="570"),
     *                               @OA\Property(property="is_model", type="string", example="no"),
     *                               @OA\Property(property="address", type="string", example="Ajuwon Akute Road, Iju Ajuwon"),
     *                               @OA\Property(property="school_location", type="string", example="rural"),
     *                               @OA\Property(property="public_key", type="string", example="PUB_8976834IJDHSDSH09876"),
     *                   ),
     *                 ),
     *           )
     *       ),
     *      @OA\Response(
     *          response=422,
     *          description="Invalid Credentials Provided",
     *          @OA\JsonContent()
     *       ),
     *      @OA\Response(response=500, description="SPA Account has not been created, Contact your zonal cordinator"),
     *      @OA\Response(response=404, description="Resource Not Found"),
     * )
     */
    public function completed_student_for_ce($school_code)
    {
        
        $activeBeceAdmission = Admission::where(['apptype_id' => 1, 'status' => 'active'])->orderBy('id', 'desc')->firstOrFail();

        if ($activeBeceAdmission) {
            $school = School::where([
                'school_code' => $school_code
            ])->first();


            if (!$school) {
                return response()->json(['status' => false, 'message' => "Invalid Credentials Provided"]);
            }

             $beceStudent = ScreeningTestApplicant::without(['lgas', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'prev_school'])
                ->where(['sch_choice_one' => $school->id, 'admission_id' => $activeBeceAdmission->id])
                ->where('form_submit_status', 'submitted')
                ->join('schools', 'schools.id', 'screening_test_applicants.sch_choice_one')
                ->join('users', 'users.id', 'screening_test_applicants.user_id')
                ->select(
                    'screening_test_applicants.form_number',
                    'users.userid',
                    'users.lname as Surname',
                    'users.fname as FirstName',
                    'users.mname as MiddleName',
                    'users.dob',
                    'users.sex as Sex',
                    'schools.school_name',
                    'schools.school_code'
                )->get();

           

            return response()->json(['status' => true, "records" => count($beceStudent), 'data' => $beceStudent]);
            // return $reg;
        }
        return response()->json(['status' => false, 'message' => "No Active Screening Test"]);
    }
    
     public function update_user_id()
    {
       
        try{
            $allStudentwithoutPayment = DB::select(
                "SELECT screening_test_applicants.*, u.*  FROM `screening_test_applicants` JOIN users u on u.id = screening_test_applicants.user_id 
                    where prev_sch_id is null and admission_id = 11 and user_id  not IN 
                (SELECT paid_for from new_transactions where status = 'approved')"
            );
        }catch(\Exception $e){
            return $e->getMessage();
        }

        foreach ($allStudentwithoutPayment as $key => $value) {
           
            $users = studentNameResemblance($value->fname, $value->lname, $value->mname);
        
            foreach ($users as $key => $user) {
                // check the students that has record in the new_transaction table
                $check = NewTransaction::where('paid_for', $user->id)->first();
                if(!empty($check)){
                   $transaction = NewTransaction::where('paid_for', $user->id)->update([
                        "paid_for" => $value->user_id
                    ]); 
                }
                
                
            }
        }
        
        return "done";
    }
}
