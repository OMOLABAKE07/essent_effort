<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBatchIdToTeachQualificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teach_qualifications', function (Blueprint $table) {
            // Add the batch_id column
            $table->unsignedBigInteger('batch_id')->nullable();

            // Set up the foreign key constraint
            $table->foreign('batch_id')->references('id')->on('ogun_teach_batches')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('teach_qualifications', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['batch_id']);

            // Then drop the column
            $table->dropColumn('batch_id');
        });
    }
}
