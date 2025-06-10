<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrackQuizTakensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('track_quiz_takens', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->foreignId('scheme_of_work_id');
            $table->foreignId('lesson_note_id');
            $table->foreignId('quiz_id');
            $table->integer('week_id')->nullable();
            $table->integer('main_quiz_week_id')->nullable(); 
            $table->unsignedInteger('count')->default(0);
            // $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('track_quiz_takens');
    }
}
