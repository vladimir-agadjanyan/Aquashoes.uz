<?php

namespace App\Providers;

use App\Services\Cart\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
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
    public function boot(CartService $cartService): void
    {
        Paginator::useBootstrapFive();

        View::composer('components.header', function ($view) use ($cartService) {
            $cartQuantity = Auth::check()
                ? $cartService->getQuantity(Auth::id())
                : 0;

            $view->with('cartQuantity', $cartQuantity);
        });
    }
}
