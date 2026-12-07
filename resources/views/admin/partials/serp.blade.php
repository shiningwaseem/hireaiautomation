{{-- Live Google result preview; fed by admin/partials/seo-js --}}
<div class="rounded-2xl border border-line bg-white p-4" data-serp>
    <p class="mb-2 flex items-center gap-1.5 text-xs font-medium text-muted">{!! \App\Support\Icons::svg('search', 'h-3.5 w-3.5') !!}Google preview</p>
    <div class="flex items-center gap-2">
        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-mist text-[11px] font-bold text-brand">{{ mb_substr($s['site_name'], 0, 1) }}</span>
        <div class="min-w-0 leading-tight"><p class="truncate text-[13px] text-body">{{ $s['site_name'] }}</p><p class="truncate text-xs text-muted" data-serp-url>{{ $url }}</p></div>
    </div>
    <p class="mt-2 line-clamp-1 text-[18px] leading-snug text-[#1a0dab]" data-serp-title></p>
    <p class="mt-1 line-clamp-2 text-[13.5px] leading-5 text-[#4d5156]" data-serp-desc></p>
</div>
