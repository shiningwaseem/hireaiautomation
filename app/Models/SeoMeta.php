<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SeoMeta extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['noindex' => 'boolean', 'nofollow' => 'boolean'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('seo_metas'));
        static::deleted(fn () => Cache::forget('seo_metas'));
    }

    public static function forKey(string $key): ?self
    {
        // Cache plain arrays (Laravel 13 refuses to unserialize models from cache).
        $all = Cache::rememberForever('seo_metas', fn () => static::all()->mapWithKeys(fn ($m) => [$m->page_key => $m->getAttributes()])->all());

        return isset($all[$key]) ? (new static)->newFromBuilder($all[$key]) : null;
    }
}
