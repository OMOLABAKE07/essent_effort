<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOgunTeachCentresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ogun_teach_centres', function (Blueprint $table) {
            $table->id();
			$table->string('centre_name');
			// $table->foreignId('lga_id')->references('id')->on('state_lgas');
			$table->bigInteger('quota');
			$table->bigInteger('quota_used');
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
        Schema::dropIfExists('ogun_teach_centres');
    }
}
