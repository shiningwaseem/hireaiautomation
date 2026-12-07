@use('App\Support\Settings')
@use('App\Support\Media')
@php
    $admin = $admin ?? false;
    $site = Settings::get('site_name');
    $mark = Media::url(Settings::get('logo_square') ?: Settings::get('favicon'));
    $money = fn ($cents) => '$'.number_format($cents / 100, 2);
    $from = trim((string) Settings::get('invoice_from_details'));
    $state = $invoice->is_overdue ? 'overdue' : $invoice->status;
    $stateLabel = ['draft' => 'Draft', 'sent' => 'Awaiting payment', 'overdue' => 'Overdue', 'paid' => 'Paid', 'cancelled' => 'Cancelled'][$state] ?? $state;
    $canPay = $invoice->payment_link && in_array($invoice->status, ['sent', 'draft'], true);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Invoice {{ $invoice->number }} · {{ $site }}</title>
@if(Settings::get('favicon'))<link rel="icon" href="{{ Media::url(Settings::get('favicon')) }}">@endif
<style>
@font-face { font-family: 'Display'; src: url('/fonts/bricolage-grotesque.woff2') format('woff2'); font-weight: 200 800; font-display: swap; }
@font-face { font-family: 'Body'; src: url('/fonts/instrument-sans.woff2') format('woff2'); font-weight: 400 700; font-display: swap; }
:root { --ink: #121A3A; --brand: #3D5AFE; --mint: #22C79A; --muted: #646B85; --line: #E4E7F0; --mist: #F5F7FC; }
* { box-sizing: border-box; }
body { margin: 0; background: #E9ECF4; color: var(--ink); font: 14px/1.55 'Body', system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
a { color: inherit; }
.bar { position: sticky; top: 0; z-index: 5; background: var(--ink); color: #fff; }
.bar-in { max-width: 860px; margin: 0 auto; padding: 12px 20px; display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
.bar .grow { flex: 1; min-width: 120px; font-size: 13px; color: rgba(255,255,255,.65); }
.b { display: inline-flex; align-items: center; gap: 6px; border-radius: 999px; border: 1px solid rgba(255,255,255,.18); background: transparent; color: #fff; padding: 8px 14px; font: 600 13px 'Body', sans-serif; text-decoration: none; cursor: pointer; }
.b:hover { background: rgba(255,255,255,.08); }
.b-main { background: var(--brand); border-color: var(--brand); }
.b-main:hover { background: #3550e6; }
.b-mint { background: var(--mint); border-color: var(--mint); color: var(--ink); }
.bar select { border-radius: 999px; border: 1px solid rgba(255,255,255,.18); background: rgba(255,255,255,.06); color: #fff; padding: 8px 12px; font: 600 13px 'Body', sans-serif; }
.bar select option { color: var(--ink); }
.flash { max-width: 860px; margin: 14px auto 0; padding: 12px 16px; border-radius: 14px; font-weight: 600; font-size: 13.5px; }
.flash-ok { background: #E7F8F1; color: #0E6B4E; } .flash-err { background: #FDECEE; color: #9F1D2F; }
.sheet { position: relative; max-width: 860px; margin: 24px auto 48px; background: #fff; border-radius: 18px; box-shadow: 0 30px 80px -30px rgba(18,26,58,.35); overflow: hidden; }
.top { display: flex; justify-content: space-between; gap: 24px; padding: 44px 52px 28px; border-bottom: 1px solid var(--line); }
.brand { display: flex; align-items: center; gap: 12px; }
.brand img { width: 44px; height: 44px; border-radius: 12px; }
.brand b { font: 700 20px 'Display', sans-serif; letter-spacing: -.02em; }
.from { margin-top: 14px; color: var(--muted); white-space: pre-line; font-size: 13px; }
.title { text-align: right; }
.title h1 { margin: 0; font: 700 40px/1 'Display', sans-serif; letter-spacing: -.03em; }
.title .no { margin-top: 8px; font-weight: 600; }
.pill { display: inline-block; margin-top: 12px; border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 700; }
.pill-draft, .pill-cancelled { background: #EEF0F5; color: #555C75; }
.pill-sent { background: #FFF5E0; color: #8A5A00; }
.pill-overdue { background: #FDECEE; color: #9F1D2F; }
.pill-paid { background: #E7F8F1; color: #0E6B4E; }
.meta { display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 24px; padding: 28px 52px; }
.k { font-size: 11.5px; font-weight: 700; color: var(--muted); letter-spacing: .04em; }
.v { margin-top: 4px; font-weight: 600; white-space: pre-line; }
.v small { display: block; font-weight: 400; color: var(--muted); font-size: 13px; }
table { width: 100%; border-collapse: collapse; }
.items { padding: 0 52px; }
.items th { text-align: left; font-size: 11.5px; color: var(--muted); font-weight: 700; letter-spacing: .04em; padding: 12px 0; border-bottom: 1px solid var(--line); }
.items td { padding: 16px 0; border-bottom: 1px solid var(--line); vertical-align: top; }
.items .r { text-align: right; } .items .c { text-align: center; width: 70px; }
.items td.d { font-weight: 600; padding-right: 16px; }
.sum { display: flex; justify-content: flex-end; padding: 18px 52px 8px; }
.sum div { min-width: 260px; display: flex; justify-content: space-between; align-items: baseline; padding: 14px 18px; border-radius: 14px; background: var(--mist); }
.sum span { color: var(--muted); font-weight: 600; } .sum strong { font: 700 28px 'Display', sans-serif; letter-spacing: -.02em; }
.pay { margin: 26px 52px 0; padding: 22px 24px; border-radius: 16px; background: var(--ink); color: #fff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; }
.pay p { margin: 0; color: rgba(255,255,255,.72); font-size: 13.5px; max-width: 460px; white-space: pre-line; }
.pay h3 { margin: 0 0 4px; font: 700 18px 'Display', sans-serif; color: #fff; }
.pay a.now { display: inline-flex; align-items: center; gap: 8px; background: var(--mint); color: var(--ink); font-weight: 700; padding: 12px 22px; border-radius: 999px; text-decoration: none; white-space: nowrap; }
.pay .lnk { display: none; }
.paid-note { margin: 26px 52px 0; padding: 18px 22px; border-radius: 16px; background: #E7F8F1; color: #0E6B4E; font-weight: 600; }
.notes { margin: 24px 52px 0; color: var(--muted); white-space: pre-line; font-size: 13.5px; }
.foot { margin-top: 36px; padding: 18px 52px 30px; border-top: 1px solid var(--line); display: flex; justify-content: space-between; gap: 16px; color: var(--muted); font-size: 12.5px; }
.stamp { position: absolute; right: 52px; top: 150px; transform: rotate(-12deg); border: 3px solid #12A27A; color: #12A27A; border-radius: 12px; padding: 4px 16px; font: 800 26px 'Display', sans-serif; letter-spacing: .08em; opacity: .85; }
@media (max-width: 680px) {
  .top { flex-direction: column; padding: 28px 22px 20px; } .title { text-align: left; }
  .meta { grid-template-columns: 1fr 1fr; padding: 22px; } .meta > div:first-child { grid-column: 1 / -1; }
  .items, .sum { padding-left: 22px; padding-right: 22px; } .pay, .notes, .paid-note { margin-left: 22px; margin-right: 22px; }
  .foot { padding-left: 22px; padding-right: 22px; flex-direction: column; } .stamp { top: 24px; right: 22px; font-size: 20px; }
  .sheet { margin: 12px; border-radius: 14px; }
}
@media print {
  @page { size: A4; margin: 12mm; }
  body { background: #fff; } .bar, .flash { display: none !important; }
  .sheet { margin: 0; max-width: none; box-shadow: none; border-radius: 0; }
  .pay { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  .sum div, .pill, .paid-note, .stamp { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  .pay .lnk { display: block; margin-top: 6px; color: #fff; font-size: 12px; word-break: break-all; }
}
</style>
</head>
<body>

@if($admin)
    <div class="bar"><div class="bar-in">
        <a href="{{ route('admin.invoices.index') }}" class="b">&larr; Invoices</a>
        <span class="grow">{{ $invoice->number }} · {{ $invoice->client_name }}</span>
        <a href="{{ route('admin.invoices.edit', $invoice) }}" class="b">Edit</a>
        <button type="button" class="b" onclick="window.print()">Download PDF</button>
        <button type="button" class="b" data-copy="{{ $invoice->public_url }}">Copy client link</button>
        <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}" style="margin:0">
            @csrf
            <select name="status" onchange="this.form.submit()" aria-label="Invoice status">
                @foreach(\App\Models\Invoice::STATUSES as $k => $label)<option value="{{ $k }}" @selected($invoice->status === $k)>{{ $label }}</option>@endforeach
            </select>
        </form>
        <form method="POST" action="{{ route('admin.invoices.send', $invoice) }}" style="margin:0" onsubmit="return confirm('Email invoice {{ $invoice->number }} to {{ $invoice->client_email }}?')">
            @csrf
            <button class="b b-main">{{ $invoice->sent_at ? 'Email again' : 'Email to client' }}</button>
        </form>
    </div></div>
    @if(session('ok'))<div class="flash flash-ok">{{ session('ok') }}</div>@endif
    @if(session('err'))<div class="flash flash-err">{{ session('err') }}</div>@endif
@else
    <div class="bar"><div class="bar-in">
        <span class="grow">Invoice {{ $invoice->number }} from {{ $site }}</span>
        <button type="button" class="b" onclick="window.print()">Download PDF</button>
        @if($canPay)<a href="{{ $invoice->payment_link }}" class="b b-mint" rel="noopener">Pay {{ $money($invoice->total_cents) }}</a>@endif
    </div></div>
@endif

<main class="sheet">
    @if($invoice->status === 'paid')<div class="stamp">PAID</div>@endif

    <div class="top">
        <div>
            <div class="brand">@if($mark)<img src="{{ $mark }}" alt="">@endif<b>{{ $site }}</b></div>
            @if($from)<div class="from">{{ $from }}</div>@endif
        </div>
        <div class="title">
            <h1>Invoice</h1>
            <div class="no">{{ $invoice->number }}</div>
            <span class="pill pill-{{ $state }}">{{ $stateLabel }}</span>
        </div>
    </div>

    <div class="meta">
        <div>
            <div class="k">BILL TO</div>
            <div class="v">{{ $invoice->client_name }}@if($invoice->client_company)<small>{{ $invoice->client_company }}</small>@endif<small>{{ $invoice->client_email }}</small>@if($invoice->client_address)<small>{{ $invoice->client_address }}</small>@endif</div>
        </div>
        <div><div class="k">INVOICE DATE</div><div class="v">{{ $invoice->issue_date->format('M j, Y') }}</div></div>
        <div><div class="k">{{ $invoice->status === 'paid' ? 'PAID ON' : 'DUE DATE' }}</div><div class="v">{{ $invoice->status === 'paid' ? ($invoice->paid_at?->format('M j, Y') ?? '–') : ($invoice->due_date?->format('M j, Y') ?? 'On receipt') }}</div></div>
    </div>

    <div class="items">
        <table>
            <thead><tr><th>DESCRIPTION</th><th class="c">QTY</th><th class="r">PRICE</th><th class="r">AMOUNT</th></tr></thead>
            <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td class="d">{{ $item['description'] }}</td>
                    <td class="c">{{ rtrim(rtrim(number_format((float) $item['qty'], 2), '0'), '.') }}</td>
                    <td class="r">${{ number_format((float) $item['price'], 2) }}</td>
                    <td class="r">{{ $money($item['amount_cents'] ?? (int) round($item['qty'] * $item['price'] * 100)) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="sum"><div><span>Total (USD)</span><strong>{{ $money($invoice->total_cents) }}</strong></div></div>

    @if($invoice->status === 'paid')
        <div class="paid-note">Payment received{{ $invoice->paid_at ? ' on '.$invoice->paid_at->format('M j, Y') : '' }}. Thank you.</div>
    @elseif($invoice->status !== 'cancelled')
        <div class="pay">
            <div>
                <h3>How to pay</h3>
                <p>{{ Settings::get('invoice_payment_instructions') ?: 'Pay online with the button, or reply to this invoice email and we will help.' }}</p>
                @if($invoice->payment_link)<span class="lnk">{{ $invoice->payment_link }}</span>@endif
            </div>
            @if($invoice->payment_link)<a class="now" href="{{ $invoice->payment_link }}" rel="noopener">Pay {{ $money($invoice->total_cents) }} now</a>@endif
        </div>
    @endif

    @if($invoice->notes)<div class="notes">{{ $invoice->notes }}</div>@endif

    <div class="foot">
        <span>{{ Settings::get('invoice_footer') ?: 'Thank you for your business.' }}</span>
        <span>Questions? {{ Settings::get('contact_email') ?: Settings::get('notify_email') }}</span>
    </div>
</main>

<script>
document.querySelectorAll('[data-copy]').forEach(btn => btn.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(btn.dataset.copy); btn.textContent = 'Link copied'; }
    catch (e) { window.prompt('Copy the client link:', btn.dataset.copy); }
    setTimeout(() => btn.textContent = 'Copy client link', 2200);
}));
</script>
</body>
</html>
