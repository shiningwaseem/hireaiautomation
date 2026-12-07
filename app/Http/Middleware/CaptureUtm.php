<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Stores UTM parameters + first landing page in the session (first touch),
 * so every lead can be attributed to the ad campaign that brought it.
 */
class CaptureUtm
{
    public const KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET') && ! $request->is('admin*') && $request->hasSession()) {
            $utm = array_filter($request->only(self::KEYS));
            foreach (['gclid' => 'google', 'fbclid' => 'facebook', 'li_fat_id' => 'linkedin'] as $click => $src) {
                if ($request->filled($click) && empty($utm['utm_source'])) {
                    $utm['utm_source'] = $src;
                    $utm['utm_medium'] = $utm['utm_medium'] ?? 'cpc';
                }
            }
            if ($utm) {
                $request->session()->put('utm', array_map(fn ($v) => Str::limit((string) $v, 180, ''), $utm));
            }
            if (! $request->session()->has('landing_page')) {
                $request->session()->put('landing_page', Str::limit($request->fullUrl(), 480, ''));
                $request->session()->put('referrer', Str::limit((string) $request->headers->get('referer'), 480, ''));
            }
        }

        return $next($request);
    }
}
