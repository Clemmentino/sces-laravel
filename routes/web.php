<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoomsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\DashboardController;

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
    Route::get('/account', [ProfileController::class, 'index'])->name('account');

    // API Routes
    Route::prefix('api')->group(function () {
        Route::get('/energy-data', [DashboardController::class, 'getEnergyData']);
        Route::get('/consumption-data', [DashboardController::class, 'getConsumptionData']);
    });

    // Auth Routes
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['role:Super Admin,Admin'])->group(function () {

        Route::controller(UserController::class)->group(function () {
            Route::get('/users', 'index')->name('users');
            Route::post('/users/store', 'store')->name('users.store');
            Route::patch('/users/{user}', 'update')->name('users.update');
            Route::delete('/users/{user}', 'destroy')->name('users.destroy');
        });

        Route::controller(BuildingController::class)->group(function(){
            Route::get('rooms/create/{buildingID}/{buildingName}','create')->name('rooms.create');
            Route::get('/buildings', 'index')->name('buildings');
            Route::post('/buildings/store', 'store')->name('buildings.store');
            Route::patch('/buildings/{building}', 'update')->name('buildings.update');
            Route::delete('/buildings/{building}', 'destroy')->name('buildings.destroy');
        });

        Route::controller(RoomsController::class)->group(function(){
            Route::get('/rooms', 'index')->name('buildings');
            Route::post('/rooms/store', 'store')->name('room.store');
            Route::patch('/rooms/{roomID}', 'update')->name('room.update');
            Route::delete('/rooms/{roomID}', 'destroy')->name('room.destroy');
        });


    });

});
