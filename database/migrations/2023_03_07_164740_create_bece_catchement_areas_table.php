<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeceCatchementAreasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bece_catchement_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_sch_id')->constrained("schools");
            $table->foreignId('to_sch_id')->constrained("schools");
            $table->unique(['from_sch_id', 'to_sch_id']);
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
        Schema::dropIfExists('bece_catchement_areas');
    }
}
