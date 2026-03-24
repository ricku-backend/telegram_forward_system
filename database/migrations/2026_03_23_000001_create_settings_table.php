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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('primary_color', 20)->default('#3b82f6');
            $table->string('secondary_color', 20)->default('#06b6d4');
            $table->string('accent_color', 20)->default('#22d3ee');
            $table->enum('default_theme_mode', ['light', 'dark'])->default('light');
            $table->enum('background_pattern', ['none', 'gradient', 'dots', 'grid'])->default('gradient');
            $table->decimal('glass_opacity', 4, 2)->default(0.08);
            $table->enum('border_radius', ['sm', 'md', 'lg', 'xl'])->default('lg');
            $table->boolean('maintenance_mode')->default(false);
            $table->text('maintenance_message')->nullable();
            $table->longText('custom_css')->nullable();
            $table->boolean('enable_animations')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
