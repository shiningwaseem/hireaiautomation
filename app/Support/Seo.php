<?php

namespace App\Support;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Request-scoped SEO state. Controllers fill it, the layout renders it.
 *   Seo::get()->page('home');
 *   Seo::get()->model($post, type: 'article')->crumb('Blog', route('blog'))->crumb($post->title);
 */
class Seo
{
    public ?string $title = null;
    public ?string $description = null;
    public ?string $keywords = null;
    public ?string $image = null;
    public ?string $canonical = null;
    public ?string $ogTitle = null;
    public ?string $ogDescription = null;
    public string $type = 'website';
    public bool $noindex = false;
    public bool $nofollow = false;
    public array $crumbs = [];
    public array $schema = [];
    public ?string $published = null;
    public ?string $modified = null;

    public static function get(): self
    {
        return app(self::class);
    }

    public static function template(string $title): string
    {
        return str_replace(['{title}', '{site}'], [$title, Settings::get('site_name')], (string) Settings::get('seo_title_template', '{title} | {site}'));
    }

    public static function pageDefaults(string $key): array
    {
        $cfg = config('seo_pages.'.$key, []);
        $site = Settings::get('site_name');

        return [
            'title' => str_replace('{site}', $site, $cfg['title'] ?? $site),
            'description' => $cfg['description'] ?? Settings::get('meta_description'),
            'noindex' => (bool) ($cfg['noindex'] ?? false),
        ];
    }

    /** Fixed pages: values from Admin → SEO → Page meta, else config defaults. */
    public function page(string $key): self
    {
        $d = static::pageDefaults($key);
        $m = SeoMeta::forKey($key);
        $this->title = $m?->title ?: $d['title'];
        $this->description = $m?->description ?: $d['description'];
        $this->keywords = $m?->keywords;
        $this->ogTitle = $m?->og_title;
        $this->ogDescription = $m?->og_description;
        $this->image = $m?->og_image ?: $this->image;
        $this->canonical = $m?->canonical ?: $this->canonical;
        $this->noindex = $m ? $m->noindex : $d['noindex'];
        $this->nofollow = (bool) $m?->nofollow;
        if ($key !== 'home' && isset(config('seo_pages')[$key])) {
            $this->crumb(config('seo_pages')[$key]['label']);
        }

        return $this;
    }

    /** Content models with meta_title / meta_description / og_image / noindex columns. */
    public function model(Model $m, ?string $fallbackTitle = null, ?string $fallbackDesc = null, ?string $image = null, string $type = 'website'): self
    {
        $this->title = $m->meta_title ?: static::template($fallbackTitle ?? ($m->title ?? ''));
        $this->description = $m->meta_description ?: Str::limit(strip_tags((string) $fallbackDesc), 158, '…');
        $this->keywords = $m->focus_keyword;
        $this->image = $m->og_image ?: $image;
        $this->noindex = (bool) $m->noindex;
        $this->type = $type;
        $this->modified = optional($m->updated_at)->toAtomString();

        return $this;
    }

    public function crumb(string $label, ?string $url = null): self
    {
        $this->crumbs[] = ['label' => $label, 'url' => $url ?? url()->current()];

        return $this;
    }

    public function schema(array $data): self
    {
        $this->schema[] = $data;

        return $this;
    }

    public function robots(): string
    {
        $noindex = $this->noindex || Settings::bool('robots_noindex');

        return ($noindex ? 'noindex' : 'index').','.($this->nofollow || Settings::bool('robots_noindex') ? 'nofollow' : 'follow')
            .($noindex ? '' : ',max-image-preview:large,max-snippet:-1,max-video-preview:-1');
    }

