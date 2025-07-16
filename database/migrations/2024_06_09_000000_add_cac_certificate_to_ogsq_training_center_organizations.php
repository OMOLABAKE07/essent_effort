<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('ogsq_training_center_organizations', function (Blueprint $table) {
            $table->string('cac_certificate')->nullable()->after('organization_agreement');
        });
    }

    public function down()
    {
        Schema::table('ogsq_training_center_organizations', function (Blueprint $table) {
            $table->dropColumn('cac_certificate');
        });
    }
}; 