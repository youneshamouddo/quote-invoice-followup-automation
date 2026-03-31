<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CompanyAuthController;
use App\Http\Controllers\Admin\CompanyController as AdminCompany;
use App\Http\Controllers\Admin\CurrencyController as AdminCurrency;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SettingsController as AdminSettings;
use App\Http\Controllers\Company\DashboardController as CompanyDashboard;
use App\Http\Controllers\Company\InvoiceController;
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
    Route::get('/quotes',                              [QuoteController::class, 'index'])->name('company.quotes.index');
    Route::get('/quotes/create',                       [QuoteController::class, 'create'])->name('company.quotes.create');
    Route::post('/quotes',                             [QuoteController::class, 'store'])->name('company.quotes.store');
    Route::get('/quotes/{quote}/verify',               [QuoteController::class, 'verify'])->name('company.quotes.verify');
    Route::post('/quotes/{quote}/confirm',             [QuoteController::class, 'confirm'])->name('company.quotes.confirm');
    Route::get('/quotes/{quote}',                         [QuoteController::class, 'show'])->name('company.quotes.show');
    Route::patch('/quotes/{quote}/relance-config',        [QuoteController::class, 'updateRelanceConfig'])->name('company.quotes.relance-config');
    Route::patch('/quotes/{quote}/client-info',           [QuoteController::class, 'updateClientInfo'])->name('company.quotes.client-info');
    Route::post('/quotes/{quote}/regenerate-message',     [QuoteController::class, 'regenerateMessage'])->name('company.quotes.regenerate-message');
    Route::post('/quotes/{quote}/send-relance/{relance}', [QuoteController::class, 'sendRelanceNow'])->name('company.quotes.send-relance-now');
    Route::patch('/quotes/{quote}/status',             [QuoteController::class, 'updateStatus'])->name('company.quotes.status');
    Route::delete('/quotes/{quote}',                   [QuoteController::class, 'destroy'])->name('company.quotes.destroy');

    // Invoices
    Route::get('/invoices',                                [InvoiceController::class, 'index'])->name('company.invoices.index');
    Route::get('/invoices/create',                         [InvoiceController::class, 'create'])->name('company.invoices.create');
    Route::post('/invoices',                               [InvoiceController::class, 'store'])->name('company.invoices.store');
    Route::get('/invoices/{invoice}/verify',               [InvoiceController::class, 'verify'])->name('company.invoices.verify');
    Route::post('/invoices/{invoice}/confirm',             [InvoiceController::class, 'confirm'])->name('company.invoices.confirm');
    Route::get('/invoices/{invoice}',                      [InvoiceController::class, 'show'])->name('company.invoices.show');
    Route::patch('/invoices/{invoice}/relance-config',     [InvoiceController::class, 'updateRelanceConfig'])->name('company.invoices.relance-config');
    Route::patch('/invoices/{invoice}/client-info',        [InvoiceController::class, 'updateClientInfo'])->name('company.invoices.client-info');
    Route::post('/invoices/{invoice}/regenerate-message',  [InvoiceController::class, 'regenerateMessage'])->name('company.invoices.regenerate-message');
    Route::post('/invoices/{invoice}/send-relance/{type}', [InvoiceController::class, 'sendRelanceNow'])->name('company.invoices.send-relance-now')
        ->whereIn('type', ['avant', 'echeance', 'apres']);
    Route::patch('/invoices/{invoice}/status',             [InvoiceController::class, 'updateStatus'])->name('company.invoices.status');
    Route::delete('/invoices/{invoice}',                   [InvoiceController::class, 'destroy'])->name('company.invoices.destroy');

    // Settings
    Route::get('/settings',              [CompanySettings::class, 'index'])->name('company.settings');
    Route::post('/settings/profile',     [CompanySettings::class, 'updateProfile'])->name('company.settings.profile');
    Route::post('/settings/whatsapp',    [CompanySettings::class, 'updateWhatsapp'])->name('company.settings.whatsapp');
    Route::post('/settings/delays',      [CompanySettings::class, 'updateRelanceDelays'])->name('company.settings.delays');
    Route::post('/settings/invoice-delays', [CompanySettings::class, 'updateInvoiceDelays'])->name('company.settings.invoice-delays');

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

        // Currencies
        Route::post('/currencies',                   [AdminCurrency::class, 'store'])->name('currencies.store');
        Route::delete('/currencies/{currency}',      [AdminCurrency::class, 'destroy'])->name('currencies.destroy');

        // Companies
        Route::get('/companies',                    [AdminCompany::class, 'index'])->name('companies.index');
        Route::get('/companies/{company}/edit',     [AdminCompany::class, 'edit'])->name('companies.edit');
        Route::put('/companies/{company}',          [AdminCompany::class, 'update'])->name('companies.update');
        Route::put('/companies/{company}/toggle-status', [AdminCompany::class, 'toggleStatus'])->name('companies.toggle-status');

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
