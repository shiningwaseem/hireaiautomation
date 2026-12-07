<?php

/*
|--------------------------------------------------------------------------
| Site settings schema
|--------------------------------------------------------------------------
| Every value here is editable from Admin → Settings. The "default" is used
| until the admin saves a value. Types: text, textarea, image, color, bool,
| number, password, lines (one item per line).
*/

return [

    'general' => [
        'label' => 'Brand & General',
        'fields' => [
            'site_name' => ['label' => 'Company name', 'type' => 'text', 'default' => 'HireAIAutomation'],
            'legal_name' => ['label' => 'Legal entity name', 'type' => 'text', 'default' => 'HireAIAutomation'],
            'tagline' => ['label' => 'Tagline', 'type' => 'text', 'default' => 'AI agents, automation and websites. Fixed price.'],
            'logo' => ['label' => 'Logo', 'type' => 'image', 'default' => null, 'help' => 'PNG/SVG. If empty, the company name is shown as text.'],
            'logo_square' => ['label' => 'Square logo for Google (Organization schema)', 'type' => 'image', 'default' => null, 'help' => 'Square PNG, at least 512×512, readable on a white background. Not shown in the header.'],
            'favicon' => ['label' => 'Favicon', 'type' => 'image', 'default' => null],
            'brand_color' => ['label' => 'Primary colour', 'type' => 'color', 'default' => '#3D5AFE'],
            'brand_dark_color' => ['label' => 'Ink colour (hero, footer, dark sections)', 'type' => 'color', 'default' => '#121A3A'],
            'accent_color' => ['label' => 'Success / "done" colour', 'type' => 'color', 'default' => '#22C79A'],
            'currency_symbol' => ['label' => 'Currency symbol', 'type' => 'text', 'default' => '$', 'help' => 'All prices are in USD.'],
            'nav_links' => ['label' => 'Header menu', 'type' => 'lines', 'default' => "Services|/services\nIndustries|/industries\nPortfolio|/portfolio\nAudit|/audit\nROI Calculator|/tools/roi-calculator\nBlog|/blog\nAbout|/about\nContact|/contact", 'help' => 'One link per line: Label|/url or Label|/url|icon. Services and Industries open a dropdown with your services and industries.'],
        ],
    ],

    'contact' => [
        'label' => 'Contact & Social',
        'fields' => [
            'contact_email' => ['label' => 'Public email', 'type' => 'text', 'default' => 'hello@hireaiautomation.com'],
            'notify_email' => ['label' => 'Send new-lead alerts to', 'type' => 'text', 'default' => 'hello@hireaiautomation.com', 'help' => 'Sending is set up under Settings → Email (SMTP).'],
            'phone' => ['label' => 'Phone', 'type' => 'text', 'default' => '+1 (000) 000-0000'],
            'whatsapp' => ['label' => 'WhatsApp number (digits with country code)', 'type' => 'text', 'default' => '10000000000'],
            'whatsapp_message' => ['label' => 'WhatsApp pre-filled message', 'type' => 'text', 'default' => 'Hi! I would like to discuss a project.'],
            'address' => ['label' => 'Mailing address', 'type' => 'textarea', 'default' => ''],
            'business_hours' => ['label' => 'Business hours', 'type' => 'text', 'default' => 'Mon–Fri, 9am–6pm (US Eastern)'],
            'social_linkedin' => ['label' => 'LinkedIn URL', 'type' => 'text', 'default' => ''],
            'social_x' => ['label' => 'X / Twitter URL', 'type' => 'text', 'default' => ''],
            'social_facebook' => ['label' => 'Facebook URL', 'type' => 'text', 'default' => ''],
            'social_instagram' => ['label' => 'Instagram URL', 'type' => 'text', 'default' => ''],
            'social_youtube' => ['label' => 'YouTube URL', 'type' => 'text', 'default' => ''],
            'show_floating_whatsapp' => ['label' => 'Show floating WhatsApp button', 'type' => 'bool', 'default' => '1'],
            'show_chat_widget' => ['label' => 'Show chat widget', 'type' => 'bool', 'default' => '1'],
            'chat_greeting' => ['label' => 'Chat widget greeting', 'type' => 'textarea', 'default' => "Hi 👋 What would you like to build? Pick one or type your question."],
            'chat_quick_replies' => ['label' => 'Chat quick replies', 'type' => 'lines', 'default' => "An AI agent for my team\nAutomate a workflow\nA new website or store\nPricing question"],
        ],
    ],

    'mail' => [
        'label' => 'Email (SMTP)',
        'fields' => [
            'mail_enabled' => ['label' => 'Send emails through this SMTP mailbox', 'type' => 'bool', 'default' => '0'],
            'smtp_host' => ['label' => 'SMTP server', 'type' => 'text', 'default' => 'mail.hireaiautomation.com', 'help' => 'cPanel → Email Accounts → Connect Devices shows this. If it fails, try your server name, e.g. premium191.web-hosting.com'],
            'smtp_port' => ['label' => 'Port', 'type' => 'number', 'default' => '465', 'help' => '465 for SSL, 587 for TLS'],
            'smtp_encryption' => ['label' => 'Encryption', 'type' => 'select', 'default' => 'ssl', 'options' => ['ssl' => 'SSL (port 465)', 'tls' => 'TLS / STARTTLS (port 587)', 'none' => 'None']],
            'smtp_username' => ['label' => 'Username (full email address)', 'type' => 'text', 'default' => 'hello@hireaiautomation.com'],
            'smtp_password' => ['label' => 'Mailbox password', 'type' => 'password', 'default' => '', 'encrypt' => true, 'help' => 'Stored encrypted. Leave empty to keep the saved password.'],
            'mail_from_address' => ['label' => 'Send emails from', 'type' => 'text', 'default' => 'hello@hireaiautomation.com', 'help' => 'Use the same address as the username, or your mail may land in spam.'],
            'mail_from_name' => ['label' => 'Sender name', 'type' => 'text', 'default' => 'HireAIAutomation'],
        ],
    ],

    'home' => [
        'label' => 'Homepage',
        'fields' => [
            'hero_badge' => ['label' => 'Hero badge', 'type' => 'text', 'default' => 'Fixed-price builds for teams in the US, UK and worldwide'],
            'hero_title' => ['label' => 'Hero title (line 1)', 'type' => 'text', 'default' => 'The busywork your team repeats every day,'],
            'hero_highlight' => ['label' => 'Hero title (line 2)', 'type' => 'text', 'default' => 'handled by AI agents you own.'],
            'hero_subtitle' => ['label' => 'Hero subtitle', 'type' => 'textarea', 'default' => 'We build AI agents for healthcare and fintech operations, automate the workflows that eat your week, and ship websites that turn visitors into booked calls. One scope, one fixed price, a person in the loop wherever it matters.'],
            'cta_primary_text' => ['label' => 'Primary button text', 'type' => 'text', 'default' => 'Book a 20 minute call'],
            'cta_primary_url' => ['label' => 'Primary button URL', 'type' => 'text', 'default' => '/book'],
            'cta_secondary_text' => ['label' => 'Secondary button text', 'type' => 'text', 'default' => 'Get a workflow audit'],
            'cta_secondary_url' => ['label' => 'Secondary button URL', 'type' => 'text', 'default' => '/audit'],
            'trust_points' => ['label' => 'Trust points under hero', 'type' => 'lines', 'default' => "Fixed price, written acceptance criteria\nYou own the code\n30 day bug-fix warranty\nHuman review built into every agent"],
            'hero_chat_title' => ['label' => 'Demo chat title', 'type' => 'text', 'default' => 'Example lead agent'],
            'hero_chat' => ['label' => 'Demo chat messages', 'type' => 'lines', 'default' => "user|Hi, can your agent answer leads from our website?\nbot|Yes! Which CRM should it log them in?\nuser|HubSpot. We get about 80 leads a week.\nbot|Got it. It can qualify each lead, log it in HubSpot and book the call. Want me to grab a time with our team?", 'help' => 'One message per line: user|text or bot|text'],
            'pipeline_items' => ['label' => 'Hero pipeline tickets', 'type' => 'lines', 'default' => "Prior auth · Patient #4821\nKYC review · Northwind Ltd\nNew lead · Sarah K., Dental clinic\nDenial appeal · Claim 77-310\nInvoice match · PO 1182\nOrder support · #A-2290\nEligibility check · Plan BX-4", 'help' => 'One ticket per line. Shown moving through Intake → AI agent → Human review → Done.'],
            'planner_title' => ['label' => 'Hero planner: title', 'type' => 'text', 'default' => 'What should AI take off your plate?'],
            'planner_subtitle' => ['label' => 'Hero planner: subtitle', 'type' => 'text', 'default' => 'Pick the work, see a rough estimate, get a free plan by email.'],
            'planner_tasks' => ['label' => 'Hero planner: tasks to pick', 'type' => 'lines', 'default' => "Answering new leads|user-plus\nCustomer support|message-circle\nBooking appointments|calendar-check\nInvoices & payments|receipt\nData entry & reports|database\nOrders & e-commerce|shopping-cart\nPatient & insurance admin|stethoscope\nEmail & follow-ups|mail", 'help' => 'One per line: Label|icon'],
            'planner_hourly' => ['label' => 'Hero planner: hourly cost used in the estimate (USD)', 'type' => 'number', 'default' => '30'],
            'planner_share' => ['label' => 'Hero planner: share of the work assumed automatable (%)', 'type' => 'number', 'default' => '60'],
            'planner_button' => ['label' => 'Hero planner: button text', 'type' => 'text', 'default' => 'Get my free automation plan'],
            'planner_note' => ['label' => 'Hero planner: note under the button', 'type' => 'text', 'default' => 'Free. A real person replies within 1 business day. No spam.'],
            'tools_title' => ['label' => 'Tools strip title', 'type' => 'text', 'default' => 'Built on the tools you already use'],
            'tools_list' => ['label' => 'Tools strip', 'type' => 'lines', 'default' => "Claude\nGemini\nn8n\nZapier\nMake\nHubSpot\nZoho\nShopify\nWooCommerce\nStripe\nPayPal\nQuickBooks\nWhatsApp\nTelegram\nGmail\nGoogle Sheets\nGoogle Calendar\nCalendly\nNotion\nAirtable\nZendesk\nWordPress\nSupabase", 'help' => 'One tool per line: tools we integrate with, not clients. Names with an official icon show it automatically (e.g. Claude, Gemini, n8n, Zapier, Make, HubSpot, Shopify, Stripe, WhatsApp, Gmail, Notion, Airtable). Others show their first letter.'],
            'demo_eyebrow' => ['label' => 'Agent demo eyebrow', 'type' => 'text', 'default' => 'See it work'],
            'demo_title' => ['label' => 'Agent demo title', 'type' => 'text', 'default' => 'Your new hire answers in seconds, at 3 a.m. too.'],
            'demo_subtitle' => ['label' => 'Agent demo subtitle', 'type' => 'textarea', 'default' => 'An AI agent replies to every enquiry, asks the right questions, books the call and updates your tools. Anything unusual goes to a person on your team.'],
            'demo_events' => ['label' => 'Agent demo: what happens behind the scenes', 'type' => 'lines', 'default' => "Lead saved in your CRM|database\nCall booked in your calendar|calendar-check\nYour team notified on Slack|bell\nFollow-up email scheduled|send"],
            'outcomes_eyebrow' => ['label' => 'Before/after eyebrow', 'type' => 'text', 'default' => 'Before and after'],
            'outcomes_title' => ['label' => 'Before/after title', 'type' => 'text', 'default' => 'The same week, with an agent on the team.'],
            'outcomes' => ['label' => 'Before/after rows', 'type' => 'lines', 'default' => "New leads|Enquiries wait until someone is free, and some never get a reply.|Every lead gets an answer in under a minute and a booked call, day or night.\nInvoices & payments|Someone matches invoices to orders by hand and chases late payers.|Invoices are matched, exceptions flagged, and polite reminders go out on time.\nCustomer support|The same twenty questions fill the inbox every day.|Common questions are answered instantly. Your team handles the hard ones.\nPatient & insurance admin|Staff spend hours on prior auths and eligibility checks.|The agent prepares each case. A person reviews and approves it.", 'help' => 'One per line: Area|Today|With an agent'],
            'compare_eyebrow' => ['label' => 'Person vs agent: eyebrow', 'type' => 'text', 'default' => 'Person vs AI agent'],
            'compare_title' => ['label' => 'Person vs agent: title', 'type' => 'text', 'default' => 'Same work. A fraction of the time and cost.'],
            'compare_subtitle' => ['label' => 'Person vs agent: subtitle', 'type' => 'textarea', 'default' => 'Pick a task and a monthly volume to see what it takes when a person does it by hand, and when an AI agent does it with your team checking the exceptions.'],
            'compare_tasks' => ['label' => 'Person vs agent: tasks', 'type' => 'lines', 'default' => "Replying to new leads|user-plus|8|20|2 to 4 hours|Under 1 minute|0.15\nAnswering support questions|message-circle|6|30|Next business day|Under 1 minute|0.20\nBooking appointments|calendar-check|5|15|Same day, in office hours|Instant, any time|0.10\nProcessing invoices|receipt|10|40|1 to 2 days|Same minute|0.25\nData entry & reports|database|12|45|End of the week|Updated live|0.20", 'help' => 'One per line: Task|icon|minutes a person spends per task|seconds the agent needs|how fast a person replies|how fast the agent replies|agent running cost per task in USD. The hourly cost comes from the hero planner setting.'],
            'compare_volume' => ['label' => 'Person vs agent: starting tasks per month', 'type' => 'number', 'default' => '500'],
            'compare_wins' => ['label' => 'Person vs agent: where the agent wins', 'type' => 'lines', 'default' => "Works 24/7, weekends and holidays included\nReplies in seconds, so fewer leads go cold\nHandles 10 or 10,000 tasks without extra hiring\nFollows the same steps every time and logs everything\nFrees your team for sales, care and hard cases"],
            'compare_limits' => ['label' => 'Person vs agent: where you still want a person', 'type' => 'lines', 'default' => "Unusual or sensitive cases: the agent hands these to your team\nFinal sign-off on money, medical and legal decisions\nBuilding relationships with your biggest clients\nA one-time setup: we build, test and tune it with you first\nIt needs clear rules and access to your tools to do well"],
            'compare_note' => ['label' => 'Person vs agent: note', 'type' => 'text', 'default' => 'Example figures for illustration. Agent cost covers AI and running costs; the one-time build is quoted separately. Your free plan gives your real numbers.'],

            'stat_1_value' => ['label' => 'Stat 1 value', 'type' => 'text', 'default' => '', 'help' => 'Leave empty to hide the stats row. Use only real numbers.'],
            'stat_1_label' => ['label' => 'Stat 1 label', 'type' => 'text', 'default' => 'Projects delivered'],
            'stat_2_value' => ['label' => 'Stat 2 value', 'type' => 'text', 'default' => ''],
            'stat_2_label' => ['label' => 'Stat 2 label', 'type' => 'text', 'default' => 'Clients served'],
            'stat_3_value' => ['label' => 'Stat 3 value', 'type' => 'text', 'default' => ''],
            'stat_3_label' => ['label' => 'Stat 3 label', 'type' => 'text', 'default' => 'Countries'],
            'stat_4_value' => ['label' => 'Stat 4 value', 'type' => 'text', 'default' => ''],
            'stat_4_label' => ['label' => 'Stat 4 label', 'type' => 'text', 'default' => 'Avg. client rating'],
            'services_eyebrow' => ['label' => 'Services section eyebrow', 'type' => 'text', 'default' => 'WHAT WE BUILD'],
            'services_title' => ['label' => 'Services section title', 'type' => 'text', 'default' => 'Three ways we take work off your plate.'],
            'services_subtitle' => ['label' => 'Services section subtitle', 'type' => 'textarea', 'default' => 'Pick the one that fits. Every engagement starts with a short call and ends with something live.'],
            'steps_eyebrow' => ['label' => 'Process eyebrow', 'type' => 'text', 'default' => 'HOW IT WORKS'],
            'steps_title' => ['label' => 'Process title', 'type' => 'text', 'default' => 'Three steps. One fixed price.'],
            'steps_subtitle' => ['label' => 'Process subtitle', 'type' => 'text', 'default' => 'A simple path from "we have a problem" to "it is live."'],
            'industries_eyebrow' => ['label' => 'Industries eyebrow', 'type' => 'text', 'default' => 'WHERE WE FOCUS'],
            'industries_title' => ['label' => 'Industries title', 'type' => 'text', 'default' => 'Industries we know well.'],
            'portfolio_eyebrow' => ['label' => 'Portfolio eyebrow', 'type' => 'text', 'default' => 'SELECTED WORK'],
            'portfolio_title' => ['label' => 'Portfolio title', 'type' => 'text', 'default' => 'Built, shipped, in production.'],
            'testimonials_title' => ['label' => 'Testimonials title', 'type' => 'text', 'default' => 'What clients say'],
            'faq_title' => ['label' => 'FAQ title', 'type' => 'text', 'default' => 'Quick answers.'],
            'final_cta_eyebrow' => ['label' => 'Final CTA eyebrow', 'type' => 'text', 'default' => 'READY TO START?'],
            'final_cta_title' => ['label' => 'Final CTA title', 'type' => 'text', 'default' => "Let's scope your first project."],
            'final_cta_text' => ['label' => 'Final CTA text', 'type' => 'textarea', 'default' => 'No pitch deck. We map the work, tell you if it is a fit, and quote a fixed price.'],
        ],
    ],

    'offer' => [
        'label' => 'Offer & Payments',
        'fields' => [
            'audit_enabled' => ['label' => 'Enable paid audit', 'type' => 'bool', 'default' => '1'],
            'audit_title' => ['label' => 'Audit name', 'type' => 'text', 'default' => 'Workflow Audit'],
            'audit_price' => ['label' => 'Audit price (USD)', 'type' => 'number', 'default' => '499'],
            'audit_days' => ['label' => 'Audit delivery (business days)', 'type' => 'number', 'default' => '5'],
            'audit_credit_note' => ['label' => 'Audit credit note', 'type' => 'text', 'default' => 'Credited in full toward the build if you go ahead.'],
            'audit_deliverables' => ['label' => 'Audit deliverables', 'type' => 'lines', 'default' => "A map of the workflow as it runs today\nWhere automation helps and where a person must stay in the loop\nData, access and integration needs\nA build plan with milestones and acceptance criteria\nA fixed price quote"],
            'price_range' => ['label' => 'Typical build price line', 'type' => 'text', 'default' => 'Most builds: $3k to $25k, fixed price.'],
            'payment_terms' => ['label' => 'Payment terms', 'type' => 'textarea', 'default' => 'Fixed price, paid in three milestones: 40% to start, 30% at the agreed midpoint, 30% at delivery. Each milestone has written acceptance criteria.'],
            'warranty_text' => ['label' => 'Warranty text', 'type' => 'text', 'default' => '30 day bug-fix warranty after delivery.'],
            'stripe_public_key' => ['label' => 'Stripe publishable key', 'type' => 'text', 'default' => ''],
            'stripe_secret_key' => ['label' => 'Stripe secret key', 'type' => 'password', 'default' => '', 'help' => 'Leave empty to collect audit requests without online payment (you send an invoice manually).'],
            'stripe_webhook_secret' => ['label' => 'Stripe webhook signing secret', 'type' => 'password', 'default' => '', 'help' => 'Webhook URL: https://hireaiautomation.com/stripe/webhook (event: checkout.session.completed)'],
        ],
    ],

    'invoices' => [
        'label' => 'Invoices',
        'fields' => [
            'invoice_prefix' => ['label' => 'Invoice number prefix', 'type' => 'text', 'default' => 'HAA-', 'help' => 'Numbers look like HAA-2026-0001.'],
            'invoice_from_details' => ['label' => 'Your details on the invoice', 'type' => 'textarea', 'default' => "HireAIAutomation\nhello@hireaiautomation.com\nhireaiautomation.com", 'help' => 'Business name, address, email, tax number: one per line.'],
            'invoice_due_days' => ['label' => 'Days until due (default)', 'type' => 'number', 'default' => '7'],
            'invoice_default_payment_link' => ['label' => 'Default payment link', 'type' => 'text', 'default' => '', 'help' => 'Optional. Pre-filled on new invoices. You can change the link on each invoice.'],
            'invoice_payment_instructions' => ['label' => 'How to pay (shown on every invoice)', 'type' => 'textarea', 'default' => 'Pay securely online with the Pay now button. If you prefer a bank transfer, reply to the invoice email and we will send the details.'],
            'invoice_footer' => ['label' => 'Invoice footer', 'type' => 'text', 'default' => 'Thank you for your business.'],
        ],
    ],

    'booking' => [
        'label' => 'Booking',
        'fields' => [
            'booking_title' => ['label' => 'Booking page title', 'type' => 'text', 'default' => 'Book a 20 minute call'],
            'booking_intro' => ['label' => 'Booking page intro', 'type' => 'textarea', 'default' => 'We map one workflow or project: what your team repeats, the systems it touches, and what success looks like. No pitch.'],
            'booking_mode' => ['label' => 'How visitors book', 'type' => 'select', 'default' => 'calendar', 'options' => ['calendar' => 'Built-in calendar (visitor picks a free slot)', 'calendly' => 'Embed Calendly / Cal.com (URL below)', 'form' => 'Request form (visitor suggests a time)']],
            'booking_days' => ['label' => 'Days you take calls', 'type' => 'multicheck', 'default' => '1,2,3,4,5', 'options' => ['1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday', '0' => 'Sunday']],
            'booking_start' => ['label' => 'First call starts at (your time, 24h, e.g. 15:00)', 'type' => 'text', 'default' => '15:00'],
            'booking_end' => ['label' => 'Last call ends by (your time, 24h, e.g. 23:00)', 'type' => 'text', 'default' => '23:00'],
            'booking_timezone' => ['label' => 'Your time zone', 'type' => 'text', 'default' => 'Asia/Karachi', 'help' => 'A time zone name such as Asia/Karachi, Europe/London or America/New_York. Visitors see the slots in their own time.'],
            'booking_duration' => ['label' => 'Call length (minutes)', 'type' => 'number', 'default' => '30'],
            'booking_notice_hours' => ['label' => 'Minimum notice (hours)', 'type' => 'number', 'default' => '12'],
            'booking_days_ahead' => ['label' => 'How many days ahead visitors can book', 'type' => 'number', 'default' => '14'],
            'booking_meeting_link' => ['label' => 'Meeting link (Google Meet / Zoom room)', 'type' => 'text', 'default' => '', 'help' => 'Put your permanent meeting room link here. It goes in the confirmation email and calendar invite. Leave empty to say "we will email the link".'],
            'calendly_url' => ['label' => 'Calendly / Cal.com URL (only for the embed option)', 'type' => 'text', 'default' => ''],
            'booking_times' => ['label' => 'Time slots offered in the request form', 'type' => 'lines', 'default' => "9:00 AM\n11:00 AM\n1:00 PM\n3:00 PM\n5:00 PM"],
            'budget_options' => ['label' => 'Budget options (forms)', 'type' => 'lines', 'default' => "Under \$3k\n\$3k – \$10k\n\$10k – \$25k\n\$25k – \$50k\n\$50k+\nNot sure yet"],
        ],
    ],

    'chat_ai' => [
        'label' => 'AI chat agent',
        'fields' => [
            'chat_ai_enabled' => ['label' => 'Let AI answer in the chat widget', 'type' => 'bool', 'default' => '0', 'help' => 'Uses the AI provider and API key from SEO → AI & LLM visibility. When off, or when no key is set, the widget asks for name and email instead.'],
            'chat_ai_name' => ['label' => 'Assistant name shown in the chat', 'type' => 'text', 'default' => 'HireAI assistant'],
            'chat_ai_knowledge' => ['label' => 'Extra facts the assistant should know', 'type' => 'textarea', 'default' => "We are a small, senior team. Every project has a fixed price agreed before work starts.\nTimelines depend on scope; each service page lists the typical range.\nWe work with clients in the US, UK, Europe and the Middle East, in English.\nEvery agent has a person in the loop for sensitive or unusual cases.", 'help' => 'Prices, timelines, policies, anything the assistant may say. It will not invent facts that are not here or on the site.'],
            'chat_ai_daily_limit' => ['label' => 'Maximum AI replies per day (cost guard)', 'type' => 'number', 'default' => '300'],
        ],
    ],

    'alerts' => [
        'label' => 'Instant lead alerts',
        'fields' => [
            'telegram_bot_token' => ['label' => 'Telegram bot token', 'type' => 'password', 'encrypt' => true, 'default' => '', 'help' => 'In Telegram, message @BotFather, send /newbot, and paste the token here.'],
            'telegram_chat_id' => ['label' => 'Telegram chat ID', 'type' => 'text', 'default' => '', 'help' => 'Send any message to your new bot, then message @userinfobot to see your numeric ID, and paste it here.'],
            'callmebot_phone' => ['label' => 'WhatsApp number for alerts (with country code, e.g. 923001234567)', 'type' => 'text', 'default' => ''],
            'callmebot_apikey' => ['label' => 'CallMeBot API key', 'type' => 'password', 'encrypt' => true, 'default' => '', 'help' => 'Free WhatsApp alerts for personal use: open callmebot.com/blog/free-api-whatsapp-messages, save the bot number shown there (it changes sometimes), send it "I allow callmebot to send me messages" on WhatsApp, and paste the API key it replies with.'],
        ],
    ],

    'marketing' => [
        'label' => 'Marketing & Tracking',
        'fields' => [
            'ga4_id' => ['label' => 'Google Analytics 4 ID', 'type' => 'text', 'default' => '', 'help' => 'e.g. G-XXXXXXX'],
            'google_ads_id' => ['label' => 'Google Ads ID', 'type' => 'text', 'default' => '', 'help' => 'e.g. AW-123456789'],
            'google_ads_label' => ['label' => 'Google Ads conversion label', 'type' => 'text', 'default' => ''],
            'meta_pixel_id' => ['label' => 'Meta (Facebook) Pixel ID', 'type' => 'text', 'default' => ''],
            'linkedin_partner_id' => ['label' => 'LinkedIn Insight partner ID', 'type' => 'text', 'default' => ''],
            'head_scripts' => ['label' => 'Extra <head> code', 'type' => 'textarea', 'default' => '', 'help' => 'Pasted as-is. Use for verification tags, Hotjar, etc.'],
            'newsletter_title' => ['label' => 'Newsletter title', 'type' => 'text', 'default' => 'Get practical AI & growth notes'],
            'newsletter_text' => ['label' => 'Newsletter text', 'type' => 'text', 'default' => 'One short email every two weeks. No spam. Unsubscribe anytime.'],
        ],
    ],

    'seo' => [
        'label' => 'SEO: global',
        'fields' => [
            'seo_title_template' => ['label' => 'Title template', 'type' => 'text', 'default' => '{title} | {site}', 'help' => 'Used when a page has no custom SEO title. {title} = page name, {site} = company name.'],
            'meta_title' => ['label' => 'Fallback meta title', 'type' => 'text', 'default' => 'Hire AI Automation Experts: Custom AI Agents & Websites | HireAIAutomation'],
            'meta_description' => ['label' => 'Fallback meta description', 'type' => 'textarea', 'default' => 'Fixed-price AI agents for healthcare and fintech, business workflow automation, and high-converting websites. Start with a short call.'],
            'og_image' => ['label' => 'Default social share image (1200×630)', 'type' => 'image', 'default' => null],
            'twitter_handle' => ['label' => 'X / Twitter handle', 'type' => 'text', 'default' => '', 'help' => 'e.g. @hireaiautomation'],
            'robots_noindex' => ['label' => 'Discourage search engines from indexing the whole site (use on staging only)', 'type' => 'bool', 'default' => '0'],
            'google_verification' => ['label' => 'Google Search Console verification code', 'type' => 'text', 'default' => '', 'help' => 'Only the content value of the meta tag.'],
            'bing_verification' => ['label' => 'Bing Webmaster verification code', 'type' => 'text', 'default' => ''],
            'yandex_verification' => ['label' => 'Yandex verification code', 'type' => 'text', 'default' => ''],
            'pinterest_verification' => ['label' => 'Pinterest verification code', 'type' => 'text', 'default' => ''],
            'facebook_verification' => ['label' => 'Facebook domain verification code', 'type' => 'text', 'default' => ''],
            'schema_org_type' => ['label' => 'Business type (schema.org)', 'type' => 'select', 'default' => 'ProfessionalService', 'options' => ['ProfessionalService' => 'Professional service', 'Organization' => 'Organization', 'LocalBusiness' => 'Local business', 'Corporation' => 'Corporation']],
            'founding_year' => ['label' => 'Founding year', 'type' => 'text', 'default' => ''],
            'area_served' => ['label' => 'Area served', 'type' => 'text', 'default' => 'Worldwide'],
            'schema_price_range' => ['label' => 'Price range (schema)', 'type' => 'text', 'default' => '$$$'],
            'robots_extra' => ['label' => 'Extra robots.txt rules', 'type' => 'textarea', 'default' => '', 'help' => 'Appended to the generated robots.txt, e.g. "Disallow: /private"'],
        ],
    ],

    'ai_seo' => [
        'label' => 'SEO: AI & LLMs',
        'fields' => [
            'llms_enabled' => ['label' => 'Publish /llms.txt and /llms-full.txt (helps ChatGPT, Claude, Perplexity understand your site)', 'type' => 'bool', 'default' => '1'],
            'llms_summary' => ['label' => 'One-paragraph summary for AI assistants', 'type' => 'textarea', 'default' => 'HireAIAutomation (hireaiautomation.com) is a software agency that builds fixed-price AI agents for healthcare revenue cycle and fintech operations, automates business workflows (lead qualification, CRM, documents), and builds websites and online stores. Clients are worldwide; pricing is in USD. Engagements start with a free 20 minute call or a paid workflow audit and are delivered in three milestones with a 30 day bug-fix warranty.'],
            'llms_extra' => ['label' => 'Extra facts for AI assistants (Markdown)', 'type' => 'textarea', 'default' => "## Key facts\n- Typical build prices: websites from \$1.5k, automations from \$3k, AI agents from \$12k\n- Payment: 40% / 30% / 30% milestones\n- Clients own the code"],
            'ai_blocked_bots' => ['label' => 'Block these AI crawlers in robots.txt', 'type' => 'multicheck', 'default' => '', 'options' => [
                'GPTBot' => 'GPTBot (OpenAI training)', 'OAI-SearchBot' => 'OAI-SearchBot (ChatGPT search)', 'ChatGPT-User' => 'ChatGPT-User (ChatGPT browsing)',
                'ClaudeBot' => 'ClaudeBot (Anthropic training)', 'Claude-SearchBot' => 'Claude-SearchBot (Claude search)', 'Claude-User' => 'Claude-User (Claude browsing)',
                'PerplexityBot' => 'PerplexityBot', 'Perplexity-User' => 'Perplexity-User', 'Google-Extended' => 'Google-Extended (Gemini training)',
                'Applebot-Extended' => 'Applebot-Extended (Apple AI training)', 'CCBot' => 'CCBot (Common Crawl)', 'Bytespider' => 'Bytespider (ByteDance)',
                'meta-externalagent' => 'Meta-ExternalAgent', 'Amazonbot' => 'Amazonbot', 'cohere-ai' => 'cohere-ai', 'DuckAssistBot' => 'DuckAssistBot',
            ], 'help' => 'Leave all unticked to stay visible in AI answers (recommended for lead generation). Tick only bots you want to keep out.'],
            'ai_provider' => ['label' => 'AI provider for "Generate with AI"', 'type' => 'select', 'default' => 'anthropic', 'options' => ['anthropic' => 'Anthropic (Claude)', 'openai' => 'OpenAI', 'gemini' => 'Google Gemini (has a free tier)']],
            'ai_api_key' => ['label' => 'AI API key', 'type' => 'password', 'default' => '', 'help' => 'Used by the website chat agent and by "Generate with AI" for SEO. Gemini keys come free from aistudio.google.com.'],
            'ai_model' => ['label' => 'Model name (optional)', 'type' => 'text', 'default' => '', 'help' => 'Leave empty for the default (claude-haiku-5-5, gpt-4o-mini or gemini-flash-latest).'],
        ],
    ],

    'indexing' => [
        'label' => 'SEO: indexing',
        'fields' => [
            'indexnow_key' => ['label' => 'IndexNow key', 'type' => 'text', 'default' => '', 'help' => 'Use the "Generate key" button on the Indexing page. Served at /{key}.txt'],
            'indexnow_auto' => ['label' => 'Auto-submit pages to IndexNow when you publish or update them', 'type' => 'bool', 'default' => '1'],
            'gsc_property' => ['label' => 'Google Search Console property', 'type' => 'text', 'default' => '', 'help' => 'e.g. sc-domain:hireaiautomation.com'],
            'google_service_account' => ['label' => 'Google service-account JSON key', 'type' => 'secret', 'default' => '', 'help' => 'Create it in Google Cloud, enable "Search Console API" and "Web Search Indexing API", then add the service-account email as an Owner in Search Console.'],
        ],
    ],

    'footer' => [
        'label' => 'Footer',
        'fields' => [
            'footer_about' => ['label' => 'Footer about text', 'type' => 'textarea', 'default' => 'Custom AI agents, automation and websites at a fixed price. Built with privacy and security controls from day one.'],
            'footer_company_links' => ['label' => 'Company links', 'type' => 'lines', 'default' => "About|/about\nPortfolio|/portfolio\nSecurity|/security\nBlog|/blog\nContact|/contact"],
            'footer_legal_links' => ['label' => 'Legal links', 'type' => 'lines', 'default' => "Privacy Policy|/privacy-policy\nTerms of Service|/terms\nRefund Policy|/refund-policy"],
            'copyright' => ['label' => 'Copyright line', 'type' => 'text', 'default' => '© {year} HireAIAutomation. All rights reserved.'],
        ],
    ],
];
