@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@include('partials.page-hero', ['icon' => 'layers', 'title' => $s['services_title'], 'subtitle' => $s['services_subtitle'], 'ctas' => true])

<section class="mx-auto max-w-[1240px] space-y-5 px-5 py-20 lg:px-8 lg:py-24">
    @foreach($services as $service)
        <article class="panel grid gap-8 p-7 lg:grid-cols-[1.25fr_1fr] lg:p-10">
            <div>
                <div class="flex items-center gap-4">
                    <span class="icon-chip h-14 w-14 rounded-[18px]">{!! Icons::svg($service->icon, 'h-7 w-7') !!}</span>
                    @if($service->eyebrow)<span class="tag">{{ $service->eyebrow }}</span>@endif
                </div>
                <h2 class="t-h2 mt-6">{{ $service->title }}</h2>
                <p class="t-lead mt-4">{{ $service->summary }}</p>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('services.show', $service->slug) }}" class="btn-primary">{!! Icons::svg('arrow-up-right', 'h-4 w-4') !!}See how it works</a>
                    @if($service->price_from)<span class="chip-stat">{!! Icons::svg('dollar-sign', 'h-3.5 w-3.5 text-brand') !!}{{ $service->price_from }}</span>@endif
                    @if($service->timeline)<span class="chip-stat">{!! Icons::svg('timer', 'h-3.5 w-3.5 text-brand') !!}{{ $service->timeline }}</span>@endif
                </div>
            </div>
            @if($service->features)
                <ul class="space-y-3.5 rounded-[20px] bg-mist p-6 lg:p-7">
                    @foreach($service->features as $f)
                        <li class="flex gap-3 text-[15.5px]">{!! Icons::svg('circle-check', 'mt-0.5 h-5 w-5 shrink-0 text-brand') !!}{{ $f }}</li>
                    @endforeach
                </ul>
            @endif
        </article>
    @endforeach
</section>

@include('partials.cta')
@endsection
