<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddScreeningTestSchoolTypeToScreeningTestApplicants extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('screening_test_applicants', function (Blueprint $table) {
            $table->enum('screening_test_sch_type', ['flagship', 'technical'])->default('flagship')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('screening_test_applicants', function (Blueprint $table) {
            $table->dropColumn('screening_test_sch_type');
        });
    }
}
