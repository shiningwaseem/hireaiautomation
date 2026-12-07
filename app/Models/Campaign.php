<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['bullets' => 'array', 'show_nav' => 'boolean', 'is_active' => 'boolean', 'noindex' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('title')->orderBy('id');
    }
}
