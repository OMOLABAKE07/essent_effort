<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGenerateFlscCertificateDatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('generate_flsc_certificate_dates', function (Blueprint $table) {
			$table->id();
			$table->foreignId('admission_id')->references('id')->on('admissions')->onDelete('restrict');
			$table->date('certificate_date');

			$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('generate_flsc_certificate_dates');
    }
}
