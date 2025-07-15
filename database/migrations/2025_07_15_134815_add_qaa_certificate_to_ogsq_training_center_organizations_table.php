<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQaaCertificateToOgsqTrainingCenterOrganizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ogsq_training_center_organizations', function (Blueprint $table) {
            $table->string('qaa_certificate')->nullable()->after('cac_certificate');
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
            $table->dropColumn('qaa_certificate');
        });
    }
}
