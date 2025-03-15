<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmeCurriculaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

		Schema::create('ame_curricula', function (Blueprint $table) {
			$table->id('curriculum_id');
			$table->unsignedBigInteger('ame_center_id');
			$table->unsignedBigInteger('subject_id');
			$table->enum('status', ['active', 'inactive'])->default('active');
			$table->unsignedBigInteger('ame_programme_id');
			$table->timestamps();

			$table->foreign('ame_center_id')
				->references('center_id')->on('ame_centers')
				->onDelete('restrict')
				->onUpdate('cascade');
			$table->foreign('subject_id')
				->references('subject_id')->on('ame_subject_banks')
				->onDelete('restrict')
				->onUpdate('cascade');
			$table->foreign('ame_programme_id')
				->references('ame_programme_id')->on('ame_programmes')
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
        Schema::dropIfExists('ame_curricula');
    }
}
