<?php

use App\Http\Controllers\Auth\SocialController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('oauth/redirect/{provider}', [SocialController::class, 'redirect'])->name('oauth.redirect');
Route::get('oauth/{provider}/callback', [SocialController::class, 'callback'])->name('oauth.callback');

Route::middleware(['auth', 'verified'])->group(function () {
    require __DIR__.'/groups/customer.php';
    require __DIR__.'/groups/freelancer.php';
});

require __DIR__.'/settings.php';
