<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAmeCenterTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ame_center_types', function (Blueprint $table) {
			Schema::create('ame_center_types', function (Blueprint $table) {
				$table->id('center_type_id');
				$table->string('name', 50)->unique();
				$table->timestamps();
			});

			DB::table('ame_center_types')->insert([
				['center_type_id' => 1, 'name' => 'Literacy'],
				['center_type_id' => 2, 'name' => 'Vocational'],
			]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ame_center_types');
    }
}
