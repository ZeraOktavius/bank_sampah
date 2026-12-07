<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\RedemptionController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\WasteTypeController;
use App\Http\Controllers\WasteCategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])
    ->name('landing');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->name('google.redirect');

    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->name('google.callback');

});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/penukaran', [RedemptionController::class, 'index'])
        ->name('redemptions.index');

    Route::post('/penukaran', [RedemptionController::class, 'store'])
        ->name('redemptions.store');

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('admin')->group(function () {

        // Pengelolaan Nasabah

        Route::resource('nasabah', UserController::class)
            ->except(['show'])
            ->parameters(['nasabah' => 'member'])
            ->names('members');

        Route::patch('/nasabah/{member}/status', [UserController::class, 'toggleStatus'])
            ->name('members.toggle-status');

        // Pengelolaan Kategori Sampah

        Route::resource('kategori-sampah', WasteCategoryController::class)
            ->except(['show'])
            ->parameters([
                'kategori-sampah' => 'wasteCategory'
            ])
            ->names('waste-categories');

        // Pengelolaan Jenis Sampah

        Route::resource('jenis-sampah', WasteTypeController::class)
            ->except(['show'])
            ->parameters(['jenis-sampah' => 'wasteType'])
            ->names('waste-types');

        // Pengelolaan Hadiah

        Route::resource('hadiah', RewardController::class)
            ->except(['show'])
            ->parameters(['hadiah' => 'reward'])
            ->names('rewards');

        // Pengelolaan Setoran

        Route::get('/setoran', [DepositController::class, 'index'])
            ->name('deposits.index');

        Route::get('/setoran/create', [DepositController::class, 'create'])
            ->name('deposits.create');

        Route::post('/setoran', [DepositController::class, 'store'])
            ->name('deposits.store');

        // Pengelolaan Penukaran Hadiah

        Route::patch('/penukaran/{redemption}/status', [RedemptionController::class, 'updateStatus'])
            ->name('redemptions.status');

    });

});

