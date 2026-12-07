@extends('layouts.site')
@use('App\Support\Icons')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v=4">
    <noscript><style>.hx-thread [data-msg]{display:block}.hx-events li{opacity:1}</style></noscript>
@endpush

@section('content')
@php
    $stats = collect([1, 2, 3, 4])->map(fn ($i) => ['value' => $s['stat_'.$i.'_value'], 'label' => $s['stat_'.$i.'_label']])->filter(fn ($x) => $x['value']);
    $tasks = collect($s->lines('planner_tasks'))->map(function ($l) {
        [$label, $icon] = array_pad(array_map('trim', explode('|', $l, 2)), 2, '');
        return ['label' => $label, 'icon' => $icon ?: 'sparkles'];
    })->filter(fn ($t) => $t['label'])->values();
    $tools = collect($s->lines('tools_list'))->filter()->values();
    $chat = collect($s->lines('hero_chat'))->map(function ($l) {
        [$who, $text] = array_pad(explode('|', $l, 2), 2, '');
        return ['who' => trim($who) === 'user' ? 'user' : 'bot', 'text' => trim($text)];
    })->filter(fn ($m) => $m['text'])->values();
    $events = collect($s->lines('demo_events'))->map(function ($l) {
        [$label, $icon] = array_pad(array_map('trim', explode('|', $l, 2)), 2, '');
        return ['label' => $label, 'icon' => $icon ?: 'check'];
    })->filter(fn ($e) => $e['label'])->values();
    $outcomes = collect($s->lines('outcomes'))->map(fn ($l) => array_pad(array_map('trim', explode('|', $l, 3)), 3, ''))->filter(fn ($o) => $o[0] && $o[2])->values();
    $trustIcons = ['badge-check', 'code', 'shield-check', 'user-check', 'timer', 'lock'];
    $featured = $services->first();
    $rest = $services->slice(1);
    $hourly = max(1, (int) ($s['planner_hourly'] ?: 30));
    $share = min(100, max(5, (int) ($s['planner_share'] ?: 60)));
@endphp

