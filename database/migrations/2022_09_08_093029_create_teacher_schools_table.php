<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeacherSchoolsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('teacher_schools', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('session_term_id')->constrained('session_terms')
                    ->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('user_id') ->references('id')->on('users')
                    ->onUpdate('cascade') ->onDelete('restrict');
            $table->foreignId('school_id')->references('id')->on('schools');
            $table->enum('status',['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->unique(['user_id','school_id','session_term_id']);
            // $table->unique(['user_id','school_id','']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('teacher_schools');
    }
}
