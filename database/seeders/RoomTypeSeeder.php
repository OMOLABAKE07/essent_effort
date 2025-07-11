<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data=array(
            array("id" => 1, "name" => "Admin Office", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 2, "name" => "Class Room", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 3, "name" => "Library", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 4, "name" => "Store", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 5, "name" => "Computer Lab", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 6, "name" => "Mulitipurpose Lab", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 7, "name" => "Science Lab", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 8, "name" => "Home economics Lab", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 9, "name" => "Technical Lab", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 10, "name" => "Learners Toilet (male)", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 11, "name" => "Learners Toilet (female)", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 12, "name" => "Security Office", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 13, "name" => "G & C Office", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 14, "name" => "Staff Toilet (male)", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 15, "name" => "Staff Toilet (female)", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 16, "name" => "School Clinic", "status" => "active", "created_at" => now(), "updated_at" => now()),
            array("id" => 17, "name" => "Staff Room", "status" => "active", "created_at" => now(), "updated_at" => now())
        );
        DB::table("room_types")->insert($data);
    }
}
