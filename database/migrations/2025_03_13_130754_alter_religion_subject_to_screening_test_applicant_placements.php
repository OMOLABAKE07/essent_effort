<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterReligionSubjectToScreeningTestApplicantPlacements extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('screening_test_applicant_placements', function (Blueprint $table) {
            if (!Schema::hasColumn('screening_test_applicant_placements', 'is_registered')) {
                $table->enum('is_registered', ['yes', 'no'])->default('no');
            }

            if (!Schema::hasColumn('screening_test_applicant_placements', 'is_printed')) {
                $table->enum('is_printed', ['yes', 'no'])->default('no');
            }

            if (!Schema::hasColumn('screening_test_applicant_placements', 'is_paid')) {
                $table->enum('is_paid', ['yes', 'no'])->default('no');
            }

            if (!Schema::hasColumn('screening_test_applicant_placements', 'religion_subject')) {
                $table->unsignedBigInteger('religion_subject')->nullable();
                $table->foreign('religion_subject')->references('id')->on('subjects');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('screening_test_applicant_placements', function (Blueprint $table) {
            if (Schema::hasColumn('screening_test_applicant_placements', 'religion_subject')) {
                $table->dropForeign(['religion_subject']);
                $table->dropColumn('religion_subject');
            }

            if (Schema::hasColumn('screening_test_applicant_placements', 'is_registered')) {
                $table->dropColumn('is_registered');
            }

            if (Schema::hasColumn('screening_test_applicant_placements', 'is_printed')) {
                $table->dropColumn('is_printed');
            }

            if (Schema::hasColumn('screening_test_applicant_placements', 'is_paid')) {
                $table->dropColumn('is_paid');
            }
        });
    }
}
