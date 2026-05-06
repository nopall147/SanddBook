<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/user/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{id}', [RoomController::class, 'show'])->name('rooms.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('otp.view');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/bookings/checkout', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::get('/booking/success/{id}', [BookingController::class, 'show'])->name('bookings.success');

    Route::get('/restaurant', [RestaurantController::class, 'index'])->name('restaurant.index');

    Route::get('/restaurant/{propertyName}', [RestaurantController::class, 'showMenu'])->name('restaurant.show');

    Route::post('/restaurant/order', [RestaurantController::class, 'order'])->name('restaurant.order');

    Route::post('/restaurant/confirm', [RestaurantController::class, 'confirm'])->name('restaurant.confirm');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');

    Route::get('/manage-managers', [AdminController::class, 'manageManagers'])->name('admin.manage_managers');
    Route::post('/create-manager', [AdminController::class, 'storeManager'])->name('admin.storeManager');
    Route::delete('/manage-managers/{id}', [AdminController::class, 'destroyManager'])->name('admin.destroyManager');
    
    Route::get('/hotels', [AdminController::class, 'manageHotels'])->name('admin.hotels');
});

Route::middleware(['auth', 'role:manager'])->prefix('manager')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('manager.index');

    Route::get('/units', [AdminController::class, 'manageRooms'])->name('admin.rooms_list');
    Route::post('/units/store', [AdminController::class, 'storeRoomUnit'])->name('admin.storeRoomUnit');
    Route::delete('/units/{id}', [AdminController::class, 'destroyRoomUnit'])->name('admin.rooms.destroy_unit');

    Route::get('/manage-room-types', [RoomController::class, 'adminIndex'])->name('admin.rooms');
    Route::get('/rooms/create', [RoomController::class, 'create'])->name('admin.rooms.create');
    Route::post('/rooms/store', [RoomController::class, 'store'])->name('admin.rooms.store');
    Route::get('/rooms/{id}/edit', [RoomController::class, 'edit'])->name('admin.rooms.edit');
    Route::put('/rooms/update/{id}', [RoomController::class, 'update'])->name('admin.rooms.update');
    Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->name('admin.rooms.destroy');
    
    Route::get('/restaurant', [AdminController::class, 'restaurant'])->name('admin.restaurant');
    Route::post('/restaurant/store', [AdminController::class, 'storeMenu'])->name('admin.restaurant.create');
    Route::delete('/restaurant/{id}', [AdminController::class, 'destroyMenu'])->name('admin.restaurant.destroy');
    Route::get('/orders', [AdminController::class, 'viewOrders'])->name('admin.orders');
});