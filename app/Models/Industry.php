<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Industry extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['tags' => 'array', 'service_slugs' => 'array', 'pains' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean', 'noindex' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }
}
