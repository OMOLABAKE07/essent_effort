<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOgsqCertGenerationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ogsq_cert_generations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('registration_id');
            $table->unsignedBigInteger('skill_area_id');
            $table->unsignedBigInteger('qualification_id');
            $table->string('registered_level');
            $table->json('registered_units');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('registration_id')->references('id')->on('ogsq_student_certication_registrations')->onDelete('cascade');
            $table->foreign('skill_area_id')->references('id')->on('skill_area_sectors')->onDelete('cascade');
            $table->foreign('qualification_id')->references('id')->on('skill_area_qualifications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ogsq_cert_generations');
    }
}
