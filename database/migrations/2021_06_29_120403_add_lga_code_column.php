<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLgaCodeColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('state_lgas', function (Blueprint $table) {
           $table->string('lga_code')->nullable();
           $table->index(['lga_code']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('state_lgas', function (Blueprint $table) {
            $table->dropColumn('lga_code');
        });
    }
}
