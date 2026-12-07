@use('App\Support\Icons')
{{-- Inner-page hero: ink band with breadcrumbs --}}
@php $crumbs = \App\Support\Seo::get()->crumbs; @endphp
<section class="ink">
    <div class="lanes pointer-events-none absolute inset-0 -z-10"></div>
    <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
    <div class="mx-auto max-w-[1240px] px-5 pb-16 pt-10 lg:px-8 lg:pb-20 lg:pt-12">
        @if($crumbs)
            <nav aria-label="Breadcrumb" class="mb-8 flex flex-wrap items-center gap-1.5 text-sm text-white/55">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 hover:text-white">{!! Icons::svg('house', 'h-3.5 w-3.5') !!}Home</a>
                @foreach($crumbs as $c)
                    {!! Icons::svg('chevron-right', 'h-3.5 w-3.5 text-white/30') !!}
                    @if($loop->last)<span class="text-white/85" aria-current="page">{{ \Illuminate\Support\Str::limit($c['label'], 48) }}</span>@else<a href="{{ $c['url'] }}" class="hover:text-white">{{ $c['label'] }}</a>@endif
                @endforeach
            </nav>
        @endif
        <div class="max-w-3xl">
            @if(!empty($icon))<span class="icon-chip-dark mb-6">{!! Icons::svg($icon, 'h-5 w-5') !!}</span>@endif
            <h1 class="t-h1">{{ $title }}</h1>
            @if(!empty($subtitle))<p class="mt-5 max-w-2xl text-lg leading-8 text-white/70">{{ $subtitle }}</p>@endif
            @if(!empty($ctas))
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ url($s['cta_primary_url']) }}" class="btn-primary btn-lg">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}{{ $s['cta_primary_text'] }}</a>
                    @if($s->bool('audit_enabled'))<a href="{{ route('audit') }}" class="btn-ghost-dark btn-lg">{!! Icons::svg('clipboard-check', 'h-5 w-5') !!}{{ $s['cta_secondary_text'] }}</a>@endif
                </div>
            @endif
            {{ $slot ?? '' }}
        </div>
    </div>
</section>
