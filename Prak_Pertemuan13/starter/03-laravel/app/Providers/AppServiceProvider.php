<?php

namespace App\Providers;

use App\Repositories\Contracts\BukuRepositoryInterface;
use App\Repositories\Eloquent\EloquentBukuRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BukuRepositoryInterface::class, EloquentBukuRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
