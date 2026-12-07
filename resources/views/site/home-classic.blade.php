@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@php
    $stats = collect([1, 2, 3, 4])->map(fn ($i) => ['value' => $s['stat_'.$i.'_value'], 'label' => $s['stat_'.$i.'_label']])->filter(fn ($x) => $x['value']);
    $tickets = collect($s->lines('pipeline_items'))->map(function ($l) {
        [$kind, $ref] = array_pad(array_map('trim', preg_split('/\s*·\s*|\s*\|\s*/u', $l, 2)), 2, '');
        $k = strtolower($kind);
        $icon = match (true) {
            str_contains($k, 'auth') || str_contains($k, 'denial') || str_contains($k, 'eligib') => 'stethoscope',
            str_contains($k, 'kyc') || str_contains($k, 'invoice') || str_contains($k, 'dispute') => 'landmark',
            str_contains($k, 'lead') => 'user-plus',
            str_contains($k, 'order') => 'shopping-cart',
            default => 'file-text',
        };
        return ['kind' => $kind, 'ref' => $ref, 'icon' => $icon];
    });
    $lanes = [['Intake', 'inbox'], ['AI agent', 'bot'], ['Human review', 'user-check'], ['Done', 'circle-check']];
    $featured = $services->first();
    $rest = $services->slice(1);
@endphp

