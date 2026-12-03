<?php

namespace App\Providers;

use App\Models\SmtpSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $appUrl = rtrim((string) config('app.url'), '/');
        if ($appUrl !== '') {
            URL::forceRootUrl($appUrl);

            $appScheme = parse_url($appUrl, PHP_URL_SCHEME);
            if (is_string($appScheme) && $appScheme !== '') {
                URL::forceScheme($appScheme);
            }
        }

        try {
            if (!Schema::hasTable('smtp_settings')) {
                return;
            }

            $smtp = SmtpSetting::getActive();

            if (!$smtp) {
                return;
            }

            Config::set('mail.default', $smtp->mail_mailer ?: 'smtp');
            Config::set('mail.mailers.smtp.transport', $smtp->mail_mailer ?: 'smtp');
            Config::set('mail.mailers.smtp.host', $smtp->mail_host);
            Config::set('mail.mailers.smtp.port', (int) $smtp->mail_port);
            Config::set('mail.mailers.smtp.encryption', filled($smtp->mail_encryption) ? $smtp->mail_encryption : null);
            Config::set('mail.mailers.smtp.username', $smtp->mail_username);
            Config::set('mail.mailers.smtp.password', $smtp->mail_password);
            Config::set('mail.from.address', $smtp->mail_from_address);
            Config::set('mail.from.name', $smtp->mail_from_name);

            $this->app->forgetInstance('mail.manager');
            $this->app->forgetInstance('mailer');
        } catch (\Throwable $e) {
            // Ignore SMTP bootstrap errors to avoid breaking the app.
        }
    }
}
