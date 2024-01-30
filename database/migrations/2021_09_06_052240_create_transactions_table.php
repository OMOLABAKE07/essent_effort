<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_reference_id');
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('amount');
            $table->string('card_no')->nullable();
            $table->json('raw_response')->nullable();
            $table->enum('payment_type', ['card', 'transfer'])->default('card')->nullable();
            $table->string('transaction_date');
            $table->uuid('transactionable_id');
            $table->string('transactionable_type');
            $table->enum('status',['pending', 'approved', 'declined'])->default('pending');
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
        Schema::dropIfExists('transactions');
    }
}
