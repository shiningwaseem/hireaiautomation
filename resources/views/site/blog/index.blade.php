@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@include('partials.page-hero', ['icon' => 'newspaper', 'title' => 'Notes on AI, automation and growth', 'subtitle' => 'Practical guides for teams deciding what to automate first and how to turn a website into a lead machine.'])

<section class="mx-auto max-w-[1240px] px-5 py-16 lg:px-8 lg:py-20">
    @if($posts->count())
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="tile group flex flex-col overflow-hidden p-0">
                    @if($post->cover)<img src="{{ \App\Support\Media::url($post->cover) }}" alt="{{ $post->title }}" loading="lazy" class="aspect-[16/9] w-full object-cover">@endif
                    <div class="flex flex-1 flex-col p-6">
                        <p class="flex items-center gap-2 text-sm text-muted">{!! Icons::svg('calendar', 'h-4 w-4') !!}{{ optional($post->published_at)->format('M j, Y') }}@if($post->author)<span class="text-line">/</span>{{ $post->author }}@endif</p>
                        <h2 class="mt-3 text-xl font-semibold leading-snug group-hover:text-brand">{{ $post->title }}</h2>
                        <p class="mt-2 line-clamp-3 text-[15px] leading-7 text-muted">{{ $post->excerpt }}</p>
                        <span class="link-arrow mt-auto pt-5 text-[15px]">Read article{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</span>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-12">{{ $posts->links() }}</div>
    @else
        <div class="panel px-6 py-20 text-center text-muted">The first articles are on their way.</div>
    @endif
</section>
@endsection
