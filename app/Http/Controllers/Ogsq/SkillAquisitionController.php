<?php

namespace App\Http\Controllers\Ogsq;


use Inertia\Inertia;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;



class SkillAquisitionController extends Controller
{
    public function index()
    {
        return Inertia::render('Ogsq/Admin/SkillQualification/Index');
    }
}
