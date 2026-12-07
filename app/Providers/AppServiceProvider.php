<?php

namespace App\Providers;

use App\Support\Seo;
use App\Support\Settings;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Settings::class, fn () => new Settings);
        $this->app->scoped(Seo::class, fn () => new Seo);
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        $this->applyMailSettings();

        // $s is available in every Blade view: {{ $s['site_name'] }}
        View::composer('*', function ($view) {
            $view->with('s', app(Settings::class));
        });
    }

    /** Admin → Settings → Email (SMTP) overrides the MAIL_* values from .env. */
    protected function applyMailSettings(): void
    {
        try {
            if (! Settings::bool('mail_enabled') || ! Settings::get('smtp_host')) {
                return;
            }
            $enc = Settings::get('smtp_encryption', 'ssl');
            $password = (string) Settings::get('smtp_password', '');
            if ($password !== '') {
                try {
                    $password = Crypt::decryptString($password);
                } catch (\Throwable $e) {
                    // Saved before encryption was added: use as-is.
                }
            }
            $username = Settings::get('smtp_username');
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.url' => null,
                'mail.mailers.smtp.scheme' => $enc === 'ssl' ? 'smtps' : 'smtp',
                'mail.mailers.smtp.host' => Settings::get('smtp_host'),
                'mail.mailers.smtp.port' => (int) Settings::get('smtp_port', $enc === 'ssl' ? 465 : 587),
                'mail.mailers.smtp.username' => $username,
                'mail.mailers.smtp.password' => $password,
                'mail.mailers.smtp.auto_tls' => $enc !== 'none',
                'mail.mailers.smtp.timeout' => 20,
                'mail.from.address' => Settings::get('mail_from_address') ?: $username,
                'mail.from.name' => Settings::get('mail_from_name') ?: Settings::get('site_name'),
            ]);
        } catch (\Throwable $e) {
            // Never break the site because of mail settings.
        }
    }
}
