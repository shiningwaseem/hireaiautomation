<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Step;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Demo content for the three service lines. Everything is editable in /admin.
 * Replace the sample portfolio items with your own real projects before launch.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Admin user -------------------------------------------------
        // No ADMIN_EMAIL? The first visit to /admin opens a one-time setup form instead.
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD') ?: Str::password(14, symbols: false);
        if ($email && ! User::where('email', $email)->exists()) {
            User::create(['name' => 'Admin', 'email' => $email, 'password' => Hash::make($password), 'is_admin' => true]);
            $this->command?->warn("Admin login → {$email} / {$password}  (change it in Admin → My profile)");
        }

        // ---- Settings (store defaults so the admin sees them) ------------
        foreach (Settings::defaults() as $key => $value) {
            \App\Models\Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
        Settings::flush();

        // ---- Services (the three offers) ---------------------------------
        $services = [
            [
                'title' => 'AI Agents for Healthcare & Fintech', 'icon' => 'bot', 'eyebrow' => 'Regulated operations',
                'summary' => 'Custom AI agents that handle the queue work in revenue cycle and financial operations, with a person reviewing every high-risk step and an audit log on every action.',
                'features' => ['Prior authorization & eligibility checks', 'Denial management & appeals drafting', 'KYC / onboarding document review', 'Dispute handling & reconciliation', 'Human-in-the-loop review + full audit trail'],
                'price_from' => 'From $12k, fixed price', 'timeline' => '4–10 weeks',
                'body' => "## Where it fits\nQueues where the rules are written down and the work is assembly: pulling data from portals, checking it against policy, drafting the output. The agent does the assembly. Your team keeps the judgement.\n\n## How we keep it safe\n- Sensitive data stays inside your approved systems\n- Every decision is logged and can be overridden by a person\n- Role-based access and environment separation from day one\n\n## What you get\nA working agent connected to your systems, an admin dashboard, documentation, and a 30 day bug-fix warranty.",
            ],
            [
                'title' => 'AI Automation & Custom Web Apps', 'icon' => 'zap', 'eyebrow' => 'Any business',
                'summary' => 'Chatbots, lead-qualification agents, CRM and email automations, internal dashboards and custom web apps that remove hours of manual work every week.',
                'features' => ['Website & WhatsApp lead-qualification bots', 'CRM, email and spreadsheet automations', 'Document & invoice processing', 'Internal dashboards and admin panels', 'Custom SaaS / web applications'],
                'price_from' => 'From $3k, fixed price', 'timeline' => '2–8 weeks',
                'body' => "## Typical projects\n- An AI agent that answers website leads 24/7, qualifies them and books calls into your calendar\n- Automations that move data between your forms, CRM, accounting and email tools\n- A custom portal or dashboard that replaces a pile of spreadsheets\n\n## How it works\nWe start with a short call, map the workflow, agree a fixed scope and price, and build in milestones you approve.",
            ],
            [
                'title' => 'Websites & E-commerce', 'icon' => 'globe', 'eyebrow' => 'Grow online',
                'summary' => 'Fast, SEO-ready websites and online stores with a full admin panel, payment gateways and booking systems, designed to turn visitors into customers.',
                'features' => ['Business & agency websites', 'Online stores with Stripe / PayPal', 'Booking & appointment systems', 'Landing pages for ad campaigns', 'SEO, speed and analytics setup'],
                'price_from' => 'From $1.5k, fixed price', 'timeline' => '1–6 weeks',
                'body' => "## Built to convert\nEvery site ships with clear calls to action, lead forms that feed a simple CRM, analytics and ad-pixel tracking, and an admin panel so you can edit everything yourself.\n\n## Included\n- Mobile-first design\n- Technical SEO and fast hosting setup\n- Payment gateway integration\n- 30 day bug-fix warranty",
            ],
        ];
        foreach ($services as $i => $sv) {
            Service::updateOrCreate(['slug' => Str::slug($sv['title'])], $sv + ['sort_order' => $i, 'is_featured' => true, 'is_active' => true]);
        }

        // ---- Industries ---------------------------------------------------
        $industries = [
            ['Healthcare', 'heart-pulse', 'Revenue cycle and admin work: prior auth, denials, eligibility, medical records requests. A person reviews every high-risk step.', ['Prior auth', 'Denials', 'Eligibility', 'Records requests']],
            ['Fintech & Financial Services', 'landmark', 'KYC and onboarding review, dispute handling, reconciliation and loan operations, with an audit log and human override on every decision.', ['KYC review', 'Disputes', 'Reconciliation', 'Loan ops']],
            ['E-commerce & Retail', 'shopping-cart', 'Stores, product feeds, order and support automation, and AI assistants that answer pre-sale questions and recover carts.', ['Online stores', 'Support bots', 'Order automation']],
            ['Real Estate', 'house', 'Lead capture and qualification, listing sites, CRM automation and follow-up sequences for agents and brokerages.', ['Lead bots', 'Listing sites', 'CRM automation']],
            ['Restaurants & Hospitality', 'utensils', 'Online ordering, reservations, menu management and WhatsApp ordering assistants.', ['Online ordering', 'Reservations', 'WhatsApp bots']],
            ['Professional Services', 'briefcase', 'Client intake, document processing, scheduling and proposal automation for agencies, clinics, law and accounting firms.', ['Client intake', 'Document AI', 'Scheduling']],
        ];
        foreach ($industries as $i => [$title, $icon, $summary, $tags]) {
            Industry::updateOrCreate(['slug' => Str::slug($title)], compact('title', 'icon', 'summary', 'tags') + ['sort_order' => $i, 'is_featured' => true, 'is_active' => true]);
        }

        // ---- Process steps ------------------------------------------------
        if (Step::count() === 0) foreach ([
            ['Book a 20 minute call', 'We map one workflow or project: what your team repeats, the systems it touches, and where a person must stay in the loop.'],
            ['Audit & fixed quote', 'You get a written build plan, a risk list and a fixed price. The audit fee is credited toward the build.'],
            ['Build in three milestones', '40% to start, 30% at the agreed midpoint, 30% at delivery, against written acceptance criteria. 30 day bug-fix warranty.'],
        ] as $i => [$title, $body]) {
            Step::create(['title' => $title, 'body' => $body, 'sort_order' => $i]);
        }

        // ---- FAQs ---------------------------------------------------------
        $faqs = [
            ['home', 'What does it cost?', 'Most builds are fixed price: websites from about $1.5k, automations from $3k, and AI agents for regulated operations from $12k. We give you an exact fixed quote after the call or audit.'],
            ['home', 'How do payments work?', 'Fixed price, paid in three milestones: 40% to start, 30% at the agreed midpoint and 30% at delivery. Each milestone has written acceptance criteria. All invoices are in USD.'],
            ['home', 'Do you work with clients outside the US?', 'Yes. We work with clients worldwide, remotely, and invoice in USD.'],
            ['home', 'Is my data safe?', 'We build with privacy and security controls from day one, use least-privilege access, and you own the code and data.'],
            ['home', "What if it doesn't work?", 'We agree the spec before kickoff and you approve each milestone before paying for it. If a deliverable misses the spec, we fix it at no extra cost. Every build has a 30 day bug-fix warranty.'],
            ['audit', 'Do you need sensitive data for the audit?', 'No. The audit uses process documents, screenshots and sample (anonymised) data only.'],
            ['audit', 'What happens if I do not go ahead with the build?', 'You keep the written plan and quote. You are free to build it yourself or with anyone else.'],
            ['campaign', 'How fast can you start?', 'Usually within one to two weeks of the call.'],
            ['campaign', 'Is the consultation really free?', 'Yes. 20 minutes, no pitch deck. If we are not a fit, we will tell you.'],
        ];
        foreach ($faqs as $i => [$group, $q, $a]) {
            Faq::firstOrCreate(['question' => $q], ['group' => $group, 'answer' => $a, 'sort_order' => $i]);
        }

        // ---- Sample portfolio (REPLACE with your real projects) -----------
        $projects = [
            ['Sample: Prior-Auth Assistant', 'AI', 'Healthcare', 'An agent that gathers chart data, checks payer rules and drafts prior authorization requests for staff review.', ['Python', 'FastAPI', 'LLM', 'PostgreSQL'], ['Cut manual prep time per request', 'Every draft reviewed by staff', 'Full audit log']],
            ['Sample: KYC Review Agent', 'AI', 'Fintech', 'Document extraction and policy checks for onboarding, with a human override on every decision.', ['Laravel', 'OCR', 'LLM', 'MySQL'], ['Faster onboarding queue', 'Consistent policy checks']],
            ['Sample: Lead Qualification Bot', 'Automation', 'Real Estate', 'A website and WhatsApp bot that qualifies buyer leads, logs them in the CRM and books viewings.', ['Node.js', 'WhatsApp API', 'HubSpot'], ['24/7 response to leads', 'Calls booked automatically']],
            ['Sample: Online Watch Store', 'E-commerce', 'Retail', 'A fast e-commerce store with admin panel, Stripe and PayPal checkout, and SEO-ready product pages.', ['Laravel', 'Tailwind', 'Stripe', 'PayPal'], ['Mobile-first checkout', 'Admin-managed catalogue']],
            ['Sample: Clinic Booking Website', 'Web', 'Healthcare', 'Marketing website with online appointment booking, reminders and a simple patient intake form.', ['Laravel', 'MySQL', 'Tailwind'], ['Online bookings without phone calls']],
            ['Sample: Operations Dashboard', 'Automation', 'Professional Services', 'Internal dashboard that replaced spreadsheets, with automated reports emailed every Monday.', ['React', 'Laravel API', 'Charts'], ['Hours of weekly reporting automated']],
        ];
        foreach ($projects as $i => [$title, $cat, $ind, $summary, $tech, $results]) {
            Project::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title, 'category' => $cat, 'industry' => $ind, 'summary' => $summary, 'tech' => $tech, 'results' => $results,
                'problem' => 'Describe the client problem here: what was slow, manual or costly.',
                'solution' => 'Describe what you built, how it connects to their systems, and where people stay in the loop.',
                'is_featured' => $i < 6, 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        // ---- Pages ------------------------------------------------------------
        $pages = [
            ['About us', 'about', 'Fixed-price AI agents, automation and websites for teams worldwide.', "## Who we are\nWe are a small senior team of engineers who build AI agents, automations and websites at a fixed price.\n\n## How we work\n- One scope, one fixed price, three milestones\n- You own the code and the data\n- A person stays in the loop wherever it matters\n\n## Where we work\nWe work remotely with clients worldwide and invoice in USD."],
            ['Security', 'security', 'How we protect your data.', "## Our approach\n- Least-privilege access to your systems\n- No sensitive data during the audit phase\n- Encryption in transit and at rest where supported\n- Audit logs and human override on agent decisions\n- Separate development and production environments\n\nQuestions? Email us any time."],
            ['Privacy Policy', 'privacy-policy', null, "## Information we collect\nWhen you fill in a form we collect the details you provide (name, email, company, message) and basic analytics data.\n\n## How we use it\nTo reply to you, provide our services, and improve our website. We do not sell your data.\n\n## Contact\nEmail us to access or delete your data.\n\n*Replace this template with a policy reviewed for your business.*"],
            ['Terms of Service', 'terms', null, "## Services\nAll projects are governed by a written proposal with scope, price, milestones and acceptance criteria.\n\n## Payments\nInvoices are in USD and payable per milestone.\n\n*Replace this template with terms reviewed for your business.*"],
            ['Refund Policy', 'refund-policy', null, "## Audit fee\nIf we have not started the audit, you may request a full refund.\n\n## Milestones\nYou approve each milestone before paying for it. If a deliverable misses the agreed spec, we fix it at no extra cost.\n\n*Replace this template with a policy reviewed for your business.*"],
        ];
        foreach ($pages as [$title, $slug, $subtitle, $body]) {
            Page::updateOrCreate(['slug' => $slug], compact('title', 'subtitle', 'body') + ['is_active' => true]);
        }

        // ---- Sample campaign landing pages ------------------------------------
        $campaigns = [
            ['Google Ads – Healthcare AI – US', 'healthcare-ai-agents', 'For revenue cycle teams', 'Cut prior-auth and denial work with a custom AI agent', 'A fixed-price agent that assembles the paperwork while your team keeps the judgement. Human review on every high-risk step.', ['Fixed price from $12k, quoted after a short call', 'Prior auth, eligibility, denials & records requests', 'Audit log and human override on every action', 'You own the code'], 'AI Agents for Healthcare & Fintech'],
            ['Meta Ads – AI Lead Bot – Worldwide', 'ai-lead-bot', 'Never miss a lead again', 'An AI assistant that answers, qualifies and books your leads 24/7', 'Website and WhatsApp bot connected to your CRM and calendar. Live in as little as two weeks.', ['Answers in seconds, day or night', 'Qualifies leads with your own questions', 'Books calls straight into your calendar', 'Fixed price, no monthly lock-in'], 'AI Automation & Custom Web Apps'],
            ['Google Ads – Business Website – US/UK', 'business-website', 'Websites that bring customers', 'A fast, professional website with a full admin panel', 'Designed to convert visitors into enquiries, with SEO, analytics and lead tracking built in.', ['Mobile-first design that loads fast', 'Edit everything yourself from the admin', 'Lead forms, WhatsApp and booking built in', 'Fixed price from $1.5k'], 'Websites & E-commerce'],
        ];
        foreach ($campaigns as [$title, $slug, $badge, $headline, $sub, $bullets, $service]) {
            Campaign::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'badge' => $badge, 'headline' => $headline, 'subheadline' => $sub, 'bullets' => $bullets,
                'service_interest' => $service, 'form_title' => 'Book your free 20 minute consultation', 'cta_text' => 'Get my free consultation',
                'show_nav' => false, 'is_active' => true, 'noindex' => true,
            ]);
        }

        // ---- Blog ---------------------------------------------------------------
        $posts = [
            ['5 workflows every small business can automate this quarter', 'From lead follow-up to invoice processing, here are five low-risk automations that pay back fast.'],
            ['What an AI agent can (and cannot) do in healthcare revenue cycle', 'A practical look at where agents help, where people must stay in the loop, and how to scope a first project.'],
            ['Website vs. landing page: what to use for your ad campaigns', 'Why sending paid traffic to a focused landing page usually beats your homepage, and how to measure it.'],
        ];
        foreach ($posts as $i => [$title, $excerpt]) {
            Post::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title, 'excerpt' => $excerpt, 'author' => 'Team',
                'body' => "## Introduction\n{$excerpt}\n\n## Write your article here\nEdit this post in Admin → Blog posts. Markdown is supported.",
                'is_published' => true, 'published_at' => now()->subDays(($i + 1) * 5),
            ]);
        }
    }
}
