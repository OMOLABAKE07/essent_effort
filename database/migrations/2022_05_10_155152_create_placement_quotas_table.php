<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlacementQuotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('placement_quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->references('id')->on('schools')->onUpdate('cascade');
            $table->foreignId('session_id')->references('id')->on('sessions')->onUpdate('cascade');
            $table->string('quota')->nullable();
            $table->unique(['school_id', 'session_id']);
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('placement_quotas');
    }
}
