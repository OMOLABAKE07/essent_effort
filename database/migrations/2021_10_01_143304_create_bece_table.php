<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bece', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('applicant_number')->nullable();
            $table->string('learner_id')->nullable();
            $table->string('fname');
            $table->string('lname');
            $table->string('mname');
            $table->enum('gender', ['Male', 'Female'])->default('Male');
            $table->date('dob')->nullable();
            $table->longText('image')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->foreignId('admission_id')->constrained('admissions');

            $table->foreignId('prev_sch_id')->nullable()->constrained('schools');

            $table->enum('form_submit_status', ['pending', 'completed'])->default('pending');

            $table->integer('bece_score')->nullable();
            $table->unsignedBigInteger('admitted_school_id')->nullable();
            $table->foreign('admitted_school_id')->references('id')->on('schools');

            $table->enum('is_paid', ['no', 'yes'])->default('no');
            $table->enum('is_completed', ['no', 'yes'])->default('no');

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
        Schema::dropIfExists('applicants');
    }
}
