<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditOrder extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['paid_at' => 'datetime'];

    public const STATUSES = [
        'pending' => 'Pending payment',
        'awaiting_invoice' => 'Awaiting invoice',
        'paid' => 'Paid',
        'in_progress' => 'In progress',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function getAmountAttribute(): float
    {
        return $this->amount_cents / 100;
    }
}
