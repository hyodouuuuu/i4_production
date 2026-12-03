<?php

namespace App\Providers;

use App\Models\SmtpSetting;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mailer\Transport\Smtp\Stream\SocketStream;

class MailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->loadDatabaseMailConfig();

        $this->app->afterResolving('mail.manager', function (MailManager $manager) {
            $manager->extend('smtp', function (array $config) {
                $host = $config['host'] ?? 'localhost';
                $port = (int) ($config['port'] ?? 587);
                $encryption = $config['encryption'] ?? null;
                $useImplicitTls = $port === 465 || $encryption === 'ssl';

                $stream = new SocketStream();
                $stream->setStreamOptions([
                    'ssl' => [
                        'allow_self_signed' => true,
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'cafile' => false,
                        'capath' => false,
                        'crypto_method' => STREAM_CRYPTO_METHOD_TLS_CLIENT,
                    ],
                ]);

                $transport = new EsmtpTransport($host, $port, $useImplicitTls, null, null, $stream);
                $transport->setAutoTls($port === 587 || $encryption === 'tls');

                if (!empty($config['username'])) {
                    $transport->setUsername($config['username']);
                }

                if (!empty($config['password'])) {
                    $transport->setPassword($config['password']);
                }

                return $transport;
            });
        });
    }

    private function loadDatabaseMailConfig(): void
    {
        try {
            if (!Schema::hasTable('smtp_settings')) {
                return;
            }

            $smtp = SmtpSetting::getActive();
            if (!$smtp) {
                return;
            }

            config([
                'mail.default' => $smtp->mail_mailer ?: 'smtp',
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.host' => $smtp->mail_host,
                'mail.mailers.smtp.port' => $smtp->mail_port,
                'mail.mailers.smtp.encryption' => $smtp->mail_encryption,
                'mail.mailers.smtp.username' => $smtp->mail_username,
                'mail.mailers.smtp.password' => $smtp->mail_password,
                'mail.from.address' => $smtp->mail_from_address,
                'mail.from.name' => $smtp->mail_from_name,
            ]);
        } catch (\Throwable $e) {
        }
    }
}
