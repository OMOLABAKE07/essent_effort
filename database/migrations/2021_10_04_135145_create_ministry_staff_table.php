<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMinistryStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ministry_staff', function (Blueprint $table) {
            $table->uuid('user_id');
            $table->enum('staff_type', ['administrative', 'zonal'])->default('zonal');
            $table->timestamps();
            
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreignId('zonal_lga_id')->nullable()->constrained('state_lgas')->onUpdate('cascade')
            ->onDelete('restrict');

            $table->primary('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ministry_staff');
    }
}
