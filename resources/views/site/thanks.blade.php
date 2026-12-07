@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
<section class="ink">
    <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
    <div class="mx-auto max-w-2xl px-5 py-28 text-center">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-mint text-ink">{!! Icons::svg('check', 'h-8 w-8', 2.5) !!}</span>
        <h1 class="t-h1 mt-7">Thank you. It's with us.</h1>
        <p class="mt-5 text-lg leading-8 text-white/70">{{ session('thanks_note', 'We have your message and will reply within one business day.') }}</p>
        <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">
            @if($s->whatsappUrl())<a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="btn-white btn-lg">{!! Icons::svg('brand-whatsapp', 'h-5 w-5 text-[#25D366]') !!}Need it faster? WhatsApp us</a>@endif
            <a href="{{ route('portfolio') }}" class="btn-ghost-dark btn-lg">{!! Icons::svg('briefcase', 'h-5 w-5') !!}See our work</a>
        </div>
    </div>
</section>
@endsection