{{-- ================= HERO: promise + automation planner (lead capture) ================= --}}
<section class="ink hx-hero">
    <div class="lanes pointer-events-none absolute inset-0 -z-10 hidden lg:block"></div>
    <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
    <div class="hx-orb" aria-hidden="true"></div>

    <div class="mx-auto grid max-w-[1240px] gap-12 px-5 pb-20 pt-12 lg:grid-cols-[1.02fr_0.98fr] lg:gap-14 lg:px-8 lg:pb-24 lg:pt-16">
        <div class="flex flex-col justify-center">
            @if($s['hero_badge'])
                <p class="inline-flex w-fit items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-[13.5px] text-white/80">
                    <span class="h-2 w-2 animate-pulse-dot rounded-full bg-mint"></span>{{ $s['hero_badge'] }}
                </p>
            @endif
            <h1 class="t-display mt-7">
                <span class="block">{{ $s['hero_title'] }}</span>
                <span class="hx-grad block">{{ $s['hero_highlight'] }}</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-white/70">{{ $s['hero_subtitle'] }}</p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ url($s['cta_primary_url']) }}" class="btn-primary btn-lg">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}{{ $s['cta_primary_text'] }}</a>
                @if($s->whatsappUrl())
                    <a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="btn-ghost-dark btn-lg">{!! Icons::svg('brand-whatsapp', 'h-5 w-5 text-mint') !!}Chat on WhatsApp</a>
                @elseif($s['cta_secondary_text'] && $s->visible($s['cta_secondary_url']))
                    <a href="{{ url($s['cta_secondary_url']) }}" class="btn-ghost-dark btn-lg">{!! Icons::svg('clipboard-check', 'h-5 w-5') !!}{{ $s['cta_secondary_text'] }}</a>
                @endif
            </div>

            @if($s->lines('trust_points'))
                <ul class="hx-trust mt-9">
                    @foreach($s->lines('trust_points') as $tp)
                        <li>{!! Icons::svg($trustIcons[$loop->index] ?? 'check', 'h-[18px] w-[18px] shrink-0 text-mint') !!}<span>{{ $tp }}</span></li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Planner --}}
        <div class="relative">
            <div class="hx-planner" id="planner" data-planner data-hourly="{{ $hourly }}" data-share="{{ $share }}">
                <div class="hx-planner-head">
                    <span class="hx-planner-icon">{!! Icons::svg('sparkles', 'h-5 w-5') !!}</span>
                    <div>
                        <h2 class="font-display text-[1.35rem] font-semibold leading-tight text-body">{{ $s['planner_title'] }}</h2>
                        <p class="mt-1 text-[14.5px] leading-6 text-muted">{{ $s['planner_subtitle'] }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('leads.store') }}" class="mt-5" data-planner-form>
                    @csrf
                    <input type="hidden" name="source" value="planner">
                    <input type="hidden" name="service_interest" value="" data-p-interest>
                    <input type="hidden" name="message" value="" data-p-message>
                    <input type="hidden" name="timezone" value="" data-tz>
                    <div class="hidden" aria-hidden="true"><input type="text" name="company_site" tabindex="-1" autocomplete="off"></div>

                    <label for="p-task" class="hx-label">1. Pick the work</label>
                    <div class="hx-select-wrap">
                        <span class="hx-select-icon" aria-hidden="true">{!! Icons::svg('layers', 'h-4 w-4') !!}</span>
                        <select id="p-task" class="hx-select" required data-p-task>
                            <option value="" disabled selected>Choose what you want to automate</option>
                            @foreach($tasks as $t)
                                <option value="{{ $t['label'] }}">{{ $t['label'] }}</option>
                            @endforeach
                            <option value="__other">Something else</option>
                        </select>
                        <span class="hx-select-chev" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m6 9 6 6 6-6"/></svg></span>
                    </div>
                    <input type="text" maxlength="120" placeholder="What would you like to automate?" class="input mt-2.5" aria-label="What would you like to automate?" data-p-other style="display:none">

                    <div class="mt-5">
                        <label for="p-hours" class="hx-label flex items-center justify-between">2. Hours your team spends on it each week <output class="hx-hours" data-p-hours-out>15 h</output></label>
                        <input id="p-hours" type="range" min="2" max="80" step="1" value="15" class="hx-range" data-p-hours>
                    </div>

                    <div class="hx-estimate" aria-live="polite">
                        <div><p class="hx-est-num" data-p-time>39 h</p><p class="hx-est-lbl">back each month</p></div>
                        <div><p class="hx-est-num" data-p-money>$1,170</p><p class="hx-est-lbl">of team time a month</p></div>
                        <p class="hx-est-note">Rough estimate: assumes about {{ $share }}% of the work can be automated at ${{ $hourly }}/hour. Your plan gives the real number.</p>
                    </div>

                    <p class="hx-label mt-5">3. Where should we send your plan?</p>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <input type="text" name="name" required autocomplete="name" placeholder="Your name" class="input" aria-label="Your name">
                        <input type="email" name="email" required autocomplete="email" placeholder="Work email" class="input" aria-label="Work email">
                        <input type="text" name="company" autocomplete="organization" placeholder="Company or website (optional)" class="input sm:col-span-2" aria-label="Company or website">
                    </div>
                    <button class="btn-primary btn-lg mt-4 w-full">{!! Icons::svg('send', 'h-5 w-5') !!}{{ $s['planner_button'] }}</button>
                    <p class="mt-3 flex items-center justify-center gap-1.5 text-center text-[13px] text-muted">{!! Icons::svg('lock', 'h-3.5 w-3.5') !!}{{ $s['planner_note'] }}</p>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- ================= TOOLS STRIP ================= --}}
