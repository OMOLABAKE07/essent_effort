<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImagesColumnsToOgsqTrainingCenterOrganizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ogsq_training_center_organizations', function (Blueprint $table) {
            $table->json('facilities_images')->nullable()->after('facilities');

            $table->json('front_view_images')->nullable()->after('facilities_images');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ogsq_training_center_organizations', function (Blueprint $table) {
            // Drop the added columns
            $table->dropColumn(['facilities_images', 'front_view_images']);
        });
    }
}
