@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@include('partials.page-hero', ['icon' => 'building-2', 'title' => 'Who we build for', 'subtitle' => 'We go deep where the work is repetitive, the rules are written down, and a person still needs to sign off.'])

<section class="mx-auto grid max-w-[1240px] gap-5 px-5 py-20 md:grid-cols-2 lg:px-8 lg:py-24">
    @foreach($industries as $ind)
        <a href="{{ route('industries.show', $ind->slug) }}" class="tile group flex flex-col p-8">
            <div class="flex items-start justify-between">
                <span class="icon-chip h-14 w-14 rounded-[18px]">{!! Icons::svg($ind->icon, 'h-7 w-7') !!}</span>
                {!! Icons::svg('arrow-up-right', 'h-5 w-5 text-muted transition group-hover:text-brand') !!}
            </div>
            <h2 class="t-h3 mt-6 group-hover:text-brand">{{ $ind->title }}</h2>
            <p class="mt-3 text-[15.5px] leading-7 text-muted">{{ $ind->summary }}</p>
            @if($ind->tags)<div class="mt-auto flex flex-wrap gap-1.5 pt-6">@foreach($ind->tags as $t)<span class="tag">{{ $t }}</span>@endforeach</div>@endif
        </a>
    @endforeach
</section>

<section class="mx-auto max-w-3xl px-5 text-center">
    <span class="icon-chip mx-auto">{!! Icons::svg('circle-help', 'h-5 w-5') !!}</span>
    <h2 class="t-h3 mt-4">Don't see your industry?</h2>
    <p class="mt-3 text-muted">Book a short call and we'll tell you honestly whether an agent, an automation or a new website fits your work.</p>
    <a href="{{ url($s['cta_primary_url']) }}" class="btn-primary btn-lg mt-6">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}{{ $s['cta_primary_text'] }}</a>
</section>

@include('partials.cta')
@endsection
