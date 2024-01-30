<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDigitalContentUploadMappingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('digital_content_upload_mappings', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->foreignId('division_id')->references('id')->on('divisions');
            $table->foreignId('class_id')->nullable()->references('id')->on('classes');
            $table->enum('user_type', ['coordinator', 'reviewer', 'content_creator'])->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'subject_id', 'class_id'], 'content_columns_constraint');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('digital_content_upload_mappings');
    }
}