@if($tools->count())
    <section class="hx-tools" aria-label="{{ $s['tools_title'] }}">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-4 px-5 py-7 lg:flex-row lg:items-center lg:gap-10 lg:px-8">
            <p class="shrink-0 text-[14px] font-semibold text-muted">{{ $s['tools_title'] }}</p>
            <div class="hx-marquee">
                <ul class="hx-marquee-track">
                    @foreach([1, 2] as $copy)
                        @foreach($tools as $tool)
                            <li @if($copy === 2) aria-hidden="true" @endif>
                                @if($mark = \App\Support\BrandIcons::svg($tool, 'hx-brand'))
                                    {!! $mark !!}
                                @else
                                    <span class="hx-brand-mono" aria-hidden="true">{{ mb_strtoupper(mb_substr($tool, 0, 1)) }}</span>
                                @endif
                                <span>{{ $tool }}</span>
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endif

{{-- ================= STATS (only real numbers, set in admin) ================= --}}
@if($stats->count())
    <section class="border-b border-line bg-white">
        <dl class="mx-auto grid max-w-[1240px] grid-cols-2 divide-line px-5 lg:grid-cols-{{ $stats->count() }} lg:divide-x lg:px-8">
            @foreach($stats as $st)
                <div class="px-2 py-9 lg:px-8">
                    <dt class="text-[15px] text-muted">{{ $st['label'] }}</dt>
                    <dd class="mt-1 font-display text-4xl font-semibold tracking-tight">{{ $st['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
@endif

{{-- ================= AGENT DEMO ================= --}}
@if($chat->count())
    <section class="hx-demo">
        <div class="mx-auto grid max-w-[1240px] items-center gap-14 px-5 py-24 lg:grid-cols-[0.95fr_1.05fr] lg:px-8 lg:py-28">
            <div>
                <p class="kicker">{!! Icons::svg('bot', 'h-4 w-4') !!}{{ $s['demo_eyebrow'] }}</p>
                <h2 class="t-h2 mt-3">{{ $s['demo_title'] }}</h2>
                <p class="mt-5 max-w-lg text-[17px] leading-8 text-muted">{{ $s['demo_subtitle'] }}</p>
                @if($events->count())
                    <ol class="hx-events mt-9" data-demo-events>
                        @foreach($events as $e)
                            <li data-event="{{ $loop->index }}">
                                <span class="hx-event-icon">{!! Icons::svg($e['icon'], 'h-[18px] w-[18px]') !!}</span>
                                <span class="flex-1">{{ $e['label'] }}</span>
                                <span class="hx-event-done">{!! Icons::svg('check', 'h-3.5 w-3.5', 3) !!}</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
                <a href="{{ url($s['cta_primary_url']) }}" class="btn-primary btn-lg mt-9">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}Get an agent like this</a>
            </div>

            <div class="hx-phone-wrap">
                <div class="hx-phone" data-demo-chat>
                    <div class="hx-phone-top">
                        <span class="hx-avatar">{!! Icons::svg('bot', 'h-5 w-5') !!}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[15px] font-semibold text-white">{{ $s['hero_chat_title'] ?: 'AI assistant' }}</p>
                            <p class="flex items-center gap-1.5 text-[12.5px] text-white/60"><span class="h-1.5 w-1.5 rounded-full bg-mint"></span>Online, replies instantly</p>
                        </div>
                        <span class="hx-demo-tag">Example</span>
                    </div>
                    <div class="hx-thread" data-thread aria-live="off">
                        @foreach($chat as $m)
                            <div class="hx-msg hx-msg-{{ $m['who'] }}" data-msg>{{ $m['text'] }}</div>
                        @endforeach
                        <div class="hx-typing" data-typing aria-hidden="true"><i></i><i></i><i></i></div>
                    </div>
                    <div class="hx-phone-input" aria-hidden="true"><span>Type a message…</span>{!! Icons::svg('send', 'h-4 w-4') !!}</div>
                </div>
            </div>
        </div>
    </section>
@endif

@include('partials.compare')

{{-- ================= BEFORE / AFTER ================= --}}
@if($outcomes->count() && ! count($s->lines('compare_tasks')))
    <section class="mx-auto max-w-[1240px] px-5 py-24 lg:px-8 lg:py-28">
        <div class="max-w-2xl">
            <p class="kicker">{!! Icons::svg('trending-up', 'h-4 w-4') !!}{{ $s['outcomes_eyebrow'] }}</p>
            <h2 class="t-h2 mt-3">{{ $s['outcomes_title'] }}</h2>
        </div>
        <div class="hx-ba-head mt-12" aria-hidden="true"><span></span><span>Today</span><span>With an AI agent</span></div>
        <div class="hx-ba">
            @foreach($outcomes as [$area, $before, $after])
                <div class="hx-ba-row">
                    <p class="hx-ba-area">{{ $area }}</p>
                    <div class="hx-ba-before"><span class="sr-only">Today: </span>{!! Icons::svg('clock', 'h-4 w-4 shrink-0') !!}<span>{{ $before }}</span></div>
                    <div class="hx-ba-after"><span class="sr-only">With an AI agent: </span>{!! Icons::svg('zap', 'h-4 w-4 shrink-0') !!}<span>{{ $after }}</span></div>
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- ================= SERVICES (bento) ================= --}}
@if($services->count())
    <section class="bg-mist py-24 lg:py-32">
        <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                @include('partials.section-head', ['kicker' => $s['services_eyebrow'], 'icon' => 'layers', 'title' => $s['services_title'], 'subtitle' => $s['services_subtitle']])
                <a href="{{ route('services') }}" class="link-arrow shrink-0">All services{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</a>
            </div>

            <div class="mt-14 grid gap-5 lg:grid-cols-12">
                @if($featured)
                    <a href="{{ route('services.show', $featured->slug) }}" class="ink group rounded-[28px] p-8 transition hover:shadow-lift lg:col-span-7 lg:row-span-2 lg:p-10">
                        <div class="lanes pointer-events-none absolute inset-0 -z-10 opacity-70"></div>
                        <div class="glow-a pointer-events-none absolute inset-0 -z-10 opacity-70"></div>
                        <div class="flex h-full flex-col">
                            <div class="flex items-center justify-between">
                                <span class="icon-chip-dark h-14 w-14 rounded-[18px]">{!! Icons::svg($featured->icon, 'h-7 w-7') !!}</span>
                                @if($featured->eyebrow)<span class="tag-dark">{{ $featured->eyebrow }}</span>@endif
                            </div>
                            <h3 class="mt-10 font-display text-3xl font-semibold leading-tight lg:text-[2.4rem]">{{ $featured->title }}</h3>
                            <p class="mt-4 max-w-lg text-[17px] leading-8 text-white/70">{{ $featured->summary }}</p>
                            @if($featured->features)
                                <ul class="mt-8 grid gap-3 text-[15px] text-white/85 sm:grid-cols-2">
                                    @foreach(array_slice($featured->features, 0, 6) as $f)
                                        <li class="flex gap-2.5">{!! Icons::svg('check', 'mt-1 h-4 w-4 shrink-0 text-mint', 2.5) !!}{{ $f }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <div class="mt-auto flex flex-wrap items-center gap-3 pt-10">
                                @if($featured->price_from)<span class="tag-dark">{!! Icons::svg('dollar-sign', 'h-3.5 w-3.5') !!}{{ $featured->price_from }}</span>@endif
                                @if($featured->timeline)<span class="tag-dark">{!! Icons::svg('timer', 'h-3.5 w-3.5') !!}{{ $featured->timeline }}</span>@endif
                                <span class="ml-auto inline-flex h-11 w-11 items-center justify-center rounded-full bg-white text-ink transition group-hover:bg-brand group-hover:text-white">{!! Icons::svg('arrow-up-right', 'h-5 w-5') !!}</span>
                            </div>
                        </div>
                    </a>
                @endif
                @foreach($rest as $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="tile group flex flex-col p-7 {{ $loop->index < 2 ? 'lg:col-span-5' : 'lg:col-span-4' }}">
                        <div class="flex items-start justify-between gap-4">
                            <span class="icon-chip">{!! Icons::svg($service->icon, 'h-5 w-5') !!}</span>
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-muted transition group-hover:border-brand group-hover:bg-brand group-hover:text-white">{!! Icons::svg('arrow-up-right', 'h-4 w-4') !!}</span>
                        </div>
                        <h3 class="t-h3 mt-6">{{ $service->title }}</h3>
                        <p class="mt-2.5 text-[15.5px] leading-7 text-muted">{{ $service->summary }}</p>
                        <div class="mt-auto flex flex-wrap gap-2 pt-6">
                            @if($service->price_from)<span class="chip-stat">{!! Icons::svg('dollar-sign', 'h-3.5 w-3.5 text-brand') !!}{{ $service->price_from }}</span>@endif
                            @if($service->timeline)<span class="chip-stat">{!! Icons::svg('timer', 'h-3.5 w-3.5 text-brand') !!}{{ $service->timeline }}</span>@endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- ================= PROCESS ================= --}}
@if($steps->count())
    <section class="mx-auto max-w-[1240px] px-5 py-24 lg:px-8 lg:py-32">
        @include('partials.section-head', ['kicker' => $s['steps_eyebrow'], 'icon' => 'route', 'title' => $s['steps_title'], 'subtitle' => $s['steps_subtitle']])
        <ol class="hx-steps mt-14">
            @foreach($steps as $step)
                <li class="hx-step">
                    <span class="hx-step-no {{ $loop->last ? 'is-last' : '' }}">{{ $loop->iteration }}</span>
                    <h3 class="t-h3 mt-6">{{ $step->title }}</h3>
                    <p class="mt-3 text-[15.5px] leading-7 text-muted">{{ $step->body }}</p>
                </li>
            @endforeach
        </ol>
    </section>
@endif

{{-- ================= INDUSTRIES (cards) ================= --}}
@if($industries->count())
    <section class="ink py-24 lg:py-28">
        <div class="glow-a pointer-events-none absolute inset-0 -z-10 opacity-60"></div>
        <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <p class="kicker-dark">{!! Icons::svg('building-2', 'h-4 w-4 text-mint') !!}{{ $s['industries_eyebrow'] }}</p>
                    <h2 class="t-h2 mt-3 text-white">{{ $s['industries_title'] }}</h2>
                </div>
                <a href="{{ route('industries') }}" class="btn-ghost-dark shrink-0">See every industry{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</a>
            </div>
            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($industries as $ind)
                    <a href="{{ route('industries.show', $ind->slug) }}" class="hx-ind group">
                        <div class="flex items-center justify-between">
                            <span class="hx-ind-icon">{!! Icons::svg($ind->icon, 'h-5 w-5') !!}</span>
                            {!! Icons::svg('arrow-up-right', 'h-5 w-5 text-white/35 transition group-hover:text-mint') !!}
                        </div>
                        <h3 class="mt-6 text-lg font-semibold text-white">{{ $ind->title }}</h3>
                        <p class="mt-2 line-clamp-3 text-[15px] leading-7 text-white/60">{{ $ind->summary }}</p>
                        @if($ind->tags)<div class="mt-5 flex flex-wrap gap-1.5">@foreach(array_slice($ind->tags, 0, 3) as $t)<span class="tag-dark">{{ $t }}</span>@endforeach</div>@endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- ================= WORK ================= --}}
