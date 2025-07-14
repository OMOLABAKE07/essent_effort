<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeceResultGradesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bece_result_grades', function (Blueprint $table) {
            $table->id();
            $table->float('min_score');
            $table->float('max_score');
            $table->string('grade');
            $table->string('remark');
            $table->foreignId('admission_id')->references('id')->on('admissions');
            $table->enum('status', ['active', 'inactive'])->default('active');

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
        Schema::dropIfExists('bece_result_grades');
    }
}
