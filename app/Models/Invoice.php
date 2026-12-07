<?php

namespace App\Models;

use App\Support\Settings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Invoice extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'items' => 'array',
        'issue_date' => 'date',
        'due_date' => 'date',
        'sent_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public const STATUSES = [
        'draft' => 'Draft',
        'sent' => 'Sent',
        'paid' => 'Paid',
        'cancelled' => 'Cancelled',
    ];

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice) {
            $invoice->token ??= Str::random(40);
            $invoice->number ??= static::nextNumber();
        });
    }

    /** HAA-2026-0001, HAA-2026-0002, ... (prefix from Settings → Invoices). */
    public static function nextNumber(): string
    {
        $prefix = (Settings::get('invoice_prefix') ?: 'INV-').now()->format('Y').'-';
        $last = static::where('number', 'like', $prefix.'%')->orderByDesc('id')->value('number');
        $seq = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        do {
            $number = $prefix.str_pad((string) $seq++, 4, '0', STR_PAD_LEFT);
        } while (static::where('number', $number)->exists());

        return $number;
    }

    public function auditOrder()
    {
        return $this->belongsTo(AuditOrder::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function getTotalAttribute(): float
    {
        return $this->total_cents / 100;
    }

    public function getPublicUrlAttribute(): string
    {
        return route('invoice.public', $this->token);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'sent' && $this->due_date && $this->due_date->isPast() && ! $this->due_date->isToday();
    }

    /** Clean the posted line items and return [items, totalCents]. */
    public static function normaliseItems(array $rows): array
    {
        $items = [];
        $total = 0;
        foreach ($rows as $row) {
            $desc = trim((string) ($row['description'] ?? ''));
            if ($desc === '') {
                continue;
            }
            $qty = max(0, (float) ($row['qty'] ?? 1));
            $price = max(0, (float) ($row['price'] ?? 0));
            $line = (int) round($qty * $price * 100);
            $items[] = ['description' => $desc, 'qty' => $qty, 'price' => round($price, 2), 'amount_cents' => $line];
            $total += $line;
        }

        return [$items, $total];
    }
}
