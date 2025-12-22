<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DicomController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudyController;
use App\Http\Controllers\InstanceController;
use App\Models\Patient;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    Route::get('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.status');
    Route::resource('users', UserController::class);

    Route::get('/settings/general', [SettingsController::class, 'indexGeneral'])->name('settings.general');
    Route::get('/settings/pacs', [SettingsController::class, 'indexPacs'])->name('settings.pacs');
    Route::post('/settings/bulk-update', [SettingsController::class, 'bulkUpdate'])->name('settings.bulk-update');
    Route::resource('settings', SettingsController::class)->except(['index']);
    Route::resource('studies', StudyController::class);
    Route::resource('instances', InstanceController::class);
    Route::resource('/patients', PatientController::class);
    Route::resource('/series', SeriesController::class);

});

// Endpoint untuk ingest DICOM via API
Route::post('/dicom/ingest', [DicomController::class, 'ingest'])->name('api.dicom.ingest');

require __DIR__.'/auth.php';
