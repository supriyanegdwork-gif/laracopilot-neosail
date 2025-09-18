<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/eligibility-check', [HomeController::class, 'eligibilityCheck'])->name('eligibility.check');

// Admin Authentication Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Panel Routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/applications', [AdminController::class, 'applications'])->name('admin.applications');
Route::get('/admin/certifications', [AdminController::class, 'certifications'])->name('admin.certifications');
Route::get('/admin/compliance', [AdminController::class, 'compliance'])->name('admin.compliance');
Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');