<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSection extends Model
{
    protected $fillable = [
        'section_key',
        'section_type',
        'title',
        'description',
        'icon',
        'color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('section_type', $type);
    }

    /**
     * Available color options for the admin.
     */
    public static function colorOptions(): array
    {
        return ['blue', 'cyan', 'purple', 'green', 'orange', 'pink', 'red', 'amber', 'indigo', 'teal'];
    }

    /**
     * Get CSS classes for this card's color.
     */
    public function getColorClassesAttribute(): array
    {
        $map = [
            'blue'   => ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-600 dark:text-blue-400', 'ring' => 'hover:ring-blue-300 dark:hover:ring-blue-600/40', 'shadow' => 'hover:shadow-blue-500/5'],
            'cyan'   => ['bg' => 'bg-cyan-100 dark:bg-cyan-500/15', 'text' => 'text-cyan-600 dark:text-cyan-400', 'ring' => 'hover:ring-cyan-300 dark:hover:ring-cyan-600/40', 'shadow' => 'hover:shadow-cyan-500/5'],
            'purple' => ['bg' => 'bg-purple-100 dark:bg-purple-500/15', 'text' => 'text-purple-600 dark:text-purple-400', 'ring' => 'hover:ring-purple-300 dark:hover:ring-purple-600/40', 'shadow' => 'hover:shadow-purple-500/5'],
            'green'  => ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-600 dark:text-green-400', 'ring' => 'hover:ring-green-300 dark:hover:ring-green-600/40', 'shadow' => 'hover:shadow-green-500/5'],
            'orange' => ['bg' => 'bg-orange-100 dark:bg-orange-500/15', 'text' => 'text-orange-600 dark:text-orange-400', 'ring' => 'hover:ring-orange-300 dark:hover:ring-orange-600/40', 'shadow' => 'hover:shadow-orange-500/5'],
            'pink'   => ['bg' => 'bg-pink-100 dark:bg-pink-500/15', 'text' => 'text-pink-600 dark:text-pink-400', 'ring' => 'hover:ring-pink-300 dark:hover:ring-pink-600/40', 'shadow' => 'hover:shadow-pink-500/5'],
            'red'    => ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-600 dark:text-red-400', 'ring' => 'hover:ring-red-300 dark:hover:ring-red-600/40', 'shadow' => 'hover:shadow-red-500/5'],
            'amber'  => ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-600 dark:text-amber-400', 'ring' => 'hover:ring-amber-300 dark:hover:ring-amber-600/40', 'shadow' => 'hover:shadow-amber-500/5'],
            'indigo' => ['bg' => 'bg-indigo-100 dark:bg-indigo-500/15', 'text' => 'text-indigo-600 dark:text-indigo-400', 'ring' => 'hover:ring-indigo-300 dark:hover:ring-indigo-600/40', 'shadow' => 'hover:shadow-indigo-500/5'],
            'teal'   => ['bg' => 'bg-teal-100 dark:bg-teal-500/15', 'text' => 'text-teal-600 dark:text-teal-400', 'ring' => 'hover:ring-teal-300 dark:hover:ring-teal-600/40', 'shadow' => 'hover:shadow-teal-500/5'],
        ];
        return $map[$this->color] ?? $map['blue'];
    }
}