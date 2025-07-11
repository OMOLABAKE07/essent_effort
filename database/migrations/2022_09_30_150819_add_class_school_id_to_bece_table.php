<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClassSchoolIdToBeceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bece', function (Blueprint $table) {
            $table->foreignId('class_school_id')->nullable()->references('id')->on('class_schools');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bece', function (Blueprint $table) {
            $table->dropColumn('class_school_id');
        });
    }
}
