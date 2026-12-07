@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Chat conversation')

@section('content')
<a href="{{ route('admin.chats.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand">{!! Icons::svg('arrow-left', 'h-4 w-4') !!}All chats</a>

<div class="mt-4 grid gap-6 xl:grid-cols-3">
    <div class="admin-card xl:col-span-2">
        <div class="hx-transcript">
            @foreach($chat->messages ?? [] as $m)
                <div class="{{ $m['role'] === 'user' ? 'hx-t-user' : 'hx-t-bot' }}">
                    <p class="hx-t-who">{{ $m['role'] === 'user' ? 'Visitor' : 'AI agent' }}</p>
                    <p>{!! nl2br(e($m['content'])) !!}</p>
                </div>
            @endforeach
        </div>
    </div>
    <div class="space-y-6">
        <div class="admin-card space-y-3 text-sm">
            <p><span class="text-muted">Started:</span> {{ $chat->created_at->format('M j, Y g:i A') }} (UTC)</p>
            <p><span class="text-muted">Last message:</span> {{ $chat->updated_at->diffForHumans() }}</p>
            <p><span class="text-muted">Messages:</span> {{ $chat->message_count }}</p>
            @if($chat->page)<p><span class="text-muted">Page:</span> <a class="text-brand" href="{{ url($chat->page) }}" target="_blank">{{ $chat->page }}</a></p>@endif
            @if($chat->lead)
                <a href="{{ route('admin.leads.show', $chat->lead) }}" class="btn-primary btn-sm w-full">{!! Icons::svg('user-check', 'h-4 w-4') !!}Open lead: {{ $chat->lead->name }}</a>
            @else
                <p class="rounded-xl bg-mist p-3 text-muted">This visitor did not leave an email.</p>
            @endif
        </div>
        <form method="POST" action="{{ route('admin.chats.destroy', $chat) }}" onsubmit="return confirm('Delete this conversation?')">
            @csrf @method('DELETE')
            <button class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50">{!! Icons::svg('trash-2', 'h-4 w-4') !!}Delete conversation</button>
        </form>
    </div>
</div>
@endsection
