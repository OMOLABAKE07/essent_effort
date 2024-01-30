<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterOgunTeachesAddEducationalLevel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ogun_teaches', function (Blueprint $table) {
			$table->string('sch_type')->nullable()->change();
			$table->string('education_level')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ogun_teaches', function (Blueprint $table) {
            //
        });
    }
}
