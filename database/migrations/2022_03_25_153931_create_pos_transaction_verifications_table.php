<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosTransactionVerificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pos_transaction_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_batch_id');
            $table->integer('no_of_student')->nullable();
            $table->string('pay_code')->nullable();
            $table->uuid('treated_by')->nullable();
            $table->foreignId('school_id')->references('id')->on('schools');
            $table->string('proof_of_payment')->nullable();
            $table->dateTime('treated_date')->nullable();
            $table->enum('transaction_status', ['pending', 'declined', 'approved'])->default('pending');
            $table->timestamps();


            // $table->foreign('transaction_batch_id')->references('batch_id')->on('transactions');
            $table->foreign('treated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pos_transaction_verifications');
    }
}
