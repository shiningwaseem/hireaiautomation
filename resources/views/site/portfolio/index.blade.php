@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@include('partials.page-hero', ['icon' => 'briefcase', 'title' => 'Concept builds that show how we work', 'subtitle' => 'AI agents, automations, web apps and online stores we designed and built as concept projects, with the problem each one solves and how it works.'])

<section class="mx-auto max-w-[1240px] px-5 py-16 lg:px-8 lg:py-20">
    @if($categories->count() > 1)
        <nav class="mb-10 flex flex-wrap gap-2" aria-label="Filter projects">
            <a href="{{ route('portfolio') }}" class="filter-pill {{ !$cat ? 'filter-pill-active' : '' }}">{!! Icons::svg('layout-dashboard', 'h-4 w-4') !!}All <span class="opacity-60">{{ $all->count() }}</span></a>
            @foreach($categories as $c)
                <a href="{{ route('portfolio', ['category' => $c]) }}" class="filter-pill {{ $cat === $c ? 'filter-pill-active' : '' }}">{{ $c }} <span class="opacity-60">{{ $all->where('category', $c)->count() }}</span></a>
            @endforeach
        </nav>
    @endif

    @if($projects->count())
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($projects as $project)@include('partials.project-card', ['project' => $project, 'big' => $loop->first && !$cat])@endforeach
        </div>
    @else
        <div class="panel flex flex-col items-center px-6 py-20 text-center">
            <span class="icon-chip">{!! Icons::svg('briefcase', 'h-5 w-5') !!}</span>
            <p class="mt-4 text-muted">New case studies are being written up. Ask us for examples on a call.</p>
        </div>
    @endif
</section>

@include('partials.cta')
@endsection
