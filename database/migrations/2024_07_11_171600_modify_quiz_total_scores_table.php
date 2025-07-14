<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyQuizTotalScoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quiz_total_scores', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        // Modify user_id column to be a string
        Schema::table('quiz_total_scores', function (Blueprint $table) {
            $table->string('user_id')->change();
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
            $table->uuid('user_id')->change();
        });
    }
}
