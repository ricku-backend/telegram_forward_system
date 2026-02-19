<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->unique(); // e.g. 'feature_1', 'about_1', 'privacy_1', 'custom_1'
            $table->string('section_type'); // feature, about, privacy, custom
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // emoji or SVG path
            $table->string('color')->default('blue'); // blue, cyan, purple, green, orange, pink, red
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_sections');
    }
};