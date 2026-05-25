<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CampaignController as AdminCampaignController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/campaign/{campaign:slug}', [HomeController::class, 'show'])->name('campaign.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User Routes
    Route::middleware(['role:user'])->group(function () {
        Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
        Route::post('/campaign/{campaign}/donate', [DonationController::class, 'store'])->name('donation.store');
        Route::get('/donasi/konfirmasi', [DonationController::class, 'confirm'])->name('donation.confirm');
        Route::post('/donasi/konfirmasi', [DonationController::class, 'confirmSubmit'])->name('donation.confirm.submit');
        Route::get('/donasi/{donation}/bayar', [DonationController::class, 'pay'])->name('donation.pay');
        Route::post('/donasi/{donation}/bayar/check', [DonationController::class, 'payCheck'])->name('donation.pay.check');
        Route::get('/donasi/{donation}/sukses', [DonationController::class, 'success'])->name('donation.success');
    });

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/reports', [App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [App\Http\Controllers\Admin\ReportsController::class, 'export'])->name('reports.export');
        Route::resource('campaigns', AdminCampaignController::class);
    });
});

require __DIR__.'/auth.php';
