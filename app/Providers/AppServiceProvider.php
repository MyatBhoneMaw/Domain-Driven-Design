<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domains\Todo\Repositories\TodoRepositoryInterface;
use App\Domains\User\Repositories\UserRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\TodoEloquentRepository;
use App\Infrastructure\Persistence\Eloquent\UserEloquentRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    public function register()
    {
        $this->app->bind(
            UserRepositoryInterface::class,
            UserEloquentRepository::class,
        );
        $this->app->bind(
            TodoRepositoryInterface::class,
            TodoEloquentRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
