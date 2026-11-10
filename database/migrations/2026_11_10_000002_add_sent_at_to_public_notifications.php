<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        foreach (['public_sms', 'public_mail'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->timestamp('sent_at')->nullable()->after('published_at');
            });
        }
    }

    public function down()
    {
        foreach (['public_sms', 'public_mail'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('sent_at');
            });
        }
    }
};
