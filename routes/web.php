<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;


// ===== PUBLIC ROUTES =====
Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ===== PROTECTED ROUTES (Require Authentication) =====
Route::middleware('auth')->group(function () {

    // Page Routes
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/reports', 'reports')->name('reports');
    Route::view('/control', 'control')->name('control');
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
    Route::get('/users', [UserController::class,'index'])->name('users');
    Route::get('/account', [ProfileController::class,'index'])->name('account');

    // API Routes
    Route::prefix('api')->group(function () {
        Route::get('/energy-data', [DashboardController::class, 'getEnergyData']);
        Route::get('/consumption-data', [DashboardController::class, 'getConsumptionData']);
    });

    // Auth Routes
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // Route::resource('schedule', ScheduleController::class);
    Route::post('/adduser/store',[UserController::class,'store'])->name('users.store');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');


});


