<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Package;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ResultMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        foreach ($this->resultPermissions() as $permission) {
            $perm = Permission::updateOrCreate($permission);
            Role::where('name', 'super_admin')->first()->givePermissionTo($perm);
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
                array('pac_name' => 'Result','pac_code' => 'result','pac_icon' => 'pe-7s-note2','pac_description' => 'my result package','pac_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            );
    }


    private function modules()
    {
        return array(

            array('mod_name' => 'Setup','parent_id' => NULL,'mod_icon' => 'pe-7s-tools','mod_links' => '{"link":"result.admin.setup.index","permission":"result.admin.setup.view"}','mod_description' => 'Manage all result setup','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Upload Scores','parent_id' => NULL,'mod_icon' => 'pe-7s-cloud-upload','mod_links' => '{"link":"result.admin.uploads.index","permission":"result.admin.upload.score.view"}','mod_description' => 'Manage Result Uploads','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Result Consideration','parent_id' => NULL,'mod_icon' => 'pe-7s-shuffle','mod_links' => '{"link":"result.admin.consideration.index","permission":"result.admin.consideration.view"}','mod_description' => 'Manage Result Consideration','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Continuous Assessment','parent_id' => NULL,'mod_icon' => 'pe-7s-id','mod_links' => '{"link":"result.client.cascores","permission":"result.client.cascores.view"}','mod_description' => 'Manage Continuous Assessment','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Report Card','parent_id' => NULL,'mod_icon' => 'pe-7s-id','mod_links' => '{"link":"result.reportsheet","permission":"result.reportsheet.view"}','mod_description' => 'Manage Classroom','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Edit Scores','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"result.edit.edit-scores","permission":"result.edit.view"}','mod_description' => 'Edit approved scores','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Vet Edited Scores','parent_id' => NULL,'mod_icon' => 'pe-7s-news-paper','mod_links' => '{"link":"result.edit.admin.edited.view","permission":"result.admin.edit.scores.vet"}','mod_description' => 'Vet edited approved scores','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Broadsheet','parent_id' => NULL,'mod_icon' => 'pe-7s-note2','mod_links' => '{"link":"result.admin.broadsheet","permission":"result.admin.broadsheet.view"}','mod_description' => 'View class Broadsheet','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Summary Sheet','parent_id' => NULL,'mod_icon' => 'pe-7s-map','mod_links' => '{"link":"result.admin.summarysheet.index","permission":"result.admin.summarysheet.view"}','mod_description' => 'View Summary Sheet','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            array('mod_name' => 'Comment Bank','parent_id' => NULL,'mod_icon' => 'pe-7s-culture','mod_links' => '{"link":"result.admin.comments.index","permission":"result.admin.commentbank.view"}','mod_description' => 'Manage comment bank','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24'),
            // array('mod_name' => 'Report Sheet','parent_id' => NULL,'mod_icon' => 'pe-7s-id','mod_links' => '{"link":"result.admin.uploads.view","permission":"result.admin.view"}','mod_description' => 'View result score sheet','is_sidebar' => 'yes','mod_status' => 'active','created_at' => '2021-10-15 08:35:24','updated_at' => '2021-10-15 08:35:24')
          );
    }


    private function resultPermissions()
    {
        return array(
            array(
                'name' => "result.admin.upload.score.view",
                'description' => 'Manage Uploads',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.setup.view",
                'description' => 'View result setup page',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.broadsheet.view",
                'description' => 'View result broadsheet page',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.reportsheet.view",
                'description' => 'View student reportsheet page',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.view",
                'description' => 'View uploaded scores',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.consideration.view",
                'description' => 'View result consideration page',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.commentbank.view",
                'description' => 'View result comment bank page',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.summarysheet.view",
                'description' => 'View result summary sheet page',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.scoresheet.view",
                'description' => 'View result class scoresheet page',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.client.cascores.view",
                'description' => 'View student CA scores',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.edit.view",
                'description' => 'Edit approved scores',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.edit.scores.vet",
                'description' => 'Vet edited scores',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.report_sheet.principal.comment",
                'description' => 'Add head of school comment',
                'guard_name' => 'web'
            ),
            array(
                'name' => "result.admin.report_sheet.class_teacher.comment",
                'description' => 'Add class teacher comment',
                'guard_name' => 'web'
            ),
        );

    }
}
