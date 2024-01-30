<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('userid')->unique()->nullable();
            $table->foreignId('user_type_id')->nullable()->constrained('user_types')->onUpdate('cascade')
                ->onDelete('restrict');
            $table->string('fname');
            $table->string('lname');
            $table->string('mname')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('phone')->unique()->nullable();
            $table->enum('sex', ['male', 'female'])->nullable();
            $table->date('dob')->nullable();
            $table->string('image')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('religion', ['Islam', 'Christianity', 'Traditional', 'others'])->nullable();
            $table->enum('profile_completed', ['yes', 'no'])->dafault('no');
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
