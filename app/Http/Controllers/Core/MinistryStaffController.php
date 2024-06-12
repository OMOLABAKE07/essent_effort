<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\MinistryStaff;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MinistryStaffController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Core/Users/MinistryStaff/Index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $request->validate([
            'userid' => 'required',
            'lname' => 'required',
            'fname' => 'required',
            'mname' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'sex' => 'required',
            'staff_type' => 'required',
            'zonal_lga_id' => 'required',
            'image' => 'required',
        ]);
        $path = 'avatars/ministry_staff/';
        $checkCreds = User::where('userid', $request->userid)
            ->orWhere('email', $request->email)
            ->orWhere('phone', $request->phone)->count();

        if ($checkCreds > 0) {
            return response()->json(['message' => "StaffId or Email or Phone number already exist"], 209);
        }

        DB::transaction(function () use ($request, $path) {
            $user = User::create([
                'fname' => $request->fname,
                'userid' => $request->userid,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'sex' => $request->sex,
                'email' => $request->email,
                'email_verified_at' => Carbon::now(),
                'phone' => $request->phone,
                'password' => Hash::make('12345678'),
                'user_type_id' => 1,
            ]);
            if ($request->zonal_lga_id !== "undefined") {
                $min_staff = MinistryStaff::create([
                    'user_id' => $user->id,
                    'staff_type' => $request->staff_type,
                    'zonal_lga_id' => $request->zonal_lga_id,
                    'ministry_staff_category' => $request->ministry_staff_category
                ]);
            } else {
                $min_staff = MinistryStaff::create([
                    'user_id' => $user->id,
                    'staff_type' => $request->staff_type,
                    'ministry_staff_category' => $request->ministry_staff_category
                ]);
            }
            $user->image =  ($request->image == "undefined") ? "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848" : uploadAvater($request->image, $path, $user->id);
            $user->save();
        });
        return response()->json(['message' => "Ministry staff created Successfully"], 200);
    }


    public function downloadCsv(Request $request)
    {
        $data_name = "ministry_staff";
        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $data_name . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator('Ministry staff Upload')
            ->setLastModifiedBy(" Admin")
            ->setTitle("Ministry Staff List for ")
            ->setSubject("ministry staff")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Registered minitry staff")
            ->setKeywords("office 2007 openxml Ministry staff List ")
            ->setCategory("Uploadable Ministry Staff format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getColumnDimension('L')->setVisible(false);
        $sheet->protectCells('A1:H4', 'Dipo');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('B5:H104')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell B5 to F107 (100) editable
        // $sheet->getColumnDimension('L')->setVisible(false);
        // loop to set validation on sex input in cells F8 to F107 and make sure it only contains male or female sex specifications
        for ($cell = 5; $cell <= 104; $cell++) {
            $validation = $sheet->getCell('H' . $cell)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Sex Input error');
            $validation->setError('Value is not in list.');
            $validation->setPromptTitle('Pick from list');
            $validation->setPrompt('Please pick a value from the drop-down list.');
            $validation->setFormula1('"male, female"');
        }

        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:H4')->applyFromArray($styleArray);     // set cells A2 to F7 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:H1');

        $sheet->getStyle('A1:H1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A1:H1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A1:H1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'This excel sheet can only accomodate 100 Ministry staff at a time. Download another worksheet to add more students');
        $sheet->mergeCells('A2:H2');                                                //  merge cells A2 to F2
        $sheet->setCellValue('A2', 'Ministry Staff Registration  ');   //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:H3');
        $sheet->setCellValue('A3', '');
        $sheet->setCellValue('A4', '#');                                            //  set cell A4 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A8
        $number = 0;
        for ($cell = 5; $cell <= 104; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }


        $sheet->setCellValue('B4', 'MinistryStaff ID');           //  set cell B4 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(13);      //  set column width for column B
        $sheet->setCellValue('C4', 'Surname');           //  set cell C4 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(20);      //  set column width for column C
        $sheet->setCellValue('D4', 'First Name');            //  set cell D4 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(20);      //  set column width for column D
        $sheet->setCellValue('E4', 'Middle Name');          //  set cell E4 to non editable header (Middle Name)
        $sheet->getColumnDimension('E')->setWidth(20);      //  set column width for column E
        $sheet->setCellValue('F4', 'Phone');
        $sheet->setCellValue('G4', 'Email');
        $sheet->setCellValue('H4', 'Sex');                  //  set cell J4 to non editable header (Sex)
        $sheet->getColumnDimension('H')->setWidth(10);       //  set column width for column F

        $sheet->setCellValue('L1', $data_name);
        $sheet->setCellValue('L2', $request->payload["staff_type"]);
        $sheet->setCellValue('L3', $request->payload["zonal_lga_id"]);

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }



    public function uploadMultipleTeacher(Request $request)
    {
        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting

        $spreadsheet = IOFactory::load($request->file());
        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();      //get the highest row earlier defined during upload (i.e. 100);
        $fileType = $sheet->getCell('L1')->getValue();
        $staff_type = $sheet->getCell('L2')->getValue();
        $zonal = $sheet->getCell('L3')->getValue();
        if ($fileType == 'ministry_staff' && $staff_type != '') {
            $response = [];
            $status_code = 0;
            for ($row = 5; $row <= $highestRow; $row++) {

                $staff_id = (string) $sheet->getCellByColumnAndRow(2, $row)->getValue();
                $lname = (string) $sheet->getCellByColumnAndRow(3, $row)->getValue();
                $fname = (string) $sheet->getCellByColumnAndRow(4, $row)->getValue();
                $mname = (string) $sheet->getCellByColumnAndRow(5, $row)->getValue();
                $phone = (string) $sheet->getCellByColumnAndRow(6, $row)->getValue();
                $email = (string) $sheet->getCellByColumnAndRow(7, $row)->getValue();
                $sex = (string) $sheet->getCellByColumnAndRow(8, $row)->getValue();
                if ($staff_id != null && $fname != null && $lname != null && $email != null && $sex != null  && $phone != null && $staff_type != null) {
                    $fulldetails = 'Staff Id: ' . $staff_id . ' already exist for ' . $lname . ' ' . $fname . ' ' . $mname;

                    $checkForDuplicate = User::where('userid', $staff_id)->count();
                    if ($checkForDuplicate > 0) {
                        array_push($response, ['error' => $fulldetails]);
                        $status_code = 202;
                    } else {

                        $user = User::create([
                            'userid' => $staff_id,
                            'user_type_id' => 1,
                            'fname' => $fname,
                            'lname' => $lname,
                            'mname' => $mname,
                            'email' => $email,
                            'phone' => $phone,
                            'sex' => $sex,
                            'password' => Hash::make('12345678'),
                        ]);
                        if ($user) {
                            MinistryStaff::create([
                                'user_id' => $user->id,
                                'staff_type' => $staff_type,
                                'zonal_lga_id' => ($zonal != '') ? $zonal : null,
                                'ministry_staff_category' => $request->ministry_staff_category
                            ]);
                            array_push($response, ['staff' => $user]);
                            $status_code = 203;
                        }
                    }
                }
            }
            return response()->json($response, $status_code);
        } else {
            return response([
                'error' => 'Wrong file uploaded for Ministry staff, please check  the data and try again'
            ], 205);
        }
    }



    public function getPaginatedMinistryStaff(Request $request)
    {
        $mins_staff = DB::table('ministry_staff')
            ->select(
                'ministry_staff.*',
                'state_lgas.lganame',
                'states.stname',
                'users.id',
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'users.phone',
                'users.user_type_id',
                'users.sex',
                'users.dob',
                'users.image',
                'users.lga_id',
                'users.address',
                'users.userid',
                'users.signature'
            )
            ->join('users', 'ministry_staff.user_id', '=', 'users.id')
            ->leftJoin('state_lgas', 'ministry_staff.zonal_lga_id', '=', 'state_lgas.id')
            ->leftJoin('states', 'state_lgas.state_id', 'states.id');
        // ->where('users.id', '!=', auth()->user()->id)

        // restric ministry staff record for zonal officer
        if ($request->user()->ministry_staff) {
            if ($request->user()->ministry_staff->ministry_staff_category != 'all') {
                $mins_staff->where('ministry_staff.ministry_staff_category', $request->user()->ministry_staff->ministry_staff_category);
            }
        }


        if ($request->has('filters')) {
            if (!is_null($request->input('filters.staff_type'))) {
                $mins_staff->where('staff_type', $request->input('filters.staff_type'));
            }

            if (!is_null($request->input('filters.staff_category'))) {
                $mins_staff->where('ministry_staff_category', $request->input('filters.staff_category'));
            }

            if (!is_null($request->input('filters.search'))) {
                $mins_staff->where(function ($query) use ($request) {
                    $query->where('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        return response()->json(['status' => true, 'data' => $mins_staff->paginate(40)]);
    }



    public function edit(Request $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::where('id', $request->user_id)->update([
                'userid' => $request->staff_id,
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make(strtolower($request->lname)),
                'sex' => $request->sex,
            ]);
            $min_staff = MinistryStaff::where('user_id', $request->user_id)->update([
                'user_id' => $request->user_id,
                'staff_type' => $request->staff_type,
                'zonal_lga_id' => ($request->staff_type == "zonal") ? $request->zonal_lga_id : null,
                'ministry_staff_category' => $request->ministry_staff_category,
                'status' => $request->staff_status

            ]);
        });
        return response()->json(['message' => "Ministry Staff updated Successfully"], 200);
    }


    public function get_ministry_analytics(Request $request)
    {
        $analytics = MinistryStaff::join('users', 'ministry_staff.user_id', '=', 'users.id')
            ->select(DB::raw("COUNT(ministry_staff.user_id) AS total,
                            SUM(users.sex = 'male') AS total_male,
                            SUM(users.sex = 'female') AS total_female,
                            SUM(ministry_staff.staff_type = 'zonal') AS total_zonal,
                            SUM(ministry_staff.staff_type = 'zonal' AND users.sex = 'male') AS total_zonal_male,
                            SUM(ministry_staff.staff_type = 'zonal' AND users.sex = 'female') AS total_zonal_female,
                            SUM(ministry_staff.staff_type = 'administrative') AS total_admin,
                            SUM(ministry_staff.staff_type = 'administrative'  AND users.sex = 'male') AS total_admin_male,
                            SUM(ministry_staff.staff_type = 'administrative' AND users.sex = 'female') AS total_admin_female"));
        // if ($request->has('filters')) {
        //     if (!is_null($request->input('filters.lga'))) {
        //         $analytics->where('school.state_lga_id', $request->input('filters.lga'));
        //     }
        // }

        if ($request->user()->ministry_staff) {
            if ($request->user()->ministry_staff->ministry_staff_category != 'all') {
                $analytics->where('ministry_staff_category', $request->user()->ministry_staff->ministry_staff_category);
            }
        }

        return response()->json(['status' => true, 'data' => $analytics->first()]);
    }
}
