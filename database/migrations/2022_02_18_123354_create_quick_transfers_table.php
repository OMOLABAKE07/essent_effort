<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuickTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quick_transfers', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('from')->references('id')->on('schools');
            $table->foreignId('to')->references('id')->on('schools');
            $table->foreignId('class_school_id')->references('id')->on('class_schools');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->enum('status',['pending', 'approved', 'declined'])->default('pending');
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('quick_transfers');
    }
}
