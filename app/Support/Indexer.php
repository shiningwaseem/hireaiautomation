<?php

namespace App\Support;

use App\Models\IndexingLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Tells search engines about new/updated URLs.
 *  - IndexNow  → Bing, Yandex, Seznam, Naver (and others that share the protocol)
 *  - Google    → Search Console API (submit sitemap) + Indexing API (URL notifications)
 *                using a Google Cloud service account that is an Owner of the Search Console property.
 */
class Indexer
{
    public static function indexNowKey(): ?string
    {
        return Settings::get('indexnow_key');
    }

    /** @return array{ok:bool,message:string} */
    public static function indexNow(array $urls): array
    {
        $key = static::indexNowKey();
        if (! $key) {
            return static::log('IndexNow', 'submit', 0, false, 'Generate an IndexNow key first.');
        }
        $urls = array_values(array_unique(array_filter($urls)));
        if (! $urls) {
            return static::log('IndexNow', 'submit', 0, false, 'No URLs to submit.');
        }
        $host = parse_url(url('/'), PHP_URL_HOST);
        try {
            $res = Http::timeout(15)->acceptJson()->post('https://api.indexnow.org/indexnow', [
                'host' => $host,
                'key' => $key,
                'keyLocation' => url('/'.$key.'.txt'),
                'urlList' => array_slice($urls, 0, 10000),
            ]);
            $ok = in_array($res->status(), [200, 202], true);
            $msg = match ($res->status()) {
                200 => 'Submitted. Search engines accepted the URLs.',
                202 => 'Accepted. The key is being verified; URLs will be processed shortly.',
                400 => 'Bad request (invalid format).',
                403 => 'Key not valid: make sure '.url('/'.$key.'.txt').' is reachable on your live domain.',
                422 => 'URLs do not belong to this host or key mismatch.',
                429 => 'Too many requests. Try again later.',
                default => 'HTTP '.$res->status().' '.Str::limit($res->body(), 200),
            };

            return static::log('IndexNow', 'submit', count($urls), $ok, $msg);
        } catch (\Throwable $e) {
            return static::log('IndexNow', 'submit', count($urls), false, $e->getMessage());
        }
    }

    /** Quietly ping IndexNow for one changed URL when auto-submit is on. */
    public static function autoSubmit(?string $url): void
    {
        if ($url && Settings::bool('indexnow_auto') && static::indexNowKey() && ! Settings::bool('robots_noindex') && ! app()->isLocal()) {
            static::indexNow([$url]);
        }
    }

    protected static function serviceAccount(): ?array
    {
        $json = json_decode((string) Settings::get('google_service_account'), true);

        return (is_array($json) && ! empty($json['client_email']) && ! empty($json['private_key'])) ? $json : null;
    }

    protected static function googleToken(string $scope): string
    {
        $sa = static::serviceAccount();
        if (! $sa) {
            throw new \RuntimeException('Paste a valid Google service-account JSON key in the indexing settings first.');
        }
        $b64 = fn ($d) => rtrim(strtr(base64_encode($d), '+/', '-_'), '=');
        $now = time();
        $head = $b64(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claim = $b64(json_encode(['iss' => $sa['client_email'], 'scope' => $scope, 'aud' => 'https://oauth2.googleapis.com/token', 'iat' => $now, 'exp' => $now + 3600]));
        if (! openssl_sign($head.'.'.$claim, $sig, $sa['private_key'], 'sha256WithRSAEncryption')) {
            throw new \RuntimeException('Could not sign with the service-account private key.');
        }
        $res = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $head.'.'.$claim.'.'.$b64($sig),
        ]);
        if (! $res->successful()) {
            throw new \RuntimeException('Google auth failed: '.($res->json('error_description') ?: $res->body()));
        }

        return $res->json('access_token');
    }

    /** Submit sitemap.xml to Google Search Console. */
    public static function googleSitemap(): array
    {
        $property = Settings::get('gsc_property') ?: url('/').'/';
        try {
            $token = static::googleToken('https://www.googleapis.com/auth/webmasters');
            $res = Http::withToken($token)->timeout(20)->send('PUT',
                'https://www.googleapis.com/webmasters/v3/sites/'.rawurlencode($property).'/sitemaps/'.rawurlencode(route('sitemap')));
            $ok = $res->successful();

            return static::log('Google', 'sitemap', count(SiteMap::urls()), $ok,
                $ok ? 'Sitemap submitted to Search Console property '.$property.'.' : 'Search Console error: '.($res->json('error.message') ?: $res->status()));
        } catch (\Throwable $e) {
            return static::log('Google', 'sitemap', 0, false, $e->getMessage());
        }
    }

    /** Google Indexing API: notify URL_UPDATED (quota ~200/day). */
    public static function googleUrls(array $urls): array
    {
        $urls = array_slice(array_values(array_unique(array_filter($urls))), 0, 100);
        try {
            $token = static::googleToken('https://www.googleapis.com/auth/indexing');
            $okCount = 0;
            $lastErr = null;
            foreach ($urls as $u) {
                $res = Http::withToken($token)->timeout(15)->post('https://indexing.googleapis.com/v3/urlNotifications:publish', ['url' => $u, 'type' => 'URL_UPDATED']);
                $res->successful() ? $okCount++ : $lastErr = $res->json('error.message') ?: 'HTTP '.$res->status();
            }

            return static::log('Google', 'indexing-api', count($urls), $okCount > 0,
                "{$okCount} of ".count($urls).' URLs notified.'.($lastErr ? ' Last error: '.$lastErr : ''));
        } catch (\Throwable $e) {
            return static::log('Google', 'indexing-api', count($urls), false, $e->getMessage());
        }
    }

    protected static function log(string $engine, string $action, int $count, bool $ok, string $msg): array
    {
        try {
            IndexingLog::create(['engine' => $engine, 'action' => $action, 'urls_count' => $count, 'success' => $ok, 'message' => Str::limit($msg, 900)]);
        } catch (\Throwable $e) {
        }

        return ['ok' => $ok, 'message' => $msg];
    }
}
