<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{AuthController, ForgotPasswordController};
use App\Http\Controllers\Admin\{
    DashboardController as AdminDashboardController,
    PackageController,
    BookingController as AdminBookingController,
    TrackingController as AdminTrackingController,
    UserController as AdminUserController
};
use App\Http\Controllers\User\{
    DashboardController as UserDashboardController,
    BookingController as UserBookingController,
    TrackingController as UserTrackingController,
    TestimoniController
};

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);

    //MASIH DALAM PENGEMBANGAN, BELUM ADA FUNCTION YANG TERPAKAI
    // Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    // Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    // Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    // Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('packages', PackageController::class)->except('show');
    Route::resource('bookings', AdminBookingController::class);
    Route::resource('users', AdminUserController::class)->except(['create', 'store']);
    Route::get('/tracking',            [AdminTrackingController::class, 'index'])->name('tracking.index');
    Route::post('/tracking/{booking}', [AdminTrackingController::class, 'update'])->name('tracking.update');
});

Route::prefix('user')->name('user.')->middleware(['auth', 'user'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile',   [UserDashboardController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile',   [UserDashboardController::class, 'updateProfile'])->name('profile.update');

    Route::resource('bookings', UserBookingController::class)->only(['index','create','store','show','destroy']);

    Route::get('/tracking',     [UserTrackingController::class, 'index'])->name('tracking.index');
    Route::get('/tracking/cek', [UserTrackingController::class, 'show'])->name('tracking.show');

    Route::get('/testimoni',      [TestimoniController::class, 'index'])->name('testimoni.index');
    Route::post('/testimoni',     [TestimoniController::class, 'store'])->name('testimoni.store');
    Route::get('/testimoni/list', [TestimoniController::class, 'list'])->name('testimoni.list');

    Route::get('/layanan', [UserDashboardController::class, 'servicesIndex'])->name('services');
});
