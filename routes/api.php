<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\APIController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// API
Route::post('/resources', [MonitoringController::class, 'store']);
Route::get('/resources', [MonitoringController::class, 'index']);

Route::get('/sync-api/{id}', [APIController::class, 'syncById']);
