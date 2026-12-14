<?php

namespace App\Providers;

use App\Http\Middleware\EnsureSectionVisible;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        // Re-check section visibility on Livewire updates (pagination, form
        // submits), not only on the first page load.
        Livewire::addPersistentMiddleware([
            EnsureSectionVisible::class,
        ]);
    }
}
