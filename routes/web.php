<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\AuthController;
use Illuminate\Support\Facades\Route;

// トップページ
Route::get('/', function () {
    return view('welcome');
});

// 蔵書一覧・詳細（ログイン不要）
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

// 利用者：ログインが必要なルート
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/mypage', [MypageController::class, 'index'])->name('mypage');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
});

// 利用者認証（Breezeが自動生成）
require __DIR__.'/auth.php';

// 管理者ルート
Route::prefix('admin')->name('admin.')->group(function () {
    // ログイン不要
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // ログイン済み
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // 蔵書管理
        Route::resource('books', App\Http\Controllers\Admin\BookController::class);

        // 貸出・返却管理
        Route::get('/loans', [App\Http\Controllers\Admin\LoanController::class, 'index'])->name('loans.index');
        Route::post('/loans', [App\Http\Controllers\Admin\LoanController::class, 'store'])->name('loans.store');
        Route::patch('/loans/{loan}/return', [App\Http\Controllers\Admin\LoanController::class, 'return'])->name('loans.return');

        // 延滞者一覧
        Route::get('/overdue', [App\Http\Controllers\Admin\LoanController::class, 'overdue'])->name('loans.overdue');

        // 予約管理
        Route::get('/reservations', [App\Http\Controllers\Admin\ReservationController::class, 'index'])->name('reservations.index');
    });
});