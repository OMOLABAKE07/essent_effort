<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrivateTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('private_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->foreignId('prev_sch_id')->references('id')->on('schools');
            $table->foreignId('sch_id')->references('id')->on('schools');
            $table->enum('transfer_type', ['intra', 'inter'])->nullable();
            $table->foreignId('class_school_id')->references('id')->on('class_schools');
            $table->enum('from_status', ['pending', 'released', 'declined'])->default('pending');
            $table->enum('to_status', ['pending', 'accept', 'declined'])->default('pending');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->json('comment')->nullable();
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
        Schema::dropIfExists('private_transfers');
    }
}
