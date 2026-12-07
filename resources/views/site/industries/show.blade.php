@extends('layouts.site')
@use('App\Support\Icons')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v=4">
@endpush
@push('scripts')
    <script src="{{ asset('js/home.js') }}?v=3" defer></script>
@endpush

@section('content')
@php
    $tags = array_values(array_filter((array) $industry->tags));
    $pains = collect((array) $industry->pains)->map(fn ($l) => array_pad(array_map('trim', explode('|', (string) $l, 2)), 2, ''))->filter(fn ($p) => $p[0] && $p[1])->values();
@endphp

{{-- Hero: promise on the left, short plan request on the right --}}
<section class="ink">
    <div class="lanes pointer-events-none absolute inset-0 -z-10"></div>
    <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
    <div class="mx-auto grid max-w-[1240px] items-start gap-12 px-5 pb-20 pt-10 lg:grid-cols-[1.1fr_1fr] lg:px-8 lg:pt-16">
        <div>
            <nav class="text-sm text-white/60" aria-label="Breadcrumb"><a href="{{ route('industries') }}" class="hover:text-white">Industries</a> <span aria-hidden="true">/</span> <span class="text-white/80">{{ $industry->title }}</span></nav>
            <p class="kicker-dark mt-6">{!! Icons::svg($industry->icon ?: 'building-2', 'h-4 w-4 text-mint') !!}Built for {{ $industry->title }}</p>
            <h1 class="t-h1 mt-4">AI agents &amp; automation for {{ $industry->title }}</h1>
            @if($industry->summary)<p class="mt-5 max-w-xl text-lg leading-8 text-white/70">{{ $industry->summary }}</p>@endif
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('book') }}" class="btn-primary btn-lg">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}{{ $s['cta_primary_text'] ?: 'Book a free call' }}</a>
                @if($s->whatsappUrl())<a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="btn-ghost-dark btn-lg">{!! Icons::svg('brand-whatsapp', 'h-5 w-5 text-mint') !!}Chat on WhatsApp</a>@endif
            </div>
            @if($tags)
                <p class="mt-10 text-sm font-semibold text-white/60">Workflows we automate</p>
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach($tags as $t)<li class="tag-dark py-1">{!! Icons::svg('check', 'h-3.5 w-3.5 text-mint', 2.5) !!}{{ $t }}</li>@endforeach
                </ul>
            @endif
        </div>

        <div class="hx-ind-form" id="industry-form">
            <h2 class="font-display text-[1.35rem] font-semibold leading-tight">Get a free automation plan for your {{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::singular($industry->title)) }} business</h2>
            <p class="mt-1.5 text-[14.5px] leading-6 text-muted">Tell us the one task that takes the most time. We reply within one business day with a plan and a price range.</p>
            <form method="POST" action="{{ route('leads.store') }}" class="mt-5 space-y-3">
                @csrf
                <input type="hidden" name="source" value="industry">
                <input type="hidden" name="timezone" value="" data-tz>
                <div class="hidden" aria-hidden="true"><input type="text" name="company_site" tabindex="-1" autocomplete="off"></div>
                <div>
                    <label for="ind-task" class="label">What should we take off your plate?</label>
                    <select id="ind-task" name="service_interest" class="input" data-p-task required>
                        <option value="" disabled selected>Choose a task</option>
                        @foreach($tags as $t)<option value="{{ \Illuminate\Support\Str::limit($industry->title.': '.$t, 150, '') }}">{{ $t }}</option>@endforeach
                        <option value="{{ \Illuminate\Support\Str::limit($industry->title.': something else', 150, '') }}">Something else</option>
                    </select>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <input type="text" name="name" required autocomplete="name" placeholder="Your name" class="input" aria-label="Your name">
                    <input type="email" name="email" required autocomplete="email" placeholder="Work email" class="input" aria-label="Work email">
                </div>
                <input type="text" name="company" autocomplete="organization" placeholder="Company or website (optional)" class="input" aria-label="Company or website">
                <textarea name="message" rows="2" placeholder="A line about the task, tools or volume (optional)" class="input" aria-label="Details"></textarea>
                <button class="btn-primary btn-lg w-full">{!! Icons::svg('send', 'h-5 w-5') !!}Get my free plan</button>
                <p class="flex items-center justify-center gap-1.5 text-center text-[13px] text-muted">{!! Icons::svg('lock', 'h-3.5 w-3.5') !!}Free. A real person replies. No spam.</p>
            </form>
        </div>
    </div>
</section>

@if($pains->count())
    <section class="mx-auto max-w-[1240px] px-5 py-24 lg:px-8">
        @include('partials.section-head', ['kicker' => 'Where the time goes', 'icon' => 'timer', 'title' => 'What slows '.$industry->title.' teams down, and what an agent does about it'])
        <div class="hx-pains mt-12">
            @foreach($pains as [$pain, $fix])
                <div class="hx-pain">
                    <div class="hx-pain-today">{!! Icons::svg('clock', 'h-4 w-4 shrink-0') !!}<span><span class="hx-pain-lbl">Today</span>{{ $pain }}</span></div>
                    <div class="hx-pain-arrow" aria-hidden="true">{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</div>
                    <div class="hx-pain-fix">{!! Icons::svg('zap', 'h-4 w-4 shrink-0') !!}<span><span class="hx-pain-lbl">With an agent</span>{{ $fix }}</span></div>
                </div>
            @endforeach
        </div>
        <p class="mt-6 text-sm text-muted">A person on your team stays in the loop for anything sensitive or unusual.</p>
    </section>
@endif

@include('partials.compare', ['ctaTarget' => '#industry-form'])

@if($industry->body)
    <article class="prose-site mx-auto max-w-3xl px-5 py-20">{!! \App\Support\Media::md($industry->body) !!}</article>
@endif

<section class="{{ $industry->body ? 'bg-mist' : '' }} py-20">
    <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
        @include('partials.section-head', ['kicker' => 'How we help', 'icon' => 'layers', 'title' => 'Ways we can take work off your team'])
        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach($services as $service)
                <a href="{{ route('services.show', $service->slug) }}" class="tile group flex flex-col bg-white">
                    <span class="icon-chip">{!! Icons::svg($service->icon, 'h-5 w-5') !!}</span>
                    <h3 class="mt-5 text-lg font-semibold group-hover:text-brand">{{ $service->title }}</h3>
                    <p class="mt-2 text-[15px] leading-7 text-muted">{{ $service->summary }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if($projects->count())
    <section class="py-20">
        <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
            @include('partials.section-head', ['kicker' => 'Related work', 'icon' => 'briefcase', 'title' => 'Concept builds for teams like yours'])
            <div class="mt-10 grid gap-5 md:grid-cols-3">@foreach($projects as $project)@include('partials.project-card', ['project' => $project])@endforeach</div>
        </div>
    </section>
@endif

@include('partials.cta')
@endsection
