<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryAndCertificatesToStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ogsq_training_center_organization_staff', function (Blueprint $table) {
            $table->enum('staff_category', [
                'general_staff',
                'manager_ceo',
                'trainer',
                'qa_assessor',
                'iqam',
                'secretary'
            ])->default('general_staff')->after('qualification_date');
            $table->string('cac_certificate')->nullable()->after('staff_category');
            $table->string('level1_qaa_certificate')->nullable()->after('cac_certificate');
            $table->string('level3_qaa_certificate')->nullable()->after('level1_qaa_certificate');
            $table->string('iqam_certificate')->nullable()->after('level3_qaa_certificate');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ogsq_training_center_organization_staff', function (Blueprint $table) {
            $table->dropColumn([
                'staff_category',
                'cac_certificate',
                'level1_qaa_certificate',
                'level3_qaa_certificate',
                'iqam_certificate'
            ]);
        });
    }
}
