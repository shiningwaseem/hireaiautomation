<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Redirect extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean', 'last_hit_at' => 'datetime'];

    protected static function booted(): void
    {
        static::saving(function (Redirect $r) {
            $r->from_path = '/'.trim(parse_url($r->from_path, PHP_URL_PATH) ?: $r->from_path, '/');
        });
        static::saved(fn () => Cache::forget('redirect_map'));
        static::deleted(fn () => Cache::forget('redirect_map'));
    }

    public static function map(): array
    {
        return Cache::rememberForever('redirect_map', fn () => static::where('is_active', true)
            ->get(['id', 'from_path', 'to_url', 'status_code'])
            ->mapWithKeys(fn ($r) => [strtolower($r->from_path) => [$r->id, $r->to_url, $r->status_code]])->all());
    }
}
