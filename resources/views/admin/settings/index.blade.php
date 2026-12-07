@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', $schema[$group]['label'])

@section('content')
@php
    $intro = [
        'seo' => ['globe', 'Titles, verification codes, social sharing and the business details Google reads from your schema markup.'],
        'ai_seo' => ['sparkles', 'Control how ChatGPT, Claude, Perplexity and Gemini see your site, and connect the AI writer for meta titles and descriptions.'],
        'marketing' => ['megaphone', 'Paste your tracking IDs. Lead and purchase events fire automatically on the thank-you page.'],
        'mail' => ['mail', 'Lead alerts and form emails are sent from this mailbox. Create the mailbox in cPanel → Email Accounts first, then enter its details here and send a test.'],
        'invoices' => ['file-text', 'These details appear on every invoice you create under Sales → Invoices.'],
        'offer' => ['credit-card', 'Audit price, payment terms and Stripe keys. All prices are in USD.'],
        'alerts' => ['bell', 'Get every new lead on your phone within seconds. Set up Telegram, WhatsApp or both, save, then send a test.'],
        'chat_ai' => ['bot-message-square', 'The chat bubble on every page answers visitors with AI, asks what they need and saves them as a lead. Every conversation is kept under Sales → Chats.'],
        'booking' => ['calendar', 'Visitors pick a free slot in their own time zone. Booked calls appear in Leads and the Pipeline, and both of you get a calendar invite by email.'],
    ][$group] ?? null;
@endphp

@if($intro)
    <div class="mb-6 flex gap-4 rounded-[20px] border border-brand/20 bg-brand/5 p-5">
        <span class="icon-chip">{!! Icons::svg($intro[0], 'h-5 w-5') !!}</span>
        <div class="text-sm leading-6">
            <p>{{ $intro[1] }}</p>
            @if($group === 'ai_seo')
                <p class="mt-2 flex flex-wrap gap-3">
                    <a href="{{ url('/llms.txt') }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-brand">{!! Icons::svg('file-text', 'h-4 w-4') !!}/llms.txt</a>
                    <a href="{{ url('/llms-full.txt') }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-brand">{!! Icons::svg('file-text', 'h-4 w-4') !!}/llms-full.txt</a>
                    <a href="{{ url('/robots.txt') }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-brand">{!! Icons::svg('bot', 'h-4 w-4') !!}/robots.txt</a>
                </p>
            @elseif($group === 'seo')
                <p class="mt-2 flex flex-wrap gap-3">
                    <a href="{{ route('admin.seo.pages') }}" class="inline-flex items-center gap-1 font-semibold text-brand">{!! Icons::svg('file-search', 'h-4 w-4') !!}Edit page-by-page meta</a>
                    <a href="{{ route('sitemap') }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-brand">{!! Icons::svg('network', 'h-4 w-4') !!}/sitemap.xml</a>
                </p>
            @endif
        </div>
    </div>
@endif

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update', $group) }}" class="space-y-6">
    @csrf
    <div class="admin-card">
        <div class="grid gap-5 sm:grid-cols-2">
            @foreach($schema[$group]['fields'] as $key => $f)
                @php $fieldCfg = $f['type'] === 'lines' ? array_merge($f, ['type' => 'textarea']) : $f; @endphp
                @include('admin.partials.field', ['name' => $key, 'f' => $fieldCfg, 'value' => $values[$key] ?? null])
            @endforeach
        </div>
    </div>
    <div class="flex justify-end"><button class="btn-primary">{!! Icons::svg('save', 'h-4 w-4') !!}Save {{ strtolower($schema[$group]['label']) }}</button></div>
</form>

@if($group === 'chat_ai' && ! \App\Support\AiWriter::configured())
    <div class="admin-card mt-6 border-amber-200 bg-amber-50 text-sm leading-6 text-amber-900">
        No AI API key yet. Add one under <a class="font-semibold underline" href="{{ route('admin.settings.edit', 'ai_seo') }}">SEO → AI &amp; LLM visibility</a> (Anthropic or OpenAI). Until then the chat collects name and email only.
    </div>
@endif

@if($group === 'alerts')
    <form method="POST" action="{{ route('admin.settings.alerts.test') }}" class="admin-card mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        @csrf
        <p class="text-sm text-muted">Save your settings first. The test uses the saved settings.</p>
        <button class="btn-secondary shrink-0">{!! Icons::svg('bell', 'h-4 w-4') !!}Send test alert</button>
    </form>
@endif

@if($group === 'mail')
    <form method="POST" action="{{ route('admin.settings.mail.test') }}" class="admin-card mt-6 flex flex-col gap-4 sm:flex-row sm:items-end">
        @csrf
        <div class="flex-1">
            <label for="test_to" class="mb-1.5 block text-sm font-medium">Send a test email to</label>
            <input id="test_to" type="email" name="to" required value="{{ old('to', $values['notify_email'] ?? '') }}" class="input">
            <p class="mt-1.5 text-xs text-muted">Save your settings first. The test uses the saved settings.</p>
        </div>
        <button class="btn-secondary shrink-0">{!! Icons::svg('send', 'h-4 w-4') !!}Send test email</button>
    </form>
@endif
@endsection
