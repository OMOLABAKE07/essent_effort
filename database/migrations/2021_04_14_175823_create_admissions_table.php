<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('admission_name');
            $table->foreignId('session_id')->nullable()->constrained('sessions');
            $table->foreignId('apptype_id')->nullable()->constrained('apptypes');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('apply_status', ['active', 'inactive'])->default('active');
            $table->float('amount');
            $table->integer('app_counter')->default(0)->nullable();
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
        Schema::dropIfExists('admissions');
    }
}
