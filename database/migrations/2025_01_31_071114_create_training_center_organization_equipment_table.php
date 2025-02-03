<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainingCenterOrganizationEquipmentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('training_center_organization_equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->references('id')->on('training_center_organizations');
            $table->string('equipment_name');
            $table->string('quanity_per_training_guide');
            $table->string('quanity_physically_available_at_the_location');
            $table->string('organization_agreement_ensure_tools_and_equipment_required');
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
