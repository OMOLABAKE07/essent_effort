<?php

namespace App\Http\Controllers\Core;

use Carbon\Carbon;
use App\Models\Week;
use App\Models\SessionTerm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\Session;
use App\Models\SessionTermWeek;
use App\Models\Term;
use Illuminate\Support\Facades\DB;

class SessionTermController extends Controller
{

    public function getActiveSessionTerm(Request $request)
    {
        $session_term = SessionTerm::with(['session', 'term'])->where('status', 'active')->first();
        return response()->json(['status' => true, 'data' => $session_term]);
    }


    /**
     * Display a listing of the week term.
     */
    public function getSessionTermWeeks($session_term = false)
    {
        $ses_term = getActiveSessionTerm();
        if ($session_term) {
            $ses_term = $session_term;
        }

        $term_weeks = [];

        if (!empty($ses_term)) {
            $term_weeks = Week::leftJoin('session_term_weeks', 'session_term_weeks.week_id', '=', 'weeks.id')
                ->select([
                    'session_term_weeks.*',
                    'weeks.id as weekid', 'session_term_weeks.status as wk_status',
                    'session_term_weeks.id as wk_id', 'weeks.*'
                ])
                ->where('session_term_weeks.session_term_id', $ses_term->id)->get();
        }
        return response()->json(['status' => true, 'data' => $term_weeks]);
    }


