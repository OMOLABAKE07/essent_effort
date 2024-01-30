<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Package;
use App\Models\PackageModule;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->packeges() as $package) {
            Package::updateOrCreate($package);
        }

        foreach ($this->modules() as $module) {
            Module::updateOrCreate($module);
        }

        foreach ($this->package_module() as $pac_mod) {
            PackageModule::updateOrCreate($pac_mod);
        }

    }


    private function packeges()
    {
        return  array(
                array('id' => '1','pac_name' => 'Dashboard','pac_code' => 'dashboard','pac_icon' => 'pe-7s-display2','pac_description' => 'school portal dashboard','pac_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
                array('id' => '2','pac_name' => 'Central IS','pac_code' => 'central_is','pac_icon' => 'pe-7s-tools','pac_description' => 'Centeral Information System','pac_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
                array('id' => '3','pac_name' => 'School Manager','pac_code' => 'school_manager','pac_icon' => 'pe-7s-user','pac_description' => 'School Manager','pac_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
                array('id' => '4','pac_name' => 'My Wards','pac_code' => 'my_ward','pac_icon' => 'pe-7s-users','pac_description' => 'my ward module','pac_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
                array('id' => '6','pac_name' => 'User Manager','pac_code' => 'user_manager','pac_icon' => 'pe-7s-user','pac_description' => 'User Manager','pac_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24')
            );
    }


    private function modules()
    {
        return array(
            array('id' => '1','mod_name' => 'School Calendar','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.calendar.index","permission":"core.structure.calendar.index"}','mod_description' => 'school portal dashboard chart','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '2','mod_name' => 'Manage Subjects','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.subjects.index","permission":"core.structure.subjects.index"}','mod_description' => 'setup process to complete school installation','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '3','mod_name' => 'Manage Schools','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.school.index","permission":"core.structure.school.index"}','mod_description' => 'academics','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '4','mod_name' => 'Manage Teachers','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.users.teachers.index","permission":"core.users.teachers.index"}','mod_description' => 'manage school and sub-school','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '5','mod_name' => 'Manage Students','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.users.students.index","permission":"core.users.students.index"}','mod_description' => 'manage classes and class description','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '6','mod_name' => 'Manage Parents','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.users.parents.index","permission":"core.users.parents.index"}','mod_description' => 'manage programme and division','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '7','mod_name' => 'Roles and Permissions','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.acl.index","permission":"core.acl.index"}','mod_description' => 'manage weeks and term/session','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '8','mod_name' => 'Basic Analytics','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"dashboard","permission":"core.dashboard"}','mod_description' => 'manage subjects per class','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '9','mod_name' => 'School & Class Info.','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.school.manage.class","permission":"core.structure.school.manage"}','mod_description' => 'scheme of work management','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '10','mod_name' => 'Class Registration','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.registration.index","permission":"core.structure.registration.index"}','mod_description' => 'subscriptions','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '11','mod_name' => 'Subject Registration','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.registration.student_subject.index","permission":"core.structure.registration.student_subject.index"}','mod_description' => 'manage subscriptions','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '12','mod_name' => 'Subject Teachers','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.registration.subject_teacher.index","permission":"core.structure.registration.subject_teacher.index"}','mod_description' => 'transaction history','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '13','mod_name' => 'Class Teachers','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.registration.class_teacher.index", "permission":"core.structure.registration.class_teacher.index"}','mod_description' => 'user management','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '14','mod_name' => 'Manage MoE Staff','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.users.ministry_staff.index","permission":"core.users.ministry_staff.index"}','mod_description' => 'manage staff','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '15','mod_name' => 'My Wards','parent_id' => NULL,'mod_icon' => 'pe-7s-users','mod_links' => '{"link":"core.users.parents.wards.index","permission":"core.users.parents.wards.index"}','mod_description' => 'Manage and view Wards','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('id' => '16','mod_name' => 'Defaulter Schools','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"core.structure.school.adminIndex","permission":"core.structure.school.defaulter"}','mod_description' => 'academics','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),

        );
    }


    private function package_module()
    {
        return  array(
            array('package_id' => '1','module_id' => '8'),
            array('package_id' => '2','module_id' => '1'),
            array('package_id' => '2','module_id' => '2'),
            array('package_id' => '2','module_id' => '3'),
            array('package_id' => '2','module_id' => '16'),
            array('package_id' => '6','module_id' => '4'),
            array('package_id' => '6','module_id' => '5'),
            array('package_id' => '2','module_id' => '9'),
            array('package_id' => '3','module_id' => '10'),
            array('package_id' => '3','module_id' => '11'),
            array('package_id' => '3','module_id' => '12'),
            array('package_id' => '3','module_id' => '13'),
            array('package_id' => '4','module_id' => '15'),
            array('package_id' => '6','module_id' => '6'),
            array('package_id' => '2','module_id' => '7'),
            array('package_id' => '6','module_id' => '14')
          );

    }
}
