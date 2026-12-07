{{-- @include('partials.section-head', ['kicker' => '', 'icon' => '', 'title' => '', 'subtitle' => '', 'align' => 'left', 'dark' => false]) --}}
@php $center = ($align ?? 'left') === 'center'; $dark = $dark ?? false; $kicker = $kicker ?? ($eyebrow ?? null); @endphp
<div class="{{ $center ? 'mx-auto max-w-3xl text-center' : 'max-w-2xl' }}">
    @if(!empty($kicker))
        <p class="{{ $dark ? 'kicker-dark' : 'kicker' }}">@if(!empty($icon)){!! \App\Support\Icons::svg($icon, 'h-4 w-4') !!}@endif{{ \Illuminate\Support\Str::ucfirst(\Illuminate\Support\Str::lower($kicker)) }}</p>
    @endif
    @if(!empty($title))<h2 class="t-h2 mt-3">{{ $title }}</h2>@endif
    @if(!empty($subtitle))<p class="t-lead mt-4 {{ $dark ? 'text-white/65' : '' }}">{{ $subtitle }}</p>@endif
</div>
