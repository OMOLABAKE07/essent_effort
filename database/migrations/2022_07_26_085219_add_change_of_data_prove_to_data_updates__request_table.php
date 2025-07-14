<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChangeOfDataProveToDataUpdatesRequestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('data_update_requests', function (Blueprint $table) {
            $table->string("change_of_data_prove")->after('status')->nullable();
            $table->foreignId("school_id")->after('userid')->nullable()->constrained('schools');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('data_updates__request', function (Blueprint $table) {
            //
        });
    }
}
