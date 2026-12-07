@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Indexing')

@section('content')
@php
    $key = $values['indexnow_key'] ?? null;
    $google = !empty($values['google_service_account']);
    $blockedAll = (bool) (int) ($values['robots_noindex'] ?? 0);
@endphp

@if($blockedAll)
    <div class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
        {!! Icons::svg('eye-off', 'h-5 w-5 shrink-0') !!}
        <p class="flex-1">The whole site is set to <strong>noindex</strong>, so search engines are told not to index it.</p>
        <a href="{{ route('admin.settings.edit', 'seo') }}" class="btn-secondary btn-sm">Change</a>
    </div>
@endif

<div class="grid gap-6 xl:grid-cols-3">
    {{-- IndexNow --}}
    <div class="admin-card flex flex-col">
        <div class="flex items-center gap-3"><span class="kpi-icon bg-sky-50 text-sky-600">{!! Icons::svg('zap', 'h-5 w-5') !!}</span><div><h2 class="font-semibold">IndexNow</h2><p class="text-xs text-muted">Bing, Yandex, Seznam, Naver</p></div></div>
        <p class="mt-4 text-sm leading-6 text-muted">Tells participating search engines about new or changed pages within minutes.</p>
        @if($key)
            <p class="mt-4 flex items-center gap-2 rounded-xl bg-mist px-3 py-2 text-xs">{!! Icons::svg('key', 'h-3.5 w-3.5 text-brand') !!}<a href="{{ url('/'.$key.'.txt') }}" target="_blank" class="truncate font-mono text-brand">/{{ $key }}.txt</a></p>
            <form method="POST" action="{{ route('admin.seo.indexing.submit') }}" class="mt-auto pt-5">@csrf<input type="hidden" name="engine" value="indexnow">
                <button class="btn-primary w-full">{!! Icons::svg('send', 'h-4 w-4') !!}Submit all {{ count($urls) }} URLs</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.seo.indexing.key') }}" class="mt-auto pt-5">@csrf<button class="btn-primary w-full">{!! Icons::svg('key', 'h-4 w-4') !!}Generate key</button></form>
        @endif
    </div>

    {{-- Google sitemap --}}
    <div class="admin-card flex flex-col">
        <div class="flex items-center gap-3"><span class="kpi-icon bg-emerald-50 text-emerald-600">{!! Icons::svg('network', 'h-5 w-5') !!}</span><div><h2 class="font-semibold">Google Search Console</h2><p class="text-xs text-muted">Submit sitemap.xml</p></div></div>
        <p class="mt-4 text-sm leading-6 text-muted">Sends your sitemap to Search Console so Google discovers every page. Needs the service-account key below.</p>
        <form method="POST" action="{{ route('admin.seo.indexing.submit') }}" class="mt-auto pt-5">@csrf<input type="hidden" name="engine" value="google-sitemap">
            <button class="btn-primary w-full" @disabled(!$google)>{!! Icons::svg('upload', 'h-4 w-4') !!}Submit sitemap to Google</button>
        </form>
    </div>

    {{-- Google Indexing API --}}
    <div class="admin-card flex flex-col">
        <div class="flex items-center gap-3"><span class="kpi-icon bg-violet-50 text-violet-600">{!! Icons::svg('radar', 'h-5 w-5') !!}</span><div><h2 class="font-semibold">Google Indexing API</h2><p class="text-xs text-muted">Request a crawl per URL</p></div></div>
        <p class="mt-4 text-sm leading-6 text-muted">Asks Google to recrawl specific URLs (about 200 per day). Google officially supports this for job and live-event pages, so treat it as a nudge; the sitemap is the main route.</p>
        <form method="POST" action="{{ route('admin.seo.indexing.submit') }}" class="mt-auto space-y-3 pt-5">@csrf<input type="hidden" name="engine" value="google-urls">
            <textarea name="urls" rows="3" class="input input-sm font-mono text-xs" placeholder="One URL per line. Empty = all pages (first 100)"></textarea>
            <button class="btn-secondary w-full" @disabled(!$google)>{!! Icons::svg('send', 'h-4 w-4') !!}Request indexing</button>
        </form>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[1fr_1.1fr]">
    <form method="POST" action="{{ route('admin.settings.update', 'indexing') }}" class="admin-card space-y-5">
        @csrf
        <input type="hidden" name="_back" value="{{ route('admin.seo.indexing', [], false) }}">
        <h2 class="flex items-center gap-2 font-semibold">{!! Icons::svg('settings', 'h-5 w-5 text-brand') !!}Connections</h2>
        @foreach($schema['fields'] as $k => $f)
            @include('admin.partials.field', ['name' => $k, 'f' => $f, 'value' => $values[$k] ?? null, 'full' => true])
        @endforeach
        <details class="rounded-2xl bg-mist p-4 text-sm leading-6">
            <summary class="flex cursor-pointer items-center gap-2 font-semibold">{!! Icons::svg('circle-help', 'h-4 w-4 text-brand') !!}How to connect Google (5 minutes)</summary>
            <ol class="mt-3 list-decimal space-y-1.5 pl-5 text-muted">
                <li>Verify your domain in Google Search Console (paste the code in Global SEO).</li>
                <li>In Google Cloud Console create a project and enable <em>Google Search Console API</em> and <em>Web Search Indexing API</em>.</li>
                <li>Create a service account, then Keys → Add key → JSON, and download it.</li>
                <li>In Search Console → Settings → Users and permissions, add the service-account email as <strong>Owner</strong>.</li>
                <li>Paste the JSON file contents above and the property (e.g. <code>sc-domain:yourdomain.com</code>), then save.</li>
            </ol>
        </details>
        <button class="btn-primary">{!! Icons::svg('save', 'h-4 w-4') !!}Save connections</button>
    </form>

    <div class="admin-card overflow-x-auto p-0">
        <h2 class="flex items-center gap-2 p-5 font-semibold">{!! Icons::svg('clock', 'h-5 w-5 text-brand') !!}Submission history</h2>
        <table class="admin-table">
            <thead><tr><th>When</th><th>Engine</th><th>URLs</th><th>Result</th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $log->created_at->diffForHumans() }}</td>
                    <td class="whitespace-nowrap">{{ $log->engine }} <span class="text-xs text-muted">{{ $log->action }}</span></td>
                    <td>{{ $log->urls_count }}</td>
                    <td><span class="status {{ $log->success ? 'status-good' : 'status-bad' }}">{{ $log->success ? 'OK' : 'Failed' }}</span><p class="mt-1 max-w-xs text-xs text-muted">{{ $log->message }}</p></td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-12 text-center text-muted">{!! Icons::svg('radar', 'mx-auto h-8 w-8 text-line') !!}<p class="mt-3">Nothing submitted yet.</p></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="admin-card mt-6">
    <h2 class="flex items-center gap-2 font-semibold">{!! Icons::svg('network', 'h-5 w-5 text-brand') !!}URLs in your sitemap <span class="text-sm font-normal text-muted">({{ count($urls) }})</span></h2>
    <ul class="mt-4 grid gap-1 text-sm sm:grid-cols-2">
        @foreach($urls as $u)<li class="truncate"><a href="{{ $u }}" target="_blank" class="text-muted hover:text-brand">{{ \Illuminate\Support\Str::after($u, url('/')) ?: '/' }}</a></li>@endforeach
    </ul>
</div>
@endsection
