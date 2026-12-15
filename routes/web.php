<?php

use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationHistoryController;
use App\Http\Controllers\DonationReceiptController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PartnerController;

use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\YearlyDonationReceiptController;
use Illuminate\Support\Facades\Route;

// Homepage

Route::get('/', function () {

    return view('home');

})->name('Home');

// Our Mission

Route::get('/ourMission', function () {

    return view('ourMission');

})->name('ourMission');


Route::get('/instagram', function () {

    return view('instagram');

})->name('instagram');


Route::post('/contact', [\App\Http\Controllers\ContactControler::class, 'store'])->name('contact.store');
Route::get('/contact', [\App\Http\Controllers\ContactControler::class, 'create'])->name('contact.create');

Route::get('/contact/message', function () {

    return view('contact.message');

})->name('contactMessage');

// Profile routes
Route::middleware('auth')->group(function () {

    Route::get('/profile/donations/year/{year}/receipt', YearlyDonationReceiptController::class)
        ->whereNumber('year')
        ->name('donations.yearly-receipt');

    Route::get('/me', [UserProfileController::class, 'me'])->name('users.me');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/donate', [DonationController::class, 'index'])->name('donations.index');
    Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');
    Route::get('/profile/donations', [DonationHistoryController::class, 'index'])->name('donations.history');
    Route::get('/profile/donations/{donation}/receipt', DonationReceiptController::class)->name('donations.receipt');
//

    // Manage your own subscriptions (from the profile page).
    Route::patch('/subscriptions/{subscription}', [SubscriptionController::class, 'update'])->name('subscriptions.update');
    Route::patch('/subscriptions/{subscription}/pause', [SubscriptionController::class, 'pause'])->name('subscriptions.pause');
    Route::patch('/subscriptions/{subscription}/resume', [SubscriptionController::class, 'resume'])->name('subscriptions.resume');
    Route::patch('/subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
});
Route::post('/chat', ChatbotController::class)->name('chat.send');

// Public user profile

Route::get('/users/{user}', [UserProfileController::class, 'show'])->name('users.show');

Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');
Route::post('/partner', [PartnerController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('partner.store');
// Our Partners

Route::get('/our-partners', [PartnerController::class, 'overview'])
    ->name('partners.index');

require __DIR__ . '/auth.php';


