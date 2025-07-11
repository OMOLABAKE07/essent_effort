<?php

namespace Database\Seeders;

use App\Models\AwardType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AwardTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $awardType = array(
            [
                'name' => "Best Teacher",
                'description' => "State Best Teachers Award",
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => "Best Administrator",
                'description' => "State Best Administrator Award",
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => "Best School",
                'description' => "State Best School Award",
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );
        foreach ($awardType as $key => $value) {
            AwardType::create($value);
        }
    }
}
