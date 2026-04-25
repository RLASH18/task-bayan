<?php

use App\Enums\UserType;
use App\Http\Controllers\Auth\SocialController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('oauth/redirect/{provider}', [SocialController::class, 'redirect'])
    ->name('oauth.redirect');
Route::get('oauth/{provider}/callback', [SocialController::class, 'callback'])
    ->name('oauth.callback');

Route::middleware(['auth', 'verified'])->group(function () {
    // Customer Routes
    Route::middleware('user.type:' . UserType::Customer->value)
        ->prefix('customer')
        ->name('customer.')
        ->group(function () {

        // Dashboard
        Route::view('dashboard', 'dashboard')->name('dashboard');

        // Tasks
        Route::livewire('tasks', 'pages::customer.tasks.index')
            ->name('tasks.index');
        Route::livewire('tasks/create', 'pages::customer.tasks.create')
            ->name('tasks.create');
        Route::livewire('tasks/{id}/applications', 'pages::customer.tasks.applications')
            ->name('tasks.applications');
    });

    // Freelancer Routes
    Route::middleware('user.type:' . UserType::Freelancer->value)
        ->prefix('freelancer')
        ->name('freelancer.')
        ->group(function () {

        // Dashboard
        Route::view('dashboard', 'dashboard')->name('dashboard');

        // Browse Tasks
        Route::livewire('tasks', 'pages::freelancer.tasks.index')
            ->name('tasks.index');

        Route::livewire('applications', 'pages::freelancer.applications.index')
            ->name('applications.index');

        Route::livewire('jobs', 'pages::freelancer.jobs.index')
            ->name('jobs.index');
    });
});

require __DIR__ . '/settings.php';
