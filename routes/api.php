<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: *');
header('Access-Control-Allow-Headers: *');

// Tambahkan ini untuk CORS
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\ChatMessageController;
use App\Http\Controllers\PaymentController;


// Auth routes (public)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/google', [AuthController::class, 'loginWithGoogle']);

// Protected routes (butuh login)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Pets
    Route::apiResource('pets', PetController::class);

    // Doctors
    Route::apiResource('doctors', DoctorController::class);

    // Consultations
    Route::apiResource('consultations', ConsultationController::class);

    // Products
    Route::apiResource('products', ProductController::class);

    // Orders
    Route::apiResource('orders', OrderController::class);

    // Payment (Midtrans Sandbox)
    Route::post('/orders/{id}/pay', [PaymentController::class, 'pay']);
    Route::get('/orders/{id}/payment-status', [PaymentController::class, 'checkStatus']);

    // Doctor Schedules
    Route::post('/doctor-schedules', [DoctorScheduleController::class, 'store']);
    Route::get('/doctors/{id}/schedules', [DoctorScheduleController::class, 'getByDoctor']);

    // Chat Messages
    Route::get('/consultations/{consultationId}/messages', [ChatMessageController::class, 'index']);
    Route::post('/chat-messages', [ChatMessageController::class, 'store']);

    Route::post('/pets/{id}/upload-photo', [PetController::class, 'uploadPhoto']);
});