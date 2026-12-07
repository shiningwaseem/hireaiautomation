@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Dashboard')

@section('content')
@php
    $tone = ['brand' => ['bg-brand/10 text-brand', 'rgb(61,90,254)'], 'violet' => ['bg-violet-100 text-violet-600', '#7c3aed'], 'mint' => ['bg-emerald-100 text-emerald-600', '#10b981'], 'amber' => ['bg-amber-100 text-amber-600', '#f59e0b']];
    $statusColors = ['new' => '#0ea5e9', 'contacted' => '#6366f1', 'call_booked' => '#8b5cf6', 'audit' => '#f59e0b', 'proposal' => '#f97316', 'won' => '#10b981', 'lost' => '#94a3b8'];
    $srcColors = ['#3D5AFE', '#22C79A', '#8b5cf6', '#f59e0b', '#0ea5e9', '#f43f5e'];
@endphp

<div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
    <div>
        <p class="text-muted">{{ now()->format('l, F j') }}</p>
        <h2 class="font-display text-2xl font-semibold">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ strtok(auth()->user()->name, ' ') }}</h2>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.r.create', 'campaigns') }}" class="btn-secondary btn-sm">{!! Icons::svg('megaphone', 'h-4 w-4') !!}New campaign page</a>
        <a href="{{ route('admin.leads.index', ['status' => 'new']) }}" class="btn-primary btn-sm">{!! Icons::svg('inbox', 'h-4 w-4') !!}{{ $pipeline['new'] }} new leads</a>
    </div>
</div>

