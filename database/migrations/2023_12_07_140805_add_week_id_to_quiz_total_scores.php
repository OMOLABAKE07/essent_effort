<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWeekIdToQuizTotalScores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quiz_total_scores', function (Blueprint $table) {
            $table->foreignId('week_id')->nullable()->after('user_id')->references('id')->on('weeks');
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
            $table->dropForeign(['week_id']);
            $table->dropColumn('week_id');
        });
    }
}
