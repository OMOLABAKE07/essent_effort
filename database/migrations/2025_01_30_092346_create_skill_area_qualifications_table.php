<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSkillAreaQualificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('skill_area_qualifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_area_sector_id')->references('id')->on('skill_area_sectors');
            $table->string('qualification_name');
            $table->json('levels')->nullable();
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
        Schema::dropIfExists('skill_area_qualifications');
    }
}
