<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExamComputedAndTotalScoresToBeceExamResults extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bece_exam_results', function (Blueprint $table) {
            $table->integer('exam_computed')->nullable();
            $table->integer('total_score')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bece_exam_results', function (Blueprint $table) {
            $table->dropColumn('exam_computed');
            $table->dropColumn('total_score');
        });
    }
}
