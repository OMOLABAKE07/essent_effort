<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeceResultPromotionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bece_result_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->references('id')->on('admissions');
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
        Schema::dropIfExists('bece_result_promotions');
    }
}
