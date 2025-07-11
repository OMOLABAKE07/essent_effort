<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantFileUpload extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicant_file_upload', function (Blueprint $table) {
            $table->id();
            $table->uuid('applicant_id');
            $table->string('name');
            // $table->foreign('applicant_id')->references('id')->on('applicants');
            $table->string('file');
            $table->string('filename');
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
        Schema::dropIfExists('applicant_file_upload');
    }
}
