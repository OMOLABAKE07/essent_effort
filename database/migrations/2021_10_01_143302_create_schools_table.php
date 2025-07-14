<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->nullable();
            $table->string('school_email')->nullable();
            $table->string('school_phone')->nullable();
            $table->text('school_logo')->nullable();
            $table->string('school_code')->unique()->nullable();
            $table->enum('school_category', ['aprivate', 'uprivate', 'public'])->default('public')->nullable();
            $table->foreignId('school_type_id')->references('id')->on('school_types')->onUpdate('cascade')
                ->onDelete('restrict');
            $table->foreignId('school_admission_category_id')->references('id')->on('school_admission_categories')->onUpdate('cascade')
                ->onDelete('restrict');
            $table->foreignId('state_lga_id')->references('id')->on('state_lgas')->onUpdate('cascade')
                ->onDelete('restrict');
            $table->enum('is_model', ['yes', 'no'])->default('no');
            $table->enum('status', ['inactive', 'active'])->default('active');
            $table->enum('gender_specification', ['male', 'female', 'both'])->default('both');
            $table->text('address')->nullable();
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
        Schema::dropIfExists('schools');
    }
}
