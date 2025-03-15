<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmeSubjectBanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		Schema::create('ame_subject_banks', function (Blueprint $table) {
			$table->id('subject_id');
			$table->string('subject_name', 100);
			$table->unsignedBigInteger('center_id');
			$table->enum('status', ['Active', 'Inactive'])->default('Active');
			$table->timestamps();

			$table->foreign('center_id')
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
        Schema::dropIfExists('ame_subject_banks');
    }
}
