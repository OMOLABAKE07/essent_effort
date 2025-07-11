<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLgaScriptDistributionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lga_script_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session')->references('id')->on('sessions');
            $table->foreignId('lga_id')->references('id')->on('state_lgas');
            $table->foreignId('mapped_lga_id')->nullable()->references('id')->on('state_lgas');
            $table->enum('status', ['active','inactive'])->default('inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lga_script_distributions');
    }
}
