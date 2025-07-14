<?php

namespace App\Http\Controllers\Core;

use Carbon\Carbon;
use App\Models\Week;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SessionTermWeek;

class WeekTermController extends Controller
{

    public function getAllWeek(Request $request)
    {
        return response()->json(['status' => true, 'data' => Week::all()]);
    }

    

    /**
     * Method to create a new week if its not existing  and update existing one.
     */
    public function saveWeek(Request $request, $id){
        //////loop through the entries
        foreach ($request->all() as $key => $week) {

            $week_term = SessionTermWeek::firstOrNew(array('week_id'=>$week['id'],'session_term_id'=>$id));

            $week_term->start_date = $week['start_date'];
            $week_term->end_date = $week['end_date'];
            $week_term->status = 'active';
            $week_term->save();
        }
        
       

        return true;
    }
    /**
     * Method to get automatically get the monday and friday of a week
     */
    private function generateWeek($i, $start) {

        $n = ($i-1)*7;
        $start_date = $start->addDays($n); 
        $end_date = strtotime($start_date->format('Y-m-d'). '+ 4 days');
        
        $data = ['start'=>$start_date->format('Y-m-d'), 'end'=>date('Y-m-d',$end_date)];
        return $data;

    }

    /**
     * Automatically save week
    */
    public function autoSaveWeek(Request $request, $ses_term) {
       
        $weeks = [];
        $validatedData = $request->validate([
            'start_date' => 'required'
        ]);
        /**
        *  For loop to pass start and end date of the week into 15 weeks
        */

        for($i=1; $i<=15; $i++) {
            
           $wk_start = new Carbon($request->input('start_date'));
           $monday = $wk_start->startOfWeek();
           array_push($weeks, $this->generateWeek($i,$monday));

        }
        /**
        *  Save the start and end date for each of the 15 weeks that has been pre-processed
        */
        foreach($weeks as $key => $value) {
           $week_term = SessionTermWeek::firstOrNew(array('week_id'=>$key+1,'session_term_id'=>$ses_term));

           $week_term->start_date = $value['start'];
           $week_term->end_date = $value['end'];
           $week_term->status = 'active';
           $week_term->save();
        }
        
        return true; 
    }
      
    
    /**
     * Manage week status.
     */
    public function manage_status(Request $request)
    {
        return $this->switch_status($request->get('id'), $request->get('status'));
    }


    private function switch_status($id, $status)
    {
        if ($status == 'active') {
            $deactivate = SessionTermWeek::where('status', 'active')->update(['status' => 'inactive']);
        }
        
        return SessionTermWeek::where('id', $id)->update(['status' => $status]);
    }


    public function activeSessionWeek()
    {
            $ses_term = getActiveSessionTerm();  
                
            $activeweek = getActiveWeek();
              
            $weekterm = SessionTermWeek::with('weeks')->where('session_term_id', $ses_term->id)->get()->toArray();
            $term_ends = ' ';
            $week_name = '';

            if(!is_null($activeweek)){
                $week_name = $activeweek->weeks->week_name;
            }
            elseif(is_null($activeweek) && $weekterm != []) {

                //To get the last week of the term
                
                $last_week = end($weekterm); 

                $start_date = Carbon::createFromFormat('Y-m-d',$last_week['start_date']);
                $end_date = Carbon::createFromFormat('Y-m-d',$last_week['end_date']);
                $check = Carbon::now()->between($start_date,$end_date);

                $nowDate = Carbon::now();
        
                //check if today date is greater than the end date
                $result = $nowDate->gt($end_date);

            
                if($check == true){
                    $term_ends = " (This term ends this week)";
                }
                
                if($result == true) {
                    $term_ends = " (This term has ended)";
                }

                 $week_name = $last_week['weeks']['week_name'];
            }

            if (!empty($ses_term)) {
                if (!empty($week_name)) {
                    return response()->json(['data' => $ses_term, 'session' => $ses_term->session->sesname, 'term' => $ses_term->term->term_name, 'week' => $week_name , 'end'=> $term_ends]);
                }
                return response()->json(['data' => $ses_term, 'session' => $ses_term->session->sesname, 'term' => $ses_term->term->term_name , 'end'=> $term_ends]);
            }        
    }
   
}
