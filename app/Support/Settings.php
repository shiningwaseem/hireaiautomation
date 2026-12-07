<?php

namespace App\Support;

use App\Models\Setting;
use ArrayAccess;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Admin-editable settings. Usage in Blade: {{ $s['site_name'] }}, $s->lines('nav_links'), $s->links('nav_links')
 * Usage in PHP: Settings::get('site_name')
 */
class Settings implements ArrayAccess
{
    protected static ?array $values = null;

    public static function schema(): array
    {
        return config('site_settings', []);
    }

    public static function defaults(): array
    {
        $out = [];
        foreach (static::schema() as $group) {
            foreach ($group['fields'] as $key => $field) {
                $out[$key] = $field['default'] ?? null;
            }
        }

        return $out;
    }

    public static function all(): array
    {
        if (static::$values !== null) {
            return static::$values;
        }

        $stored = [];
        try {
            $stored = Cache::rememberForever('site_settings', function () {
                return Schema::hasTable('settings') ? Setting::pluck('value', 'key')->toArray() : [];
            });
        } catch (\Throwable $e) {
            $stored = [];
        }

        return static::$values = array_merge(static::defaults(), array_filter($stored, fn ($v) => $v !== null));
    }

    public static function get(string $key, $default = null)
    {
        $v = static::all()[$key] ?? null;

        return ($v === null || $v === '') ? $default : $v;
    }

    /** A password-type setting; decrypts it when it was saved encrypted. */
    public static function secret(string $key): string
    {
        $v = (string) static::get($key, '');
        if ($v === '') {
            return '';
        }
        try {
            return \Illuminate\Support\Facades\Crypt::decryptString($v);
        } catch (\Throwable $e) {
            return $v;
        }
    }

    public static function bool(string $key): bool
    {
        return (bool) (int) static::get($key, '0');
    }

    public static function put(array $pairs): void
    {
        foreach ($pairs as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }
        static::flush();
    }

    public static function flush(): void
    {
        Cache::forget('site_settings');
        Cache::forget('chat_ai_prompt_v1');
        static::$values = null;
    }

    /** Split a "lines" setting into an array of non-empty trimmed lines. */
    public static function linesOf(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text)), fn ($l) => $l !== ''));
    }

    public function lines(string $key): array
    {
        return static::linesOf(static::get($key));
    }

    /** Parse "Label|/url" lines into [['label'=>..,'url'=>..]]. */
    public function links(string $key): array
    {
        return array_map(function ($line) {
            [$label, $url, $icon] = array_pad(array_map('trim', explode('|', $line, 3)), 3, '');

            return ['label' => $label, 'url' => $url !== '' ? $url : '#', 'icon' => $icon ?: static::guessIcon($url)];
        }, $this->lines($key));
    }

    /** Hide links to disabled features (e.g. /audit when the paid audit is switched off). */
    /** Default menu icon for a URL, used when a menu line has no third "|icon" part. */
    public static function guessIcon(string $url): string
    {
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        return match (true) {
            str_starts_with($path, 'services') => 'layers',
            str_starts_with($path, 'industries') => 'building-2',
            str_starts_with($path, 'portfolio') => 'briefcase',
            str_starts_with($path, 'audit') => 'clipboard-check',
            str_starts_with($path, 'tools') => 'chart-line',
            str_starts_with($path, 'blog') => 'newspaper',
            str_starts_with($path, 'about') => 'users',
            str_starts_with($path, 'contact') => 'message-circle',
            str_starts_with($path, 'book') => 'calendar-check',
            str_starts_with($path, 'security') => 'shield-check',
            $path === '' => 'house',
            default => 'sparkles',
        };
    }

    public function visible(string $url): bool
    {
        return ! (rtrim(parse_url($url, PHP_URL_PATH) ?? '', '/') === '/audit' && ! static::bool('audit_enabled'));
    }

    public function menu(string $key): array
    {
        return array_values(array_filter($this->links($key), fn ($l) => $this->visible($l['url'])));
    }

    public function money($amount): string
    {
        return static::get('currency_symbol', '$').number_format((float) $amount, ((float) $amount == (int) $amount) ? 0 : 2);
    }

    public function text(string $key): string
    {
        return str_replace('{year}', date('Y'), (string) static::get($key, ''));
    }

    public function whatsappUrl(): ?string
    {
        $n = preg_replace('/\D+/', '', (string) static::get('whatsapp'));

        return $n ? 'https://wa.me/'.$n.'?text='.rawurlencode((string) static::get('whatsapp_message', '')) : null;
    }

    /** Hex colour → "r g b" for CSS variables. */
    public function rgb(string $key, string $fallback = '#0F766E'): string
    {
        $hex = ltrim((string) static::get($key, $fallback), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (! preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
            $hex = ltrim($fallback, '#');
        }

        return implode(' ', array_map('hexdec', str_split($hex, 2)));
    }

    /** Lighter variant of a colour setting, mixed with white by $pct (0-1). */
    public function rgbLight(string $key, float $pct, string $fallback = '#121A3A'): string
    {
        return implode(' ', array_map(fn ($c) => (int) round($c + (255 - $c) * $pct), explode(' ', $this->rgb($key, $fallback))));
    }

    /** CSS variables for the theme colours. */
    public function cssVars(): string
    {
        return '--brand: '.$this->rgb('brand_color', '#3D5AFE').';--ink: '.$this->rgb('brand_dark_color', '#121A3A')
            .';--ink-2: '.$this->rgbLight('brand_dark_color', 0.07).';--mint: '.$this->rgb('accent_color', '#22C79A').';';
    }

    public function offsetExists(mixed $offset): bool
    {
        return array_key_exists($offset, static::all());
    }

    public function offsetGet(mixed $offset): mixed
    {
        return static::get($offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
    }

    public function offsetUnset(mixed $offset): void
    {
    }
}
