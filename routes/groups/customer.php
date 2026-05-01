<?php

use App\Enums\UserType;
use Illuminate\Support\Facades\Route;

Route::middleware('user.type:'.UserType::Customer->value)->prefix('customer')->name('customer.')
    ->group(function () {

        // Dashboard
        Route::livewire('dashboard', 'pages::customer.dashboard')->name('dashboard');

        // Tasks
        Route::livewire('tasks', 'pages::customer.tasks.index')->name('tasks.index');
        Route::livewire('tasks/create', 'pages::customer.tasks.create')->name('tasks.create');
        Route::livewire('tasks/{id}/applications', 'pages::customer.tasks.applications')->name('tasks.applications');
    });
