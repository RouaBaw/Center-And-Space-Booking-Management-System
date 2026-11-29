<?php

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\BookingController;
use App\Http\Controllers\Web\BookingController as WebBookingController;
use App\Http\Controllers\Web\CenterController;
use App\Http\Controllers\Web\DashboardController as WebDashboardController;
use App\Http\Controllers\Web\EmployeeController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\SpaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//employee management routes for admin
Route::middleware(['auth','super_admin'])->group(function () {

            Route::get('/employee/index', [EmployeeController::class, 'index'])->name('employee.index');
            Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employee.create');
            Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employee.store');
            Route::get('/employee/edit/{id}', [EmployeeController::class, 'edit'])->name('employee.edit');
            Route::put('/employee/update/{id}', [EmployeeController::class, 'update'])->name('employee.update');
            Route::delete('/employee/delete/{id}', [EmployeeController::class, 'delete'])->name('employee.delete');
});

//profile+center+space routes for staff(admin+employee)
Route::middleware(['auth','staff'])->group(function () {
//dashboard
            Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

//profile
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//center
            Route::get('/center/index', [CenterController::class, 'index'])->name('center.index');
            Route::get('/center/create', [CenterController::class, 'create'])->name('center.create');
            Route::post('/center/store', [CenterController::class, 'store'])->name('center.store');
            Route::get('/center/edit/{id}', [CenterController::class, 'edit'])->name('center.edit');
            Route::put('/center/update/{id}', [CenterController::class, 'update'])->name('center.update');
            Route::delete('/center/delete/{id}', [CenterController::class, 'delete'])->name('center.delete');
//space
            Route::get('/center/{center_id}/space/index', [SpaceController::class, 'index'])->name('space.index');
            Route::get('center/{center_id}/space/create', [SpaceController::class, 'create'])->name('space.create');
            Route::post('center/{center_id}/space/store', [SpaceController::class, 'store'])->name('space.store');
            Route::get('center/{center_id}/space/edit/{space_id}', [SpaceController::class, 'edit'])->name('space.edit');
            Route::put('center/{center_id}/space/update/{space_id}', [SpaceController::class, 'update'])->name('space.update');
            Route::delete('center/{center_id}/space/delete/{space_id}', [SpaceController::class, 'delete'])->name('space.delete');


//booking
            Route::get('/bookings', [BookingController::class, 'index'])->name('booking.index');
            Route::get('/booking/{id}/show_details_booking',[BookingController::class,'show_details_booking'])->name('booking.show_details_booking');
            Route::post('/booking/{id}/accept', [BookingController::class,'accept_booking'])->name('booking.accept');
            Route::post('/booking/{id}/reject', [BookingController::class,'reject_booking'])->name('booking.reject');
});

require __DIR__.'/auth.php';
