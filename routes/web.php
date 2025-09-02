<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonitoringController;
use App\Models\Resource;
use App\Http\Controllers\ApiSourceController;


Route::get('/', function () {
    return view('welcome');
});

// Tampilan
Route::get('/', function () {
    return view('index');
});
Route::get('/detail', function () {
    return view('detail');
});
// Monitoring
Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
Route::post('/monitoring', [MonitoringController::class, 'store'])->name('monitoring.store');
// Settings
Route::get('/settings', [MonitoringController::class, 'settings'])->name('settings.index');

// Database
Route::post('/resources', function (Illuminate\Http\Request $request) {
    return Resource::create($request->all());
});
Route::get('/resources/{id}', [MonitoringController::class, 'show'])
    ->name('monitoring.show');

// Import Export
Route::get('/settings/template', [ApiSourceController::class, 'downloadTemplate'])->name('apisources.template');
Route::post('/settings/import', [ApiSourceController::class, 'import'])->name('apisources.import');
Route::get('/settings/show', [ApiSourceController::class, 'show'])->name('apisources.settings');

// Pagination
Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
