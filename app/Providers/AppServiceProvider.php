<?php

namespace App\Providers;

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
        if (app()->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            static $lastRequest = null;
            static $lastVersion = -1;
            static $sharedPayload = null;

            $currentRequest = request();
            if ($lastRequest !== $currentRequest) {
                $lastRequest = $currentRequest;
                \App\Services\SiteConfigService::clearMemoryCache();
            }

            $version = \App\Services\SiteConfigService::getCacheVersion();
            if ($sharedPayload === null || $lastVersion !== $version) {
                $lastVersion = $version;

                $settings = \App\Services\SiteConfigService::getSettings();
                $visibleCategories = \App\Services\SiteConfigService::getCategories(true);
                $categoryTree = \App\Services\SiteConfigService::getCategoryTree(true);
                $seriesList = \App\Services\SiteConfigService::getSeries();
                $cookieTheme = $currentRequest->cookie('bright_theme');
                $sessionTheme = session('ui_theme');
                $allowedThemes = ['day', 'night', 'bright', 'light'];
                $activeTheme = in_array($sessionTheme, $allowedThemes, true)
                    ? $sessionTheme
                    : (in_array($cookieTheme, $allowedThemes, true) ? $cookieTheme : ($settings['default_theme'] ?? 'day'));

                $defaultHomeProduct = \App\Services\SiteConfigService::getDefaultHomeProduct();
                $defaultModelKey = $defaultHomeProduct['model_key'] ?? 'frypan';

                $sharedPayload = [
                    'settings' => $settings,
                    'categories' => $visibleCategories,
                    'categoryTree' => $categoryTree,
                    'seriesList' => $seriesList,
                    'activeTheme' => $activeTheme,
                    'defaultHomeProduct' => $defaultHomeProduct,
                    'defaultModelKey' => $defaultModelKey,
                ];
            }

            foreach ($sharedPayload as $key => $value) {
                if (!$view->offsetExists($key)) {
                    $view->with($key, $value);
                }
            }
        });
    }
}
