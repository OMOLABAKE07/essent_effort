<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlumniTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('applicant_number')->nullable();
            $table->string('fname');
            $table->string('lname');
            $table->string('mname');
            $table->string('phone');
            $table->string('email');
            $table->enum('gender', ['Male', 'Female'])->default('Male');
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');

            $table->string('company_name')->nullable();
            $table->string('industry_area')->nullable();
            $table->string('role')->nullable();

            $table->foreignId('pry_sch_id')->nullable()->constrained('schools');
            $table->string('pry_sch_name')->nullable();
            $table->string('pry_sch_category')->nullable();
            $table->text('pry_sch_address')->nullable();
            $table->foreignId('pry_sch_lga_id')->nullable()->constrained('state_lgas');
            $table->foreignId('pry_sch_to')->nullable();
            $table->foreignId('pry_sch_from')->nullable();

            $table->foreignId('sec_sch_id')->nullable()->constrained('schools');
            $table->string('sec_sch_name')->nullable();
            $table->string('sec_sch_category')->nullable();
            $table->text('sec_sch_address')->nullable();
            $table->foreignId('sec_sch_lga_id')->nullable()->constrained('state_lgas');
            $table->foreignId('sec_sch_to')->nullable();
            $table->foreignId('sec_sch_from')->nullable();
            
            $table->string('association_name')->nullable();
            $table->string('association_position')->nullable();
            $table->string('tenure_of_office_from')->nullable();
            $table->string('tenure_of_office_to')->nullable();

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
        Schema::dropIfExists('alumni');
    }
}
