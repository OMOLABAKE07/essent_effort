<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProposedClassIdToTransferPlacementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transfer_placements', function (Blueprint $table) {
            $table->foreignId('proposed_class_id')->nullable()->references('id')->on('class_schools');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transfer_placements', function (Blueprint $table) {
            $table->dropColumn('proposed_class_id');
        });
    }
}
