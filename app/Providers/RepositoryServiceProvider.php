<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\FamigliaRepositoryInterface;
use App\Repositories\Eloquent\FamigliaRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FamigliaRepositoryInterface::class, FamigliaRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
