<?php

namespace App\Http\Controllers\FlagShip;

use Carbon\Carbon;
use App\Models\User;
use Inertia\Inertia;
use Ramsey\Uuid\Uuid;
use App\Models\School;
use App\Models\SchoolWebhook;
use App\Models\Session;
use App\Models\Student;
use App\Models\LinRequest;
use App\Models\ClassSchool;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\GuardianWard;
use App\Models\StudentNumberManager;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;


class FlagShipController extends Controller
{
	public function index()
	{
		return Inertia::render('FlagShip/Admin/Index');
	}


	public function getFlagShipSchool()
	{
		$flagshipschools = School::where('is_model', 'yes')->select('*')->get();
		return response()->json(['status' => true, 'data' => $flagshipschools], 200);
	}
}
