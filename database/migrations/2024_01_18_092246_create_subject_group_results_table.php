<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectGroupResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subject_group_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_group_id')->references('id')->on('subject_groups');
            $table->foreignId('reg_id')->references('id')->on('registrations');
            $table->float('ca_total');
            $table->float('exam_score');
            $table->float('overall_total');
            $table->bigInteger('arm_pos');
            $table->bigInteger('class_pos');
            $table->float('first_term_score')->nullable();
            $table->float('second_term_score')->nullable();
            $table->float('third_term_score')->nullable();
            $table->float('overall_third_term_total')->nullable();
            $table->bigInteger('third_term_arm_pos')->nullable();
            $table->bigInteger('third_term_class_pos')->nullable();
            $table->json('ca_breakdown_total')->nullable();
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
        Schema::dropIfExists('subject_group_results');
    }
}
