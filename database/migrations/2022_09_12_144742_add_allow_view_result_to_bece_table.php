<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAllowViewResultToBeceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bece', function (Blueprint $table) {
            $table->enum('allow_view_result', ['pending', 'approved', 'declined'])->nullable()
            ->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bece', function (Blueprint $table) {
            $table->dropColumn('allow_view_result');
        });
    }
}
