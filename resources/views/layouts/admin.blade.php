@use('App\Support\Icons')
@php
    $resources = config('admin_resources');
    $newLeads = \App\Models\Lead::where('status', 'new')->count();
    $attentionLeads = \App\Models\Lead::needsAttention()->count();
    $schema = \App\Support\Settings::schema();
    $seoGroups = ['seo', 'ai_seo', 'indexing'];
    $settingIcons = ['general' => 'palette', 'contact' => 'phone', 'mail' => 'mail', 'invoices' => 'file-text', 'home' => 'house', 'offer' => 'credit-card', 'booking' => 'calendar', 'chat_ai' => 'bot-message-square', 'alerts' => 'bell', 'marketing' => 'megaphone', 'footer' => 'layout-dashboard'];
    $groups = [
        'Overview' => [
            ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard'), 'layout-dashboard', null],
        ],
        'Sales' => [
            ['Leads', route('admin.leads.index'), request()->routeIs('admin.leads.index', 'admin.leads.show'), 'inbox', $newLeads ?: null],
            ['Pipeline', route('admin.leads.board'), request()->routeIs('admin.leads.board'), 'layout-dashboard', $attentionLeads ?: null],
            ['Chats', route('admin.chats.index'), request()->routeIs('admin.chats.*'), 'message-square-text', null],
            ['Audit orders', route('admin.audits.index'), request()->routeIs('admin.audits.*'), 'receipt', null],
            ['Invoices', route('admin.invoices.index'), request()->routeIs('admin.invoices.*'), 'file-text', null],
            ['Subscribers', route('admin.subscribers.index'), request()->routeIs('admin.subscribers.*'), 'mail', null],
        ],
        'Website' => collect($resources)->reject(fn ($r) => ($r['section'] ?? null) === 'seo')
            ->map(fn ($r, $k) => [$r['label'], route('admin.r.index', $k), request()->is('admin/r/'.$k, 'admin/r/'.$k.'/*'), $r['icon'], null])->values()->all(),
        'SEO' => [
            ['SEO health', route('admin.seo.health'), request()->routeIs('admin.seo.health'), 'gauge', null],
            ['Page meta', route('admin.seo.pages'), request()->routeIs('admin.seo.pages*'), 'file-search', null],
            ['Indexing', route('admin.seo.indexing'), request()->routeIs('admin.seo.indexing'), 'radar', null],
            ['Redirects', route('admin.r.index', 'redirects'), request()->is('admin/r/redirects*'), 'refresh-cw', null],
            ['Global SEO & schema', route('admin.settings.edit', 'seo'), request()->is('admin/settings/seo'), 'globe', null],
            ['AI & LLM visibility', route('admin.settings.edit', 'ai_seo'), request()->is('admin/settings/ai_seo'), 'sparkles', null],
        ],
        'Settings' => collect($schema)->except($seoGroups)
            ->map(fn ($g, $k) => [$g['label'], route('admin.settings.edit', $k), request()->is('admin/settings/'.$k) || (request()->is('admin/settings') && $k === 'general'), $settingIcons[$k] ?? 'settings', null])->values()->all(),
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · {{ $s['site_name'] }}</title>
    <link rel="preload" href="{{ asset('fonts/bricolage-grotesque.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/instrument-sans.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('css/admin-extra.css') }}?v=1">
    <style>:root{ {{ $s->cssVars() }} }</style>
    @stack('head')
</head>
<body class="bg-mist">
<div class="min-h-screen lg:flex">
    <aside id="admin-sidebar" class="ink fixed inset-y-0 left-0 z-40 hidden w-[264px] flex-col lg:flex">
        <div class="lanes pointer-events-none absolute inset-0 -z-10 opacity-40"></div>
        <div class="flex h-[68px] items-center border-b border-white/[0.07] px-5">@include('partials.logo', ['dark' => true])</div>
        <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5" aria-label="Admin">
            @foreach($groups as $title => $items)
                <div class="space-y-0.5">
                    <p class="admin-nav-title">{{ $title }}</p>
                    @foreach($items as [$label, $href, $active, $icon, $badge])
                        <a href="{{ $href }}" class="admin-nav {{ $active ? 'admin-nav-active' : '' }}" @if($active) aria-current="page" @endif>
                            {!! Icons::svg($icon) !!}<span class="flex-1 truncate">{{ $label }}</span>
                            @if($badge)<span class="rounded-full bg-brand px-2 py-0.5 text-[11px] font-bold text-white">{{ $badge }}</span>@endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="border-t border-white/[0.07] p-3">
            <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 rounded-xl p-2 hover:bg-white/5">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand font-semibold text-white">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <span class="min-w-0 flex-1"><span class="block truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</span><span class="block truncate text-xs text-white/50">{{ auth()->user()->email }}</span></span>
                {!! Icons::svg('settings', 'h-4 w-4 text-white/40') !!}
            </a>
        </div>
    </aside>

    <div class="flex min-h-screen min-w-0 flex-1 flex-col lg:pl-[264px]">
        <header class="sticky top-0 z-30 flex h-[68px] items-center justify-between gap-4 border-b border-line bg-white/85 px-4 backdrop-blur-xl sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" class="rounded-xl p-2 hover:bg-mist lg:hidden" onclick="var a=document.getElementById('admin-sidebar');a.classList.toggle('hidden');a.classList.toggle('flex')" aria-label="Menu">{!! Icons::svg('menu', 'h-6 w-6') !!}</button>
                <div class="min-w-0">
                    <h1 class="truncate font-display text-xl font-semibold">@yield('title', 'Dashboard')</h1>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <form action="{{ route('admin.leads.index') }}" class="relative hidden md:block">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted">{!! Icons::svg('search', 'h-4 w-4') !!}</span>
                    <input name="q" placeholder="Search leads" class="input input-sm w-56 rounded-full pl-9" aria-label="Search leads">
                </form>
                <a href="{{ route('admin.leads.index', ['status' => 'new']) }}" class="relative inline-flex h-10 w-10 items-center justify-center rounded-full text-muted hover:bg-mist hover:text-body" aria-label="New leads">
                    {!! Icons::svg('bell', 'h-5 w-5') !!}@if($newLeads)<span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white"></span>@endif
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn-secondary btn-sm">{!! Icons::svg('external-link', 'h-4 w-4') !!}<span class="hidden sm:inline">View site</span></a>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="inline-flex h-10 w-10 items-center justify-center rounded-full text-muted hover:bg-mist hover:text-body" aria-label="Log out" title="Log out">{!! Icons::svg('log-out', 'h-5 w-5') !!}</button></form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if(session('ok'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{!! Icons::svg('circle-check', 'h-5 w-5 shrink-0') !!}{{ session('ok') }}</div>
            @endif
            @if(session('err'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700" role="alert">{!! Icons::svg('triangle-alert', 'h-5 w-5 shrink-0') !!}{{ session('err') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 flex gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">{!! Icons::svg('triangle-alert', 'h-5 w-5 shrink-0') !!}<div>@foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach</div></div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
