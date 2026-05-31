<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        $hostingPublicPath = dirname(base_path());
        if (file_exists($hostingPublicPath.'/index.php') && ! file_exists(base_path('public/index.php'))) {
            $this->app->usePublicPath($hostingPublicPath);
        }

        Gate::define('view_news_dashboard', fn (User $user) => $user->hasAnyRole(['admin', 'editor']));
        Gate::define('create_news', fn (User $user) => $user->hasAnyRole(['admin', 'editor']));
        Gate::define('manage_all_news', fn (User $user) => $user->hasRole('admin'));
        Gate::define('manage_users', fn (User $user) => $user->hasRole('admin'));
        Gate::define('view_contact_messages', fn (User $user) => $user->hasAnyRole(['admin', 'editor']));
        Gate::define('submit_news_ideas', fn (User $user) => $user->hasRole('reader'));
        Gate::define('send_newsroom_email', fn (User $user) => $user->hasAnyRole(['admin', 'editor', 'reader']));
    }
}
