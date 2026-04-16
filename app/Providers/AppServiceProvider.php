<?php

namespace App\Providers;

use App\Models\Category;
use App\Support\CartSession;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.shop', function ($view): void {
            $view->with('cartCount', CartSession::count());
            $view->with('footerCategories', Category::query()->orderBy('name')->get());
        });
    }
}
