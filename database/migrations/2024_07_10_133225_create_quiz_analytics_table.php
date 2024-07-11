<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuizAnalyticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quiz_analytics', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('quiz_id')->references('id')->on('quizzes');
            $table->foreign('user_id')->references('id')->on('users');
            $table->enum('category_type', ['top_learner', 'average_learner', 'struggle_learner'])->nullable();
            $table->string('count')->default(0);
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
        Schema::dropIfExists('quiz_analytics');
    }
}
