@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', ($item->exists ? 'Edit ' : 'New ').strtolower($cfg['singular']))

@section('content')
@php
    $groups = collect($cfg['fields'])->groupBy(fn ($f) => $f['group'] ?? 'Content', true);
    $groupIcons = ['Content' => 'pencil', 'SEO' => 'search', 'Case study' => 'briefcase'];
    $liveUrl = (!empty($cfg['view_url']) && $item->slug) ? url(str_replace('{slug}', $item->slug, $cfg['view_url'])) : null;
@endphp
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.r.index', $resource) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand">{!! Icons::svg('arrow-left', 'h-4 w-4') !!}{{ $cfg['label'] }}</a>
    @if($item->exists && $liveUrl)<a href="{{ $liveUrl }}" target="_blank" class="btn-secondary btn-sm">{!! Icons::svg('external-link', 'h-4 w-4') !!}View on site</a>@endif
</div>

<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.r.update', [$resource, $item->id]) : route('admin.r.store', $resource) }}" class="grid gap-6 xl:grid-cols-[1fr_380px]" data-seo-form data-kind="{{ strtolower($cfg['singular']) }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <div class="space-y-6">
        @foreach($groups->except('SEO') as $groupName => $fields)
            <div class="admin-card">
                <h2 class="mb-5 flex items-center gap-2 font-semibold">{!! Icons::svg($groupIcons[$groupName] ?? 'layers', 'h-5 w-5 text-brand') !!}{{ $groupName }}</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach($fields as $name => $f)
                        @include('admin.partials.field', ['name' => $name, 'f' => $f, 'value' => $item->{$name}])
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="space-y-6 xl:sticky xl:top-24 xl:self-start">
        @if($groups->has('SEO'))
            <div class="admin-card">
                <div class="mb-5 flex items-center justify-between gap-2">
                    <h2 class="flex items-center gap-2 font-semibold">{!! Icons::svg('search', 'h-5 w-5 text-brand') !!}SEO</h2>
                    <button type="button" class="btn-secondary btn-sm" data-ai-generate data-endpoint="{{ route('admin.seo.ai') }}">{!! Icons::svg('wand-sparkles', 'h-4 w-4 text-brand') !!}Generate with AI</button>
                </div>
                @include('admin.partials.serp', ['url' => $liveUrl ?? url('/')])
                <div class="mt-5 grid gap-5">
                    @foreach($groups['SEO'] as $name => $f)
                        @include('admin.partials.field', ['name' => $name, 'f' => $f, 'value' => $item->{$name}, 'full' => true])
                    @endforeach
                </div>
            </div>
        @endif

        @if($resource === 'campaigns' && $item->exists)
            <div class="admin-card grid grid-cols-3 gap-3 text-center">
                <div><p class="text-xs text-muted">Views</p><p class="font-display text-2xl font-semibold">{{ $item->views }}</p></div>
                <div><p class="text-xs text-muted">Leads</p><p class="font-display text-2xl font-semibold">{{ $item->leads_count }}</p></div>
                <div><p class="text-xs text-muted">Conversion</p><p class="font-display text-2xl font-semibold">{{ $item->views ? round($item->leads_count / $item->views * 100, 1) : 0 }}%</p></div>
            </div>
        @endif

        <div class="admin-card flex gap-3">
            <a href="{{ route('admin.r.index', $resource) }}" class="btn-secondary flex-1">Cancel</a>
            <button class="btn-primary flex-1">{!! Icons::svg('save', 'h-4 w-4') !!}{{ $item->exists ? 'Save changes' : 'Create' }}</button>
        </div>
    </div>
</form>
@endsection

@push('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/easymde@2.18.0/dist/easymde.min.css">
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/easymde@2.18.0/dist/easymde.min.js"></script>
    <script>
        document.querySelectorAll('[data-markdown]').forEach(function (el) {
            if (window.EasyMDE) new EasyMDE({ element: el, spellChecker: false, status: false, minHeight: '260px', forceSync: true });
        });
    </script>
    @include('admin.partials.seo-js')
@endpush
