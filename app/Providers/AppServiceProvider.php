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
            $settings = \App\Services\SiteConfigService::getSettings();
            $visibleCategories = \App\Services\SiteConfigService::getCategories(true);
            $categoryTree = \App\Services\SiteConfigService::getCategoryTree(true);
            $seriesList = \App\Services\SiteConfigService::getSeries();
            $cookieTheme = request()->cookie('bright_theme');
            $sessionTheme = session('ui_theme');
            $allowedThemes = ['day', 'night', 'bright', 'light'];
            $activeTheme = in_array($sessionTheme, $allowedThemes, true)
                ? $sessionTheme
                : (in_array($cookieTheme, $allowedThemes, true) ? $cookieTheme : ($settings['default_theme'] ?? 'day'));

            $defaultHomeProduct = \App\Services\SiteConfigService::getDefaultHomeProduct();
            $defaultModelKey = $defaultHomeProduct['model_key'] ?? 'frypan';

            $view->with('settings', $settings);
            $view->with('categories', $visibleCategories);
            $view->with('categoryTree', $categoryTree);
            $view->with('seriesList', $seriesList);
            $view->with('activeTheme', $activeTheme);
            $view->with('defaultHomeProduct', $defaultHomeProduct);
            $view->with('defaultModelKey', $defaultModelKey);
        });
    }
}
