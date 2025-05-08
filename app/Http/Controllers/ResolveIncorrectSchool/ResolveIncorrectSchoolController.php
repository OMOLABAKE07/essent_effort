<?php

namespace App\Http\Controllers\ResolveIncorrectSchool;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ResolveIncorrectSchoolController extends Controller
{
	public function index()
	{
		return Inertia::render('ResolveIncorrectSchool/Index');
	}
}
