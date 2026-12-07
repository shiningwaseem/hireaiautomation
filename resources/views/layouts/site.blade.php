@php $converted = session('lead_converted'); @endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head><meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $s['brand_dark_color'] }}">
    {!! \App\Support\Seo::get()->render() !!}
    @if($s['favicon'])<link rel="icon" href="{{ \App\Support\Media::url($s['favicon']) }}">@endif
    <link rel="preload" href="{{ asset('fonts/bricolage-grotesque.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/instrument-sans.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('css/extra.css') }}?v=2">
    <style>:root{ {{ $s->cssVars() }} }</style>

    {{-- Cookie consent: visitors in Europe/UK are asked first; everyone can change it from the footer --}}
    <script>(function(){var c=null;try{c=localStorage.getItem('hx_consent')}catch(e){}
        var tz='';try{tz=Intl.DateTimeFormat().resolvedOptions().timeZone||''}catch(e){}
        window.hxConsent=c;window.hxEU=/^(Europe\/|Atlantic\/(Reykjavik|Canary|Madeira|Azores|Faroe))/.test(tz);
        window.hxTrackOk=function(){return window.hxConsent==='granted'||(!window.hxEU&&window.hxConsent!=='denied')};})();</script>
    {{-- Analytics & ad pixels (Admin → Settings → Marketing & tracking) --}}
    @if($s['ga4_id'] || $s['google_ads_id'])
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $s['ga4_id'] ?: $s['google_ads_id'] }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
            (function(c){gtag('consent','default',{ad_storage:c,analytics_storage:c,ad_user_data:c,ad_personalization:c,wait_for_update:500});})(hxTrackOk()?'granted':'denied');
            gtag('js',new Date());
            @if($s['ga4_id'])gtag('config','{{ $s['ga4_id'] }}');@endif
            @if($s['google_ads_id'])gtag('config','{{ $s['google_ads_id'] }}');@endif
        </script>
    @endif
    @if($s['meta_pixel_id'] || $s['linkedin_partner_id'])
        <script>window.hxLoadPixels=function(){if(window.hxPixelsOn)return;window.hxPixelsOn=1;
    @if($s['meta_pixel_id'])
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $s['meta_pixel_id'] }}');fbq('track','PageView');
    @endif
    @if($s['linkedin_partner_id'])
_linkedin_partner_id="{{ $s['linkedin_partner_id'] }}";window._linkedin_data_partner_ids=window._linkedin_data_partner_ids||[];window._linkedin_data_partner_ids.push(_linkedin_partner_id);(function(l){if(!l){window.lintrk=function(a,b){window.lintrk.q.push([a,b])};window.lintrk.q=[]}var s=document.getElementsByTagName("script")[0];var b=document.createElement("script");b.type="text/javascript";b.async=true;b.src="https://snap.licdn.com/li/lms-analytics/insight.min.js";s.parentNode.insertBefore(b,s);})(window.lintrk);
    @endif
        };if(hxTrackOk())hxLoadPixels();</script>
    @endif
    @if($converted)
        <script>
            window.addEventListener('load',function(){
                if(window.gtag){gtag('event','generate_lead',{source:'{{ $converted }}'});
                    @if($s['google_ads_id'] && $s['google_ads_label'])gtag('event','conversion',{send_to:'{{ $s['google_ads_id'] }}/{{ $s['google_ads_label'] }}'});@endif}
                if(window.fbq){fbq('track','{{ $converted === 'audit_paid' ? 'Purchase' : 'Lead' }}'@if($converted === 'audit_paid'),{value:{{ (float) $s['audit_price'] }},currency:'USD'}@endif);}
            });
        </script>
    @endif
    {!! $s['head_scripts'] !!}
    @stack('head')
</head>
<body>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

@if($__env->hasSection('hide_nav'))
    @include('partials.header-minimal')
@else
    @include('partials.header')
@endif

<main id="main">
    @yield('content')
</main>

@include('partials.footer')
@include('partials.floating')
@include('partials.cookie-consent')
<script src="{{ asset('js/site.js') }}?v=4" defer></script>
@stack('scripts')
</body>
</html>
