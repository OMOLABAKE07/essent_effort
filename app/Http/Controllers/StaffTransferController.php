<?php

namespace App\Http\Controllers;

use App\Jobs\QueJob;
use App\Mail\TransferMail;
use App\Models\ClassTeacher;
use App\Models\School;
use App\Models\StaffTransfer;
use App\Models\StaffTransferBatch;
use App\Models\Teacher;
use App\Models\TeacherSchool;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Protection;

use Inertia\Inertia;
use PDF;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;

class StaffTransferController extends Controller
{
    public function index()
    {
        return Inertia::render('StaffTransfer/Index');
    }
    public function searchedTeacher($teacher_id = null)
    {
        $user = User::join('teachers as t', 't.user_id', 'users.id')
            ->join('schools as sch', 'sch.id', 't.school_id')
            ->where('users.userid', $teacher_id)
            ->select(
                'sch.address as school_address',
                'sch.*',
                'sch.id as schid',
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                't.*'
            )
            ->first();
        $user_id = User::where('userid', $teacher_id)->first()->id;
        $currentDate = Carbon::now()->format('Y-m-d');
        $trasfer_details = StaffTransfer::join('users', 'users.id', 'staff_transfers.user_id')
            ->leftjoin('teacher_qualifications as teacher_qualification', 'teacher_qualification.user_id', 'staff_transfers.user_id')
            ->leftjoin('qualifications as qualification', 'qualification.id', 'teacher_qualification.qualification_id')
            ->leftjoin('teachers as tch', 'tch.user_id', 'teacher_qualification.user_id')
            ->leftjoin('teachers_specializations as teachers_specialization', 'teachers_specialization.id', 'tch.specialization_id')
            ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
            ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
            ->join('state_lgas as lga', 'lga.id', 'old_school.state_lga_id')
            ->join('state_lgas as new_lga', 'new_lga.id', 'old_school.state_lga_id')
            ->join('school_types as new_sch_type', 'new_sch_type.id', 'new_school.school_type_id')
            ->join('school_types as old_sch_type', 'old_sch_type.id', 'old_school.school_type_id')
            ->join('sessions', 'sessions.id', 'staff_transfers.session_id')
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'tch.date_of_first_appointment',
                'old_school.id as prev_sch_id',
                'old_school.school_name as prev_sch_name',
                'old_school.school_code as prev_sch_code',
                'new_school.school_code as new_sch_code',
                'old_school.school_logo as prev_sch_logo',
                'new_school.school_logo as new_sch_logo',
                'lga.lganame as prev_sch_lga',
                'new_lga.lganame as new_sch_lga',
                'new_school.id as new_sch_id',
                'new_school.school_name as new_sch_name',
                'old_sch_type.type as old_sch_type',
                'new_sch_type.type as new_sch_type',
                'sessions.session_name',
                'staff_transfers.status',
                'staff_transfers.id as staff_transfers_id',
                'teachers_specialization.name as subject_expertise',
                'teacher_qualification.year as active_year',
                'teacher_qualification.institution_name as institution_name',
                DB::raw("FLOOR(DATEDIFF('$currentDate', tch.date_of_first_appointment) / 365) as years_of_activity"),
                'qualification.name as qualification_name'

            )
            ->where(['staff_transfers.user_id' => $user_id, 'staff_transfers.status' => 'approved'])
            ->get();
        // dd($trasfer_details);


