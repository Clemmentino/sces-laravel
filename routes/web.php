<?php

use App\Http\Controllers\ApplianceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomsController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC ROUTES =====
Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('/report', function () {
    return view('reports');
})->name('reports');


Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ===== PROTECTED ROUTES (Require Authentication) =====
Route::middleware('auth')->group(function () {

    // Page Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/account', [ProfileController::class, 'index'])->name('account');

    // API Routes
    Route::prefix('api')->group(function () {
        Route::get('/energy-data', [DashboardController::class, 'getEnergyData']);
        Route::get('/consumption-data', [DashboardController::class, 'getConsumptionData']);
    });


    // Auth Routes
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/get-rooms/{buildingId}', [RoomsController::class, 'getRoomsByBuilding']);
    Route::get('/get-appliances/{roomId}', [ApplianceController::class, 'getAppliancesByRoom']);
    

    Route::middleware(['role:Admin,Staff'])->group(function () {

        Route::controller(UserController::class)->group(function () {
            Route::get('/users', 'index')->name('users.index');
            Route::post('/users/store', 'store')->name('users.store');
            Route::patch('/users/{user}', 'update')->name('users.update');
            Route::delete('/users/{user}', 'destroy')->name('users.destroy');
        });

        Route::controller(BuildingController::class)->group(function () {
            Route::get('/buildings', 'index')->name('buildings.index');
            Route::post('/buildings/store', 'store')->name('buildings.store');
            Route::patch('/buildings/{building}', 'update')->name('buildings.update');
            Route::delete('/buildings/{building}', 'destroy')->name('buildings.destroy');
        });

        Route::controller(RoomsController::class)->group(function () {
            Route::get('/rooms/{buildingID}/{buildingName}', 'show')->name('rooms.show');
            Route::post('/rooms/store', 'store')->name('room.store');
            Route::patch('/rooms/{room}', 'update')->name('room.update');
            Route::delete('/rooms/{room}', 'destroy')->name('room.destroy');
        });
        Route::controller(ApplianceController::class)->group(function () {
            Route::get('/control', 'index')->name('control.index');
            Route::get('/control/{buildingID}/{buildingName}','show')->name('control.show');
            Route::post('/control/store', 'store')->name('control.store');
            Route::patch('/control/{appliance}', 'update')->name('control.update');
            Route::delete('/control/{appliance}', 'destroy')->name('control.destroy');
            Route::post('/control/toggle/{appliance}', 'toggle')->name('control.toggle');
        });
        Route::controller(ReportController::class)->group(function () {
            Route::get('/reports', 'index')->name('reports.index');
            Route::post('/reports/store', 'store')->name('reports.store');
            Route::patch('/report/{report}', 'update')->name('reports.update');
            Route::delete('/report/destroy/{report}', 'destroy')->name('reports.destroy');
        });

        Route::get('/schedule/events', [ScheduleController::class, 'getEvents'])->name('schedule.events');
        Route::controller(ScheduleController::class)->group(function () {
            Route::get('/schedule', 'index')->name('schedule');
            Route::post('/schedule/store', 'store')->name('schedule.store');
            Route::patch('/schedule/{schedule}', 'update')->name('schedule.update');
            Route::delete('/schedule/{schedule}', 'destroy')->name('schedule.destroy');
        });
    });
});
