<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\DirectoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DirectoryController::class, 'index'])->name('directory.index');
Route::get('/kiosk', [DirectoryController::class, 'kiosk'])->name('directory.kiosk');
Route::get('/api/facilities', [DirectoryController::class, 'apiFacilities'])->name('api.facilities');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::redirect('/', '/admin/facilities');
        Route::resource('facilities', FacilityController::class)->except(['show']);
    });
