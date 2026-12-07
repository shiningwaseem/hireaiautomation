<?php

namespace App\Support;

/** Official brand marks (Simple Icons) for the "tools we work with" strip. */
class BrandIcons
{
    protected static ?array $icons = null;

    protected const ALIASES = [
        'gemini' => 'googlegemini',
        'googleworkspace' => 'google',
        'woo' => 'woocommerce',
        'whatsappbusiness' => 'whatsapp',
        'facebookmessenger' => 'messenger',
        'mistral' => 'mistralai',
        'zohocrm' => 'zoho',
        'anthropic' => 'claude',
        'claudeai' => 'claude',
    ];

    public static function find(string $name): ?array
    {
        static::$icons ??= require __DIR__.'/brand-icons.php';
        $key = preg_replace('/[^a-z0-9]/', '', strtolower($name));
        $key = static::ALIASES[$key] ?? $key;

        return static::$icons[$key] ?? null;
    }

    /** Inline SVG in the brand colour, or null when we have no official mark for this name. */
    public static function svg(string $name, string $class = 'h-5 w-5'): ?string
    {
        $icon = static::find($name);
        if (! $icon) {
            return null;
        }

        return '<svg class="'.e($class).'" viewBox="0 0 24 24" fill="#'.$icon['hex'].'" role="img" aria-hidden="true" focusable="false"><path d="'.$icon['path'].'"/></svg>';
    }
}
