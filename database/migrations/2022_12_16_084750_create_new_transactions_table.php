<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('new_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_reference_id');
            $table->string('ogun_pay_code')->nullable();
            $table->string('ogun_pay_url')->nullable();
            $table->string('transaction_reference_number')->nullable();
            $table->uuid('user_id');
            $table->uuid('paid_for');
            $table->foreignId('payment_schedule_id')->constrained();
            $table->string('amount_paid');
            $table->string('expected_amount');
            $table->string('card_no')->nullable();
            $table->json('raw_response')->nullable();
            $table->enum('payment_type', ['card', 'transfer'])->default('card')->nullable();
            $table->string('transaction_date');
            $table->string('batch_id')->nullable();
            $table->enum('pay_type', ['web', 'pos'])->default('web');
            $table->enum('status', ['pending', 'approved', 'declined'])->default('pending');
            $table->string('transaction_description')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('paid_for')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('new_transactions');
    }
}
