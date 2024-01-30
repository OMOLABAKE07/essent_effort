<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('positions')->insert($this->getMyPositions());
    }

    private function getMyPositions()
    {
        return $state = array(
            array('id' => 1, 'position_name' => 'School Head'),
            // array('id' => 2, 'position_name' => 'Portal Adminstrator'),
            // array('id' => 3, 'position_name' => 'Janitor')
        );
    }
}
