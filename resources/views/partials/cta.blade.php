@use('App\Support\Icons')
<section class="px-5 py-20 lg:px-8 lg:py-24">
    <div class="ink mx-auto max-w-[1240px] rounded-[32px] px-6 py-14 sm:px-12 lg:px-16 lg:py-16">
        <div class="lanes pointer-events-none absolute inset-0 -z-10"></div>
        <div class="glow-a pointer-events-none absolute inset-0 -z-10"></div>
        <div class="grid items-center gap-10 lg:grid-cols-[1.4fr_1fr]">
            <div>
                <h2 class="t-h2">{{ $s['final_cta_title'] }}</h2>
                <p class="mt-4 max-w-xl text-lg leading-8 text-white/70">{{ $s['final_cta_text'] }} {{ $s['price_range'] }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row lg:flex-col lg:items-stretch">
                <a href="{{ url($s['cta_primary_url']) }}" class="btn-white btn-lg">{!! Icons::svg('calendar-check', 'h-5 w-5 text-brand') !!}{{ $s['cta_primary_text'] }}</a>
                @if($s->whatsappUrl())
                    <a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="btn-ghost-dark btn-lg">{!! Icons::svg('brand-whatsapp', 'h-5 w-5 text-mint') !!}Message us on WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</section>
