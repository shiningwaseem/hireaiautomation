@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Chats')

@section('content')
@if(! \App\Support\ChatAgent::enabled())
    <div class="admin-card mb-5 flex flex-col gap-3 border-amber-200 bg-amber-50 text-sm text-amber-900 sm:flex-row sm:items-center sm:justify-between">
        <p>The AI chat agent is off, so the widget only collects name and email. Turn it on and add an AI key to start answering visitors.</p>
        <a href="{{ route('admin.settings.edit', 'chat_ai') }}" class="btn-secondary btn-sm shrink-0">{!! Icons::svg('settings', 'h-4 w-4') !!}AI chat settings</a>
    </div>
@endif

<div class="mb-5 grid gap-4 sm:grid-cols-3">
    @foreach([['Conversations', $total, 'message-square-text'], ['Became leads', $withLead, 'user-check'], ['Started today', $today, 'calendar']] as [$label, $n, $ic])
        <div class="admin-card flex items-center gap-4">
            <span class="icon-chip">{!! Icons::svg($ic, 'h-5 w-5') !!}</span>
            <div><p class="text-sm text-muted">{{ $label }}</p><p class="font-display text-2xl font-semibold">{{ $n }}</p></div>
        </div>
    @endforeach
</div>

<div class="mb-5 flex flex-wrap gap-2">
    <a href="{{ route('admin.chats.index') }}" class="filter-pill {{ !request('leads') ? 'filter-pill-active' : '' }}">All</a>
    <a href="{{ route('admin.chats.index', ['leads' => 1]) }}" class="filter-pill {{ request('leads') ? 'filter-pill-active' : '' }}">Became leads</a>
</div>

<div class="admin-card overflow-x-auto p-0">
    <table class="admin-table">
        <thead><tr><th>Started</th><th>First question</th><th>Messages</th><th>Page</th><th>Lead</th><th></th></tr></thead>
        <tbody>
            @forelse($chats as $c)
                <tr>
                    <td class="whitespace-nowrap text-sm text-muted">{{ $c->created_at->format('M j, g:i A') }}</td>
                    <td class="max-w-md"><a href="{{ route('admin.chats.show', $c) }}" class="font-semibold text-body hover:text-brand">{{ \Illuminate\Support\Str::limit($c->firstQuestion(), 90) ?: '—' }}</a></td>
                    <td>{{ $c->message_count }}</td>
                    <td class="text-sm text-muted">{{ \Illuminate\Support\Str::limit($c->page, 40) }}</td>
                    <td>@if($c->lead)<a href="{{ route('admin.leads.show', $c->lead) }}" class="chip-stat hover:text-brand">{!! Icons::svg('user-check', 'h-3.5 w-3.5') !!}{{ $c->lead->name }}</a>@else<span class="text-sm text-muted">—</span>@endif</td>
                    <td class="text-right"><a href="{{ route('admin.chats.show', $c) }}" class="text-sm font-semibold text-brand">Read</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-12 text-center text-muted">No conversations yet. They appear here as soon as a visitor writes in the chat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $chats->links() }}</div>
@endsection
