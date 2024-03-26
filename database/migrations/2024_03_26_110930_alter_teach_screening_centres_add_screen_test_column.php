<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTeachScreeningCentresAddScreenTestColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teach_screening_centres', function (Blueprint $table) {
            // Add the new column
            $table->string('screen_test_column')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('teach_screening_centres', function (Blueprint $table) {
            // Drop the column if needed
            $table->dropColumn('screen_test_column');
        });
    }
}
