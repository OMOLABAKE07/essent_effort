<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOgsqStudentNumberManagersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ogsq_student_number_managers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('treated_year')->nullable();
            $table->foreignId('center_id')->nullable()->constrained('ogsq_training_center_organizations');
            $table->string('last_generated_code');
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
        Schema::dropIfExists('ogsq_student_number_managers');
    }
}