{{-- KPI cards --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($kpis as $i => [$label, $value, $delta, $icon, $color, $link, $spark])
        <a href="{{ $link }}" class="kpi">
            <div class="flex items-start justify-between">
                <span class="kpi-icon {{ $tone[$color][0] }}">{!! Icons::svg($icon, 'h-5 w-5') !!}</span>
                <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-semibold {{ $delta >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    {!! Icons::svg($delta >= 0 ? 'trending-up' : 'trending-down', 'h-3.5 w-3.5') !!}{{ abs($delta) }}%
                </span>
            </div>
            <p class="mt-4 text-sm text-muted">{{ $label }} <span class="text-muted/70">· 30 days</span></p>
            <p class="mt-1 font-display text-3xl font-semibold tracking-tight">{{ $value }}</p>
            @if($spark)<div class="mt-3 h-10"><canvas data-spark="{{ json_encode($spark) }}" data-color="{{ $tone[$color][1] }}" aria-hidden="true"></canvas></div>@endif
        </a>
    @endforeach
</div>

@php
    $attnList = \App\Models\Lead::needsAttention()->orderByRaw('follow_up_at is null')->orderBy('follow_up_at')->oldest()->limit(6)->get();
    $attnTotal = \App\Models\Lead::needsAttention()->count();
    $upcoming = \App\Models\Lead::whereNotNull('booked_at')->where('booked_at', '>=', now()->subMinutes(30))->whereNotIn('status', ['lost'])->orderBy('booked_at')->limit(5)->get();
    $btz = $s['booking_timezone'] ?: 'UTC';
@endphp
<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <div class="admin-card">
        <div class="flex items-center justify-between gap-3">
            <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('bell', 'h-5 w-5 text-rose-500') !!}Needs your reply or follow-up @if($attnTotal)<span class="rounded-full bg-rose-500 px-2 py-0.5 text-[11px] font-bold text-white">{{ $attnTotal }}</span>@endif</h3>
            <a href="{{ route('admin.leads.board') }}" class="text-sm font-semibold text-brand">Open pipeline</a>
        </div>
        @forelse($attnList as $l)
            <a href="{{ route('admin.leads.show', $l) }}" class="hx-dash-row">
                <span class="min-w-0"><span class="block truncate font-semibold text-body">{{ $l->name }}</span><span class="block truncate text-xs text-muted">{{ $l->service_interest ?: (\App\Models\Lead::SOURCES[$l->source] ?? $l->source) }}</span></span>
                <span class="hx-due-chip">{{ $l->attentionReason() }}</span>
            </a>
        @empty
            <p class="mt-6 flex items-center gap-2 text-sm text-muted">{!! Icons::svg('circle-check', 'h-5 w-5 text-emerald-500') !!}All caught up. Every lead has a reply and no follow-ups are due.</p>
        @endforelse
    </div>
    <div class="admin-card">
        <div class="flex items-center justify-between gap-3">
            <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('calendar-check', 'h-5 w-5 text-brand') !!}Upcoming calls</h3>
            <a href="{{ route('admin.settings.edit', 'booking') }}" class="text-sm font-semibold text-brand">Availability</a>
        </div>
        @forelse($upcoming as $l)
            <a href="{{ route('admin.leads.show', $l) }}" class="hx-dash-row">
                <span class="min-w-0"><span class="block truncate font-semibold text-body">{{ $l->name }}</span><span class="block truncate text-xs text-muted">{{ $l->company ?: $l->email }}</span></span>
                <span class="hx-call-chip">{{ $l->booked_at->copy()->setTimezone($btz)->format('D j M · g:i A') }}</span>
            </a>
        @empty
            <p class="mt-6 text-sm text-muted">No calls booked yet. Visitors book on <a class="font-semibold text-brand" href="{{ route('book') }}" target="_blank">/book</a>.</p>
        @endforelse
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="admin-card xl:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('chart-line', 'h-5 w-5 text-brand') !!}Leads and booked calls</h3>
            <span class="text-sm text-muted">Last 30 days</span>
        </div>
        <div class="mt-5 h-72"><canvas id="chart-leads" aria-label="Leads per day chart" role="img"></canvas></div>
    </div>
    <div class="admin-card">
        <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('chart-pie', 'h-5 w-5 text-brand') !!}Where leads come from</h3>
        @if($bySource->sum())
            <div class="relative mx-auto mt-5 h-48 w-48"><canvas id="chart-sources" role="img" aria-label="Lead sources"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center"><span class="font-display text-3xl font-semibold">{{ $bySource->sum() }}</span><span class="text-xs text-muted">leads</span></div></div>
            <ul class="mt-5 space-y-2 text-sm">
                @foreach($bySource->sortDesc() as $src => $c)
                    <li class="flex items-center justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full" style="background: {{ $srcColors[$loop->index % 6] }}"></span>{{ \App\Models\Lead::SOURCES[$src] ?? $src }}</span><span class="font-semibold">{{ $c }}</span></li>
                @endforeach
            </ul>
        @else
            <div class="flex h-64 flex-col items-center justify-center text-center text-sm text-muted">{!! Icons::svg('inbox', 'h-8 w-8 text-line') !!}<p class="mt-3">No leads in the last 30 days yet.</p></div>
        @endif
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="admin-card">
        <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('list-checks', 'h-5 w-5 text-brand') !!}Pipeline</h3>
        <div class="mt-4 grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-mist p-3"><p class="text-xs text-muted">Open value</p><p class="font-display text-xl font-semibold">${{ number_format($pipeline['open']) }}</p></div>
            <div class="rounded-2xl bg-mist p-3"><p class="text-xs text-muted">Win rate</p><p class="font-display text-xl font-semibold">{{ $pipeline['winrate'] !== null ? $pipeline['winrate'].'%' : '—' }}</p></div>
        </div>
        <div class="mt-4 h-56"><canvas id="chart-status" role="img" aria-label="Leads by status"></canvas></div>
    </div>
    <div class="admin-card">
        <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('wallet', 'h-5 w-5 text-brand') !!}Revenue by month</h3>
        <p class="mt-1 text-sm text-muted">Paid audits and won deals, USD</p>
        <div class="mt-4 h-[17.5rem]"><canvas id="chart-revenue" role="img" aria-label="Revenue by month"></canvas></div>
    </div>
    <div class="admin-card">
        <div class="flex items-center justify-between"><h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('megaphone', 'h-5 w-5 text-brand') !!}Campaign pages</h3><a href="{{ route('admin.r.index', 'campaigns') }}" class="text-sm font-semibold text-brand">Manage</a></div>
        @if($campaigns->count())
            <div class="mt-4 h-56"><canvas id="chart-campaigns" role="img" aria-label="Campaign conversion"></canvas></div>
            <p class="mt-2 text-xs text-muted">Bars: leads. Labels: conversion rate (leads ÷ views).</p>
        @else
            <div class="flex h-56 flex-col items-center justify-center text-center text-sm text-muted">{!! Icons::svg('megaphone', 'h-8 w-8 text-line') !!}<p class="mt-3">Create a campaign page for each ad.</p></div>
        @endif
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="admin-card overflow-x-auto p-0 xl:col-span-2">
        <div class="flex items-center justify-between p-5"><h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('inbox', 'h-5 w-5 text-brand') !!}Latest leads</h3><a href="{{ route('admin.leads.index') }}" class="text-sm font-semibold text-brand">View all</a></div>
        @include('admin.leads.table', ['leads' => $recent])
    </div>
    <div class="admin-card">
        <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('target', 'h-5 w-5 text-brand') !!}Ad campaigns (UTM)</h3>
        <ul class="mt-4 space-y-3 text-sm">
            @php $utmMax = max(1, $byUtm->max('c') ?? 1); @endphp
            @forelse($byUtm as $u)
                <li>
                    <div class="flex justify-between gap-3"><a href="{{ route('admin.leads.index', ['utm' => $u->utm_campaign]) }}" class="truncate font-medium hover:text-brand">{{ $u->utm_campaign }}</a><span class="font-semibold">{{ $u->c }}</span></div>
                    <div class="mt-1 flex items-center gap-2"><div class="h-1.5 flex-1 rounded-full bg-mist"><div class="h-1.5 rounded-full bg-brand" style="width: {{ $u->c / $utmMax * 100 }}%"></div></div><span class="text-xs text-muted">{{ $u->utm_source }}</span></div>
                </li>
            @empty
                <li class="rounded-2xl bg-mist p-4 text-muted">Add <code class="rounded bg-white px-1">?utm_source=google&amp;utm_campaign=name</code> to ad links to see results here.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/vendor/chart.umd.min.js') }}"></script>
