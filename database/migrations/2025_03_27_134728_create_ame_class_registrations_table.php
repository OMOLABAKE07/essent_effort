<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmeClassRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ame_class_registrations', function (Blueprint $table) {
            $table->id();
			$table->unsignedBigInteger('student_id');
			$table->foreign('student_id')
						->references('id')->on('ame_students')
						->onDelete('restrict')
						->onUpdate('cascade');
			$table->string('current_level');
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
        Schema::dropIfExists('ame_class_registrations');
    }
}
