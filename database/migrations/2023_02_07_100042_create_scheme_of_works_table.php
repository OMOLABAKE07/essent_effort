<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchemeOfWorksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scheme_of_works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->foreignId('class_programme_id')->references('id')->on('class_programmes');
            $table->foreignId('term_id')->references('id')->on('terms');
            $table->foreignId('week_id')->references('id')->on('weeks');
            $table->text('topic')->nullable();
            $table->text('subtopic')->nullable();
            $table->text('starter')->nullable();
            $table->text('learning_objective')->nullable();
            $table->text('teacher_activity')->nullable();
            $table->text('learner_activity')->nullable();
            $table->string('practical_approach')->nullable();
            $table->text('evaluation')->nullable();
            $table->text('instructional_resources')->nullable();
            $table->text('teaching_note')->nullable();
            $table->string('topic_reference_id')->nullable();
            $table->string('period')->nullable();
            $table->text('resource_links')->nullable();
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
        Schema::dropIfExists('scheme_of_works');
    }
}
