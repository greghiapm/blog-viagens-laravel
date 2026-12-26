<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Gate::define('manage-site', fn (User $user) => $user->canManageSite());
        Gate::define('edit-everything', fn (User $user) => $user->canEditEverything());

        RateLimiter::for('forms', fn (Request $request) => Limit::perMinute(6)->by($request->ip()));

        View::composer('components.site-layout', fn ($view) => $view->with(
            'menuCategories', Category::whereHas('posts', fn ($q) => $q->published())->orderBy('name')->get()
        ));
    }
}
