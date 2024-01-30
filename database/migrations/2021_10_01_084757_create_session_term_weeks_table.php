<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSessionTermWeeksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('session_term_weeks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_term_id')->constrained('session_terms')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreignId('week_id')->constrained('weeks')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->timestamps();

            $table->unique(['session_term_id', 'week_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('session_term_weeks');
    }
}