    public function getPaginatedSessionTerm(Request $request)
    {
        $session_term = SessionTerm::with(['session', 'term'])
            ->orderBy('session_id', 'desc')
            ->orderBy('term_id', 'desc')->orderBy('status', 'asc');

        // check if filters are being selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.session_id'))) {
                $session_term->where('session_id', $request->input('filters.session_id'));
            }
        }
        return response()->json(['status' => true, 'data' => $session_term->paginate(20)]);
    }


    public function create(Request $request)
    {
        $validatedData = $request->validate([
            'session_id' => "required| unique_with: session_terms, term_id",
            'term_id' => 'required',
            'status' => 'required'
        ]);


        if ($request->input('status') == 'active') {
            $deactivate = SessionTerm::where('status', 'active')->update(['status' => 'inactive']);
        }

        $create = SessionTerm::create([
            'session_id' => $request->input('session_id'),
            'term_id' => $request->input('term_id'),
            'status' => $request->input('status'),
        ]);

        return response()->json(['status' => true, 'data' => $create]);
    }

    // public function setCloseDate(Request $request, $session_term_id)
    // {
    //     $validatedData = $request->validate([
    //         'closing_date' => "required",
    //         'resumption_date' => "required",
    //     ]);

    //     $create = SessionTerm::where('id', $session_term_id)->update([
    //         'closing_date' => $request->input('closing_date'),
    //         'resumption_date' => $request->input('resumption_date')
    //     ]);

    //     return response()->json(['status' => true, 'data' => "Operation Successful"]);
    // }


    public function manage_status(Request $request)
    {
        return $this->switch_status($request->get('id'), $request->get('status'));
    }
    // public function manage_allocation(Request $request)
    // {
    //     return $this->allocation_status($request->get('id'), $request->get('status'));
    // }


    private function switch_status($id, $status)
    {
        $sesterm = SessionTerm::where('id', $id)->first();
        if ($status == 'active') {
            SessionTerm::where('status', 'active')->update(['status' => 'inactive']);
            // logic to insert teachers to the new term
            DB::select("INSERT IGNORE INTO teacher_schools (SELECT null, user_id, $sesterm->id, school_id, 'active', NOW(), NOW() FROM `teachers`)");
        }

        $sesterm->status = $status;
        $sesterm->save();

        return $sesterm;
    }
    public function manage_allocation(Request $request)
    {
        $id = $request->id;
        $status = $request->status;
        $sesterm = SessionTerm::where(['id' => $id])->update(['enable_allocation' => $status]);
        return $sesterm;
    }
    public function manage_attendance(Request $request)
    {
        $id = $request->id;
        $status = $request->status;
        $sesterm = SessionTerm::where(['id' => $id])->update(['enable_attendance' => $status]);
        return $sesterm;
    }
    public function manage_upload_status(Request $request)
    {
        $id = $request->id;
        $status = $request->status;
        $sesterm = SessionTerm::where(['id' => $id])->update(['enable_result_upload' => $status]);
        return $sesterm;
    }

    public function get_session_term(Request $request)
    {
        $data = SessionTerm::join('sessions as s', 's.id', 'session_terms.session_id')
            ->join('terms as t', 't.id', 'session_terms.term_id')->select('*', 'session_terms.id as id', 'session_terms.status as status')->orderBy('s.id', 'desc')->orderBy('t.id', 'asc')->get();

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_active_session_term(Request $request)
    {
        $data = SessionTerm::join('sessions as s', 's.id', 'session_terms.session_id')
            ->join('terms as t', 't.id', 'session_terms.term_id')
            ->select('*', 'session_terms.id as id', 'session_terms.status as status')
            ->where('s.status','active')
            ->where('session_terms.term_id','!=', 1)
            ->orderBy('s.id', 'desc')
            ->orderBy('t.id', 'asc')
            ->get();

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function get_sessions()
    {
        return response()->json(Session::where('status', 'active')->orderBy('created_at', 'desc')->get(), 200);
    }

    public function get_all_sessions()
    {
        return response()->json(Session::orderBy('id', 'desc')->get(), 200);
    }

    public function get_all_term()
    {
        return response()->json(Term::where('status', 'active')->orderBy('id', 'asc')->get(), 200);
    }

    public function prev_session($id)
    {

        return Session::where('id', $id - 1)->first();
    }

    public function create_holiday(Request $request)
    {
        try {
            $holidays = json_decode($request->holiday);
            $errorData = [
                'message' => [],
                'index' => []
            ];
    
            $sess = getActiveSessionTerm()->id;
    
            foreach ($holidays as $key => $holiday) {
                $holidayDate = $holiday->holiday_date;
    
                $weeks = SessionTermWeek::join('weeks', 'weeks.id', 'session_term_weeks.week_id')
                    ->select('weeks.id as wk_id', 'session_term_weeks.*')
                    ->where('session_term_weeks.session_term_id', $sess)
                    ->whereRaw("'$holidayDate' >= session_term_weeks.start_date AND '$holidayDate' <= session_term_weeks.end_date")
                    ->get();
    
                if ($weeks->isEmpty()) {
                    $errorData['message'][] = 'Date is not a valid week term date';
                    $errorData['index'][] = $key;
                    break;
                }
                
                if(empty($errorData['message']) == true){
                    foreach ($weeks as $wk) {
                        $existingHoliday = Holiday::where('holiday_date', $holidayDate)
                            ->where('session_term_id', $sess)
                            ->where('week_id', $wk->wk_id)
                            ->first();
        
                        if (!is_null($existingHoliday)) {
                            $existingHoliday->update([
                                'holiday_date' => $holiday->holiday_date,
                                'holiday_description' => $holiday->holiday_desc
                            ]);
                        } else {
                            Holiday::firstOrCreate([
                                'week_id' => intval($wk->wk_id),
                                'session_term_id' => intval($sess),
                                'holiday_description' => $holiday->holiday_desc,
                                'holiday_date' => $holiday->holiday_date,
                            ]);
                        }
                    }
                }
    
            }
    
            if (!empty($errorData['message'])) {
                return response()->json(['error_msg' => $errorData], 500);
            }
    
            return response()->json(['message' => "Holidays Created/Updated Successfully"], 200);
        } catch (\Throwable $th) {
            dd($th);
            throw $th;
        }
    }
    

    public function getPaginatedHoliday(Request $request)
    {
        $holidays = Holiday::join('weeks', 'weeks.id', 'holidays.week_id')
            ->join('session_term_weeks', 'session_term_weeks.week_id', '=', 'weeks.id')
            ->join('session_terms', 'session_terms.id', 'holidays.session_term_id')
            ->join('sessions', 'sessions.id', 'session_terms.session_id')
            ->join('terms', 'terms.id', 'session_terms.term_id')
            ->select('weeks.*', 'holidays.*', 'holidays.id as holiday_id', 'sessions.session_name as session_name', 'terms.term_name')
            ->distinct()
            ->orderBy('holidays.holiday_date', 'asc');

            if ($request->has('filters') && isset($request->filters['session_id'])) {
                $holidays->where('sessions.id', $request->filters['session_id']);
            }

            return response()->json(['data' =>  $holidays->paginate(10)], 200);
    }

    public function delete_holiday(Request $request)
    {
        $delete_holiday = Holiday::where('id', $request->id)->first();
        if(is_null($delete_holiday)){
            return response()->json(['message' => "Whoops,Holiday Not Exist On Our Database"], 500);
        }
        $delete_holiday->delete();

        return response()->json(['message' => "Holiday Deleted Successfully"], 200);
    }
}