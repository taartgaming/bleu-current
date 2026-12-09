<?php

use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PartnerController;
use Illuminate\Support\Facades\Route;

// Homepage

Route::get('/', function () {

    return view('home');

})->name('Home');

// Our Mission

Route::get('/ourMission', function () {

    return view('ourMission');

})->name('ourMission');

// Donate

Route::get('/donate', [DonationController::class, 'index'])->name('donations.index');
Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');

// Profile routes

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/donate', [DonationController::class, 'index'])->name('donations.index');
    Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');

//
});
Route::post('/chat', ChatbotController::class)->name('chat.send');

Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');
Route::post('/partner', [PartnerController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('partner.store');
Route::get('/ourPartners', [PartnerController::class, 'overview'])->name('ourPartners');

require __DIR__ . '/auth.php';


