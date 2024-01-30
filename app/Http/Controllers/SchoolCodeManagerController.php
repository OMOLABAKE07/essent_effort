<?php

namespace App\Http\Controllers;

use App\Models\SchoolCodeManager;
use Illuminate\Http\Request;

class SchoolCodeManagerController extends Controller
{
    
    public function generate_school_code()
    {
        getSchoolCode();
        response()->json(['message'=>"School Codes Generated_successfully"], 200);
    }

    
}
