<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClassProgrammesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('class_programmes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classes_id')->constrained('classes')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreignId('programme_id')->constrained('programmes')->onUpdate('cascade')
            ->onDelete('restrict');
            $table->enum('status',['inactive', 'active'])->default('active');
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
        Schema::dropIfExists('class_programmes');
    }
}
