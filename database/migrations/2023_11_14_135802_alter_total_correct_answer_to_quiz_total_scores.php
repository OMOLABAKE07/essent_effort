<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTotalCorrectAnswerToQuizTotalScores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quiz_total_scores', function (Blueprint $table) {
            $table->string('total_correct_answer')->nullable()->after('score');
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
            $table->dropColumn('total_correct_answer');

        });
    }
}
