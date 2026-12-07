@use('App\Support\Icons')
@if($s->bool('show_floating_whatsapp') && $s->whatsappUrl())
    <a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="fixed bottom-5 left-5 z-40 inline-flex h-12 items-center gap-2 rounded-full bg-[#25D366] pl-3.5 pr-4 text-sm font-semibold text-white shadow-lift transition hover:-translate-y-0.5" aria-label="Chat on WhatsApp">
        {!! Icons::svg('brand-whatsapp', 'h-5 w-5') !!}<span class="hidden sm:inline">WhatsApp</span>
    </a>
@endif

@if($s->bool('show_chat_widget'))
    @php $chatAi = \App\Support\ChatAgent::enabled(); @endphp
    <div id="chat-widget" class="fixed bottom-5 right-5 z-40 flex flex-col items-end" data-ai="{{ $chatAi ? '1' : '0' }}" data-chat-endpoint="{{ route('chat.message') }}">
        <div id="chat-panel" class="mb-3 hidden w-[calc(100vw-2.5rem)] max-w-sm overflow-hidden rounded-[24px] border border-line bg-white shadow-lift" role="dialog" aria-label="Chat with {{ $s['site_name'] }}">
            <div class="ink flex items-center justify-between px-4 py-3.5">
                <div class="flex items-center gap-3">
                    <span class="relative flex h-9 w-9 items-center justify-center rounded-full bg-white/10">{!! Icons::svg('bot-message-square', 'h-5 w-5') !!}<span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full border-2 border-ink bg-mint"></span></span>
                    <div>
                        <p class="text-sm font-semibold leading-tight">{{ $chatAi ? $s['chat_ai_name'] : $s['site_name'] }}</p>
                        <p class="text-xs text-white/60">{{ $chatAi ? 'AI assistant · replies instantly' : 'Usually replies within a few hours' }}</p>
                    </div>
                </div>
                <button type="button" data-chat-close class="rounded-full p-1.5 text-white/70 hover:bg-white/10 hover:text-white" aria-label="Close chat">{!! Icons::svg('x', 'h-5 w-5') !!}</button>
            </div>
            <div id="chat-body" class="max-h-[22rem] space-y-3 overflow-y-auto bg-mist p-4 text-sm" aria-live="polite">
                <div class="chat-bot">{!! nl2br(e($s['chat_greeting'])) !!}</div>
                <div id="chat-quick" class="flex flex-wrap gap-2">
                    @foreach($s->lines('chat_quick_replies') as $qr)<button type="button" class="chat-quick" data-quick="{{ $qr }}">{{ $qr }}</button>@endforeach
                </div>
            </div>
            @if($chatAi)
                <form id="chat-compose" class="hx-chat-compose" autocomplete="off" data-no-lock>
                    <input type="text" name="company_site" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <label for="chat-input" class="sr-only">Type your message</label>
                    <textarea id="chat-input" name="message" rows="1" maxlength="1200" placeholder="Type your question…" class="hx-chat-input"></textarea>
                    <button type="submit" class="hx-chat-send" aria-label="Send">{!! Icons::svg('send', 'h-4 w-4') !!}</button>
                </form>
                <p class="hx-chat-foot"><button type="button" data-chat-details>Prefer to just leave your details?</button><span>AI can make mistakes. A person always follows up.</span></p>
            @endif
            <form id="chat-form" data-no-lock class="hidden space-y-2 border-t border-line p-4" data-endpoint="{{ route('leads.store') }}">
                <input type="hidden" name="source" value="chat">
                <input type="hidden" name="service_interest" value="">
                <input type="text" name="company_site" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <input name="name" required placeholder="Your name" class="input input-sm" aria-label="Your name" autocomplete="name">
                <input name="email" type="email" required placeholder="Work email" class="input input-sm" aria-label="Work email" autocomplete="email">
                <textarea name="message" rows="2" placeholder="Anything we should know? (optional)" class="input input-sm" aria-label="Message"></textarea>
                <button class="btn-primary w-full">{!! Icons::svg('send', 'h-4 w-4') !!}Send</button>
            </form>
        </div>
        <button type="button" data-chat-open class="flex h-14 w-14 items-center justify-center rounded-full bg-brand text-white shadow-glow transition hover:scale-105" aria-label="Open chat" aria-controls="chat-panel">
            {!! Icons::svg('message-circle', 'h-6 w-6') !!}
        </button>
    </div>
@endif
