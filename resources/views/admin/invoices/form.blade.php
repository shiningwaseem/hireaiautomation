@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', $invoice->exists ? 'Edit invoice '.$invoice->number : 'New invoice')

@section('content')
@php
    $items = old('items', $invoice->items ?: [['description' => '', 'qty' => 1, 'price' => '']]);
    $val = fn ($key) => old($key, $invoice->{$key} instanceof \Carbon\CarbonInterface ? $invoice->{$key}->format('Y-m-d') : $invoice->{$key});
@endphp

<a href="{{ $invoice->exists ? route('admin.invoices.show', $invoice) : route('admin.invoices.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand">{!! Icons::svg('arrow-left', 'h-4 w-4') !!}{{ $invoice->exists ? 'Back to invoice' : 'All invoices' }}</a>

<form method="POST" action="{{ $invoice->exists ? route('admin.invoices.update', $invoice) : route('admin.invoices.store') }}" class="mt-4 grid gap-6 xl:grid-cols-3">
    @csrf
    @if($invoice->exists) @method('PUT') @endif
    <input type="hidden" name="audit_order_id" value="{{ $val('audit_order_id') }}">
    <input type="hidden" name="lead_id" value="{{ $val('lead_id') }}">

    <div class="space-y-6 xl:col-span-2">
        <div class="admin-card">
            <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('users', 'h-5 w-5 text-brand') !!}Bill to</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><label class="label" for="client_name">Client name</label><input id="client_name" name="client_name" value="{{ $val('client_name') }}" required class="input"></div>
                <div><label class="label" for="client_email">Client email</label><input id="client_email" type="email" name="client_email" value="{{ $val('client_email') }}" required class="input"></div>
                <div><label class="label" for="client_company">Company (optional)</label><input id="client_company" name="client_company" value="{{ $val('client_company') }}" class="input"></div>
                <div><label class="label" for="client_address">Address (optional)</label><textarea id="client_address" name="client_address" rows="2" class="input">{{ $val('client_address') }}</textarea></div>
            </div>
        </div>

        <div class="admin-card">
            <h3 class="flex items-center gap-2 font-semibold">{!! Icons::svg('receipt', 'h-5 w-5 text-brand') !!}Items</h3>
            <div class="mt-4 space-y-3" data-items>
                @foreach($items as $i => $item)
                    <div class="flex flex-wrap items-end gap-3" data-item>
                        <div class="min-w-0 flex-1" style="min-width:14rem"><label class="label">Description</label><input name="items[{{ $i }}][description]" value="{{ $item['description'] ?? '' }}" class="input" placeholder="e.g. Workflow Audit"></div>
                        <div style="width:6rem"><label class="label">Qty</label><input name="items[{{ $i }}][qty]" value="{{ $item['qty'] ?? 1 }}" type="number" step="any" min="0" class="input" data-qty></div>
                        <div style="width:8.5rem"><label class="label">Price (USD)</label><input name="items[{{ $i }}][price]" value="{{ $item['price'] ?? '' }}" type="number" step="0.01" min="0" class="input" data-price></div>
                        <div style="padding-bottom:4px"><button type="button" class="btn-secondary btn-sm" data-remove aria-label="Remove line">{!! Icons::svg('trash-2', 'h-4 w-4') !!}</button></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
                <button type="button" class="btn-secondary btn-sm" data-add>{!! Icons::svg('plus', 'h-4 w-4') !!}Add line</button>
                <p class="text-sm text-muted">Total <span class="font-display text-2xl font-bold text-body" style="margin-left:.5rem" data-total>$0</span></p>
            </div>
        </div>

        <div class="admin-card">
            <label class="label" for="notes">Note to the client (optional)</label>
            <textarea id="notes" name="notes" rows="3" class="input" placeholder="e.g. 50% of this audit fee is credited to the build if you go ahead.">{{ $val('notes') }}</textarea>
        </div>
    </div>

    <div class="space-y-6">
        <div class="admin-card space-y-4">
            <div><label class="label" for="issue_date">Invoice date</label><input id="issue_date" type="date" name="issue_date" value="{{ $val('issue_date') }}" required class="input"></div>
            <div><label class="label" for="due_date">Due date</label><input id="due_date" type="date" name="due_date" value="{{ $val('due_date') }}" class="input"></div>
        </div>
        <div class="admin-card space-y-2">
            <label class="label" for="payment_link">Payment link</label>
            <input id="payment_link" type="url" name="payment_link" value="{{ $val('payment_link') }}" class="input" placeholder="https://buy.stripe.com/...">
            <p class="text-xs leading-5 text-muted">Paste a Stripe, PayPal, Payoneer or Wise payment link for this exact amount. The invoice shows a Pay now button that opens it.</p>
        </div>
        <button class="btn-primary w-full">{!! Icons::svg('check', 'h-4 w-4') !!}{{ $invoice->exists ? 'Save invoice' : 'Create invoice' }}</button>
        @if($invoice->exists)<p class="text-center text-xs text-muted">Invoice number {{ $invoice->number }}</p>@else<p class="text-center text-xs text-muted">The number is given automatically, e.g. {{ \App\Models\Invoice::nextNumber() }}</p>@endif
    </div>
</form>

<script>
(() => {
    const box = document.querySelector('[data-items]');
    const total = document.querySelector('[data-total]');
    const recalc = () => {
        let sum = 0;
        box.querySelectorAll('[data-item]').forEach(row => {
            sum += (parseFloat(row.querySelector('[data-qty]').value) || 0) * (parseFloat(row.querySelector('[data-price]').value) || 0);
        });
        total.textContent = '$' + sum.toLocaleString('en-US', { minimumFractionDigits: sum % 1 ? 2 : 0, maximumFractionDigits: 2 });
    };
    const renumber = () => box.querySelectorAll('[data-item]').forEach((row, i) => {
        row.querySelectorAll('input').forEach(inp => inp.name = inp.name.replace(/items\[\d+\]/, 'items[' + i + ']'));
    });
    document.querySelector('[data-add]').addEventListener('click', () => {
        const row = box.querySelector('[data-item]').cloneNode(true);
        row.querySelectorAll('input').forEach(inp => inp.value = inp.hasAttribute('data-qty') ? 1 : '');
        box.appendChild(row); renumber(); recalc();
        row.querySelector('input').focus();
    });
    box.addEventListener('click', e => {
        const btn = e.target.closest('[data-remove]');
        if (!btn) return;
        const rows = box.querySelectorAll('[data-item]');
        if (rows.length > 1) btn.closest('[data-item]').remove(); else rows[0].querySelectorAll('input').forEach(inp => inp.value = inp.hasAttribute('data-qty') ? 1 : '');
        renumber(); recalc();
    });
    box.addEventListener('input', recalc);
    recalc();
})();
</script>
@endsection
