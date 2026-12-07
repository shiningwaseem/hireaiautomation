@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@php $mins = max(1, (int) ceil(str_word_count(strip_tags((string) $post->body)) / 220)); @endphp
@include('partials.page-hero', ['title' => $post->title, 'subtitle' => $post->excerpt])

<article class="mx-auto max-w-3xl px-5 py-14">
    <div class="flex flex-wrap items-center gap-3 border-b border-line pb-6 text-sm text-muted">
        <span class="chip-stat">{!! Icons::svg('calendar', 'h-3.5 w-3.5 text-brand') !!}<time datetime="{{ optional($post->published_at)->toDateString() }}">{{ optional($post->published_at)->format('F j, Y') }}</time></span>
        <span class="chip-stat">{!! Icons::svg('clock', 'h-3.5 w-3.5 text-brand') !!}{{ $mins }} min read</span>
        @if($post->author)<span class="chip-stat">{!! Icons::svg('user', 'h-3.5 w-3.5 text-brand') !!}{{ $post->author }}</span>@endif
    </div>
    @if($post->cover)<img src="{{ \App\Support\Media::url($post->cover) }}" alt="{{ $post->title }}" class="mt-10 w-full rounded-[28px] border border-line">@endif
    <div class="prose-site mt-10">{!! \App\Support\Media::md($post->body) !!}</div>

    <div class="ink mt-16 rounded-[28px] p-8 sm:p-10">
        <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
        <h2 class="t-h3">Want this done for your business?</h2>
        <p class="mt-2 text-white/70">{{ $s['price_range'] }}</p>
        <a href="{{ url($s['cta_primary_url']) }}" class="btn-white mt-6">{!! Icons::svg('calendar-check', 'h-4 w-4 text-brand') !!}{{ $s['cta_primary_text'] }}</a>
    </div>
</article>

@if($more->count())
    <section class="mx-auto max-w-[1240px] px-5 pb-20 lg:px-8">
        <h2 class="t-h3">Keep reading</h2>
        <div class="mt-6 grid gap-5 md:grid-cols-3">
            @foreach($more as $m)
                <a href="{{ route('blog.show', $m->slug) }}" class="tile group"><h3 class="font-semibold group-hover:text-brand">{{ $m->title }}</h3><p class="mt-2 line-clamp-2 text-[15px] text-muted">{{ $m->excerpt }}</p></a>
            @endforeach
        </div>
    </section>
@endif
@endsection
