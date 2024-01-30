<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterApplicantsTableAddSessionTermId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('session_term_id', 'applicants')) {
            Schema::table('applicants', function (Blueprint $table) {
                $table->foreignId('session_term_id')->nullable()->references('id')->on('session_terms');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn('session_term_id');
        });
    }
}
