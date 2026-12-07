@php $onDark = $dark ?? true; @endphp
<a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="{{ $s['site_name'] }} home">
    @if($s['logo'])
        <img src="{{ \App\Support\Media::url($s['logo']) }}" alt="{{ $s['site_name'] }}" class="h-9 w-auto lg:h-10" width="160" height="40">
    @else
        <span class="relative flex h-9 w-9 items-center justify-center overflow-hidden rounded-[11px] bg-brand text-white">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M5 7h6M5 12h10M5 17h14"/><circle cx="17" cy="7" r="2" fill="currentColor" stroke="none"/></svg>
        </span>
        <span class="font-display text-[1.2rem] font-semibold tracking-tight {{ $onDark ? 'text-white' : 'text-body' }}">{{ $s['site_name'] }}</span>
    @endif
</a>
