@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
<section class="ink">
    <div class="lanes pointer-events-none absolute inset-0 -z-10"></div>
    <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
    <div class="mx-auto grid max-w-[1240px] gap-12 px-5 pb-20 pt-12 lg:grid-cols-[1.1fr_1fr] lg:px-8 lg:pt-16">
        <div>
            <p class="kicker-dark">{!! Icons::svg('clipboard-check', 'h-4 w-4 text-mint') !!}{{ $s['audit_title'] }}</p>
            <h1 class="t-h1 mt-4">A {{ $s->money($s['audit_price']) }} audit of one workflow</h1>
            <p class="mt-5 max-w-xl text-lg leading-8 text-white/70">In {{ $s['audit_days'] }} business days you get a written build plan, a risk list and a fixed price quote. {{ $s['audit_credit_note'] }}</p>

            <h2 class="mt-12 text-lg font-semibold">What you get</h2>
            <ul class="mt-5 space-y-3.5">
                @foreach($s->lines('audit_deliverables') as $d)
                    <li class="flex gap-3 text-white/85">{!! Icons::svg('file-check', 'mt-0.5 h-5 w-5 shrink-0 text-mint') !!}{{ $d }}</li>
                @endforeach
            </ul>

            <ol class="mt-12 grid gap-3 sm:grid-cols-2">
                @foreach([['credit-card', 'Pay the audit fee', 'Secure checkout. We reply within one business day.'], ['upload', 'Share process docs', 'Screenshots, a written procedure, a sample queue. No sensitive data.'], ['scan-search', 'We map and plan', 'We study the workflow and design the build, milestones and risks.'], ['calendar-check', 'Review on a call', 'You get the plan and fixed quote, and we walk through it together.']] as $i => [$ic, $h, $b])
                    <li class="rounded-[20px] border border-white/10 bg-white/[0.04] p-5">
                        <div class="flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-sm font-semibold">{{ $i + 1 }}</span>{!! Icons::svg($ic, 'h-4 w-4 text-white/50') !!}</div>
                        <p class="mt-4 font-semibold">{{ $h }}</p><p class="mt-1 text-[14.5px] leading-6 text-white/60">{{ $b }}</p>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="lg:pt-2">
            <div class="panel p-7 text-body shadow-lift lg:sticky lg:top-28 lg:p-8">
                @if(request('cancelled'))
                    <p class="mb-5 flex gap-2 rounded-2xl bg-amber-50 p-4 text-sm text-amber-800">{!! Icons::svg('info', 'h-5 w-5 shrink-0') !!}<span>Payment was cancelled. Try again below, or <a href="{{ route('book') }}" class="font-semibold underline">book a free call</a> first.</span></p>
                @endif
                <div class="flex items-end justify-between gap-4">
                    <h2 class="text-xl font-semibold">Start your audit</h2>
                    <p class="font-display text-4xl font-semibold tracking-tight">{{ $s->money($s['audit_price']) }}</p>
                </div>
                <p class="mt-1 text-sm text-muted">One-time fee in USD. {{ $s['audit_credit_note'] }}</p>

                <form method="POST" action="{{ route('audit.checkout') }}" class="mt-7 space-y-4">
                    @csrf
                    <div class="hidden" aria-hidden="true"><input type="text" name="company_site" tabindex="-1" autocomplete="off"></div>
                    @if($errors->any())<div class="flex gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700" role="alert">{!! Icons::svg('triangle-alert', 'h-5 w-5 shrink-0') !!}<div>@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div></div>@endif
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="label" for="a-name">Full name</label><input id="a-name" name="name" value="{{ old('name') }}" required class="input" autocomplete="name"></div>
                        <div><label class="label" for="a-email">Work email</label><input id="a-email" type="email" name="email" value="{{ old('email') }}" required class="input" autocomplete="email"></div>
                        <div><label class="label" for="a-company">Company</label><input id="a-company" name="company" value="{{ old('company') }}" class="input" autocomplete="organization"></div>
                        <div><label class="label" for="a-phone">Phone or WhatsApp</label><input id="a-phone" name="phone" value="{{ old('phone') }}" class="input" autocomplete="tel"></div>
                    </div>
                    <div><label class="label" for="a-wf">Which workflow should we audit?</label><textarea id="a-wf" name="workflow" rows="4" required class="input" placeholder="e.g. We check 200 insurance eligibility requests a week across three portals">{{ old('workflow') }}</textarea></div>
                    <button class="btn-primary btn-lg w-full">{!! Icons::svg($s['stripe_secret_key'] ? 'credit-card' : 'send', 'h-5 w-5') !!}{{ $s['stripe_secret_key'] ? 'Continue to secure payment' : 'Request the audit' }}</button>
                    <p class="flex items-center justify-center gap-2 text-[13px] text-muted">{!! Icons::svg('lock', 'h-3.5 w-3.5') !!}{{ $s['stripe_secret_key'] ? 'Payment is processed by Stripe.' : 'We will email you an invoice within one business day.' }}</p>
                </form>
                <p class="mt-6 border-t border-line pt-5 text-center text-sm text-muted">Prefer to talk first? <a href="{{ route('book') }}" class="font-semibold text-brand">Book a free 20 minute call</a></p>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-[1240px] px-5 py-20 lg:px-8">
    <div class="panel flex flex-col gap-5 p-7 sm:flex-row sm:items-center lg:p-9">
        <span class="icon-chip h-14 w-14 rounded-[18px]">{!! Icons::svg('handshake', 'h-7 w-7') !!}</span>
        <div><h2 class="text-xl font-semibold">After the audit</h2><p class="mt-1.5 leading-7 text-muted">{{ $s['price_range'] }} {{ $s['payment_terms'] }} {{ $s['warranty_text'] }}</p></div>
    </div>
</section>

@if($faqs->count())
    <section class="mx-auto max-w-3xl px-5 pb-20">
        @include('partials.section-head', ['kicker' => 'Questions', 'icon' => 'circle-help', 'title' => 'About the audit'])
        <div class="mt-8">@include('partials.faq', ['faqs' => $faqs])</div>
    </section>
@endif
@endsection
