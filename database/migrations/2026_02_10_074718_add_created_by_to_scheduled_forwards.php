<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scheduled_forwards', function (Blueprint $table) {
            $table->string('created_by_user_id')->nullable()->after('target_group_ids');
            $table->string('created_by_username')->nullable()->after('created_by_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('scheduled_forwards', function (Blueprint $table) {
            $table->dropColumn(['created_by_user_id', 'created_by_username']);
        });
    }
};
