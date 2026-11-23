<?php

use App\Http\Controllers\api\v1\EmailVerificationController;
use App\Http\Controllers\api\v1\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::post('/users', [UserController::class, "store"])->name("users.store");



// Route::middleware('throttle:6,1')->group(function (){
//     Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, "verifyEmail"])->middleware('auth', 'signed')->name('verification.verify');
//     Route::post('/email/verification-notification', [EmailVerificationController::class, "sendVerificationEmail"])->middleware('auth:sanctum')->name('verification.send');
// });