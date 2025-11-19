<?php

use App\Http\Controllers\AboutCountroller;
use App\Http\Controllers\AdminCountroller;
use App\Http\Controllers\ContactCountroller;
use App\Http\Controllers\DoctorsCountroller;
use App\Http\Controllers\ImunisasiController;
use App\Http\Controllers\KonsulController;
use App\Http\Controllers\NewsCountroller;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/error-page', function () {
    return view('error_page');
})->name('error-page');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Bagian depan
Route::get('/about', [AboutCountroller::class,'about']);
Route::get('/doctors', [DoctorsCountroller::class,'doctor']);
Route::get('/news', [NewsCountroller::class,'new']);
Route::get('/contact', [ContactCountroller::class,'contact']);


// Bagian belakang
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [AdminCountroller::class,'admin'])->name('admin');
    Route::resource('/konsul',KonsulController::class);
    Route::resource('/imunisasi',ImunisasiController::class);
    
});




require __DIR__.'/auth.php';
