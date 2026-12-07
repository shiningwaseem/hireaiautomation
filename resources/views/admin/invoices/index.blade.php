@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Invoices')

@section('content')
@php
    $badge = fn ($inv) => $inv->is_overdue ? ['status-bad', 'Overdue'] : match ($inv->status) {
        'draft' => ['status-info', 'Draft'], 'sent' => ['status-warn', 'Sent, unpaid'],
        'paid' => ['status-paid', 'Paid'], default => ['status-cancelled', 'Cancelled'],
    };
@endphp

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.invoices.index') }}" class="filter-pill {{ !request('status') ? 'filter-pill-active' : '' }}">All</a>
        @foreach(\App\Models\Invoice::STATUSES as $k => $label)
            <a href="{{ route('admin.invoices.index', ['status' => $k]) }}" class="filter-pill {{ request('status') === $k ? 'filter-pill-active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
    <a href="{{ route('admin.invoices.create') }}" class="btn-primary btn-sm">{!! Icons::svg('plus', 'h-4 w-4') !!}New invoice</a>
</div>

<div class="mb-5 grid gap-4 sm:grid-cols-2">
    <div class="admin-card"><p class="text-sm text-muted">Sent and waiting for payment</p><p class="mt-1 font-display text-2xl font-bold text-body">{{ $s->money($totals['unpaid']) }}</p></div>
    <div class="admin-card"><p class="text-sm text-muted">Paid</p><p class="mt-1 font-display text-2xl font-bold text-body">{{ $s->money($totals['paid']) }}</p></div>
</div>

<div class="admin-card overflow-x-auto p-0">
    <table class="admin-table">
        <thead><tr><th>Invoice</th><th>Client</th><th>Amount</th><th>Due</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($invoices as $inv)
            @php [$cls, $label] = $badge($inv); @endphp
            <tr>
                <td><a href="{{ route('admin.invoices.show', $inv) }}" class="font-semibold text-body hover:text-brand">{{ $inv->number }}</a><div class="text-xs text-muted">{{ $inv->issue_date->format('M j, Y') }}</div></td>
                <td><span class="font-semibold text-body">{{ $inv->client_name }}</span><div class="text-xs text-muted">{{ $inv->client_email }}</div></td>
                <td class="font-semibold text-body">{{ $s->money($inv->total) }}</td>
                <td class="whitespace-nowrap text-sm text-muted">{{ $inv->due_date?->format('M j, Y') ?? '–' }}</td>
                <td><span class="status {{ $cls }}">{{ $label }}</span>@if($inv->sent_at)<div class="mt-1 text-xs text-muted">Emailed {{ $inv->sent_at->format('M j') }}</div>@endif</td>
                <td class="whitespace-nowrap text-right">
                    <a href="{{ route('admin.invoices.show', $inv) }}" class="btn-secondary btn-sm">{!! Icons::svg('eye', 'h-4 w-4') !!}Open</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-muted">No invoices yet. Create one here, or from an order in <a href="{{ route('admin.audits.index') }}" class="font-semibold text-brand">Audit orders</a>.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $invoices->links() }}</div>
<p class="mt-4 text-sm text-muted">Your business details, invoice numbering and default payment link are in <a href="{{ route('admin.settings.edit', 'invoices') }}" class="font-semibold text-brand">Settings → Invoices</a>.</p>
@endsection
