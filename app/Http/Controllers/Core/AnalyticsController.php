<?php

namespace App\Http\Controllers\Core;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AnalyticsController extends Controller
{
    public function student_class_registration(Request $request, $session_term = null)
    {
        $active_term = is_null($session_term) ? getActiveSessionTerm()->id : $session_term;
        $where = "";
        if($request->has('lga') && $request->input('lga') > 0){
            $where .= " AND schools.state_lga_id = ".$request->input('lga');
            // dd($request->input('lga'));
        }
        
        if($request->has('school_category') && $request->input('school_category') != ''){
            $where .= " AND schools.school_category = '$request->school_category'";
        }
       
        $data = DB::select("SELECT c.name, concat('#',SUBSTRING((lpad(hex(round(rand() * 10000000)),6,0)),-6)) AS bg_color, concat('#',SUBSTRING((lpad(hex(round(rand() * 10000000)),6,0)),-6)) AS hv_color, COUNT(r.id) AS total 
                FROM registrations r 
                JOIN users ON r.user_id = users.id
                JOIN students ON users.id = students.user_id
                JOIN schools ON students.school_id = schools.id
                JOIN class_schools cs ON cs.id = r.class_school_id
                JOIN class_descriptions cd ON cd.id = cs.class_description_id
                JOIN class_programmes cp ON cp.id = cd.class_programme_id
                JOIN classes c ON cp.classes_id = c.id
                WHERE r.session_term_id = $active_term  $where 
                GROUP BY c.id ");

        $datas['label'] = array_column($data, 'name');
        $datas['bg_color'] = array_column($data, 'bg_color');
        $datas['hv_color'] = array_column($data, 'hv_color');
        $datas['total'] = array_column($data, 'total');

        return $datas;
    }
}
