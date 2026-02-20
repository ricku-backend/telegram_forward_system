<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->json('prices')->nullable()->after('price');
            // prices format: {"1": 15.00, "3": 40.00, "6": 70.00, "12": 120.00}
            // key = number of months, value = total price for that period
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->integer('billing_months')->default(1)->after('plan_id');
            // How many months this subscription was purchased for
        });
    }

    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->dropColumn('prices');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('billing_months');
        });
    }
};