<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forward_logs', function (Blueprint $table) {
            $table->integer('message_id')->nullable()->after('message_type');
            $table->index('telegram_bot_id');
            $table->index('from_user_id');
            $table->index('forwarded_at');
        });
    }

    public function down(): void
    {
        Schema::table('forward_logs', function (Blueprint $table) {
            $table->dropColumn('message_id');
            $table->dropIndex(['telegram_bot_id']);
            $table->dropIndex(['from_user_id']);
            $table->dropIndex(['forwarded_at']);
        });
    }
};
