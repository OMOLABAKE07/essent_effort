<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLinRequestsAddLgaId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lin_requests', function (Blueprint $table) {
            $table->foreignId('parent_lga_id')->nullable()->constrained('state_lgas')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lin_requests', function (Blueprint $table) {
            //
        });
    }
}