{{-- ================= HERO: live workflow pipeline ================= --}}
<section class="ink">
    <div class="lanes pointer-events-none absolute inset-0 -z-10 hidden lg:block"></div>
    <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
    <div class="mx-auto grid max-w-[1240px] gap-14 px-5 pb-20 pt-14 lg:grid-cols-[1.05fr_1fr] lg:gap-12 lg:px-8 lg:pb-28 lg:pt-20">
        <div class="flex flex-col justify-center">
            @if($s['hero_badge'])
                <p class="inline-flex w-fit items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-[13.5px] text-white/80">
                    <span class="h-2 w-2 animate-pulse-dot rounded-full bg-mint"></span>{{ $s['hero_badge'] }}
                </p>
            @endif
            <h1 class="t-display mt-7">
                <span class="block">{{ $s['hero_title'] }}</span>
                <span class="block text-white/55">{{ $s['hero_highlight'] }}</span>
            </h1>
            <p class="mt-7 max-w-xl text-lg leading-8 text-white/70">{{ $s['hero_subtitle'] }}</p>
            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                <a href="{{ url($s['cta_primary_url']) }}" class="btn-primary btn-lg">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}{{ $s['cta_primary_text'] }}</a>
                @if($s['cta_secondary_text'] && $s->visible($s['cta_secondary_url']))
                    <a href="{{ url($s['cta_secondary_url']) }}" class="btn-ghost-dark btn-lg">{!! Icons::svg('clipboard-check', 'h-5 w-5') !!}{{ $s['cta_secondary_text'] }}</a>
                @endif
            </div>
            @if($s['price_range'])
                <p class="mt-6 flex items-center gap-2 text-[15px] text-white/60">{!! Icons::svg('badge-check', 'h-4 w-4 text-mint') !!}{{ $s['price_range'] }}</p>
            @endif
        </div>

        @if($tickets->count())
            <div class="relative" aria-label="Example: tickets moving through an AI-assisted workflow" role="img">
                <div class="pipe" data-pipeline>
                    <div class="mb-3 flex items-center justify-between px-1.5">
                        <p class="flex items-center gap-2 text-sm font-medium text-white/80">{!! Icons::svg('workflow', 'h-4 w-4 text-brand brightness-150') !!}Live workflow</p>
                        <p class="text-[13px] text-white/50"><span data-pipe-count>128</span> handled today</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach($lanes as $i => [$lane, $laneIcon])
                            <div class="pipe-col {{ $i > 1 ? 'hidden sm:flex' : '' }}" data-lane="{{ $i }}">
                                <div class="pipe-head">
                                    <span class="flex items-center gap-1.5">{!! Icons::svg($laneIcon, 'h-3.5 w-3.5 '.($i === 3 ? 'text-mint' : '')) !!}{{ $lane }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <template data-ticket-tpl>
                    <div class="ticket">
                        <div class="flex items-start gap-2"><span data-t-icon class="mt-px shrink-0 text-white/60"></span><div class="min-w-0"><p data-t-kind class="font-medium"></p><p data-t-ref class="truncate text-white/55"></p></div></div>
                        <div data-t-state></div>
                    </div>
                </template>
                <script type="application/json" data-tickets>{!! json_encode($tickets->map(fn ($t) => $t + ['svg' => Icons::svg($t['icon'], 'h-3.5 w-3.5')])->values(), JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
                <script type="application/json" data-state-icons>{!! json_encode(['review' => Icons::svg('user-check', 'h-3 w-3'), 'done' => Icons::svg('check', 'h-3 w-3', 2.5)], JSON_HEX_TAG) !!}</script>
                @if($s->lines('trust_points'))
                    <ul class="mt-5 grid gap-x-6 gap-y-2.5 text-[14.5px] text-white/65 sm:grid-cols-2">
                        @foreach($s->lines('trust_points') as $tp)
                            <li class="flex items-center gap-2.5">{!! Icons::svg('shield-check', 'h-4 w-4 shrink-0 text-mint') !!}{{ $tp }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
    </div>
</section>

{{-- ================= STATS ================= --}}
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

{{-- ================= SERVICES (bento) ================= --}}
@if($services->count())
    <section class="mx-auto max-w-[1240px] px-5 py-24 lg:px-8 lg:py-32">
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
                {{-- First two sit beside the big card; the rest fill rows of three. --}}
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
    </section>
@endif

{{-- ================= PROCESS (a real sequence → numbered) ================= --}}
@if($steps->count())
    <section class="bg-mist py-24 lg:py-32">
        <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
            @include('partials.section-head', ['kicker' => $s['steps_eyebrow'], 'icon' => 'route', 'title' => $s['steps_title'], 'subtitle' => $s['steps_subtitle']])
            <ol class="relative mt-16 grid gap-10 lg:grid-cols-{{ min(4, $steps->count()) }} lg:gap-8">
                <div class="absolute left-[22px] top-2 h-[calc(100%-1rem)] w-px bg-gradient-to-b from-brand via-brand/40 to-mint lg:left-0 lg:top-[22px] lg:h-px lg:w-full lg:bg-gradient-to-r" aria-hidden="true"></div>
                @foreach($steps as $step)
                    <li class="relative pl-16 lg:pl-0 lg:pt-16">
                        <span class="absolute left-0 top-0 flex h-11 w-11 items-center justify-center rounded-full border-4 border-mist bg-ink font-display text-[15px] font-semibold text-white {{ $loop->last ? '!bg-mint text-ink' : '' }}">{{ $loop->iteration }}</span>
                        <h3 class="t-h3">{{ $step->title }}</h3>
                        <p class="mt-3 max-w-sm text-[15.5px] leading-7 text-muted">{{ $step->body }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif

{{-- ================= INDUSTRIES (row list) ================= --}}
@if($industries->count())
    <section class="mx-auto max-w-[1240px] px-5 py-24 lg:px-8 lg:py-32">
        <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr]">
            <div class="lg:sticky lg:top-28 lg:self-start">
                @include('partials.section-head', ['kicker' => $s['industries_eyebrow'], 'icon' => 'building-2', 'title' => $s['industries_title']])
                <a href="{{ route('industries') }}" class="link-arrow mt-6">See every industry{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</a>
            </div>
            <ul class="divide-y divide-line border-y border-line">
                @foreach($industries as $ind)
                    <li>
                        <a href="{{ route('industries.show', $ind->slug) }}" class="group grid grid-cols-[auto_1fr_auto] items-start gap-5 py-6">
                            <span class="icon-chip transition group-hover:bg-brand group-hover:text-white">{!! Icons::svg($ind->icon, 'h-5 w-5') !!}</span>
                            <span>
                                <span class="block text-lg font-semibold transition group-hover:text-brand">{{ $ind->title }}</span>
                                <span class="mt-1 block text-[15px] leading-7 text-muted">{{ $ind->summary }}</span>
                                @if($ind->tags)<span class="mt-3 flex flex-wrap gap-1.5">@foreach(array_slice($ind->tags, 0, 4) as $t)<span class="tag">{{ $t }}</span>@endforeach</span>@endif
                            </span>
                            {!! Icons::svg('arrow-up-right', 'mt-2 h-5 w-5 text-muted transition group-hover:text-brand') !!}
                        </a>
                    </li>
                @endforeach
            </ul>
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

{{-- ================= TESTIMONIALS (one at a time) ================= --}}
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

@include('partials.cta')
@endsection