        return response()->json([
            'status' => "true",
            "data" => $user,
            "tranfer_history" => $trasfer_details
        ], 200);
    }

    public function DownloadSchools(Request $request)
    {
        $schools = DB::table('schools as sch')
            ->join('state_lgas as lga', 'lga.id', 'sch.state_lga_id')
            ->where('sch.state_lga_id', $request->filters['lga'])
            ->where('sch.school_category', $request->filters['school_category'])
            ->select(
                'sch.school_name',
                'sch.school_code'
            )
            ->get();

        if ($schools->isEmpty()) {
            return response()->json(['error' => 'No schools found'], 404);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->mergeCells('A1:B1');
        $sheet->setCellValue('A1', 'STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA');

        $sheet->mergeCells('A2:B2');
        $sheet->setCellValue('A2', 'PUBLIC SCHOOLS');

        $titleStyle = [
            'font' => [
                'bold' => true,
                'size' => 14,
                'name' => 'Arial'
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ]
        ];
        $sheet->getStyle('A1:B2')->applyFromArray($titleStyle);

        foreach ([1, 2, 3] as $row) {
            $sheet->getRowDimension($row)->setRowHeight(25);
        }

        $headers = [
            'School Name',
            'School Code'
        ];
        $sheet->fromArray($headers, null, 'A4');

        $sheet->getStyle('A4:B4')->applyFromArray([
            'font' => ['bold' => true],
        ]);

        $row = 5;
        foreach ($schools as $school) {
            $sheet->fromArray([
                $school->school_name,
                $school->school_code
            ], null, 'A' . $row);
            $row++;
        }

        foreach (range('A', 'B') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'schools_' . date('YmdHis') . '.xlsx';

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', 'attachment;filename="' . $filename . '"')
            ->header('Cache-Control', 'max-age=0');
    }


    public function DownloadTeacherTransfer(Request $request)
    {
        // Fetch teacher data
        $teachers = DB::table('teachers as t')
            ->join('users as u', 'u.id', 't.user_id')
            ->join('schools as sch', 'sch.id', 't.school_id')
            ->join('state_lgas as lga', 'lga.id', 'sch.state_lga_id')
            ->where('t.type', $request->filters['user_type'])
            ->where('sch.state_lga_id', $request->filters['lga'])
            ->where('sch.school_category', $request->filters['school_category'])
            ->select(
                'sch.school_name',
                'sch.school_code',
                'sch.school_category',
                't.type',
                'lga.lganame',
                'u.fname',
                'u.mname',
                'u.lname',
                'u.userid as OG_number',
                'u.email',
                'u.sex'
            )
            ->get();

        if ($teachers->isEmpty()) {
            return response()->json(['error' => 'No teachers found for the given filters'], 404);
        }

        // Title values
        $lgaName = $teachers->first()->lganame ?? 'Unknown';
        $schoolType = $teachers->first()->type ?? 'Unknown';
        $schoolCategory = $teachers->first()->school_category ?? 'Unknown';

        // Create spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', 'STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA');

        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue('A2', 'PUBLIC SCHOOLS');

        $sheet->mergeCells('A3:F3');
        $sheet->setCellValue(
            'A3',
            'LGA: ' . strtoupper($lgaName) .
                ' | TYPE: ' . strtoupper($schoolType) .
                ' | CATEGORY: ' . strtoupper($schoolCategory)
        );

        $titleStyle = [
            'font' => [
                'bold' => true,
                'size' => 14,
                'name' => 'Arial'
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ]
        ];
        $sheet->getStyle('A1:F3')->applyFromArray($titleStyle);

        foreach ([1, 2, 3, 4] as $row) {
            $sheet->getRowDimension($row)->setRowHeight(25);
        }


        $headers = [
            "Teacher's Full Name",
            'OG Number',
            'Previous School Name',
            'Email',
            'Gender',
            'New School Code',
            'Appointment',
            'Old School Code (hidden)'
        ];
        $sheet->fromArray($headers, null, 'A5');

        $sheet->getStyle('A5:H5')->applyFromArray([
            'font' => ['bold' => true],
        ]);

        $row = 6;
        foreach ($teachers as $teacher) {
            $sheet->fromArray([
                trim($teacher->fname . ' ' . ($teacher->mname ? $teacher->mname . ' ' : '') . $teacher->lname),
                $teacher->OG_number,
                $teacher->school_name,
                $teacher->email,
                $teacher->sex,
                '', // New School Code (editable)
                '', // Appointment (dropdown)
                $teacher->school_code // hidden but available for upload
            ], null, 'A' . $row);
            $row++;
        }

        // Auto size columns
        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Hide column H (school_code)
        $sheet->getColumnDimension('H')->setVisible(false);

        $highestRow = $sheet->getHighestRow();

        // Protect header rows
        $sheet->protectCells("A1:G5", 'admin');
        $sheet->getProtection()->setSheet(true);

        // Unlock "New School Code" and "Appointment" columns for editing
        $sheet->getStyle("F6:F{$highestRow}")
            ->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $sheet->getStyle("G6:G{$highestRow}")
            ->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        // Add dropdown (Data Validation) for Appointment column (G)
        for ($r = 6; $r <= $highestRow; $r++) {
            $validation = $sheet->getCell("G{$r}")->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(true);
            $validation->setShowDropDown(true);
            if (strtolower($teacher->type) === 'non_teaching') {
                $validation->setFormula1('"Bursar,Secretary"');
            } else {
                $validation->setFormula1('"Principal,Vice Principal,Head Teacher"');
            }

            $validation->setShowInputMessage(true);
            $validation->setPromptTitle('Select Appointment');
            $validation->setPrompt('Please select from the dropdown list.');
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'teacher_transfer_' . date('YmdHis') . '.xlsx';

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', 'attachment;filename="' . $filename . '"')
            ->header('Cache-Control', 'max-age=0');
    }

    public function UploadTeacherTransfer(Request $request)
    {
        $staff_transfer_batch = StaffTransferBatch::where('status', 'active')->first();
        if (is_null($staff_transfer_batch)) {
            return response()->json(['message' => 'No active transfer batch'], 400);
        }

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $data = $sheet->toArray(null, true, true, true);

        $row = 6;
        $errors = [];
        $successCount = 0;
        $session = getActiveSessionTerm()->session_id;
        $sess_term_id = getActiveSessionTerm()->id;

        DB::beginTransaction();
        try {
            while (isset($data[$row])) {
                $rowData = $data[$row];

                $og_number       = trim($rowData['B']);
                $old_school_code = trim($rowData['H']);
                $new_school_code = trim($rowData['F']);
                $appointment     = trim($rowData['G']);

                // Skip if no new school code is provided
                if (empty($new_school_code)) {
                    $errors[] = "Row $row: New School Code is empty for OG Number $og_number";
                    $row++;
                    continue;
                }

                $user = User::where('userid', $og_number)->first();
                if (!$user) {
                    $errors[] = "Row $row: User with OG Number $og_number not found";
                    $row++;
                    continue;
                }

                // Fetch schools
                $old_school = School::where('school_code', $old_school_code)->first();
                $new_school = School::where('school_code', $new_school_code)->first();

                if (!$old_school) {
                    $errors[] = "Row $row: Old School Code $old_school_code not found (possible tampering with hidden column)";
                    $row++;
                    continue;
                }

                if (!$new_school) {
                    $errors[] = "Row $row: New School Code $new_school_code not found";
                    $row++;
                    continue;
                }

                $teacher_updated = Teacher::where('user_id', $user->id)
                    ->update(['school_id' => $new_school->id]);

                if (!$teacher_updated) {
                    $errors[] = "Row $row: Failed to update Teacher table for OG Number $og_number";
                    $row++;
                    continue;
                }

                StaffTransfer::updateOrCreate(
                    [
                        'staff_transfer_batch_id' => $staff_transfer_batch->id,
                        'user_id'                 => $user->id,
                        'session_id'              => $session,
                    ],
                    [
                        'old_school'      => $old_school->id,
                        'new_school'      => $new_school->id,
                        'appointment_name' => $appointment ?: null,
                        'status'          => 'approved',
                    ]
                );

                $teacher_school = TeacherSchool::firstOrNew([
                    'user_id'        => $user->id,
                    'session_term_id' => $sess_term_id
                ]);
                $teacher_school->school_id = $new_school->id;
                $teacher_school->save();

                // Reset roles (except 1 and 8)
                DB::table('model_has_roles')
                    ->whereNotIn('role_id', [1, 8])
                    ->where('model_id', $user->id)
                    ->delete();

                // Add activity log + notification
                $teacher = Teacher::where('user_id', $user->id)->first();
                if ($teacher) {
                    $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                        " approved the transfer of " . $teacher->fname . ' ' . $teacher->mname . ' ' . $teacher->lname .
                        " from " . $old_school->school_name . " to " . $new_school->school_name;

                    activity()->log($messg);

                    // Prepare mail for transferred teacher
                    $dataMail = [
                        "teacher_name"        => $teacher->fname . ' ' . $teacher->mname . ' ' . $teacher->lname,
                        "previous_school_name" => $old_school->school_name,
                        "new_school_name"     => $new_school->school_name,
                    ];
                    $this->sendNotificationToTeacher($dataMail, $user->email);
                }

                $successCount++;
                $row++;
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => "Processed $successCount teacher transfers successfully",
                'errors'  => $errors
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Error processing file: ' . $e->getMessage(),
                'errors'  => $errors
            ], 500);
        }
    }

    public function printAppointmentLetter()
    {
        $user = Auth::user()->id;

        $staff_transfer = StaffTransfer::whereHas('session', function ($q) {
            $q->where('status', 'active');
        })
            ->with('old_school', 'new_school', 'transfer_batch', 'user', 'teacher')
            ->where(['user_id' => $user, 'status' => 'approved'])
            ->whereNotNull('staff_transfer_batch_id')->first()->toArray();


        $pdf = PDF::chunkLoadView('<html-separator/>', 'appointment_letter', $staff_transfer);
        return $pdf->stream('document.pdf');
    }


    public function createTransfer(Request $request)
    {
        $sch_posted_to = $request["school_select"]["school_id"]["id"];
        $school_posted = School::where('id', $sch_posted_to)->firstOrFail();
        $session = getActiveSessionTerm()->session_id;
        $teacher_id = $request["teacher_data"]["id"];
        $prev_sch = $request["teacher_data"]["schid"];

        $staff_transfer_batch = StaffTransferBatch::where('status', 'active')->first();
        if (is_null($staff_transfer_batch)) {
            return response()->json(['message' => 'No active transfer transfer batch'], 400);
        }

        $transfer_staff = StaffTransfer::create([
            'staff_transfer_batch_id' => $staff_transfer_batch->id,
            'user_id' => $teacher_id,
            'old_school' => $prev_sch,
            'new_school' => $sch_posted_to,
            'session_id' => $session,
        ]);

        if ($transfer_staff) {
            $teacher = User::where('id', $teacher_id)->first();
            $school = Teacher::where('teachers.user_id', $teacher_id)
                ->join('schools', 'schools.id', 'teachers.school_id')->first()->school_name;
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " initiated the transfer of " . $teacher->fname . ' ' . $teacher->mname . ' ' . $teacher->lname . ' ' .
                "from " . $school . ' to ' . $school_posted->school_name;
            activity()
                ->withProperties([
                    'teachersname' => $teacher->fname . ' ' . $teacher->mname . ' ' . $teacher->lname,
                    'transferred_from' => $school,
                    'transferred_to' => $school_posted->school_name
                ])
                ->log($messg);
        }

        return response()->json(['status' => "true", "message" => 'Transfer Successfull!!'], 200);
    }

    public function approveTransfer(Request $request)
    {
        $teacher_id = User::where('userid', $request->id)->first();
        $teacher_new_sch = StaffTransfer::where([
            'user_id' => $teacher_id->id,
            'id' => $request->staff_transfers_id
        ])
            ->first()->new_school;
        // dd($teacher_new_sch, $teacher_id);

        $update_teacher_table = Teacher::where('user_id', $teacher_id->id)
            ->update([
                'school_id' => $teacher_new_sch
            ]);

        $update_transfer_status = StaffTransfer::where([
            'user_id' => $teacher_id->id,
            'id' => $request->staff_transfers_id
        ])->update([
            'status' => "approved"
        ]);

        //removing all roles assigned to teacher aside user and teacher's role
        $remove_roles = DB::table('model_has_roles')
            ->whereNotIn('role_id', [1, 8])
            ->where('model_id', $teacher_id->id)->delete();

        //replacing teacher's school in the teacher schools table
        $update_teacher_in_teacher_school = TeacherSchool::firstOrNew(['user_id' => $teacher_id->id, 'session_term_id' => getActiveSessionTerm()->id]);
        $update_teacher_in_teacher_school->school_id = $teacher_new_sch;
        $update_teacher_in_teacher_school->save();


        //Activity Log
        if ($update_teacher_table && $update_transfer_status) {
            $transfer_details = StaffTransfer::where([
                'staff_transfers.user_id' => $teacher_id->id,
                'staff_transfers.id' => $request->staff_transfers_id
            ])

                ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
                ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
                ->select('old_school.school_name as old_sch_name', 'new_school.school_name as new_sch_name')
                ->first();
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " approved the transfer of " . $teacher_id->fname . ' ' . $teacher_id->mname . ' ' . $teacher_id->lname . ' ' .
                "from " . $transfer_details->old_sch_name . ' to ' . $transfer_details->new_sch_name;
            activity()->log($messg);

            //Preparing mail for transferred teacher
            $data = [
                "teacher_name" => $teacher_id->fname . ' ' . $teacher_id->mname . ' ' . $teacher_id->lname,
                "previous_school_name" => $transfer_details->old_sch_name,
                "new_school_name" => $transfer_details->new_sch_name,
            ];
            $this->sendNotificationToTeacher($data, $teacher_id->email);
        }

        if ($update_teacher_table && $update_transfer_status)
            return response()->json(['status' => "true", "message" => "Transfer Approved"], 200);
    }
    public function get_transfer_list_pend(Request $request)
    {

        $currentDate = Carbon::now()->format('Y-m-d');
        $trasfer_list = StaffTransfer::where('staff_transfers.status', 'pending')->join('users', 'users.id', 'staff_transfers.user_id')
            ->leftjoin('teacher_qualifications as teacher_qualification', 'teacher_qualification.user_id', 'staff_transfers.user_id')
            ->leftjoin('qualifications as qualification', 'qualification.id', 'teacher_qualification.qualification_id')
            ->leftjoin('teachers as tch', 'tch.user_id', 'teacher_qualification.user_id')
            ->leftjoin('teachers_specializations as teachers_specialization', 'teachers_specialization.id', 'tch.specialization_id')
            ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
            ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
            ->join('state_lgas as lga', 'lga.id', 'old_school.state_lga_id')
            ->join('state_lgas as new_lga', 'new_lga.id', 'new_school.state_lga_id')
            ->join('school_types as new_sch_type', 'new_sch_type.id', 'new_school.school_type_id')
            ->join('school_types as old_sch_type', 'old_sch_type.id', 'old_school.school_type_id')
            ->join('sessions', 'sessions.id', 'staff_transfers.session_id')
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.dob as user_dob',
                'users.image',
                'users.image as user_image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'users.id as uu_id',
                'old_school.id as prev_sch_id',
                'old_school.school_name as prev_sch_name',
                'old_school.school_code as prev_sch_code',
                'new_school.school_code as new_sch_code',
                'old_school.school_logo as prev_sch_logo',
                'new_school.school_logo as new_sch_logo',
                'lga.lganame as prev_sch_lga',
                'new_lga.lganame as new_sch_lga',
                'new_school.id as new_sch_id',
                'new_school.school_name as new_sch_name',
                'old_sch_type.type as old_sch_type',
                'new_sch_type.type as new_sch_type',
                'sessions.session_name',
                'sessions.id as session_id',
                'staff_transfers.status',
                'staff_transfers.id as staff_transfers_id',
                'teachers_specialization.name as subject_expertise',
                'teacher_qualification.year as active_year',
                'teacher_qualification.institution_name as institution_name',
                DB::raw("FLOOR(DATEDIFF('$currentDate', tch.date_of_first_appointment) / 365) as years_of_activity"),
                'qualification.name as qualification_name'
            );


        if (!is_null($request->input('filters.lga'))) {
            $trasfer_list->where('old_school.state_lga_id', $request->input('filters.lga'))
                ->orWhere('new_school.state_lga_id', $request->input('filters.lga'));
        }

        if (!is_null($request->input('filters.session_id'))) {

            $trasfer_list->where('sessions.id', '=', $request->input('filters.session_id'));
        }
        if (!is_null($request->input('filters.user_type'))) {
            $trasfer_list->where('tch.type', $request->input('filters.user_type'));
        }

        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $trasfer_list->where('new_school.school_category', '=', $request->input('filters.school_category'))->orWhere('new_school.school_category', '=', $request->input('filters.school_category'));
        }

        if (!is_null($request->input('filters.search'))) {
            $trasfer_list->where(function ($query) use ($request) {
                $query->orWhere('old_school.school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('old_school.school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $trasfer_list = $trasfer_list->orderBy('staff_transfers.status', 'ASC')->orderBy('users.lname', 'ASC')
            ->paginate(40);

        return response()->json(['status' => "true", "data" => $trasfer_list], 200);
    }
    public function get_transfer_list_declined(Request $request)
    {

        $currentDate = Carbon::now()->format('Y-m-d');
        $trasfer_list = StaffTransfer::where('staff_transfers.status', 'declined')->join('users', 'users.id', 'staff_transfers.user_id')
            ->leftjoin('teacher_qualifications as teacher_qualification', 'teacher_qualification.user_id', 'staff_transfers.user_id')
            ->leftjoin('qualifications as qualification', 'qualification.id', 'teacher_qualification.qualification_id')
            ->leftjoin('teachers as tch', 'tch.user_id', 'teacher_qualification.user_id')
            ->leftjoin('teachers_specializations as teachers_specialization', 'teachers_specialization.id', 'tch.specialization_id')
            ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
            ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
            ->join('state_lgas as lga', 'lga.id', 'old_school.state_lga_id')
            ->join('state_lgas as new_lga', 'new_lga.id', 'new_school.state_lga_id')
            ->join('school_types as new_sch_type', 'new_sch_type.id', 'new_school.school_type_id')
            ->join('school_types as old_sch_type', 'old_sch_type.id', 'old_school.school_type_id')
            ->join('sessions', 'sessions.id', 'staff_transfers.session_id')
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.dob as user_dob',
                'users.image',
                'users.image as user_image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'users.id as uu_id',
                'old_school.id as prev_sch_id',
                'old_school.school_name as prev_sch_name',
                'old_school.school_code as prev_sch_code',
                'new_school.school_code as new_sch_code',
                'old_school.school_logo as prev_sch_logo',
                'new_school.school_logo as new_sch_logo',
                'lga.lganame as prev_sch_lga',
                'new_lga.lganame as new_sch_lga',
                'new_school.id as new_sch_id',
                'new_school.school_name as new_sch_name',
                'old_sch_type.type as old_sch_type',
                'new_sch_type.type as new_sch_type',
                'sessions.session_name',
                'sessions.id as session_id',
                'staff_transfers.status',
                'staff_transfers.id as staff_transfers_id',
                'teachers_specialization.name as subject_expertise',
                'teacher_qualification.year as active_year',
                'teacher_qualification.institution_name as institution_name',
                DB::raw("FLOOR(DATEDIFF('$currentDate', tch.date_of_first_appointment) / 365) as years_of_activity"),
                'qualification.name as qualification_name'
            );


        if (!is_null($request->input('filters.lga'))) {
            $trasfer_list->where('old_school.state_lga_id', $request->input('filters.lga'))
                ->orWhere('new_school.state_lga_id', $request->input('filters.lga'));
        }

        if (!is_null($request->input('filters.session_id'))) {

            $trasfer_list->where('sessions.id', '=', $request->input('filters.session_id'));
        }
        if (!is_null($request->input('filters.user_type'))) {
            $trasfer_list->where('tch.type', $request->input('filters.user_type'));
        }

        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $trasfer_list->where('new_school.school_category', '=', $request->input('filters.school_category'))->orWhere('new_school.school_category', '=', $request->input('filters.school_category'));
        }

        if (!is_null($request->input('filters.search'))) {
            $trasfer_list->where(function ($query) use ($request) {
                $query->orWhere('old_school.school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('old_school.school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $trasfer_list = $trasfer_list->orderBy('staff_transfers.status', 'ASC')->orderBy('users.lname', 'ASC')
            ->paginate(40);

        return response()->json(['status' => "true", "data" => $trasfer_list], 200);
    }

    public function get_transfer_list_approved(Request $request)
    {

        $currentDate = Carbon::now()->format('Y-m-d');
        $trasfer_list = StaffTransfer::where('staff_transfers.status', 'approved')->join('users', 'users.id', 'staff_transfers.user_id')
            ->leftjoin('teacher_qualifications as teacher_qualification', 'teacher_qualification.user_id', 'staff_transfers.user_id')
            ->leftjoin('qualifications as qualification', 'qualification.id', 'teacher_qualification.qualification_id')
            ->leftjoin('teachers as tch', 'tch.user_id', 'staff_transfers.user_id')
            ->leftjoin('teachers_specializations as teachers_specialization', 'teachers_specialization.id', 'tch.specialization_id')
            ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
            ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
            ->join('state_lgas as lga', 'lga.id', 'old_school.state_lga_id')
            ->join('state_lgas as new_lga', 'new_lga.id', 'new_school.state_lga_id')
            ->join('school_types as new_sch_type', 'new_sch_type.id', 'new_school.school_type_id')
            ->join('school_types as old_sch_type', 'old_sch_type.id', 'old_school.school_type_id')
            ->join('sessions', 'sessions.id', 'staff_transfers.session_id')
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.userid',
                'users.sex',
                'users.dob',
                'users.dob as user_dob',
                'users.image',
                'users.image as user_image',
                'users.lga_id',
                'users.religion',
                'users.created_at',
                'users.updated_at',
                'users.address',
                'users.id',
                'users.id as uu_id',
                'tch.type as teacher_type',
                'old_school.id as prev_sch_id',
                'old_school.school_name as prev_sch_name',
                'old_school.school_code as prev_sch_code',
                'new_school.school_code as new_sch_code',
                'old_school.school_logo as prev_sch_logo',
                'new_school.school_logo as new_sch_logo',
                'lga.lganame as prev_sch_lga',
                'new_lga.lganame as new_sch_lga',
                'new_school.id as new_sch_id',
                'new_school.school_name as new_sch_name',
                'old_sch_type.type as old_sch_type',
                'new_sch_type.type as new_sch_type',
                'sessions.session_name',
                'sessions.id as session_id',
                'staff_transfers.status',
                'staff_transfers.id as staff_transfers_id',
                'teachers_specialization.name as subject_expertise',
                'teacher_qualification.year as active_year',
                'teacher_qualification.institution_name as institution_name',
                DB::raw("FLOOR(DATEDIFF('$currentDate', tch.date_of_first_appointment) / 365) as years_of_activity"),
                'qualification.name as qualification_name'
            );


        if (!is_null($request->input('filters.lga'))) {
            $trasfer_list->where(function ($q) use ($request) {
                $q->where('old_school.state_lga_id', $request->input('filters.lga'))
                    ->orWhere('new_school.state_lga_id', $request->input('filters.lga'));
            });
        }

        if (!is_null($request->input('filters.session_id'))) {

            $trasfer_list->where('sessions.id', '=', $request->input('filters.session_id'));
        }
        if (!is_null($request->input('filters.user_type'))) {
            $trasfer_list->where('tch.type', '=', $request->input('filters.user_type'));
        }


        if ($request->has('filters.school_category') && !empty($request->input('filters.school_category'))) {
            $trasfer_list->where(function ($q) use ($request) {
                $q->where('new_school.school_category', $request->input('filters.school_category'))
                    ->orWhere('old_school.school_category', $request->input('filters.school_category'));
            });
        }

        if (!is_null($request->input('filters.search'))) {
            $trasfer_list->where(function ($query) use ($request) {
                $query->orWhere('old_school.school_name', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('old_school.school_code', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                    ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
            });
        }
        $trasfer_list = $trasfer_list->orderBy('staff_transfers.status', 'ASC')->orderBy('users.lname', 'ASC')
            ->paginate(40);

        return response()->json(['status' => "true", "data" => $trasfer_list], 200);
    }
    public function declineTransfer(Request $request)
    {
        $user_id = User::where('userid', $request->id)->first();
        $teacher_old_sch = StaffTransfer::where([
            'user_id' => $user_id->id,
            'id' => $request->staff_transfers_id
        ])
            ->first()->old_school;

        $update_teacher_table = Teacher::where('user_id', $user_id->id)
            ->update([
                'school_id' => $teacher_old_sch
            ]);

        $decline_staff_transfer = StaffTransfer::where([
            'user_id' => $user_id->id,
            'id' => $request->staff_transfers_id
        ])->update([
            'status' => "declined"
        ]);

        //Activity Log
        if ($decline_staff_transfer) {
            $transfer_details = StaffTransfer::where([
                'staff_transfers.user_id' => $user_id->id,
                'staff_transfers.id' => $request->staff_transfers_id
            ])
                ->join('schools as old_school', 'old_school.id', 'staff_transfers.old_school')
                ->join('schools as new_school', 'new_school.id', 'staff_transfers.new_school')
                ->select('old_school.school_name as old_sch_name', 'new_school.school_name as new_sch_name')
                ->first();
            $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
                " declined the transfer of " . $user_id->fname . ' ' . $user_id->mname . ' ' . $user_id->lname . ' ' .
                "from " . $transfer_details->old_sch_name . ' to ' . $transfer_details->new_sch_name;
            activity()->log($messg);
        }
        return response()->json(['status' => "true", "message" => "Transfer Declined"], 200);
    }
    public function get_schools(Request $request)
    {

        $schools = School::select('id', 'school_name');

        if ($request->user()->ministry_staff) {

            switch ($request->user()->ministry_staff->ministry_staff_category) {
                case 'subeb':
                    $schools->where('schools.school_type_id',  1);
                    break;
                case 'tescom':
                    $schools->where('schools.school_type_id', '>', 1);
                    break;

                default:
                    # code...
                    break;
            }
        }

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.lga'))) {
                $schools->where(['state_lga_id' => $request->input('filters.lga'), 'school_category' => 'public']);
            }

            if (!is_null($request->input('filters.school_type'))) {
                $schools->where('school_type_id', $request->input('filters.school_type'));
            }
        }
        if (request()->input("filters.sch_choice")) {
            $schools->where('is_model', 'yes');
        }
        $schools->where('school_category', 'public');
        return response()->json(['status' => true, 'data' => $schools->get()]);
    }

    private function sendNotificationToTeacher($data, $reciever)
    {
        Mail::to($reciever)->send(new TransferMail($data));
    }

    public function checkStaffTransfer()
    {
        $user = Auth::user()->id;

        $staff_transfer = StaffTransfer::whereHas('session', function ($q) {
            $q->where('status', 'active');
        })
            ->where(['user_id' => $user, 'status' => 'approved'])
            ->whereNotNull('staff_transfer_batch_id')
            ->first();

        return response()->json(['data' => $staff_transfer]);
    }

    public function printPostingLetter()
    {
        $user = Auth::user()->id;

        $staff_transfer = StaffTransfer::whereHas('session', function ($q) {
            $q->where('status', 'active');
        })
            ->with('old_school', 'new_school', 'transfer_batch', 'user')
            ->where(['user_id' => $user, 'status' => 'approved'])
            ->whereNotNull('staff_transfer_batch_id')->first()->toArray();

        $pdf = PDF::chunkLoadView('<html-separator/>', 'teaching_staff_posting_letter', $staff_transfer);
        return $pdf->stream('document.pdf');
    }

    public function printNonTeachingPostingLetter()
    {
        $user = Auth::user()->id;

        $staff_transfer = StaffTransfer::whereHas('session', function ($q) {
            $q->where('status', 'active');
        })
            ->with('old_school', 'new_school', 'transfer_batch', 'user', 'teacher')
            ->where(['user_id' => $user, 'status' => 'approved'])
            ->whereNotNull('staff_transfer_batch_id')->first()->toArray();

        $pdf = PDF::chunkLoadView('<html-separator/>', 'non_teaching_staff_posting_letter', $staff_transfer);
        return $pdf->stream('document.pdf');
    }
}
