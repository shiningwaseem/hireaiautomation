@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', $cfg['label'])

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="relative">
        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">{!! Icons::svg('search', 'h-4 w-4') !!}</span>
        <input name="q" value="{{ request('q') }}" placeholder="Search {{ strtolower($cfg['label']) }}" class="input w-72 rounded-full pl-10">
    </form>
    <a href="{{ route('admin.r.create', $resource) }}" class="btn-primary">{!! Icons::svg('plus', 'h-4 w-4', 2.25) !!}Add {{ strtolower($cfg['singular']) }}</a>
</div>

@if($resource === 'campaigns')
    <div class="mb-5 flex gap-3 rounded-2xl border border-brand/20 bg-brand/5 p-4 text-sm leading-6">
        {!! Icons::svg('info', 'mt-0.5 h-5 w-5 shrink-0 text-brand') !!}
        <p>Point each ad to its own campaign page and tag the link, e.g. <code class="rounded bg-white px-1">{{ url('/lp/your-slug') }}?utm_source=google&amp;utm_medium=cpc&amp;utm_campaign=healthcare-us</code>. Views, leads and conversion rate appear on the dashboard.</p>
    </div>
@elseif($resource === 'redirects')
    <div class="mb-5 flex gap-3 rounded-2xl border border-brand/20 bg-brand/5 p-4 text-sm leading-6">
        {!! Icons::svg('info', 'mt-0.5 h-5 w-5 shrink-0 text-brand') !!}
        <p>Use 301 when a page has moved for good, so search engines pass its ranking to the new URL. Changing a slug? Add a redirect from the old path.</p>
    </div>
@endif

<div class="admin-card overflow-x-auto p-0">
    <table class="admin-table">
        <thead>
        <tr>
            @foreach($cfg['columns'] as $col => $label)<th>{{ $label }}</th>@endforeach
            <th class="text-right">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                @foreach($cfg['columns'] as $col => $label)
                    @php $v = $item->{$col}; @endphp
                    <td>
                        @if(is_bool($v))
                            <span class="status {{ $v ? 'status-good' : 'status-info' }}">{{ $v ? 'Yes' : 'No' }}</span>
                        @elseif($v instanceof \DateTimeInterface)
                            <span class="text-xs text-muted">{{ $v->format('M j, Y') }}</span>
                        @elseif($loop->first)
                            <a href="{{ route('admin.r.edit', [$resource, $item->id]) }}" class="flex items-center gap-3 font-semibold hover:text-brand">
                                @if(!empty($item->icon))<span class="icon-chip h-9 w-9 rounded-xl">{!! Icons::svg($item->icon, 'h-4 w-4') !!}</span>@endif
                                {{ \Illuminate\Support\Str::limit((string) $v, 70) }}
                            </a>
                            @if(isset($item->noindex) && $item->noindex)<span class="mt-1 inline-flex items-center gap-1 text-xs text-muted">{!! Icons::svg('eye-off', 'h-3 w-3') !!}noindex</span>@endif
                        @else
                            {{ \Illuminate\Support\Str::limit(is_array($v) ? implode(', ', $v) : (string) $v, 50) }}
                        @endif
                    </td>
                @endforeach
                <td class="whitespace-nowrap text-right">
                    <div class="inline-flex items-center gap-1">
                        @if(!empty($cfg['view_url']) && $item->slug)
                            <a href="{{ url(str_replace('{slug}', $item->slug, $cfg['view_url'])) }}" target="_blank" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-muted hover:bg-mist hover:text-body" title="View on site">{!! Icons::svg('eye', 'h-4 w-4') !!}</a>
                        @endif
                        <a href="{{ route('admin.r.edit', [$resource, $item->id]) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-brand hover:bg-brand/10" title="Edit">{!! Icons::svg('pencil', 'h-4 w-4') !!}</a>
                        <form method="POST" action="{{ route('admin.r.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('Delete this {{ strtolower($cfg['singular']) }}?')">
                            @csrf @method('DELETE')
                            <button class="inline-flex h-8 w-8 items-center justify-center rounded-full text-rose-500 hover:bg-rose-50" title="Delete">{!! Icons::svg('trash-2', 'h-4 w-4') !!}</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($cfg['columns']) + 1 }}" class="py-14 text-center text-muted">{!! Icons::svg($cfg['icon'], 'mx-auto h-8 w-8 text-line') !!}<p class="mt-3">Nothing here yet. <a href="{{ route('admin.r.create', $resource) }}" class="font-semibold text-brand">Add the first one</a>.</p></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $items->links() }}</div>
@endsection
