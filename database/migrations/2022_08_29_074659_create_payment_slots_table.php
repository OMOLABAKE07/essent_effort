<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentSlotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_slots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('reference_id')->nullable();
            $table->uuid('agent_user_id')->nullable();
            $table->uuid('applicant_id')->nullable();
            $table->enum('status',['pending', 'approved', 'declined'])->default('pending');
            $table->foreign('applicant_id')->references('id')->on('applicants');
            $table->foreignId('admission_id')->references('id')->on('admissions');
            $table->foreign('agent_user_id')->references('id')->on('users');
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
        Schema::dropIfExists('payment_slots');
    }
}
