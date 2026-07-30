<?php

use App\Enums\UserType;
use Illuminate\Support\Facades\Route;

Route::middleware('user.type:'.UserType::Client->value)->prefix('client')->name('client.')
    ->group(function () {
        // Dashboard
        Route::livewire('dashboard', 'pages::client.dashboard')->name('dashboard');

        // Tasks
        Route::livewire('tasks', 'pages::client.tasks.index')->name('tasks.index');
        Route::livewire('tasks/create', 'pages::client.tasks.create')->name('tasks.create');
        Route::livewire('tasks/{id}/applications', 'pages::client.tasks.applications')->name('tasks.applications');

        // Deliverables
        Route::livewire('deliverables', 'pages::client.deliverables.index')->name('deliverables.index');

        // Messages
        Route::livewire('messages', 'pages::messages.index')->name('messages.index');
    });
