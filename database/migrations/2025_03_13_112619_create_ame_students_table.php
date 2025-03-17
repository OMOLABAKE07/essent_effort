<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmeStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ame_students', function (Blueprint $table) {
            $table->id();
			$table->uuid('user_id');
			$table->foreign('user_id')
                    ->references('id')->on('users')
                    ->onUpdate('cascade')
                    ->onDelete('restrict');
			$table->unsignedBigInteger('center_id');
			$table->foreign('center_id')
						->references('center_id')->on('ame_centers')
						->onDelete('restrict')
						->onUpdate('cascade');
			$table->foreignId('ame_programme_id')->references('ame_programme_id')->on('ame_programmes')->onDelete('restrict')
			->onUpdate('cascade');
			$table->string('level');
			$table->enum('status', ['active', 'inactive'])->default('active');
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
        Schema::dropIfExists('ame_students');
    }
}
