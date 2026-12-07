# HireAIAutomation – AI Automation Agency Website + Admin Panel

A fully admin-controlled website for an AI agents and automation agency targeting US/UK clients, with lead capture, a sales CRM, invoicing and SEO tools.

**Live:** https://hireaiautomation.com

## Tech stack

Laravel 13 · PHP 8.3 · MySQL · Tailwind CSS 4 · Vite · Chart.js · Alpine-style vanilla JS

## Highlights

- Interactive **ROI estimator** and **person-vs-AI-agent cost calculator** that turn visitors into leads
- AI **chat agent** on the site, with chats saved for review in the admin
- **Leads CRM** with pipeline board, follow-ups and CSV export; paid audit orders; **invoices** sent by email
- **SEO toolkit**: per-page meta, redirects, dynamic sitemap and robots.txt, Google Indexing API
- Everything (texts, prices, colours, logo, menus, homepage sections) is editable from **Admin → Settings**
- Security: admin area behind auth + admin middleware, rate-limited login and setup, one-time admin setup, validated uploads, escaped output

## Run locally

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
# set DB_* and optionally ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
php artisan storage:link
npm run build && php artisan serve
```

Open `/admin/login`. The seeder prints the admin login in the terminal.

## Design
- Ink / cobalt / mint palette. Change all three colours from Settings → Brand & General.
- Fonts (Bricolage Grotesque + Instrument Sans) are self-hosted in `public/fonts`, so there are no Google Fonts requests. This is faster and helps Core Web Vitals.
- The homepage hero shows a live "workflow pipeline": tickets move from Intake → AI agent → Human review → Done. Edit the tickets in Settings → Homepage. The animation turns off for visitors who prefer reduced motion.
- Icons are Lucide (ISC licence) and are used across the site and admin. Services and industries have an icon picker.
- Tailwind CSS is precompiled. To rebuild after editing views:
  `npx tailwindcss@3 -c tailwind.config.js -i resources/css/app.css -o public/css/app.css --minify`

## Admin (`/admin`)
- **Dashboard (Chart.js):**
  - KPI cards with 30-day change and sparklines
  - Leads vs booked calls line chart
  - Lead-source doughnut
  - Pipeline-by-status bars
  - Monthly revenue (paid audits + won deals)
  - Campaign-page conversion
  - UTM campaign table
- **Sales:**
  - Leads CRM: status, deal value, notes, CSV export
  - Audit orders (Stripe)
  - Subscribers
- **Website content:** Services, Industries, Portfolio, Process steps, Testimonials, FAQs, Campaign pages, Blog, Pages.
- **SEO:**
  - **SEO health:** a 0–100 score for every URL (title and description length, duplicates, missing meta, noindex), plus a setup checklist.
  - **Page meta:** title, description, focus keyword, social title, description and image, canonical, noindex/nofollow for every fixed page (Home, Services, Industries, Portfolio, Blog, Audit, Book, Contact, ROI, Thank-you). Content items have the same SEO box on their own edit screen, with a live Google preview and length meters.
  - **Generate with AI:** writes the SEO title, description and focus keyword with Claude or OpenAI. Add the API key in SEO → AI & LLM visibility.
  - **Indexing:**
    - IndexNow (Bing, Yandex, Seznam, Naver): one-click key, submit all URLs, and auto-submit whenever you publish or update content.
    - Google: submit the sitemap through the Search Console API, plus optional Indexing API requests. Both use a service-account JSON key; setup steps are shown on the page.
    - A history log of every submission.
  - **Redirects:** 301/302 manager with hit counts.
  - **Global SEO & schema:** title template, verification codes (Google, Bing, Yandex, Pinterest, Facebook), default share image, business type for schema, extra robots.txt rules, and a site-wide noindex switch for staging.
  - **AI & LLM visibility:** `/llms.txt` and `/llms-full.txt` are generated from your content. You can block individual AI crawlers (GPTBot, ClaudeBot, PerplexityBot, Google-Extended, CCBot…) in robots.txt.

## SEO included automatically
- `<title>`, meta description, canonical, robots (max-image-preview), Open Graph and Twitter cards on every page.
- JSON-LD `@graph` on every page: Organization/ProfessionalService, WebSite and BreadcrumbList. Pages add their own type where it fits:
  - Service
  - BlogPosting
  - CreativeWork (case studies)
  - FAQPage
  - Offer (audit)
  - WebApplication (ROI tool)
  - ContactPage
- Visible breadcrumbs on inner pages.
- `/sitemap.xml` with lastmod, priority and image entries. Noindex pages are left out automatically.
- Dynamic `/robots.txt`, `/llms.txt`, `/llms-full.txt` and `/feed.xml` (RSS).
- Campaign (ad) landing pages are noindex by default, so they don't compete with your main pages.

## Before you go live
- Replace the 6 "Sample:" portfolio projects with your real work.
- Fill in the homepage stats only with real numbers. They stay hidden while empty.
- Add the Search Console and Bing verification codes. Then go to SEO → Indexing: generate the IndexNow key and submit.
- Stripe: add the keys in Settings → Offer & Payments. Webhook: `https://yourdomain.com/stripe/webhook` (event `checkout.session.completed`).
- Have someone review the Privacy, Terms and Refund page templates.

## Running ads
Create one campaign page per ad group, then use links like:
```
https://yourdomain.com/lp/ai-lead-bot?utm_source=facebook&utm_medium=paid&utm_campaign=leadbot-us-dec
```
The dashboard shows leads, views and conversion per campaign. Every lead stores its UTM data and landing page.

## Security note

All passwords, API keys and tokens have been removed from this public copy. Copy `.env.example` and add your own values before running.

---

Built by **Muhammad Waseem Akhtar** · Full Stack Developer · [mwaseemakhtar.com](https://mwaseemakhtar.com) · [LinkedIn](https://www.linkedin.com/in/shiningwaseem)
