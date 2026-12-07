@extends('layouts.site')
@use('App\Support\Icons')
@unless($campaign->show_nav)@section('hide_nav', '1')@endunless

@section('content')
<section class="ink">
    <div class="lanes pointer-events-none absolute inset-0 -z-10 hidden lg:block"></div>
    <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
    <div class="mx-auto grid max-w-[1240px] items-start gap-12 px-5 pb-20 pt-12 lg:grid-cols-[1.05fr_1fr] lg:px-8 lg:pt-16">
        <div>
            @if($campaign->badge)
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-[13.5px] text-white/80"><span class="h-2 w-2 animate-pulse-dot rounded-full bg-mint"></span>{{ $campaign->badge }}</p>
            @endif
            <h1 class="t-h1 mt-6">{{ $campaign->headline }}</h1>
            @if($campaign->subheadline)<p class="mt-5 max-w-xl text-lg leading-8 text-white/70">{{ $campaign->subheadline }}</p>@endif
            @if($campaign->bullets)
                <ul class="mt-9 space-y-4">
                    @foreach($campaign->bullets as $b)
                        <li class="flex gap-3 text-[17px] text-white/90"><span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-mint/15 text-mint">{!! Icons::svg('check', 'h-3.5 w-3.5', 3) !!}</span>{{ $b }}</li>
                    @endforeach
                </ul>
            @endif
            @if($campaign->image)<img src="{{ \App\Support\Media::url($campaign->image) }}" alt="{{ $campaign->headline }}" class="mt-10 w-full rounded-[28px] border border-white/10">@endif
            @if($s->lines('trust_points'))
                <div class="mt-10 flex flex-wrap gap-2">@foreach($s->lines('trust_points') as $tp)<span class="tag-dark">{!! Icons::svg('shield-check', 'h-3.5 w-3.5 text-mint') !!}{{ $tp }}</span>@endforeach</div>
            @endif
        </div>

        <div id="form" class="panel scroll-mt-6 p-6 text-body shadow-lift lg:sticky lg:top-8 lg:p-8">
            <h2 class="flex items-center gap-2 text-xl font-semibold">{!! Icons::svg('calendar-check', 'h-5 w-5 text-brand') !!}{{ $campaign->form_title ?: 'Get your free consultation' }}</h2>
            <p class="mb-6 mt-1 text-sm text-muted">{{ $s['price_range'] }}</p>
            @include('partials.lead-form', ['source' => 'campaign', 'campaign' => $campaign, 'service' => $campaign->service_interest, 'compact' => true, 'button' => $campaign->cta_text ?: 'Get my free consultation'])
        </div>
    </div>
</section>

@if($steps->count())
    <section class="bg-mist py-20">
        <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
            @include('partials.section-head', ['kicker' => $s['steps_eyebrow'], 'icon' => 'route', 'title' => $s['steps_title']])
            <ol class="mt-10 grid gap-5 lg:grid-cols-{{ min(4, $steps->count()) }}">
                @foreach($steps as $step)
                    <li class="tile"><span class="flex h-9 w-9 items-center justify-center rounded-full bg-ink font-semibold text-white">{{ $loop->iteration }}</span><h3 class="mt-4 text-lg font-semibold">{{ $step->title }}</h3><p class="mt-2 text-[15px] leading-7 text-muted">{{ $step->body }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>
@endif

@if($campaign->body)
    <article class="prose-site mx-auto max-w-3xl px-5 py-20">{!! \App\Support\Media::md($campaign->body) !!}</article>
@endif

@if($testimonials->count())
    <section class="mx-auto max-w-[1240px] px-5 py-20 lg:px-8">
        <div class="grid gap-5 md:grid-cols-3">
            @foreach($testimonials as $t)
                <figure class="tile"><div class="flex text-amber-400">@for($i = 0; $i < (int) $t->rating; $i++){!! Icons::svg('star', 'h-4 w-4 fill-current') !!}@endfor</div><blockquote class="mt-4 leading-7">“{{ $t->quote }}”</blockquote><figcaption class="mt-5 text-sm font-semibold">{{ $t->name }}<span class="font-normal text-muted">{{ $t->company ? ', '.$t->company : '' }}</span></figcaption></figure>
            @endforeach
        </div>
    </section>
@endif

@if($faqs->count())
    <section class="mx-auto max-w-3xl px-5 pb-20">
        @include('partials.section-head', ['kicker' => 'Questions', 'icon' => 'circle-help', 'title' => 'Good to know'])
        <div class="mt-8">@include('partials.faq', ['faqs' => $faqs])</div>
    </section>
@endif

<section class="px-5 pb-24 text-center">
    <a href="#form" class="btn-primary btn-lg">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}{{ $campaign->cta_text ?: 'Get my free consultation' }}</a>
</section>
@endsection
