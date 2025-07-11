<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolProgrammeSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('school_programme_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_id')->references('id')->on('programmes');
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->foreignId('school_id')->references('id')->on('schools');
            $table->enum('status', ['compulsory', 'optional'])->default('optional');
            $table->integer('unit')->default(1);
            $table->integer('pass_mark')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('school_programme_subjects');
    }
}
