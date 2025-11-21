<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOgsqStudentCerticationRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ogsq_student_certication_registrations', function (Blueprint $table) {
            //this columns is no longer effective again student now has the liberty to
            // register to many qualification and skill area and many qualification.so the only column needed here is the id majorly which will be used on the cert table.
            $table->id();
            $table->foreignId('organization_id')->references('id')->on('ogsq_training_center_organizations');
            $table->uuid('ogsq_student_id')->nullable();
            $table->foreign('ogsq_student_id')->references('id')->on('users');
            $table->string('cert_reg_no')->nullable();
            // $table->string('cert_reg_no')->unique()->nullable();
            $table->string('batch_no')->nullable();
            $table->foreignId('qualification_id')->references('id')->on('skill_area_qualifications');

            $table->foreignId('skill_area_id')->references('id')->on('skill_area_sectors');
            $table->enum('status', ['pending', 'approved', 'declined'])->default('pending');
            $table->enum('is_generated', ['yes', 'no'])->default('no');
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
        Schema::dropIfExists('ogsq_student_certication_registrations');
    }
}
