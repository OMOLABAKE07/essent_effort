<?php

namespace App\Http\Controllers\Core;

use App\Models\Session;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SessionTerm;
use App\Models\Term;

class SessionController extends Controller
{
    public function index(){
        $sessions = Session::orderBy('id', 'desc')->get();
        return response()->json(['status' => true, 'data' => $sessions]);
    }


    public function getPaginatedSessions(){
        return response()->json(['status' => true, 'data' => Session::paginate(50)]);
    }



    public function create(Request $request)
    {
        $this->validate($request, [
            'session_name' => 'required | unique:sessions,session_name',
            'status' => 'required',
        ]);
        $session = Session::create([
            'session_name' => $request->input('session_name'),
            'status' => $request->input('status'),
        ]);
        
        return response()->json(['status' => true, 'data' => $session]);
    }


    public function update(Request $request, $session_id)
    {
        $session = Session::where('id', $session_id);
        $validated = $request->validate([
            'session_name' => 'required|unique:sessions,session_name,' . $request->input('id'),
            'status' => 'required',
        ]);

        $session->update([
            'session_name' => $request->input('session_name'),
            'status' => $request->input('status')
        ]);

        return response()->json(['status' => true, 'data' => $session]);
    }




    public function getAllTerm(Request $request)
    {
        return response()->json(['status' => true, 'data' => Term::all()]);
    }
    
}
