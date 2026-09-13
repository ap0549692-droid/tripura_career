<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Vercel ke liye /tmp path force - register me karna zaroori hai
        if (getenv('VERCEL') || is_dir('/tmp')) {
            $this->app['config']->set('view.compiled', '/tmp/framework/views');
            $this->app['config']->set('filesystems.disks.local.root', '/tmp/storage/app');
            $this->app['config']->set('session.driver', 'array');
            $this->app['config']->set('cache.store', 'array');
        }
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}