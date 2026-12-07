{{--
    @include('partials.lead-form', ['source' => 'contact', 'booking' => false, 'compact' => false, 'button' => 'Send', 'campaign' => null, 'service' => null, 'services' => collect()])
--}}
@use('App\Support\Icons')
@php
    $booking = $booking ?? false;
    $compact = $compact ?? false;
    $services = $services ?? collect();
    $showServices = empty($service) && $services->count() && ! $compact;
    $minDate = now()->addDay()->format('Y-m-d');
    $src = $source ?? 'contact';
@endphp
<form method="POST" action="{{ route('leads.store') }}" class="space-y-4" data-lead-form>
    @csrf
    <input type="hidden" name="source" value="{{ $src }}">
    @if(!empty($campaign))<input type="hidden" name="campaign_id" value="{{ $campaign->id }}">@endif
    @if(!empty($service))<input type="hidden" name="service_interest" value="{{ $service }}">@endif
    <input type="hidden" name="timezone" value="" data-tz>
    <div class="hidden" aria-hidden="true"><input type="text" name="company_site" tabindex="-1" autocomplete="off"></div>

    @if($errors->any())
        <div class="flex gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700" role="alert">
            {!! Icons::svg('triangle-alert', 'h-5 w-5 shrink-0') !!}
            <div>@foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach</div>
        </div>
    @endif

    @if($showServices)
        <fieldset>
            <legend class="label">What do you need?</legend>
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach($services as $sv)
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-line px-3.5 py-3 text-sm font-medium transition has-[:checked]:border-brand has-[:checked]:bg-brand/5 has-[:checked]:text-brand">
                        <input type="radio" name="service_interest" value="{{ $sv->title }}" class="sr-only" @checked(old('service_interest', request('service')) === $sv->title)>
                        {!! Icons::svg($sv->icon, 'h-[18px] w-[18px] shrink-0') !!}<span>{{ $sv->title }}</span>
                    </label>
                @endforeach
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-line px-3.5 py-3 text-sm font-medium transition has-[:checked]:border-brand has-[:checked]:bg-brand/5 has-[:checked]:text-brand">
                    <input type="radio" name="service_interest" value="Something else" class="sr-only" @checked(old('service_interest') === 'Something else')>
                    {!! Icons::svg('circle-help', 'h-[18px] w-[18px] shrink-0') !!}<span>Something else</span>
                </label>
            </div>
        </fieldset>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="label" for="lf-name-{{ $src }}">Full name</label>
            <input id="lf-name-{{ $src }}" name="name" value="{{ old('name') }}" required class="input" autocomplete="name">
        </div>
        <div>
            <label class="label" for="lf-email-{{ $src }}">Work email</label>
            <input id="lf-email-{{ $src }}" type="email" name="email" value="{{ old('email') }}" required class="input" autocomplete="email">
        </div>
        <div>
            <label class="label" for="lf-company-{{ $src }}">Company <span class="font-normal text-muted">(optional)</span></label>
            <input id="lf-company-{{ $src }}" name="company" value="{{ old('company') }}" class="input" autocomplete="organization">
        </div>
        <div>
            <label class="label" for="lf-phone-{{ $src }}">Phone or WhatsApp <span class="font-normal text-muted">(optional)</span></label>
            <input id="lf-phone-{{ $src }}" name="phone" value="{{ old('phone') }}" class="input" autocomplete="tel">
        </div>

        @unless($compact)
            <div>
                <label class="label" for="lf-budget-{{ $src }}">Budget in USD</label>
                <select id="lf-budget-{{ $src }}" name="budget" class="input">
                    <option value="">Choose a range</option>
                    @foreach($s->lines('budget_options') as $b)<option @selected(old('budget') === $b)>{{ $b }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="label" for="lf-country-{{ $src }}">Country</label>
                <input id="lf-country-{{ $src }}" name="country" value="{{ old('country') }}" class="input" autocomplete="country-name">
            </div>
        @endunless

        @if($booking)
            <div>
                <label class="label" for="lf-date">Preferred date</label>
                <input id="lf-date" type="date" name="preferred_date" min="{{ $minDate }}" value="{{ old('preferred_date') }}" required class="input">
            </div>
            <div>
                <label class="label" for="lf-time">Preferred time (your timezone)</label>
                <select id="lf-time" name="preferred_time" required class="input">
                    @foreach($s->lines('booking_times') as $t)<option @selected(old('preferred_time') === $t)>{{ $t }}</option>@endforeach
                </select>
            </div>
        @endif
    </div>

    <div>
        <label class="label" for="lf-msg-{{ $src }}">{{ $booking ? 'What should we cover on the call?' : 'Tell us about the project' }}</label>
        <textarea id="lf-msg-{{ $src }}" name="message" rows="{{ $compact ? 3 : 4 }}" class="input" placeholder="The workflow or project, the tools you use today, and your timeline">{{ old('message') }}</textarea>
    </div>

    <button class="btn-primary btn-lg w-full">{!! Icons::svg($booking ? 'calendar-check' : 'send', 'h-5 w-5') !!}{{ $button ?? 'Send message' }}</button>
    <p class="flex items-center justify-center gap-2 text-center text-[13px] text-muted">{!! Icons::svg('lock', 'h-3.5 w-3.5') !!}We reply within one business day. Your details stay private.</p>
</form>
