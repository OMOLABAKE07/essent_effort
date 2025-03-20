<?php

namespace Database\Seeders;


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
            ['id' => 1, 'user_type_name' => "Ministry Staff", 'created_at' => now()],
            ['id' => 2, 'user_type_name' => "School Management", 'created_at' => now()],
            ['id' => 3, 'user_type_name' => "Teachers", 'created_at' => now()],
            ['id' => 4, 'user_type_name' => "Student", 'created_at' => now()],
            ['id' => 5, 'user_type_name' => "Parent", 'created_at' => now()],
            ['id' => 6, 'user_type_name' => "Agent", 'created_at' => now()],
            ['id' => 7, 'user_type_name' => "Prospective", 'created_at' => now()],
            ['id' => 8, 'user_type_name' => "School Owner", 'created_at' => now()],
            ['id' => 9, 'user_type_name' => "Training Center Coordinator", 'created_at' => now()],
            ['id' => 10, 'user_type_name' => "Training Center Organization Staff", 'created_at' => now()],
            ['id' => 11, 'user_type_name' => "Training Center Student", 'created_at' => now()],
            ['id' => 12, 'user_type_name' => "Ogsq Admin", 'created_at' => now()],
            ['id' => 13, 'user_type_name' => "Ame Facilitator", 'created_at' => now()],
            ['id' => 14, 'user_type_name' => "Ame Student", 'created_at' => now()],
            ['id' => 15, 'user_type_name' => "Ame Head", 'created_at' => now()],
        );

        DB::table('user_types')->insert($user_type_names);
    }
}
