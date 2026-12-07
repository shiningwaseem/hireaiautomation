@php $srcIcon = ['contact' => 'mail', 'book' => 'calendar-check', 'audit' => 'clipboard-check', 'campaign' => 'megaphone', 'chat' => 'message-circle', 'tool' => 'chart-line']; @endphp
<table class="admin-table">
    <thead><tr><th>Lead</th><th>Interested in</th><th>Source</th><th>Campaign</th><th>Status</th><th>Received</th></tr></thead>
    <tbody>
    @forelse($leads as $lead)
        <tr class="cursor-pointer" onclick="window.location='{{ route('admin.leads.show', $lead) }}'">
            <td>
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand/10 text-sm font-semibold text-brand">{{ mb_strtoupper(mb_substr($lead->name, 0, 1)) }}</span>
                    <div class="min-w-0"><a href="{{ route('admin.leads.show', $lead) }}" class="font-semibold hover:text-brand">{{ $lead->name }}</a><div class="truncate text-xs text-muted">{{ $lead->email }}@if($lead->company) / {{ $lead->company }}@endif</div></div>
                </div>
            </td>
            <td class="max-w-[14rem]"><span class="line-clamp-1">{{ $lead->service_interest ?: '—' }}</span>@if($lead->budget)<div class="text-xs text-muted">{{ $lead->budget }}</div>@endif</td>
            <td><span class="inline-flex items-center gap-1.5 whitespace-nowrap">{!! \App\Support\Icons::svg($srcIcon[$lead->source] ?? 'inbox', 'h-4 w-4 text-muted') !!}{{ \App\Models\Lead::SOURCES[$lead->source] ?? $lead->source }}</span></td>
            <td class="text-xs">{{ $lead->utm_campaign ?: ($lead->campaign->title ?? '—') }}@if($lead->utm_source)<div class="text-muted">{{ $lead->utm_source }}</div>@endif</td>
            <td><span class="status status-{{ $lead->status }}">{{ \App\Models\Lead::STATUSES[$lead->status] ?? $lead->status }}</span></td>
            <td class="whitespace-nowrap text-xs text-muted">{{ $lead->created_at->diffForHumans() }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="py-14 text-center text-muted">{!! \App\Support\Icons::svg('inbox', 'mx-auto h-8 w-8 text-line') !!}<p class="mt-3">No leads yet. Share your site and campaign pages to start collecting them.</p></td></tr>
    @endforelse
    </tbody>
</table>
