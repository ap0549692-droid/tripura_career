<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Vercel pe ye sabse pehle chalna chahiye
        if (getenv('VERCEL')) {
            @mkdir('/tmp/framework/views', 0777, true);
            @mkdir('/tmp/framework/cache/data', 0777, true);
            @mkdir('/tmp/framework/sessions', 0777, true);
            @mkdir('/tmp/storage/app', 0777, true);
            $this->app['config']->set('view.compiled', '/tmp/framework/views');
            $this->app['config']->set('cache.store', 'array');
            $this->app['config']->set('session.driver', 'array');
            $this->app['config']->set('logging.default', 'stderr');
        }
    }
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}