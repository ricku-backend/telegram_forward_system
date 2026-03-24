<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('registered_via', 32)->default('email')->after('role');
            $table->string('last_login_via', 32)->nullable()->after('registered_via');
            $table->timestamp('profile_completed_at')->nullable()->after('agreed_to_terms_at');
        });

        DB::table('users')->whereNull('registered_via')->update(['registered_via' => 'email']);
        DB::table('users')->whereNull('last_login_via')->update(['last_login_via' => 'email']);
        DB::table('users')->whereNull('profile_completed_at')->update(['profile_completed_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['registered_via', 'last_login_via', 'profile_completed_at']);
        });
    }
};
