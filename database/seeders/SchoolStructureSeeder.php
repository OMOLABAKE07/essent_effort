<?php

namespace Database\Seeders;

use App\Models\ClassDescription;
use App\Models\ClassProgramme;
use App\Models\Programme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolStructureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sessions')->insert($this->sessions());
        DB::table('session_terms')->insert($this->session_term());
        DB::table('school_admission_categories')->insert($this->schoolAdmissionCategory());
        DB::table('school_types')->insert($this->schoolType());
        DB::table('divisions')->insert($this->division());
        DB::table('programmes')->insert($this->programme());
        DB::table('classes')->insert($this->classes());

        $programmes = Programme::all();
        // dd($programmes);
        #preload program class
        foreach ($programmes as $key => $value) {
         
            if($value['prog_code'] == 'CRE'){
               $classes = DB::select("select * from classes where SUBSTR(name, 1, 2) = 'CR'");
               foreach($classes as $myClass){
                   ClassProgramme::create([
                       'classes_id' =>$myClass->id,
                       'programme_id' => $value->id
                   ]);
               }
            }
            if($value['prog_code'] == 'KG'){
    
                $classes = DB::select("select * from classes where SUBSTR(name, 1, 2) = 'KG'");
                foreach($classes as $myClass){
                    ClassProgramme::create([
                        'classes_id' =>$myClass->id,
                        'programme_id' => $value->id
                    ]);
                }
    
            }
            if($value['prog_code'] == 'PRY'){
                $classes = DB::select("select * from classes where SUBSTR(name, 1, 2) = 'PR'");
                foreach($classes as $myClass){
                    ClassProgramme::create([
                        'classes_id' =>$myClass->id,
                        'programme_id' => $value->id
                    ]);
                }
            }
            if($value['prog_code'] == 'JS'){
                $classes = DB::select("select * from classes where SUBSTR(name, 1, 2) = 'JS'");
                foreach($classes as $myClass){
                    ClassProgramme::create([
                        'classes_id' =>$myClass->id,
                        'programme_id' => $value->id
                    ]);
                }
            }
            if($value['prog_code'] == 'SS_SCIENCE'){
                $classes = DB::select("select * from classes where SUBSTR(name, 1, 2) = 'SS'");
                foreach($classes as $myClass){
                    ClassProgramme::create([
                        'classes_id' =>$myClass->id,
                        'programme_id' => $value->id
                    ]);
                }
            }
            if($value['prog_code'] == 'SS_HUMANITIES'){
                $classes = DB::select("select * from classes where SUBSTR(name, 1, 2) ='SS'");
                foreach($classes as $myClass){
                    ClassProgramme::create([
                        'classes_id' =>$myClass->id,
                        'programme_id' => $value->id
                    ]);
                }
            }
            if($value['prog_code'] == 'SS_TECHNOLOGY'){
                $classes = DB::select("select * from classes where SUBSTR(name, 1, 2) = 'SS'");
                foreach($classes as $myClass){
                    ClassProgramme::create([
                        'classes_id' =>$myClass->id,
                        'programme_id' => $value->id
                    ]);
                }
            }
            if($value['prog_code'] == 'git '){
                $classes = DB::select("select * from classes where SUBSTR(name, 1, 2) = 'SS'");
                foreach($classes as $myClass){
                    ClassProgramme::create([
                        'classes_id' =>$myClass->id,
                        'programme_id' => $value->id
                    ]);
                }
            }
            
        }
        $classesProgramme = ClassProgramme::all();
        $armname = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W', 'X', 'Y', 'Z'];
        foreach ($armname as $key => $val) {
            foreach ($classesProgramme as $key => $value) {
                ClassDescription::create([
                    'class_programme_id' => $value->id,
                    'name' => $val,
                    'status' => (in_array($val, ['A', 'B', 'C', 'D', 'E','F','G','H','I','J']))?'active':'inactive'
                ]);
            }
        }

    }
    public function schoolType()
    {
        return $school_type = array(
            array('id' => '1','type' => 'Primary School','desc' => NULL,'created_at' => '2021-02-23 12:43:49','updated_at' => '2021-02-25 12:50:59'),
            array('id' => '2','type' => 'Junior Secondary School','desc' => NULL,'created_at' => '2021-02-23 12:43:49','updated_at' => '2021-02-25 12:51:18'),
            array('id' => '3','type' => 'Senior Secondary School','desc' => NULL,'created_at' => '2021-02-23 12:43:49','updated_at' => '2021-02-23 18:10:45'),
            array('id' => '4','type' => 'Combined Secondary School','desc' => NULL,'created_at' => '2021-02-23 12:43:49','updated_at' => '2021-02-23 18:10:45'),
            array('id' => '5','type' => 'Technical School','desc' => NULL,'created_at' => '2021-02-23 12:43:49','updated_at' => '2021-02-23 18:10:45')
          );
    }

    public function schoolAdmissionCategory()
    {
        return  $admin = array(
            array(
                'id' => 1,
                'school_category' => "CE",
                
            ),
            array(
                'id' => 2,
                'school_category' => "BECE",
                
            ),
            array(
                'id' => 3,
                'school_category' => "CE/BECE",
            ),
        );
    }
    public function division(){
     return  $user_type_names = array(
            ['id'=> 1, 'name' => "CRECHE",  'div_code'=> 'CRE','status' => 'active'],
            ['id'=> 2, 'name' => "KG", 'div_code'=> 'KG','status' => 'active'],
            ['id'=> 3, 'name' => "PRIMARY", 'div_code'=> 'PRY','status' => 'active'],
            ['id'=> 4, 'name' => "JUNIOR SECONDARY", 'div_code'=> 'JSS','status' => 'active'],
            ['id'=> 5, 'name' => "SENIOR SECONDARY", 'div_code'=> 'SSS','status' => 'active']
        );
    }
    public function programme(){
     return  $user_type_names = array(
            ['id'=> 1, 'name' => "Creche", 'prog_code'=>'CRE', 'status' => 'active', 'division_id' => 1],
            ['id'=> 2, 'name' => "Kindergarten",'prog_code'=>'KG', 'status' => 'active', 'division_id' => 2],
            ['id'=> 3, 'name' => "Primary",'prog_code'=>'PRY', 'status' => 'active', 'division_id' => 3],
            ['id'=> 4, 'name' => "Junior Secondary",'prog_code'=>'JS', 'status' => 'active', 'division_id' => 4],
            ['id'=> 6, 'name' => "Senior Secondary Science",'prog_code'=>'SS_SCIENCE', 'status' => 'active', 'division_id' => 5],
            ['id'=> 7, 'name' => "Senior Secondary Humanities",'prog_code'=>'SS_HUMANITIES', 'status' => 'active', 'division_id' => 5],
            ['id'=> 8, 'name' => "Senior Secondary Technology",'prog_code'=>'SS_TECHNOLOGY', 'status' => 'active', 'division_id' => 5],
            ['id'=> 9, 'name' => "Senior Secondary Business",'prog_code'=>'git ', 'status' => 'active', 'division_id' => 5]
        );
    }
    public function classes(){
        return  $user_type_names = array(
               ['id'=> 1, 'division_id' => '1', 'name' => "CRECHE 1",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 2, 'division_id' => '1', 'name' => "CRECHE 2",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 3, 'division_id' => '2', 'name' => "KG 1",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 4, 'division_id' => '2', 'name' => "KG 2",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 5, 'division_id' => '3', 'name' => "PRY 1",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 6, 'division_id' => '3', 'name' => "PRY 2",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 7, 'division_id' => '3', 'name' => "PRY 3",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 8, 'division_id' => '3', 'name' => "PRY 4",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 9, 'division_id' => '3', 'name' => "PRY 5",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 10, 'division_id' => '3', 'name' => "PRY 6",  'school_type_code' => 'PRY', 'status' => 'active'],
               ['id'=> 11, 'division_id' => '4', 'name' => "JSS 1",  'school_type_code' => 'J_SEC', 'status' => 'active'],
               ['id'=> 12, 'division_id' => '4', 'name' => "JSS 2",  'school_type_code' => 'J_SEC', 'status' => 'active'],
               ['id'=> 13, 'division_id' => '4', 'name' => "JSS 3",  'school_type_code' => 'J_SEC', 'status' => 'active'],
               ['id'=> 14, 'division_id' => '5', 'name' => "SSS 1",  'school_type_code' => 'S_SEC', 'status' => 'active'],
               ['id'=> 15, 'division_id' => '5', 'name' => "SSS 2",  'school_type_code' => 'S_SEC', 'status' => 'active'],
               ['id'=> 16, 'division_id' => '5', 'name' => "SSS 3",  'school_type_code' => 'S_SEC', 'status' => 'active'],
           );
       }

    public function sessions(){
        return  $data = array(
               ['id'=> 1, 'session_name' => '2020/2021', 'status' => 'active'],
               ['id'=> 2, 'session_name' => '2022/2022', 'status' => 'inactive'],
           );
       }
    public function session_term(){
        return  $data = array(
               ['id'=> 1, 'session_id' => 1, 'term_id' => 1, 'status' => 'active'],
               ['id'=> 2, 'session_id' => 1,'term_id' => 2, 'status' => 'inactive'],
               ['id'=> 3, 'session_id' => 1,'term_id' => 3, 'status' => 'inactive'],
               ['id'=> 4, 'session_id' => 2,'term_id' => 1, 'status' => 'inactive'],
               ['id'=> 5, 'session_id' => 2,'term_id' => 2, 'status' => 'inactive'],
               ['id'=> 6, 'session_id' => 2,'term_id' => 3, 'status' => 'inactive'],
           );
       }
}
