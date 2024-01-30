<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiveClassesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('live_class', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_school_id')->references('id')->on('class_schools');
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->foreignId('week_id')->references('id')->on('session_term_weeks');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->string('topic');
            $table->date('date');
            $table->time('time');
            $table->enum('status', ['1', '2', '3'])->default('2');
            $table->string('meeting_url');
            $table->foreignId('school_id')->references('id')->on('schools');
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
        Schema::dropIfExists('live_classes');
    }
}
