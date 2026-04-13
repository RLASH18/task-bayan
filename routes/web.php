<?php

use App\Http\Controllers\Auth\SocialController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/oauth/redirect/{provider}', [SocialController::class, 'redirect'])
    ->name('oauth.redirect');
Route::get('/oauth/{provider}/callback', [SocialController::class, 'callback'])
    ->name('oauth.callback');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('/tasks', 'pages::customer.tasks.index')->name('tasks.index');
    Route::livewire('tasks/create', 'pages::customer.tasks.create')->name('tasks.create');
    Route::livewire('tasks/{id}/applications', 'pages::customer.tasks.applications')->name('tasks.applications');
});

require __DIR__.'/settings.php';
