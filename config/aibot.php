<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Global AI Provider Tokens (Super Admin)
    |--------------------------------------------------------------------------
    */
    'global_gemini_token' => env('AIBOT_GEMINI_TOKEN'),
    'global_openai_token' => env('AIBOT_OPENAI_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Available AI Models
    |--------------------------------------------------------------------------
    */
    'models' => [
        'gemini' => [
            // ─── FIX: Use models that actually have free tier quota ───
            // gemini-2.0-flash and gemini-2.0-flash-lite have 0 RPM on free tier
            // gemini-2.5-flash has 5 RPM on free tier ✅
            'gemini-2.5-flash'      => 'Gemini 2.5 Flash (Recommended ✅)',
            'gemini-2.5-pro'        => 'Gemini 2.5 Pro (Best Quality)',
            'gemini-2.0-flash'      => 'Gemini 2.0 Flash (May need billing)',
            'gemini-2.0-flash-lite' => 'Gemini 2.0 Flash Lite (May need billing)',
            'gemini-1.5-flash'      => 'Gemini 1.5 Flash (Stable)',
            'gemini-1.5-flash-8b'   => 'Gemini 1.5 Flash 8B (Lightest)',
        ],
        'openai' => [
            'gpt-4o-mini'   => 'GPT-4o Mini (Cheapest)',
            'gpt-4o'        => 'GPT-4o (Best Quality)',
            'gpt-4-turbo'   => 'GPT-4 Turbo',
            'gpt-3.5-turbo' => 'GPT-3.5 Turbo (Legacy)',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Settings
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'provider'    => 'gemini',
        'model'       => 'gemini-2.5-flash',
        'max_tokens'  => 1000,
        'temperature' => 0.7,
    ],
];