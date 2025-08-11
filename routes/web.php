<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;


Route::resource('/', WelcomeController::class);
Route::resource('contact', ContactController::class);
Route::resource('about', AboutController::class);
Route::resource('motor', MotorController::class);
