<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forward_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_bot_id')->constrained()->onDelete('cascade');
            $table->string('keyword_used');
            $table->bigInteger('from_user_id')->nullable();
            $table->string('from_username')->nullable();
            $table->bigInteger('from_chat_id');
            $table->bigInteger('message_id');
            $table->string('message_type')->default('text');
            $table->text('message_content')->nullable();
            $table->json('to_group_ids');
            $table->timestamp('forwarded_at');
            $table->timestamps();

            $table->index('telegram_bot_id');
            $table->index('forwarded_at');
            $table->index('keyword_used');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forward_audit_logs');
    }
};
