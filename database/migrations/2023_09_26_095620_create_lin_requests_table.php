<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLinRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lin_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('fname');
            $table->string('mname')->nullable();
            $table->string('lname');
            $table->string('sex');
            $table->string('dob')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('religion')->nullable();
            $table->string('learner_id')->nullable();
            $table->foreignId('lga_id')->references('id')->on('state_lgas');
            $table->string('school_code');
            $table->foreignId('session_id')->references('id')->on('sessions');
            $table->foreignId('class_school_id')->references('id')->on('class_schools');
            $table->enum('status', ['pending', 'approved','rejected'])->default('pending');
            $table->enum('is_verified', ['true', 'false'])->default('false');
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
        Schema::dropIfExists('lin_requests');
    }
}
