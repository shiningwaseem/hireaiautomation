<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Generates SEO titles / descriptions / keywords with Claude (Anthropic) or OpenAI.
 * Configure in Admin → SEO → AI & LLM settings.
 */
class AiWriter
{
    public static function configured(): bool
    {
        return (bool) Settings::get('ai_api_key');
    }

    /** @return array{title:string,description:string,keyword:string} */
    public static function seoMeta(string $pageTitle, string $content, string $kind = 'page'): array
    {
        $site = Settings::get('site_name');
        $prompt = "You are an SEO copywriter for {$site}, an agency that builds AI agents, workflow automation and websites for businesses worldwide (USD pricing).\n"
            ."Write search metadata for this {$kind}.\n\n"
            ."Page title: {$pageTitle}\n"
            .'Page content: '.Str::limit(strip_tags($content), 3500)."\n\n"
            ."Rules:\n- title: 50-60 characters, primary keyword near the start, end with \" | {$site}\" only if it fits\n"
            ."- description: 140-158 characters, plain language, one clear benefit and a call to action, no quotes\n"
            ."- keyword: the single best focus keyword phrase (2-4 words, lowercase)\n"
            .'Reply with JSON only: {"title":"...","description":"...","keyword":"..."}';

        $text = static::complete($prompt);
        if (! preg_match('/\{.*\}/s', $text, $m) || ! is_array($json = json_decode($m[0], true))) {
            throw new \RuntimeException('The AI reply could not be read. Try again.');
        }

        return [
            'title' => Str::limit(trim($json['title'] ?? ''), 70, ''),
            'description' => Str::limit(trim($json['description'] ?? ''), 170, ''),
            'keyword' => trim($json['keyword'] ?? ''),
        ];
    }

    public static function complete(string $prompt): string
    {
        $key = Settings::get('ai_api_key');
        if (! $key) {
            throw new \RuntimeException('Add an AI API key in SEO → AI & LLM settings first.');
        }
        $provider = Settings::get('ai_provider', 'anthropic');
        $model = Settings::get('ai_model');

        if ($provider === 'gemini') {
            return static::gemini($key, $model, [['role' => 'user', 'content' => $prompt]], 600, 0.4);
        }

        if ($provider === 'openai') {
            $res = Http::withToken($key)->timeout(40)->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model ?: 'gpt-4o-mini',
                'messages' => [['role' => 'user', 'content' => $prompt]],
                'response_format' => ['type' => 'json_object'],
            ]);
            if (! $res->successful()) {
                throw new \RuntimeException('OpenAI error: '.($res->json('error.message') ?: $res->status()));
            }

            return (string) $res->json('choices.0.message.content');
        }

        $res = Http::withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])->timeout(40)
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => $model ?: 'claude-haiku-5-5',
                'max_tokens' => 500,
                'messages' => [['role' => 'user', 'content' => $prompt]],
            ]);
        if (! $res->successful()) {
            throw new \RuntimeException('Anthropic error: '.($res->json('error.message') ?: $res->status()));
        }

        return (string) $res->json('content.0.text');
    }

    /**
     * Multi-turn chat. $messages = [['role' => 'user'|'assistant', 'content' => '...'], ...]
     */
    public static function chat(string $system, array $messages, int $maxTokens = 450): string
    {
        $key = Settings::get('ai_api_key');
        if (! $key) {
            throw new \RuntimeException('No AI API key configured.');
        }
        $provider = Settings::get('ai_provider', 'anthropic');
        $model = Settings::get('ai_model');

        if ($provider === 'gemini') {
            return static::gemini($key, $model, array_merge([['role' => 'system', 'content' => $system]], $messages), $maxTokens, 0.4);
        }

        if ($provider === 'openai') {
            $res = Http::withToken($key)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model ?: 'gpt-4o-mini',
                'max_tokens' => $maxTokens,
                'temperature' => 0.4,
                'messages' => array_merge([['role' => 'system', 'content' => $system]], $messages),
            ]);
            if (! $res->successful()) {
                throw new \RuntimeException('OpenAI error: '.($res->json('error.message') ?: $res->status()));
            }

            return trim((string) $res->json('choices.0.message.content'));
        }

        $res = Http::withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])->timeout(30)
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => $model ?: 'claude-haiku-5-5',
                'max_tokens' => $maxTokens,
                'temperature' => 0.4,
                'system' => $system,
                'messages' => $messages,
            ]);
        if (! $res->successful()) {
            throw new \RuntimeException('Anthropic error: '.($res->json('error.message') ?: $res->status()));
        }

        return trim((string) collect($res->json('content', []))->where('type', 'text')->pluck('text')->implode(''));
    }

    /**
     * Google Gemini through its OpenAI-compatible endpoint. Has a free tier (Google AI Studio key).
     * Model names change often; set the exact ID in "Model name" if the default stops working.
     */
    protected static function gemini(string $key, ?string $model, array $messages, int $maxTokens, float $temperature): string
    {
        // Free-tier models are often busy (503) or rate limited (429): fall back to the lighter model.
        $models = array_values(array_unique(array_filter([$model ?: 'gemini-flash-latest', 'gemini-flash-lite-latest'])));
        foreach ($models as $m) {
            $res = Http::withToken($key)->timeout(30)
                ->post('https://generativelanguage.googleapis.com/v1beta/openai/chat/completions', [
                    'model' => $m,
                    'max_tokens' => $maxTokens,
                    'temperature' => $temperature,
                    'messages' => $messages,
                ]);
            if ($res->successful() || ! in_array($res->status(), [429, 500, 503], true)) {
                break;
            }
        }
        if (! $res->successful()) {
            $msg = $res->json('error.message') ?: $res->json('0.error.message') ?: $res->status();
            throw new \RuntimeException('Gemini error: '.$msg);
        }

        return trim((string) $res->json('choices.0.message.content'));
    }
}
