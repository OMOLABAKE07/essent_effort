<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('form_number')->nullable();
            $table->string('applicant_number')->nullable();
            $table->string('learner_id')->nullable();
            $table->string('fname');
            $table->string('lname');
            $table->string('mname');
            $table->enum('gender', ['Male', 'Female'])->default('Male');
            $table->date('dob')->nullable();
            $table->boolean('physical_challeng', [true, false])->default(false);
            $table->string('physical_challeng_details')->nullable();
            $table->longText('image')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->foreignId('admission_id')->constrained('admissions');

            $table->string('p_full_name')->nullable();
            $table->string('p_phone')->nullable();
            $table->text('p_address')->nullable();
            $table->uuid('agent_user_id');
            $table->foreignId('prev_sch_id')->nullable()->constrained('schools');

            $table->string('prev_sch_name')->nullable();
            $table->string('prev_sch_category')->nullable();
            $table->text('prev_sch_address')->nullable();
            $table->foreignId('prev_sch_lga_id')->nullable()->constrained('state_lgas');

            $table->year('prev_sch_year_one')->nullable();
            $table->string('prev_sch_cur_class')->nullable();
            $table->string('prev_sch_head_teacher')->nullable();

            $table->foreignId('sch_choice_one')->nullable()->constrained('schools');
            $table->foreignId('sch_choice_two')->nullable()->constrained('schools');
            $table->foreignId('sch_choice_three')->nullable()->constrained('schools');

            $table->enum('form_submit_status', ['pending', 'completed'])->default('pending');

            $table->integer('ce_score')->nullable();
            $table->unsignedBigInteger('admitted_school_id')->nullable();
            $table->foreign('admitted_school_id')->references('id')->on('schools');

            $table->enum('is_paid', ['no', 'yes'])->default('no');
            $table->enum('is_completed', ['no', 'yes'])->default('no');

            $table->timestamps();

            $table->foreign('agent_user_id')
                    ->references('id')->on('users')
                    ->onUpdate('cascade')
                    ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('applicants');
    }
}
