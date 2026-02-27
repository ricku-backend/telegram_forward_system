<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add AI provider config to ai_bots
        Schema::table('ai_bots', function (Blueprint $table) {
            $table->string('ai_provider')->nullable()->after('auto_delete_logs_days');         // gemini, openai, null
            $table->text('ai_api_token')->nullable()->after('ai_provider');                     // encrypted per-bot token
            $table->string('ai_model')->nullable()->after('ai_api_token');                      // gemini-2.0-flash, gpt-4o-mini, etc.
            $table->text('ai_system_instruction')->nullable()->after('ai_model');               // system prompt / training
            $table->text('ai_knowledge_base')->nullable()->after('ai_system_instruction');      // pasted knowledge text
            $table->string('ai_knowledge_file_path')->nullable()->after('ai_knowledge_base');   // uploaded file
            $table->string('ai_knowledge_file_name')->nullable()->after('ai_knowledge_file_path');
            $table->boolean('ai_use_global_token')->default(true)->after('ai_knowledge_file_name'); // use super admin global key
            $table->integer('ai_max_tokens')->default(1000)->after('ai_use_global_token');
            $table->decimal('ai_temperature', 2, 1)->default(0.7)->after('ai_max_tokens');
            $table->unsignedBigInteger('ai_total_tokens_used')->default(0)->after('ai_temperature');
        });

        // Add 'ai' reply type support + AI-specific fields to keywords
        Schema::table('ai_bot_keywords', function (Blueprint $table) {
            $table->text('ai_instruction_override')->nullable()->after('reply_media_size');  // per-keyword AI instruction
        });

        // Add AI token usage tracking to logs
        Schema::table('ai_bot_logs', function (Blueprint $table) {
            $table->string('ai_provider')->nullable()->after('button_clicked');
            $table->string('ai_model')->nullable()->after('ai_provider');
            $table->unsignedInteger('ai_tokens_used')->nullable()->after('ai_model');
        });
    }

    public function down(): void
    {
        Schema::table('ai_bots', function (Blueprint $table) {
            $table->dropColumn([
                'ai_provider', 'ai_api_token', 'ai_model', 'ai_system_instruction',
                'ai_knowledge_base', 'ai_knowledge_file_path', 'ai_knowledge_file_name',
                'ai_use_global_token', 'ai_max_tokens', 'ai_temperature', 'ai_total_tokens_used',
            ]);
        });

        Schema::table('ai_bot_keywords', function (Blueprint $table) {
            $table->dropColumn(['ai_instruction_override']);
        });

        Schema::table('ai_bot_logs', function (Blueprint $table) {
            $table->dropColumn(['ai_provider', 'ai_model', 'ai_tokens_used']);
        });
    }
};