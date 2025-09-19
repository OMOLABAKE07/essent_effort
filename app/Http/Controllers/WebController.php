<?php

namespace App\Http\Controllers;

use App\Models\Phet\Activity;
use Illuminate\Http\Request;

class WebController extends Controller
{
    public function index()
    {
        return view('Diaper.diper');
    }
    public function fetch_phet_analytic()
    {
        $fetch_phet_analytic = Activity::sum('watch_count');
        return response()->json(['total_phet_count' => $fetch_phet_analytic], 200);
    }
}
