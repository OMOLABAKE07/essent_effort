<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = [
            'teachers',
            'teacher_schools',
            'teacher_qualifications',
            'class_teachers',
            'digital_content_teachers',
            'subject_teachers',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'is_migrated')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('is_migrated')->default('no');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $tables = [
            'teachers',
            'teacher_schools',
            'teacher_qualifications',
            'class_teachers',
            'digital_content_teachers',
            'subject_teachers'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'is_migrated')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn('is_migrated');
                });
            }
        }
    }
};
