<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\StudyController;
use App\Http\Controllers\API\SeriesController;
use App\Http\Controllers\API\InstanceController;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

// Studies
Route::get('/studies', [StudyController::class, 'index'])->middleware('auth:api');
Route::get('/studies/{study}', [StudyController::class, 'show'])->middleware('auth:api');

// Series
Route::get('/series', [SeriesController::class, 'index'])->middleware('auth:api');
Route::get('/series/{series}', [SeriesController::class, 'show'])->middleware('auth:api');

// Instances
Route::get('/instances', [InstanceController::class, 'index'])->middleware('auth:api');
Route::get('/instances/{instance}', [InstanceController::class, 'show'])->middleware('auth:api');
