<?php

use App\Http\Controllers\Zis\ZisMobileController;
use App\Http\Middleware\EnsureActiveMasjid;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [ZisMobileController::class, 'publicHome'])->name('home');
Route::get('/input', [ZisMobileController::class, 'publicInput'])->name('zis.public.input');
Route::get('/riwayat', [ZisMobileController::class, 'publicReceipts'])->name('zis.public.riwayat');
Route::get('/pengaturan', [ZisMobileController::class, 'publicSettings'])->name('zis.public.pengaturan');
Route::post('/transactions', [ZisMobileController::class, 'publicStore'])->name('zis.public.transactions.store');
Route::post('/transactions/{transaction}/reprint', [ZisMobileController::class, 'publicReprint'])->name('zis.public.transactions.reprint');
Route::put('/settings/rates', [ZisMobileController::class, 'publicUpdateRates'])->name('zis.public.settings.rates');
Route::put('/settings/receipt', [ZisMobileController::class, 'publicUpdateReceiptConfig'])->name('zis.public.settings.receipt');
Route::put('/settings/printer', [ZisMobileController::class, 'publicUpdatePrinter'])->name('zis.public.settings.printer');
Route::post('/switch-masjid', [ZisMobileController::class, 'publicSwitchMasjid'])->name('zis.public.switch-masjid');

Route::prefix('dns-admin')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return Inertia::render('Admin/Dashboard');
    })->name('admin.dashboard');

    Route::get('/campaigns', [\Modules\Administrator\Controllers\Campaign\CampaignController::class, 'index'])->name('admin.campaigns');
    Route::match(['get', 'post'], '/campaigns/search', [\Modules\Administrator\Controllers\Campaign\CampaignController::class, 'index'])->name('admin.campaigns.search');
    Route::post('/campaigns', [\Modules\Administrator\Controllers\Campaign\CampaignController::class, 'store'])->name('admin.campaigns.store');
    Route::post('/campaigns/upload-editor-image', [\Modules\Administrator\Controllers\Campaign\CampaignController::class, 'uploadEditorImage'])->name('admin.campaigns.upload-editor-image');
    Route::put('/campaigns/{campaign}', [\Modules\Administrator\Controllers\Campaign\CampaignController::class, 'update'])->name('admin.campaigns.update');
    Route::delete('/campaigns/{campaign}', [\Modules\Administrator\Controllers\Campaign\CampaignController::class, 'destroy'])->name('admin.campaigns.destroy');

    Route::get('/donations', function () {
        return Inertia::render('Admin/Fundraising/Donations');
    })->name('admin.donations');

    Route::get('/donors', function () {
        return Inertia::render('Admin/CRM/Donors');
    })->name('admin.donors');

    Route::get('/finance', function () {
        return Inertia::render('Admin/Finance/Transactions');
    })->name('admin.finance');

    Route::get('/distribution', function () {
        return Inertia::render('Admin/Distribution/Programs');
    })->name('admin.distribution');
});

Route::prefix('zis')->middleware(['auth', EnsureActiveMasjid::class])->group(function () {
    Route::get('/', [ZisMobileController::class, 'index'])->name('zis.home');
    Route::get('/beranda', [ZisMobileController::class, 'index'])->name('zis.beranda');
    Route::get('/input', [ZisMobileController::class, 'create'])->name('zis.input');
    Route::post('/transactions', [ZisMobileController::class, 'store'])->name('zis.transactions.store');
    Route::get('/riwayat', [ZisMobileController::class, 'receipts'])->name('zis.riwayat');
    Route::post('/transactions/{transaction}/reprint', [ZisMobileController::class, 'reprint'])->name('zis.transactions.reprint');
    Route::get('/pengaturan', [ZisMobileController::class, 'settings'])->name('zis.pengaturan');
    Route::put('/settings/rates', [ZisMobileController::class, 'updateRates'])->name('zis.settings.rates');
    Route::put('/settings/receipt', [ZisMobileController::class, 'updateReceiptConfig'])->name('zis.settings.receipt');
    Route::put('/settings/printer', [ZisMobileController::class, 'updatePrinter'])->name('zis.settings.printer');
    Route::post('/switch-masjid', [ZisMobileController::class, 'switchMasjid'])->name('zis.switch-masjid');
});
