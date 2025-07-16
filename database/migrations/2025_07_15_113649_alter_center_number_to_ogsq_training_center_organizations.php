<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCenterNumberToOgsqTrainingCenterOrganizations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ogsq_training_center_organizations', function (Blueprint $table) {
            $table->string('center_number')->nullable();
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
            //
        });
    }
}
