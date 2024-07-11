<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalExpectedMarkToQuizTotalScoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quiz_total_scores', function (Blueprint $table) {
            $table->string('total_expected_mark')->nullable()->after('total_correct_answer');
            $table->enum('quiz_type', ['main_quiz', 'retake_quiz', 'weekly_quiz'])->nullable()->after('total_correct_answer');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quiz_total_scores', function (Blueprint $table) {
            $table->string('total_expected_mark')->nullable()->after('total_correct_answer');
            $table->enum('quiz_type', ['main_quiz', 'retake_quiz', 'weekly_quiz'])->nullable()->after('total_correct_answer');

        });
    }
}
