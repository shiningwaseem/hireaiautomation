<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class Media
{
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', '//', '/'])) {
            return $path;
        }

        return asset('storage/'.$path);
    }

    public static function store(UploadedFile $file, string $dir = 'uploads'): string
    {
        return $file->store($dir.'/'.date('Y/m'), 'public');
    }

    /** JSON-LD helpers (built in PHP so Blade never sees "@context"). */
    public static function jsonLd(string $type, array $data): string
    {
        return json_encode(['@context' => 'https://schema.org', '@type' => $type] + $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }

    public static function faqJsonLd($faqs): string
    {
        return static::jsonLd('FAQPage', ['mainEntity' => collect($faqs)->map(fn ($f) => [
            '@type' => 'Question', 'name' => $f->question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
        ])->values()->all()]);
    }

    /** Render markdown safely-ish (admin-authored content). */
    public static function md(?string $text): string
    {
        return $text ? Str::markdown($text, ['html_input' => 'allow', 'allow_unsafe_links' => false]) : '';
    }

    /**
     * Pull Q&A pairs out of a "## Frequently asked questions" (or "## FAQ") section
     * written in markdown as "### Question" followed by the answer.
     */
    public static function faqsFromMarkdown(?string $text): array
    {
        if (! $text || ! preg_match('/^##\s+(frequently asked questions|faqs?)\s*$(.*?)(?=^##\s|\z)/ims', $text, $m)) {
            return [];
        }
        $out = [];
        foreach (preg_split('/^###\s+/m', $m[2]) as $chunk) {
            $lines = explode("\n", trim($chunk), 2);
            $q = trim($lines[0] ?? '');
            $a = trim(strip_tags(Str::markdown($lines[1] ?? '')));
            if ($q !== '' && $a !== '') {
                $out[] = ['q' => $q, 'a' => preg_replace('/\s+/', ' ', $a)];
            }
        }

        return $out;
    }
}
