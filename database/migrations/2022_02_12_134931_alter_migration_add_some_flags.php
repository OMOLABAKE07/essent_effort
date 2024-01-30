<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMigrationAddSomeFlags extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('session_terms', function (Blueprint $table) {
            $table->enum('enable_allocation', ['yes', 'no'])->default('no');
            $table->enum('enable_attendance', ['yes', 'no'])->default('no');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('session_terms', function (Blueprint $table) {
            $table->dropColumn(['enable_allocation', 'enable_attendance']);
        });
    }
}
