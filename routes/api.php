<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\Api\HotelController;
use App\Http\Controllers\Api\RoomTypeController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\GuestController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ReceiptController;
use App\Http\Controllers\Api\SubscriptionController;

Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/revenue-chart', [DashboardController::class, 'revenueChart']);
    Route::get('/dashboard/occupancy-chart', [DashboardController::class, 'occupancyChart']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

    Route::apiResource('tenants', TenantController::class)->middleware('role:super_admin');

    Route::apiResource('hotels', HotelController::class);

    Route::apiResource('room-types', RoomTypeController::class);

    // Room routes - available must come before apiResource
    Route::get('rooms/available', [RoomController::class, 'available']);
    Route::apiResource('rooms', RoomController::class);

    Route::apiResource('guests', GuestController::class);
    Route::get('guests/search/{query}', [GuestController::class, 'search']);

    // Booking routes - today must come before apiResource
    Route::get('bookings/today', [BookingController::class, 'today']);
    Route::apiResource('bookings', BookingController::class);
    Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    Route::post('bookings/{booking}/check-in', [BookingController::class, 'checkIn']);
    Route::post('bookings/{booking}/check-out', [BookingController::class, 'checkOut']);

    Route::apiResource('payments', PaymentController::class);
    Route::post('payments/{payment}/process', [PaymentController::class, 'process']);
    Route::get('payments/booking/{bookingId}', [PaymentController::class, 'bookingPayments']);

    // Receipt routes - pending must come before apiResource
    Route::get('receipts/pending', [ReceiptController::class, 'pending']);
    Route::apiResource('receipts', ReceiptController::class);
    Route::post('receipts/{receipt}/verify', [ReceiptController::class, 'verify']);

    Route::get('subscriptions/active', [SubscriptionController::class, 'active']);
    Route::apiResource('subscriptions', SubscriptionController::class);
    Route::post('subscriptions/{subscription}/renew', [SubscriptionController::class, 'renew']);
});
