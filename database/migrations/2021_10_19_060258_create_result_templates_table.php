<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_templates', function (Blueprint $table) {
            $table->id();
            $table->enum('result_sample',['Sample 1',
                        'Sample 2','Sample 3','Sample 4',
                        'Sample 5', 'Sample 6', 'Sample 7',
                        'Sample 8', 'Sample 9', 'Sample 10'])->default('Sample 1');
            $table->enum('enable_ca_report', ['yes', 'no'])->default('no');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('division_id')->references('id')->on('divisions');
            $table->timestamps();

            $table->unique(['session_term_id', 'division_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('result_templates');
    }
}
