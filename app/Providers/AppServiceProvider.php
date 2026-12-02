<?php

namespace App\Providers;

use App\Models\Article;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (PHP_OS_FAMILY !== 'Windows' && is_dir(base_path('../public_html'))) {
            $publicHtml = realpath(base_path('../public_html'));
            if ($publicHtml !== false) {
                $this->app->usePublicPath($publicHtml);
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.public', function ($view): void {
            $tickerArticles = Article::published()
                ->with(['publishedRevision', 'category'])
                ->latest('first_published_at')
                ->limit(6)
                ->get();

            $view->with('tickerArticles', $tickerArticles);
        });
    }
}
