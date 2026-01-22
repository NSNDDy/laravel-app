<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;


//Route::get('/products', [
//    ProductsController::class,
//    'index' // index function of ProductsController
//]);
//Route::get('/products/{productName}', [
//    ProductsController::class,
//    'detail' // index function of ProductsController
//]);
//
//Route::get('/', function (){
//   return view('home'); // response a view
//});


// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
