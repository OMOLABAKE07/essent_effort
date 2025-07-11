<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolCatchementAreasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('school_catchement_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pry_sch_id')->constrained("schools");
            $table->foreignId('sec_sch_id')->constrained("schools");
            $table->unique(['pry_sch_id', 'sec_sch_id']);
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
        Schema::dropIfExists('school_catchement_areas');
    }
}
