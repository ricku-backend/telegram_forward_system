<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scheduled_forwards', function (Blueprint $table) {
            $table->string('message_type')->default('text')->after('message_content');
            $table->string('media_file_id')->nullable()->after('message_type');
            $table->string('media_mime_type')->nullable()->after('media_file_id');
            $table->string('media_file_name')->nullable()->after('media_mime_type');
            $table->integer('media_file_size')->nullable()->after('media_file_name');
            $table->string('media_local_path')->nullable()->after('media_file_size');
        });
    }

    public function down(): void
    {
        Schema::table('scheduled_forwards', function (Blueprint $table) {
            $table->dropColumn([
                'message_type',
                'media_file_id',
                'media_mime_type',
                'media_file_name',
                'media_file_size',
                'media_local_path',
            ]);
        });
    }
};