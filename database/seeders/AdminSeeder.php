<?php

namespace Database\Seeders;

use App\Models\MinistryStaff;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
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
                'email' => "ttihub@tasued.edu.ng",
                'phone' => "08074000367",
                'user_type_id' => 1,
                'lname' => 'TTIHUB',
                'fname' => 'Admin',
                'mname' => 'Admin',
                'image' => "https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png",
                'password' => bcrypt('12345678'),
                'email_verified_at' => Carbon::now(),
            )
        );


        foreach ($admin as $value) {
            $user = User::Create($value);
            $ministry = MinistryStaff::create([
                'user_id' => $user->id,
                'staff_type' => 'administrative',
            ]);
            $user->roles()->attach(2);
            
        }
    }
}
