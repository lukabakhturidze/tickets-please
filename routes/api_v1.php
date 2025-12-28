<?php

use App\Http\Controllers\api\LoginController;
use App\Http\Controllers\api\v1\TicketController;
use App\Http\Controllers\api\v1\UserController;
use Illuminate\Support\Facades\Route;


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('/auth', [LoginController::class, 'login'])->name('auth.login');


Route::middleware('auth:sanctum')->group(function (): void{
    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');

    Route::get('/tickets', [TicketController::class, "index"])->name('tickets.index');
    Route::get('/tickets/{ticket}', [TicketController::class, "show"])->whereNumber('ticket')->name('tickets.show');

    Route::get('/users', [UserController::class, "index"])->name("users.index");
});

