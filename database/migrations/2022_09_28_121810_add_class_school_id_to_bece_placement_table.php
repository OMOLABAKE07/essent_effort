<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClassSchoolIdToBecePlacementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_bece_placements', function (Blueprint $table) {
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
        Schema::table('student_bece_placements', function (Blueprint $table) {
            $table->dropColumn('class_school_id');
        });
    }
}
