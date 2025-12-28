<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return redirect('login');
});

Route::get('/su/{token}', [ShortUrlController::class, 'redirectUrl'])->name('redirect-url');

Route::middleware(['guest'])
->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'submitLogin'])->name('login.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/logout', [HomeController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    Route::resource('clients', ClientController::class)->except([
        'create', 'edit', 'update', 'destroy'
    ]);
    Route::resource('members', MemberController::class)->except([
        'create', 'edit', 'update', 'destroy'
    ]);

    Route::resource('short-urls', ShortUrlController::class)->except([
        'create', 'edit', 'update', 'destroy'
    ]);
});


