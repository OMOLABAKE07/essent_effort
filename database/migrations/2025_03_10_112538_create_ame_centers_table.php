<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmeCentersTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('ame_centers', function (Blueprint $table) {
      $table->id('center_id');
      $table->string('ame_center_details', 255);
      $table->unsignedBigInteger('lga_id')->nullable();
      $table->string('head_of_center', 100)->nullable();
      $table->unsignedBigInteger('center_type_id')->default(1);
      $table->enum('status', ['active', 'inactive'])->default('active');
      $table->timestamps();

      $table->foreign('lga_id')->references('id')->on('state_lgas')->onUpdate('cascade')->onDelete('restrict');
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
    Schema::dropIfExists('ame_centers');
  }
}
