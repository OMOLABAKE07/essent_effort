<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInitiatedAndReleasedByToPrivateTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('private_transfers', function (Blueprint $table) {
            Schema::table('private_transfers', function (Blueprint $table) {
                $table->string('initiated_by')->nullable()->after('session_term_id');
                $table->string('released_by')->nullable()->after('initiated_by');
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('private_transfers', function (Blueprint $table) {
            $table->dropColumn('initiated_by');
            $table->dropColumn('released_by');
        });
    }
}
