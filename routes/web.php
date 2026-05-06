<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

// --- PUBLIC ROUTES ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/user/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{id}', [RoomController::class, 'show'])->name('rooms.show');

// --- AUTH GUEST ---
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('otp.view');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// --- AUTH PROTECTED (CLIENT/USER) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Booking Kamar
    Route::post('/bookings/checkout', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::get('/booking/success/{id}', [BookingController::class, 'show'])->name('bookings.success');

    // Restoran (User Side)
    Route::get('/restaurant', [RestaurantController::class, 'index'])->name('restaurant.index');
    Route::get('/restaurant/{propertyName}', [RestaurantController::class, 'showMenu'])->name('restaurant.show');
    Route::post('/restaurant/order', [RestaurantController::class, 'order'])->name('restaurant.order');
    Route::post('/restaurant/confirm', [RestaurantController::class, 'confirm'])->name('restaurant.confirm');
});

// --- ADMIN SIDE (SUPER ADMIN) ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/manage-managers', [AdminController::class, 'manageManagers'])->name('admin.manage_managers');
    Route::post('/create-manager', [AdminController::class, 'storeManager'])->name('admin.storeManager');
    Route::delete('/manage-managers/{id}', [AdminController::class, 'destroyManager'])->name('admin.destroyManager');
    Route::get('/hotels', [AdminController::class, 'manageHotels'])->name('admin.hotels');
});

// --- MANAGER SIDE (HOTEL MANAGER) ---
Route::middleware(['auth', 'role:manager'])->prefix('manager')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('manager.index');

    // Manajemen Unit (Nomor Kamar) - Menggunakan AdminController
    Route::get('/units', [AdminController::class, 'manageRooms'])->name('admin.rooms_list');
    Route::post('/units/store', [AdminController::class, 'storeRoomUnit'])->name('admin.storeRoomUnit');
    Route::delete('/units/{id}', [AdminController::class, 'destroyRoomUnit'])->name('admin.rooms.destroy'); // DISESUAIKAN agar tombol hapus jalan

    // Manajemen Tipe Kamar (Room Types) - Menggunakan AdminController agar fungsi storeRoom jalan
    Route::get('/manage-room-types', [AdminController::class, 'rooms'])->name('admin.rooms');
    Route::get('/rooms/create', [AdminController::class, 'createRoom'])->name('admin.rooms.create'); // Menampilkan Form
    Route::post('/rooms/store', [AdminController::class, 'storeRoom'])->name('admin.rooms.store');  // Menyimpan Form
    Route::delete('/rooms/type/{id}', [AdminController::class, 'destroyRoomType'])->name('admin.rooms.type.destroy');
    
    // Manajemen Restoran
    Route::get('/restaurant', [AdminController::class, 'restaurant'])->name('admin.restaurant');
    Route::post('/restaurant/store', [AdminController::class, 'storeMenu'])->name('admin.restaurant.create');
    Route::delete('/restaurant/{id}', [AdminController::class, 'destroyMenu'])->name('admin.restaurant.destroy');
    Route::get('/orders', [AdminController::class, 'viewOrders'])->name('admin.orders');
});