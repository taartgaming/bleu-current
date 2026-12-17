<?php

use App\Http\Controllers\Admin\AdminPartnerController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactControler;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationHistoryController;
use App\Http\Controllers\DonationReceiptController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;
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

Route::post('/contact', [ContactControler::class, 'store'])->name('contact.store');
Route::get('/contact', [ContactControler::class, 'create'])->name('contact.create');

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
    Route::get('/badges', [BadgeController::class, 'index'])->name('badges.index');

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

Route::get('/partner', [PartnerController::class, 'index'])->name('partner');
Route::post('/partner', [PartnerController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('partner.store');
// Our Partners

Route::get('/our-partners', [PartnerController::class, 'overview'])
    ->name('our-partners');

// Blog

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{category}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

// Admin (only users with the admin role)

Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::redirect('/', '/admin/blog')->name('dashboard');

    Route::get('/blog', [AdminBlogPostController::class, 'index'])->name('blog.index');
    Route::get('/blog/create', [AdminBlogPostController::class, 'create'])->name('blog.create');
    Route::post('/blog', [AdminBlogPostController::class, 'store'])->name('blog.store');
    Route::post('/blog/images', [AdminBlogPostController::class, 'uploadImage'])->name('blog.images.store');
    Route::get('/blog/{post}/edit', [AdminBlogPostController::class, 'edit'])->name('blog.edit');
    Route::get('/blog/{post}/preview', [AdminBlogPostController::class, 'preview'])->name('blog.preview');
    Route::put('/blog/{post}', [AdminBlogPostController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{post}', [AdminBlogPostController::class, 'destroy'])->name('blog.destroy');

    Route::get('/categories', [AdminBlogCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminBlogCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminBlogCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminBlogCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminBlogCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/partners', [AdminPartnerController::class, 'index'])->name('partners.index');
    Route::patch('/partners/{partner}/confirm', [AdminPartnerController::class, 'confirm'])->name('partners.confirm');
    Route::patch('/partners/{partner}/unconfirm', [AdminPartnerController::class, 'unconfirm'])->name('partners.unconfirm');
    Route::delete('/partners/{partner}', [AdminPartnerController::class, 'destroy'])->name('partners.destroy');
});

require __DIR__ . '/auth.php';
