<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_transfers', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('old_school')->nullable()->references('id')->on('schools');
            $table->foreignId('new_school')->nullable()->references('id')->on('schools');
            $table->foreignId('session_id')->nullable()->references('id')->on('sessions')->onUpdate('cascade');
            $table->enum('status',['pending', 'approved', 'declined'])->default('pending');
            $table->foreign('user_id')->nullable()->references('id')->on('users');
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
        Schema::dropIfExists('staff_transfers');
    }
}
