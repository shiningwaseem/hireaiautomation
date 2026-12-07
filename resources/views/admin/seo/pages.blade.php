@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Page meta')

@section('content')
<div class="mb-6 flex gap-4 rounded-[20px] border border-brand/20 bg-brand/5 p-5 text-sm leading-6">
    <span class="icon-chip">{!! Icons::svg('file-search', 'h-5 w-5') !!}</span>
    <p>Fixed pages are listed here. Services, industries, case studies, blog posts, pages and campaign pages each have their own <strong>SEO</strong> box on their edit screen. The <a href="{{ route('admin.seo.health') }}" class="font-semibold text-brand">SEO health</a> report shows every URL together.</p>
</div>

<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @foreach($pages as $key => $p)
        @php $m = $metas[$key] ?? null; $d = \App\Support\Seo::pageDefaults($key); $title = $m?->title ?: $d['title']; $desc = $m?->description ?: $d['description']; $noindex = $m ? $m->noindex : $d['noindex']; @endphp
        <a href="{{ route('admin.seo.pages.edit', $key) }}" class="kpi group flex flex-col">
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-3"><span class="icon-chip h-10 w-10 rounded-xl">{!! Icons::svg($p['icon'], 'h-5 w-5') !!}</span><span class="font-semibold">{{ $p['label'] }}</span></span>
                @if($noindex)<span class="status status-info">noindex</span>@elseif($m?->title && $m?->description)<span class="status status-good">Custom</span>@else<span class="status status-warn">Default</span>@endif
            </div>
            <p class="mt-4 line-clamp-1 text-[15px] text-[#1a0dab]">{{ $title }}</p>
            <p class="mt-1 line-clamp-2 text-[13px] leading-5 text-muted">{{ $desc }}</p>
            <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-brand">{!! Icons::svg('pencil', 'h-4 w-4') !!}Edit SEO</span>
        </a>
    @endforeach
</div>
@endsection
