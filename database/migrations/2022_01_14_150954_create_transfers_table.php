<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->string('learner_id')->nullable();
            $table->string('fname');
            $table->string('lname');
            $table->string('mname');
            $table->enum('gender', ['Male', 'Female'])->default('Male');
            $table->date('dob')->nullable();
            $table->longText('image')->nullable();
            $table->text('address')->nullable();
            $table->foreignId('lga_id')->nullable()->constrained('state_lgas');
            $table->foreignId('admission_id')->nullable()->constrained('admissions');
            $table->uuid('agent_id');
            $table->foreignId('transfer_session')->constrained('session_terms');
            $table->foreignId('prev_sch_id')->nullable()->constrained('schools');
            
            $table->string('prev_sch_name')->nullable();
            $table->string('prev_sch_category')->nullable();
            $table->text('prev_sch_address')->nullable();
            $table->foreignId('prev_sch_lga_id')->nullable()->constrained('state_lgas');

            $table->foreignId('sch_choice_id')->nullable()->constrained('schools');
            $table->uuid('approved_by')->nullable();
            $table->date('approved_date')->nullable();
            $table->enum('transfer_type', ['Intra-Transfer', 'Inter-Transfer', 'Placement', 'Relocation'])->nullable();
            $table->enum('approval_status', ['approved', 'pending', 'declined'])->default('pending');
            $table->enum('form_submit_status', ['pending', 'completed'])->default('pending');
            $table->enum('is_paid', ['no', 'yes'])->default('no');
            $table->timestamps();

            
            $table->foreign('agent_id')
            ->references('id')->on('users')
            ->onUpdate('cascade')
            ->onDelete('restrict');
            $table->foreign('approved_by')
            ->references('id')->on('users')
            ->onUpdate('cascade')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transfers');
    }
}
