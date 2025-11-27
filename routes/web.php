<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardBaruCoontroller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('app');
// });

// Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard.index');
// Route::get('/product',[ProductController::class,'buy_page'])->name('product.buy.page');
// Route::get('/product_view',function () {
//     return view('product.index');
// })->name('product.index');
// Route::get('/admin',function () {
//     return view('admin.index');
// })->name('admin.index');

Route::get('/',function(){
    return redirect('/login');
});
Route::get('/login', [AuthController::class,'index_login'])->name('login');
Route::post('/login',[AuthController::class,'login_auth'])->name('login.auth');
Route::get('/register', [AuthController::class,'index_register'])->name('register');
Route::post('/register',[AuthController::class,'register_auth'])->name('register.auth');

//dashboard
Route::middleware('auth')->group(function() {
    Route::get('/dashboard',[DashboardBaruCoontroller::class,'index_baru'])->name('dashboard');
});
