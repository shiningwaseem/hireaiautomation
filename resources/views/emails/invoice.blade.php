@use('App\Support\Settings')
@use('App\Support\Media')
@php
    $site = Settings::get('site_name');
    $mark = Media::url(Settings::get('logo_square') ?: Settings::get('favicon'));
    $mark = $mark && ! str_starts_with($mark, 'http') ? url($mark) : $mark;
    $amount = '$'.number_format($invoice->total_cents / 100, 2);
    $first = trim(strtok($invoice->client_name, ' ')) ?: $invoice->client_name;
@endphp
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Invoice {{ $invoice->number }}</title></head>
<body style="margin:0;padding:0;background:#EEF1F7;font-family:Arial,Helvetica,sans-serif;color:#121A3A;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#EEF1F7;padding:32px 12px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;">
    <tr><td style="padding:28px 32px 8px;">
        <table role="presentation" cellpadding="0" cellspacing="0"><tr>
            @if($mark)<td style="padding-right:10px;"><img src="{{ $mark }}" width="36" height="36" alt="" style="display:block;border-radius:9px;"></td>@endif
            <td style="font-size:18px;font-weight:bold;color:#121A3A;">{{ $site }}</td>
        </tr></table>
    </td></tr>
    <tr><td style="padding:20px 32px 0;font-size:15px;line-height:24px;">
        <p style="margin:0 0 14px;">Hi {{ $first }},</p>
        <p style="margin:0 0 14px;">Here is invoice <strong>{{ $invoice->number }}</strong>@if($invoice->due_date), due on <strong>{{ $invoice->due_date->format('M j, Y') }}</strong>@endif.</p>
    </td></tr>
    <tr><td style="padding:8px 32px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F7FC;border-radius:12px;">
            @foreach($invoice->items as $item)
                <tr>
                    <td style="padding:12px 16px 0;font-size:14px;color:#121A3A;">{{ $item['description'] }}@if((float) $item['qty'] != 1) <span style="color:#646B85;">× {{ rtrim(rtrim(number_format((float) $item['qty'], 2), '0'), '.') }}</span>@endif</td>
                    <td align="right" style="padding:12px 16px 0;font-size:14px;color:#121A3A;white-space:nowrap;">${{ number_format(($item['amount_cents'] ?? 0) / 100, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td style="padding:14px 16px;font-size:14px;color:#646B85;font-weight:bold;border-top:1px solid #E4E7F0;">Total (USD)</td>
                <td align="right" style="padding:14px 16px;font-size:22px;font-weight:bold;color:#121A3A;border-top:1px solid #E4E7F0;">{{ $amount }}</td>
            </tr>
        </table>
    </td></tr>
    <tr><td style="padding:20px 32px 4px;" align="center">
        @if($invoice->payment_link && $invoice->status !== 'paid')
            <a href="{{ $invoice->payment_link }}" style="display:inline-block;background:#3D5AFE;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:14px 28px;border-radius:999px;">Pay {{ $amount }} now</a>
            <p style="margin:14px 0 0;font-size:13px;"><a href="{{ $invoice->public_url }}" style="color:#3D5AFE;">View or download the invoice (PDF)</a></p>
        @else
            <a href="{{ $invoice->public_url }}" style="display:inline-block;background:#3D5AFE;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:14px 28px;border-radius:999px;">View invoice</a>
        @endif
    </td></tr>
    <tr><td style="padding:20px 32px 0;font-size:13.5px;line-height:21px;color:#646B85;">
        @if($invoice->status !== 'paid')<p style="margin:0 0 10px;white-space:pre-line;">{{ Settings::get('invoice_payment_instructions') }}</p>@endif
        @if($invoice->notes)<p style="margin:0 0 10px;white-space:pre-line;">{{ $invoice->notes }}</p>@endif
        <p style="margin:0;">Reply to this email if you have any questions.</p>
    </td></tr>
    <tr><td style="padding:24px 32px 28px;font-size:12px;color:#8A90A6;border-top:1px solid #E4E7F0;margin-top:20px;">
        {{ Settings::get('invoice_footer') ?: 'Thank you for your business.' }}<br>{{ $site }} · {{ Settings::get('contact_email') }}
    </td></tr>
</table>
</td></tr>
</table>
</body>
</html>
