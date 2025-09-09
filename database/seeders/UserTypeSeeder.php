<?php

namespace Database\Seeders;

use App\Models\UserType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user_type_names = array(
            ['user_type_name' => "Ministry Staff", 'created_at' => now()],
            ['user_type_name' => "School Management", 'created_at' => now()],
            ['user_type_name' => "Teachers", 'created_at' => now()],
            ['user_type_name' => "Student", 'created_at' => now()],
            ['user_type_name' => "Parent", 'created_at' => now()],
            ['user_type_name' => "Agent", 'created_at' => now()],
            ['user_type_name' => "Prospective", 'created_at' => now()],
            ['user_type_name' => "School Owner", 'created_at' => now()],
            ['user_type_name' => "Training Center Coordinator", 'created_at' => now()],
            ['user_type_name' => "Training Center Organization Staff", 'created_at' => now()],
            ['user_type_name' => "Training Center Student", 'created_at' => now()],
            ['user_type_name' => "Ogsq Admin", 'created_at' => now()],
            ['user_type_name' => "Ame Facilitator", 'created_at' => now()],
            ['user_type_name' => "Ame Student", 'created_at' => now()],
            ['user_type_name' => "Ame Head", 'created_at' => now()],
        );

        // DB::table('user_types')->insert($user_type_names);
        foreach ($user_type_names as $user_type) {
            $user = UserType::updateOrCreate(
                [
                    'user_type_name' => $user_type['user_type_name']
                ],
                [

                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
