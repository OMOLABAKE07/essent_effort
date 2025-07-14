<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScreeningTestApplicantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('screening_test_applicants', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('form_number')->unique();
            $table->foreignId('admission_id')->references('id')->on('admissions')->onUpdate('cascade');


            $table->uuid('agent_user_id')->nullable();
            $table->foreign('agent_user_id')->references('id')->on('users')->onUpdate('cascade');

            $table->string('p_full_name')->nullable();
            $table->string('p_phone')->nullable();
            $table->text('p_address')->nullable();

            $table->foreignId('prev_sch_id')->nullable()->constrained('schools');

            $table->string('prev_sch_name')->nullable();
            $table->string('prev_sch_category')->nullable();
            $table->text('prev_sch_address')->nullable();
            $table->foreignId('prev_sch_lga_id')->nullable()->constrained('state_lgas');

            $table->year('prev_sch_year_one')->nullable();
            $table->string('prev_sch_cur_class')->nullable();
            $table->string('prev_sch_head_teacher')->nullable();

            $table->string('prev_sch_report_card')->nullable();

            $table->foreignId('sch_choice_one')->nullable()->constrained('schools');
            $table->foreignId('sch_choice_two')->nullable()->constrained('schools');
            $table->foreignId('sch_choice_three')->nullable()->constrained('schools');
            $table->foreignId('admitted_school_id')->nullable()->constrained('schools');

            $table->enum('form_submit_status', ['pending', 'submitted'])->default('pending');
            $table->enum('form_approve_status', ['pending', 'approved'])->default('pending');

            $table->integer('ce_score')->nullable();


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
        Schema::dropIfExists('screening_test_applicants');
    }
}
