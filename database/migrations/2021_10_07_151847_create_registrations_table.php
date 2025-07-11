<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('school_id')->references('id')->on('schools')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreignId('class_school_id')->references('id')->on('class_schools')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');

            $table->float('total_score')->nullable();
            $table->float('student_average')->nullable();
            $table->bigInteger('overall_class_position')->nullable();
            $table->bigInteger('overall_arm_position')->nullable();
            $table->bigInteger('subjects_taken')->nullable();
            $table->text('class_teachers_comment')->nullable();
            $table->text('hos_comment')->nullable();

            $table->unique(['user_id', 'class_school_id', 'session_term_id']);
            $table->index(['user_id', 'class_school_id', 'session_term_id']);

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
        Schema::dropIfExists('registrations');
    }
}
