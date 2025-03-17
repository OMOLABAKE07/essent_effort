<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{




    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = array(
            array(
                'name' => "user",
                'description' => 'user',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "super_admin",
                'description' => 'super_admin',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "ministry_staff",
                'description' => 'ministry_staff',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "zonal_officer",
                'description' => 'zonal_officer',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "school_admin",
                'description' => 'School Administrator',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "principal",
                'description' => 'principal',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "vice_principal",
                'description' => 'vice_principal',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "teacher",
                'description' => 'teacher',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "subject_teacher",
                'description' => 'subject_teacher',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "class_teacher",
                'description' => 'class_teacher',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "student",
                'description' => 'student',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "parent",
                'description' => 'class_teacher',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "agent",
                'description' => 'agent',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "ogsq_coordinator",
                'description' => 'Ogsq Coordinator',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "ogsq_student",
                'description' => 'Ogsq Student',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "ogsq_staff",
                'description' => 'Ogsq Staff',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "ogsq_admin",
                'description' => 'Ogsq Admin',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "ame_center_admin",
                'description' => 'Agency for Mass Education Center Admin',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "ame_center_facilitator",
                'description' => 'Agency for Mass Education Center Facilitator',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
            array(
                'name' => "ame_center_student",
                'description' => 'Agency for Mass Education Center Student',
                'guard_name' => 'web',
                'is_sys' => 'yes'
            ),
        );
        foreach ($roles as $role) {
            $user = Role::updateOrCreate($role);
        }
    }
}
