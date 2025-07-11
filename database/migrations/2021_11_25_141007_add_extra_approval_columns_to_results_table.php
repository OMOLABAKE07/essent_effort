<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraApprovalColumnsToResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('results', function (Blueprint $table) {
            $table->enum('submit_status', ['pending', 'submitted'])->default('pending');
            $table->enum('spa_approval', ['pending', 'approved', 'dissapproved'])->default('pending');
            $table->enum('principal_approval', ['pending', 'approved', 'dissapproved'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('results', function (Blueprint $table) {
            //
        });
    }
}
