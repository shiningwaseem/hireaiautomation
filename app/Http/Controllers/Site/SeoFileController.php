<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\Settings;
use App\Support\SiteMap;
use Illuminate\Support\Str;

/** robots.txt, sitemap.xml, llms.txt, llms-full.txt, feed.xml and the IndexNow key file. */
class SeoFileController extends Controller
{
    public function robots()
    {
        if (Settings::bool('robots_noindex')) {
            return $this->text("User-agent: *\nDisallow: /\n");
        }
        $lines = ["User-agent: *", "Allow: /", "Disallow: /admin", "Disallow: /thank-you", "Disallow: /audit/success", "Disallow: /*?*utm_", ''];

        $blocked = array_filter(explode(',', (string) Settings::get('ai_blocked_bots')));
        foreach ($blocked as $bot) {
            $lines[] = 'User-agent: '.$bot;
            $lines[] = 'Disallow: /';
            $lines[] = '';
        }
        if ($extra = trim((string) Settings::get('robots_extra'))) {
            $lines[] = $extra;
            $lines[] = '';
        }
        $lines[] = 'Sitemap: '.route('sitemap');
        if (Settings::bool('llms_enabled')) {
            $lines[] = '# AI summary: '.url('/llms.txt');
        }

        return $this->text(implode("\n", $lines)."\n");
    }

    public function sitemap()
    {
        return response(SiteMap::xml(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function llms(bool $full = false)
    {
        abort_unless(Settings::bool('llms_enabled'), 404);
        $md = fn ($t) => trim(preg_replace("/\n{3,}/", "\n\n", (string) $t));
        $line = fn ($title, $url, $desc) => '- ['.$title.']('.$url.')'.($desc ? ': '.Str::limit(strip_tags($desc), 220) : '');

        $o = ['# '.Settings::get('site_name'), '', '> '.Str::limit(trim((string) Settings::get('llms_summary')), 600), ''];
        if ($extra = Settings::get('llms_extra')) {
            $o[] = $md($extra);
            $o[] = '';
        }

        $o[] = '## Services';
        foreach (Service::active()->where('noindex', false)->ordered()->get() as $sv) {
            $o[] = $line($sv->title, route('services.show', $sv->slug), $sv->summary.($sv->price_from ? ' ('.$sv->price_from.')' : ''));
            if ($full && $sv->body) {
                $o[] = '';
                $o[] = $md($sv->body);
                $o[] = '';
            }
        }
        $o[] = '';
        $o[] = '## Industries';
        foreach (Industry::active()->where('noindex', false)->ordered()->get() as $in) {
            $o[] = $line($in->title, route('industries.show', $in->slug), $in->summary);
        }
        $o[] = '';
        $o[] = '## Case studies';
        foreach (Project::active()->where('noindex', false)->ordered()->get() as $p) {
            $o[] = $line($p->title, route('portfolio.show', $p->slug), $p->summary);
            if ($full && $p->results) {
                $o[] = '  Results: '.implode('; ', $p->results);
            }
        }
        $posts = Post::active()->where('noindex', false)->ordered()->take($full ? 100 : 20)->get();
        if ($posts->count()) {
            $o[] = '';
            $o[] = '## Articles';
            foreach ($posts as $post) {
                $o[] = $line($post->title, route('blog.show', $post->slug), $post->excerpt);
                if ($full && $post->body) {
                    $o[] = '';
                    $o[] = $md($post->body);
                    $o[] = '';
                }
            }
        }
        $o[] = '';
        $o[] = '## How to work with us';
        $o[] = $line('Book a free 20 minute call', route('book'), Settings::get('booking_intro'));
        if (Settings::bool('audit_enabled')) {
            $o[] = $line(Settings::get('audit_title').' ($'.Settings::get('audit_price').')', route('audit'), Settings::get('audit_credit_note'));
        }
        $o[] = $line('Contact', route('contact'), trim(Settings::get('contact_email').' '.Settings::get('phone')));
        $o[] = $line('ROI calculator', route('tools.roi'), 'Estimate savings from automating a workflow.');
        $o[] = '';
        $o[] = '## Optional';
        foreach (Page::active()->where('noindex', false)->get() as $pg) {
            $o[] = $line($pg->title, route('page', $pg->slug), $pg->subtitle);
        }
        if (! $full) {
            $o[] = $line('Full content for AI assistants', url('/llms-full.txt'), null);
        }

        return $this->text(implode("\n", $o)."\n", 'text/markdown');
    }

    public function llmsFull()
    {
        return $this->llms(true);
    }

    public function feed()
    {
        $posts = Post::active()->where('noindex', false)->ordered()->take(30)->get();
        $x = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom"><channel>';
        $x .= '<title>'.e(Settings::get('site_name')).' blog</title><link>'.e(route('blog')).'</link><description>'.e(Settings::get('meta_description')).'</description><language>en</language>';
        $x .= '<atom:link href="'.e(route('feed')).'" rel="self" type="application/rss+xml"/>';
        foreach ($posts as $p) {
            $x .= '<item><title>'.e($p->title).'</title><link>'.e(route('blog.show', $p->slug)).'</link><guid>'.e(route('blog.show', $p->slug)).'</guid>'
                .'<pubDate>'.optional($p->published_at ?? $p->created_at)->toRfc2822String().'</pubDate><description>'.e($p->excerpt).'</description></item>';
        }

        return response($x.'</channel></rss>', 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    public function indexNowKey(string $key)
    {
        abort_unless($key === Settings::get('indexnow_key'), 404);

        return $this->text($key);
    }

    protected function text(string $body, string $type = 'text/plain')
    {
        return response($body, 200, ['Content-Type' => $type.'; charset=UTF-8']);
    }
}
