<?php

use App\Http\Controllers\api\LoginController;
use App\Http\Controllers\api\v1\EmailVerificationController;
use App\Http\Controllers\api\v1\ForgotPasswordController;
use App\Http\Controllers\api\v1\TicketController;
use App\Http\Controllers\api\v1\UserController;
use App\Http\Controllers\api\v1\UserTicketController;
use App\Http\Middleware\ApiGuest;
use Illuminate\Support\Facades\Route;
use App\Services\ResourcesHelper;
use Illuminate\Http\Request;
use App\Traits\ApiResponses;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('/auth', [LoginController::class, 'login'])->name('auth.login');


Route::middleware('auth:sanctum')->group(function (): void{
    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');

    // Route::get('/tickets', [TicketController::class, "index"])->name('tickets.index');
    // Route::get('/tickets/{ticket}', [TicketController::class, "show"])->whereNumber('ticket')->name('tickets.show');
    // Route::post('/tickets', [TicketController::class, "store"])->name("tickets.store");
    // Route::delete('/tickets/{ticket}', [TicketController::class, "destroy"])->name("tickets.destroy");
    // Route::patch('/tickets/{ticket}', [TicketController::class, "update"])->name("tickets.update");

    Route::apiResource('tickets', TicketController::class);



    Route::get('/users', [UserController::class, "index"])->name("users.index");
    Route::get('/users/{user}', [UserController::class, "show"])->name('users.show');
    Route::post('/users', [UserController::class, "store"])->name("users.store")->withoutMiddleware('auth:sanctum');
    Route::delete('/users/{user}', [UserController::class, "destroy"])->name("users.destroy");
    Route::patch('/users/{user}', [UserController::class, "update"])->name("users.update");



    Route::get('/users/{user}/tickets', [UserTicketController::class, 'index'])->name("users.tickets.index");
    
    
});