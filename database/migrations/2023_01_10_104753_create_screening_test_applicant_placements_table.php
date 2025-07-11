<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScreeningTestApplicantPlacementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('screening_test_applicant_placements', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreignId('admission_id')->references('id')->on('admissions')->onUpdate('cascade');
            $table->foreignId('prev_school_id')->nullable()->references('id')->on('schools')->onUpdate('cascade');
            $table->foreignId('school_placed')->references('id')->on('schools')->onUpdate('cascade');
            $table->foreignId('class_school_id')->nullable()->references('id')->on('class_schools')->onUpdate('cascade');
            $table->enum('status', ['pending', 'approved', 'reversed'])->default('pending');
            $table->timestamps();

            $table->unique(['user_id', 'admission_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('screening_test_applicant_placements');
    }
}
