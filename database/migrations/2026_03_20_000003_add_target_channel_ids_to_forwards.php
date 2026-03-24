<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forward_keywords', function (Blueprint $table) {
            $table->json('target_channel_ids')->nullable()->after('target_group_ids');
        });

        Schema::table('scheduled_forwards', function (Blueprint $table) {
            $table->json('target_channel_ids')->nullable()->after('target_group_ids');
        });
    }

    public function down(): void
    {
        Schema::table('forward_keywords', function (Blueprint $table) {
            $table->dropColumn('target_channel_ids');
        });

        Schema::table('scheduled_forwards', function (Blueprint $table) {
            $table->dropColumn('target_channel_ids');
        });
    }
};
