<?php

use App\Http\Controllers\Admin\GymController as AdminGymController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\GymController;
use App\Http\Controllers\Owner\CourtController as OwnerCourtController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\GymController as OwnerGymController;
use App\Http\Controllers\Owner\ReservationController as OwnerReservationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReservationController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// Public: pick a gym -> pick a court
Route::get('/', [GymController::class, 'index'])->name('home');
Route::get('/gyms/{gym}', [GymController::class, 'show'])->name('gyms.show');
Route::get('/courts/{court}', [CourtController::class, 'show'])->name('courts.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register-gym', [AuthController::class, 'showRegisterGym'])->name('register.gym');
    Route::post('/register-gym', [AuthController::class, 'registerGym']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Notifications (bell icon) and e-receipts
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::get('/reservations/{reservation}/receipt', [ReceiptController::class, 'show'])->name('reservations.receipt');

    // Every logged-in user (client, owner, admin) can edit their own profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    // Clients (players)
    Route::middleware(EnsureRole::class . ':client')->group(function () {
        Route::get('/my-reservations', [ReservationController::class, 'index'])->name('reservations.index');
        Route::post('/courts/{court}/reserve', [ReservationController::class, 'store'])->name('reservations.store');
        Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
        Route::patch('/reservations/{reservation}/payment-reference', [ReservationController::class, 'updateReference'])->name('reservations.reference');
    });

    // Gym owners (each manages only their own gym)
    Route::prefix('owner')->name('owner.')->middleware(EnsureRole::class . ':owner')->group(function () {
        Route::get('/', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/gym', [OwnerGymController::class, 'edit'])->name('gym.edit');
        Route::put('/gym', [OwnerGymController::class, 'update'])->name('gym.update');
        Route::resource('courts', OwnerCourtController::class)->except('show');
        Route::get('/reservations', [OwnerReservationController::class, 'index'])->name('reservations.index');
        Route::patch('/reservations/{reservation}', [OwnerReservationController::class, 'update'])->name('reservations.update');
        Route::patch('/reservations/{reservation}/payment', [OwnerReservationController::class, 'payment'])->name('reservations.payment');
    });

    // Platform admin (approves gyms)
    Route::prefix('admin')->name('admin.')->middleware(EnsureRole::class . ':super_admin')->group(function () {
        Route::get('/gyms', [AdminGymController::class, 'index'])->name('gyms.index');
        Route::patch('/gyms/{gym}', [AdminGymController::class, 'update'])->name('gyms.update');
    });
});
