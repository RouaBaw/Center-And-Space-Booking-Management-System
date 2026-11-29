<?php

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Web\CenterController;
use App\Http\Controllers\Web\SpaceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Expr\Cast\Bool_;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

    Route::post('/register', [CustomerController::class, 'register']);
    Route::post('/login', [CustomerController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {


    Route::post('/logout', [CustomerController::class, 'logout']);
    Route::get('/profile', [CustomerController::class, 'myProfile']);

    Route::get('/centers', [CenterController::class, 'getCenters']);
    Route::get('/center/{id}/spaces', [CenterController::class, 'getSpacesByCenter']);
    Route::post('/space/{id}/bookings', [BookingController::class, 'storeBooking']);
    Route::get('/bookings', [BookingController::class, 'getBookings']);
    Route::delete('/bookings/{id}', [BookingController::class, 'cancelBooking']);


    Route::post('/spaces/search',[SpaceController::class,'show_all_spaces']);
});
