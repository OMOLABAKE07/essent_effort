<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMinistryStaffCategoryToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ministry_staff', function (Blueprint $table) {
            $table->enum('ministry_staff_category', ['subeb', 'tescom', 'all'])->nullable();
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
            $table->dropColumn('column');
        });
    }
}
