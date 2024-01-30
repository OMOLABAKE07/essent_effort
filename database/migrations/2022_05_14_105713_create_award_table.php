<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAwardTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('award', function (Blueprint $table) {
            $table->id();
            $table->foreignId('award_type_id')->constrained('award_types');
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('full_name');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('dob');
            $table->string('phone_no');
            $table->string('email')->unique();
            $table->foreignId('state_id')->constrained('states');
            $table->foreignId('lga_origin_id')->references('id')->on('state_lgas');
            $table->foreignId('lga_employment_id')->references('id')->on('state_lgas');
            $table->longText('res_address');
            $table->string('qualifications');
            $table->string('trcn_no');
            $table->foreignId('school_id')->references('id')->on('schools');
            $table->longText('school_address');
            $table->foreignId('lga_school_id')->references('id')->on('state_lgas');
            $table->string('state_division');
            $table->date('date_posted_to_sch');
            $table->date('date_first_appointment');
            $table->integer('years_of_experience');
            $table->enum('criminal_record', ['yes', 'no']);
            $table->longText('criminal_desc')->nullable();
            $table->longText('award_recognition');
            $table->enum('status', ['pending', 'approved', 'declined'])->default("pending");
            $table->longText('contribution_to_community');
            $table->longText('teaching_philosophy');
            $table->foreignId('subject_taught')->nullable()->constrained('subjects');
            $table->foreignId('class_taught')->nullable()->constrained('classes');
            $table->longText('philosophy_influence');
            $table->longText('why_consider_you');
            $table->string('cv')->nullable();
            $table->foreignId('session')->references('id')->on('sessions');
            $table->string('cv_file_name')->nullable();
            $table->string('trc_certificate')->nullable();
            $table->string('trc__file_name')->nullable();
            $table->string('credentials')->nullable();
            $table->string('credentials_file_name')->nullable();
            $table->string('awards_or_recommendation')->nullable();
            $table->string('awards_file_name')->nullable();
            $table->string('publications')->nullable();
            $table->string('publications_file_name')->nullable();
            $table->string('essay')->nullable();
            $table->string('essay_file_name')->nullable();
            $table->json('position_held_with_date')->nullable();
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
        Schema::dropIfExists('award');
    }
}
