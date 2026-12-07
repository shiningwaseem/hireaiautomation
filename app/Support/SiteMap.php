<?php

namespace App\Support;

use App\Models\Industry;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\SeoMeta;
use App\Models\Service;

/**
 * Single source of truth for every public, indexable URL.
 * Used by sitemap.xml, llms.txt, IndexNow and the SEO health report.
 */
class SiteMap
{
    /** @return array<int, array{url:string,title:string,description:?string,lastmod:?string,priority:?string,changefreq:?string,image:?string,type:string,noindex:bool,edit:?string,meta_title:?string,meta_description:?string,model:mixed}> */
    public static function entries(bool $includeNoindex = false): array
    {
        $out = [];
        foreach (config('seo_pages') as $key => $cfg) {
            if ($key === 'audit' && ! Settings::bool('audit_enabled')) {
                continue;
            }
            $m = SeoMeta::forKey($key);
            $d = Seo::pageDefaults($key);
            $out[] = [
                'url' => route($cfg['route']), 'title' => $cfg['label'], 'description' => $m?->description ?: $d['description'],
                'lastmod' => optional($m?->updated_at)->toAtomString(), 'priority' => $cfg['priority'], 'changefreq' => $cfg['changefreq'],
                'image' => $m?->og_image, 'type' => 'Page', 'noindex' => $m ? $m->noindex : $d['noindex'],
                'edit' => route('admin.seo.pages.edit', $key), 'meta_title' => $m?->title, 'meta_description' => $m?->description, 'model' => null,
                'key' => $key, 'seo_title' => $m?->title ?: $d['title'],
            ];
        }

        $groups = [
            ['Service', Service::active()->ordered()->get(), fn ($x) => route('services.show', $x->slug), 'services', '0.9', 'summary', 'image'],
            ['Industry', Industry::active()->ordered()->get(), fn ($x) => route('industries.show', $x->slug), 'industries', '0.8', 'summary', null],
            ['Case study', Project::active()->ordered()->get(), fn ($x) => route('portfolio.show', $x->slug), 'projects', '0.7', 'summary', 'image'],
            ['Blog post', Post::active()->ordered()->get(), fn ($x) => route('blog.show', $x->slug), 'posts', '0.7', 'excerpt', 'cover'],
            ['Page', Page::active()->get(), fn ($x) => route('page', $x->slug), 'pages', '0.5', 'subtitle', null],
        ];
        foreach ($groups as [$type, $items, $urlFn, $resource, $prio, $descField, $imgField]) {
            foreach ($items as $it) {
                $out[] = [
                    'url' => $urlFn($it), 'title' => $it->title, 'description' => $it->meta_description ?: $it->{$descField},
                    'lastmod' => optional($it->updated_at)->toAtomString(), 'priority' => $prio, 'changefreq' => 'monthly',
                    'image' => $it->og_image ?: ($imgField ? $it->{$imgField} : null), 'type' => $type, 'noindex' => (bool) $it->noindex,
                    'edit' => route('admin.r.edit', [$resource, $it->id]), 'meta_title' => $it->meta_title, 'meta_description' => $it->meta_description, 'model' => $it,
                    'key' => null, 'seo_title' => $it->meta_title ?: Seo::template($it->title),
                ];
            }
        }

        return $includeNoindex ? $out : array_values(array_filter($out, fn ($e) => ! $e['noindex']));
    }

    public static function urls(): array
    {
        return array_column(static::entries(), 'url');
    }

    public static function xml(): string
    {
        $x = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $x .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";
        foreach (static::entries() as $e) {
            $x .= '  <url><loc>'.e($e['url']).'</loc>';
            if ($e['lastmod']) {
                $x .= '<lastmod>'.$e['lastmod'].'</lastmod>';
            }
            if ($e['changefreq']) {
                $x .= '<changefreq>'.$e['changefreq'].'</changefreq>';
            }
            if ($e['priority']) {
                $x .= '<priority>'.$e['priority'].'</priority>';
            }
            if ($e['image'] && ($img = Media::url($e['image']))) {
                $x .= '<image:image><image:loc>'.e(str_starts_with($img, 'http') ? $img : url($img)).'</image:loc></image:image>';
            }
            $x .= "</url>\n";
        }

        return $x.'</urlset>';
    }
}
