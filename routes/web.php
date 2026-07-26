<?php

use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');
Route::view('/how-it-works', 'pages.how-it-works')->name('how-it-works');

Route::get('oauth/redirect/{provider}', [SocialController::class, 'redirect'])->name('oauth.redirect');
Route::get('oauth/{provider}/callback', [SocialController::class, 'callback'])->name('oauth.callback');

Route::middleware(['auth', 'verified'])->group(function () {
    require __DIR__.'/groups/customer.php';
    require __DIR__.'/groups/freelancer.php';
});

require __DIR__.'/settings.php';
