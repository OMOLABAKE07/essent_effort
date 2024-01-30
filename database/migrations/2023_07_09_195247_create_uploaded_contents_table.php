<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUploadedContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('uploaded_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheme_of_work_id')->references('id')->on('scheme_of_works');
            $table->string('content')->nullable();
            $table->enum('submit_status', ['pending', 'submitted'])->default('pending');
            $table->enum('coordinator_review_status', ['pending', 'approved', 'declined'])->default('pending');
            $table->enum('reviewer_review_status', ['pending', 'approved', 'declined'])->default('pending');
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
        Schema::dropIfExists('uploaded_contents');
    }
}
