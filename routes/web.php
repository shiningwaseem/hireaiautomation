<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin panel  (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::get('setup', [Admin\AuthController::class, 'showSetup'])->name('setup');
    Route::post('setup', [Admin\AuthController::class, 'setup'])->middleware('throttle:5,1')->name('setup.post');
    Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('leads/export', [Admin\LeadController::class, 'export'])->name('leads.export');
        Route::get('leads', [Admin\LeadController::class, 'index'])->name('leads.index');
        Route::get('leads/board', [Admin\LeadController::class, 'board'])->name('leads.board');
        Route::post('leads/{lead}/move', [Admin\LeadController::class, 'move'])->name('leads.move');
        Route::post('leads/{lead}/follow-up', [Admin\LeadController::class, 'followUp'])->name('leads.followup');

        Route::get('chats', [Admin\ChatController::class, 'index'])->name('chats.index');
        Route::get('chats/{chat}', [Admin\ChatController::class, 'show'])->name('chats.show');
        Route::delete('chats/{chat}', [Admin\ChatController::class, 'destroy'])->name('chats.destroy');
        Route::get('leads/{lead}', [Admin\LeadController::class, 'show'])->name('leads.show');
        Route::put('leads/{lead}', [Admin\LeadController::class, 'update'])->name('leads.update');
        Route::delete('leads/{lead}', [Admin\LeadController::class, 'destroy'])->name('leads.destroy');

        Route::get('audits', [Admin\AuditOrderController::class, 'index'])->name('audits.index');
        Route::put('audits/{order}', [Admin\AuditOrderController::class, 'update'])->name('audits.update');

        Route::get('invoices', [Admin\InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('invoices/create', [Admin\InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('invoices', [Admin\InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('invoices/{invoice}', [Admin\InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('invoices/{invoice}/edit', [Admin\InvoiceController::class, 'edit'])->name('invoices.edit');
        Route::put('invoices/{invoice}', [Admin\InvoiceController::class, 'update'])->name('invoices.update');
        Route::post('invoices/{invoice}/status', [Admin\InvoiceController::class, 'status'])->name('invoices.status');
        Route::post('invoices/{invoice}/send', [Admin\InvoiceController::class, 'send'])->middleware('throttle:10,1')->name('invoices.send');
        Route::delete('invoices/{invoice}', [Admin\InvoiceController::class, 'destroy'])->name('invoices.destroy');

        Route::get('subscribers/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
        Route::get('subscribers', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::delete('subscribers/{subscriber}', [Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');

        Route::get('settings/{group?}', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::post('settings/mail/test', [Admin\SettingController::class, 'testMail'])->middleware('throttle:6,1')->name('settings.mail.test');
        Route::post('settings/alerts/test', [Admin\SettingController::class, 'testAlerts'])->middleware('throttle:6,1')->name('settings.alerts.test');
        Route::post('settings/{group}', [Admin\SettingController::class, 'update'])->name('settings.update');

        // SEO
        Route::get('seo', [Admin\SeoController::class, 'health'])->name('seo.health');
        Route::get('seo/pages', [Admin\SeoController::class, 'pages'])->name('seo.pages');
        Route::get('seo/pages/{key}', [Admin\SeoController::class, 'editPage'])->name('seo.pages.edit');
        Route::put('seo/pages/{key}', [Admin\SeoController::class, 'updatePage'])->name('seo.pages.update');
        Route::get('seo/indexing', [Admin\SeoController::class, 'indexing'])->name('seo.indexing');
        Route::post('seo/indexing/key', [Admin\SeoController::class, 'generateKey'])->name('seo.indexing.key');
        Route::post('seo/indexing/submit', [Admin\SeoController::class, 'submit'])->name('seo.indexing.submit');
        Route::post('seo/ai', [Admin\SeoController::class, 'ai'])->middleware('throttle:30,1')->name('seo.ai');

        Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [Admin\ProfileController::class, 'update'])->name('profile.update');

        // Generic CRUD for everything in config/admin_resources.php
        Route::get('r/{resource}', [Admin\ResourceController::class, 'index'])->name('r.index');
        Route::get('r/{resource}/create', [Admin\ResourceController::class, 'create'])->name('r.create');
        Route::post('r/{resource}', [Admin\ResourceController::class, 'store'])->name('r.store');
        Route::get('r/{resource}/{id}/edit', [Admin\ResourceController::class, 'edit'])->name('r.edit');
        Route::put('r/{resource}/{id}', [Admin\ResourceController::class, 'update'])->name('r.update');
        Route::delete('r/{resource}/{id}', [Admin\ResourceController::class, 'destroy'])->name('r.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::controller(Site\SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/services', 'services')->name('services');
    Route::get('/services/{slug}', 'service')->name('services.show');
    Route::get('/industries', 'industries')->name('industries');
    Route::get('/industries/{slug}', 'industry')->name('industries.show');
    Route::get('/portfolio', 'portfolio')->name('portfolio');
    Route::get('/portfolio/{slug}', 'project')->name('portfolio.show');
    Route::get('/blog', 'blog')->name('blog');
    Route::get('/blog/{slug}', 'post')->name('blog.show');
    Route::get('/audit', 'audit')->name('audit');
    Route::get('/book', 'book')->name('book');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/tools/roi-calculator', 'roi')->name('tools.roi');
    Route::get('/lp/{slug}', 'campaign')->name('campaign');
    Route::get('/thank-you', 'thanks')->name('thanks');
});

Route::controller(Site\SeoFileController::class)->group(function () {
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/robots.txt', 'robots')->name('robots');
    Route::get('/llms.txt', 'llms')->name('llms');
    Route::get('/llms-full.txt', 'llmsFull')->name('llms.full');
    Route::get('/feed.xml', 'feed')->name('feed');
    Route::get('/{key}.txt', 'indexNowKey')->where('key', '[A-Za-z0-9\-]{8,128}')->name('indexnow.key');
});

Route::post('/leads', [Site\LeadController::class, 'store'])->middleware('throttle:8,1')->name('leads.store');
Route::get('/book/slots', [Site\BookingController::class, 'slots'])->middleware('throttle:30,1')->name('book.slots');
Route::post('/book', [Site\BookingController::class, 'store'])->middleware('throttle:6,1')->name('book.store');
Route::post('/chat', [Site\ChatController::class, 'message'])->middleware('throttle:20,1')->name('chat.message');
Route::post('/subscribe', [Site\LeadController::class, 'subscribe'])->middleware('throttle:8,1')->name('subscribe');

Route::post('/audit/checkout', [Site\AuditController::class, 'checkout'])->middleware('throttle:6,1')->name('audit.checkout');
Route::get('/audit/success', [Site\AuditController::class, 'success'])->name('audit.success');
Route::get('/invoice/{token}', [Site\InvoiceViewController::class, 'show'])->where('token', '[A-Za-z0-9]{40}')->middleware('throttle:60,1')->name('invoice.public');
Route::post('/stripe/webhook', [Site\AuditController::class, 'webhook'])->name('stripe.webhook');

// CMS pages (about, security, privacy-policy, terms, ...) — keep this last
Route::get('/{slug}', [Site\SiteController::class, 'page'])->where('slug', '[a-z0-9\-]+')->name('page');
