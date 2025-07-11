<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterQuizTimeSpentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop foreign key constraint if it exists
        Schema::table('quiz_time_spents', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        // Modify user_id column to be a string
        Schema::table('quiz_time_spents', function (Blueprint $table) {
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
        // Modify user_id column back to uuid type if needed
        Schema::table('quiz_time_spents', function (Blueprint $table) {
            $table->uuid('user_id')->change();
        });
    }
}
