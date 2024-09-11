<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterSenderIdInForumChatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('forum_chats', function (Blueprint $table) {
            $table->dropForeign(['sender_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Modify sender_id column back to uuid type if needed
        Schema::table('forum_chats', function (Blueprint $table) {
            $table->uuid('sender_id')->change();
        });
    }
}
