@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Lead: '.$lead->name)

@section('content')
@php
    $wa = preg_replace('/\D+/', '', (string) $lead->phone);
    $rows = [
        'Email' => $lead->email, 'Phone' => $lead->phone, 'Company' => $lead->company, 'Website' => $lead->website,
        'Country' => $lead->country, 'Interested in' => $lead->service_interest, 'Budget' => $lead->budget,
        'Booked call (your time)' => $lead->booked_at ? $lead->booked_at->copy()->setTimezone($s['booking_timezone'] ?: 'UTC')->format('D, M j Y · g:i A') : null,
        'Preferred call' => (! $lead->booked_at && $lead->preferred_date) ? $lead->preferred_date->format('D, M j Y').' · '.$lead->preferred_time : null,
        'Visitor timezone' => $lead->timezone, 'Source' => \App\Models\Lead::SOURCES[$lead->source] ?? $lead->source,
        'Campaign page' => $lead->campaign->title ?? null,
        'UTM source / medium' => trim(($lead->utm_source ?? '').' / '.($lead->utm_medium ?? ''), ' /') ?: null,
        'UTM campaign' => $lead->utm_campaign, 'UTM term' => $lead->utm_term, 'UTM content' => $lead->utm_content,
        'Landing page' => $lead->landing_page, 'Referrer' => $lead->referrer, 'IP' => $lead->ip,
        'Received' => $lead->created_at->format('M j, Y g:i A').' ('.$lead->created_at->diffForHumans().')',
    ];
@endphp

<a href="{{ route('admin.leads.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand">{!! Icons::svg('arrow-left', 'h-4 w-4') !!}All leads</a>

<div class="mt-4 grid gap-6 xl:grid-cols-3">
    <div class="space-y-6 xl:col-span-2">
        <div class="admin-card">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-bold text-body">{{ $lead->name }}</h2>
                    <p class="text-muted">{{ $lead->company }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="mailto:{{ $lead->email }}?subject={{ rawurlencode('Re: your enquiry to '.$s['site_name']) }}" class="btn-primary btn-sm">{!! Icons::svg('mail', 'h-4 w-4') !!}Email</a>
                    @if($wa)<a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">{!! Icons::svg('brand-whatsapp', 'h-4 w-4 text-[#25D366]') !!}WhatsApp</a>@endif
                    @if($lead->phone)<a href="tel:{{ $lead->phone }}" class="btn-secondary btn-sm">{!! Icons::svg('phone', 'h-4 w-4') !!}Call</a>@endif
                </div>
            </div>
            @if($lead->message)
                <div class="mt-6 rounded-xl bg-mist p-4 leading-7 text-body">{!! nl2br(e($lead->message)) !!}</div>
            @endif
            <dl class="mt-6 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                @foreach($rows as $label => $value)
                    @if($value)
                        <div class="min-w-0"><dt class="text-xs font-semibold uppercase tracking-wider text-muted">{{ $label }}</dt><dd class="mt-0.5 break-words text-sm text-body">{{ $value }}</dd></div>
                    @endif
                @endforeach
            </dl>
        </div>

        @if($lead->chat)
            <div class="admin-card flex flex-wrap items-center justify-between gap-3">
                <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('message-square-text', 'h-5 w-5 text-brand') !!}AI chat conversation · {{ $lead->chat->message_count }} messages</h3>
                <a href="{{ route('admin.chats.show', $lead->chat) }}" class="btn-secondary btn-sm">Read the chat</a>
            </div>
        @endif

        @if($lead->auditOrders->count())
            <div class="admin-card">
                <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('receipt', 'h-5 w-5 text-brand') !!}Audit orders</h3>
                @foreach($lead->auditOrders as $o)
                    <p class="mt-3 text-sm">#{{ $o->id }} · {{ $s->money($o->amount) }} · <span class="status status-{{ $o->status }}">{{ \App\Models\AuditOrder::STATUSES[$o->status] ?? $o->status }}</span> · {{ $o->created_at->format('M j, Y') }}</p>
                @endforeach
            </div>
        @endif
    </div>

    <div class="space-y-6">
        <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="admin-card space-y-4">
            @csrf @method('PUT')
            <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('list-checks', 'h-5 w-5 text-brand') !!}Pipeline</h3>
            <div>
                <label class="label" for="status">Status</label>
                <select id="status" name="status" class="input">
                    @foreach(\App\Models\Lead::STATUSES as $k => $label)<option value="{{ $k }}" @selected($lead->status === $k)>{{ $label }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="label" for="follow_up_at">Follow up on</label>
                <input id="follow_up_at" type="date" name="follow_up_at" value="{{ optional($lead->follow_up_at)->format('Y-m-d') }}" class="input">
                @if($why = $lead->attentionReason())<p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $why }}</p>@endif
            </div>
            <div>
                <label class="label" for="deal_value">Deal value (USD)</label>
                <input id="deal_value" type="number" step="0.01" min="0" name="deal_value" value="{{ $lead->deal_value }}" class="input">
            </div>
            <div>
                <label class="label" for="notes">Internal notes</label>
                <textarea id="notes" name="notes" rows="8" class="input" placeholder="Call notes, next steps, follow-up date…">{{ $lead->notes }}</textarea>
            </div>
            <button class="btn-primary w-full">{!! Icons::svg('save', 'h-4 w-4') !!}Save</button>
        </form>

        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" onsubmit="return confirm('Delete this lead permanently?')">
            @csrf @method('DELETE')
            <button class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50">{!! Icons::svg('trash-2', 'h-4 w-4') !!}Delete lead</button>
        </form>
    </div>
</div>
@endsection
