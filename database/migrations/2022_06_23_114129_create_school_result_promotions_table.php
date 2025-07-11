<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolResultPromotionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('school_result_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->references('id')->on('schools');
            $table->foreignId('programme_id')->references('id')->on('programmes');
            $table->foreignId('session_id')->references('id')->on('sessions');
            $table->bigInteger('cummulative_mark')->nullable(); 
            $table->string('subject_type')->nullable();
            $table->bigInteger('total_subj')->nullable();
            $table->bigInteger('pass_mark')->nullable();
            $table->json('subjects')->nullable();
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
        Schema::dropIfExists('school_result_promotions');
    }
}
