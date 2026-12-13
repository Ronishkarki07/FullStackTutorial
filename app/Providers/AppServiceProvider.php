<?php

namespace App\Providers;

use App\Models\Task;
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
        Gate::define('access-admin', function (User $user): bool {
            return $user->is_admin;
        });

        // Ability with a model parameter
        Gate::define('update-post', function (User $user, Task $task): bool {
            return $user->id === $task->user_id;
        });

        Gate::define('manage-task', function (User $user, Task $task) {
           return $user->id === $task->user_id;
       });

    }

}
