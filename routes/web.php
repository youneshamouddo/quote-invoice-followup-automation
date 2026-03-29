<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CompanyAuthController;
use App\Http\Controllers\Admin\CompanyController as AdminCompany;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SettingsController as AdminSettings;
use App\Http\Controllers\Company\DashboardController as CompanyDashboard;
use App\Http\Controllers\Company\QuoteController;
use App\Http\Controllers\Company\SettingsController as CompanySettings;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('company.login'));

// ─── Company Auth (guest) ─────────────────────────────────────────────────────
Route::get('/login',     [CompanyAuthController::class, 'showLogin'])->name('company.login');
Route::post('/login',    [CompanyAuthController::class, 'login']);
Route::get('/register',  [CompanyAuthController::class, 'showRegister'])->name('company.register');
Route::post('/register', [CompanyAuthController::class, 'register']);

// ─── Company Protected ────────────────────────────────────────────────────────
Route::middleware('ensure.company')->group(function () {
    Route::get('/dashboard',               [CompanyDashboard::class, 'index'])->name('company.dashboard');
    Route::patch('/dashboard/description', [CompanyDashboard::class, 'updateDescription'])->name('company.description.update');

    // Quotes
    Route::get('/quotes',                  [QuoteController::class, 'index'])->name('company.quotes.index');
    Route::get('/quotes/create',           [QuoteController::class, 'create'])->name('company.quotes.create');
    Route::post('/quotes',                 [QuoteController::class, 'store'])->name('company.quotes.store');
    Route::get('/quotes/{quote}/verify',   [QuoteController::class, 'verify'])->name('company.quotes.verify');
    Route::post('/quotes/{quote}/confirm', [QuoteController::class, 'confirm'])->name('company.quotes.confirm');
    Route::patch('/quotes/{quote}/status', [QuoteController::class, 'updateStatus'])->name('company.quotes.status');
    Route::delete('/quotes/{quote}',       [QuoteController::class, 'destroy'])->name('company.quotes.destroy');

    // Settings
    Route::get('/settings',              [CompanySettings::class, 'index'])->name('company.settings');
    Route::post('/settings/profile',     [CompanySettings::class, 'updateProfile'])->name('company.settings.profile');
    Route::post('/settings/whatsapp',    [CompanySettings::class, 'updateWhatsapp'])->name('company.settings.whatsapp');

    Route::post('/logout', [CompanyAuthController::class, 'logout'])->name('company.logout');
});

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware('ensure.admin')->group(function () {
        Route::get('/dashboard',                    [AdminDashboard::class, 'index'])->name('dashboard');
        Route::get('/settings',                     [AdminSettings::class, 'index'])->name('settings');
        Route::post('/settings',                    [AdminSettings::class, 'update'])->name('settings.update');

        // Companies
        Route::get('/companies',                    [AdminCompany::class, 'index'])->name('companies.index');
        Route::get('/companies/{company}/edit',     [AdminCompany::class, 'edit'])->name('companies.edit');
        Route::put('/companies/{company}',          [AdminCompany::class, 'update'])->name('companies.update');

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
