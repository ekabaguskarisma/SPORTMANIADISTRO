<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $isRailway = !empty($_SERVER['RAILWAY_ENVIRONMENT']) || !empty(env('RAILWAY_PUBLIC_DOMAIN'));
        $isHttpsRequest = request()->isSecure()
            || (request()->header('x-forwarded-proto') === 'https')
            || str_starts_with((string) config('app.url'), 'https://');

        if ($this->app->environment('production') || $isRailway || $isHttpsRequest) {
            URL::forceScheme('https');

            $appUrl = (string) config('app.url');
            if ($appUrl !== '' && !str_contains($appUrl, 'localhost') && !str_contains($appUrl, '127.0.0.1')) {
                URL::forceRootUrl(preg_replace('#^http://#i', 'https://', $appUrl));
            }
        }

        $defaultIdentity = [
            'site_name'    => 'SPORT MANIA',
            'site_tagline' => 'DISTRO ADMIN',
            'site_code'    => 'SM',
            'site_logo'    => null,
        ];

        try {
            if (Schema::hasTable('site_settings')) {
                $identity = SiteSetting::getJson('site_identity', $defaultIdentity);
                View::share('siteIdentity', array_merge($defaultIdentity, is_array($identity) ? $identity : []));
            } else {
                View::share('siteIdentity', $defaultIdentity);
            }
        } catch (\Throwable $e) {
            View::share('siteIdentity', $defaultIdentity);
        }
    }
}