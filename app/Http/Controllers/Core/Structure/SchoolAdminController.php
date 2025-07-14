<?php

namespace App\Http\Controllers\Core\Structure;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\RoomType;
use App\Models\School;
use App\Models\SchoolBuildings;
use App\Models\SchoolInfastructure;
use App\Models\TeacherQualification;
use Faker\Core\Color;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
// use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Ramsey\Uuid\Uuid;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SchoolAdminController extends Controller
{
    protected $saveSchoolBuilding;
    public function get_admin($school_id)
    {
        $user = Teacher::with('user')->where(['school_id' => $school_id, 'is_school_admin' => 'yes'])->first();
        return response()->json(['status' => true, 'data' => $user]);
    }



    public function detach_school_admin($school_id)
    {

        $teachers = Teacher::where(['school_id' => $school_id, 'is_school_admin' => 'yes'])->get();

        foreach ($teachers as $teacher) {
            $teacher->is_school_admin = 'no';
            $teacher->user->removeRole('school_admin');
            $teacher->save();
        }

        return response()->json(['status' => true, 'data' => 'Operation Successful']);
    }


    public function attach_school_admin(Request $request, $school_id)
    {
        $request->validate([
            'user' => 'required',
        ]);

        $teacher = Teacher::where('user_id', $request->user)->first();
        $teacher->is_school_admin = 'yes';
        $teacher->school_id = $school_id;
        $teacher->save();
        $teacher->user->assignRole('school_admin');

        return response()->json(['status' => true, 'data' => $teacher]);
    }


    public function create_school_admin(Request $request, $school_id)
    {
        $request->validate([
            // 'staff_id' => 'required',
            'lname' => 'required',
            'fname' => 'required',
            'mname' => 'required',
            'email' => 'required|unique:users',
            'phone' => 'required|unique:users',
            'sex' => 'required',
            'type' => 'required',
            // 'image' => 'required',
        ]);
        $rand = School::where('id', $school_id)->first()->school_code;

        $user = User::create([
            'fname' => $request->fname,
            'userid' => ($request->staff_id == "undefined") ? $rand : str_replace(' ', '', $request->staff_id),
            'lname' => $request->lname,
            'mname' => $request->mname,
            'sex' => $request->sex,
            'email' => $request->email,
            'phone' => $request->phone,
            'email_verified_at' => now(),
            'image' => "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848",
            'password' => Hash::make('12345678'),
            'user_type_id' => 3,
        ]);

        $teacher = Teacher::create([
            'user_id' => $user->id,
            'type' => $request->type,
            'school_id' => $school_id,
            'is_school_admin' => 'yes',
            'date_of_first_appointment' => $request->date_of_first_appointment,
            'employment_status_id' => $request->employment_status_id,
            'specialization_id' => $request->specialization_id,
            'grade_id' => $request->grade_id,
            'major_subject_id' => $request->major_subject,
            'minor_subject_id' => $request->minor_subject,
            'date_posted_to_school' => $request->date_posted_to_school,
        ]);

        $last_entry = User::latest()->first();
        $last_entry_id = $last_entry->id;

        TeacherQualification::where('user_id', $last_entry_id)->delete();
        $qualifications = json_decode($request->qualifications);
        foreach ($qualifications as $qualification) {
            TeacherQualification::create([
                'user_id' => $last_entry_id,
                'qualification_id' => $qualification->qualification,
                'year' => $qualification->qualification_date,
                'is_highest' => $qualification->is_highest ? 'yes' : 'no'
            ]);
        }
        $roles = Role::where('name', 'school_admin')->first();
        $user->roles()->attach($roles);
        $path = 'avatars/teachers/';
        if ($request->image != "undefined") {
            $user->image =  uploadAvater($request->image, $path, $user->id);
        }
        $user->save();

        return response()->json(['status' => true, 'data' => $user]);
    }

    // SCHOOL INFASTRUCTURE
    public function infrastructure_index()
    {
        return Inertia::render('Core/Structure/School/Infastructure/User/Index');
    }


    public function save_school_buildings(Request $request)
    {

        // Room type analytics algorithm
        $dataAllRooms = collect($request->buildings)->map(function ($item, $i) {
            return $item["rooms"];
        });
        $roomTypes = [];
        $spreadArray = collect(array_merge(...$dataAllRooms))->toArray();
        $uniqueArr = array_unique(array_column($spreadArray, 'roomType'));
        // dd($spreadArray);
        $roomTypeAnalytics = [];
        foreach ($uniqueArr as $key => $value) {
            $arr = ["name" => $value, "count" => 0];
            if ($value == "Class Room") {
                $arr["classRoomGood"] = 0;
                $arr["classRoomBad"] = 0;
            }
            foreach ($spreadArray as $key => $value2) {

                if ($value == $value2["roomType"]) {
                    if ($value2["roomType"] == "Class Room") {
                        if ($value2["roomCondition"] == "good") $arr["classRoomGood"] += 1;
                        if ($value2["roomCondition"] == "bad") $arr["classRoomBad"] += 1;
                    }


                    $arr["count"] += 1;
                }
            }

            $roomTypeAnalytics[] = $arr;
        }
        // dd();
        // Room type analytics algorithm ends here
        $buidings = $request->buildings;
        foreach ($buidings as $key => $value) {
            foreach ($value["building_images"] as $key1 => $value1) {
                if (strpos($value1["file"], ',') !== false) {
                    $data = explode(',', $value1["file"])[1];
                    $data = base64_decode($data);
                    $path = storage_path('app/public/buildingImage/');
                    $extension = explode('/', explode(':', substr($value1["file"], 0, strpos($value1["file"], ';')))[1])[1];
                    $filename = uniqid('BIMAGE') . '.' . $extension;

                    //  check if file storage path already exists. If No, create a new one
                    if (!File::isDirectory($path)) {
                        File::makeDirectory($path, 0777, true, true);
                    }
                    //  save file in file storage path
                    file_put_contents($path . $filename, $data);
                    $imageName = url('/') . '/storage/buildingImage/' . $filename;
                    // $value->imgdat = $filename;
                    $buidings[$key]["building_images"][$key1]["src"] = $imageName;
                }
            }
        }

        DB::transaction(function () use ($request, $roomTypeAnalytics, $buidings) {


            $insertSchoolBuildingData = SchoolBuildings::updateOrCreate(
                ['session_term_id' => $request->session_term_id, "school_id" => $request->user()->teacher->school_id],
                [
                    "buildings" => $buidings,
                    "school_id" => $request->school_id,
                    "session_term_id" => $request->session_term_id,
                ]
            );



            $insertSchoolBuildingAnalytics = SchoolInfastructure::updateOrCreate(
                ['session_term_id' => $request->session_term_id, "school_id" => $request->user()->teacher->school_id],
                [
                    "building_analytics" => $roomTypeAnalytics,
                    "school_id" => $request->school_id,
                    "session_term_id" => $request->session_term_id,
                ]
            );
            $this->saveSchoolBuilding = $insertSchoolBuildingData;
        });

        if ($this->saveSchoolBuilding) return response()->json('Action successful', 200);
        return response()->json('Action not successful', 500);
    }

    public function save_school_furnitures(Request $request)
    {

        $insertSchoolFurnitureData = SchoolBuildings::updateOrCreate(
            ['session_term_id' => $request->session_term_id, "school_id" => $request->user()->teacher->school_id],
            [
                "furnitures" => $request->furnitures,
                "school_id" => $request->school_id,
                "session_term_id" => $request->session_term_id,
            ]
        );
        $insertSchoolBuildingAnalytics = SchoolInfastructure::updateOrCreate(
            ['session_term_id' => $request->session_term_id, "school_id" => $request->user()->teacher->school_id],
            [
                "furniture_analytics" => $request->furnitures,
                "school_id" => $request->school_id,
                "session_term_id" => $request->session_term_id,
            ]
        );


        if ($insertSchoolFurnitureData) return response()->json('Action successful', 200);
        return response()->json('Action not successful', 500);
    }

    public function fetchSchoolBuildings(Request $request)
    {
        $data = SchoolBuildings::where('session_term_id', getActiveSessionTerm()->id)->where('school_id', $request->user()->teacher->school_id)->first();
        return response()->json($data, 200);
    }

    // public function fetchSchoolFurnitures()
    // {
    //     $data = SchoolBuildings::where('session_id', getActiveSessionTerm()->session_id)->first();
    //     return response()->json($data, 200);
    // }

    public function roomType()
    {
        return response()->json(RoomType::where('status', 'active')->get(), 200);
    }
    public function admin_infrastructure_index()
    {
        return Inertia::render('Core/Structure/School/Infastructure/Admin/Index');
    }
    public function downloadInfrastructureExcel(Request $request)
    {

        $schoolInfrastructure = School::with(['schoolInfrastructure' => function ($q) use ($request) {
            if ($request->has("filters")) {
                if (!is_null($request->input("filters.session_term_id"))) {
                    $q->where('session_term_id', $request->input("filters.session_term_id"));
                }
            }
            return $q->get();
        }]);
        if ($request->has("filters")) {
            if (!is_null($request->input("filters.lga"))) {
                $schoolInfrastructure->where('state_lga_id', $request->input("filters.lga"));
            }
            if (!is_null($request->input("filters.school_type_id"))) {
                $schoolInfrastructure->where('school_type_id', $request->input("filters.school_type_id"));
            }
        }


        $data = $schoolInfrastructure->get();

        // if(count($data) < 1) {
        //     return response()->json('School Infrastructure not found', 405);

        // }



        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(false);
        $security->setLockStructure(false);
        $security->setWorkbookPassword("!222#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator("Infrastructure")
            ->setLastModifiedBy("Admin")
            ->setTitle("OGSERA School Infrastructure Template")
            ->setSubject("school")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Infrastructure Data of all schools")
            ->setKeywords("office 2007 openxml School List ")
            ->setCategory("Uploadable formart");



        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:h4', 'Dipo');
        $sheet->getProtection()->setSheet(false);


        // $styleArray = [
        //     'font' => [
        //         'bold' => true,
        //     ]
        // ];
        $styleArray = array(
            'borders' => array(
                'allBorders' => array(
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => array('argb' => '000000'),
                ),
            ),
        );


        $styleColorArray = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'f7b924',
                ],
            )

        );
        $styleColorArray2 = array(
            'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFFF00',
                ],
            )

        );


        $sheet->mergeCells('B1:E1');

        $sheet->getRowDimension('10')->setRowHeight(30);
        $sheet->getStyle('A7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A7:A8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('f7b924');
        $sheet->getStyle('B5')->getFont()->setBold(true);
        $sheet->getStyle('A6')->getFont()->setBold(true);
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('B1', "OGUN STATE MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA");
        $sheet->getStyle('B1:B3')->getFont()->setBold(true);
        $sheet->getStyle('B1:B3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B1:B3')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('B')->setAutoSize(true);


        $sheet->getStyle('B1:B3')->getFont()->setSize(14);
        $sheet->mergeCells('B2:E2');
        $sheet->setCellValue('B2', "DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS");
        $sheet->mergeCells('B3:E3');
        $sheet->setCellValue('B3', "SCHOOL INFRASTRUCTURES DATA");
        $sheet->setCellValue('B4', '');
        $sheet->setCellValue('B5', 'STATE:');
        $sheet->setCellValue('C5', 'OGUN');
        $sheet->setCellValue('A6', 'INSTRUCTIONS: (1) ALL ENTERIES MUST BE IN CAPITAL LETTERS, CORRECT WITH FULL DETAILS:');
        $sheet->mergeCells('A6:E6');

        $sheet->getStyle('A7:AL8')->applyFromArray($styleArray);
        $sheet->getStyle('Q7:R8')->applyFromArray($styleColorArray);
        $sheet->getStyle('V7:W8')->applyFromArray($styleColorArray);
        $sheet->getStyle('AB7:AD8')->applyFromArray($styleColorArray);
        $sheet->getStyle('AH7:AL8')->applyFromArray($styleColorArray);
        $sheet->getStyle('A7:J8')->applyFromArray($styleColorArray);
        $sheet->getStyle('K7:P8')->applyFromArray($styleColorArray2);
        $sheet->getStyle('S7:U8')->applyFromArray($styleColorArray2);
        $sheet->getStyle('X7:AA8')->applyFromArray($styleColorArray2);
        $sheet->getStyle('AE7:AG8')->applyFromArray($styleColorArray2);


        $sheet->mergeCells('A7:A8');
        $sheet->setCellValue('A7', 'S/N');
        $sheet->getStyle('A7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A7')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('A')->setAutoSize(true);




        $sheet->mergeCells('B7:B8');
        $sheet->setCellValue('B7', 'EMIS CODE');
        $sheet->getStyle('B7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B7')->getAlignment()->setVertical('center');


        $sheet->mergeCells('C7:D7');
        $sheet->setCellValue('C7', 'SCHOOL COORDINATES');
        $sheet->getStyle('C')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('C')->setAutoSize(true);




        $sheet->setCellValue('C8', 'LONGITUDE');


        $sheet->setCellValue('D8', 'LATITUDE');
        $sheet->getStyle('D')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('D')->setAutoSize(true);



        $sheet->mergeCells('E7:E8');
        $sheet->setCellValue('E7', 'SCHOOL NAME     (CORRECT AND IN FULL, PLEASE)');
        $sheet->getColumnDimension('E')->setAutoSize(true);
        $sheet->getStyle('E7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E7')->getAlignment()->setVertical('center');



        $sheet->mergeCells('F7:F8');
        $sheet->setCellValue('F7', 'CORRECT SCHOOL ADDRESS (IN FULL, PLEASE)');
        $sheet->getStyle('F7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F7')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('F')->setAutoSize(true);



        $sheet->mergeCells('G7:G8');
        $sheet->setCellValue('G7', 'SCHOOL LGA');
        $sheet->getStyle('G7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G7')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('G')->setAutoSize(true);


        // SSS

        $sheet->mergeCells('H7:H8');
        $sheet->setCellValue('H7', 'TYPE OF SCHOOL (PUBLIC OR PRIVATE)');
        $sheet->getStyle('H7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H7')->getAlignment()->setVertical('center');
        $sheet->getRowDimension(7)->setRowHeight(60);
        $sheet->getColumnDimension('H')->setAutoSize(true);



        $sheet->mergeCells('I7:I8');
        $sheet->setCellValue('I7', 'CATEGORY');
        $sheet->getStyle('I')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('I')->setAutoSize(true);



        $sheet->mergeCells('J7:J8');
        $sheet->setCellValue('J7', 'LOCATION (URBAN OR RURAL)');
        $sheet->getStyle('J')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('J')->setAutoSize(true);



        $sheet->mergeCells('K7:M7');
        $sheet->setCellValue('K7', 'NUMBER OF CLASSROOM AVAILABLE');
        $sheet->getStyle('K')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('K')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('K')->setAutoSize(true);



        $sheet->setCellValue('K8', 'GOOD');
        $sheet->setCellValue('L8', 'BAD');
        $sheet->setCellValue('M8', 'TOTAL');

        $sheet->getStyle('L')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('L')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('L')->setAutoSize(true);

        $sheet->getStyle('M')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('M')->getAlignment()->setVertical('center');
        $sheet->getColumnDimension('M')->setAutoSize(true);

        $sheet->mergeCells('N7:N8');
        $sheet->setCellValue('N7', 'NUMBER OF STAFF ROOM AVAILABLE');
        $sheet->getStyle('N7')->getAlignment()->setTextRotation(90);


        $sheet->mergeCells('O7:O8');
        $sheet->setCellValue('O7', 'NUMBER OF ADMINISTRATIVE OFFICE');
        $sheet->getStyle('O7')->getAlignment()->setTextRotation(90);


        $sheet->mergeCells('P7:P8');
        $sheet->setCellValue('P7', 'NUMBER OF LIBRARY');
        $sheet->getStyle('P7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('P7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('P7')->getAlignment()->setVertical('center');


        $sheet->mergeCells('Q7:Q8');
        $sheet->setCellValue('Q7', 'NUMBER OF LIBRARY FURNITURE');
        $sheet->getStyle('Q7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('Q7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('Q7')->getAlignment()->setVertical('center');


        $sheet->mergeCells('R7:R8');
        $sheet->setCellValue('R7', 'NUMBER OF USABLE COMPUTER');
        $sheet->getStyle('R7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('R7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('R7')->getAlignment()->setVertical('center');

        $sheet->mergeCells('S7:U7');
        $sheet->setCellValue('S7', 'NUMBER OF FUNCTIONING LABORATORY AVAILABLE');
        $sheet->getStyle('S7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('S7')->getAlignment()->setVertical('center');

        $sheet->setCellValue('S8', 'COMPUTER');
        $sheet->getStyle('S8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('S8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('S8')->getAlignment()->setVertical('center');

        $sheet->setCellValue('T8', 'MULTIPURPOSE');
        $sheet->getStyle('T8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('T8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('T8')->getAlignment()->setVertical('center');

        $sheet->setCellValue('U8', 'SCIENCE');
        $sheet->getStyle('U8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('U8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('U8')->getAlignment()->setVertical('center');

        $sheet->mergeCells('V7:V8');
        $sheet->setCellValue('V7', 'HOME ECONS');
        $sheet->getStyle('V7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('V7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('V7')->getAlignment()->setVertical('center');


        $sheet->mergeCells('W7:W8');
        $sheet->setCellValue('W7', 'TECHNICAL WORKSHOP');
        $sheet->getStyle('W7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('W7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('W7')->getAlignment()->setVertical('center');


        $sheet->mergeCells('W7:W8');
        $sheet->setCellValue('W7', 'TECHNICAL WORKSHOP');
        $sheet->getStyle('W7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('W7')->getAlignment()->setVertical('center');
        $sheet->mergeCells('X7:Y7');
        $sheet->setCellValue('X7', "LEARNERS' TOILET ");
        $sheet->getStyle('X7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('X7')->getAlignment()->setVertical('center');

        $sheet->setCellValue('X8', "MALE");
        $sheet->getStyle('X8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('X8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('X8')->getAlignment()->setVertical('center');

        $sheet->setCellValue('Y8', "FEMALE");
        $sheet->getStyle('Y8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('Y8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('Y8')->getAlignment()->setVertical('center');


        $sheet->mergeCells('Z7:AA7');
        $sheet->setCellValue('Z7', "STAFF'S TOILET ");
        $sheet->getStyle('Z7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('Z7')->getAlignment()->setVertical('center');

        $sheet->setCellValue('Z8', "MALE");
        $sheet->getStyle('Z8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('Z8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('Z8')->getAlignment()->setVertical('center');

        $sheet->setCellValue('AA8', "FEMALE");
        $sheet->getStyle('AA8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AA8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AA8')->getAlignment()->setVertical('center');

        $sheet->mergeCells('AB7:AB8');
        $sheet->setCellValue('AB7', 'SECURITY OFFICE');
        $sheet->getStyle('AB7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AB7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AB7')->getAlignment()->setVertical('center');

        $sheet->mergeCells('AC7:AC8');
        $sheet->setCellValue('AC7', "NUMBER OF TEACHERS' FURNITURE");
        $sheet->getStyle('AC7')->getAlignment()->setTextRotation(90);



        $sheet->mergeCells('AD7:AD8');
        $sheet->setCellValue('AD7', "NUMBER OF  LEARNERS' FURNITURE");
        $sheet->getStyle('AD7')->getAlignment()->setTextRotation(90);



        $sheet->mergeCells('AE7:AG7');
        $sheet->setCellValue('AE7', "SOURCE OF ELECTRICITY");
        $sheet->setCellValue('AE8', "PUBLIC POWER SUPPLY");
        $sheet->getStyle('AE8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AE8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AE8')->getAlignment()->setVertical('center');

        $sheet->setCellValue('AF8', "NUMBER OF GENERATOR");
        $sheet->getStyle('AF8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AF8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AF8')->getAlignment()->setVertical('center');

        $sheet->setCellValue('AG8', "OTHERS");
        $sheet->getStyle('AG8')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AG8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AG8')->getAlignment()->setVertical('center');

        $sheet->mergeCells('AH7:AH8');
        $sheet->setCellValue('AH7', "SCHOOL CLINIC/SICK BAY");
        $sheet->getStyle('AH7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AH7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AH7')->getAlignment()->setVertical('center');


        $sheet->mergeCells('AI7:AI8');
        $sheet->setCellValue('AI7', "G & C OFFICE");
        $sheet->getStyle('AI7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AI7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AI7')->getAlignment()->setVertical('center');


        $sheet->mergeCells('AJ7:AJ8');
        $sheet->setCellValue('AJ7', "PLAY GROUND");
        $sheet->getStyle('AJ7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AJ7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AJ7')->getAlignment()->setVertical('center');


        $sheet->mergeCells('AK7:AK8');
        $sheet->setCellValue('AK7', "FENCE WALL (WITH GATE)");
        $sheet->getStyle('AK7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AK7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AK7')->getAlignment()->setVertical('center');

        $sheet->mergeCells('AL7:AL8');
        $sheet->setCellValue('AL7', "FENCE WALL (WITHOUT GATE)");
        $sheet->getStyle('AL7')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('AL7')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AL7')->getAlignment()->setVertical('center');
        // COLORS
        $sheet->getStyle('A7:A8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('f7b924');
        $sheet->getStyle('B7:B8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('f7b924');
        $sheet->getStyle('C7:C8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('f7b924');
        $sheet->getStyle('D7:D8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('f7b924');
        $sheet->getStyle('E7:E8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('f7b924');
        $sheet->getStyle('F7:F8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('f7b924');


        foreach ($data as $key => $value) {

            $sheet->setCellValue('A' . $key + 9, $key + 1);
            $sheet->setCellValue('B' . $key + 9, $value["school_code"]);
            $sheet->setCellValue('C' . $key + 9, $value["longitude"] ?? '-');
            $sheet->setCellValue('D' . $key + 9, $value["latitude"] ?? '-');
            $sheet->setCellValue('E' . $key + 9, strtoupper($value["school_name"]));
            $sheet->setCellValue('F' . $key + 9, strtoupper($value["address"] ?? '-'));
            $sheet->setCellValue('G' . $key + 9, strtoupper($value["lga"]["lganame"]));
            $sheet->setCellValue('H' . $key + 9, strtoupper($value["school_category"]));
            $sheet->setCellValue('I' . $key + 9, strtoupper($value["schoolType"]["type"]));
            $sheet->setCellValue('J' . $key + 9, strtoupper($value["school_location"] ?? '-'));
            if (count($value["schoolInfrastructure"]) < 1) {
                $sheet->setCellValue('K' . $key + 9, '-');
                $sheet->setCellValue('L' . $key + 9, '-');
                $sheet->setCellValue('M' . $key + 9, '-');
                $sheet->setCellValue('N' . $key + 9, '-');
                $sheet->setCellValue('O' . $key + 9, '-');
                $sheet->setCellValue('P' . $key + 9, '-');
                $sheet->setCellValue('Q' . $key + 9, '-');
                $sheet->setCellValue('R' . $key + 9, '-');
                $sheet->setCellValue('S' . $key + 9, '-');
                $sheet->setCellValue('T' . $key + 9, '-');
                $sheet->setCellValue('U' . $key + 9, '-');
                $sheet->setCellValue('V' . $key + 9, '-');
                $sheet->setCellValue('W' . $key + 9, '-');
                $sheet->setCellValue('X' . $key + 9, '-');
                $sheet->setCellValue('Y' . $key + 9, '-');
                $sheet->setCellValue('Z' . $key + 9, '-');
                $sheet->setCellValue('AA' . $key + 9, '-');
                $sheet->setCellValue('AB' . $key + 9, '-');
                $sheet->setCellValue('AC' . $key + 9, '-');
                $sheet->setCellValue('AD' . $key + 9, '-');
                $sheet->setCellValue('AE' . $key + 9, '-');
                $sheet->setCellValue('AF' . $key + 9, '-');
                $sheet->setCellValue('AG' . $key + 9, '-');
                $sheet->setCellValue('AH' . $key + 9, '-');
                $sheet->setCellValue('AI' . $key + 9, '-');
                $sheet->setCellValue('AJ' . $key + 9, '-');
                $sheet->setCellValue('AK' . $key + 9, '-');
                $sheet->setCellValue('AL' . $key + 9, '-');
            } else {
                $building_analytics = $value["schoolInfrastructure"][0]["building_analytics"];
                $furnitureAnalytics = $value["schoolInfrastructure"][0]["furniture_analytics"];

                $sheet->setCellValue('M' . $key + 9, '-');
                $sheet->setCellValue('N' . $key + 9, '-');
                $sheet->setCellValue('O' . $key + 9, '-');
                $sheet->setCellValue('P' . $key + 9, '-');
                $sheet->setCellValue('Q' . $key + 9, '-');
                $sheet->setCellValue('R' . $key + 9, '-');
                $sheet->setCellValue('S' . $key + 9, '-');
                $sheet->setCellValue('T' . $key + 9, '-');
                $sheet->setCellValue('U' . $key + 9, '-');
                $sheet->setCellValue('V' . $key + 9, '-');
                $sheet->setCellValue('W' . $key + 9, '-');
                $sheet->setCellValue('X' . $key + 9, '-');
                $sheet->setCellValue('Y' . $key + 9, '-');
                $sheet->setCellValue('Z' . $key + 9, '-');
                $sheet->setCellValue('AA' . $key + 9, '-');
                $sheet->setCellValue('AB' . $key + 9, '-');
                $sheet->setCellValue('AC' . $key + 9, '-');
                $sheet->setCellValue('AD' . $key + 9, '-');
                $sheet->setCellValue('AE' . $key + 9, '-');
                $sheet->setCellValue('AF' . $key + 9, '-');
                $sheet->setCellValue('AG' . $key + 9, '-');
                $sheet->setCellValue('AH' . $key + 9, '-');
                $sheet->setCellValue('AI' . $key + 9, '-');

                if ($furnitureAnalytics != null) {
                    $sheet->setCellValue('Q' . $key + 9, $furnitureAnalytics->no_of_library_furniture);
                    $sheet->setCellValue('R' . $key + 9, $furnitureAnalytics->no_of_useableComputer);
                    $sheet->setCellValue('R' . $key + 9, $furnitureAnalytics->no_of_useableComputer);
                    $sheet->setCellValue('AC' . $key + 9, $furnitureAnalytics->no_of_teachers_furniture);
                    $sheet->setCellValue('AD' . $key + 9, $furnitureAnalytics->no_of_learners_furniture);
                    $sheet->setCellValue('AE' . $key + 9, $furnitureAnalytics->public_power_supply);
                    $sheet->setCellValue('AF' . $key + 9, $furnitureAnalytics->no_of_generator);
                    $sheet->setCellValue('AG' . $key + 9, $furnitureAnalytics->others);
                    $sheet->setCellValue('AJ' . $key + 9, $furnitureAnalytics->playground);
                    $sheet->setCellValue('AK' . $key + 9, $furnitureAnalytics->fence_wall_gate);
                    $sheet->setCellValue('AL' . $key + 9, $furnitureAnalytics->fence_no_gate);
                }

                foreach ($building_analytics as $key2 => $value2) {


                    switch ($value2["name"]) {
                        case 'Class Room':
                            $sheet->setCellValue('K' . $key + 9, $value2["classRoomGood"]);
                            $sheet->setCellValue('L' . $key + 9, $value2["classRoomBad"]);
                            $sheet->setCellValue('M' . $key + 9, $value2["count"]);

                            break;
                        case 'Staff Room':
                            $sheet->setCellValue('N' . $key + 9, $value2["count"]);

                            break;
                        case 'Admin Office':
                            $sheet->setCellValue('O' . $key + 9, $value2["count"]);

                            break;
                        case 'Library':
                            $sheet->setCellValue('P' . $key + 9, $value2["count"]);

                            break;
                        case 'Computer Lab':
                            $sheet->setCellValue('S' . $key + 9, $value2["count"]);

                            break;
                        case 'Mulitipurpose Lab':
                            $sheet->setCellValue('T' . $key + 9, $value2["count"]);

                            break;
                        case 'Science Lab':
                            $sheet->setCellValue('U' . $key + 9, $value2["count"]);

                            break;
                        case 'Home economics Lab':
                            $sheet->setCellValue('V' . $key + 9, $value2["count"]);

                            break;
                        case 'Technical Lab':
                            $sheet->setCellValue('W' . $key + 9, $value2["count"]);

                            break;
                        case 'Learners Toilet (male)':
                            $sheet->setCellValue('X' . $key + 9, $value2["count"]);

                            break;
                        case 'Learners Toilet (female)':
                            $sheet->setCellValue('Y' . $key + 9, $value2["count"]);

                            break;
                        case 'Staff Toilet (male)':
                            $sheet->setCellValue('Z' . $key + 9, $value2["count"]);

                            break;
                        case 'Staff Toilet (female)':
                            $sheet->setCellValue('AA' . $key + 9, $value2["count"]);

                            break;
                        case 'Security Office':
                            $sheet->setCellValue('AB' . $key + 9, $value2["count"]);

                            break;
                        case 'School Clinic':
                            $sheet->setCellValue('AH' . $key + 9, $value2["count"]);

                            break;
                        case 'G & C Office':
                            $sheet->setCellValue('AI' . $key + 9, $value2["count"]);

                            break;


                        default:
                            # code...
                            break;
                    }
                }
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

    public function getBuildingAnalytics(Request $request)
    {
        return Inertia::render('Core/Structure/School/Infastructure/Admin/Graphical');
    }


    public function getBuildingAnalyticsData(Request $request)
    {
        $where = "";
        $data = [];

        $session_term_id = getActiveSessionTerm()->id;
        if ($request->has('filters')) {

            if (!empty($request->filters['school_type_id']) && $request->filters['school_type_id'] > 0) {
                $where .= " AND s.school_type_id = {$request->filters['school_type_id']} ";
            }

            if (!empty($request->filters['session_term_id']) && $request->filters['session_term_id'] > 0) {
                $session_term_id = $request->filters['session_term_id'];
            }
        }

        $lgas = DB::select("SELECT * FROM state_lgas WHERE state_id = 27 ORDER BY lganame");

        //get Student registration by lga
        $registrations = DB::select("SELECT sl.*, COUNT(r.id) AS tot_reg FROM registrations r
                                    JOIN schools s ON r.school_id = s.id
                                    JOIN state_lgas sl ON s.state_lga_id = sl.id
                                    WHERE s.school_category = 'public' AND r.session_term_id = {$session_term_id} $where GROUP BY sl.id
                                    ORDER BY sl.lganame");

        $infrastructures = DB::select("SELECT s.* ,si.*
                    FROM schools s
                    JOIN state_lgas sl ON s.state_lga_id = sl.id
                    JOIN school_infastructures si ON s.id = si.school_id
                    WHERE s.school_category = 'public' AND si.session_term_id = {$session_term_id} $where ");

        $schools = DB::select("SELECT s.state_lga_id,  COUNT(s.id) AS total_school FROM schools s WHERE s.school_category = 'public' $where GROUP BY s.state_lga_id");

        $classrooms = DB::select("SELECT s.state_lga_id, COUNT(cl.id) AS total_classroom FROM class_schools cl JOIN schools s ON cl.school_id = s.id WHERE s.school_category = 'public' $where GROUP BY s.state_lga_id");

        $teachers = DB::select("SELECT s.state_lga_id,  COUNT(t.user_id) AS total_teacher
                            FROM teachers t
                            JOIN schools s ON t.school_id = s.id
                            WHERE t.type ='teaching' AND s.school_category = 'public' $where  GROUP BY s.state_lga_id");

        $data['total_teacher'] = 0; // $teacher[0]->total_teacher;
        $data['total_school'] = 0; // $school[0]->total_school;
        $data['total_classroom'] = $classrooms[0]->total_classroom;

        foreach ($lgas as $lga) {
            $d = [];
            $d['lga_name'] = $lga->lganame;
            $d['lga_id'] = $lga->id;

            foreach ($registrations as $registration) {
                if ($lga->id == $registration->id) {
                    $d['student_count'] = $registration->tot_reg;
                }
            }

            foreach ($schools as $school) {
                if ($lga->id == $school->state_lga_id) {
                    $d['school_count'] = $school->total_school;
                }
            }

            foreach ($teachers as $teacher) {
                if ($lga->id == $teacher->state_lga_id) {
                    $d['teacher_count'] = $teacher->total_teacher;
                }
            }


            foreach ($classrooms as $classroom) {
                if ($lga->id == $classroom->state_lga_id) {
                    $d['classroom_count'] = $classroom->total_classroom;
                }
            }

            $d['desk'] = 0;
            $d['chair'] = 0;
            foreach ($infrastructures as $infrastructure) {
                if ($lga->id == $infrastructure->state_lga_id) {
                    if (!empty($infrastructure->furniture_analytics)) {
                        $fa = json_decode($infrastructure->furniture_analytics, true);

                        if (isset($fa['no_of_learners_desk_one_sitter'])) {
                            $d['desk'] += ($fa['no_of_learners_desk_one_sitter'] * 1);
                        }
                        if (isset($fa['no_of_learners_desk_two_sitter'])) {
                            $d['desk'] += ($fa['no_of_learners_desk_two_sitter'] * 2);
                        }
                        if (isset($fa['no_of_learners_desk_three_sitter'])) {
                            $d['desk'] += ($fa['no_of_learners_desk_three_sitter'] * 3);
                        }
                        if (isset($fa['no_of_learners_desk_four_sitter'])) {
                            $d['desk'] += ($fa['no_of_learners_desk_three_sitter'] * 4);
                        }
                        if (isset($fa['no_of_learners_desk_five_sitter'])) {
                            $d['desk'] += ($fa['no_of_learners_desk_five_sitter'] * 5);
                        }
                        if (isset($fa['no_of_learners_desk_six_sitter'])) {
                            $d['desk'] += ($fa['no_of_learners_desk_six_sitter'] * 6);
                        }

                        if (isset($fa['no_of_learners_chair_one_sitter'])) {
                            $d['chair'] += ($fa['no_of_learners_chair_one_sitter'] * 1);
                        }
                        if (isset($fa['no_of_learners_chair_two_sitter'])) {
                            $d['chair'] += ($fa['no_of_learners_chair_two_sitter'] * 2);
                        }
                        if (isset($fa['no_of_learners_chair_three_sitter'])) {
                            $d['chair'] += ($fa['no_of_learners_chair_three_sitter'] * 3);
                        }
                        if (isset($fa['no_of_learners_chair_four_sitter'])) {
                            $d['chair'] += ($fa['no_of_learners_chair_four_sitter'] * 4);
                        }
                        if (isset($fa['no_of_learners_chair_five_sitter'])) {
                            $d['chair'] += ($fa['no_of_learners_chair_five_sitter'] * 5);
                        }
                        if (isset($fa['no_of_learners_chair_six_sitter'])) {
                            $d['chair'] += ($fa['no_of_learners_chair_six_sitter'] * 6);
                        }
                    }
                }
            }
            $data[] = $d;
        }

        $final = array(
            'label' => array_column($data, 'lga_name'),
            'lga_id' => array_column($data, 'lga_id'),
            'student_count' => array_column($data, 'student_count'),
            'classroom_count' => array_column($data, 'classroom_count'),
            'teacher_count' => array_column($data, 'teacher_count'),
            'school_count' => array_column($data, 'school_count'),
            'desk_count' => array_column($data, 'desk'),
            'chair_count' => array_column($data, 'chair'),

            'total_student' => array_sum(array_column($data, 'student_count')),
            'total_desk' => array_sum(array_column($data, 'desk')),
            'total_chair' => array_sum(array_column($data, 'chair')),
            'total_classroom' => array_sum(array_column($data, 'classroom_count')),
            'total_teacher' => array_sum(array_column($data, 'teacher_count')),
            'total_school' => array_sum(array_column($data, 'school_count')),
        );

        return response()->json(['message' => 'success', 'data' => $final], 200);
    }



    public function getStudentSchoolDataForLga(Request $request)
    {

        $session_term_id = getActiveSessionTerm()->id;
        if ($request->has('filters')) {
            if (!empty($request->filters['session_term_id']) && $request->filters['session_term_id'] > 0) {
                $session_term_id = $request->filters['session_term_id'];
            }
        }

        $students = Registration::join('schools', 'registrations.school_id', '=', 'schools.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->select(['schools.id as school_id', 'schools.school_name', 'schools.school_code', 'state_lgas.id', 'state_lgas.lganame', DB::raw('COUNT(registrations.id) as student_count')])
            ->where('schools.school_category', 'public')
            ->where('registrations.session_term_id', $session_term_id)
            ->where('state_lgas.lganame', $request->filters['lga_name']);

        if ($request->has('filters') && !empty($request->filters['school_type_id']) && $request->filters['school_type_id'] > 0) {
            $students->where('schools.schschool_type_id', $request->filters['school_type_id']);
        }

        $students->groupBy('schools.id')
            ->orderBy('state_lgas.lganame');

        return response()->json(['status' => true, 'data' => $students = $students->get()]);
    }


    public function getTeacherSchoolDataForLga(Request $request)
    {
        $teachers = Teacher::without(['school', 'user'])->join('schools', 'teachers.school_id', '=', 'schools.id')
            ->join('state_lgas', 'schools.state_lga_id', '=', 'state_lgas.id')
            ->select(['schools.id as school_id', 'schools.school_name', 'schools.school_code', 'state_lgas.id', 'state_lgas.lganame', DB::raw('COUNT(teachers.user_id) as teacher_count')])
            ->where('schools.school_category', 'public')
            ->where('state_lgas.lganame', $request->filters['lga_name']);

        if ($request->has('filters') && !empty($request->filters['school_type_id']) && $request->filters['school_type_id'] > 0) {
            $teachers->where('schools.schschool_type_id', $request->filters['school_type_id']);
        }

        $teachers->groupBy('schools.id')
            ->orderBy('schools.school_name');


        return response()->json(['status' => true, 'data' => $teachers = $teachers->get()]);
    }


    public function getTeachersInSchool(Request $request)
    {
        $teachers = Teacher::where('school_id', $request->filters['school_id'])->get();
        return response()->json(['status' => true, 'data' => $teachers]);
    }


    public function getSchoolTeacherStudentRatio(Request $request)
    {
        $session_term_id = getActiveSessionTerm()->id;
        $lga_id = 564;
        $where = " ";
        if ($request->has('filters')) {
            if (!empty($request->filters['session_term_id']) && $request->filters['session_term_id'] > 0) {
                $session_term_id = $request->filters['session_term_id'];
            }

            if (!empty($request->filters['lga_id']) && $request->filters['lga_id'] > 0) {
                $lga_id = $request->filters['lga_id'];
            }

            if (!empty($request->filters['school_type_id']) && $request->filters['school_type_id'] > 0) {
                $where .= " AND s.school_type_id = {$request->filters['school_type_id']} ";
            }
        }

        $teacher_student_ratio = DB::select("SELECT t_student.id, t_student.school_name,t_student.school_code, t_student.tot_student, t_teacher.tot_teachers FROM
                                    (
                                        SELECT s.id,s.school_name,s.school_code, COUNT(r.id) AS tot_student
                                        FROM schools s
                                        JOIN registrations r ON r.school_id = s.id
                                        WHERE r.session_term_id = $session_term_id
                                        AND s.state_lga_id = $lga_id
                                        AND s.school_category = 'public'
                                        $where
                                        GROUP BY s.id
                                    ) AS t_student

                                    JOIN
                                    (
                                        SELECT s.id,s.school_name, s.school_code,COUNT(t.user_id) AS tot_teachers
                                        FROM schools s
                                        JOIN teachers t ON t.school_id = s.id
                                        WHERE  s.state_lga_id = $lga_id
                                        AND s.school_category = 'public'
                                        $where
                                        GROUP BY s.id
                                    ) AS t_teacher

                                    ON t_teacher.id = t_student.id ORDER BY t_student.school_name");
        return response()->json(['status' => true, 'data' => $teacher_student_ratio]);
    }

    public function getStudentClassRatio(Request $request)
    {
        $session_term_id = getActiveSessionTerm()->id;
        $lga_id = 564;
        $where = " ";
        if ($request->has('filters')) {
            if (!empty($request->filters['session_term_id']) && $request->filters['session_term_id'] > 0) {
                $session_term_id = $request->filters['session_term_id'];
            }

            if (!empty($request->filters['lga_id']) && $request->filters['lga_id'] > 0) {
                $lga_id = $request->filters['lga_id'];
            }

            if (!empty($request->filters['school_type_id']) && $request->filters['school_type_id'] > 0) {
                $where .= " AND s.school_type_id = {$request->filters['school_type_id']} ";
            }
        }

        $class_student_ratio = DB::select("SELECT t_student.id, t_student.school_name,t_student.school_code, t_student.tot_student, t_class.tot_class FROM
                                    (
                                        SELECT s.id,s.school_name,s.school_code, COUNT(r.id) AS tot_student
                                        FROM schools s
                                        JOIN registrations r ON r.school_id = s.id
                                        WHERE r.session_term_id = $session_term_id
                                        AND s.state_lga_id = $lga_id
                                        AND s.school_category = 'public'
                                        $where
                                        GROUP BY s.id
                                    ) AS t_student

                                    JOIN
                                    (
                                        SELECT s.id,s.school_name, s.school_code,COUNT(cl.id) AS tot_class
                                        FROM schools s
                                        JOIN class_schools cl ON cl.school_id = s.id
                                        WHERE  s.state_lga_id = $lga_id
                                        AND s.school_category = 'public'
                                        $where
                                        GROUP BY s.id
                                    ) AS t_class

                                    ON t_class.id = t_student.id ORDER BY t_student.school_name");
        return response()->json(['status' => true, 'data' => $class_student_ratio]);
    }



    public function getClassesInSchool(Request $request)
    {
        $session_term_id = getActiveSessionTerm()->id;
        $lga_id = 564;
        $where = " ";
        if ($request->has('filters')) {
            if (!empty($request->filters['session_term_id']) && $request->filters['session_term_id'] > 0) {
                $session_term_id = $request->filters['session_term_id'];
            }

            if (!empty($request->filters['lga_id']) && $request->filters['lga_id'] > 0) {
                $lga_id = $request->filters['lga_id'];
            }

            if (!empty($request->filters['school_type_id']) && $request->filters['school_type_id'] > 0) {
                $where .= " AND s.school_type_id = {$request->filters['school_type_id']} ";
            }
        }

        $class_school = DB::select("SELECT s.id,s.school_name, s.school_code,COUNT(cl.id) AS tot_class
                                        FROM schools s
                                        JOIN class_schools cl ON cl.school_id = s.id
                                        WHERE  s.state_lga_id = $lga_id
                                        AND s.school_category = 'public'
                                        $where
                                        GROUP BY s.id");
        return response()->json(['status' => true, 'data' => $class_school]);
    }


    public function getFurnitureInSchool(Request $request)
    {
        $session_term_id = getActiveSessionTerm()->id;
        $lga_id = 564;
        $where = " ";
        if ($request->has('filters')) {
            if (!empty($request->filters['session_term_id']) && $request->filters['session_term_id'] > 0) {
                $session_term_id = $request->filters['session_term_id'];
            }

            if (!empty($request->filters['lga_id']) && $request->filters['lga_id'] > 0) {
                $lga_id = $request->filters['lga_id'];
            }

            if (!empty($request->filters['school_type_id']) && $request->filters['school_type_id'] > 0) {
                $where .= " AND s.school_type_id = {$request->filters['school_type_id']} ";
            }
        }

        $school_chair_desk_student_datas = DB::select("SELECT t_student.id, t_student.school_name,t_student.school_code, t_student.tot_student, t_infrastucture.furniture_analytics
                                    FROM
                                    (
                                        SELECT s.id,s.school_name,s.school_code, COUNT(r.id) AS tot_student
                                        FROM schools s
                                        JOIN registrations r ON r.school_id = s.id
                                        WHERE r.session_term_id = $session_term_id
                                        AND s.state_lga_id = $lga_id
                                        AND s.school_category = 'public'
                                        $where
                                        GROUP BY s.id
                                    ) AS t_student

                                    LEFT JOIN
                                    (
                                        SELECT s.id,s.school_name,s.school_code,si.furniture_analytics
                                        FROM schools s
                                        JOIN state_lgas sl ON s.state_lga_id = sl.id
                                        JOIN school_infastructures si ON s.id = si.school_id
                                        WHERE s.school_category = 'public'
                                        AND si.session_term_id = $session_term_id
                                        AND s.state_lga_id = $lga_id
                                        AND s.school_category = 'public'
                                        $where
                                    ) AS t_infrastucture
                                    ON t_infrastucture.id = t_student.id ORDER BY t_student.school_name");

        $rec = [];
        foreach ($school_chair_desk_student_datas as $data) {
            $dt['school_name'] = $data->school_name;
            $dt['school_code'] = $data->school_code;
            $dt['tot_student'] = $data->tot_student;

            $d['desk'] = 0;
            $d['chair'] = 0;

            if (!empty($data->furniture_analytics)) {
                $fa = json_decode($data->furniture_analytics, true);

                if (isset($fa['no_of_learners_desk_one_sitter'])) {
                    $d['desk'] += ($fa['no_of_learners_desk_one_sitter'] * 1);
                }
                if (isset($fa['no_of_learners_desk_two_sitter'])) {
                    $d['desk'] += ($fa['no_of_learners_desk_two_sitter'] * 2);
                }
                if (isset($fa['no_of_learners_desk_three_sitter'])) {
                    $d['desk'] += ($fa['no_of_learners_desk_three_sitter'] * 3);
                }
                if (isset($fa['no_of_learners_desk_four_sitter'])) {
                    $d['desk'] += ($fa['no_of_learners_desk_three_sitter'] * 4);
                }
                if (isset($fa['no_of_learners_desk_five_sitter'])) {
                    $d['desk'] += ($fa['no_of_learners_desk_five_sitter'] * 5);
                }
                if (isset($fa['no_of_learners_desk_six_sitter'])) {
                    $d['desk'] += ($fa['no_of_learners_desk_six_sitter'] * 6);
                }

                if (isset($fa['no_of_learners_chair_one_sitter'])) {
                    $d['chair'] += ($fa['no_of_learners_chair_one_sitter'] * 1);
                }
                if (isset($fa['no_of_learners_chair_two_sitter'])) {
                    $d['chair'] += ($fa['no_of_learners_chair_two_sitter'] * 2);
                }
                if (isset($fa['no_of_learners_chair_three_sitter'])) {
                    $d['chair'] += ($fa['no_of_learners_chair_three_sitter'] * 3);
                }
                if (isset($fa['no_of_learners_chair_four_sitter'])) {
                    $d['chair'] += ($fa['no_of_learners_chair_four_sitter'] * 4);
                }
                if (isset($fa['no_of_learners_chair_five_sitter'])) {
                    $d['chair'] += ($fa['no_of_learners_chair_five_sitter'] * 5);
                }
                if (isset($fa['no_of_learners_chair_six_sitter'])) {
                    $d['chair'] += ($fa['no_of_learners_chair_six_sitter'] * 6);
                }
            }

            $dt['tot_chair'] = $d['chair'];
            $dt['tot_desk'] = $d['desk'];
            $rec[] = $dt;
        }

        return response()->json(['status' => true, 'data' => $rec]);
    }
}
