<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = array(
            array('name' => 'core.auth.profile.view','description' => 'core.auth.profile.view','guard_name' => 'web'),
            array('name' => 'core.auth.profile.edit','description' => 'core.auth.profile.edit','guard_name' => 'web'),
            array('name' => 'core.acl.index','description' => 'core.acl.index','guard_name' => 'web'),
            array('name' => 'core.structure.calendar.index','description' => 'core.structure.calendar.index','guard_name' => 'web'),
            array('name' => 'core.structure.subjects.index','description' => 'core.structure.subjects.index','guard_name' => 'web'),
            array('name' => 'core.structure.school.index','description' => 'core.structure.school.index','guard_name' => 'web'),
            array('name' => 'core.users.teachers.index','description' => 'core.users.teachers.index','guard_name' => 'web'),
            array('name' => 'core.users.students.index','description' => 'core.users.students.index','guard_name' => 'web'),
            array('name' => 'core.users.parents.index','description' => 'core.users.parents.index','guard_name' => 'web'),
            array('name' => 'core.dashboard','description' => 'core.dashboard','guard_name' => 'web'),
            array('name' => 'core.structure.school.manage','description' => 'core.structure.school.manage','guard_name' => 'web'),
            array('name' => 'core.structure.registration.index','description' => 'core.structure.registration.index','guard_name' => 'web'),
            array('name' => 'core.users.ministry_staff.index','description' => 'core.users.ministry_staff.index','guard_name' => 'web'),
            array('name' => 'core.structure.registration.class_teacher.index','description' => 'core.structure.registration.class_teacher.index','guard_name' => 'web'),
            array('name' => 'core.structure.registration.subject_teacher.index','description' => 'core.structure.registration.subject_teacher.index','guard_name' => 'web'),
            array('name' => 'core.structure.registration.student_subject.index','description' => 'core.structure.registration.student_subject.index','guard_name' => 'web'),
            array('name' => 'core.users.parents.wards.index','description' => 'core.users.parents.wards.index','guard_name' => 'web'),
            array('name' => 'core.structure.school.filter','description' => 'core.structure.school.filter','guard_name' => 'web'),
            array('name' => 'core.structure.calendar.create','description' => 'core.structure.calendar.create','guard_name' => 'web'),
            array('name' => 'core.structure.calendar.update','description' => 'core.structure.calendar.update','guard_name' => 'web'),
            array('name' => 'core.structure.school.create','description' => 'core.structure.school.create','guard_name' => 'web'),
            array('name' => 'core.structure.school.generate_code','description' => 'core.structure.school.generate_code','guard_name' => 'web'),
            array('name' => 'core.structure.school.class.index','description' => 'core.structure.school.class.index','guard_name' => 'web'),
            array('name' => 'core.structure.school.admin.index','description' => 'core.structure.school.admin.index','guard_name' => 'web'),
            array('name' => 'core.structure.school.update','description' => 'core.structure.school.update','guard_name' => 'web'),
            array('name' => 'core.structure.school.delete','description' => 'core.structure.school.delete','guard_name' => 'web'),
            array('name' => 'core.structure.school.upload_logo','description' => 'core.structure.school.upload_logo','guard_name' => 'web'),
            array('name' => 'core.structure.school.admin.create','description' => 'core.structure.school.admin.create','guard_name' => 'web'),
            array('name' => 'core.structure.school.class.manage','description' => 'core.structure.school.class.manage','guard_name' => 'web'),
            array('name' => 'core.structure.subjects.create','description' => 'core.structure.subjects.create','guard_name' => 'web'),
            array('name' => 'core.structure.subjects.update','description' => 'core.structure.subjects.update','guard_name' => 'web'),
            array('name' => 'core.acl.role.create','description' => 'core.acl.role.create','guard_name' => 'web'),
            array('name' => 'core.acl.role.update','description' => 'core.acl.role.update','guard_name' => 'web'),
            array('name' => 'core.acl.user.manage.permission','description' => 'core.acl.user.manage.permission','guard_name' => 'web'),
            array('name' => 'core.acl.user.manage.role','description' => 'core.acl.user.manage.role','guard_name' => 'web'),
            array('name' => 'core.users.teachers.change_school','description' => 'core.users.teachers.change_school','guard_name' => 'web'),
            array('name' => 'core.users.teachers.reset_password','description' => 'core.users.teachers.reset_password','guard_name' => 'web'),
            array('name' => 'core.users.teachers.login_as','description' => 'core.users.teachers.login_as','guard_name' => 'web')
          );
          
          
        foreach ($permissions as $permission) {
            $perm = Permission::updateOrCreate($permission);
            Role::where('name', 'super_admin')->first()->givePermissionTo($perm);
        }
    }
}
