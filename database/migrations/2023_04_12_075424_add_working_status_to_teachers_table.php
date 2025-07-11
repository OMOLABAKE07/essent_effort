<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWorkingStatusToTeachersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->enum(
                'staff_status',
                [
                    'active', 'retired', 'inactive', 'dead', 'transferred', 'suspended', 'sacked', 'withdrawn from service', 'voluntary retirement', 'leave of absence', 'resigned'
                ]
            )->default('active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn('staff_status');
        });
    }
}
