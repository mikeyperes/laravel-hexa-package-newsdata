<?php

use hexa_package_newsdata\Http\Controllers\NewsDataController;
use hexa_package_newsdata\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| NewsData Package Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['web', 'auth', 'locked', 'system_lock', 'two_factor', 'role'])->group(function () {
    // Raw dev view
    Route::get('/newsdata', [NewsDataController::class, 'raw'])->name('newsdata.index');
    Route::get('/raw-newsdata', [NewsDataController::class, 'raw'])->name('newsdata.raw');

    // Settings
    Route::get('/settings/newsdata', [SettingsController::class, 'index'])->name('settings.newsdata');
    Route::post('/settings/newsdata/save', [NewsDataController::class, 'saveSettings'])->name('settings.newsdata.save');
    Route::post('/settings/newsdata/test', [SettingsController::class, 'test'])->name('settings.newsdata.test');

    // API endpoints
    Route::post('/newsdata/search', [NewsDataController::class, 'searchArticles'])->name('newsdata.search');
});
