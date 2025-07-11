<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeceApplicantPlacementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bece_applicant_placements', function (Blueprint $table) {
            $table->id();
            $table->uuid('bece_id');
            $table->foreign('bece_id')->references('id')->on('new_beces')->onUpdate('cascade');
            $table->foreignId('admission_id')->references('id')->on('admissions')->onUpdate('cascade');
            $table->foreignId('prev_sch_id')->nullable()->references('id')->on('schools')->onUpdate('cascade');
            $table->foreignId('school_placed')->nullable()->references('id')->on('schools')->onUpdate('cascade');
            $table->foreignId('class_school_id')->nullable()->references('id')->on('class_schools')->onUpdate('cascade');
            $table->enum('status', ['pending', 'approved', 'reversed'])->default('pending');
            $table->timestamps();

            $table->unique(['bece_id', 'admission_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bece_applicant_placements');
    }
}
