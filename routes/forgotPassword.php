<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\ApiGuest;
use App\Http\Controllers\api\v1\ForgotPasswordController;


Route::middleware([ApiGuest::class])->group(function (){
    Route::post('/forgot-password', [ForgotPasswordController::class, "sendPasswordResetLink"])->name("password.email");
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, "returnPasswordResetView"])->name("password.reset");
    Route::post('/reset-password', [ForgotPasswordController::class, "updatePassword"])->name("password.update");
});