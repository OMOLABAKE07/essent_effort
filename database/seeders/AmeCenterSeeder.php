<?php

namespace Database\Seeders;

use App\Models\AgencyForMassEducation\AmeCenter;
use App\Models\AgencyForMassEducation\AmeProgramme;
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
		// Seed AmeCenter records
		$literacyCenter = AmeCenter::updateOrCreate(
			['center_id' => 1],
			[
				'status' => 'active',
			]
		);

		$vocationalCenter = AmeCenter::updateOrCreate(
			['center_id' => 2],
			[
				'status' => 'active',
			]
		);

		// Seed AmeProgramme records
		AmeProgramme::updateOrCreate(
			[
				'ame_center_type' => 'Literacy',
				'ame_programme_name' => 'Literacy',
			],
			[
				'ame_levels' => json_encode(['Level 1']),
			]
		);

		AmeProgramme::updateOrCreate(
			[
				'ame_center_type' => 'Vocational',
				'ame_programme_name' => 'Vocational',
			],
			[
				'ame_levels' => json_encode(['Level 1']),
			]
		);
	}
}
