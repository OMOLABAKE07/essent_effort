<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Doctrine\DBAL\Types\Type;
class UpdateLinRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		Schema::table('lin_requests', function (Blueprint $table) {
            $table->dropForeign('lin_requests_class_school_id_foreign');
        });
        Schema::table('lin_requests', function (Blueprint $table) {
            $table->string('class_school_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
	public function down()
    {
        
    }
}
