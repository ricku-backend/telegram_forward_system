<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Global AI Provider Tokens (Super Admin)
    |--------------------------------------------------------------------------
    | These are the global API tokens set by the super admin.
    | Per-bot tokens override these when ai_use_global_token = false.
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
            'gemini-2.0-flash'   => 'Gemini 2.0 Flash (Fast & Free)',
            'gemini-2.0-flash-lite' => 'Gemini 2.0 Flash Lite (Fastest)',
            'gemini-1.5-flash'   => 'Gemini 1.5 Flash',
            'gemini-1.5-pro'     => 'Gemini 1.5 Pro (Best Quality)',
        ],
        'openai' => [
            'gpt-4o-mini'        => 'GPT-4o Mini (Cheapest)',
            'gpt-4o'             => 'GPT-4o (Best Quality)',
            'gpt-4-turbo'        => 'GPT-4 Turbo',
            'gpt-3.5-turbo'      => 'GPT-3.5 Turbo (Legacy)',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Settings
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'provider'    => 'gemini',
        'model'       => 'gemini-2.0-flash',
        'max_tokens'  => 1000,
        'temperature' => 0.7,
    ],
];