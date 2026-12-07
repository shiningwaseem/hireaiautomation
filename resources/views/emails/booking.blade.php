@use('App\Support\Settings')
@use('App\Support\Booking')
@php
    $site = Settings::get('site_name');
    $when = $lead->booked_at->copy()->setTimezone($tz);
    $link = Booking::meetingLink();
    $first = trim(strtok($lead->name, ' ')) ?: $lead->name;
@endphp
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Call booked</title></head>
<body style="margin:0;padding:0;background:#EEF1F7;font-family:Arial,Helvetica,sans-serif;color:#121A3A;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#EEF1F7;padding:32px 12px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:540px;background:#ffffff;border-radius:16px;overflow:hidden;">
    <tr><td style="padding:28px 32px 0;font-size:18px;font-weight:bold;">{{ $site }}</td></tr>
    <tr><td style="padding:18px 32px 0;font-size:15px;line-height:24px;">
        @if($forOwner)
            <p style="margin:0 0 14px;"><strong>{{ $lead->name }}</strong>@if($lead->company) from {{ $lead->company }}@endif booked a call.</p>
        @else
            <p style="margin:0 0 14px;">Hi {{ $first }},</p>
            <p style="margin:0 0 14px;">Your call with {{ $site }} is booked. The calendar invite is attached, so you can add it to your calendar in one click.</p>
        @endif
    </td></tr>
    <tr><td style="padding:6px 32px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F7FC;border-radius:12px;">
            <tr><td style="padding:16px 18px;font-size:15px;line-height:24px;">
                <strong style="font-size:17px;">{{ $when->format('l, F j') }}</strong><br>
                {{ $when->format('g:i A') }} to {{ $when->copy()->addMinutes(Booking::duration())->format('g:i A') }} <span style="color:#5B6380;">({{ str_replace('_', ' ', $tz) }})</span><br>
                @if($link)<a href="{{ $link }}" style="color:#3D5AFE;font-weight:bold;">Join the call</a>@else<span style="color:#5B6380;">We will email the meeting link before the call.</span>@endif
            </td></tr>
        </table>
    </td></tr>
    <tr><td style="padding:14px 32px 0;font-size:14px;line-height:22px;color:#3A4160;">
        @if($forOwner)
            Email: {{ $lead->email }}@if($lead->phone)<br>Phone: {{ $lead->phone }}@endif
            @if($lead->service_interest)<br>About: {{ $lead->service_interest }}@endif
            @if($lead->message)<br><br>{!! nl2br(e($lead->message)) !!}@endif
            <br><br><a href="{{ route('admin.leads.show', $lead) }}" style="color:#3D5AFE;font-weight:bold;">Open in admin</a>
        @else
            Need a different time? Just reply to this email and we will move it.
        @endif
    </td></tr>
    <tr><td style="padding:24px 32px 28px;font-size:12px;color:#8A91A8;">{{ $site }} · {{ url('/') }}</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
