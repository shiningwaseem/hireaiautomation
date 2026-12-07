<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Step;
use App\Models\Testimonial;
use App\Support\Media;
use App\Support\Seo;
use App\Support\Settings;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        Seo::get()->page('home');

        return view('site.home', [
            'services' => Service::active()->where('is_featured', true)->ordered()->get(),
            'steps' => Step::active()->ordered()->get(),
            'industries' => Industry::active()->where('is_featured', true)->ordered()->get(),
            'projects' => Project::active()->where('is_featured', true)->ordered()->take(5)->get(),
            'testimonials' => Testimonial::active()->ordered()->get(),
            'faqs' => Faq::active()->where('group', 'home')->ordered()->get(),
            'posts' => Post::active()->ordered()->take(3)->get(),
        ]);
    }

    public function services()
    {
        Seo::get()->page('services');

        return view('site.services.index', [
            'services' => Service::active()->ordered()->get(),
            'steps' => Step::active()->ordered()->get(),
        ]);
    }

    public function service(string $slug)
    {
        $service = Service::active()->where('slug', $slug)->firstOrFail();
        Seo::get()->model($service, $service->title, $service->summary, $service->image)
            ->crumb('Services', route('services'))->crumb($service->title)
            ->schema(array_filter([
                '@type' => 'Service', 'name' => $service->title, 'description' => $service->summary,
                'provider' => ['@id' => url('/').'#organization'], 'areaServed' => Settings::get('area_served', 'Worldwide'),
                'url' => route('services.show', $service->slug),
                'offers' => $service->price_from ? ['@type' => 'Offer', 'priceCurrency' => 'USD', 'description' => $service->price_from] : null,
            ]));

        // One FAQPage schema: Q&As written in the page body + any shared "services" FAQs.
        $faqs = Faq::active()->where('group', 'services')->ordered()->get();
        $qa = collect(Media::faqsFromMarkdown($service->body))
            ->concat($faqs->map(fn ($f) => ['q' => $f->question, 'a' => $f->answer]))
            ->unique('q')->values();
        if ($qa->isNotEmpty()) {
            Seo::get()->schema(['@type' => 'FAQPage', 'mainEntity' => $qa->map(fn ($f) => [
                '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ])->all()]);
        }

        return view('site.services.show', [
            'service' => $service,
            'others' => Service::active()->where('id', '!=', $service->id)->ordered()->get(),
            'faqs' => $faqs,
            'faqSchema' => false,
            'projects' => Project::active()->ordered()->take(3)->get(),
        ]);
    }

    public function industries()
    {
        Seo::get()->page('industries');

        return view('site.industries.index', ['industries' => Industry::active()->ordered()->get()]);
    }

    public function industry(string $slug)
    {
        $industry = Industry::active()->where('slug', $slug)->firstOrFail();
        Seo::get()->model($industry, 'AI & Automation for '.$industry->title, $industry->summary)
            ->crumb('Industries', route('industries'))->crumb($industry->title);

        // Services picked for this industry in the admin, in the order of the services list.
        $picked = array_filter((array) $industry->service_slugs);
        $services = $picked
            ? Service::active()->whereIn('slug', $picked)->ordered()->get()
            : Service::active()->where('is_featured', true)->ordered()->get();

        $qa = Media::faqsFromMarkdown($industry->body);
        if ($qa) {
            Seo::get()->schema(['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $qa)]);
        }
        Seo::get()->schema([
            '@type' => 'ItemList', 'name' => 'AI and automation services for '.$industry->title,
            'itemListElement' => $services->values()->map(fn ($sv, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $sv->title, 'url' => route('services.show', $sv->slug),
            ])->all(),
        ]);

        return view('site.industries.show', [
            'industry' => $industry,
            'projects' => Project::active()->where('industry', 'like', '%'.strtok($industry->title, ' &').'%')->ordered()->take(3)->get(),
            'services' => $services,
        ]);
    }

    public function portfolio(Request $request)
    {
        Seo::get()->page('portfolio');
        $all = Project::active()->ordered()->get();
        $categories = $all->pluck('category')->filter()->unique()->values();
        $cat = $request->query('category');
        $projects = $cat ? $all->where('category', $cat) : $all;
        if ($cat) {
            Seo::get()->canonical = route('portfolio');
        }

        return view('site.portfolio.index', compact('projects', 'categories', 'cat', 'all'));
    }

    public function project(string $slug)
    {
        $project = Project::active()->where('slug', $slug)->firstOrFail();
        Seo::get()->model($project, $project->title.' Case Study', $project->summary, $project->image)
            ->crumb('Portfolio', route('portfolio'))->crumb($project->title)
            ->schema(array_filter([
                '@type' => 'CreativeWork', 'name' => $project->title, 'description' => $project->summary,
                'creator' => ['@id' => url('/').'#organization'], 'about' => $project->industry,
                'keywords' => $project->tech ? implode(', ', $project->tech) : null,
                'image' => $project->image ? url(Media::url($project->image)) : null,
            ]));

        return view('site.portfolio.show', [
            'project' => $project,
            'more' => Project::active()->where('id', '!=', $project->id)->ordered()->take(3)->get(),
        ]);
    }

    public function blog()
    {
        Seo::get()->page('blog');
        $posts = Post::active()->ordered()->paginate(9);
        if ($posts->currentPage() > 1) {
            Seo::get()->canonical = $posts->url($posts->currentPage());
        }

        return view('site.blog.index', ['posts' => $posts]);
    }

    public function post(string $slug)
    {
        $post = Post::active()->where('slug', $slug)->firstOrFail();
        $seo = Seo::get()->model($post, $post->title, $post->excerpt, $post->cover, 'article')
            ->crumb('Blog', route('blog'))->crumb($post->title);
        $seo->published = optional($post->published_at)->toAtomString();
        $seo->schema(array_filter([
            '@type' => 'BlogPosting', 'headline' => $post->title, 'description' => $post->excerpt,
            'datePublished' => $seo->published, 'dateModified' => $seo->modified,
            'author' => ['@type' => $post->author ? 'Person' : 'Organization', 'name' => $post->author ?: Settings::get('site_name')],
            'publisher' => ['@id' => url('/').'#organization'],
            'mainEntityOfPage' => route('blog.show', $post->slug),
            'image' => $post->cover ? url(Media::url($post->cover)) : null,
            'wordCount' => str_word_count(strip_tags((string) $post->body)),
        ]));
        if ($qa = Media::faqsFromMarkdown($post->body)) {
            $seo->schema(['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $qa)]);
        }

        return view('site.blog.show', [
            'post' => $post,
            'more' => Post::active()->where('id', '!=', $post->id)->ordered()->take(3)->get(),
        ]);
    }

    public function audit()
    {
        abort_unless(Settings::bool('audit_enabled'), 404);
        Seo::get()->page('audit')->schema([
            '@type' => 'Offer', 'name' => Settings::get('audit_title'), 'price' => (string) Settings::get('audit_price'),
            'priceCurrency' => 'USD', 'url' => route('audit'), 'seller' => ['@id' => url('/').'#organization'],
        ]);

        return view('site.audit', ['faqs' => Faq::active()->where('group', 'audit')->ordered()->get()]);
    }

    public function book()
    {
        Seo::get()->page('book');

        $mode = \App\Support\Booking::mode();

        return view('site.book', [
            'services' => Service::active()->ordered()->get(),
            'mode' => $mode,
            'slots' => $mode === 'calendar' ? \App\Support\Booking::slots() : [],
            'duration' => \App\Support\Booking::duration(),
        ]);
    }

    public function contact()
    {
        Seo::get()->page('contact')->schema(['@type' => 'ContactPage', 'url' => route('contact'), 'about' => ['@id' => url('/').'#organization']]);

        return view('site.contact', ['services' => Service::active()->ordered()->get()]);
    }

    public function roi()
    {
        Seo::get()->page('roi')->schema([
            '@type' => 'WebApplication', 'name' => 'Automation ROI Calculator', 'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Any', 'url' => route('tools.roi'), 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
        ]);

        return view('site.roi');
    }

    public function campaign(string $slug)
    {
        $campaign = Campaign::active()->where('slug', $slug)->firstOrFail();
        Seo::get()->model($campaign, $campaign->headline, $campaign->subheadline, $campaign->image);
        if (! request()->session()->has('lp_seen_'.$campaign->id)) {
            $campaign->increment('views');
            request()->session()->put('lp_seen_'.$campaign->id, true);
        }

        return view('site.campaign', [
            'campaign' => $campaign,
            'testimonials' => Testimonial::active()->ordered()->take(3)->get(),
            'steps' => Step::active()->ordered()->get(),
            'faqs' => Faq::active()->where('group', 'campaign')->ordered()->get(),
        ]);
    }

    public function thanks()
    {
        Seo::get()->page('thanks');

        return view('site.thanks');
    }

    public function page(string $slug)
    {
        $page = Page::active()->where('slug', $slug)->firstOrFail();
        Seo::get()->model($page, $page->title, $page->subtitle ?: $page->body)->crumb($page->title);

        return view('site.page', compact('page'));
    }
}
