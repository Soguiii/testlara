<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BotManController;
use App\Http\Controllers\FormController;

// Public welcome page
Route::get('/', function () {
    return view('welcome');
});

// Authenticated dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Authenticated profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/form', [FormController::class, 'show'])->name('form.show');
Route::post('/form', [FormController::class, 'submit'])->name('form.submit');

});

// BotMan chatbot endpoint (available to all users)
Route::match(['get', 'post'], '/botman', [BotManController::class, 'handle']);

// Breeze auth routes (login, register, etc.)
require __DIR__.'/auth.php';