    public function graph(): array
    {
        $site = Settings::get('site_name');
        $home = url('/');
        $logo = Media::url(Settings::get('logo_square') ?: Settings::get('logo'));
        $sameAs = array_values(array_filter([Settings::get('social_linkedin'), Settings::get('social_x'), Settings::get('social_facebook'), Settings::get('social_instagram'), Settings::get('social_youtube')]));

        $org = array_filter([
            '@type' => Settings::get('schema_org_type', 'ProfessionalService'),
            '@id' => $home.'#organization',
            'name' => $site,
            'legalName' => Settings::get('legal_name'),
            'url' => $home,
            'logo' => $logo,
            'image' => $logo ?: Media::url(Settings::get('og_image')),
            'description' => Settings::get('meta_description'),
            'email' => Settings::get('contact_email'),
            'telephone' => Settings::get('phone'),
            'foundingDate' => Settings::get('founding_year'),
            'areaServed' => Settings::get('area_served', 'Worldwide'),
            'priceRange' => Settings::get('schema_price_range'),
            'address' => Settings::get('address') ? ['@type' => 'PostalAddress', 'streetAddress' => Settings::get('address')] : null,
            'sameAs' => $sameAs ?: null,
        ]);

        $graph = [
            $org,
            ['@type' => 'WebSite', '@id' => $home.'#website', 'url' => $home, 'name' => $site, 'publisher' => ['@id' => $home.'#organization'], 'inLanguage' => 'en'],
        ];

        if ($this->crumbs) {
            $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home]];
            foreach ($this->crumbs as $i => $c) {
                $items[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $c['label'], 'item' => $c['url']];
            }
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
        }

        foreach ($this->schema as $extra) {
            $graph[] = $extra;
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /** All <head> SEO tags. */
    public function render(): string
    {
        $title = $this->title ?: Settings::get('meta_title') ?: Settings::get('site_name');
        $desc = $this->description ?: Settings::get('meta_description');
        $canonical = $this->canonical ?: url()->current();
        $image = Media::url($this->image ?: Settings::get('og_image'));
        $image = $image && ! Str::startsWith($image, 'http') ? url($image) : $image;

        $t = [];
        $t[] = '<title>'.e($title).'</title>';
        $t[] = '<meta name="description" content="'.e($desc).'">';
        if ($this->keywords) {
            $t[] = '<meta name="keywords" content="'.e($this->keywords).'">';
        }
        $t[] = '<meta name="robots" content="'.$this->robots().'">';
        $t[] = '<link rel="canonical" href="'.e($canonical).'">';
        $t[] = '<meta property="og:locale" content="en_US">';
        $t[] = '<meta property="og:type" content="'.e($this->type).'">';
        $t[] = '<meta property="og:site_name" content="'.e(Settings::get('site_name')).'">';
        $t[] = '<meta property="og:title" content="'.e($this->ogTitle ?: $title).'">';
        $t[] = '<meta property="og:description" content="'.e($this->ogDescription ?: $desc).'">';
        $t[] = '<meta property="og:url" content="'.e($canonical).'">';
        if ($image) {
            $t[] = '<meta property="og:image" content="'.e($image).'">';
            $t[] = '<meta property="og:image:alt" content="'.e($this->ogTitle ?: $title).'">';
        }
        if ($this->type === 'article') {
            if ($this->published) {
                $t[] = '<meta property="article:published_time" content="'.e($this->published).'">';
            }
            if ($this->modified) {
                $t[] = '<meta property="article:modified_time" content="'.e($this->modified).'">';
            }
        }
        $t[] = '<meta name="twitter:card" content="'.($image ? 'summary_large_image' : 'summary').'">';
        if ($h = Settings::get('twitter_handle')) {
            $t[] = '<meta name="twitter:site" content="@'.e(ltrim($h, '@')).'">';
        }
        foreach ([
            'google_verification' => 'google-site-verification', 'bing_verification' => 'msvalidate.01',
            'yandex_verification' => 'yandex-verification', 'pinterest_verification' => 'p:domain_verify',
            'facebook_verification' => 'facebook-domain-verification',
        ] as $key => $name) {
            if ($v = Settings::get($key)) {
                $t[] = '<meta name="'.$name.'" content="'.e($v).'">';
            }
        }
        $t[] = '<link rel="alternate" type="application/rss+xml" title="'.e(Settings::get('site_name')).' blog" href="'.e(route('feed')).'">';
        if (Settings::bool('llms_enabled')) {
            $t[] = '<link rel="alternate" type="text/plain" title="LLM summary" href="'.e(url('/llms.txt')).'">';
        }
        $t[] = '<script type="application/ld+json">'.json_encode($this->graph(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG).'</script>';

        return implode("\n    ", $t);
    }
}
