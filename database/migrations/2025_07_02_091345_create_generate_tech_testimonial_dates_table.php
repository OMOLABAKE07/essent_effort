<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGenerateTechTestimonialDatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('generate_tech_testimonial_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_term_id')->references('id')->on('session_terms')->onDelete('restrict');
            $table->date('testimonial_date');
            $table->string('principal_signature')->nullable();
            $table->string('executive_signature')->nullable();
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
        Schema::dropIfExists('generate_tech_testimonial_dates');
    }
}
