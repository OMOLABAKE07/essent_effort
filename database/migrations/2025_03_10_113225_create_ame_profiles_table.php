<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmeProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ame_profiles', function (Blueprint $table) {
			$table->id('profile_id');
			$table->enum('role', ['facilitator', 'student']);
			$table->text('info');
			$table->unsignedBigInteger('center_id');
			$table->unsignedBigInteger('lga_id');
			$table->enum('status', ['active', 'inactive'])->default('active');
			$table->unsignedBigInteger('ame_programme_id');
			$table->timestamps();

			$table->foreign('center_id')
				->references('center_id')->on('ame_centers')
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
        Schema::dropIfExists('ame_profiles');
    }
}
