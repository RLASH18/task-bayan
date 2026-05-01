<?php

use App\Enums\UserType;
use Illuminate\Support\Facades\Route;

Route::middleware('user.type:'.UserType::Freelancer->value)->prefix('freelancer')->name('freelancer.')
    ->group(function () {

        // Dashboard
        Route::view('dashboard', 'dashboard')->name('dashboard');

        // Browse Tasks
        Route::livewire('tasks', 'pages::freelancer.tasks.index')->name('tasks.index');

        // Applications
        Route::livewire('applications', 'pages::freelancer.applications.index')->name('applications.index');

        // Jobs
        Route::livewire('jobs', 'pages::freelancer.jobs.index')->name('jobs.index');
    });
