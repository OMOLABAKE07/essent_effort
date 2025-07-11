<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterStudentPlacementAddClassSchoolIdToTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_placements', function (Blueprint $table) {
            $table->foreignId('class_school_id')->nullable()->references('id')->on('class_schools');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_placements', function (Blueprint $table) {
            //
        });
    }
}
