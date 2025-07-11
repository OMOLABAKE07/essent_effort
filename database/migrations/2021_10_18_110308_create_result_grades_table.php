<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultGradesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_grades', function (Blueprint $table) {
            $table->id();
            $table->float('min_score');
            $table->float('max_score');
            $table->bigInteger('point');
            $table->string('grade');
            $table->string('remark');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('division_id')->references('id')->on('divisions');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->unique(['grade', 'session_term_id', 'division_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('result_grades');
    }
}