@if($projects->count())
    <section class="bg-mist py-24 lg:py-32">
        <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                @include('partials.section-head', ['kicker' => $s['portfolio_eyebrow'], 'icon' => 'briefcase', 'title' => $s['portfolio_title']])
                <a href="{{ route('portfolio') }}" class="btn-secondary shrink-0">{!! Icons::svg('layout-dashboard', 'h-4 w-4') !!}View all work</a>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach($projects as $project)
                    @include('partials.project-card', ['project' => $project, 'big' => $loop->first])
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- ================= AUDIT OFFER ================= --}}
@if($s->bool('audit_enabled'))
    <section class="mx-auto max-w-[1240px] px-5 py-24 lg:px-8 lg:py-32">
        <div class="panel grid overflow-hidden lg:grid-cols-[1.3fr_1fr]">
            <div class="p-8 lg:p-12">
                <p class="kicker">{!! Icons::svg('scan-search', 'h-4 w-4') !!}Not sure where to start?</p>
                <h2 class="t-h2 mt-3">{{ $s['audit_title'] }}: a written plan in {{ $s['audit_days'] }} business days.</h2>
                <ul class="mt-8 space-y-4">
                    @foreach($s->lines('audit_deliverables') as $d)
                        <li class="flex gap-3 text-[16px]">{!! Icons::svg('file-check', 'mt-0.5 h-5 w-5 shrink-0 text-brand') !!}{{ $d }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="ink flex flex-col justify-center p-8 lg:p-12">
                <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
                <p class="text-[15px] text-white/60">Fixed fee, paid once</p>
                <p class="mt-2 font-display text-6xl font-semibold tracking-tight">{{ $s->money($s['audit_price']) }}</p>
                <p class="mt-4 flex gap-2 text-[15px] leading-7 text-white/70">{!! Icons::svg('piggy-bank', 'mt-1 h-4 w-4 shrink-0 text-mint') !!}{{ $s['audit_credit_note'] }}</p>
                <a href="{{ route('audit') }}" class="btn-white btn-lg mt-8">{!! Icons::svg('clipboard-check', 'h-5 w-5 text-brand') !!}Start the audit</a>
            </div>
        </div>
    </section>
@endif

{{-- ================= TESTIMONIALS (only when real ones exist) ================= --}}
@if($testimonials->count())
    <section class="border-y border-line bg-white py-24 lg:py-28" data-quotes>
        <div class="mx-auto max-w-4xl px-5 text-center">
            {!! Icons::svg('quote', 'mx-auto h-10 w-10 text-brand/30') !!}
            @foreach($testimonials as $t)
                <figure class="{{ $loop->first ? '' : 'hidden' }}" data-quote="{{ $loop->index }}">
                    <blockquote class="mt-6 font-display text-2xl font-medium leading-snug sm:text-[2rem]">“{{ $t->quote }}”</blockquote>
                    <figcaption class="mt-8 flex items-center justify-center gap-3">
                        @if($t->photo)<img src="{{ \App\Support\Media::url($t->photo) }}" alt="{{ $t->name }}" class="h-12 w-12 rounded-full object-cover">@else<span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand/10 font-semibold text-brand">{{ mb_substr($t->name, 0, 1) }}</span>@endif
                        <span class="text-left"><span class="block font-semibold">{{ $t->name }}</span><span class="block text-sm text-muted">{{ collect([$t->role, $t->company])->filter()->implode(', ') }}</span></span>
                        <span class="ml-3 flex text-amber-400">@for($i = 0; $i < (int) $t->rating; $i++){!! Icons::svg('star', 'h-4 w-4 fill-current') !!}@endfor</span>
                    </figcaption>
                </figure>
            @endforeach
            @if($testimonials->count() > 1)
                <div class="mt-10 flex justify-center gap-2">
                    @foreach($testimonials as $t)<button type="button" class="h-2.5 rounded-full transition-all {{ $loop->first ? 'w-8 bg-brand' : 'w-2.5 bg-line' }}" data-quote-dot="{{ $loop->index }}" aria-label="Show testimonial {{ $loop->iteration }}"></button>@endforeach
                </div>
            @endif
        </div>
    </section>
@endif

{{-- ================= FAQ ================= --}}
@if($faqs->count())
    <section class="mx-auto grid max-w-[1240px] gap-12 px-5 py-24 lg:grid-cols-[0.8fr_1.2fr] lg:px-8 lg:py-32">
        <div class="lg:sticky lg:top-28 lg:self-start">
            @include('partials.section-head', ['kicker' => 'Questions', 'icon' => 'circle-help', 'title' => $s['faq_title']])
            <p class="mt-6 text-[15px] text-muted">Still unsure? <a href="{{ route('contact') }}" class="font-semibold text-brand">Ask us directly</a>.</p>
        </div>
        @include('partials.faq', ['faqs' => $faqs])
    </section>
@endif

{{-- ================= BLOG ================= --}}
@if($posts->count())
    <section class="mx-auto max-w-[1240px] px-5 lg:px-8">
        <div class="flex items-end justify-between gap-6">
            @include('partials.section-head', ['kicker' => 'From the blog', 'icon' => 'newspaper', 'title' => 'Notes on AI, automation and growth'])
            <a href="{{ route('blog') }}" class="link-arrow hidden shrink-0 sm:inline-flex">All articles{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</a>
        </div>
        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="tile group flex flex-col">
                    <p class="flex items-center gap-2 text-sm text-muted">{!! Icons::svg('calendar', 'h-4 w-4') !!}{{ optional($post->published_at)->format('M j, Y') }}</p>
                    <h3 class="mt-3 text-lg font-semibold leading-snug transition group-hover:text-brand">{{ $post->title }}</h3>
                    <p class="mt-2 line-clamp-3 text-[15px] leading-7 text-muted">{{ $post->excerpt }}</p>
                    <span class="link-arrow mt-auto pt-5 text-[15px]">Read article{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</span>
                </a>
            @endforeach
        </div>
    </section>
@endif

{{-- ================= FINAL CTA with a short form ================= --}}
<section class="px-5 py-20 lg:px-8 lg:py-24" id="start">
    <div class="ink mx-auto max-w-[1240px] rounded-[32px] px-6 py-12 sm:px-12 lg:px-16 lg:py-16">
        <div class="lanes pointer-events-none absolute inset-0 -z-10"></div>
        <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
        <div class="grid items-center gap-10 lg:grid-cols-[1fr_1fr] lg:gap-16">
            <div>
                @if($s['final_cta_eyebrow'])<p class="kicker-dark">{!! Icons::svg('sparkles', 'h-4 w-4 text-mint') !!}{{ ucfirst(strtolower($s['final_cta_eyebrow'])) }}</p>@endif
                <h2 class="t-h2 mt-3">{{ $s['final_cta_title'] }}</h2>
                <p class="mt-4 max-w-xl text-lg leading-8 text-white/70">{{ $s['final_cta_text'] }} {{ $s['price_range'] }}</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ url($s['cta_primary_url']) }}" class="btn-white btn-lg">{!! Icons::svg('calendar-check', 'h-5 w-5 text-brand') !!}{{ $s['cta_primary_text'] }}</a>
                    @if($s->whatsappUrl())
                        <a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="btn-ghost-dark btn-lg">{!! Icons::svg('brand-whatsapp', 'h-5 w-5 text-mint') !!}WhatsApp</a>
                    @endif
                </div>
            </div>
            <form method="POST" action="{{ route('leads.store') }}" class="hx-quick">
                @csrf
                <input type="hidden" name="source" value="contact">
                <input type="hidden" name="timezone" value="" data-tz>
                <div class="hidden" aria-hidden="true"><input type="text" name="company_site" tabindex="-1" autocomplete="off"></div>
                <p class="font-display text-xl font-semibold text-body">Tell us what you want to automate</p>
                <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
                    <input type="text" name="name" required autocomplete="name" placeholder="Your name" class="input" aria-label="Your name">
                    <input type="email" name="email" required autocomplete="email" placeholder="Work email" class="input" aria-label="Work email">
                </div>
                <textarea name="message" rows="3" required class="input mt-2.5" placeholder="e.g. We miss leads after 6pm and want an agent to reply and book calls." aria-label="What do you want to automate?"></textarea>
                <button class="btn-primary btn-lg mt-3 w-full">{!! Icons::svg('send', 'h-5 w-5') !!}Send, we reply within 1 business day</button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/home.js') }}?v=3" defer></script>
@endpush
