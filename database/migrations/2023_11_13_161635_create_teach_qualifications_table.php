<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeachQualificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('teach_qualifications', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
			$table->string('category_choice');
			$table->string('years_of_experience');
			$table->foreignId('lga_id')->references('id')->on('state_lgas');
			$table->foreignId('major_subject_id')->references('id')->on('subjects');
			$table->foreignId('minor_subject_id')->references('id')->on('subjects');
            $table->enum('profile_complete', ['true', 'false'])->default('false');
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
        Schema::dropIfExists('teach_qualifications');
    }
}
