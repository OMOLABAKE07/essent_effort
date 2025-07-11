<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolCodeManagersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('school_code_managers', function (Blueprint $table) {
            $table->id();
            $table->string('lga_code');
            $table->integer('school_category');
            $table->foreignId('school_type')->references('id')->on('school_types');
            $table->string('generated_code_count');
            $table->timestamps();
            
            $table->index(['lga_code','school_category', 'school_type']);
            $table->unique(['lga_code','school_category', 'school_type']);
            $table->foreign('lga_code')->references('lga_code')->on('state_lgas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('school_code_managers');
    }
}
