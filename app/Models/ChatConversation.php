<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatConversation extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['messages' => 'array'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    /** Plain-text transcript, used in lead notes and alerts. */
    public function transcript(int $limit = 0): string
    {
        $lines = collect($this->messages ?? [])->map(fn ($m) => ($m['role'] === 'user' ? 'Visitor' : 'Agent').': '.$m['content']);
        if ($limit) {
            $lines = $lines->take(-$limit);
        }

        return $lines->implode("\n\n");
    }

    public function firstQuestion(): string
    {
        return (string) (collect($this->messages ?? [])->firstWhere('role', 'user')['content'] ?? '');
    }
}
