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
			$table->foreignId('programme_subject_id')->nullable()->references('id')->on('ame_programme_subject')->onDelete('restrict')->onUpdate('cascade'); // Added
			$table->enum('status', ['active', 'inactive'])->default('active');
			$table->timestamps();

			$table->foreign('ame_center_id')
				->references('center_id')->on('ame_centers')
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
