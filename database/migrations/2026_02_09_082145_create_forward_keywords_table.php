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
        Schema::create('forward_keywords', function (Blueprint $table) {
    $table->id();
    $table->foreignId('telegram_bot_id')->constrained()->onDelete('cascade');
    $table->string('keyword'); // e.g., #forward, #sales
    $table->json('target_group_ids'); // multiple groups
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forward_keywords');
    }
};
