<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaptureController;
use App\Http\Controllers\PhotoController;

/*
|--------------------------------------------------------------------------
| Web Routes - TwibbonX
|--------------------------------------------------------------------------
*/

/* =====================
| HALAMAN AWAL (PUBLIC)
|===================== */
Route::get('/', function () {
    return view('welcome');
})->name('home');


/* =====================
| AUTHENTICATION
|===================== */

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'registerUser']);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginUser']);

// Logout
Route::get('/logout', [AuthController::class, 'logoutUser'])
    ->middleware('auth')
    ->name('logout');


/* =====================
| AUTHENTICATED PAGES
|===================== */
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Capture Twibbon Page
    Route::get('/capture', function () {
        return view('capture');
    })->name('capture');

    // Save captured photo
    Route::post('/save-photo', [CaptureController::class, 'save'])
        ->name('save.photo');

        // Read / List Foto
Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');

// Delete Foto
Route::delete('/photos/{id}', [PhotoController::class, 'destroy'])->name('photos.destroy');

Route::put('/photos/{id}', [PhotoController::class, 'update'])
    ->name('photos.update');

});
