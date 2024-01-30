<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('revenue_id')->references('id')->on('payment_revenues');
            $table->foreignId('payment_name_id')->references('id')->on('payment_names');
            $table->foreignId('payment_gateway_id')->references('id')->on('payment_gateways');
            $table->foreignId('session_id')->references('id')->on('sessions');
            $table->string('amount')->nullable();
            $table->enum('status', ['active','inactive'])->default('active');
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
        Schema::dropIfExists('payment_schedules');
    }
}
