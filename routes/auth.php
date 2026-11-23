<?php

use App\Http\Controllers\api\v1\EmailVerificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:6,1')->group(function (){
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, "verifyEmail"])->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, "sendVerificationEmail"])->middleware('auth:sanctum')->name('verification.send');
});