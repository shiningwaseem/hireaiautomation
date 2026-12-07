<?php

/*
|--------------------------------------------------------------------------
| Admin CRUD resources
|--------------------------------------------------------------------------
| One generic controller powers all of these. Field types:
| text, slug, textarea, markdown, number, bool, select, image, lines, datetime, color
| Add a field here + a column in a migration and it appears in the admin.
*/

$seo = [
    'meta_title' => ['label' => 'SEO title', 'type' => 'seo_title', 'rules' => 'nullable|max:255', 'group' => 'SEO', 'help' => '30–60 characters. Leave empty to use the page name.'],
    'meta_description' => ['label' => 'SEO description', 'type' => 'seo_description', 'rules' => 'nullable|max:500', 'group' => 'SEO', 'help' => '70–160 characters. Shown under the title in Google.'],
    'focus_keyword' => ['label' => 'Focus keyword', 'type' => 'text', 'rules' => 'nullable|max:255', 'group' => 'SEO'],
    'og_image' => ['label' => 'Social share image (1200×630)', 'type' => 'image', 'group' => 'SEO'],
    'noindex' => ['label' => 'Hide this page from search engines (noindex)', 'type' => 'bool', 'default' => false, 'group' => 'SEO'],
];

return [

    'services' => [
        'model' => App\Models\Service::class,
        'label' => 'Services',
        'singular' => 'Service',
        'icon' => 'layers',
        'columns' => ['title' => 'Title', 'price_from' => 'From', 'is_featured' => 'On home', 'is_active' => 'Active', 'sort_order' => 'Order'],
        'search' => ['title', 'summary'],
        'order' => ['sort_order', 'asc'],
        'view_url' => 'services/{slug}',
        'fields' => [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|max:200'],
            'slug' => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title'],
            'eyebrow' => ['label' => 'Small label above title', 'type' => 'text', 'rules' => 'nullable|max:100'],
            'icon' => ['label' => 'Icon', 'type' => 'select', 'options' => 'icons'],
            'summary' => ['label' => 'Short summary (cards)', 'type' => 'textarea', 'rules' => 'nullable|max:600'],
            'features' => ['label' => 'Key features / use cases', 'type' => 'lines', 'help' => 'One per line'],
            'price_from' => ['label' => 'Price line', 'type' => 'text', 'rules' => 'nullable|max:100', 'help' => 'e.g. From $8k, fixed price'],
            'timeline' => ['label' => 'Typical timeline', 'type' => 'text', 'rules' => 'nullable|max:100'],
            'body' => ['label' => 'Full page content', 'type' => 'markdown'],
            'image' => ['label' => 'Image', 'type' => 'image'],
            'is_featured' => ['label' => 'Show on homepage', 'type' => 'bool', 'default' => true],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ] + $seo,
    ],

    'industries' => [
        'model' => App\Models\Industry::class,
        'label' => 'Industries',
        'singular' => 'Industry',
        'icon' => 'building-2',
        'columns' => ['title' => 'Title', 'is_featured' => 'On home', 'is_active' => 'Active', 'sort_order' => 'Order'],
        'search' => ['title'],
        'order' => ['sort_order', 'asc'],
        'view_url' => 'industries/{slug}',
        'fields' => [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|max:200'],
            'slug' => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title'],
            'icon' => ['label' => 'Icon', 'type' => 'select', 'options' => 'icons'],
            'summary' => ['label' => 'Short summary', 'type' => 'textarea', 'rules' => 'nullable|max:600'],
            'tags' => ['label' => 'Tags / workflows', 'type' => 'lines', 'help' => 'Also used as the choices in the form at the top of the industry page.'],
            'pains' => ['label' => 'Problems we fix (page section)', 'type' => 'lines', 'help' => 'One per line: The problem today|What the agent does about it'],
            'body' => ['label' => 'Full page content', 'type' => 'markdown'],
            'service_slugs' => ['label' => 'Services shown on this industry page', 'type' => 'checklist', 'options' => 'services', 'help' => 'Leave all unticked to show the homepage services.'],
            'is_featured' => ['label' => 'Show on homepage', 'type' => 'bool', 'default' => true],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ] + $seo,
    ],

    'projects' => [
        'model' => App\Models\Project::class,
        'label' => 'Portfolio',
        'singular' => 'Project',
        'icon' => 'briefcase',
        'columns' => ['title' => 'Title', 'category' => 'Category', 'industry' => 'Industry', 'is_featured' => 'Featured', 'is_active' => 'Active'],
        'search' => ['title', 'industry', 'client'],
        'order' => ['sort_order', 'asc'],
        'view_url' => 'portfolio/{slug}',
        'fields' => [
            'title' => ['label' => 'Project name', 'type' => 'text', 'rules' => 'required|max:200'],
            'slug' => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title'],
            'category' => ['label' => 'Category', 'type' => 'select', 'options' => ['AI' => 'AI', 'Automation' => 'Automation', 'Web' => 'Web', 'E-commerce' => 'E-commerce', 'Mobile' => 'Mobile']],
            'industry' => ['label' => 'Industry', 'type' => 'text', 'rules' => 'nullable|max:100'],
            'client' => ['label' => 'Client (optional)', 'type' => 'text', 'rules' => 'nullable|max:150'],
            'summary' => ['label' => 'Summary', 'type' => 'textarea', 'rules' => 'nullable|max:800'],
            'problem' => ['label' => 'The problem', 'type' => 'markdown', 'group' => 'Case study'],
            'solution' => ['label' => 'What we built', 'type' => 'markdown', 'group' => 'Case study'],
            'results' => ['label' => 'Highlights', 'type' => 'lines', 'group' => 'Case study', 'help' => 'One result per line'],
            'tech' => ['label' => 'Tech stack', 'type' => 'lines', 'help' => 'One per line'],
            'image' => ['label' => 'Cover image', 'type' => 'image'],
            'url' => ['label' => 'Live URL', 'type' => 'text', 'rules' => 'nullable|url|max:255'],
            'is_featured' => ['label' => 'Featured (homepage)', 'type' => 'bool', 'default' => false],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ] + $seo,
    ],

    'steps' => [
        'model' => App\Models\Step::class,
        'label' => 'Process steps',
        'singular' => 'Step',
        'icon' => 'list-checks',
        'columns' => ['title' => 'Title', 'is_active' => 'Active', 'sort_order' => 'Order'],
        'search' => ['title'],
        'order' => ['sort_order', 'asc'],
        'fields' => [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|max:200'],
            'body' => ['label' => 'Description', 'type' => 'textarea', 'rules' => 'nullable|max:1000'],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ],
    ],

    'testimonials' => [
        'model' => App\Models\Testimonial::class,
        'label' => 'Testimonials',
        'singular' => 'Testimonial',
        'icon' => 'quote',
        'columns' => ['name' => 'Name', 'company' => 'Company', 'rating' => 'Rating', 'is_active' => 'Active'],
        'search' => ['name', 'company', 'quote'],
        'order' => ['sort_order', 'asc'],
        'fields' => [
            'name' => ['label' => 'Name', 'type' => 'text', 'rules' => 'required|max:150'],
            'role' => ['label' => 'Role', 'type' => 'text', 'rules' => 'nullable|max:150'],
            'company' => ['label' => 'Company', 'type' => 'text', 'rules' => 'nullable|max:150'],
            'quote' => ['label' => 'Quote', 'type' => 'textarea', 'rules' => 'required|max:1500'],
            'rating' => ['label' => 'Rating (1-5)', 'type' => 'number', 'rules' => 'nullable|integer|min:1|max:5', 'default' => 5],
            'photo' => ['label' => 'Photo', 'type' => 'image'],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ],
    ],

    'faqs' => [
        'model' => App\Models\Faq::class,
        'label' => 'FAQs',
        'singular' => 'FAQ',
        'icon' => 'circle-help',
        'columns' => ['question' => 'Question', 'group' => 'Shown on', 'is_active' => 'Active', 'sort_order' => 'Order'],
        'search' => ['question', 'answer'],
        'order' => ['sort_order', 'asc'],
        'fields' => [
            'question' => ['label' => 'Question', 'type' => 'text', 'rules' => 'required|max:255'],
            'answer' => ['label' => 'Answer', 'type' => 'textarea', 'rules' => 'required|max:3000'],
            'group' => ['label' => 'Show on', 'type' => 'select', 'options' => ['home' => 'Homepage', 'audit' => 'Audit page', 'services' => 'Service pages', 'campaign' => 'Campaign pages']],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ],
    ],

    'campaigns' => [
        'model' => App\Models\Campaign::class,
        'label' => 'Campaign pages',
        'singular' => 'Campaign page',
        'icon' => 'megaphone',
        'columns' => ['title' => 'Title', 'slug' => 'URL /lp/…', 'views' => 'Views', 'leads_count' => 'Leads', 'is_active' => 'Active'],
        'search' => ['title', 'headline'],
        'order' => ['id', 'desc'],
        'view_url' => 'lp/{slug}',
        'fields' => [
            'title' => ['label' => 'Internal name', 'type' => 'text', 'rules' => 'required|max:200', 'help' => 'e.g. Google Ads – Healthcare US – Nov'],
            'slug' => ['label' => 'URL slug (/lp/...)', 'type' => 'slug', 'from' => 'title'],
            'badge' => ['label' => 'Offer badge', 'type' => 'text', 'rules' => 'nullable|max:150'],
            'headline' => ['label' => 'Headline', 'type' => 'text', 'rules' => 'required|max:255'],
            'subheadline' => ['label' => 'Sub-headline', 'type' => 'textarea', 'rules' => 'nullable|max:800'],
            'bullets' => ['label' => 'Benefit bullets', 'type' => 'lines'],
            'body' => ['label' => 'Extra content (below fold)', 'type' => 'markdown'],
            'service_interest' => ['label' => 'Tag leads with service', 'type' => 'text', 'rules' => 'nullable|max:150'],
            'form_title' => ['label' => 'Form title', 'type' => 'text', 'rules' => 'nullable|max:150'],
            'cta_text' => ['label' => 'Form button text', 'type' => 'text', 'rules' => 'nullable|max:80'],
            'image' => ['label' => 'Hero image (optional)', 'type' => 'image'],
            'show_nav' => ['label' => 'Show site menu (off = higher conversion)', 'type' => 'bool', 'default' => false],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
        ] + array_replace($seo, ['noindex' => ['label' => 'Hide from search engines (recommended for ad landing pages)', 'type' => 'bool', 'default' => true, 'group' => 'SEO']]),
    ],

    'posts' => [
        'model' => App\Models\Post::class,
        'label' => 'Blog posts',
        'singular' => 'Post',
        'icon' => 'newspaper',
        'columns' => ['title' => 'Title', 'published_at' => 'Published', 'is_published' => 'Live'],
        'search' => ['title', 'excerpt'],
        'order' => ['published_at', 'desc'],
        'view_url' => 'blog/{slug}',
        'fields' => [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|max:255'],
            'slug' => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title'],
            'excerpt' => ['label' => 'Excerpt', 'type' => 'textarea', 'rules' => 'nullable|max:600'],
            'body' => ['label' => 'Content', 'type' => 'markdown'],
            'cover' => ['label' => 'Cover image', 'type' => 'image'],
            'author' => ['label' => 'Author', 'type' => 'text', 'rules' => 'nullable|max:150'],
            'published_at' => ['label' => 'Publish date', 'type' => 'datetime', 'rules' => 'nullable|date'],
            'is_published' => ['label' => 'Published', 'type' => 'bool', 'default' => true],
        ] + $seo,
    ],

    'pages' => [
        'model' => App\Models\Page::class,
        'label' => 'Pages',
        'singular' => 'Page',
        'icon' => 'file-text',
        'columns' => ['title' => 'Title', 'slug' => 'URL', 'is_active' => 'Active'],
        'search' => ['title'],
        'order' => ['title', 'asc'],
        'view_url' => '{slug}',
        'fields' => [
            'title' => ['label' => 'Title', 'type' => 'text', 'rules' => 'required|max:255'],
            'slug' => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title', 'help' => 'Page will live at /your-slug'],
            'subtitle' => ['label' => 'Subtitle', 'type' => 'text', 'rules' => 'nullable|max:255'],
            'body' => ['label' => 'Content', 'type' => 'markdown'],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
        ] + $seo,
    ],

    'redirects' => [
        'model' => App\Models\Redirect::class,
        'label' => 'Redirects',
        'singular' => 'Redirect',
        'icon' => 'refresh-cw',
        'section' => 'seo',
        'columns' => ['from_path' => 'From', 'to_url' => 'To', 'status_code' => 'Type', 'hits' => 'Hits', 'is_active' => 'Active'],
        'search' => ['from_path', 'to_url'],
        'order' => ['id', 'desc'],
        'fields' => [
            'from_path' => ['label' => 'Old path', 'type' => 'text', 'rules' => 'required|max:255', 'help' => 'e.g. /old-services-page'],
            'to_url' => ['label' => 'Redirect to', 'type' => 'text', 'rules' => 'required|max:255', 'help' => 'A path like /services or a full URL'],
            'status_code' => ['label' => 'Type', 'type' => 'select', 'options' => ['301' => '301 Permanent (keeps SEO value)', '302' => '302 Temporary', '307' => '307 Temporary (keep method)', '308' => '308 Permanent (keep method)']],
            'is_active' => ['label' => 'Active', 'type' => 'bool', 'default' => true],
        ],
    ],
];
