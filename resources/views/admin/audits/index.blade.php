@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Audit orders')

@section('content')
<div class="mb-5 flex flex-wrap gap-2">
    <a href="{{ route('admin.audits.index') }}" class="filter-pill {{ !request('status') ? 'filter-pill-active' : '' }}">All</a>
    @foreach(\App\Models\AuditOrder::STATUSES as $k => $label)
        <a href="{{ route('admin.audits.index', ['status' => $k]) }}" class="filter-pill {{ request('status') === $k ? 'filter-pill-active' : '' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="admin-card overflow-x-auto p-0">
    <table class="admin-table">
        <thead><tr><th>#</th><th>Client</th><th>Workflow</th><th>Amount</th><th>Status / notes</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($orders as $o)
            <tr>
                <td class="text-muted">{{ $o->id }}</td>
                <td>
                    @if($o->lead)<a href="{{ route('admin.leads.show', $o->lead) }}" class="font-semibold text-body hover:text-brand">{{ $o->name }}</a>@else<span class="font-semibold">{{ $o->name }}</span>@endif
                    <div class="text-xs text-muted">{{ $o->email }}@if($o->company) · {{ $o->company }}@endif</div>
                </td>
                <td class="max-w-xs text-xs text-muted">{{ \Illuminate\Support\Str::limit($o->workflow, 140) }}</td>
                <td class="font-semibold text-body">{{ $s->money($o->amount) }}@if($o->paid_at)<div class="text-xs font-normal text-emerald-600">Paid {{ $o->paid_at->format('M j') }}</div>@endif</td>
                <td>
                    <form method="POST" action="{{ route('admin.audits.update', $o) }}" class="flex min-w-[16rem] flex-col gap-2">
                        @csrf @method('PUT')
                        <select name="status" class="input input-sm" onchange="this.form.submit()">
                            @foreach(\App\Models\AuditOrder::STATUSES as $k => $label)<option value="{{ $k }}" @selected($o->status === $k)>{{ $label }}</option>@endforeach
                        </select>
                        <input name="notes" value="{{ $o->notes }}" placeholder="Notes (press Enter to save)" class="input input-sm">
                    </form>
                    @php $inv = $o->invoices->sortByDesc('id')->first(); @endphp
                    @if($inv)
                        <a href="{{ route('admin.invoices.show', $inv) }}" class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-brand">{!! Icons::svg('file-text', 'h-4 w-4') !!}Invoice {{ $inv->number }} · {{ \App\Models\Invoice::STATUSES[$inv->status] }}</a>
                    @else
                        <a href="{{ route('admin.invoices.create', ['order' => $o->id]) }}" class="btn-secondary btn-sm mt-2">{!! Icons::svg('file-text', 'h-4 w-4') !!}Create invoice</a>
                    @endif
                </td>
                <td class="whitespace-nowrap text-xs text-muted">{{ $o->created_at->format('M j, Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-10 text-center text-muted">No audit orders yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $orders->links() }}</div>
<p class="mt-4 text-sm text-muted">Use <strong>Create invoice</strong> on an order to bill the client. Stripe keys and the audit price are set in <a href="{{ route('admin.settings.edit', 'offer') }}" class="font-semibold text-brand">Settings → Offer &amp; Payments</a>.</p>
@endsection
