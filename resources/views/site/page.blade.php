@extends('layouts.site')

@section('content')
@include('partials.page-hero', ['icon' => ['about' => 'users', 'security' => 'shield-check', 'privacy-policy' => 'lock', 'terms' => 'scale', 'refund-policy' => 'receipt'][$page->slug] ?? 'file-text', 'title' => $page->title, 'subtitle' => $page->subtitle])
<article class="prose-site mx-auto max-w-3xl px-5 py-16 lg:py-20">{!! \App\Support\Media::md($page->body) !!}</article>
@if(!in_array($page->slug, ['privacy-policy', 'terms', 'refund-policy']))
    @include('partials.cta')
@endif
@endsection
