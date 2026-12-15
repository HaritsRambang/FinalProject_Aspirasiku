<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.form')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/register', 'auth.form')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/complaints', [AppController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [AppController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [AppController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{complaint}', [AppController::class, 'show'])->name('complaints.show');
    Route::get('/complaints/{complaint}/edit', [AppController::class, 'edit'])->name('complaints.edit');
    Route::patch('/complaints/{complaint}', [AppController::class, 'update'])->name('complaints.update');
    Route::patch('/complaints/{complaint}/cancel', [AppController::class, 'cancel'])->name('complaints.cancel');
    Route::get('/attachments/{attachment}', [AppController::class, 'attachment'])->name('attachments.show');
    Route::get('/profile', [AppController::class, 'profile'])->name('profile');
    Route::patch('/profile', [AppController::class, 'profileSave'])->name('profile.save');
    Route::view('/help', 'help')->name('help');
    Route::middleware(AdminOnly::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', fn () => redirect()->route('dashboard'));
        Route::get('/complaints', [AppController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [AppController::class, 'show'])->name('complaints.show');
        Route::patch('/complaints/{complaint}/status', [AppController::class, 'status'])->name('complaints.status');
        Route::patch('/complaints/{complaint}/follow-up', [AppController::class, 'updateFollowUpPlan'])->name('complaints.follow-up');
        Route::post('/complaints/{complaint}/responses', [AppController::class, 'respond'])->name('complaints.responses');
        Route::get('/categories', [AppController::class, 'categories'])->name('categories');
        Route::post('/categories', [AppController::class, 'categorySave'])->name('categories.store');
        Route::patch('/categories/{category}', [AppController::class, 'categorySave'])->name('categories.update');
        Route::delete('/categories/{category}', [AppController::class, 'categoryDelete'])->name('categories.delete');
        Route::get('/reports', [AppController::class, 'reports'])->name('reports');
        Route::get('/reports/export', [AppController::class, 'export'])->name('export');
    });
});
