<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterStaffTransferBatchIdInStaffTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('staff_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('staff_transfer_batch_id')->nullable();

            $table->foreign('staff_transfer_batch_id')->references('id')->on('staff_transfer_batches')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('staff_transfers', function (Blueprint $table) {
            $table->dropForeign(['staff_transfer_batch_id']);

            // Then drop the column
            $table->dropColumn('staff_transfer_batch_id');
        });
    }
}
