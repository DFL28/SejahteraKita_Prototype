<?php

use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\RoyaltyController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/submit-naskah', [SubmissionController::class, 'store']);
Route::get('/track/{code}', [SubmissionController::class, 'track']);
Route::get('/portal-review/{code}', [SubmissionController::class, 'reviewPortal']);
Route::post('/portal-review/{code}/approve', [SubmissionController::class, 'approveDesign']);
Route::post('/portal-review/{code}/revision', [SubmissionController::class, 'requestRevision']);
Route::get('/katalog', [BookController::class, 'index']);
Route::get('/katalog/{slug}', [BookController::class, 'show'])->name('books.show');
Route::get('/royalti', [RoyaltyController::class, 'index'])->middleware('auth');

