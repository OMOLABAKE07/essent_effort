<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Package;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AttendanceMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        foreach ($this->AttendancePermissions() as $permission) {
            $perm = Permission::updateOrCreate($permission);
            Role::where('name', 'teacher')->first()->givePermissionTo($perm);
        }


        foreach ($this->packeges() as $package) {
            $package = Package::updateOrCreate($package);

            foreach ($this->modules() as $module) {
                $module = Module::updateOrCreate($module);
                $package->modules()->syncWithoutDetaching([$module->id]);
            }
        }

    }


    private function packeges()
    {
        return  array(
                array('pac_name' => 'Attendant','pac_code' => 'result','pac_icon' => 'pe-7s-note2','pac_description' => 'my result package','pac_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            );
    }


    private function modules()
    {
        return array(

            array('mod_name' => 'Mark Attendance','parent_id' => NULL,'mod_icon' => 'pe-7s-tools','mod_links' => '{"link":"attendance.index","permission":"core.structure.attendance.index"}','mod_description' => 'Take Student Addentant','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Attendance Config','parent_id' => NULL,'mod_icon' => 'pe-7s-tools','mod_links' => '{"link":"core.structure.attendance.show_attendance_settings","permission":"attendance.config"}','mod_description' => 'Take Student Addentant','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
          );
    }


    private function AttendancePermissions()
    {
        return array(
            array(
                'name' => "attendance.index",
                'description' => 'attendance.index',
                'guard_name' => 'web'
            ),
            array(
                'name' => "attendance.config",
                'description' => 'attendance.config',
                'guard_name' => 'web'
            )
        );

    }
}