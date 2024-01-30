<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultsPublishesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('results_publishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->references('id')->on('schools')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreignId('class_programme_id')->references('id')->on('class_programmes')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->enum('spa_publish', ['yes', 'no'])->default('no');
            $table->enum('head_of_school_publish', ['yes', 'no'])->default('no');
            $table->timestamps();

            $table->unique(['class_programme_id', 'session_term_id', 'school_id'], "class_sess_sch");
            $table->index(['class_programme_id', 'session_term_id', 'school_id'], "class_sess_school");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('results_publishes');
    }
}
