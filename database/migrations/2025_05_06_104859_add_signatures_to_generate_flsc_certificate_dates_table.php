<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignaturesToGenerateFlscCertificateDatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('generate_flsc_certificate_dates', function (Blueprint $table) {
            $table->string('director_signature')->nullable()->after('certificate_date');
            $table->string('headteacher_signature')->nullable()->after('director_signature');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('generate_flsc_certificate_dates', function (Blueprint $table) {
            $table->dropColumn(['director_signature', 'headteacher_signature']);
        });
    }
}
