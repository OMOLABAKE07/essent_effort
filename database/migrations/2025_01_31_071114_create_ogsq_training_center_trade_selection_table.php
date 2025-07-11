<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOgsqTrainingCenterTradeSelectionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ogsq_training_center_trade_selection', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->references('id')->on('ogsq_training_center_organizations');
            $table->foreignId('sector_id')->references('id')->on('skill_area_sectors');
            $table->json('skill_area_qualifications');
            $table->string('equipment_list');
            // $table->string('quanity_per_training_guide');
            $table->string('physical_quantity');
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
        Schema::dropIfExists('training_center_organization_equipment');
    }
}
