<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBestSchoolAwardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('best_school_awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('award_type_id')->constrained('award_types');
            $table->foreignId('sch_id')->references('id')->on('schools');
            $table->string('sch_name');
            $table->longText('sch_address');
            $table->foreignId('session')->references('id')->on('sessions');
            $table->string('longitude');
            $table->string('latitude');
            $table->foreignId('sch_lga_id')->references('id')->on('state_lgas');
            $table->date('yoe');
            $table->string('sch_type');
            $table->string('state_division');
            $table->string('phone_no');
            $table->string('email')->unique();
            $table->integer('total_male_student');
            $table->integer('total_female_student');
            $table->integer('total_male_teaching');
            $table->integer('total_female_teaching');
            $table->integer('total_male_non_teaching');
            $table->integer('total_female_non_teaching');
            $table->integer('exposed_teacher');
            $table->longText('award_recognition');
            $table->longText('contribution_to_community');
            $table->longText('sch_philosophy');
            $table->longText('philosophy_influence');
            $table->longText('why_consider_you');
            $table->string('essay')->nullable();
            $table->string('essay_file_name')->nullable();
            $table->string('history')->nullable();
            $table->string('history_file_name')->nullable();
            $table->string('awards_or_recommendation')->nullable();
            $table->string('awards_file_name')->nullable();
            $table->string('prospectus')->nullable();
            $table->string('prospectus_file_name')->nullable();
            $table->string('infrastructure');
            $table->string('infrastructure_file_name')->nullable();
            $table->string('staff_list');
            $table->enum('status', ['pending', 'approved', 'declined'])->default("pending");
            $table->string('staff_list_file_name')->nullable();
            $table->string('time_table');
            $table->string('time_table_file_name')->nullable();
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
        Schema::dropIfExists('best_school_awards');
    }
}
