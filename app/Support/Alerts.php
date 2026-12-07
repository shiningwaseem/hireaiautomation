<?php

namespace App\Support;

use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Instant alerts to the owner's phone: Telegram bot and/or WhatsApp (CallMeBot).
 * Set up in Admin → Settings → Instant lead alerts.
 */
class Alerts
{
    public static function configured(): bool
    {
        return static::telegramReady() || static::whatsappReady();
    }

    public static function telegramReady(): bool
    {
        return Settings::secret('telegram_bot_token') !== '' && trim((string) Settings::get('telegram_chat_id')) !== '';
    }

    public static function whatsappReady(): bool
    {
        return Settings::secret('callmebot_apikey') !== '' && trim((string) Settings::get('callmebot_phone')) !== '';
    }

    /** Alert for a new lead. Runs after the response is sent, so visitors never wait for it. */
    public static function lead(Lead $lead, ?string $headline = null): void
    {
        if (! static::configured()) {
            return;
        }
        $text = static::leadText($lead, $headline);
        $run = fn () => static::send($text);

        if (function_exists('defer') && ! app()->runningInConsole()) {
            defer($run);
        } else {
            $run();
        }
    }

    public static function leadText(Lead $lead, ?string $headline = null): string
    {
        $source = Lead::SOURCES[$lead->source] ?? $lead->source;
        $lines = array_filter([
            ($headline ?: 'New lead').' · '.$source,
            '',
            'Name: '.$lead->name,
            'Email: '.$lead->email,
            $lead->phone ? 'Phone: '.$lead->phone : null,
            $lead->company ? 'Company: '.$lead->company : null,
            $lead->service_interest ? 'Wants: '.$lead->service_interest : null,
            $lead->budget ? 'Budget: '.$lead->budget : null,
            $lead->booked_at ? 'Call: '.$lead->booked_at->copy()->setTimezone(Settings::get('booking_timezone', 'UTC'))->format('D j M, g:i A').' (your time)' : null,
            $lead->utm_source || $lead->utm_campaign ? 'From: '.trim($lead->utm_source.' '.$lead->utm_campaign) : null,
            $lead->message ? "\n".Str::limit($lead->message, 600) : null,
            '',
            route('admin.leads.show', $lead),
        ], fn ($l) => $l !== null);

        return implode("\n", $lines);
    }

    /** @return array<string,string> channel => result ("sent" or an error) */
    public static function send(string $text): array
    {
        $out = [];
        if (static::telegramReady()) {
            try {
                $res = Http::timeout(8)->asForm()->post('https://api.telegram.org/bot'.Settings::secret('telegram_bot_token').'/sendMessage', [
                    'chat_id' => trim((string) Settings::get('telegram_chat_id')),
                    'text' => Str::limit($text, 3900),
                    'disable_web_page_preview' => 'true',
                ]);
                $out['Telegram'] = $res->successful() ? 'sent' : 'error: '.($res->json('description') ?: $res->status());
            } catch (\Throwable $e) {
                $out['Telegram'] = 'error: '.$e->getMessage();
            }
        }
        if (static::whatsappReady()) {
            try {
                $phone = '+'.ltrim(preg_replace('/[^\d+]/', '', (string) Settings::get('callmebot_phone')), '+');
                $res = Http::timeout(12)->get('https://api.callmebot.com/whatsapp.php', [
                    'phone' => $phone,
                    'text' => Str::limit($text, 1500),
                    'apikey' => Settings::secret('callmebot_apikey'),
                ]);
                $body = strip_tags((string) $res->body());
                $ok = $res->successful() && ! Str::contains(Str::lower($body), ['error', 'not active', 'invalid']);
                $out['WhatsApp'] = $ok ? 'sent' : 'error: '.Str::limit(trim($body) ?: (string) $res->status(), 160);
            } catch (\Throwable $e) {
                $out['WhatsApp'] = 'error: '.$e->getMessage();
            }
        }
        foreach ($out as $ch => $r) {
            if ($r !== 'sent') {
                Log::warning("Lead alert via {$ch} failed: {$r}");
            }
        }

        return $out;
    }
}
