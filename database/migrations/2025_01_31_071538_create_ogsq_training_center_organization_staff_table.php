<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOgsqTrainingCenterOrganizationStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ogsq_training_center_organization_staff', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreignId('organization_id')->references('id')->on('ogsq_training_center_organizations');
            $table->string('position');
            $table->string('employment_type');
            $table->string('qualification');
            $table->string('qualification_date');
            $table->string('cv')->nullable();
            $table->string('highest_degree')->nullable();
            $table->string('employment_letter')->nullable();
            $table->string('previous_work_exprience')->nullable();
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
        Schema::dropIfExists('training_center_organization_staff');
    }
}
