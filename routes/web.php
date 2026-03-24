<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;

// Route::get('/', function () {
//     return view('welcome');
// });

// frontend Routes:
Route::get('/', [HomeController::class, 'index'])->name('frontend.index');