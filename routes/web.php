<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\IndexController as AdminIndexController;
use App\Http\Controllers\Admin\HallController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Client\IndexController as ClientIndexController;
use App\Http\Controllers\Client\HallController as ClientHallController;
use App\Http\Controllers\Client\BookingController;

// Главная клиента
Route::get('/', [ClientIndexController::class, 'index'])->name('client.index');
Route::get('/hall/{session}', [ClientHallController::class, 'show'])->name('client.hall');
Route::post('/book', [BookingController::class, 'store'])->name('client.book');
Route::get('/ticket/{code}', [BookingController::class, 'show'])->name('client.ticket');

// Админка - авторизация
Route::get('admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AuthController::class, 'login']);
Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Админка - защищённые маршруты
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminIndexController::class, 'index'])->name('index');
    Route::post('halls', [HallController::class, 'store'])->name('halls.store');
    Route::put('halls/{hall}', [HallController::class, 'update'])->name('halls.update');
    Route::delete('halls/{hall}', [HallController::class, 'destroy'])->name('halls.destroy');
    Route::post('halls/{hall}/seats', [HallController::class, 'saveSeats'])->name('halls.seats');
    Route::get('halls/{hall}/seats', [HallController::class, 'getSeats'])->name('halls.getSeats');
    Route::patch('halls/{hall}/toggle', [HallController::class, 'toggle'])->name('halls.toggle');
    Route::post('movies', [MovieController::class, 'store'])->name('movies.store');
    Route::put('movies/{movie}', [MovieController::class, 'update'])->name('movies.update');
    Route::delete('movies/{movie}', [MovieController::class, 'destroy'])->name('movies.destroy');
    Route::post('sessions', [SessionController::class, 'store'])->name('sessions.store');
    Route::delete('sessions/{session}', [SessionController::class, 'destroy'])->name('sessions.destroy');
    Route::put('prices/{hall}', [SessionController::class, 'updatePrices'])->name('prices.update');
});