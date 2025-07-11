<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlerSchoolClassQuotasChangeAdmissionIdToSessionId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('school_class_quotas', function (Blueprint $table) {
            $table->foreignId('session_id')->nullable()->references('id')->on('sessions');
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
            $table->dropColumn('session_id');
        });
    }
}
