<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateStaffStatusEnumValuesOnTeachersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE teachers MODIFY COLUMN staff_status ENUM('active', 'retired', 'inactive', 'dead', 'transferred',
                    'suspended', 'withdraw from service', 'sacked', 'voluntary retirement',
                    'leave of absence', 'resigned');");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE teachers MODIFY COLUMN staff_status ENUM('active', 'retired', 'inactive', 'dead', 'transferred', 'suspended');");
    }
}
