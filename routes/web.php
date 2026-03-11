<?php

use Illuminate\Support\Facades\Route;
use App\Models\Appointment;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestRideController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/register', [PersonController::class, 'registration'])->name('register.form');
Route::post('/register', [PersonController::class, 'register'])->name('register.store');
Route::get('/login', [PersonController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [PersonController::class, 'login'])->name('login');
Route::get('/home', [PersonController::class, 'home'])->name('home');

Route::middleware('check.session')->group(function () {
    Route::get('/appointment', [AppointmentController::class, 'create'])->name('appointment.form');
    Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.store');

    Route::get('/my-appointments', [AppointmentController::class, 'allBookings'])->name('appointments.my');

    Route::get('/appointment/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointment.cancel');
    Route::get('/logout', function () {
        session()->flush();
        return redirect()->route('login.form');
    })->name('logout');

    Route::get('/appointment/{id}/edit', [AppointmentController::class, 'edit'])->name('appointment.edit');
    Route::put('/appointment/{id}', [AppointmentController::class, 'update'])->name('appointment.update');
});

Route::middleware('check.session')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/appointments/all', [AppointmentController::class, 'allBookingsAdmin'])->name('appointments.all');
    Route::get('/appointment/mark-done/{id}', [AppointmentController::class, 'markDone'])->name('appointment.markdone');
    Route::get('/customers/all', [PersonController::class, 'allCustomers'])->name('customers.all');
    Route::get('/sellers/all', [PersonController::class, 'allSellers'])->name('sellers.all');
});

Route::middleware('check.session')->group(function () {
    Route::get('/seller', [PersonController::class, 'dashboard'])->name('seller.dashboard');

   
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::get('/seller/products', [ProductController::class, 'viewProducts'])->name('seller.products');

    Route::get('/cars', [ProductController::class, 'showAllCars'])->name('cars.all');
    Route::get('/products', [ProductController::class, 'showAllProducts'])->name('products.all');

    Route::get('/book-test-ride/{productId}', [TestRideController::class, 'create'])->name('test_ride.create');
    Route::post('/book-test-ride', [TestRideController::class, 'store'])->name('test_ride.store');
    Route::get('/my-test-rides', [TestRideController::class, 'myRides'])->name('test_ride.my');
    Route::get('/cancel-test-ride/{id}', [TestRideController::class, 'cancel'])->name('test_ride.cancel');

    Route::get('/my-test-rides', [TestRideController::class, 'myRides'])
     ->name('test_ride.my')
     ->middleware('check.session');

     Route::get('/cancel-test-ride/{id}', [TestRideController::class, 'cancel'])
     ->name('test_ride.cancel')
     ->middleware('check.session');

     Route::get('/products', [ProductController::class, 'showAllProducts'])
    ->middleware('check.session')
    ->name('products.all');
    Route::get('/admin/test-rides', [TestRideController::class, 'adminViewAll'])->name('admin.testrides.all');


});