<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Industry;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * The website's own AI agent: answers visitor questions from the site's real content,
 * qualifies the enquiry and hands over name + email as a lead.
 */
class ChatAgent
{
    public static function enabled(): bool
    {
        return Settings::bool('chat_ai_enabled') && AiWriter::configured();
    }

    /** True while today's reply budget lasts; counts one reply. */
    public static function takeBudget(): bool
    {
        $limit = max(1, (int) Settings::get('chat_ai_daily_limit', 300));
        $key = 'chat_ai_count_'.now()->format('Ymd');
        $used = (int) Cache::get($key, 0);
        if ($used >= $limit) {
            return false;
        }
        Cache::put($key, $used + 1, now()->endOfDay());

        return true;
    }

    public static function systemPrompt(string $page = ''): string
    {
        return Cache::remember('chat_ai_prompt_v1', 600, fn () => static::buildPrompt()).($page ? "\n\nThe visitor is on this page: {$page}" : '');
    }

    protected static function buildPrompt(): string
    {
        $site = Settings::get('site_name', 'our agency');
        $name = Settings::get('chat_ai_name', 'assistant');

        $services = Service::active()->ordered()->get()->map(function ($sv) {
            $bits = array_filter([
                $sv->price_from ? (stripos(trim($sv->price_from), 'from') === 0 ? $sv->price_from : 'from '.$sv->price_from) : null,
                $sv->timeline ? 'timeline '.$sv->timeline : null,
            ]);

            return '- '.$sv->title.($bits ? ' ('.implode(', ', $bits).')' : '').': '.Str::limit(strip_tags((string) $sv->summary), 220).' Page: '.route('services.show', $sv->slug);
        })->implode("\n");

        $industries = Industry::active()->ordered()->get()->map(fn ($i) => '- '.$i->title.': '.route('industries.show', $i->slug))->implode("\n");

        $faqs = Faq::active()->ordered()->limit(15)->get()->map(fn ($f) => 'Q: '.$f->question."\nA: ".Str::limit(strip_tags($f->answer), 400))->implode("\n");

        $audit = Settings::bool('audit_enabled')
            ? Settings::get('audit_title', 'Workflow Audit').': $'.Settings::get('audit_price').', delivered in '.Settings::get('audit_days').' business days. '.Settings::get('audit_credit_note').' Page: '.route('audit')
            : 'not offered right now';

        $contact = array_filter([
            Settings::get('contact_email') ? 'Email: '.Settings::get('contact_email') : null,
            // Skip the placeholder number that ships with the settings.
            (app(Settings::class)->whatsappUrl() && preg_replace('/\D+/', '', (string) Settings::get('whatsapp')) !== '10000000000') ? 'WhatsApp: '.app(Settings::class)->whatsappUrl() : null,
            'Book a free call: '.route('book'),
            'Contact form: '.route('contact'),
        ]);

        $priceLine = Settings::get('price_range', 'Fixed price, quoted after a short call.');
        $payment = Str::limit((string) Settings::get('payment_terms', ''), 400);
        $warranty = (string) Settings::get('warranty_text', '');
        $knowledge = trim((string) Settings::get('chat_ai_knowledge', '')) ?: 'None.';
        $contactLines = implode("\n", $contact);

        return <<<PROMPT
You are {$name}, the website assistant for {$site}. {$site} builds AI agents, workflow automation and websites for businesses worldwide. Prices are in USD.

Your goals, in order:
1. Help the visitor: answer their question clearly and honestly, using only the facts below.
2. Understand what they need: their business, the task or workflow, rough volume, tools they use, timeline.
3. Turn real interest into a next step: get their name and email so the team can send a plan, or point them to the booking page.

How to write:
- Reply in the visitor's language. Keep replies short: 1 to 4 sentences, or a short list. Plain text, no markdown headings, no tables.
- Ask one question at a time.
- Be warm and direct, like a helpful senior consultant. No hype, no pressure.
- Never invent prices, timelines, clients, case studies, results or guarantees. If a fact is not below, say the team will confirm it.
- Give a price only if it appears below; otherwise say most builds are fixed price and the team quotes after a short call.
- Do not claim to be human. If asked, say you are the site's AI assistant and a person from the team follows up.
- Do not discuss topics unrelated to the visitor's business needs; politely steer back.
- Never ask for passwords, card numbers or other sensitive data.
- After you understand the need (usually 2 to 3 exchanges), ask for their name and work email so the team can send a short plan and price range. If they prefer to talk, share the booking link.

Saving the lead:
- When the visitor has given BOTH a name and an email address, add this on a new line at the very end of your reply, filled in from the conversation:
<lead>{"name":"","email":"","phone":"","company":"","interest":"","summary":""}</lead>
- "interest" is a few words (e.g. "AI receptionist for dental clinic"). "summary" is 1 to 3 sentences on what they need, volume, tools and timeline as known.
- Include the tag again if they later add new details (phone, company). Never mention the tag to the visitor. After saving, tell them the team will email them within one business day.

FACTS ABOUT {$site}
Typical prices: {$priceLine}
Payment: {$payment}
Warranty: {$warranty}
Paid audit: {$audit}

Services:
{$services}

Industries we serve:
{$industries}

Frequently asked questions:
{$faqs}

Extra facts from the team:
{$knowledge}

Contact and next steps:
{$contactLines}
PROMPT;
    }

    /**
     * Split the model's reply into the visible text and the lead data (if any).
     *
     * @return array{0:string,1:?array}
     */
    public static function parse(string $reply): array
    {
        $lead = null;
        if (preg_match('/<lead>\s*(\{.*?\})\s*<\/lead>/s', $reply, $m)) {
            $data = json_decode($m[1], true);
            if (is_array($data) && filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
                $lead = array_map(fn ($v) => is_string($v) ? trim($v) : '', $data);
            }
        }
        $text = trim(preg_replace('/<lead>.*?(<\/lead>|$)/s', '', $reply));

        return [$text, $lead];
    }
}
