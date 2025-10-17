<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ContactController;

Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/contact', function () {
	return view('contact');
})->name('contact');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');
