<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\CountValueController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Http\Request;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified',])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/chat', [ChatController::class, 'index'])->name('chat');
        Route::post('/chat/store', [ChatController::class, 'store'])->name('chat.store');
        Route::post('/count-value', [CountValueController::class, 'store'])->name('count-value');
         Route::get('/teste', function (Request $request) {
            return $request->user();
        });
    });
