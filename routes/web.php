<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return view('dashboard', [
            'totalBuku' => Book::count(),
            'totalStok' => Book::sum('stok'),
            'totalAnggota' => Member::count(),
            'dipinjam' => Loan::where('status', 'dipinjam')->count(),
            'terlambat' => Loan::where('status', 'dipinjam')
                ->whereDate('tgl_jatuh_tempo', '<', now()->toDateString())
                ->count(),
        ]);
    });

    Route::resource('books', BookController::class)->except('show');
    Route::resource('members', MemberController::class)->except('show');
    Route::resource('loans', LoanController::class)->only(['index', 'create', 'store']);
    Route::patch('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
});