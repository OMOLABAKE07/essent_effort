<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProgramIdAndClassDescriptionIdToSubjectTeachersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subject_teachers', function (Blueprint $table) {
            $table->foreignId('programme_id')->references('id')->on('programmes');
            $table->foreignId('class_school_id')->references('id')->on('class_schools');
            $table->unique(['subject_id', 'session_term_id', 'programme_id', 'class_school_id'], 'class_subject_sess_prog');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subject_teachers', function (Blueprint $table) {
            $table->dropColumn('programme_id');
            $table->dropColumn('class_description_id');
        });
    }
}
