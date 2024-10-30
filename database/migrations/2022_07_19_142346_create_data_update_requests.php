<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataUpdateRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_update_requests', function (Blueprint $table) {
            $table->id();
            $table->string('userid')->nullable();
            $table->string('fname');
            $table->string('lname');
            $table->string('mname')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->enum('sex', ['male', 'female'])->nullable();
            $table->date('dob')->nullable();
            $table->string('image')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            // $table->string('password');
            $table->enum('religion', ['islam', 'christianity', 'traditional', 'others'])->nullable();
            $table->enum('status', ['processing', 'approved', 'declined'])->default('processing');
            $table->string('class_name')->nullable();
            $table->string('reference_id')->nullable();
            $table->string('class_programme_id')->nullable();
            $table->string('declination_message')->nullable();
            $table->json('initial_data')->nullable();
            $table->string('webhook_url')->nullable();
            $table->enum('is_updated', ['yes', 'no'])->default('no');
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
        Schema::dropIfExists('data_update_requests');
    }
}
