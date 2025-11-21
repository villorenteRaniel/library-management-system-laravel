<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ResetPasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\MyBooksController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\RatingsController;
use Laravel\Socialite\Facades\Socialite;

//public privileges


// Authentication Privileges
Route::middleware(['authenticate'])->group(function () {

    // Auth View
    Route::view('/auth/signin', 'auth.signin')->name('auth.signin');
    Route::view('/auth/signup', 'auth.signup')->name('auth.signup');
    Route::get('/auth/forgot_password', [ForgotPasswordController::class, 'showResetForm'])->name('auth.showResetForm');
    Route::get('/auth/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');


    Route::get('/auth/redirect/{social}', [AuthController::class, 'socialiteRedirect'])->name('socialite-redirect');
    Route::get('/auth/callback/{social}', [AuthController::class, 'callbackSocialite'])->name('socialite-callback');

    // Auth actions
    Route::post('/auth/signup/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/auth/signin/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/auth/forgot/password/email', [ForgotPasswordController::class, 'sendResetEmailLink'])->name('auth.sendResetEmailLink');
    Route::post('/auth/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});


// Admin Privileges
Route::middleware(['authorize:administrator'])->group(function () {
    //Admin Index
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.index');
    Route::get('/admin/books/index', [BookController::class, 'index'])->name('books.index');
    Route::get('/admin/members/index', [MembersController::class, 'index'])->name('members.index');

    // Admin Actions
    Route::get('/admin/books/create', [BookController::class, 'create'])->name('books.create');
    Route::get('/admin/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::post('/admin/books/store', [BookController::class, 'store'])->name('books.store');
    Route::put('/admin/books/{id}', [BookController::class, 'update'])->name('books.update');
    Route::get('/books/search', [BookController::class, 'search'])->name('books.search');
    Route::get('/admin/books/{id}/show', [BookController::class, 'show'])->name('books.show');


    Route::post('/admin/members/approve/{id}', [RentController::class, 'approveRent'])->name('books.approveRent');
    Route::post('/admin/members/decline/{id}', [RentController::class, 'declineRent'])->name('books.declineRent');
    Route::post('/admin/members/return/{id}', [RentController::class, 'markReturn'])->name('books.markReturn');

    Route::post('/admin/books/author/store',[AuthorController::class,'store'])->name('author.store');
    Route::post('/admin/books/category/store',[CategoryController::class,'store'])->name('category.store');


    Route::delete('/admin/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');
});

Route::middleware(['authorize:member'])->group(function () {
    Route::post('/member/home/rent/{id}', [RentController::class, 'storeRent'])->name('books.rent');
    Route::delete('/member/home/cancel/{id}', [RentController::class, 'cancelRent'])->name('books.cancel');
    Route::post('/member/home/return_request/{id}', [RentController::class, 'returnRequest'])->name('books.returnRequest');

    Route::get('/home/search', [HomeController::class, 'searchResults'])->name('home.searchResults');


    Route::get('/', [HomeController::class, 'index'])->name('home.index');
    Route::get('/member/home/{id}', [HomeController::class, 'show'])->name('home.show');

    Route::get('/member/my_books', [MyBooksController::class, 'index'])->name('myBooks.index');

    Route::post('/member/like/{id}',[RatingsController::class,'like'])->name('books.like');
    Route::post('/member/dislike/{id}',[RatingsController::class,'dislike'])->name('books.dislike');
});

Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