<script>
(function () {
    if (!window.Chart) return;
    const css = getComputedStyle(document.documentElement);
    const brand = 'rgb(' + css.getPropertyValue('--brand').trim().split(' ').join(',') + ')';
    const mint = 'rgb(' + css.getPropertyValue('--mint').trim().split(' ').join(',') + ')';
    const ink = 'rgb(' + css.getPropertyValue('--ink').trim().split(' ').join(',') + ')';
    Chart.defaults.font.family = '"Instrument Sans", system-ui, sans-serif';
    Chart.defaults.color = '#5B6380';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.tooltip.backgroundColor = ink;
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 10;
    const grid = { color: 'rgba(15,21,48,.06)', drawTicks: false };
    const alpha = (c, a) => c.startsWith('#') ? c + Math.round(a * 255).toString(16).padStart(2, '0') : c.replace('rgb(', 'rgba(').replace(')', ',' + a + ')');
    const fade = (ctx, color) => { const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, ctx.chart.height); g.addColorStop(0, color.replace('rgb', 'rgba').replace(')', ',.28)')); g.addColorStop(1, color.replace('rgb', 'rgba').replace(')', ',0)')); return g; };

    document.querySelectorAll('[data-spark]').forEach((c) => new Chart(c, {
        type: 'line', data: { labels: JSON.parse(c.dataset.spark).map((_, i) => i), datasets: [{ data: JSON.parse(c.dataset.spark), borderColor: c.dataset.color, borderWidth: 2, tension: .4, pointRadius: 0, fill: true, backgroundColor: (ctx) => { const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 40); g.addColorStop(0, alpha(c.dataset.color, .2)); g.addColorStop(1, alpha(c.dataset.color, 0)); return g; } }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { enabled: false } }, scales: { x: { display: false }, y: { display: false, beginAtZero: true } } },
    }));

    new Chart(document.getElementById('chart-leads'), {
        type: 'line',
        data: { labels: {!! json_encode($series['labels'], JSON_HEX_TAG) !!}, datasets: [
            { label: 'Leads', data: {!! json_encode($series['leads'], JSON_HEX_TAG) !!}, borderColor: brand, backgroundColor: (c) => fade(c, brand), fill: true, tension: .38, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5 },
            { label: 'Calls booked', data: {!! json_encode($series['calls'], JSON_HEX_TAG) !!}, borderColor: mint, backgroundColor: 'transparent', tension: .38, borderWidth: 2, borderDash: [5, 4], pointRadius: 0, pointHoverRadius: 5 },
        ] },
        options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'top', align: 'end' } },
            scales: { x: { grid: { display: false }, ticks: { maxTicksLimit: 8 } }, y: { beginAtZero: true, grid, border: { display: false }, ticks: { precision: 0, padding: 8 } } } },
    });

    const src = document.getElementById('chart-sources');
    if (src) new Chart(src, {
        type: 'doughnut',
        data: { labels: {!! json_encode($bySource->sortDesc()->keys()->map(fn ($k) => \App\Models\Lead::SOURCES[$k] ?? $k)->values(), JSON_HEX_TAG) !!}, datasets: [{ data: {!! json_encode($bySource->sortDesc()->values(), JSON_HEX_TAG) !!}, backgroundColor: {!! json_encode($srcColors, JSON_HEX_TAG) !!}, borderWidth: 3, borderColor: '#fff', hoverOffset: 6 }] },
        options: { cutout: '72%', plugins: { legend: { display: false } } },
    });

    new Chart(document.getElementById('chart-status'), {
        type: 'bar',
        data: { labels: {!! json_encode(array_values(\App\Models\Lead::STATUSES), JSON_HEX_TAG) !!}, datasets: [{ data: {!! json_encode(collect(array_keys(\App\Models\Lead::STATUSES))->map(fn ($k) => $byStatus[$k] ?? 0), JSON_HEX_TAG) !!}, backgroundColor: {!! json_encode(array_values($statusColors), JSON_HEX_TAG) !!}, borderRadius: 6, barThickness: 14 }] },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, grid, border: { display: false }, ticks: { precision: 0 } }, y: { grid: { display: false }, border: { display: false } } } },
    });

    new Chart(document.getElementById('chart-revenue'), {
        type: 'bar',
        data: { labels: {!! json_encode($revenue['labels'], JSON_HEX_TAG) !!}, datasets: [
            { label: 'Audits', data: {!! json_encode($revenue['audits'], JSON_HEX_TAG) !!}, backgroundColor: brand, borderRadius: 8, stack: 'r' },
            { label: 'Won deals', data: {!! json_encode($revenue['deals'], JSON_HEX_TAG) !!}, backgroundColor: mint, borderRadius: 8, stack: 'r' },
        ] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (c) => c.dataset.label + ': $' + c.parsed.y.toLocaleString() } } },
            scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, grid, border: { display: false }, ticks: { callback: (v) => '$' + Number(v).toLocaleString() } } } },
    });

    const camp = document.getElementById('chart-campaigns');
    if (camp) {
        const rows = {!! json_encode($campaigns->map(fn ($c) => ['t' => \Illuminate\Support\Str::limit($c->title, 22), 'l' => $c->leads_count, 'v' => $c->views])->values(), JSON_HEX_TAG) !!};
        new Chart(camp, {
            type: 'bar',
            data: { labels: rows.map((r) => r.t), datasets: [{ label: 'Leads', data: rows.map((r) => r.l), backgroundColor: rows.map((_, i) => i === 0 ? brand : 'rgba(61,90,254,.35)'), borderRadius: 6, barThickness: 14 }] },
            options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { afterLabel: (c) => { const r = rows[c.dataIndex]; return 'Views: ' + r.v + ' · Conversion: ' + (r.v ? (r.l / r.v * 100).toFixed(1) : 0) + '%'; } } } },
                scales: { x: { beginAtZero: true, grid, border: { display: false }, ticks: { precision: 0 } }, y: { grid: { display: false }, border: { display: false } } } },
        });
    }
})();
</script>
@endpush
