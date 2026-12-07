@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'SEO: '.$cfg['label'])

@section('content')
@php $url = route($cfg['route']); @endphp
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.seo.pages') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand">{!! Icons::svg('arrow-left', 'h-4 w-4') !!}Page meta</a>
    <a href="{{ $url }}" target="_blank" class="btn-secondary btn-sm">{!! Icons::svg('external-link', 'h-4 w-4') !!}{{ \Illuminate\Support\Str::after($url, url('/')) ?: '/' }}</a>
</div>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.seo.pages.update', $key) }}" class="grid gap-6 xl:grid-cols-[1fr_400px]" data-seo-form data-kind="{{ strtolower($cfg['label']) }} page" data-fallback-title="{{ $defaults['title'] }}" data-fallback-desc="{{ $defaults['description'] }}">
    @csrf @method('PUT')
    <div class="space-y-6">
        <div class="admin-card">
            <div class="mb-5 flex items-center justify-between gap-2">
                <h2 class="flex items-center gap-2 font-semibold">{!! Icons::svg('search', 'h-5 w-5 text-brand') !!}Search result</h2>
                <button type="button" class="btn-secondary btn-sm" data-ai-generate data-endpoint="{{ route('admin.seo.ai') }}">{!! Icons::svg('wand-sparkles', 'h-4 w-4 text-brand') !!}Generate with AI</button>
            </div>
            <div class="grid gap-5">
                @include('admin.partials.field', ['name' => 'title', 'f' => ['label' => 'Meta title', 'type' => 'seo_title', 'help' => 'Empty = "'.$defaults['title'].'"'], 'value' => $meta->title, 'full' => true])
                @include('admin.partials.field', ['name' => 'description', 'f' => ['label' => 'Meta description', 'type' => 'seo_description', 'help' => 'Empty = the default description for this page.'], 'value' => $meta->description, 'full' => true])
                <div class="grid gap-5 sm:grid-cols-2">
                    @include('admin.partials.field', ['name' => 'focus_keyword', 'f' => ['label' => 'Focus keyword', 'type' => 'text'], 'value' => $meta->focus_keyword])
                    @include('admin.partials.field', ['name' => 'keywords', 'f' => ['label' => 'Meta keywords (optional)', 'type' => 'text', 'help' => 'Comma separated. Google ignores this; some other engines read it.'], 'value' => $meta->keywords])
                </div>
            </div>
        </div>
        <div class="admin-card">
            <h2 class="mb-5 flex items-center gap-2 font-semibold">{!! Icons::svg('send', 'h-5 w-5 text-brand') !!}Social sharing</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                @include('admin.partials.field', ['name' => 'og_title', 'f' => ['label' => 'Share title (Facebook, LinkedIn, X)', 'type' => 'text', 'help' => 'Empty = meta title'], 'value' => $meta->og_title])
                @include('admin.partials.field', ['name' => 'og_image', 'f' => ['label' => 'Share image (1200×630)', 'type' => 'image'], 'value' => $meta->og_image])
                @include('admin.partials.field', ['name' => 'og_description', 'f' => ['label' => 'Share description', 'type' => 'textarea'], 'value' => $meta->og_description])
            </div>
        </div>
        <div class="admin-card">
            <h2 class="mb-5 flex items-center gap-2 font-semibold">{!! Icons::svg('settings', 'h-5 w-5 text-brand') !!}Advanced</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                @include('admin.partials.field', ['name' => 'canonical', 'f' => ['label' => 'Canonical URL', 'type' => 'text', 'help' => 'Empty = this page\'s own URL (recommended).', 'rules' => ''], 'value' => $meta->canonical, 'full' => true])
                @include('admin.partials.field', ['name' => 'noindex', 'f' => ['label' => 'Hide from search engines (noindex)', 'type' => 'bool'], 'value' => $meta->exists ? $meta->noindex : $defaults['noindex']])
                @include('admin.partials.field', ['name' => 'nofollow', 'f' => ['label' => 'Ask engines not to follow links (nofollow)', 'type' => 'bool'], 'value' => $meta->nofollow])
            </div>
        </div>
    </div>
    <div class="space-y-6 xl:sticky xl:top-24 xl:self-start">
        <div class="admin-card">@include('admin.partials.serp', ['url' => $url])</div>
        <div class="admin-card">
            <button class="btn-primary w-full">{!! Icons::svg('save', 'h-4 w-4') !!}Save SEO</button>
            @if($meta->updated_at)<p class="mt-3 text-center text-xs text-muted">Last saved {{ $meta->updated_at->diffForHumans() }}</p>@endif
        </div>
    </div>
</form>
@endsection

@push('scripts')
    @include('admin.partials.seo-js')
@endpush
