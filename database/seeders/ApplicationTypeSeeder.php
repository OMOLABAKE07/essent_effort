<?php

namespace Database\Seeders;

use App\Models\Apptype;
use Illuminate\Database\Seeder;

class ApplicationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = array(
            array(
                'id' => 1,
                'apptype_name' => "Screening Test",
                // 'apptype_name' => "Common Entrance",
                'status' =>  'active'
            ),
            array(
                'id' => 2,
                'apptype_name' => "BECE",
                'status' =>  'active'
            ),
            array(
                'id' => 3,
                'apptype_name' => "Special Placement",
                'status' =>  'active'
            ),
            array(
                'id' => 4,
                'apptype_name' => "Relocation",
                'status' =>  'active'
            ),
            array(
                'id' => 5,
                'apptype_name' => "Normal Placement",
                'status' =>  'active'
            ),
            array(
                'id' => 6,
                'apptype_name' => "School transfer",
                'status' =>  'active'
            ),
            array(
                'id' => 7,
                'apptype_name' => "Technical Screening Test",
                'status' =>  'active'
            )
        );


        foreach ($admin as $value) {
            $user = Apptype::updateOrCreate($value);
        }
    }
}
