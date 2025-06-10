<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlagShipSchoolEnquiriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flag_ship_school_enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flagship_school_id')->references('id')->on('flagship_schools')->onUpdate('cascade')
                ->onDelete('restrict');
            $table->string('name');
            $table->longText('subject')->nullable();
            $table->longText('message')->nullable();
            $table->string('email')->nullable();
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
        Schema::dropIfExists('flag_ship_school_enquiries');
    }
}
