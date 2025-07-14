<?php

namespace Database\Seeders;

use App\Models\AgencyForMassEducation\AmeCenter;
use App\Models\AgencyForMassEducation\AmeProgramme;
use App\Models\AgencyForMassEducation\AmeCenterType; // Add this if you have a model
use Illuminate\Database\Seeder;

class AmeCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AmeCenterType::updateOrCreate(
            ['center_type_id' => 1],
            ['name' => 'Literacy']
        );

        AmeCenterType::updateOrCreate(
            ['center_type_id' => 2],
            ['name' => 'Vocational']
        );


        $literacyCenter = AmeCenter::updateOrCreate(
            ['center_id' => 1],
            [
                'center_type_id' => 1,
                'status' => 'active',
            ]
        );

        $vocationalCenter = AmeCenter::updateOrCreate(
            ['center_id' => 2],
            [
                'center_type_id' => 2,
                'status' => 'active',
            ]
        );

        AmeProgramme::updateOrCreate(
            [
                'center_type_id' => 1,
                'ame_programme_name' => 'Literacy',
            ],
            [
                'ame_levels' => json_encode(['Level 1']),
            ]
        );

        AmeProgramme::updateOrCreate(
            [
                'center_type_id' => 2,
                'ame_programme_name' => 'Vocational',
            ],
            [
                'ame_levels' => json_encode(['Level 1']),
            ]
        );
    }
}