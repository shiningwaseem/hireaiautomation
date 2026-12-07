@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@include('partials.page-hero', ['icon' => 'briefcase', 'title' => $project->title, 'subtitle' => $project->summary])

<section class="border-b border-line">
    <div class="mx-auto flex max-w-[1240px] flex-wrap items-center gap-3 px-5 py-6 lg:px-8">
        <span class="chip-stat">{!! Icons::svg('layers', 'h-3.5 w-3.5 text-brand') !!}{{ $project->category }}</span>
        @if($project->industry)<span class="chip-stat">{!! Icons::svg('building-2', 'h-3.5 w-3.5 text-brand') !!}{{ $project->industry }}</span>@endif
        @if($project->client)<span class="chip-stat">{!! Icons::svg('user', 'h-3.5 w-3.5 text-brand') !!}{{ $project->client }}</span>@endif
        @if($project->url)<a href="{{ $project->url }}" target="_blank" rel="noopener" class="link-arrow ml-auto text-[15px]">Visit live site{!! Icons::svg('external-link', 'h-4 w-4') !!}</a>@endif
    </div>
</section>

@if($project->image)
    <div class="mx-auto mt-12 max-w-[1240px] px-5 lg:px-8"><img src="{{ \App\Support\Media::url($project->image) }}" alt="{{ $project->title }}" class="w-full rounded-[28px] border border-line"></div>
@endif

<section class="mx-auto grid max-w-[1240px] gap-12 px-5 py-16 lg:grid-cols-[1.4fr_1fr] lg:px-8 lg:py-20">
    <div class="space-y-12">
        @if($project->problem)
            <div><h2 class="flex items-center gap-3 text-2xl font-semibold"><span class="icon-chip h-9 w-9 rounded-xl">{!! Icons::svg('target', 'h-4 w-4') !!}</span>The problem</h2><div class="prose-site mt-5">{!! \App\Support\Media::md($project->problem) !!}</div></div>
        @endif
        @if($project->solution)
            <div><h2 class="flex items-center gap-3 text-2xl font-semibold"><span class="icon-chip h-9 w-9 rounded-xl">{!! Icons::svg('wand-sparkles', 'h-4 w-4') !!}</span>What we built</h2><div class="prose-site mt-5">{!! \App\Support\Media::md($project->solution) !!}</div></div>
        @endif
    </div>
    <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
        @if($project->results)
            <div class="panel p-7">
                <h3 class="flex items-center gap-2 text-lg font-semibold">{!! Icons::svg('trending-up', 'h-5 w-5 text-mint') !!}Highlights</h3>
                <ul class="mt-5 space-y-3">@foreach($project->results as $r)<li class="flex gap-3 text-[15.5px]">{!! Icons::svg('circle-check', 'mt-0.5 h-5 w-5 shrink-0 text-mint') !!}{{ $r }}</li>@endforeach</ul>
            </div>
        @endif
        @if($project->tech)
            <div class="panel p-7">
                <h3 class="flex items-center gap-2 text-lg font-semibold">{!! Icons::svg('code', 'h-5 w-5 text-brand') !!}Built with</h3>
                <div class="mt-4 flex flex-wrap gap-2">@foreach($project->tech as $t)<span class="tag">{{ $t }}</span>@endforeach</div>
            </div>
        @endif
        <div class="ink rounded-[28px] p-7">
            <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
            <h3 class="text-lg font-semibold">Want something like this?</h3>
            <p class="mt-2 text-[15px] text-white/70">Tell us about your project and get a fixed-price quote.</p>
            <a href="{{ url($s['cta_primary_url']) }}" class="btn-white mt-5 w-full">{!! Icons::svg('calendar-check', 'h-4 w-4 text-brand') !!}{{ $s['cta_primary_text'] }}</a>
        </div>
    </aside>
</section>

@if($more->count())
    <section class="bg-mist py-20">
        <div class="mx-auto max-w-[1240px] px-5 lg:px-8">
            <h2 class="t-h3">More projects</h2>
            <div class="mt-8 grid gap-5 md:grid-cols-3">@foreach($more as $p)@include('partials.project-card', ['project' => $p])@endforeach</div>
        </div>
    </section>
@endif
@endsection
