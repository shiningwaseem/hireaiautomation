@use('App\Support\Icons')
@php
    $menu = $s->menu('nav_links');
    $needs = collect($menu)->map(fn ($l) => trim((string) parse_url($l['url'], PHP_URL_PATH), '/'));
    $megaServices = $needs->contains('services')
        ? \App\Models\Service::active()->ordered()->get(['title', 'slug', 'icon', 'eyebrow', 'summary', 'is_featured'])
        : collect();
    $megaIndustries = $needs->contains('industries')
        ? \App\Models\Industry::active()->ordered()->get(['title', 'slug', 'icon', 'summary'])
        : collect();
    $servicePicks = $megaServices->where('is_featured', true)->take(8);
    if ($servicePicks->count() < 8) {
        $servicePicks = $servicePicks->concat($megaServices->where('is_featured', false))->take(8);
    }
@endphp
{{-- Laptop widths (1024–1279px): tighter menu so logo, menu and call button fit on one line --}}
<style>@media (min-width:1024px) and (max-width:1279.98px){.nav-item{padding-left:.55rem;padding-right:.55rem}.nav-chev{display:none}[data-mega] .mega-panel.w-\[760px\]{width:690px}}</style>
<header class="site-header sticky top-0 z-40" data-header>
    <div class="mx-auto flex h-[76px] max-w-[1280px] items-center justify-between gap-4 px-5 transition-[height] duration-300 lg:px-8 [.is-scrolled_&]:h-[64px]">
        @include('partials.logo', ['dark' => true])

        <nav class="nav-capsule hidden lg:flex" aria-label="Main">
            @foreach($menu as $link)
                @php
                    $path = trim(parse_url($link['url'], PHP_URL_PATH) ?? '', '/');
                    $active = $path === '' ? request()->is('/') : request()->is($path, $path.'/*');
                    $mega = $path === 'services' && $servicePicks->isNotEmpty() ? 'services' : ($path === 'industries' && $megaIndustries->isNotEmpty() ? 'industries' : null);
                @endphp
                @if($mega)
                    <div class="group/mega relative" data-mega>
                        <a href="{{ url($link['url']) }}" @if($active) aria-current="page" @endif class="nav-item {{ $active ? 'nav-item-active' : '' }}" aria-haspopup="true">
                            {!! Icons::svg($link['icon'], 'nav-icon') !!}{{ $link['label'] }}{!! Icons::svg('chevron-down', 'nav-chev h-3.5 w-3.5 opacity-50 transition group-hover/mega:rotate-180 group-focus-within/mega:rotate-180') !!}
                        </a>
                        <div class="mega-panel {{ $mega === 'services' ? 'w-[760px]' : 'w-[560px]' }}" @if($mega === 'services') style="left:-6px;--tw-translate-x:0px" @endif>
                            <div class="overflow-hidden rounded-[22px] bg-white text-body shadow-[0_30px_80px_-20px_rgb(8_12_32/0.55)] ring-1 ring-black/5">
                                @if($mega === 'services')
                                    <div class="grid grid-cols-[1fr_230px]">
                                        <div class="grid grid-cols-2 gap-1 p-3">
                                            @foreach($servicePicks as $sv)
                                                <a href="{{ route('services.show', $sv->slug) }}" class="mega-link">
                                                    <span class="mega-icon">{!! Icons::svg($sv->icon ?: 'sparkles', 'h-[18px] w-[18px]') !!}</span>
                                                    <span class="min-w-0">
                                                        <span class="block text-sm font-semibold leading-5">{{ $sv->title }}</span>
                                                        <span class="mt-0.5 line-clamp-2 text-[13px] leading-[1.45] text-muted">{{ \Illuminate\Support\Str::limit(strip_tags((string) $sv->summary), 62) }}</span>
                                                    </span>
                                                </a>
                                            @endforeach
                                        </div>
                                        <div class="relative flex flex-col justify-between overflow-hidden bg-ink p-5 text-white">
                                            <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-brand/40 blur-3xl"></div>
                                            <div class="relative">
                                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-mint">{!! Icons::svg('clipboard-check', 'h-5 w-5') !!}</span>
                                                <p class="mt-4 font-display text-lg font-semibold leading-snug text-white">Not sure where to start?</p>
                                                <p class="mt-1.5 text-[13.5px] leading-relaxed text-white/65">We map your workflows and tell you what is worth automating first.</p>
                                            </div>
                                            <div class="relative mt-5 space-y-2">
                                                @if($s->visible('/audit'))
                                                    <a href="{{ url('/audit') }}" class="flex items-center justify-between rounded-xl bg-white px-3.5 py-2.5 text-sm font-semibold text-ink transition hover:bg-mist">Get a workflow audit{!! Icons::svg('arrow-up-right', 'h-4 w-4') !!}</a>
                                                @endif
                                                <a href="{{ url($link['url']) }}" class="flex items-center justify-between rounded-xl border border-white/15 px-3.5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/5">All {{ $megaServices->count() }} services{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</a>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="grid grid-cols-2 gap-1 p-3">
                                        @foreach($megaIndustries->take(8) as $in)
                                            <a href="{{ route('industries.show', $in->slug) }}" class="mega-link items-center">
                                                <span class="mega-icon">{!! Icons::svg($in->icon ?: 'building-2', 'h-[18px] w-[18px]') !!}</span>
                                                <span class="text-[14.5px] font-semibold leading-5">{{ $in->title }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                    <a href="{{ url($link['url']) }}" class="flex items-center justify-between border-t border-line bg-mist px-6 py-3.5 text-sm font-semibold text-brand transition hover:bg-[#EDF0FA]">See how we work with each industry{!! Icons::svg('arrow-right', 'h-4 w-4') !!}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ url($link['url']) }}" @if($active) aria-current="page" @endif class="nav-item {{ $active ? 'nav-item-active' : '' }}">{!! Icons::svg($link['icon'], 'nav-icon') !!}{{ $link['label'] }}</a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-1.5">
            @if($s->whatsappUrl())
                <a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="hidden h-10 w-10 items-center justify-center rounded-full text-white/70 transition hover:bg-white/10 hover:text-white xl:inline-flex" aria-label="WhatsApp">{!! Icons::svg('brand-whatsapp', 'h-[18px] w-[18px]') !!}</a>
            @endif
            <a href="{{ url($s['cta_primary_url']) }}" class="header-cta hidden sm:inline-flex">
                <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-mint opacity-60"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-mint"></span></span>
                {{ $s['cta_primary_text'] }}
            </a>
            <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white hover:bg-white/10 lg:hidden" data-toggle="mobile-nav" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav">
                {!! Icons::svg('menu', 'h-5 w-5') !!}
            </button>
        </div>
    </div>

    <div id="mobile-nav" class="hidden max-h-[calc(100dvh-64px)] overflow-y-auto border-t border-white/10 bg-ink lg:hidden">
        <nav class="mx-auto flex max-w-[1240px] flex-col gap-1 px-4 py-4" aria-label="Mobile">
            @foreach($menu as $link)
                @php $path = trim(parse_url($link['url'], PHP_URL_PATH) ?? '', '/'); $sub = $path === 'services' ? $servicePicks : ($path === 'industries' ? $megaIndustries->take(8) : null); @endphp
                @if($sub && $sub->isNotEmpty())
                    <details class="group/m rounded-2xl">
                        <summary class="mobile-item cursor-pointer list-none">
                            <span class="mobile-icon">{!! Icons::svg($link['icon'], 'h-[18px] w-[18px]') !!}</span>
                            <span class="flex-1">{{ $link['label'] }}</span>
                            {!! Icons::svg('chevron-down', 'h-4 w-4 text-white/40 transition group-open/m:rotate-180') !!}
                        </summary>
                        <div class="mb-2 ml-[52px] mt-1 flex flex-col border-l border-white/10 pl-3">
                            @foreach($sub as $item)
                                <a href="{{ $path === 'services' ? route('services.show', $item->slug) : route('industries.show', $item->slug) }}" class="rounded-lg px-3 py-2 text-[15px] text-white/70 hover:bg-white/5 hover:text-white">{{ $item->title }}</a>
                            @endforeach
                            <a href="{{ url($link['url']) }}" class="rounded-lg px-3 py-2 text-[15px] font-semibold text-white">View all</a>
                        </div>
                    </details>
                @else
                    <a href="{{ url($link['url']) }}" class="mobile-item">
                        <span class="mobile-icon">{!! Icons::svg($link['icon'], 'h-[18px] w-[18px]') !!}</span>
                        <span class="flex-1">{{ $link['label'] }}</span>
                        {!! Icons::svg('chevron-right', 'h-4 w-4 text-white/30') !!}
                    </a>
                @endif
            @endforeach
            <a href="{{ url($s['cta_primary_url']) }}" class="btn-primary btn-lg mt-3">{!! Icons::svg('calendar-check', 'h-4 w-4') !!}{{ $s['cta_primary_text'] }}</a>
        </nav>
    </div>
</header>
