<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewBeceExamResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('new_bece_exam_results', function (Blueprint $table) {
            $table->id();
            $table->uuid('bece_id');
            $table->foreignId('admission_id')->constrained('admissions');
            $table->foreign('bece_id')->references('id')->on('new_beces');
            $table->longText('ca_computed')->nullable();
            $table->foreignId('subject_id')->constrained('subjects');
            $table->integer('CA1')->nullable();
            $table->integer('CA2')->nullable();
            $table->integer('CA3')->nullable();
            $table->integer('Exam1')->nullable();
            $table->integer('Exam2')->nullable();
            $table->integer('exam_computed')->nullable();
            $table->integer('total_score')->nullable();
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
        Schema::dropIfExists('new_bece_exam_results');
    }
}
