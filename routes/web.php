<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\{DashboardController, PackageController, BookingController as AdminBookingController, TrackingController as AdminTrackingController, UserController};
use App\Http\Controllers\User\{BookingController as UserBookingController, TrackingController as UserTrackingController};

// Root redirect
Route::get('/', fn() => redirect()->route('login'));

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('packages', PackageController::class)->except('show');
    Route::resource('bookings', AdminBookingController::class);
    Route::resource('users', UserController::class)->except(['create', 'store']);

    // Tracking
    Route::get('/tracking',                [AdminTrackingController::class, 'index'])->name('tracking.index');
    Route::post('/tracking/{booking}',     [AdminTrackingController::class, 'update'])->name('tracking.update');
});

// User routes
Route::prefix('user')->name('user.')->middleware(['auth', 'user'])->group(function () {
    Route::get('/dashboard', [UserBookingController::class, 'index'])->name('dashboard');
    Route::resource('bookings', UserBookingController::class)->only(['index','create','store','show','destroy']);

    // Tracking
    Route::get('/tracking',         [UserTrackingController::class, 'index'])->name('tracking.index');
    Route::get('/tracking/cek',     [UserTrackingController::class, 'show'])->name('tracking.show');
});
