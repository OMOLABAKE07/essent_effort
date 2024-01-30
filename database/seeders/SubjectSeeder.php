<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('subjects')->insert($this->getSubjects());
    }


    private function getSubjects(){
        return $subject = array(
            array('id' => 1, 'division_id'=> 4 ,'subject_name' => 'ENGLISH LANGUAGE', 'subject_code' => 'ENG', 'status' => 'active'),
            array('id' => 2, 'division_id'=> 4 ,'subject_name' => 'MATHEMATICS', 'subject_code' => 'MTH', 'status' => 'active'),
            array('id' => 3, 'division_id'=> 4 ,'subject_name' => 'YORUBA', 'subject_code' => 'YOR', 'status' => 'active'),
            array('id' => 4, 'division_id'=> 4 ,'subject_name' => 'BASIC SCIENCE AND TECHNOLOGY', 'subject_code' => 'BTECH', 'status' => 'active'),
            array('id' => 5, 'division_id'=> 4 ,'subject_name' => 'PRE-VOCATIONAL STUDIES', 'subject_code' => 'PVS', 'status' => 'active'),
            array('id' => 6, 'division_id'=> 4 ,'subject_name' => 'NATIONAL VALUES EDUCATION', 'subject_code' => 'NVE', 'status' => 'active'),
            array('id' => 7, 'division_id'=> 4 ,'subject_name' => 'ISLAMIC RELIGIOUS STUDIES', 'subject_code' => 'IRS', 'status' => 'active'),
            array('id' => 8, 'division_id'=> 4 ,'subject_name' => 'CHRISTIAN RELIGIOUS STUDIES', 'subject_code' => 'CRS', 'status' => 'active'),
            array('id' => 9, 'division_id'=> 4 ,'subject_name' => 'CULTURE AND CREATIVE ART', 'subject_code' => 'ART', 'status' => 'active'),
            array('id' => 10, 'division_id'=> 4 ,'subject_name' => 'FRENCH LANGUAGE', 'subject_code' => 'FRE', 'status' => 'active'),
            array('id' => 11, 'division_id'=> 4 ,'subject_name' => 'BUSINESS STUDIES', 'subject_code' => 'BSTD', 'status' => 'active'),
            array('id' => 12, 'division_id'=> 4 ,'subject_name' => 'ARABIC', 'subject_code' => 'ARAB', 'status' => 'active'),
            array('id' => 13, 'division_id'=> 4 ,'subject_name' => 'HISTORY', 'subject_code' => 'HST', 'status' => 'active'),
        );
    }
}
