<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndexingLog extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['success' => 'boolean'];
}
