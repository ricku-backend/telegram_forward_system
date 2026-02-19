<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Media columns already exist in forward_logs table.
        // Auto-delete setting is stored via SiteSetting key-value (no schema change needed).
        
        // Safety check — only add if missing
        if (!Schema::hasColumn('forward_logs', 'media_file_id')) {
            Schema::table('forward_logs', function (Blueprint $table) {
                $table->string('media_file_id')->nullable()->after('message_type');
                $table->string('media_file_unique_id')->nullable()->after('media_file_id');
                $table->string('media_mime_type')->nullable()->after('media_file_unique_id');
                $table->string('media_file_name')->nullable()->after('media_mime_type');
                $table->integer('media_file_size')->nullable()->after('media_file_name');
                $table->integer('media_width')->nullable()->after('media_file_size');
                $table->integer('media_height')->nullable()->after('media_width');
                $table->integer('media_duration')->nullable()->after('media_height');
                $table->string('media_thumbnail_file_id')->nullable()->after('media_duration');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('forward_logs', 'media_file_id')) {
            Schema::table('forward_logs', function (Blueprint $table) {
                $table->dropColumn([
                    'media_file_id', 'media_file_unique_id', 'media_mime_type',
                    'media_file_name', 'media_file_size', 'media_width',
                    'media_height', 'media_duration', 'media_thumbnail_file_id',
                ]);
            });
        }
    }
};