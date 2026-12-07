@extends('layouts.site')
@use('App\Support\Icons')

@section('content')
@include('partials.page-hero', ['icon' => 'chart-line', 'title' => 'What does one repetitive workflow cost you?', 'subtitle' => 'Move the sliders to estimate the yearly cost today and what automating most of it could save.'])

<section class="mx-auto grid max-w-[1240px] gap-6 px-5 py-16 lg:grid-cols-[1fr_1.05fr] lg:px-8 lg:py-20" data-roi>
    <div class="panel space-y-7 p-7 lg:p-9">
        @foreach([
            ['people', 'users', 'People doing this task', 3, 1, 200, 1, ''],
            ['hours', 'clock', 'Hours each person spends on it per week', 10, 1, 40, 1, 'h'],
            ['rate', 'dollar-sign', 'Fully loaded hourly cost (USD)', 35, 10, 200, 1, '$'],
            ['auto', 'bot', 'Share of the work an agent can take', 60, 10, 90, 5, '%'],
            ['cost', 'receipt', 'One-time build cost (USD)', 12000, 1000, 60000, 500, '$'],
        ] as [$key, $ic, $label, $val, $min, $max, $step, $unit])
            <div>
                <div class="flex items-center justify-between gap-4">
                    <label for="roi-{{ $key }}" class="flex items-center gap-2.5 text-[15px] font-medium">{!! Icons::svg($ic, 'h-4 w-4 text-brand') !!}{{ $label }}</label>
                    <span class="rounded-full bg-mist px-3 py-1 text-sm font-semibold tabular-nums"><span data-out="{{ $key }}">{{ $val }}</span>{{ in_array($unit, ['%', 'h']) ? $unit : '' }}</span>
                </div>
                <input id="roi-{{ $key }}" type="range" min="{{ $min }}" max="{{ $max }}" step="{{ $step }}" value="{{ $val }}" data-in="{{ $key }}" class="mt-3 w-full accent-[rgb(var(--brand))]">
            </div>
        @endforeach
    </div>

    <div class="space-y-6">
        <div class="ink rounded-[28px] p-8 lg:p-10">
            <div class="lanes pointer-events-none absolute inset-0 -z-10"></div>
            <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
            <p class="flex items-center gap-2 text-[15px] text-white/65">{!! Icons::svg('piggy-bank', 'h-4 w-4 text-mint') !!}Estimated yearly savings</p>
            <p class="mt-2 font-display text-6xl font-semibold tabular-nums tracking-tight" data-res="savings">$0</p>
            <dl class="mt-10 grid grid-cols-2 gap-6">
                @foreach([['hours', 'timer', 'Hours saved per year'], ['current', 'banknote', 'Cost of the task today'], ['payback', 'calendar', 'Payback period'], ['roi', 'trending-up', 'Three-year return']] as [$k, $ic, $l])
                    <div><dt class="flex items-center gap-2 text-sm text-white/60">{!! Icons::svg($ic, 'h-4 w-4') !!}{{ $l }}</dt><dd class="mt-1 font-display text-2xl font-semibold tabular-nums" data-res="{{ $k }}">–</dd></div>
                @endforeach
            </dl>
            <p class="mt-8 text-[13px] text-white/45">A rough estimate based on 48 working weeks. Real results depend on the workflow.</p>
        </div>

        <div class="panel p-7 lg:p-8">
            <h2 class="flex items-center gap-2 text-lg font-semibold">{!! Icons::svg('mail', 'h-5 w-5 text-brand') !!}Get a real quote for this workflow</h2>
            <p class="mt-1 text-[15px] text-muted">We'll reply with a fixed-price range based on these numbers.</p>
            <form method="POST" action="{{ route('leads.store') }}" class="mt-5 space-y-3">
                @csrf
                <input type="hidden" name="source" value="tool">
                <input type="hidden" name="service_interest" value="ROI calculator">
                <input type="hidden" name="message" value="" data-roi-summary>
                <div class="hidden" aria-hidden="true"><input type="text" name="company_site" tabindex="-1" autocomplete="off"></div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <input name="name" required placeholder="Full name" class="input" aria-label="Full name" autocomplete="name">
                    <input name="email" type="email" required placeholder="Work email" class="input" aria-label="Work email" autocomplete="email">
                </div>
                <input name="company" placeholder="Company (optional)" class="input" aria-label="Company" autocomplete="organization">
                <button class="btn-primary w-full">{!! Icons::svg('send', 'h-4 w-4') !!}Send me a quote</button>
            </form>
        </div>
    </div>
</section>
@endsection
