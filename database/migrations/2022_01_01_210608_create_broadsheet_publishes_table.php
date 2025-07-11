<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBroadsheetPublishesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('broadsheet_publishes', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('school_id')->references('id')->on('schools')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->float('total_score')->nullable();
            $table->float('student_average')->nullable();
            $table->string('overall_class_position')->nullable();
            $table->string('overall_arm_position')->nullable();
            $table->string('subjects_taken')->nullable();
            $table->unique(['user_id', 'session_term_id']);
            $table->index(['user_id', 'session_term_id']);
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
        Schema::dropIfExists('broadsheet_publishes');
    }
}
