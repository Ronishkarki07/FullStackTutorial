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
        Gate::define('view-tasks', function (User $user, Task $task) {
            return $user->id === $task->user_id || $user->is_admin();
        });

        // Only administrators can edit or delete tasks
        Gate::define('manage-tasks', function (User $user, Task $task) {
            return $user->is_admin();
        });
    }
}
