<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — PBKK Pengenalan Framework Laravel
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama (Hub Pengenalan Laravel + Hello World)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Implementasi Hello World langsung via Closure Router
Route::get('/hello-world', function () {
    return '<h1>Hello, World!</h1>';
})->name('hello.world');

// 3. Implementasi "Halo, bro" langsung via Closure Router
Route::get('/halo', function () {
    return 'Halo, bro';
})->name('halo.bro');

// 4. Implementasi "halo juga, bro" via Controller (Response langsung)
Route::get('/halo-controller', [SiteController::class, 'haloController'])->name('halo.controller');

// 5. Implementasi "halo juga, bro" via Controller + Blade View
Route::get('/halo-juga', [SiteController::class, 'haloJuga'])->name('halo.juga');

// 6. Contoh MVC Eloquent Model + Controller + Blade View (Slide PPT PBKK)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// 7. Form Registrasi & Validasi Laravel (Referensi PBKK Laravel)
Route::get('/registrasi', [RegistrationController::class, 'index'])->name('registrasi.index');
Route::post('/registrasi', [RegistrationController::class, 'store'])->name('registrasi.store');
