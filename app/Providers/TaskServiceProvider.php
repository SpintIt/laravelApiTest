<?php

namespace App\Providers;

use App\Services\Task\ITaskService;
use App\Services\Task\TaskService;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

class TaskServiceProvider extends RouteServiceProvider
{
    public function boot(): void
    {
        Route::middleware('api')
            ->group(base_path('routes/api.php'));
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(ITaskService::class, TaskService::class);
    }
}
