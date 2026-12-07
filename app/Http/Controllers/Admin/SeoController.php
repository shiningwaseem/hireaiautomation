<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IndexingLog;
use App\Models\Redirect;
use App\Models\SeoMeta;
use App\Support\AiWriter;
use App\Support\Indexer;
use App\Support\Media;
use App\Support\Seo;
use App\Support\Settings;
use App\Support\SiteMap;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    /** SEO health report: every URL scored + site-wide checklist. */
    public function health()
    {
        $entries = SiteMap::entries(true);
        $titles = [];
        foreach ($entries as &$e) {
            $e['seo_desc'] = trim(strip_tags((string) $e['description']));
            $titles[] = mb_strtolower($e['seo_title']);
        }
        unset($e);
        $dupes = array_keys(array_filter(array_count_values($titles), fn ($c) => $c > 1));

        foreach ($entries as &$e) {
            $issues = [];
            $tl = mb_strlen($e['seo_title']);
            $dl = mb_strlen($e['seo_desc']);
            if (! $e['meta_title']) {
                $issues[] = ['warn', 'Using an automatic title; write a custom one'];
            }
            if ($tl < 30 || $tl > 60) {
                $issues[] = ['warn', "Title is {$tl} characters (aim for 30–60)"];
            }
            if (! $e['seo_desc']) {
                $issues[] = ['bad', 'No meta description'];
            } elseif ($dl < 70 || $dl > 160) {
                $issues[] = ['warn', "Description is {$dl} characters (aim for 70–160)"];
            }
            if (in_array(mb_strtolower($e['seo_title']), $dupes, true)) {
                $issues[] = ['bad', 'Duplicate title used on another page'];
            }
            if ($e['noindex']) {
                $issues[] = ['info', 'Hidden from search engines (noindex)'];
            }
            if (! $e['image'] && ! Settings::get('og_image')) {
                $issues[] = ['info', 'No social share image'];
            }
            $penalty = collect($issues)->sum(fn ($i) => ['bad' => 30, 'warn' => 12, 'info' => 0][$i[0]]);
            $e['issues'] = $issues;
            $e['score'] = max(0, 100 - $penalty);
        }
        unset($e);

        $indexable = array_values(array_filter($entries, fn ($e) => ! $e['noindex']));
        $score = $indexable ? (int) round(collect($indexable)->avg('score')) : 0;

        $checks = [
            ['Search engines allowed to index the site', ! Settings::bool('robots_noindex'), route('admin.settings.edit', 'seo')],
            ['Google Search Console verified (meta tag)', (bool) Settings::get('google_verification'), route('admin.settings.edit', 'seo')],
            ['Bing Webmaster verified', (bool) Settings::get('bing_verification'), route('admin.settings.edit', 'seo')],
            ['IndexNow key generated', (bool) Settings::get('indexnow_key'), route('admin.seo.indexing')],
            ['Google service account connected', (bool) Settings::get('google_service_account'), route('admin.seo.indexing')],
            ['Default social share image set', (bool) Settings::get('og_image'), route('admin.settings.edit', 'seo')],
            ['Logo set (used in Organization schema)', (bool) (Settings::get('logo_square') || Settings::get('logo')), route('admin.settings.edit', 'general')],
            ['Google Analytics 4 connected', (bool) Settings::get('ga4_id'), route('admin.settings.edit', 'marketing')],
            ['llms.txt published for AI assistants', Settings::bool('llms_enabled'), route('admin.settings.edit', 'ai_seo')],
            ['AI writer connected (Generate with AI)', AiWriter::configured(), route('admin.settings.edit', 'ai_seo')],
            ['Social profiles linked (schema sameAs)', (bool) (Settings::get('social_linkedin') || Settings::get('social_x')), route('admin.settings.edit', 'contact')],
        ];

        $sort = request('sort', 'score');
        usort($entries, fn ($a, $b) => $sort === 'type' ? strcmp($a['type'], $b['type']) : $a['score'] <=> $b['score']);

        return view('admin.seo.health', [
            'entries' => $entries, 'score' => $score, 'checks' => $checks,
            'counts' => [
                'urls' => count($indexable),
                'noindex' => count($entries) - count($indexable),
                'issues' => collect($entries)->sum(fn ($e) => collect($e['issues'])->whereIn(0, ['bad', 'warn'])->count()),
                'redirects' => Redirect::where('is_active', true)->count(),
            ],
        ]);
    }

    public function pages()
    {
        return view('admin.seo.pages', ['pages' => config('seo_pages'), 'metas' => SeoMeta::all()->keyBy('page_key')]);
    }

    public function editPage(string $key)
    {
        abort_unless(config('seo_pages.'.$key), 404);

        return view('admin.seo.page-form', [
            'key' => $key, 'cfg' => config('seo_pages.'.$key),
            'meta' => SeoMeta::firstOrNew(['page_key' => $key]),
            'defaults' => Seo::pageDefaults($key),
        ]);
    }

    public function updatePage(Request $request, string $key)
    {
        abort_unless(config('seo_pages.'.$key), 404);
        $data = $request->validate([
            'title' => 'nullable|string|max:255', 'description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255', 'keywords' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:255', 'og_description' => 'nullable|string|max:500',
            'canonical' => 'nullable|url|max:255', 'og_image' => 'nullable|image|max:4096',
        ]);
        $meta = SeoMeta::firstOrNew(['page_key' => $key]);
        if ($request->hasFile('og_image')) {
            $data['og_image'] = Media::store($request->file('og_image'), 'seo');
        } elseif ($request->boolean('og_image_remove')) {
            $data['og_image'] = null;
        } else {
            unset($data['og_image']);
        }
        $meta->fill($data + ['noindex' => $request->boolean('noindex'), 'nofollow' => $request->boolean('nofollow')])->save();
        Indexer::autoSubmit($meta->noindex ? null : route(config('seo_pages.'.$key.'.route')));

        return redirect()->route('admin.seo.pages.edit', $key)->with('ok', 'SEO for '.config('seo_pages.'.$key.'.label').' saved.');
    }

    public function indexing()
    {
        return view('admin.seo.indexing', [
            'urls' => SiteMap::urls(),
            'logs' => IndexingLog::latest()->take(30)->get(),
            'schema' => Settings::schema()['indexing'],
            'values' => Settings::all(),
        ]);
    }

    public function generateKey()
    {
        Settings::put(['indexnow_key' => Str::lower(Str::random(32))]);

        return back()->with('ok', 'IndexNow key generated. It is served at '.url('/'.Settings::get('indexnow_key').'.txt'));
    }

    public function submit(Request $request)
    {
        $request->validate(['engine' => 'required|in:indexnow,google-sitemap,google-urls', 'urls' => 'nullable|string']);
        $urls = $request->filled('urls')
            ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\n|\r/', $request->input('urls'))), fn ($u) => Str::startsWith($u, url('/'))))
            : SiteMap::urls();

        $result = match ($request->input('engine')) {
            'indexnow' => Indexer::indexNow($urls),
            'google-sitemap' => Indexer::googleSitemap(),
            'google-urls' => Indexer::googleUrls($urls),
        };

        return back()->with($result['ok'] ? 'ok' : 'err', $result['message']);
    }

    public function ai(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:300', 'content' => 'nullable|string|max:20000', 'kind' => 'nullable|string|max:40']);
        try {
            return response()->json(['ok' => true] + AiWriter::seoMeta($data['title'], (string) ($data['content'] ?? ''), $data['kind'] ?? 'page'));
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
