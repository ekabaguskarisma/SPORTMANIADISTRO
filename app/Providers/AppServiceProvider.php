<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Mail::extend('brevo', function (array $config = []) {
            return (new BrevoTransportFactory())->create(
                new Dsn(
                    'brevo+api',
                    'default',
                    $config['key'] ?? config('services.brevo.key')
                )
            );
        });
        $defaultIdentity = [
            'site_name' => 'SPORT MANIA',
            'site_tagline' => 'DISTRO ADMIN',
            'site_code' => 'SM',
            'site_logo' => null,
        ];

        $siteIdentity = $defaultIdentity;

        try {
            if (Schema::hasTable('site_settings')) {
                $identity = SiteSetting::getJson('site_identity', $defaultIdentity);
                $siteIdentity = array_merge($defaultIdentity, is_array($identity) ? $identity : []);
            }
        } catch (\Throwable $e) {
            // Database unavailable (e.g. during image build / config:cache); use defaults.
        }

        View::share('siteIdentity', $siteIdentity);
    }
}