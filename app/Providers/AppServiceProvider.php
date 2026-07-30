<?php

namespace App\Providers;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ConversationRepositoryInterface;
use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\UserInteractionRepositoryInterface;
use App\Repositories\Contracts\TaskSubmissionRepositoryInterface;
use App\Repositories\Eloquents\CategoryRepository;
use App\Repositories\Eloquents\ConversationRepository;
use App\Repositories\Eloquents\MessageRepository;
use App\Repositories\Eloquents\TaskApplicationRepository;
use App\Repositories\Eloquents\TaskRepository;
use App\Repositories\Eloquents\TaskSubmissionRepository;
use App\Repositories\Eloquents\UserInteractionRepository;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Map repository interfaces to their eloquent implementations.
     */
    protected $repositories = [
        CategoryRepositoryInterface::class => CategoryRepository::class,
        TaskRepositoryInterface::class => TaskRepository::class,
        TaskApplicationRepositoryInterface::class => TaskApplicationRepository::class,
        UserInteractionRepositoryInterface::class => UserInteractionRepository::class,
        ConversationRepositoryInterface::class => ConversationRepository::class,
        MessageRepositoryInterface::class => MessageRepository::class,
        TaskSubmissionRepositoryInterface::class => TaskSubmissionRepository::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        foreach ($this->repositories as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
