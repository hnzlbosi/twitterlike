<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TweetController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LikeController;


Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/homepage', [TweetController::class, 'index'])->name('homepage');

Route::get('/tweet/create', [TweetController::class, 'create'])->name('tweet.create');

Route::post('/tweet/store', [TweetController::class, 'store'])->name('tweet.store');

Route::post('/bookmark/{id}', [BookmarkController::class, 'bookmark'])->name('bookmark');

Route::delete('/bookmark/{id}', [BookmarkController::class, 'unbookmark'])->name('unbookmark');

Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.page');

Route::get('/tweet/{id}/edit', [TweetController::class, 'edit'])->name('tweet.edit');

Route::put('/tweet/{id}', [TweetController::class, 'update'])->name('tweet.update');

Route::delete('/tweet/{id}', [TweetController::class, 'destroy'])->name('tweet.destroy');

Route::get('/profile', [ProfileController::class, 'index'])
    ->middleware('auth')
    ->name('profile');

Route::post('/tweet/{id}/like', [LikeController::class, 'like'])->name('tweet.like');

Route::delete('/tweet/{id}/unlike', [LikeController::class, 'unlike'])->name('tweet.unlike');
