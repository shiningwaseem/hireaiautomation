<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

/** 301/302 redirects managed in Admin → SEO → Redirects. */
class HandleRedirects
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET') && ! $request->is('admin*')) {
            try {
                $path = '/'.trim(strtolower($request->getPathInfo()), '/');
                $hit = Redirect::map()[$path] ?? null;
                if ($hit) {
                    [$id, $to, $code] = $hit;
                    Redirect::whereKey($id)->update(['hits' => DB::raw('hits + 1'), 'last_hit_at' => now()]);
                    $target = str_starts_with($to, 'http') ? $to : url($to);
                    if ($qs = $request->getQueryString()) {
                        $target .= (str_contains($target, '?') ? '&' : '?').$qs;
                    }

                    return redirect()->away($target, (int) $code);
                }
            } catch (\Throwable $e) {
                // table missing during install — ignore
            }
        }

        return $next($request);
    }
}
