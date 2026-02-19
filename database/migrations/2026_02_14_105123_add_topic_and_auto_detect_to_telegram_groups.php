<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('telegram_groups', function (Blueprint $table) {
            // Topic support
            $table->string('message_thread_id')->nullable()->after('group_chat_id');
            $table->string('topic_name')->nullable()->after('message_thread_id');

            // Auto-detection metadata
            $table->boolean('is_forum')->default(false)->after('topic_name');
            $table->string('group_type')->nullable()->after('is_forum'); // group, supergroup, channel, private
            $table->boolean('auto_detected')->default(false)->after('group_type');
            $table->timestamp('last_activity_at')->nullable()->after('auto_detected');
        });

        // Table to store detected chat/user info for the ID Lookup page
        Schema::create('telegram_detected_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_bot_id')->constrained()->onDelete('cascade');
            $table->string('chat_id');
            $table->string('chat_type'); // group, supergroup, channel, private
            $table->string('chat_title')->nullable();
            $table->string('username')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->boolean('is_forum')->default(false);
            $table->json('topics')->nullable(); // [{id: 1, name: "General"}, ...]
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            $table->unique(['telegram_bot_id', 'chat_id']);
        });
    }

    public function down(): void
    {
        Schema::table('telegram_groups', function (Blueprint $table) {
            $table->dropColumn([
                'message_thread_id',
                'topic_name',
                'is_forum',
                'group_type',
                'auto_detected',
                'last_activity_at',
            ]);
        });

        Schema::dropIfExists('telegram_detected_chats');
    }
};