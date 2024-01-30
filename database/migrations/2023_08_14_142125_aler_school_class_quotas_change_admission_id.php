<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlerSchoolClassQuotasChangeAdmissionId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::table('school_class_quotas', function (Blueprint $table) {
        //     $table->dropForeign('school_class_quotas_admission_id_foreign');
        // });
        Schema::table('school_class_quotas', function (Blueprint $table) {
            $table->string('admission_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('school_class_quotas', function (Blueprint $table) {
            //
        });
    }
}
