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
        Schema::create('scheduled_forwards', function (Blueprint $table) {
    $table->id();
    $table->foreignId('telegram_bot_id')->constrained()->onDelete('cascade');
    $table->string('keyword'); // e.g., #schedule
    $table->text('message_content');
    $table->json('target_group_ids');
    $table->dateTime('scheduled_at');
    $table->boolean('is_sent')->default(false);
    $table->timestamp('sent_at')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheduled_forwards');
    }
};
