<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestimonialRegisteredTechStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('testimonial_registered_tech_students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reg_id');
            $table->foreign('reg_id')
                ->references('id')->on('registrations')
                ->onDelete('restrict')
                ->onUpdate('cascade');
            $table->unsignedBigInteger('school_id');
            $table->foreign('school_id')
                ->references('id')->on('schools')
                ->onDelete('restrict')
                ->onUpdate('cascade');
            $table->string('academic_ability')->nullable();
            $table->string('conduct')->nullable();
            $table->enum('is_registered', ['yes', 'no'])->default('no');
            $table->enum('is_printed', ['yes', 'no'])->default('no');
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
        Schema::dropIfExists('testimonial_registered_tech_students');
    }
}
