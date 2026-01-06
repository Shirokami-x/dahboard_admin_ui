<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Classic View (v1)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/projects', [DashboardController::class, 'projects'])->name('projects');
Route::get('/ecommerce', [DashboardController::class, 'ecommerce'])->name('ecommerce');
Route::get('/user/profile', [DashboardController::class, 'userProfile'])->name('user.profile');

// Compact View (v2)
Route::get('/dashboard/v2', [DashboardController::class, 'indexV2'])->name('dashboard.v2');
Route::get('/projects/v2', [DashboardController::class, 'projectsV2'])->name('projects.v2');
Route::get('/ecommerce/v2', [DashboardController::class, 'ecommerceV2'])->name('ecommerce.v2');
