<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Starter "problem → what the agent does" rows for each industry page.
 * Only fills industries whose pains are still empty; edit them in Admin → Industries.
 */
return new class extends Migration
{
    public function up(): void
    {
        $pains = [
            'healthcare' => [
                'Front desk phones ring all day with the same questions|An agent answers hours, insurance and directions, and books or moves appointments',
                'Prior authorisations and eligibility checks eat staff hours|The agent gathers the paperwork and prepares each case; staff review and submit',
                'No-shows leave gaps in the schedule|Automatic reminders by SMS or WhatsApp, with one-tap confirm or reschedule',
                'Intake forms are retyped into the EHR|Forms are read and filled into your system, with anything unclear flagged',
            ],
            'fintech-financial-services' => [
                'KYC documents are checked by hand|The agent reads IDs and statements, checks them against your rules and flags exceptions',
                'Support inboxes fill with balance and status questions|Instant answers from your systems, with sensitive cases sent to a person',
                'Reconciliation takes days at month end|Transactions are matched automatically and only mismatches reach your team',
                'Compliance reports are assembled from many sheets|Reports are drafted from live data for a person to check and sign',
            ],
            'e-commerce-retail' => [
                '"Where is my order?" fills the support inbox|The agent checks the order and carrier and replies in seconds, day or night',
                'Abandoned carts and lost sales|Personal follow-ups by email or WhatsApp that answer the shopper\'s question',
                'Product listings take hours to write|Titles, descriptions and SEO text drafted from your product data',
                'Returns and refunds are handled by hand|Returns are checked against your policy and set up for approval',
            ],
            'real-estate' => [
                'Portal leads wait hours for a reply|Every enquiry gets an answer in under a minute and a viewing booked',
                'Agents spend evenings answering the same listing questions|The agent answers price, area and availability questions from your listings',
                'Viewings are arranged with long message chains|Buyers pick a slot that fits the agent\'s calendar; reminders go out automatically',
                'Cold leads are forgotten|Polite follow-ups keep buyers and sellers warm until they are ready',
            ],
            'restaurants-hospitality' => [
                'Missed calls mean missed bookings|The agent takes reservations by phone, WhatsApp and web, around the clock',
                'Staff answer the same menu and hours questions|Instant answers about menu, allergens, parking and opening times',
                'Reviews go unanswered|Thoughtful replies drafted for every review, ready to approve',
                'Supplier orders and stock counts are on paper|Stock levels tracked and reorder lists prepared automatically',
            ],
            'professional-services' => [
                'New enquiries sit in the inbox|Each enquiry is qualified, answered and booked for a call',
                'Proposals take hours to put together|First drafts built from your templates and the client\'s brief',
                'Client onboarding means chasing documents|The agent collects forms and files and reminds clients until done',
                'Time goes into status updates|Clients get regular updates drawn from your project tools',
            ],
            'law-firms' => [
                'Intake calls take fee-earner time|The agent runs a first intake, checks conflicts data and books a consultation',
                'Documents are read page by page to find key terms|Contracts and files summarised with key clauses and dates flagged for review',
                'Clients call for case updates|Clients get status answers from your case system; anything legal goes to a lawyer',
                'Deadlines live in many calendars|Court and filing dates tracked with reminders to the right people',
            ],
            'accounting-bookkeeping' => [
                'Receipts and invoices arrive in every format|The agent reads them and posts entries to your accounting software for review',
                'Chasing clients for documents every month|Automatic, friendly reminders until every file is in',
                'Bank reconciliation is slow and repetitive|Transactions matched automatically; only exceptions need a person',
                'The same tax questions come up all season|Clients get clear answers to common questions, with advice left to you',
            ],
            'insurance' => [
                'Quote requests wait for a callback|The agent collects the details and prepares the quote for an adviser',
                'Claims start with long forms and phone calls|First notice of loss taken by chat, with photos and documents gathered',
                'Renewals slip through the cracks|Renewal reminders and simple changes handled before the date',
                'Policy questions fill the phone lines|Instant answers from the policy wording, with anything unclear passed on',
            ],
            'dental-medical-clinics' => [
                'Reception is stuck on the phone|An agent answers, books, moves and confirms appointments 24/7',
                'No-shows cost chair time|Reminders with one-tap confirm, and the gap offered to the waiting list',
                'New patient forms are retyped|Forms filled online and sent straight into your practice software',
                'Treatment plan follow-ups are forgotten|Gentle follow-ups bring patients back for the next visit',
            ],
            'education-coaching' => [
                'Course enquiries arrive at all hours|Prospective students get answers and a call or trial booked instantly',
                'Admin time goes on enrolment paperwork|Enrolment, payments and welcome emails run automatically',
                'Students ask the same questions every week|A course assistant answers from your materials, any time',
                'Progress reports take hours to write|Reports drafted from attendance and scores for you to review',
            ],
            'logistics-transportation' => [
                'Customers call to ask where their shipment is|Live status answers from your tracking system by chat or WhatsApp',
                'Delivery paperwork is typed in by hand|Bills of lading and PODs read and entered automatically',
                'Quotes take too long to send|Rate requests turned into quotes from your price rules in minutes',
                'Exceptions are spotted too late|Delays flagged early, with customers updated automatically',
            ],
            'manufacturing' => [
                'Purchase orders are re-keyed into the ERP|POs read from email and entered for approval',
                'Sales spends hours on quotes and spec questions|Technical questions answered from your catalogue; quotes drafted',
                'Supplier follow-ups are manual|Confirmations and delivery dates chased automatically',
                'Quality reports are compiled by hand|Reports built from production data for a person to sign off',
            ],
            'marketing-agencies' => [
                'Client reporting eats a day every month|Reports pulled from ad and analytics accounts and written up automatically',
                'Content drafts start from a blank page|First drafts in the client\'s voice, ready for your editors',
                'Leads from your own site go cold|Every enquiry answered, qualified and booked within minutes',
                'Campaign checks are manual|Budgets and performance watched, with alerts when something drifts',
            ],
            'saas-tech-startups' => [
                'Support tickets grow faster than the team|An agent answers from your docs and hands tricky tickets to engineers',
                'Trial users never activate|Personal onboarding messages based on what each user has done',
                'Sales demos are booked by email ping-pong|Leads qualified and demos booked straight into the right calendar',
                'Churn signals are noticed too late|Usage drops flagged with a suggested save message',
            ],
            'home-services' => [
                'Missed calls while the team is on site|Every call and message answered and the job booked',
                'Quotes take days|Photos and details collected so you can quote quickly',
                'Customers ask when the technician will arrive|Automatic arrival updates and reminders',
                'Reviews are not requested|A review request goes out after every finished job',
            ],
            'recruitment-staffing' => [
                'Hundreds of CVs to screen|CVs read and ranked against the brief for a recruiter to check',
                'Interview scheduling takes endless messages|Candidates pick a slot that fits the interviewer\'s calendar',
                'Candidates hear nothing for weeks|Automatic, honest status updates at every stage',
                'Timesheets and compliance documents are chased by hand|Reminders and collection run automatically',
            ],
            'travel-tourism' => [
                'Enquiries arrive across time zones|Travellers get answers and quotes at any hour',
                'Itineraries take hours to build|First-draft itineraries from your packages and suppliers',
                'Booking changes clog the inbox|Simple changes and cancellations handled within your rules',
                'Travellers ask the same pre-trip questions|Instant answers on visas, baggage, transfers and timings',
            ],
            'automotive-dealerships' => [
                'Website and marketplace leads wait for a reply|Every lead answered in seconds with a test drive booked',
                'Service bookings come by phone|Customers book and move service slots online or by WhatsApp',
                'Follow-ups after test drives are missed|Personal follow-ups until the buyer decides',
                'Trade-in questions take sales time|Details and photos gathered for a quick valuation',
            ],
            'fitness-gyms-wellness' => [
                'Trial enquiries are slow to get a reply|Instant answers and a trial class booked',
                'Members ask about classes and memberships all day|An assistant answers schedules, prices and policies',
                'Cancelled members are never won back|Friendly win-back messages at the right time',
                'Class reminders and waitlists are manual|Reminders and waitlist offers go out automatically',
            ],
            'construction' => [
                'Tender documents take days to read|Key requirements, dates and risks pulled out for your estimator',
                'Site reports arrive as photos and voice notes|Daily reports written up from what the crew sends',
                'Subcontractor paperwork is chased by email|Insurance and compliance documents collected with reminders',
                'Clients want progress updates|Regular updates drafted from your project data',
            ],
            'beauty-salons-spas' => [
                'Bookings arrive by phone, DM and WhatsApp|One agent books every channel straight into your calendar',
                'No-shows leave empty chairs|Reminders and deposits handled automatically',
                'Clients ask about prices and treatments all day|Instant answers with treatment info and aftercare',
                'Regulars forget to rebook|Timely rebooking reminders bring them back',
            ],
        ];

        foreach ($pains as $slug => $rows) {
            DB::table('industries')->where('slug', $slug)
                ->where(fn ($q) => $q->whereNull('pains')->orWhere('pains', ''))
                ->update(['pains' => json_encode($rows)]);
        }
    }

    public function down(): void
    {
        //
    }
};
