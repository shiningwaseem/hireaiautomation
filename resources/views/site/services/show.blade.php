@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@include('partials.page-hero', ['icon' => $service->icon, 'title' => $service->title, 'subtitle' => $service->summary, 'ctas' => true])

<section class="mx-auto grid max-w-[1240px] gap-12 px-5 py-20 lg:grid-cols-[1.4fr_1fr] lg:px-8 lg:py-24">
    <div>
        @if($service->image)<img src="{{ \App\Support\Media::url($service->image) }}" alt="{{ $service->title }}" class="mb-10 w-full rounded-[28px] border border-line">@endif
        @if($service->body)
            <article class="prose-site">{!! \App\Support\Media::md($service->body) !!}</article>
        @endif
    </div>
    <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
        @if($service->features)
            <div class="panel p-7">
                <h2 class="flex items-center gap-2 text-lg font-semibold">{!! Icons::svg('list-checks', 'h-5 w-5 text-brand') !!}What's included</h2>
                <ul class="mt-5 space-y-3">
                    @foreach($service->features as $f)<li class="flex gap-3 text-[15.5px]">{!! Icons::svg('check', 'mt-1 h-4 w-4 shrink-0 text-mint', 2.5) !!}{{ $f }}</li>@endforeach
                </ul>
                <dl class="mt-6 grid grid-cols-2 gap-3 border-t border-line pt-6 text-sm">
                    @if($service->price_from)<div><dt class="flex items-center gap-1.5 text-muted">{!! Icons::svg('dollar-sign', 'h-3.5 w-3.5') !!}Price</dt><dd class="mt-1 font-semibold">{{ $service->price_from }}</dd></div>@endif
                    @if($service->timeline)<div><dt class="flex items-center gap-1.5 text-muted">{!! Icons::svg('timer', 'h-3.5 w-3.5') !!}Timeline</dt><dd class="mt-1 font-semibold">{{ $service->timeline }}</dd></div>@endif
                </dl>
            </div>
        @endif
        <div class="ink rounded-[28px] p-7">
            <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
            <h2 class="text-lg font-semibold">Talk it through</h2>
            <p class="mt-2 text-[15px] leading-7 text-white/70">A 20 minute call to map your workflow and give you a price range.</p>
            <a href="{{ route('book', ['service' => $service->title]) }}" class="btn-white mt-5 w-full">{!! Icons::svg('calendar-check', 'h-4 w-4 text-brand') !!}{{ $s['cta_primary_text'] }}</a>
        </div>
    </aside>
</section>

@if($projects->count())
    <section class="bg-mist py-20">
        <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
            @include('partials.section-head', ['kicker' => 'Recent work', 'icon' => 'briefcase', 'title' => 'Projects we have shipped'])
            <div class="mt-10 grid gap-5 md:grid-cols-3">@foreach($projects as $project)@include('partials.project-card', ['project' => $project])@endforeach</div>
        </div>
    </section>
@endif

@if($faqs->count())
    <section class="mx-auto max-w-3xl px-5 py-20">
        @include('partials.section-head', ['kicker' => 'Questions', 'icon' => 'circle-help', 'title' => 'Before you ask'])
        <div class="mt-8">@include('partials.faq', ['faqs' => $faqs, 'faqSchema' => false])</div>
    </section>
@endif

@if($others->count())
    <section class="mx-auto max-w-[1240px] px-5 pt-4 lg:px-8">
        <h2 class="text-xl font-semibold">Other services</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-2">
            @foreach($others as $o)
                <a href="{{ route('services.show', $o->slug) }}" class="tile group flex items-center gap-4 py-5"><span class="icon-chip">{!! Icons::svg($o->icon, 'h-5 w-5') !!}</span><span class="flex-1 font-semibold group-hover:text-brand">{{ $o->title }}</span>{!! Icons::svg('arrow-up-right', 'h-5 w-5 text-muted group-hover:text-brand') !!}</a>
            @endforeach
        </div>
    </section>
@endif

@include('partials.cta')
@endsection
