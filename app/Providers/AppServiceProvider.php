<?php

namespace App\Providers;

use App\Interfaces\Repository\ICreateTasksRepository;
use App\Interfaces\Repository\IDeleteTasksRepository;
use App\Interfaces\Repository\IFetchTasksRepository;
use App\Interfaces\Repository\IUpdateTasksRepository;
use App\Interfaces\Services\ICreateTasksService;
use App\Interfaces\Services\IDeleteTasksService;
use App\Interfaces\Services\IFetchTasksService;
use App\Interfaces\Services\IUpdateTasksService;
use App\Repositorys\CreateTasksRepository;
use App\Repositorys\DeleteTasksRepository;
use App\Repositorys\FetchTasksRepository;
use App\Repositorys\UpdateTasksRepository;
use App\Services\CreateTasksService;
use App\Services\DeleteTasksService;
use App\Services\FetchTasksService;
use App\Services\UpdateTasksService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
         $this->app->bind(IFetchTasksService::class, FetchTasksService::class);
         $this->app->bind(IFetchTasksRepository::class, FetchTasksRepository::class);
         $this->app->bind(ICreateTasksService::class, CreateTasksService::class);
         $this->app->bind(ICreateTasksRepository::class, CreateTasksRepository::class);
         $this->app->bind(IUpdateTasksService::class, UpdateTasksService::class);
         $this->app->bind(IUpdateTasksRepository::class, UpdateTasksRepository::class);
         $this->app->bind(IDeleteTasksService::class, DeleteTasksService::class);
         $this->app->bind(IDeleteTasksRepository::class, DeleteTasksRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

    }
}
