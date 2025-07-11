<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMigrationAddIsRecommended extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('new_beces', function (Blueprint $table) {
            $table->enum('is_recommended', ['pending', 'recommended', 'not-recommended'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('new_beces', function (Blueprint $table) {
            $table->dropColumn('is_recommended');
        });
    }
}
