<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFslcSubjectRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fslc_subject_registrations', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->enum('is_printed', ['yes', 'no'])->default('no');
            $table->enum('is_paid', ['yes', 'no'])->default('no');
            $table->enum('is_registered', ['yes', 'no'])->default('no');
            $table->unsignedBigInteger('religion_subject')->nullable();
            $table->foreign('religion_subject')->references('id')->on('subjects');
            $table->foreignId('school_id')->references('id')->on('schools');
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
        Schema::dropIfExists('fslc_subject_registrations');
    }
}
