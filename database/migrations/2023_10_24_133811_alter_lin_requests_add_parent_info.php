<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLinRequestsAddParentInfo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lin_requests', function (Blueprint $table) {
            $table->string('image')->nullable();
            $table->string('parent_title')->nullable();
            $table->string('relationship')->nullable();
            $table->string('parent_surname')->nullable();
            $table->string('parent_firstname')->nullable();
            $table->string('parent_othername')->nullable();
            $table->string('parent_phone')->nullable();
            $table->string('parent_email')->nullable();
            $table->string('parent_gender')->nullable();
            $table->string('parent_occupation')->nullable();
            $table->string('parent_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lin_requests', function (Blueprint $table) {
            //
        });
    }
}
