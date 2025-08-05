<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RentLogController;
use App\Http\Controllers\BookRentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat kamu bisa mendefinisikan semua rute aplikasi.
|
*/

// Halaman Publik
Route::get('/', [PublicController::class, 'landingpage']);
Route::get('/list-buku', [PublicController::class, 'index']);

// Login & Signup
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'authenticating']);
Route::get('/signup', [AuthController::class, 'signup'])->name('signup');
Route::post('signup', [AuthController::class, 'signupProcess']);

// Route untuk user yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('logout', [AuthController::class, 'logout']);
    Route::get('profile', [UserController::class, 'profile'])->middleware('client');

    // Admin-only routes
    Route::middleware('admin')->group(function () {
        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index']);

        // Buku
        Route::get('book', [BookController::class, 'index']);
        Route::get('book-add', [BookController::class, 'add']);
        Route::post('book-add', [BookController::class, 'store']);
        Route::get('book-edit/{slug}', [BookController::class, 'edit']);
        Route::post('book-edit/{slug}', [BookController::class, 'update']);
        Route::get('book-delete/{slug}', [BookController::class, 'delete']);
        Route::get('book-destroy/{slug}', [BookController::class, 'destroy']);
        Route::get('book-deleted-list', [BookController::class, 'deleted']);
        Route::get('book-restore/{slug}', [BookController::class, 'restore']);

        // Kategori
        Route::get('category', [CategoryController::class, 'index']);
        Route::get('category-add', [CategoryController::class, 'add']);
        Route::post('category-add', [CategoryController::class, 'store']);
        Route::get('category-edit/{slug}', [CategoryController::class, 'edit']);
        Route::put('category-edit/{slug}', [CategoryController::class, 'update']);
        Route::get('category-delete/{slug}', [CategoryController::class, 'delete']); // Konfirmasi
        Route::delete('category-destroy/{slug}', [CategoryController::class, 'destroy']); // Eksekusi hapus
        Route::get('category-deleted-list', [CategoryController::class, 'deleted']);
        Route::get('category-restore/{slug}', [CategoryController::class, 'restore']);

        // User
        Route::get('user', [UserController::class, 'index']);
        Route::get('user-registered', [UserController::class, 'registered']);
        Route::get('user-detail/{slug}', [UserController::class, 'detail']);
        Route::get('user-approve/{slug}', [UserController::class, 'approve']);
        Route::get('user-delete/{slug}', [UserController::class, 'delete']);
        Route::get('user-destroy/{slug}', [UserController::class, 'destroy']);
        Route::get('user-deleted-list', [UserController::class, 'deleted']);
        Route::get('user-restore/{slug}', [UserController::class, 'restore']);

        // Peminjaman dan Pengembalian Buku
        Route::get('book-rent', [BookRentController::class, 'index']);
        Route::post('book-rent', [BookRentController::class, 'rent']);
        Route::get('book-return', [BookRentController::class, 'return']);
        Route::post('book-return', [BookRentController::class, 'returnBook']);

        // Log Peminjaman
        Route::get('rent-log', [RentLogController::class, 'index'])->name('rentlog.index');
        Route::get('rent-log/download', [RentLogController::class, 'downloadPDF'])->name('rentlog.downloadPdf');
        Route::get('/rentlog/rekap', [RentLogController::class, 'rekap'])->name('rentlog.rekap');


    });
});
