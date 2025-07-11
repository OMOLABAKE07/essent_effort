<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendanceConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('attendance_configurations')->insert($this->getMyAttendance());
    }

    
    private function getMyAttendance()
    {
        return $attendance = array(
            array('id' => 1, 'name' => 'Simple', 'description' => 'this wont allow you mark for previous days', 'status' => 'inactive'),
            array('id' => 2, 'name' => 'Complex', 'description' => 'this allows you mark for previous days', 'status' => 'active')
        );
    }
}
