@use('App\Support\Icons')
@php
    $footerServices = \App\Models\Service::active()->ordered()->take(6)->get(['title', 'slug', 'icon']);
    $footerIndustries = \App\Models\Industry::active()->ordered()->take(6)->get(['title', 'slug']);
    $socials = array_filter(['brand-linkedin' => $s['social_linkedin'], 'brand-x' => $s['social_x'], 'brand-facebook' => $s['social_facebook'], 'brand-instagram' => $s['social_instagram'], 'brand-youtube' => $s['social_youtube']]);
@endphp
<footer class="ink">
    <div class="lanes pointer-events-none absolute inset-0 -z-10 opacity-60"></div>
    <div class="mx-auto max-w-[1240px] px-5 pb-10 pt-16 lg:px-8">
        <div id="newsletter" class="grid gap-6 rounded-[28px] border border-white/10 bg-white/[0.04] p-6 sm:p-8 lg:grid-cols-2 lg:items-center">
            <div class="flex items-start gap-4">
                <span class="icon-chip-dark">{!! Icons::svg('mail', 'h-5 w-5') !!}</span>
                <div>
                    <h2 class="text-xl font-semibold">{{ $s['newsletter_title'] }}</h2>
                    <p class="mt-1 text-[15px] text-white/60">{{ $s['newsletter_text'] }}</p>
                </div>
            </div>
            @if(session('subscribed'))
                <p class="flex items-center gap-2 font-semibold text-mint">{!! Icons::svg('circle-check', 'h-5 w-5') !!} You're subscribed. Check your inbox soon.</p>
            @else
                <form method="POST" action="{{ route('subscribe') }}" class="flex w-full gap-2 lg:justify-end">
                    @csrf
                    <input type="text" name="company_site" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <label for="nl-email" class="sr-only">Email address</label>
                    <input id="nl-email" type="email" name="email" required placeholder="you@company.com" class="input max-w-sm flex-1 border-white/15 bg-white/[0.06] text-white placeholder-white/40 focus:bg-white/10">
                    <button class="btn-primary shrink-0">Subscribe</button>
                </form>
            @endif
        </div>

        <div class="mt-14 grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                @include('partials.logo', ['dark' => true])
                <p class="mt-5 max-w-sm text-[15px] leading-7 text-white/60">{{ $s['footer_about'] }}</p>
                <ul class="mt-6 space-y-3 text-[15px]">
                    @if($s['contact_email'])<li><a href="mailto:{{ $s['contact_email'] }}" class="flex items-center gap-3 text-white/75 hover:text-white">{!! Icons::svg('mail', 'h-4 w-4 text-white/40') !!}{{ $s['contact_email'] }}</a></li>@endif
                    @if($s['phone'])<li><a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}" class="flex items-center gap-3 text-white/75 hover:text-white">{!! Icons::svg('phone', 'h-4 w-4 text-white/40') !!}{{ $s['phone'] }}</a></li>@endif
                    @if($s['business_hours'])<li class="flex items-center gap-3 text-white/60">{!! Icons::svg('clock', 'h-4 w-4 text-white/40') !!}{{ $s['business_hours'] }}</li>@endif
                    @if($s['address'])<li class="flex items-start gap-3 text-white/60">{!! Icons::svg('map-pin', 'mt-1 h-4 w-4 shrink-0 text-white/40') !!}<span>{!! nl2br(e($s['address'])) !!}</span></li>@endif
                </ul>
                @if($socials)
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach($socials as $icon => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener me" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/65 transition hover:border-white/40 hover:text-white" aria-label="{{ ucfirst(str_replace('brand-', '', $icon)) }}">{!! Icons::svg($icon, 'h-4 w-4') !!}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-10 sm:grid-cols-3 lg:col-span-8">
                <div>
                    <h2 class="footer-title">Services</h2>
                    <ul class="mt-4 space-y-3">
                        @foreach($footerServices as $fs)<li><a class="footer-link" href="{{ route('services.show', $fs->slug) }}">{{ $fs->title }}</a></li>@endforeach
                        @if($s->bool('audit_enabled'))<li><a class="footer-link" href="{{ route('audit') }}">{{ $s['audit_title'] }}</a></li>@endif
                        <li><a class="footer-link" href="{{ route('tools.roi') }}">ROI calculator</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="footer-title">Industries</h2>
                    <ul class="mt-4 space-y-3">
                        @foreach($footerIndustries as $fi)<li><a class="footer-link" href="{{ route('industries.show', $fi->slug) }}">{{ $fi->title }}</a></li>@endforeach
                    </ul>
                </div>
                <div>
                    <h2 class="footer-title">Company</h2>
                    <ul class="mt-4 space-y-3">
                        @foreach($s->menu('footer_company_links') as $l)<li><a class="footer-link" href="{{ url($l['url']) }}">{{ $l['label'] }}</a></li>@endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-8 text-sm text-white/45 md:flex-row md:items-center md:justify-between">
            <p>{{ $s->text('copyright') }}</p>
            <div class="flex flex-wrap gap-x-5 gap-y-2">
                @foreach($s->menu('footer_legal_links') as $l)<a href="{{ url($l['url']) }}" class="hover:text-white">{{ $l['label'] }}</a>@endforeach
                <a href="{{ route('sitemap') }}" class="hover:text-white">Sitemap</a>
                <button type="button" data-cookie-settings class="hover:text-white">Cookie settings</button>
            </div>
        </div>
    </div>
</footer>
