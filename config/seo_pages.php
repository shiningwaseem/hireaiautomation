<?php

/*
|--------------------------------------------------------------------------
| Fixed (non-database) pages whose SEO is edited in Admin → SEO → Page meta.
| Content pages (services, posts, case studies…) have their own SEO fields.
| "title"/"description" here are only fallbacks until the admin saves values.
| {site} is replaced with the company name.
*/

return [
    'home' => ['label' => 'Homepage', 'route' => 'home', 'icon' => 'house', 'priority' => '1.0', 'changefreq' => 'weekly',
        'title' => 'Custom AI Agents, Automation & Websites | {site}',
        'description' => 'Fixed-price AI agents for healthcare and fintech operations, business workflow automation, and websites that convert. Book a free 20 minute call.'],
    'services' => ['label' => 'Services', 'route' => 'services', 'icon' => 'layers', 'priority' => '0.9', 'changefreq' => 'monthly',
        'title' => 'Services: AI Agents, Automation & Websites | {site}',
        'description' => 'AI agents for regulated operations, workflow automation and custom web apps, and websites and online stores. One scope, one fixed price.'],
    'industries' => ['label' => 'Industries', 'route' => 'industries', 'icon' => 'building-2', 'priority' => '0.8', 'changefreq' => 'monthly',
        'title' => 'Industries We Serve | {site}',
        'description' => 'Healthcare, fintech, e-commerce, real estate, restaurants and professional services. See how AI agents and automation fit your workflows.'],
    'portfolio' => ['label' => 'Portfolio', 'route' => 'portfolio', 'icon' => 'briefcase', 'priority' => '0.8', 'changefreq' => 'weekly',
        'title' => 'Portfolio & Case Studies | {site}',
        'description' => 'AI agents, automations, web apps and online stores we have built and shipped to production, with the results they delivered.'],
    'blog' => ['label' => 'Blog', 'route' => 'blog', 'icon' => 'newspaper', 'priority' => '0.7', 'changefreq' => 'weekly',
        'title' => 'Blog: AI, Automation & Growth Guides | {site}',
        'description' => 'Practical guides on AI agents, workflow automation and building websites that turn visitors into customers.'],
    'audit' => ['label' => 'Workflow audit', 'route' => 'audit', 'icon' => 'clipboard-check', 'priority' => '0.9', 'changefreq' => 'monthly',
        'title' => 'Workflow Audit: Build Plan & Fixed Quote in 5 Days | {site}',
        'description' => 'Get a written build plan, risk list and fixed-price quote for one workflow in 5 business days. The fee is credited toward the build.'],
    'book' => ['label' => 'Book a call', 'route' => 'book', 'icon' => 'calendar-check', 'priority' => '0.9', 'changefreq' => 'yearly',
        'title' => 'Book a Free 20 Minute Call | {site}',
        'description' => 'Tell us about the workflow or project. We will tell you honestly if it is a fit and give you a price range. No pitch.'],
    'contact' => ['label' => 'Contact', 'route' => 'contact', 'icon' => 'mail', 'priority' => '0.7', 'changefreq' => 'yearly',
        'title' => 'Contact Us | {site}',
        'description' => 'Email, WhatsApp or send us a message about your project. We reply within one business day.'],
    'roi' => ['label' => 'ROI calculator', 'route' => 'tools.roi', 'icon' => 'chart-line', 'priority' => '0.6', 'changefreq' => 'yearly',
        'title' => 'Automation ROI Calculator: Hours & Dollars Saved | {site}',
        'description' => 'Free calculator: estimate how many hours and dollars automating one repetitive workflow could save your team every year.'],
    'thanks' => ['label' => 'Thank-you page', 'route' => 'thanks', 'icon' => 'circle-check', 'priority' => null, 'changefreq' => null, 'noindex' => true,
        'title' => 'Thank You | {site}',
        'description' => 'We received your message.'],
];
