<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDataUpdateFieldToNewTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('new_transactions', function (Blueprint $table) {
            Schema::table('new_transactions', function (Blueprint $table) {
                $table->string('data_update_field')->nullable()->after('transaction_description');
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
        Schema::table('new_transactions', function (Blueprint $table) {
            $table->dropColumn('data_update_field');
        });
    }
}
