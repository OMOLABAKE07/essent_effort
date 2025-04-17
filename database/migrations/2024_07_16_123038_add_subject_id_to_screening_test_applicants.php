<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubjectIdToScreeningTestApplicants extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('screening_test_applicants', function (Blueprint $table) {
            $table->foreignId('subject_id1')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('subject_id2')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('subject_id3')->nullable()->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('screening_test_applicants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subject_id1');
            $table->dropConstrainedForeignId('subject_id2');
            $table->dropConstrainedForeignId('subject_id3');
        });
    }
}
