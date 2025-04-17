<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuizLessonBadgesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quiz_lesson_badges', function (Blueprint $table) {
            $table->id(); 
            $table->string('user_id'); 
            $table->string('total_time_spent');
            $table->string('total_quiz');
            $table->string('total_quiz_taken');
            $table->string('total_lesson_notes');
            $table->string('total_lesson_notes_read');
            $table->string('total_points_earned');
            $table->string('total_possible_points');
            $table->string('earned_points_percentage');
            $table->string('badge');
            $table->string('class_school_id');
            $table->string('session_term_id'); 
            $table->integer('week_id');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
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
        Schema::dropIfExists('quiz_lesson_badges');
    }
}
