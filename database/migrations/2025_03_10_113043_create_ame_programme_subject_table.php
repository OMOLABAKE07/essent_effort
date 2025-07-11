<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmeProgrammeSubjectTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		Schema::create('ame_programme_subject', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('ame_programme_id');
			$table->unsignedBigInteger('subject_id');
			$table->enum('status', ['Active', 'Inactive'])->default('Active');
			$table->timestamps();

			$table->foreign('ame_programme_id')
				->references('ame_programme_id')->on('ame_programmes')
				->onDelete('restrict')
				->onUpdate('cascade');
			$table->foreign('subject_id')
				->references('subject_id')->on('ame_subject_banks')
				->onDelete('restrict')
				->onUpdate('cascade');

			$table->unique(['ame_programme_id', 'subject_id']);
		});
	}

	public function down()
	{
		Schema::dropIfExists('ame_programme_subject');
	}
}
