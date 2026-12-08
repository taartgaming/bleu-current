<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Homepage

Route::get('/home', function () {

    return view('home');

})->name('Home');

// Our Mission

Route::get('/ourMission', function () {

    return view('ourMission');

})->name('ourMission');


Route::post('/contact', [\App\Http\Controllers\ContactControler::class, 'store'])->name('contact.store');
Route::get('/contact', [\App\Http\Controllers\ContactControler::class, 'create'])->name('contact.create');

Route::get('/contact/message', function () {

    return view('contact.message');

})->name('contactMessage');


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


require __DIR__ . '/auth.php';



