<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['preferred_date' => 'date', 'deal_value' => 'decimal:2', 'booked_at' => 'datetime', 'follow_up_at' => 'date'];

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'call_booked' => 'Call booked',
        'audit' => 'Audit',
        'proposal' => 'Proposal sent',
        'won' => 'Won',
        'lost' => 'Lost',
    ];

    public const SOURCES = [
        'contact' => 'Contact form',
        'book' => 'Book a call',
        'audit' => 'Paid audit',
        'campaign' => 'Campaign page',
        'chat' => 'Chat widget',
        'tool' => 'ROI calculator',
        'planner' => 'Home page planner',
        'industry' => 'Industry page',
    ];

    /** Statuses that still need work from us. */
    public const OPEN = ['new', 'contacted', 'call_booked', 'audit', 'proposal'];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function auditOrders()
    {
        return $this->hasMany(AuditOrder::class);
    }

    public function chat()
    {
        return $this->hasOne(ChatConversation::class);
    }

    /**
     * Leads that need a reply or a follow-up now:
     * new leads older than 24 hours, and open leads whose follow-up date has arrived.
     */
    public function scopeNeedsAttention($q)
    {
        return $q->where(function ($w) {
            $w->where(fn ($a) => $a->where('status', 'new')->where('created_at', '<=', now()->subDay()))
                ->orWhere(fn ($b) => $b->whereIn('status', self::OPEN)->whereNotNull('follow_up_at')->whereDate('follow_up_at', '<=', today()));
        });
    }

    /** Why this lead needs attention (for badges), or null. */
    public function attentionReason(): ?string
    {
        if (in_array($this->status, self::OPEN, true) && $this->follow_up_at && $this->follow_up_at->lte(today())) {
            return $this->follow_up_at->isToday() ? 'Follow up today' : 'Follow-up overdue';
        }
        if ($this->status === 'new' && $this->created_at && $this->created_at->lte(now()->subDay())) {
            return 'No reply for '.$this->created_at->diffForHumans(null, true);
        }

        return null;
    }
}
