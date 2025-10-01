<?php

namespace App\Providers;

use App\Http\Interface\IAuthorRepository;
use App\Http\Interface\IBookRepository;
use App\Http\Repository\AuthorRepository;
use App\Http\Repository\BookRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

        $this->app->singleton(IBookRepository::class, BookRepository::class);
        $this->app->singleton(IAuthorRepository::class, AuthorRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
