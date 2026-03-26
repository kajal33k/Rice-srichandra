<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('welcome');
// });

// frontend Routes:
Route::get('/', [HomeController::class, 'index'])->name('frontend.index');
Route::get('/about', [HomeController::class, 'about'])->name('frontend.about');
Route::get('/products', [HomeController::class, 'products'])->name('frontend.products');
Route::get('/certification', [HomeController::class, 'certification'])->name('frontend.certification');
Route::get('/packaging', [HomeController::class, 'packaging'])->name('frontend.packaging');
Route::get('/contact', [HomeController::class, 'contact'])->name('frontend.contact');