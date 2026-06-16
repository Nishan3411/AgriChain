<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\CustomLoginController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\ConsumerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::get('/login', [CustomLoginController::class, 'showForm'])->name('login.form');
Route::post('/login', [CustomLoginController::class, 'login'])->name('login');
Route::post('/logout', [CustomLoginController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::middleware('role.session:farmer')->group(function () {
    Route::get('/farmer', [FarmerController::class, 'dashboard'])->name('farmer.dashboard');
    Route::post('/farmer/add-product', [FarmerController::class, 'addProduct'])->name('farmer.addProduct');
    Route::post('/farmer/order/{id}', [FarmerController::class, 'updateOrder'])->name('farmer.updateOrder');
    Route::get('/farmer/messages', [FarmerController::class, 'messages'])->name('farmer.messages');
});

Route::middleware('role.session:consumer')->group(function () {
    Route::get('/consumer', [ConsumerController::class, 'dashboard'])->name('consumer.dashboard');
    Route::post('/consumer/order/{id}', [ConsumerController::class, 'placeOrder'])->name('consumer.placeOrder');
    Route::get('/consumer/order/{id}/track', [ConsumerController::class, 'trackOrder'])->name('consumer.track');
    Route::post('/consumer/order/{id}/contact', [ConsumerController::class, 'contactFarmer'])->name('consumer.contactFarmer');
    Route::get('/consumer/checkout/{id}', [ConsumerController::class, 'checkout'])->name('consumer.checkout');
    Route::post('/consumer/checkout/{id}', [ConsumerController::class, 'processPayment'])->name('consumer.processPayment');
});

Route::middleware('role.session:admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::delete('/admin/farmer/{id}', [AdminController::class, 'deleteFarmer'])->name('admin.deleteFarmer');
    Route::delete('/admin/consumer/{id}', [AdminController::class, 'deleteConsumer'])->name('admin.deleteConsumer');
    Route::get('/admin/messages', [AdminController::class, 'messages'])->name('admin.messages');
    Route::get('/admin/contact-messages', [ContactController::class, 'messages'])->name('contact.messages');
});
