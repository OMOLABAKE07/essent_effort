<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterStatusToMinistryStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ministry_staff', function (Blueprint $table) {
            $table->enum('status',['active', 'retired', 'inactive', 'dead', 'transferred', 'suspended'])->default('active'); 

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ministry_staff', function (Blueprint $table) {
            $table->enum('status',['active', 'retired', 'inactive', 'dead', 'transferred', 'suspended'])->default('active'); 

        });
    }
}
