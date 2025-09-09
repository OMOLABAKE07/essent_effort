<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            AllTeachersQualificationsSeeder::class,
            StateTableSeeder::class,
            StateLgaTableSeeder::class,
            UserTypeSeeder::class,
            LgaCodeSeeder::class,
            TermSeeder::class,
            WeekSeeder::class,
            RoleSeeder::class,
            PermissionSeeder::class,
            AdminSeeder::class,
            ApplicationTypeSeeder::class,
            SchoolStructureSeeder::class,
            SubjectSeeder::class,
            MenuSeeder::class,
            ResultMenuSeeder::class,
            PositionSeeder::class,
            AwardTypeSeeder::class,
            RoomTypeSeeder::class,
            PhysicalChallengesSeeder::class,
            RatingCategoriesSeeder::class,
			AmeCenterSeeder::class
            //   \App\Models\User::factory(1000)->create(),
        ]);
    }
}
