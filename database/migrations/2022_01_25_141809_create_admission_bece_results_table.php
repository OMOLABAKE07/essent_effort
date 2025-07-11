<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionBeceResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admission_bece_results', function (Blueprint $table) {
            $table->id();
            $table->uuid('bece_id');
            $table->foreignId('admission_id')->constrained('admissions');
            $table->longText('ca')->nullable();
            $table->longText('ca_computed')->nullable();
            $table->integer('exam_score')->nullable();
            $table->timestamps();
            $table->foreign('bece_id')->references('id')->on('bece');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admission_bece_results');
    }
}
