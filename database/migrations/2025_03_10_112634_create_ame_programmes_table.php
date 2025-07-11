<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmeProgrammesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		Schema::create('ame_programmes', function (Blueprint $table) {
			$table->id('ame_programme_id');
			$table->unsignedBigInteger('center_type_id');
			$table->string('ame_programme_name', 100);
			$table->json('ame_levels');
			$table->timestamps();

			$table->foreign('center_type_id')
				->references('center_type_id')->on('ame_center_types')
				->onDelete('restrict')
				->onUpdate('cascade');
		});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ame_programmes');
    }
}
