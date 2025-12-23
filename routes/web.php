<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UkfController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', [UkfController::class, 'index'])->name('home');
Route::get('/kegiatan', [UkfController::class, 'kegiatan'])->name('kegiatan');
Route::get('/prestasi', [UkfController::class, 'prestasi'])->name('prestasi');
Route::get('/about', [UkfController::class, 'about'])->name('about');
Route::get('/discord', [UkfController::class, 'discord'])->name('discord');
Route::get('/contact', [UkfController::class, 'contact'])->name('contact');
Route::post('/contact', [UkfController::class, 'storeContact'])->name('contact.store');

// Auth Routes
Route::get('/login', '\App\Http\Controllers\AuthController@showLogin')->name('login');
Route::post('/login', '\App\Http\Controllers\AuthController@login');
Route::get('/register', '\App\Http\Controllers\AuthController@showRegister')->name('register');
Route::post('/register', '\App\Http\Controllers\AuthController@register');
Route::post('/logout', '\App\Http\Controllers\AuthController@logout')->name('logout');