<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainingCenterOrganizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('training_center_organizations', function (Blueprint $table) {
            $table->id();
            $table->string('org_name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->longText('address')->nullable();
            $table->string('property_status')->nullable();
            $table->json('facilities')->nullable();
            $table->string('available_classroom')->nullable();
            $table->string('available_office')->nullable();
            $table->uuid('coordinator_id')->nullable();
            $table->foreign('coordinator_id')->references('id')->on('users');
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
        Schema::dropIfExists('training_center_organizations');
    }
}
