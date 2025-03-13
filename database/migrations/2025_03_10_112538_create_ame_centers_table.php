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
            $table->string('center_name')->nullable();
            $table->enum('center_type', ['public', 'private'])->default('public');
            $table->text('center_logo')->nullable();
            $table->uuid('ame_head_id')->nullable();
            $table->foreign('ame_head_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');

            // Added missing lga_id column definition
            $table->unsignedBigInteger('lga_id')->nullable();
            $table->foreign('lga_id')->references('id')->on('state_lgas')->onDelete('set null');

            $table->string('head_of_center', 100)->nullable();
            $table->unsignedBigInteger('center_type_id')->default(1);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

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