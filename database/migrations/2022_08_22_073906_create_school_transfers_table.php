<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::create('school_transfers', function (Blueprint $table) {
        //     $table->id();
        //     $table->uuid('applicant_id');
        //     $table->foreign('applicant_id')->references('id')->on('applicants');
        //     $table->foreignId('classes_id')->references('id')->on('classes');
        //     $table->foreignId('school_id')->references('id')->on('schools');
        //     $table->string('result_uploaded')->nullable();
        //     $table->foreignId('admission_session_id')->references('id')->on('sessions');
        //     $table->foreignId('admitted_registration_id')->nullable()->references('id')->on('registrations');
        //     $table->enum('status', ['pending', 'approved', 'declined']);
        //     $table->timestamps();

        //     // $table->unique(['applicant_id', 'school_id', 'admission_session_id']);
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::dropIfExists('school_transfers');
    }
}
