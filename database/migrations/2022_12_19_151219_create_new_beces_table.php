<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewBecesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('new_beces', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->string('applicant_number')->nullable();
            $table->foreignId('class_school_id')->nullable()->references('id')->on('class_schools');
            $table->foreignId('admission_id')->constrained('admissions');

            $table->foreignId('prev_sch_id')->nullable()->constrained('schools');

            $table->enum('form_submit_status', ['pending', 'completed'])->default('pending');

            $table->integer('bece_score')->nullable(); // There is BECE result Table that will manage bece score
            $table->unsignedBigInteger('admitted_school_id')->nullable();
            $table->foreign('admitted_school_id')->references('id')->on('schools');

            $table->enum('is_paid', ['no', 'yes'])->default('no');
            $table->enum('is_completed', ['no', 'yes'])->default('no');

            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('new_beces');
    }
}
