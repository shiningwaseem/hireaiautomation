<header class="border-b border-white/[0.07] bg-ink">
    <div class="mx-auto flex h-[68px] max-w-[1240px] items-center justify-between px-5 lg:px-8">
        @include('partials.logo', ['dark' => true])
        @if($s->whatsappUrl())
            <a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-white/15 px-4 py-2 text-sm font-medium text-white/85 hover:border-white/35">
                {!! \App\Support\Icons::svg('brand-whatsapp', 'h-4 w-4 text-mint') !!} <span class="hidden sm:inline">Talk to us on</span> WhatsApp
            </a>
        @endif
    </div>
</header>
