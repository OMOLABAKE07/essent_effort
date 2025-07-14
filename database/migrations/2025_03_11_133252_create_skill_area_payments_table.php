<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSkillAreaPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('skill_area_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_area_id')->nullable()->constrained('skill_area_sectors');
            $table->foreignId('payment_schedule_id')->nullable()->constrained('payment_schedules');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->integer('order')->nullable();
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
        Schema::dropIfExists('skill_area_payments');
    }
}
