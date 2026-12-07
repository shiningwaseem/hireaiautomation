@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Subscribers')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="Search email…" class="input w-64"><button class="btn-secondary">{!! Icons::svg('search', 'h-4 w-4') !!}Search</button></form>
    <a href="{{ route('admin.subscribers.export') }}" class="btn-primary">{!! Icons::svg('download', 'h-4 w-4') !!}Export CSV</a>
</div>
<div class="admin-card overflow-x-auto p-0">
    <table class="admin-table">
        <thead><tr><th>Email</th><th>Source</th><th>UTM campaign</th><th>Subscribed</th><th></th></tr></thead>
        <tbody>
        @forelse($subscribers as $sub)
            <tr>
                <td class="font-medium text-body">{{ $sub->email }}</td>
                <td>{{ $sub->source }}</td>
                <td>{{ $sub->utm_campaign ?: '—' }}</td>
                <td class="text-xs text-muted">{{ $sub->created_at->format('M j, Y') }}</td>
                <td class="text-right">
                    <form method="POST" action="{{ route('admin.subscribers.destroy', $sub) }}" onsubmit="return confirm('Remove this subscriber?')">@csrf @method('DELETE')<button class="inline-flex items-center gap-1 text-sm font-semibold text-rose-600">{!! Icons::svg('trash-2', 'h-4 w-4') !!}Remove</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-10 text-center text-muted">No subscribers yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $subscribers->links() }}</div>
@endsection
