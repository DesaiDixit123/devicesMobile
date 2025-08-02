<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviceController;

Route::post('/save-device', [DeviceController::class, 'saveDeviceId']);
Route::post('/send-otp', [DeviceController::class, 'sendOtp']);
Route::post('/verify-otp', [DeviceController::class, 'verifyOtp']);
