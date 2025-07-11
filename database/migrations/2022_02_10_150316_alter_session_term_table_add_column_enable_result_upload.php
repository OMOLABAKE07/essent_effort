<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterSessionTermTableAddColumnEnableResultUpload extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('session_terms', function (Blueprint $table) {
            $table->enum('enable_result_upload', ['yes', 'no'])->default('no');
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
            $table->dropColumn('enable_result_upload');
        });
    }
}
