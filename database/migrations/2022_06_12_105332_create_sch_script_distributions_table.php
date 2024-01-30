<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchScriptDistributionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sch_script_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session')->references('id')->on('sessions');
            $table->foreignId('school_id')->nullable()->references('id')->on('schools');
            $table->foreignId('mapped_sch_id')->nullable()->references('id')->on('schools');
            $table->foreignId('allocated_lga_id')->nullable()->references('id')->on('state_lgas');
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
        Schema::dropIfExists('sch_script_distributions');
    }
}
