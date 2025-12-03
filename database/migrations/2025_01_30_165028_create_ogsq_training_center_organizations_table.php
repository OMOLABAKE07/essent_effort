<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOgsqTrainingCenterOrganizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ogsq_training_center_organizations', function (Blueprint $table) {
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
            $table->string('organization_agreement');
            $table->uuid('coordinator_id')->nullable();
            $table->foreign('coordinator_id')->references('id')->on('users');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('withdrawn')->nullable();
            $table->json('facilities_images')->nullable();
            $table->json('front_view_images')->nullable();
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
