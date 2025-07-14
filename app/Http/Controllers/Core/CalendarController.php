<?php

namespace App\Http\Controllers\Core;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Core/Structure/Calendar/Index');
    }
}
