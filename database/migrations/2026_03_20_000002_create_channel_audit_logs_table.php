<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('channel_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_id')->constrained('channels')->onDelete('cascade');
            $table->foreignId('bot_id')->constrained('telegram_bots')->onDelete('cascade');
            $table->enum('event_type', [
                'member_joined',
                'member_left',
                'message_forwarded',
                'message_received',
                'member_count_updated',
                'channel_connected',
                'channel_disconnected',
                'admin_promoted',
                'admin_demoted',
            ]);
            $table->string('user_id')->nullable();
            $table->string('username')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->integer('member_count_before')->nullable();
            $table->integer('member_count_after')->nullable();
            $table->text('message_text')->nullable();
            $table->string('forwarded_to')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();

            $table->index(['channel_id', 'event_type']);
            $table->index(['channel_id', 'occurred_at']);
            $table->index(['bot_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('channel_audit_logs');
    }
};
