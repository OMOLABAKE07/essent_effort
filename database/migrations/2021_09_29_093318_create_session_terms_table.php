<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSessionTermsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('session_terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('sessions')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreignId('term_id')->constrained('terms')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->timestamps();

            $table->unique(['session_id', 'term_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('session_terms');
    }
}
