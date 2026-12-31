<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/data/{slug}', [DashboardController::class, 'show'])->name('dashboard.page');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [ContentController::class, 'index'])->name('index');
        Route::get('/content/home', [ContentController::class, 'editHome'])->name('content.home');
        Route::put('/content/home', [ContentController::class, 'updateHome'])->name('content.home.update');
        Route::get('/content/{slug}', [ContentController::class, 'editPage'])->name('content.page');
        Route::put('/content/{slug}', [ContentController::class, 'updatePage'])->name('content.page.update');
        Route::post('/content/{slug}/chart/{index}/parse', [ContentController::class, 'parseChart'])->name('content.chart.parse');
        Route::get('/content/{slug}/chart/{index}/template', [ContentController::class, 'chartTemplate'])->name('content.chart.template');
    });
});
