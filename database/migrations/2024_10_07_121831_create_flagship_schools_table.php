<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlagshipSchoolsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flagship_schools', function (Blueprint $table) {
            $table->id();
            $table->string('school_code')->unique()->nullable();
            $table->foreignId('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('restrict');
            $table->string('school_name');
            $table->string('principal_incharge');
            $table->text('school_address');
            $table->string('year_founded');
            $table->text('school_mission')->nullable();
            $table->text('school_vision')->nullable();
            $table->longText('brief_history')->nullable();
            $table->integer('school_capacity')->nullable();
            $table->integer('total_no_of_students')->nullable();
            $table->integer('total_no_of_male')->nullable();
            $table->integer('total_no_of_teacher')->nullable();
            $table->integer('total_no_of_female')->nullable();
            $table->longText('recent_accomplishments')->nullable();
            $table->longText('developmental_plan')->nullable();
            $table->longText('safety_and_security')->nullable();
            $table->text('extra_curricular_focus')->nullable();
            $table->json('hostel_facilities_images')->nullable();
            $table->longText('teacher_learner_relationship')->nullable();
            $table->json('learners_images')->nullable();
            $table->json('school_views_images')->nullable();
            $table->json('facilities_images')->nullable();
            $table->json('club_voluntary_images')->nullable();
            $table->json('front_view_images')->nullable();
            $table->longText('feedback_and_contact')->nullable();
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
        Schema::dropIfExists('flagship_schools');
    }
}
