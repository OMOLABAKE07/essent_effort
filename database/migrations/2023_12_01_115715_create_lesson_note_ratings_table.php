<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLessonNoteRatingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lesson_note_ratings', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('scheme_of_work_id');
            $table->foreignId('lesson_note_id');
            $table->string('rating_value');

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
        Schema::dropIfExists('lesson_note_ratings');
    }
}
