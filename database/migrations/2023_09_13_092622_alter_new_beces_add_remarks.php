<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterNewBecesAddRemarks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('new_beces', function (Blueprint $table) {
            $table->enum('remarks', ['pending','pass','fail','resit'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('new_beces', function (Blueprint $table) {
            Schema::dropIfExists('new_beces');
        });
    }
}
