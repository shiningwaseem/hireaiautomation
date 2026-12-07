@extends('layouts.site')
@use('App\Support\Icons')

@push('scripts')
    <script src="{{ asset('js/book.js') }}?v=1" defer></script>
@endpush

@section('content')
<section class="ink">
    <div class="lanes pointer-events-none absolute inset-0 -z-10"></div>
    <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
    <div class="mx-auto grid max-w-[1240px] gap-12 px-5 pb-20 pt-12 lg:grid-cols-[0.9fr_1.1fr] lg:px-8 lg:pt-16">
        <div>
            <p class="kicker-dark">{!! Icons::svg('clock', 'h-4 w-4 text-mint') !!}Free, 20 minutes, no pitch</p>
            <h1 class="t-h1 mt-4">{{ $s['booking_title'] }}</h1>
            <p class="mt-5 text-lg leading-8 text-white/70">{{ $s['booking_intro'] }}</p>
            <ol class="mt-10 space-y-5">
                @foreach([['search', 'We learn what you want to build or automate'], ['scale', 'We tell you honestly whether it is a fit'], ['receipt', 'You leave with a price range and a next step']] as [$ic, $txt])
                    <li class="flex items-center gap-4"><span class="icon-chip-dark">{!! Icons::svg($ic, 'h-5 w-5') !!}</span><span class="text-white/85">{{ $txt }}</span></li>
                @endforeach
            </ol>
            <div class="mt-10 flex flex-wrap gap-3">
                @if($s['contact_email'])<a href="mailto:{{ $s['contact_email'] }}" class="tag-dark py-1.5 hover:text-white">{!! Icons::svg('mail', 'h-4 w-4') !!}{{ $s['contact_email'] }}</a>@endif
                @if($s->whatsappUrl())<a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="tag-dark py-1.5 hover:text-white">{!! Icons::svg('brand-whatsapp', 'h-4 w-4 text-mint') !!}WhatsApp</a>@endif
            </div>
        </div>
        <div class="panel p-6 text-body shadow-lift lg:p-8">
            @if($mode === 'calendly')
                <iframe src="{{ $s['calendly_url'] }}" title="Schedule a call" class="h-[720px] w-full rounded-2xl" loading="lazy"></iframe>
                <p class="mt-4 text-center text-sm text-muted">Prefer a form? <a href="{{ route('contact') }}" class="font-semibold text-brand">Send a message</a></p>
            @elseif($mode === 'calendar')
                <div class="hx-book" data-book data-endpoint="{{ route('book.store') }}" data-slots-url="{{ route('book.slots') }}" data-duration="{{ $duration }}">
                    <script type="application/json" data-book-slots>@json($slots)</script>
                    <div data-step="pick">
                        <h2 class="flex items-center gap-2 text-xl font-semibold">{!! Icons::svg('calendar', 'h-5 w-5 text-brand') !!}Pick a day and time</h2>
                        <p class="mt-1 text-sm text-muted">{{ $duration }} minute video call. Times are in your time zone: <strong class="text-body" data-book-tz>your local time</strong>.</p>
                        <div class="hx-book-days" data-book-days role="tablist" aria-label="Choose a day"></div>
                        <div class="hx-book-times" data-book-times aria-live="polite"></div>
                        <p class="hx-book-empty" data-book-empty hidden>No free times in the next few days. <a href="{{ route('contact') }}" class="font-semibold text-brand">Send us a message</a> and we will find a time.</p>
                        <noscript><p class="mt-6 text-sm text-muted">Booking needs JavaScript. <a href="{{ route('contact') }}" class="font-semibold text-brand">Send us a message</a> instead.</p></noscript>
                    </div>
                    <form data-step="details" hidden data-no-lock class="hx-book-form" novalidate>
                        <button type="button" class="hx-book-back" data-book-back>{!! Icons::svg('arrow-left', 'h-4 w-4') !!}Change time</button>
                        <div class="hx-book-when">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}<span data-book-when></span></div>
                        <input type="text" name="company_site" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <input type="hidden" name="slot" value="">
                        <input type="hidden" name="timezone" value="">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div><label class="label" for="bk-name">Your name</label><input id="bk-name" name="name" required autocomplete="name" class="input"></div>
                            <div><label class="label" for="bk-email">Work email</label><input id="bk-email" name="email" type="email" required autocomplete="email" class="input"></div>
                            <div><label class="label" for="bk-company">Company or website</label><input id="bk-company" name="company" autocomplete="organization" class="input"></div>
                            <div><label class="label" for="bk-phone">Phone / WhatsApp <span class="text-muted">(optional)</span></label><input id="bk-phone" name="phone" type="tel" autocomplete="tel" class="input"></div>
                        </div>
                        <div class="mt-3">
                            <label class="label" for="bk-topic">What would you like to talk about?</label>
                            <select id="bk-topic" name="service_interest" class="input">
                                <option value="">Choose one (optional)</option>
                                @foreach($services as $sv)<option value="{{ $sv->title }}">{{ $sv->title }}</option>@endforeach
                                <option value="Not sure yet">Not sure yet</option>
                            </select>
                        </div>
                        <div class="mt-3">
                            <label class="label" for="bk-msg">Anything we should read before the call? <span class="text-muted">(optional)</span></label>
                            <textarea id="bk-msg" name="message" rows="3" class="input" placeholder="The task you want to automate, tools you use, rough volume…"></textarea>
                        </div>
                        <p class="hx-book-error" data-book-error hidden role="alert"></p>
                        <button type="submit" class="btn-primary btn-lg mt-4 w-full">{!! Icons::svg('calendar-check', 'h-5 w-5') !!}Confirm my call</button>
                        <p class="mt-3 flex items-center justify-center gap-1.5 text-center text-[13px] text-muted">{!! Icons::svg('lock', 'h-3.5 w-3.5') !!}Free. You get a calendar invite by email.</p>
                    </form>
                </div>
            @else
                <h2 class="flex items-center gap-2 text-xl font-semibold">{!! Icons::svg('calendar', 'h-5 w-5 text-brand') !!}Pick a time that works</h2>
                <p class="mb-6 mt-1 text-sm text-muted">We confirm by email with a calendar invite.</p>
                @include('partials.lead-form', ['source' => 'book', 'booking' => true, 'services' => $services, 'button' => 'Request my call', 'service' => null])
            @endif
        </div>
    </div>
</section>
@endsection
