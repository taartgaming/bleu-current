<?php

use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;


Route::post('/contact', [\App\Http\Controllers\ContactControler::class, 'store'])->name('contact.store');
Route::get('/contact/create', [\App\Http\Controllers\ContactControler::class, 'create'])->name('contact.create');
