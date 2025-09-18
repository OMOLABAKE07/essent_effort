<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BeceCertificateController extends Controller
{
    public function index()
    {
        return Inertia::render('LearnersEnrollment/Bece/Admin/Certificate/Index');
    }
}
