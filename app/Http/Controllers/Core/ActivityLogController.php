<?php

namespace App\Http\Controllers\Core;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index()
    {
        return Inertia::render("Core/ActivityLog/Index");
    }


    public function getPaginatedLogs(Request $request)
    {
        $startOfWeek = now()->startOfWeek(); // Get the start of the current week
        $endOfWeek = now()->endOfWeek(); // Get the end of the current week
        
        $logs = Activity::whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->orderBy('created_at', 'desc');

        if(!is_null($request->input('filters.from_date')) && !is_null($request->input('filters.to_date'))) {
            $from = $request->input('filters.from_date');
            $to = $request->input('filters.to_date');
            
            $logs = Activity::whereBetween('created_at', [$from, $to])
                        ->orderBy('created_at', 'desc');
        }

        if(!is_null($request->input('filters.user_id'))) {
            $user = $request->input('filters.user_id');
            $logs = Activity::where('causer_id', $user)->orderBy('created_at', 'desc');
            if(!is_null($request->input('filters.from_date')) && !is_null($request->input('filters.to_date'))) {
                $from = $request->input('filters.from_date');
                $to = $request->input('filters.to_date');
                
                $logs->whereBetween('created_at', [$from, $to])
                            ->orderBy('created_at', 'desc');
            }
        }
        
        return response()->json(['status' => true, 'data' => $logs->paginate(20)]);
    }


    public function getUserLogs(Request $request, $user_id = null)
    {
        $user = (is_null($user_id))? $request->user()->id : $user_id;
        $log = Activity::where('causer_id', $user)->orderBy('created_at', 'desc');
        if($request->has('limit')){
            $log->limit($request->limit);
        }

        if($request->has('paginate')){
            return response()->json(['status' => true, 'data' => $log->paginate(20)]);
        }else{
            return response()->json(['status' => true, 'data' => $log->get()]);
        }
    }

    // function to search user.......Returns 5 users at a time
    public function searchUser(Request $request)
    {
        $user =[];
        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            $user = User::where('users.lname', 'like', "%$searchData%")
                            ->orWhere('users.fname', 'like', "%$searchData%")
                            ->orWhere('users.email', 'like', "%$searchData%")
                            ->orWhere('users.userid', 'like', "%$searchData%")
                            ->orWhere('users.mname', 'like', "%$searchData%")->orderBy('lname', 'asc')
                            ->limit(5)->get();
        }
        return $user;
    }
}
