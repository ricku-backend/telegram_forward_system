<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('forward_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('telegram_bot_id')->constrained()->onDelete('cascade');
    $table->string('from_chat_id');
    $table->string('from_user_id')->nullable();
    $table->string('from_username')->nullable();
    $table->json('to_group_ids');
    $table->string('keyword_used');
    $table->text('message_content')->nullable();
    $table->string('message_type'); // text, photo, video, document
    $table->timestamp('forwarded_at');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forward_logs');
    }
};
