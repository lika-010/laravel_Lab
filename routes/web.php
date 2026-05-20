<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\http\Controllers\DashboardController;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('students', StudentController::class)
    ->only(['index', 'create', 'show']);
