@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'SEO health')

@section('content')
@php
    $ring = $score >= 85 ? 'rgb(var(--mint))' : ($score >= 60 ? '#f59e0b' : '#f43f5e');
    $done = collect($checks)->where(1, true)->count();
@endphp

<div class="grid gap-6 xl:grid-cols-[360px_1fr]">
    <div class="admin-card flex flex-col items-center text-center">
        <div class="relative h-44 w-44">
            <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90" aria-hidden="true">
                <circle cx="60" cy="60" r="52" fill="none" stroke="#EEF1F8" stroke-width="12"/>
                <circle cx="60" cy="60" r="52" fill="none" stroke="{{ $ring }}" stroke-width="12" stroke-linecap="round" stroke-dasharray="{{ 2 * M_PI * 52 }}" stroke-dashoffset="{{ 2 * M_PI * 52 * (1 - $score / 100) }}"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center"><span class="font-display text-5xl font-semibold">{{ $score }}</span><span class="text-sm text-muted">out of 100</span></div>
        </div>
        <p class="mt-4 font-semibold">On-page SEO score</p>
        <p class="mt-1 text-sm text-muted">Average across {{ $counts['urls'] }} indexable pages</p>
        <div class="mt-6 grid w-full grid-cols-3 gap-2 text-center">
            <div class="rounded-2xl bg-mist p-3"><p class="font-display text-xl font-semibold">{{ $counts['urls'] }}</p><p class="text-xs text-muted">In sitemap</p></div>
            <div class="rounded-2xl bg-mist p-3"><p class="font-display text-xl font-semibold">{{ $counts['issues'] }}</p><p class="text-xs text-muted">Issues</p></div>
            <div class="rounded-2xl bg-mist p-3"><p class="font-display text-xl font-semibold">{{ $counts['noindex'] }}</p><p class="text-xs text-muted">Noindex</p></div>
        </div>
        <div class="mt-5 flex w-full flex-col gap-2">
            <a href="{{ route('sitemap') }}" target="_blank" class="btn-secondary btn-sm">{!! Icons::svg('network', 'h-4 w-4') !!}View sitemap.xml</a>
            <a href="{{ route('admin.seo.indexing') }}" class="btn-primary btn-sm">{!! Icons::svg('radar', 'h-4 w-4') !!}Submit to search engines</a>
        </div>
    </div>

    <div class="admin-card">
        <div class="flex items-center justify-between">
            <h2 class="flex items-center gap-2 font-semibold">{!! Icons::svg('list-checks', 'h-5 w-5 text-brand') !!}Site setup checklist</h2>
            <span class="text-sm text-muted">{{ $done }} of {{ count($checks) }} done</span>
        </div>
        <div class="mt-3 h-2 overflow-hidden rounded-full bg-mist"><div class="h-full rounded-full bg-mint" style="width: {{ $done / max(1, count($checks)) * 100 }}%"></div></div>
        <ul class="mt-5 grid gap-2 md:grid-cols-2">
            @foreach($checks as [$label, $ok, $link])
                <li>
                    <a href="{{ $link }}" class="flex items-center gap-3 rounded-xl border border-line px-3.5 py-3 text-sm transition hover:border-brand/40">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $ok ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">{!! Icons::svg($ok ? 'check' : 'triangle-alert', 'h-4 w-4', 2.25) !!}</span>
                        <span class="flex-1">{{ $label }}</span>
                        @unless($ok){!! Icons::svg('chevron-right', 'h-4 w-4 text-muted') !!}@endunless
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="mt-5 flex flex-wrap gap-2 border-t border-line pt-5 text-sm">
            @foreach([['/robots.txt', 'bot'], ['/sitemap.xml', 'network'], ['/llms.txt', 'sparkles'], ['/llms-full.txt', 'file-text'], ['/feed.xml', 'newspaper']] as [$path, $ic])
                <a href="{{ url($path) }}" target="_blank" class="tag hover:border-brand hover:text-brand">{!! Icons::svg($ic, 'h-3.5 w-3.5') !!}{{ $path }}</a>
            @endforeach
        </div>
    </div>
</div>

<div class="admin-card mt-6 overflow-x-auto p-0">
    <div class="flex flex-wrap items-center justify-between gap-3 p-5">
        <h2 class="flex items-center gap-2 font-semibold">{!! Icons::svg('file-search', 'h-5 w-5 text-brand') !!}Every page, scored</h2>
        <div class="flex gap-2 text-sm">
            <a href="{{ route('admin.seo.health') }}" class="filter-pill {{ request('sort', 'score') === 'score' ? 'filter-pill-active' : '' }}">Worst first</a>
            <a href="{{ route('admin.seo.health', ['sort' => 'type']) }}" class="filter-pill {{ request('sort') === 'type' ? 'filter-pill-active' : '' }}">By type</a>
        </div>
    </div>
    <table class="admin-table">
        <thead><tr><th>Score</th><th>Page</th><th>Title Google sees</th><th>Issues</th><th></th></tr></thead>
        <tbody>
        @foreach($entries as $e)
            <tr>
                <td><span class="status {{ $e['score'] >= 85 ? 'status-good' : ($e['score'] >= 60 ? 'status-warn' : 'status-bad') }}">{{ $e['score'] }}</span></td>
                <td class="min-w-[12rem]"><p class="font-semibold">{{ $e['title'] }}</p><p class="text-xs text-muted">{{ $e['type'] }} <a href="{{ $e['url'] }}" target="_blank" class="text-brand">{{ \Illuminate\Support\Str::after($e['url'], url('/')) ?: '/' }}</a></p></td>
                <td class="max-w-xs"><p class="line-clamp-1 text-[#1a0dab]">{{ $e['seo_title'] }}</p><p class="line-clamp-1 text-xs text-muted">{{ $e['seo_desc'] ?: 'No description' }}</p></td>
                <td class="min-w-[16rem]">
                    @forelse($e['issues'] as [$lvl, $msg])
                        <p class="mb-1 flex items-start gap-1.5 text-xs {{ ['bad' => 'text-rose-600', 'warn' => 'text-amber-700', 'info' => 'text-muted'][$lvl] }}">{!! Icons::svg(['bad' => 'circle-help', 'warn' => 'triangle-alert', 'info' => 'info'][$lvl], 'mt-px h-3.5 w-3.5 shrink-0') !!}{{ $msg }}</p>
                    @empty
                        <p class="flex items-center gap-1.5 text-xs text-emerald-700">{!! Icons::svg('circle-check', 'h-3.5 w-3.5') !!}All good</p>
                    @endforelse
                </td>
                <td class="text-right"><a href="{{ $e['edit'] }}" class="btn-secondary btn-sm">{!! Icons::svg('pencil', 'h-3.5 w-3.5') !!}Fix</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
