@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@include('partials.page-hero', ['icon' => 'mail', 'title' => "Let's talk about your project", 'subtitle' => 'Tell us what you need. We reply within one business day with next steps.'])

<section class="mx-auto grid max-w-[1240px] gap-8 px-5 py-16 lg:grid-cols-[1.5fr_1fr] lg:px-8 lg:py-20">
    <div class="panel p-6 lg:p-9">
        @include('partials.lead-form', ['source' => 'contact', 'services' => $services, 'button' => 'Send message', 'service' => null])
    </div>
    <aside class="space-y-3">
        @foreach(array_filter([
            $s['contact_email'] ? ['mail', 'Email', $s['contact_email'], 'mailto:'.$s['contact_email']] : null,
            $s['phone'] ? ['phone', 'Phone', $s['phone'], 'tel:'.preg_replace('/[^\d+]/', '', $s['phone'])] : null,
            $s->whatsappUrl() ? ['brand-whatsapp', 'WhatsApp', 'Chat with us now', $s->whatsappUrl()] : null,
            $s['business_hours'] ? ['clock', 'Hours', $s['business_hours'], null] : null,
            $s['address'] ? ['map-pin', 'Address', $s['address'], null] : null,
        ]) as [$ic, $label, $val, $href])
            <{{ $href ? 'a' : 'div' }} @if($href) href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif @endif class="tile flex items-center gap-4 py-5 {{ $href ? 'group' : '' }}">
                <span class="icon-chip">{!! Icons::svg($ic, 'h-5 w-5') !!}</span>
                <span class="min-w-0"><span class="block text-sm text-muted">{{ $label }}</span><span class="block font-semibold group-hover:text-brand">{!! nl2br(e($val)) !!}</span></span>
            </{{ $href ? 'a' : 'div' }}>
        @endforeach
        <a href="{{ route('book') }}" class="btn-primary btn-lg w-full">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}{{ $s['cta_primary_text'] }}</a>
    </aside>
</section>
@endsection
