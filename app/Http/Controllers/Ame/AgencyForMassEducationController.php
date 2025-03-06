<?php
namespace App\Http\Controllers\Ame;

use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Inertia\Inertia;

class AgencyForMassEducationController extends Controller
{
	public function index()
	{
		return Inertia::render('AgencyForMassEducation/Index');
	}

	public function programme()
	{
		return Inertia::render('AgencyForMassEducation/Programme/Index');
	}

	public function curriculum()
	{
		return Inertia::render('AgencyForMassEducation/Curriculum/Index');
	}

	public function center()
	{
		return Inertia::render('AgencyForMassEducation/Center/Index');
	}

	public function profile()
	{
		return Inertia::render('AgencyForMassEducation/Profile/Index');
	}
}
