<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOgunTeachesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ogun_teaches', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
			$table->string('school_name');
			$table->string('from_year');
			$table->string('to_year');
            $table->enum('sch_type', ['Primary School', 'Secondary School','Tetiary Institution']);
			$table->string('qualification')->nullable();
			$table->string('grade')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ogun_teaches');
    }
}
