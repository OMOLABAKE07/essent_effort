<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpaScriptDistributionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('spa_script_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->references('id')->on('sessions');
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->uuid('mapped_teacher_id')->nullable();
            $table->foreign('mapped_teacher_id')->references('id')->on('users');
            $table->foreignId('allocated_sch_id')->nullable()->references('id')->on('schools');
            $table->enum('status', ['active','inactive'])->default('inactive');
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
        Schema::dropIfExists('spa_script_distributions');
    }
}
