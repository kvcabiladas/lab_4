<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

// homepage
Route::get('/', function () {
    return view('welcome');
});

// reg form display
Route::get('/register', [RegistrationController::class, 'showRegistrationForm'])->name('register');

// form submission handling
Route::post('/register', [RegistrationController::class, 'processRegistration'])->name('register.submit');