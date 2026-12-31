<?php
namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}
    public function boot(): void
    {
        app()->setLocale('ar');
        Model::preventLazyLoading(!app()->isProduction());
        Gate::before(fn (User $user) => $user->is_active ? null : false);
        Gate::policy(\App\Models\TaskComment::class, \App\Policies\CommentPolicy::class);
        Gate::define('manage-organization', fn (User $user) => $user->role === 'admin');
    }
}
