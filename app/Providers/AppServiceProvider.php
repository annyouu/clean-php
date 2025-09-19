<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Repositories\TaskRepositoryInterface;
use App\Infrastructure\Repositories\TaskRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // インターフェースと具象クラスの紐付け
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
